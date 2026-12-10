// Confirmação antes de ações destrutivas: <form data-confirmar="Mensagem">
document.addEventListener('submit', (event) => {
    const mensagem = event.target.dataset.confirmar;

    if (mensagem && !window.confirm(mensagem)) {
        event.preventDefault();
    }
});

// Menu em telas pequenas.
document.querySelector('[data-abrir-menu]')?.addEventListener('click', () => {
    document.querySelector('[data-menu]').classList.toggle('hidden');
});

// Na saída, sugere o setor de quem está retirando.
document.querySelector('[data-retirante]')?.addEventListener('change', (event) => {
    const setor = event.target.selectedOptions[0]?.dataset.setor;

    if (setor) {
        document.querySelector('[data-setor-destino]').value = setor;
    }
});
