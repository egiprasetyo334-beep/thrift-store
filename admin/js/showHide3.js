function showHide() {
  var x = document.getElementById("inputPasswordConfirm");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}