// Pede confirmação antes de enviar formulários marcados com data-confirm (ex.: excluir).
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

// Validação no navegador: o campo com data-confirma precisa ser igual ao campo indicado.
document.querySelectorAll('[data-confirma]').forEach((campo) => {
    const original = document.getElementById(campo.dataset.confirma);
    if (!original) return;

    const validar = () => {
        campo.setCustomValidity(campo.value === original.value ? '' : 'As senhas não conferem.');
    };
    campo.addEventListener('input', validar);
    original.addEventListener('input', validar);
});
