(() => {
    if (typeof Quill !== 'function') return;

    for (const field of document.querySelectorAll('[data-description-field]')) {
        const input = field.querySelector('textarea');
        const editor = field.querySelector('[data-description-editor]');
        const template = field.querySelector('template');
        const quill = new Quill(editor.querySelector('[data-description-surface]'), {
            theme: 'snow',
            formats: ['bold', 'italic', 'list', 'link'],
            modules: {
                toolbar: [['bold', 'italic'], [{ list: 'ordered' }, { list: 'bullet' }], ['link', 'clean']],
            },
        });
        quill.root.setAttribute('aria-labelledby', field.querySelector('label').id);
        quill.root.setAttribute('role', 'textbox');
        quill.root.setAttribute('aria-multiline', 'true');
        if (input.value.startsWith('<!-- dg:rich -->')) {
            quill.clipboard.dangerouslyPasteHTML(template.innerHTML);
        } else {
            quill.setText(input.value);
        }
        quill.on('text-change', () => {
            input.value = quill.getText().trim() === '' ? '' : '<!-- dg:rich -->' + quill.getSemanticHTML();
        });
        field.querySelector('label').addEventListener('click', () => quill.focus());
        input.hidden = true;
        editor.hidden = false;
    }
})();
