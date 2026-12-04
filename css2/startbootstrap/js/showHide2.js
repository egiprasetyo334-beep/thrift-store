const passwordInput = document.getElementById('inputPassword');
const togglePassword = document.getElementById('toggle-password');

togglePassword.addEventListener('click', function () {
    // Periksa tipe input
    const type = passwordInput.getAttribute('type');

    if (type === 'password') {
        passwordInput.setAttribute('type', 'text');
        // Ganti ikon mata menjadi slash
        this.classList.remove('fa-eye');
        this.classList.add('fa-eye-slash');
    } else {
        passwordInput.setAttribute('type', 'password');
        // Ganti ikon mata menjadi normal
        this.classList.remove('fa-eye-slash');
        this.classList.add('fa-eye');
    }
});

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