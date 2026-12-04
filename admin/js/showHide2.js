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