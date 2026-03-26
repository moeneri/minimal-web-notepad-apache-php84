<?php

// 基于 https://github.com/pereorga/minimalist-web-notepad 扩展。

// 加载配置与公共函数。
include('config.php');
send_security_headers();

// 禁止缓存，避免编辑器拿到旧内容。
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// 未提供合法笔记名时，自动跳转到随机新笔记。
if (($note = requested_note_name()) === null) {
    redirect_to_random_note($base_url);
    die;
}

$path = note_file_path($data_directory, $note);

$include_Header = true; // 用于支持带密码头信息的笔记。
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

    // 保存正文前，先拼接隐藏的头信息。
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

    // 维持原有前端状态码：saved / error / deleted。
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

// curl 请求直接返回纯文本内容。
if (is_curl_request()) {
    if (is_file($path)) {
        if ($include_Header) {
            print getFileContents($path, 'curl');
        } else {
            print file_get_contents($path);
        }
    }
    die();
}

$content = '';
if (is_file($path)) {
    if ($include_Header) {
        // 读取时会自动剥离第一行的头信息。
        $content = htmlspecialchars(getFileContents($path), ENT_QUOTES, 'UTF-8');
    } else {
        $content = htmlspecialchars(file_get_contents($path), ENT_QUOTES, 'UTF-8');
    }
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
  <link rel="stylesheet" href="css/styles.min.css">
</head>
<body>
  <div id="container" class="container">
      <textarea id="content" class="content"><?php
         echo $content;
      ?></textarea>
  </div>
  <pre id="printable"></pre>
	<script src="js/script.js"></script>
  <?php
  if ($allow_menu) include 'modules/menu.php';
  if ($allow_lastsaved) include 'modules/lastsaved.php';
  // 放在最后，确保弹窗脚本能拿到前面的页面元素。
  if ($allow_password) {
    include 'modules/password.php';
    echo '<script src="modules/js/modal.min.js"></script>' . PHP_EOL;
    echo "<script src='modules/js/password.js'></script>" . PHP_EOL;
  }
	if ($include_Header) { checkHeader($path, null, true); } // 根据已有头信息恢复密码按钮状态。 ?>
</body>
</html>
