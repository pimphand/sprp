<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500 font-bold">Teaching Mode</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jurnal Mengajar - Jadwal</h2>
                <p class="text-xs text-gray-500">Tahun Ajaran: {{ $activeYear->name ?? 'Aktif' }}</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">Guru Aktif</span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-emerald-50 py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur rounded-3xl shadow-xl border border-white/60 p-6 sm:p-8">
                @if (session('success'))
                    <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ session('error') }}
                    </div>
                @endif

                <script>
                    @php
                        $calendarPrevUrl = route('teaching-journal.index', ['month' => $calendarPrev]);
                        $calendarNextUrl = route('teaching-journal.index', ['month' => $calendarNext]);
                        $sessionUrl = route('teaching-journal.create');
                    @endphp
                    window.journalScheduleSeed = {
                        calendarWeeks: @json($calendarWeeks),
                        calendarLabel: @json($calendarLabel),
                        calendarPrevUrl: @json($calendarPrevUrl),
                        calendarNextUrl: @json($calendarNextUrl),
                        calendarHasSchedule: @json($calendarHasSchedule),
                        calendarMessage: @json($calendarMessage),
                        sessionUrl: @json($sessionUrl)
                    };
                </script>

                <div x-data="journalSchedule(window.journalScheduleSeed || {})" x-init="init()" class="space-y-6">
                    <div class="bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-indigo-500 font-bold">Jadwal Mengajar</p>
                                <h3 class="text-lg font-bold text-gray-800">Pilih hari dan jam sesuai jadwal Anda</h3>
                                <p class="text-xs text-gray-500">Klik slot jadwal untuk mulai jurnal sesi.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a :href="calendarPrevUrl"
                                   class="inline-flex items-center px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:text-gray-800 hover:border-gray-300 bg-white">
                                    &lt;
                                </a>
                                <div class="px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-sm font-semibold" x-text="calendarLabel"></div>
                                <a :href="calendarNextUrl"
                                   class="inline-flex items-center px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:text-gray-800 hover:border-gray-300 bg-white">
                                    &gt;
                                </a>
                            </div>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-[11px] text-gray-500">
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Sedang berlangsung</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-indigo-500"></span>Akan datang (hari ini)</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Hari berikutnya</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-gray-400"></span>Terlewat</span>
                            <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-rose-500"></span>Libur</span>
                        </div>

                        <template x-if="!calendarHasSchedule">
                            <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center" x-text="calendarMessage || 'Jadwal belum tersedia.'"></div>
                        </template>

                        <template x-if="calendarHasSchedule">
                            <div class="mt-5 space-y-3">
                                <div class="grid grid-cols-7 gap-2 text-[11px] text-gray-500 font-semibold uppercase tracking-wide">
                                    <div>Sen</div>
                                    <div>Sel</div>
                                    <div>Rab</div>
                                    <div>Kam</div>
                                    <div>Jum</div>
                                    <div>Sab</div>
                                    <div>Min</div>
                                </div>
                                <div class="space-y-3">
                                    <template x-for="(week, wIndex) in calendarWeeks" :key="'week-' + wIndex">
                                        <template x-if="weekHasEntries(week)">
                                            <div class="space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <div class="text-xs font-semibold text-gray-500" x-text="weekLabel(week, wIndex)"></div>
                                                    <button type="button"
                                                            class="text-xs font-semibold text-indigo-600 hover:text-indigo-700"
                                                            @click="toggleWeek(wIndex)">
                                                        <span x-text="weekVisibility[wIndex] ? 'Sembunyikan' : 'Tampilkan'"></span>
                                                    </button>
                                                </div>
                                                <div class="grid grid-cols-7 gap-2" x-show="weekVisibility[wIndex]" x-transition>
                                                    <template x-for="day in week" :key="day.date">
                                                        <div class="rounded-2xl border p-2 min-h-[120px] flex flex-col gap-2"
                                                             :class="(day.is_day_off ? 'border-rose-200 bg-rose-50' : 'border-gray-200 bg-white') + (day.is_current_month ? ' opacity-100' : ' opacity-40')">
                                                            <div class="flex items-center justify-between">
                                                                <span class="text-xs font-semibold text-gray-700" x-text="day.day"></span>
                                                                <span class="w-2 h-2 rounded-full" :class="day.is_today ? 'bg-indigo-500' : 'bg-transparent'"></span>
                                                            </div>
                                                            <div class="flex flex-col gap-2">
                                                                <template x-if="day.is_day_off">
                                                                    <div class="text-[10px] font-semibold text-rose-700 bg-rose-100 border border-rose-200 rounded-lg px-2 py-1">
                                                                        <span x-text="day.holiday_title || 'Libur'"></span>
                                                                    </div>
                                                                </template>
                                                                <template x-if="day.entries.length === 0 && !day.is_day_off">
                                                                    <span class="text-[10px] text-gray-400">-</span>
                                                                </template>
                                                                <template x-for="entry in day.entries" :key="entry.id + entry.start_time">
                                                                    <button type="button"
                                                                            @click="selectSchedule(entry)"
                                                                            class="text-left rounded-xl px-2 py-1.5 border text-[10px] font-semibold transition hover:shadow-sm"
                                                                            :class="scheduleStatusClass(entry)">
                                                                        <div class="text-[10px]" x-text="entry.start_time + ' - ' + entry.end_time + (entry.jp ? ' (' + entry.jp + ' JP)' : '')"></div>
                                                                        <div class="text-[10px] font-bold" x-text="entry.class_name"></div>
                                                                        <div class="text-[10px] text-gray-500" x-text="entry.subject_name"></div>
                                                                        <template x-if="entry.module_title">
                                                                            <div class="mt-1 inline-flex items-center rounded-lg border border-emerald-100 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                                                                                <span x-text="entry.module_title"></span>
                                                                            </div>
                                                                        </template>
                                                                    </button>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function journalSchedule({ calendarWeeks = [], calendarLabel = '', calendarPrevUrl = '', calendarNextUrl = '', calendarHasSchedule = false, calendarMessage = '', sessionUrl = '' }) {
            return {
                calendarWeeks,
                calendarLabel,
                calendarPrevUrl,
                calendarNextUrl,
                calendarHasSchedule,
                calendarMessage,
                sessionUrl,
                weekVisibility: {},
                todayDateStr: '',
                init() {
                    this.todayDateStr = this.localDateString(new Date());
                    this.initWeekVisibility();
                },
                initWeekVisibility() {
                    this.weekVisibility = {};
                    (this.calendarWeeks || []).forEach((week, index) => {
                        this.weekVisibility[index] = this.weekHasEntries(week) && this.weekHasToday(week);
                    });
                },
                weekHasEntries(week) {
                    return Array.isArray(week) && week.some(day => (day.entries || []).length > 0);
                },
                weekHasToday(week) {
                    return Array.isArray(week) && week.some(day => day.is_today);
                },
                weekLabel(week, index) {
                    if (!Array.isArray(week) || week.length === 0) return `Minggu ${index + 1}`;
                    const start = week[0]?.date;
                    const end = week[week.length - 1]?.date;
                    if (!start || !end) return `Minggu ${index + 1}`;
                    const startDate = new Date(start);
                    const endDate = new Date(end);
                    const opts = { day: '2-digit', month: 'short' };
                    const startLabel = startDate.toLocaleDateString('id-ID', opts);
                    const endLabel = endDate.toLocaleDateString('id-ID', opts);
                    return `Minggu ${index + 1} - ${startLabel} s.d. ${endLabel}`;
                },
                toggleWeek(index) {
                    this.weekVisibility[index] = !this.weekVisibility[index];
                },
                localDateString(date) {
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },
                scheduleStatusClass(entry) {
                    if (!entry) return 'border-gray-200 bg-gray-50 text-gray-400';
                    const entryDate = entry.date || '';
                    if (entryDate && this.todayDateStr && entryDate > this.todayDateStr) {
                        return 'border-amber-200 bg-amber-50 text-amber-700';
                    }
                    if (entry.status === 'current') return 'border-emerald-200 bg-emerald-50 text-emerald-700';
                    if (entry.status === 'past' || (entryDate && this.todayDateStr && entryDate < this.todayDateStr)) {
                        return 'border-gray-200 bg-gray-50 text-gray-400';
                    }
                    return 'border-indigo-200 bg-indigo-50 text-indigo-700';
                },
                selectSchedule(entry) {
                    if (!entry || !this.sessionUrl) return;
                    const params = new URLSearchParams();
                    params.set('schedule_entry_id', entry.id);
                    params.set('session_date', entry.date);
                    params.set('class_subject_id', entry.class_subject_id);
                    window.location.href = `${this.sessionUrl}?${params.toString()}`;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
