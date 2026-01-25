<!DOCTYPE html>
<html lang="id">
    @php
    $meta = $letter->layout_meta ?? [];
    $margins = $meta['margins'] ?? [];
    $pages = $letter->content_data['pages'] ?? [];
    if (empty($pages)) {
        $pages = [[
            'id' => 'p'.time(),
            'content' => $letter->body_html ?? '<p>Ketik isi surat di sini...</p>',
            'with_header' => $letter->use_letterhead ?? true,
            'with_signature' => ($letter->signature_type !== null),
            'with_footer_info' => true,
            'orientation' => $letter->orientation ?? 'portrait',
            'line_height' => $margins['line_height'] ?? '1.15'
        ]];
    }
    $paperSize = $meta['paper_size'] ?? 'A4';
    $datePosition = $meta['date_position'] ?? 'top_right';
    $addressType = $meta['address_type'] ?? 'place';
    $fullAddress = $meta['full_address'] ?? null;
    $cityName = ($meta['city_name'] ?? null) ?: str_replace(['Kab. ', 'Kota '], '', $letter->school->address_line_2 ?? 'Tempat');
    $marginTop = $margins['top'] ?? 1.5;
    $marginBottom = $margins['bottom'] ?? 1.5;
    $marginLeft = $margins['left'] ?? 2.0;
    $marginRight = $margins['right'] ?? 2.0;
    $hasRightLogo = (bool)($letter->school->logo_kanan ?? null);
    $logoMode = $meta['logo_mode'] ?? ($hasRightLogo ? 'dual' : 'single_left');
    $useLetterhead = (bool)($letter->use_letterhead ?? false);
    $signatureTypeRaw = $letter->signature_type ?? 'local';
    $signatureType = $signatureTypeRaw === 'certified' ? 'external' : $signatureTypeRaw;
    $nip = $letter->signer_nip ?? ($letter->school->principal_nip ?? null);
    $validationUrl = route('public.letter.validate', $letter->validation_token);
    $isCertified = $signatureTypeRaw === 'certified' || !empty($letter->signed_file_path);
    $isWet = $signatureType === 'wet';
    $statusTitle = $isCertified ? 'Dokumen TTE Tersertifikasi' : ($isWet ? 'Arsip Digital Otentik' : 'Dokumen Valid & Asli');
    $statusDesc  = $isCertified ? 'Ditandatangani di penyedia TTE tersertifikasi; PDF tersertifikasi adalah sumber kebenaran.' : ($isWet ? 'Dokumen asli ditandatangani basah. Ini adalah salinan digital yang valid dengan QR arsip.' : 'Ditandatangani secara elektronik (TTE Lokal).');
    $themeColor = $isCertified ? 'blue' : ($isWet ? 'amber' : 'green');
    $isF4Paper = $paperSize === 'F4';

    $cssWidthPortrait  = $isF4Paper ? '215mm' : '210mm';
    $cssHeightPortrait = $isF4Paper ? '330mm' : '297mm';

    $cssWidthLandscape  = $isF4Paper ? '330mm' : '297mm';
    $cssHeightLandscape = $isF4Paper ? '215mm' : '210mm';

    $sizePortrait  = $cssWidthPortrait.' '.$cssHeightPortrait;
    $sizeLandscape = $cssWidthLandscape.' '.$cssHeightLandscape;

    // UPDATE: Disamakan dengan preview.blade.php
    $printScalePortrait  = 1.061; 
    $printScaleLandscape = 1.043;

    $hasPortrait  = false;
    $hasLandscape = false;
    foreach ($pages as $p) {
        if (($p['orientation'] ?? 'portrait') === 'landscape') {
            $hasLandscape = true;
        } else {
            $hasPortrait = true;
        }
    }

    // LOGIKA BARU: sama seperti preview.blade.php
    $isCertifiedSigned = ($signatureType === 'external' || $signatureType === 'certified')
        && !empty($letter->signed_file_path);

    $canPrint = in_array($letter->status, ['approved', 'archived']) && !$isCertifiedSigned;
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Dokumen Resmi - {{ $letter->school->name }}</title>
    @vite(['resources/css/app.css'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    {{-- UPDATE: Font & Style disamakan dengan preview --}}
<style>
    :root { --spr-serif-font: "Times New Roman", Times, serif; }

    /* === SAMA DENGAN CREATE (HANYA DIBERI SCOPE KE #paper-scroll-container) === */
    #paper-scroll-container .spr-letter-page {
        font-family: var(--spr-serif-font);
        font-size: 12pt;
        color: #000;
        line-height: var(--page-line-height, 1);
        box-sizing: border-box;
        background: white;
        margin: 0 auto 1.5rem auto;
        position: relative;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    #paper-scroll-container .spr-letter-page p,
    #paper-scroll-container .spr-letter-page li {
        margin-bottom: 0.5em;
    }

    .kop-surat-area {
        padding-bottom: 2px !important;
        margin-bottom: 25px !important;
        border-bottom-width: 3px !important;
    }

    .kop-surat-area * {
        line-height: 1 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    .signature-block p {
        margin-bottom: 0;
        line-height: 1.15 !important;
    }

    .archive-footer {
        position: absolute;
        bottom: 0.5cm !important; /* <== DISAMAKAN DENGAN CREATE */
        left: 1.5cm;
        right: 1.5cm;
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

    .preview-wrapper {
        background-color: #f3f4f6;
        padding: 20px 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .page-number {
        bottom: 0.2cm;
    }
.validate-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem; /* setara gap-8 */
}

@media (min-width: 1024px) {
    .validate-grid {
        grid-template-columns: 380px minmax(0, 1fr);
        align-items: flex-start;
    }
}

    @media print {
        body.printing-portrait #landscapePagesWrapper { display: none !important; }
        body.printing-landscape #portraitPagesWrapper { display: none !important; }
        
        .no-print, header, nav, footer, .sidebar-info, .print-button-area, .min-h-screen > div:first-child {
            display: none !important;
        }

        body {
            visibility: hidden;
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .print-area {
            visibility: visible;
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
        }

        #paper-scroll-container {
            background: transparent !important;
            padding: 0 !important;
            box-shadow: none !important;
        }

        /* HALAMAN PORTRAIT */
        #paper-scroll-container .spr-letter-page.letter-portrait {
            visibility: visible;
            margin: 0 auto !important;
            box-shadow: none !important;
            border: none !important;

            width: {{ $cssWidthPortrait }} !important;
            min-width: {{ $cssWidthPortrait }} !important;
            max-width: {{ $cssWidthPortrait }} !important;
            height: {{ $cssHeightPortrait }} !important;

            transform: scale({{ $printScalePortrait }});
            transform-origin: top center;

            page-break-after: always;
            break-after: page;
        }

        /* HALAMAN LANDSCAPE */
        #paper-scroll-container .spr-letter-page.letter-landscape {
            visibility: visible;
            margin: 0 auto !important;
            box-shadow: none !important;
            border: none !important;

            width: {{ $cssWidthLandscape }} !important;
            min-width: {{ $cssWidthLandscape }} !important;
            max-width: {{ $cssWidthLandscape }} !important;
            height: {{ $cssHeightLandscape }} !important;

            transform: scale({{ $printScaleLandscape }});
            transform-origin: top center;

            page-break-after: always;
            break-after: page;
        }

        #paper-scroll-container .spr-letter-page:last-child {
            page-break-after: auto;
            break-after: auto;
        }

        .letter-portrait .archive-footer { bottom: 0.7cm !important; }
        .letter-portrait .page-number { bottom: 0.3cm !important; }
        .letter-landscape .archive-footer { bottom: 0.6cm !important; }
        .letter-landscape .page-number { bottom: 0.3cm !important; }

        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>


</head>
<body class="min-h-screen flex flex-col text-gray-900">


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

<main class="flex-grow mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 {{ $hasLandscape ? 'max-w-[1500px]' : 'max-w-7xl' }}">
    <div class="validate-grid">
        <div class="space-y-6 sidebar-info no-print">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-{{ $themeColor }}-50 px-6 py-4 border-b border-{{ $themeColor }}-100">
                    <h3 class="text-{{ $themeColor }}-800 font-bold text-sm uppercase tracking-wide">Status Dokumen</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="text-center py-2">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-{{ $themeColor }}-100 mb-3">
                            @if($isWet)
                                <svg class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg>
                            @elseif($isCertified)
                                <svg class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m0-5a9 9 0 110 18 9 9 0 010-18z" /></svg>
                            @else
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @endif
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $statusTitle }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ $statusDesc }}</p>
                    </div>
                    <dl class="text-sm space-y-2">
                        <div class="flex justify-between"><dt class="text-gray-500">Nomor</dt><dd class="font-medium text-gray-900 text-right">{{ $letter->number ?? '[Belum terbit]' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Tanggal</dt><dd class="font-medium text-gray-900 text-right">{{ ($letter->approved_at ?? $letter->created_at)?->translatedFormat('d F Y') }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Metode</dt><dd class="font-medium text-gray-900 text-right">{{ $isCertified ? 'TTE Tersertifikasi' : ($isWet ? 'Basah' : 'TTE Lokal') }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Perihal</dt><dd class="font-medium text-gray-900 text-right">{{ $letter->subject }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Penerima</dt><dd class="font-medium text-gray-900 text-right">{{ $letter->recipient }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="{{ isset($isIntegrityValid) && $isIntegrityValid ? 'bg-green-50 border-green-100' : 'bg-red-50 border-red-100' }} px-6 py-4 border-b">
                    <h3 class="{{ isset($isIntegrityValid) && $isIntegrityValid ? 'text-green-800' : 'text-red-800' }} font-bold text-sm uppercase tracking-wide">
                        Integritas Data
                    </h3>
                </div>
                <div class="p-6">
                    @if(isset($isIntegrityValid) && $isIntegrityValid)
                        <div class="text-green-600 text-sm font-semibold flex items-center gap-2">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                            Data Terverifikasi Utuh
                        </div>
                        <p class="text-xs text-gray-500 mt-1 ml-7">Isi dokumen digital sama dengan data saat diterbitkan.</p>
                    @else
                        <div class="text-red-600 text-sm font-bold flex items-center gap-2">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                            Data Tidak Konsisten
                        </div>
                    @endif
                </div>
                <div class="px-6 pb-4">
                    <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Digital Fingerprint (SHA-256)</p>
                    <code class="text-[10px] text-gray-700 break-all font-mono bg-gray-100 p-2 rounded block">{{ $letter->tte_hash ?? 'N/A' }}</code>
                    <p class="text-[10px] text-gray-400 uppercase font-bold mt-2 mb-1">Link Validasi</p>
                    <div class="text-[11px] text-blue-700 break-all font-mono">{{ $validationUrl }}</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-gray-800 font-bold text-sm uppercase tracking-wide">Penanda Tangan</h3>
                </div>
                <div class="p-6 flex items-center gap-4">
                    <div class="flex-shrink-0">
                        @php $photo = $letter->school->principal_photo ?? null; @endphp
                        @if($photo)
                            <img class="h-14 w-14 rounded-full object-cover border border-gray-200 shadow-sm" src="{{ asset('storage/'.$photo) }}" alt="Foto Penanda Tangan">
                        @else
                            <div class="h-14 w-14 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-lg border border-indigo-200">
                                {{ strtoupper(substr($letter->signer_name ?? $letter->school->principal_name ?? 'K', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ $letter->signer_name ?? $letter->school->principal_name }}</div>
                        <div class="text-xs text-gray-500">{{ $letter->signer_title ?? 'Kepala Sekolah' }}</div>
                        @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                            <div class="text-xs text-gray-500">NIP. {{ $nip }}</div>
                        @endif
                        <div class="text-[11px] text-gray-400">{{ $letter->school->name }}</div>
                    </div>
                </div>
            </div>

            @if($isCertified && $letter->signed_file_path)
            <div class="bg-white rounded shadow p-4 space-y-2">
                <h3 class="font-semibold text-sm">PDF Tersertifikasi</h3>
                <a href="{{ asset('storage/'.$letter->signed_file_path) }}" class="text-blue-600 text-sm underline" download>Download PDF Tersertifikasi</a>
                <p class="text-xs text-gray-500">File ini berisi tanda tangan elektronik tersertifikasi (vendor pihak ketiga).</p>
            </div>
            @endif

            <div class="flex flex-col gap-3 print-button-area">
                {{-- KASUS 1: TTE eksternal/resmi + sudah punya PDF -> hanya boleh download --}}
                @if($isCertifiedSigned)
                    <a href="{{ asset('storage/'.$letter->signed_file_path) }}" download
                       class="w-full flex items-center justify-center px-4 py-3 rounded bg-indigo-700 text-white hover:bg-indigo-800 text-sm font-bold shadow transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download PDF Resmi
                    </a>
                    <p class="text-[10px] text-blue-600 italic text-center">
                        Surat telah ditandatangani secara elektronik (Tersertifikasi).<br>
                        Gunakan file PDF resmi sebagai dokumen sah.
                    </p>

                {{-- KASUS 2: Boleh print HTML --}}
                @elseif($canPrint)
                    @if($hasPortrait)
                        <button onclick="printDocs('portrait')"
                                class="w-full flex items-center justify-center px-4 py-3 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-colors">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Halaman Portrait
                        </button>
                    @endif

                    @if($hasLandscape)
                        <button onclick="printDocs('landscape')"
                                class="w-full flex items-center justify-center px-4 py-3 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-colors">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Cetak Halaman Landscape
                        </button>
                    @endif

                    @if($hasPortrait && $hasLandscape)
                        <p class="text-[10px] text-gray-500 italic text-center">
                            Dokumen memiliki orientasi campuran, silakan cetak Portrait dan Landscape secara terpisah.
                        </p>
                    @endif
                @endif

                <a href="{{ route('login') }}"
                   class="w-full block text-center px-4 py-3 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                    Login ke Sistem Sekolah
                </a>
            </div>
        </div>

        <div>
<div class="bg-white rounded shadow p-3 mb-4">
    @if(!empty($pdfUrl))
        <iframe src="{{ $pdfUrl }}" class="w-full h-[900px] border-0"></iframe>
    @endif
</div>

<div id="paper-scroll-container"
     class="bg-gray-200 p-4 rounded shadow-inner min-h-[500px] print-area">

                {{-- AREA KERTAS (SELALU TAMPILKAN HTML, SAMA SEPERTI PREVIEW) --}}
                @if($hasPortrait)
                    <div id="portraitPagesWrapper">
                        @foreach($pages as $idx => $page)
                            @if(($page['orientation'] ?? 'portrait') !== 'landscape')
                                @include('public.partials.page-content', ['page' => $page, 'idx' => $idx])
                            @endif
                        @endforeach
                    </div>
                @endif

                @if($hasLandscape)
                    <div id="landscapePagesWrapper" class="mt-8 print:mt-0">
                        @foreach($pages as $idx => $page)
                            @if(($page['orientation'] ?? 'portrait') === 'landscape')
                                @include('public.partials.page-content', ['page' => $page, 'idx' => $idx])
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>
<script>
    const sizePortrait  = "{{ $sizePortrait }}";
    const sizeLandscape = "{{ $sizeLandscape }}";

    function printDocs(mode) {
        const cssSize = (mode === 'landscape') ? sizeLandscape : sizePortrait;

        const styleId = 'print-page-style';
        const oldStyle = document.getElementById(styleId);
        if (oldStyle) oldStyle.remove();

        const style = document.createElement('style');
        style.id = styleId;
        style.innerHTML = `@page { size: ${cssSize} !important; margin: 0mm !important; }`;
        document.head.appendChild(style);

        document.body.classList.remove('printing-portrait', 'printing-landscape');
        document.body.classList.add('printing-' + mode);

        setTimeout(() => {
            window.print();
        }, 100);
    }
</script>
</body>
</html>
