@extends('portal.layout')

@section('content')
<h3 class="font-semibold mb-1">
  Absensi Kehadiran <b>({{ $todayLabel ?? now()->isoFormat('dddd, D MMMM Y') }})</b>
  @if(!empty($isTodayHoliday))
    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">
      Libur (Absensi dinonaktifkan)
    </span>
  @endif
</h3>

@if(session('success'))
  <div class="p-3 mb-4 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="mb-3 rounded bg-red-100 text-red-700 px-3 py-2 text-sm">
    {{ session('error') }}
  </div>
@endif
@if(session('status'))
  <div class="mb-3 rounded bg-green-100 text-green-700 px-3 py-2 text-sm">
    {{ session('status') }}
  </div>
@endif

{{-- ====== GEO & AKSI ABSEN ====== --}}
<div
  x-data="geoAbsen({{ (float)($schoolLat ?? 0) }}, {{ (float)($schoolLng ?? 0) }}, {{ (int)($radiusMeter ?? 100) }}, {{ !empty($isTodayHoliday) ? 'true' : 'false' }})"
  class="mt-4 space-y-3"
>
  <p class="text-sm text-gray-600">
    Titik sekolah:
    <b>{{ number_format((float)($schoolLat ?? 0),6) }}, {{ number_format((float)($schoolLng ?? 0),6) }}</b>
    | Radius aktif: <b>{{ (int)($radiusMeter ?? 100) }} m</b> |
    Lokasi Anda:
    <span x-text="lat && lng ? lat.toFixed(6) + ', ' + lng.toFixed(6) : 'Belum terdeteksi'"></span>
    <template x-if="accuracy !== null">
      <span class="ml-2">(akurasi ~<b x-text="Math.round(accuracy)"></b> m)</span>
    </template>
    <span class="ml-2" x-show="distance !== null">| Jarak ke sekolah: <b x-text="Math.round(distance) + ' m'"></b></span>
  </p>

  <div class="flex flex-wrap items-center gap-3">
    <button
      @click="ambilLokasi()"
      x-text="loading ? 'Mencari...' : (isHoliday ? 'Hari ini libur' : 'Ambil Lokasi Saat Ini')"
      :disabled="loading || isHoliday"
      class="inline-flex items-center justify-center px-4 h-10 rounded-md bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:cursor-not-allowed">
    </button>

    <form method="POST" action="{{ route('portal.attendance.checkin') }}" class="inline-block">
      @csrf
      <input type="hidden" name="lat" x-model="lat">
      <input type="hidden" name="lng" x-model="lng">
      <input type="hidden" name="accuracy" x-model="accuracy">
      <button type="submit"
              :disabled="!isWithinRadius || isHoliday"
              class="inline-flex items-center justify-center px-4 h-10 rounded-md bg-emerald-600 text-white hover:bg-emerald-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
        Masuk (Check-in)
      </button>
    </form>

    {{-- (Opsional) Tombol pulang bisa ditambahkan di sini:
    <form method="POST" action="{{ route('portal.attendance.checkout') }}" class="inline-block">
      @csrf
      <input type="hidden" name="lat" x-model="lat">
      <input type="hidden" name="lng" x-model="lng">
      <input type="hidden" name="accuracy" x-model="accuracy">
      <button type="submit"
              :disabled="!isWithinRadius || isHoliday"
              class="inline-flex items-center justify-center px-4 h-10 rounded-md bg-sky-600 text-white hover:bg-sky-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
        Pulang (Check-out)
      </button>
    </form>
    --}}
  </div>
</div>

{{-- ===== Form Izin & Sakit ===== --}}
@php $today = now()->toDateString(); @endphp
<div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
  {{-- Toggle Izin --}}
  <div x-data="{open:false}" class="bg-white rounded-lg border">
    <button type="button"
            @click="open=!open"
            class="w-full flex items-center justify-between px-4 py-3">
      <span class="font-semibold">Ajukan Izin</span>
      <svg x-show="!open" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      <svg x-show="open" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
      </svg>
    </button>
    <div x-show="open" x-collapse class="px-4 pb-4">
      <form method="POST" action="{{ route('portal.attendance.leave.store') }}" class="space-y-2">
        @csrf
        <div>
          <label class="text-xs text-gray-600">Dari Tanggal</label>
          <input type="date" name="start_date" min="{{ $today }}" required class="w-full rounded border-gray-300">
        </div>
        <div>
          <label class="text-xs text-gray-600">Sampai Tanggal</label>
          <input type="date" name="end_date" min="{{ $today }}" required class="w-full rounded border-gray-300">
        </div>
        <div>
          <label class="text-xs text-gray-600">Alasan (opsional)</label>
          <textarea name="reason" rows="2" class="w-full rounded border-gray-300" placeholder="Keperluan keluarga, dll."></textarea>
        </div>
        <button type="submit" class="px-4 py-2 rounded bg-amber-600 text-white hover:bg-amber-700">
          Kirim Permohonan Izin
        </button>
      </form>
    </div>
  </div>

  {{-- Toggle Sakit --}}
  <div x-data="{open:false}" class="bg-white rounded-lg border">
    <button type="button"
            @click="open=!open"
            class="w-full flex items-center justify-between px-4 py-3">
      <span class="font-semibold">Ajukan Sakit</span>
      <svg x-show="!open" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      <svg x-show="open" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
      </svg>
    </button>
    <div x-show="open" x-collapse class="px-4 pb-4">
      <form method="POST" action="{{ route('portal.attendance.sick.store') }}" enctype="multipart/form-data" class="space-y-2">
        @csrf
        <div>
          <label class="text-xs text-gray-600">Dari Tanggal</label>
          <input type="date" name="start_date" min="{{ $today }}" required class="w-full rounded border-gray-300">
        </div>
        <div>
          <label class="text-xs text-gray-600">Sampai Tanggal</label>
          <input type="date" name="end_date" min="{{ $today }}" required class="w-full rounded border-gray-300">
        </div>
        <div>
          <label class="text-xs text-gray-600">Keterangan (opsional)</label>
          <textarea name="reason" rows="2" class="w-full rounded border-gray-300" placeholder="Demam, dll."></textarea>
        </div>
        <div>
          <label class="text-xs text-gray-600">Upload Surat Keterangan Sakit (PDF/JPG/PNG, maks 2MB) - opsional</label>
          <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="w-full rounded border-gray-300">
        </div>
        <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
          Kirim Permohonan Sakit
        </button>
      </form>
    </div>
  </div>
</div>

{{-- ===== Helpers format menit telat ===== --}}
@php
if (!function_exists('fmt_mins_human')) {
    function fmt_mins_human($value) {
        if ($value === null) return '—';
        $m = (int) round((float) $value);
        if ($m <= 0) return '0';
        $h = intdiv($m, 60); $r = $m % 60;
        return $h > 0 ? ($r > 0 ? "{$h} j {$r} m" : "{$h} j") : "{$r} m";
    }
}
@endphp

{{-- ====== DATA UNTUK TOGGLE TA → BULAN ====== --}}
@php
  // Fallback agar aman bila controller lama
  $historiesByAy     = $historiesByAy     ?? ['Aktif' => ($history ?? [])];
  $monthStatsByAy    = $monthStatsByAy    ?? ['Aktif' => ($monthStats ?? [])];
  $overallTotalsByAy = $overallTotalsByAy ?? ['Aktif' => ($overallTotals ?? ['S'=>0,'I'=>0,'TK'=>0,'total'=>0])];

  $currentAyName     = $currentAcademicYearName ?? array_key_first($historiesByAy);
  $currentMonth      = (int)($currentMonthNumber ?? now()->month);
@endphp

{{-- Ringkasan global (semua TA) --}}
@php
  $globalS=0;$globalI=0;$globalTK=0;$globalTot=0;
  foreach($overallTotalsByAy as $t){
    $globalS += $t['S']??0; $globalI += $t['I']??0; $globalTK += $t['TK']??0; $globalTot += $t['total']??0;
  }
@endphp
<div class="mt-6 flex flex-wrap gap-2 text-xs">
  <span class="px-2 py-1 rounded border bg-blue-50 text-blue-700 border-blue-200">Sakit: {{ $globalS }}</span>
  <span class="px-2 py-1 rounded border bg-yellow-50 text-yellow-700 border-yellow-200">Izin: {{ $globalI }}</span>
  <span class="px-2 py-1 rounded border bg-red-50 text-red-700 border-red-200">Tanpa Ket.: {{ $globalTK }}</span>
  <span class="px-2 py-1 rounded border bg-gray-50 text-gray-700 border-gray-200">Total Tidak Hadir: {{ $globalTot }}</span>
</div>

{{-- ====== TOGGLE TA → BULAN ====== --}}
<div
  x-data="{
    openYear: @js($currentAyName),
    openMonth: @js((int)$currentMonth),
  }"
  class="mt-4 space-y-4"
>
  @foreach($historiesByAy as $ayName => $months)
    @php
      // tampilkan selalu dengan prefix 'TA ' bila belum ada
      $displayAy = \Illuminate\Support\Str::startsWith($ayName, 'TA') ? $ayName : ('TA ' . $ayName);
      $ayTotals  = $overallTotalsByAy[$ayName] ?? ['S'=>0,'I'=>0,'TK'=>0,'total'=>0];
    @endphp

    {{-- ====== PANEL TAHUN AJARAN ====== --}}
    <div class="rounded-lg border bg-white overflow-hidden">
      <button type="button"
              @click="openYear = (openYear === @js($ayName)) ? '' : @js($ayName)"
              class="w-full flex items-center justify-between px-4 py-3 bg-indigo-50/60 hover:bg-indigo-100">
        <div class="font-semibold text-indigo-900 text-sm md:text-base">
          {{ $displayAy }}
        </div>
        <div class="flex items-center gap-1 md:gap-2">
          <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-blue-50 text-blue-700 border-blue-200">S: {{ $ayTotals['S'] }}</span>
          <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-yellow-50 text-yellow-700 border-yellow-200">I: {{ $ayTotals['I'] }}</span>
          <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-red-50 text-red-700 border-red-200">TK: {{ $ayTotals['TK'] }}</span>
          <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-gray-50 text-gray-700 border-gray-200">Total: {{ $ayTotals['total'] }}</span>

          <svg x-show="openYear !== @js($ayName)" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
               stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
               d="M12 4v16m8-8H4"/></svg>
          <svg x-show="openYear === @js($ayName)" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
               stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
               d="M20 12H4"/></svg>
        </div>
      </button>

      {{-- ====== ISI: DAFTAR BULAN DALAM TA ====== --}}
      <div x-show="openYear === @js($ayName)" x-collapse>
        <div class="divide-y">
          @foreach($months as $ym => $rows)
            @php
              [$Y,$M] = explode('-', $ym);
              $M = (int) $M;
              $monthName = \Carbon\Carbon::createFromDate((int)$Y,$M,1)->isoFormat('MMMM YYYY');
              $ms = $monthStatsByAy[$ayName][$ym] ?? ['S'=>0,'I'=>0,'TK'=>0,'total'=>0];
            @endphp

            <div class="bg-white">
              <button type="button"
                      @click="openMonth = (openMonth === {{ $M }}) ? 0 : {{ $M }}"
                      class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 flex items-center justify-between">
                <span class="font-semibold text-sm md:text-base">{{ $monthName }}</span>
                <div class="ml-3 flex items-center gap-1 md:gap-2">
                  <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-blue-50 text-blue-700 border-blue-200">S: {{ $ms['S'] }}</span>
                  <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-yellow-50 text-yellow-700 border-yellow-200">I: {{ $ms['I'] }}</span>
                  <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-red-50 text-red-700 border-red-200">TK: {{ $ms['TK'] }}</span>
                  <span class="text-[11px] md:text-xs px-1.5 py-0.5 rounded border bg-gray-50 text-gray-700 border-gray-200">Total: {{ $ms['total'] }}</span>
                  <svg x-show="openMonth !== {{ $M }}" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                       stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                       d="M12 4v16m8-8H4"/></svg>
                  <svg x-show="openMonth === {{ $M }}" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24"
                       stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                       d="M20 12H4"/></svg>
                </div>
              </button>

              <div x-show="openMonth === {{ $M }}" x-collapse>
                <div class="overflow-x-auto">
                  <table class="min-w-full divide-y divide-gray-200 text-xs md:text-sm">
                    <thead class="bg-gray-50">
                      <tr>
                        <th class="px-3 md:px-4 py-2 text-left font-medium text-gray-500">Tanggal</th>
                        <th class="px-3 md:px-4 py-2 text-left font-medium text-gray-500">Masuk</th>
                        <th class="px-3 md:px-4 py-2 text-left font-medium text-gray-500">Terlambat</th>
                        <th class="px-3 md:px-4 py-2 text-left font-medium text-gray-500">Status</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                      @foreach($rows as $r)
                        @php $isToday = isset($r['date']) && $r['date']->isToday(); @endphp
                        <tr id="{{ $isToday ? 'today-row' : '' }}"
                            class="{{ !empty($r['holiday']) ? 'bg-rose-50 text-rose-700' : ($r['row_class'] ?? '') }}">
                          <td class="px-3 md:px-4 py-2">
                            {{ $r['date']->isoFormat('DD MMM (ddd)') }}
                            @if(!empty($r['info']))
                              <div class="text-[11px] text-gray-500">{{ $r['info'] }}</div>
                            @endif
                          </td>
                          <td class="px-3 md:px-4 py-2">
                            {{ !empty($r['in_at']) ? $r['in_at']->format('H:i') : '—' }}
                          </td>
                          <td class="px-3 md:px-4 py-2 {{ ($r['late_min'] ?? 0) > 0 ? 'text-red-600 font-semibold' : '' }}">
                            {{ fmt_mins_human($r['late_min'] ?? null) }}
                          </td>
                          <td class="px-3 md:px-4 py-2">{{ $r['status'] }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

                <div class="px-4 py-3 text-[11px] md:text-xs text-gray-500 border-t">
                  Jam kerja:
                  <b>{{ \Illuminate\Support\Str::of(($policy->start ?? '07:00'))->substr(0,5) }}</b> –
                  <b>{{ \Illuminate\Support\Str::of(($policy->end ?? '15:00'))->substr(0,5) }}</b>,
                  Toleransi telat: <b>{{ $policy->tol_in ?? 0 }} m</b>,
                  Pulang cepat: <b>{{ $policy->tol_out ?? 0 }} m</b>.
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endforeach
</div>

{{-- ====== Alpine Helpers ====== --}}
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('geoAbsen', (schoolLat, schoolLng, radiusMeter, holiday) => ({
    lat: null, lng: null, accuracy: null,
    distance: null, isWithinRadius: false,
    loading: false, isHoliday: !!holiday,
    message: 'Klik "Ambil Lokasi Saat Ini" untuk mendeteksi posisi Anda.',

    ambilLokasi() {
      if (this.isHoliday) { this.message = 'Hari ini libur. Absensi nonaktif.'; return; }
      if (!navigator.geolocation) { this.message = 'Geolocation tidak didukung browser ini.'; return; }
      this.loading = true;
      this.message = 'Meminta izin & mencari lokasi...';

      navigator.geolocation.getCurrentPosition((pos) => {
        this.lat = pos.coords.latitude;
        this.lng = pos.coords.longitude;
        this.accuracy = pos.coords.accuracy ?? null;

        this.distance = this.haversine(this.lat, this.lng, schoolLat, schoolLng);
        this.isWithinRadius = this.distance <= radiusMeter;
        this.loading = false;

        const akurasi = this.accuracy ? ` (akurasi ~${Math.round(this.accuracy)}m)` : '';
        this.message = this.isWithinRadius
          ? `Berada dalam radius${akurasi}. Silakan pilih Masuk/Pulang.`
          : `Di luar radius${akurasi}. Tombol absen nonaktif.`;
      }, (err) => {
        this.loading = false;
        this.message = err.code === 1 ? 'Izin lokasi ditolak.'
                     : err.code === 2 ? 'Lokasi tidak tersedia.'
                     : 'Timeout saat memperoleh lokasi.';
      }, { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 });
    },

    haversine(lat1, lon1, lat2, lon2) {
      const R = 6371000;
      const toRad = d => d * Math.PI / 180;
      const dLat = toRad(lat2 - lat1);
      const dLon = toRad(lon2 - lon1);
      const a = Math.sin(dLat/2)**2 +
                Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon/2)**2;
      return 2 * R * Math.asin(Math.sqrt(a));
    }
  }));

  // auto scroll ke hari ini (kalau ada)
  queueMicrotask(() => {
    const el = document.getElementById('today-row');
    if (el) {
      el.scrollIntoView({behavior:'smooth', block:'center'});
    }
  });
});
</script>
@endsection
