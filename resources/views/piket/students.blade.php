<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Kehadiran Siswa
        </h2>
    </x-slot>

    <style>
        .att-table { border-collapse: collapse; width: 100%; }
        .att-table th, .att-table td { border: 1px solid #d1d5db; text-align: center; vertical-align: middle; }
        .att-table th { background-color: #f9fafb; }
        .att-divider-left { border-left: 2px solid #9ca3af !important; }
        .att-section-head { background-color: #f3f4f6; text-align: center; font-weight: 600; border: 2px solid #9ca3af; }
        .att-holiday { background-color: #fee2e2; }
        .att-holiday-head { background-color: #fecaca; color: #991b1b; }
        .att-sticky { position: sticky; z-index: 1; }
        .att-col-name { text-align: left !important; padding-left: 12px; }
        .att-col-name .font-medium { display: block; font-weight: 600; color: #111827; }
        .att-col-name .text-xs { display: block; color: #6b7280; }
    </style>

    <div x-data="piketMatrix()" x-init="init()" class="space-y-4">
        <!-- Toolbar -->
        <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200">
            <div class="px-4 sm:px-6 py-3">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <!-- Kelas -->
                    <div class="md:col-span-3">
                        <label class="text-xs text-gray-600">Kelas</label>
                        <select x-model="filters.class_id" @change="reload()"
                                class="w-full min-w-0 rounded border-gray-300 shadow-sm text-sm">
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" @selected($loop->first)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-gray-500 min-h-[18px]">&nbsp;</p>
                    </div>

                    <!-- Bulan -->
                    <div class="md:col-span-3">
                        <label class="text-xs text-gray-600">Bulan</label>
                        <input type="month" x-model="filters.month" @change="reload()"
                               class="w-full min-w-0 rounded border-gray-300 shadow-sm text-sm">
                        <p class="text-[11px] text-gray-500 min-h-[18px]">&nbsp;</p>
                    </div>

                    <!-- Cari Siswa -->
                    <div class="md:col-span-3">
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

                    <!-- Download -->
 <div class="md:col-span-3">
  <label class="text-xs text-transparent select-none">Download</label>

  <div class="flex flex-col sm:flex-row gap-2">
    {{-- PDF per Kelas & Bulan (selalu tampil) --}}
<a x-show="!isSearchMode" x-cloak
   :href="downloadUrl" target="_blank"
   @click.prevent="if(!downloadDisabled) window.open(downloadUrl,'_blank')"
   class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-md border bg-white hover:bg-gray-50 text-sm transition"
   :class="downloadDisabled ? 'opacity-50 cursor-not-allowed' : ''"
   title="Download PDF (A4 Landscape)">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/>
      </svg>
      <span>PDF</span>
    </a>

    {{-- Rekap 6 Bulan (selalu tampil) --}}
<a x-show="!isSearchMode" x-cloak
   :href="download6mUrl" target="_blank"
   @click.prevent="if(!downloadDisabled) window.open(download6mUrl,'_blank')"
   class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-md border bg-white hover:bg-gray-50 text-sm transition"
   :class="downloadDisabled ? 'opacity-50 cursor-not-allowed' : ''"
   title="Rekap 6 Bulan (S, I, TK, D, Total)">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 8v8m-4-4h8M4 6h16M4 10h8m-8 4h16m-16 4h8"/>
      </svg>
      <span>Rekap 6 Bulan (PDF)</span>
    </a>

    {{-- Unduh hasil pencarian (hanya saat q ≥ 5 huruf) --}}
    <a x-show="(filters.q||'').trim().length>=5" x-cloak
       :href="searchPdfUrl" target="_blank" rel="noopener"
       @click.prevent="if((filters.q||'').trim().length>=5) window.open(searchPdfUrl,'_blank')"
       class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-md border bg-white hover:bg-gray-50 text-sm transition"
       title="Unduh hasil pencarian (semua bulan)">
      <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/>
      </svg>
      <span>Unduh Hasil Pencarian</span>
    </a>
  </div>

  <p class="text-[11px] text-gray-500 min-h-[18px]">&nbsp;</p>
</div>
                </div>
            </div>
        </div>

        <!-- Legenda -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="px-2 py-1 rounded bg-green-50 text-green-700 border border-green-200">Hadir (H)</span>
            <span class="px-2 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200">Sakit (S)</span>
            <span class="px-2 py-1 rounded bg-yellow-50 text-yellow-700 border border-yellow-200">Izin (I)</span>
            <span class="px-2 py-1 rounded bg-red-50 text-red-700 border border-red-200">Alpha/TK (TK)</span>
            <span class="px-2 py-1 rounded bg-cyan-50 text-cyan-700 border border-cyan-200">Dispensasi (D)</span>
            <span class="px-2 py-1 rounded bg-purple-50 text-purple-700 border border-purple-200">Terlambat (T)</span>
            <span class="ml-auto text-gray-500 font-semibold" x-text="monthLabel"></span>
        </div>

        <div x-show="isLoading" class="text-center py-10 text-gray-500">Memuat data...</div>

        <div x-show="!isLoading && mode === 'matrix'">
            <!-- Desktop table -->
            <div class="hidden sm:block overflow-x-auto z-0">
                <table class="att-table min-w-max">
                    <thead class="text-xs font-semibold text-gray-700">
                        <tr>
                            <th rowspan="2" class="att-sticky left-0 px-2 py-2 bg-gray-50 z-[2] w-10 text-center">No.</th>
                            <th rowspan="2" class="att-sticky px-3 py-2 bg-gray-50 z-[2]" style="left:40px;">Nama Siswa</th>
                            <th :colspan="days" class="att-section-head">Tanggal</th>
                            <th colspan="6" class="att-section-head att-divider-left">Total Bulan Ini</th>
                            <th colspan="6" class="att-section-head att-divider-left">Total Sampai Bulan Ini</th>
                        </tr>
                        <tr>
                            <template x-for="d in days" :key="d">
                            <th class="px-2 py-2 text-center"
                                :class="isHolidayHeader(d) ? 'att-holiday-head' : 'bg-gray-50'"
                                x-text="d"></th>
                            </template>
                            <!-- bulan ini -->
                            <th class="px-3 py-2 bg-gray-50 att-divider-left">S</th>
                            <th class="px-3 py-2 bg-gray-50">I</th>
                            <th class="px-3 py-2 bg-gray-50">TK</th>
                            <th class="px-3 py-2 bg-gray-50">D</th>
                            <th class="px-3 py-2 bg-gray-50">Total</th>
                            <th class="px-3 py-2 bg-gray-50">T</th>
                            <!-- kumulatif -->
                            <th class="px-3 py-2 bg-gray-50 att-divider-left">S</th>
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

                                <!-- bulan ini -->
                                <td class="px-3 py-2 text-xs font-bold text-blue-700 att-divider-left"   x-text="row.totals.S"></td>
                                <td class="px-3 py-2 text-xs font-bold text-yellow-700" x-text="row.totals.I"></td>
                                <td class="px-3 py-2 text-xs font-bold text-red-700"    x-text="row.totals.TK"></td>
                                <td class="px-3 py-2 text-xs font-bold text-cyan-700"   x-text="row.totals.D"></td>
                                <td class="px-3 py-2 text-xs font-bold"                  x-text="row.totals.TOTAL"></td>
                                <td class="px-3 py-2 text-xs font-bold text-purple-700"  x-text="row.totals.T"></td>

                                <!-- kumulatif -->
                                <td class="px-3 py-2 text-xs font-bold text-blue-700 att-divider-left"   x-text="row.cumulative_totals.S ?? 0"></td>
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

            <!-- Mobile cards -->
            <div class="sm:hidden grid grid-cols-1 gap-4">
                <template x-for="(row, idx) in rows" :key="row.student.id">
                    <div class="bg-white rounded-lg border p-4">
                        <div class="font-bold" x-text="(idx + 1) + '. ' + row.student.name"></div>
                        <div class="text-sm text-gray-600" x-text="'NIS: ' + (row.student.nis || '-')"></div>

                        <div class="mt-2 text-sm grid grid-cols-3 gap-2 border-t pt-2">
                            <div class="text-center"><span class="block text-blue-700 font-bold"   x-text="row.totals.S"></span><span class="text-[11px]">Sakit</span></div>
                            <div class="text-center"><span class="block text-yellow-700 font-bold" x-text="row.totals.I"></span><span class="text-[11px]">Izin</span></div>
                            <div class="text-center"><span class="block text-red-700 font-bold"    x-text="row.totals.TK"></span><span class="text-[11px]">TK</span></div>
                            <div class="text-center"><span class="block text-cyan-700 font-bold"   x-text="row.totals.D"></span><span class="text-[11px]">Disp.</span></div>
                            <div class="text-center"><span class="block text-purple-700 font-bold" x-text="row.totals.T"></span><span class="text-[11px]">Telat</span></div>
                            <div class="text-center"><span class="block font-bold"                  x-text="row.totals.TOTAL"></span><span class="text-[11px]">Total</span></div>
                        </div>

                        <div class="mt-3 border-t pt-2">
                            <div class="text-xs font-semibold mb-1 text-gray-600">Total Absensi (TA Ini)</div>
                            <div class="text-sm grid grid-cols-3 gap-2">
                                <div class="text-center"><span class="block text-blue-700 font-bold"   x-text="row.cumulative_totals.S ?? 0"></span><span class="text-[11px]">Sakit</span></div>
                                <div class="text-center"><span class="block text-yellow-700 font-bold" x-text="row.cumulative_totals.I ?? 0"></span><span class="text-[11px]">Izin</span></div>
                                <div class="text-center"><span class="block text-red-700 font-bold"    x-text="row.cumulative_totals.TK ?? 0"></span><span class="text-[11px]">TK</span></div>
                                <div class="text-center"><span class="block text-cyan-700 font-bold"   x-text="row.cumulative_totals.D ?? 0"></span><span class="text-[11px]">Disp.</span></div>
                                <div class="text-center"><span class="block text-purple-700 font-bold" x-text="row.cumulative_totals.T ?? 0"></span><span class="text-[11px]">Telat</span></div>
                                <div class="text-center"><span class="block font-bold"                  x-text="row.cumulative_totals.Total ?? 0"></span><span class="text-[11px]">Total</span></div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        {{-- DESKTOP: multi-bulan --}}
        <div x-show="!isLoading && mode === 'multi-matrix'" class="hidden sm:block space-y-8">
        <template x-for="(blk, i) in blocks" :key="'blk-'+i">
            <div>
            <h3 class="text-base font-semibold text-gray-800 mb-2" x-text="blk.monthLabel"></h3>
            <div class="overflow-x-auto">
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
                        <th class="px-2 py-2 text-center" :class="isHolidayLabel(blk.startDate, d, blk.holidays) ? 'att-holiday-head' : 'bg-gray-50'" x-text="d"></th>
                    </template>
                    <th class="px-3 py-2 bg-gray-50">S</th><th class="px-3 py-2 bg-gray-50">I</th><th class="px-3 py-2 bg-gray-50">TK</th>
                    <th class="px-3 py-2 bg-gray-50">D</th><th class="px-3 py-2 bg-gray-50">Total</th><th class="px-3 py-2 bg-gray-50">T</th>
                    <th class="px-3 py-2 bg-gray-50">S</th><th class="px-3 py-2 bg-gray-50">I</th><th class="px-3 py-2 bg-gray-50">TK</th>
                    <th class="px-3 py-2 bg-gray-50">D</th><th class="px-3 py-2 bg-gray-50">Total</th><th class="px-3 py-2 bg-gray-50">T</th>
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
                            <div class="text-xs font-semibold" :class="statusColor(cell)"><span x-text="statusLabel(cell)"></span></div>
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
        </template>
        </div>

        {{-- MOBILE: multi-bulan (kartu ringkas) --}}
        <div x-show="!isLoading && mode === 'multi-matrix'" class="sm:hidden space-y-6">
        <template x-for="(blk, i) in blocks" :key="'mblk-'+i">
            <div>
            <h3 class="text-sm font-semibold text-gray-700 mb-2" x-text="blk.monthLabel"></h3>
            <template x-for="(row, j) in blk.rows" :key="'mrow-'+j">
                <div class="bg-white rounded-lg border p-4 mb-3">
                <div class="font-semibold text-gray-900" x-text="row.student?.name || '-'"></div>
                <div class="text-xs text-gray-500" x-text="(row.student?.nis ? 'NIS: '+row.student.nis : '') + (row.student?.class ? ' · '+row.student.class : '')"></div>

                <div class="mt-3">
                    <div class="text-[11px] text-gray-500 mb-1">Bulan ini</div>
                    <div class="flex flex-wrap gap-2 text-xs">
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-blue-500"></span>S: <b x-text="row.totals.S"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-yellow-500"></span>I: <b x-text="row.totals.I"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-red-500"></span>TK: <b x-text="row.totals.TK"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-cyan-500"></span>D: <b x-text="row.totals.D"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5">Total: <b x-text="row.totals.TOTAL"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-purple-500"></span>T: <b x-text="row.totals.T"></b></span>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="text-[11px] text-gray-500 mb-1">Sampai bulan ini</div>
                    <div class="flex flex-wrap gap-2 text-xs">
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-blue-500"></span>S: <b x-text="row.cumulative_totals.S ?? 0"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-yellow-500"></span>I: <b x-text="row.cumulative_totals.I ?? 0"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-red-500"></span>TK: <b x-text="row.cumulative_totals.TK ?? 0"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-cyan-500"></span>D: <b x-text="row.cumulative_totals.D ?? 0"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5">Total: <b x-text="row.cumulative_totals.Total ?? 0"></b></span>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5"><span class="h-2 w-2 rounded-full bg-purple-500"></span>T: <b x-text="row.cumulative_totals.T ?? 0"></b></span>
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
  Alpine.data('piketMatrix', () => ({

    // FILTER
    filters: {
      class_id: @json($defaultClassId),
      month: @json($defaultMonth),
      q: @json(request('q'))
    },

    // MODE
    mode: 'matrix',        // 'matrix' | 'multi-matrix'

    // STATE: single-bulan
    days: 0, rows: [], monthLabel: '', startDate: '', today: '',
    holidays: new Set(), sundays: new Set(),

    // STATE: multi-bulan
    blocks: [],

    // LAINNYA
    isLoading: true,
    _backupRows: [],

    get downloadUrl()   { return `{{ route('piket.students.downloadPdf') }}?class_id=${this.filters.class_id}&month=${this.filters.month}`; },
    get download6mUrl() { return `{{ route('piket.students.download6mPdf') }}?class_id=${this.filters.class_id}&month=${this.filters.month}`; },
    get downloadDisabled(){ return !this.filters.class_id || !this.filters.month; },
    get isSearchMode(){ return (this.filters.q || '').trim().length >= 5;},
    init(){ this.reload(); },

    onSearchInput(e){
      const val = (e.target.value || '').trim();
      if (val.length === 0) { this.filters.q = ''; this.reload(); return; }
      if (val.length >= 5)  { this.filters.q = val; this.reload(); }
    },

    async reload(){
      this.isLoading = true;

      const q = (this.filters.q || '').trim();
      const params = new URLSearchParams({
        class_id: this.filters.class_id || '',
        month: this.filters.month || ''
      });
      if (q.length >= 5) { params.set('q', q); params.set('name', q); } // kompatibel

      history.replaceState(null, '', `?${params.toString()}`);

      try{
        const res = await fetch(`{{ route('piket.students.data') }}?${params.toString()}`, {
          headers: {'X-Requested-With':'XMLHttpRequest'}
        });
        const js = await res.json();

        // DETEKSI MODE dari response (kalau server sudah support blocks)
        this.mode = js.mode ?? ((q.length >= 5 && (js.blocks ?? js.data ?? []).length > 0) ? 'multi-matrix' : 'matrix');

        if (this.mode === 'multi-matrix') {
          // ekspektasi struktur seperti di Kepsek: { blocks: [ {days,startDate,holidays,monthLabel,rows:[...]} ] }
          const raw = js.blocks ?? js.data ?? [];
          this.blocks = raw.map(b => ({
            days: b.days ?? b.num_days ?? 0,
            startDate: b.startDate ?? b.start_date ?? '',
            holidays: b.holidays ?? [],
            monthLabel: b.monthLabel ?? b.label ?? '',
            rows: (b.rows ?? b.data ?? []).map(r => ({
              ...r,
              cumulative_totals: r.cumulative_totals ?? { S:0,I:0,TK:0,D:0,Total:0,T:0 }
            }))
          }));

          // Jika server belum support blocks dan mengembalikan kosong,
          // fallback: pakai data 1-bulan sebagai 1 block supaya user tetap melihat hasil.
          if (!this.blocks.length && (js.rows ?? []).length){
            this.blocks = [{
              days: js.days || 0,
              startDate: js.startDate || '',
              holidays: js.holidays || [],
              monthLabel: js.monthLabel || '',
              rows: (js.rows ?? []).map(r => ({
                ...r,
                cumulative_totals: r.cumulative_totals ?? { S:0,I:0,TK:0,D:0,Total:0,T:0 }
              }))
            }];
          }
        } else {
          // MODE: matrix (1 bulan)
          this.days = js.days || 0;
          this.rows = (js.rows ?? []).map(r => ({
            ...r,
            cumulative_totals: r.cumulative_totals ?? { S:0,I:0,TK:0,D:0,T:0,Total:0 }
          }));
          this.monthLabel = js.monthLabel || '';
          this.startDate  = js.startDate  || '';
          this.today      = js.today      || '';
          this.holidays   = new Set(js.holidays || []);
          this.computeWeekends();
          if (q.length < 5) this._backupRows = this.rows.slice();
        }
      }catch(e){
        console.error('Gagal memuat data:', e);
        // fallback minimal agar halaman tidak kosong
        if (this.mode === 'multi-matrix' && this._backupRows.length){
          this.blocks = [{
            days: this.days, startDate: this.startDate, holidays: Array.from(this.holidays),
            monthLabel: this.monthLabel, rows: this._backupRows
          }];
        } else {
          this.rows = []; this.blocks = [];
        }
      }finally{
        this.isLoading = false;
      }
    },

    // util
    computeWeekends(){
      this.sundays = new Set();
      if (!this.startDate || !this.days) return;
      const base = new Date(this.startDate + "T00:00:00");
      for (let d=1; d<=this.days; d++){
        const dt = new Date(base.getFullYear(), base.getMonth(), d);
        if (dt.getDay() === 0) this.sundays.add(this.toDateStr(dt));
      }
    },
    isHolidayLabel(startDate, d, holidays=null){
      if (!startDate) return false;
      const base = new Date(startDate + "T00:00:00");
      const dt = new Date(base.getFullYear(), base.getMonth(), d);
      const s  = this.toDateStr(dt);
      const set = new Set(holidays || []);
      return set.has(s);
    },
    toDateStr(dt){ return `${dt.getFullYear()}-${String(dt.getMonth()+1).padStart(2,'0')}-${String(dt.getDate()).padStart(2,'0')}`; },
    isHolidayDate(dateStr){ return this.holidays.has(dateStr) || this.sundays.has(dateStr); },
    statusColor(cell){
      if (cell.status === 'sakit') return 'text-blue-600';
      if (cell.status === 'izin') return 'text-yellow-700';
      if (cell.status === 'tk') return 'text-red-600';
      if (cell.status === 'dispensasi') return 'text-cyan-700';
      if (cell.status === 'terlambat') return 'text-purple-700';
      if (cell.present) return 'text-green-600';
      return 'text-gray-400';
    },
    isHolidayHeader(d){
        if (!this.startDate) return false;
        const base = new Date(this.startDate + 'T00:00:00');
        const dt   = new Date(base.getFullYear(), base.getMonth(), d);
        const s    = this.toDateStr(dt);
        return this.holidays.has(s) || this.sundays.has(s);
    },
get searchPdfUrl(){
  const q = (this.filters.q || '').trim();
  const base = `{{ route('piket.students.downloadSearchPdf') }}`;
  return `${base}?q=${encodeURIComponent(q)}`;
},
    statusLabel(cell){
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
