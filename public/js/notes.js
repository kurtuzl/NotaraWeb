/* Notara — small vanilla JS for modals, layouts and shortcuts. */
(() => {
    const $  = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
    const app = $('#app');

    const store = {
        get(key) { try { return localStorage.getItem(key); } catch { return null; } },
        set(key, val) { try { localStorage.setItem(key, val); } catch { /* ignore */ } },
    };

    /* ---------------- Modal helpers ---------------- */
    let lastFocus = null;

    function openModal(modal, focusSel) {
        lastFocus = document.activeElement;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        const target = focusSel ? $(focusSel, modal) : $('input:not([type=hidden]), textarea, button', modal);
        setTimeout(() => target && target.focus(), 80);
    }

    function closeModal(modal) {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        if (!$('.modal.is-open')) document.body.classList.remove('modal-open');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    $$('.modal').forEach(modal => {
        modal.addEventListener('click', e => {
            if (e.target.closest('[data-close]')) closeModal(modal);
        });
    });

    /* ---------------- Note modal (Add / Edit) ---------------- */
    const noteModal = $('#noteModal');
    const noteForm  = $('#noteForm');

    function setNoteColor(color) {
        noteForm.className = noteForm.className.replace(/note--\w+/, 'note--' + color);
        const radio = $(`input[name="color"][value="${color}"]`, noteForm);
        if (radio) radio.checked = true;
    }

    function openNote(note) {
        const editing = !!(note && note.id);
        noteForm.action = editing ? `${noteForm.dataset.baseUrl}/${note.id}` : noteForm.dataset.storeUrl;
        $('#noteMethod').value = editing ? 'PUT' : 'POST';
        $('#noteId').value = editing ? note.id : '';
        $('#noteModalLabel').textContent = editing ? 'Edit note' : 'New note';
        $('#noteSubmit').textContent = editing ? 'Save changes' : 'Create note';
        $('#noteTitle').value = (note && note.title) || '';
        $('#noteContent').value = (note && note.content) || '';
        $('#noteCategory').value = (note && note.category_id != null && note.category_id !== '')
            ? String(note.category_id)
            : (editing ? '' : (noteForm.dataset.defaultCategory || ''));
        $('#notePinned').checked = !!(note && note.is_pinned);
        setNoteColor((note && note.color) || 'white');

        const del = $('#noteDeleteBtn');
        del.hidden = !editing;
        if (editing) {
            del.dataset.delete = `${noteForm.dataset.baseUrl}/${note.id}`;
            del.dataset.deleteText = `“${note.title}” will be permanently deleted. This can't be undone.`;
        }
        openModal(noteModal, editing ? '#noteContent' : '#noteTitle');
    }

    noteForm.addEventListener('change', e => {
        if (e.target.name === 'color') setNoteColor(e.target.value);
    });

    // Ctrl/Cmd + Enter saves
    noteForm.addEventListener('keydown', e => {
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
            e.preventDefault();
            noteForm.requestSubmit();
        }
    });

    /* ---------------- Category modal ---------------- */
    const catModal = $('#categoryModal');
    const catForm  = $('#categoryForm');

    function openCategory(cat) {
        const editing = !!(cat && cat.id);
        catForm.action = editing ? `${catForm.dataset.baseUrl}/${cat.id}` : catForm.dataset.storeUrl;
        $('#categoryMethod').value = editing ? 'PUT' : 'POST';
        $('#categoryId').value = editing ? cat.id : '';
        $('#categoryModalLabel').textContent = editing ? 'Edit category' : 'New category';
        $('#categorySubmit').textContent = editing ? 'Save changes' : 'Create category';
        $('#categoryName').value = (cat && cat.name) || '';
        $('#categoryIcon').value = (cat && cat.icon) || '📁';
        openModal(catModal, '#categoryName');
    }

    $$('.emoji-pick').forEach(btn =>
        btn.addEventListener('click', () => { $('#categoryIcon').value = btn.dataset.emoji; })
    );

    /* ---------------- Delete confirmation ---------------- */
    const confirmModal = $('#confirmModal');

    function openConfirm(btn) {
        $('#confirmForm').action = btn.dataset.delete;
        $('#confirmTitle').textContent = btn.dataset.deleteTitle || 'Delete?';
        $('#confirmText').textContent = btn.dataset.deleteText || '';
        openModal(confirmModal, '.btn.ghost');
    }

    /* ---------------- Click delegation ---------------- */
    document.addEventListener('click', e => {
        const t = e.target;

        if (t.closest('[data-new-note]')) { openNote(null); return; }
        if (t.closest('[data-new-category]')) { openCategory(null); return; }

        const editCat = t.closest('[data-edit-category]');
        if (editCat) { openCategory(JSON.parse(editCat.dataset.editCategory)); return; }

        const del = t.closest('[data-delete]');
        if (del) { e.preventDefault(); openConfirm(del); return; }

        const card = t.closest('.note-card');
        if (card && !t.closest('.note-actions form')) {
            openNote(JSON.parse(card.dataset.note));
        }
    });

    // Enter on a focused card opens it
    document.addEventListener('keydown', e => {
        if (e.key === 'Enter' && e.target.classList && e.target.classList.contains('note-card')) {
            openNote(JSON.parse(e.target.dataset.note));
        }
    });

    /* ---------------- Keyboard shortcuts ---------------- */
    const searchInput = $('#searchInput');

    document.addEventListener('keydown', e => {
        const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName);
        const open = $('.modal.is-open');

        if (e.key === 'Escape' && open) { closeModal(open); return; }
        if (typing || open || e.ctrlKey || e.metaKey || e.altKey) return;

        if (e.key === 'n' || e.key === 'N') { e.preventDefault(); openNote(null); }
        if (e.key === '/') { e.preventDefault(); searchInput.focus(); searchInput.select(); }
    });

    /* ---------------- Live search (debounced) ---------------- */
    let searchTimer;
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            store.set('notes-search-focus', '1');
            $('#searchForm').submit();
        }, 450);
    });
    if (store.get('notes-search-focus') === '1') {
        store.set('notes-search-focus', '0');
        searchInput.focus();
        const len = searchInput.value.length;
        searchInput.setSelectionRange(len, len);
    }

    $$('[data-autosubmit]').forEach(el => el.addEventListener('change', () => el.form.submit()));

    /* ---------------- Layout switcher ---------------- */
    function setLayout(layout) {
        app.classList.remove('layout-masonry', 'layout-grid', 'layout-list');
        app.classList.add('layout-' + layout);
        $$('[data-layout]').forEach(b => b.classList.toggle('is-active', b.dataset.layout === layout));
        store.set('notes-layout', layout);
        markClipped();
    }
    $$('[data-layout]').forEach(b => b.addEventListener('click', () => setLayout(b.dataset.layout)));

    /* ---------------- Fade long notes ---------------- */
    function markClipped() {
        requestAnimationFrame(() => {
            $$('.note-card').forEach(card => {
                const body = $('.note-body', card);
                card.classList.toggle('is-clipped', body.scrollHeight > body.clientHeight + 2);
            });
        });
    }
    window.addEventListener('resize', markClipped);

    setLayout(store.get('notes-layout') || 'masonry');

    /* ---------------- Sidebar toggle ---------------- */
    const mobile = () => window.matchMedia('(max-width: 900px)').matches;

    if (store.get('notes-sidebar') === 'collapsed' && !mobile()) app.classList.add('sidebar-collapsed');

    $$('[data-toggle-sidebar]').forEach(btn => btn.addEventListener('click', e => {
        e.stopPropagation();
        if (mobile()) {
            app.classList.toggle('sidebar-open');
        } else {
            app.classList.toggle('sidebar-collapsed');
            store.set('notes-sidebar', app.classList.contains('sidebar-collapsed') ? 'collapsed' : 'open');
            setTimeout(markClipped, 320);
        }
    }));

    // On mobile, tapping outside the sidebar closes it
    document.addEventListener('click', e => {
        if (mobile() && app.classList.contains('sidebar-open') && !e.target.closest('#sidebar')) {
            app.classList.remove('sidebar-open');
        }
    });

    /* ---------------- Toast ---------------- */
    const toast = $('#toast');
    if (toast) {
        setTimeout(() => toast.classList.add('is-hiding'), 3200);
        setTimeout(() => toast.remove(), 3600);
    }

    /* ---------------- Re-open modal after validation error ---------------- */
    const reopen = window.NOTES_REOPEN;
    if (reopen) {
        if (reopen.form === 'note') openNote(reopen);
        if (reopen.form === 'category') openCategory(reopen);
    }
})();
