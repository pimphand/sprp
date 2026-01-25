<div class="overflow-x-auto">
    <table class="min-w-full text-sm hidden sm:table">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-3 py-2 text-left">Bulan</th>
                <th class="px-3 py-2 text-right">Ditagih</th>
                <th class="px-3 py-2 text-right">Terbayar</th>
                <th class="px-3 py-2 text-right">Lunas %</th>
                <th class="px-3 py-2 text-right">Sisa</th>
                <th class="px-3 py-2 text-center">Siswa Bayar</th>
                <th class="px-3 py-2 text-center">Siswa Belum</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spp['per_month'] as $idx => $row)
                @php
                    $billed = $row['total_billed'] ?? 0;
                    $paid   = $row['total_paid'] ?? 0;
                    $due    = $row['total_due'] ?? 0;
                    $percent = $billed > 0 ? ($paid / $billed) * 100 : 0;
                    $detailId = 'spp-month-detail-' . $idx;
                    $monthLabel = \Carbon\Carbon::parse($row['month'].'-01')->translatedFormat('F Y');
                @endphp

                {{-- MAIN ROW --}}
                <tr class="border-b align-top">
                    <td class="px-3 py-2 font-medium">
                        <button type="button"
                                onclick="toggleDetail('{{ $detailId }}')"
                                class="flex items-center gap-2 w-full text-left text-sm hover:text-blue-600 focus:outline-none">
                            <svg class="w-4 h-4 transform" id="{{ $detailId }}-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                            <div>
                                <div class="font-semibold">{{ $monthLabel }}</div>
                            </div>
                        </button>

                        <div class="mt-1 h-2 bg-gray-200 rounded overflow-hidden" style="max-width:220px;">
                            <div class="h-full rounded" style="width: {{ min(100, max(0, $percent)) }}%; background: linear-gradient(90deg,#3b82f6,#06b6d4)"></div>
                        </div>
                    </td>

                    <td class="px-3 py-2 text-right">Rp {{ number_format($billed,0,',','.') }}</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($paid,0,',','.') }}</td>
                    <td class="px-3 py-2 text-right font-semibold">{{ number_format($percent,1) }}%</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($due,0,',','.') }}</td>
                    <td class="px-3 py-2 text-center">{{ $row['students_paid'] ?? 0 }}</td>
                    <td class="px-3 py-2 text-center">{{ $row['students_unpaid'] ?? 0 }}</td>
                </tr>

                {{-- DETAIL ROW full width --}}
                <tr id="{{ $detailId }}" class="hidden bg-white">
                    <td colspan="7" class="px-3 py-4">
                        @if(!empty($row['per_class']))
                            @php
                                // Sort kelas dulu, lalu group per tingkat (kata pertama nama kelas)
                                $perClassCollection = collect($row['per_class'] ?? [])
                                    ->sortBy('class_name')
                                    ->values();

                                $groupedByLevel = $perClassCollection->groupBy(function ($c) {
                                    $name = trim($c['class_name'] ?? 'Tanpa Kelas');
                                    $parts = preg_split('/\s+/', $name, 2);
                                    return $parts[0] ?: 'Tanpa Tingkat';
                                });
                            @endphp

                            <div class="bg-gray-50 border rounded p-4">
                                <div class="text-sm font-semibold mb-3">
                                    Rincian per Kelas — <span class="text-gray-600">{{ $monthLabel }}</span>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-sm">
                                        <thead class="bg-white">
                                            <tr class="text-gray-600">
                                                <th class="px-2 py-2 text-left">Tingkat / Kelas</th>
                                                <th class="px-2 py-2 text-right">Tagih</th>
                                                <th class="px-2 py-2 text-right">Bayar</th>
                                                <th class="px-2 py-2 text-right">Lunas %</th>
                                                <th class="px-2 py-2 text-center">#Bayar</th>
                                                <th class="px-2 py-2 text-center">#Belum</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($groupedByLevel as $level => $items)
                                                @php
                                                    $levelBilled = (float) $items->sum('total_billed');
                                                    $levelPaid   = (float) $items->sum('total_paid');
                                                    $levelDue    = $levelBilled - $levelPaid;
                                                    $levelPaidStd   = (int) $items->sum('students_paid');
                                                    $levelUnpaidStd = (int) $items->sum('students_unpaid');
                                                    $levelPercent   = $levelBilled > 0 ? ($levelPaid / $levelBilled) * 100 : 0;
                                                    $gradeId = 'spp-month-'.$idx.'-grade-'.\Illuminate\Support\Str::slug($level);
                                                @endphp

                                                {{-- ROW TINGKAT --}}
                                                <tr class="border-t bg-gray-100">
                                                    <td class="px-2 py-2">
                                                        <button type="button"
                                                                onclick="toggleGradeDetails('{{ $gradeId }}')"
                                                                class="flex items-center gap-2 w-full text-left text-sm font-semibold">
                                                            <svg id="{{ $gradeId }}-icon" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                            </svg>
                                                            <span>Tingkat {{ $level }}</span>
                                                        </button>
                                                    </td>
                                                    <td class="px-2 py-2 text-right">Rp {{ number_format($levelBilled,0,',','.') }}</td>
                                                    <td class="px-2 py-2 text-right">Rp {{ number_format($levelPaid,0,',','.') }}</td>
                                                    <td class="px-2 py-2 text-right font-semibold">{{ number_format($levelPercent,1) }}%</td>
                                                    <td class="px-2 py-2 text-center">{{ $levelPaidStd }}</td>
                                                    <td class="px-2 py-2 text-center">{{ $levelUnpaidStd }}</td>
                                                </tr>

                                                {{-- ROW KELAS DI DALAM TINGKAT --}}
                                                @foreach($items as $c)
                                                    @php
                                                        $cb = $c['total_billed'] ?? 0;
                                                        $cp = $c['total_paid'] ?? 0;
                                                        $cpercent = $cb > 0 ? ($cp / $cb) * 100 : 0;
                                                        $className = $c['class_name'] ?? 'Tanpa Kelas';
                                                    @endphp
                                                    <tr class="border-t grade-{{ $gradeId }} hidden">
                                                        <td class="px-2 py-2 pl-8">{{ $className }}</td>
                                                        <td class="px-2 py-2 text-right">Rp {{ number_format($cb,0,',','.') }}</td>
                                                        <td class="px-2 py-2 text-right">Rp {{ number_format($cp,0,',','.') }}</td>
                                                        <td class="px-2 py-2 text-right font-semibold">{{ number_format($cpercent,1) }}%</td>
                                                        <td class="px-2 py-2 text-center">{{ $c['students_paid'] ?? 0 }}</td>
                                                        <td class="px-2 py-2 text-center">{{ $c['students_unpaid'] ?? 0 }}</td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="text-sm text-gray-500">Tidak ada rincian per kelas untuk bulan ini.</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-500 p-4">
                        Tidak ada data SPP pada rentang ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- MOBILE: card style --}}
    <div class="space-y-4 sm:hidden">
        @foreach($spp['per_month'] as $idx => $row)
            @php
                $total_billed   = $row['total_billed'] ?? 0;
                $total_paid     = $row['total_paid'] ?? 0;
                $total_due      = $row['total_due'] ?? 0;
                $students_paid  = $row['students_paid'] ?? 0;
                $students_unpaid= $row['students_unpaid'] ?? 0;
                $percent        = $total_billed > 0 ? ($total_paid / $total_billed) * 100 : 0;
                $detailId       = 'spp-month-detail-mobile-' . $idx;
            @endphp

            <div class="bg-white border rounded-lg shadow-sm">
                <div class="px-4 py-3 flex items-start justify-between">
                    <div>
                        <div class="font-medium">{{ \Carbon\Carbon::parse($row['month'].'-01')->translatedFormat('F Y') }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ $students_paid }} bayar · {{ $students_unpaid }} belum</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold">Rp {{ number_format($total_billed,0,',','.') }}</div>
                        <div class="text-xs text-gray-500">Ditagih</div>
                    </div>
                </div>

                <div class="px-4 pb-3">
                    <div class="mt-1 h-2 bg-gray-200 rounded">
                        <div class="h-full bg-green-500 rounded" style="width: {{ min(100,$percent) }}%"></div>
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-xs text-gray-700">
                        <div>Terbayar: <div class="font-medium">Rp {{ number_format($total_paid,0,',','.') }}</div></div>
                        <div>Lunas: <div class="font-medium">{{ number_format($percent,1) }}%</div></div>
                        <div>Sisa: <div class="font-medium text-red-500">Rp {{ number_format($total_due,0,',','.') }}</div></div>
                        <div>Siswa: <div class="font-medium">{{ $students_paid }} / {{ $students_paid + $students_unpaid }}</div></div>
                    </div>
                </div>

                <div class="px-4 pb-4">
                    <button type="button"
                            onclick="toggleDetail('{{ $detailId }}')"
                            class="text-sm text-blue-600 hover:underline flex items-center gap-2">
                        <svg id="{{ $detailId }}-icon" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                        Lihat Rincian Per Kelas
                    </button>

                    <div id="{{ $detailId }}" class="hidden mt-3 bg-gray-50 p-3 rounded">
                        @if(!empty($row['per_class']))
                            @php
                                $perClassCollection = collect($row['per_class'] ?? [])
                                    ->sortBy('class_name')
                                    ->values();

                                $groupedByLevel = $perClassCollection->groupBy(function ($c) {
                                    $name = trim($c['class_name'] ?? 'Tanpa Kelas');
                                    $parts = preg_split('/\s+/', $name, 2);
                                    return $parts[0] ?: 'Tanpa Tingkat';
                                });
                            @endphp

                            @foreach($groupedByLevel as $level => $items)
                                <div class="mt-2">
                                    <div class="text-xs font-semibold text-gray-700 mb-1">Tingkat {{ $level }}</div>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full text-xs">
                                            <thead>
                                                <tr class="text-gray-600">
                                                    <th class="px-2 py-1 text-left">Kelas</th>
                                                    <th class="px-2 py-1 text-right">Tagih</th>
                                                    <th class="px-2 py-1 text-right">Bayar</th>
                                                    <th class="px-2 py-1 text-right">Lunas %</th>
                                                    <th class="px-2 py-1 text-right">Sisa</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($items as $c)
                                                    @php
                                                        $b = $c['total_billed'] ?? 0;
                                                        $p = $c['total_paid'] ?? 0;
                                                        $due_c = $b - $p;
                                                        $pct = $b > 0 ? ($p / $b) * 100 : 0;
                                                        $className = $c['class_name'] ?? 'Tanpa Kelas';
                                                    @endphp
                                                    <tr class="border-t">
                                                        <td class="px-2 py-1">{{ $className }}</td>
                                                        <td class="px-2 py-1 text-right">Rp {{ number_format($b,0,',','.') }}</td>
                                                        <td class="px-2 py-1 text-right">Rp {{ number_format($p,0,',','.') }}</td>
                                                        <td class="px-2 py-1 text-right">{{ number_format($pct,1) }}%</td>
                                                        <td class="px-2 py-1 text-right">Rp {{ number_format($due_c,0,',','.') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-xs text-gray-500">Tidak ada data per kelas untuk bulan ini.</div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@once
    @push('scripts')
    <script>
        function toggleGradeDetails(gradeId) {
            const rows = document.querySelectorAll('.grade-' + gradeId);
            if (!rows.length) return;

            const isHidden = rows[0].classList.contains('hidden');

            rows.forEach((r) => {
                if (isHidden) {
                    r.classList.remove('hidden');
                } else {
                    r.classList.add('hidden');
                }
            });

            const icon = document.getElementById(gradeId + '-icon');
            if (icon) {
                if (isHidden) {
                    icon.classList.add('rotate-180');
                } else {
                    icon.classList.remove('rotate-180');
                }
            }
        }
    </script>
    @endpush
@endonce
