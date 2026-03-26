var accessSettingsPending = false;
var pendingAccessPassword = '';
var pendingAllowReadOnlyView = null;
var pendingRemovePassword = '';

function passwordField() {
  return document.getElementById("notepwd");
}

function allowReadOnlyField() {
  return document.getElementById("allowReadOnlyView");
}

function passwordMessage() {
  return document.getElementById("pwdMessage");
}

function removePasswordContainer() {
  return document.getElementById("removePassword");
}

function markAccessSettingsPending() {
  accessSettingsPending = true;
}

function setPendingAccessSettings(passwordValue, allowReadOnlyValue, removePasswordValue) {
  pendingAccessPassword = passwordValue || '';
  pendingAllowReadOnlyView = (typeof allowReadOnlyValue === "boolean") ? allowReadOnlyValue : null;
  pendingRemovePassword = removePasswordValue || '';
  markAccessSettingsPending();
}

function clearPendingAccessSettings() {
  accessSettingsPending = false;
  pendingAccessPassword = '';
  pendingAllowReadOnlyView = null;
  pendingRemovePassword = '';
}

function handleAccessSettingsSaveSuccess() {
  var removePassword = removePasswordContainer();
  var allowReadOnlyView = allowReadOnlyField();

  if (pendingAllowReadOnlyView !== null && allowReadOnlyView) {
    allowReadOnlyView.checked = pendingAllowReadOnlyView;
  }

  if (removePassword) {
    var hasPassword = removePassword.style.display !== "none";
    if (pendingRemovePassword === "1") {
      hasPassword = false;
    }
    if (!isEmpty(pendingAccessPassword)) {
      hasPassword = true;
    }
    removePassword.style.display = hasPassword ? "inline" : "none";
  }

  clearPendingAccessSettings();
}

function passwordRequest_Add(requestToSend) {
  var notepwd = passwordField();
  var allowReadOnlyView = allowReadOnlyField();
  var notepwdValue = accessSettingsPending ? pendingAccessPassword : (notepwd ? notepwd.value : '');
  var allowReadOnlyValue = accessSettingsPending && pendingAllowReadOnlyView !== null
    ? pendingAllowReadOnlyView
    : !!(allowReadOnlyView && allowReadOnlyView.checked);

  if (!isEmpty(notepwdValue)) {
    requestToSend = requestToSend + '&notepwd=' + encodeURIComponent(notepwdValue);
  }

  if (allowReadOnlyValue) {
    requestToSend = requestToSend + '&allowReadOnlyView=1';
  }

  if (accessSettingsPending) {
    requestToSend = requestToSend + '&saveAccessSettings=1';
  }

  return requestToSend;
}

function passwordRequest_Remove(requestToSend) {
  var removePassword = pendingRemovePassword;
  if (isEmpty(removePassword) && document.getElementById("hdnRemovePassword")) {
    removePassword = document.getElementById("hdnRemovePassword").value;
  }
  if (!isEmpty(removePassword)) {
    requestToSend = requestToSend + '&removePassword=' + encodeURIComponent(removePassword);
  }
  return requestToSend;
}

function metadataGet(requestToSend) {
  var notepwd = accessSettingsPending ? pendingAccessPassword : ((passwordField()) ? passwordField().value : '');
  if (!isEmpty(notepwd)) {
    requestToSend = requestToSend + '&metadataGet=1';
  }
  return requestToSend;
}

function isEmpty(value) {
  return (value == null || value.length === 0);
}

function passwordRemove() {
  var allowReadOnlyView = allowReadOnlyField();
  setPendingAccessSettings('', !!(allowReadOnlyView && allowReadOnlyView.checked), "1");
  document.getElementById("hdnRemovePassword").value = "1";
  uploadContent(true);
  toggleModal_Password();
  document.getElementById("hdnRemovePassword").value = "";
}

function submitPassword() {
  var notepwd = passwordField();
  var allowReadOnlyView = allowReadOnlyField();
  var pwdMessage = passwordMessage();

  setPendingAccessSettings(
    notepwd ? notepwd.value : '',
    !!(allowReadOnlyView && allowReadOnlyView.checked),
    ''
  );
  uploadContent(true);

  if (pwdMessage) {
    pwdMessage.innerHTML = "";
  }

  toggleModal_Password();
}

// 密码输入框是弹窗动态生成的，用事件代理兼容回车提交。
document.addEventListener("keyup", function(event) {
  if (event.target && event.target.id === "notepwd" && event.key === "Enter") {
    event.preventDefault();
    document.getElementById("submitpwd").click();
  }
});
