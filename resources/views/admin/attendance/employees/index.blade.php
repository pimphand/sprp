<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Absensi GTK</h2>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif

        <form method="GET" class="flex flex-wrap items-center gap-2">
            <label class="text-sm text-gray-700">Tanggal</label>
            <input type="date" name="date" value="{{ $date }}" class="rounded border-gray-300">
            <button class="rounded bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Tampilkan</button>
        </form>

        <div class="overflow-x-auto bg-white shadow rounded-lg">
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
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Atur Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($rows as $row)
                        @php
                            $emp = $row['employee'];
                            $expected = $row['expected'];
                            $manual = $row['manual'];
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $emp->full_name }}</td>
                            <td class="px-4 py-2 text-sm text-gray-600 uppercase">{{ $expected['mode'] }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $expected['start'] ?? '—' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $expected['end'] ?? '—' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ optional($row['checkin']?->recorded_at)->format('H:i') ?? '—' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ optional($row['checkout']?->recorded_at)->format('H:i') ?? '—' }}</td>
                            <td class="px-4 py-2 text-sm font-semibold {{ $row['status'] === 'Tanpa Keterangan' ? 'text-red-600' : 'text-gray-800' }}">{{ $row['status'] }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800 space-y-2">
                                <form method="POST" action="{{ route('admin.attendance.employees.manual.store', $emp) }}" class="flex flex-col gap-2">
                                    @csrf
                                    <input type="hidden" name="date" value="{{ $date }}">
                                    <select name="status" class="rounded border-gray-300 text-sm">
                                        <option value="izin" @selected(optional($manual)->status === 'izin')>Izin</option>
                                        <option value="sakit" @selected(optional($manual)->status === 'sakit')>Sakit</option>
                                        <option value="tanpa_keterangan" @selected(optional($manual)->status === 'tanpa_keterangan')>Tanpa Keterangan</option>
                                        <option value="izin_terlambat" @selected(optional($manual)->status === 'izin_terlambat')>Izin Terlambat</option>
                                    </select>
                                    <input type="text" name="note" value="{{ old('note') }}" placeholder="Catatan (opsional)" class="rounded border-gray-300 text-sm">
                                    <button class="rounded bg-emerald-600 px-3 py-1 text-sm font-semibold text-white hover:bg-emerald-700">Simpan</button>
                                </form>
                                @if($manual)
                                    <form method="POST" action="{{ route('admin.attendance.employees.manual.destroy', $emp) }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="date" value="{{ $date }}">
                                        <button class="rounded bg-gray-200 px-3 py-1 text-xs text-gray-700 hover:bg-gray-300">Hapus Status</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
