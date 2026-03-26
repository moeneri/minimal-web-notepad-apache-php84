function copyToClipboard(elementId) {
  var aux = document.createElement("textarea");

  if (elementId == 'copyURL') {
    aux.value = window.location.href;
  } else if (elementId == 'copyURLViewOnly') {
    aux.value = window.location.href + '?view';
  } else {
    aux.value = document.getElementById(elementId).innerHTML;
  }

  document.body.appendChild(aux);
  aux.select();
  document.execCommand("copy");
  document.body.removeChild(aux);

  document.getElementById("copyMessage").innerHTML = "<br>已复制";
}
