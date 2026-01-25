{{-- resources/views/calendar/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kalender Pendidikan</h2>
    </x-slot>

    <div
        x-data="kalenderPendidikan({ month: '{{ $month }}', minMonth: '{{ $minMonth }}', maxMonth: '{{ $maxMonth }}', canEdit: {{ $canEdit ? 'true' : 'false' }}, calendarId: {{ $calendar->id }} })"
        x-init="init()"
        class="space-y-6"
    >
        <div x-show="notice" x-text="notice" class="bg-amber-50 border border-amber-200 text-amber-700 text-sm rounded-lg px-3 py-2"></div>

        {{-- HEADER INFO & SETTINGS --}}
        <div class="bg-white border rounded-lg p-3 flex flex-wrap items-center gap-4">
            <div>
                <span class="text-sm text-gray-600">Tahun Ajaran:</span>
                <span class="font-semibold">
                    {{ $year->name ?? ($calendar->starts_on->year . '/' . $calendar->ends_on->year) }}
                </span>
                <span class="text-sm text-gray-500">
                    ({{ $calendar->starts_on->translatedFormat('d M Y') }} – {{ $calendar->ends_on->translatedFormat('d M Y') }})
                </span>
                @if($calendar->status === 'published')
                    <span class="text-sm text-sky-700 ml-2">Perubahan kalender menunggu persetujuan kepala sekolah.</span>
                @endif
            </div>

            {{-- Indikator Warna --}}
            <div class="hidden md:flex items-center gap-3 text-xs ml-4 border-l pl-4">
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 bg-rose-50 border border-rose-200"></div> Libur
                </div>
                {{-- Indikator Baru: Non-Efektif --}}
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 bg-gray-100 border border-gray-300"></div> Non-Efektif
                </div>
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 bg-white border border-gray-200"></div> Efektif
                </div>
            </div>

            <div class="ml-auto"></div>

            {{-- Form settings --}}
            <form @submit.prevent="saveSettings" class="flex items-center gap-2">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" x-model="settings.disable_geofence_on_day_off" :disabled="!canEdit" class="rounded border-gray-300">
                    Nonaktifkan geofencing di tanggal merah
                </label>
                <button type="submit" :disabled="!canEdit" class="text-xs px-2 py-1 rounded border bg-gray-50 hover:bg-gray-100 disabled:opacity-60 disabled:cursor-not-allowed">
                    Simpan
                </button>
            </form>
        </div>

        <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
            <div class="space-y-6">
        {{-- WORKFLOW & STATUS --}}
        <div class="bg-white border rounded-lg p-3 flex flex-wrap items-start gap-4">
            <div class="space-y-1">
                <div class="text-sm font-semibold text-gray-800">
                    Status:
                    <span class="px-2 py-0.5 rounded text-xs text-white {{ $calendar->status === 'published' ? 'bg-emerald-600' : 'bg-yellow-600' }}">
                        {{ ucfirst($calendar->status ?? 'draft') }}
                    </span>
                </div>
                <div class="text-xs text-gray-500">Alur: {{ $workflowLabel }}</div>
                @if(!$canEdit)
                    <div class="text-xs text-rose-600 font-semibold">Mode baca saja. Anda tidak dapat mengubah kalender.</div>
                @elseif($calendar->status === 'published')
                    <div class="text-xs text-sky-600 font-semibold">Perubahan kalender akan menunggu persetujuan kepala sekolah.</div>
                @endif
            </div>

            @if($canCreateNextYearBase)
                <div class="w-full border-t pt-3 space-y-2">
                    <div class="text-xs font-semibold text-gray-700">Kalender Tahun Ajaran Berikutnya</div>
                    <div class="text-[11px] text-gray-500">Tombol aktif di bulan Juni untuk menyiapkan kalender tahun ajaran berikutnya.</div>
                    <form method="POST" action="{{ route('calendar.createNextYear') }}">
                        @csrf
                        <button type="submit"
                                class="w-full px-3 py-1.5 rounded border border-sky-300 text-sky-700 text-xs hover:bg-sky-50 disabled:opacity-60 disabled:cursor-not-allowed"
                                @disabled(!$canCreateNextYearCalendar)>
                            Buat Kalender TA {{ $nextYear?->name ?? 'Berikutnya' }}
                        </button>
                    </form>
                    @if(!$isActiveYear)
                        <div class="text-[11px] text-amber-600">Hanya tersedia untuk tahun ajaran aktif.</div>
                    @elseif(!$isJune)
                        <div class="text-[11px] text-gray-500">Aktif mulai bulan Juni.</div>
                    @elseif(!$nextYear)
                        <div class="text-[11px] text-amber-600">Tahun ajaran berikutnya belum dibuat.</div>
                    @elseif($nextYearCalendarExists)
                        <div class="text-[11px] text-gray-500">Kalender tahun ajaran berikutnya sudah tersedia.</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="bg-white border rounded-lg p-3">
            <div class="text-sm font-semibold text-gray-800 mb-2">Validasi Publik</div>
            @if($publicValidationUrl)
                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-600">
                    <div class="w-24 h-24 border rounded bg-white flex items-center justify-center overflow-hidden">
                        {!! $publicQrCode !!}
                    </div>
                    <div class="space-y-1">
                        <div>Kalender sudah disetujui dan bisa diverifikasi publik.</div>
                        <div>
                            Tautan validasi:
                            <a href="{{ $publicValidationUrl }}" class="text-sky-600 hover:underline break-all">
                                {{ $publicValidationUrl }}
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-xs text-gray-500">
                    Tautan validasi akan muncul setelah kalender disetujui kepala sekolah.
                </div>
            @endif
        </div>

        <div class="bg-white border rounded-lg p-3">
            <div class="text-sm font-semibold text-gray-800 mb-3">Perubahan Kalender</div>
            <div class="space-y-4">
                <div class="rounded-lg border bg-gray-50 p-3 space-y-3">
                    <div class="text-xs font-semibold text-gray-700">Persetujuan Perubahan</div>
                    @if($latestPendingChange)
                        <div class="text-xs text-gray-600 space-y-1">
                            <div class="font-semibold">Perubahan terakhir</div>
                            <div>{{ $latestPendingChange->description ?? '-' }}</div>
                            <div class="text-[11px] text-gray-500">
                                Diajukan {{ $latestPendingChange->created_at?->format('d M Y H:i') ?? '-' }}
                                oleh {{ $latestPendingChange->requestedBy?->name ?? '-' }}
                            </div>
                        </div>
                        @if($canApproveChanges)
                            <form method="POST" action="{{ route('calendar.change-requests.approve', $latestPendingChange) }}">
                                @csrf
                                <label class="inline-flex items-center gap-2 text-xs">
                                    <input type="checkbox" name="approved" value="1" onchange="this.form.submit()"
                                           class="rounded border-gray-300">
                                    Setujui perubahan terakhir
                                </label>
                            </form>
                            <form method="POST" action="{{ route('calendar.change-requests.reject', $latestPendingChange) }}" class="space-y-2">
                                @csrf
                                <textarea name="rejection_reason" rows="2" required
                                          class="w-full rounded border-gray-300 text-xs"
                                          placeholder="Alasan penolakan"></textarea>
                                <button type="submit" class="px-3 py-1.5 rounded border border-rose-300 text-rose-600 text-xs hover:bg-rose-50">
                                    Tolak
                                </button>
                            </form>
                        @else
                            <div class="text-xs text-gray-500">Menunggu persetujuan kepala sekolah.</div>
                        @endif
                        @if($pendingChangeCount > 1)
                            <div class="text-[11px] text-amber-600">Ada {{ $pendingChangeCount - 1 }} perubahan lain menunggu persetujuan.</div>
                        @endif
                    @else
                        <div class="text-xs text-gray-500">Tidak ada perubahan menunggu persetujuan.</div>
                    @endif

                    @if($canApprove && !$latestPendingChange)
                        <form method="POST" action="{{ route('calendar.approve') }}">
                            @csrf
                            <input type="hidden" name="calendar_id" value="{{ $calendar->id }}">
                            <input type="hidden" name="approved" value="0">
                            <label class="inline-flex items-center gap-2 text-xs">
                                <input type="checkbox" name="approved" value="1" onchange="this.form.submit()"
                                       @checked(!empty($calendar->approved_at)) class="rounded border-gray-300">
                                Disetujui kepsek
                            </label>
                        </form>
                    @endif

                    @if($canPublish)
                        <div class="border-t pt-3 space-y-2">
                            <div class="text-xs font-semibold text-gray-700">Status Kalender</div>
                            <div class="text-[11px] text-gray-500">Publish akan mengaktifkan kalender untuk tahun ajaran ini.</div>
                            @if(!$calendar->approved_at)
                                <div class="text-[11px] text-amber-600">Publish aktif setelah disetujui kepala sekolah.</div>
                            @endif
                            <form method="POST" action="{{ route('calendar.publish') }}" onsubmit="return confirm('Publish kalender pendidikan ini?')">
                                @csrf
                                <input type="hidden" name="calendar_id" value="{{ $calendar->id }}">
                                <button type="submit"
                                        class="w-full px-3 py-1.5 rounded bg-emerald-600 text-white text-xs hover:bg-emerald-700 disabled:opacity-60 disabled:cursor-not-allowed"
                                        @disabled(!$canPublishReady)>
                                    Publish
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div>
                    <div class="text-xs text-gray-500 mb-2">Riwayat Perubahan</div>
                    <div class="space-y-2 text-xs text-gray-600 max-h-64 overflow-y-auto pr-1">
                        @forelse($calendarLogs as $log)
                            @php
                                $changeRequestId = data_get($log->meta, 'change_request_id');
                                $changeStatus = $changeRequestId ? ($changeRequestStatuses[$changeRequestId] ?? null) : null;
                                $statusClass = match ($changeStatus) {
                                    'approved' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                    'rejected' => 'bg-rose-50 text-rose-700 border border-rose-100',
                                    'pending' => 'bg-amber-50 text-amber-700 border border-amber-100',
                                    default => 'text-gray-600',
                                };
                            @endphp
                            <div class="flex flex-wrap items-center gap-2 w-full rounded px-2 py-1 {{ $statusClass }}">
                                <span class="text-gray-500">{{ $log->created_at?->format('d M Y H:i') ?? '-' }}</span>
                                <span class="font-semibold">{{ $log->user?->name ?? '-' }}</span>
                                <span>{{ $log->description ?? $log->action }}</span>
                            </div>
                        @empty
                            <div class="text-gray-500">Belum ada perubahan.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

            </div>
            <div class="space-y-6">
        {{-- PANEL REKAPITULASI HARI EFEKTIF (LENGKAP: BULAN, SEMESTER, TAHUN) --}}
        <div class="bg-white border rounded-lg overflow-hidden shadow-sm">
            <div
                class="bg-indigo-50 px-4 py-2 border-b border-indigo-100 flex justify-between items-center cursor-pointer"
                @click="showRecap = !showRecap"
            >
                <div class="text-sm font-bold text-indigo-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Rekapitulasi Hari Efektif (HE)
                </div>
                <div class="text-xs text-indigo-500 hover:text-indigo-700 underline">
                    <span x-text="showRecap ? 'Sembunyikan' : 'Tampilkan Detail'"></span>
                </div>
            </div>

            <div x-show="showRecap" x-transition class="p-4 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="px-3 py-2 font-semibold text-gray-600">Tingkat</th>
                            <th class="px-3 py-2 font-semibold text-indigo-600 border-l">
                                Bulan Ini
                                <br>
                                <span class="text-[10px] font-normal text-gray-500" x-text="monthLabel"></span>
                            </th>
                            <th class="px-3 py-2 font-semibold text-gray-600 border-l">
                                Sem. Ganjil
                                <br>
                                <span class="text-[10px] font-normal text-gray-500">(Jul-Des)</span>
                            </th>
                            <th class="px-3 py-2 font-semibold text-gray-600 border-l">
                                Sem. Genap
                                <br>
                                <span class="text-[10px] font-normal text-gray-500">(Jan-Jun)</span>
                            </th>
                            <th class="px-3 py-2 font-semibold text-emerald-600 border-l bg-emerald-50">
                                Total 1 Tahun
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <template x-for="r in recap" :key="r.grade">
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 font-medium">
                                    <span x-text="['X','XI','XII'].includes(r.label) ? 'Kelas' : 'Tingkat'"></span>
                                    <span x-text="r.label"></span>
                                </td>
                                <td class="px-3 py-2 border-l font-bold text-indigo-700" x-text="r.month + ' Hari'"></td>
                                <td class="px-3 py-2 border-l" x-text="r.sem1 + ' Hari'"></td>
                                <td class="px-3 py-2 border-l" x-text="r.sem2 + ' Hari'"></td>
                                <td class="px-3 py-2 border-l font-bold text-emerald-700 bg-emerald-50" x-text="r.year + ' Hari'"></td>
                            </tr>
                        </template>
                        <tr x-show="!recap.length">
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500 italic">
                                Memuat data perhitungan...
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-2 text-[10px] text-gray-400">
                    * Perhitungan otomatis dikurangi Hari Libur & Tanggal Non-Efektif.
                </div>
            </div>
        </div>

        {{-- NAVIGASI BULAN & GRID KALENDER --}}
        <div class="bg-white border rounded-lg p-3">
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <button @click="prev()" :disabled="!canPrev" class="px-2 py-1 rounded border hover:bg-gray-50 disabled:opacity-40">←</button>
                <span class="font-semibold" x-text="monthLabel"></span>
                <button @click="next()" :disabled="!canNext" class="px-2 py-1 rounded border hover:bg-gray-50 disabled:opacity-40">→</button>

                <div class="ml-2 space-x-2" x-show="selected.size > 0">
                    <button @click="clearSelection()" class="px-2 py-1 text-xs rounded border bg-white hover:bg-gray-50">
                        Kosongkan Seleksi
                    </button>
                    <button @click="deleteSelection()" :disabled="!canEdit" class="px-2 py-1 text-xs rounded border border-red-300 text-red-600 hover:bg-red-50 disabled:opacity-60 disabled:cursor-not-allowed">
                        Hapus Berdasarkan Seleksi
                    </button>
                </div>

                <div class="ml-auto">
                    <a :href="`{{ route('calendar.downloadMonthPdf') }}?month=${month}&calendar_id={{ $calendar->id }}`" class="text-sm px-3 py-1 rounded border bg-white hover:bg-gray-50">
                        Download PDF (A4)
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-7 text-xs text-center text-gray-500 mb-1">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
            </div>

            <div x-show="!isLoaded" class="text-center py-10 text-gray-500">
                Memuat data kalender...
            </div>

            <div x-show="isLoaded" class="grid grid-cols-7 gap-2 select-none">
                <template x-for="n in leadCells" :key="'lead-'+n">
                    <div class="h-20 rounded border border-dashed"></div>
                </template>

                {{-- GRID HARI dengan logika Visual Baru --}}
                <template x-for="d in daysInMonth" :key="'d'+d">
                    <div
                        class="min-h-20 h-24 rounded border relative p-2"
                        :class="[
                            // Jika Day Off TAPI Bukan Non-Efektif -> Merah
                            (isDayOff(dateStr(d)) && !itemsFor(dateStr(d)).some(x=>x.type==='Non-Efektif')) ? 'bg-rose-50 border-rose-200' : 'border-gray-200',
                            
                            isSelected(dateStr(d)) ? 'ring-2 ring-sky-500 bg-sky-50' : '',
                            
                            // Visual Lock untuk tanggal lewat
                            isPastDate(dateStr(d)) ? 'opacity-75 bg-gray-50' : 'cursor-pointer'
                        ]"
                        :style="cellBg(dateStr(d))"
                        @click="onCellClick(dateStr(d), $event)"
                        @mousedown.prevent.stop
                        @dragstart.prevent
                    >
                        <div class="flex justify-between items-start">
                            <div
                                class="text-xs font-semibold"
                                :class="isPastDate(dateStr(d)) ? 'text-gray-400' : 'text-gray-500'"
                                x-text="d"
                            ></div>
                            {{-- Badge Locked --}}
                            <template x-if="isPastDate(dateStr(d))">
                                <span class="text-[10px] text-gray-400 bg-gray-200 px-1 rounded">Locked</span>
                            </template>
                        </div>

                        <ul class="mt-4 space-y-1 max-h-[60px] overflow-y-auto pr-1">
                            <template x-for="it in itemsFor(dateStr(d))" :key="it.id">
                                <li class="text-[11px] leading-tight flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full shrink-0" :style="dotBg(it)"></span>
                                    <span class="truncate" x-text="displayTitle(it)"></span>
                                    <span
                                        class="ml-1 text-[10px] text-sky-700"
                                        x-show="(it.target_grades||[]).length"
                                        x-text="(it.target_grades||[]).map(g => gradeOptions.find(o=>o.value==g)?.label || g).join(',')"
                                    ></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

                <template x-for="n in tailCells" :key="'tail-'+n">
                    <div class="h-20 rounded border border-dashed"></div>
                </template>
            </div>
        </div>

        {{-- INCLUDE PARTIAL FORM (YANG TADI KITA BUAT) --}}
        @include('calendar.partials.form-range')
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('kalenderPendidikan', (cfg) => ({
            month: cfg.month, minMonth: cfg.minMonth, maxMonth: cfg.maxMonth,
            monthLabel:'', firstWeekday:1, daysInMonth:30, leadCells:0, tailCells:0,
            dayMap:{}, gradeOptions:[], settings:{ disable_geofence_on_day_off:false },
            canEdit: cfg.canEdit ?? false,
            calendarId: cfg.calendarId ?? null,
            notice: null,
            currentDate: null, currentItems: [],
            isLoaded: false,
            form:{
                start:'', end:'', type:'KBM', is_day_off:false,
                title:'', notes:'', color:'', target_grades:[], _day_id:null
            },

            selected: new Set(),
            anchorDate: null,
            isSelecting: false,

            // DATA BARU DARI CONTROLLER
            serverDate: null,        // tanggal hari ini
            recap: [],               // tabel HE lengkap
            showRecap: true,         // default panel terbuka

            get canPrev(){ return this.month > this.minMonth; },
            get canNext(){ return this.month < this.maxMonth; },

            async init(){
                await this.load();
                this.onTypeChanged();
            },

            setNotice(message){
                this.notice = message;
                if (message) {
                    setTimeout(() => { this.notice = null; }, 5000);
                }
            },

            async load(){
                this.isLoaded = false;
                try {
                    const res = await fetch(`{{ route('calendar.monthData') }}?month=${this.month}&calendar_id=${this.calendarId}`, {
                        headers:{'X-Requested-With':'XMLHttpRequest'}
                    });
                    const js  = await res.json();

                    // Tangkap Data Baru
                    this.serverDate = js.serverDate || null;
                    this.recap = js.recap || [];

                    this.month = js.month; this.monthLabel = js.label; this.firstWeekday = js.firstWeekday;
                    this.daysInMonth = js.daysInMonth; this.minMonth = js.minMonth; this.maxMonth = js.maxMonth;
                    this.settings = js.settings ?? this.settings; this.gradeOptions = js.gradeOptions ?? [];
                    this.dayMap = js.days || {};

                    this.leadCells = this.firstWeekday - 1;
                    const filled = this.leadCells + this.daysInMonth;
                    this.tailCells = (7 - (filled % 7)) % 7;

                    const [y,m] = this.month.split('-');
                    this.form.start = `${y}-${m}-01`;
                    this.form.end   = `${y}-${m}-${String(this.daysInMonth).padStart(2,'0')}`;
                    
                    // Reset Form Default
                    if (!this.form._day_id) {
                        this.form.type='KBM'; 
                        this.form.is_day_off=false; 
                        this.form.target_grades=[];
                    }

                    if (this.currentDate) this.currentItems = this.dayMap[this.currentDate] || [];
                } finally {
                    this.isLoaded = true;
                }
            },

            async shift(delta){
                const d = new Date(this.month+'-01T00:00:00');
                d.setMonth(d.getMonth()+delta);
                this.month = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`;
                await this.load();
                this.clearSelection();
            },
            prev(){ if(this.canPrev) this.shift(-1); },
            next(){ if(this.canNext) this.shift(+1); },
            dateStr(d){
                const [y,m] = this.month.split('-');
                return `${y}-${m}-${String(d).padStart(2,'0')}`;
            },
            isDayOff(date){
                return (this.dayMap[date] || []).some(x => !!x.is_day_off);
            },
            itemsFor(date) {
                if (!this.isLoaded) return [];
                const arr = (this.dayMap[date] || []).slice();
                // Sort: DayOff di atas
                arr.sort((a, b) => (b.is_day_off === true) - (a.is_day_off === true));
                return arr;
            },
            displayTitle(it) {
                if (it.title && it.title.trim() !== '') return it.title;
                if (it.is_day_off) {
                    if (it.type === 'Non-Efektif') return 'Non-Efektif';
                    return (it.type||'') === 'weekend' ? 'Minggu' : 'Libur';
                }
                return it.type || '';
            },

            isSelected(d){ return this.selected.has(d); },
            clearSelection(){ this.selected.clear(); this.anchorDate = null; this.isSelecting = false; },

            // Helper: Cek Tanggal Lewat
            isPastDate(dateStr) {
                if (!this.serverDate) return false;
                return dateStr < this.serverDate;
            },

            async deleteSelection(){
                if (!this.canEdit) return;
                if(this.selected.size === 0) return;
                if(!confirm(`Hapus seluruh entri pada ${this.selected.size} tanggal terpilih?`)) return;
                const dates = Array.from(this.selected.values()).sort();
                const p = new URLSearchParams();
                p.set('calendar_id', this.calendarId);
                dates.forEach(dt => p.append('dates[]', dt));
                const res = await fetch(`{{ route('calendar.destroySelected') }}`, {
                    method:'POST',
                    headers:{
                        'X-Requested-With':'XMLHttpRequest',
                        'X-CSRF-TOKEN':'{{ csrf_token() }}'
                    },
                    body: p
                });
                let data = null;
                try { data = await res.json(); } catch (e) { data = null; }
                if (!res.ok) {
                    this.setNotice(data?.message || 'Gagal menghapus data.');
                    return;
                }
                if (data?.pending) {
                    this.setNotice(data?.message || 'Perubahan menunggu persetujuan kepala sekolah.');
                    this.clearSelection();
                    return;
                }
                if (data?.message) {
                    this.setNotice(data.message);
                }
                await this.load();
                this.clearSelection();
            },

            onCellClick(date, ev=null){
                // Tetap izinkan klik untuk 'View', tapi form nanti akan readonly (logic di partial view)
                const shift = !!(ev && ev.shiftKey);
                const ctrl  = !!(ev && (ev.ctrlKey || ev.metaKey));

                if (shift && this.anchorDate){
                    const [a,b] = this._ordered(this.anchorDate, date);
                    this.selected = new Set(this._datesBetween(a,b));
                    this.isSelecting = true;
                } else if (ctrl){
                    if (this.selected.has(date)) this.selected.delete(date);
                    else this.selected.add(date);
                    if (!this.anchorDate) this.anchorDate = date;
                    this.isSelecting = true;
                } else {
                    this.selected = new Set([date]);
                    this.anchorDate = date;
                    this.isSelecting = false;
                }

                if (this.selected.size > 0){
                    const arr = Array.from(this.selected.values()).sort();
                    this.form.start = arr[0];
                    this.form.end   = arr[arr.length - 1];
                    this.currentDate = arr[arr.length - 1];
                    this.currentItems = this.dayMap[this.currentDate] || [];
                } else {
                    this.currentDate = date;
                    this.currentItems = this.dayMap[date] || [];
                }
            },

            editItem(it){
                if (!this.canEdit) return;
                this.form._day_id = it.id;
                this.form.start = this.currentDate;
                this.form.end = this.currentDate;
                this.form.type = it.type || 'KBM';
                this.form.is_day_off = !!it.is_day_off;
                this.form.title = it.title || '';
                this.form.notes = it.notes || '';
                this.form.color = it.color || '';
                this.form.target_grades = Array.isArray(it.target_grades) ? it.target_grades.slice() : [];
                this.onTypeChanged();
            },

            async deleteDay(){
                if (!this.canEdit) return;
                if(!this.form._day_id || !confirm('Hapus entri ini?')) return;
                await this.deleteById(this.form._day_id);
                this.form._day_id = null;
            },

            async deleteById(id){
                if (!this.canEdit) return;
                const res = await fetch(`{{ route('calendar.destroyDay', ['id'=>'__ID__']) }}`.replace('__ID__', id), {
                    method:'DELETE',
                    headers:{
                        'X-Requested-With':'XMLHttpRequest',
                        'X-CSRF-TOKEN':'{{ csrf_token() }}'
                    }
                });
                let data = null;
                try { data = await res.json(); } catch (e) { data = null; }
                if (!res.ok) {
                    this.setNotice(data?.message || 'Gagal menghapus data.');
                    return;
                }
                if (data?.pending) {
                    this.setNotice(data?.message || 'Perubahan menunggu persetujuan kepala sekolah.');
                    return;
                }
                if (data?.message) {
                    this.setNotice(data.message);
                }
                await this.load();
                if (this.currentDate) this.currentItems = this.dayMap[this.currentDate] || [];
            },

            onTypeChanged(){
                if (this.form.type === 'Libur') {
                    this.form.is_day_off = true;
                    return;
                }
                
                // Jika user pilih Non-Efektif, di Form kita set false dulu agar tidak bingung
                // (karena checkbox "Tanggal Merah" akan dicentang backend nanti)
                this.form.is_day_off = false; 
                
                // Set warna default baru
                if (!this.form.color || this.form.color === '') {
                    if (this.form.type === 'Kegiatan') this.form.color = this.defaultColor('kegiatan');
                    if (this.form.type === 'Ujian')    this.form.color = this.defaultColor('ujian');
                    if (this.form.type === 'Non-Efektif') this.form.color = this.defaultColor('non-efektif'); // <--- BARU
                }
            },

            async saveRange(){
                if (!this.canEdit) return;
                const isEditing = !!this.form._day_id;
                const targetDates = this.selected.size > 0
                    ? Array.from(this.selected.values()).sort()
                    : this._datesBetween(this.form.start, this.form.end);

                const baseType  = this.form.type;
                const baseTitle = this.form.title || '';
                const baseNotes = this.form.notes || '';
                const baseColor = this.form.color || '';
                const tg = (this.form.target_grades || []);
                const isDayOff = baseType === 'Libur';

                const p = new URLSearchParams();
                p.set('calendar_id', this.calendarId);
                p.set('type', baseType);
                p.set('title', baseTitle);
                p.set('notes', baseNotes);
                if (baseColor && baseType !== 'Libur') p.set('color', baseColor);
                if (isDayOff) p.set('is_day_off', '1');
                tg.forEach(v => p.append('target_grades[]', v));

                if (isEditing) {
                    p.set('id', this.form._day_id);
                } else {
                    targetDates.forEach(dt => p.append('dates[]', dt));
                }

                const res = await fetch(`{{ route('calendar.storeRange') }}`, {
                    method:'POST',
                    headers:{
                        'X-Requested-With':'XMLHttpRequest',
                        'X-CSRF-TOKEN':'{{ csrf_token() }}'
                    },
                    body: p
                });
                let data = null;
                try { data = await res.json(); } catch (e) { data = null; }
                if(!res.ok){
                    this.setNotice(data?.message || 'Gagal menyimpan.');
                    return;
                }
                if (data?.pending) {
                    this.setNotice(data?.message || 'Perubahan menunggu persetujuan kepala sekolah.');
                    this.clearSelection();
                    this.form._day_id = null;
                    return;
                }

                await this.load();
                this.clearSelection();
                this.form._day_id = null;
                if (this.currentDate) this.currentItems = this.dayMap[this.currentDate] || [];
            },

            defaultColor(kind){ 
                if (kind === 'kegiatan') return '#e0f2fe'; // Biru muda
                if (kind === 'ujian')    return '#dcfce7'; // Hijau muda
                if (kind === 'non-efektif') return '#f3f4f6'; // Abu-abu (Slate-100)
                return ''; 
            },
            colorFromItem(it){
                if (it.is_day_off) {
                    // JANGAN MERAH JIKA NON-EFEKTIF
                    if (it.type === 'Non-Efektif') return it.color || this.defaultColor('non-efektif');
                    return ''; // Biarkan class CSS menangani merah
                }
                const cleanColor = (it.color || '').trim();
                if (cleanColor.startsWith('#')) return cleanColor;
                const t = (it.type || '').toLowerCase();
                if (t === 'kegiatan') return this.defaultColor('kegiatan');
                if (t === 'ujian')    return this.defaultColor('ujian');
                if (t === 'non-efektif') return this.defaultColor('non-efektif');
                return '';
            },
            cellBg(date){
                if (!this.isLoaded) return '';
                const arr = this.dayMap[date] || [];
                
                // Logika Prioritas Warna Background Cell
                // Cek Non-Efektif dulu agar warna abu-abunya muncul
                const nonEfektif = arr.find(x => x.type === 'Non-Efektif');
                if (nonEfektif) return `background-color:${this.colorFromItem(nonEfektif)};`;

                // Kalau ada libur biasa (Merah), return kosong (biar class CSS yg handle)
                if (arr.some(x => x.is_day_off)) return '';

                let finalColor = '';
                const ujianItem = arr.find(x => (x.type||'').toLowerCase()==='ujian');
                if (ujianItem) finalColor = this.colorFromItem(ujianItem);
                
                if (!finalColor) {
                    const kegItem = arr.find(x => (x.type||'').toLowerCase()==='kegiatan');
                    if (kegItem) finalColor = this.colorFromItem(kegItem);
                }
                if (!finalColor) {
                    const anyColored = arr.find(x => (this.colorFromItem(x) || '').startsWith('#'));
                    if (anyColored) finalColor = this.colorFromItem(anyColored);
                }
                return finalColor ? `background-color:${finalColor};` : '';
            },
            dotBg(it){
                if (it.is_day_off) {
                    // Dot Abu untuk Non-Efektif, Merah untuk Libur Biasa
                    if (it.type === 'Non-Efektif') return `background-color:${it.color || '#94a3b8'};`;
                    return 'background-color: #f43f5e;'; 
                }
                const c = this.colorFromItem(it);
                return `background-color:${c || '#94a3b8'};`;
            },

            _ordered(a,b){ return a <= b ? [a,b] : [b,a]; },
            _datesBetween(a,b){
                const out = [];
                const [ay,am,ad] = a.split('-').map(n=>parseInt(n,10));
                const [by,bm,bd] = b.split('-').map(n=>parseInt(n,10));
                const start = new Date(ay, am-1, ad);
                const end   = new Date(by, bm-1, bd);
                for (let d=new Date(start); d<=end; d.setDate(d.getDate()+1)){
                    const s = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
                    out.push(s);
                }
                return out;
            },

            async saveSettings(){
                if (!this.canEdit) return;
                const p = new URLSearchParams();
                p.set('disable_geofence_on_day_off', this.settings.disable_geofence_on_day_off ? 1 : 0);
                p.set('calendar_id', this.calendarId);
                await fetch(`{{ route('calendar.updateSettings') }}`, {
                    method:'POST',
                    headers:{
                        'X-Requested-With':'XMLHttpRequest',
                        'X-CSRF-TOKEN':'{{ csrf_token() }}'
                    },
                    body:p
                });
            },
        }));
    });
    </script>
    @endpush
</x-app-layout>
