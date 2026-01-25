@extends('portal.layout')

@section('content')
<h3 class="text-lg font-semibold leading-6 text-gray-900 mb-4">Riwayat Pembayaran</h3>

<div class="space-y-3">
  @forelse($groups as $ayName => $g)
    <div x-data="{open:false}" class="border rounded-lg overflow-hidden">
      <button type="button"
              @click="open=!open"
              class="w-full flex items-center justify-between px-3 py-2 bg-gray-50 hover:bg-gray-100">
        <div class="text-left">
          <div class="font-semibold">{{ $ayName }}</div>
          <div class="text-xs text-gray-600">
            Total dibayar: <span class="font-medium">Rp {{ number_format($g['total_amount'],0,',','.') }}</span>
            • Kwitansi: {{ $g['receipt_count'] }}
          </div>
        </div>
        <svg class="h-4 w-4 text-gray-500 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>

      <div x-show="open" x-collapse>
        @foreach($g['receipts'] as $rcp)
          <div class="border-t px-3 py-2">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
              <div class="text-sm">
                <span class="font-semibold">No. Kwitansi: {{ $rcp['receipt'] }}</span>
                <span class="text-gray-600">• Tanggal: {{ \Carbon\Carbon::parse($rcp['date'])->isoFormat('D MMMM YYYY') }}</span>

                @if($rcp['is_historical'])
                  <span class="ml-2 inline-flex items-center rounded-full bg-amber-100 text-amber-800 px-2 py-0.5 text-[11px] font-semibold">
                    Impor Historis
                  </span>
                @endif
              </div>

              {{-- Link unduh: hanya non-HIST, tanpa target _blank --}}
              @unless($rcp['is_historical'])
                <a href="{{ route('portal.finance.receipt', $rcp['receipt']) }}"
                   class="text-sm text-indigo-600 hover:underline self-start sm:self-auto">
                  Unduh Kwitansi
                </a>
              @endunless
            </div>

            <div class="mt-2 overflow-hidden rounded-md border">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-3 py-2 text-left text-[11px] uppercase tracking-wide text-gray-500">Jenis Tagihan</th>
                    <th class="px-3 py-2 text-right text-[11px] uppercase tracking-wide text-gray-500">Nominal</th>
                  </tr>
                </thead>
                <tbody class="divide-y">
                  @foreach($rcp['rows'] as $p)
                    <tr>
                      <td class="px-3 py-2">
                        {{ $p->bill?->feeType?->name ?? 'Pembayaran' }}
                        @if(optional($p->bill?->feeType)->type === 'bulanan' && $p->bill?->period_month)
                          <span class="text-xs text-gray-500">({{ \Carbon\Carbon::create($p->bill->period_year, $p->bill->period_month, 1)->isoFormat('MMMM YYYY') }})</span>
                        @endif
                      </td>
                      <td class="px-3 py-2 text-right">Rp {{ number_format($p->amount_paid,0,',','.') }}</td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr class="bg-gray-50 font-semibold">
                    <td class="px-3 py-2 text-right">Total</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($rcp['total'],0,',','.') }}</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @empty
    <p class="text-center text-gray-500">Belum ada riwayat pembayaran.</p>
  @endforelse
</div>
@endsection
