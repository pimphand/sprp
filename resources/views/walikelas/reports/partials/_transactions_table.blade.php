@php
use Carbon\Carbon;
function rupiah($v){ return 'Rp '.number_format((float)$v,0,',','.'); }
$payments = $payments ?? ($transactions ?? collect());
@endphp

<style>
  table.sticky-header thead th {
    position: sticky; top: 0; background: #f9fafb; z-index: 10;
  }
  tr.hover-highlight:hover td { background-color: #f1f5f9; transition: background-color .2s ease; }
</style>

{{-- ============ DESKTOP VIEW ============ --}}
<div class="hidden md:block transition-opacity duration-300 ease-in-out" id="transactions-table">
  <div class="overflow-x-auto border rounded-lg max-h-[75vh]">
    <table class="min-w-full text-sm sticky-header divide-y divide-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-4 py-2 text-left font-semibold text-gray-600 uppercase text-xs">Tanggal</th>
          <th class="px-4 py-2 text-left font-semibold text-gray-600 uppercase text-xs">No. Kwitansi</th>
          <th class="px-4 py-2 text-left font-semibold text-gray-600 uppercase text-xs">Nama Siswa</th>
          <th class="px-4 py-2 text-left font-semibold text-gray-600 uppercase text-xs">Uraian Pembayaran</th>
          <th class="px-4 py-2 text-right font-semibold text-gray-600 uppercase text-xs">Jumlah</th>
          <th class="px-4 py-2 text-left font-semibold text-gray-600 uppercase text-xs">Petugas</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100 bg-white">
        @forelse($payments as $tx)
          @php
            $tanggal = Carbon::parse($tx->payment_date ?? $tx->created_at)->format('d/m/Y');
            $total = collect($tx->details)->sum('amount');
            $uraian = collect($tx->details)->map(function($d){
              $fee = $d['fee'] ?? '-';
              if(stripos($fee,'SPP')!==false && $d['month'] && $d['year']){
                $bulan = Carbon::create($d['year'],$d['month'])->isoFormat('MMMM YYYY');
                $fee .= " ({$bulan})";
              }
              return $fee;
            });
          @endphp

          <tr class="hover-highlight align-top">
            <td class="px-4 py-2 whitespace-nowrap">{{ $tanggal }}</td>
            <td class="px-4 py-2 whitespace-nowrap">{{ $tx->receipt_number ?? '-' }}</td>
            <td class="px-4 py-2">
              <div class="font-medium text-gray-900">{{ $tx->student->full_name ?? '—' }}</div>
              <div class="text-xs text-gray-500">{{ $tx->student->nis ?? '-' }}</div>
            </td>
            <td class="px-4 py-2 text-gray-800">
              {!! $uraian->implode('<br>') !!}
            </td>
            <td class="px-4 py-2 text-right text-gray-900 font-semibold">
              {!! collect($tx->details)->map(fn($d)=>rupiah($d['amount']))->implode('<br>') !!}
            </td>
            <td class="px-4 py-2 text-gray-700 whitespace-nowrap">
            {{ $tx->user->name ?? '-' }}
        </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="py-6 text-center text-gray-500">Tidak ada transaksi untuk kriteria ini.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{!! $payments->links() !!}</div>
</div>

{{-- ============ MOBILE VIEW ============ --}}
<div class="md:hidden space-y-3" id="transactions-cards">
  @forelse($payments as $tx)
    @php
      $tanggal = Carbon::parse($tx->payment_date ?? $tx->created_at)->isoFormat('D MMM YYYY');
      $uraian = collect($tx->details)->map(function($d){
        $fee = $d['fee'] ?? '-';
        if(stripos($fee,'SPP')!==false && $d['month'] && $d['year']){
          $bulan = Carbon::create($d['year'],$d['month'])->isoFormat('MMMM YYYY');
          $fee .= " ({$bulan})";
        }
        return $fee.' - '.rupiah($d['amount']);
      });
    @endphp

    <div class="border rounded-lg bg-white p-4 shadow-sm hover:bg-gray-50 transition">
      <div class="flex justify-between text-xs text-gray-500 mb-1">
        <span>{{ $tanggal }}</span>
        <span>{{ $tx->user->name ?? '-' }}</span>
      </div>
      <div class="font-semibold text-gray-900">{{ $tx->student->full_name ?? '—' }}</div>
      <div class="text-xs text-gray-500 mb-1">NIS: {{ $tx->student->nis ?? '-' }}</div>
      <div class="text-sm text-gray-600 mb-1">Kwitansi: <b>{{ $tx->receipt_number ?? '-' }}</b></div>
      <div class="text-sm text-gray-700">{!! $uraian->implode('<br>') !!}</div>
    </div>
  @empty
    <div class="p-6 text-center text-gray-500 border rounded-lg">
      Tidak ada transaksi untuk kriteria ini.
    </div>
  @endforelse
  <div class="mt-3">{!! $payments->links() !!}</div>
</div>
