<?php

require_once __DIR__ . '/modules/common.php';
require_once __DIR__ . '/modules/create_notes_folder.php';

// 网站基础路径，不包含域名，通常无需修改。
// 例如安装在 /notes 子目录时，这里会自动识别成 /notes。
// 如果主机环境较特殊，也可以直接改成固定路径，例如：
// $base_url = '/notes';
$base_url = installation_base_path();

// 笔记保存目录。
// 如果你想复用旧版数据目录，可以改成其他路径。
$data_directory = '_notes/';
ensure_data_directory($data_directory);

// 菜单与功能开关。
$allow_menu = true;
$allow_noteslist = true; // 是否显示“笔记列表”入口
$noteslist_password = ''; // 留空则关闭笔记列表，公开部署时更安全
$allow_lastsaved = true; // 依赖 $allow_menu = true
$allow_password = true;

// 全站密码模式：开启后，所有文本输入、编辑、写入都需要先通过站点密码。
// 按你的要求，默认密码放在配置变量 $password 中。
$site_password_mode = false;
$password = 'password';

// 全局默认访问方式：
// 'password' = 只读访问默认也需要站点密码
// 'public'   = 只读访问默认不需要站点密码
// 当前默认值为 'public'，更适合直接部署后公开只读访问。
// 即使默认是需要密码，你仍然可以在单条笔记上开启“允许访客直接只读访问”作为例外。
$default_global_access = 'public';
$default_guest_mode = ($default_global_access === 'public');
