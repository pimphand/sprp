<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Peserta - {{ $exam->name }}</title>
    <style>
        @page { size: 8.5in 13in; margin: 3mm; }
        @media print { .no-print { display:none !important; } -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body{ font-family: "Times New Roman", Times, serif; margin:0; background:#fff; }
        .page-container{ display:grid; grid-template-columns: 1fr 1fr; gap: 6mm; }
        .participant-card{ border: 1.2px solid #000; padding: 6mm 6mm 5mm; box-sizing: border-box; display: flex; flex-direction: column; min-height: 90mm; break-inside: avoid; page-break-inside: avoid; }
        
        /* ▼▼▼ CSS BARU UNTUK KOP SURAT ▼▼▼ */
        .card-header {
            display: flex;
            align-items: center; /* Vertically center logo and text */
            gap: 3mm; /* Space between logo and text */
            border-bottom: 1.6px solid #000;
            padding-bottom: 2mm;
            margin-bottom: 2mm;
            min-height: 18mm;
        }
        .card-header-logo {
            width: 16mm; /* Logo lebih kecil untuk kartu */
            height: 16mm;
            object-fit: contain;
            flex-shrink: 0; /* Mencegah logo mengecil */
        }
        .card-header-text {
            flex-grow: 1;
            text-align: center;
        }
        .card-header-text p {
            margin: 0;
            padding: 0;
            line-height: 1; /* Spasi antar baris yang rapat */
        }
        .card-header-text * {
            line-height: 1;
        }
        .card-header-text .identity-line {
            margin: 0;
            padding: 0;
        }
        /* ▲▲▲ AKHIR CSS BARU ▲▲▲ */

        .card-title{ text-align:center; font-weight:bold; font-size:11pt; text-decoration:underline; margin:2mm 0 1mm; }
        .card-exam-name{ text-align:center; font-weight:bold; font-size:11pt; text-transform:uppercase; }
        .card-subtitle{ text-align:center; font-size:10pt; margin:1mm 0 3mm; }
        .student-data-table{ width:100%; font-size:14pt; border-collapse:collapse; line-height:0.8; }
        .student-data-table td{ padding:0.5mm 0; vertical-align:top; line-height:1; }
        .student-data-table td:first-child{ width:36%; }
        .student-data-table td:nth-child(2){ width:4%; }
        .card-footer{ margin-top:auto; display:flex; justify-content:space-between; align-items:flex-end; gap:6mm; }
        .footer-left{ display:flex; align-items:flex-end; gap:5mm; flex-shrink:0; }
        .footer-boxes{ display:flex; gap:3mm; }
        .info-box{ border:1px solid #000; width:26mm; padding:0.5mm; text-align:center; font-size:10pt; display:flex; flex-direction:column; justify-content:center; align-items:center; gap:2mm; }
        .info-box .label{ display:block; font-weight:bold; margin:0; }
        .info-box .value{ display:block; font-size:20pt; line-height:1.05; margin:0; }
        .qr-code-footer img{ width:30mm; height:30mm; display:block; }
        .qr-code-footer small{ display:block; font-size:7pt; margin-top:1mm; }
        .signature-block{ font-size:10.5pt; min-width:60mm; max-width:70mm; display:flex; flex-direction:column; align-items:center; gap:0; flex:0 0 auto; text-align:center; }
        .signature-text{ line-height:1; width:100%; text-align:center; margin-bottom:1mm; }
        .signature-qr{ display:flex; flex-direction:column; align-items:center; gap:0.5mm; width:100%; }
        .signature-gap{ height:2mm; width:100%; }
        .signature-name{ width:100%; text-align:center; margin-top:0; }
    </style>
</head>
<body>

    <div class="no-print" style="margin:10px 0 16px;">
        <form action="{{ route('admin.exams.cards.print', $exam) }}" method="GET" style="display:flex; flex-wrap:wrap; gap:8px; align-items:center; justify-content:center;">
            <label style="display:flex; align-items:center; gap:6px; font-size:14px;">
                <span>Pilih Tingkat:</span>
                <select name="grade_level" style="padding:6px 8px; font-size:14px;">
                    <option value="">Semua Tingkat</option>
                    @foreach(($availableGrades ?? collect()) as $grade)
                        <option value="{{ $grade }}" @selected((string)$grade === (string)($selectedGrade ?? ''))>Tingkat {{ $grade }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" style="padding:8px 12px; font-size:14px;">Terapkan</button>
            <button type="button" onclick="window.print()" style="padding:8px 14px; font-size:14px;">🖨️ Cetak Semua Kartu</button>
        </form>
    </div>

    <div class="page-container">
        @forelse ($assignments as $assignment)
            <div class="participant-card">
                
                {{-- ▼▼▼ KOP SURAT BARU ▼▼▼ --}}
                <div class="card-header">
                    @if($school->logo_kiri)
                        <img src="{{ asset('storage/' . $school->logo_kiri) }}" alt="Logo" class="card-header-logo">
                    @endif
                    <div class="card-header-text">
                        @if(isset($identityLines))
                            @foreach($identityLines as $line)
                                <div class="identity-line">
                                    {!! $line->text !!}
                                </div>
                            @endforeach
                        @else
                             <p style="font-weight:bold; font-size: 9pt;">{{ $school->name }}</p>
                        @endif
                    </div>
                </div>
                {{-- ▲▲▲ AKHIR KOP SURAT BARU ▲▲▲ --}}

                <div class="card-title">KARTU PESERTA</div>
                <div class="card-exam-name">{{ strtoupper($exam->name) }}</div>
                <div class="card-subtitle">TAHUN AJARAN {{ $exam->academicYear->name }}</div>

                <table class="student-data-table">
                    <tr>
                        <td>Nama</td><td>:</td>
                        <td>
                            @php
                                $fullName = $assignment->student->full_name ?? 'N/A';
                                if ($assignment->student && $assignment->student->full_name) {
                                    $nameParts = preg_split('/\s+/', trim($assignment->student->full_name));
                                    if (count($nameParts) > 4) {
                                        $initial = mb_substr($nameParts[4], 0, 1, 'UTF-8') ?: substr($nameParts[4], 0, 1);
                                        $nameParts[4] = strtoupper($initial);
                                        $fullName = implode(' ', $nameParts);
                                    }
                                }
                            @endphp
                            <b>{{ $fullName }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td>Tempat, Tgl. Lahir</td><td>:</td>
                        <td>
                            {{ $assignment->student->birth_place ?? '' }},
                            {{ $assignment->student->birth_date ? \Carbon\Carbon::parse($assignment->student->birth_date)->translatedFormat('d F Y') : '' }}
                        </td>
                    </tr>
                    <tr>
                        <td>NIS / NISN</td><td>:</td>
                        <td>{{ $assignment->student->nis ?? '' }} / {{ $assignment->student->nisn ?? '' }}</td>
                    </tr>
                    <tr>
                        <td>Kelas</td><td>:</td>
                        <td>{{ $assignment->student->currentEnrollment?->studentClass?->name ?? 'N/A' }}</td>
                    </tr>
                </table>

                @php
                    $verificationToken = hash_hmac('sha256', $assignment->id.'|'.$assignment->exam_type_id.'|'.$assignment->student_id, config('app.key'));
                    $publicBase = $school->public_url ?: config('app.url');
                    $verificationPath = route('public.exam-card.show', ['assignment' => $assignment->id, 'token' => $verificationToken], false);
                    $verificationUrl = rtrim($publicBase, '/') . '/' . ltrim($verificationPath, '/');
                @endphp

                <div class="card-footer">
                    <div class="footer-left">
                        <div class="footer-boxes">
                            <div class="info-box">
                                <span class="label">NO. RUANG</span>
                                <span class="value"><b>{{ $assignment->room_number ?? '-' }}</b></span>
                            </div>
                            <div class="info-box">
                                <span class="label">NO. KURSI</span>
                                <span class="value"><b>{{ $assignment->seat_number ?? '-' }}</b></span>
                            </div>
                        </div>
                        </div>

                    <div class="signature-block">
                        <div class="signature-text">
                            {{ $school->address_line_2 ?? 'Garut' }}, {{ now()->isoFormat('D MMMM YYYY') }}<br>
                            Kepala Sekolah,
                        </div>
                        <div class="qr-code-footer signature-qr">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode($verificationUrl) }}" alt="QR Validasi">
                            <small>Scan validasi</small>
                        </div>
                        <div class="signature-gap"></div>
                        <div class="signature-name"><b><u>{{ $school->principal_name ?? 'Nama Kepala Sekolah' }}</u></b></div>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada data siswa yang bisa ditampilkan untuk dicetak.</p>
        @endforelse
    </div>

</body>
</html>
