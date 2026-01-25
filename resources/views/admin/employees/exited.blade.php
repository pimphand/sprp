<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight">Data GTK Keluar</h2>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">

            @if (session('success'))
                <div class="p-3 rounded border border-green-300 bg-green-50 text-green-700">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 rounded border border-red-300 bg-red-50 text-red-700">{{ session('error') }}</div>
            @endif
            
            <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form id="searchForm" method="GET" class="flex-grow">
                        <input id="searchInput" type="text" name="q" value="{{ $q }}" placeholder="Cari nama / NIK..." class="rounded-md border-gray-300 shadow-sm w-full md:w-auto">
                        <button type="submit" class="hidden">Cari</button>
                    </form>
                    <a href="{{ route('admin.employees.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                        ← Kembali ke Daftar GTK
                    </a>
                </div>
            </div>

            {{-- Tampilan Tabel untuk Desktop --}}
            <div class="hidden sm:block overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 text-left">Nama</th>
                            <th class="py-2 px-4 text-left">NIK</th>
                            <th class="py-2 px-4 text-left">Jabatan Terakhir</th>
                            <th class="py-2 px-4 text-left">Tanggal Keluar</th>
                            <th class="py-2 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($employments as $em)
                            @php
                                $emp = $em->employee;
                                $displayName = trim(($emp->title_prefix ? $emp->title_prefix.' ' : '').$emp->full_name.($emp->title_suffix ? ', '.$emp->title_suffix : ''));
                                $alreadyActiveHere = $emp->hasActiveEmployment(current_school_id());
                            @endphp
                            <tr class="border-b">
                                <td class="py-2 px-4">
                                    <div class="font-medium">{{ $displayName }}</div>
                                    <div class="text-xs text-gray-500">{{ $emp->gender === 'L' ? 'Laki-laki' : ($emp->gender === 'P' ? 'Perempuan' : '-') }}</div>
                                </td>
                                <td class="py-2 px-4">{{ $emp->nik ?? '—' }}</td>
                                <td class="py-2 px-4">{{ $em->position ?? '—' }}</td>
                                <td class="py-2 px-4">{{ optional($em->end_date)->format('d/m/Y') ?? '—' }}</td>
                                <td class="py-2 px-4 text-center">
                                    <form method="POST" action="{{ route('admin.employees.reenter', $emp) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        <input type="date" name="start_date" value="{{ now()->toDateString() }}" class="rounded border-gray-300 text-sm">
                                        @if($alreadyActiveHere)
                                            <button type="button" class="px-3 py-1.5 rounded bg-gray-300 text-gray-600 cursor-not-allowed text-sm" title="Sudah aktif di sekolah ini" disabled>
                                                Sudah Aktif
                                            </button>
                                        @else
                                            <button type="submit" class="px-3 py-1.5 rounded bg-emerald-600 text-white text-sm hover:bg-emerald-700">Masuk Kembali</button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-gray-500">Tidak ada data GTK keluar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Kartu untuk Mobile --}}
            <div class="sm:hidden grid grid-cols-1 gap-4">
                @forelse ($employments as $em)
                    @php
                        $emp = $em->employee;
                        $displayName = trim(($emp->title_prefix ? $emp->title_prefix.' ' : '').$emp->full_name.($emp->title_suffix ? ', '.$emp->title_suffix : ''));
                        $alreadyActiveHere = $emp->hasActiveEmployment(current_school_id());
                    @endphp
                    <div class="bg-white rounded-lg border p-4">
                        <div class="font-bold">{{ $displayName }}</div>
                        <div class="text-sm text-gray-600">NIK: {{ $emp->nik ?? '-' }}</div>

                        <div class="mt-2 text-sm space-y-1 border-t pt-2">
                            <div><strong>Jabatan Terakhir:</strong> {{ $em->position ?? '-' }}</div>
                            <div><strong>Tanggal Keluar:</strong> {{ optional($em->end_date)->format('d/m/Y') ?? '—' }}</div>
                        </div>

                        <div class="mt-3 border-t pt-3">
                            <form method="POST" action="{{ route('admin.employees.reenter', $emp) }}" class="flex items-center gap-2">
                                @csrf
                                <input type="date" name="start_date" value="{{ now()->toDateString() }}" class="rounded border-gray-300 text-sm w-full">
                                @if($alreadyActiveHere)
                                    <button type="button" class="w-full justify-center px-3 py-2 rounded bg-gray-300 text-gray-600 cursor-not-allowed text-sm" title="Sudah aktif di sekolah ini" disabled>
                                        Sudah Aktif
                                    </button>
                                @else
                                    <button type="submit" class="w-full justify-center px-3 py-2 rounded bg-emerald-600 text-white text-sm hover:bg-emerald-700">
                                        Masuk Kembali
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 col-span-1 bg-white rounded-lg border text-gray-500">Tidak ada data GTK keluar.</div>
                @endforelse
            </div>

            <div class="mt-4">{{ $employments->links() }}</div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchForm = document.getElementById('searchForm');
            const searchInput = document.getElementById('searchInput');
            let debounceTimer;

            searchInput.addEventListener('keyup', function (e) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    searchForm.submit();
                }, 500);
            });
            // Hentikan submit form saat enter ditekan, biarkan debounce yang bekerja
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                searchForm.submit();
            });
        });
    </script>
    @endpush
</x-app-layout>