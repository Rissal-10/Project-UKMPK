@props(['value' => ''])

<div
        class="rich-editor-wrap"
        data-upload-url="{{ route('admin.articles.content-images.store') }}"
        data-csrf="{{ csrf_token() }}"
    >
    {{-- Isi HTML harus tidak di-escape agar Quill & POST mengirim markup asli (konten sudah disanitasi saat simpan). --}}
    <textarea id="content" name="content" class="sr-only" aria-hidden="true" tabindex="-1">{!! old('content', $value) !!}</textarea>
    <div class="overflow-hidden rounded-lg border border-gray-300 bg-white focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
        <div id="quill-editor" class="min-h-[280px] text-base text-gray-900"></div>
    </div>
    <p class="mt-2 text-sm text-gray-500">
        Toolbar: <strong>ukuran font</strong> (11–12px untuk sumber/keterangan gambar), tebal, miring, garis bawah, list, tautan, dan <strong>gambar</strong> (ikon foto). Untuk YouTube, paste link di baris terpisah. Gambar: JPEG/PNG/GIF/WebP, maks. 2MB.
    </p>
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
        <style>
            .rich-editor-wrap .ql-toolbar.ql-snow {
                border: 0;
                border-bottom: 1px solid #e5e7eb;
                background: #f9fafb;
            }
            .rich-editor-wrap .ql-container.ql-snow { border: 0; font-family: inherit; }
            .rich-editor-wrap .ql-editor { min-height: 260px; line-height: 1.75; }
            .ql-snow .ql-picker.ql-size .ql-picker-label::before,
            .ql-snow .ql-picker.ql-size .ql-picker-item::before { content: 'Normal (16px)'; }
            .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="11px"]::before,
            .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="11px"]::before { content: '11px · Sumber/kredit'; }
            .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="12px"]::before,
            .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="12px"]::before { content: '12px · Keterangan'; }
            .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="14px"]::before,
            .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="14px"]::before { content: '14px'; }
            .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="18px"]::before,
            .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="18px"]::before { content: '18px'; }
            .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="20px"]::before,
            .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="20px"]::before { content: '20px'; }
            .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="24px"]::before,
            .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="24px"]::before { content: '24px'; }
        </style>
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
        @vite('resources/js/admin-rich-editor.js')
        <script>
            document.getElementById('article-form')?.addEventListener('submit', function () {
                const quill = window.__ukmpkQuill;
                const textarea = document.getElementById('content');
                if (!quill || !textarea) {
                    return;
                }
                const html = quill.root.innerHTML;
                const plain = quill.getText().trim();
                const hasImage = /<img\b/i.test(html);
                if ((plain !== '' || hasImage) && html !== '<p><br></p>') {
                    textarea.value = html;
                }
            }, true);
        </script>
    @endpush
@endonce
