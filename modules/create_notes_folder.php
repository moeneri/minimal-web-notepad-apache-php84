<?php

// 自动准备数据目录，并补上阻止直接访问的 .htaccess。
function ensure_data_directory($data_directory)
{
    $directory = rtrim($data_directory, "/\\");
    if ($directory === '') {
        return false;
    }

    if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
        return false;
    }

    $htaccessFile = $directory . DIRECTORY_SEPARATOR . '.htaccess';
    if (!is_file($htaccessFile)) {
        @file_put_contents($htaccessFile, "Deny from all\n", LOCK_EX);
    }

    return is_dir($directory);
}
