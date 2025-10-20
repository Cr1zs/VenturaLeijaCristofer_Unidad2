// js/seguridad.js

document.addEventListener('DOMContentLoaded', function () {
    const formularios = document.querySelectorAll('form');
    formularios.forEach(form => {
        form.addEventListener('submit', function (e) {
            const campos = form.querySelectorAll('input[required], textarea[required]');
            for (let campo of campos) {
                if (!campo.value.trim()) {
                    alert('Por favor, completa todos los campos obligatorios.');
                    e.preventDefault();
                    return false;
                }
            }
        });
    });
});
