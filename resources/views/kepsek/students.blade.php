<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rekap Kehadiran Siswa (Kepsek)
        </h2>
    </x-slot>

    <style>
        .att-table { border-collapse: collapse; width: 100%; }
        .att-table th, .att-table td { border: 1px solid #d1d5db; text-align: center; vertical-align: middle; }
        .att-table th { background-color: #f9fafb; }
        .att-section-head { background-color: #f3f4f6; text-align: center; font-weight: 600; border: 2px solid #9ca3af; }
        .att-holiday { background-color: #fee2e2; }
        .att-holiday-head { background-color: #fecaca; color: #991b1b; }
        .att-sticky { position: sticky; z-index: 1; }
        .att-col-name { text-align: left !important; padding-left: 12px; }
        .att-col-name .font-medium { display: block; font-weight: 600; color: #111827; }
        .att-col-name .text-xs { display: block; color: #6b7280; }
        .att-toolbar .help { min-height: 18px; line-height: 18px; }
        .att-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 8px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px}
        .att-dot{display:inline-block;width:8px;height:8px;border-radius:9999px}
    </style>

    <div x-data="kepsekMatrix()" x-init="init()" class="space-y-4">
        <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200">
            <div class="px-4 sm:px-6 py-3">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                {{-- Kelas (md: 3 kolom) --}}
                <div class="md:col-span-3">
                    <label class="text-xs text-gray-600">Kelas</label>
                    <select x-model="filters.class_id" @change="reload()"
                            class="w-full min-w-0 rounded border-gray-300 shadow-sm text-sm">
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected($loop->first)>{{ $c->name }}</option>
                    @endforeach
                    </select>
                    <p class="text-[11px] text-gray-500 min-h-[18px] leading-4">
                    <span x-show="(filters.q||'').trim().length>=5">Pencarian nama mengabaikan filter kelas dan bulan.</span>
                    <span x-show="!((filters.q||'').trim().length>=5)">&nbsp;</span>
                    </p>
                </div>

                {{-- Bulan (md: 3 kolom) --}}
                <div class="md:col-span-3">
                    <label class="text-xs text-gray-600">Bulan</label>
                    <input type="month" x-model="filters.month" @change="reload()"
                        class="w-full min-w-0 rounded border-gray-300 shadow-sm text-sm">
                    <p class="text-[11px] text-gray-500 min-h-[18px] leading-4">
                    <span x-show="(filters.q||'').trim().length>=5"></span>
                    <span x-show="!((filters.q||'').trim().length>=5)">&nbsp;</span>
                    </p>
                </div>

                {{-- Cari Siswa (md: 6 kolom) --}}
                <div class="md:col-span-6">
                    <label class="text-xs text-gray-600">Cari Siswa</label>
                    <div class="relative">
                    <input type="text"
                            x-model="filters.q"
                            @input="onSearchInput"
                            placeholder="Ketik nama (min. 5 huruf)…"
                            class="w-full min-w-0 rounded border-gray-300 pl-9 shadow-sm text-sm">
                    <svg class="absolute left-2 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.9 14.32a8 8 0 111.414-1.414l3.39 3.39a1 1 0 01-1.414 1.414l-3.39-3.39zM14 8a6 6 0 11-12 0 6 6 0 0112 0z" clip-rule="evenodd"/>
                    </svg>
                    </div>
                    <p class="text-[11px] text-gray-500 min-h-[18px] leading-4">
                    <span x-show="(filters.q||'').trim().length>0 && (filters.q||'').trim().length<5">Menunggu 5 huruf untuk mulai pencarian…</span>
                    <span x-show="!((filters.q||'').trim().length>0 && (filters.q||'').trim().length<5)">&nbsp;</span>
                    </p>
                </div>
                </div>
            </div>
        </div>


        {{-- Legenda (tetap tampil di atas) --}}
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="px-2 py-1 rounded bg-green-50 text-green-700 border border-green-200">Hadir (H)</span>
            <span class="px-2 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200">Sakit (S)</span>
            <span class="px-2 py-1 rounded bg-yellow-50 text-yellow-700 border border-yellow-200">Izin (I)</span>
            <span class="px-2 py-1 rounded bg-red-50 text-red-700 border border-red-200">Alpha/TK (TK)</span>
            <span class="px-2 py-1 rounded bg-cyan-50 text-cyan-700 border border-cyan-200">Dispensasi (D)</span>
            <span class="px-2 py-1 rounded bg-purple-50 text-purple-700 border border-purple-200">Terlambat (T)</span>
            <span class="ml-auto text-gray-500 font-semibold" x-text="mode === 'matrix' ? monthLabel : ''"></span>
        </div>

        <div x-show="isLoading" class="text-center py-10 text-gray-500">Memuat data...</div>

        {{-- MODE: MATRIX tunggal --}}
        <div x-show="!isLoading && mode === 'matrix'">
            <div class="hidden sm:block overflow-x-auto z-0">
                <table class="att-table min-w-max">
                    <thead class="text-xs font-semibold text-gray-700">
                        <tr>
                            <th rowspan="2" class="att-sticky left-0 px-2 py-2 bg-gray-50 z-[2] w-10 text-center">No.</th>
                            <th rowspan="2" class="att-sticky px-3 py-2 bg-gray-50 z-[2]" style="left:40px;">Nama Siswa</th>
                            <th :colspan="days" class="att-section-head">Tanggal</th>
                            <th colspan="6" class="att-section-head">Total Bulan Ini</th>
                            <th colspan="6" class="att-section-head">Total Sampai Bulan Ini</th>
                        </tr>
                        <tr>
                            <template x-for="d in days" :key="d">
                                <th class="px-2 py-2 text-center" :class="isHolidayLabel(startDate, d) ? 'att-holiday-head' : 'bg-gray-50'" x-text="d"></th>
                            </template>
                            <th class="px-3 py-2 bg-gray-50">S</th>
                            <th class="px-3 py-2 bg-gray-50">I</th>
                            <th class="px-3 py-2 bg-gray-50">TK</th>
                            <th class="px-3 py-2 bg-gray-50">D</th>
                            <th class="px-3 py-2 bg-gray-50">Total</th>
                            <th class="px-3 py-2 bg-gray-50">T</th>

                            <th class="px-3 py-2 bg-gray-50">S</th>
                            <th class="px-3 py-2 bg-gray-50">I</th>
                            <th class="px-3 py-2 bg-gray-50">TK</th>
                            <th class="px-3 py-2 bg-gray-50">D</th>
                            <th class="px-3 py-2 bg-gray-50">Total</th>
                            <th class="px-3 py-2 bg-gray-50">T</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(row, idx) in rows" :key="row.student.id">
                            <tr>
                                <td class="att-sticky left-0 px-2 py-2 text-sm text-center bg-white z-[1] w-10" x-text="idx + 1"></td>
                                <td class="att-sticky att-col-name px-3 py-2 text-sm bg-white z-[1]" style="left: 40px; min-width: 220px;">
                                    <div class="font-medium text-gray-800" x-text="row.student.name"></div>
                                    <div class="text-xs text-gray-500" x-text="row.student.nis ? ('NIS: ' + row.student.nis) : ''"></div>
                                </td>

                                <template x-for="cell in row.cells" :key="cell.date">
                                    <td class="px-1 py-1 text-center" :class="isHolidayDate(cell.date) ? 'att-holiday' : ''">
                                        <div class="text-xs font-semibold" :class="statusColor(cell)">
                                            <span x-text="statusLabel(cell)"></span>
                                        </div>
                                    </td>
                                </template>

                                <td class="px-3 py-2 text-xs font-bold text-blue-700"   x-text="row.totals.S"></td>
                                <td class="px-3 py-2 text-xs font-bold text-yellow-700" x-text="row.totals.I"></td>
                                <td class="px-3 py-2 text-xs font-bold text-red-700"    x-text="row.totals.TK"></td>
                                <td class="px-3 py-2 text-xs font-bold text-cyan-700"   x-text="row.totals.D"></td>
                                <td class="px-3 py-2 text-xs font-bold"                  x-text="row.totals.TOTAL"></td>
                                <td class="px-3 py-2 text-xs font-bold text-purple-700"  x-text="row.totals.T"></td>

                                <td class="px-3 py-2 text-xs font-bold text-blue-700"   x-text="row.cumulative_totals.S ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold text-yellow-700" x-text="row.cumulative_totals.I ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold text-red-700"    x-text="row.cumulative_totals.TK ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold text-cyan-700"   x-text="row.cumulative_totals.D ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold"                  x-text="row.cumulative_totals.Total ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold text-purple-700"  x-text="row.cumulative_totals.T ?? 0"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- MOBILE (≤640px): per-kelas per-bulan -->
        <div x-show="!isLoading && mode === 'matrix'" class="sm:hidden space-y-6">
            <h3 class="text-sm font-semibold text-gray-700" x-text="monthLabel"></h3>

            <template x-for="(row, i) in rows" :key="'m1-'+row.student.id">
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-semibold text-gray-600"
                        x-text="i+1"></div>
                    <div class="flex-1">
                    <div class="font-semibold text-gray-900" x-text="row.student.name"></div>
                    <div class="text-xs text-gray-500" x-text="row.student.nis ? ('NIS: '+row.student.nis) : ''"></div>

                    <!-- Rekap bulan ini -->
                    <div class="mt-3">
                        <div class="text-[11px] text-gray-500 mb-1">Bulan ini</div>
                        <div class="flex flex-wrap gap-2 text-xs">
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-blue-500"></span> S: <b x-text="row.totals.S"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-yellow-500"></span> I: <b x-text="row.totals.I"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-red-500"></span> TK: <b x-text="row.totals.TK"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-cyan-500"></span> D: <b x-text="row.totals.D"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> Total: <b x-text="row.totals.TOTAL"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-purple-500"></span> T: <b x-text="row.totals.T"></b> </span>
                        </div>
                    </div>

                    <!-- Rekap s/d bulan ini -->
                    <div class="mt-3">
                        <div class="text-[11px] text-gray-500 mb-1">Sampai bulan ini</div>
                        <div class="flex flex-wrap gap-2 text-xs">
                        <template x-init="row.cumulative_totals = row.cumulative_totals ?? {S:0,I:0,TK:0,D:0,Total:0,T:0}"></template>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-blue-500"></span> S: <b x-text="row.cumulative_totals.S"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-yellow-500"></span> I: <b x-text="row.cumulative_totals.I"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-red-500"></span> TK: <b x-text="row.cumulative_totals.TK"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-cyan-500"></span> D: <b x-text="row.cumulative_totals.D"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> Total: <b x-text="row.cumulative_totals.Total"></b> </span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"> <span class="h-2 w-2 rounded-full bg-purple-500"></span> T: <b x-text="row.cumulative_totals.T"></b> </span>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </template>
        </div>
        <div x-show="!isLoading && mode === 'multi-matrix'" class="hidden sm:block ...">
            <template x-for="(blk, i) in blocks" :key="i">
                <div>
                <h3 class="text-base font-semibold text-gray-800 mb-2" x-text="blk.monthLabel"></h3>
                <div class="hidden sm:block overflow-x-auto z-0">
                    <table class="att-table min-w-max">
                    <thead class="text-xs font-semibold text-gray-700">
                        <tr>
                        <th rowspan="2" class="att-sticky left-0 px-2 py-2 bg-gray-50 z-[2] w-10 text-center">No.</th>
                        <th rowspan="2" class="att-sticky px-3 py-2 bg-gray-50 z-[2]" style="left:40px;">Nama Siswa</th>
                        <th :colspan="blk.days" class="att-section-head">Tanggal</th>
                        <th colspan="6" class="att-section-head">Total Bulan Ini</th>
                        <th colspan="6" class="att-section-head">Total Sampai Bulan Ini</th>
                        </tr>
                        <tr>
                        <template x-for="d in blk.days" :key="d">
                            <th class="px-2 py-2 text-center"
                                :class="isHolidayLabel(blk.startDate, d, blk.holidays) ? 'att-holiday-head' : 'bg-gray-50'"
                                x-text="d"></th>
                        </template>

                        <!-- Bulan ini -->
                        <th class="px-3 py-2 bg-gray-50">S</th>
                        <th class="px-3 py-2 bg-gray-50">I</th>
                        <th class="px-3 py-2 bg-gray-50">TK</th>
                        <th class="px-3 py-2 bg-gray-50">D</th>
                        <th class="px-3 py-2 bg-gray-50">Total</th>
                        <th class="px-3 py-2 bg-gray-50">T</th>

                        <!-- Kumulatif -->
                        <th class="px-3 py-2 bg-gray-50">S</th>
                        <th class="px-3 py-2 bg-gray-50">I</th>
                        <th class="px-3 py-2 bg-gray-50">TK</th>
                        <th class="px-3 py-2 bg-gray-50">D</th>
                        <th class="px-3 py-2 bg-gray-50">Total</th>
                        <th class="px-3 py-2 bg-gray-50">T</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(row, idx) in blk.rows" :key="row.student.id">
                        <tr>
                            <td class="att-sticky left-0 px-2 py-2 text-sm text-center bg-white z-[1] w-10" x-text="idx + 1"></td>
                            <td class="att-sticky att-col-name px-3 py-2 text-sm bg-white z-[1]" style="left: 40px; min-width: 220px;">
                            <div class="font-medium text-gray-800" x-text="row.student.name"></div>
                            <div class="text-xs text-gray-500" x-text="(row.student.nis ? ('NIS: ' + row.student.nis + ' · ') : '') + (row.student.class || '-')"></div>
                            </td>

                            <template x-for="cell in row.cells" :key="cell.date">
                            <td class="px-1 py-1 text-center" :class="(blk.holidays || []).includes(cell.date) ? 'att-holiday' : ''">
                                <div class="text-xs font-semibold" :class="statusColor(cell)">
                                <span x-text="statusLabel(cell)"></span>
                                </div>
                            </td>
                            </template>

                            <!-- Bulan ini -->
                            <td class="px-3 py-2 text-xs font-bold text-blue-700"   x-text="row.totals.S"></td>
                            <td class="px-3 py-2 text-xs font-bold text-yellow-700" x-text="row.totals.I"></td>
                            <td class="px-3 py-2 text-xs font-bold text-red-700"    x-text="row.totals.TK"></td>
                            <td class="px-3 py-2 text-xs font-bold text-cyan-700"   x-text="row.totals.D"></td>
                            <td class="px-3 py-2 text-xs font-bold"                  x-text="row.totals.TOTAL"></td>
                            <td class="px-3 py-2 text-xs font-bold text-purple-700"  x-text="row.totals.T"></td>

                            <!-- Kumulatif -->
                            <td class="px-3 py-2 text-xs font-bold text-blue-700"   x-text="row.cumulative_totals.S ?? 0"></td>
                            <td class="px-3 py-2 text-xs font-bold text-yellow-700" x-text="row.cumulative_totals.I ?? 0"></td>
                            <td class="px-3 py-2 text-xs font-bold text-red-700"    x-text="row.cumulative_totals.TK ?? 0"></td>
                            <td class="px-3 py-2 text-xs font-bold text-cyan-700"   x-text="row.cumulative_totals.D ?? 0"></td>
                            <td class="px-3 py-2 text-xs font-bold"                  x-text="row.cumulative_totals.Total ?? 0"></td>
                            <td class="px-3 py-2 text-xs font-bold text-purple-700"  x-text="row.cumulative_totals.T ?? 0"></td>
                        </tr>
                        </template>
                    </tbody>
                    </table>
                </div>
                </div>
            </template>
        </div>
        <!-- MOBILE (≤640px): hasil pencarian nama (per-bulan berurutan) -->
        <div x-show="!isLoading && mode === 'multi-matrix'" class="sm:hidden space-y-6">
            <template x-for="(blk, bi) in blocks" :key="'mblk-'+bi">
                <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2" x-text="blk.monthLabel"></h3>

                <template x-for="(row, i) in rowsOf(blk)" :key="'m2row-'+(row.student?.id ?? i)">
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm mb-3">
                    <div class="font-semibold text-gray-900" x-text="row.student?.name ?? row.name ?? '-'"></div>
                    <div class="text-xs text-gray-500"
                        x-text="(row.student?.nis ? 'NIS: '+row.student.nis : (row.nis ? 'NIS: '+row.nis : '')) + (row.student?.class ? ' · '+row.student.class : (row.class ? ' · '+row.class : ''))"></div>

                    <!-- Bulan ini -->
                    <div class="mt-3">
                        <div class="text-[11px] text-gray-500 mb-1">Bulan ini</div>
                        <div class="flex flex-wrap gap-2 text-xs">
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-blue-500"></span> S: <b x-text="row.totals?.S ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-yellow-500"></span> I: <b x-text="row.totals?.I ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-red-500"></span> TK: <b x-text="row.totals?.TK ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-cyan-500"></span> D: <b x-text="row.totals?.D ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5">Total: <b x-text="row.totals?.TOTAL ?? row.totals?.Total ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-purple-500"></span> T: <b x-text="row.totals?.T ?? 0"></b></span>
                        </div>
                    </div>

                    <!-- Kumulatif s/d bulan ini -->
                    <div class="mt-3">
                        <div class="text-[11px] text-gray-500 mb-1">Sampai bulan ini</div>
                        <div class="flex flex-wrap gap-2 text-xs">
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-blue-500"></span> S: <b x-text="row.cumulative_totals?.S ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-yellow-500"></span> I: <b x-text="row.cumulative_totals?.I ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-red-500"></span> TK: <b x-text="row.cumulative_totals?.TK ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-cyan-500"></span> D: <b x-text="row.cumulative_totals?.D ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5">Total: <b x-text="row.cumulative_totals?.Total ?? 0"></b></span>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-purple-500"></span> T: <b x-text="row.cumulative_totals?.T ?? 0"></b></span>
                        </div>
                    </div>
                    </div>
                </template>
                </div>
            </template>
        </div>

    </div>


@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('kepsekMatrix', () => ({
    filters: {
      class_id: @json($defaultClassId),
      month: @json($defaultMonth),
      q: @json(request('q'))
    },

    mode: 'matrix',

    // SINGLE (matrix bulanan)
    days: 0,
    rows: [],
    monthLabel: '',
    startDate: '',
    today: '',
    holidays: new Set(),

    // MULTI (pencarian nama → beberapa bulan)
    blocks: [],

    isLoading: true,

    init() { this.reload(); },

    // Normalisasi rows untuk mobile/desktop multi-matrix
    rowsOf(blk) {
      // beberapa backend bisa mengirim rows | data | items | students
      const arr = blk?.rows ?? blk?.data ?? blk?.items ?? blk?.students ?? [];
      return (arr || []).map(r => ({
        ...r,
        cumulative_totals: r.cumulative_totals ?? { S:0, I:0, TK:0, D:0, Total:0, T:0 }
      }));
    },

    onSearchInput(e) {
      const val = (e.target.value || '').trim();

      // kosong → kembali ke mode matrix
      if (val.length === 0) {
        this.filters.q = '';
        this.reload();
        return;
      }

      // hanya trigger jika minimal 5 huruf
      if (val.length >= 5) {
        this.filters.q = val;
        this.reload();
      }
      // 1..4 huruf: diam (tunggu 5 huruf)
    },

    async reload() {
      this.isLoading = true;

      const q = (this.filters.q || '').trim();
      const params = new URLSearchParams({
        class_id: this.filters.class_id || '',
        month: this.filters.month || ''
      });
      if (q.length >= 5) params.set('q', q);

      // update URL (state ringan)
      history.replaceState(null, '', `?${params.toString()}`);

      try {
        const res = await fetch(`{{ route('kepsek.students.data') }}?${params.toString()}`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const js = await res.json();

        this.mode = js.mode || (q.length >= 5 ? 'multi-matrix' : 'matrix');

        if (this.mode === 'multi-matrix') {
          const raw = js.blocks ?? js.data ?? [];
          // simpan properti asli + beri alias yang kita butuhkan
          this.blocks = raw.map(b => ({
            ...b,
            days: b.days ?? b.num_days ?? 0,
            startDate: b.startDate ?? b.start_date ?? '',
            holidays: b.holidays ?? [],
            monthLabel: b.monthLabel ?? b.label ?? ''
          }));
        } else {
          this.days = js.days || 0;
          this.rows = (js.rows ?? []).map(r => ({
            ...r,
            cumulative_totals: r.cumulative_totals ?? { S:0, I:0, TK:0, D:0, T:0, Total:0 }
          }));
          this.monthLabel = js.monthLabel || '';
          this.startDate  = js.startDate  || '';
          this.today      = js.today      || '';
          this.holidays   = new Set(js.holidays || []);
        }
      } catch (e) {
        console.error('Gagal memuat:', e);
        this.blocks = [];
        this.rows = [];
      } finally {
        this.isLoading = false;
      }
    },

    // Util & formatter
    isHolidayLabel(startDate, d, holidays = null) {
      if (!startDate) return false;
      const base = new Date(startDate + 'T00:00:00');
      const dt = new Date(base.getFullYear(), base.getMonth(), d);
      const s = this.toDateStr(dt);
      const set = holidays ? new Set(holidays) : this.holidays;
      return set.has(s);
    },

    isHolidayDate(dateStr) { return this.holidays.has(dateStr); },

    toDateStr(dt) {
      return `${dt.getFullYear()}-${String(dt.getMonth()+1).padStart(2,'0')}-${String(dt.getDate()).padStart(2,'0')}`;
    },

    statusColor(cell) {
      if (cell.status === 'sakit') return 'text-blue-600';
      if (cell.status === 'izin') return 'text-yellow-700';
      if (cell.status === 'tk') return 'text-red-600';
      if (cell.status === 'dispensasi') return 'text-cyan-700';
      if (cell.status === 'terlambat') return 'text-purple-700';
      if (cell.present) return 'text-green-600';
      return 'text-gray-400';
    },

    statusLabel(cell) {
      if (cell.holiday) return '';
      if (cell.status === 'tk') return 'TK';
      if (cell.status === 'izin') return 'I';
      if (cell.status === 'sakit') return 'S';
      if (cell.status === 'dispensasi') return 'D';
      if (cell.status === 'terlambat') return 'T';
      if (cell.present || cell.status === 'hadir' || cell.status === 'H') return 'H';
      return '–';
    }
  }));
});
</script>
@endpush
</x-app-layout>
