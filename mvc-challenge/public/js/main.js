document.querySelectorAll('.btn-delete').forEach((btn) => {
    btn.addEventListener('click', (e) => {
        const confirmed = confirm('Tem certeza que deseja remover este usuário?');
        if (!confirmed) e.preventDefault();
    });
});