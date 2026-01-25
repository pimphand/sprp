<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Surat Keluar</h2>
    </x-slot>

    <div class="space-y-4">

        @if(session('success'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded shadow-sm flex justify-between items-start" role="alert">
                <div>
                    <h3 class="text-sm font-bold text-green-800">Berhasil</h3>
                    <p class="text-sm text-green-700 mt-1">
                        {{ session('success') }}
                    </p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700 font-bold text-xl leading-none ml-4">
                    &times;
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm flex justify-between items-start" role="alert">
                <div>
                    <h3 class="text-sm font-bold text-red-800">Gagal Upload</h3>
                    <ul class="list-disc list-inside text-sm text-red-700 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 font-bold text-xl leading-none ml-4">
                    &times;
                </button>
            </div>
        @endif

        @php
            $pendingLetters = \App\Models\Letter::where('status', 'pending')
                ->where('school_id', auth()->user()->school_id)
                ->with('creator')
                ->get();
            $pendingCount = $pendingLetters->count();
        @endphp

        @if($pendingCount > 0)
            <div class="mb-4 bg-blue-50 border-l-4 border-blue-500 p-4 rounded shadow-sm">
                <h3 class="text-sm font-medium text-blue-800">
                    Menunggu Persetujuan Anda ({{ $pendingCount }} Surat)
                </h3>
                <p class="text-xs text-blue-700 mt-1">
                    Pilih surat di bawah, lalu gunakan tombol <strong>Preview</strong> atau <strong>Review/Setujui</strong>.
                </p>
            </div>
        @endif

        <div class="sticky top-0 z-20 bg-white border-b border-gray-200 py-3 -mx-4 sm:-mx-6 px-4 sm:px-6 shadow-sm mb-4">
            <div class="flex flex-col xl:flex-row items-center justify-between gap-3">

                <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full xl:w-auto">
                    <input type="text" name="s" value="{{ $searchQuery ?? '' }}" placeholder="Cari subjek surat..." class="w-full sm:w-64 rounded border-gray-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <select name="division_id" class="w-full sm:w-auto rounded border-gray-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Divisi</option>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}" @selected(($divisionId ?? null) == $div->id)>
                                {{ $div->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full sm:w-auto px-3 py-2 text-sm rounded-md bg-gray-800 text-white hover:bg-gray-700 transition shadow-sm text-center justify-center">
                        Terapkan
                    </button>
                </form>

                <div id="kepsekActionBar" class="flex w-full xl:w-auto rounded-md shadow-sm isolate">
                    <button id="btnKepsekPreview" type="button" class="flex-1 sm:flex-none justify-center relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-l-md text-white bg-gray-400 cursor-not-allowed border-r border-gray-300/20 hover:z-10 focus:z-10" disabled>
                        Preview
                    </button>
                    <button id="btnKepsekReview" type="button" class="flex-1 sm:flex-none justify-center relative inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-300 cursor-not-allowed border-r border-gray-300/20 hover:z-10 focus:z-10" disabled>
                        Review
                    </button>
                    <button id="btnKepsekUploadSigned" type="button" class="flex-1 sm:flex-none justify-center relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-r-md text-white bg-gray-300 cursor-not-allowed hover:z-10 focus:z-10" disabled>
                        Upload
                    </button>
                </div>

            </div>
        </div>

        <div class="bg-white rounded shadow hidden md:block overflow-x-auto mt-2">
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
                            if ($sigTypeRaw === 'external') {
                                $sigTypeRaw = 'certified';
                            }

                            [$signatureLabel, $signatureBadgeClass] = match($sigTypeRaw) {
                                'certified'   => ['TTE Resmi',          'bg-blue-100 text-blue-800 border border-blue-200'],
                                'wet'         => ['Tanda Tangan Basah', 'bg-amber-100 text-amber-800 border border-amber-200'],
                                'local', 'tte' => ['TTE Lokal',         'bg-emerald-100 text-emerald-800 border border-emerald-200'],
                                default       => ['Tanpa TTE',          'bg-gray-100 text-gray-600 border border-gray-200'],
                            };

                            $showSignatureBadge = true;
                            if (($l->source_type ?? '') === 'external') {
                                $showSignatureBadge = false;
                            }
                            if (($l->source_type ?? '') === 'upload_pdf' && ! in_array($l->status, ['approved', 'archived'])) {
                                $showSignatureBadge = false;
                            }

                            $previewUrl    = route('surat.preview', [$l, 'from' => 'kepsek']);
                            $previewTarget = '_self';

                            if (
                                ($l->template_type === 'arrears'
                                 || $l->source_type === \App\Models\Letter::SOURCE_GENERATED)
                                && $l->validation_token
                            ) {
                                $previewUrl    = route('public.letter.validate', $l->validation_token);
                                $previewTarget = '_blank';
                            }

                            $reviewUrl = route('kepsek.surat.approval', $l);
                        @endphp

                        <tr
                            class="kepsek-letter-row border-t align-top hover:bg-blue-50 cursor-pointer"
                            data-id="{{ $l->id }}"
                            data-preview-url="{{ $previewUrl }}"
                            data-preview-target="{{ $previewTarget }}"
                            data-review-url="{{ $reviewUrl }}"
                            data-status="{{ $l->status }}"
                            data-signature-type="{{ $sigTypeRaw }}"
                            data-upload-signed-url="{{ route('surat.upload-signed', $l) }}"
                            data-has-signed-file="{{ $l->signed_file_path ? '1' : '0' }}"
                            data-subject="{{ $l->subject }}"
                        >
                            <td class="p-3">{{ $l->number ?? '—' }}</td>
                            <td class="p-3 font-medium">{{ $l->subject }}</td>
                            <td class="p-3">{{ $l->recipient ?? '-' }}</td>
                            <td class="p-3">
                                <div class="text-xs">{{ $sourceLabel }}</div>
                                @if($showSignatureBadge)
                                    <div class="mt-1 inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $signatureBadgeClass }}">
                                        {{ $signatureLabel }}
                                    </div>
                                @endif
                            </td>
                            <td class="p-3">{{ $l->creator?->name ?? 'N/A' }}</td>
                            <td class="p-3 whitespace-nowrap">
                                {{ $l->created_at ? $l->created_at->format('d M Y') : '-' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-xs font-medium {{ $statusClass }}">
                                    {{ strtoupper($l->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-3 text-center" colspan="7">
                                Belum ada data surat keluar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-3 mt-2">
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
                    $sigTypeRaw = $l->signature_type ?? 'local';
                    if ($sigTypeRaw === 'external') $sigTypeRaw = 'certified';

                    $previewUrl    = route('surat.preview', [$l, 'from' => 'kepsek']);
                    $previewTarget = '_self';

                    if (
                        ($l->template_type === 'arrears' || $l->source_type === \App\Models\Letter::SOURCE_GENERATED)
                        && $l->validation_token
                    ) {
                        $previewUrl    = route('public.letter.validate', $l->validation_token);
                        $previewTarget = '_blank';
                    }
                    $reviewUrl = route('kepsek.surat.approval', $l);
                @endphp

                <div
                    class="kepsek-letter-row bg-white p-4 rounded-lg shadow border border-gray-100 cursor-pointer active:bg-blue-50 transition"
                    data-id="{{ $l->id }}"
                    data-preview-url="{{ $previewUrl }}"
                    data-preview-target="{{ $previewTarget }}"
                    data-review-url="{{ $reviewUrl }}"
                    data-status="{{ $l->status }}"
                    data-signature-type="{{ $sigTypeRaw }}"
                    data-upload-signed-url="{{ route('surat.upload-signed', $l) }}"
                    data-has-signed-file="{{ $l->signed_file_path ? '1' : '0' }}"
                    data-subject="{{ $l->subject }}"
                >
                    <div class="flex justify-between items-start mb-2">
                        <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $statusClass }}">
                            {{ $l->status }}
                        </span>
                        <span class="text-xs text-gray-500">
                            {{ $l->created_at ? $l->created_at->format('d/m/y H:i') : '-' }}
                        </span>
                    </div>

                    <h4 class="font-semibold text-gray-800 text-sm mb-1 leading-tight">
                        {{ $l->subject }}
                    </h4>
                    
                    <div class="text-xs text-gray-600 mb-2">
                        No: {{ $l->number ?? 'Belum ada nomor' }}
                    </div>

                    <div class="flex justify-between items-end border-t border-gray-100 pt-2 mt-2">
                        <div class="text-xs text-gray-500">
                            <span class="block">Kepada: {{ Str::limit($l->recipient, 20) }}</span>
                            <span class="block text-[10px] mt-0.5">Oleh: {{ explode(' ', $l->creator?->name)[0] ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center p-6 bg-white rounded shadow text-sm text-gray-500">
                    Belum ada data surat keluar.
                </div>
            @endforelse
        </div>

        {{ $letters->withQueryString()->links() }}
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let selectedRow = null;
                const rows = document.querySelectorAll('.kepsek-letter-row');

                const btnPreview      = document.getElementById('btnKepsekPreview');
                const btnReview       = document.getElementById('btnKepsekReview');
                const btnUploadSigned = document.getElementById('btnKepsekUploadSigned');

                function resetSelection() {
                    selectedRow = null;
                    rows.forEach(r => r.classList.remove('bg-blue-100', 'ring-2', 'ring-blue-400', 'font-semibold'));
                    disableButton(btnPreview);
                    disableButton(btnReview);
                    disableButton(btnUploadSigned);
                }

                function enableButton(btn, colorClass = 'bg-indigo-600') {
                    btn.disabled = false;
                    btn.classList.remove('bg-gray-400', 'bg-gray-300', 'cursor-not-allowed');

                    btn.classList.remove(
                        'bg-emerald-600', 'hover:bg-emerald-700',
                        'bg-indigo-700', 'hover:bg-indigo-800',
                        'bg-indigo-600', 'hover:bg-indigo-700'
                    );

                    if (colorClass === 'bg-emerald-600') {
                        btn.classList.add('bg-emerald-600', 'hover:bg-emerald-700');
                    } else if (colorClass === 'bg-indigo-700') {
                        btn.classList.add('bg-indigo-700', 'hover:bg-indigo-800');
                    } else {
                        btn.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                    }
                }

                function disableButton(btn) {
                    btn.disabled = true;
                    btn.classList.remove(
                        'bg-indigo-600', 'hover:bg-indigo-700',
                        'bg-emerald-600', 'hover:bg-emerald-700',
                        'bg-indigo-700', 'hover:bg-indigo-800'
                    );
                    btn.classList.add('bg-gray-300', 'cursor-not-allowed');
                }

                rows.forEach(row => {
                    row.addEventListener('click', () => {
                        if (selectedRow === row) {
                            resetSelection();
                            return;
                        }

                        rows.forEach(r => r.classList.remove('bg-blue-100', 'ring-2', 'ring-blue-400', 'font-semibold'));
                        selectedRow = row;
                        
                        if(row.tagName === 'TR') {
                            selectedRow.classList.add('bg-blue-100', 'font-semibold');
                        } else {
                            selectedRow.classList.add('ring-2', 'ring-blue-400');
                        }

                        const status        = selectedRow.dataset.status;
                        const signatureType = selectedRow.dataset.signatureType;
                        const hasSignedFile = selectedRow.dataset.hasSignedFile === '1';
                        const uploadUrl     = selectedRow.dataset.uploadSignedUrl;

                        enableButton(btnPreview);

                        if (status === 'pending') {
                            enableButton(btnReview, 'bg-emerald-600');
                        } else {
                            disableButton(btnReview);
                        }

                        if (
                            (status === 'approved' || status === 'archived') &&
                            signatureType === 'certified' &&
                            !hasSignedFile &&
                            uploadUrl
                        ) {
                            enableButton(btnUploadSigned, 'bg-indigo-700');
                        } else {
                            disableButton(btnUploadSigned);
                        }
                    });
                });

                btnPreview.addEventListener('click', () => {
                    if (!selectedRow || btnPreview.disabled) return;
                    const url     = selectedRow.dataset.previewUrl;
                    const target  = selectedRow.dataset.previewTarget || '_self';
                    if (!url) return;
                    if (target === '_blank') {
                        window.open(url, '_blank');
                    } else {
                        window.location.href = url;
                    }
                });

                btnReview.addEventListener('click', () => {
                    if (!selectedRow || btnReview.disabled) return;
                    const url = selectedRow.dataset.reviewUrl;
                    if (url) window.location.href = url;
                });

                btnUploadSigned.addEventListener('click', () => {
                    if (!selectedRow || btnUploadSigned.disabled) return;
                    const url     = selectedRow.dataset.uploadSignedUrl;
                    const subject = selectedRow.dataset.subject || '-';
                    if (url && typeof openUploadSignedModal === 'function') {
                        openUploadSignedModal(url, subject);
                    }
                });

                resetSelection();
            });
        </script>

        @include('surat.partials.modal-upload-signed')
    @endpush
</x-app-layout>