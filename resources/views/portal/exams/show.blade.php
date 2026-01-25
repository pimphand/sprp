@extends('portal.layout')

@section('content')
<div class="space-y-6"
     x-data="{
        selectedDay: '',
        schedules: @js($schedules->map(function($s){
            return [
                'day'   => $s->day,
                'date'  => \Carbon\Carbon::parse($s->date)->isoFormat('D MMM YYYY'),
                'start' => substr($s->start_time,0,5),
                'end'   => substr($s->end_time,0,5),
                'subject' => $s->subject_name,
                'class'   => optional($s->studentClass)->name ?? 'Semua Kelas',
            ];
        })),
        get days(){ return [...new Set(this.schedules.map(s=>s.day))]; },
        get filtered(){ return this.selectedDay ? this.schedules.filter(s=>s.day===this.selectedDay) : this.schedules; },
        init(){ if(this.schedules.length){ this.selectedDay = this.schedules[0].day } }
     }">
    {{-- Back to index --}}
<div class="mb-3">
  <a href="{{ route('portal.exams.index') }}"
     class="inline-flex items-center gap-2 px-3 py-2 rounded-md border border-gray-300 bg-white hover:bg-gray-50 text-sm">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Kembali ke Daftar Ujian
  </a>
</div>
    {{-- Header Ujian --}}
    <div class="bg-white p-6 shadow-sm rounded-lg">
        <h2 class="text-2xl font-semibold">{{ $exam->name }}</h2>
        <p class="text-sm text-gray-600">
            Tahun Ajaran: {{ $exam->academicYear->name ?? '-' }}<br>
            Waktu Pelaksanaan:
            {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM YYYY') }} –
            {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMM YYYY') }}
        </p>

        {{-- Status Kelayakan --}}
        <div class="mt-4 p-4 rounded-lg {{ $eligibility['is_eligible'] ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
            @if($eligibility['is_eligible'])
                <p class="font-bold text-green-800">Status: LOLOS VERIFIKASI</p>
                @if($eligibility['has_override'])
                    <p class="text-xs text-blue-700 mt-1">(Lolos via dispensasi/perjanjian yang disahkan)</p>
                @endif
            @else
                <p class="font-bold text-red-800">Status: BELUM MEMENUHI SYARAT</p>
                @if(!empty($eligibility['notes']))
                    <ul class="mt-2 list-disc ml-5 text-sm">
                        @foreach($eligibility['notes'] as $note)
                            <li>{{ $note }}</li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </div>
    </div>

    {{-- Persyaratan --}}
    <div class="bg-white p-6 shadow-sm rounded-lg">
        <h3 class="font-semibold mb-3">Persyaratan Ujian</h3>
        <div class="grid md:grid-cols-2 gap-3">
            @foreach($requirements as $req)
                <div class="border rounded-lg p-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $req->type==='finance' ? 'bg-emerald-500' : 'bg-sky-500' }}"></span>
                        <span class="font-medium">{{ $req->description }}</span>
                    </div>
                    <div class="text-[11px] text-gray-500 mt-1">
                        Type: {{ strtoupper($req->type) }}
                        @if($req->type==='finance' && $req->feeType)
                            – {{ $req->feeType->name }}
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Jadwal + Filter Hari --}}
    <div class="bg-white p-6 shadow-sm rounded-lg">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold">Jadwal Ujian Anda</h3>
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Hari:</label>
                <select x-model="selectedDay" class="form-select rounded-md text-sm">
                    <template x-for="d in days" :key="d">
                        <option x-text="d"></option>
                    </template>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full divide-y">
                <thead class="bg-gray-50">
                    <tr class="text-xs text-gray-500">
                        <th class="px-4 py-2 text-left">Hari</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Waktu</th>
                        <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                        <th class="px-4 py-2 text-left">Kelas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y text-sm">
                    <template x-for="(s, idx) in filtered" :key="idx">
                        <tr>
                            <td class="px-4 py-3" x-text="s.day"></td>
                            <td class="px-4 py-3" x-text="s.date"></td>
                            <td class="px-4 py-3" x-text="`${s.start}–${s.end}`"></td>
                            <td class="px-4 py-3" x-text="s.subject"></td>
                            <td class="px-4 py-3" x-text="s.class"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kartu Peserta (tampil hanya jika lolos) --}}
@if($eligibility['is_eligible'])
@php
    // data dasar
    $birth = $student->birth_place && $student->birth_date
        ? ($student->birth_place . ', ' . \Carbon\Carbon::parse($student->birth_date)->isoFormat('D MMM YYYY'))
        : ($student->birth_place ?: '-') . ', ' . (\Carbon\Carbon::parse($student->birth_date ?? null)?->isoFormat('D MMM YYYY') ?? '-');

    // ambil baris identitas (kop inline) + logo kiri/kanan bila ada
    $identityLines = method_exists($school, 'identityLines')
        ? $school->identityLines()->orderBy('sort_order')->get()
        : collect();

    $toPublicUrl = function (?string $relPath) {
        return $relPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($relPath) : null;
    };
    $logoLeft  = $toPublicUrl($school->logo_kiri ?? $school->logo_left ?? null);
    $logoRight = $toPublicUrl($school->logo_kanan ?? $school->logo_right ?? null);

    // data QR
    $qrPayload = json_encode([
        'school'        => $school->name,
        'exam'          => $exam->name,
        'academic_year' => $exam->academicYear->name ?? null,
        'student_name'  => $student->full_name,
        'nis'           => $student->nis,
        'nisn'          => $student->nisn,
        'class'         => optional($student->currentEnrollment->studentClass)->name,
        'room'          => $assignment->room_number ?? null,
        'seat'          => $assignment->seat_number ?? null,
        'issued_at'     => now()->toIso8601String(),
    ], JSON_UNESCAPED_UNICODE);
@endphp

<style>
  /* --- Skala responsif untuk kartu (berlaku hanya di halaman ini) --- */
  .exam-card { 
    /* landscape ID-card: 85.6 x 54 => rasio ~1.586 */
    aspect-ratio: 85.6 / 54;
    border-radius: 14px;
  }
  /* Semua ukuran pakai clamp(min, preferred, max) supaya elastis di hp & desktop */
  .ec-kop     { font-size: clamp(10px, 1.4vw, 12px); line-height: 1.05; }
  .ec-kop h3  { font-size: clamp(12px, 1.6vw, 14px); margin: 0; }
  .ec-title   { font-size: clamp(11px, 1.5vw, 13px); font-weight: 700; letter-spacing:.2px; }
  .ec-sub     { font-size: clamp(10px, 1.3vw, 12px); font-weight: 600; }
  .ec-year    { font-size: clamp(9px, 1.1vw, 11px); color:#555; }
  .ec-label   { color:#666; font-size: clamp(10px, 1.2vw, 12px); }
  .ec-value   { font-size: clamp(10px, 1.25vw, 12.5px); font-weight:600; }
  .ec-qr      { width: clamp(90px, 12vw, 120px); height: clamp(90px, 12vw, 120px); }
  .ec-logo    { max-height: clamp(34px, 6vh, 46px); max-width: 120%; }
  .ec-small   { font-size: clamp(9px, 1.0vw, 10px); color:#666; }

  /* Grid isi kartu – di mobile jadi 1 kolom + QR di samping / bawah sesuai ruang */
  .ec-grid { display:grid; gap: clamp(6px, 1vw, 10px); grid-template-columns: 1.4fr 1fr auto; }
  @media (max-width: 640px){
    .ec-grid { grid-template-columns: 1fr auto; }
    .ec-col-span { grid-column: 1 / -1; } /* judul melebar di atas */
  }
</style>

<div class="bg-white p-6 shadow-sm rounded-lg">
  <div class="flex items-center justify-between">
    <h3 class="font-semibold">Kartu Peserta</h3>
    <div class="text-xs text-gray-500">{{ now()->isoFormat('D MMM YYYY') }}</div>
  </div>

  <div class="mt-3 w-full max-w-[960px]">
    <div class="exam-card relative shadow-lg border overflow-hidden bg-white">

      <div class="absolute inset-0 p-3 md:p-4">
        {{-- KOP INLINE (diperkecil) --}}
        <div style="border-bottom: 2px double #000; padding-bottom: 6px; margin-bottom: 6px;">
          <table style="width:100%;">
            <tr>
              <td style="width:70px; text-align:center; vertical-align:middle;">
                @if($logoLeft)<img class="ec-logo" src="{{ $logoLeft }}" alt="Logo">@endif
              </td>
              <td style="text-align:center;" class="ec-kop">
                @forelse($identityLines as $line)
                  {!! $line->text !!}
                @empty
                  <h3>{{ $school->name }}</h3>
                  @if(!empty($school->address))
                    <div>{{ $school->address }}</div>
                  @endif
                @endforelse
              </td>
              <td style="width:70px; text-align:center; vertical-align:middle;">
                @if($logoRight)<img class="ec-logo" src="{{ $logoRight }}" alt="Logo">@endif
              </td>
            </tr>
          </table>
        </div>

        {{-- Judul kartu --}}
        <div class="text-center" style="line-height:1;">
          <div style="font-size:13px; font-weight:700; letter-spacing:.3px;">KARTU PESERTA</div>
          <div style="font-size:12px; font-weight:600;">{{ $exam->name }}</div>
          <div style="font-size:11px; color:#555;">Tahun Ajaran {{ $exam->academicYear->name ?? '-' }}</div>
        </div>

        {{-- Isi kartu (grid 2 kolom besar + QR) --}}
        <div class="grid" style="grid-template-columns: 1.6fr 1fr auto; gap:10px; margin-top:8px;">
          {{-- Kolom 1 --}}
          <div style="font-size:12px;">
            <div style="display:grid; grid-template-columns:120px 1fr; gap:4px 8px;">
              <div style="color:#666;">Nama</div>
              <div style="font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                {{ $student->full_name }}
              </div>

              <div style="color:#666;">NIS / NISN</div>
              <div style="font-weight:600;">
                {{ $student->nis ?? '-' }}{{ $student->nisn ? ' / '.$student->nisn : '' }}
              </div>

              <div style="color:#666;">Kelas</div>
              <div style="font-weight:600;">
                {{ optional($student->currentEnrollment->studentClass)->name ?? '-' }}
              </div>

              <div style="color:#666;">Tmp. Tgl. Lahir</div>
              <div style="font-weight:600;">{{ $birth }}</div>

              
              <div style="color:#666;">Pelaksanaan</div>
              <div style="font-weight:600;">
                {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM YYYY') }}
                – {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMM YYYY') }}
              </div>
            </div>
          </div>

          {{-- Kolom 2 --}}
          <div style="font-size:12px;">
            <div style="display:grid; grid-template-columns:120px 1fr; gap:4px 8px;">
              <div style="color:#666;">No. Ruang</div>
              <div style="font-weight:600;">{{ $assignment->room_number ?? '-' }}</div>

              <div style="color:#666;">No. Kursi / Peserta</div>
              <div style="font-weight:600;">{{ $assignment->seat_number ?? '-' }}</div>

            </div>
          </div>

          {{-- QR --}}
          <div class="flex items-center justify-center">
            <div class="shrink-0">
              {!! QrCode::size(120)->margin(0)->generate($qrPayload) !!}
            </div>
          </div>
        </div>

        {{-- Footer kecil --}}
        <div style="position:absolute; right:10px; bottom:6px; font-size:10px; color:#666;">
          Dicetak: {{ now()->isoFormat('D MMM YYYY, HH:mm') }}
        </div>
      </div>
    </div>
  </div>
</div>
@endif
</div>
@endsection
