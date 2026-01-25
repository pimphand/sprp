{{-- resources/views/exam-committee/agreements.blade.php
    (copy paste identik ke: resources/views/curriculum/exams/agreements.blade.php) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Daftar Perjanjian — {{ $exam->name }}
        </h2>
    </x-slot>
@php
    // Base URL halaman agreements (konteks kurikulum)
    $baseUrl = route('curriculum.exams.agreements.ro', $exam);

    // Helper untuk membangun query string tanpa 'page' & 'show'
    $qs = function (array $overrides = []) {
        $base = request()->except(['page','show']);
        $params = array_filter(array_merge($base, $overrides), fn($v) => $v !== null && $v !== '');
        return http_build_query($params);
    };

    // URL kembali (kalau belum dikirim dari controller)
    $backUrl = $backUrl ?? route('curriculum.exams.students.ro', $exam);
@endphp

    <div class="bg-white p-4 sm:rounded-lg shadow-sm">
        {{-- Toolbar --}}
        <form id="flt" method="GET" class="flex flex-wrap items-center gap-3">

            <a href="{{ $backUrl }}"
   class="px-3 py-2 text-sm rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300">
  &larr; Kembali ke Daftar Siswa
</a>

            {{-- Cari --}}
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">Cari:</span>
                <input type="text" name="q" value="{{ $q ?? request('q','') }}" placeholder="Nama / NIS / NISN"
                       class="rounded-md border-gray-300 text-sm shadow-sm" autocomplete="off">
            </div>

            {{-- Kelas --}}
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">Kelas:</span>
                <select name="class_id" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Semua</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected(($classId ?? request('class_id'))==$c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sumber --}}
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">Sumber:</span>
                <select name="source" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Semua</option>
                    <option value="panitia" @selected(($source ?? request('source'))==='panitia')>Panitia</option>
                    <option value="kepsek"  @selected(($source ?? request('source'))==='kepsek')>Kepsek</option>
                </select>
            </div>

            {{-- Segmented: Semua | Perjanjian | Rujukan --}}
            <div class="inline-flex rounded-md shadow-sm ml-auto" role="group">
    <a href="{{ $baseUrl }}?{{ $qs(['show'=>'all']) }}"
       class="px-3 py-2 text-sm border rounded-l-md {{ ($show??'all')==='all' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
        Semua
    </a>

    <a href="{{ $baseUrl }}?{{ $qs(['show'=>'agreements']) }}"
       class="px-3 py-2 text-sm border-t border-b {{ ($show??'')==='agreements' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
        Perjanjian
        <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">{{ $counts['agreements'] }}</span>
    </a>

    <a href="{{ $baseUrl }}?{{ $qs(['show'=>'referrals']) }}"
       class="px-3 py-2 text-sm border rounded-r-md {{ ($show??'')==='referrals' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
        Rujukan Kepsek
        <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">{{ $counts['referrals'] }}</span>
    </a>
</div>

            <div class="text-sm text-gray-500">
                Total: {{ $counts['total'] ?? ($agreements->total() ?? 0) }} entri
            </div>
        </form>
    </div>

    <div class="bg-white mt-4 p-0 sm:rounded-lg shadow-sm">
        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="w-1/12 py-2 px-4 text-left">No</th>
                        <th class="w-3/12 py-2 px-4 text-left">Nama</th>
                        <th class="w-2/12 py-2 px-4 text-left">NIS / NISN</th>
                        <th class="w-2/12 py-2 px-4 text-left">Kelas</th>
                        <th class="w-2/12 py-2 px-4 text-left">Tanggal</th>
                        <th class="w-1/12 py-2 px-4 text-left">Sumber</th>
                        <th class="w-2/12 py-2 px-4 text-left">Orang Tua / Telp</th>
                        <th class="w-3/12 py-2 px-4 text-left">Alasan / Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @php $start = ($agreements->currentPage()-1) * $agreements->perPage(); @endphp
                    @forelse($agreements as $i => $row)
                        @php
                            $isAgreement = $row->type === 'perjanjian_dibuat';
                            $fromKepsek  = $isAgreement && ($row->from_dispensation ?? false);
                            $statusBadge = $isAgreement
                                ? ($fromKepsek
                                    ? ['bg' => 'bg-violet-100 text-violet-700 border-violet-300', 'text' => 'Perjanjian (Kepsek)']
                                    : ['bg' => 'bg-green-100 text-green-700 border-green-300', 'text' => 'Perjanjian (Panitia)'])
                                : ['bg' => 'bg-amber-100 text-amber-700 border-amber-300', 'text' => 'Rujukan Kepsek'];
                            $parent = trim(($row->parent_name ?? '').' / '.($row->parent_phone ?? ''));
                            if ($parent === '/' || $parent === ' / ') $parent = '-';
                        @endphp
                        <tr>
                            <td class="py-2 px-4">{{ $start + $i + 1 }}</td>
                            <td class="py-2 px-4 font-medium">{{ $row->full_name }}</td>
                            <td class="py-2 px-4">{{ $row->nis }}{{ $row->nisn ? ' / '.$row->nisn : '' }}</td>
                            <td class="py-2 px-4">{{ $row->class_name ?? '-' }}</td>
                            <td class="py-2 px-4">
                                {{ $row->agreement_date ? \Carbon\Carbon::parse($row->agreement_date)->isoFormat('D MMM YYYY') : '-' }}
                            </td>
                            <td class="py-2 px-4">
                                @if($isAgreement)
                                    {!! $fromKepsek ? '<span class="px-2 py-0.5 text-xs rounded-full bg-violet-50 text-violet-700">Kepsek</span>'
                                                   : '<span class="px-2 py-0.5 text-xs rounded-full bg-green-50 text-green-700">Panitia</span>' !!}
                                @else
                                    <span class="px-2 py-0.5 text-xs rounded-full bg-amber-50 text-amber-700">Panitia</span>
                                @endif
                            </td>
                            <td class="py-2 px-4">{{ $parent }}</td>
                            <td class="py-2 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 text-xs rounded-full border {{ $statusBadge['bg'] }}">{{ $statusBadge['text'] }}</span>
                                    <span class="text-sm text-gray-700">{{ $row->reason ?: '-' }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500">Belum ada perjanjian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{-- Pertahankan filter saat pagination --}}
            {{ $agreements->appends(request()->except('page'))->links() }}
        </div>
    </div>

    @push('scripts')
    <script>
    // auto-submit filter ketika user mengetik / memilih
    (function(){
        const f = document.getElementById('flt');
        const debounce = (fn, ms=350)=>{ let t; return (...a)=>{ clearTimeout(t); t=setTimeout(()=>fn(...a),ms); }; };
        f.q?.addEventListener('input', debounce(()=>f.submit()));
        f.class_id?.addEventListener('change', ()=>f.submit());
        f.source?.addEventListener('change', ()=>f.submit());
    })();
    </script>
    @endpush
</x-app-layout>
