{{-- Salin dan ganti seluruh isi file di: resources/views/reports/recapitulation_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Keuangan Kelas {{ $selectedClass->name }}</title>
    <style>
         @page { size: a3 landscape; margin: 7mm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 9px; color: #0d0d0d; }
        
        .header-container { text-align: center; margin-bottom: 12px; }
        .kop-surat-table { width: 100%; border: none; }
        .kop-surat-table td { border: none; vertical-align: middle; }
        .kop-logo { width: 90px; text-align: center; }
        .kop-logo img { max-height: 75px; width: auto; }
        .kop-text { text-align: center; line-height: 1.1; font-size: 12px}
        .kop-text * { margin: 0; padding: 0; }
        .kop-divider { border-top: 3px solid #000; margin-top: 0px; }
        .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; margin-bottom: 2px; }

        .report-title { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; }
        
        .report-section { 
            margin-bottom: 15px; 
            page-break-inside: avoid;
        }
        .page-break-before { 
            page-break-before: always;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            page-break-inside: auto; 
        }
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        thead {
            display: table-header-group;
        }
        tfoot {
            display: table-footer-group;
        }
        
        .report-group-title { font-size: 10px; font-weight: bold; margin-bottom: 5px; padding: 4px; background-color: #f2f2f2; border: 1px solid #333; }
        .p3ke-note { font-size: 8px; font-style: italic; color: #333; margin-bottom: 5px; text-align: right; }
        th, td { border: 1px solid #333; padding: 3px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        
        .bg-yellow-100 { background-color: #fef9c3; } 
        .bg-red-100 { background-color: #fee2e2; } 
        .text-red-600 { color: #dc2626; }

        .signatures { margin-top: 30px; width: 100%; page-break-inside: avoid; }
        .signatures table { width: 100%; border: none; }
        .signatures td { width: 33%; text-align: center; border: none; padding: 0 10px; }
        .sig-text { line-height: 1.3; }
        .sig-space { height: 25px; }
        .underline { text-decoration: underline; }
    </style>
</head>
<body>

@php
    $totalPages = count($pages);
@endphp

@foreach ($pages as $pi => $page)
    @php $isFirstPage = ($pi == 0); @endphp

    @if($isFirstPage)
        {{-- KOP SURAT DINAMIS --}}
        <div class="header-container">
            <table class="kop-surat-table">
                <tr>
                    <td class="kop-logo">
                        @if(!empty($logoKiriBase64))
                            <img src="{{ $logoKiriBase64 }}" alt="Logo Kiri">
                        @endif
                    </td>
                    <td class="kop-text">
                        @if(method_exists($selectedSchool,'identityLines'))
                            @foreach($selectedSchool->identityLines as $line)
                                {!! $line->text !!}
                            @endforeach
                        @else
                            <h3>{{ $selectedSchool->name ?? 'Nama Sekolah' }}</h3>
                        @endif
                    </td>
                    <td class="kop-logo">
                        @if(!empty($logoKananBase64))
                            <img src="{{ $logoKananBase64 }}" alt="Logo Kanan">
                        @endif
                    </td>
                </tr>
            </table>
            <div class="kop-divider"></div>
            <div class="kop-divider-thin"></div>
        </div>

        <div class="report-title">
            REKAPITULASI KEUANGAN SISWA TAHUN AJARAN {{ $selectedYear->name }} <br>
            KELAS: {{ $selectedClass->name }}
        </div>
    @else
        <div class="page-break-before"></div>
    @endif

    {{-- Render semua section (tabel) untuk halaman ini --}}
    @foreach ($page['sections'] as $s)
        @if ($s['type'] === 'report_table')
            @php $payload = $s['payload']; @endphp
            <div class="report-section">
                <div class="report-group-title">
                    {{ $payload['title'] }} {{ $payload['page_info'] }}
                </div>
                @include('reports.partials._report_table_pdf_grouped', [
                    'data' => $payload['data'],
                    'enrollmentChunk' => $payload['enrollmentChunk'],
                    'spp_headers' => $payload['spp_headers'],
                    'other_headers' => $payload['other_headers'],
                    'total_paid_key' => $payload['total_paid_key'],
                    'total_arrears_key' => $payload['total_arrears_key'],
                    'row_highlight_class' => $payload['row_highlight_class'],
                    'show_footer' => $payload['show_footer'],
                    'chunk_index' => $payload['chunk_index'],
                    'rows_per_page' => $payload['rows_per_page'],
                    'student_counter_start' => $payload['student_counter_start']
                ])
            </div>
        
        @elseif ($s['type'] === 'signatures')
            {{-- TANDA TANGAN --}}
            <div class="signatures">
                <table>
                    <tr>
                        <td class="sig-text">
                            <p>Mengetahui,<br>
                            Kepala Sekolah</p>
                            <div class="sig-space"></div>
                            <p class="font-bold underline">{{ $selectedSchool->principal_name ?? '..............................' }}</p>
                        </td>
                        <td>
                            {{-- Spasi tengah --}}
                        </td>
                        <td class="sig-text">
                            <p>{{ $titimangsa }}<br>
                            Bendahara</p>
                            <div class="sig-space"></div>
                            <p class="font-bold underline">{{ $treasurerName }}</p>
                        </td>
                    </tr>
                </table>
            </div>
        @endif
    @endforeach

    {{-- Nomor Halaman --}}
    <div class="pagenum" style="text-align: right; font-size: 8pt; margin-top: 10px;">
        Halaman {{ $pi + 1 }} dari {{ $totalPages }}
    </div>

@endforeach

</body>
</html>