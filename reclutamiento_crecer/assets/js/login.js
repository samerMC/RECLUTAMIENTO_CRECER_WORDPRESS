document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('loginForm');

    if (!form) {
        return;
    }

    const correoInput = document.getElementById('correo');
    const passwordInput = document.getElementById('password');
    const correoError = document.getElementById('correoError');
    const passwordError = document.getElementById('passwordError');
    const togglePassword = document.getElementById('togglePassword');

    form.addEventListener('submit', function (event) {
        let isValid = true;

        correoError.textContent = '';
        passwordError.textContent = '';

        if (!correoInput.value.trim()) {
            correoError.textContent = 'El correo es obligatorio.';
            isValid = false;
        } else if (!validarCorreo(correoInput.value.trim())) {
            correoError.textContent = 'Ingrese un correo válido.';
            isValid = false;
        }

        if (!passwordInput.value.trim()) {
            passwordError.textContent = 'La contraseña es obligatoria.';
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();
        }
    });

    if (togglePassword) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });
    }

    function validarCorreo(correo) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(correo);
    }
});