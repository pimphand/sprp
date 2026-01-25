<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Permohonan Izin/Sakit GTK</h2>
            <a href="{{ route('admin.attendance.requests.recap') }}" class="text-sm text-indigo-700 hover:text-indigo-900">Lihat Rekap Bulanan</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <label class="text-sm text-gray-600">Status</label>
            <select name="status" class="rounded border-gray-300 text-sm">
                <option value="">Semua</option>
                <option value="pending" @selected($status === 'pending')>Menunggu</option>
                <option value="approved" @selected($status === 'approved')>Disetujui</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
            <button class="rounded bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Filter</button>
        </form>

        <div class="overflow-x-auto bg-white rounded-lg border shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">GTK</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Tanggal</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Jenis</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Alasan</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Lampiran</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600">Status</th>
                        <th class="px-3 py-2 text-right text-xs font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($requests as $req)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 text-sm text-gray-800">
                                <div class="font-semibold">{{ $req->employee?->full_name ?? 'GTK' }}</div>
                                <div class="text-xs text-gray-500">{{ $req->employee?->position }}</div>
                            </td>
                            <td class="px-3 py-2 text-sm text-gray-800">
                                {{ $req->start_date->format('d M Y') }} {{ $req->end_date ? ' - '.$req->end_date->format('d M Y') : '' }}
                            </td>
                            <td class="px-3 py-2 text-sm text-gray-800 capitalize">{{ $req->type }}</td>
                            <td class="px-3 py-2 text-sm text-gray-800">{{ $req->reason ?: 'Tanpa keterangan' }}</td>
                            <td class="px-3 py-2 text-sm">
                                @if($req->attachment_path)
                                    <a href="{{ asset('storage/'.$req->attachment_path) }}" target="_blank" class="text-indigo-700">Lihat</a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-sm">
                                <span class="rounded px-2 py-1 text-xs font-semibold
                                    {{ $req->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($req->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ strtoupper($req->status) }}
                                </span>
                                @if($req->handled_by_role)
                                    <div class="text-[11px] text-gray-600">oleh {{ $req->handled_by_role }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-sm text-right space-x-1">
                                @if($req->status === 'pending')
                                    <form method="POST" action="{{ route('admin.attendance.requests.approve', $req) }}" class="inline">
                                        @csrf
                                        <button class="rounded bg-emerald-600 px-2 py-1 text-xs text-white hover:bg-emerald-700">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.attendance.requests.reject', $req) }}" class="inline">
                                        @csrf
                                        <button class="rounded bg-rose-600 px-2 py-1 text-xs text-white hover:bg-rose-700">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-gray-500 text-xs">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-4 text-center text-sm text-gray-500">Belum ada permohonan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $requests->links() }}
        </div>
    </div>
</x-app-layout>
