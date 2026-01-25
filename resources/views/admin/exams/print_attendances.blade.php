<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hadir & Nilai - {{ $exam->name }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; margin: 0; background-color: #f0f0f0; font-size: 12pt; }
        .page { width: 210mm; min-height: 297mm; padding: 0.8cm; margin: 1cm auto; background: white; box-shadow: 0 0 5px rgba(0,0,0,0.1); box-sizing: border-box; }
        .header { position: relative; display: flex; justify-content: center; align-items: center; border-bottom: 2px solid black; padding-bottom: 10px; padding-left: 95px; padding-right: 95px; }
        .header img { position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 80px; height: auto; }
        .header-text { text-align: center; }
        .header-text p { margin: 0; padding: 0; line-height: 1; }
        .main-title { text-align: center; font-weight: bold; margin-top: 1em; line-height: 1.3; text-decoration: underline; }
        .details-table { margin: 1.2em 0; width: 70%; }
        .details-table td { padding: 2px 5px; }
        .details-table td:first-child { font-weight: bold; width: 150px; }
        .details-table td.value { white-space: nowrap; }
        .attendance-table { width: 100%; border-collapse: collapse; margin-top: 0.8em; }
        .attendance-table th, .attendance-table td { border: 1px solid black; padding: 6px 8px; text-align: left; line-height: 1.2; }
        .attendance-table th { text-align: center; font-weight: bold; }
        .attendance-table td:nth-child(1), .attendance-table td:nth-child(3), .attendance-table td:nth-child(5) { text-align: center; }
        .attendance-table td:nth-child(4) { width: 200px; }
        .footer-section { margin-top: 1.6em; display: flex; justify-content: space-between; }
        .footer-left p, .footer-right p { margin: 0; }
        .footer-right { text-align: left; }
        .no-print { position: fixed; top: 10px; right: 10px; background-color: #007bff; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; z-index: 1000; font-family: sans-serif; }
        @media print {
            body { background-color: white; }
            .page { margin: 0; box-shadow: none; page-break-after: always; }
            .page:last-child { page-break-after: auto; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<button class="no-print" onclick="window.print()">Cetak Semua</button>

@php
    function deriveGrade($assignment, $schedule) {
        $grade = $assignment?->student?->currentEnrollment?->grade_level
            ?? $schedule?->studentClass?->grade_level
            ?? null;

        if (!$grade) {
            $className = $assignment?->student?->currentEnrollment?->studentClass?->name
                ?? $schedule?->studentClass?->name
                ?? '';
            if (preg_match('/\b(XII|XI|X)\b/i', $className, $m)) {
                $map = ['X' => 10, 'XI' => 11, 'XII' => 12];
                $grade = $map[strtoupper($m[1])] ?? null;
            } elseif (preg_match('/\b(\d{1,2})\b/', $className, $m)) {
                $grade = $m[1];
            }
        }

        return $grade ?: '0';
    }

    function formatTwo($value) {
        $value = (string) ($value ?? '');
        return ctype_digit($value) ? str_pad($value, 2, '0', STR_PAD_LEFT) : $value;
    }

    function generateParticipantNumber($assignment, $schedule, $roomNumber) {
        if (!$assignment) return '';
        $grade = deriveGrade($assignment, $schedule);
        $room  = formatTwo($roomNumber);
        $seat  = formatTwo($assignment->seat_number);
        return "{$grade}.{$room}.{$seat}";
    }

    $maxRows = 22; // tampilkan 22 siswa per halaman
@endphp

@forelse($printableLists as $list)
    @php
        $chunks = $list['students']->values()->chunk($maxRows);
    @endphp

    @foreach($chunks as $pageIndex => $chunk)
        <div class="page">
            <div class="header">
                @if($school->logo_kiri)
                    <img src="{{ asset('storage/' . $school->logo_kiri) }}" alt="Logo Sekolah">
                @endif
                <div class="header-text">
                    @if(!empty($identityLines))
                        @foreach($identityLines as $line)
                            <p style="font-size: {{ $line->font_size ?? 12 }}pt; @if($line->is_bold) font-weight: bold; @endif">
                                {!! str_replace(['<p>','</p>'], '', $line->text) !!}
                            </p>
                        @endforeach
                    @else
                        <p style="font-size: 14pt; font-weight: bold;">{{ $school->name }}</p>
                        <p style="font-size: 11pt;">{{ trim(($school->address_line_1 ?? '').' '.($school->address_line_2 ?? '')) }}</p>
                    @endif
                </div>
            </div>

            <h3 class="main-title">
                DAFTAR HADIR & DAFTAR NILAI PESERTA<br>
                {{ strtoupper($exam->name) }}<br>
                TAHUN AJARAN {{ $exam->academicYear->name }}
            </h3>

            <table class="details-table">
                <tr>
                    <td>MATA PELAJARAN</td>
                    <td>:</td>
                    <td class="value">{{ $list['schedule']->subject_name }}</td>
                </tr>
                <tr>
                    <td>HARI, TANGGAL</td>
                    <td>:</td>
                    <td class="value">{{ \Carbon\Carbon::parse($list['schedule']->date)->isoFormat('dddd, D MMMM YYYY') }}</td>
                </tr>
                <tr>
                    <td>TINGKAT</td>
                    <td>:</td>
                    <td class="value">{{ $list['schedule']->studentClass->name }}</td>
                </tr>
                <tr>
                    <td>RUANG</td>
                    <td>:</td>
                    <td class="value">{{ $list['room_number'] }}</td>
                </tr>
            </table>

            <table class="attendance-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">NO</th>
                        <th style="width: 35%;">NAMA</th>
                        <th style="width: 20%;">NO. PESERTA</th>
                        <th style="width: 25%;">TANDA TANGAN</th>
                        <th style="width: 15%;">NILAI</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i = 0; $i < $maxRows; $i++)
                        @php
                            $assignment = $chunk[$i] ?? null;
                            $rowNo = ($pageIndex * $maxRows) + $i + 1;
                        @endphp
                        <tr>
                            <td>{{ $rowNo }}</td>
                            <td>{{ $assignment?->student?->full_name ?? '' }}</td>
                            <td>{{ $assignment ? generateParticipantNumber($assignment, $list['schedule'], $list['room_number']) : '' }}</td>
                            <td>{{ $rowNo % 2 != 0 ? $rowNo . '. ...................' : '' }} <span style="float:right;">{{ $rowNo % 2 == 0 ? $rowNo . '. ...................' : '' }}</span></td>
                            <td></td>
                        </tr>
                    @endfor
                </tbody>
            </table>

            <div class="footer-section">
                <div class="footer-left">
                    <p>KET : .....................................................................</p>
                </div>
                <div class="footer-right">
                    <p>{{ $school->address_line_2 ?? 'Garut' }}, ...................................... {{ \Carbon\Carbon::now()->year }}</p>
                    <p>Pengawas</p>
                    <br><br><br><br>
                    <p>................................................</p>
                </div>
            </div>
        </div>
    @endforeach
@empty
    <div class="page">
        <p style="text-align: center; font-size: 16pt; margin-top: 2cm;">
            <strong>Tidak ada data yang bisa dicetak.</strong>
        </p>
    </div>
@endforelse

</body>
</html>
