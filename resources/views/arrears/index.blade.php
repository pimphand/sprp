<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Tunggakan Siswa
        </h2>
    </x-slot>
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm rounded-r mb-4" role="alert">
                <p class="font-bold">Berhasil</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 shadow-sm rounded-r mb-4" role="alert">
                <p class="font-bold">Perhatian</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif
    </div>
    <div class="space-y-8">
<div class="bg-red-600 overflow-hidden shadow-sm sm:rounded-lg mb-6">
    <div class="p-6 text-white">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-semibold">Total Tunggakan Kumulatif (Semua Tahun)</h3>
                <p class="text-4xl font-bold">Rp {{ number_format($totalArrears, 0, ',', '.') }}</p>
            </div>
            <div class="space-y-2 text-right">
                @if(!empty($perAcademicYearTotals) && $perAcademicYearTotals->isNotEmpty())
                    <div class="flex gap-2 items-center">
                        @foreach($perAcademicYearTotals as $ayId => $ay)
                            <div class="px-3 py-2 bg-red-500 bg-opacity-20 text-red-50 rounded-md text-sm">
                                <div class="text-xs">{{ $ay['name'] }}</div>
                                <div class="font-semibold">Rp {{ number_format($ay['total'],0,',','.') }}</div>
                            </div>
                        @endforeach
                        <div class="px-3 py-2 bg-white bg-opacity-10 text-white rounded-md text-sm">
                            <div class="text-xs">Total Semua TA</div>
                            <div class="font-semibold">Rp {{ number_format($totalArrears,0,',','.') }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-4 gap-4">
                    <h3 class="text-lg font-semibold">Rincian Tunggakan per Kelas</h3>
                    <a href="{{ route('arrears.inactive') }}" class="text-blue-600 hover:underline font-semibold whitespace-nowrap">
                        Lihat Tunggakan Alumni / Non-Aktif &rarr;
                    </a>
                </div>
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">

                <form method="GET" action="{{ route('arrears.index') }}" class="mb-4">
                    <div class="flex flex-wrap items-end gap-4">
                        @if(Auth::user()->role == 'yayasan')
                            <div>
                                <label for="school_id" class="block text-sm font-medium text-gray-700">Pilih Sekolah</label>
                                <select name="school_id" id="school_id" class="mt-1 rounded-md border-gray-300 shadow-sm" onchange="this.form.submit()">
                                    <option value="">-- Pilih Sekolah --</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->id }}" {{ $schoolId == $school->id ? 'selected' : '' }}>
                                            {{ $school->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if($schoolId)
                            <div>
                                <label for="class_id" class="block text-sm font-medium text-gray-700">Filter Kelas</label>
                                <select name="class_id" id="class_id" class="mt-1 rounded-md border-gray-300 shadow-sm" onchange="this.form.submit()">
                                    <option value="">Semua Kelas</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                </form>

                @if((Auth::user()->role == 'yayasan' && !$schoolId))
                    <div class="text-center py-10 text-gray-500">
                        <p>Silakan pilih sekolah terlebih dahulu untuk menampilkan data tunggakan.</p>
                    </div>
                @else
                    @if($enrollmentsByClass->isEmpty() && request()->has('class_id'))
                        <p class="text-center text-gray-500 py-4">Tidak ada data tunggakan untuk kelas yang dipilih.</p>
                    @endif

@foreach ($classes as $class)
    @php
        $classEnrollments = $enrollmentsByClass->get($class->id) ?? collect();
        $classTotalsByYear = [];
        $classTotalAllYears = 0;
        $processedStudentIds = [];
    @endphp

    @foreach($classEnrollments as $enr)
        @php
            $student = $enr->student ?? null;
            if(!$student) continue;
            if(in_array($student->id, $processedStudentIds)) continue;
            $processedStudentIds[] = $student->id;

            $studentBills = $student->bills ?? collect();
            $studentBills = $studentBills->filter(function($b){
                return in_array($b->status, ['belum_dibayar','dicicil']) && $b->due_date <= now();
            });

            $grouped = $studentBills->groupBy('academic_year_id');
        @endphp

        @foreach($grouped as $ayId => $bills)
            @php
                $remaining = 0;
                foreach($bills as $bill){
                    $paid = $bill->payments_sum_amount_paid ?? 0;
                    $rem = $bill->amount - $paid;
                    if($rem < 0) $rem = 0;
                    $remaining += $rem;
                }
                if(!isset($classTotalsByYear[$ayId])) $classTotalsByYear[$ayId] = 0;
                $classTotalsByYear[$ayId] += $remaining;
                $classTotalAllYears += $remaining;
            @endphp
        @endforeach
    @endforeach

    @if($classEnrollments->isNotEmpty())
        <div class="mb-6" x-data="{ open: false }">
            <div @click="open = !open" class="bg-gray-100 p-3 rounded-t-lg border cursor-pointer flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                <div class="font-semibold text-gray-800">{{ $class->name }}</div>

<div class="flex items-center gap-4">
    @php
        $selectedYear = $selectedYear ?? null;
        $visibleByYear = collect($classTotalsByYear)->mapWithKeys(function($v,$k) use ($academicYearMap){
            $ay = $academicYearMap->get($k);
            return [$k => ['name' => optional($ay)->name ?? $k, 'total' => $v, 'start' => optional($ay)->start_date, 'end' => optional($ay)->end_date]];
        })->sortByDesc(fn($x) => $x['name']);
        if($selectedYear){
            $visibleByYear = $visibleByYear->filter(function($item) use ($selectedYear){
                if(empty($item['end'])) return true;
                return \Carbon\Carbon::parse($item['end']) <= \Carbon\Carbon::parse($selectedYear->end_date) || \Carbon\Carbon::parse($item['start']) <= \Carbon\Carbon::parse($selectedYear->end_date);
            });
        }
        $classTotalUpToSelected = $visibleByYear->sum('total');
    @endphp

    <div class="hidden sm:flex flex-col items-end space-y-1 mr-4">
        <div class="flex gap-2 items-center">
            @foreach($visibleByYear as $vy)
                <div class="px-2 py-1 bg-white rounded shadow-sm text-right">
                    <div class="text-[10px] text-gray-500">{{ $vy['name'] }}</div>
                    <div class="text-sm font-semibold text-red-600">Rp {{ number_format($vy['total'],0,',','.') }}</div>
                </div>
            @endforeach
            <div class="px-2 py-1 rounded shadow-sm text-right">
                <div class="text-xs text-gray-500 mt-1">Total s.d. TA ini</div>
                <div class="text-lg font-bold text-red-600">Rp {{ number_format($classTotalUpToSelected,0,',','.') }}</div>
            </div>
        </div>

    </div>

<div class="flex items-center gap-2 ml-auto">
    <a href="{{ route('arrears.class.details', $class) }}" class="text-sm text-blue-600 hover:underline">Detail per Jenis Biaya</a>
    
    @php $me = auth()->user(); @endphp
    @if($me->hasAnyRole(['bendahara_sekolah','staf_keuangan','admin_sekolah']))
        
        {{-- LOGIC BARU: CEK STATUS PUBLISH --}}
        @if(isset($isPublished) && $isPublished)
            {{-- JIKA SUDAH DIPUBLISH KEPSEK: TAMPILKAN TOMBOL HIJAU --}}
            <a href="{{ route('arrears.class.letter', $class) }}" class="text-sm text-green-600 hover:underline font-semibold flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Surat Massal
            </a>
        @else
            {{-- JIKA BELUM DIPUBLISH: TAMPILKAN TEKS ABU-ABU (DISABLED) --}}
            <span class="text-xs text-gray-400 italic cursor-not-allowed flex items-center gap-1" title="Menunggu Kepala Sekolah menerbitkan surat bulan ini">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Menunggu Publish Kepsek
            </span>
        @endif

    @endif
    
    <button type="button" class="text-gray-600 font-bold text-xl" x-text="open ? '-' : '+'"></button>
</div>

    <div class="sm:hidden flex flex-col items-end">
        <div class="text-xs text-gray-500">Total s.d. TA terpilih</div>
        <div class="text-sm font-semibold text-red-600">Rp {{ number_format($classTotalAllYears,0,',','.') }}</div>
    </div>
</div>

            </div>

            <div x-show="open" x-transition class="overflow-x-auto border-l border-r border-b rounded-b-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-2 px-4 text-left">Nama Siswa</th>
                            <th class="py-2 px-4 text-left">NIS</th>
                            <th class="py-2 px-4 text-left">Status di T.A. Ini</th>
                            <th class="py-2 px-4 text-right">Total Tunggakan (Akumulasi)</th>
                            <th class="py-2 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rows = $classEnrollments->filter(function($enr){
                                return ($enr->status ?? '') !== 'pindah_kelas';
                            })->values();

                            $rows = $rows->sortBy(function($enr){
                                $s = $enr->status ?? '';
                                if(in_array($s, ['aktif','aktif_pindahan','aktif_kembali'])) return 10;
                                if($s === 'naik_kelas') return 20;
                                if($s === 'lulus') return 30;
                                if($s === 'keluar') return 40;
                                return 50;
                            })->values();
                        @endphp

                        @foreach($rows as $enrollment)
                            @php
                                $stu = $enrollment->student ?? null;
                                if(!$stu) continue;
                                $hasActiveKembali = $stu->enrollments()->where('status','aktif_kembali')->exists();
                                if($enrollment->status === 'keluar' && $hasActiveKembali) continue;
                                $stuTotal = $stu->total_cumulative_arrears ?? 0;
                                if($stuTotal <= 0) continue;
                            @endphp

                            <tr class="border-t">
                                <td class="py-2 px-4">{{ $stu->full_name }}</td>
                                <td class="py-2 px-4">{{ $stu->nis }}</td>
                                <td class="py-2 px-4">
                                    @php
                                        $status = $enrollment->status ?? ($stu->status ?? null);
                                        $colorClasses = ['aktif' => 'bg-green-200 text-green-800', 'aktif_kembali' => 'bg-blue-200 text-blue-800', 'keluar' => 'bg-yellow-200 text-yellow-800', 'lulus' => 'bg-purple-200 text-purple-800', 'naik_kelas' => 'bg-indigo-200 text-indigo-800', 'default' => 'bg-gray-200 text-gray-800'];
                                        $bgColor = $colorClasses[$status] ?? $colorClasses['default'];
                                    @endphp
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full uppercase {{ $bgColor }}">
                                        {{ $status ? str_replace('_',' ',$status) : '-' }}
                                    </span>
                                </td>
                                <td class="py-2 px-4 text-right font-bold text-red-600">
                                    Rp {{ number_format($stuTotal, 0, ',', '.') }}
                                </td>
                                <td class="py-2 px-4 text-center">
                                    <a href="{{ route('arrears.details', $stu) }}" class="text-blue-600 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-4 sm:hidden grid gap-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <div>Total Semua TA</div>
                        <div class="font-semibold text-red-600">Rp {{ number_format($classTotalAllYears,0,',','.') }}</div>
                    </div>
                    @foreach($classTotalsByYear as $ayId => $val)
                        @php $ayName = optional($academicYearMap->get($ayId))->name ?? $ayId; @endphp
                        <div class="flex justify-between text-sm text-gray-600">
                            <div>{{ $ayName }}</div>
                            <div class="font-semibold text-red-600">Rp {{ number_format($val,0,',','.') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endforeach



                @endif
            </div>
        </div>
    </div>
</x-app-layout>
