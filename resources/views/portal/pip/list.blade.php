@extends('layouts.app')

@section('header')
  <h1 class="text-lg font-semibold">Program Indonesia Pintar (PIP)</h1>
@endsection

@section('content')
  @includeIf('layouts.partials.flash')

  @if($message)
    <div class="rounded border border-yellow-200 bg-yellow-50 text-yellow-800 px-4 py-3">{{ $message }}</div>
  @endif

  @if($items->isNotEmpty())

    {{-- ======= Mobile: Cards ======= --}}
    <div class="space-y-3 md:hidden">
      @foreach($items as $n)
        <div class="rounded-lg border bg-white p-3 shadow-sm">
          <div class="flex items-start justify-between gap-3">
            <div>
              <div class="text-sm font-semibold">
                Tahun {{ $n->fiscal_year ?? '—' }}
              </div>
              <div class="text-sm text-gray-800">
                {{ $n->student_name }}
              </div>
              <div class="text-xs text-gray-500">
                NISN: {{ $n->nisn ?: '—' }}
              </div>
            </div>
            <a href="{{ route('portal.pip.show', $n) }}"
               class="shrink-0 rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700">
              Lihat
            </a>
          </div>

          <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
            <div class="rounded-md bg-gray-50 p-2">
              <div class="text-xs text-gray-500">Tahap Nominasi</div>
              <div class="font-medium">{{ $n->nomination_stage ?? '—' }}</div>
            </div>
            <div class="rounded-md bg-gray-50 p-2 text-right">
              <div class="text-xs text-gray-500">Nominal</div>
              <div class="font-semibold">Rp {{ number_format((int)($n->amount ?? 0), 0, ',', '.') }}</div>
            </div>
          </div>

          <div class="mt-2">
            @php
              $label = method_exists($n,'statusLabel') ? $n->statusLabel() : ($n->status_step ?? '-');
              $badgeClass = 'bg-gray-100 text-gray-800';
              if ((int)($n->status_step ?? 0) >= 6)       $badgeClass = 'bg-green-100 text-green-800';
              else if ((int)($n->status_step ?? 0) >= 5)  $badgeClass = 'bg-blue-100 text-blue-800';
              else if ((int)($n->status_step ?? 0) >= 3)  $badgeClass = 'bg-yellow-100 text-yellow-800';
              else                                        $badgeClass = 'bg-red-100 text-red-800';
            @endphp
            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $badgeClass }}">
              {{ $label }}
            </span>
          </div>
        </div>
      @endforeach
    </div>

    {{-- ======= Desktop: Table ======= --}}
    <div class="mt-3 hidden rounded border bg-white overflow-hidden md:block">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-2 text-left font-semibold w-24">Tahun</th>
            <th class="p-2 text-left font-semibold">Nama</th>
            <th class="p-2 text-left font-semibold">NISN</th>
            <th class="p-2 text-left font-semibold">Tahap Nominasi</th>
            <th class="p-2 text-right font-semibold w-32">Nominal</th>
            <th class="p-2 text-left font-semibold w-48">Status</th>
            <th class="p-2 text-left font-semibold w-24">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach($items as $n)
            <tr class="align-top">
              <td class="p-2">{{ $n->fiscal_year ?? '—' }}</td>
              <td class="p-2">{{ $n->student_name }}</td>
              <td class="p-2">{{ $n->nisn }}</td>
              <td class="p-2">{{ $n->nomination_stage ?? '—' }}</td>
              <td class="p-2 text-right">Rp {{ number_format((int)($n->amount ?? 0),0,',','.') }}</td>
              <td class="p-2">
                {{ method_exists($n,'statusLabel') ? $n->statusLabel() : ($n->status_step ?? '-') }}
              </td>
              <td class="p-2">
                <a href="{{ route('portal.pip.show', $n) }}"
                   class="inline-flex items-center rounded bg-indigo-600 px-3 py-1.5 text-xs text-white hover:bg-indigo-700">
                  Lihat
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

  @endif
@endsection
