<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold">Setting Absensi GTK</h2>
                <p class="text-sm text-gray-600">Ringkasan hari kerja dan jam hadir tiap GTK. Klik baris untuk atur detail per hari.</p>
            </div>
            <form method="POST" action="{{ route('admin.attendance.employee-settings.bulk') }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <select name="mode" class="rounded border-gray-300 text-sm">
                    <option value="manual">Set Manual</option>
                    <option value="schedule">Ikuti Jadwal Pelajaran</option>
                </select>
                <input type="time" name="check_in_time" class="rounded border-gray-300 text-sm" placeholder="Masuk">
                <input type="time" name="check_out_time" class="rounded border-gray-300 text-sm" placeholder="Pulang">
                <button class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Terapkan Massal</button>
            </form>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="bg-white shadow rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">GTK</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Ringkasan Hari Kerja</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Jadwal Per Hari</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($summary as $row)
                            @php
                                $emp = $row['employee'];
                                $days = $row['days'];
                                $workdays = $days->filter(fn($d)=>$d['mode']!=='off')->pluck('weekday')->map(fn($d)=>['','Sen','Sel','Rab','Kam','Jum','Sab','Min'][$d])->implode(', ');
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-semibold text-gray-900">
                                    <div>{{ $emp->full_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $emp->position }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-800">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($days as $d)
                                            @if($d['mode'] !== 'off')
                                                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-1 text-xs text-indigo-700">
                                                    {{ ['','Sen','Sel','Rab','Kam','Jum','Sab','Min'][$d['weekday']] }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">Hari aktif: {{ $workdays ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-800">
                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                                        @foreach($days as $d)
                                            <div class="rounded-lg border border-gray-100 bg-gray-50 p-2">
                                                <div class="text-xs font-semibold text-gray-700">{{ ['','Sen','Sel','Rab','Kam','Jum','Sab','Min'][$d['weekday']] }}</div>
                                                @if($d['mode'] === 'off')
                                                    <div class="text-xs text-rose-600 font-semibold">Libur</div>
                                                @elseif($d['mode'] === 'schedule')
                                                    <div class="text-xs text-emerald-700 font-semibold">Jadwal Pelajaran</div>
                                                    <div class="text-xs text-gray-700">{{ $d['start'] ?? '—' }} - {{ $d['end'] ?? '—' }}</div>
                                                @else
                                                    <div class="text-xs text-gray-700">{{ $d['start'] ?? '—' }} - {{ $d['end'] ?? '—' }}</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <a href="{{ route('admin.attendance.employee-settings.show', $emp) }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-2 text-white text-sm font-semibold hover:bg-indigo-700">Atur Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
