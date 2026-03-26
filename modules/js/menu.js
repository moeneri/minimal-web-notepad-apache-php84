// 移动端菜单展开/收起逻辑。
function navbarResponsive() {
  var x = document.getElementById("navbar");
  if (x.className === "navbar") {
    x.className += " responsive";
  } else {
    x.className = "navbar";
  }
}

var menuButton = document.getElementById("menuButton");

function windowOnClick_navbar(event) {
  // 点击菜单外部时，自动收起响应式导航栏。
  if (event.target.id !== "menuButton") {
    var el = document.getElementById('navbar');
    if (el.className.indexOf('responsive') > -1) {
      el.className = 'navbar';
    }
  }
}

window.addEventListener("click", windowOnClick_navbar);

function downloadFile() {
  var link = document.createElement("a");
  var content = document.getElementById('content').value;
  link.href = "data:application/txt," + encodeURIComponent(content);
  link.download = "笔记_" + document.title + ".txt";
  link.dispatchEvent(new MouseEvent('click', {
    bubbles: true,
    cancelable: true,
    view: window
  }));
}

function toggleMonospace(linkObject) {
  var x = document.getElementById("content");
  linkObject.innerHTML = (linkObject.innerHTML == '等宽') ? '常规' : '等宽';
  if (x.style.fontFamily == "monospace") {
    x.style.fontFamily = "sans-serif";
  } else {
    x.style.fontFamily = "monospace";
  }
}

function deleteFile() {
  var confirmed = confirm("确定要删除这条笔记吗？");
  if (confirmed === true) {
    document.getElementById('content').value = '';
    uploadContent(true);
    alert('笔记已删除');
    var url = window.location.href;
    window.location.href = url.substring(0, url.lastIndexOf('/'));
  }
}
