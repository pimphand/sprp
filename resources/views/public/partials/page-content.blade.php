@php
    $orientation    = $page['orientation'] ?? 'portrait';
    $isLandscape    = $orientation === 'landscape';
    $isF4           = $paperSize === 'F4';

    if ($isLandscape) {
        $width  = $isF4 ? '330mm' : '297mm';
        $height = $isF4 ? '215mm' : '210mm';
    } else {
        $width  = $isF4 ? '215mm' : '210mm';
        $height = $isF4 ? '330mm' : '297mm';
    }

    $lineHeight     = $page['line_height'] ?? '1.15';
    $showHeader     = $useLetterhead && (($page['with_header'] ?? $page['showHeader'] ?? false));
    $showSignature  = ($page['with_signature'] ?? $page['showSignature'] ?? false);
    $showFooterInfo = ($page['with_footer_info'] ?? $page['showFooterInfo'] ?? true);

    // padding bawah tetap ikut margin setting
    $actualBottom = $marginBottom;

    // === SAMAKAN LOGIKA DENGAN EDITOR (create.blade.php) ===
    $hasFooterInfo   = $showFooterInfo;
    $hasPrincipalNip = !empty($school->principal_nip)
        && $school->principal_nip !== '-'
        && $school->principal_nip !== '0';

    $nipExtra = $hasPrincipalNip ? 0.4 : 0.0;

    // jarak dari area isi ke blok TTD
    $signatureMarginTop = 0.3; // cm

    // tinggi cadangan blok TTD
    if (in_array($signatureType, ['external', 'wet'], true)) {
        $signatureReserve = 1.4 + $nipExtra;
    } else {
        $signatureReserve = 1.2 + $nipExtra;
    }

    // jarak dari blok TTD ke blok info (footer arsip)
    if (in_array($signatureType, ['external', 'wet'], true)) {
        $sigGap = $hasFooterInfo ? 2.6 : 0.5;
    } else {
        $sigGap = $hasFooterInfo ? 2.8 : 0.9;
    }

    $signerTitle = $letter->signer_title ?? 'Kepala Sekolah';
    $signerName  = $letter->signer_name
        ?? ($letter->school->principal_name ?? $school->principal_name ?? 'Nama Kepala Sekolah');

    // ====== BARU: HITUNG SAFE HEIGHT AREA ISI (DALAM CM) ======
    // sama logika dengan calculateSafeHeight() di create.blade.php
    $paperHeightCm = $isLandscape
        ? 21.0
        : ($isF4 ? 33.0 : 29.7);

    $mt = (float) $marginTop;
    $mb = (float) $marginBottom;

    $usedHeightCm = 0.0;

    if ($showHeader) {
        $usedHeightCm += 3.8; // tinggi kop di editor
    }

    if ($idx === 0) {
        $datePos      = $datePosition ?? 'top_right';
        $metaReserve  = ($datePos === 'bottom_right') ? 3.0 : 3.7;
        $usedHeightCm += $metaReserve;

        if ($letter->template_type === 'centered') {
            $usedHeightCm += 0.5;
        }
    }

    if ($showSignature) {
        $usedHeightCm += $signatureMarginTop + $signatureReserve + $sigGap;
    }

    if ($showFooterInfo) {
        $usedHeightCm += 1.5; // tinggi blok footer info
    }

    $safeBodyHeightCm = $paperHeightCm - $mt - $mb - $usedHeightCm - 0.2;
    if ($safeBodyHeightCm < 5) {
        $safeBodyHeightCm = 5; // guard minimal
    }
@endphp




<div class="spr-letter-page bg-white shadow-2xl relative flex flex-col text-black font-serif leading-relaxed {{ $isLandscape ? 'letter-landscape' : 'letter-portrait' }}"
     style="
        width: {{ $width }};
        height: {{ $height }};
        padding-top: {{ $marginTop }}cm;
        padding-bottom: {{ $actualBottom }}cm;
        padding-left: {{ $marginLeft }}cm;
        padding-right: {{ $marginRight }}cm;
        --page-line-height: {{ $lineHeight }};
     ">

    @if($showHeader)
        <div class="mb-4 border-b-2 border-black pb-4 select-none kop-surat-area">
            <div class="flex items-center gap-4">
                <div class="w-24 flex justify-center items-center">
                    @if($school->logo_kiri)
                        <img src="{{ asset('storage/'.$school->logo_kiri) }}" class="w-20 h-20 object-contain" @if($logoMode === 'hidden') style="opacity:0;" @endif>
                    @endif
                </div>
                <div class="flex-1 text-center">
                    @forelse($school->identityLines as $line)
                        <div>{!! $line->text !!}</div>
                    @empty
                        <div class="font-bold text-lg uppercase">{{ $school->name }}</div>
                        <div class="text-sm">{{ $school->address_line_1 }}</div>
                    @endforelse
                </div>
                <div class="w-24 flex justify-center items-center">
                    @if($school->logo_kanan)
                        <img src="{{ asset('storage/'.$school->logo_kanan) }}" class="w-20 h-20 object-contain" @if($logoMode !== 'dual') style="opacity:0;" @endif>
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
                    <h2 class="font-bold text-xl uppercase underline decoration-2 mb-1">{{ $letter->subject }}</h2>
                    <p>Nomor: {{ $letter->number ?? '[Otomatis]' }}</p>
                </div>
            @endif
        </div>
    @endif

<div class="flex-grow relative" style="line-height: {{ $lineHeight }};">
    <div class="w-full h-full px-2 pb-4 text-[12pt]"
         style="min-height: {{ $safeBodyHeightCm }}cm;">
        {!! $page['content'] ?? '' !!}
    </div>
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
                        <p class="mb-1 text-sm">{{ $signerTitle }},</p>
                        <div class="flex flex-col items-center justify-center mt-1 mb-1">
                            <div class="signature-qr" style="width: 80px; height: 80px; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; background: #f0f0f0; overflow:hidden;">{!! $qrCode !!}</div>
                            <p class="text-[8pt] text-gray-500 italic leading-tight" style="margin-top: 0; margin-bottom: -2px; line-height: 1;">Ditandatangani secara elektronik</p>
                        </div>
                        <p class="font-bold underline mt-0 text-sm" style="margin-top: 0; line-height: 1.05;">{{ $signerName }}</p>
                        @if(!empty($nip)) <p class="text-sm">NIP. {{ $nip }}</p> @endif
                    </div>
                @elseif($signatureType === 'external')
                    <div class="tte-official-box">
                        <div class="tte-official-logo">
                            @if($school->logo) <img src="{{ asset('storage/'.$school->logo) }}">
                            @elseif($school->logo_kiri) <img src="{{ asset('storage/'.$school->logo_kiri) }}">
                            @else <div class="w-[55px] h-[55px] bg-gray-200"></div> @endif
                        </div>
                        <div class="text-left flex-1">
                            <div class="tte-blue-title">DITANDATANGANI SECARA ELEKTRONIK OLEH :</div>
                            <div class="tte-black-role">{{ $signerTitle }}</div>
                            <div style="height: 8px;"></div>
                            <div class="tte-signer-name">{{ $signerName }}</div>
                            @if(!empty($nip)) <div class="tte-signer-nip">NIP. {{ $nip }}</div> @endif
                        </div>
                    </div>
                @elseif($signatureType === 'wet')
                    <div class="tte-official-box">
                        <div class="tte-official-logo">
                            @if($school->logo) <img src="{{ asset('storage/'.$school->logo) }}">
                            @elseif($school->logo_kiri) <img src="{{ asset('storage/'.$school->logo_kiri) }}">
                            @else <div class="w-[55px] h-[55px] bg-gray-200"></div> @endif
                        </div>
                            <div class="text-left flex-1">
                                <div class="tte-blue-title" style="color: #444;">DITANDATANGANI SECARA LANGSUNG OLEH :</div>
                                <div class="tte-black-role">{{ $signerTitle }}</div>
                                <div style="height: 8px;"></div>
                            <div class="tte-signer-name">{{ $signerName }}</div>
                            @if(!empty($nip)) <div class="tte-signer-nip">NIP. {{ $nip }}</div> @endif
                            </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if($showFooterInfo)
        <div class="archive-footer select-none">
            <div class="archive-qr-wrapper flex-shrink-0" style="background:white; overflow:hidden;">{!! $qrCode !!}</div>
            <div class="flex-1">
                @if($signatureType === 'external')
                                    <div class="text-[9pt] text-black leading-snug mt-0">
                    Dokumen ini telah ditandatangani menggunakan
                    <strong>Sertifikat Elektronik</strong>.<br>
                    Scan QR Code di samping untuk melihat arsip digital asli di server sekolah.
                </div>
                <div class="text-[8pt] text-gray-500 mt-1 leading-tight">
                    Halaman validasi dokumen ini dapat diakses melalui:<br>
                </div>
                @elseif($signatureType === 'tte' || $signatureType === 'local')
                <div class="text-[9pt] font-bold text-gray-800">
                    Informasi Validasi Dokumen
                </div>
                <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                    Dokumen ini telah ditandatangani secara elektronik (<strong>TTE Lokal</strong>).
                    Untuk memverifikasi keaslian dan integritas dokumen, lakukan pemindaian
                    QR Code pada blok tanda tangan atau kunjungi halaman validasi berikut:
                </div>
                @elseif($signatureType === 'wet')
                <div class="text-[9pt] font-bold text-gray-800">
                    Arsip Digital Otentik
                </div>
                <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                    Surat ini telah ditandatangani secara langsung (basah). QR Code di samping
                    merujuk pada arsip digital di server sekolah yang sesuai dan otentik dengan
                    surat aslinya. Atau dapat diakses melalui link di bawah ini :
                </div>
                @endif
                <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">{{ $validationUrl }}</div>
            </div>
        </div>
    @endif

    <div class="absolute w-full text-center text-[10px] text-gray-400 page-number">
        - {{ $idx + 1 }} -
    </div>
</div>
