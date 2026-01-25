@php
    $signerTitle = $letter->signer_title ?? 'Kepala Sekolah';
    $signerName  = $letter->signer_name  ?? ($school->principal_name ?? 'Nama Kepala Sekolah');
    $nip         = $letter->signer_nip   ?? ($school->principal_nip ?? null);
    $cityName    = $letter->layout_meta['city_name'] ?? ($school->address_line_2 ?? 'Tempat');
    $currentDate = now()->translatedFormat('d F Y');
    $sigType     = $signatureType ?? 'local';
    $qrImage     = $qrBase64 ?? null;
    $isLandscape = !empty($isLandscape);
    $blankWetSignature = !empty($blankWetSignature);

    // Logo sekolah → jadikan base64 biar DomPDF nggak akses file://
    $schoolLogoBase64 = null;
    if (!empty($school->logo) && \Storage::disk('public')->exists($school->logo)) {
        $logoPath = \Storage::disk('public')->path($school->logo);
        $ext      = pathinfo($logoPath, PATHINFO_EXTENSION) ?: 'png';
        $schoolLogoBase64 = 'data:image/'.$ext.';base64,'.base64_encode(file_get_contents($logoPath));
    }

    // ==========================================
    // 🎛️ PENGATUR SKALA (SCALE CONTROLLER)
    // ==========================================
    $scale = 0.34;
    $baseFontSize = 12 * $scale;
@endphp


<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0px; }
        
        body { 
            font-family: 'Times New Roman', serif; 
            /* INI KUNCINYA: Semua ukuran di bawah mengacu pada font-size ini */
            font-size: {{ $baseFontSize }}pt; 
            margin: 0; padding: 0; color: #000;
            line-height: 1;
        }
        
        .main-container {
            position: fixed; 
            bottom: 0; 
            left: 0; 
            right: 0;
            width: 100%;
            background-color: #ffffff; 
            
            
            /* Gunakan 'em' agar padding ikut mengecil saat font dikecilkan */
            padding-top: 5pt;
            padding-left: 5pt;
            padding-right: 52pt;
            padding-bottom: 2pt;
        }

        /* Helpers */
        .font-bold { font-weight: bold; }
        .italic { font-style: italic; }
        .underline { text-decoration: underline; }
        
        table.layout-table { width: 100%; border-collapse: collapse; border: 0; }
        table.layout-table td { vertical-align: top; padding: 0; }

    .spacer {
        height: 4.4em;      /* tinggi area kosong untuk tanda tangan */
    }
/* Signature Block */
.signature-wrapper { width: 100%; margin-bottom: 0.5em; }

.signature-box-wrapper {
    float: right;
    width: 22em;
    text-align: center;
    margin-right: 0.9em;   /* untuk TTE Lokal yang sudah pas */
}

/* khusus TTE Tersertifikasi & Basah: geser lebih ke kiri */
.signature-box-wrapper--tte {
    margin-right: 3.8em;   /* kalau masih kepotong, naikin lagi sedikit */
}

.signature-box-wrapper--tte-landscape {
    margin-right: 4.7em;  /* silakan finetune 6–7em sampai pas */
}
        .qr-placeholder {
            /* Ukuran QR otomatis ikut skala font */
            width: 5.5em;  
            height: 5.5em;
            margin: 0.3em auto;
            display: flex; align-items: center; justify-content: center;
        }
        .qr-placeholder img { width: 100%; height: 100%; object-fit: contain; }

/* TTE Official Box – dibuat mirip preview */
    .tte-official-box {
        border: 1px solid #000;
        border-radius: 1.1em;          /* tadinya 0.5em → terlalu bulat */
        padding: 0.6em 0.9em;          /* mirip 10–15px di preview */
        background-color: #fff;
        margin-left: auto;
        width: 23.7em;                 /* panjang box → cegah teks biru turun ke baris 2 */
        display: table;
    }
        .tte-official-box .layout-table td {
        padding: 0;
    }

/* layout dalam box pakai tabel supaya DomPDF aman */
table.layout-table { width: 100%; border-collapse: collapse; border: 0; }
table.layout-table td { vertical-align: top; padding: 0; }


    /* Logo lebih kecil sedikit dari sebelumnya */
    .tte-logo {
        width: 3.5em;                  /* coba 3.0–3.2em sampai rasanya pas */
        height: 3.5em;
        object-fit: contain;
    }

    .tte-blue-title {
        color: #0033cc;
        font-size: 0.63em;             /* sedikit lebih kecil biar muat 1 baris */
        font-weight: bold;
        text-transform: uppercase;
        line-height: 1.2;
        margin-bottom: 0.2em;
    }

    .tte-black-role {
        font-size: 0.75em;
        font-weight: bold;
        text-transform: uppercase;
        color: #000;
        line-height: 1.2;
        margin-bottom: 0.7em;
    }

    .tte-name { font-size: 0.9em; font-weight: bold; text-decoration: underline; }
    .tte-nip  { font-size: 0.9em; }


/* Footer Archive */
.archive-footer {
    width: 100%;
    margin-top: 0.8em;
    font-size: 0.821em;          /* teks footer lebih kecil dari body */
}

/* Tabel footer + garis atas */
.footer-table {
    width: 96%;         /* ⬅ full di dalam main-container */
    margin: 0;           /* ⬅ tidak di-center lagi */
    border-top: 0.5pt solid #000;
    padding-top: 0.5em;
}

/* Kotak QR footer */
.archive-qr-wrap {
    width: 20pt;        /* kotak QR */
    height: 20pt;
    text-align: center;
    padding-top: 1.2pt;   /* jarak sedikit dari garis */
}

.archive-qr-wrap img {
    width: 18pt;        /* sedikit lebih kecil dari kotak */
    height: 18pt;       /* SAMA dengan width => pasti persegi */
    display: block;
    margin: 0 auto;
}

/* Teks footer di sebelah QR */
.archive-text-wrap {
    vertical-align: top;   /* ⬅ ini yang penting */
    padding-left: 0.9em; 
    padding-top: 1.2pt;  /* jarak dari QR */
    line-height: 1.1;
}


                
        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>

<div class="main-container clearfix">
@if(!empty($showSignature))
    {{-- BLOK TANDA TANGAN --}}
<div class="signature-wrapper clearfix">
    <div class="signature-box-wrapper
        @if(in_array($sigType, ['certified','wet']))
            {{ $isLandscape ? 'signature-box-wrapper--tte-landscape' : 'signature-box-wrapper--tte' }}
        @endif
    ">

            
            <div style="margin-bottom: 0.2em;">
                {{ $cityName }}, {{ $currentDate }}
            </div>

            {{-- 1. TTE LOKAL --}}
            @if($sigType === 'local')
                <div>
                    <div style="margin-bottom: 0.2em;">{{ $signerTitle }},</div>
                    
                    <div class="qr-placeholder">
                        @if(!empty($qrImage))
                            <img src="{{ $qrImage }}" alt="QR Code">
                        @else
                            <span style="font-size:0.8em; color:red;">NO QR</span>
                        @endif
                    </div>

                    <div style="font-size: 0.75em; font-style: italic; color: #6b7280; line-height: 1; margin-bottom: 0.2em;">
                        Ditandatangani secara elektronik
                    </div>

                    <div class="font-bold underline">
                        {{ $signerName }}
                    </div>
                    @if(!empty($nip) && $nip !== '-')
                        <div style="font-size: 0.9em;">NIP. {{ $nip }}</div>
                    @endif
                </div>


{{-- 2. TTE TERSERTIFIKASI --}}
@elseif($sigType === 'certified')
    <div class="tte-official-box">
        <table class="layout-table">
            <tr>
                <td style="width: 3.8em; vertical-align: middle; padding-right: 0.6em;">
                    @if(!empty($schoolLogoBase64))
                        <img src="{{ $schoolLogoBase64 }}" class="tte-logo">
                    @else
                        <div style="width: 3.2em; height: 3.2em; background: #e5e7eb; border-radius: 999px; text-align: center; line-height: 3.2em; font-size: 0.5em;">LOGO</div>
                    @endif
                </td>
                <td style="vertical-align: middle; text-align: left;">
                    <div class="tte-blue-title">DITANDATANGANI SECARA ELEKTRONIK OLEH :</div>
                    <div class="tte-black-role">{{ strtoupper($signerTitle) }}</div>
                    <div style="height: 0.8em;"></div>
                    <div class="tte-name">{{ $signerName }}</div>
                    @if(!empty($nip) && $nip !== '-')
                        <div class="tte-nip">NIP. {{ $nip }}</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

{{-- 3. TTE BASAH (WET) --}}
@elseif($sigType === 'wet')

    @if($blankWetSignature)
        {{-- VARIAN CETAK: blok kosong untuk tanda tangan manual --}}
        <div>
            <div style="margin-bottom: 0.2em;">{{ $signerTitle }},</div>

            <div class="spacer">
                {{-- area kosong untuk tanda tangan basah --}}
            </div>

            <div class="font-bold underline">
                {{ $signerName }}
            </div>
            @if(!empty($nip) && $nip !== '-')
                <div style="font-size: 0.9em;">NIP. {{ $nip }}</div>
            @endif
        </div>
    @else
        {{-- VARIAN ARSIP: kapsul spesimen seperti sekarang --}}
        <div class="tte-official-box">
            <table class="layout-table">
                <tr>
                    <td style="width: 3.5em; vertical-align: middle; padding-right: 0.5em;">
                        @if(!empty($schoolLogoBase64))
                            <img src="{{ $schoolLogoBase64 }}" style="width: 3em; height: 3em; object-fit: contain;">
                        @else
                            <div style="width: 3em; height: 3em; background: #e5e7eb; border-radius: 50%; text-align: center; line-height: 3em; font-size: 0.5em;">LOGO</div>
                        @endif
                    </td>
                    <td style="vertical-align: middle; text-align: left;">
                        <div class="tte-blue-title">DITANDATANGANI SECARA MANUAL (BASAH) OLEH :</div>
                        <div class="tte-black-role">{{ strtoupper($signerTitle) }}</div>
                        <div style="height: 0.8em;"></div>
                        <div class="tte-name">{{ $signerName }}</div>
                        @if(!empty($nip) && $nip !== '-')
                            <div class="tte-nip">NIP. {{ $nip }}</div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    @endif

@endif



        </div>
    </div>
@endif
    {{-- FOOTER INFO VALIDASI --}}
<div class="archive-footer">
        <table class="footer-table" cellpadding="0" cellspacing="0">
            <tr>
<td class="archive-qr-wrap">
    @if(!empty($qrImage))
        <img src="{{ $qrImage }}" alt="QR Code">
    @endif
</td>
                <td class="archive-text-wrap">
                    @if($sigType === 'certified')
                        <div class="font-bold" style="color:#000;">Dokumen TTE Tersertifikasi</div>
                        <div style="line-height: 1.2; margin-top:0.2em;">
                            Dokumen ini telah ditandatangani menggunakan Sertifikat Elektronik.
                            Scan QR Code untuk melihat arsip digital asli dan status validasinya.
                        </div>
                    @elseif($sigType === 'local')
                        <div class="font-bold" style="color:#000;">Informasi Validasi Dokumen</div>
                        <div style="line-height: 1.2; margin-top:0.2em;">
                            Dokumen ini telah ditandatangani secara elektronik (TTE Lokal).
                            Scan QR pada blok tanda tangan atau akses halaman validasi berikut.
                        </div>
                    @elseif($sigType === 'wet')
                        <div class="font-bold" style="color:#000;">Arsip Digital Otentik</div>
                        <div style="line-height: 1.2; margin-top:0.2em;">
                        Surat ini telah ditandatangani secara langsung (basah). QR Code merujuk pada arsip digital di server sekolah yang sesuai dengan surat asli.
                        </div>
                    @endif

                    <div style="font-size: 0.85em; color: #555; font-family: 'Courier New', monospace; margin-top: 0.3em; word-break: break-all;">
                        {{ route('public.letter.validate', $letter->validation_token ?? 'preview') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>