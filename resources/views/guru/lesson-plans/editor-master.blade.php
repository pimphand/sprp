<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Editor Master Plan: {{ $lessonPlan->subject->name ?? 'Mapel' }} Kelas {{ $lessonPlan->grade_level }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Fase {{ $lessonPlan->phase }} · Tahun Ajaran {{ $lessonPlan->academicYear->name ?? '-' }}
                </p>
            </div>
            <a href="{{ route('lesson-plans.show', $lessonPlan->id) }}"
               class="text-sm text-gray-600 hover:text-gray-900 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0 7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    @push('styles')
    <style>
        #paper-scroll-container {
            background-color: #e5e7eb;
            padding-bottom: 100px;
        }
        .spr-letter-page {
            width: 21cm;
            min-height: 29.7cm;
            padding: 2.54cm;
            margin: 0 auto 2rem auto;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            color: #000;
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            position: relative;
            overflow: visible;
        }
        .spr-letter-page table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1em;
        }
        .spr-letter-page table,
        .spr-letter-page th,
        .spr-letter-page td {
            border: 1px solid #000 !important;
        }
        .spr-letter-page th,
        .spr-letter-page td {
            padding: 4px 8px;
            vertical-align: top;
            text-align: left;
        }
        .spr-letter-page th {
            background-color: #f3f4f6;
            font-weight: bold;
            text-align: center;
        }
        .mce-content-body {
            min-height: 100% !important;
            outline: none !important;
        }
        .mce-content-body:focus {
            outline: none !important;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
    </style>
    @endpush

    @php
        $initialPages = $initialPages ?? [[
            'id' => 'p' . time(),
            'content' => $lessonPlan->document_content ?? '<p>Rangka Master Plan...</p>',
            'orientation' => 'portrait',
            'lineHeight' => '1.5',
        ]];
    @endphp

    {{-- TOOLBAR TINYMCE STICKY --}}
    <div id="sticky-toolbar-container" class="sticky top-0 z-40 w-full bg-white border-b shadow-sm min-h-[40px]"></div>

    <div x-data="masterPlanEditor({
            initialPages: {{ Js::from($initialPages) }},
            initialChecklist: {{ Js::from($checklist) }},
            saveUrl: '{{ route('lesson-plans.update-content', $lessonPlan->id) }}'
         })"
         class="flex flex-col lg:flex-row h-[calc(100vh-160px)] overflow-hidden bg-gray-100">

        {{-- SIDEBAR KIRI --}}
        <div class="relative flex-shrink-0">
            <div class="bg-white border-r w-80 h-full flex flex-col shadow-xl z-20">
                <div class="p-4 border-b bg-gray-50">
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Review Master Plan</h3>
                </div>

                <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
                    <form id="masterForm" method="POST" action="{{ route('lesson-plans.update-content', $lessonPlan->id) }}">
                        @csrf

                        <input type="hidden" name="document_content" id="final_content">
                        <input type="hidden" name="review_checklist" id="final_checklist">
                        <input type="hidden" name="action" id="form_action" value="draft">

                        <div class="mb-4 bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-800">
                            <p><strong>Petunjuk:</strong> Edit dokumen Master Plan di sebelah kanan, lalu centang poin checklist jika sudah sesuai.</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">
                                Kriteria Ketuntasan Minimal (KKM)
                            </label>
                            <input type="number" name="minimum_passing_score" min="0" max="100" step="0.1"
                                   value="{{ old('minimum_passing_score', $lessonPlan->minimum_passing_score ?? 75) }}"
                                   class="w-full rounded-md border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-[10px] text-gray-400 mt-1">Dipakai untuk ketuntasan modul di jurnal penilaian.</p>
                        </div>

                        {{-- CHECKLIST --}}
                        <div class="mb-6 space-y-3">
                            <template x-for="(item, index) in checklist" :key="index">
                                <label class="flex items-start gap-2 cursor-pointer p-2 rounded-lg border border-transparent hover:bg-gray-50 hover:border-gray-200 transition-all group">
                                    <input type="checkbox" x-model="item.reviewed"
                                           class="mt-0.5 rounded text-green-600 focus:ring-green-500 border-gray-400 cursor-pointer">
                                    <div class="flex-1">
                                        <span class="text-xs font-medium text-gray-700 group-hover:text-gray-900 block leading-tight" x-text="item.title"></span>
                                        <span class="text-[10px] text-green-600 font-semibold mt-1 block"
                                              x-show="item.reviewed" x-transition>
                                            ✔ Terverifikasi
                                        </span>
                                    </div>
                                </label>
                            </template>
                        </div>

                        {{-- PROGRESS BAR --}}
                        <div class="bg-gray-100 rounded-full h-2 mb-2 overflow-hidden shadow-inner">
                            <div class="bg-gradient-to-r from-green-400 to-green-600 h-2 rounded-full transition-all duration-700 ease-out"
                                 :style="'width: ' + progress + '%'"></div>
                        </div>
                        <div class="flex justify-between text-[10px] font-bold text-gray-600 mb-6">
                            <span>Progress Review</span>
                            <span x-text="Math.round(progress) + '%'"></span>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="space-y-3">
                            <button type="button" @click="submit('draft')"
                                    class="w-full py-2.5 px-4 rounded-lg text-xs font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 transition-colors">
                                Simpan Draft
                            </button>

                            <button type="button"
                                    @click="submit('submit_validation')"
                                    :disabled="progress < 100"
                                    class="w-full py-2.5 px-4 rounded-lg text-xs font-bold text-white shadow-md transition-all transform flex items-center justify-center gap-2"
                                    :class="progress < 100 ? 'bg-gray-400 cursor-not-allowed opacity-80' : 'bg-indigo-600 hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5'">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span x-text="progress < 100 ? 'Lengkapi Review Dulu' : 'Ajukan untuk Validasi'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- AREA EDITOR --}}
        <div class="flex-1 overflow-auto bg-gray-200 p-8 flex flex-col items-center gap-6" id="paper-scroll-container">
            <template x-for="(page, index) in pages" :key="page.id">
                <div class="relative group">
                    <div class="absolute top-0 -left-10 text-xs text-gray-400 font-bold" x-text="index + 1"></div>

                    <div :id="'page-' + page.id"
                         class="spr-letter-page bg-white shadow-lg relative flex flex-col transition-all"
                         @click="activePageId = page.id">
                        <div :id="'editor-' + page.id" class="flex-grow outline-none editor-content"></div>

                        <div class="absolute bottom-2 w-full text-center text-[10px] text-gray-300 select-none left-0">
                            Master Plan - Halaman <span x-text="index + 1"></span>
                        </div>
                    </div>

                    <button x-show="pages.length > 1"
                            @click="removePage(page.id)"
                            class="absolute top-2 -right-12 bg-red-100 text-red-600 p-2 rounded-full hover:bg-red-200 shadow opacity-0 group-hover:opacity-100 transition-opacity"
                            title="Hapus Halaman">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </template>

            <button @click="addPage()"
                    class="mb-20 px-4 py-2 bg-gray-300 text-gray-700 rounded-full text-sm font-bold hover:bg-gray-400 transition shadow">
                + Tambah Halaman Baru
            </button>
        </div>
    </div>

    @push('scripts')
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('masterPlanEditor', (config) => ({
                pages: config.initialPages || [],
                checklist: Array.isArray(config.initialChecklist) ? config.initialChecklist : [],
                activePageId: null,
                pxPerCm: 37.795,
                isMigrating: false,

                get progress() {
                    if (!this.checklist || this.checklist.length === 0) return 0;
                    const reviewedCount = this.checklist.filter(i => i.reviewed).length;
                    return (reviewedCount / this.checklist.length) * 100;
                },

                init() {
                    if (this.pages.length === 0) {
                        this.pages.push({
                            id: 'p' + Date.now(),
                            content: '<p>Rangka Master Plan...</p>',
                            orientation: 'portrait',
                            lineHeight: '1.5'
                        });
                    }

                    this.activePageId = this.pages[0].id;

                    this.$nextTick(() => {
                        this.pages.forEach(p => this.initEditor(p.id));
                        setTimeout(() => this.checkAllPagesForOverflow(), 800);
                    });
                },

                calculateSafeHeight() {
                    // A4: 29.7 cm, margin atas-bawah 2.54 cm (1 inch)
                    const safeCm = 29.7 - (2.54 * 2);
                    return safeCm * this.pxPerCm;
                },

                initEditor(id) {
                    if (tinymce.get('editor-' + id)) {
                        tinymce.remove('#editor-' + id);
                    }

                    const self = this;

                    tinymce.init({
                        selector: '#editor-' + id,
                        inline: true,
                        menubar: false,
                        fixed_toolbar_container: '#sticky-toolbar-container',
                        plugins: 'table lists link charmap autoresize',
                        toolbar: 'undo redo | fontfamily fontsize | bold italic underline | ' +
                                 'alignleft aligncenter alignright alignjustify | bullist numlist | table',

                        content_style: `
                            body { font-family: 'Times New Roman', serif; font-size: 12pt; }
                            table { border-collapse: collapse; width: 100%; }
                            th, td { border: 1px solid #000; padding: 4px 8px; }
                            th { background: #f3f4f6; text-align: center; }
                            p { margin: 0 0 0.5em 0; }
                        `,

                        setup: (editor) => {
                            editor.on('init', () => {
                                const page = self.pages.find(p => p.id === id);
                                if (page) editor.setContent(page.content);

                                const h = self.calculateSafeHeight();
                                const body = editor.getBody();
                                body.style.minHeight = h + 'px';
                                body.style.height = h + 'px';
                                body.style.overflowY = 'hidden';
                            });

                            let debounceTimer;
                            editor.on('keyup change input paste', () => {
                                clearTimeout(debounceTimer);
                                debounceTimer = setTimeout(() => {
                                    const page = self.pages.find(p => p.id === id);
                                    if (page) {
                                        page.content = editor.getContent();
                                        self.handleOverflow(id);
                                    }
                                }, 250);
                            });

                            editor.on('focus', () => {
                                self.activePageId = id;
                            });
                        }
                    });
                },

                async handleOverflow(pageId) {
                    if (this.isMigrating) return;

                    const pageIndex = this.pages.findIndex(p => p.id === pageId);
                    if (pageIndex === -1) return;

                    const editor = tinymce.get('editor-' + pageId);
                    if (!editor) return;

                    const body = editor.getBody();
                    const safeHeight = this.calculateSafeHeight();

                    if (body.scrollHeight <= safeHeight) return;

                    this.isMigrating = true;

                    const tempDiv = document.createElement('div');
                    let movedHtml = '';

                    while (body.scrollHeight > safeHeight && body.lastChild) {
                        const lastNode = body.lastChild;
                        tempDiv.insertBefore(lastNode, tempDiv.firstChild);
                    }

                    movedHtml = tempDiv.innerHTML;

                    if (movedHtml.trim() !== '') {
                        const nextIdx = pageIndex + 1;

                        if (nextIdx < this.pages.length) {
                            const nextPage = this.pages[nextIdx];
                            const nextEditor = tinymce.get('editor-' + nextPage.id);

                            if (nextEditor) {
                                const currentNext = nextEditor.getContent();
                                nextEditor.setContent(movedHtml + currentNext);
                                nextPage.content = nextEditor.getContent();
                                this.handleOverflow(nextPage.id);
                            }
                        } else {
                            await this.addPage(movedHtml);
                        }
                    }

                    this.pages[pageIndex].content = editor.getContent();
                    this.isMigrating = false;
                },

                checkAllPagesForOverflow() {
                    this.pages.forEach(p => this.handleOverflow(p.id));
                },

                async addPage(initialContent = '') {
                    const newId = 'p' + Date.now();
                    this.pages.push({
                        id: newId,
                        content: initialContent || '<p>&nbsp;</p>',
                        orientation: 'portrait',
                        lineHeight: '1.5'
                    });

                    await this.$nextTick();
                    this.initEditor(newId);

                    setTimeout(() => {
                        const el = document.getElementById('page-' + newId);
                        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 200);
                },

                removePage(id) {
                    if (this.pages.length <= 1) return;
                    if (!confirm('Hapus halaman ini? Konten akan hilang.')) return;

                    tinymce.remove('#editor-' + id);
                    this.pages = this.pages.filter(p => p.id !== id);
                },

                submit(action) {
                    if (action === 'submit_validation' && this.progress < 100) {
                        alert('Mohon selesaikan semua poin review terlebih dahulu.');
                        return;
                    }

                    // Ambil konten terbaru dari TinyMCE
                    this.pages.forEach(p => {
                        const ed = tinymce.get('editor-' + p.id);
                        if (ed) p.content = ed.getContent();
                    });

                    // Gabung semua halaman -> satu HTML besar
                    let fullContent = '';
                    this.pages.forEach(p => {
                        fullContent += `<div class="print-page-break">${p.content}</div>`;
                    });

                    document.getElementById('final_content').value = fullContent;
                    document.getElementById('final_checklist').value = JSON.stringify(this.checklist);
                    document.getElementById('form_action').value = action;

                    document.getElementById('masterForm').submit();
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
