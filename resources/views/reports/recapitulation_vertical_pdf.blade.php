{{-- Salin dan ganti seluruh isi file di: resources/views/reports/recapitulation_vertical_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Vertikal - {{ $selectedClass->name }}</title>
    <style>
        @page { margin: 7mm 5mm 5mm 13mm; } /* Beri margin atas bawah */
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #020202; }
        .page-break { page-break-after: always; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        
        .header-container { text-align: center; margin-bottom: 12px; }
        .kop-surat-table { width: 100%; border: none; }
        .kop-surat-table td { border: none; vertical-align: middle; }
        .kop-logo { width: 90px; } .kop-logo img { max-height: 70px; width: auto; }
        .kop-text { line-height: 1.1; font-size: 12px;} .kop-text * { margin: 0; padding: 0; }
        .kop-divider { border-top: 3px solid #000; }
        .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; }

        .report-title { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; }

        table.main-table { width: 100%; border-collapse: collapse; page-break-inside: auto; }
        .main-table thead { display: table-header-group; }
        .main-table tfoot { display: table-footer-group; }
        .main-table tr { page-break-inside: avoid; page-break-after: auto; }
        .main-table th, .main-table td { border: 1px solid #888; padding: 3px; vertical-align: middle; }
        .main-table th { background-color: #f2f2f2; font-weight: bold; font-size: 10px; }
        .main-table tbody tr.subtotal-row { background-color: #f0f0f0; font-weight: bold; }
        .main-table tfoot tr { background-color: #e0e0e0; font-weight: bold; font-size: 10px; }
        .main-table .exempted-badge { font-weight: bold; color: #065f46; }
        .main-table .p3ke-row { background-color: #eef8ff; }
        .main-table .inactive-row { background-color: #fee2e2; } /* Merah */

        .footer { width: 100%; text-align: right; font-size: 10px; margin-top: 10px; }

        .signatures { margin-top: 10px; width: 100%; page-break-inside: avoid; }
        .signatures p { margin: 0; padding: 0; line-height: 1.1; }
        .signatures table { width: 100%; border: none; }
        .signatures td { width: 50%; text-align: center; border: none; padding: 0 1px; }
        .sig-space { height: 40px; }
        .underline { text-decoration: underline; }
    </style>
</head>
<body>
    @foreach($pages as $page)
        @if($loop->first)
            <header class="header-container">
                <table class="kop-surat-table">
                        <tr>
                            <td class="kop-logo">@if($logoKiriBase64)<img src="{{ $logoKiriBase64 }}">@endif</td>
                            <td class="kop-text">
                                @if(method_exists($selectedSchool,'identityLines'))
                                    @foreach($selectedSchool->identityLines as $line){!! $line->text !!}@endforeach
                                @else
                                    <h3>{{ $selectedSchool->name ?? 'Nama Sekolah' }}</h3>
                                @endif
                            </td>
                            <td class="kop-logo">@if($logoKananBase64)<img src="{{ $logoKananBase64 }}">@endif</td>
                        </tr>
                </table>
                <div class="kop-divider"></div>
                <div class="kop-divider-thin"></div>
            </header>
            <div class="report-title">
                REKAPITULASI KEUANGAN SISWA TAHUN AJARAN {{ $selectedYear->name }} <br>
                KELAS: {{ $selectedClass->name }}
            </div>
        @endif

        <table class="main-table">
            <thead>
                <tr>
                    {{-- ========================================================== --}}
                    {{-- PERBAIKAN: Lebar Kolom diubah                          --}}
                    {{-- ========================================================== --}}
                    <th style="width: 3%;">No</th>
                    <th style="width: 22%;">Nama Siswa / NIS</th>
                    <th style="width: 25%;">Jenis Biaya</th> {{-- Dilebarkan --}}
                    <th style="width: 10%;">Total Tagihan</th>
                    <th style="width: 10%;">Total Dibayar</th>
                    <th style="width: 10%;">Tunggakan</th>
                    <th style="width: 20%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($page['enrollments_chunk'] as $enrollment)
                    @php 
                        $rowCount = count($enrollment->fee_rows); 
                        $chunkSubtotalBilled = collect($enrollment->fee_rows)->sum('billed');
                        $chunkSubtotalPaid = collect($enrollment->fee_rows)->sum('paid');
                        $chunkSubtotalArrears = collect($enrollment->fee_rows)->sum('arrears');
                    @endphp
                    @forelse($enrollment->fee_rows as $fee_row)
                        @php
                            $rowClass = '';
                            if ($enrollment->is_inactive_entry ?? false) {
                                $rowClass = 'inactive-row'; // Merah
                            } elseif ($enrollment->is_arrears_exempt) {
                                $rowClass = 'p3ke-row'; // Biru
                            }
                        @endphp
                        <tr class="{{ $rowClass }}">
                            @if($loop->first)
                                <td class="text-center" rowspan="{{ $rowCount > 0 ? $rowCount + 1 : 1 }}">{{ $enrollment->original_index }}</td>
                                <td rowspan="{{ $rowCount > 0 ? $rowCount + 1 : 1 }}">
                                    <span style="{{ ($enrollment->is_inactive_entry ?? false) ? 'color: #dc2626; font-weight: bold;' : '' }}">
                                        {{ $enrollment->student->full_name }}
                                    </span>
                                    @if($enrollment->is_continuation)
                                        <div style="font-size: 9px; font-style: italic; color: #555;">(Lanjutan)</div>
                                    @endif
                                    <div style="color: #555; font-size: 9px;">NIS: {{ $enrollment->student->nis }}</div>
                                    @if($enrollment->is_arrears_exempt)
                                        <div style="font-size: 9px; font-weight: bold; color: #005a99;">(P3KE)</div>
                                    @endif
                                </td>
                            @endif
                            
                            {{-- ========================================================== --}}
                            {{-- PERBAIKAN: Tampilkan nama biaya + label tunggakan       --}}
                            {{-- ========================================================== --}}
                            <td>
                                {{ $fee_row->fee_name }}
                                @if($fee_row->is_arrears_row)
                                    <span style="color: #dc2626; font-style: italic; font-size: 9px;"> ({{ $fee_row->label }})</span>
                                @endif
                            </td>
                            {{-- ========================================================== --}}

                            <td class="text-right">{{ ($fee_row->billed ?? 0) > 0 ? number_format($fee_row->billed) : '-' }}</td>
                            <td class="text-right">{{ ($fee_row->paid ?? 0) > 0 ? number_format($fee_row->paid) : '-' }}</td>
                            <td class="text-right font-bold" style="{{ ($fee_row->arrears ?? 0) > 0 ? 'color: #dc2626;' : '' }}">
                                {{ ($fee_row->arrears ?? 0) > 0 ? number_format($fee_row->arrears) : '-' }}
                            </td>
                            <td style="font-size: 9px;">
                                 @if($fee_row->status === 'Dibebaskan')
                                    <span class="exempted-badge">Dibebaskan</span>
                                @else
                                    {{ $fee_row->description }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        @php
                            $rowClass = '';
                            if ($enrollment->is_inactive_entry ?? false) {
                                $rowClass = 'inactive-row';
                            } elseif ($enrollment->is_arrears_exempt) {
                                $rowClass = 'p3ke-row';
                            }
                        @endphp
                        <tr class="{{ $rowClass }}">
                            <td class="text-center" rowspan="1">{{ $enrollment->original_index }}</td>
                            <td rowspan="1">
                                <span style="{{ ($enrollment->is_inactive_entry ?? false) ? 'color: #dc2626; font-weight: bold;' : '' }}">
                                    {{ $enrollment->student->full_name }}
                                </span>
                                <div style="color: #555; font-size: 9px;">NIS: {{ $enrollment->student->nis }}</div>
                                @if($enrollment->is_arrears_exempt)
                                    <div style="font-size: 9px; font-weight: bold; color: #005a99;">(P3KE)</div>
                                @endif
                            </td>
                            <td colspan="5" class="text-center" style="color: #888;">-- Tidak ada data tagihan --</td>
                        </tr>
                    @endforelse
                    
                    {{-- ========================================================== --}}
                    {{-- PERBAIKAN: Colspan Subtotal                              --}}
                    {{-- ========================================================== --}}
                    @if($rowCount > 0)
                    <tr class="subtotal-row {{ $rowClass }}">
                        <td class="text-right" colspan="1">Subtotal</td>
                        <td class="text-right">{{ ($enrollment->total_billed ?? 0) > 0 ? number_format($enrollment->total_billed) : '-' }}</td>
                        <td class="text-right">{{ ($enrollment->total_paid ?? 0) > 0 ? number_format($enrollment->total_paid) : '-' }}</td>
                        <td class="text-right" style="{{ ($enrollment->total_arrears ?? 0) > 0 ? 'color: #dc2626;' : '' }}">
                            {{ ($enrollment->total_arrears ?? 0) > 0 ? number_format($enrollment->total_arrears) : '-' }}
                        </td>
                        <td></td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
            
            @if($loop->last)
                <tfoot>
                    <tr>
                        <td class="text-right" colspan="3">GRAND TOTAL</td>
                        <td class="text-right">{{ ($grandTotals['billed'] ?? 0) > 0 ? number_format($grandTotals['billed']) : '-' }}</td>
                        <td class="text-right">{{ ($grandTotals['paid'] ?? 0) > 0 ? number_format($grandTotals['paid']) : '-' }}</td>
                        <td class="text-right" style="{{ ($grandTotals['arrears'] ?? 0) > 0 ? 'color: #dc2626;' : '' }}">
                            {{ ($grandTotals['arrears'] ?? 0) > 0 ? number_format($grandTotals['arrears']) : '-' }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        @if($loop->last)
            <div class="signatures">
                <table>
                    <tr>
                        <td>
                            <p>Mengetahui,</p>
                            <p>Kepala Sekolah</p>
                            <div class="sig-space"></div>
                            <p class="font-bold underline">{{ $selectedSchool->principal_name ?? '..............................' }}</p>
                        </td>
                        <td>
                            <p>{{ $titimangsa }}</p>
                            <p>Bendahara</p>
                            <div class="sig-space"></div>
                            <p class="font-bold underline">{{ $treasurerName }}</p>
                        </td>
                    </tr>
                </table>
            </div>
        @endif
        
        <div class="footer">
            Laporan Keuangan Kelas {{ $selectedClass->name }} Tahun Ajaran {{ $selectedYear->name }} - Halaman {{ $loop->iteration }} dari {{ $totalPages }}
        </div>
        
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>