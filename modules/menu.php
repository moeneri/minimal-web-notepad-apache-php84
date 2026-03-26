<?php
// 通过开关控制底部菜单里每个功能是否显示。
$allow_copy = true;
$allow_delete = true;
$allow_download = true;
$allow_view = true; // 依赖 $allow_menu = true
$allow_save = true;
$allow_new = true;
$allow_mono = true;

// 列表页不存在，或未配置列表密码时，自动隐藏列表入口。
if (!file_exists('notelist.php')) {
    $allow_noteslist = false;
}
if (empty($noteslist_password)) {
    $allow_noteslist = false;
}

?>
<script src="modules/js/menu.js"></script>
<link rel="stylesheet" href="modules/css/menu.min.css">
<div class="footer">
	<div class="navbar" id="navbar">
		<a id="menuButton" style="font-size:15px;" class="icon" onclick="navbarResponsive()">&#9776;</a>
		<?php if ($allow_view) echo "<a onclick='toggleView(this)' id='a_view' class='active'>查看</a>" . PHP_EOL; ?>
		<?php if ($allow_save) echo "<a onclick='manualSave();navbarResponsive();' id='saveButton'>保存</a>" . PHP_EOL; ?>
		<?php if ($allow_copy) echo "<a onclick='toggleModal_Copy();navbarResponsive();' title='复制链接或笔记内容'>复制</a>" . PHP_EOL; ?>
		<?php if ($allow_download) echo "<a onclick='downloadFile();navbarResponsive();'>下载</a>" . PHP_EOL; ?>
		<?php if ($allow_mono) echo "<a onclick='toggleMonospace(this);navbarResponsive();' title='切换字体显示方式'>等宽</a>" . PHP_EOL; ?>
		<?php if ($allow_password) echo "<a onclick='toggleModal_Password();' title='设置当前笔记的访问规则'>访问</a>" . PHP_EOL; ?>
		<?php if ($allow_delete) echo "<a onclick='navbarResponsive();deleteFile()'>删除</a>" . PHP_EOL; ?>
		<?php if ($allow_new) echo "<a href='" . htmlspecialchars(rtrim($base_url, '/') . '/', ENT_QUOTES, 'UTF-8') . "'>新建</a>" . PHP_EOL; ?>
		<?php if ($allow_noteslist) echo "<a href='notelist.php'>列表</a>" . PHP_EOL; ?>
	</div>
</div>
<?php if ($allow_copy) include 'modules/copy.php' ?>
<?php if ($allow_view) echo "<script src='modules/js/view.js'></script>" . PHP_EOL; ?>
