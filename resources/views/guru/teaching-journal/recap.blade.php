<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500 font-bold">Teaching Mode</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rekap Presensi & Penilaian</h2>
                <p class="text-xs text-gray-500">Tahun Ajaran: {{ $activeYear->name ?? 'Aktif' }}</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">Guru Aktif</span>
        </div>
    </x-slot>

    @php
        $statusMap = [
            'hadir' => 'H',
            'sakit' => 'S',
            'izin' => 'I',
            'alpa' => 'A',
        ];
        $formatScore = function ($value) {
            if ($value === null || $value === '') {
                return '-';
            }
            $formatted = number_format((float) $value, 1, '.', '');
            return rtrim(rtrim($formatted, '0'), '.');
        };
        $recapRouteName = $recapRoute ?? 'teaching-journal.recap';
        $activeTab = $activeTab ?? 'attendance';
        $dailyDateValue = $dailyDate ?? now()->toDateString();
        $selectedClassId = $selectedClassId ?? null;
        $dailyToggleParams = array_filter([
            'class_id' => $selectedClassId,
            'class_subject_id' => $selectedClassSubject?->id ?? null,
            'daily_class_id' => $dailySelectedClass?->id ?? null,
            'daily_date' => $dailyDateValue,
        ], fn($value) => $value !== null && $value !== '');
    @endphp

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-emerald-50 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur rounded-3xl shadow-xl border border-white/60 p-6 sm:p-8">
                @if (!empty($showDailyAttendance))
                    <div class="mb-5 flex flex-wrap items-center gap-2">
                        <a href="{{ route($recapRouteName, array_merge($dailyToggleParams, ['tab' => 'attendance'])) }}"
                           class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold transition {{ empty($showDailyPanel) ? 'bg-indigo-600 text-white shadow' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                            Rekap Mapel
                        </a>
                        <a href="{{ route($recapRouteName, array_merge($dailyToggleParams, ['tab' => 'daily'])) }}"
                           class="inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold transition {{ !empty($showDailyPanel) ? 'bg-indigo-600 text-white shadow' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                            Presensi Harian
                        </a>
                    </div>
                @endif

                @if (empty($showDailyPanel))
                    <form id="recapForm" method="GET" action="{{ route($recapRouteName) }}" class="bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                        <div class="flex flex-wrap items-end gap-4">
                            <div class="flex-1 min-w-[200px]">
                                <label class="text-xs font-semibold text-gray-600">Pilih Kelas</label>
                                <select name="class_id"
                                        onchange="document.getElementById('recapForm').submit()"
                                        class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="">Pilih kelas...</option>
                                    @foreach ($classOptions as $classOption)
                                        <option value="{{ $classOption->id }}" @selected($selectedClassId && (int) $selectedClassId === (int) $classOption->id)>
                                            {{ $classOption->name ?? 'Kelas' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1 min-w-[220px]">
                                <label class="text-xs font-semibold text-gray-600">Pilih Mapel</label>
                                <select name="class_subject_id"
                                        onchange="document.getElementById('recapForm').submit()"
                                        @disabled(!$selectedClassId)
                                        class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm disabled:bg-gray-100">
                                    <option value="">Pilih mapel...</option>
                                    @foreach ($filteredClassSubjects as $classSubject)
                                        <option value="{{ $classSubject->id }}" @selected($selectedClassSubject && $selectedClassSubject->id === $classSubject->id)>
                                            {{ $classSubject->subject?->name ?? 'Mapel' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        @if (!empty($showDailyAttendance))
                            <input type="hidden" name="daily_class_id" value="{{ $dailySelectedClass?->id ?? '' }}">
                            <input type="hidden" name="daily_date" value="{{ $dailyDateValue }}">
                        @endif
                        @if ($selectedClassSubject)
                            <div class="mt-4 text-sm text-gray-600">
                                <span class="font-semibold text-gray-800">
                                    {{ $selectedClassSubject->studentClass?->name ?? '-' }} - {{ $selectedClassSubject->subject?->name ?? '-' }}
                                </span>
                                <span class="mx-2 text-gray-300">|</span>
                                <span>Guru: {{ $selectedClassSubject->teacher?->full_name ?? 'Guru' }}</span>
                            </div>
                        @elseif ($selectedClassId)
                            <div class="mt-4 text-sm text-gray-500">Pilih mapel untuk melihat rekap.</div>
                        @endif
                    </form>
                @endif

                @if (!empty($showDailyPanel))
                    <div class="mt-6 bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wide">Presensi Harian</h3>
                            <span class="text-xs text-gray-400">Per kelas dan jadwal</span>
                        </div>

                        <form id="dailyForm" method="GET" action="{{ route($recapRouteName) }}" class="mt-4 rounded-2xl border border-gray-200 bg-gray-50 p-4">
                            <input type="hidden" name="tab" value="daily">
                            @if ($selectedClassSubject)
                                <input type="hidden" name="class_subject_id" value="{{ $selectedClassSubject->id }}">
                            @endif
                            @if ($selectedClassId)
                                <input type="hidden" name="class_id" value="{{ $selectedClassId }}">
                            @endif
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="text-xs font-semibold text-gray-600">Pilih Kelas</label>
                                    <select name="daily_class_id"
                                            onchange="document.getElementById('dailyForm').submit()"
                                            class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="">Pilih kelas...</option>
                                        @foreach ($dailyClasses as $dailyClass)
                                            <option value="{{ $dailyClass->id }}" @selected($dailySelectedClass && $dailySelectedClass->id === $dailyClass->id)>
                                                {{ $dailyClass->name ?? 'Kelas' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-600">Tanggal</label>
                                    <input type="date"
                                           name="daily_date"
                                           value="{{ $dailyDateValue }}"
                                           onchange="document.getElementById('dailyForm').submit()"
                                           class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                            </div>
                        </form>

                        @if ($dailyMessage)
                            <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                {{ $dailyMessage }}
                            </div>
                        @elseif ($dailyEntries->isEmpty())
                            <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                Belum ada data presensi harian untuk kelas ini.
                            </div>
                        @else
                            <div class="mt-4 text-sm text-gray-600">
                                <span class="font-semibold text-gray-800">{{ $dailySelectedClass?->name ?? '-' }}</span>
                                <span class="mx-2 text-gray-300">|</span>
                                <span>{{ \Carbon\Carbon::parse($dailyDateValue)->isoFormat('D MMMM YYYY') }}</span>
                            </div>
                            <div class="mt-4 space-y-3 md:hidden">
                                @foreach ($dailyStudents as $index => $student)
                                    <div class="rounded-2xl border border-gray-200 bg-white p-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-[10px] uppercase text-gray-400">Siswa #{{ $index + 1 }}</div>
                                                <div class="text-sm font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</div>
                                            </div>
                                            <div class="text-[10px] text-gray-400">{{ $student['nis'] ?? $student['nisn'] ?? '' }}</div>
                                        </div>
                                        <div class="mt-3 flex gap-2 overflow-x-auto pb-1">
                                            @foreach ($dailyEntries as $entry)
                                                @php
                                                    $rawStatus = strtolower((string) ($dailyAttendance[$entry['id']][$student['id']] ?? ''));
                                                    $statusLabel = $statusMap[$rawStatus] ?? '-';
                                                @endphp
                                                <div class="min-w-[130px] rounded-xl border border-gray-200 bg-gray-50 px-2 py-2 text-center">
                                                    <div class="text-[10px] text-gray-500">{{ $entry['time_label'] ?? '-' }}</div>
                                                    <div class="text-[10px] font-semibold text-indigo-600">{{ $entry['subject_name'] ?? '-' }}</div>
                                                    <div class="text-[10px] text-gray-500">{{ $entry['teacher_name'] ?? '-' }}</div>
                                                    <div class="mt-1 text-sm font-semibold text-gray-700">{{ $statusLabel }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 hidden md:block overflow-x-auto rounded-2xl border border-gray-200 bg-white">
                                <table class="min-w-full text-xs">
                                    <thead class="bg-gray-50 text-gray-600">
                                        <tr>
                                            <th class="px-3 py-3 text-left">No</th>
                                            <th class="px-3 py-3 text-left">Siswa</th>
                                            @foreach ($dailyEntries as $entry)
                                                <th class="px-3 py-2 text-center min-w-[140px]">
                                                    <div class="text-[11px] font-semibold">{{ $entry['time_label'] ?? '-' }}</div>
                                                    <div class="text-[10px] text-gray-500">{{ $entry['subject_name'] ?? '-' }}</div>
                                                    <div class="text-[10px] text-indigo-600">{{ $entry['teacher_name'] ?? '-' }}</div>
                                                    @if (!empty($entry['module_title']))
                                                        <div class="text-[10px] text-emerald-600">{{ $entry['module_title'] }}</div>
                                                    @endif
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($dailyStudents as $index => $student)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-3 py-2 text-gray-500">{{ $index + 1 }}</td>
                                                <td class="px-3 py-2 font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</td>
                                                @foreach ($dailyEntries as $entry)
                                                    @php
                                                        $rawStatus = strtolower((string) ($dailyAttendance[$entry['id']][$student['id']] ?? ''));
                                                        $statusLabel = $statusMap[$rawStatus] ?? '-';
                                                    @endphp
                                                    <td class="px-3 py-2 text-center font-semibold text-gray-700">{{ $statusLabel }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        @if (!empty($dailySummary))
                                            <tr class="bg-gray-50">
                                                <td class="px-3 py-2 font-semibold text-gray-600" colspan="2">Rekap</td>
                                                @foreach ($dailyEntries as $entry)
                                                    @php
                                                        $summary = $dailySummary[$entry['id']] ?? ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];
                                                    @endphp
                                                    <td class="px-3 py-2 text-[10px] text-gray-600">
                                                        H:{{ $summary['hadir'] ?? 0 }} S:{{ $summary['sakit'] ?? 0 }} I:{{ $summary['izin'] ?? 0 }} A:{{ $summary['alpa'] ?? 0 }}
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 text-xs text-gray-500">
                                Keterangan: H = Hadir, S = Sakit, I = Izin, A = Alpa.
                            </div>
                        @endif
                    </div>
                @endif

                @if (empty($showDailyPanel))
                    @if (!$selectedClassSubject && empty($showDailyAttendance))
                        <div class="mt-6 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                            Pilih kelas dan mapel terlebih dahulu untuk melihat rekap presensi dan penilaian.
                        </div>
                    @else
                        <div class="mt-6 space-y-6" x-data="{ activeTab: '{{ $activeTab }}' }">
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="button"
                                    @click="activeTab = 'attendance'"
                                    :class="activeTab === 'attendance' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200'"
                                    class="px-4 py-2 rounded-full text-xs font-semibold transition">
                                Rekap Presensi
                            </button>
                            <button type="button"
                                    @click="activeTab = 'scores'"
                                    :class="activeTab === 'scores' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200'"
                                    class="px-4 py-2 rounded-full text-xs font-semibold transition">
                                Rekap Nilai
                            </button>
                            <button type="button"
                                    @click="activeTab = 'tp_desc'"
                                    :class="activeTab === 'tp_desc' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200'"
                                    class="px-4 py-2 rounded-full text-xs font-semibold transition">
                                Deskripsi TP
                            </button>
                            <button type="button"
                                    @click="activeTab = 'subject_desc'"
                                    :class="activeTab === 'subject_desc' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200'"
                                    class="px-4 py-2 rounded-full text-xs font-semibold transition">
                                Deskripsi Mapel
                            </button>
                        </div>

                        <div x-show="activeTab === 'attendance'" x-cloak class="bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wide">Rekap Presensi</h3>
                                <span class="text-xs text-gray-400">Format: tanggal singkat + kode modul</span>
                            </div>

                            @if (!$selectedClassSubject)
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Pilih kelas dan mapel terlebih dahulu untuk melihat rekap presensi.
                                </div>
                            @elseif ($attendanceSessions->isEmpty())
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Belum ada presensi tersimpan untuk kelas ini.
                                </div>
                            @else
                                <div class="mt-4 space-y-3 md:hidden">
                                    @foreach ($students as $index => $student)
                                        <div class="rounded-2xl border border-gray-200 bg-white p-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-[10px] uppercase text-gray-400">Siswa #{{ $index + 1 }}</div>
                                                    <div class="text-sm font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</div>
                                                </div>
                                                <div class="text-[10px] text-gray-400">{{ $student['nis'] ?? $student['nisn'] ?? '' }}</div>
                                            </div>
                                            <div class="mt-3 flex gap-2 overflow-x-auto pb-1">
                                                @foreach ($attendanceSessions as $session)
                                                    @php
                                                        $rawStatus = strtolower((string) ($session['attendance'][$student['id']] ?? ''));
                                                        $statusLabel = $statusMap[$rawStatus] ?? '-';
                                                    @endphp
                                                    <div class="min-w-[92px] rounded-xl border border-gray-200 bg-gray-50 px-2 py-2 text-center">
                                                        <div class="text-[10px] text-gray-500">{{ $session['date_short'] ?? '-' }}</div>
                                                        <div class="text-[10px] font-semibold text-indigo-600">{{ $session['module_code'] ?? '-' }}</div>
                                                        <div class="mt-1 text-sm font-semibold text-gray-700">{{ $statusLabel }}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 hidden md:block overflow-x-auto rounded-2xl border border-gray-200 bg-white">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-gray-50 text-gray-600">
                                            <tr>
                                                <th class="px-3 py-3 text-left">No</th>
                                                <th class="px-3 py-3 text-left">Siswa</th>
                                                @foreach ($attendanceSessions as $session)
                                                    <th class="px-3 py-2 text-center">
                                                        <div class="text-[11px] font-semibold">{{ $session['date_short'] ?? '-' }}</div>
                                                        <div class="text-[10px] text-indigo-600">{{ $session['module_code'] ?? '-' }}</div>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach ($students as $index => $student)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="px-3 py-2 text-gray-500">{{ $index + 1 }}</td>
                                                    <td class="px-3 py-2 font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</td>
                                                    @foreach ($attendanceSessions as $session)
                                                        @php
                                                            $rawStatus = strtolower((string) ($session['attendance'][$student['id']] ?? ''));
                                                            $statusLabel = $statusMap[$rawStatus] ?? '-';
                                                        @endphp
                                                        <td class="px-3 py-2 text-center font-semibold text-gray-700">{{ $statusLabel }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if ($attendanceLegend->isNotEmpty())
                                    <div class="mt-3 text-xs text-gray-500">
                                        <div class="font-semibold text-gray-600">Keterangan kode modul:</div>
                                        <div class="mt-1 flex flex-wrap gap-3">
                                            @foreach ($attendanceLegend as $legend)
                                                <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-2 py-1">
                                                    <span class="font-semibold text-indigo-600">{{ $legend['code'] ?? '-' }}</span>
                                                    <span>{{ $legend['title'] ?? '-' }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div x-show="activeTab === 'scores'" x-cloak class="bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wide">Rekap Penilaian</h3>
                                <span class="text-xs text-gray-400">Formatif tidak ditampilkan</span>
                            </div>

                            @if (!$selectedClassSubject)
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Pilih kelas dan mapel terlebih dahulu untuk melihat rekap penilaian.
                                </div>
                            @elseif (empty($assessmentGroups))
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Belum ada penilaian sumatif tersimpan untuk kelas ini.
                                </div>
                            @else
                                <div class="mt-4 space-y-4 md:hidden">
                                    @foreach ($students as $index => $student)
                                        <div class="rounded-2xl border border-gray-200 bg-white p-4">
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <div class="text-[10px] uppercase text-gray-400">Siswa #{{ $index + 1 }}</div>
                                                    <div class="text-sm font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-[10px] uppercase text-gray-400">NA</div>
                                                    <div class="text-sm font-semibold text-indigo-600">
                                                        {{ $formatScore($finalScores[$student['id']] ?? null) }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 space-y-3">
                                                @foreach ($assessmentGroups as $group)
                                                    <div class="rounded-xl border border-gray-100 bg-gray-50 px-3 py-2">
                                                        <div class="text-[11px] font-semibold text-gray-600">{{ $group['date_short'] ?? '-' }}</div>
                                                        <div class="mt-2 grid grid-cols-3 gap-2 text-[11px]">
                                                            @foreach ($group['columns'] as $column)
                                                                @php
                                                                    $scoreValue = $scoresByStudent[$student['id']][$column['assessment_id']] ?? null;
                                                                @endphp
                                                                <div class="rounded-lg border border-gray-200 bg-white px-2 py-1 text-center">
                                                                    <div class="text-[10px] font-semibold text-indigo-600">{{ $column['code'] ?? '-' }}</div>
                                                                    <div class="text-xs text-gray-700">{{ $formatScore($scoreValue) }}</div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 hidden md:block overflow-x-auto rounded-2xl border border-gray-200 bg-white">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-gray-50 text-gray-600">
                                            <tr>
                                                <th class="px-3 py-3 text-left" rowspan="2">No</th>
                                                <th class="px-3 py-3 text-left" rowspan="2">Siswa</th>
                                                @foreach ($assessmentGroups as $group)
                                                    <th class="px-3 py-2 text-center" colspan="{{ count($group['columns']) }}">
                                                        {{ $group['date_short'] ?? '-' }}
                                                    </th>
                                                @endforeach
                                                <th class="px-3 py-3 text-center" rowspan="2">NA</th>
                                            </tr>
                                            <tr>
                                                @foreach ($assessmentGroups as $group)
                                                    @foreach ($group['columns'] as $column)
                                                        <th class="px-3 py-2 text-center font-semibold text-indigo-600">{{ $column['code'] ?? '-' }}</th>
                                                    @endforeach
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach ($students as $index => $student)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="px-3 py-2 text-gray-500">{{ $index + 1 }}</td>
                                                    <td class="px-3 py-2 font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</td>
                                                    @foreach ($assessmentGroups as $group)
                                                        @foreach ($group['columns'] as $column)
                                                            @php
                                                                $scoreValue = $scoresByStudent[$student['id']][$column['assessment_id']] ?? null;
                                                            @endphp
                                                            <td class="px-3 py-2 text-center text-gray-700">{{ $formatScore($scoreValue) }}</td>
                                                        @endforeach
                                                    @endforeach
                                                    <td class="px-3 py-2 text-center font-semibold text-indigo-700">
                                                        {{ $formatScore($finalScores[$student['id']] ?? null) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-3 text-xs text-gray-500 space-y-2">
                                    <div class="font-semibold text-gray-600">Keterangan kode penilaian:</div>
                                    <div class="flex flex-wrap gap-3">
                                        @foreach ($assessmentLegend as $legend)
                                            <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-2 py-1">
                                                <span class="font-semibold text-indigo-600">{{ $legend['code'] ?? '-' }}</span>
                                                <span>{{ $legend['date_short'] ?? '-' }} - {{ $legend['title'] ?? '-' }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                    <div>NA = Nilai akhir mapel (rerata bobot penilaian sumatif, remedial mengikuti strategi nilai).</div>
                                </div>
                            @endif
                        </div>

                        <div x-show="activeTab === 'tp_desc'" x-cloak class="bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wide">Deskripsi Nilai per TP</h3>
                                <span class="text-xs text-gray-400">Ringkasan capaian setiap pertemuan</span>
                            </div>

                            @if (!$selectedClassSubject)
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Pilih kelas dan mapel terlebih dahulu untuk melihat deskripsi TP.
                                </div>
                            @elseif ($tpDescriptionSessions->isEmpty())
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Belum ada deskripsi per TP untuk kelas ini.
                                </div>
                            @else
                                <div class="mt-4 space-y-3 md:hidden">
                                    @foreach ($students as $index => $student)
                                        <div class="rounded-2xl border border-gray-200 bg-white p-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-[10px] uppercase text-gray-400">Siswa #{{ $index + 1 }}</div>
                                                    <div class="text-sm font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</div>
                                                </div>
                                                <div class="text-[10px] text-gray-400">{{ $student['nis'] ?? $student['nisn'] ?? '' }}</div>
                                            </div>
                                            <div class="mt-3 space-y-2">
                                                @foreach ($tpDescriptionSessions as $session)
                                                    @php
                                                        $desc = $tpDescriptions[$student['id']][(string) ($session['id'] ?? '')] ?? null;
                                                    @endphp
                                                    <div class="rounded-xl border border-gray-100 bg-gray-50 px-3 py-2">
                                                        <div class="text-[10px] text-gray-500">
                                                            {{ $session['date_short'] ?? '-' }} · {{ $session['module_code'] ?? '-' }}
                                                        </div>
                                                        <div class="mt-1 text-xs text-gray-700">{{ $desc ?: '-' }}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 hidden md:block overflow-x-auto rounded-2xl border border-gray-200 bg-white">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-gray-50 text-gray-600">
                                            <tr>
                                                <th class="px-3 py-3 text-left">No</th>
                                                <th class="px-3 py-3 text-left">Siswa</th>
                                                @foreach ($tpDescriptionSessions as $session)
                                                    <th class="px-3 py-2 text-left min-w-[180px]">
                                                        <div class="text-[11px] font-semibold">{{ $session['date_short'] ?? '-' }}</div>
                                                        <div class="text-[10px] text-indigo-600">{{ $session['module_code'] ?? '-' }}</div>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach ($students as $index => $student)
                                                <tr class="hover:bg-gray-50 align-top">
                                                    <td class="px-3 py-2 text-gray-500">{{ $index + 1 }}</td>
                                                    <td class="px-3 py-2 font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</td>
                                                    @foreach ($tpDescriptionSessions as $session)
                                                        @php
                                                            $desc = $tpDescriptions[$student['id']][(string) ($session['id'] ?? '')] ?? null;
                                                        @endphp
                                                        <td class="px-3 py-2 text-gray-700 text-[11px] leading-relaxed">{{ $desc ?: '-' }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <div x-show="activeTab === 'subject_desc'" x-cloak class="bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wide">Deskripsi Nilai per Mapel</h3>
                                <span class="text-xs text-gray-400">Ringkasan akhir tiap modul</span>
                            </div>

                            @if (!$selectedClassSubject)
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Pilih kelas dan mapel terlebih dahulu untuk melihat deskripsi mapel.
                                </div>
                            @elseif ($subjectDescriptionMaterials->isEmpty())
                                <div class="mt-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                                    Belum ada deskripsi akhir untuk modul mapel ini.
                                </div>
                            @else
                                <div class="mt-4 space-y-3 md:hidden">
                                    @foreach ($students as $index => $student)
                                        <div class="rounded-2xl border border-gray-200 bg-white p-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-[10px] uppercase text-gray-400">Siswa #{{ $index + 1 }}</div>
                                                    <div class="text-sm font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</div>
                                                </div>
                                                <div class="text-[10px] text-gray-400">{{ $student['nis'] ?? $student['nisn'] ?? '' }}</div>
                                            </div>
                                            <div class="mt-3 space-y-2">
                                                @foreach ($subjectDescriptionMaterials as $material)
                                                    @php
                                                        $desc = $subjectDescriptions[$student['id']][(string) $material['id']] ?? null;
                                                    @endphp
                                                    <div class="rounded-xl border border-gray-100 bg-gray-50 px-3 py-2">
                                                        <div class="text-[10px] text-gray-500">
                                                            {{ $material['code'] ?? '-' }} · {{ $material['title'] ?? '-' }}
                                                        </div>
                                                        <div class="mt-1 text-xs text-gray-700">{{ $desc ?: '-' }}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 hidden md:block overflow-x-auto rounded-2xl border border-gray-200 bg-white">
                                    <table class="min-w-full text-xs">
                                        <thead class="bg-gray-50 text-gray-600">
                                            <tr>
                                                <th class="px-3 py-3 text-left">No</th>
                                                <th class="px-3 py-3 text-left">Siswa</th>
                                                @foreach ($subjectDescriptionMaterials as $material)
                                                    <th class="px-3 py-2 text-left min-w-[200px]">
                                                        <div class="text-[11px] font-semibold">{{ $material['code'] ?? '-' }}</div>
                                                        <div class="text-[10px] text-gray-500">{{ $material['title'] ?? '-' }}</div>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach ($students as $index => $student)
                                                <tr class="hover:bg-gray-50 align-top">
                                                    <td class="px-3 py-2 text-gray-500">{{ $index + 1 }}</td>
                                                    <td class="px-3 py-2 font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</td>
                                                    @foreach ($subjectDescriptionMaterials as $material)
                                                        @php
                                                            $desc = $subjectDescriptions[$student['id']][(string) $material['id']] ?? null;
                                                        @endphp
                                                        <td class="px-3 py-2 text-gray-700 text-[11px] leading-relaxed">{{ $desc ?: '-' }}</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
