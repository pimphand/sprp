{{-- resources/views/surat/pdf.blade.php --}}
@php
    $school       = $letter->school;
    $meta         = $letter->layout_meta ?? [];
    $margins      = $meta['margins'] ?? [];
    $paperSize    = $meta['paper_size'] ?? 'A4';
    $cityName     = $meta['city_name'] ?? str_replace(['Kab. ', 'Kota '], '', $school->address_line_2 ?? 'Tempat');

    $marginTop    = $margins['top']    ?? 1.5;
    $marginBottom = $margins['bottom'] ?? 1.3;
    $marginLeft   = $margins['left']   ?? 1.8;
    $marginRight  = $margins['right']  ?? 1.8;

    $logoMode      = $meta['logo_mode'] ?? 'single_left';
    $useLetterhead = (bool) $letter->use_letterhead;

    $signatureType     = $letter->signature_type ?? 'tte';
    $isWet             = ($signatureType === 'wet');
    $isCertified       = ($signatureType === 'certified');
    $isLocalTte        = ($signatureType === 'tte' || $signatureType === 'local');

    $addressType  = $meta['address_type'] ?? 'place';
    $fullAddress  = $meta['full_address'] ?? '...';
    $datePosition = $meta['date_position'] ?? 'top_right';

    // === Logo base64 untuk kop & spesimen ===
    $logoKiriData = null;
    if ($school->logo_kiri) {
        $logoKiriPath = storage_path('app/public/' . $school->logo_kiri);
        if (is_file($logoKiriPath)) {
            $logoKiriData = 'data:' . mime_content_type($logoKiriPath) . ';base64,' . base64_encode(file_get_contents($logoKiriPath));
        }
    }

    $logoKananData = null;
    if ($school->logo_kanan) {
        $logoKananPath = storage_path('app/public/' . $school->logo_kanan);
        if (is_file($logoKananPath)) {
            $logoKananData = 'data:' . mime_content_type($logoKananPath) . ';base64,' . base64_encode(file_get_contents($logoKananPath));
        }
    }

    // Logo yang dipakai di dalam kotak spesimen (ambil salah satu saja)
    $logoSpesimenData = $logoKiriData ?: $logoKananData;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $letter->subject }}</title>
    <style>
        @page {
            size: {{ $paperSize === 'A4' ? 'A4' : '210mm 330mm' }};
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", serif;
            font-size: 12pt;
        }
        .paper {
            width: {{ $paperSize === 'A4' ? '210mm' : '215mm' }};
            min-height: {{ $paperSize === 'A4' ? '297mm' : '330mm' }};
            padding: {{ $marginTop }}cm {{ $marginRight }}cm {{ $marginBottom }}cm {{ $marginLeft }}cm;
            box-sizing: border-box;
        }
        .kop-table td {
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .text-justify { text-align: justify; }

        .ttd-box {
            border: 2px solid #000;
            border-radius: 10px;
            padding: 6px 8px;
        }
        .ttd-inner-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ttd-logo-cell {
            width: 30px;
            border-right: 1px solid #ccc;
            text-align: center;
            padding-right: 6px;
        }
        .ttd-desc {
            font-size: 8pt;
            line-height: 1.25;
            padding-left: 6px;
        }

        .qr-footer {
            margin-top: 14px;
            border-top: 1px solid #ccc;
            padding-top: 4px;
        }
    </style>
</head>
<body>
<div class="paper">

    {{-- KOP SURAT --}}
    @if($useLetterhead)
        <table width="100%" class="kop-table" style="border-bottom:2px solid #000; padding-bottom:6px; margin-bottom:10px;">
            <tr>
                <td width="80" align="center">
                    @if($logoKiriData && $logoMode !== 'hidden')
                        <img src="{{ $logoKiriData }}" style="width:70px; height:70px; object-fit:contain;">
                    @endif
                </td>
                <td class="text-center">
                    @php
                        $identityLines = \App\Models\SchoolIdentityLine::where('school_id', $school->id)
                            ->orderBy('sort_order')
                            ->get();
                    @endphp
                    @foreach($identityLines as $line)
                        @php $fontPt = $loop->last ? 10 : ($line->font_size ?? 11); @endphp
                        <div style="font-size: {{ $fontPt }}pt; {{ $line->is_bold ? 'font-weight:700;' : '' }}">
                            {!! $line->text !!}
                        </div>
                    @endforeach
                </td>
                <td width="80" align="center">
                    @if($logoKananData && $logoMode === 'dual')
                        <img src="{{ $logoKananData }}" style="width:70px; height:70px; object-fit:contain;">
                    @endif
                </td>
            </tr>
        </table>
    @endif

    {{-- TANGGAL ATAS --}}
    @if($letter->template_type === 'standard' && $datePosition === 'top_right')
        <div style="text-align:right; margin-bottom:6px;">
            {{ $cityName }}, {{ $letter->created_at->translatedFormat('d F Y') }}
        </div>
    @endif

    {{-- HEADER STANDARD / CENTERED --}}
    @if($letter->template_type === 'standard')
        <table width="100%" style="margin-bottom:10px;">
            <tr>
                <td width="80">Nomor</td><td width="10">:</td><td>{{ $letter->number ?? '[Otomatis]' }}</td>
            </tr>
            <tr>
                <td>Lampiran</td><td>:</td><td>{{ $letter->attachment_text ?: '-' }}</td>
            </tr>
            <tr>
                <td>Perihal</td><td>:</td><td style="font-weight:bold;">{{ $letter->subject }}</td>
            </tr>
        </table>
        <div style="margin-bottom:10px;">
            <p>Kepada Yth,</p>
            <p style="font-weight:bold;">{{ $letter->recipient ?: '...' }}</p>
            @if($addressType === 'place')
                <p>di Tempat</p>
            @else
                <p>di</p>
                <p>{{ $fullAddress }}</p>
            @endif
        </div>
    @else
        <div class="text-center" style="margin-top:8px; margin-bottom:16px;">
            <div style="font-weight:bold; font-size:16pt; text-transform:uppercase; text-decoration:underline; margin-bottom:4px;">
                {{ $letter->subject ?: 'JUDUL SURAT' }}
            </div>
            <div>Nomor: {{ $letter->number ?? '[Otomatis]' }}</div>
        </div>
    @endif

    {{-- BODY --}}
    <div class="text-justify" style="margin-bottom:24px;">
        {!! $letter->body_html !!}
    </div>

    {{-- TANDA TANGAN --}}
    <div style="margin-top:8px; text-align:right;">
        <div style="display:inline-block; text-align:center; width:220px;">
            @if(($letter->template_type ?? 'standard') === 'centered' || $datePosition === 'bottom_right')
                <div style="margin-bottom:4px;">
                    {{ $cityName }}, {{ $letter->created_at->translatedFormat('d F Y') }}
                </div>
            @endif
            <div style="margin-bottom:4px;">
                {{ $letter->signer_title ?? 'Kepala Sekolah' }},
            </div>

            @if($isLocalTte)
                {{-- TTE lokal: ruang QR di area tanda tangan --}}
                <div style="margin:10px auto 4px auto; width:70px; height:70px; border:1px dashed #777;
                            display:block; font-size:8pt; line-height:70px;">
                    QR TTE
                </div>
                <div style="font-size:8pt; color:#555; font-style:italic;">
                    Ditandatangani secara elektronik (TTE Lokal)
                </div>
                @php
                    $nipPreview = $letter->signer_nip ?? ($school->principal_nip ?? null);
                @endphp
                <div style="margin-top:6px;">
                    <span style="font-weight:bold; text-decoration:underline; font-size:9pt;">
                        {{ $letter->signer_name ?? ($school->principal_name ?? '(Nama Kepala Sekolah)') }}
                    </span>
                    @if(!empty($nipPreview) && $nipPreview !== '-' && $nipPreview !== '0')
                        <br><span style="font-size:8pt;">NIP. {{ $nipPreview }}</span>
                    @endif
                </div>
            @elseif($isCertified)
                {{-- TTE eksternal/tersertifikasi: box resmi tanpa QR lokal --}}
                <div class="ttd-box" style="margin:6px auto 10px auto;">
                    <table class="ttd-inner-table">
                        <tr>
                            <td class="ttd-logo-cell">
                                @if($logoSpesimenData)
                                    <img src="{{ $logoSpesimenData }}" style="width:26px; height:26px; object-fit:contain;">
                                @else
                                    <span style="font-size:7pt; color:#999;">[Logo]</span>
                                @endif
                            </td>
                            <td class="ttd-desc">
                                <div style="font-weight:700; text-transform:uppercase; font-size:7pt;">DITANDATANGANI SECARA ELEKTRONIK OLEH :</div>
                                <div style="font-weight:800; font-size:8pt; text-transform:uppercase;">{{ $letter->signer_title ?? 'KEPALA SEKOLAH' }}</div>
                                <div style="margin-top:10px;"></div>
                                <div style="font-weight:bold; text-decoration:underline; font-size:9pt;">
                                    {{ $letter->signer_name ?? ($school->principal_name ?? '(Nama Kepala Sekolah)') }}
                                </div>
                                @php $nipPreview = $letter->signer_nip ?? ($school->principal_nip ?? null); @endphp
                                @if(!empty($nipPreview) && $nipPreview !== '-' && $nipPreview !== '0')
                                    <div style="font-size:8pt;">NIP. {{ $nipPreview }}</div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            @elseif($isWet)
                {{-- Tanda tangan basah: ruang kosong untuk tanda tangan manual --}}
                <div style="margin:18px 0 14px 0; height:90px;"></div>
                @php $nipPreview = $letter->signer_nip ?? ($school->principal_nip ?? null); @endphp
                <div style="margin-top:6px;">
                    <span style="font-weight:bold; text-decoration:underline; font-size:9pt;">
                        {{ $letter->signer_name ?? ($school->principal_name ?? '(Nama Kepala Sekolah)') }}
                    </span>
                    @if(!empty($nipPreview) && $nipPreview !== '-' && $nipPreview !== '0')
                        <br><span style="font-size:8pt;">NIP. {{ $nipPreview }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- FOOTER QR UNTUK BASAH & TTE EKSTERNAL --}}
    @if($isWet || $isCertified)
        <div class="qr-footer">
            <table width="100%">
                <tr>
                    <td width="55">
                        <div style="width:50px; height:50px; border:1px dashed #999; font-size:7pt;
                                    display:block; text-align:center; line-height:50px; color:#666;">
                            QR Arsip
                        </div>
                    </td>
                    <td style="font-size:8pt; color:#555;">
                        <strong>Arsip Digital Otentik</strong><br>
                        @if($isCertified)
                            Surat ini ditandatangani oleh pejabat berwenang dan dapat dibubuhi
                            <strong>Tanda Tangan Elektronik Tersertifikasi</strong>
                            pada berkas PDF resmi.
                        @else
                            Surat ini ditandatangani menggunakan tanda tangan dan cap basah pada lembar fisik.
                        @endif
                        <br>
                        QR Code di sebelah kiri akan mengarah ke halaman validasi dokumen
                        pada server sekolah, yang menampilkan arsip digital resmi dari surat ini.
                    </td>
                </tr>
            </table>
        </div>
    @endif

</div>
</body>
</html>
