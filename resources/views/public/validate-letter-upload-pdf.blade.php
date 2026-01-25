<!DOCTYPE html>
<html lang="id">
@php
    $meta     = $letter->layout_meta ?? [];
    $margins  = $meta['margins'] ?? [];

    $paperSize   = $meta['paper_size'] ?? 'A4';
    $isF4Paper   = $paperSize === 'F4';
    $cssWidthPortrait  = $isF4Paper ? '215mm' : '210mm';
    $cssHeightPortrait = $isF4Paper ? '330mm' : '297mm';
    $cssWidthLandscape  = $isF4Paper ? '330mm' : '297mm';
    $cssHeightLandscape = $isF4Paper ? '215mm' : '210mm';
    $sizePortrait       = $cssWidthPortrait.' '.$cssHeightPortrait;
    $sizeLandscape      = $cssWidthLandscape.' '.$cssHeightLandscape;

    // posisi tanggal / kota untuk blok TTD PDF
    $datePosition = $meta['date_position'] ?? 'bottom_right';
    $cityName     = $meta['city_name']
        ?? ($letter->school->address_line_2 ?? 'Tempat');
    $cityName     = preg_replace('/^(Kab\.\s+|Kota\s+)/i', '', $cityName);

    $signatureTypeRaw = $letter->signature_type ?? 'local';
    $signatureType    = $signatureTypeRaw === 'certified' ? 'external' : $signatureTypeRaw;
    $isCertified      = $signatureTypeRaw === 'certified' || !empty($letter->signed_file_path);
    $isWet            = $signatureType === 'wet';

    $statusTitle = $isCertified
        ? 'Dokumen TTE Tersertifikasi'
        : ($isWet ? 'Arsip Digital Otentik' : 'Dokumen Valid & Asli');

    $statusDesc  = $isCertified
        ? 'Ditandatangani di penyedia TTE tersertifikasi; PDF tersertifikasi adalah sumber kebenaran.'
        : ($isWet
            ? 'Dokumen asli ditandatangani basah. Ini adalah salinan digital yang valid dengan QR arsip.'
            : 'Ditandatangani secara elektronik (TTE Lokal).');

    $themeColor = $isCertified ? 'blue' : ($isWet ? 'amber' : 'green');

    // data untuk Alpine di blok tanda tangan upload-pdf
    $today    = ($letter->approved_at ?? $letter->created_at)?->translatedFormat('d F Y');
    $sig = $letter->signature_type ?: 'local';
    if ($sig === 'tte') {
        $sig = 'local';
    } elseif ($sig === 'external') {
        $sig = 'certified';
    }

    // *** LOGIKA: apakah perlu overlay lagi di atas PDF?
    // - Kalau TTE Lokal & sudah APPROVED/ARCHIVED => PDF sudah distamp => jangan overlay kedua kali
    // - Untuk TTE tersertifikasi / basah, PDF biasanya asli, tapi kita masih boleh nampilin blok info + QR arsip
    $showOverlayOnPdf = false;
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Dokumen Resmi - {{ $letter->school->name }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root { --spr-serif-font: "Times New Roman", Times, serif; }

        .validate-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        @media (min-width: 1024px) {
            .validate-grid {
                grid-template-columns: 380px minmax(0, 1fr);
                align-items: flex-start;
            }
        }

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
</head>

<body class="min-h-screen flex flex-col text-gray-900"
      x-data="{
        signatureType: '{{ $sig }}',
        cityName: @js($cityName),
        currentDate: @js($today),
        datePosition: @js($datePosition)
      }"
>
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="https://img.icons8.com/fluency/48/checked-checkbox.png" alt="Verified" class="w-8 h-8">
                <div>
                    <h1 class="text-lg font-bold text-gray-900 leading-tight">Verifikasi Dokumen Resmi</h1>
                    <p class="text-xs text-gray-500">Sistem Validasi Digital {{ $letter->school->name }}</p>
                </div>
            </div>
            <div class="hidden md:block">
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                    ✓ DOKUMEN VALID & ASLI
                </span>
            </div>
        </div>
    </header>


<main class="flex-grow mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 max-w-[1600px]">
    <div class="validate-grid">
        {{-- ================= KIRI: STATUS / INTEGRITAS / PENANDA TANGAN ================= --}}
        <div class="space-y-6 sidebar-info no-print">
            {{-- Status Dokumen --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-{{ $themeColor }}-50 px-6 py-4 border-b border-{{ $themeColor }}-100">
                    <h3 class="text-{{ $themeColor }}-800 font-bold text-sm uppercase tracking-wide">Status Dokumen</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="text-center py-2">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-{{ $themeColor }}-100 mb-3">
                            @if($isWet)
                                <svg class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                </svg>
                            @elseif($isCertified)
                                <svg class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m0-5a9 9 0 110 18 9 9 0 010-18z" />
                                </svg>
                            @else
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $statusTitle }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ $statusDesc }}</p>
                    </div>

                    <dl class="text-sm space-y-2">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Nomor</dt>
                            <dd class="font-medium text-gray-900 text-right">
                                {{ $letter->number ?? '[Belum terbit]' }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Tanggal</dt>
                            <dd class="font-medium text-gray-900 text-right">
                                {{ ($letter->approved_at ?? $letter->created_at)?->translatedFormat('d F Y') }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Metode</dt>
                            <dd class="font-medium text-gray-900 text-right">
                                @if($isCertified)
                                    TTE Tersertifikasi
                                @elseif($isWet)
                                    Tanda Tangan Basah
                                @else
                                    TTE Lokal (QR)
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Perihal</dt>
                            <dd class="font-medium text-gray-900 text-right">{{ $letter->subject }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Penerima</dt>
                            <dd class="font-medium text-gray-900 text-right">{{ $letter->recipient ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Integritas Data --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="{{ isset($isIntegrityValid) && $isIntegrityValid ? 'bg-green-50 border-green-100' : 'bg-red-50 border-red-100' }} px-6 py-4 border-b">
                    <h3 class="{{ isset($isIntegrityValid) && $isIntegrityValid ? 'text-green-800' : 'text-red-800' }} font-bold text-sm uppercase tracking-wide">
                        Integritas Data
                    </h3>
                </div>
                <div class="p-6">
                    @if(isset($isIntegrityValid) && $isIntegrityValid)
                        <div class="text-green-600 text-sm font-semibold flex items-center gap-2">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Data Terverifikasi Utuh
                        </div>
                        <p class="text-xs text-gray-500 mt-1 ml-7">
                            Isi dokumen digital sama dengan data saat diterbitkan.
                        </p>
                    @else
                        <div class="text-red-600 text-sm font-bold flex items-center gap-2">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            Data Tidak Konsisten
                        </div>
                    @endif
                </div>
                <div class="px-6 pb-4">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">
                        Digital Fingerprint (SHA-256)
                    </p>
                    <code class="text-[10px] text-gray-700 break-all font-mono bg-gray-100 p-2 rounded block">
                        {{ $letter->tte_hash ?? 'N/A' }}
                    </code>

                    <p class="text-[10px] text-gray-400 uppercase font-bold mt-2 mb-1">
                        Link Validasi
                    </p>
                    <div class="text-[11px] text-blue-700 break-all font-mono">
                        {{ $validationUrl }}
                    </div>
                </div>
            </div>

            {{-- Penanda Tangan --}}
            @php $nip = $letter->signer_nip ?? ($letter->school->principal_nip ?? null); @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-gray-800 font-bold text-sm uppercase tracking-wide">Penanda Tangan</h3>
                </div>
                <div class="p-6 flex items-center gap-4">
                    <div class="flex-shrink-0">
                        @php $photo = $letter->school->principal_photo ?? null; @endphp
                        @if($photo)
                            <img class="h-14 w-14 rounded-full object-cover border border-gray-200 shadow-sm"
                                 src="{{ asset('storage/'.$photo) }}"
                                 alt="Foto Penanda Tangan">
                        @else
                            <div class="h-14 w-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-lg border border-indigo-200">
                                {{ strtoupper(substr($letter->signer_name ?? $letter->school->principal_name ?? 'K', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900">
                            {{ $letter->signer_name ?? $letter->school->principal_name }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $letter->signer_title ?? 'Kepala Sekolah' }}
                        </div>
                        @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                            <div class="text-xs text-gray-500">NIP. {{ $nip }}</div>
                        @endif
                        <div class="text-[11px] text-gray-400">
                            {{ $letter->school->name }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Login tombol --}}
            <div class="flex flex-col gap-3 print-button-area">
                <a href="{{ route('login') }}"
                   class="w-full block text-center px-4 py-3 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                    Login ke Sistem Sekolah
                </a>
            </div>
        </div>

        {{-- ================= KANAN: PREVIEW PDF + BLOK TTD ================= --}}
        <div class="lg:col-span-1">
            <div class="bg-gray-100 rounded-lg border p-3 min-h-[90vh]">
                @if(!$pdfUrl)
                    <div class="h-full flex items-center justify-center text-gray-400">
                        PDF belum tersedia.
                    </div>
                @else
                    <div class="flex items-center justify-between mb-3 no-print">
                        <span class="text-xs text-gray-500">
                            Pratinjau Dokumen PDF
                        </span>
                        <div class="flex gap-2">
                            <a href="{{ $pdfUrl }}" target="_blank"
                               class="px-3 py-1.5 rounded border border-gray-300 bg-white text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                Buka di Tab Baru
                            </a>
                            <a href="{{ $pdfUrl }}" download
                               class="px-3 py-1.5 rounded bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">
                                Download PDF
                            </a>
                        </div>
                    </div>

                    {{-- Template blok tanda tangan + footer (di-clone ke tiap halaman) --}}
                    <template id="signature-template">
                        <div id="signature-root" class="w-full">
                            @include('surat.partials.upload-pdf-signature-preview-block', [
                                'letter' => $letter,
                                'school' => $letter->school,
                                'qrCode' => $qrCode,
                            ])
                        </div>
                    </template>

                    <div id="pdf-container"
                         class="space-y-6 overflow-auto max-h-[78vh] bg-gray-100 p-3">
                        {{-- Halaman PDF akan dirender di sini oleh PDF.js --}}
                    </div>
                @endif
            </div>
        </div>
    </div> {{-- end .validate-grid --}}
</main>

@if($pdfUrl)
    {{-- pdf.js lokal --}}
    <script src="{{ asset('pdfjs/build/pdf.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const url       = @json($pdfUrl);
            const container = document.getElementById('pdf-container');
            const tmpl      = document.getElementById('signature-template');
            const showOverlayOnPdf = @json($showOverlayOnPdf); // dari PHP

            if (!url || !container || !tmpl || !window['pdfjsLib']) return;

            // Worker lokal
            pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('pdfjs/build/pdf.worker.min.js') }}";

            const sigTemplateNode = tmpl.content.querySelector('#signature-root');
            const loadingTask     = pdfjsLib.getDocument(url);

            loadingTask.promise.then(async function (pdf) {
                const numPages = pdf.numPages;

                // --- PASS 1: cari lebar terbesar (supaya F4 landscape bisa jadi patokan) ---
                let maxPageWidth = 0;
                for (let pageNum = 1; pageNum <= numPages; pageNum++) {
                    const page     = await pdf.getPage(pageNum);
                    const viewport = page.getViewport({ scale: 1 });
                    if (viewport.width > maxPageWidth) {
                        maxPageWidth = viewport.width;
                    }
                }

                // Lebar target di dalam container (kurangi padding)
const innerWidth  = container.clientWidth - 32;
const targetWidth = innerWidth;
const scale       = maxPageWidth > 0 ? (targetWidth / maxPageWidth) : 1.0;


                // --- PASS 2: render semua halaman dengan scale yang sama ---
                for (let pageNum = 1; pageNum <= numPages; pageNum++) {
                    const page     = await pdf.getPage(pageNum);
                    const viewport = page.getViewport({ scale });

                    const pageWrapper = document.createElement('div');
                    pageWrapper.className = 'flex justify-center mb-4';

                    const pageInner = document.createElement('div');
                    pageInner.className = 'relative bg-white shadow border rounded overflow-hidden';
                    pageInner.style.width  = viewport.width + 'px';
                    pageInner.style.height = viewport.height + 'px';

                    const canvas  = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    canvas.width  = viewport.width;
                    canvas.height = viewport.height;
                    canvas.className = 'block w-full h-full';

                    pageInner.appendChild(canvas);

                    // Overlay blok info + QR hanya kalau diizinkan
                    if (showOverlayOnPdf && sigTemplateNode) {
                        const sigNode = sigTemplateNode.cloneNode(true);
                        sigNode.classList.add(
                            'absolute',
                            'left-0',
                            'right-0',
                            'bottom-0'
                        );
                        pageInner.appendChild(sigNode);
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

</body>
</html>
