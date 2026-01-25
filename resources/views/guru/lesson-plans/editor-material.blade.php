<x-app-layout>
    <x-slot name="header">
        @php
            use Illuminate\Support\Str;

            // Deteksi manual jenjang dari judul jika kolom school_level belum ada
            $level = 'SMA';
            if (Str::contains($material->plan->title, 'SMK')) $level = 'SMK';
            if (Str::contains($material->plan->title, 'MA')) $level = 'MA';

            // Sesuaikan label fase dengan jenjang
            $phaseLabel = $material->plan->phase;
            if ($level === 'SMK') $phaseLabel = str_replace('SMA', 'SMK', $phaseLabel);
            if ($level === 'MA')  $phaseLabel = str_replace('SMA', 'MA', $phaseLabel);
        @endphp

        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editor: {{ Str::limit($material->title, 50) }}
            </h2>
            <div class="text-sm text-gray-500">
                {{ $material->plan->subject->name }} - Fase {{ $phaseLabel }}
            </div>
        </div>
    </x-slot>

    @php
        // 1. Konten
        $initialContent = $material->content_html;
        if (empty($initialContent) || trim($initialContent) == '') {
            $initialContent = '<p>Konten sedang digenerate atau kosong...</p>';
        }

        // 2. Checklist (Pastikan Array)
        $checklistData = $material->review_checklist;
        
        if (is_null($checklistData)) {
            $checklistData = [];
        } elseif (is_string($checklistData)) {
            $checklistData = json_decode($checklistData, true) ?? [];
        }
        
        // Pastikan format item benar (punya title & reviewed)
        $checklistData = array_map(function($item) {
            return [
                'title' => $item['title'] ?? 'Poin Review',
                'reviewed' => (bool) ($item['reviewed'] ?? false)
            ];
        }, $checklistData);

        // Setup Halaman
        $initialPages = [[
            'id' => 'p' . time(),
            'content' => $initialContent,
            'orientation' => 'portrait',
            'lineHeight' => '1.5'
        ]];
    @endphp

    {{-- TOOLBAR TINYMCE STICKY --}}
    <div id="sticky-toolbar-container" class="sticky top-0 z-40 w-full bg-white border-b shadow-sm min-h-[40px]"></div>

    <div x-data="smartDocModul({ 
            initialChecklist: {{ Js::from($checklistData) }},
            saveUrl: '{{ route('lesson-plans.material.update', $material->id) }}'
         })" 
         class="flex flex-col lg:flex-row h-[calc(100vh-160px)] overflow-hidden bg-gray-100">

        {{-- SIDEBAR KIRI: NAVIGASI & CHECKLIST --}}
        <div class="relative flex-shrink-0">
            <div class="bg-white border-r w-80 h-full flex flex-col shadow-xl z-20">
                
                <div class="p-4 border-b bg-gray-50">
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">Panel Kontrol</h3>
                </div>

                <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
                    <form id="modulForm" action="{{ route('lesson-plans.material.update', $material->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="document_content" id="final_content">
                        <input type="hidden" name="review_checklist" id="final_checklist">
                        <input type="hidden" name="action" id="form_action" value="save_draft">

                        {{-- QUALITY CONTROL PANEL --}}
                        <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-center gap-2 mb-3 pb-2 border-b border-yellow-100">
                                <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                <h4 class="text-xs font-bold text-yellow-800 uppercase">Review Materi</h4>
                            </div>
                            
                            {{-- Handling jika checklist kosong --}}
                            <template x-if="checklist.length === 0">
                                <p class="text-xs text-gray-500 italic mb-2">Tidak ada poin review.</p>
                            </template>

                            <div class="space-y-3 mb-4">
                                <template x-for="(item, index) in checklist" :key="index">
                                    <label class="flex items-start gap-2 cursor-pointer transition-all hover:bg-white p-1 rounded -mx-1">
                                        <input type="checkbox" x-model="item.reviewed" class="mt-0.5 rounded text-green-600 focus:ring-green-500 border-gray-400 cursor-pointer">
                                        <span class="text-[11px] font-medium text-gray-700 leading-tight select-none" x-text="item.title || 'Poin Review'"></span>
                                    </label>
                                </template>
                            </div>

                            {{-- Progress Bar --}}
                            <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                <div class="bg-green-500 h-2 rounded-full transition-all duration-500" :style="'width: ' + progress + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[10px] text-gray-500 font-bold">
                                <span>Progress</span>
                                <span x-text="Math.round(progress) + '%'"></span>
                            </div>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="space-y-3">
                            <button type="button" @click="submit('save_draft')" class="w-full btn bg-white text-gray-700 hover:bg-gray-50 border border-gray-300 py-2 rounded text-sm font-semibold shadow-sm transition-all transform active:scale-95">
                                <i class="fas fa-save mr-2"></i> Simpan Draft
                            </button>

                            <button type="button" 
                                    @click="submit('finish_review')" 
                                    :disabled="progress < 100"
                                    class="w-full btn text-white py-2.5 rounded text-sm font-bold transition-all shadow-md flex items-center justify-center gap-2"
                                    :class="progress < 100 ? 'bg-gray-400 cursor-not-allowed opacity-70' : 'bg-green-600 hover:bg-green-700 hover:shadow-lg transform hover:-translate-y-0.5'">
                                <svg x-show="progress >= 100" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span x-text="progress < 100 ? 'Lengkapi Review' : 'Selesai & Ajukan'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="p-4 border-t bg-gray-50 text-center">
                    <a href="{{ route('lesson-plans.show', $material->plan->id) }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-bold hover:underline">
                        &larr; Kembali ke Master Plan
                    </a>
                </div>
            </div>
        </div>

        {{-- EDITOR AREA (KANAN) --}}
        <div class="flex-1 overflow-auto bg-gray-200 p-8 flex flex-col items-center gap-6" id="paper-scroll-container">
            
            {{-- Loop Halaman --}}
            <template x-for="(page, index) in pages" :key="page.id">
                <div class="relative group">
                    {{-- Info Nomor Halaman --}}
                    <div class="absolute top-0 -left-10 text-xs text-gray-400 font-bold" x-text="index + 1"></div>
                    
                    {{-- Lembar Kertas --}}
                    <div :id="'page-' + page.id" 
                         class="spr-letter-page bg-white shadow-lg relative flex flex-col transition-all" 
                         :style="getPageStyle(page)"
                         @click="activePageId = page.id">
                        
                        {{-- Area Editor TinyMCE --}}
                        <div :id="'editor-' + page.id" class="flex-grow outline-none editor-content"></div>
                        
                        {{-- Footer Halaman --}}
                        <div class="absolute bottom-2 w-full text-center text-[10px] text-gray-300 select-none left-0">
                            {{ $material->plan->subject->name }} - Halaman <span x-text="index + 1"></span>
                        </div>
                    </div>

                    {{-- Tombol Hapus Halaman (Hanya jika > 1 halaman) --}}
                    <button x-show="pages.length > 1" 
                            @click="removePage(page.id)"
                            class="absolute top-2 -right-12 bg-red-100 text-red-600 p-2 rounded-full hover:bg-red-200 shadow opacity-0 group-hover:opacity-100 transition-opacity"
                            title="Hapus Halaman">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </template>

            {{-- Tombol Tambah Halaman Manual --}}
            <button @click="addPage()" class="mb-20 px-4 py-2 bg-gray-300 text-gray-700 rounded-full text-sm font-bold hover:bg-gray-400 transition shadow">
                + Tambah Halaman Baru
            </button>

        </div>
    </div>

    @push('styles')
    <style>
        /* CONTAINER UTAMA */
        #paper-scroll-container {
            background-color: #e5e7eb; /* Abu-abu gelap biar kertas kontras */
            padding-bottom: 100px;
        }

        /* LEMBAR KERTAS A4 */
        .spr-letter-page {
            width: 21cm; 
            min-height: 29.7cm; 
            padding: 2.54cm; 
            margin: 0 auto 2rem auto; /* Tengah & Jarak antar halaman */
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            color: black;
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            position: relative;
            overflow: visible; /* Biarkan konten terlihat dulu sebelum dipindah */
        }

        /* STYLING TABEL RESMI (SURAT) */
        .spr-letter-page table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1em;
        }
        .spr-letter-page table, 
        .spr-letter-page th, 
        .spr-letter-page td {
            border: 1px solid black !important; /* Garis HITAM SOLID */
        }
        .spr-letter-page th, 
        .spr-letter-page td {
            padding: 4px 8px;
            vertical-align: top;
            text-align: left;
        }
        .spr-letter-page th {
            background-color: #f3f4f6; /* Abu-abu muda header */
            font-weight: bold;
            text-align: center;
        }

        /* TINYMCE SPECIFIC */
        .mce-content-body {
            min-height: 100% !important;
            outline: none !important;
        }
        .mce-content-body:focus {
            outline: none !important; /* Hilangkan garis biru fokus */
        }
        
        /* PEMBATAS HALAMAN VISUAL */
        .page-break-marker {
            border-bottom: 2px dashed #cbd5e1;
            margin: 20px 0;
            position: relative;
        }
        .page-break-marker::after {
            content: 'Batas Halaman';
            position: absolute;
            right: 0;
            top: -20px;
            font-size: 10px;
            color: #94a3b8;
        }

        /* Custom Scrollbar untuk sidebar */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 2px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
    </style>
    @endpush

    @push('scripts')
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('smartDocModul', (config) => ({
                // 1. Inisialisasi Checklist dengan SAFETY CHECK (Array kosong jika null)
                checklist: Array.isArray(config.initialChecklist) ? config.initialChecklist : [],
                
                // 2. Data Halaman
                pages: @json($initialPages),
                activePageId: null,
                pxPerCm: 37.795, // Konversi CM ke PX (96 DPI)
                isMigrating: false, // Flag agar tidak loop saat mindahin konten

                // Getter Progress Bar
                get progress() {
                    if (!this.checklist || this.checklist.length === 0) return 0;
                    const reviewedCount = this.checklist.filter(i => i.reviewed).length;
                    return (reviewedCount / this.checklist.length) * 100;
                },

                // Style Dinamis Kertas
                getPageStyle(page) {
                    return `width: 21cm; min-height: 29.7cm; padding: 2.54cm;`; 
                },

                // Fungsi Inisialisasi Utama
                init() {
                    this.$nextTick(() => {
                        this.pages.forEach(p => this.initEditor(p.id));
                        // Cek overflow setelah 1 detik (tunggu render)
                        setTimeout(() => this.checkAllPagesForOverflow(), 1000);
                    });
                },

                // Inisialisasi TinyMCE pada ID tertentu
                initEditor(id) {
                    const self = this;
                    
                    // Hapus instance lama jika ada (biar ga duplikat)
                    if (tinymce.get('editor-' + id)) tinymce.remove('#editor-' + id);

                    tinymce.init({
                        selector: '#editor-' + id,
                        inline: true, // Mode Inline agar menyatu dengan div
                        menubar: false,
                        fixed_toolbar_container: '#sticky-toolbar-container', // Toolbar nempel di atas
                        plugins: 'table lists link charmap autoresize',
                        toolbar: 'undo redo | fontfamily fontsize | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | table',
                        
                        // Setup Event Listener
                        setup: (editor) => {
                            // Load konten awal
                            editor.on('init', () => {
                                const page = self.pages.find(p => p.id === id);
                                if(page) editor.setContent(page.content);
                            });

                            // Deteksi Perubahan -> Simpan ke variabel -> Cek Overflow
                            let debounceTimer;
                            editor.on('keyup change input paste', () => {
                                clearTimeout(debounceTimer);
                                debounceTimer = setTimeout(() => {
                                    const page = self.pages.find(p => p.id === id);
                                    if(page) {
                                        page.content = editor.getContent();
                                        self.handleOverflow(id); // Cek apakah teks tumpah
                                    }
                                }, 300); // Debounce 300ms
                            });

                            editor.on('focus', () => { self.activePageId = id; });
                        }
                    });
                },

                // === LOGIKA OVERFLOW (PAGINATION) ===
                
                // Tambah Halaman Baru
                async addPage(initialContent = '') {
                    const newId = 'p' + Date.now();
                    this.pages.push({
                        id: newId,
                        content: initialContent,
                        orientation: 'portrait',
                        lineHeight: '1.5'
                    });
                    
                    await this.$nextTick();
                    this.initEditor(newId);
                    
                    // Scroll ke halaman baru
                    setTimeout(() => {
                        const el = document.getElementById('page-' + newId);
                        if(el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 200);
                },

                // Hapus Halaman
                removePage(id) {
                    if (this.pages.length <= 1) return;
                    if(confirm('Hapus halaman ini? Konten akan hilang.')) {
                        tinymce.remove('#editor-' + id);
                        this.pages = this.pages.filter(p => p.id !== id);
                    }
                },

                // Logika Pemindahan Konten (Pagination)
                async handleOverflow(pageId) {
                    if (this.isMigrating) return;

                    const pageIndex = this.pages.findIndex(p => p.id === pageId);
                    // Halaman terakhir tidak perlu dicek overflow (biarkan memanjang dulu)
                    // KECUALI jika kita ingin memaksakan strict A4
                    
                    const editor = tinymce.get('editor-' + pageId);
                    if (!editor) return;

                    const body = editor.getBody();
                    const safeHeightPx = (29.7 - 5.08) * 37.795; // ~930px (A4 minus margin)

                    // Jika konten melebihi batas A4
                    if (body.scrollHeight > safeHeightPx) {
                        this.isMigrating = true;
                        
                        const tempDiv = document.createElement('div');
                        let movedNodes = [];
                        
                        // Loop ambil elemen dari bawah sampai tinggi mencukupi
                        // Kita gunakan Array.from().reverse() untuk iterasi anak dari bawah
                        let children = Array.from(body.childNodes);
                        let currentHeight = body.scrollHeight;

                        for (let i = children.length - 1; i >= 0; i--) {
                            let node = children[i];
                            
                            // Ambil node
                            movedNodes.unshift(node); // Masukkan ke depan array temp
                            node.remove(); // Hapus dari editor sekarang
                            
                            // Cek tinggi lagi
                            if (body.scrollHeight <= safeHeightPx) {
                                break; 
                            }
                        }

                        // Susun HTML yang dipindah
                        movedNodes.forEach(node => tempDiv.appendChild(node));
                        let movedHtml = tempDiv.innerHTML;

                        if (movedHtml.trim() !== '') {
                            const nextIdx = pageIndex + 1;
                            
                            if (nextIdx < this.pages.length) {
                                // Append ke halaman berikutnya
                                const nextEditor = tinymce.get('editor-' + this.pages[nextIdx].id);
                                if (nextEditor) {
                                    const currentNext = nextEditor.getContent();
                                    nextEditor.setContent(movedHtml + currentNext);
                                    // Trigger cek overflow halaman berikutnya
                                    setTimeout(() => this.handleOverflow(this.pages[nextIdx].id), 50);
                                }
                            } else {
                                // Buat halaman baru
                                await this.addPage(movedHtml);
                            }
                        }
                        
                        this.pages[pageIndex].content = editor.getContent();
                        this.isMigrating = false;
                    }
                },

                checkAllPagesForOverflow() {
                    this.pages.forEach(p => this.handleOverflow(p.id));
                },

                // Submit Form
                submit(action) {
                    // Gabungkan semua konten halaman menjadi satu string HTML panjang
                    // untuk disimpan ke DB
                    let fullContent = '';
                    
                    // Kita ambil konten terbaru dari Editor (priority) atau dari data Pages
                    this.pages.forEach(p => {
                        const ed = tinymce.get('editor-' + p.id);
                        const pageContent = ed ? ed.getContent() : p.content;
                        // Tambahkan pembatas halaman (opsional, untuk print nanti)
                        fullContent += `<div class="print-page-break">${pageContent}</div>`;
                    });

                    document.getElementById('final_content').value = fullContent;
                    document.getElementById('final_checklist').value = JSON.stringify(this.checklist);
                    document.getElementById('form_action').value = action;
                    document.getElementById('modulForm').submit();
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
