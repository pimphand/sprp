@if(!empty($data['per_class']))
    @php
        // Susun koleksi per_kelas + inject nama kelas & urutkan
        $perClassCollection = collect($data['per_class'] ?? [])->map(function ($c) use ($classes) {
            $className = $c['class_name']
                ?? optional($classes->firstWhere('id', $c['class_id'] ?? null))->name
                ?? 'Tanpa Kelas';

            $c['class_name'] = $className;
            return $c;
        })->sortBy('class_name')->values();

        // Kelompokkan per tingkat (kata pertama nama kelas: X, XI, XII, dst)
        $groupedByLevel = $perClassCollection->groupBy(function ($c) {
            $name  = trim($c['class_name'] ?? 'Tanpa Kelas');
            $parts = preg_split('/\s+/', $name, 2);
            return $parts[0] ?: 'Tanpa Tingkat';
        })->sortKeys();

        // Prefix unik untuk blok ini supaya ID tidak tabrakan antar bulan/fee type
        $prefix = $gradePrefix ?? ('ft-'.uniqid());
    @endphp

    <div class="text-sm font-semibold mb-2">
        {{ $title ?? 'Rincian per Kelas' }}
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-xs">
            <thead class="bg-white text-gray-600">
                <tr>
                    <th class="px-2 py-1 text-left">Tingkat / Kelas</th>
                    <th class="px-2 py-1 text-right">Tagih</th>
                    <th class="px-2 py-1 text-right">Bayar</th>
                    <th class="px-2 py-1 text-right">Lunas %</th>
                    <th class="px-2 py-1 text-center">#Bayar</th>
                    <th class="px-2 py-1 text-center">#Belum</th>
                </tr>
            </thead>
            <tbody>
                @foreach($groupedByLevel as $level => $items)
                    @php
                        $levelBilled    = (float) $items->sum('total_billed');
                        $levelPaid      = (float) $items->sum('total_paid');
                        $levelDue       = $levelBilled - $levelPaid;
                        $levelPaidStd   = (int) $items->sum('students_paid');
                        $levelUnpaidStd = (int) $items->sum('students_unpaid');
                        $levelPercent   = $levelBilled > 0 ? ($levelPaid / $levelBilled) * 100 : 0;

                        $gradeId = $prefix.'-'.\Illuminate\Support\Str::slug($level);
                    @endphp

                    {{-- BARIS RINGKASAN PER TINGKAT --}}
                    <tr class="border-t bg-gray-100">
                        <td class="px-2 py-1">
                            <button type="button"
                                    onclick="toggleGradeDetails('{{ $gradeId }}')"
                                    class="flex items-center gap-1 w-full text-left font-semibold">
                                <svg id="{{ $gradeId }}-icon"
                                     class="w-4 h-4 transform transition-transform"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7"/>
                                </svg>
                                <span>Tingkat {{ $level }}</span>
                            </button>
                        </td>
                        <td class="px-2 py-1 text-right">Rp {{ number_format($levelBilled,0,',','.') }}</td>
                        <td class="px-2 py-1 text-right">Rp {{ number_format($levelPaid,0,',','.') }}</td>
                        <td class="px-2 py-1 text-right font-semibold">{{ number_format($levelPercent,1) }}%</td>
                        <td class="px-2 py-1 text-center">{{ $levelPaidStd }}</td>
                        <td class="px-2 py-1 text-center">{{ $levelUnpaidStd }}</td>
                    </tr>

                    {{-- BARIS DETAIL PER KELAS DI DALAM TINGKAT --}}
                    @foreach($items as $c)
                        @php
                            $cb       = $c['total_billed'] ?? 0;
                            $cp       = $c['total_paid'] ?? 0;
                            $cpercent = $cb > 0 ? ($cp / $cb) * 100 : 0;
                        @endphp
                        <tr class="border-t grade-{{ $gradeId }} hidden">
                            <td class="px-2 py-1 pl-8">{{ $c['class_name'] }}</td>
                            <td class="px-2 py-1 text-right">Rp {{ number_format($cb,0,',','.') }}</td>
                            <td class="px-2 py-1 text-right">Rp {{ number_format($cp,0,',','.') }}</td>
                            <td class="px-2 py-1 text-right">{{ number_format($cpercent,1) }}%</td>
                            <td class="px-2 py-1 text-center">{{ $c['students_paid'] ?? 0 }}</td>
                            <td class="px-2 py-1 text-center">{{ $c['students_unpaid'] ?? 0 }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="text-xs text-gray-500">Tidak ada data per kelas.</div>
@endif
