<?php
if (function_exists('send_security_headers')) {
    send_security_headers();
}
?>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<style>
	.center {
		position: absolute;
		top: 50%;
		left: 50%;
		width: 300px;
		height: 200px;
		margin: -100px 0 0 -100px;
		font-family: sans-serif;
		font-size: large;
	}
	</style>
	<title><?php if (($note = requested_note_name()) !== null) echo note_title($note); ?></title>
</head>
<body onload="document.forms[0].password.focus();">
<div class="center">
<form method="POST">
  <?php if (server_value('REQUEST_METHOD') == 'POST') {
    ?>
	密码不正确
  <?php
} ?>
	请输入访问密码：</br>
	<input type="password" name="password" autofocus>
	<button type="submit">进入</button>
	<p style="font-size: small">该笔记已启用密码保护<br><a href="<?php echo htmlspecialchars(rtrim(dirname(server_value('PHP_SELF', '/')), "/\\") ?: '/', ENT_QUOTES, 'UTF-8'); ?>">新建笔记</a></p>
	<?php if ($allowReadOnlyView == "1") { ?>
		<p style="font-size: small"><a href="<?php echo htmlspecialchars(request_uri_path() . '?view', ENT_QUOTES, 'UTF-8'); ?>">只读查看</a></p>
	<?php } ?>
</form>
</div>
</body>
</html>
