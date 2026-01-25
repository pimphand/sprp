@php
    $fromKepsek = request()->query('from') === 'kepsek';
    $backUrl = $fromKepsek
        ? route('kepsek.surat.index')
        : route('surat.index');
@endphp

<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">
        Preview Surat (Upload PDF)
    </h2>
</x-slot>

@php
    $today              = now()->translatedFormat('d F Y');
    $canChangeSignature = in_array($letter->status, ['draft', 'revision', 'booked']);
    $signaturePages     = $letter->layout_meta['signature_pages'] ?? [];
    $signaturePages     = array_values(array_map('intval', $signaturePages));
@endphp

<div class="max-w-[96%] mx-auto py-6"
     x-data="{
        signatureType: '{{ $uiSignatureType }}',
        cityName: @js($cityName),
        currentDate: @js($today),
        datePosition: @js($datePosition),

        canChangeSignature: {{ $canChangeSignature ? 'true' : 'false' }},
        saving: false,
        saved: false,

        signaturePages: @js($signaturePages),

        init() {
            window.uploadPdfPreview = this
        },

        async setSignature(type) {
            if (!this.canChangeSignature) return;

            this.signatureType = type;
            this.saving = true;
            this.saved  = false;

            try {
                await fetch('{{ route('surat.upload-pdf.update-signature-type', $letter) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        signature_type: type,
                        _method: 'PUT'
                    })
                });
                this.saved = true;
            } catch (e) {
                console.error(e);
                alert('Gagal menyimpan jenis tanda tangan');
            } finally {
                this.saving = false;
            }
        },

        isPageSigned(page) {
            return this.signaturePages.includes(Number(page));
        },

        async toggleSignaturePage(page, checked) {
            page = Number(page);

            if (checked) {
                if (!this.signaturePages.includes(page)) {
                    this.signaturePages.push(page);
                    this.signaturePages.sort((a,b) => a-b);
                }
            } else {
                this.signaturePages = this.signaturePages.filter(p => p !== page);
            }

            await this.saveSignaturePages();
        },

        async saveSignaturePages() {
            if (!this.canChangeSignature) return;

            this.saving = true;
            this.saved  = false;

            try {
                await fetch('{{ route('surat.upload-pdf.update-signature-pages', $letter) }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        signature_pages: this.signaturePages,
                    })
                });
                this.saved = true;
                setTimeout(() => { this.saved = false }, 2000);
            } catch (e) {
                console.error(e);
                alert('Gagal menyimpan halaman tanda tangan. Periksa koneksi internet.');
            } finally {
                this.saving = false;
            }
        }
     }">

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
            <strong class="font-bold">Gagal!</strong>
            <ul class="list-disc pl-4 mt-1">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded shadow p-3">
                <a href="{{ $backUrl }}"
                   class="inline-flex items-center justify-center w-full px-3 py-2 text-xs font-semibold rounded border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 transition">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <div class="bg-white rounded shadow p-4">
                <div class="flex items-center justify-between mb-3 border-b pb-2">
                    <h3 class="font-bold text-gray-700 text-sm">
                        Pengaturan Tanda Tangan
                    </h3>

                    @unless($canChangeSignature)
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-gray-100 border border-gray-300 text-gray-600 uppercase tracking-wide">
                            Terkunci
                        </span>
                    @endunless
                </div>

                @if($canChangeSignature)
                    <form class="space-y-3 text-sm" @submit.prevent>
                        <label class="flex items-start gap-2 cursor-pointer p-2 border rounded hover:bg-blue-50 transition"
                               :class="signatureType === 'local' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                            <input type="radio" name="signature_type" value="local"
                                   x-model="signatureType"
                                   class="mt-1 text-blue-600"
                                   @change="setSignature('local')">
                            <div>
                                <div class="font-bold text-xs">TTE Lokal (QR)</div>
                                <div class="text-[10px] text-gray-500">
                                    QR di blok tanda tangan, validasi di server sekolah.
                                </div>
                            </div>
                        </label>

                        <label class="flex items-start gap-2 cursor-pointer p-2 border rounded hover:bg-blue-50 transition"
                               :class="signatureType === 'certified' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                            <input type="radio" name="signature_type" value="certified"
                                   x-model="signatureType"
                                   class="mt-1 text-blue-600"
                                   @change="setSignature('certified')">
                            <div>
                                <div class="font-bold text-xs">TTE Tersertifikasi</div>
                                <div class="text-[10px] text-gray-500">
                                    Untuk TTE di layanan eksternal, lalu upload kembali PDF tersertifikasi.
                                </div>
                            </div>
                        </label>

                        <label class="flex items-start gap-2 cursor-pointer p-2 border rounded hover:bg-blue-50 transition"
                               :class="signatureType === 'wet' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                            <input type="radio" name="signature_type" value="wet"
                                   x-model="signatureType"
                                   class="mt-1 text-blue-600"
                                   @change="setSignature('wet')">
                            <div>
                                <div class="font-bold text-xs">Tanda Tangan Basah</div>
                                <div class="text-[10px] text-gray-500">
                                    Untuk dicetak dan ditandatangani manual; QR mengarah ke arsip digital.
                                </div>
                            </div>
                        </label>
                    </form>

                    <div class="mt-3 pt-2 border-t flex items-start justify-between gap-2 text-[11px] text-gray-500">
                        <div class="leading-snug">
                            Perubahan jenis tanda tangan:
                            <ul class="list-disc pl-4 mt-1">
                                <li>Langsung mengubah tampilan preview.</li>
                                <li>Dipakai saat Kepsek menekan <b>Setujui</b>.</li>
                            </ul>
                        </div>
                        <div class="text-right min-w-[90px]">
                            <div x-show="saving" class="italic">
                                Menyimpan...
                            </div>
                            <div x-show="saved && !saving"
                                 x-transition
                                 class="text-green-600 font-medium">
                                Tersimpan ✓
                            </div>
                        </div>
                    </div>
                @else
                    <div class="space-y-2 text-xs text-gray-600">
                        <div class="px-3 py-2 rounded border border-gray-200 bg-gray-50">
                            <div class="text-[10px] uppercase tracking-wide text-gray-500">
                                Jenis Tanda Tangan
                            </div>
                            <div class="font-bold mt-1">
                                @if($uiSignatureType === 'local')
                                    TTE Lokal (QR)
                                @elseif($uiSignatureType === 'certified')
                                    TTE Tersertifikasi
                                @elseif($uiSignatureType === 'wet')
                                    Tanda Tangan Basah
                                @endif
                            </div>
                            <div class="mt-1 text-[10px] text-gray-500">
                                Jenis tanda tangan tidak dapat diubah karena surat
                                sudah diajukan ke Kepala Sekolah.
                            </div>
                        </div>

                        <div class="pt-2 border-t text-[11px] text-gray-500">
                            Untuk mengubah jenis tanda tangan,
                            kembalikan surat ke status <b>revisi</b> terlebih dahulu.
                        </div>
                    </div>
                @endif
            </div>

            @if($canChangeSignature)
                <div class="bg-white rounded shadow p-4 space-y-2 mt-4 text-xs">
                    <div class="flex items-center justify-between">
                        <div class="font-bold text-gray-700">
                            Posisi Tanda Tangan
                        </div>
                        <div class="text-[10px] font-medium">
                            <span x-show="saving" class="text-blue-600 animate-pulse">
                                Menyimpan...
                            </span>
                            <span x-show="saved && !saving" x-transition class="text-green-600">
                                Tersimpan ✓
                            </span>
                        </div>
                    </div>

                    <p class="text-[11px] text-gray-600">
                        Centang checkbox pada halaman PDF di sebelah kanan. Perubahan tersimpan otomatis.
                    </p>

                    <div class="mt-2 p-2 bg-gray-50 border border-gray-100 rounded">
                        <span class="text-[10px] text-gray-500 block mb-1">Halaman terpilih:</span>
                        <template x-if="signaturePages.length > 0">
                            <span class="font-mono font-bold text-gray-800" x-text="signaturePages.join(', ')"></span>
                        </template>
                        <template x-if="signaturePages.length === 0">
                            <span class="text-red-500 italic text-[10px]">Belum ada halaman dipilih</span>
                        </template>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded shadow p-4 text-xs text-gray-600 space-y-2">
                <div><span class="font-bold">Nomor:</span>  {{ $letter->number ?? 'Belum terbit' }}</div>
                <div><span class="font-bold">Status:</span> {{ strtoupper($letter->status) }}</div>
                <div><span class="font-bold">Perihal:</span> {{ $letter->subject }}</div>
                <div><span class="font-bold">Penerima:</span> {{ $letter->recipient ?? '-' }}</div>
                <div><span class="font-bold">Divisi:</span> {{ $letter->division->name ?? '-' }}</div>
            </div>

            @if($letter->status === 'approved')
                <div class="bg-white rounded shadow p-4 space-y-2 mt-2">
                    <h3 class="text-xs font-semibold text-gray-700 mb-1">Aksi Dokumen</h3>

                    <a href="{{ route('surat.upload-pdf.file', $letter) }}" class="btn btn-primary">
                        Download PDF
                    </a>

                    <p class="text-[10px] text-gray-500 mt-1">
                        File ini adalah salinan PDF dari surat yang sudah disetujui.
                    </p>
                </div>
            @endif

            @if(in_array($letter->status, ['draft','revision','booked']))
                <div class="bg-white rounded shadow p-4 space-y-3">
                    <div x-show="signaturePages.length === 0"
                         class="p-2 bg-yellow-50 border border-yellow-200 rounded text-[10px] text-yellow-700 leading-tight">
                        <span class="font-bold">Perhatian:</span> Pilih setidaknya satu halaman tanda tangan di area preview sebelum mengajukan surat.
                    </div>

                    <form action="{{ route('surat.upload-pdf.send', $letter) }}" method="post">
                        @csrf
                        <button type="submit"
                                :disabled="signaturePages.length === 0 || saving"
                                :class="{ 'opacity-50 cursor-not-allowed': signaturePages.length === 0 || saving, 'hover:bg-blue-700': signaturePages.length > 0 && !saving }"
                                class="w-full px-3 py-2 rounded bg-blue-600 text-white text-sm font-semibold transition">
                            <span x-show="!saving">Kirim ke Kepala Sekolah</span>
                            <span x-show="saving">Tunggu sebentar...</span>
                        </button>
                    </form>

                    <a href="{{ route('surat.upload-pdf.form', $letter) }}"
                       class="block w-full text-center px-3 py-2 rounded border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">
                        Ubah / Ganti File PDF
                    </a>
                </div>
            @endif
        </div>

        <div class="lg:col-span-9">
            <div class="bg-gray-100 rounded-lg border p-3 min-h-[80vh]">
                @if(!$pdfUrl)
                    <div class="h-full flex items-center justify-center text-gray-400">
                        PDF belum tersedia.
                    </div>
                @else
                    @if(!in_array($letter->status, ['approved','archived']))
                        <template id="signature-template">
                            <div id="signature-root" class="w-full">
                                @include('surat.partials.upload-pdf-signature-preview-block', [
                                    'letter' => $letter,
                                    'school' => $school,
                                    'qrCode' => $qrCode,
                                ])
                            </div>
                        </template>
                    @endif

                    <div id="pdf-container"
                         class="space-y-6 overflow-auto max-h-[78vh] bg-gray-100 p-3">
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($pdfUrl)
    <script src="{{ asset('pdfjs/build/pdf.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const url       = @json($pdfUrl);
            const container = document.getElementById('pdf-container');
            if (!url || !container) return;

            const tmpl               = document.getElementById('signature-template');
            const hasOverlay         = !!tmpl;
            const initialPages       = (@json($signaturePages) || []).map(p => Number(p));
            const canChangeSignature = @json($canChangeSignature);

            pdfjsLib.GlobalWorkerOptions.workerSrc =
                '{{ asset('pdfjs/build/pdf.worker.min.js') }}';

            const loadingTask = pdfjsLib.getDocument(url);

            loadingTask.promise.then(async function (pdf) {
                for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                    const page     = await pdf.getPage(pageNum);
                    const viewport = page.getViewport({ scale: 1.3 });

                    const pageWrapper = document.createElement('div');
                    pageWrapper.className = 'flex justify-center mb-4';

                    const pageInner = document.createElement('div');
                    pageInner.className =
                        'relative bg-white shadow border rounded overflow-hidden';
                    pageInner.dataset.pageNum = pageNum;

                    pageInner.style.width  = viewport.width  + 'px';
                    pageInner.style.height = viewport.height + 'px';

                    const canvas  = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    canvas.width  = viewport.width;
                    canvas.height = viewport.height;
                    canvas.className = 'block w-full h-full';

                    pageInner.appendChild(canvas);

                    if (hasOverlay) {
                        const sigTemplateNode = tmpl.content.querySelector('#signature-root');
                        if (sigTemplateNode) {
                            const sigNode = sigTemplateNode.cloneNode(true);
                            sigNode.classList.add(
                                'absolute',
                                'left-0',
                                'right-0',
                                'bottom-0',
                                'signature-root-instance'
                            );

                            if (!initialPages.includes(pageNum)) {
                                const sigBlock = sigNode.querySelector('.signature-block');
                                if (sigBlock) sigBlock.style.display = 'none';
                            }

                            pageInner.appendChild(sigNode);

                            const toggleWrap = document.createElement('div');
                            toggleWrap.className =
                                'absolute top-2 left-2 bg-white/80 border border-gray-300 rounded px-2 py-1 text-[10px] flex items-center gap-1';

                            const checkbox = document.createElement('input');
                            checkbox.type = 'checkbox';
                            checkbox.className = 'mr-1';
                            checkbox.checked = initialPages.includes(pageNum);
                            checkbox.disabled = !canChangeSignature;

                            const label = document.createElement('span');
                            label.textContent = 'TTD di halaman ini';

                            toggleWrap.appendChild(checkbox);
                            toggleWrap.appendChild(label);
                            pageInner.appendChild(toggleWrap);

                            if (canChangeSignature) {
                                checkbox.addEventListener('change', function (e) {
                                    const root = window.uploadPdfPreview;
                                    if (root && typeof root.toggleSignaturePage === 'function') {
                                        root.toggleSignaturePage(pageNum, e.target.checked);
                                    }

                                    const sigRoot = pageInner.querySelector('.signature-root-instance');
                                    if (sigRoot) {
                                        const sb = sigRoot.querySelector('.signature-block');
                                        if (sb) {
                                            sb.style.display = e.target.checked ? '' : 'none';
                                        }
                                    }
                                });
                            }
                        }
                    }

                    pageWrapper.appendChild(pageInner);
                    container.appendChild(pageWrapper);

                    page.render({
                        canvasContext: context,
                        viewport: viewport
                    });

                    if (window.Alpine && Alpine.initTree) {
                        Alpine.initTree(pageWrapper);
                    }
                }
            }).catch(function (reason) {
                console.error('Error loading PDF: ', reason);
                container.innerHTML =
                    '<div class="text-red-500 text-sm">Gagal memuat PDF.</div>';
            });
        });
    </script>
@endif

@push('styles')
    <style>
        .signature-block p {
            margin-bottom: 0;
            line-height: 1.15 !important;
        }

        .archive-footer {
            position: relative;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #d2cdcd;
            padding-top: 5px;
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .archive-qr-wrapper {
            width: 70px;
            height: 70px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
        }

        .archive-qr-wrapper svg,
        .signature-qr svg {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }

        .tte-official-box {
            border: 2px solid #000;
            border-radius: 15px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fff;
            min-width: 320px;
            max-width: 380px;
        }

        .tte-official-logo img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        .tte-blue-title {
            color: #0033cc;
            font-size: 7pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .tte-black-role {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #000;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .tte-signer-name {
            font-size: 9pt;
            font-weight: bold;
            text-decoration: underline;
            color: #000;
            line-height: 1.2;
        }

        .tte-signer-nip {
            font-size: 9pt;
            color: #000;
            line-height: 1.2;
        }
    </style>
@endpush
</x-app-layout>
