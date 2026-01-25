@extends('portal.layout')

@section('content')
@php
    // Jika controller sudah mengirim $arrearsByAy, gunakan itu.
    // Kalau belum, kita kelompokkan di view dari $unpaidBills (compat).
    $groups = isset($arrearsByAy) && $arrearsByAy instanceof \Illuminate\Support\Collection
        ? $arrearsByAy
        : collect($unpaidBills ?? [])->groupBy(fn($b) => optional($b->academicYear)->name ?? 'TA Tidak Diketahui');

    $overallTotal = isset($totalArrears) ? (float) $totalArrears
        : (float) $groups->flatten()->sum(fn($b) => (float) $b->remaining_amount);
@endphp

    {{-- TOTAL KESELURUHAN --}}
    <div class="mb-6">
        <p class="font-bold">Total Tunggakan Keseluruhan:</p>
        <p class="text-2xl text-red-600 font-extrabold">
            Rp {{ number_format($overallTotal, 0, ',', '.') }}
        </p>
    </div>

    {{-- LIST PER TAHUN AJARAN (toggle) --}}
    <div class="space-y-4">
        @forelse($groups as $ayName => $bills)
            @php
                $groupTotal = (float) $bills->sum(fn($b) => (float) $b->remaining_amount);
                $itemCount  = $bills->count();
                // default tertutup
            @endphp

            <details class="rounded-lg border bg-white shadow-sm overflow-hidden group" x-data>
                <summary
                    class="flex cursor-pointer items-center justify-between gap-3 bg-indigo-50/60 p-3 hover:bg-indigo-100 focus:outline-none">
                    <div class="min-w-0">
                        <div class="font-semibold truncate">{{ $ayName }}</div>
                        <div class="text-xs text-gray-600">
                            {{ $itemCount }} tagihan • Total:
                            <span class="font-semibold text-red-600">
                                Rp {{ number_format($groupTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    <svg class="h-5 w-5 text-gray-500 transition-transform group-open:rotate-180"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </summary>

                <div class="p-3">
                    {{-- Desktop: tabel --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jenis Tagihan</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Sisa Tagihan</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
                            </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100 text-sm">
                            @foreach($bills as $bill)
                                <tr>
                                    <td class="px-4 py-2">
                                        {{ $bill->feeType->name }}
                                        @if(($bill->feeType->type ?? null) === 'bulanan')
                                            <span class="text-xs text-gray-500">
                                                — {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-right font-semibold text-red-600">
                                        Rp {{ number_format((float)$bill->remaining_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        {{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-2 text-right text-sm" colspan="2">Total Tunggakan TA {{ $ayName }}</th>
                                <th class="px-4 py-2 text-center text-sm font-bold text-red-600">
                                    Rp {{ number_format($groupTotal, 0, ',', '.') }}
                                </th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Mobile: kartu --}}
                    <div class="md:hidden space-y-3">
                        @foreach($bills as $bill)
                            <div class="rounded-lg border p-3">
                                <div class="text-sm font-medium">
                                    {{ $bill->feeType->name }}
                                    @if(($bill->feeType->type ?? null) === 'bulanan')
                                        <span class="text-xs text-gray-500">
                                            ({{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }})
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-1 flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Jatuh Tempo:</span>
                                    <span>{{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</span>
                                </div>
                                <div class="mt-1 flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Sisa Tagihan:</span>
                                    <span class="font-semibold text-red-600">
                                        Rp {{ number_format((float)$bill->remaining_amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach

                        <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3 font-semibold">
                            <span>Total TA {{ $ayName }}</span>
                            <span class="text-red-600">Rp {{ number_format($groupTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </details>
        @empty
            <div class="rounded-lg border bg-white p-4 text-center text-gray-600">
                Selamat, Anda tidak memiliki tunggakan!
            </div>
        @endforelse
    </div>
@endsection
