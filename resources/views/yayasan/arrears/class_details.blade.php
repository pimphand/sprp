<x-app-layout>
    <x-slot name="header">
        @php
            /** @var \App\Models\AcademicYear|null $selectedAcademicYear */
            $yearName = $selectedAcademicYear?->name;
        @endphp

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rincian Tunggakan Kelas
            @if($yearName)
                <span class="text-sm text-gray-500">
                    (T.A. {{ $yearName }})
                </span>
            @endif
        </h2>
    </x-slot>

    @php
        /** @var \App\Models\ManagedSchool|null $school */
        $schoolName  = $school?->name;
        $className   = $className ?? '-';
        $students    = ($students ?? collect())->values();
        $feeTypes    = $feeTypes ?? collect();
        $totalsByFee = $totalsByFee ?? [];
        $grandTotal  = (float) ($grandTotal ?? 0);

        // Kelompokkan jenis biaya per tahun ajaran
        $groupedFeeTypes = $feeTypes
            ->groupBy('academic_year_id')
            ->sortKeys()
            ->map(function ($items) {
                $first = $items->first();
                return (object) [
                    'year_id'   => $first->academic_year_id ?? null,
                    'year_name' => $first->academic_year_name ?? '-',
                    'items'     => $items,
                ];
            });

        $studentsCount = $students->count();
    @endphp

    <div class="space-y-6">

        {{-- INFO ATAS --}}
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600 space-y-1">
                <div>
                    <span class="font-semibold">Sekolah:</span>
                    <span>{{ $schoolName ?? '-' }}</span>
                </div>
                <div>
                    <span class="font-semibold">Kelas:</span>
                    <span>{{ $className }}</span>
                </div>
            </div>

            <a href="{{ route('yayasan.arrears.index', [
                            'school_id' => $schoolId,
                        ]) }}"
                class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Laporan Tunggakan
            </a>
        </div>

        {{-- STATUS KONEKSI --}}
        <div>
            @if($statusCode === 200)
                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-[11px] font-semibold text-green-800">
                    Status koneksi: OK (HTTP 200)
                </span>
            @elseif($statusCode)
                <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-[11px] font-semibold text-yellow-800">
                    Status koneksi: Error (HTTP {{ $statusCode }})
                </span>
                @if($statusMessage)
                    <span class="ml-2 text-xs text-red-600">{{ $statusMessage }}</span>
                @endif
            @else
                <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-800">
                    Status koneksi: -
                </span>
            @endif
        </div>

        {{-- KARTU JUMLAH TUNGGAKAN KELAS --}}
        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="p-4 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    <div class="font-semibold">Total Tunggakan Kelas</div>
                    <div class="text-xs text-gray-500">
                        {{ $studentsCount }} siswa
                    </div>
                </div>
                <div class="text-xl font-bold text-red-600">
                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                </div>
            </div>
        </div>

        {{-- TABEL RINCIAN --}}
        <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
            <div class="p-4 border-b">
                <div class="font-semibold text-gray-800 text-sm">
                    Rincian Tunggakan per Jenis Biaya
                    @if($studentsCount > 0)
                        <span class="text-gray-500 font-normal">
                            ({{ $studentsCount }} siswa)
                        </span>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        {{-- BARIS 1: GROUP TAHUN AJARAN --}}
                        <tr class="bg-gray-100">
                            <th rowspan="2" class="py-2 px-4 text-left align-middle w-56">
                                Nama Siswa
                            </th>
                            <th rowspan="2" class="py-2 px-4 text-left align-middle w-32">
                                NIS
                            </th>

                            @foreach($groupedFeeTypes as $group)
                                @php
                                    $colspan = $group->items->count();
                                    // PERBAIKAN: Bandingkan NAMA, bukan ID
                                    $isCurrentYear = ($group->year_name == $yearName);
                                @endphp
                                <th colspan="{{ $colspan }}"
                                    class="py-2 px-4 text-center align-middle text-xs font-semibold border-l
                                    {{-- PERBAIKAN: Tambah warna merah jika bukan TA saat ini --}}
                                    @if(!$isCurrentYear) text-red-600 @endif">
                                    T.A. {{ $group->year_name ?? '-' }}
                                </th>
                            @endforeach

                            <th rowspan="2" class="py-2 px-4 text-right align-middle w-40 border-l">
                                Total Tunggakan
                            </th>
                        </tr>

                        {{-- BARIS 2: NAMA JENIS BIAYA --}}
                        <tr class="bg-gray-100 border-b">
                            @foreach($groupedFeeTypes as $group)
                                @php
                                    // PERBAIKAN: Bandingkan NAMA, bukan ID
                                    $isCurrentYear = ($group->year_name == $yearName);
                                @endphp
                                @foreach($group->items as $ft)
                                    <th class="py-2 px-4 text-center text-xs font-medium
                                        {{-- PERBAIKAN: Tambah border-l di th pertama setiap grup --}}
                                        @if($loop->first) border-l @endif
                                        {{-- PERBAIKAN: Tambah warna merah jika bukan TA saat ini --}}
                                        @if(!$isCurrentYear) text-red-600 @endif">
                                        {{ $ft->name }}
                                    </th>
                                @endforeach
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $stu)
                            @php
                                // Paksa jadi array supaya aman walaupun datangnya stdClass
                                $stuArr        = (array) $stu;
                                $arrearsByFee  = $stuArr['arrears_by_fee'] ?? [];
                                $totalForStudent = (float) ($stuArr['total_arrears'] ?? 0);
                            @endphp
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-4 whitespace-nowrap">
                                    {{ $stuArr['full_name'] ?? '-' }}
                                </td>
                                <td class="py-2 px-4 whitespace-nowrap">
                                    {{ $stuArr['nis'] ?? '-' }}
                                </td>

                                @foreach($groupedFeeTypes as $group)
                                    @php
                                        // PERBAIKAN: Bandingkan NAMA, bukan ID
                                        $isCurrentYear = ($group->year_name == $yearName);
                                    @endphp
                                    @foreach($group->items as $ft)
                                        @php
                                            $amount = (float) data_get(
                                                $arrearsByFee,
                                                $ft->id . '.amount',
                                                0
                                            );
                                        @endphp
                                        <td class="py-2 px-4 text-right whitespace-nowrap
                                            {{-- PERBAIKAN: Tambah border-l di td pertama setiap grup --}}
                                            @if($loop->first) border-l @endif
                                            {{-- PERBAIKAN: Tambah warna merah jika bukan TA saat ini DAN ada tunggakan --}}
                                            @if(!$isCurrentYear && $amount > 0) text-red-600 @endif">
                                            
                                            @if($amount > 0)
                                                Rp {{ number_format($amount, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endforeach
                                @endforeach

                                <td class="py-2 px-4 text-right font-semibold text-red-600 whitespace-nowrap border-l">
                                    Rp {{ number_format($totalForStudent, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 2 + $feeTypes->count() + 1 }}"
                                    class="py-6 px-4 text-center text-gray-500">
                                    Tidak ada siswa dengan tunggakan di kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($studentsCount > 0)
                        <tfoot>
                            <tr class="bg-gray-50 font-semibold border-t">
                                <td colspan="2" class="py-2 px-4 text-right">
                                    Total per Jenis Biaya
                                </td>

                                @foreach($groupedFeeTypes as $group)
                                    @php
                                        // PERBAIKAN: Bandingkan NAMA, bukan ID
                                        $isCurrentYear = ($group->year_name == $yearName);
                                    @endphp
                                    @foreach($group->items as $ft)
                                        @php
                                            $colTotal = (float)($totalsByFee[$ft->id] ?? 0);
                                        @endphp
                                        <td class="py-2 px-4 text-right whitespace-nowrap
                                            {{-- PERBAIKAN: Tambah border-l di td pertama setiap grup --}}
                                            @if($loop->first) border-l @endif
                                            {{-- PERBAIKAN: Tambah warna merah jika bukan TA saat ini --}}
                                            @if(!$isCurrentYear) text-red-600 @endif">
                                            
                                            @if($colTotal > 0)
                                                Rp {{ number_format($colTotal, 0, ',', '.') }}
                                            @else
                                                Rp 0
                                            @endif
                                        </td>
                                    @endforeach
                                @endforeach

                                <td class="py-2 px-4 text-right text-red-600 whitespace-nowrap border-l">
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</x-app-layout>