document.addEventListener("DOMContentLoaded", function () {
    const formRegistro = document.getElementById("formRegistro");

    if (formRegistro) {
        formRegistro.addEventListener("submit", function (e) {
            const password = formRegistro.querySelector("input[name='password']").value;

            if (password.length < 8) {
                e.preventDefault();
                alert("La contraseña debe tener mínimo 8 caracteres.");
            }
        });
    }
});
