<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-600 leading-tight">
            Rincian Tunggakan: {{ $student->full_name }}
        </h2>
    </x-slot>

    {{-- TAMBAHAN: Area Notifikasi Flash Message --}}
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
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                
                <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <a href="{{ route('arrears.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        &larr; Kembali ke Daftar Tunggakan
                    </a>

                    @php $me = auth()->user(); @endphp
                    @if($me->hasAnyRole(['bendahara_sekolah','staf_keuangan','admin_sekolah']))
                        
                        {{-- LOGIC TOMBOL CETAK (Menggunakan variabel $isPublished dari controller) --}}
                        @if(isset($isPublished) && $isPublished)
                            <a href="{{ route('arrears.letter', $student) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak Surat Tunggakan
                            </a>
                        @else
                            <div class="flex items-center text-gray-400 italic text-sm bg-gray-100 px-4 py-2 rounded-md border border-gray-200 cursor-not-allowed" title="Menunggu Kepala Sekolah menerbitkan surat tagihan bulan ini">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Menunggu Publish Kepsek
                            </div>
                        @endif

                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8 bg-gray-50 p-4 rounded-lg border">
                    <div>
                        <p class="text-sm text-gray-500">Nama Siswa</p>
                        <p class="font-bold text-lg">{{ $student->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">NIS</p>
                        <p class="font-bold text-lg">{{ $student->nis }}</p>
                    </div>
                    <div class="md:col-span-2 border-t pt-2 mt-2">
                        <p class="text-sm text-gray-500">Total Tunggakan Keseluruhan</p>
                        <p class="text-3xl text-red-600 font-bold">Rp {{ number_format($totalArrears, 0, ',', '.') }}</p>
                    </div>
                </div>

                @forelse($enrollments as $enrollment)
                    <div class="mb-8">
                        <div class="p-3 bg-gray-100 rounded-t-lg border flex justify-between items-center flex-wrap">
                            <h3 class="font-semibold text-gray-800">
                                Riwayat Kelas: {{ $enrollment->studentClass->name }} 
                            </h3>
                            <div class="text-right">
                                <span class="text-xs px-2 py-1 rounded-full uppercase font-bold {{ in_array($enrollment->status, ['aktif']) ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                    {{ str_replace('_', ' ', $enrollment->status) }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">T.A. {{ $enrollment->academicYear->name }}</div>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 px-4 py-2 border-l border-r text-xs text-gray-500 flex gap-4">
                            @if(in_array($enrollment->status, ['keluar', 'lulus', 'naik_kelas']))
                                <span>Tanggal Selesai: {{ \Carbon\Carbon::parse($enrollment->end_date)->isoFormat('D MMMM YYYY') }}</span>
                            @else
                                <span>Tanggal Aktif: {{ \Carbon\Carbon::parse($enrollment->start_date)->isoFormat('D MMMM YYYY') }}</span>
                            @endif
                        </div>

                        <div class="overflow-x-auto border-l border-r border-b rounded-b-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Tagihan</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Tagihan</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sudah Dibayar</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Tagihan</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($billsByEnrollment->get($enrollment->id, []) as $bill)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <div class="font-medium text-gray-900">{{ $bill->feeType->name }}</div>
                                                @if ($bill->feeType->type === 'bulanan')
                                                    <div class="text-xs text-gray-500">
                                                        {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-green-600">Rp {{ number_format($bill->payments_sum_amount_paid, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-red-500">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">{{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full @if($bill->status == 'belum_dibayar') bg-red-100 text-red-800 @else bg-yellow-100 text-yellow-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $bill->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 italic">Tidak ada tagihan menunggak untuk riwayat kelas ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-500 font-medium">Siswa ini tidak memiliki tunggakan yang sudah jatuh tempo.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>