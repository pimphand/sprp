{{-- resources/views/reports/_report_table.blade.php --}}

@props([
    'data', 
    'title', 
    'row_highlight_class' => '', 
    'spp_headers', 
    'other_headers',
    'total_paid_key',
    'total_arrears_key'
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
    // Grup Baris 1: Berdasarkan T.A.
    $grouped_by_label = $all_headers->groupBy('label');
@endphp


@if(!empty($data) && !$data['enrollments']->isEmpty() && (!$spp_headers->isEmpty() || !$other_headers->isEmpty()))
<div class="report-section p-4">
    <div class="flex justify-between items-center mb-4">
        <h3 class="report-group-title text-lg font-semibold">{{ $title }}</h3>
        @if($data['is_p3ke_group'] ?? false)
            <span class="text-sm font-medium text-blue-800 bg-blue-100 px-3 py-1 rounded-full">
                Catatan: Tunggakan siswa pada tabel ini dianggap Rp 0
            </span>
        @endif
    </div>

    @php
        $rowHighlightClass = $row_highlight_class ?? '';
    @endphp

    <div class="overflow-x-auto">
        <table class="min-w-full text-xs">
            <thead class="bg-gray-100">
                
                {{-- ========================================================== --}}
                {{-- BARIS 1: LABEL TAHUN AJARAN                               --}}
                {{-- ========================================================== --}}
                <tr>
                    <th rowspan="3" class="py-2 px-2 text-left font-semibold text-gray-600 sticky left-0 bg-gray-100 z-10 w-10">No</th>
                    <th rowspan="3" class="py-2 px-2 text-left font-semibold text-gray-600 sticky left-10 bg-gray-100 z-10 min-w-[200px]">Nama Siswa</th>

                    @foreach($grouped_by_label as $label => $headersInGroup)
                        @php
                            $colspan = 0;
                            foreach ($headersInGroup as $hdr) {
                                $colspan += $hdr->is_spp ? 4 : 2;
                            }
                        @endphp
                        <th colspan="{{ $colspan }}" class="py-2 px-2 text-center font-semibold text-gray-600 border-l">
                            {{ $label }}
                        </th>
                    @endforeach

                    <th rowspan="3" colspan="2" class="py-2 px-2 text-center font-semibold text-gray-600 border-l">Jumlah</th>
                </tr>

                {{-- ========================================================== --}}
                {{-- BARIS 2: NAMA JENIS BIAYA (SPP, DPP, ULANGAN)            --}}
                {{-- ========================================================== --}}
                <tr>
                    @foreach($grouped_by_label as $label => $headersInGroup)
                        {{-- Grup lagi berdasarkan Nama Biaya di dalam T.A. --}}
                        @foreach($headersInGroup->groupBy('name') as $name => $subGroup)
                             @php
                                $sub_colspan = 0;
                                foreach ($subGroup as $hdr) {
                                    $sub_colspan += $hdr->is_spp ? 4 : 2;
                                }
                            @endphp
                            <th colspan="{{ $sub_colspan }}" class="py-2 px-2 text-center font-semibold text-gray-600 border-l">
                                {{ $name }}
                            </th>
                        @endforeach
                    @endforeach
                </tr>

                {{-- ========================================================== --}}
                {{-- BARIS 3: SUB-KOLOM (BLN AKHIR, DIBAYAR, TUNGGAKAN)       --}}
                {{-- ========================================================== --}}
                <tr>
                    @foreach($all_headers as $hdr)
                        @if($hdr->is_spp)
                            <th class="py-1 px-2 text-left font-medium text-gray-500 border-l">Bln Akhir Bayar</th>
                            <th class="py-1 px-2 text-right font-medium text-gray-500">Dibayar</th>
                            <th class="py-1 px-2 text-right font-medium text-gray-500">Tunggakan</th>
                            <th class="py-1 px-2 text-center font-medium text-gray-500">Sisa Bln</th>
                        @else
                            <th class="py-1 px-2 text-right font-medium text-gray-500 border-l">Dibayar</th>
                            <th class="py-1 px-2 text-right font-medium text-gray-500">Tunggakan</th>
                        @endif
                    @endforeach
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach($data['enrollments'] as $enrollment)
                
                    @php
                        $bgColor = $rowHighlightClass; 
                        if ($enrollment->is_inactive_entry ?? false) {
                            $bgColor = 'bg-red-100'; 
                        }
                    @endphp
                    <tr class="{{ $bgColor }}">
                        <td class="py-1 px-2 sticky left-0 z-10 {{ $bgColor ?: 'bg-white' }}">{{ $loop->iteration }}</td>

                        <td class="py-1 px-2 sticky left-10 z-10 {{ $bgColor ?: 'bg-white' }} whitespace-nowrap">

                            <span class="{{ ($enrollment->is_inactive_entry ?? false) ? 'text-red-600 font-semibold' : '' }}">{{ $enrollment->student->full_name }}</span>
                            <span class="block text-gray-500">NIS: {{ $enrollment->student->nis }}</span>
                        </td>

                        @foreach($all_headers as $hdr)
                            @if($hdr->is_spp)
                                @php
                                    $key = $hdr->header_obj->key;
                                    $spp = $enrollment->spp_by_ay[$key] ?? ['paid'=>0, 'arrears'=>0, 'arrears_months'=>0, 'last_paid_month'=>'-'];
                                @endphp
                                <td class="py-1 px-2 border-l">
                                    {{ $spp['last_paid_month'] ?? '-' }}
                                </td>
                                <td class="py-1 px-2 text-right">
                                    {{ ($spp['paid'] ?? 0) > 0 ? number_format($spp['paid']) : '-' }}
                                </td>
                                <td class="py-1 px-2 text-right {{ ($spp['arrears'] ?? 0) > 0 ? 'text-red-600' : '' }}">
                                    {{ ($spp['arrears'] ?? 0) > 0 ? number_format($spp['arrears']) : '-' }}
                                </td>
                                <td class="py-1 px-2 text-center">
                                    {{ ($spp['arrears_months'] ?? 0) > 0 ? $spp['arrears_months'] : '-' }}
                                </td>
                            @else
                                @php
                                    $hkey = $hdr->header_obj->key;
                                    $feeSummary = $enrollment->other_fees_summary[$hkey] ?? ['paid'=>0,'arrears'=>0,'is_exempted'=>false];
                                @endphp
                                <td class="py-1 px-2 text-right border-l">
                                    {{ ($feeSummary['paid'] ?? 0) > 0 ? number_format($feeSummary['paid']) : '-' }}
                                </td>
                                <td class="py-1 px-2 text-right {{ ($feeSummary['arrears'] ?? 0) > 0 ? 'text-red-600' : '' }}">
                                    @if(!empty($feeSummary['is_exempted']))
                                        <span class="px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">Dibebaskan</span>
                                    @else
                                        {{ ($feeSummary['arrears'] ?? 0) > 0 ? number_format($feeSummary['arrears']) : '-' }}
                                    @endif
                                </td>
                            @endif
                        @endforeach

                        <td class="py-1 px-2 text-right font-bold border-l">
                            {{ ($enrollment->{$total_paid_key} ?? 0) > 0 ? number_format($enrollment->{$total_paid_key}) : '-' }}
                        </td>
                        <td class="py-1 px-2 text-right font-bold {{ ($enrollment->{$total_arrears_key} ?? 0) > 0 ? 'text-red-600' : '' }}">
                            {{ ($enrollment->{$total_arrears_key} ?? 0) > 0 ? number_format($enrollment->{$total_arrears_key}) : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot class="bg-gray-100 font-bold">
                <tr>
                    <td class="py-1 px-2 text-right sticky left-0 bg-gray-100 z-10" colspan="2">JUMLAH</td>

                    @foreach($all_headers as $hdr)
                        @if($hdr->is_spp)
                            <td class="py-1 px-2 border-l"></td>
                            <td class="py-1 px-2 text-right">
                                {{ ($data['totals'][$hdr->header_obj->key]['paid'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['paid']) : '-' }}
                            </td>
                            <td class="py-1 px-2 text-right">
                                {{ ($data['totals'][$hdr->header_obj->key]['arrears'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['arrears']) : '-' }}
                            </td>
                            <td class="py-1 px-2"></td>
                        @else
                            <td class="py-1 px-2 text-right border-l">
                                {{ ($data['totals'][$hdr->header_obj->key]['paid'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['paid']) : '-' }}
                            </td>
                            <td class="py-1 px-2 text-right">
                                {{ ($data['totals'][$hdr->header_obj->key]['arrears'] ?? 0) > 0 ? number_format($data['totals'][$hdr->header_obj->key]['arrears']) : '-' }}
                            </td>
                        @endif
                    @endforeach

                    <td class="py-1 px-2 text-right border-l">
                        {{ ($data['totals'][$total_paid_key] ?? 0) > 0 ? number_format($data['totals'][$total_paid_key]) : '-' }}
                    </td>
                    <td class="py-1 px-2 text-right">
                        {{ ($data['totals'][$total_arrears_key] ?? 0) > 0 ? number_format($data['totals'][$total_arrears_key]) : '-' }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endif