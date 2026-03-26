function setSaveButtonLabel(label) {
  var saveButton = document.getElementById('saveButton');
  if (saveButton) {
    saveButton.textContent = label;
  }
}

function requiresPassword(responseText) {
  return responseText.search("Invalid password") !== -1
    || responseText.search("密码不正确") !== -1
    || responseText.search("请输入访问密码") !== -1;
}

function refreshPrintable(text) {
  printable.textContent = text;

  if (document.getElementById("contentWithLinks")) {
    document.getElementById("contentWithLinks").innerHTML = linkify(printable.innerHTML).replace(/\r\n|\r|\n/g, "<br />");
  }
}

function scheduleUpload(delay, force) {
  if (force) {
    forceUploadPending = true;
  }

  if (uploadTimer) {
    clearTimeout(uploadTimer);
  }

  uploadTimer = setTimeout(function() {
    var shouldForce = forceUploadPending;
    forceUploadPending = false;
    uploadContent(shouldForce);
  }, delay);
}

function uploadContent(force) {
  force = !!force;
  var temp = textarea.value;

  if (uploadInFlight) {
    if (force || content !== temp) {
      forceUploadPending = forceUploadPending || force;
      scheduleUpload(300, false);
    }
    return;
  }

  if (content === temp && !force) {
    scheduleUpload(1000, false);
    if (typeof lastSaved === "function") {
      lastSaved();
    }
    return;
  }

  var request = new XMLHttpRequest();
  uploadInFlight = true;
  setSaveButtonLabel('保存中...');
  request.open('POST', window.location.href, true);
  request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');

  request.onreadystatechange = function() {
    if (this.readyState === 4 && requiresPassword(this.responseText)) {
      location.reload();
    }
  };

  request.onload = function() {
    var responseText = request.responseText || '';
    var saveSucceeded = request.status >= 200
      && request.status < 300
      && responseText.search("error") === -1
      && !requiresPassword(responseText)
      && (responseText.search("saved") !== -1 || responseText.search("deleted") !== -1);

    uploadInFlight = false;

    if (saveSucceeded) {
      content = temp;
      if (typeof handleAccessSettingsSaveSuccess === "function") {
        handleAccessSettingsSaveSuccess();
      }
    }

    if (typeof lastUpdated === "function") {
      lastUpdated(saveSucceeded ? responseText : 'error');
    }

    setSaveButtonLabel(saveSucceeded ? '保存' : '重试保存');
    scheduleUpload(saveSucceeded ? 1500 : 1000, !saveSucceeded);
  };

  request.onerror = function() {
    uploadInFlight = false;
    setSaveButtonLabel('重试保存');
    if (typeof lastUpdated === "function") {
      lastUpdated('error');
    }
    scheduleUpload(1000, true);
  };

  var requestToSend = 'text=' + encodeURIComponent(temp);
  if (csrfToken) {
    requestToSend += '&csrf_token=' + encodeURIComponent(csrfToken);
  }
  if (typeof passwordRequest_Add === "function") {
    requestToSend = passwordRequest_Add(requestToSend);
  }
  if (typeof passwordRequest_Remove === "function") {
    requestToSend = passwordRequest_Remove(requestToSend);
  }

  request.send(requestToSend);
  refreshPrintable(temp);
}

function manualSave() {
  if (uploadInFlight) {
    forceUploadPending = true;
    setSaveButtonLabel('保存中...');
    return false;
  }

  uploadContent(true);
  return false;
}

var textarea = document.getElementById('content');
var printable = document.getElementById('printable');
var content = textarea.value;
var csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
var csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';
var uploadInFlight = false;
var forceUploadPending = false;
var uploadTimer = null;

refreshPrintable(content);

// 让 Tab 键可以在文本框中插入缩进。
textarea.onkeydown = function(e) {
  if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
    e.preventDefault();
    manualSave();
    return;
  }

  if (e.keyCode === 9 || e.which === 9) {
    e.preventDefault();
    var s = this.selectionStart;
    this.value = this.value.substring(0, this.selectionStart) + '\t' + this.value.substring(this.selectionEnd);
    this.selectionEnd = s + 1;
  }
};

textarea.focus();
setSaveButtonLabel('保存');
uploadContent(false);
