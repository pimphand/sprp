<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rincian Tunggakan Kelas: {{ $class->name }}
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="mb-4">
            <a href="{{ route('arrears.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                &larr; Kembali ke Daftar Tunggakan
            </a>
        </div>

@php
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
        {{-- DESKTOP --}}
        <div class="hidden sm:block bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">
                    Rincian Tunggakan ({{ $allStudents->count() }} Siswa)
                </h3>

                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr class="border-b">
                                <th class="py-1 px-4 text-left align-bottom" rowspan="2" style="min-width:230px">Nama Siswa</th>

                                @foreach ($feeTypesByYear as $yearId => $yearData)
                                    @php
                                        $isPrevious = ($selectedYearId && ((int)$yearId !== (int)$selectedYearId));
                                        $yearTextClass = $isPrevious ? 'text-red-600 font-semibold' : 'text-gray-800 font-semibold';
                                    @endphp
                                    <th colspan="{{ $yearData['fee_types']->count() }}" class="py-1 px-4 text-center">
                                        <div class="{{ $yearTextClass }}">
                                            {{ $yearData['year_name'] ? 'T.A. ' . $yearData['year_name'] : 'T.A. -' }}
                                        </div>
                                    </th>
                                @endforeach

                                <th class="py-1 px-4 text-right border-l" rowspan="2" style="min-width:130px">Total Tunggakan</th>
                            </tr>

                            <tr>
                                @foreach ($feeTypesByYear as $yearId => $yearData)
                                    @foreach ($yearData['fee_types'] as $feeType)
                                        @php
                                            $isPrev = ($selectedYearId && ((int)$yearId !== (int)$selectedYearId));
                                            $sepClass = ($isPrev && !empty($isLastFeeOfYear[$feeType->id])) ? 'border-r border-gray-300' : '';
                                        @endphp
                                        <th class="py-2 px-4 text-right font-normal {{ $sepClass }}">
                                            {{ $feeType->name }}
                                        </th>
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($allStudents as $student)
                                <tr class="border-b">
                                    <td class="py-2 px-4 align-top">
                                        <div class="font-medium">{{ $student->full_name }}</div>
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
                                            <div class="text-xs font-semibold inline-block px-2 py-0.5 rounded-full uppercase {{ $bgColor }} mt-1">
                                                {{ $statusText }}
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
                                            $sepClass = ($isPrev && !empty($isLastFeeOfYear[$feeType->id])) ? 'border-r border-gray-300' : '';
                                        @endphp
                                        <td class="py-2 px-4 text-right align-top {{ $sepClass }}">
                                            @if($feeType->type === 'bulanan' && $amount > 0 && $bills->count() > 0)
                                                @php
                                                    $sorted = $bills->sortBy(fn($b) => ($b->period_year * 100) + ($b->period_month ?? 0));
                                                    $first = $sorted->first();
                                                    $last = $sorted->last();
                                                    $count = $sorted->count();
                                                    $range = $first ? \Carbon\Carbon::create($first->period_year, $first->period_month ?? 1)->isoFormat('MMM YYYY') : '';
                                                    if ($count > 1 && $last) {
                                                        $range .= ' - ' . \Carbon\Carbon::create($last->period_year, $last->period_month ?? 1)->isoFormat('MMM YYYY');
                                                    }
                                                @endphp
                                                <div class="font-semibold text-sm">{{ $count }} Bulan</div>
                                                <div class="text-xs text-gray-500 -mt-1">{{ $range }}</div>
                                            @endif
                                            <div class="text-sm">Rp {{ number_format($amount,0,',','.') }}</div>
                                        </td>
                                    @endforeach

                                    <td class="py-2 px-4 text-right font-bold text-red-600 border-l">
                                        @php
                                            $total = $student->total_arrears ?? 0;
                                            if (!$total && isset($student->arrears_by_fee)) {
                                                foreach ($student->arrears_by_fee as $v) {
                                                    $total += $v['amount'] ?? 0;
                                                }
                                            }
                                        @endphp
                                        Rp {{ number_format($total,0,',','.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="bg-gray-100 font-bold">
                            <tr>
                                <td class="py-2 px-4 text-left">TOTAL PER KOLOM</td>
                                @foreach ($allFeeTypes as $feeType)
                                    <td class="py-2 px-4 text-right">
                                        Rp {{ number_format($totalsByFeeGlobal[$feeType->id] ?? 0, 0, ',', '.') }}
                                    </td>
                                @endforeach
                                <td class="py-2 px-4 text-right text-blue-600 border-l">
                                    Rp {{ number_format($grandTotalGlobal,0,',','.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- MOBILE --}}
        <div class="sm:hidden">
            <div class="space-y-4">
                @foreach ($allStudents as $student)
                    @php
                        $arrears = $student->arrears_by_fee ?? [];
                        if ($arrears instanceof \Illuminate\Support\Collection) $arrears = $arrears->toArray();
                        $total = $student->total_arrears ?? 0;
                        if (!$total && $arrears) {
                            foreach ($arrears as $v) $total += $v['amount'] ?? 0;
                        }
                    @endphp

                    <div class="bg-white border rounded-lg p-4 shadow-sm">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="font-semibold">{{ $student->full_name }}</div>
                                <div class="text-xs text-gray-600">NIS: {{ $student->nis ?? '-' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500">Total</div>
                                <div class="text-red-600 font-bold">Rp {{ number_format($total,0,',','.') }}</div>
                            </div>
                        </div>

                        <div class="mt-3 space-y-2">
                            @foreach ($feeTypesByYear as $yearId => $yearData)
                                @php $isPrevious = ($selectedYearId && ((int)$yearId !== (int)$selectedYearId)); @endphp
                                <div class="text-xs font-semibold {{ $isPrevious ? 'text-red-600' : 'text-gray-700' }}">
                                    {{ $yearData['year_name'] ? 'T.A. ' . $yearData['year_name'] : 'T.A. -' }}
                                </div>

                                @foreach ($yearData['fee_types'] as $feeType)
                                    @php
                                        $d = $arrears[$feeType->id] ?? ['amount'=>0,'bills'=>[]];
                                        $amt = $d['amount'] ?? 0;
                                        $bills = collect($d['bills'] ?? []);
                                    @endphp
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-700">{{ $feeType->name }}</span>
                                        <span class="text-right">
                                            @if($feeType->type === 'bulanan' && $amt > 0 && $bills->count()>0)
                                                @php
                                                    $sorted = $bills->sortBy(fn($b)=>($b->period_year*100)+$b->period_month);
                                                    $first = $sorted->first(); $last = $sorted->last(); $count = $sorted->count();
                                                    $range = $first ? \Carbon\Carbon::create($first->period_year,$first->period_month??1)->isoFormat('MMM YYYY'):'';
                                                    if($count>1&&$last){$range.=' - '.\Carbon\Carbon::create($last->period_year,$last->period_month??1)->isoFormat('MMM YYYY');}
                                                @endphp
                                                <div class="text-xs text-gray-500">{{ $count }} Bulan · {{ $range }}</div>
                                            @endif
                                            <div class="font-semibold">Rp {{ number_format($amt,0,',','.') }}</div>
                                        </span>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
