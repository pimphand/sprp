<!DOCTYPE html>
<html>
<head>
    <title>Surat Keterangan {{ $exitReason === 'pindah' ? 'Pindah Sekolah' : 'Keluar' }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color:#000;
        }
        .container { width: 100%; margin: 0 auto; padding: 0; }
        .content p { margin: 0 0 5px 0; }
        .student-info table { border-collapse: collapse; width: auto; margin-left: 20px; }
        .student-info td { border: none; padding: 1px 5px; }
        .signature-wrapper { width: 100%; margin-top: 30px; }
        .signature { width: 40%; float: right; text-align: center; }
        .signature .signature-space { height: 60px; }
        .clearfix::after { content: ""; clear: both; display: table; }

        .header-container { text-align: center; margin-bottom: 20px; }
        .kop-surat-table { width: 100%; border: none; }
        .kop-surat-table td { border: none; vertical-align: middle; }
        .kop-logo { width: 90px; }
        .kop-logo img { max-height: 75px; width: auto; }
        .kop-text { line-height: 1.1; font-size: 12pt; }
        .kop-text * { margin: 0; padding: 0; }
        .kop-divider { border-top: 3px solid #000; margin-top: 2px; }
        .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; }
    </style>
</head>
<body>
<div class="container">

    {{-- KOP SURAT – SAMA DENGAN SURAT TUNGGAKAN --}}
    <div class="header-container">
        <table class="kop-surat-table">
            <tr>
                <td class="kop-logo">
                    @if($logoKiriBase64)
                        <img src="{{ $logoKiriBase64 }}">
                    @endif
                </td>
                <td class="kop-text">
                    @foreach($school->identityLines as $line)
                        {!! $line->text !!}
                    @endforeach
                </td>
                <td class="kop-logo">
                    @if($logoKananBase64)
                        <img src="{{ $logoKananBase64 }}">
                    @endif
                </td>
            </tr>
        </table>
        <div class="kop-divider"></div>
        <div class="kop-divider-thin"></div>
    </div>

    <div class="content">

        <p style="text-align:center; font-weight:bold; text-decoration:underline; margin-top:10px;">
            SURAT KETERANGAN
        </p>
        <p style="text-align:center; margin-bottom:15px;">
            Nomor : ..................................
        </p>

        <p>Yang bertanda tangan di bawah ini, Kepala {{ $school->name ?? '........................' }}, menerangkan bahwa:</p>

        @php
            $alamatBaris1 = trim(
                ($student->address ?? '') .
                ' RT ' . ($student->rt ?? '-') .
                ' / RW ' . ($student->rw ?? '-')
            );

            $alamatBaris2 = trim(
                'Desa/Kel. ' . ($student->village->name ?? '-') .
                ', Kec. ' . ($student->district->name ?? '-')
            );

            $alamatBaris3 = trim(
                  \Illuminate\Support\Str::title($student->regency->name ?? '-') .
                ', Prov. ' .  \Illuminate\Support\Str::title($student->province->name ?? '-')
            );

            // Label manusiawi untuk alasan keluar
            $exitReasonLabels = [
                'pindah'          => 'Pindah Sekolah',
                'keluar'          => 'Mengundurkan Diri',
                'dikeluarkan'     => 'Dikeluarkan oleh Sekolah',
                'meninggal_dunia' => 'Meninggal Dunia',
                'hilang'          => 'Hilang / Tidak Diketahui',
                'lainnya'         => 'Lainnya',
            ];
            $exitReasonText = $exitReasonLabels[$exitReason] ?? ucfirst(str_replace('_',' ', (string) $exitReason));
        @endphp

        <div class="student-info" style="margin-top:5px;">
            <table>
                <tr>
                    <td style="width:130px;">Nama</td>
                    <td>: <strong>{{ $student->full_name }}</strong></td>
                </tr>
                <tr>
                    <td>NIS</td>
                    <td>: {{ $student->nis }}</td>
                </tr>
                <tr>
                    <td>NISN</td>
                    <td>: {{ $student->nisn ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Kelas Terakhir</td>
                    <td>: {{ $enrollment->studentClass->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tahun Ajaran</td>
                    <td>: {{ $enrollment->academicYear->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Alasan Keluar</td>
                    <td>: {{ $exitReasonText }}</td>
                </tr>
                @if(!empty($exitNote))
                    <tr>
                        <td>Keterangan Alasan</td>
                        <td>: {{ $exitNote }}</td>
                    </tr>
                @endif
                <tr>
                    <td>Alamat</td>
                    <td>: {{ $alamatBaris1 }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>&nbsp;&nbsp;{{ $alamatBaris2 }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>&nbsp;&nbsp;{{ $alamatBaris3 }}</td>
                </tr>
                <tr>
                    <td>Nama Ayah</td>
                    <td>: {{ $student->father_name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Nama Ibu</td>
                    <td>: {{ $student->mother_name ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <br>
        @if ($exitReason === 'pindah')
            <p>Benar bahwa siswa tersebut di atas terhitung mulai tanggal
                {{ \Carbon\Carbon::parse($exitDate)->isoFormat('D MMMM YYYY') }}
                <strong>pindah sekolah</strong> ke:</p>

            <div class="student-info" style="margin-top:5px;">
                <table>
                    <tr>
                        <td style="width:130px;">Nama Sekolah</td>
                        <td>: {{ $destName ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat Sekolah</td>
                        <td>: {!! nl2br(e($destAddress ?? '-')) !!}</td>
                    </tr>
                    @if($transferKey)
                        <tr>
                            <td>Key Tarik Data</td>
                            <td>: <strong>{{ $transferKey }}</strong></td>
                        </tr>
                    @endif
                </table>
            </div>

            <p style="margin-top:10px;">
                Key tarik data di atas dapat digunakan oleh sekolah tujuan pada sistem
                <strong>SPR School Project</strong> untuk menarik data siswa secara otomatis melalui API.
            </p>

        @elseif ($exitReason === 'meninggal_dunia')
            <p>
                Benar bahwa siswa tersebut di atas sudah <strong>tidak lagi berstatus sebagai siswa aktif</strong>
                di {{ $school->name ?? 'sekolah kami' }} karena yang bersangkutan
                <strong>meninggal dunia</strong> pada tanggal
                {{ \Carbon\Carbon::parse($exitDate)->isoFormat('D MMMM YYYY') }}.
            </p>
        @elseif ($exitReason === 'dikeluarkan')
            <p>
                Benar bahwa siswa tersebut di atas telah <strong>dikeluarkan</strong> dari
                {{ $school->name ?? 'sekolah kami' }}
                terhitung mulai tanggal
                {{ \Carbon\Carbon::parse($exitDate)->isoFormat('D MMMM YYYY') }}.
            </p>
        @elseif ($exitReason === 'hilang')
            <p>
                Benar bahwa siswa tersebut di atas sudah tidak lagi berstatus sebagai siswa aktif
                di {{ $school->name ?? 'sekolah kami' }} karena sejak
                {{ \Carbon\Carbon::parse($exitDate)->isoFormat('D MMMM YYYY') }}
                yang bersangkutan <strong>tidak lagi mengikuti kegiatan pembelajaran</strong>
                dan keberadaannya tidak diketahui.
            </p>
        @elseif ($exitReason === 'keluar')
            <p>
                Benar bahwa siswa tersebut di atas telah <strong>mengundurkan diri (keluar atas keinginan sendiri)</strong>
                dari {{ $school->name ?? 'sekolah kami' }} terhitung mulai tanggal
                {{ \Carbon\Carbon::parse($exitDate)->isoFormat('D MMMM YYYY') }}.
            </p>
        @else
            <p>
                Benar bahwa siswa tersebut di atas sudah tidak lagi berstatus sebagai siswa aktif
                di {{ $school->name ?? 'sekolah kami' }} terhitung mulai tanggal
                {{ \Carbon\Carbon::parse($exitDate)->isoFormat('D MMMM YYYY') }}.
            </p>
        @endif

        <p style="margin-top:10px;">
            Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.
        </p>

        <div class="signature-wrapper clearfix">
            <div class="signature">
                <p>
                    {{ $school->address_line_2 ?? '' }}, {{ \Carbon\Carbon::parse($exitDate)->isoFormat('D MMMM YYYY') }}
                </p>
                <p>Kepala Sekolah,</p>
                <div class="signature-space"></div>
                <p>
                    <strong><u>{{ $school->principal_name ?? '(Nama Kepala Sekolah)' }}</u></strong><br>
                    NIP. {{ $school->principal_nip ?? '-' }}
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
