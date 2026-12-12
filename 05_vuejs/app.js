function emptyNote() {
    return { title: '', text: '', category: 'Личное', priority: 'Обычный', pinned: false };
}

function localNotes(method, note) {
    const notes = JSON.parse(localStorage.getItem('notes') ?? '[]');
    if (!Array.isArray(notes)) throw new Error();
    if (method === 'GET') return notes;

    if (method === 'POST') {
        notes.unshift({ ...note, id: crypto.randomUUID() });
    } else {
        const index = notes.findIndex(item => item.id === note.id);
        if (index === -1) throw new Error();
        if (method === 'PUT') notes[index] = note;
        if (method === 'DELETE') notes.splice(index, 1);
    }
    localStorage.setItem('notes', JSON.stringify(notes));
    return notes;
}

async function serverNotes(method, note) {
    const url = note?.id ? 'api.php?id=' + note.id : 'api.php';
    const response = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: method === 'POST' || method === 'PUT' ? JSON.stringify(note) : undefined
    });
    if (!response.ok) throw new Error();
    return response.json();
}

Vue.createApp({
    data() {
        return {
            server: document.querySelector('#app').dataset.storage === 'server',
            notes: [],
            draft: emptyNote(),
            loaded: false,
            busy: false,
            error: ''
        };
    },
    computed: {
        sortedNotes() {
            return [...this.notes].sort((a, b) => b.pinned - a.pinned);
        }
    },
    mounted() {
        this.update('GET');
    },
    methods: {
        async update(method, note) {
            this.busy = true;
            this.error = '';
            try {
                this.notes = this.server ? await serverNotes(method, note) : localNotes(method, note);
                this.loaded = true;
                if (method !== 'DELETE' || this.draft.id === note.id) this.reset();
            } catch {
                this.error = this.loaded
                    ? 'Не удалось сохранить изменения. Попробуйте ещё раз.'
                    : 'Не удалось загрузить заметки. Обновите страницу.';
            } finally {
                this.busy = false;
            }
        },
        save() {
            const note = { ...this.draft, title: this.draft.title.trim(), text: this.draft.text.trim() };
            if (!note.title || !note.text) {
                this.error = 'Введите заголовок и текст заметки.';
                return;
            }
            this.update(note.id ? 'PUT' : 'POST', note);
        },
        edit(note) {
            this.draft = { ...note };
            this.error = '';
            this.$refs.title.focus();
        },
        reset() {
            this.draft = emptyNote();
            this.error = '';
        },
        remove(note) {
            if (confirm('Удалить заметку «' + note.title + '»?')) this.update('DELETE', note);
        }
    }
}).mount('#app');
