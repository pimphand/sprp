@php
  // ▼▼▼ TAMBAHKAN LOGIKA INI DI ATAS <style> ▼▼▼
  
  $classCount = $classes->count();
  $maxColsForThreeDays = 14; // Batas maksimal kelas untuk 3 hari per baris

  // Jika kelas lebih dari 14, set 2 hari per baris. Jika tidak, tetap 3.
  $colsPerRow = ($classCount > $maxColsForThreeDays) ? 2 : 3;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
@page { size: A3 landscape; margin: 5mm 5mm 7mm 5mm; }
body { font-family: DejaVu Sans, sans-serif; font-size: 8.2px; color: #000; line-height: 1.15; }

/* ... (Kop, Judul, Grid, Panel Hari tetap sama) ... */
.kop-table{width:100%;border-bottom:1px solid #000;border-collapse:collapse;margin-bottom:4px;}
.kop-table td{vertical-align:middle;text-align:center;padding:0 2px;}
.kop-logo{height:60px;}
.identity{font-size:8.5pt;line-height:1;text-align:center;}
.identity p{margin:0;padding:0}
.header-title{text-align:center;font-size:10px;font-weight:700;margin:2px 0}
.header-sub{text-align:center;font-size:8.2px;margin-bottom:4px}
.grid { width:100%; border-spacing:4px; table-layout:fixed; border-collapse:separate; }
.grid td { 
    width: {{ 100 / $colsPerRow }}%; /* Otomatis jadi 50% or 33.33% */
    vertical-align:top; 
}
.day-card { border:0.6px solid #000; border-radius:2px; page-break-inside:avoid; }
.day-head { display:flex; justify-content:space-between; align-items:center; background:#f6f7f8;
            border-bottom:0.6px solid #000; padding:3px 4px; font-weight:700; font-size:9px; }
.day-readonly { font-size:8px; color:#666; }

/* === TABEL HARI === */
.day-table td.time {
    width: 10%; /* Atur jatah 10% untuk kolom Waktu */
    background:#fafafa;
    font-size:8px;
    white-space: nowrap; 
}
.day-table {
    width:100%;
    border-collapse:collapse;
    table-layout: fixed; /* Pastikan ini tetap aktif */
}
.day-table th, .day-table td {
    border: 0.35px solid #000; /* <<< UBAH ATAU TAMBAHKAN BARIS INI */
    
    padding: 1px 1px;
    text-align:center;
    vertical-align:middle;
    overflow: hidden;
}
.day-table th { background:#f2f2f2; font-size:8px; }
.day-table td.time {
    width: 100px; /* <<< Coba sedikit lebih lebar */
    background:#fafafa;
    font-size:8px;
    white-space: nowrap; /* Pastikan tidak ke-wrap */
}
.day-table th.class-header {
    height: auto; 
    white-space: normal; 
    text-align: center;
    vertical-align: middle; 
    padding: 1px 0; /* <<< UBAH INI: Perkecil padding horizontal jadi 0 */
    font-size: 7px;
}

/* ... (Style break-row, event-row, Keterangan, TTD tetap sama) ... */
.day-table .break-row, .day-table .event-row { padding: 1px 2px; text-align: center; vertical-align: middle; font-style: italic; font-weight: 700; font-size: 8px; height: 14px; }
.day-table .break-row { background: #fefce8; color: #a16207; }
.day-table .event-row { background: #fff7ed; color: #c2410c; }
.ket-title { font-weight:700; margin:3px 0 2px; font-size:8.4px; }
.ket-grid { width:100%; border-collapse:collapse; border: 0.6px solid #000; padding: 4px; }
.ket-grid td { border:none; padding:1px 3px; font-size:8px; vertical-align:top; page-break-inside: avoid; }
.ket-item { page-break-inside: avoid; margin-bottom: 4px; }
.ket-nama-guru { font-weight: 700; font-size: 8.2px; }
.ket-mapel-list { padding-left: 12px; margin: 0; list-style-type: none; }
.ket-mapel-item { font-size: 8px; line-height: 1.2; }
.ket-mapel-kode { color: #555; font-weight: 700; width: 20px; display: inline-block; }
.ket-mapel-nama { color: #000; }
.ket-tidak-ada { padding-left: 12px; font-size: 8px; color: #777; font-style: italic; }
.sign { width:100%; margin-top:6px; }
.sign td { border:none; text-align:center; height:50px; font-size:8.4px; vertical-align:bottom; }

</style>
</head>
<body>

{{-- ... (SEMUA HTML TETAP SAMA seperti kode terakhir) ... --}}
<table class="kop-table">
  <tr>
    <td style="width:15%;text-align:right;">@if(!empty($logoLeft))<img src="{{ $logoLeft }}" class="kop-logo">@endif</td>
    <td class="identity" style="width:70%;">@foreach($identityLines as $line){!! $line->text !!}@endforeach</td>
    <td style="width:15%;text-align:left;">@if(!empty($logoRight))<img src="{{ $logoRight }}" class="kop-logo">@endif</td>
  </tr>
</table>
<div class="header-title">Rekap Jadwal Seluruh Kelas</div>
<div class="header-sub">Periode Efektif: {{ $periode ?: '—' }}</div>

@php
  $weekday = fn($d)=>['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'][$d]??$d;
  $startH_str = substr($startTime ?? '07:00:00',0,5).':00';
  $daysCollection = collect($workDays);
  $rows = $daysCollection->chunk($colsPerRow);
  $classCount = $classes->count();


  $processDaySlots = function($dayNumber, $dayConfigsMap, $startTimeString) {
      $dayConfig = $dayConfigsMap->get($dayNumber);
      $pl = (int)($dayConfig->period_length_minutes ?? 40); $total = (int)($dayConfig->periods_per_day ?? 10);
      $breaks = $dayConfig->breaks ?? []; $events = $dayConfig->events ?? [];
      $processed = []; $t = \Carbon\Carbon::createFromTimeString($startTimeString); $p = 1;
      $blocks = collect($events)->map(fn($b) => array_merge($b, ['type' => 'event']))->concat(collect($breaks)->map(fn($b) => array_merge($b, ['type' => 'break'])))->sortBy('start_period')->values();
      while ($p <= $total) {
          $t1_str = $t->format('H:i'); $block = $blocks->first(fn($b) => (int)($b['start_period'] ?? 0) === $p);
          if ($block) {
              $dur = (int)($block['duration'] ?? $pl); $span = (int)ceil($dur / $pl); $t2_str = $t->copy()->addMinutes($dur)->format('H:i');
              $processed[] = ['type' => $block['type'], 'label' => $block['label'] ?? ($block['type'] === 'break' ? 'Istirahat' : 'Kegiatan'), 'time' => $t1_str . '–' . $t2_str, 'span' => $span ];
              $t->addMinutes($dur); $p += $span;
          } else {
              $t2_str = $t->copy()->addMinutes($pl)->format('H:i');
              $processed[] = [ 'type' => 'period', 'period' => $p, 'time' => $t1_str . '–' . $t2_str, 'span' => 1 ];
              $t->addMinutes($pl); $p++;
          }
      } return $processed;
  };
  $timeColWidthPercent = 60; // Jatah 10% untuk kolom "Waktu"
  $classCount = $classes->count();
  
  // Hitung sisa persentase untuk dibagi rata ke semua kelas
  $classColWidthPercent = 0;
  if ($classCount > 0) {
      $classColWidthPercent = (100 - $timeColWidthPercent) / $classCount;
  }
@endphp

<table class="grid">
  @foreach($rows as $rowDays)
    <tr>
      @foreach($rowDays as $dayNumber)
        <td>
          @php $slots = $processDaySlots($dayNumber, $dayConfigs, $startH_str); @endphp
          <div class="day-card">
            <div class="day-head">
              <div>{{ $weekday($dayNumber) }}</div>
            </div>
            <table class="day-table">
            
              {{-- ▼▼▼ PERUBAHAN DI SINI (Langkah 3 dari jawaban sebelumnya) ▼▼▼ --}}
              <thead>
                <tr>
                  {{-- Pakai variabel persentase --}}
                  <th style="width: {{ $timeColWidthPercent }}%;">Waktu</th>
                  
                  @foreach($classes as $c)
                    {{-- Pakai variabel persentase --}}
                    <th class="class-header" style="width: {{ $classColWidthPercent }}%;">
                        {{ $c->name }}
                    </th>
                  @endforeach
                </tr>
              </thead>
              {{-- ▲▲▲ PERUBAHAN SELESAI ▲▲▲ --}}
              
<tbody>
  @foreach($slots as $slot)
    @if($slot['type'] === 'period')
      @php $p = $slot['period']; @endphp
      <tr>
        {{-- ▼▼▼ TAMBAHKAN STYLE DI SINI ▼▼▼ --}}
        <td class="time" style="width: {{ $timeColWidthPercent }}%;">{{ $slot['time'] }}</td>
        
        @foreach($classes as $c)
          {{-- ... (kode <td> kelas tetap sama) ... --}}
          @php
            $cell = $byDay[$dayNumber][$p][$c->id] ?? null;
            $tg   = $cell ? $cell['teacher_code'] : null; $sub  = $cell ? $cell['subject_code'] : null;
          @endphp
          <td> @if($tg || $sub) {{ $tg ?? '' }}@if($tg && $sub).@endif{{ $sub ?? '' }} @endif </td>
        @endforeach
      </tr>
    @else
      <tr>
        {{-- ▼▼▼ TAMBAHKAN STYLE DI SINI JUGA ▼▼▼ --}}
        <td class="time" style="width: {{ $timeColWidthPercent }}%;">{{ $slot['time'] }}</td>
        
        <td colspan="{{ $classes->count() }}" class="{{ $slot['type'] === 'break' ? 'break-row' : 'event-row' }}"> {{ $slot['label'] }} </td>
      </tr>
    @endif
  @endforeach
</tbody>
            </table>
          </div>
        </td>
      @endforeach
      @for($i = $rowDays->count(); $i < $colsPerRow; $i++) <td></td> @endfor
    </tr>
  @endforeach
</table>

<div class="ket-title">Keterangan Kode Guru & Mapel</div>
@php
  $cols = 6; $chunk = collect($keteranganData)->chunk(ceil(count($keteranganData) / $cols));
@endphp
<table class="ket-grid">
  <tr>
    @foreach($chunk as $col)
      <td style="width: {{ 100 / $cols }}%;">
        @foreach($col as $item)
          <div class="ket-item">
            <div class="ket-nama-guru"> <span class="ket-mapel-kode">{{ $item['num'] }}.</span> <span class="ket-mapel-nama">{{ $item['name'] }}</span> </div>
            @if(count($item['subs']))
              <ul class="ket-mapel-list"> @foreach($item['subs'] as $s) <li class="ket-mapel-item"> <span class="ket-mapel-kode">{{ $s['kode'] }}.</span> <span class="ket-mapel-nama">{{ $s['nama'] }}</span> </li> @endforeach </ul>
            @else <div class="ket-tidak-ada">Tidak ada mapel terhubung</div> @endif
          </div>
        @endforeach
      </td>
    @endforeach
  </tr>
</table>
<table class="sign">
  <tr>
    <td style="width:50%;"> Mengetahui,<br><b>Kepala Sekolah</b><br><br><br> <u>{{ $formatNameWithTitle($kepalaSekolah) }}</u><br> </td>
    <td style="width:50%;"> Garut, {{ now()->isoFormat('D MMMM Y') }}<br><b>Kurikulum</b><br><br><br> <u>{{ $formatNameWithTitle($kurikulum) }}</u><br> </td>
  </tr>
</table>

</body>
</html>