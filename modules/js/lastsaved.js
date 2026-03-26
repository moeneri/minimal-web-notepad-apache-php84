function lastUpdated(responseText) {
  var selector = document.getElementById('savedStatus');
  if (!selector) {
    return;
  }

  if (responseText.search("error") !== -1) {
    selector.setAttribute('datetime', '');
    document.getElementById("savedStatus").innerHTML = "保存失败，请点击“保存”重试";
    return;
  }

  if (responseText.search("deleted") !== -1) {
    selector.setAttribute('datetime', '');
    document.getElementById("savedStatus").innerHTML = "笔记已删除";
    return;
  }

  var now = new Date();
  var saved = ('0' + now.getHours()).slice(-2) + ':' + ('0' + now.getMinutes()).slice(-2) + ':' + ('0' + now.getSeconds()).slice(-2);
  selector.setAttribute('datetime', now.getTime());
  document.getElementById("savedStatus").innerHTML = lastText() + saved;
}

function lastSaved() {
  var selector = document.getElementById('savedStatus');
  if (!selector) {
    return;
  }

  var lastSave = selector.getAttribute("datetime");
  if (lastSave) {
    var result = lastSave;
    if (isNaN(lastSave)) {
      var myDate = new Date(lastSave);
      result = myDate.getTime();
    }
    var savedStatus = lastText() + ago(result) + '前';
    if (savedStatus != document.getElementById("savedStatus").innerHTML) {
      document.getElementById("savedStatus").innerHTML = savedStatus;
    }
  }
}

function lastText() {
  var w = Math.max(document.documentElement.clientWidth, window.innerWidth || 0);
  var lastSavedText = "上次保存：";
  if (w < 600) {
    lastSavedText = "已保存：";
  }
  return lastSavedText;
}
