// Uma confirmação simples antes das exclusões dos três CRUDs.
document.querySelectorAll<HTMLFormElement>('form[data-confirmar]').forEach((formulario) => {
    formulario.addEventListener('submit', (evento: SubmitEvent): void => {
        const texto = formulario.dataset.confirmar ?? 'Confirmar exclusão?';
        if (!window.confirm(texto)) evento.preventDefault();
    });
});
