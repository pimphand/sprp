<x-app-layout>
    <x-slot name="header">
        @php
            $yearName = $selectedAcademicYear?->name;
        @endphp

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Tunggakan Siswa
            @if($yearName)
                <span class="text-sm text-gray-500">
                    (T.A. {{ $yearName }})
                </span>
            @endif
        </h2>
    </x-slot>

    @php
        $schools               = $schools ?? collect();
        $selectedSchool        = $selectedSchool ?? null;
        $selectedAcademicYear  = $selectedAcademicYear ?? null;
        $totalArrears          = $totalArrears ?? 0;
        $perAcademicYearTotals = collect($perAcademicYearTotals ?? []);
        $classes               = collect($classes ?? []);
        $statusCode            = $statusCode ?? null;
        $statusMessage         = $statusMessage ?? null;
        $fromCache             = $fromCache ?? null; // true / false / null

        $schoolName = $selectedSchool?->name;
        $yearStart  = optional($selectedAcademicYear?->start_date)->toDateString();
        $yearEnd    = optional($selectedAcademicYear?->end_date)->toDateString();
    @endphp

    <div class="space-y-8">
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{-- HEADER MERAH: TOTAL TUNGGAKAN --}}
        <div class="bg-red-600 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-white flex flex-col gap-4 md:flex-row md:items-start md:justify-between">

                <div>
                    <h3 class="text-lg font-semibold">
                        Total Tunggakan Kumulatif
                        <span class="font-normal text-red-100">(s.d. Tahun Ajaran Terpilih)</span>
                    </h3>
                    <p class="mt-2 text-4xl font-bold">
                        Rp {{ number_format($totalArrears, 0, ',', '.') }}
                    </p>

                    @if($perAcademicYearTotals->isNotEmpty())
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($perAcademicYearTotals as $row)
                                @php
                                    $rowName  = $row->name ?? null;
                                    $rowTotal = (float) ($row->total ?? 0);
                                @endphp
                                <div class="px-3 py-2 bg-red-500 bg-opacity-20 rounded-md text-sm">
                                    <div class="text-xs text-red-100">
                                        {{ $rowName ?: 'TA -' }}
                                    </div>
                                    <div class="font-semibold">
                                        Rp {{ number_format($rowTotal, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="text-right space-y-2">
                    <div class="text-sm font-semibold">
                        {{ $schoolName ?? 'Belum pilih sekolah' }}
                    </div>

                    @if($yearName)
                        <div class="text-xs">
                            T.A. Terpilih:
                            <span class="font-semibold">{{ $yearName }}</span>
                        </div>
                        @if($yearStart && $yearEnd)
                            <div class="text-[11px] text-red-100">
                                {{ \Carbon\Carbon::parse($yearStart)->isoFormat('D MMM YYYY') }}
                                – {{ \Carbon\Carbon::parse($yearEnd)->isoFormat('D MMM YYYY') }}
                            </div>
                        @endif
                    @endif

                    <div class="mt-1 text-xs">
                        @if($statusCode === 200)
                            <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-[11px] font-semibold text-green-800">
                                Status koneksi: OK (HTTP 200)
                            </span>
                        @elseif($statusCode)
                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-[11px] font-semibold text-yellow-800">
                                Status koneksi: Error (HTTP {{ $statusCode }})
                            </span>
                            @if($statusMessage)
                                <div class="mt-1 text-[11px] text-red-100">
                                    {{ $statusMessage }}
                                </div>
                            @endif
                        @else
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-800">
                                Status koneksi: -
                            </span>
                        @endif
                    </div>

                    {{-- Info sumber data: cache / fresh --}}
                    @if(!is_null($fromCache))
                        <div class="mt-1 text-[11px]">
                            @if($fromCache)
                                <span class="inline-flex items-center rounded-full border border-white/40 bg-white/10 px-3 py-1 font-semibold text-white">
                                    Sumber data: Cache (server sekolah)
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full border border-emerald-300/60 bg-emerald-100/20 px-3 py-1 font-semibold text-emerald-50">
                                    Sumber data: Fresh dari sekolah
                                </span>
                            @endif
                        </div>
                    @endif

                    {{-- Tombol Refresh dari Sekolah --}}
                    @if($selectedSchool && $selectedAcademicYear)
                        <form method="GET"
                              action="{{ route('yayasan.arrears.index') }}"
                              class="mt-3 inline-flex items-center gap-2">
                            <input type="hidden" name="school_id" value="{{ $selectedSchool->id }}">
                            <input type="hidden" name="refresh_cache" value="1">

                            <button type="submit"
                                    class="inline-flex items-center gap-1 rounded-md border border-white/70 bg-white/10 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wide text-white hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-red-600 focus:ring-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3.172 7.172a4 4 0 015.656-5.656 4 4 0 015.313.343A4.002 4.002 0 0116 9h-1a3 3 0 10-3-3H9a3 3 0 10-3 3H3a4 4 0 01.172-1.828zM4 11a4 4 0 007.874 1H14a4 4 0 100-8h-1a4 4 0 00-7.874 1H4a4 4 0 000 8h1.126A4 4 0 004 11z" clip-rule="evenodd" />
                                </svg>
                                <span>Refresh dari Sekolah</span>
                            </button>
                        </form>

                        <div class="text-[10px] text-red-100">
                            Tombol ini akan menghitung ulang data di server sekolah
                            dan mengabaikan cache sementara.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- FILTER SEKOLAH --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form method="GET" action="{{ route('yayasan.arrears.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                        <div>
                            <label for="school_id" class="block text-sm font-medium text-gray-700">
                                Pilih Sekolah
                            </label>
                            <select name="school_id" id="school_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"
                                    onchange="this.form.submit()">
                                <option value="">-- Pilih Sekolah --</option>
                                @foreach($schools as $sch)
                                    <option value="{{ $sch->id }}"
                                            {{ $selectedSchool && (string) $selectedSchool->id === (string) $sch->id ? 'selected' : '' }}>
                                        {{ $sch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Tahun Ajaran Terpilih
                            </label>
                            <div class="mt-1 border rounded-md px-3 py-2 bg-gray-50 text-sm text-gray-700">
                                @if($yearName)
                                    <div class="font-semibold">{{ $yearName }}</div>
                                    @if($yearStart && $yearEnd)
                                        <div class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($yearStart)->isoFormat('D MMM YYYY') }}
                                            – {{ \Carbon\Carbon::parse($yearEnd)->isoFormat('D MMM YYYY') }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-gray-400">Belum memilih tahun ajaran.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- DETAIL KELAS + SISWA --}}
        @if(!$selectedSchool)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center text-gray-500">
                    Silakan pilih sekolah terlebih dahulu untuk menampilkan data tunggakan.
                </div>
            </div>
        @else
            @if($classes->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center text-gray-500">
                        Tidak ada data tunggakan yang diterima dari sekolah ini untuk tahun ajaran terpilih.
                    </div>
                </div>
            @else
                @foreach($classes as $cls)
                    @php
                        $clsName  = $cls->name ?? 'Kelas';
                        $perYear  = collect($cls->per_academic_year_totals ?? []);
                        $clsTotal = (float) ($cls->total_up_to_selected ?? 0);
                        $students = collect($cls->students ?? []);
                    @endphp

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" x-data="{ open:false }">
                        <div class="px-4 py-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b bg-gray-50">
                            <div class="font-semibold text-gray-800">
                                {{ $clsName }}
                            </div>

                            <div class="flex-1 sm:px-4">
                                @if($perYear->isNotEmpty())
                                    <div class="flex flex-wrap gap-2 items-center">
                                        @foreach($perYear as $py)
                                            @php
                                                $pyName  = $py->name ?? null;
                                                $pyTotal = (float) ($py->total ?? 0);
                                            @endphp
                                            <div class="px-2 py-1 bg-white rounded shadow-sm text-right">
                                                <div class="text-[10px] text-gray-500">
                                                    {{ $pyName ?: 'TA -' }}
                                                </div>
                                                <div class="text-sm font-semibold text-red-600">
                                                    Rp {{ number_format($pyTotal, 0, ',', '.') }}
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="px-2 py-1 rounded shadow-sm text-right">
                                            <div class="text-xs text-gray-500">
                                                Total s.d. TA terpilih
                                            </div>
                                            <div class="text-lg font-bold text-red-600">
                                                Rp {{ number_format($clsTotal, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-sm text-gray-400">
                                        Tidak ada data total per tahun untuk kelas ini.
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <a href="{{ route('yayasan.arrears.class-details', [
                                            'school_id'  => $selectedSchool->id ?? null,
                                            'class_id'   => $cls->id ?? null,
                                            'year_name'  => $yearName,
                                            'start_date' => $yearStart,
                                            'end_date'   => $yearEnd,
                                        ]) }}"
                                   class="text-xs text-blue-600 hover:underline mr-2">
                                    Detail per Jenis Biaya
                                </a>

                                <span class="hidden sm:inline">Detail siswa</span>

                                <button type="button"
                                        @click="open = !open"
                                        class="inline-flex h-6 w-6 items-center justify-center rounded-full border bg-white">
                                    <span x-text="open ? '-' : '+'"></span>
                                </button>
                            </div>
                        </div>

                        <div x-show="open" x-transition class="px-4 pb-4">
                            @if($students->isEmpty())
                                <div class="py-4 text-center text-gray-500">
                                    Tidak ada siswa dengan tunggakan di kelas ini.
                                </div>
                            @else
                                <div class="mt-3 overflow-x-auto border rounded-lg">
                                    <table class="min-w-full bg-white text-sm">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="py-2 px-4 text-left">Nama Siswa</th>
                                                <th class="py-2 px-4 text-left">NIS</th>
                                                <th class="py-2 px-4 text-left">Status</th>
                                                <th class="py-2 px-4 text-right">Total Tunggakan</th>
                                                <th class="py-2 px-4 text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($students as $stu)
                                                @php
                                                    $status = $stu['status'] ?? null;
                                                    $total  = (float) ($stu['total_cumulative_arrears'] ?? 0);

                                                    $statusLabel = $status ? str_replace('_',' ', $status) : '-';
                                                    $colorMap = [
                                                        'aktif'          => 'bg-green-100 text-green-800',
                                                        'aktif_kembali'  => 'bg-blue-100 text-blue-800',
                                                        'aktif_pindahan' => 'bg-blue-100 text-blue-800',
                                                        'naik_kelas'     => 'bg-indigo-100 text-indigo-800',
                                                        'keluar'         => 'bg-yellow-100 text-yellow-800',
                                                        'lulus'          => 'bg-purple-100 text-purple-800',
                                                        'default'        => 'bg-gray-100 text-gray-800',
                                                    ];
                                                    $statusClass = $colorMap[$status] ?? $colorMap['default'];
                                                @endphp
                                                <tr class="border-t hover:bg-gray-50">
                                                    <td class="py-2 px-4">
                                                        {{ $stu['full_name'] ?? '-' }}
                                                    </td>
                                                    <td class="py-2 px-4">
                                                        {{ $stu['nis'] ?? '-' }}
                                                    </td>
                                                    <td class="py-2 px-4">
                                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold uppercase {{ $statusClass }}">
                                                            {{ $statusLabel }}
                                                        </span>
                                                    </td>
                                                    <td class="py-2 px-4 text-right font-bold text-red-600">
                                                        Rp {{ number_format($total, 0, ',', '.') }}
                                                    </td>
                                                    <td class="py-2 px-4 text-center">
                                                        <a href="{{ route('yayasan.arrears.student-details', [
                                                                    'school_id'  => $selectedSchool->id ?? null,
                                                                    'student_id' => $stu['id'] ?? null,
                                                                    'year_name'  => $yearName,
                                                                    'start_date' => $yearStart,
                                                                    'end_date'   => $yearEnd,
                                                                ]) }}"
                                                           class="text-blue-600 hover:underline text-xs font-semibold">
                                                            Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        @endif
    </div>
</x-app-layout>
