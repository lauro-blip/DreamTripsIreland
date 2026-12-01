// Admin helpers: confirm prompts and drag-and-drop row ordering. No framework needed.
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

document.querySelectorAll('[data-sortable]').forEach((tbody) => {
    let dragged = null;
    const save = document.querySelector(tbody.dataset.sortable);
    tbody.querySelectorAll('tr').forEach((row) => {
        row.draggable = true;
        row.addEventListener('dragstart', () => { dragged = row; row.classList.add('is-dragging'); });
        row.addEventListener('dragend', () => { row.classList.remove('is-dragging'); dragged = null; });
        row.addEventListener('dragover', (e) => {
            e.preventDefault();
            if (!dragged || dragged === row) return;
            const r = row.getBoundingClientRect();
            row.parentNode.insertBefore(dragged, e.clientY > r.top + r.height / 2 ? row.nextSibling : row);
            if (save) save.hidden = false;
        });
    });
    if (save) {
        save.addEventListener('submit', () => {
            save.querySelectorAll('input[name="order[]"]').forEach((i) => i.remove());
            tbody.querySelectorAll('tr[data-id]').forEach((row) => {
                const i = document.createElement('input');
                i.type = 'hidden'; i.name = 'order[]'; i.value = row.dataset.id;
                save.appendChild(i);
            });
        });
    }
});

// keyboard-accessible reorder: move buttons
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-move]');
    if (!btn) return;
    const row = btn.closest('tr');
    const sib = btn.dataset.move === 'up' ? row.previousElementSibling : row.nextElementSibling;
    if (!sib) return;
    btn.dataset.move === 'up' ? row.parentNode.insertBefore(row, sib) : row.parentNode.insertBefore(sib, row);
    btn.focus();
    const tbody = row.closest('[data-sortable]');
    const save = tbody && document.querySelector(tbody.dataset.sortable);
    if (save) save.hidden = false;
});
