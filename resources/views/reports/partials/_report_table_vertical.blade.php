{{-- File: resources/views/reports/partials/_report_table_vertical.blade.php --}}
@if(!empty($data) && !$data['enrollments']->isEmpty())
<table class="min-w-full text-xs">
    <thead class="bg-gray-100">
        <tr>
            {{-- ========================================================== --}}
            {{-- PERBAIKAN: Lebar Kolom diubah                          --}}
            {{-- ========================================================== --}}
            <th class="py-2 px-3 text-left font-semibold text-gray-600" style="width: 3%;">No</th>
            <th class="py-2 px-3 text-left font-semibold text-gray-600" style="width: 22%;">Nama Siswa / NIS</th>
            <th class="py-2 px-3 text-left font-semibold text-gray-600" style="width: 25%;">Jenis Biaya</th> {{-- Dilebarkan --}}
            <th class="py-2 px-3 text-right font-semibold text-gray-600" style="width: 10%;">Total Tagihan</th>
            <th class="py-2 px-3 text-right font-semibold text-gray-600" style="width: 10%;">Total Dibayar</th>
            <th class="py-2 px-3 text-right font-semibold text-gray-600" style="width: 10%;">Tunggakan</th>
            <th class="py-2 px-3 text-left font-semibold text-gray-600" style="width: 20%;">Keterangan</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @foreach($data['enrollments'] as $enrollment)
            @php $rowCount = count($enrollment->fee_rows); @endphp
            @forelse($enrollment->fee_rows as $fee_row)
            @php
                $rowClass = '';
                if ($enrollment->is_inactive_entry ?? false) {
                    $rowClass = 'bg-red-100'; // Merah untuk lulus/keluar
                } elseif ($enrollment->is_arrears_exempt) {
                    $rowClass = 'bg-blue-50'; // Biru untuk P3KE
                }
            @endphp
            <tr class="{{ $rowClass }}">
                @if($loop->first)
                    <td class="py-2 px-3" rowspan="{{ $rowCount > 0 ? $rowCount + 1 : 1 }}">{{ $loop->parent->iteration }}</td>
                    <td class="py-2 px-3" rowspan="{{ $rowCount > 0 ? $rowCount + 1 : 1 }}">
                        <span class="{{ ($enrollment->is_inactive_entry ?? false) ? 'text-red-600 font-semibold' : '' }}">
                            {{ $enrollment->student->full_name }}
                        </span>
                        <span class="block text-gray-500">NIS: {{ $enrollment->student->nis }}</span>
                        @if($enrollment->is_arrears_exempt)
                            <span class="mt-1 inline-block text-blue-800 bg-blue-200 text-xs font-semibold px-2 py-0.5 rounded">P3KE</span>
                        @endif
                    </td>
                @endif
                
                {{-- ========================================================== --}}
                {{-- PERBAIKAN: Label tunggakan jadi inline (sebaris)         --}}
                {{-- ========================================================== --}}
                <td class="py-2 px-3">
                    {{ $fee_row->fee_name }}
                    @if($fee_row->is_arrears_row)
                        <span class="ml-1 text-red-600 font-medium">({{ $fee_row->label }})</span>
                    @endif
                </td>
                {{-- ========================================================== --}}

                <td class="py-2 px-3 text-right">{{ ($fee_row->billed ?? 0) > 0 ? number_format($fee_row->billed) : '-' }}</td>
                <td class="py-2 px-3 text-right">{{ ($fee_row->paid ?? 0) > 0 ? number_format($fee_row->paid) : '-' }}</td>
                <td class="py-2 px-3 text-right font-medium {{ ($fee_row->arrears ?? 0) > 0 ? 'text-red-600' : '' }}">
                    {{ ($fee_row->arrears ?? 0) > 0 ? number_format($fee_row->arrears) : '-' }}
                </td>
                <td class="py-2 px-3">
                    @if($fee_row->status === 'Dibebaskan')
                        <span class="px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">Dibebaskan</span>
                    @else
                        {{ $fee_row->description }}
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td class="py-2 px-3">{{ $loop->iteration }}</td>
                <td class="py-2 px-3">{{ $enrollment->student->full_name }} <span class="block text-gray-500">NIS: {{ $enrollment->student->nis }}</span></td>
                <td colspan="5" class="py-2 px-3 text-center text-gray-500">-- Tidak ada data tagihan --</td>
            </tr>
            @endforelse
            
            @if($rowCount > 0)
            <tr class="{{ $rowClass }} font-bold" style="border-top: 1px solid #999;">
                <td class="py-1 px-3 text-right" colspan="1">Subtotal</td>
                <td class="py-1 px-3 text-right">{{ ($enrollment->total_billed ?? 0) > 0 ? number_format($enrollment->total_billed) : '-' }}</td>
                <td class="py-1 px-3 text-right">{{ ($enrollment->total_paid ?? 0) > 0 ? number_format($enrollment->total_paid) : '-' }}</td>
                <td class="py-1 px-3 text-right {{ ($enrollment->total_arrears ?? 0) > 0 ? 'text-red-600' : '' }}">
                    {{ ($enrollment->total_arrears ?? 0) > 0 ? number_format($enrollment->total_arrears) : '-' }}
                </td>
                <td class="py-1 px-3"></td>
            </tr>
            @endif
        @endforeach
    </tbody>
    <tfoot class="bg-gray-200 font-bold text-sm">
        <tr>
            <td class="py-2 px-3 text-right" colspan="3">GRAND TOTAL</td>
            <td class="py-2 px-3 text-right">{{ ($data['grand_total_billed'] ?? 0) > 0 ? number_format($data['grand_total_billed']) : '-' }}</td>
            <td class="py-2 px-3 text-right">{{ ($data['grand_total_paid'] ?? 0) > 0 ? number_format($data['grand_total_paid']) : '-' }}</td>
            <td class="py-2 px-3 text-right">{{ ($data['grand_total_arrears'] ?? 0) > 0 ? number_format($data['grand_total_arrears']) : '-' }}</td>
            <td class="py-2 px-3"></td>
        </tr>
    </tfoot>
</table>
@endif