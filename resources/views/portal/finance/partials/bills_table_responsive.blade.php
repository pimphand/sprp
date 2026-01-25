@php
  use Carbon\Carbon;
@endphp

{{-- Desktop (md+) --}}
<div class="hidden md:block overflow-x-auto border rounded-lg">
  <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jenis Tagihan</th>
        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200 text-sm">
    @forelse($bills as $bill)
      <tr>
        <td class="px-4 py-2 whitespace-nowrap">
          {{ $bill->feeType->name }}
          @if ($bill->feeType->type === 'bulanan')
            <span class="text-xs text-gray-500">- {{ Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}</span>
          @endif
        </td>
        <td class="px-4 py-2 whitespace-nowrap text-right">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
        <td class="px-4 py-2 whitespace-nowrap text-center">{{ Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</td>
        <td class="px-4 py-2 whitespace-nowrap text-center">
          <x-status-badge :status="$bill->status" />
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="4" class="px-4 py-3 text-center text-gray-500">Tidak ada data.</td>
      </tr>
    @endforelse
    </tbody>
  </table>
</div>

{{-- Mobile (< md) --}}
<div class="md:hidden space-y-2">
  @forelse($bills as $bill)
    <div class="rounded-lg border bg-white p-3">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="font-medium text-sm leading-5 truncate">
            {{ $bill->feeType->name }}
            @if ($bill->feeType->type === 'bulanan')
              <span class="text-xs text-gray-500">- {{ Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMM YYYY') }}</span>
            @endif
          </div>
          <div class="mt-1 text-xs text-gray-600">
            Jatuh tempo: <span class="font-medium">{{ Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</span>
          </div>
        </div>
        <x-status-badge :status="$bill->status" class="shrink-0" />
      </div>

      <div class="mt-2 flex items-center justify-between">
        <div class="text-xs text-gray-500">Jumlah</div>
        <div class="text-sm font-semibold">Rp {{ number_format($bill->amount, 0, ',', '.') }}</div>
      </div>
    </div>
  @empty
    <div class="rounded-lg border bg-white p-3 text-sm text-gray-600">Tidak ada data.</div>
  @endforelse
</div>
