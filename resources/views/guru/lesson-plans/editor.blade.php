<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editor & Review Modul Ajar</h2>
    </x-slot>

    @php
        // Load konten dari database
        $initialContent = $lessonPlan->document_content ?? '<p>Konten belum digenerate.</p>';
        
        // Setup halaman editor (satu halaman dulu, bisa tambah dari UI)
        $initialPages = [[
            'id' => 'p1',
            'content' => $initialContent,
            'orientation' => 'portrait',
            'lineHeight' => '1.15',
        ]];
        
        // Ambil checklist dari DB (pastikan di controller sudah di-decode jika tersimpan sebagai JSON string)
        $checklistData = $lessonPlan->review_checklist ?? [];
    @endphp

    @push('styles')
    <style>
        #paper-scroll-container .spr-letter-page {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: var(--page-line-height, 1.15);
        }
        #paper-scroll-container .spr-letter-page p,
        #paper-scroll-container .spr-letter-page li {
            margin-bottom: 0.5em;
        }

        .mce-content-body {
            background: white;
            border: 1px solid #e5e7eb !important; /* gray-200 */
            border-radius: 6px;
            padding: 0 !important;
            box-shadow: inset 0 0 4px rgba(0,0,0,0.05);
        }

        .editor-container {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }

        .spr-col-resizer {
            position: absolute;
            top: 0;
            right: -3px;
            width: 6px;
            height: 100%;
            cursor: col-resize;
            user-select: none;
            z-index: 5;
        }
        .spr-col-resizer::after {
            content: '';
            position: absolute;
            left: 2px;
            top: 0;
            bottom: 0;
            border-right: 1px dashed rgba(59,130,246,0.7);
        }
        .spr-col-resizer:hover {
            background: rgba(59,130,246,0.12);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(107,114,128,0.5);
            border-radius: 3px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background-color: transparent;
        }
    </style>
    @endpush

    <div x-data="smartDocModul({ 
            initialChecklist: {{ Js::from($checklistData) }},
            saveUrl: '{{ route('lesson-plans.update-content', $lessonPlan->id) }}'
         })" 
         class="flex flex-col lg:flex-row h-[calc(100vh-120px)] overflow-hidden bg-gray-100">

        {{-- SIDEBAR --}}
        <div class="relative flex-shrink-0">
            <div class="bg-white border-r w-80 h-full p-4 overflow-y-auto shadow-xl z-20">
                
                <h3 class="font-bold text-gray-700 text-sm mb-4 border-b pb-2">Panel Kontrol Modul</h3>

                <form id="modulForm" action="{{ route('lesson-plans.update-content', $lessonPlan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="document_content" id="final_content">
                    <input type="hidden" name="review_checklist" id="final_checklist">
                    <input type="hidden" name="action" id="form_action" value="save_draft">

                    {{-- 1. BAGIAN QUALITY CONTROL (CHECKLIST) --}}
                    <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-3 shadow-sm">
                        <div class="flex items-center gap-2 mb-2 pb-2 border-b border-yellow-100">
                            <svg class="w-4 h-4 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <h4 class="text-xs font-bold text-yellow-800 uppercase">Review Wajib</h4>
                        </div>
                        
                        <p class="text-[10px] text-gray-600 mb-3 text-justify leading-tight">
                            Saya menyatakan telah membaca dan memahami strategi pembelajaran berikut:
                        </p>

                        <div class="space-y-2 max-h-64 overflow-y-auto pr-1 custom-scrollbar">
                            <template x-for="(item, index) in checklist" :key="index">
                                <label class="flex items-start gap-2 cursor-pointer p-2 rounded hover:bg-white border border-transparent hover:border-yellow-300 transition-all">
                                    <input type="checkbox" x-model="item.reviewed" class="mt-0.5 rounded text-green-600 focus:ring-green-500 border-gray-400">
                                    <div class="flex-1 leading-tight">
                                        <span class="text-[11px] font-semibold text-gray-700 block" x-text="item.title"></span>
                                        <span class="text-[9px] text-green-600 italic" x-show="item.reviewed">Sudah dibaca & dipahami</span>
                                    </div>
                                </label>
                            </template>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="mt-3">
                            <div class="flex justify-between text-[9px] text-gray-500 mb-1">
                                <span>Progress</span>
                                <span x-text="Math.round(progress) + '%'"></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5">
                                <div class="bg-green-500 h-1.5 rounded-full transition-all duration-500" :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. TOMBOL AKSI --}}
                    <div class="space-y-2">
                        {{-- Tombol Simpan Draft --}}
                        <button type="button"
                                @click="submit('save_draft')"
                                class="w-full bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300 py-2 rounded text-sm font-semibold flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                            </svg>
                            Simpan Draft
                        </button>

                        {{-- Tombol Ajukan Validasi --}}
                        <button type="button" 
                                @click="submit('submit_validation')" 
                                :disabled="progress < 100"
                                class="w-full text-white py-2.5 rounded text-sm font-bold transition-all shadow-md flex items-center justify-center gap-2"
                                :class="progress < 100 ? 'bg-gray-400 cursor-not-allowed opacity-75' : 'bg-blue-600 hover:bg-blue-700 hover:shadow-lg'">
                            
                            <svg x-show="progress < 100" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            <svg x-show="progress >= 100" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            
                            <span x-text="progress < 100 ? 'Selesaikan Review' : 'Ajukan Validasi'"></span>
                        </button>
                    </div>
                    
                    {{-- 3. Link Export PDF --}}
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('lesson-plans.pdf', $lessonPlan->id) }}" target="_blank" class="block w-full text-center text-xs text-red-600 hover:text-red-800 font-semibold">
                            <i class="fas fa-file-pdf mr-1"></i> Preview PDF Administrasi
                        </a>
                    </div>
                </form>

            </div>
        </div>

        {{-- AREA EDITOR TINYMCE --}}
        <div class="flex-1 bg-gray-100 relative h-full flex flex-col">

            {{-- TOOLBAR STICKY + NAV HALAMAN --}}
            <div class="sticky top-0 z-40 w-full bg-white border-b border-gray-300 shadow-sm flex flex-col transition-all">
                <div id="sticky-toolbar-container" class="w-full min-h-[40px] bg-white z-50"></div>

                <div class="flex items-center gap-3 px-4 py-2 bg-gray-100 border-t border-gray-200 overflow-x-auto">
                    <span class="text-[10px] font-bold text-gray-500 uppercase mr-1">Halaman:</span>
                    <div class="flex gap-1">
                        <template x-for="(page, index) in pages" :key="page.id">
                            <button type="button"
                                    @click="scrollToPage(page.id)"
                                    class="w-8 h-8 rounded flex items-center justify-center text-xs font-bold border shadow-sm transition-all"
                                    :class="activePageId === page.id ? 'bg-blue-600 text-white border-blue-700 ring-2 ring-blue-200' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'">
                                <span x-text="index + 1"></span>
                            </button>
                        </template>
                        <button type="button"
                                @click="addPage()"
                                class="w-8 h-8 rounded bg-green-600 text-white border border-green-700 hover:bg-green-700 flex items-center justify-center shadow-sm transition-transform hover:scale-105"
                                title="Tambah Halaman">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- KERTAS --}}
            <div class="flex-1 overflow-auto p-4 pt-16 pb-32 bg-gray-200" id="paper-scroll-container">
                <div class="flex flex-col items-center gap-8 pb-32">
                    <template x-for="(page, index) in pages" :key="page.id">
                        <div class="relative group mb-4">
                            {{-- Label Halaman --}}
                            <div class="absolute bottom-[100%] left-0 w-full bg-gray-800 text-white px-4 py-2 rounded-t-lg shadow-md flex justify-between items-center opacity-0 group-hover:opacity-100 transition-all duration-200 z-20 translate-y-2 group-hover:translate-y-0">
                                <div class="flex items-center gap-4">
                                    <span class="font-bold text-sm text-gray-300">Halaman <span x-text="index + 1"></span></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button type="button"
                                            x-show="pages.length > 1"
                                            @click="removePage(page.id)"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold transition-colors flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            {{-- Kertas --}}
                            <div :id="'page-' + page.id"
                                 class="spr-letter-page bg-white shadow-lg relative flex flex-col text-black font-serif leading-relaxed transition-all duration-300 z-10"
                                 :style="getPageStyle(page)"
                                 @mouseenter="activePageId = page.id"
                                 @click="activePageId = page.id">

                                <div class="flex-grow relative editor-container">
                                    <div :id="'editor-' + page.id" class="w-full h-full min-h-[200px] outline-none px-2 pb-4"></div>
                                </div>

                                <div class="absolute bottom-2 w-full text-center text-[10px] text-gray-400">
                                    - <span x-text="index + 1"></span> -
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('smartDocModul', (config) => ({
                checklist: config.initialChecklist || [],
                pages: @json($initialPages),
                activePageId: null,
                pxPerCm: 37.795,

                get progress() {
                    if (!this.checklist || this.checklist.length === 0) return 0;
                    const reviewedCount = this.checklist.filter(i => i.reviewed).length;
                    return (reviewedCount / this.checklist.length) * 100;
                },

                submit(action) {
                    // Ambil konten semua halaman
                    this.pages.forEach(p => {
                        const ed = tinymce.get('editor-' + p.id);
                        if (ed) {
                            p.content = ed.getContent();
                        }
                    });

                    // Gabungkan konten dengan page break untuk PDF
                    const joined = this.pages.map((p, idx) => {
                        const separator = (idx < this.pages.length - 1)
                            ? '<div style="page-break-after:always;"></div>'
                            : '';
                        return (p.content || '') + separator;
                    }).join('');

                    document.getElementById('final_content').value = joined;
                    document.getElementById('final_checklist').value = JSON.stringify(this.checklist || []);
                    document.getElementById('form_action').value = action;

                    document.getElementById('modulForm').submit();
                },

                init() {
                    if (!this.pages || this.pages.length === 0) {
                        this.pages = [{
                            id: 'p' + Date.now(),
                            content: '<p>Konten modul...</p>',
                            orientation: 'portrait',
                            lineHeight: '1.15',
                        }];
                    }

                    this.activePageId = this.pages[0].id;

                    this.$nextTick(() => {
                        this.pages.forEach(p => this.initEditor(p.id));
                    });
                },

                getPageStyle(page) {
                    const orientation = page.orientation || 'portrait';
                    const isLandscape = orientation === 'landscape';

                    const width = isLandscape ? '29.7cm' : '21cm';   // A4
                    const height = isLandscape ? '21cm' : '29.7cm';

                    const mt = 1.5, mb = 1.5, ml = 2, mr = 2; // cm

                    return `
                        width: ${width};
                        height: ${height};
                        padding-top: ${mt}cm;
                        padding-bottom: ${mb}cm;
                        padding-left: ${ml}cm;
                        padding-right: ${mr}cm;
                        --page-line-height: ${page.lineHeight || '1.15'};
                    `;
                },

                getPageContentHeightPx() {
                    // Tinggi konten aman: kurang lebih tinggi A4 dikurangi margin
                    const paperHeightCm = 29.7;
                    const mt = 1.5, mb = 1.5;
                    const availableCm = paperHeightCm - mt - mb - 1; // sisakan sedikit
                    return Math.max(300, availableCm * this.pxPerCm);
                },

                initEditor(id) {
                    if (tinymce.get('editor-' + id)) {
                        tinymce.remove('#editor-' + id);
                    }

                    const self = this;

                    // util untuk resizer kolom tabel
                    const startColumnDrag = (table, colIndex, startEvent, editor) => {
                        startEvent.preventDefault();
                        startEvent.stopPropagation();

                        const doc = editor.getDoc ? editor.getDoc() : table.ownerDocument;
                        const firstRow = table.rows[0];
                        if (!firstRow) return;

                        const cells = Array.from(firstRow.cells);
                        if (colIndex >= cells.length - 1) return;

                        const startX = startEvent.clientX;
                        const widths = cells.map(c => c.getBoundingClientRect().width);
                        const minWidth = 30;

                        const onMove = (e) => {
                            const delta = e.clientX - startX;
                            let left = widths[colIndex] + delta;
                            let right = widths[colIndex + 1] - delta;

                            if (left < minWidth || right < minWidth) return;

                            cells[colIndex].style.width = left + 'px';
                            cells[colIndex + 1].style.width = right + 'px';
                        };

                        const onUp = () => {
                            doc.removeEventListener('mousemove', onMove);
                            doc.removeEventListener('mouseup', onUp);
                            editor.nodeChanged();
                        };

                        doc.addEventListener('mousemove', onMove);
                        doc.addEventListener('mouseup', onUp);
                    };

                    const ensureInitialCellWidths = (table) => {
                        const firstRow = table.rows[0];
                        if (!firstRow) return;

                        const tableRect = table.getBoundingClientRect();
                        const totalWidth = tableRect.width || 1;
                        const colCount = firstRow.cells.length || 1;

                        Array.from(firstRow.cells).forEach((cell) => {
                            if (!cell.style.width) {
                                const w = totalWidth / colCount;
                                cell.style.width = w + 'px';
                            }
                        });
                    };

                    const bindTableResizers = (editor) => {
                        const body = editor.getBody();
                        if (!body) return;

                        body.querySelectorAll('table').forEach((table) => {
                            const firstRow = table.rows[0];
                            if (!firstRow) return;

                            table.style.tableLayout = 'fixed';
                            if (!table.style.width) table.style.width = '100%';

                            ensureInitialCellWidths(table);

                            Array.from(firstRow.cells).forEach((cell, idx) => {
                                if (idx === firstRow.cells.length - 1) return; // kolom terakhir skip

                                cell.style.position = 'relative';

                                let handle = cell.querySelector('.spr-col-resizer');
                                if (!handle) {
                                    handle = (editor.getDoc() || document).createElement('span');
                                    handle.className = 'spr-col-resizer';
                                    handle.contentEditable = 'false';
                                    cell.appendChild(handle);
                                }

                                handle.onmousedown = (ev) => startColumnDrag(table, idx, ev, editor);
                            });
                        });
                    };

                    tinymce.init({
                        selector: '#editor-' + id,
                        menubar: false,
                        inline: true,
                        fixed_toolbar_container: '#sticky-toolbar-container',
                        plugins: 'lists table link charmap autoresize',
                        toolbar: 'undo redo | fontfamily fontsize | bold italic underline | ' +
                                 'alignleft aligncenter alignright alignjustify | ' +
                                 'outdent indent | bullist numlist | table',
                        table_toolbar: 'tableprops tabledelete | ' +
                                       'tableinsertrowbefore tableinsertrowafter tabledeleterow | ' +
                                       'tableinsertcolbefore tableinsertcolafter tabledeletecol',
                        object_resizing: 'table',

                        content_style: `
                            .mce-content-body {
                                font-family: 'Times New Roman', serif;
                                font-size: 12pt;
                                margin: 0;
                                padding: 5px;
                                overflow: hidden !important;
                                border: 1px solid #e2e8f0;
                                box-sizing: border-box;
                                line-height: 1.15;
                            }
                            p { margin: 0 0 0.5em 0; line-height: 1.15; }
                            table {
                                border-collapse: collapse;
                                margin-left: auto;
                                margin-right: auto;
                            }
                            td, th { position: relative; }
                        `,

                        setup: (editor) => {
                            editor.on('init', () => {
                                const page = self.pages.find(p => p.id === id);
                                if (page) {
                                    editor.setContent(page.content || '');
                                }

                                const h = self.getPageContentHeightPx();
                                const body = editor.getBody();
                                body.style.minHeight = h + 'px';
                                body.style.height = h + 'px';
                                body.style.overflowY = 'hidden';

                                bindTableResizers(editor);
                            });

                            editor.on('SetContent', () => setTimeout(() => bindTableResizers(editor), 30));
                            editor.on('NodeChange', () => setTimeout(() => bindTableResizers(editor), 60));

                            editor.on('keyup change input paste', () => {
                                const page = self.pages.find(p => p.id === id);
                                if (page) {
                                    page.content = editor.getContent();
                                }
                            });

                            editor.on('focus', () => {
                                self.activePageId = id;
                            });

                            // Tab indent sederhana
                            editor.on('keydown', (e) => {
                                if (e.key === 'Tab') {
                                    e.preventDefault();
                                    const indentSize = 4;
                                    const nbspChunk = '\u00a0'.repeat(indentSize);
                                    const rng = editor.selection.getRng();
                                    if (!rng) return;

                                    if (rng.collapsed) {
                                        editor.insertContent(nbspChunk);
                                    } else {
                                        const content = editor.selection.getContent({ format: 'html' }) || '';
                                        editor.selection.setContent(nbspChunk + content.replace(/^\s*/, ''));
                                    }
                                }
                            });
                        }
                    });
                },

                addPage(initialContent = '<p>Ketik di sini...</p>') {
                    const newId = 'p' + Date.now();
                    this.pages.push({
                        id: newId,
                        content: initialContent,
                        orientation: 'portrait',
                        lineHeight: '1.15',
                    });

                    this.$nextTick(() => {
                        this.initEditor(newId);
                        this.scrollToPage(newId);
                    });
                },

                removePage(id) {
                    if (this.pages.length <= 1) return;
                    tinymce.remove('#editor-' + id);
                    this.pages = this.pages.filter(p => p.id !== id);
                    this.activePageId = this.pages[0]?.id || null;
                },

                scrollToPage(id) {
                    this.activePageId = id;
                    const el = document.getElementById('page-' + id);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                },
            }));
        });
    </script>
    @endpush
</x-app-layout>
