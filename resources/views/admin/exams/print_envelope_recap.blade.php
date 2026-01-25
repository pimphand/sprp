<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Amplop - {{ $exam->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Times+New+Roman&display=swap');
        body {
            font-family: 'Times New Roman', serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
            background: #e0e0e0; /* Background abu di layar agar terlihat batas kertas */
        }

        /* Container Kertas A4 */
        .page-container {
            width: 210mm;
            min-height: 297mm;
            padding: 10mm 5mm 5mm 15mm; 
            background: white;
            margin: 0 auto 10mm auto;
            box-sizing: border-box;
            position: relative;
            page-break-after: always;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        
        .page-container:last-child {
            page-break-after: auto;
        }

        /* --- CSS KOP SURAT --- */
        .kop-header {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 3px double black;
            padding-bottom: 10px;
            margin-bottom: 15px;
            width: 100%;
        }
        .kop-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        .kop-text {
            flex: 1;
            text-align: center;
            padding: 0 10px;
        }
        .kop-text h2, .kop-text h3, .kop-text p {
            margin: 0;
            line-height: 1;
        }

        .report-title {
            text-align: center;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .report-title h2 { margin: 2px 0; font-size: 12pt; text-decoration: underline; }
        .report-title p { margin: 0; font-size: 11pt; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }
        th, td {
            border: 1px solid black;
            padding: 3px 5px;
            vertical-align: middle;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            height: 25px;
        }
        
        /* Helper Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        
        .room-badge {
            font-size: 8.5pt;
            white-space: nowrap;
            display: inline-block;
            margin-right: 3px;
        }

        /* MATA PELAJARAN – skala font berdasarkan panjang karakter */
        .subject-cell {
            word-wrap: break-word;
            white-space: normal;
        }
        /* <= 40 karakter: normal */
        .subject-l1 {
            font-size: 9.5pt;
            line-height: 1.1;
        }
        /* 41–70 karakter: sedikit lebih kecil */
        .subject-l2 {
            font-size: 7.5pt;
            line-height: 1.1;
        }
        /* 71–100 karakter: lebih kecil lagi */
        .subject-l3 {
            font-size: 7.5pt;
            line-height: 1.1;
        }
        /* > 100 karakter: paling kecil */
        .subject-l4 {
            font-size: 7.5pt;
            line-height: 1.1;
        }
        
        .page-number {
            position: absolute;
            bottom: 3mm;      /* diturunkan supaya lebih dekat tepi bawah */
            right: 15mm;
            font-size: 9pt;
            color: #555;
        }

        /* Print Settings */
        @media print {
            body { background: white; }
            .page-container {
                margin: 0 auto;
                box-shadow: none;
                width: 210mm;       /* tetap 210mm biar tampilan print mirip web */
                min-height: 297mm;
                page-break-after: always;
            }
            .page-container:last-child { page-break-after: auto; }
            .no-print { display: none !important; }
            
            @page { size: A4 portrait; margin: 0; }
        }

        .no-print {
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            background: #007bff; color: white;
            padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<a href="#" onclick="window.print()" class="no-print">🖨️ Cetak Rekap</a>

@foreach($paginatedData as $pageIndex => $page)
<div class="page-container">

    {{-- KOP SURAT (HANYA DI HALAMAN 1) --}}
    @if($loop->first)
        <div class="kop-header">
            {{-- Logo Kiri --}}
            @if($school->logo_kiri)
                <div style="width: 80px; text-align: center;">
                    <img src="{{ asset('storage/' . $school->logo_kiri) }}" class="kop-logo" alt="Logo">
                </div>
            @else
                <div style="width: 80px;"></div>
            @endif

            {{-- Teks Tengah --}}
            <div class="kop-text">
                @foreach($identityLines as $line)
                    <div class="identity-line">{!! $line->text !!}</div>
                @endforeach
            </div>

            {{-- Logo Kanan --}}
            @if($school->logo_kanan)
                <div style="width: 80px; text-align: center;">
                    <img src="{{ asset('storage/' . $school->logo_kanan) }}" class="kop-logo" alt="Logo">
                </div>
            @else
                <div style="width: 80px;"></div>
            @endif
        </div>

        <div class="report-title">
            <h2>REKAPITULASI JUMLAH NASKAH SOAL</h2>
            <p><strong>{{ strtoupper($exam->name) }}</strong></p>
            <p>Tahun Ajaran {{ $exam->academicYear->name }}</p>
        </div>
    @else
        {{-- Header Mini untuk Halaman 2 dst --}}
        <div style="text-align: right; font-size: 9pt; margin-bottom: 5px; border-bottom: 1px solid #ccc; padding-bottom: 2px;">
            <em>Sambungan Rekapitulasi: {{ $exam->name }}</em>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="18%">Hari, Tanggal</th>
                <th width="12%">Waktu</th>
                <th width="12%">Kelas</th>
                <th width="38%">Mata Pelajaran</th>
                <th width="12%">Rincian (Ruang:Jml)</th>
                <th width="8%">Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                // SORTING: hari/tanggal -> waktu -> nama kelas (ascending)
                $rows = $page['rows'];

                usort($rows, function ($a, $b) {
                    $cmp = strcmp($a['date'] ?? '', $b['date'] ?? '');
                    if ($cmp !== 0) return $cmp;

                    $cmp = strcmp($a['time_start'] ?? '', $b['time_start'] ?? '');
                    if ($cmp !== 0) return $cmp;

                    return strcmp($a['class_name'] ?? '', $b['class_name'] ?? '');
                });
            @endphp

            @foreach($rows as $i => $row)
                @php
                    // nomor urut global
                    $offset = ($pageIndex === 0) ? 0 : 30 + (($pageIndex - 1) * 33);

                    // tentukan kelas panjang subject berdasarkan JUMLAH KARAKTER
                    $subject   = $row['subject'] ?? '';
                    $charCount = mb_strlen($subject);

                    if     ($charCount <= 40)  { $subjectLenClass = 'subject-l1'; }
                    elseif ($charCount <= 70)  { $subjectLenClass = 'subject-l2'; }
                    elseif ($charCount <= 100) { $subjectLenClass = 'subject-l3'; }
                    else                       { $subjectLenClass = 'subject-l4'; }
                @endphp
                <tr>
                    <td class="text-center">{{ $offset + $i + 1 }}</td>
                    
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($row['date'])->isoFormat('dddd, D MMM Y') }}
                    </td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($row['time_start'])->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($row['time_end'])->format('H:i') }}
                    </td>
                    <td class="text-center">{{ $row['class_name'] }}</td>

                    {{-- MATA PELAJARAN: full text, font dinamis berdasarkan jumlah karakter --}}
                    <td class="subject-cell {{ $subjectLenClass }}">
                        {{ $subject }}
                    </td>

                    <td>
                        @foreach($row['room_details'] as $room => $count)
                            <span class="room-badge">R{{ $room }}:<b>{{ $count }}</b></span>
                        @endforeach
                    </td>
                    <td class="text-center font-bold">{{ $row['total'] }}</td>
                </tr>
            @endforeach

            @php
                $limit = ($loop->first) ? 37 : 41;
                $currentCount = count($rows);
            @endphp
        </tbody>
        
        <tfoot>
            <tr style="background-color: #f9f9f9;">
                <td colspan="6" class="text-right font-bold" style="padding-right: 10px;">
                    Subtotal Halaman {{ $pageIndex + 1 }}
                </td>
                <td class="text-center font-bold">{{ $page['subTotal'] }}</td>
            </tr>
        </tfoot>
    </table>

    @if($loop->last)
        <div style="margin-top: 15px; page-break-inside: avoid;">
            <table style="width: 50%; margin-left: auto; border: 2px solid black;">
                <tr style="background-color: #333; color: white;">
                    <td colspan="2" class="text-center font-bold">REKAPITULASI AKHIR</td>
                </tr>
                <tr>
                    <td class="text-right" style="padding-right: 10px;">Total Naskah Soal</td>
                    <td class="text-center font-bold">{{ $grandTotalQuestions }}</td>
                </tr>
                <tr>
                    <td class="text-right" style="padding-right: 10px;">Total Amplop (DH/BA)</td>
                    <td class="text-center font-bold">{{ $grandTotalEnvelopes }}</td>
                </tr>
                <tr style="background-color: #e0e0e0;">
                    <td class="text-right font-bold" style="padding-right: 10px;">TOTAL LEMBAR KERTAS</td>
                    <td class="text-center font-bold" style="font-size: 12pt;">
                        {{ $grandTotalQuestions + $grandTotalEnvelopes }}
                    </td>
                </tr>
            </table>

            <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
                <div style="text-align: center; width: 200px;">
                    <p style="margin-bottom: 60px;">
                        {{ $school->address_city ?? 'Kota' }}, {{ now()->isoFormat('D MMMM Y') }}<br>
                        Panitia Ujian,
                    </p>
                    <p style="font-weight: bold; text-decoration: underline;">_______________________</p>
                </div>
            </div>
        </div>
    @endif

    <div class="page-number">
        Hal {{ $pageIndex + 1 }} dari {{ count($paginatedData) }}
    </div>

</div>
@endforeach

</body>
</html>
