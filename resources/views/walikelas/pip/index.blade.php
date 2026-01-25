@extends('layouts.app')

@section('header')
    <h1 class="text-lg font-semibold">Program Indonesia Pintar (PIP) - Kelas Anda</h1>
@endsection

@section('content')
    @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

    @php
        $stageLabels = [
            0 => 'Terdaftar', 1 => 'Form & Berkas', 2 => 'Kirim ke Bank',
            3 => 'Aktivasi', 4 => 'Menunggu SK', 5 => 'Siap Dicairkan', 6 => 'Selesai'
        ];
        $recap = $recap ?? ['by_stage' => [], 'total' => 0];
        // Pastikan tersedia agar select "Tahap" tidak error
        $stageOptions = $stageOptions ?? ['nom' => [], 'pmb' => []];
    @endphp

    <div x-data="pipIndexReadOnly()">

        {{-- REKAP --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3 mb-4">
            @foreach($stageLabels as $k => $label)
                <div class="rounded-lg border bg-white p-3">
                    <div class="text-xs text-gray-500">{{ $label }}</div>
                    <div class="mt-1 text-2xl font-semibold">{{ $recap['by_stage'][$k] ?? 0 }}</div>
                </div>
            @endforeach
            <div class="rounded-lg border bg-gray-900 text-white p-3">
                <div class="text-xs opacity-80">Total di Kelas Anda</div>
                <div class="mt-1 text-2xl font-semibold">{{ $recap['total'] ?? 0 }}</div>
            </div>
        </div>

        {{-- TOOLBAR FILTER (tanpa filter tahun anggaran) --}}
        <div class="sticky top-0 z-20 bg-gray-100/95 backdrop-blur supports-backdrop-blur:border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 py-3">
                <div class="flex flex-wrap items-end gap-2 sm:gap-3 w-full">
                    <form method="get" class="flex flex-1 flex-wrap items-end gap-2">
                        {{-- Search --}}
                        <div class="flex-1 min-w-[200px] sm:min-w-[240px]">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Cari NISN/Nama…</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Ketik untuk mencari"
                                   class="border p-2 rounded w-full text-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                            <select name="status" class="border p-2 rounded w-auto text-sm"
                                    onchange="this.form.submit()">
                                <option value="">— Semua Status —</option>
                                @foreach($stageLabels as $k=>$v)
                                    <option value="{{ $k }}" @selected(request('status') === (string)$k)>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tahap (pakai stageOptions) --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Tahap</label>
                            <select name="stage" class="border p-2 rounded w-auto text-sm"
                                    onchange="this.form.submit()">
                                <option value="">— Semua Tahap —</option>
                                @foreach(($stageOptions['nom'] ?? []) as $v)
                                    <option value="nom:{{ $v }}" @selected(request('stage') === "nom:$v")>
                                        Nominasi {{ $v }}
                                    </option>
                                @endforeach
                                @foreach(($stageOptions['pmb'] ?? []) as $v)
                                    <option value="pmb:{{ $v }}" @selected(request('stage') === "pmb:$v")>
                                        Pemberian {{ $v }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ACTION BAR: hanya tombol detail --}}
        <div class="my-4 flex flex-wrap gap-2">
            <button type="button" class="px-3 py-2 text-sm rounded text-white transition"
                    :class="selectedId ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-gray-300 cursor-not-allowed'"
                    :disabled="!selectedId" @click="gotoDetail()">
                Lihat Detail
            </button>
        </div>

        {{-- TABEL (desktop/tablet) --}}
        <div class="relative max-h-[65vh] overflow-auto bg-white rounded shadow hidden sm:block">
            <table class="w-full text-sm table-fixed">
                <thead class="sticky top-0 z-20 bg-gray-50 text-left">
                    <tr>
                        <th rowspan="2" class="w-14 px-3 py-2">No</th>
                        <th rowspan="2" class="w-32 px-3 py-2">NISN</th>
                        <th rowspan="2" class="w-72 px-3 py-2">Nama</th>
                        <th rowspan="2" class="w-32 px-3 py-2">Rekening</th>
                        <th rowspan="2" class="w-28 px-3 py-2 text-right">Nominal</th>
                        <th colspan="2" class="px-3 py-2 text-center">Tahap</th>
                        <th rowspan="2" class="w-28 px-3 py-2">Th. Anggaran</th>
                        <th rowspan="2" class="w-40 px-3 py-2">Status</th>
                    </tr>
                    <tr>
                        <th class="w-28 px-3 py-2 bg-gray-100 text-center">Nominasi</th>
                        <th class="w-28 px-3 py-2 bg-gray-100 text-center">Pemberian</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = ($list->currentPage()-1)*$list->perPage()+1; @endphp
                    @forelse($list as $n)
                        <tr class="border-t cursor-pointer transition"
                            :class="{ 'bg-blue-100 ring-1 ring-blue-300': selectedId === {{ $n->id }},
                                      'hover:bg-gray-50': selectedId !== {{ $n->id }} }"
                            data-id="{{ $n->id }}" @click="selectRow({{ $n->id }})">
                            <td class="px-3 py-2">{{ $no++ }}</td>
                            <td class="px-3 py-2">{{ $n->nisn }}</td>
                            <td class="px-3 py-2 truncate" title="{{ $n->student_name }}">{{ $n->student_name }}</td>
                            <td class="px-3 py-2">{{ $n->bank_account_number }}</td>
                            <td class="px-3 py-2 text-right">{{ number_format((int)$n->amount,0,',','.') }}</td>
                            <td class="px-3 py-2 text-center">{{ $n->nomination_stage ?? '—' }}</td>
                            <td class="px-3 py-2 text-center">{{ $n->sk_number ?? '—' }}</td>
                            <td class="px-3 py-2">{{ $n->fiscal_year ?? '—' }}</td>
                            <td class="px-3 py-2">{{ $stageLabels[(int)$n->status_step] ?? 'Tidak Diketahui' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-3 py-6 text-center text-gray-500">
                                Tidak ada data PIP untuk siswa di kelas Anda pada tahun anggaran ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- LIST KARTU (mobile) --}}
        <div class="sm:hidden space-y-2 mt-2">
            @php $no = ($list->currentPage()-1)*$list->perPage()+1; @endphp
            @forelse($list as $n)
                <div class="rounded border bg-white p-3 cursor-pointer"
                     :class="{'ring-1 ring-blue-300 bg-blue-50': selectedId === {{ $n->id }}}"
                     data-id="{{ $n->id }}" @click="selectRow({{ $n->id }})">
                    <div class="text-xs text-gray-500">#{{ $no++ }}</div>
                    <div class="mt-1">
                        <div class="font-medium">{{ $n->student_name }}</div>
                        <div class="text-xs text-gray-600">NISN: {{ $n->nisn }}</div>
                        <div class="text-xs text-gray-600">
                            Rek: {{ $n->bank_account_number ?: '—' }} |
                            Rp {{ number_format((int)$n->amount,0,',','.') }}
                        </div>
                        <div class="text-xs text-gray-600">
                            Tahap Nom: {{ $n->nomination_stage ?? '—' }} |
                            Tahap SK: {{ $n->sk_number ?? '—' }} |
                            TA: {{ $n->fiscal_year ?? '—' }}
                        </div>
                        <div class="text-xs mt-1">
                            <span class="inline-block rounded px-2 py-0.5 bg-gray-100">
                                {{ $stageLabels[(int)$n->status_step] ?? 'Tidak Diketahui' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded border bg-white p-6 text-center text-gray-500">
                    Tidak ada data PIP untuk siswa di kelas Anda pada tahun anggaran ini.
                </div>
            @endforelse
        </div>

        <div class="mt-3">{{ $list->links() }}</div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('pipIndexReadOnly', () => ({
        selectedId: null,
        init() {
            // auto-submit pencarian (debounce 400ms)
            const form = this.$root.querySelector('form[method="get"]');
            const search = form?.querySelector('input[name="search"]');
            if (search && form) {
                let t = null;
                search.addEventListener('input', () => {
                    clearTimeout(t);
                    t = setTimeout(() => form.submit(), 400);
                });
            }
        },
        selectRow(id){
            this.selectedId = (this.selectedId === id ? null : id);
        },
        gotoDetail(){
            if (!this.selectedId) return;
            // route wali kelas + bawa query string saat ini
            const base = @json(route('walikelas.pip.index'));
            const qs = window.location.search || '';
            window.location = `${base}/${this.selectedId}${qs}`;
        },
    }));
});
</script>
@endpush
