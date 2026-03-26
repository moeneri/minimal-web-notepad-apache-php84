<?php

require_once 'modules/common.php';

// 读取笔记正文；如果第一行是隐藏头信息，会自动剥离后返回。
function getFileContents($path, $client = null)
{
    $content = file_get_contents($path);
    if ($content === false) {
        return '';
    }
    $firstline = strtok($content, "\n");
    if (checkHeader($path, $firstline)) {
        $content = stripFirstLine($content);
    }
    return ($content);
}

// 读取当前笔记的头信息设置，但不在这里直接拦截访问。
function getNoteHeaderSettings($path, $line = null)
{
    $settings = array(
        'headerFound' => false,
        'passwordhash' => '',
        'allowReadOnlyView' => '0',
    );

    $noteName = requested_note_name();
    if ($noteName === null) {
        return $settings;
    }

    if (empty($line) && file_exists($path)) {
        $handle = fopen($path, 'r');
        if ($handle !== false) {
            $line = fgets($handle);
            fclose($handle);
        }
    }

    $line = str_replace(array("\n", "\r"), '', (string) $line);
    parse_str($line, $noteheader);
    if (
        isset($noteheader['noteName'], $noteheader['noteHash']) &&
        $noteheader['noteName'] == $noteName &&
        $noteheader['noteHash'] == base64_encode($noteName)
    ) {
        $settings['headerFound'] = true;
        $settings['passwordhash'] = isset($noteheader['password']) ? (string) $noteheader['password'] : '';
        $settings['allowReadOnlyView'] = isset($noteheader['allowReadOnlyView']) ? (string) $noteheader['allowReadOnlyView'] : '0';
    }

    return $settings;
}

// 检查文件第一行是否包含当前笔记对应的隐藏头信息。
function checkHeader($path, $line = null, $includeJS = false)
{
    $settings = getNoteHeaderSettings($path, $line);
    $headerFound = $settings['headerFound'];

    if ($headerFound) {
        $passwordhash = $settings['passwordhash'];
        $allowReadOnlyView = $settings['allowReadOnlyView'];

        if ($includeJS) {
            if ($passwordhash !== '') {
                echo "<script>if (typeof showRemovePassword === 'function') {showRemovePassword();}</script>" . PHP_EOL;
            }
            if ($allowReadOnlyView == '1') {
                echo "<script>if (typeof checkallowReadOnlyView === 'function') {checkallowReadOnlyView();}</script>" . PHP_EOL;
            }
        }

        if ($passwordhash !== '') {
            ensure_session_started();

            if ($allowReadOnlyView == '1' && basename(server_value('PHP_SELF')) == 'view.php') {
                // 只读分享页允许无密码访问时，view.php 不再弹出密码框。
            } else {
                require_once 'modules/protect.php';
                Protect\with('modules/protect_form.php', '', $passwordhash, $allowReadOnlyView);
            }
        }
    }
    return $headerFound;
}

// 把密码、只读分享开关等信息写入笔记第一行。
function setHeader($allow_password)
{
    $noteName = requested_note_name();
    if ($noteName === null) {
        return '';
    }

    $rawPassword = isset($_POST['notepwd']) ? (string) $_POST['notepwd'] : '';
    $hasSubmittedSettings = !empty($_POST['saveAccessSettings']) || !empty($_POST['removePassword']);
    $passwordhash = '';
    if ($rawPassword !== '' && preg_replace('/^\s+/u', '', $rawPassword) !== '') {
        $passwordhash = password_hash($rawPassword, PASSWORD_DEFAULT);
    }
    $allowReadOnlyView = !empty($_POST['allowReadOnlyView']) ? '1' : '0';
    $scope = current_scope_path();
    $session_key = 'password_protect_' . preg_replace('/\W+/', '_', $scope);
    ensure_session_started();

    $sessionHasSettings = !empty($_SESSION[$session_key]);
    $sessionPasswordhash = $sessionHasSettings && isset($_SESSION[$session_key . 'hash'])
        ? (string) $_SESSION[$session_key . 'hash']
        : '';
    $sessionAllowReadOnlyView = $sessionHasSettings && isset($_SESSION[$session_key . 'allowReadOnlyView'])
        ? (string) $_SESSION[$session_key . 'allowReadOnlyView']
        : '0';

    // 自动保存时沿用现有设置；手动保存访问设置时，按当前弹窗里的勾选结果覆盖。
    if ($passwordhash === '' && $sessionHasSettings && empty($_POST['removePassword'])) {
        $passwordhash = $sessionPasswordhash;
    }
    if (!$hasSubmittedSettings && $sessionHasSettings) {
        $allowReadOnlyView = $sessionAllowReadOnlyView;
    }

    $noteHash = base64_encode($noteName);
    if (!empty($_POST['removePassword'])) {
        if ($_POST['removePassword'] == "1") {
            $passwordhash = '';
        }
    }

    if ($passwordhash === '' && (string) $allowReadOnlyView !== '1') {
        unset($_SESSION[$session_key]);
        unset($_SESSION[$session_key . 'hash']);
        unset($_SESSION[$session_key . 'allowReadOnlyView']);
        return '';
    }

    $header = "[header] " . "&noteName=" . $noteName . "&noteHash=" . $noteHash;
    $pwd = '';
    if ($allow_password && ($passwordhash !== '' || (string) $allowReadOnlyView === '1')) {
        $pwd = "&password=" . $passwordhash;
        $_SESSION[$session_key] = true;
        $_SESSION[$session_key . 'hash'] = $passwordhash;
        $pwd = $pwd . "&allowReadOnlyView=" . $allowReadOnlyView;
        $_SESSION[$session_key . 'allowReadOnlyView'] = $allowReadOnlyView;
    }

    $header = $header . $pwd . "\n";

    // 如果头部没有任何实际内容，则直接返回空字符串。
    if (trim($header) == $header) {
        $header = "";
    }
    return ($header);
}

function stripFirstLine($text)
{
    return substr($text, strpos($text, "\n") + 1);
}
