<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold">Pengaturan Detail Kehadiran</h2>
                <p class="text-sm text-gray-600">{{ $employee->full_name }} • {{ $employee->position }}</p>
            </div>
            <a href="{{ route('admin.attendance.employee-settings.index') }}" class="rounded bg-gray-100 px-3 py-2 text-sm text-gray-700 hover:bg-gray-200">Kembali</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.attendance.employee-settings.days.update', $employee) }}" class="bg-white shadow rounded-xl overflow-hidden">
            @csrf
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Hari</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Mode</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Jam Masuk</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Jam Pulang</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Pratinjau</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($days as $d)
                            @php
                                $weekday = $d['weekday'];
                                $setting = $daySettings[$weekday] ?? null;
                                $mode = old("days.$weekday.mode", $setting?->mode ?? $d['mode']);
                                $startVal = old("days.$weekday.check_in_time", $setting?->check_in_time?->format('H:i') ?: $d['start']);
                                $endVal = old("days.$weekday.check_out_time", $setting?->check_out_time?->format('H:i') ?: $d['end']);
                                $schedule = $weekSchedule[$weekday] ?? null;
                                $scheduleStart = $schedule['start'] ?? '';
                                $scheduleEnd = $schedule['end'] ?? '';
                            @endphp
                            <tr class="hover:bg-gray-50" x-data="{mode:'{{ $mode }}', schedIn:'{{ $scheduleStart }}', schedOut:'{{ $scheduleEnd }}'}">
                                <td class="px-4 py-3 text-sm font-semibold text-gray-800">{{ ['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'][$weekday] }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800">
                                    <select name="days[{{ $weekday }}][mode]" x-model="mode" class="rounded border-gray-300 text-sm">
                                        <option value="manual">Manual</option>
                                        <option value="schedule">Jadwal Pelajaran</option>
                                        <option value="off">Tidak Bertugas</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-800">
                                    <input type="time" name="days[{{ $weekday }}][check_in_time]" x-ref="checkIn" x-bind:disabled="mode !== 'manual'" value="{{ $startVal }}" class="rounded border-gray-300 text-sm">
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-800">
                                    <input type="time" name="days[{{ $weekday }}][check_out_time]" x-ref="checkOut" x-bind:disabled="mode !== 'manual'" value="{{ $endVal }}" class="rounded border-gray-300 text-sm">
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-700">
                                    @if($mode === 'off')
                                        <span class="text-rose-600 font-semibold">Libur</span>
                                    @elseif($mode === 'schedule')
                                        <span class="text-emerald-700 font-semibold">Ikuti Jadwal</span>
                                        <div class="text-xs text-gray-600">Pratinjau: {{ $d['start'] ?? '—' }} - {{ $d['end'] ?? '—' }}</div>
                                    @else
                                        <div class="text-xs text-gray-600">Pratinjau: {{ $startVal }} - {{ $endVal }}</div>
                                    @endif
                                    @if($isTeacher && $schedule)
                                        <div class="mt-2 space-y-1">
                                            <button type="button"
                                                    class="text-xs font-semibold text-indigo-700 hover:text-indigo-900"
                                                    @click="if (schedIn && schedOut) { mode = 'manual'; $refs.checkIn.value = schedIn; $refs.checkOut.value = schedOut; }">
                                                Gunakan Jadwal Aktif
                                            </button>
                                            <div class="text-[11px] text-gray-500">Jadwal aktif: {{ $scheduleStart }} - {{ $scheduleEnd }}</div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between px-4 py-3 bg-gray-50">
                <p class="text-sm text-gray-600">Mode Jadwal Pelajaran hanya berlaku jika GTK bertipe guru.</p>
                <button class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Pengaturan Harian</button>
            </div>
        </form>
    </div>
</x-app-layout>
