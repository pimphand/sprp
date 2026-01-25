@extends('portal.layout')

@section('content')
<h2 class="text-xl font-semibold mb-4">Daftar Ujian</h2>

@if($exams->isEmpty())
  <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
    Belum ada data ujian yang relevan untuk Anda.
  </div>
@else
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($exams as $exam)
      @php
        $el = $eligibilities[$exam->id] ?? ['is_eligible'=>false,'has_override'=>false];
        // badge status waktu
        [$stateText, $stateClass] = match($exam->state ?? 'upcoming') {
          'ongoing'  => ['Berlangsung', 'bg-green-100 text-green-700 border-green-200'],
          'upcoming' => ['Mendatang',  'bg-sky-100 text-sky-700 border-sky-200'],
          'past'     => ['Selesai',    'bg-gray-100 text-gray-700 border-gray-200'],
          default    => ['—',          'bg-gray-100 text-gray-700 border-gray-200'],
        };
      @endphp

      <div class="border rounded-lg p-4 bg-white shadow-sm flex flex-col">
        <div class="flex items-start justify-between gap-2 mb-2">
          <h3 class="font-bold leading-snug">{{ $exam->name }}</h3>
          <div class="flex items-center gap-1">
            <span class="text-[11px] px-2 py-0.5 rounded border {{ $stateClass }}">{{ $stateText }}</span>
            @unless($exam->is_active)
              <span class="text-[11px] px-2 py-0.5 rounded border bg-rose-100 text-rose-700 border-rose-200">Nonaktif</span>
            @endunless
          </div>
        </div>

        <p class="text-xs text-gray-500">
          Tahun Ajaran: {{ $exam->academicYear->name ?? '-' }}<br>
          Pelaksanaan:
          {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM YYYY') }}
          - {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMM YYYY') }}
        </p>

        <div class="mt-3 flex items-center gap-2">
          @if($el['is_eligible'])
            <span class="text-[11px] px-2 py-0.5 rounded bg-green-100 text-green-700 border border-green-200">Lolos</span>
          @else
            <span class="text-[11px] px-2 py-0.5 rounded bg-red-100 text-red-700 border border-red-200">Belum</span>
          @endif
          @if(($el['is_eligible'] ?? false) && ($el['has_override'] ?? false))
            <span class="text-[11px] px-2 py-0.5 rounded bg-blue-100 text-blue-700 border border-blue-200">Dispensasi</span>
          @endif
        </div>

        <div class="mt-4">
          <a href="{{ route('portal.exams.show', $exam) }}"
             class="inline-block px-3 py-2 text-sm bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
            Lihat Detail
          </a>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
