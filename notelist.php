<?php
include('config.php');
send_security_headers();

if (!$allow_noteslist || empty($noteslist_password)) {
    http_response_code(404);
    exit('笔记列表未启用。');
}

require_once 'modules/protect.php';
if ($site_password_mode) {
    Protect\with('modules/protect_form.php', $password, null, null, site_password_scope());
}
Protect\with('modules/protect_form.php', $noteslist_password);
?>
<!DOCTYPE html>
<html>
<head>
<?php

    // 如果 PHP 未配置时区，回退到 GMT，避免日期函数报错。
    if (!ini_get('date.timezone')) {
        date_default_timezone_set('GMT');
    }

    function ago($time)
    {
        $periods = array("秒", "分钟", "小时", "天", "周", "个月", "年", "十年");
        $lengths = array("60", "60", "24", "7", "4.35", "12", "10");

        $now = time();
        $difference = $now - $time;

        for ($j = 0; $difference >= $lengths[$j] && $j < count($lengths) - 1; $j++) {
            $difference /= $lengths[$j];
        }

        return round($difference) . " " . $periods[$j];
    }

    function human_filesize($bytes, $decimals = 2)
    {
        $sz = 'bkMGTP';
        $szWords = array('字节', 'KB', 'MB', 'GB', 'TB', 'PB');
        $factor = floor((strlen($bytes) - 1) / 3);
        if (@$sz[$factor] == 'b') {
            $decimals = 0;
        }
        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . ' ' . @$szWords[$factor];
    }

?>

	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>笔记列表</title>
	<script src="js/notelist.min.js"></script>
	<link rel="shortcut icon" href="favicon.ico" />
<style>
	body {
		margin-left: 20px;
		margin-top: 20px;
		font-family: sans-serif;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: left;
	}
	th, td {
		padding-right: 10px;
	}
</style>
</head>
<body>
<a href="<?php echo htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8'); ?>">新建笔记</a><br><br>
<table id="filterTable">
	<tr>
	<th><input type="text" id="filterNotes" onkeyup="filterTable()" placeholder="按笔记标题筛选..." style="background:transparent;border:none;"></th>
	</tr>
</table>
<table id="notelistTable">
	<th onclick="sortTable(0)">名称</th>
	<th onclick="sortTable(1)"><small>最后修改</small></th>
	<th><small>文件大小</small></th>
	</tr>
	<?php
    $files = array_diff(scandir($data_directory), array('.', '..', '.htaccess'));
    $counter = 0;
    $counterMax = 500; // 最多展示 500 条，避免列表过长。
    foreach ($files as &$value) {
        if ($counter > $counterMax) {
            echo "<tr><td>已达到最大展示数量（" . $counterMax . "）</td><td></td>";
            break;
        }
        if (!is_valid_note_name($value)) {
            continue;
        }
        $notePath = note_file_path($data_directory, $value);
        echo "<tr><td style='padding-right: 20px;'><a href='" . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . "' >" . note_title($value) . "</a> </td>";
        echo "<td><small>" . ago(filemtime($notePath)) . "前</small></td>";
        echo "<td><small>" . human_filesize(filesize($notePath)) . "</small>" . PHP_EOL;
        $counter++;
    }
    ?>
</table>
</body>
</html>
