<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Daftar Surat Keluar&nbsp;&nbsp;</h2>

            {{-- Tombol Buat Surat hanya muncul jika Tahun Aktif --}}
            @if($is_active_year)
                <a href="{{ route('surat.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
                    + Buat Surat
                </a>
            @else
                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold border border-yellow-200">
                    Mode Baca Saja (Arsip)
                </span>
            @endif
        </div>
    </x-slot>


        {{-- Notifikasi untuk Kepsek: surat pending --}}
        @if(auth()->user()->hasRole('kepala_sekolah'))
            @php
                $pendingLetters = \App\Models\Letter::where('status', 'pending')
                    ->where('school_id', auth()->user()->school_id)
                    ->with('creator')
                    ->get();
            @endphp

            @if($pendingLetters->count() > 0)
                <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">
                                Menunggu Persetujuan Anda ({{ $pendingLetters->count() }} Surat)
                            </h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($pendingLetters as $pl)
                                        <li>
                                            <a href="{{ route('surat.approval', $pl) }}" class="font-bold hover:underline">
                                                {{ $pl->subject }}
                                            </a>
                                            <span class="text-blue-500">
                                                - Diajukan oleh {{ $pl->creator->name }} ({{ $pl->created_at->diffForHumans() }})
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        {{-- Notifikasi Revisi untuk Staff --}}
        @php
            $revisionLetters = \App\Models\Letter::where('status', 'revision')
                ->where('created_by', auth()->id())
                ->get();
        @endphp
        @if($revisionLetters->count() > 0)
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
                <h3 class="text-sm font-medium text-red-800 mb-2">
                    Perlu Revisi ({{ $revisionLetters->count() }} Surat)
                </h3>
                <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                    @foreach($revisionLetters as $rl)
                        <li>
                            <a href="{{ route('surat.edit', $rl) }}" class="font-bold hover:underline">
                                {{ $rl->subject }}
                            </a>
                            - Catatan:
                            <em>"{{ \Illuminate\Support\Str::limit($rl->rejection_note, 50) }}"</em>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FILTER + ACTION BAR --}}
        <div class="sticky top-0 z-10 bg-white border-b py-2 pb-1 -mx-6 px-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <form id="filterForm" method="GET" class="flex gap-2 items-center">
                    <input id="searchInput"
                           type="text"
                           name="s"
                           value="{{ $searchQuery ?? '' }}"
                           placeholder="Cari subjek surat..."
                           class="rounded border-gray-300 text-sm">
                    <select name="division_id" id="divisionSelect" class="rounded border-gray-300 text-sm">
                        <option value="">Semua Divisi</option>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}" @selected(($divisionId ?? null) == $div->id)>
                                {{ $div->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <div id="actionBar" class="ml-auto inline-flex rounded-md shadow-sm" role="group">
                    <button id="btnUploadPdf" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 -ml-px">
                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        Upload PDF
                    </button>
                    <button id="btnPreviewLetter" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-l-lg hover:bg-indigo-700">
                        Preview Surat
                    </button>
                    <button id="btnDownloadPdf" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 -ml-px">
                        Download PDF (Sudah TTE)
                    </button>
                    <button id="btnView" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 -ml-px">
                        Lihat Scan
                    </button>
                    <button id="btnOpenEdit" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700 -ml-px">
                        Edit Surat
                    </button>
                      {{-- BARU: upload PDF TTE tersertifikasi --}}
                    <button id="btnUploadSigned" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-indigo-700 hover:bg-indigo-800 -ml-px">
                        Upload PDF TTE
                    </button>
                    <button id="btnUploadScan" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 -ml-px">
                        Upload Scan
                    </button>
                    <button id="btnArchive" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 -ml-px">
                        Arsipkan
                    </button>
                    <button id="btnDelete" type="button"
                            class="hidden items-center px-3 py-2 text-sm font-medium text-white bg-red-600 rounded-r-md hover:bg-red-700 -ml-px">
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Nomor</th>
                        <th class="p-3 text-left">Subjek / Perihal</th>
                        <th class="p-3 text-left">Tujuan</th>
                        <th class="p-3 text-left">Sumber</th>
                        <th class="p-3 text-left">Dibuat Oleh</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letters as $l)
                        @php
    $statusClass = match($l->status) {
        'draft'    => 'bg-yellow-100 text-yellow-800',
        'booked'   => 'bg-blue-100 text-blue-800',
        'pending'  => 'bg-orange-100 text-orange-800',
        'revision' => 'bg-red-100 text-red-800',
        'approved' => 'bg-emerald-100 text-emerald-800',
        'archived' => 'bg-green-100 text-green-800',
        default    => 'bg-gray-100 text-gray-800',
    };

    $sourceLabel = match($l->source_type) {
        'external'   => 'Surat Eksternal',
        'generated'  => 'Generate Aplikasi',
        'upload_pdf' => 'Upload PDF',
        'manual'     => 'Editor Sistem',
        default      => 'Editor Sistem',
    };

    $sigTypeRaw = $l->signature_type ?? 'local';
    [$signatureLabel, $signatureBadgeClass] = match($sigTypeRaw) {
        'certified'   => ['TTE Resmi',          'bg-blue-100 text-blue-800 border border-blue-200'],
        'wet'         => ['Tanda Tangan Basah', 'bg-amber-100 text-amber-800 border border-amber-200'],
        'local', 'tte' => ['TTE Lokal',         'bg-emerald-100 text-emerald-800 border border-emerald-200'],
        default       => ['Tanpa TTE',          'bg-gray-100 text-gray-600 border border-gray-200'],
    };

    $hasTte = $l->has_tte;

    // ====== LOGIKA PREVIEW ======
    // default: surat editor aplikasi / upload pdf -> route preview biasa (TANPA tab baru)
    $previewUrl = route('surat.preview', $l);

    // khusus surat generated / template tunggakan: gunakan halaman validasi publik
    if (
        ($l->template_type === 'arrears'
         || $l->source_type === \App\Models\Letter::SOURCE_GENERATED)
        && $l->validation_token
    ) {
        $previewUrl = route('public.letter.validate', $l->validation_token);
    }

    $meta           = $l->layout_meta ?? [];
    $hasUploadedPdf = !empty($meta['uploaded_pdf_path'] ?? null);
@endphp

<tr class="letter-row border-t align-top hover:bg-blue-50 cursor-pointer"
    data-subject="{{ $l->subject }}"
    data-recipient="{{ $l->recipient }}"
    data-quick-update-url="{{ route('surat.quick-update', $l) }}"
    data-archive-url="{{ route('admin.surat.archive', $l) }}"
    data-delete-url="{{ route('surat.destroy', $l) }}"
    data-upload-url="{{ route('surat.upload-scan.form', $l) }}"
    data-scan-url="{{ $l->first_scan_url }}"
    data-preview-url="{{ $previewUrl }}"
    data-download-url="{{ route('surat.download', $l) }}"
    data-edit-url="{{ route('surat.edit', $l) }}"
    data-can-update="{{ auth()->user()->can('update', $l) ? 'true' : 'false' }}"
    data-status="{{ $l->status }}"
    data-source-type="{{ $l->source_type ?? 'manual' }}"
    data-template-type="{{ $l->template_type ?? '' }}"   {{-- ⬅️ TAMBAHAN PENTING --}}
    data-has-tte="{{ $hasTte ? '1' : '0' }}"
    data-upload-booked-url="{{ route('surat.upload-booked', $l) }}"
    data-upload-pdf-url="{{ route('surat.upload-pdf.form', $l) }}"

    data-signature-type="{{ $l->signature_type ?? 'tte' }}"
    data-upload-signed-url="{{ route('surat.upload-signed', $l) }}"
    data-has-signed-file="{{ $l->signed_file_path ? '1' : '0' }}"
    data-has-uploaded-pdf="{{ $hasUploadedPdf ? '1' : '0' }}"
>


                            <td class="p-3">{{ $l->number ?? '—' }}</td>
                            <td class="p-3">
                                @if(in_array($l->status, ['draft','revision']) && auth()->user()->can('update', $l))
                                    <a href="{{ route('surat.edit', $l) }}" class="text-blue-700 hover:underline">
                                        {{ $l->subject }}
                                    </a>
                                @else
                                    {{ $l->subject }}
                                @endif
                            </td>
                            <td class="p-3">{{ $l->recipient ?? '-' }}</td>
                            <td class="p-3">
                                <div>{{ $sourceLabel }}</div>

                                @php
                                    $showSignatureBadge = true;
                                    if (($l->source_type ?? '') === 'external') {
                                        $showSignatureBadge = false;
                                    }
                                    if (($l->source_type ?? '') === 'upload_pdf' && !in_array($l->status, ['approved', 'archived'])) {
                                        $showSignatureBadge = false;
                                    }
                                @endphp

                                @if($showSignatureBadge)
                                    <div class="mt-1 inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $signatureBadgeClass }}">
                                        {{ $signatureLabel }}
                                    </div>
                                @endif
                            </td>
                            <td class="p-3">{{ $l->creator?->name ?? 'N/A' }}</td>
                            <td class="p-3">
                                {{ $l->created_at ? $l->created_at->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-xs font-medium {{ $statusClass }}">
                                    {{ strtoupper($l->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-3 text-center" colspan="7">Belum ada data surat keluar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $letters->withQueryString()->links() }}

        {{-- Hidden forms + modal --}}
        <form id="deleteForm" method="POST" class="hidden">@csrf @method('DELETE')</form>
        <form id="archiveForm" method="POST" class="hidden">@csrf</form>

        @include('surat.partials.modal-upload-scan')
        @include('surat.partials.modal-quick-edit')
        @include('surat.partials.modal-upload-signed')

        {{-- Modal preview scan --}}
        <div id="scanPreviewModal" class="fixed inset-0 bg-black/60 hidden z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl h-[90vh] flex flex-col">
                <div class="flex justify-between items-center p-2 border-b">
                    <h3 class="font-semibold text-lg ml-2">Preview Dokumen</h3>
                    <button onclick="closeScanModal()" class="text-gray-400 hover:text-gray-800 text-2xl w-8 h-8">&times;</button>
                </div>
                <div class="flex-grow p-2">
                    <iframe id="scanFrame" src="" class="w-full h-full border-0"></iframe>
                </div>
            </div>
        </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        let selectedRow = null;
        const rows = document.querySelectorAll('.letter-row');

        const btnPreviewLetter = document.getElementById('btnPreviewLetter');
        const btnDownloadPdf  = document.getElementById('btnDownloadPdf');
        const btnView         = document.getElementById('btnView');
        const btnOpenEdit     = document.getElementById('btnOpenEdit');
        const btnDelete       = document.getElementById('btnDelete');
        const btnUploadScan   = document.getElementById('btnUploadScan');
        const btnArchive      = document.getElementById('btnArchive');
        const deleteForm      = document.getElementById('deleteForm');
        const archiveForm     = document.getElementById('archiveForm');
        const btnUploadSigned = document.getElementById('btnUploadSigned');
        const btnUploadPdf    = document.getElementById('btnUploadPdf');

        const isAdminSurat = @json(auth()->user()->can('surat.full'));
        const isActiveYear = @json($is_active_year);

        const resetActionButtons = () => {
            [btnPreviewLetter, btnDownloadPdf, btnView, btnOpenEdit, btnDelete, btnUploadScan, btnArchive, btnUploadSigned, btnUploadPdf]
                .forEach(btn => btn.classList.add('hidden'));
        };

        rows.forEach(row => {
            row.addEventListener('click', () => {
                document.querySelectorAll('.letter-row')
                    .forEach(r => r.classList.remove('bg-blue-100', 'font-semibold'));

                if (selectedRow === row) {
                    selectedRow = null;
                    resetActionButtons();
                    return;
                }

                selectedRow = row;
                selectedRow.classList.add('bg-blue-100', 'font-semibold');
                resetActionButtons();

                const scanUrl    = selectedRow.dataset.scanUrl;
                const status     = selectedRow.dataset.status;
                const sourceType = selectedRow.dataset.sourceType || 'manual';
                const canUpdate  = (selectedRow.dataset.canUpdate === 'true');
                const signatureType  = selectedRow.dataset.signatureType || 'tte';
                const hasSignedFile  = selectedRow.dataset.hasSignedFile === '1';
                const hasUploadedPdf = selectedRow.dataset.hasUploadedPdf === '1';

                const isEditableSource = (sourceType === 'manual');
                const isEditableStatus = (status !== 'archived');
if (status === 'booked') {
    if (isActiveYear && canUpdate) {

        if (sourceType === 'upload_pdf' && !hasUploadedPdf) {
            btnUploadPdf.classList.remove('hidden');
        }

        if (sourceType === 'external') {
            btnUploadScan.classList.remove('hidden');
        }

        if (isAdminSurat) {
            btnDelete.classList.remove('hidden');
        }
    }

    // booked tidak kena logika lain
    return;
}


                if (selectedRow.dataset.previewUrl) {
                    btnPreviewLetter.classList.remove('hidden');
                }
                if (
                    selectedRow.dataset.downloadUrl &&
                    hasSignedFile && // ✅ hanya jika PDF TTE sudah diupload
                    (status === 'approved' || status === 'archived') &&
                    (signatureType === 'certified' || signatureType === 'tte' || signatureType === 'local')
                ) {
                    btnDownloadPdf.classList.remove('hidden');
                }

                if (scanUrl) {
                    btnView.classList.remove('hidden');
                }

                if (isActiveYear) {
                    const sourceType = selectedRow.dataset.sourceType || 'manual';

                    // Ubah Cepat hanya utk surat manual & belum archived
                    if (isAdminSurat &&
                        signatureType === 'certified' &&
                        (status === 'approved' || status === 'archived') &&
                        !hasSignedFile
                    ) {
                        btnUploadSigned.classList.remove('hidden');
                    }
  
                    if (isAdminSurat) {
                        // ✅ Upload scan HANYA untuk surat EKSTERNAL yg masih BOOKED
                        if (sourceType === 'external' && status === 'booked') {
                            btnUploadScan.classList.remove('hidden');
                        }

                        // ✅ Arsipkan hanya utk non-external (manual / yang lain)
                    if (sourceType !== 'external' && 
                            sourceType !== 'upload_pdf' && 
                            (status === 'draft' || status === 'booked')) {
                            
                            btnArchive.classList.remove('hidden');
                        }

                        // Hapus: hanya BOOKED atau DRAFT & lolos policy
                        if (canUpdate && (status === 'booked' || status === 'draft')) {
                            btnDelete.classList.remove('hidden');
                        }
                    }
                }
            });
        });

        btnPreviewLetter.addEventListener('click', () => {
            if (selectedRow && selectedRow.dataset.previewUrl) {
                const url          = selectedRow.dataset.previewUrl;
                const sourceType   = selectedRow.dataset.sourceType || 'manual';
                const templateType = selectedRow.dataset.templateType || '';

                // Surat generated / template tunggakan -> buka HALAMAN VALIDASI di TAB BARU
                const openNewTab =
                    (sourceType === 'generated') ||
                    (templateType === 'arrears');

                if (openNewTab) {
                    window.open(url, '_blank');
                } else {
                    // Surat hasil editor aplikasi / upload_pdf -> preview.blade / upload-pdf-preview
                    // di TAB YANG SAMA
                    window.location.href = url;
                }
            }
        });

        btnDownloadPdf.addEventListener('click', () => {
            if (selectedRow && selectedRow.dataset.downloadUrl) {
                window.open(selectedRow.dataset.downloadUrl, '_blank');
            }
        });
        btnView.addEventListener('click', () => {
            if (selectedRow && selectedRow.dataset.scanUrl) {
                document.getElementById('scanFrame').src = selectedRow.dataset.scanUrl;
                document.getElementById('scanPreviewModal').classList.remove('hidden');
            }
        });

        btnOpenEdit.addEventListener('click', () => {
            if (selectedRow && selectedRow.dataset.editUrl) {
                window.location.href = selectedRow.dataset.editUrl;
            }
        });


        btnUploadScan.addEventListener('click', () => {
            if (selectedRow) {
                openUploadModal(selectedRow.dataset.uploadUrl, selectedRow.dataset.subject);
            }
        });

        btnArchive.addEventListener('click', () => {
            if (selectedRow && confirm('Arsipkan surat ini?')) {
                archiveForm.action = selectedRow.dataset.archiveUrl;
                archiveForm.submit();
            }
        });

        btnDelete.addEventListener('click', () => {
            if (selectedRow && confirm('Hapus surat?')) {
                deleteForm.action = selectedRow.dataset.deleteUrl;
                deleteForm.submit();
            }
        });
        btnUploadSigned.addEventListener('click', () => {
            if (selectedRow) {
                openUploadSignedModal(
                    selectedRow.dataset.uploadSignedUrl,
                    selectedRow.dataset.subject
                );
            }
        });
        btnUploadPdf.addEventListener('click', () => {
            if (selectedRow && selectedRow.dataset.uploadPdfUrl) {
                window.location.href = selectedRow.dataset.uploadPdfUrl;
            }
        });
        // Filter otomatis
        const filterForm     = document.getElementById('filterForm');
        const searchInput    = document.getElementById('searchInput');
        const divisionSelect = document.getElementById('divisionSelect');
        let debounceTimer;

        const submitFilter = () => filterForm.submit();
        divisionSelect.addEventListener('change', submitFilter);
        searchInput.addEventListener('keyup', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(submitFilter, 500);
        });

        resetActionButtons();
    });

    function closeScanModal() {
        document.getElementById('scanFrame').src = '';
        document.getElementById('scanPreviewModal').classList.add('hidden');
    }
    </script>
    @endpush
</x-app-layout>




