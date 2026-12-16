document.querySelector('.eye')?.addEventListener('click', function () {
    const field = document.querySelector('#password');
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    this.setAttribute('aria-pressed', String(show));
    this.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
});
document.querySelectorAll('[data-cat]').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-cat]').forEach(item => {
            item.classList.toggle('selected', item === button);
            item.setAttribute('aria-pressed', String(item === button));
        });
        document.querySelectorAll('#tabla tr[data-category]').forEach(row => {
            row.hidden = !!button.dataset.cat && row.dataset.category !== button.dataset.cat;
        });
    });
});
document.querySelectorAll('[data-step]').forEach(button => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('.stock-input');
        input.value = Math.max(0, Number(input.value) + Number(button.dataset.step));
    });
});
// Reutiliza las cabeceras de la tabla como etiquetas de las tarjetas en móvil.
document.querySelectorAll('.card-soft table:not(#tablaVenta)').forEach(table => {
    const titles = Array.from(table.querySelectorAll('thead th'), th => th.textContent.trim());
    if (titles.length < 4) return;
    table.classList.add('mobile-records');
    table.querySelectorAll('tbody tr').forEach(row => {
        Array.from(row.cells).forEach((cell, index) => {
            if (cell.colSpan === 1) cell.dataset.label = titles[index] || '';
        });
    });
});
