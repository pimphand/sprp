{{-- props:
    - $groups     : array<int, \Illuminate\Support\Collection<Bill>>
    - $totals     : array<int,int>
    - $yearLabels : array<int,string>
    - $context    : 'arrears' | 'paid'
--}}

<div x-data="{ open: null }" class="space-y-3">
    @php
        $fmt = fn($n) => 'Rp ' . number_format((int)$n, 0, ',', '.');
        $empty = empty($groups) || collect($groups)->flatten(1)->isEmpty();
    @endphp

    @if($empty)
        <div class="border rounded-lg bg-white p-4 text-sm text-gray-500">Tidak ada data.</div>
    @endif

    @foreach($groups as $ayId => $items)
        @php
            $label = $yearLabels[$ayId] ?? ($ayId ? "TA #$ayId" : 'Tanpa Tahun Ajaran');
            $total = $totals[$ayId] ?? 0;

            $badgeClasses = $context === 'arrears'
                ? 'bg-red-100 text-red-800'
                : 'bg-emerald-100 text-emerald-800';
        @endphp

        <div class="border rounded-lg bg-white overflow-hidden">
            {{-- Header toggle --}}
            <button type="button"
                    @click="open = (open === {{ $ayId }}) ? null : {{ $ayId }}"
                    class="w-full flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                <div class="text-left">
                    <div class="font-semibold">{{ $label }}</div>
                    <div class="text-xs text-gray-500">
                        {{ $items->count() }} item ·
                        <span class="px-2 py-0.5 rounded-full text-[11px] {{ $badgeClasses }}">
                            {{ $context === 'arrears' ? 'Total Tunggakan' : 'Total Dibayar' }}: {{ $fmt($total) }}
                        </span>
                    </div>
                </div>
                <svg class="h-5 w-5 text-gray-500 transition-transform"
                     :class="open === {{ $ayId }} ? 'rotate-180' : ''"
                     viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                </svg>
            </button>

            {{-- Body detail (default tertutup) --}}
            <div x-show="open === {{ $ayId }}" x-cloak class="px-4 pb-4">
                @include('portal.finance.partials.bills_table', ['bills' => $items])
            </div>
        </div>
    @endforeach
</div>
