<div class="overflow-x-auto">
    {{-- DESKTOP TABLE --}}
    <table class="min-w-full text-sm hidden sm:table">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-3 py-2 text-left">Jenis Biaya</th>
                <th class="px-3 py-2 text-right">Ditagih</th>
                <th class="px-3 py-2 text-right">Terbayar</th>
                <th class="px-3 py-2 text-right">Lunas %</th>
                <th class="px-3 py-2 text-right">Sisa</th>
                <th class="px-3 py-2 text-center">Siswa Bayar</th>
                <th class="px-3 py-2 text-center">Siswa Belum</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nonSpp['by_fee_type'] as $idx => $f)
                @php
                    $billed   = $f['total_billed'] ?? 0;
                    $paid     = $f['total_paid'] ?? 0;
                    $due      = $f['total_due'] ?? 0;
                    $percent  = $billed > 0 ? ($paid / $billed) * 100 : 0;
                    $detailId = 'nonspptype-detail-' . $idx;
                @endphp

                <tr class="border-b align-top">
                    <td class="px-3 py-3 font-medium">
                        <button type="button"
                                onclick="toggleDetail('{{ $detailId }}')"
                                class="flex items-center gap-2 w-full text-left hover:text-blue-600">
                            <svg id="{{ $detailId }}-icon"
                                 class="w-4 h-4 transform transition-transform"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                            <span class="font-semibold">{{ $f['fee_type_name'] }}</span>
                        </button>

                        <div class="mt-2 w-40 h-2 bg-gray-200 rounded">
                            <div class="h-full bg-green-500 rounded" style="width: {{ min(100,$percent) }}%"></div>
                        </div>
                    </td>

                    <td class="px-3 py-3 text-right">Rp {{ number_format($billed,0,',','.') }}</td>
                    <td class="px-3 py-3 text-right">Rp {{ number_format($paid,0,',','.') }}</td>
                    <td class="px-3 py-3 text-right font-semibold">{{ number_format($percent,1) }}%</td>
                    <td class="px-3 py-3 text-right">Rp {{ number_format($due,0,',','.') }}</td>
                    <td class="px-3 py-3 text-center">{{ $f['students_paid'] }}</td>
                    <td class="px-3 py-3 text-center">{{ $f['students_unpaid'] }}</td>
                </tr>

                {{-- DETAIL ROW (full width, muncul dibawah baris jenis biaya) --}}
                <tr id="{{ $detailId }}" class="hidden bg-white">
                    <td colspan="7" class="p-4">
                        @include('reports.fee-types._partials._per_class_detail', [
                            'data'        => $f,
                            'classes'     => $classes,
                            'title'       => 'Rincian per Kelas',
                            'gradePrefix' => 'ft-'.$idx,
                        ])
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- MOBILE VIEW (cards) --}}
    <div class="space-y-3 sm:hidden">
        @foreach($nonSpp['by_fee_type'] as $idx => $f)
            @php
                $billed   = $f['total_billed'] ?? 0;
                $paid     = $f['total_paid'] ?? 0;
                $due      = $f['total_due'] ?? 0;
                $percent  = $billed > 0 ? ($paid / $billed) * 100 : 0;
                $detailId = 'nonspptype-detail-mobile-' . $idx;
            @endphp

            <div class="bg-white border rounded-lg shadow-sm">
                <button type="button"
                        onclick="toggleDetail('{{ $detailId }}')"
                        class="w-full flex justify-between items-center px-4 py-3">
                    <div class="min-w-0">
                        <div class="font-semibold text-gray-800 truncate">{{ $f['fee_type_name'] }}</div>
                        <div class="text-xs text-gray-500">Lunas {{ number_format($percent,1) }}%</div>
                    </div>
                    <svg id="{{ $detailId }}-icon"
                         class="w-4 h-4 transform transition-transform"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div class="px-4 pb-3">
                    <div class="mt-2 h-2 bg-gray-200 rounded">
                        <div class="h-full bg-green-500 rounded" style="width: {{ min(100,$percent) }}%"></div>
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-xs text-gray-700">
                        <div>Ditagih:
                            <div class="font-medium text-gray-900">
                                Rp {{ number_format($billed,0,',','.') }}
                            </div>
                        </div>
                        <div>Terbayar:
                            <div class="font-medium text-gray-900">
                                Rp {{ number_format($paid,0,',','.') }}
                            </div>
                        </div>
                        <div>Sisa:
                            <div class="font-medium text-red-500">
                                Rp {{ number_format($due,0,',','.') }}
                            </div>
                        </div>
                        <div>Siswa:
                            <div class="font-medium">
                                {{ $f['students_paid'] }} / {{ $f['students_unpaid'] + $f['students_paid'] }}
                            </div>
                        </div>
                    </div>
                </div>

                <div id="{{ $detailId }}" class="hidden border-t px-4 py-3 bg-gray-50">
                    @include('reports.fee-types._partials._per_class_detail', [
                        'data'        => $f,
                        'classes'     => $classes,
                        'title'       => 'Rincian per Kelas',
                        'gradePrefix' => 'ft-mobile-'.$idx,
                    ])
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Toggle script (safely push sekali) --}}
@once
    @push('scripts')
    <script>
        function toggleDetail(id) {
            const el = document.getElementById(id);
            if (!el) return;

            const icon = document.getElementById(id + '-icon');
            const isHidden = el.classList.contains('hidden');

            if (isHidden) {
                el.classList.remove('hidden');
                icon?.classList.add('rotate-180');
            } else {
                el.classList.add('hidden');
                icon?.classList.remove('rotate-180');
            }

            // scroll into view on mobile for better UX
            if (!isHidden) return;
            if (window.innerWidth < 640) {
                setTimeout(() => el.scrollIntoView({behavior:'smooth', block:'center'}), 150);
            }
        }

        // Dipakai di SPP & Non-SPP untuk toggle per tingkat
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
