
# minimal-web-notepad-apache-php84

一个适合 Apache 虚拟主机 / PHP 面板环境部署的极简网页记事本。

基于 [domOrielton/minimal-web-notepad](https://github.com/domOrielton/minimal-web-notepad) 进行整理与增强，针对 Apache + PHP 8.4、共享主机、中文界面和基础安全做了适配。

## 特性

- 无数据库，所有笔记以文本文件形式保存在 `_notes/`
- 适合 Apache + PHP 8.4，也适合常见 PHP 虚拟主机环境
- 中文界面、中文按钮、中文提示
- 自动保存 + 手动“保存”按钮
- 支持 `Ctrl + S` 快速保存
- 支持只读查看模式
- 支持简洁输入模式：`?simple`
- 支持复制链接、复制只读链接、下载笔记
- 支持单条笔记密码
- 支持全局密码模式
- 支持“公开只读 / 读写受保护”组合配置
- 默认禁用公开笔记列表密码入口，减少暴露面
- 已加入基础安全加固：CSRF、防止 Host 头污染、Session 加固

## 运行要求

- Apache
- PHP 8.4 或更高版本
- 开启 `mod_rewrite`
- 允许使用 `.htaccess`
- PHP 对项目目录具有基本读写权限

## 快速部署

1. 将项目上传到网站目录。
2. 确认 Apache 已开启 `mod_rewrite`。
3. 确认站点允许读取 `.htaccess`。
4. 首次访问时，程序会自动尝试创建 `_notes/` 和其中的保护用 `.htaccess`。
5. 如果主机限制自动创建目录，请手动创建 `_notes/`，并保证 PHP 可写。

## 默认访问方式

当前默认配置位于 `config.php`：

```php
$site_password_mode = false;
$password = 'password';
$default_global_access = 'public';
```

含义如下：

- 默认可直接访问和只读查看
- 默认不启用全站写入密码
- 仍然可以给单条笔记单独设置密码

## 密码模式说明

项目现在有两层密码控制：

1. 全站密码模式
2. 单条笔记密码

### 1. 默认模式：公开访问

```php
$site_password_mode = false;
$default_global_access = 'public';
```

效果：

- 所有人都可以访问编辑页和只读页
- 可按需给某一条笔记单独设置密码

### 2. 只保护写入

```php
$site_password_mode = true;
$default_global_access = 'public';
```

效果：

- 编辑、输入、保存需要先通过全站密码
- 只读访问默认仍可公开
- 仍可为单条笔记设置独立密码

### 3. 读写都保护

```php
$site_password_mode = true;
$default_global_access = 'password';
```

效果：

- 编辑、输入、保存需要全站密码
- 只读访问默认也需要全站密码
- 如果想让某一条笔记公开只读，可以在该笔记的“访问”设置中勾选 `允许访客直接只读访问`

## 单条笔记访问设置

在笔记页面底部点击“访问”按钮，可以为当前笔记设置：

- 单条笔记密码
- 允许访客直接只读访问
- 移除当前笔记密码

说明：

- 单条笔记密码和全站密码模式可以同时存在
- “允许访客直接只读访问”只影响只读页面，不影响写入保护

## 路由说明

- `/note-name`：编辑页
- `/note-name?view`：只读页
- `/note-name?simple`：简洁输入模式

笔记名仅允许：

- 英文大小写
- 数字
- 中横线 `-`

## 配置项说明

`config.php` 中常用配置：

- `$base_url`：站点安装路径，默认自动识别
- `$data_directory`：笔记保存目录
- `$allow_menu`：是否显示底部菜单
- `$allow_noteslist`：是否启用笔记列表功能
- `$noteslist_password`：笔记列表密码，留空时列表页不可用
- `$site_password_mode`：是否启用全站密码模式
- `$password`：全站密码
- `$default_global_access`：全局默认访问方式，支持 `public` 或 `password`

## 安全说明

- 这不是加密笔记工具，密码保护只能阻止普通直接访问，不能替代真正的加密
- 发布前请务必修改默认全站密码，不要直接使用 `password`
- 建议保持 `_notes/` 目录只能通过 PHP 间接访问
- 当前版本已删除公开的 `setup.php`，避免泄露服务器状态和目录权限信息
- 不建议把真实隐私、账号、密钥、令牌直接保存在笔记中

## GitHub 提交建议

仓库已包含 `.gitignore`，默认不会提交以下内容：

- `_notes/` 中的实际笔记内容
- 日志文件
- 压缩包

如果你准备上传到 GitHub，建议再检查一次：

- 是否修改了默认密码
- 是否有你自己的测试笔记残留
- 是否有临时截图、日志、压缩包放进仓库目录

## 兼容说明

### Apache

请确保：

- 已启用 `mod_rewrite`
- 站点配置允许 `.htaccess`

### Nginx

如需使用 Nginx，请参考仓库中的 `nginx.conf.example` 自行调整重写规则。

## 致谢

- 原项目：[domOrielton/minimal-web-notepad](https://github.com/domOrielton/minimal-web-notepad)
- 上游灵感来源：[pereorga/minimalist-web-notepad](https://github.com/pereorga/minimalist-web-notepad)
