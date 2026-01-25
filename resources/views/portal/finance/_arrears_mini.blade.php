@if(($totalArrears ?? 0) > 0)
  <div class="mt-3 rounded border border-amber-200 bg-amber-50 p-3">
    <div class="mb-2 text-amber-800 font-medium">
      Jangan lupa membayar tunggakan ke sekolah.
    </div>

    <div class="text-sm">
      <div class="mb-2">
        <span class="font-semibold">Total Tunggakan:</span>
        <span class="font-bold text-red-600">
          Rp {{ number_format($totalArrears, 0, ',', '.') }}
        </span>
      </div>

      <div class="overflow-x-auto rounded border bg-white">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-600">
            <tr>
              <th class="px-3 py-2 text-left">Jenis Tagihan</th>
              <th class="px-3 py-2 text-right">Sisa</th>
              <th class="px-3 py-2 text-center">Jatuh Tempo</th>
            </tr>
          </thead>
          <tbody class="divide-y">
          @foreach(($unpaidBills ?? collect()) as $bill)
            <tr>
              <td class="px-3 py-2">
                {{ $bill->feeType->name }}
                @if ($bill->feeType->type === 'bulanan')
                  - {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}
                @endif
              </td>
              <td class="px-3 py-2 text-right font-semibold text-red-600">
                Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
              </td>
              <td class="px-3 py-2 text-center">
                {{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@else
  <div class="mt-3 rounded border border-emerald-200 bg-emerald-50 p-3 text-emerald-800 text-sm">
    Anda tidak memiliki tunggakan. 🎉
  </div>
@endif
