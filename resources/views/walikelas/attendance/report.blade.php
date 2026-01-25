<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rekap Kehadiran Siswa Kelas Anda
        </h2>
    </x-slot>

    {{-- Style CSS dari piket.students bisa disalin ke sini atau ke app.css --}}
    @push('styles')
    <style>
        .att-table { border-collapse: collapse; width: 100%; }
        .att-table th, .att-table td { border: 1px solid #d1d5db; text-align: center; vertical-align: middle; }
        .att-table th { background-color: #f9fafb; }
        .att-divider-left { border-left: 2px solid #9ca3af !important; }
        .att-divider-right { border-right: 2px solid #9ca3af !important; }
        .att-section-head { background-color: #f3f4f6; text-align: center; font-weight: 600; border: 2px solid #9ca3af; }
        .att-holiday { background-color: #fee2e2; } .att-holiday-head { background-color: #fecaca; color: #991b1b; }
        .att-sticky { position: sticky; z-index: 1; }
        .att-col-name { text-align: left !important; padding-left: 12px; }
        .att-col-name .font-medium { display: block; font-weight: 600; color: #111827; }
        .att-col-name .text-xs { display: block; color: #6b7280; }
    </style>
    @endpush

    <div x-data="waliKelasAttendanceMatrix()" x-init="init()" class="space-y-4">
        <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3 px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                {{-- Filter Bulan dan Cari --}}
                <div class="flex flex-wrap items-end gap-3">
                    <div class="min-w-[160px]">
                        <label class="text-xs text-gray-600 block mb-1">Bulan</label>
                        <input type="month"
                            x-model="filters.month"
                            @change="reload()"
                            class="w-full rounded border-gray-300 shadow-sm text-sm px-2 py-1">
                    </div>

                    <div class="flex-1 min-w-[220px]">
                        <label class="text-xs text-gray-600 block mb-1">Cari Siswa</label>
                        <div class="relative">
                            <input type="text"
                                x-model.debounce.400ms="filters.q"
                                @input="reload()"
                                placeholder="Ketik nama..."
                                class="w-full rounded border-gray-300 pl-9 pr-2 shadow-sm text-sm py-1">
                            <svg class="absolute left-2 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"
                                viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M12.9 14.32a8 8 0 111.414-1.414l3.39 3.39a1 1 0 01-1.414 1.414l-3.39-3.39zM14 8a6 6 0 11-12 0 6 6 0 0112 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Legenda --}}
        {{-- ... (kode legenda tidak berubah) ... --}}
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="px-2 py-1 rounded bg-green-50 text-green-700 border border-green-200">Hadir (H)</span>
            <span class="px-2 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200">Sakit (S)</span>
            <span class="px-2 py-1 rounded bg-yellow-50 text-yellow-700 border border-yellow-200">Izin (I)</span>
            <span class="px-2 py-1 rounded bg-red-50 text-red-700 border border-red-200">Alpha/TK (TK)</span>
            <span class="px-2 py-1 rounded bg-purple-50 text-purple-700 border border-purple-200">Terlambat (T)</span>
            <span class="ml-auto text-gray-500 font-semibold" x-text="monthLabel"></span>
        </div>


        <div x-show="isLoading" class="text-center py-10 text-gray-500">Memuat data...</div>

        <div x-show="!isLoading">
            <div class="hidden sm:block overflow-x-auto z-0">
                <table class="att-table min-w-max">
                    {{-- Header Tabel (sama persis seperti piket.students) --}}
                    <thead class="text-xs font-semibold text-gray-700">
                        <tr>
                            <th rowspan="2" class="att-sticky left-0 px-2 py-2 bg-gray-50 z-[2] w-10 text-center">No.</th>
                            <th rowspan="2" class="att-sticky px-3 py-2 bg-gray-50 z-[2]" style="left:40px;">Nama Siswa</th>
                            <th :colspan="days" class="att-section-head">Tanggal</th>
                            <th colspan="5" class="att-section-head att-divider-left">Total Bulan Ini</th>
                            <th colspan="5" class="att-section-head att-divider-left">Total Sampai Bulan Ini</th>
                        </tr>
                        <tr>
                            <template x-for="d in days" :key="d">
                                <th class="px-2 py-2 text-center" :class="isHoliday(d) ? 'att-holiday-head' : 'bg-gray-50'" x-text="d"></th>
                            </template>
                            <th class="px-3 py-2 bg-gray-50 att-divider-left">S</th> <th class="px-3 py-2 bg-gray-50">I</th> <th class="px-3 py-2 bg-gray-50">TK</th> <th class="px-3 py-2 bg-gray-50">Total</th> <th class="px-3 py-2 bg-gray-50">T</th>
                            <th class="px-3 py-2 bg-gray-50 att-divider-left">S</th> <th class="px-3 py-2 bg-gray-50">I</th> <th class="px-3 py-2 bg-gray-50">TK</th> <th class="px-3 py-2 bg-gray-50">Total</th> <th class="px-3 py-2 bg-gray-50">T</th>
                        </tr>
                    </thead>
                    {{-- Body Tabel (sama persis seperti piket.students) --}}
                    <tbody>
                        <template x-if="rows.length === 0">
                            <tr><td :colspan="2 + days + 10" class="text-center py-4 text-gray-500">Tidak ada data siswa untuk ditampilkan.</td></tr>
                        </template>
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
                                <td class="px-3 py-2 text-xs font-bold text-blue-700 att-divider-left" x-text="row.totals.S"></td>
                                <td class="px-3 py-2 text-xs font-bold text-yellow-700" x-text="row.totals.I"></td>
                                <td class="px-3 py-2 text-xs font-bold text-red-700" x-text="row.totals.TK"></td>
                                <td class="px-3 py-2 text-xs font-bold" x-text="row.totals.TOTAL"></td>
                                <td class="px-3 py-2 text-xs font-bold text-purple-700" x-text="row.totals.T"></td>
                                <td class="px-3 py-2 text-xs font-bold text-blue-700 att-divider-left" x-text="row.cumulative_totals.S ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold text-yellow-700" x-text="row.cumulative_totals.I ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold text-red-700" x-text="row.cumulative_totals.TK ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold" x-text="row.cumulative_totals.Total ?? 0"></td>
                                <td class="px-3 py-2 text-xs font-bold text-purple-700" x-text="row.cumulative_totals.T ?? 0"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            {{-- Mobile view (sama persis seperti piket.students) --}}
            <div class="sm:hidden grid grid-cols-1 gap-4">
                 <template x-if="rows.length === 0">
                    <div class="text-center py-6 text-gray-500 bg-white rounded-lg border">Tidak ada data siswa untuk ditampilkan.</div>
                </template>
                <template x-for="(row, idx) in rows" :key="row.student.id">
                    <div class="bg-white rounded-lg border p-4">
                         <div class="font-bold" x-text="(idx + 1) + '. ' + row.student.name"></div>
                         <div class="text-sm text-gray-600" x-text="'NIS: ' + (row.student.nis || '-')"></div>
                         <div class="mt-2 text-sm flex justify-around border-t pt-2">
                            <div class="text-center"><span class="block text-blue-700 font-bold text-lg" x-text="row.totals.S"></span><span class="text-xs">Sakit</span></div>
                            <div class="text-center"><span class="block text-yellow-700 font-bold text-lg" x-text="row.totals.I"></span><span class="text-xs">Izin</span></div>
                            <div class="text-center"><span class="block text-red-700 font-bold text-lg" x-text="row.totals.TK"></span><span class="text-xs">TK</span></div>
                            <div class="text-center"><span class="block text-purple-700 font-bold text-lg" x-text="row.totals.T"></span><span class="text-xs">Telat</span></div>
                            <div class="text-center"><span class="block font-bold text-lg" x-text="row.totals.TOTAL"></span><span class="text-xs">Total</span></div>
                        </div>
                        <div class="mt-3 border-t pt-2">
                             <div class="text-xs font-semibold mb-1 text-gray-600">Total Absensi (TA Ini):</div>
                             <div class="text-sm flex justify-around">
                                <div class="text-center"><span class="block text-blue-700 font-bold text-lg" x-text="row.cumulative_totals.S ?? 0"></span><span class="text-xs">Sakit</span></div>
                                <div class="text-center"><span class="block text-yellow-700 font-bold text-lg" x-text="row.cumulative_totals.I ?? 0"></span><span class="text-xs">Izin</span></div>
                                <div class="text-center"><span class="block text-red-700 font-bold text-lg" x-text="row.cumulative_totals.TK ?? 0"></span><span class="text-xs">TK</span></div>
                                <div class="text-center"><span class="block text-purple-700 font-bold text-lg" x-text="row.cumulative_totals.T ?? 0"></span><span class="text-xs">Telat</span></div>
                                <div class="text-center"><span class="block font-bold text-lg" x-text="row.cumulative_totals.Total ?? 0"></span><span class="text-xs">Total</span></div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
    {{-- Script Alpine disederhanakan, tanpa filter kelas --}}
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('waliKelasAttendanceMatrix', () => ({
            filters: { month: '{{ $defaultMonth }}', q: '{{ request('q') }}' },
            days: 0, rows: [], monthLabel: '', startDate: '', today: '', holidays: new Set(), sundays: new Set(),
            isLoading: true,
            init(){ this.reload(); },
            async reload(){
                this.isLoading = true;
                const params = new URLSearchParams(this.filters);
                if (!this.filters.q) params.delete('q');
                const paramsString = params.toString();
                history.replaceState(null, '', `?${paramsString}`); // Update URL
                try {
                    // Ganti URL fetch ke route wali kelas
                    const res = await fetch(`{{ route('walikelas.attendance.data') }}?${paramsString}`, { headers:{'X-Requested-With':'XMLHttpRequest'} });
                    const js = await res.json();
                    this.days = js.days;
                    this.rows = (js.rows ?? []).map(r => ({ ...r, cumulative_totals: r.cumulative_totals ?? { S:0,I:0,TK:0,T:0,Total:0 } }));
                    this.monthLabel = js.monthLabel;
                    this.startDate = js.startDate; this.today = js.today;
                    this.holidays = new Set(js.holidays || []);
                    this.computeWeekends();
                } catch (e) { console.error("Gagal memuat data:", e); } 
                finally { this.isLoading = false; }
            },
            // Fungsi computeWeekends, toDateStr, isHoliday, isHolidayDate, statusColor, statusLabel (SAMA PERSIS seperti di piket.students)
            computeWeekends(){
                this.sundays = new Set();
                if (!this.startDate || !this.days) return;
                const base = new Date(this.startDate + "T00:00:00");
                for (let d=1; d<=this.days; d++){
                    const dt = new Date(base.getFullYear(), base.getMonth(), d);
                    if (dt.getDay() === 0) { this.sundays.add(this.toDateStr(dt)); }
                }
            },
            toDateStr(dt){ return `${dt.getFullYear()}-${String(dt.getMonth()+1).padStart(2,'0')}-${String(dt.getDate()).padStart(2,'0')}`; },
            isHoliday(d){
                if (!this.startDate) return false;
                const base = new Date(this.startDate + "T00:00:00");
                const dt = new Date(base.getFullYear(), base.getMonth(), d);
                return this.isHolidayDate(this.toDateStr(dt));
            },
            isHolidayDate(dateStr){ return this.holidays.has(dateStr) || this.sundays.has(dateStr); },
            statusColor(cell) {
                if (cell.status === 'sakit') return 'text-blue-600';
                if (cell.status === 'izin') return 'text-yellow-700';
                if (cell.status === 'tk') return 'text-red-600';
                if (cell.status === 'terlambat') return 'text-purple-700';
                if (cell.present) return 'text-green-600';
                return 'text-gray-400';
            },
            statusLabel(cell) {
                if (this.isHolidayDate(cell.date)) return '';
                if (cell.status === 'tk') return 'TK';
                if (cell.status === 'izin') return 'I';
                if (cell.status === 'sakit') return 'S';
                if (cell.status === 'terlambat') return 'T';
                if (cell.present || cell.status === 'hadir' || cell.status === 'H') return 'H';
                return '–';
            }
        }));
    });
    </script>
    @endpush
</x-app-layout>