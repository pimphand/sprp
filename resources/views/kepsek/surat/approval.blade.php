<x-app-layout>
    @php
        $user    = auth()->user();
        $school  = $letter->school ?? $user->school;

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
        
        $printScalePortrait  = 1.9; 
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

        $cityNameMeta = $meta['city_name'] ?? null;
        $cityName = $cityNameMeta ?: str_replace(['Kab. ', 'Kota '], '', $school->address_line_2 ?? 'Tempat');

        $marginTop    = $margins['top']    ?? 1.5;
        $marginBottom = $margins['bottom'] ?? 1.5;
        $marginLeft   = $margins['left']   ?? 2.0;
        $marginRight  = $margins['right']  ?? 2.0;

        $hasRightLogo  = (bool)($school->logo_kanan ?? null);
        $logoMode      = $meta['logo_mode'] ?? ($hasRightLogo ? 'dual' : 'single_left');
        $useLetterhead = (bool)($letter->use_letterhead ?? false);

        $signatureTypeRaw = $letter->signature_type ?? 'local';
        $signatureType    = $signatureTypeRaw === 'certified' ? 'external' : $signatureTypeRaw;
        
        $nip              = $school->principal_nip ?? null; 

        $statusBadgeClass = match($letter->status) {
            'draft'    => 'bg-yellow-100 text-yellow-800',
            'booked'   => 'bg-blue-100 text-blue-800',
            'pending'  => 'bg-orange-100 text-orange-800',
            'revision' => 'bg-red-100 text-red-800',
            'approved' => 'bg-emerald-100 text-emerald-800',
            'archived' => 'bg-green-100 text-green-800',
            default    => 'bg-gray-100 text-gray-800',
        };

        $hasPortrait  = false;
        $hasLandscape = false;
        foreach ($pages as $p) {
            if (($p['orientation'] ?? 'portrait') === 'landscape') {
                $hasLandscape = true;
            } else {
                $hasPortrait = true;
            }
        }
    @endphp

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 no-print">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('kepsek.surat.index') }}"
                   class="inline-flex items-center gap-1 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    ← Kembali
                </a>
                <h2 class="font-semibold text-lg sm:text-xl">Persetujuan Surat</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3 w-full sm:w-auto">
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusBadgeClass }}">
                    {{ strtoupper($letter->status) }}
                </span>
            </div>
        </div>
        @if($hasPortrait && $hasLandscape)
            <p class="mt-2 text-[10px] text-gray-500 italic no-print">
                Surat orientasi campuran, print terpisah.
            </p>
        @endif
    </x-slot>

    @push('styles')
        <style>
            :root { --spr-serif-font: "Times New Roman", Times, serif; }
            @import url('https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;700&display=swap');

            .spr-letter-page {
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

            .spr-letter-page p,
            .spr-letter-page li {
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
                bottom: 0.7cm;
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
            .archive-qr-wrapper svg, .signature-qr svg { width: 100% !important; height: 100% !important; display: block; }

            .tte-official-box { border: 2px solid #000; border-radius: 15px; padding: 10px 15px; display: flex; align-items: center; gap: 15px; background: #fff; min-width: 320px; max-width: 380px; }
            .tte-official-logo img { width: 55px; height: 55px; object-fit: contain; }
            .tte-blue-title { color: #0033cc; font-size: 7pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; margin-bottom: 2px; }
            .tte-black-role { font-size: 8pt; font-weight: bold; text-transform: uppercase; color: #000; line-height: 1.2; margin-bottom: 12px; }
            .tte-signer-name { font-size: 9pt; font-weight: bold; text-decoration: underline; color: #000; line-height: 1.2; }
            .tte-signer-nip { font-size: 9pt; color: #000; line-height: 1.2; }

            .page-number { bottom: 0.2cm; }

            @media print {
                body.printing-portrait #landscapePagesWrapper { display: none !important; }
                body.printing-landscape #portraitPagesWrapper { display: none !important; }

                .no-print, header, nav, footer, .print-button-area, .min-h-screen > div:first-child {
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
    @endpush

    <div class="p-4 sm:p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="space-y-4 lg:col-span-1 no-print order-first lg:order-none">
                <div class="bg-white rounded shadow p-4 space-y-3">
                    <h3 class="font-semibold text-sm mb-2">Detail Pengajuan</h3>
                    <dl class="text-xs space-y-1">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Pembuat</dt>
                            <dd class="font-medium text-gray-900">{{ $letter->creator?->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Divisi</dt>
                            <dd class="font-medium text-gray-900">{{ $letter->division?->name ?? 'Umum' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Tanggal Diajukan</dt>
                            <dd class="font-medium text-gray-900">
                                {{ optional($letter->created_at)->format('d M Y, H:i') }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white rounded shadow p-4 space-y-3">
                    <h3 class="font-semibold text-sm">Tindakan Kepala Sekolah</h3>

                    <form method="POST" action="{{ route('kepsek.surat.approve', $letter) }}" class="space-y-3">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex justify-center items-center rounded-md bg-emerald-600 px-4 py-3 sm:py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            Setujui & Terbitkan
                        </button>
                    </form>

                    <form method="POST" action="{{ route('kepsek.surat.send-back', $letter) }}" class="space-y-3 mt-3">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Catatan Revisi (Jika ditolak)
                            </label>
                            <textarea name="rejection_note" rows="4"
                                      class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-300"
                                      placeholder="Tulis alasan penolakan atau bagian yang perlu direvisi...">{{ old('rejection_note') }}</textarea>
                            @error('rejection_note')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                                class="w-full inline-flex justify-center items-center rounded-md bg-red-600 px-4 py-3 sm:py-2 text-sm font-semibold text-white hover:bg-red-700">
                            Kembalikan untuk Revisi
                        </button>
                    </form>

                    <p class="text-[11px] text-gray-500 mt-2">
                        Gunakan tombol Print di header untuk mencetak.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-gray-200 p-2 sm:p-4 rounded shadow-inner min-h-[500px] print-area overflow-x-auto" id="paper-container">
                    <div class="flex flex-col items-center gap-6 min-w-max" id="paper-scroll-container">
                        
                        @if($hasPortrait)
                            <div id="portraitPagesWrapper" class="w-full flex flex-col items-center gap-6">
                                @foreach($pages as $idx => $page)
                                    @if(($page['orientation'] ?? 'portrait') !== 'landscape')
                                        @include('surat.partials.page-content', [
                                            'page'          => $page,
                                            'idx'           => $idx,
                                            'paperSize'     => $paperSize,
                                            'marginTop'     => $marginTop,
                                            'marginBottom'  => $marginBottom,
                                            'marginLeft'    => $marginLeft,
                                            'marginRight'   => $marginRight,
                                            'useLetterhead' => $useLetterhead,
                                            'logoMode'      => $logoMode,
                                            'school'        => $school,
                                            'datePosition'  => $datePosition,
                                            'addressType'   => $addressType,
                                            'fullAddress'   => $fullAddress,
                                            'cityName'      => $cityName,
                                            'letter'        => $letter,
                                            'signatureType' => $signatureType,
                                            'nip'           => $nip,
                                            'qrCode'        => '<span style="font-size:8px;">[QR PREVIEW]</span>',
                                            'validationUrl' => '#',
                                        ])
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if($hasLandscape)
                            <div id="landscapePagesWrapper" class="w-full flex flex-col items-center gap-6 mt-4 print:mt-0">
                                @foreach($pages as $idx => $page)
                                    @if(($page['orientation'] ?? 'portrait') === 'landscape')
                                        @include('surat.partials.page-content', [
                                            'page'          => $page,
                                            'idx'           => $idx,
                                            'paperSize'     => $paperSize,
                                            'marginTop'     => $marginTop,
                                            'marginBottom'  => $marginBottom,
                                            'marginLeft'    => $marginLeft,
                                            'marginRight'   => $marginRight,
                                            'useLetterhead' => $useLetterhead,
                                            'logoMode'      => $logoMode,
                                            'school'        => $school,
                                            'datePosition'  => $datePosition,
                                            'addressType'   => $addressType,
                                            'fullAddress'   => $fullAddress,
                                            'cityName'      => $cityName,
                                            'letter'        => $letter,
                                            'signatureType' => $signatureType,
                                            'nip'           => $nip,
                                            'qrCode'        => '<span style="font-size:8px;">[QR PREVIEW]</span>',
                                            'validationUrl' => '#',
                                        ])
                                    @endif
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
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

                setTimeout(() => window.print(), 100);
            }
        </script>
    @endpush
</x-app-layout>