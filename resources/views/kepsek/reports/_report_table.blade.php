@if(!empty($data) && !$data['enrollments']->isEmpty())
<div class="report-section p-4">
    <style>
        .a3-like table{font-size:12px;border-collapse:separate;border-spacing:0}
        .a3-like th,.a3-like td{border-bottom:1px solid #e5e7eb}
        .a3-like thead th{background:#f3f4f6;position:sticky;top:0;z-index:20}
        .a3-like .col-no{width:48px;min-width:48px;max-width:48px}
        .a3-like .col-name{min-width:220px;max-width:340px}
        .a3-like .sticky-0{position:sticky;left:0;z-index:15}
        .a3-like .sticky-1{position:sticky;left:48px;z-index:15}
        .a3-like .cell-num{text-align:right;white-space:nowrap}
        .a3-like tfoot td{background:#f3f4f6;font-weight:700}
    </style>

    <div class="flex justify-between items-center mb-4">
        <h3 class="report-group-title text-lg font-semibold">{{ $title }}</h3>
        @if($data['is_p3ke_group'] ?? false)
            <span class="text-sm font-medium text-blue-800 bg-blue-100 px-3 py-1 rounded-full">
                Catatan: Tunggakan siswa pada tabel ini dianggap Rp 0
            </span>
        @endif
    </div>

    <div class="overflow-x-auto a3-like">
        <table class="min-w-full text-xs">
            <thead>
                <tr>
                    <th rowspan="2" class="py-1 px-2 text-left font-semibold text-gray-600 sticky-0 col-no">No</th>
                    <th rowspan="2" class="py-1 px-2 text-left font-semibold text-gray-600 sticky-1 col-name">Nama Siswa</th>

                    @if($data['spp_fee_type'])
                        <th colspan="4" class="py-1 px-2 text-center font-semibold text-gray-600 border-l">SPP</th>
                    @endif
                    @foreach($data['other_headers'] as $header)
                        <th colspan="2" class="py-1 px-2 text-center font-semibold text-gray-600 border-l">{{ $header->name }}</th>
                    @endforeach
                    <th colspan="2" class="py-1 px-2 text-center font-semibold text-gray-600 border-l">Jumlah</th>
                </tr>
                <tr>
                    @if($data['spp_fee_type'])
                        <th class="py-1 px-2 text-left font-medium text-gray-500 border-l">Bln Akhir Bayar</th>
                        <th class="py-1 px-2 text-right font-medium text-gray-500">Dibayar</th>
                        <th class="py-1 px-2 text-right font-medium text-gray-500">Tunggakan</th>
                        <th class="py-1 px-2 text-center font-medium text-gray-500">Sisa Bln</th>
                    @endif
                    @foreach($data['other_headers'] as $header)
                        <th class="py-1 px-2 text-right font-medium text-gray-500 border-l">Dibayar</th>
                        <th class="py-1 px-2 text-right font-medium text-gray-500">Tunggakan</th>
                    @endforeach
                    <th class="py-1 px-2 text-right font-medium text-gray-500 border-l">Total Bayar</th>
                    <th class="py-1 px-2 text-right font-medium text-gray-500">Total Tunggakan</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach($data['enrollments'] as $enrollment)
                    @php
                        $studentObj = data_get($enrollment, 'student');
                        $studentName = is_object($studentObj) ? ($studentObj->full_name ?? $studentObj->name ?? '')
                                      : (is_array($studentObj) ? ($studentObj['full_name'] ?? ($studentObj['name'] ?? '')) : '');
                        $studentName = $studentName ?: (data_get($enrollment,'student_full_name') ?? data_get($enrollment,'full_name') ?? data_get($enrollment,'name') ?? '—');
                        $studentNis  = is_object($studentObj) ? ($studentObj->nis ?? '')
                                      : (is_array($studentObj) ? ($studentObj['nis'] ?? '') : (data_get($enrollment,'student_nis') ?? data_get($enrollment,'nis','')));
                        $inactive  = (bool) data_get($enrollment, 'is_inactive_entry', false);
                        $sppSummary = (array) data_get($enrollment, 'spp_summary', ['last_paid_month'=>'','total_paid'=>0,'total_arrears'=>0,'arrears_months'=>0]);
                        $otherSummary = (array) data_get($enrollment, 'other_fees_summary', []);
                        $grandPaid    = (float) data_get($enrollment, 'grand_total_paid', 0);
                        $grandArrears = (float) data_get($enrollment, 'grand_total_arrears', 0);
                    @endphp

                    <tr class="{{ $inactive ? 'bg-yellow-50' : '' }}">
                        <td class="py-1 px-2 sticky-0 {{ $inactive ? 'bg-yellow-50' : 'bg-white' }}">{{ $loop->iteration }}</td>
                        <td class="py-1 px-2 sticky-1 {{ $inactive ? 'bg-yellow-50' : 'bg-white' }} whitespace-normal">
                            <div class="{{ $inactive ? 'text-red-600 font-semibold' : '' }}">{{ $studentName }}</div>
                            @if($studentNis)<div class="text-gray-500">NIS: {{ $studentNis }}</div>@endif
                        </td>

                        @if($data['spp_fee_type'])
                            <td class="py-1 px-2 border-l">{{ $sppSummary['last_paid_month'] ?? '' }}</td>
                            <td class="py-1 px-2 cell-num">{{ number_format((float)($sppSummary['total_paid'] ?? 0)) }}</td>
                            <td class="py-1 px-2 cell-num text-red-600">{{ number_format((float)($sppSummary['total_arrears'] ?? 0)) }}</td>
                            <td class="py-1 px-2 text-center">{{ (int)($sppSummary['arrears_months'] ?? 0) }}</td>
                        @endif

                        @foreach($data['other_headers'] as $header)
                            @php
                                $fee = (array) ($otherSummary[$header->id] ?? ['paid'=>0,'arrears'=>0,'is_exempted'=>false]);
                            @endphp
                            <td class="py-1 px-2 cell-num border-l">{{ number_format((float)($fee['paid'] ?? 0)) }}</td>
                            <td class="py-1 px-2 cell-num">
                                @if(!empty($fee['is_exempted']))
                                    <span class="px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">Dibebaskan</span>
                                @else
                                    <span class="text-red-600">{{ number_format((float)($fee['arrears'] ?? 0)) }}</span>
                                @endif
                            </td>
                        @endforeach

                        <td class="py-1 px-2 cell-num font-bold border-l">{{ number_format($grandPaid) }}</td>
                        <td class="py-1 px-2 cell-num font-bold text-red-600">{{ number_format($grandArrears) }}</td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <td class="py-1 px-2 text-right sticky-0" colspan="2">JUMLAH</td>
                    @if($data['spp_fee_type'])
                        <td class="py-1 px-2 border-l"></td>
                        <td class="py-1 px-2 cell-num">{{ number_format((float) data_get($data, 'totals.spp_paid', 0)) }}</td>
                        <td class="py-1 px-2 cell-num">{{ number_format((float) data_get($data, 'totals.spp_arrears', 0)) }}</td>
                        <td class="py-1 px-2"></td>
                    @endif
                    @foreach($data['other_headers'] as $header)
                        <td class="py-1 px-2 cell-num border-l">{{ number_format((float) data_get($data, "totals.{$header->id}.paid", 0)) }}</td>
                        <td class="py-1 px-2 cell-num">{{ number_format((float) data_get($data, "totals.{$header->id}.arrears", 0)) }}</td>
                    @endforeach
                    <td class="py-1 px-2 cell-num border-l">{{ number_format((float) data_get($data, 'totals.grand_total_paid', 0)) }}</td>
                    <td class="py-1 px-2 cell-num">{{ number_format((float) data_get($data, 'totals.grand_total_arrears', 0)) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endif
