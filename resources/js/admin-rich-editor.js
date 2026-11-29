function decodeTextareaHtmlIfEscaped(raw) {
    const text = String(raw ?? '').trim();
    if (text === '') {
        return '';
    }

    if (text.includes('<') || !text.includes('&lt;')) {
        return text;
    }

    const el = document.createElement('textarea');
    el.innerHTML = text;

    return el.value;
}

function syncContentFromQuill(quill, textarea) {
    const html = quill.root.innerHTML;
    const plain = quill.getText().trim();
    const hasImage = /<img\b/i.test(html);

    if ((plain === '' && !hasImage) || html === '<p><br></p>') {
        textarea.value = '';
        return '';
    }

    textarea.value = html;
    return plain;
}

function bindImageUpload(quill, editorEl) {
    const wrap = editorEl.closest('.rich-editor-wrap');
    if (!wrap) {
        return;
    }

    const uploadUrl = wrap.dataset.uploadUrl;
    const csrf = wrap.dataset.csrf;

    if (!uploadUrl || !csrf) {
        return;
    }

    const toolbar = quill.getModule('toolbar');
    toolbar.addHandler('image', () => {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/jpeg,image/png,image/gif,image/webp';
        input.onchange = async () => {
            const file = input.files?.[0];
            if (!file) {
                return;
            }

            const range = quill.getSelection(true);
            const index = range ? range.index : quill.getLength();

            const formData = new FormData();
            formData.append('image', file);

            try {
                const response = await fetch(uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        Accept: 'application/json',
                    },
                    body: formData,
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    throw new Error('upload failed');
                }

                const data = await response.json();
                if (!data?.url) {
                    throw new Error('invalid response');
                }

                quill.insertEmbed(index, 'image', data.url);
                quill.setSelection(index + 1);
                syncContentFromQuill(quill, document.getElementById('content'));
            } catch {
                alert('Gagal mengunggah gambar. Format JPEG/PNG/GIF/WebP, maksimal 2MB.');
            }
        };
        input.click();
    });
}

function loadInitialIntoQuill(quill, html) {
    const initial = String(html ?? '').trim().replace(/﻿/g, '');
    quill.setText('');

    if (initial === '') {
        return;
    }

    if (/<[^>]+>/.test(initial)) {
        const delta = quill.clipboard.convert({ html: initial });
        quill.setContents(delta, 'silent');
    } else {
        quill.setText(initial);
    }
}

function initUkmpkRichEditor() {
    const textarea = document.getElementById('content');
    const editorEl = document.getElementById('quill-editor');
    const form = document.getElementById('article-form');

    if (!textarea || !editorEl || !form || typeof window.Quill === 'undefined') {
        return false;
    }

    if (editorEl.dataset.quillReady === '1') {
        return true;
    }

    try {
        const Size = Quill.import('attributors/style/size');
        Size.whitelist = ['11px', '12px', '14px', '16px', '18px', '20px', '24px'];
        Quill.register(Size, true);
    } catch (error) {
        console.warn('Quill size attributor tidak tersedia:', error);
    }

    const quill = new Quill(editorEl, {
        theme: 'snow',
        placeholder: 'Tulis isi artikel di sini…',
        modules: {
            toolbar: [
                [{ size: ['11px', '12px', '14px', false, '18px', '20px', '24px'] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'image'],
                ['clean'],
            ],
        },
    });

    bindImageUpload(quill, editorEl);

    const initial = decodeTextareaHtmlIfEscaped(textarea.value);
    textarea.value = initial;
    loadInitialIntoQuill(quill, initial);
    syncContentFromQuill(quill, textarea);

    editorEl.dataset.quillReady = '1';
    window.__ukmpkQuill = quill;

    quill.on('text-change', () => syncContentFromQuill(quill, textarea));

    form.addEventListener(
        'submit',
        (event) => {
            syncContentFromQuill(quill, textarea);
            const plain = quill.getText().trim();
            const hasImage = /<img\b/i.test(quill.root.innerHTML);

            if (plain.length < 10 && !hasImage) {
                event.preventDefault();
                alert('Isi artikel minimal 10 karakter (atau sisipkan gambar).');
                editorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                quill.focus();
            }
        },
        true
    );

    return true;
}

function tryInitUkmpkRichEditor(attempt = 0) {
    if (initUkmpkRichEditor()) {
        return;
    }

    if (attempt < 60) {
        window.setTimeout(() => tryInitUkmpkRichEditor(attempt + 1), 100);
    }
}

function runWhenDomReady(callback) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
}

runWhenDomReady(() => tryInitUkmpkRichEditor());
