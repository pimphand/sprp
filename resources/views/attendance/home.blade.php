<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Beranda Kehadiran</h2>
    </x-slot>

    <div class="space-y-6">
        @php
            $formatGtkName = function ($emp, $fallback = '-') {
                if (!$emp) {
                    return $fallback;
                }
                $prefix = trim((string) ($emp->title_prefix ?? ''));
                $suffix = trim((string) ($emp->title_suffix ?? ''));
                $name = trim(($prefix ? $prefix.' ' : '').($emp->full_name ?? ''));
                if ($suffix !== '') {
                    $name = trim($name.' , '.$suffix);
                    $name = str_replace(' ,', ',', $name);
                }
                return $name !== '' ? $name : $fallback;
            };
            $groupScheduleDetails = function (array $details) {
                $toMinutes = function (?string $time) {
                    $time = trim((string) $time);
                    if ($time === '') {
                        return null;
                    }
                    $parts = explode(':', $time);
                    if (\count($parts) < 2) {
                        return null;
                    }
                    $hour = (int) $parts[0];
                    $minute = (int) $parts[1];
                    return ($hour * 60) + $minute;
                };

                $groups = [];
                foreach ($details as $detail) {
                    $subject = trim((string) ($detail['subject'] ?? '-'));
                    $class = trim((string) ($detail['class'] ?? '-'));
                    $key = $subject.'||'.$class;

                    $start = $detail['start'] ?? null;
                    $end = $detail['end'] ?? null;
                    $startMin = $toMinutes($start);
                    $endMax = $toMinutes($end);
                    $room = trim((string) ($detail['room'] ?? ''));
                    $status = $detail['attendance_status'] ?? null;

                    if (!isset($groups[$key])) {
                        $groups[$key] = [
                            'subject' => $subject !== '' ? $subject : '-',
                            'class' => $class !== '' ? $class : '-',
                            'start' => $start,
                            'end' => $end,
                            'start_min' => $startMin,
                            'end_max' => $endMax,
                            'rooms' => [],
                            'attendance_all_checked' => true,
                            'count' => 0,
                        ];
                    }

                    $groups[$key]['count']++;
                    if ($startMin !== null && ($groups[$key]['start_min'] === null || $startMin < $groups[$key]['start_min'])) {
                        $groups[$key]['start_min'] = $startMin;
                        $groups[$key]['start'] = $start;
                    }
                    if ($endMax !== null && ($groups[$key]['end_max'] === null || $endMax > $groups[$key]['end_max'])) {
                        $groups[$key]['end_max'] = $endMax;
                        $groups[$key]['end'] = $end;
                    }
                    if ($room !== '') {
                        $groups[$key]['rooms'][$room] = true;
                    }
                    if ($status !== 'checked') {
                        $groups[$key]['attendance_all_checked'] = false;
                    }
                }

                foreach ($groups as $key => $group) {
                    $groups[$key]['rooms'] = array_keys($group['rooms']);
                }

                return array_values($groups);
            };
            $maxDate = now()->toDateString();
        @endphp
        <div class="flex flex-col gap-2 text-sm text-gray-700 sm:flex-row sm:flex-wrap sm:items-center">
            <span class="rounded bg-gray-100 px-3 py-1 font-semibold">Tanggal: {{ \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM Y') }}</span>
            <span class="rounded bg-indigo-50 px-3 py-1 text-indigo-700">Sekolah: {{ $school->name }}</span>
            <form method="GET" action="{{ route('attendance.home') }}" class="flex flex-col gap-2 rounded bg-white px-3 py-2 shadow-sm border border-gray-200 sm:flex-row sm:items-center">
                <label class="text-xs font-semibold text-gray-500">Pilih tanggal</label>
                <input type="date"
                       name="date"
                       value="{{ $date }}"
                       max="{{ $maxDate }}"
                       onchange="this.form.submit()"
                       class="text-xs border-gray-200 rounded w-full sm:w-auto">
            </form>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b">
                <div>
                    <div class="text-lg font-semibold text-gray-900">Kehadiran GTK</div>
                    <div class="text-sm text-gray-600">Guru tampil sesuai jadwal, TU/pegawai lain sesuai jam GTK.</div>
                </div>
            </div>
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">GTK</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Mode</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Jam Datang</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Jam Pulang</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Check-in</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Check-out</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    @forelse($employeeRows as $row)
    @php
        $emp = $row['employee'];
        $expected = $row['expected'];
        $isTeacher = !empty($row['is_teacher']);
        $scheduleDetails = $row['schedule_details'] ?? [];
        $hasScheduleDetails = !empty($scheduleDetails);
        $showScheduleToggle = $isTeacher || $hasScheduleDetails;
        $roleLabel = $isTeacher ? 'Guru' : 'Mengajar';
    @endphp
    <tbody class="divide-y divide-gray-100" @if($showScheduleToggle) x-data="{ open: false }" @endif>
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 text-sm text-gray-800">
                @if($showScheduleToggle)
                    <button type="button" class="inline-flex items-center gap-2 text-left" @click="open = !open">
                        <span class="font-semibold">{{ $row['display_name'] ?? $formatGtkName($emp) }}</span>
                        <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700">{{ $roleLabel }}</span>
                        <svg class="h-4 w-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                @else
                    <span class="font-semibold">{{ $row['display_name'] ?? $formatGtkName($emp) }}</span>
                @endif
            </td>
            <td class="px-4 py-2 text-sm uppercase text-gray-600">{{ strtoupper($expected['mode'] ?? '-') }}</td>
            <td class="px-4 py-2 text-sm text-gray-800">{{ $expected['start'] ?? '-' }}</td>
            <td class="px-4 py-2 text-sm text-gray-800">{{ $expected['end'] ?? '-' }}</td>
            <td class="px-4 py-2 text-sm text-gray-800">{{ optional($row['checkin']?->recorded_at)->format('H:i') ?? '-' }}</td>
            <td class="px-4 py-2 text-sm text-gray-800">{{ optional($row['checkout']?->recorded_at)->format('H:i') ?? '-' }}</td>
            <td class="px-4 py-2 text-sm font-semibold {{ $row['status'] === 'Tanpa Keterangan' ? 'text-red-600' : 'text-gray-800' }}">{{ $row['status'] }}</td>
        </tr>
        @if($showScheduleToggle)
            <tr x-show="open" x-cloak>
                <td colspan="7" class="bg-gray-50 px-4 py-3 text-sm text-gray-700">
                    <div class="text-xs font-semibold text-gray-600">Jadwal Mengajar</div>
                    @if($hasScheduleDetails)
                        @php
                            $groupedScheduleDetails = $groupScheduleDetails($scheduleDetails);
                        @endphp
                        <div class="mt-2 grid gap-2 md:grid-cols-2 lg:grid-cols-3">
                            @foreach ($groupedScheduleDetails as $detail)
                                <div class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs">
                                    <div class="font-semibold text-gray-700">{{ $detail['subject'] ?? '-' }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $detail['class'] ?? '-' }}</div>
                                    <div class="mt-1 text-[11px] text-gray-600">
                                        {{ $detail['start'] ?? '-' }} - {{ $detail['end'] ?? '-' }}
                                        @if(($detail['count'] ?? 0) > 1)
                                            <span class="text-[10px] text-gray-500">({{ $detail['count'] }} JP)</span>
                                        @endif
                                    </div>
                                    @php
                                        $rooms = $detail['rooms'] ?? [];
                                    @endphp
                                    @if(\count($rooms) === 1)
                                        <div class="text-[11px] text-gray-500">Ruang: {{ $rooms[0] }}</div>
                                    @endif
                                    @php
                                        $attendanceStatus = ($detail['attendance_all_checked'] ?? false) ? 'checked' : 'missing';
                                    @endphp
                                    @if($attendanceStatus === 'checked')
                                        <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-[10px] font-semibold text-green-700">
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Absen
                                        </span>
                                    @else
                                        <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-700">
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Tidak Absen
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-2 text-xs text-gray-500">Belum ada jadwal mengajar di hari ini.</div>
                    @endif
                </td>
            </tr>
        @endif
    </tbody>
@empty
    <tbody>
        <tr>
            <td colspan="7" class="px-4 py-4 text-center text-sm text-gray-600">{{ $gtkMessage ?? 'Belum ada GTK dengan jadwal hari ini.' }}</td>
        </tr>
    </tbody>
@endforelse
                </table>
            </div>
            <div class="md:hidden divide-y">
                @forelse($employeeRows as $row)
                    @php
                        $emp = $row['employee'];
                        $expected = $row['expected'];
                        $isTeacher = !empty($row['is_teacher']);
                        $scheduleDetails = $row['schedule_details'] ?? [];
                        $hasScheduleDetails = !empty($scheduleDetails);
                        $showScheduleToggle = $isTeacher || $hasScheduleDetails;
                        $roleLabel = $isTeacher ? 'Guru' : 'Mengajar';
                        $statusClass = $row['status'] === 'Tanpa Keterangan' ? 'text-red-600' : 'text-gray-800';
                    @endphp
                    <div class="p-3 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-semibold text-gray-800">{{ $row['display_name'] ?? $formatGtkName($emp) }}</div>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                    @if($showScheduleToggle)
                                        <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700">{{ $roleLabel }}</span>
                                    @endif
                                    <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-600">Mode: {{ strtoupper($expected['mode'] ?? '-') }}</span>
                                </div>
                            </div>
                            <div class="text-xs font-semibold {{ $statusClass }}">{{ $row['status'] }}</div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs text-gray-600">
                            <div>Datang: <span class="font-semibold text-gray-800">{{ $expected['start'] ?? '-' }}</span></div>
                            <div>Pulang: <span class="font-semibold text-gray-800">{{ $expected['end'] ?? '-' }}</span></div>
                            <div>Check-in: <span class="font-semibold text-gray-800">{{ optional($row['checkin']?->recorded_at)->format('H:i') ?? '-' }}</span></div>
                            <div>Check-out: <span class="font-semibold text-gray-800">{{ optional($row['checkout']?->recorded_at)->format('H:i') ?? '-' }}</span></div>
                        </div>
                        @if($showScheduleToggle)
                            <details class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2">
                                <summary class="cursor-pointer text-xs font-semibold text-gray-600">Jadwal Mengajar</summary>
                                @if($hasScheduleDetails)
                                    @php
                                        $groupedScheduleDetails = $groupScheduleDetails($scheduleDetails);
                                    @endphp
                                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                        @foreach ($groupedScheduleDetails as $detail)
                                            <div class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs">
                                                <div class="font-semibold text-gray-700">{{ $detail['subject'] ?? '-' }}</div>
                                                <div class="text-[11px] text-gray-500">{{ $detail['class'] ?? '-' }}</div>
                                                <div class="mt-1 text-[11px] text-gray-600">
                                                    {{ $detail['start'] ?? '-' }} - {{ $detail['end'] ?? '-' }}
                                                    @if(($detail['count'] ?? 0) > 1)
                                                        <span class="text-[10px] text-gray-500">({{ $detail['count'] }} JP)</span>
                                                    @endif
                                                </div>
                                                @php
                                                    $rooms = $detail['rooms'] ?? [];
                                                @endphp
                                                @if(\count($rooms) === 1)
                                                    <div class="text-[11px] text-gray-500">Ruang: {{ $rooms[0] }}</div>
                                                @endif
                                                @php
                                                    $attendanceStatus = ($detail['attendance_all_checked'] ?? false) ? 'checked' : 'missing';
                                                @endphp
                                                @if($attendanceStatus === 'checked')
                                                    <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-[10px] font-semibold text-green-700">
                                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Absen
                                                    </span>
                                                @else
                                                    <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-700">
                                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                        Tidak Absen
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="mt-2 text-xs text-gray-500">Belum ada jadwal mengajar di hari ini.</div>
                                @endif
                            </details>
                        @endif
                    </div>
                @empty
                    <div class="px-4 py-4 text-center text-sm text-gray-600">{{ $gtkMessage ?? 'Belum ada GTK dengan jadwal hari ini.' }}</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-4 py-3 border-b">
                <div class="text-lg font-semibold text-gray-900">Ringkasan Ketidakhadiran Siswa per Kelas</div>
                <div class="text-sm text-gray-600">Status: S (Sakit), I (Izin), TK (Tanpa Keterangan), T (Terlambat), D (Dispensasi)</div>
            </div>
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Kelas</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">S</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">I</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">TK</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">T</th>
                            <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">D</th>
                        </tr>
                    </thead>
                    @forelse($studentSummary as $row)
                        @php
                            $absentStudents = $row['absent_students'] ?? [];
                        @endphp
                        <tbody class="divide-y divide-gray-100" x-data="{ open: false }">
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-800">
                                    <button type="button" class="inline-flex items-center gap-2" @click="open = !open">
                                        <span class="font-semibold">{{ $row['class']->name }}</span>
                                        @if (!empty($row['day_off']))
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Libur</span>
                                        @endif
                                        <svg class="h-4 w-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                </td>
                                <td class="px-4 py-2 text-center text-sm text-gray-800">{{ $row['counts']['S'] }}</td>
                                <td class="px-4 py-2 text-center text-sm text-gray-800">{{ $row['counts']['I'] }}</td>
                                <td class="px-4 py-2 text-center text-sm text-gray-800">{{ $row['counts']['TK'] }}</td>
                                <td class="px-4 py-2 text-center text-sm text-gray-800">{{ $row['counts']['T'] }}</td>
                                <td class="px-4 py-2 text-center text-sm text-gray-800">{{ $row['counts']['D'] }}</td>
                            </tr>
                            <tr x-show="open" x-cloak>
                                <td colspan="6" class="bg-gray-50 px-4 py-3 text-sm text-gray-700">
                                    @if (!empty($row['day_off']))
                                        <div class="text-xs text-gray-500">Hari libur. Tidak ada ketidakhadiran.</div>
                                    @elseif (empty($absentStudents))
                                        <div class="text-xs text-gray-500">Semua siswa hadir.</div>
                                    @else
                                        <div class="grid gap-2 md:grid-cols-2 lg:grid-cols-3">
                                            @foreach ($absentStudents as $student)
                                                <div class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs">
                                                    <div class="font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</div>
                                                    <div class="text-[11px] text-gray-500">{{ $student['nis'] ?? $student['nisn'] ?? '' }}</div>
                                                    <div class="mt-1 text-[11px] font-semibold text-rose-600">Status: {{ $student['status'] ?? '-' }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tbody>
                            <tr>
                                <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-600">Belum ada data kelas.</td>
                            </tr>
                        </tbody>
                    @endforelse
                </table>
            </div>
            <div class="md:hidden divide-y">
                @forelse($studentSummary as $row)
                    @php
                        $absentStudents = $row['absent_students'] ?? [];
                    @endphp
                    <div class="p-3 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="text-sm font-semibold text-gray-800">{{ $row['class']->name }}</div>
                            @if (!empty($row['day_off']))
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Libur</span>
                            @endif
                        </div>
                        <div class="grid grid-cols-3 gap-2 text-xs text-gray-600">
                            <div class="rounded bg-gray-50 px-2 py-1 text-center">
                                <div class="text-[10px] text-gray-500">S</div>
                                <div class="font-semibold text-gray-800">{{ $row['counts']['S'] }}</div>
                            </div>
                            <div class="rounded bg-gray-50 px-2 py-1 text-center">
                                <div class="text-[10px] text-gray-500">I</div>
                                <div class="font-semibold text-gray-800">{{ $row['counts']['I'] }}</div>
                            </div>
                            <div class="rounded bg-gray-50 px-2 py-1 text-center">
                                <div class="text-[10px] text-gray-500">TK</div>
                                <div class="font-semibold text-gray-800">{{ $row['counts']['TK'] }}</div>
                            </div>
                            <div class="rounded bg-gray-50 px-2 py-1 text-center">
                                <div class="text-[10px] text-gray-500">T</div>
                                <div class="font-semibold text-gray-800">{{ $row['counts']['T'] }}</div>
                            </div>
                            <div class="rounded bg-gray-50 px-2 py-1 text-center">
                                <div class="text-[10px] text-gray-500">D</div>
                                <div class="font-semibold text-gray-800">{{ $row['counts']['D'] }}</div>
                            </div>
                        </div>
                        <details class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2">
                            <summary class="cursor-pointer text-xs font-semibold text-gray-600">Detail ketidakhadiran</summary>
                            <div class="mt-2 text-xs text-gray-700">
                                @if (!empty($row['day_off']))
                                    <div class="text-xs text-gray-500">Hari libur. Tidak ada ketidakhadiran.</div>
                                @elseif (empty($absentStudents))
                                    <div class="text-xs text-gray-500">Semua siswa hadir.</div>
                                @else
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        @foreach ($absentStudents as $student)
                                            <div class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs">
                                                <div class="font-semibold text-gray-700">{{ $student['name'] ?? '-' }}</div>
                                                <div class="text-[11px] text-gray-500">{{ $student['nis'] ?? $student['nisn'] ?? '' }}</div>
                                                <div class="mt-1 text-[11px] font-semibold text-rose-600">Status: {{ $student['status'] ?? '-' }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </details>
                    </div>
                @empty
                    <div class="px-4 py-4 text-center text-sm text-gray-600">Belum ada data kelas.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>


