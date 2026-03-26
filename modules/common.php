<?php

// 安全读取 $_SERVER，避免 PHP 8.x 下出现未定义索引警告。
function server_value($key, $default = '')
{
    return isset($_SERVER[$key]) ? (string) $_SERVER[$key] : $default;
}

function is_https_request()
{
    $https = strtolower(server_value('HTTPS'));
    if ($https !== '' && $https !== 'off') {
        return true;
    }

    if (server_value('SERVER_PORT') === '443') {
        return true;
    }

    return strtolower(server_value('HTTP_X_FORWARDED_PROTO')) === 'https';
}

function request_uri_path()
{
    $path = strtok(server_value('REQUEST_URI', server_value('SCRIPT_NAME', '/')), '?');
    return ($path === false || $path === '') ? server_value('SCRIPT_NAME', '/') : $path;
}

function installation_base_path()
{
    $path = str_replace('\\', '/', dirname(server_value('PHP_SELF', '/index.php')));
    $path = rtrim($path, "/\\");
    return $path === '' ? '/' : $path;
}

function validated_server_host()
{
    $host = strtolower(server_value('SERVER_NAME', 'localhost'));
    if ($host === '' || $host === '_') {
        return 'localhost';
    }

    if (filter_var($host, FILTER_VALIDATE_IP)) {
        return $host;
    }

    if (filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
        return $host;
    }

    return 'localhost';
}

function current_url($script_only = false)
{
    $protocol = is_https_request() ? 'https' : 'http';
    $port = ':' . server_value('SERVER_PORT');
    if ($protocol == 'http' && $port == ':80') {
        $port = '';
    }
    if ($protocol == 'https' && $port == ':443') {
        $port = '';
    }
    $path = $script_only ? server_value('SCRIPT_NAME', '/') : request_uri_path();
    $host = validated_server_host();
    return "$protocol://$host$port$path";
}

function current_scope_path($script_only = false)
{
    $path = $script_only ? server_value('SCRIPT_NAME', '/') : request_uri_path();
    return ($path === '') ? '/' : $path;
}

// 笔记名只允许字母、数字与中间连字符，避免路径穿越等问题。
function is_valid_note_name($note)
{
    return is_string($note) && preg_match('/^([a-zA-Z0-9]+(-[a-zA-Z0-9]+)*)$/', $note) === 1;
}

function requested_note_name()
{
    $note = $_GET['note'] ?? null;
    return is_valid_note_name($note) ? $note : null;
}

function random_note_name()
{
    return substr(str_shuffle('2345679abcdefghjkmnpqrstwxyz'), -5);
}

function redirect_to_random_note($base_url)
{
    redirect(rtrim($base_url, '/') . '/' . random_note_name());
}

function note_file_path($data_directory, $note)
{
    return rtrim($data_directory, "/\\") . DIRECTORY_SEPARATOR . $note;
}

function note_title($note)
{
    return htmlspecialchars((string) $note, ENT_QUOTES, 'UTF-8');
}

function request_user_agent()
{
    return server_value('HTTP_USER_AGENT');
}

function is_curl_request()
{
    return strncmp(request_user_agent(), 'curl', 4) === 0;
}

// 写入时加锁，尽量降低共享主机上的并发覆盖风险。
function write_note_contents($path, $contents)
{
    return file_put_contents($path, $contents, LOCK_EX);
}

function ensure_session_started()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $cookieParams = session_get_cookie_params();
        $cookieOptions = array(
            'lifetime' => isset($cookieParams['lifetime']) ? (int) $cookieParams['lifetime'] : 0,
            'path' => isset($cookieParams['path']) && $cookieParams['path'] !== '' ? $cookieParams['path'] : '/',
            'domain' => isset($cookieParams['domain']) ? (string) $cookieParams['domain'] : '',
            'secure' => is_https_request(),
            'httponly' => true,
            'samesite' => 'Lax',
        );

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');

        if (PHP_VERSION_ID >= 70300) {
            session_set_cookie_params($cookieOptions);
        } else {
            session_set_cookie_params(
                $cookieOptions['lifetime'],
                $cookieOptions['path'] . '; samesite=' . $cookieOptions['samesite'],
                $cookieOptions['domain'],
                $cookieOptions['secure'],
                $cookieOptions['httponly']
            );
        }

        session_start();
    }
}

function csrf_token()
{
    ensure_session_started();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function is_valid_csrf_token($token)
{
    ensure_session_started();
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function site_password_scope()
{
    return rtrim(dirname(current_scope_path(true)), "/\\") ?: '/';
}

function send_security_headers()
{
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header('X-Robots-Tag: noindex, nofollow');
}

function redirect($url)
{
    $url = str_replace(array("\r", "\n"), '', (string) $url);
    if ($url === '' || strpos($url, '//') === 0) {
        $url = '/';
    }

    $parsed = parse_url($url);
    if ($parsed === false || isset($parsed['scheme']) || isset($parsed['host'])) {
        $url = '/';
    }

    header("Location: $url");
    exit;
}

function debug_to_console($data, $logToFile = true)
{
    $output = $data;
    if (is_array($output)) {
        $output = implode(',', $output);
    }
    if ($logToFile) {
        writeToLog($output);
    }
    echo "<script>console.log( 'Debug Objects: " . date('H:i:s') . " " . $output . "' );</script>" . PHP_EOL;
}

function writeToLog($txt)
{
    file_put_contents('log.txt', date('Y-m-d H:i:s') . "\t" . $txt . PHP_EOL, FILE_APPEND | LOCK_EX);
}
