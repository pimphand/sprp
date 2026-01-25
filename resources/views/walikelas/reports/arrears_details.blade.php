<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700 leading-tight text-center sm:text-left">
            Rincian Tunggakan<br class="sm:hidden"/>
            <span class="text-gray-500 text-sm sm:text-base">{{ $student->full_name }}</span>
        </h2>
    </x-slot>

    <div class="space-y-8 p-3 sm:p-6">
        <div class="bg-white shadow-sm rounded-lg">
            <div class="p-4 sm:p-6 text-gray-900">
                <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <a href="{{ route('walikelas.reports.arrears.index') }}" 
                       class="inline-flex items-center px-3 py-2 bg-gray-200 border border-transparent rounded-md font-medium text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                        ← Kembali
                    </a>
                    <p class="text-2xl font-bold text-red-500 text-right sm:text-left">
                        Rp {{ number_format($totalArrears, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Info siswa --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                    <div>
                        <p class="font-semibold text-gray-700 text-sm">Nama Siswa</p>
                        <p>{{ $student->full_name }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-700 text-sm">NIS</p>
                        <p>{{ $student->nis }}</p>
                    </div>
                </div>

                {{-- MOBILE CARD VIEW --}}
                <div class="md:hidden space-y-3">
                    @forelse($unpaidBills as $bill)
                        <div class="border rounded-lg p-4 bg-white shadow-sm">
                            <div class="font-semibold text-gray-900 text-sm">
                                {{ $bill->feeType->name }}
                                @if ($bill->feeType->type === 'bulanan')
                                    <span class="text-gray-500">
                                        - {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}
                                    </span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-500 mt-1">Jatuh Tempo: {{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</div>

                            <div class="mt-2 text-sm">
                                <div class="flex justify-between">
                                    <span>Tagihan:</span>
                                    <span>Rp {{ number_format($bill->amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-green-600">
                                    <span>Sudah Dibayar:</span>
                                    <span>Rp {{ number_format($bill->payments_sum_amount_paid, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-red-600 font-semibold">
                                    <span>Sisa:</span>
                                    <span>Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="border rounded-lg p-4 text-center text-gray-500">
                            Siswa ini tidak memiliki tunggakan yang sudah jatuh tempo.
                        </div>
                    @endforelse
                </div>

                {{-- DESKTOP TABLE VIEW --}}
                <div class="hidden md:block overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase text-xs">Jenis Tagihan</th>
                                <th class="px-6 py-3 text-right font-medium text-gray-600 uppercase text-xs">Jumlah Tagihan</th>
                                <th class="px-6 py-3 text-right font-medium text-gray-600 uppercase text-xs">Sudah Dibayar</th>
                                <th class="px-6 py-3 text-right font-medium text-gray-600 uppercase text-xs">Sisa Tagihan</th>
                                <th class="px-6 py-3 text-center font-medium text-gray-600 uppercase text-xs">Jatuh Tempo</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($unpaidBills as $bill)
                                <tr>
                                    <td class="px-6 py-3">
                                        {{ $bill->feeType->name }}
                                        @if ($bill->feeType->type === 'bulanan')
                                            - {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3 text-right text-green-600">Rp {{ number_format($bill->payments_sum_amount_paid, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3 text-right font-semibold text-red-600">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3 text-center">{{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Siswa ini tidak memiliki tunggakan yang sudah jatuh tempo.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
