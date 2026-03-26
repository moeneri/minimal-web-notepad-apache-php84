<?php

// 加载配置与公共函数。
include('config.php');
send_security_headers();

// 禁止缓存，避免拿到旧内容。
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// 未提供合法笔记名时，自动跳转到随机新笔记。
if (($note = requested_note_name()) === null) {
    redirect_to_random_note($base_url);
    die;
}

$path = note_file_path($data_directory, $note);

$include_Header = true;
$allow_password = true; // 简洁模式仍需兼容已设置密码的笔记。
require_once 'modules/header.php';
if ($site_password_mode) {
    require_once 'modules/protect.php';
    Protect\with('modules/protect_form.php', $password, null, null, site_password_scope());
}
$csrfToken = csrf_token();

if (isset($_POST['text'])) {
    if (!is_valid_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        echo 'error';
        die();
    }

    $text = (string) $_POST['text'];

    if ($text === '') {
        if (is_file($path)) {
            unlink($path);
        }
        echo "deleted";
        die();
    }

    $header = "";
    $responseText = "saved";
    if ($include_Header) {
        if (
            checkHeader($path, null)
            || isset($_POST['notepwd'])
            || isset($_POST['allowReadOnlyView'])
            || isset($_POST['saveAccessSettings'])
            || isset($_POST['removePassword'])
        ) {
            $header = setHeader($allow_password);
        } else {
            $header = "";
        }
    }
    $saved = write_note_contents($path, $header . $text);

    $filecheck = file_exists($path);
    if ($filecheck) {
        $responseText = "saved";
    }
    if ($saved === false || !is_writable($path)) {
        $responseText = 'error';
    }
    echo $responseText;
    die();
}

$content = '';
if (is_file($path)) {
	$content = htmlspecialchars(getFileContents($path), ENT_QUOTES, 'UTF-8');
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="generator" content="Minimal Web Notepad (https://github.com/domorielton/minimal-web-notepad)">
    <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo note_title($note); ?></title>
    <link rel="shortcut icon" href="favicon.ico">
    <link rel="stylesheet" href="css/simple.min.css">
</head>
<body>
    <div class="container">
		<textarea id="contentAdd" class="contentAdd" placeholder="在这里输入内容，回车后会追加到笔记" autofocus></textarea>
        <textarea id="content" class="content"><?php
           echo $content;
        ?></textarea>
    </div>
    <pre id="printable"></pre>
    <script src="js/script.js"></script>
    <script src="js/simple.js"></script>
    <script src="modules/js/view.js"></script>
  	<div class="footer">
  		<div class="navbar" id="navbar">
  			<a onclick='toggleView(this)' id='a_view' class='active'>查看</a>
  			<a onclick='manualSave();' id='saveButton'>保存</a>
  			<a onclick='location.reload();' class='active'>刷新</a>
  		</div>
  	</div>
    <script>toggleView(document.getElementById('a_view'));</script>
    <?php include 'modules/lastsaved.php' ?>
</body>
</html>
