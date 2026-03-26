<?php

// 禁止缓存，确保只读视图总能看到最新内容。
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// 加载配置与公共函数。
include('config.php');
send_security_headers();

if (($note = requested_note_name()) === null) {
    redirect($base_url);
}

$path = note_file_path($data_directory, $note);

require_once 'modules/header.php';
$noteHeaderSettings = getNoteHeaderSettings($path);
if (
    $site_password_mode &&
    !$default_guest_mode &&
    $noteHeaderSettings['allowReadOnlyView'] !== '1'
) {
    require_once 'modules/protect.php';
    Protect\with('modules/protect_form.php', $password, null, null, site_password_scope());
}
if (
    $noteHeaderSettings['passwordhash'] !== '' &&
    $noteHeaderSettings['allowReadOnlyView'] !== '1'
) {
    require_once 'modules/protect.php';
    Protect\with(
        'modules/protect_form.php',
        '',
        $noteHeaderSettings['passwordhash'],
        $noteHeaderSettings['allowReadOnlyView']
    );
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
    <title><?php echo note_title($note); ?></title>
    <link rel="shortcut icon" href="favicon.ico">
    <link rel="stylesheet" href="css/styles.min.css">
    <script src="modules/js/view.js"></script>
</head>
<body style="background-color:white !important; border:none !important;">
  <div id="container" class="container">
      <div id="content" class="content"><?php
         echo $content;
      ?></div>
      <pre id="printable"><?php echo $content; ?></pre>
  </div>
  <script>
	viewOnly();
	</script>
</body>
</html>
