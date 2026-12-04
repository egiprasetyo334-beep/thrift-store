
// function showHide() {
//   var x = document.getElementById("inputPassword");
//   let y = document.getElementById("toggle-password");
//   if (x.type === "password") {
//     x.type = "text";
//     y.classList.remove('fa-eye-slash').classList.add('fa-eye');
//   } else {
//     x.type = "password";
//     y.classList.remove('fa-eye').classList.add('fa-eye-slash');
//   }
// }

function showHide() {
  var x = document.getElementById("inputPassword");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}

// function showHide() {
//   var x = document.getElementById("inputPassword");
//   if (x.type === "password") {
//     x.type = "text";
//   } else {
//     x.type = "password";
//   }
// }


// $(document).ready(function() {
//   $('#toggle-password').click(function() {
//     const passwordField = $('#inputPassword');
//     const passwordFieldType = passwordField.attr('type');
//     const eyeIcon = $(this);

//     if(passwordFieldType === 'password') {
//       passwordField.attr('type', 'text');
//       eyeIcon.removeClass('fa-eye-slash').addClass('fa-eye');
//     } else {
//       passwordField.attr('type', 'password');
//       eyeIcon.removeClass('fa-eye').addClass('fa-eye-slash');
//     }
//   });
// });