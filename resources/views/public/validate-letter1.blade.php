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
    $printScale = 1.05;
    $printOrientation = $pages[0]['orientation'] ?? ($letter->orientation ?? 'portrait');
    $isPrintPortrait = $printOrientation === 'portrait';
    $isF4Paper = $paperSize === 'F4';
    $cssPageSize = $isF4Paper ? ($isPrintPortrait ? '215mm 330mm' : '330mm 215mm') : $paperSize.' '.$printOrientation;
    $cssWidth = $isF4Paper ? ($isPrintPortrait ? '215mm' : '330mm') : ($isPrintPortrait ? '210mm' : '297mm');
    $cssHeight = $isF4Paper ? ($isPrintPortrait ? '330mm' : '215mm') : ($isPrintPortrait ? '297mm' : '210mm');
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Dokumen Resmi - {{ $letter->school->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        #paper-scroll-container .spr-letter-page { line-height: var(--page-line-height, 0.8); }
        #paper-scroll-container .spr-letter-page p, #paper-scroll-container .spr-letter-page li { margin-bottom: 0.5em; }
        .kop-surat-area { padding-bottom: 2px !important; margin-bottom: 25px !important; border-bottom-width: 3px !important; }
        .kop-surat-area div, .kop-surat-area p, .kop-surat-area span, .kop-surat-area td { line-height: 1 !important; margin-top: 0 !important; margin-bottom: 0 !important; }
        .kop-school-name { margin-bottom: 2px !important; display: block; }
        .signature-block p { margin-bottom: 0; line-height: 1.15 !important; }
        .archive-footer { position: absolute; bottom: 0.5cm !important; left: 1.5cm; right: 1.5cm; border-top: 1px solid #d2cdcd; padding-top: 5px; display: flex; gap: 15px; align-items: flex-start; }
        .archive-qr-wrapper { width: 70px; height: 70px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; background: #f9fafb; }
        .archive-qr-wrapper svg, .signature-qr svg { width: 100% !important; height: 100% !important; display: block; }
        .tte-official-box { border: 2px solid #000; border-radius: 15px; padding: 10px 15px; display: flex; align-items: center; gap: 15px; background: #fff; min-width: 320px; max-width: 380px; }
        .tte-official-logo img { width: 55px; height: 55px; object-fit: contain; }
        .tte-blue-title { color: #0033cc; font-size: 7pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; margin-bottom: 2px; }
        .tte-black-role { font-size: 8pt; font-weight: bold; text-transform: uppercase; color: #000; line-height: 1.2; margin-bottom: 12px; }
        .tte-signer-name { font-size: 9pt; font-weight: bold; text-decoration: underline; color: #000; line-height: 1.2; }
        .tte-signer-nip { font-size: 9pt; color: #000; line-height: 1.2; }
        .specimen-box { border: 2px solid #000; border-radius: 12px; padding: 10px 12px; display: flex; align-items: center; gap: 12px; background-color: #fff; max-width: 380px; width: 100%; margin: 5px auto 0 auto; text-align: left; }
        .specimen-logo { flex-shrink: 0; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-right: 1px solid #e5e7eb; padding-right: 10px; }
        .specimen-logo img { width: 100%; height: auto; object-fit: contain; }
        .specimen-text { flex-grow: 1; font-family: 'Arial', sans-serif; color: #000; }
        .specimen-header { font-size: 7pt; font-weight: 800; text-transform: uppercase; color: #374151; margin-bottom: 2px; letter-spacing: 0.5px; }
        .specimen-body { font-size: 8pt; line-height: 1.2; color: #4b5563; margin-bottom: 4px; }
        .specimen-name { font-size: 9pt; font-weight: bold; text-decoration: underline; color: #000; margin-top: 4px; font-family: 'Times New Roman', serif; }
        .specimen-meta { font-size: 8pt; color: #000; }
        .spr-letter-page { font-family: "Times New Roman", Times, serif; font-size: 11pt; color: #000; line-height: var(--page-line-height, 1); box-sizing: border-box; background: white; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .spr-letter-page p, .spr-letter-page li { margin-bottom: 0; }
        @media print {
            .no-print, header, .sidebar-info, .print-button-area { display: none !important; }
            body, main { display: block !important; background: white !important; margin: 0 !important; padding: 0 !important; }
            @page { size: {{ $cssPageSize }}; margin: 0mm !important; }
            body { visibility: hidden; }
            .print-area { visibility: visible; position: absolute; left: 0; top: 0; width: 100%; margin: 0 !important; padding: 0 !important; background: transparent !important; }
            #paper-scroll-container { background: transparent !important; padding: 0 !important; box-shadow: none !important; }
            #paper-scroll-container .spr-letter-page { visibility: visible; margin: 0 auto !important; box-shadow: none !important; border: none !important; width: {{ $cssWidth }} !important; min-width: {{ $cssWidth }} !important; max-width: {{ $cssWidth }} !important; height: {{ $cssHeight }} !important; transform: scale({{ $printScale }}); transform-origin: top center; page-break-after: always; break-after: page; }
            #paper-scroll-container .spr-letter-page:last-child { page-break-after: auto; break-after: auto; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col text-gray-900">


<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50 no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div>
            <h1 class="text-lg font-bold text-gray-900 leading-tight">Validasi Dokumen Resmi</h1>
            <p class="text-xs text-gray-500">{{ $letter->school->name }}</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-{{ $themeColor }}-100 text-{{ $themeColor }}-800 border border-{{ $themeColor }}-200">
            {{ $statusTitle }}
        </span>
    </div>
</header>

<main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-1 space-y-6 sidebar-info no-print">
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
                <button onclick="window.print()" class="w-full flex items-center justify-center px-4 py-3 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-colors">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak Dokumen (Print)
                </button>
                <a href="{{ route('login') }}" class="w-full block text-center px-4 py-3 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">Login ke Sistem Sekolah</a>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-gray-200 p-2 rounded shadow-inner print-area" id="paper-scroll-container">
                @if($isCertified && $letter->signed_file_path)
                    <div class="w-full h-[800px] bg-white rounded-lg overflow-hidden shadow-md relative">
                        <div class="bg-gray-700 text-white px-4 py-2 text-xs flex justify-between items-center">
                            <span>Preview Dokumen Tersertifikasi</span>
                            <a href="{{ asset('storage/'.$letter->signed_file_path) }}" download class="hover:text-blue-300 flex items-center gap-1">Download</a>
                        </div>
                        <iframe src="{{ asset('storage/'.$letter->signed_file_path) }}#toolbar=0" class="w-full h-full" frameborder="0"></iframe>
                    </div>
                @else
                    @foreach($pages as $idx => $page)
                        @php
                            $isPortrait = ($page['orientation'] ?? 'portrait') === 'portrait';
                            $isF4 = $paperSize === 'F4';
                            $width = $isPortrait ? ($isF4 ? '21.5cm' : '21cm') : ($isF4 ? '33cm' : '29.7cm');
                            $height = $isPortrait ? ($isF4 ? '33cm' : '29.7cm') : '21cm';
                            $lineHeight = $page['line_height'] ?? ($page['lineHeight'] ?? '1.15');
                            $showHeader = $useLetterhead && (($page['with_header'] ?? $page['showHeader'] ?? false));
                            $showSignature = ($page['with_signature'] ?? $page['showSignature'] ?? false);
                            $showFooterInfo = ($page['with_footer_info'] ?? $page['showFooterInfo'] ?? true);
                            $sigGap = ($signatureType === 'external' || $signatureType === 'wet') ? ($showFooterInfo ? 2.4 : 0.5) : ($showFooterInfo ? 1.8 : 0.9);
                        @endphp
                        <div class="spr-letter-page bg-white shadow-2xl relative flex flex-col text-black font-serif leading-relaxed transition-all duration-300 mb-6" style="width: {{ $width }}; min-height: {{ $height }}; padding-top: {{ $marginTop }}cm; padding-bottom: {{ $marginBottom }}cm; padding-left: {{ $marginLeft }}cm; padding-right: {{ $marginRight }}cm; --page-line-height: {{ $lineHeight }};">
                            @if($showHeader)
                                <div class="mb-4 border-b-2 border-black pb-4 select-none cursor-default kop-surat-area">
                                    <div class="flex items-center gap-4">
                                        <div class="w-24 flex justify-center items-center">
                                            @if($letter->school->logo_kiri)
                                                <img src="{{ asset('storage/'.$letter->school->logo_kiri) }}" class="w-20 h-20 object-contain" @if($logoMode === 'hidden') style="opacity:0;" @endif>
                                            @endif
                                        </div>
                                        <div class="flex-1 text-center">
                                            @forelse($letter->school->identityLines as $line)
                                                <div>{!! $line->text !!}</div>
                                            @empty
                                                <div class="font-bold text-lg uppercase">{{ $letter->school->name }}</div>
                                                <div class="text-sm">{{ $letter->school->address_line_1 ?? 'Alamat Sekolah' }}</div>
                                            @endforelse
                                        </div>
                                        <div class="w-24 flex justify-center items-center">
                                            @if($letter->school->logo_kanan)
                                                <img src="{{ asset('storage/'.$letter->school->logo_kanan) }}" class="w-20 h-20 object-contain" @if($logoMode !== 'dual') style="opacity:0;" @endif>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($idx === 0)
                                <div class="mt-0 mb-2 select-none">
                                    @if($datePosition === 'top_right' && $letter->template_type === 'standard')
                                        <div class="flex justify-end mb-2"><p>{{ $cityName }}, {{ $letter->created_at->translatedFormat('d F Y') }}</p></div>
                                    @endif

                                    @if($letter->template_type === 'standard')
                                        <table class="w-full max-w-lg mb-4 text-[11pt]">
                                            <tr><td class="w-24 align-top">Nomor</td><td class="w-4 align-top">:</td><td>{{ $letter->number ?? '[Otomatis]' }}</td></tr>
                                            <tr><td class="align-top">Lampiran</td><td class="align-top">:</td><td>{{ $letter->attachment_text ?? '-' }}</td></tr>
                                            <tr><td class="align-top">Perihal</td><td class="align-top">:</td><td class="font-bold">{{ $letter->subject }}</td></tr>
                                        </table>
                                        <div class="mb-4 text-[11pt]">
                                            <p>Kepada Yth,</p>
                                            <p class="font-bold">{{ $letter->recipient ?? '' }}</p>
                                            @if($addressType === 'place')
                                                <p>di Tempat</p>
                                            @else
                                                <div><p>di</p><p>{{ $fullAddress }}</p></div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-center mt-4 mb-4">
                                            <h2 class="font-bold text-xl uppercase underline decoration-2 mb-1">{{ $letter->subject ?: 'JUDUL SURAT' }}</h2>
                                            <p>Nomor: {{ $letter->number ?? '[Otomatis]' }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="flex-grow relative" style="line-height: {{ $lineHeight }};">
                                <div class="w-full h-full min-h-[200px] px-2 pb-4 text-[12pt]">{!! $page['content'] ?? '' !!}</div>
                            </div>

                            @if($showSignature)
                                <div class="flex justify-end select-none signature-block pr-0" style="margin-top: 0.3cm; margin-bottom: {{ $sigGap }}cm;">
                                    <div class="relative" style="min-width: 250px;">
                                        @if($datePosition === 'bottom_right' || $letter->template_type === 'centered')
                                            <div class="mb-2 text-center font-serif text-[11pt] w-full">
                                                <span>{{ $cityName }}</span>, <span>{{ $letter->created_at->translatedFormat('d F Y') }}</span>
                                            </div>
                                        @endif

                                        @if($signatureType === 'tte' || $signatureType === 'local')
                                            <div class="text-center">
                                                <p class="mb-1 text-sm">{{ $letter->signer_title ?? 'Kepala Sekolah' }},</p>
                                                <div class="flex flex-col items-center justify-center mt-1 mb-1">
                                                    <div class="signature-qr" style="width: 80px; height: 80px; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; background: #f0f0f0; overflow:hidden;">
                                                        {!! $qrCode !!}
                                                    </div>
                                                    <p class="text-[8pt] text-gray-500 italic leading-tight" style="margin-top: 0; margin-bottom: -2px; line-height: 1;">Ditandatangani secara elektronik</p>
                                                </div>
                                                <p class="font-bold underline mt-0 text-sm" style="margin-top: 0; line-height: 1.05;">{{ $letter->signer_name ?? $letter->school->principal_name ?? '...' }}</p>
                                                @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                                                    <p class="text-sm">NIP. {{ $nip }}</p>
                                                @endif
                                            </div>
                                        @elseif($signatureType === 'external')
                                            <div class="tte-official-box">
                                                <div class="tte-official-logo">
                                                    @if($letter->school->logo) <img src="{{ asset('storage/'.$letter->school->logo) }}">
                                                    @elseif($letter->school->logo_kiri) <img src="{{ asset('storage/'.$letter->school->logo_kiri) }}">
                                                    @else <div class="w-[55px] h-[55px] bg-gray-200 flex items-center justify-center text-[8px] rounded-full">Logo</div> @endif
                                                </div>
                                                <div class="text-left flex-1">
                                                    <div class="tte-blue-title">DITANDATANGANI SECARA ELEKTRONIK OLEH :</div>
                                                    <div class="tte-black-role">{{ $letter->signer_title ?? 'KEPALA SEKOLAH' }}</div>
                                                    <div style="height: 8px;"></div>
                                                    <div class="tte-signer-name">{{ $letter->signer_name ?? $letter->school->principal_name ?? 'Nama Kepala Sekolah' }}</div>
                                                    @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                                                        <div class="tte-signer-nip">NIP. {{ $nip }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @elseif($signatureType === 'wet')
                                            <div class="tte-official-box">
                                                <div class="tte-official-logo">
                                                    @if($letter->school->logo) <img src="{{ asset('storage/'.$letter->school->logo) }}">
                                                    @elseif($letter->school->logo_kiri) <img src="{{ asset('storage/'.$letter->school->logo_kiri) }}">
                                                    @else <div class="w-[55px] h-[55px] bg-gray-200 flex items-center justify-center text-[8px] rounded-full">Logo</div> @endif
                                                </div>
                                                <div class="text-left flex-1">
                                                    <div class="tte-blue-title" style="color: #444;">DITANDATANGANI SECARA LANGSUNG OLEH :</div>
                                                    <div class="tte-black-role">{{ $letter->signer_title ?? 'KEPALA SEKOLAH' }}</div>
                                                    <div style="height: 8px;"></div>
                                                    <div class="tte-signer-name">{{ $letter->signer_name ?? $letter->school->principal_name ?? 'Nama Kepala Sekolah' }}</div>
                                                    @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                                                        <div class="tte-signer-nip">NIP. {{ $nip }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if($showFooterInfo)
                                <div class="archive-footer select-none">
                                    @if($signatureType === 'external')
                                        <div class="flex items-start gap-4 w-full">
                                            <div class="archive-qr-wrapper flex-shrink-0" style="width: 70px; height: 70px; background: white; overflow:hidden;">
                                                {!! $qrCode !!}
                                            </div>
                                            <div class="flex-1">
                                                <div class="text-[9pt] text-black leading-snug mt-0">Dokumen ini telah ditandatangani menggunakan <strong>Sertifikat Elektronik</strong>.<br>Scan QR Code di samping untuk melihat arsip digital asli di server sekolah.</div>
                                                <div class="text-[8pt] text-gray-500 mt-1 leading-tight">Halaman validasi dokumen ini dapat diakses melalui:<br><span class="text-blue-600 underline break-all font-mono">{{ $validationUrl }}</span></div>
                                            </div>
                                        </div>
                                    @elseif($signatureType === 'tte' || $signatureType === 'local')
                                        <div class="flex items-start gap-4 w-full">
                                            <div class="archive-qr-wrapper flex-shrink-0" style="width: 70px; height: 70px; background: white; overflow:hidden;">
                                                {!! $qrCode !!}
                                            </div>
                                            <div class="flex-1">
                                                <div class="text-[9pt] font-bold text-gray-800">Informasi Validasi Dokumen</div>
                                                <div class="text-[8pt] text-gray-600 leading-tight mt-1">Dokumen ini telah ditandatangani secara elektronik (<strong>TTE Lokal</strong>). Untuk memverifikasi keaslian dan integritas dokumen, lakukan pemindaian QR Code atau kunjungi halaman validasi berikut:</div>
                                                <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">{{ $validationUrl }}</div>
                                            </div>
                                        </div>
                                    @elseif($signatureType === 'wet')
                                        <div class="flex items-start gap-4 w-full">
                                            <div class="archive-qr-wrapper flex-shrink-0" style="width: 70px; height: 70px; background: white; overflow:hidden;">
                                                {!! $qrCode !!}
                                            </div>
                                            <div class="flex-1">
                                                <div class="text-[9pt] font-bold text-gray-800">Arsip Digital Otentik</div>
                                                <div class="text-[8pt] text-gray-600 leading-tight mt-1">Surat ini telah ditandatangani secara langsung (basah). QR Code di samping merujuk pada arsip digital di server sekolah yang sesuai dan otentik dengan surat aslinya. Atau dapat diakses melalui link di bawah ini :</div>
                                                <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">{{ $validationUrl }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="absolute bottom-2 w-full text-center text-[10px] text-gray-400">- {{ $idx + 1 }} -</div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</main>
</body>
</html>
