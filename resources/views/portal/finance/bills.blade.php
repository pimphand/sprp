@extends('portal.layout')

@section('content')
<div class="space-y-8">
  {{-- ===================== AKAN DATANG ===================== --}}
  <section>
    <h3 class="text-base md:text-lg font-semibold mb-3">Tagihan Akan Datang</h3>
    @include('portal.finance.partials.bills_table_responsive', ['bills' => $upcomingBills])
  </section>

  {{-- ===================== TUNGGAKAN ===================== --}}
  <section x-data>
    <h3 class="text-base md:text-lg font-semibold mb-3 text-red-600">Tagihan Jatuh Tempo (Tunggakan)</h3>

    @if($arrearsByAy->isEmpty())
      <p class="text-sm text-gray-600">Tidak ada tunggakan.</p>
    @else
      <div class="space-y-3">
        @foreach($arrearsByAy as $group)
          @php
            $year  = $group['year'];
            $label = $year?->name ?? 'Tahun Ajaran';
            $total = $group['total'] ?? 0;
            $items = $group['items'] ?? collect();
          @endphp
          <div x-data="{open:false}" class="border rounded-lg overflow-hidden">
            <button type="button"
              @click="open=!open"
              class="w-full flex items-center justify-between gap-3 px-3 py-2 md:px-4 md:py-3 bg-rose-50 hover:bg-rose-100">
              <div class="text-left">
                <div class="text-sm md:text-base font-medium">{{ $label }}</div>
                <div class="text-xs md:text-sm text-gray-600">Total tunggakan: <span class="font-semibold">Rp {{ number_format($total,0,',','.') }}</span></div>
              </div>
              <svg class="h-5 w-5 text-rose-700 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 111.06 1.061l-4.24 4.24a.75.75 0 01-1.06 0l-4.24-4.24a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
              </svg>
            </button>
            <div x-show="open" x-cloak class="p-3 md:p-4">
              @include('portal.finance.partials.bills_table_responsive', ['bills' => $items])
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  {{-- ===================== LUNAS ===================== --}}
  <section>
    <h3 class="text-base md:text-lg font-semibold mb-3 text-green-600">Tagihan Lunas</h3>

    @if($paidByAy->isEmpty())
      <p class="text-sm text-gray-600">Belum ada tagihan yang lunas.</p>
    @else
      <div class="space-y-3">
        @foreach($paidByAy as $group)
          @php
            $year  = $group['year'];
            $label = $year?->name ?? 'Tahun Ajaran';
            $total = $group['total'] ?? 0;
            $items = $group['items'] ?? collect();
          @endphp
          <div x-data="{open:false}" class="border rounded-lg overflow-hidden">
            <button type="button"
              @click="open=!open"
              class="w-full flex items-center justify-between gap-3 px-3 py-2 md:px-4 md:py-3 bg-emerald-50 hover:bg-emerald-100">
              <div class="text-left">
                <div class="text-sm md:text-base font-medium">{{ $label }}</div>
                <div class="text-xs md:text-sm text-gray-600">Total lunas: <span class="font-semibold">Rp {{ number_format($total,0,',','.') }}</span></div>
              </div>
              <svg class="h-5 w-5 text-emerald-700 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.939l3.71-3.71a.75.75 0 111.06 1.061l-4.24 4.24a.75.75 0 01-1.06 0l-4.24-4.24a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
              </svg>
            </button>
            <div x-show="open" x-cloak class="p-3 md:p-4">
              @include('portal.finance.partials.bills_table_responsive', ['bills' => $items])
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>
</div>
@endsection
