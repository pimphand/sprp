<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rincian Tunggakan Kelas (Kepsek): {{ $class->name }}
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="mb-4">
            {{-- TOMBOL KEMBALI KE INDEX KEPSEK --}}
            <a href="{{ route('kepsek.monitoring.tunggakan') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                &larr; Kembali ke Daftar Tunggakan
            </a>
        </div>

        @php
            // LOGIKA PHP UNTUK MENYIAPKAN DATA (Sama Persis dengan Bendahara)
            $selectedYearId = session('selected_academic_year_id');
            $selectedYear = $selectedYearId ? \App\Models\AcademicYear::find($selectedYearId) : null;
            $selectedYearEnd = $selectedYear ? $selectedYear->end_date : null;

            // --- kumpulkan semua fee types sampai TA terpilih
            $allFeeTypes = collect();
            foreach ($preparedGroups as $g) {
                $feeTypes = $g['sortedFeeTypes'] ?? collect();
                foreach ($feeTypes as $ft) {
                    $ftAy = optional($ft->academicYear);
                    $ftStart = $ftAy->start_date ?? null;
                    if ($selectedYearEnd) {
                        if ($ftStart && \Carbon\Carbon::parse($ftStart)->lte(\Carbon\Carbon::parse($selectedYearEnd))) {
                            if (!$allFeeTypes->contains(fn($x) => $x->id == $ft->id)) {
                                $allFeeTypes->push($ft);
                            }
                        }
                    } else {
                        if (!$allFeeTypes->contains(fn($x) => $x->id == $ft->id)) {
                            $allFeeTypes->push($ft);
                        }
                    }
                }
            }
            $allFeeTypes = $allFeeTypes->sortBy(fn($ft) => ($ft->academic_year_id . '_' . $ft->name))->values();

            // --- group per tahun ajaran
            $feeTypesByYear = $allFeeTypes
                ->groupBy('academic_year_id')
                ->mapWithKeys(function($fees, $yearId) {
                    return [
                        $yearId => [
                            'year_name' => optional($fees->first()->academicYear)->name ?? '',
                            'fee_types' => $fees->values()
                        ]
                    ];
                });

            // --- semua siswa unik
            $allStudents = collect();
            foreach ($preparedGroups as $g) {
                foreach ($g['groupOfStudents'] ?? [] as $s) {
                    if (!$allStudents->contains(fn($x) => $x->id == $s->id)) {
                        $allStudents->push($s);
                    }
                }
            }
            $allStudents = $allStudents->sortBy('full_name')->values();

            // --- total global per jenis biaya
            $totalsByFeeGlobal = [];
            $grandTotalGlobal = 0;
            foreach ($allFeeTypes as $ft) {
                $totalsByFeeGlobal[$ft->id] = 0;
            }

            foreach ($preparedGroups as $g) {
                $groupTotals = $g['totalsByFee'] ?? [];
                foreach ($groupTotals as $ftId => $val) {
                    if (isset($totalsByFeeGlobal[$ftId])) {
                        $totalsByFeeGlobal[$ftId] += $val;
                    }
                }
                $grandTotalGlobal += $g['grandTotal'] ?? 0;
            }

            // --- tandai fee terakhir per tahun untuk garis pemisah
            $isLastFeeOfYear = [];
            foreach ($feeTypesByYear as $yearId => $yd) {
                if ($yd['fee_types']->isNotEmpty()) {
                    $isLastFeeOfYear[$yd['fee_types']->last()->id] = true;
                }
            }
        @endphp

        @if($allStudents->isEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-500 text-center">
                    Tidak ada data tunggakan untuk ditampilkan di kelas ini.
                </div>
            </div>
        @else
            {{-- TAMPILAN DESKTOP (TABEL LEBAR) --}}
            <div class="hidden sm:block bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">
                        Rincian Tunggakan ({{ $allStudents->count() }} Siswa)
                    </h3>

                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full bg-white text-sm">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr class="border-b border-gray-200">
                                    <th class="py-3 px-4 text-left align-bottom font-semibold border-r border-gray-200" rowspan="2" style="min-width:230px; position:sticky; left:0; z-index:10; background-color:#f3f4f6;">
                                        Nama Siswa
                                    </th>

                                    @foreach ($feeTypesByYear as $yearId => $yearData)
                                        @php
                                            $isPrevious = ($selectedYearId && ((int)$yearId !== (int)$selectedYearId));
                                            $yearTextClass = $isPrevious ? 'text-red-600 font-bold' : 'text-gray-800 font-bold';
                                            $bgYear = $isPrevious ? 'bg-red-50' : 'bg-gray-200';
                                        @endphp
                                        <th colspan="{{ $yearData['fee_types']->count() }}" class="py-2 px-4 text-center border-r border-gray-300 {{ $bgYear }}">
                                            <div class="{{ $yearTextClass }}">
                                                {{ $yearData['year_name'] ? 'T.A. ' . $yearData['year_name'] : 'T.A. -' }}
                                            </div>
                                        </th>
                                    @endforeach

                                    <th class="py-3 px-4 text-right align-bottom font-bold text-gray-800 border-l-2 border-gray-300 bg-gray-50" rowspan="2" style="min-width:130px">
                                        Total Tunggakan
                                    </th>
                                </tr>

                                <tr class="bg-gray-50 border-b border-gray-200">
                                    @foreach ($feeTypesByYear as $yearId => $yearData)
                                        @foreach ($yearData['fee_types'] as $feeType)
                                            @php
                                                $isPrev = ($selectedYearId && ((int)$yearId !== (int)$selectedYearId));
                                                $sepClass = ($isPrev && !empty($isLastFeeOfYear[$feeType->id])) ? 'border-r border-gray-300' : 'border-r border-gray-200';
                                            @endphp
                                            <th class="py-2 px-4 text-right font-medium text-xs uppercase tracking-wider {{ $sepClass }}">
                                                {{ $feeType->name }}
                                            </th>
                                        @endforeach
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @foreach ($allStudents as $student)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-3 px-4 align-top border-r border-gray-100" style="position:sticky; left:0; background-color:inherit; z-index:5;">
                                            <div class="font-medium text-gray-900">{{ $student->full_name }}</div>
                                            
                                            @php
                                                $status = $student->status_in_class ?? ($student->status ?? null);
                                                $statusText = $status ? str_replace('_',' ', $status) : '';
                                                $colorMap = [
                                                    'aktif' => 'bg-green-100 text-green-800',
                                                    'aktif_kembali' => 'bg-blue-100 text-blue-800',
                                                    'keluar' => 'bg-yellow-100 text-yellow-800',
                                                    'lulus' => 'bg-purple-100 text-purple-800',
                                                    'naik_kelas' => 'bg-indigo-100 text-indigo-800',
                                                    'default' => 'bg-gray-100 text-gray-800'
                                                ];
                                                $bgColor = $colorMap[$status] ?? $colorMap['default'];
                                            @endphp
                                            
                                            @if($statusText)
                                                <div class="mt-1">
                                                    <span class="text-[10px] font-bold inline-block px-2 py-0.5 rounded-full uppercase {{ $bgColor }}">
                                                        {{ $statusText }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>

                                        @foreach ($allFeeTypes as $feeType)
                                            @php
                                                $arrears = $student->arrears_by_fee ?? [];
                                                if (is_array($arrears)) {
                                                    $data = $arrears[$feeType->id] ?? ['amount'=>0, 'bills'=>collect()];
                                                } elseif ($arrears instanceof \Illuminate\Support\Collection) {
                                                    $data = $arrears->get($feeType->id, ['amount'=>0, 'bills'=>collect()]);
                                                } else {
                                                    $data = ['amount'=>0, 'bills'=>collect()];
                                                }

                                                $amount = $data['amount'] ?? 0;
                                                $bills  = $data['bills'] ?? collect();

                                                $isPrev = ($selectedYearId && ((int)$feeType->academic_year_id !== (int)$selectedYearId));
                                                $sepClass = ($isPrev && !empty($isLastFeeOfYear[$feeType->id])) ? 'border-r border-gray-300' : 'border-r border-gray-100';
                                            @endphp
                                            
                                            <td class="py-3 px-4 text-right align-top {{ $sepClass }}">
                                                @if($feeType->type === 'bulanan' && $amount > 0 && $bills->count() > 0)
                                                    @php
                                                        $sorted = $bills->sortBy(fn($b)=>($b->period_year*100)+$b->period_month);
                                                        $first = $sorted->first(); $last = $sorted->last(); $count = $sorted->count();
                                                        
                                                        $range = $first ? \Carbon\Carbon::create($first->period_year, $first->period_month ?? 1)->isoFormat('MMM YYYY') : '';
                                                        if ($count > 1 && $last) {
                                                            $range .= ' - ' . \Carbon\Carbon::create($last->period_year, $last->period_month ?? 1)->isoFormat('MMM YYYY');
                                                        }
                                                    @endphp
                                                    <div class="font-bold text-xs text-gray-700">{{ $count }} Bulan</div>
                                                    <div class="text-[10px] text-gray-500 mb-1">{{ $range }}</div>
                                                @endif
                                                
                                                <span class="@if($amount > 0) text-red-600 font-medium @else text-gray-300 @endif">
                                                    Rp {{ number_format($amount, 0, ',', '.') }}
                                                </span>
                                            </td>
                                        @endforeach

                                        <td class="py-3 px-4 text-right align-top font-bold text-red-600 border-l-2 border-gray-300 bg-red-50/30">
                                            @php
                                                $total = $student->total_arrears ?? 0;
                                                // Fallback jika total_arrears belum terhitung
                                                if (!$total && isset($student->arrears_by_fee)) {
                                                    foreach ($student->arrears_by_fee as $v) {
                                                        $total += $v['amount'] ?? 0;
                                                    }
                                                }
                                            @endphp
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot class="bg-gray-100 font-bold text-gray-800 border-t-2 border-gray-300">
                                <tr>
                                    <td class="py-3 px-4 text-left uppercase text-xs border-r border-gray-200" style="position:sticky; left:0; background-color:#f3f4f6; z-index:10;">
                                        TOTAL PER KOLOM
                                    </td>
                                    
                                    @foreach ($allFeeTypes as $feeType)
                                        @php
                                            $isPrev = ($selectedYearId && ((int)$feeType->academic_year_id !== (int)$selectedYearId));
                                            $sepClass = ($isPrev && !empty($isLastFeeOfYear[$feeType->id])) ? 'border-r border-gray-300' : 'border-r border-gray-200';
                                        @endphp
                                        <td class="py-3 px-4 text-right {{ $sepClass }}">
                                            Rp {{ number_format($totalsByFeeGlobal[$feeType->id] ?? 0, 0, ',', '.') }}
                                        </td>
                                    @endforeach
                                    
                                    <td class="py-3 px-4 text-right text-blue-700 border-l-2 border-gray-300 bg-blue-50">
                                        Rp {{ number_format($grandTotalGlobal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAMPILAN MOBILE (KARTU) --}}
            <div class="sm:hidden space-y-4">
                @foreach ($allStudents as $student)
                    @php
                        $arrears = $student->arrears_by_fee ?? [];
                        if ($arrears instanceof \Illuminate\Support\Collection) $arrears = $arrears->toArray();
                        
                        $total = $student->total_arrears ?? 0;
                        if (!$total && $arrears) {
                            foreach ($arrears as $v) $total += $v['amount'] ?? 0;
                        }
                    @endphp

                    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                        <div class="flex justify-between items-start border-b border-gray-100 pb-3 mb-3">
                            <div>
                                <div class="font-bold text-gray-900">{{ $student->full_name }}</div>
                                <div class="text-xs text-gray-500">NIS: {{ $student->nis ?? '-' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500 uppercase">Total</div>
                                <div class="text-red-600 font-bold text-lg">Rp {{ number_format($total, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            @foreach ($feeTypesByYear as $yearId => $yearData)
                                @php $isPrevious = ($selectedYearId && ((int)$yearId !== (int)$selectedYearId)); @endphp
                                
                                <div class="border-l-2 {{ $isPrevious ? 'border-red-400 pl-2' : 'border-gray-300 pl-2' }}">
                                    <div class="text-xs font-bold {{ $isPrevious ? 'text-red-600' : 'text-gray-700' }} mb-1">
                                        {{ $yearData['year_name'] ? 'T.A. ' . $yearData['year_name'] : 'T.A. -' }}
                                    </div>

                                    @foreach ($yearData['fee_types'] as $feeType)
                                        @php
                                            $d = $arrears[$feeType->id] ?? ['amount'=>0,'bills'=>[]];
                                            $amt = $d['amount'] ?? 0;
                                            $bills = collect($d['bills'] ?? []);
                                        @endphp
                                        
                                        @if($amt > 0)
                                            <div class="flex justify-between text-sm mb-1">
                                                <span class="text-gray-600">{{ $feeType->name }}</span>
                                                <div class="text-right">
                                                    @if($feeType->type === 'bulanan' && $bills->count() > 0)
                                                        <div class="text-xs text-gray-400">{{ $bills->count() }} Bln</div>
                                                    @endif
                                                    <div class="font-medium text-gray-800">Rp {{ number_format($amt, 0, ',', '.') }}</div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>