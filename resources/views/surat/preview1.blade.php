{{-- resources/views/surat/preview.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        @php
            $hasSignedPdf = !empty($letter->signed_file_path);
        @endphp
        <div class="flex items-center justify-between no-print">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Preview Surat&nbsp;&nbsp;&nbsp;</h2>
            <div class="flex items-center gap-2">
                @if($hasSignedPdf)
                    <a href="{{ asset('storage/'.$letter->signed_file_path) }}" download
                    class="inline-flex items-center px-3 py-1.5 text-xs rounded bg-indigo-600 text-white hover:bg-indigo-700 font-bold shadow-sm transition">
                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download PDF (Sudah TTE)
                    </a>
                @endif
                <button onclick="window.print()"
                        class="inline-flex items-center px-3 py-1.5 text-xs rounded bg-slate-700 text-white hover:bg-slate-800 font-bold shadow-sm transition">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print Surat
                </button>
                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center px-3 py-1.5 text-xs rounded border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 transition">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $school  = $letter->school;
        $meta    = $letter->layout_meta ?? [];
        $margins = $meta['margins'] ?? [];

        // DATA HALAMAN – DISESUAIKAN DENGAN VALIDATE-LETTER
        $pages = $letter->content_data['pages'] ?? [];
        if (empty($pages)) {
            $pages = [[
                'id'              => 'p'.time(),
                'content'         => $letter->body_html ?? '<p>Ketik isi surat di sini...</p>',
                'with_header'     => $letter->use_letterhead ?? true,
                'with_signature'  => ($letter->signature_type !== null),
                'with_footer_info'=> true,
                'orientation'     => $letter->orientation ?? 'portrait',
                'line_height'     => $margins['line_height'] ?? '1.15',
            ]];
        }

        $paperSize    = $meta['paper_size'] ?? 'A4';
        $datePosition = $meta['date_position'] ?? 'top_right';
        $addressType  = $meta['address_type'] ?? 'place';
        $fullAddress  = $meta['full_address'] ?? null;

        $cityName = ($meta['city_name'] ?? null)
            ?: str_replace(['Kab. ', 'Kota '], '', $school->address_line_2 ?? 'Tempat');

        // Margin (cm) – samakan dengan public validate-letter
        $marginTop    = $margins['top']    ?? 1.5;
        $marginBottom = $margins['bottom'] ?? 1.5;
        $marginLeft   = $margins['left']   ?? 2.0;
        $marginRight  = $margins['right']  ?? 2.0;

        $hasRightLogo = (bool)($school->logo_kanan ?? null);
        $logoMode     = $meta['logo_mode'] ?? ($hasRightLogo ? 'dual' : 'single_left');
        $useLetterhead = (bool)($letter->use_letterhead ?? false);

        $signatureTypeRaw = $letter->signature_type ?? 'local';
        $signatureType    = $signatureTypeRaw === 'certified' ? 'external' : $signatureTypeRaw;
        $nip              = $letter->signer_nip ?? ($school->principal_nip ?? null);

        $validationUrl = $letter->validation_token
            ? route('public.letter.validate', $letter->validation_token)
            : url('/validasi-surat/TOKEN-AKAN-MUNCUL-DISINI');

        $isCertified = $signatureTypeRaw === 'certified' || !empty($letter->signed_file_path);
        $isWet       = $signatureType === 'wet';

        // PRINT CONFIG – di-sync dengan validate-letter
        $printScale       = 1.06;
        $printOrientation = $pages[0]['orientation'] ?? ($letter->orientation ?? 'portrait');
        $isPrintPortrait  = $printOrientation === 'portrait';
        $isF4Paper        = $paperSize === 'F4';

        $cssPageSize = $isF4Paper
            ? ($isPrintPortrait ? '215mm 330mm' : '330mm 215mm')
            : $paperSize.' '.$printOrientation;

        $cssWidth = $isF4Paper
            ? ($isPrintPortrait ? '215mm' : '330mm')
            : ($isPrintPortrait ? '210mm' : '297mm');

        $cssHeight = $isF4Paper
            ? ($isPrintPortrait ? '330mm' : '215mm')
            : ($isPrintPortrait ? '297mm' : '210mm');
    @endphp

<style>
    :root {
        --spr-serif-font: "Times New Roman", Times, serif;
    }

    @import url('https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;700&display=swap');

    /* ----- AREA KERTAS DI PREVIEW (SAMA DENGAN PUBLIC) ----- */
    #paper-container .spr-letter-page {
        font-family: "Times New Roman", Times, serif;
        font-size: 11pt;
        color: #000;
        line-height: var(--page-line-height, 0.8); /* SAMA dengan public */
        box-sizing: border-box;
        background: #ffffff;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    #paper-container .spr-letter-page p,
    #paper-container .spr-letter-page li {
        margin-bottom: 0.5em; /* SAMA seperti public */
    }

    .kop-surat-area {
        padding-bottom: 2px !important;
        margin-bottom: 25px !important;
        border-bottom-width: 3px !important;
    }

    .kop-surat-area div,
    .kop-surat-area p,
    .kop-surat-area span,
    .kop-surat-area td {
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

        .tte-official-box { border: 2px solid #000; border-radius: 15px; padding: 10px 15px; display: flex; align-items: center; gap: 15px; background: #fff; min-width: 320px; max-width: 380px; }
        .tte-official-logo img { width: 55px; height: 55px; object-fit: contain; }
        .tte-blue-title { color: #0033cc; font-size: 7pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; margin-bottom: 2px; }
        .tte-black-role { font-size: 8pt; font-weight: bold; text-transform: uppercase; color: #000; line-height: 1.2; margin-bottom: 12px; }
        .tte-signer-name { font-size: 9pt; font-weight: bold; text-decoration: underline; color: #000; line-height: 1.2; }
        .tte-signer-nip { font-size: 9pt; color: #000; line-height: 1.2; }

    /* WRAPPER PREVIEW (khusus layar admin) */
    .preview-wrapper {
        background-color: #f3f4f6;
        padding: 0;
        min-height: 25vh;

        /* tambahan supaya isi (status bar + kertas) ter-center */
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .spr-letter-page {
        font-family: var(--spr-serif-font);
        font-size: 11pt;
        color: #000;
        line-height: var(--page-line-height, 1);
        box-sizing: border-box;
        background: white;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;

        /* tambahan: center di dalam kontainer */
        margin-left: auto;
        margin-right: auto;
    }

    .sheet-shadow {
        box-shadow:
            0 10px 25px -5px rgba(0, 0, 0, 0.1),
            0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }

        @media print {
            /* samakan behaviour dengan validate-letter + sembunyikan layout app */
            .no-print,
            header,
            nav,
            footer,
            .sidebar-info,
            .print-button-area,
            .min-h-screen > div:first-child {
                display: none !important;
            }

            body {
                visibility: hidden;
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            @page {
                size: {{ $cssPageSize }};
                margin: 0mm !important;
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

            #paper-scroll-container .spr-letter-page {
                visibility: visible;
                margin: 0 auto !important;
                box-shadow: none !important;
                border: none !important;

                width: {{ $cssWidth }} !important;
                min-width: {{ $cssWidth }} !important;
                max-width: {{ $cssWidth }} !important;

                height: {{ $cssHeight }} !important;

                transform: scale({{ $printScale }});
                transform-origin: top center;

                page-break-after: always;
                break-after: page;
            }
            #paper-scroll-container .spr-letter-page:last-child {
                page-break-after: auto;
                break-after: auto;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>

    <div class="preview-wrapper print-area">
        {{-- Status Bar (Hanya tampil di layar) --}}
        <div class="max-w-4xl mx-auto mb-6 px-4 no-print">
            <div class="bg-white border px-4 py-2 rounded-lg shadow-sm flex items-center gap-3">
                <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold tracking-wider bg-gray-100 text-gray-600 border border-gray-200">
                    Status: {{ $letter->status }}
                </span>
                @if($isWet)
                    <span class="text-xs font-semibold text-amber-700 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        Tanda Tangan Basah
                    </span>
                @elseif($isCertified)
                    <span class="text-xs font-semibold text-blue-700 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        TTE Tersertifikasi (BsRE/External)
                    </span>
                @endif
            </div>
        </div>

        {{-- AREA KERTAS – disamakan dengan public validate-letter --}}
        <div class="max-w-5xl mx-auto w-full px-2">
            <div class="bg-gray-200 p-2 rounded shadow-inner" id="paper-scroll-container">
                @if($isCertified && $letter->signed_file_path)
                    <div class="w-full h-[800px] bg-white rounded-lg overflow-hidden shadow-md relative no-print">
                        <div class="bg-gray-700 text-white px-4 py-2 text-xs flex justify-between items-center">
                            <span>Preview Dokumen Tersertifikasi</span>
                            <a href="{{ asset('storage/'.$letter->signed_file_path) }}" download class="hover:text-blue-300 flex items-center gap-1">
                                Download
                            </a>
                        </div>
                        <iframe src="{{ asset('storage/'.$letter->signed_file_path) }}#toolbar=0"
                                class="w-full h-full" frameborder="0"></iframe>
                    </div>
                @else
                    @foreach($pages as $idx => $page)
                        @php
                            $isPortrait     = ($page['orientation'] ?? 'portrait') === 'portrait';
                            $isF4           = $paperSize === 'F4';
                            $width          = $isPortrait ? ($isF4 ? '21.5cm' : '21cm') : ($isF4 ? '33cm' : '29.7cm');
                            $height         = $isPortrait ? ($isF4 ? '33cm' : '29.7cm') : '21cm';
                            $lineHeight     = $page['line_height'] ?? ($page['lineHeight'] ?? '1.15');
                            $showHeader     = $useLetterhead && (($page['with_header'] ?? $page['showHeader'] ?? false));
                            $showSignature  = ($page['with_signature'] ?? $page['showSignature'] ?? false);
                            $showFooterInfo = ($page['with_footer_info'] ?? $page['showFooterInfo'] ?? true);
                            $sigGap         = ($signatureType === 'external' || $signatureType === 'wet')
                                ? ($showFooterInfo ? 2.4 : 0.5)
                                : ($showFooterInfo ? 1.8 : 0.9);
                        @endphp

                        <div class="spr-letter-page bg-white shadow-2xl relative flex flex-col text-black font-serif leading-relaxed transition-all duration-300 mb-6"
                             style="
                                width: {{ $width }};
                                min-height: {{ $height }};
                                padding-top: {{ $marginTop }}cm;
                                padding-bottom: {{ $marginBottom }}cm;
                                padding-left: {{ $marginLeft }}cm;
                                padding-right: {{ $marginRight }}cm;
                                --page-line-height: {{ $lineHeight }};
                             ">
                            {{-- KOP --}}
                            @if($showHeader)
                                <div class="mb-4 border-b-2 border-black pb-4 select-none cursor-default kop-surat-area">
                                    <div class="flex items-center gap-4">
                                        <div class="w-24 flex justify-center items-center">
                                            @if($school->logo_kiri)
                                                <img src="{{ asset('storage/'.$school->logo_kiri) }}"
                                                     class="w-20 h-20 object-contain"
                                                     @if($logoMode === 'hidden') style="opacity:0;" @endif>
                                            @endif
                                        </div>
                                        <div class="flex-1 text-center">
                                            @forelse($school->identityLines as $line)
                                                <div>{!! $line->text !!}</div>
                                            @empty
                                                <div class="font-bold text-lg uppercase">{{ $school->name }}</div>
                                                <div class="text-sm">{{ $school->address_line_1 ?? 'Alamat Sekolah' }}</div>
                                            @endforelse
                                        </div>
                                        <div class="w-24 flex justify-center items-center">
                                            @if($school->logo_kanan)
                                                <img src="{{ asset('storage/'.$school->logo_kanan) }}"
                                                     class="w-20 h-20 object-contain"
                                                     @if($logoMode !== 'dual') style="opacity:0;" @endif>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- META SURAT HALAMAN PERTAMA --}}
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

                            {{-- ISI SURAT --}}
                            <div class="flex-grow relative" style="line-height: {{ $lineHeight }};">
                                <div class="w-full h-full min-h-[200px] px-2 pb-4 text-[12pt]">
                                    {!! $page['content'] ?? '' !!}
                                </div>
                            </div>

                            {{-- TANDA TANGAN --}}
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
                                            <div class="text-center">
                                                <p class="mb-1 text-sm">{{ $letter->signer_title ?? 'Kepala Sekolah' }},</p>
                                                <div class="flex flex-col items-center justify-center mt-1 mb-1">
                                                    <div class="signature-qr" style="width: 80px; height: 80px;  display: flex; align-items: center; justify-content: center; overflow:hidden;">
          
                                                    </div>
                        
                                                </div>
                                                <p class="font-bold underline mt-0 text-sm" style="margin-top: 0; line-height: 1.05;">{{ $letter->signer_name ?? $letter->school->principal_name ?? '...' }}</p>
                                                @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                                                    <p class="text-sm">NIP. {{ $nip }}</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if($showFooterInfo)
                                <div class="archive-footer select-none">
                                    <div class="archive-qr-wrapper flex-shrink-0" style="background:white; overflow:hidden;">
                                        {!! $qrCode !!}
                                    </div>
                                    <div class="flex-1">
                                        @if($signatureType === 'external')
                                            <div class="text-[9pt] text-black leading-snug mt-0">
                                                Dokumen ini telah ditandatangani menggunakan
                                                <strong>Sertifikat Elektronik</strong>.<br>
                                                Scan QR Code di samping untuk melihat arsip digital asli di server sekolah.
                                            </div>
                                            <div class="text-[8pt] text-gray-500 mt-1 leading-tight">
                                                Halaman validasi dokumen ini dapat diakses melalui:<br>
                                                <span class="text-blue-600 underline break-all font-mono">
                                                    {{ $validationUrl }}
                                                </span>
                                            </div>
                                        @elseif($signatureType === 'tte' || $signatureType === 'local')
                                            <div class="text-[9pt] font-bold text-gray-800">
                                                Informasi Validasi Dokumen
                                            </div>
                                            <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                                                Dokumen ini telah ditandatangani secara elektronik
                                                (<strong>TTE Lokal</strong>). Untuk memverifikasi keaslian dan integritas
                                                dokumen, lakukan pemindaian QR Code atau kunjungi halaman validasi
                                                berikut:
                                            </div>
                                            <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">
                                                {{ $validationUrl }}
                                            </div>
                                        @elseif($signatureType === 'wet')
                                            <div class="text-[9pt] font-bold text-gray-800">
                                                Arsip Digital Otentik
                                            </div>
                                            <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                                                Surat ini telah ditandatangani secara langsung (basah). QR Code di
                                                samping merujuk pada arsip digital di server sekolah yang sesuai dan
                                                otentik dengan surat aslinya. Atau dapat diakses melalui link di bawah
                                                ini :
                                            </div>
                                            <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">
                                                {{ $validationUrl }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif


                            <div class="absolute bottom-2 w-full text-center text-[10px] text-gray-400">
                                - {{ $idx + 1 }} -
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
