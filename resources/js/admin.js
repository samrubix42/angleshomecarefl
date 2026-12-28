import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

/*
 * Admin UI uses Alpine (bundled with Livewire) inline in the Blade views.
 */

// TinyMCE is self-hosted in public/tinymce and only loaded on pages that use the editor.
let tinymceLoading = null;

const loadTinymce = (baseUrl) => {
    if (window.tinymce) return Promise.resolve(window.tinymce);

    tinymceLoading ??= new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = `${baseUrl}/tinymce.min.js`;
        script.onload = () => resolve(window.tinymce);
        script.onerror = () => {
            tinymceLoading = null;
            reject(new Error('Could not load the TinyMCE editor.'));
        };
        document.head.appendChild(script);
    });

    return tinymceLoading;
};

// Rich text editor bound to a Livewire property:
// <div wire:ignore x-data="richEditor('description', '{{ asset('tinymce') }}')"><textarea x-ref="textarea"></textarea></div>
Alpine.data('richEditor', (property, baseUrl) => ({
    editor: null,
    failed: false,

    async init() {
        try {
            await loadTinymce(baseUrl);
        } catch {
            this.failed = true;
            return;
        }

        // Drop editors left behind by earlier wire:navigate visits (their textarea is gone).
        window.tinymce.get()
            .filter((ed) => !ed.getElement()?.isConnected)
            .forEach((ed) => window.tinymce.remove(ed));

        const [editor] = await window.tinymce.init({
            target: this.$refs.textarea,
            base_url: baseUrl,
            suffix: '.min',
            height: 460,
            menubar: false,
            branding: false,
            promotion: false,
            plugins: 'advlist autolink lists link charmap searchreplace visualblocks code fullscreen table wordcount',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link table | alignleft aligncenter alignright | removeformat | code fullscreen',
            block_formats: 'Paragraph=p; Heading=h2; Subheading=h3; Small heading=h4',
            content_style: 'body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; font-size: 15px; line-height: 1.6; color: #334155; }',
            setup: (ed) => {
                ed.on('init', () => ed.setContent(this.$wire.get(property) ?? ''));
                // Deferred update: sent to the server with the next form submit.
                ed.on('change input undo redo', () => this.$wire.set(property, ed.getContent(), false));
            },
        });

        // The page may have been left (wire:navigate) while the editor was loading.
        if (!this.$el.isConnected) {
            window.tinymce.remove(editor);
            return;
        }

        this.editor = editor;
    },

    destroy() {
        // Unregister from TinyMCE too, so editors don't pile up across wire:navigate visits.
        if (this.editor) window.tinymce?.remove(this.editor);
        this.editor = null;
    },
}));

// Confirmation modal (one instance in the admin layout). Open it from any button with:
// @click="$dispatch('confirm', { title: '…', message: '…', confirmText: 'Delete', action: () => $wire.delete() })"
Alpine.data('confirmDialog', () => ({
    title: '',
    message: '',
    confirmText: 'Delete',
    action: null,
    busy: false,

    ask({ title = 'Are you sure?', message = '', confirmText = 'Delete', action = null } = {}) {
        Object.assign(this, { title, message, confirmText, action, busy: false });
        this.$refs.dialog.showModal();
        this.$nextTick(() => this.$refs.cancel.focus());
    },

    cancel() {
        if (!this.busy) this.$refs.dialog.close();
    },

    async confirm() {
        this.busy = true;

        try {
            await this.action?.();
        } finally {
            this.busy = false;
            this.$refs.dialog.close();
        }
    },
}));

Livewire.start();
