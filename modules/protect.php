<?php
namespace Protect;

// 简单密码保护：验证通过一次后，依赖 Session 维持访问状态。
function with($form, $password, $passwordhash = null, $allowReadOnlyView = null, $scope = null) {
  if (!$scope) {
    $scope = current_scope_path();
  }
  $session_key = 'password_protect_' . preg_replace('/\W+/', '_', $scope);
  ensure_session_started();
  $passwordhash = is_string($passwordhash) ? $passwordhash : '';

  if (!empty($_POST['password'])) {
	  $isPasswordCorrect = false;
	  if ($passwordhash !== '') {
		  $isPasswordCorrect = password_verify($_POST['password'], $passwordhash);
	  }

	  if ($_POST['password'] == $password && empty($passwordhash)) {
      $isPasswordCorrect = true;
    }

	  if ($isPasswordCorrect) {
      session_regenerate_id(true);
      $_SESSION[$session_key] = true;
      if (!empty($passwordhash)) {
        $_SESSION[$session_key . 'hash'] = $passwordhash;
      }
      if (!empty($allowReadOnlyView)) {
        $_SESSION[$session_key . 'allowReadOnlyView'] = 1;
      }
      // 保留当前请求路径与查询参数，避免只读页验证后跳回编辑页。
      redirect(server_value('REQUEST_URI', request_uri_path()));
	  }
  }

  if (isset($_SESSION[$session_key])) {
    if ($_SESSION[$session_key]) {
      return;
    }
  }

  require $form;
  exit;
}

require_once 'modules/common.php';
