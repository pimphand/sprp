<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between no-print">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Preview Surat
            </h2>
        </div>
    </x-slot>

    @php
        $school  = $letter->school;
        $meta    = $letter->layout_meta ?? [];
        $margins = $meta['margins'] ?? [];
        $pages   = $letter->content_data['pages'] ?? [];

        if (empty($pages)) {
            $pages = [[
                'id'               => 'p'.time(),
                'content'          => $letter->body_html ?? '<p>Ketik isi surat di sini...</p>',
                'with_header'      => $letter->use_letterhead ?? true,
                'with_signature'   => ($letter->signature_type !== null),
                'with_footer_info' => true,
                'orientation'      => $letter->orientation ?? 'portrait',
                'line_height'      => $margins['line_height'] ?? '1.15',
            ]];
        }

        $paperSize    = $meta['paper_size'] ?? 'A4';

        $printScalePortrait  = 1.065;
        $printScaleLandscape = 1.05;

        $isF4Paper = $paperSize === 'F4';

        $cssWidthPortrait  = $isF4Paper ? '215mm' : '210mm';
        $cssHeightPortrait = $isF4Paper ? '330mm' : '297mm';

        $cssWidthLandscape  = $isF4Paper ? '330mm' : '297mm';
        $cssHeightLandscape = $isF4Paper ? '215mm' : '210mm';

        $sizePortrait  = $cssWidthPortrait.' '.$cssHeightPortrait;
        $sizeLandscape = $cssWidthLandscape.' '.$cssHeightLandscape;

        $datePosition = $meta['date_position'] ?? 'top_right';
        $addressType  = $meta['address_type'] ?? 'place';
        $fullAddress  = $meta['full_address'] ?? null;

        $cityName = ($meta['city_name'] ?? null)
            ?: str_replace(['Kab. ', 'Kota '], '', $school->address_line_2 ?? 'Tempat');

        $marginTop    = $margins['top']    ?? 1.0;
        $marginBottom = $margins['bottom'] ?? 1.0;
        $marginLeft   = $margins['left']   ?? 1.3;
        $marginRight  = $margins['right']  ?? 1.3;

        $hasRightLogo  = (bool)($school->logo_kanan ?? null);
        $logoMode      = $meta['logo_mode'] ?? ($hasRightLogo ? 'dual' : 'single_left');
        $useLetterhead = (bool)($letter->use_letterhead ?? false);

        $signatureTypeRaw = $letter->signature_type ?? 'local';
        $signatureType    = $signatureTypeRaw === 'certified' ? 'external' : $signatureTypeRaw;
        $nip              = $letter->signer_nip ?? ($school->principal_nip ?? null);

        $validationUrl = $letter->validation_token
            ? route('public.letter.validate', $letter->validation_token)
            : url('/v/TOKEN-AKAN-MUNCUL-DISINI');

        $isCertified = $signatureTypeRaw === 'certified' || !empty($letter->signed_file_path);
        $isWet       = $signatureType === 'wet';

        $hasPortrait  = false;
        $hasLandscape = false;
        foreach ($pages as $p) {
            if (($p['orientation'] ?? 'portrait') === 'landscape') {
                $hasLandscape = true;
            } else {
                $hasPortrait = true;
            }
        }

        // Status file PDF TTE
        $hasSignedPdf     = !empty($letter->signed_file_path);
        $isCertifiedSigned = ($signatureType === 'external' || $signatureType === 'certified') && $hasSignedPdf;

        // Boleh print HTML jika approved/archived dan BUKAN TTE resmi yang sudah upload PDF
        $canPrint = in_array($letter->status, ['approved', 'archived']) && ! $isCertifiedSigned;
    @endphp

    @push('styles')
        <style>
            :root { --spr-serif-font: "Times New Roman", Times, serif; }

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
                bottom: 0.5cm !important;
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

                .letter-portrait .archive-footer { bottom: 0.5cm !important; }
                .letter-portrait .page-number { bottom: 0.3cm !important; }
                .letter-landscape .archive-footer { bottom: 0.5cm !important; }
                .letter-landscape .page-number { bottom: 0.3cm !important; }

                * {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
            }
        </style>
    @endpush

    <div class="preview-wrapper print-area" id="paper-container">
        {{-- Panel atas: status + tombol aksi --}}
        <div class="max-w-4xl mx-auto mb-3 px-4 no-print w-full">
            <div class="bg-white border px-4 py-3 rounded-lg shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                {{-- Badge status --}}
                <div class="flex items-center gap-3">
                    <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold tracking-wider bg-gray-100 text-gray-600 border border-gray-200">
                        {{ $letter->status }}
                    </span>
                    @if($isWet)
                        <span class="text-xs font-semibold text-amber-700">Tanda Tangan Basah</span>
                    @elseif($isCertified)
                        <span class="text-xs font-semibold text-blue-700">TTE Tersertifikasi</span>
                    @endif
                </div>

                {{-- Paket tombol aksi --}}
                <div class="flex items-center gap-2 flex-wrap md:justify-end">
                                        {{-- 4. Tombol kembali --}}
                    <a href="{{ url()->previous() }}"
                       class="inline-flex items-center px-3 py-1.5 text-xs rounded border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 transition">
                        &larr; Kembali
                    </a>

                    {{-- 1. Jika TTE resmi + sudah upload file -> Download PDF Resmi --}}
                    @if($isCertifiedSigned)
                        <a href="{{ asset('storage/'.$letter->signed_file_path) }}" download
                           class="flex items-center gap-2 px-4 py-2 rounded bg-indigo-700 text-white hover:bg-indigo-800 text-sm font-bold shadow transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download PDF Resmi
                        </a>

                    {{-- 2. Kalau boleh print HTML --}}
                    @elseif($canPrint)
                        @if($hasPortrait)
                            <button onclick="printDocs('portrait')"
                                    class="flex items-center gap-2 px-4 py-2 rounded bg-slate-800 text-white hover:bg-slate-700 text-sm font-bold shadow transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Print Portrait
                            </button>
                        @endif
                        @if($hasLandscape)
                            <button onclick="printDocs('landscape')"
                                    class="flex items-center gap-2 px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-500 text-sm font-bold shadow transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Print Landscape
                            </button>
                        @endif
                    @endif

                    {{-- 3. Tombol download PDF biasa (kalau ada signed_file_path) --}}
                    @if($hasSignedPdf)
                        <a href="{{ asset('storage/'.$letter->signed_file_path) }}" download
                           class="inline-flex items-center px-3 py-1.5 text-xs rounded bg-indigo-600 text-white hover:bg-indigo-700 font-bold shadow-sm transition">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download PDF
                        </a>
                    @endif

                    {{-- 5. Link ke halaman validasi (approved/archived + ada token) --}}
                    @if(in_array($letter->status, ['approved','archived']) && $letter->validation_token)
                        <a href="{{ $validationUrl }}" target="_blank"
                           class="flex items-center gap-1 px-3 py-1.5 rounded border border-blue-200 bg-blue-50 text-[11px] font-semibold text-blue-700 hover:bg-blue-100">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10 6h8m0 0v8m0-8L9 15M5 5v14h14" />
                            </svg>
                            Halaman Validasi
                        </a>
                    @endif
                </div>
            </div>

            {{-- Info tambahan di bawah panel tombol --}}
            @if($isCertifiedSigned)
                <div class="text-center mt-2 text-[10px] text-blue-600 italic font-medium">
                    Surat telah ditandatangani secara elektronik (Tersertifikasi).<br>
                    Silakan gunakan tombol <strong>Download PDF Resmi</strong> di atas untuk mendapatkan file sah.
                </div>
            @elseif($canPrint && $hasPortrait && $hasLandscape)
                <div class="text-center mt-2 text-[10px] text-gray-500 italic">
                    Dokumen memiliki orientasi campuran, silakan print bagian Portrait dan Landscape secara terpisah.
                </div>
            @endif
        </div>

        {{-- Area kertas / isi surat --}}
        <div class="max-w-6xl mx-auto w-full px-2">
            <div class="bg-gray-200 p-4 rounded shadow-inner min-h-[500px]" id="paper-scroll-container">
                @if($hasPortrait)
                    <div id="portraitPagesWrapper">
                        @foreach($pages as $idx => $page)
                            @if(($page['orientation'] ?? 'portrait') !== 'landscape')
                                @include('surat.partials.page-content', ['page' => $page, 'idx' => $idx])
                            @endif
                        @endforeach
                    </div>
                @endif

                @if($hasLandscape)
                    <div id="landscapePagesWrapper" class="mt-8 print:mt-0">
                        @foreach($pages as $idx => $page)
                            @if(($page['orientation'] ?? 'portrait') === 'landscape')
                                @include('surat.partials.page-content', ['page' => $page, 'idx' => $idx])
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const sizePortrait  = "{{ $sizePortrait }}";
            const sizeLandscape = "{{ $sizeLandscape }}";

            function printDocs(mode) {
                let cssSize = (mode === 'landscape') ? sizeLandscape : sizePortrait;

                let styleId  = 'print-page-style';
                let oldStyle = document.getElementById(styleId);
                if (oldStyle) oldStyle.remove();

                let style = document.createElement('style');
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
    @endpush
</x-app-layout>
