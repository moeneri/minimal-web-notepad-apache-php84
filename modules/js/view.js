function linkify(inputText) {
  var replacedText, replacePattern1, replacePattern2, replacePattern3;

  // 把 http://、https://、ftp:// 开头的地址转换成可点击链接。
  replacePattern1 = /(\b(https?|ftp):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/gim;
  replacedText = inputText.replace(replacePattern1, '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>');

  // 把 www. 开头但未包含协议的地址补成可点击链接。
  replacePattern2 = /(^|[^\/])(www\.[\S]+(\b|$))/gim;
  replacedText = replacedText.replace(replacePattern2, '$1<a href="http://$2" target="_blank" rel="noopener noreferrer">$2</a>');

  // 把邮箱地址转换为 mailto 链接。
  replacePattern3 = /(([a-zA-Z0-9\-\_\.])+@[a-zA-Z\_]+?(\.[a-zA-Z]{2,6})+)/gim;
  replacedText = replacedText.replace(replacePattern3, '<a href="mailto:$1">$1</a>');

  return replacedText;
}

function createViewable(noBorder) {
  var newNode = document.createElement("div");
  newNode.id = "contentWithLinks";
  var referenceNode = document.getElementById("content");
  referenceNode.parentNode.insertBefore(newNode, referenceNode);
  document.getElementById("contentWithLinks").innerHTML = linkify(document.getElementById("printable").innerHTML).replace(/\r\n|\r|\n/g, "<br />");

  var element = document.getElementById("contentWithLinks");
  var name = "content wordwrap";
  var arr = element.className.split(" ");
  if (arr.indexOf(name) == -1) {
    element.className += " " + name;
  }
  if (noBorder) {
    element.style.border = 'none';
  }
}

function toggleView(linkObject) {
  if (typeof linkObject === 'string') {
    linkObject = document.getElementById(linkObject);
  }

  var x = document.getElementById("content");
  linkObject.innerHTML = (linkObject.innerHTML == '查看') ? '编辑' : '查看';
  if (x.style.display === "none") {
    x.style.display = "block";
    var element = document.getElementById("contentWithLinks");
    if (element) {
      element.parentNode.removeChild(element);
    }
  } else {
    x.style.display = "none";
    createViewable();
  }
}

function viewOnly() {
  var x = document.getElementById("content");
  x.style.display = "none";
  createViewable(true);
}

// 在查看模式下按 Esc 可以返回编辑模式；如果密码弹窗打开，则优先关闭弹窗。
document.onkeydown = function(evt) {
  evt = evt || window.event;
  if (evt.keyCode == 27) {
    var passwordModal = document.getElementById("password_modal");
    if (passwordModal && passwordModal.className == 'modal_password show-modal') {
      toggleModal_Password();
      return;
    }
    if (document.getElementById("content").style.display == "none") {
      toggleView(document.getElementById("a_view"));
    }
  }
};
