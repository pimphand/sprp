{{-- Ganti isi file di: resources/views/reports/partials/_report_table_pdf_grouped.blade.php --}}

@props([
    'data', 
    'row_highlight_class' => '', 
    'spp_headers', 
    'other_headers',
    'total_paid_key',
    'total_arrears_key',
    'enrollmentChunk',
    'show_footer',
    'chunk_index' => 0,
    'rows_per_page' => 23,
    'student_counter_start' => 1
])

{{-- Gabungkan semua header & grup berdasarkan label T.A. --}}
@php
    $all_headers = collect();
    if (!empty($spp_headers)) {
        foreach ($spp_headers as $hdr) {
            $all_headers->push((object)[
                'label' => $hdr->academic_year_label,
                'name' => 'SPP',
                'is_spp' => true,
                'header_obj' => $hdr
            ]);
        }
    }
    if (!empty($other_headers)) {
        foreach ($other_headers as $hdr) {
            $all_headers->push((object)[
                'label' => $hdr->academic_year_label ?? '',
                'name' => $hdr->fee_type_name ?? $hdr->name,
                'is_spp' => false,
                'header_obj' => $hdr
            ]);
        }
    }
    $grouped_by_label = $all_headers->groupBy('label');
    
    $totalChunks = ceil($data['enrollments']->count() / $rows_per_page);
    if ($totalChunks < 1) $totalChunks = 1;
@endphp


@if(!empty($data) && (!$spp_headers->isEmpty() || !$other_headers->isEmpty()))
    <table>
        <thead>
            {{-- BARIS 1: LABEL TAHUN AJARAN --}}
            <tr>
                <th rowspan="3" style="width: 25px;">No</th>
                <th rowspan="3" style="width: 150px;">Nama Siswa</th>

                @foreach($grouped_by_label as $label => $headersInGroup)
                    @php
                        $colspan = 0;
                        foreach ($headersInGroup as $hdr) {
                            $colspan += $hdr->is_spp ? 4 : 2;
                        }
                    @endphp
                    <th colspan="{{ $colspan }}" class="text-center">{{ $label }}</th>
                @endforeach

                <th rowspan="3" colspan="2" class="text-center">Jumlah</th>
            </tr>

            {{-- BARIS 2: NAMA JENIS BIAYA (SPP, DPP, ULANGAN) --}}
            <tr>
                @foreach($grouped_by_label as $label => $headersInGroup)
                    @foreach($headersInGroup->groupBy('name') as $name => $subGroup)
                         @php
                            $sub_colspan = 0;
                            foreach ($subGroup as $hdr) {
                                $sub_colspan += $hdr->is_spp ? 4 : 2;
                            }
                        @endphp
                        <th colspan="{{ $sub_colspan }}" class="text-center">{{ $name }}</th>
                    @endforeach
                @endforeach
            </tr>

            {{-- BARIS 3: SUB-KOLOM (BLN AKHIR, DIBAYAR, TUNGGAKAN) --}}
            <tr>
                @foreach($all_headers as $hdr)
                    @if($hdr->is_spp)
                        <th class="text-left" style="width: 60px;">Bln Akhir Bayar</th>
                        <th class="text-right" style="width: 60px;">Dibayar</th>
                        <th class="text-right" style="width: 60px;">Tunggakan</th>
                        <th class="text-center" style="width: 25px;">Sisa Bln</th>
                    @else
                        <th class="text-right" style="width: 60px;">Dibayar</th>
                        <th class="text-right" style="width: 60px;">Tunggakan</th>
                    @endif
                @endforeach
            </tr>
        </thead>

        <tbody>
            @if($enrollmentChunk->isEmpty())
                <tr>
                    <td colspan="{{ 2 + ($spp_headers->count() * 4) + ($other_headers->count() * 2) + 2 }}" class="text-center" style="padding: 10px;">
                        Tidak ada data siswa.
                    </td>
                </tr>
            @endif

            @foreach($enrollmentChunk as $enrollment)
                @php
                    $style = '';
                    if ($enrollment->is_inactive_entry ?? false) {
                        $style = 'background-color: #fee2e2;'; // bg-red-100
                    } elseif ($row_highlight_class == 'bg-yellow-100') {
                        $style = 'background-color: #fef9c3;'; // bg-yellow-100
                    }
                @endphp
                <tr style="{{ $style }}">
                    <td class="text-center">{{ $student_counter_start + $loop->index }}</td>
                    <td>
                        {{ $enrollment->student->full_name }}
                        <span style="color: #666; display: block;">NIS: {{ $enrollment->student->nis }}</span>
                    </td>

                    @foreach($all_headers as $hdr)
                        @if($hdr->is_spp)
                            @php
                                $key = $hdr->header_obj->key;
                                $spp = $enrollment->spp_by_ay[$key] ?? ['paid'=>0, 'arrears'=>0, 'arrears_months'=>0, 'last_paid_month'=>'-'];
                            @endphp
                            <td>{{ $spp['last_paid_month'] ?? '-' }}</td>
                            <td class="text-right">
                                {{ ($spp['paid'] ?? 0) > 0 ? number_format($spp['paid']) : '-' }}
                            </td>
                            <td class="text-right {{ ($spp['arrears'] ?? 0) > 0 ? 'text-red-600' : '' }}">
                                {{ ($spp['arrears'] ?? 0) > 0 ? number_format($spp['arrears']) : '-' }}
                            </td>
                            <td class="text-center">
                                {{ ($spp['arrears_months'] ?? 0) > 0 ? $spp['arrears_months'] : '-' }}
                            </td>
                        @else
                            @php
                                $hkey = $hdr->header_obj->key;
                                $feeSummary = $enrollment->other_fees_summary[$hkey] ?? ['paid'=>0,'arrears'=>0,'is_exempted'=>false];
                            @endphp
                            <td class="text-right">
                                {{ ($feeSummary['paid'] ?? 0) > 0 ? number_format($feeSummary['paid']) : '-' }}
                            </td>
                            <td class="text-right {{ ($feeSummary['arrears'] ?? 0) > 0 ? 'text-red-600' : '' }}">
                                @if(!empty($feeSummary['is_exempted']))
                                    <span class="exempted-badge">Dibebaskan</span>
                                @else
                                    {{ ($feeSummary['arrears'] ?? 0) > 0 ? number_format($feeSummary['arrears']) : '-' }}
                                @endif
                            </td>
                        @endif
                    @endforeach

                    <td class="text-right font-bold">
                        {{ ($enrollment->{$total_paid_key} ?? 0) > 0 ? number_format($enrollment->{$total_paid_key}) : '-' }}
                    </td>
                    <td class="text-right font-bold {{ ($enrollment->{$total_arrears_key} ?? 0) > 0 ? 'text-red-600' : '' }}">
                        {{ ($enrollment->{$total_arrears_key} ?? 0) > 0 ? number_format($enrollment->{$total_arrears_key}) : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            @php
                // Hitung subtotal untuk chunk ini (halaman ini)
                $subtotal_paid = 0;
                $subtotal_arrears = 0;
                $chunk_totals = []; 

                foreach ($all_headers as $hdr) {
                    $chunk_paid = 0;
                    $chunk_arrears = 0;
                    if($hdr->is_spp) {
                        foreach($enrollmentChunk as $e) {
                            $chunk_paid += $e->spp_by_ay[$hdr->header_obj->key]['paid'] ?? 0;
                            $chunk_arrears += $e->spp_by_ay[$hdr->header_obj->key]['arrears'] ?? 0;
                        }
                    } else {
                        foreach($enrollmentChunk as $e) {
                            $chunk_paid += $e->other_fees_summary[$hdr->header_obj->key]['paid'] ?? 0;
                            $chunk_arrears += $e->other_fees_summary[$hdr->header_obj->key]['arrears'] ?? 0;
                        }
                    }
                    $chunk_totals[$hdr->header_obj->key] = ['paid' => $chunk_paid, 'arrears' => $chunk_arrears];
                }
                
                foreach ($enrollmentChunk as $enrollment) {
                    $subtotal_paid += $enrollment->{$total_paid_key} ?? 0;
                    $subtotal_arrears += $enrollment->{$total_arrears_key} ?? 0;
                }
            @endphp
            
            @if($totalChunks > 1)
            <tr style="background-color: #fafafa; font-style: italic;">
                <td colspan="2" class="text-right font-bold">SUB-JUMLAH HALAMAN</td>
                
                @foreach($all_headers as $hdr)
                    @php
                        $key = $hdr->header_obj->key;
                        $chunk_paid = $chunk_totals[$key]['paid'];
                        $chunk_arrears = $chunk_totals[$key]['arrears'];
                    @endphp
                    @if($hdr->is_spp)
                        <td></td>
                        <td class="text-right font-bold">{{ $chunk_paid > 0 ? number_format($chunk_paid) : '-' }}</td>
                        <td class="text-right font-bold">{{ $chunk_arrears > 0 ? number_format($chunk_arrears) : '-' }}</td>
                        <td></td>
                    @else
                        <td class="text-right font-bold">{{ $chunk_paid > 0 ? number_format($chunk_paid) : '-' }}</td>
                        <td class="text-right font-bold">{{ $chunk_arrears > 0 ? number_format($chunk_arrears) : '-' }}</td>
                    @endif
                @endforeach

                <td class="text-right font-bold">{{ $subtotal_paid > 0 ? number_format($subtotal_paid) : '-' }}</td>
                <td class="text-right font-bold">{{ $subtotal_arrears > 0 ? number_format($subtotal_arrears) : '-' }}</td>
            </tr>
            @endif

            @if($show_footer)
            <tr>
                <td colspan="2" class="text-right font-bold">JUMLAH TOTAL</td>
                @foreach($all_headers as $hdr)
                    @if($hdr->is_spp)
                        <td></td>
                        <td class="text-right font-bold">
                            {{ ($data['totals'][$hdr->header_obj->key]['paid'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['paid']) : '-' }}
                        </td>
                        <td class="text-right font-bold">
                            {{ ($data['totals'][$hdr->header_obj->key]['arrears'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['arrears']) : '-' }}
                        </td>
                        <td></td>
                    @else
                        <td class="text-right font-bold">
                            {{ ($data['totals'][$hdr->header_obj->key]['paid'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['paid']) : '-' }}
                        </td>
                        <td class="text-right font-bold">
                            {{ ($data['totals'][$hdr->header_obj->key]['arrears'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['arrears']) : '-' }}
                        </td>
                    @endif
                @endforeach
                <td class="text-right font-bold">
                    {{ ($data['totals'][$total_paid_key] ?? 0) > 0 ? number_format($data['totals'][$total_paid_key]) : '-' }}
                </td>
                <td class="text-right font-bold">
                    {{ ($data['totals'][$total_arrears_key] ?? 0) > 0 ? number_format($data['totals'][$total_arrears_key]) : '-' }}
                </td>
            </tr>
            @endif
        </tfoot>
    </table>
@endif