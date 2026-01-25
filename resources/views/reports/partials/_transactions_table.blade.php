{{-- File: resources/views/reports/partials/_transactions_table.blade.php --}}
@php $lastReceiptNumber = null; @endphp

{{-- === MOBILE CARD VIEW === --}}
<div class="md:hidden space-y-3">
  @forelse($payments as $payment)
    @if ($payment->receipt_number !== $lastReceiptNumber)
      @php
        $group = $payments->where('receipt_number', $payment->receipt_number);
        $first = $group->first();
        $total = $group->sum('amount_paid');
      @endphp
      <div class="border rounded-lg p-4 bg-white shadow-sm">
        <div class="flex justify-between items-center mb-1">
          <p class="font-semibold text-gray-800 text-sm">{{ $first->student->full_name }}</p>
          <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($first->payment_date)->format('d/m/Y') }}</span>
        </div>
        <p class="text-xs text-gray-500 mb-1">{{ $first->receipt_number }}</p>
        <div class="text-xs mb-2">
          @foreach ($group as $row)
            <div class="flex justify-between">
              <span>{{ $row->bill->feeType->name }}
                @if($row->bill->feeType->type == 'bulanan')
                  <span class="text-gray-500">({{ \Carbon\Carbon::create($row->bill->period_year, $row->bill->period_month, 1)->isoFormat('MMMM YYYY') }})</span>
                @endif
              </span>
              <span>Rp {{ number_format($row->amount_paid, 0, ',', '.') }}</span>
            </div>
          @endforeach
        </div>
        <div class="flex justify-between text-sm font-semibold">
          <span class="text-gray-700">Total:</span>
          <span class="text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        <div class="mt-2 flex justify-between text-xs text-gray-600">
          <span>Petugas: {{ $first->user->name ?? '-' }}</span>
                      @if($showActions ?? true)
          <a href="{{ route('payments.receipt', $first->receipt_number) }}" class="text-indigo-600 hover:underline">Cetak</a>
          @endif
        </div>
      </div>
      @php $lastReceiptNumber = $payment->receipt_number; @endphp
    @endif
  @empty
    <div class="border rounded-lg p-4 text-center text-gray-500">Tidak ada data transaksi.</div>
  @endforelse
</div>

{{-- === DESKTOP TABLE VIEW === --}}
<div class="hidden md:block overflow-x-auto">
  <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">No. Kwitansi</th>
        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Uraian Pembayaran</th>
        <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Petugas</th>
        @if($showActions ?? true)
          <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
        @endif
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
      @forelse($payments as $payment)
        <tr>
          @if ($payment->receipt_number !== $lastReceiptNumber)
            @php $rowspanCount = $payments->where('receipt_number', $payment->receipt_number)->count(); @endphp
            <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
              {{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}
            </td>
            <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
              {{ $payment->receipt_number }}
            </td>
            <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
              {{ $payment->student->full_name }}
              <p class="text-xs font-semibold" style="color:#16a34a;">
                {{ $payment->student->enrollments->first()?->studentClass?->name ?? 'Tanpa Kelas' }}
              </p>
            </td>
          @endif

          <td class="px-3 py-4">
            {{ $payment->bill->feeType->name }}
            @if($payment->bill->feeType->type == 'bulanan' && $payment->bill->period_month)
              <span class="text-xs text-gray-500">
                ({{ \Carbon\Carbon::create($payment->bill->period_year, $payment->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
              </span>
            @endif
          </td>
          <td class="px-3 py-4 text-right whitespace-nowrap">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>

          @if ($payment->receipt_number !== $lastReceiptNumber)
            <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
              {{ $payment->user->name ?? '-' }}
            </td>
            @if($showActions ?? true)
              <td class="px-3 py-4 text-center align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
                <a href="{{ route('payments.receipt', $payment->receipt_number) }}" class="text-indigo-600 hover:text-indigo-900">Cetak</a>
              </td>
            @endif
          @endif
        </tr>
        @php $lastReceiptNumber = $payment->receipt_number; @endphp
      @empty
        <tr>
          <td colspan="{{ ($showActions ?? true) ? '7' : '6' }}" class="text-center py-5 text-gray-500">
            Tidak ada data transaksi yang cocok dengan filter.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4" id="transactions-pagination">
  {{ $payments->onEachSide(1)->withQueryString()->links() }}
</div>
