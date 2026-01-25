<x-app-layout>
    <x-slot name="header">
        @php
            /** @var \App\Models\AcademicYear|null $selectedAcademicYear */
            $yearName = $selectedAcademicYear?->name;
        @endphp

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rincian Tunggakan Siswa
            @if($yearName)
                <span class="text-sm text-gray-500">
                    (T.A. {{ $yearName }})
                </span>
            @endif
        </h2>
    </x-slot>

    @php
        $schoolName   = $school->name ?? '-';
        $studentName  = $student->full_name ?? '-';
        $studentNis   = $student->nis ?? '-';
        $totalArrears = $totalArrears ?? 0;
        $enrollments  = $enrollments ?? collect();
    @endphp

    <div class="space-y-8">

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <div class="text-sm text-gray-500">Sekolah</div>
                    <div class="font-semibold text-lg">{{ $schoolName }}</div>

                    <div class="mt-2 text-sm text-gray-500">Nama Siswa</div>
                    <div class="font-semibold text-lg">{{ $studentName }}</div>

                    <div class="mt-1 text-sm text-gray-500">NIS: {{ $studentNis }}</div>
                </div>

                <div class="text-right space-y-3">
                    <a href="{{ route('yayasan.arrears.index', ['school_id' => $schoolId]) }}"
                       class="inline-flex items-center text-sm text-blue-600 hover:underline">
                        &larr; Kembali ke Laporan Tunggakan
                    </a>

                    <div>
                        <div class="text-xs text-gray-500">Total Tunggakan Keseluruhan</div>
                        <div class="text-2xl font-bold text-red-600">
                            Rp {{ number_format($totalArrears, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($enrollments->isEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center text-gray-500">
                    Siswa ini tidak memiliki tunggakan yang sudah jatuh tempo.
                </div>
            </div>
        @else
            @foreach($enrollments as $enrollment)
                @php
                    $bills = collect($enrollment->bills ?? []);
                @endphp

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-3">
                            <h3 class="font-semibold">
                                Riwayat Kelas: {{ $enrollment->class_name ?? '-' }}
                                <span class="text-sm font-normal text-gray-600">
                                    (T.A. {{ $enrollment->year_name ?? '-' }} |
                                    Status: <span class="uppercase font-medium">
                                        {{ str_replace('_', ' ', $enrollment->status ?? '-') }}
                                    </span>)
                                </span>
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                @if(in_array($enrollment->status ?? '', ['keluar', 'lulus', 'naik_kelas']))
                                    Tanggal Selesai:
                                    {{ $enrollment->end_date ? \Carbon\Carbon::parse($enrollment->end_date)->isoFormat('D MMMM YYYY') : '-' }}
                                @else
                                    Tanggal Aktif:
                                    {{ $enrollment->start_date ? \Carbon\Carbon::parse($enrollment->start_date)->isoFormat('D MMMM YYYY') : '-' }}
                                @endif
                            </p>
                        </div>

                        @if($bills->isEmpty())
                            <div class="border rounded-md px-4 py-3 text-center text-gray-500 bg-gray-50">
                                Tidak ada tagihan yang menunggak untuk riwayat kelas ini.
                            </div>
                        @else
                            <div class="overflow-x-auto border rounded-md">
                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Jenis Tagihan
                                            </th>
                                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Jumlah Tagihan
                                            </th>
                                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Sudah Dibayar
                                            </th>
                                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Sisa Tagihan
                                            </th>
                                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Jatuh Tempo
                                            </th>
                                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($bills as $bill)
                                            <tr>
                                                <td class="px-4 py-2">
                                                    {{ $bill['fee_type'] ?? '-' }}
                                                    @if(($bill['fee_type_type'] ?? null) === 'bulanan' && $bill['period_year'] && $bill['period_month'])
                                                        - {{ \Carbon\Carbon::create($bill['period_year'], $bill['period_month'], 1)->isoFormat('MMMM YYYY') }}
                                                    @endif
                                                </td>
                                                <td class="px-4 py-2 text-right">
                                                    Rp {{ number_format($bill['amount'] ?? 0, 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 py-2 text-right text-green-600">
                                                    Rp {{ number_format($bill['paid'] ?? 0, 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 py-2 text-right font-semibold text-red-600">
                                                    Rp {{ number_format($bill['remaining'] ?? 0, 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 py-2 text-center">
                                                    {{ isset($bill['due_date']) ? \Carbon\Carbon::parse($bill['due_date'])->isoFormat('D MMM YYYY') : '-' }}
                                                </td>
                                                <td class="px-4 py-2 text-center">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                        @if(($bill['status'] ?? '') === 'belum_dibayar')
                                                            bg-red-100 text-red-800
                                                        @elseif(($bill['status'] ?? '') === 'dicicil')
                                                            bg-yellow-100 text-yellow-800
                                                        @else
                                                            bg-gray-100 text-gray-800
                                                        @endif">
                                                        {{ ucfirst(str_replace('_', ' ', $bill['status'] ?? '-')) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3 text-right text-sm">
                                <span class="text-gray-600">Total tunggakan untuk riwayat kelas ini:</span>
                                <span class="font-bold text-red-600">
                                    Rp {{ number_format($enrollment->total_arrears ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</x-app-layout>
