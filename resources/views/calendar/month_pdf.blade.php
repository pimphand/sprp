{{-- resources/views/calendar/month_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalender Pendidikan - {{ $month->isoFormat('MMMM YYYY') }}</title>
<style>
    @page { margin: 8mm 10mm 10mm 10mm; size: A4 landscape; }
    * { box-sizing: border-box; }
    body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; color: #111; }
    html, body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    .kop { margin-bottom: 8px; }
    .kop table { width:100%; border-collapse: collapse; }
    .kop td { border:none; vertical-align: middle; }
    .kop .logo { width: 95px; text-align:center; }
    .kop .logo img { max-height: 72px; }
    .kop .ident { text-align:center; line-height:1.15; }
    .divider-1 { border-top: 3px solid #000; margin-top: 4px; }
    .divider-2 { border-top: 1px solid #000; margin-top: 1px; }

    .title { text-align:center; font-weight:bold; text-transform:uppercase; margin: 8px 0 10px; }
    .subtitle { text-align:center; margin-top: -6px; font-size: 10px; }

    /* --- Kalender grid --- */
    table.cal { width:100%; border-collapse: collapse; table-layout: fixed; }
    .cal th, .cal td { border:1px solid #888; padding:4px; vertical-align: top; }
    .cal th { background-color:#f1f1f1; text-align:center; font-size: 10px; }
    .cal td { height: 65px; } /* cukup untuk 5–6 baris */
    .daynum { font-size: 10px; color:#444; float: right; margin-left: 4px; }
    .dot { display:inline-block; width:5px; height:5px; border-radius:50%; margin-right:4px; }
    .event { font-size: 10px; line-height: 1.2; margin-top: 2px; }
    .off { background-color: #fdeaea !important; }  /* tanggal merah */
    .week { background-color: #fafafa; }            /* sel kosong */

    /* --- Ringkasan efektif --- */
    .eff { margin-top: 8px; width:100%; border-collapse: collapse; }
    .eff th, .eff td { border:1px solid #888; padding:4px; font-size:10px; }
    .eff th { background-color:#f6f6f6; }

    /* --- Tanda tangan (kanan bawah) --- */
    .sign { width:100%; margin-top: 12px; }
    .sign td { border:none; vertical-align:top; }
    .sign .right { width: 55%; text-align:center; float: right; }
    .ttd-space { height: 46px; }

    p { margin: 0 }
</style>
</head>
<body>

{{-- KOP SEKOLAH --}}
<div class="kop">
  <table>
    <tr>
      <td class="logo">
        @if($logoKiriBase64)<img src="{{ $logoKiriBase64 }}">@endif
      </td>
      <td class="ident">
        @foreach($identityLines as $line)
            {!! $line->text !!}
        @endforeach
      </td>
      <td class="logo">
        @if($logoKananBase64)<img src="{{ $logoKananBase64 }}">@endif
      </td>
    </tr>
  </table>
  <div class="divider-1"></div>
  <div class="divider-2"></div>
</div>

<div class="title">
  KALENDER PENDIDIKAN – {{ $month->isoFormat('MMMM YYYY') }}
</div>
<div class="subtitle">
  TAHUN AJARAN {{ $selectedYear->name }}
</div>

@php
  $lead = $firstWeekday - 1; // sel kosong di depan
  $cells = $lead + $daysInMonth;
  $trail = (7 - ($cells % 7)) % 7;
  $totalCells = $cells + $trail;

  // helper warna titik
  $dotColor = function(array $it): string {
      $type = strtolower($it['type'] ?? '');
      if (!empty($it['is_day_off'])) return '#ef4444'; // merah
      if (!empty($it['color']))      return $it['color'];
      if ($type === 'ujian')         return '#16a34a'; // hijau
      if ($type === 'kegiatan')      return '#0284c7'; // biru
      return '#64748b';                                // slate
  };
@endphp

<table class="cal">
  <thead>
    <tr>
      <th>Sen</th><th>Sel</th><th>Rab</th><th>Kam</th><th>Jum</th><th>Sab</th><th>Min</th>
    </tr>
  </thead>
  <tbody>
    @for($i=0;$i<$totalCells;$i++)
      @if($i % 7 === 0)<tr>@endif

      @php
  $isLead = $i < $lead;
  $dnum   = $i - $lead + 1;
  $isTrail= $i >= ($lead + $daysInMonth);
  $isBlank= $isLead || $isTrail;
  $date   = $isBlank ? null : $month->copy()->day($dnum);

  $key = $date?->toDateString();
  $arr = $key ? ($byDate[$key] ?? []) : [];

  $isOff = collect($arr)->contains(fn($x)=>!empty($x['is_day_off']));

  // helper kecil untuk pastikan format warna #RRGGBB (DOMPDF friendly)
  $toHex = function($v){
      if(!$v) return null;
      $v = trim((string)$v);
      if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $v)) {
          if (strlen($v) === 4) { // #abc -> #aabbcc
              return sprintf('#%1$s%1$s%2$s%2$s%3$s%3$s', $v[1], $v[2], $v[3]);
          }
          return strtoupper($v);
      }
      if (preg_match('/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})(?:\s*,\s*[\d\.]+)?\s*\)$/i', $v, $m)) {
          return sprintf('#%02X%02X%02X', $m[1], $m[2], $m[3]);
      }
      return null;
  };

  // PRIORITAS WARNA:
  // 1) Kalau ada item berwarna (dipilih user) -> pakai itu
  // 2) Kalau tidak, Ujian -> hijau, Kegiatan -> biru
  $bg = '';
  if (!$isOff) {
      $colored = collect($arr)->first(fn($x)=>!empty($x['color']));
      if ($colored && ($hex = $toHex($colored['color']))) {
          $bg = $hex;
      } else {
          $hasExam = collect($arr)->contains(fn($x)=>strtolower($x['type']??'')==='ujian');
          $hasAct  = collect($arr)->contains(fn($x)=>strtolower($x['type']??'')==='kegiatan');
          if ($hasExam)      $bg = '#DCFCE7'; // hijau muda
          elseif ($hasAct)   $bg = '#E0F2FE'; // biru muda
      }
  }
@endphp

      <td class="{{ $isBlank ? 'week' : '' }} {{ (!$isBlank && $isOff) ? 'off' : '' }}"
          style="{{ (!$isBlank && !$isOff && $bg) ? 'background-color:'.$bg.';' : '' }}">
        @unless($isBlank)
          <div class="daynum">{{ $dnum }}</div>
          @foreach($arr as $it)
            @php $dc = $dotColor($it); @endphp
            <div class="event">
              <span class="dot" style="background-color: {{ $dc }};"></span>
              {{ $it['title'] ?: ($it['type']==='weekend' ? 'Minggu' : $it['type']) }}
            </div>
          @endforeach
        @endunless
      </td>

      @if($i % 7 === 6)</tr>@endif
    @endfor
  </tbody>
</table>

{{-- Hari efektif per tingkat --}}
<table class="eff">
  <thead>
    <tr>
      <th style="width:36%">Hari Efektif</th>
      @foreach($grades as $g)<th style="width:8%; text-align:center">{{ $gradeLabel($g) }}</th>@endforeach
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Jumlah hari</td>
      @foreach($grades as $g)<td style="text-align:center">{{ $effective[$g] }}</td>@endforeach
    </tr>
  </tbody>
</table>

{{-- Tanda tangan — kanan bawah --}}
<table class="sign">
  <tr>
    <td>&nbsp;</td>
    <td class="right">
      <p>{{ $cityLine }}, {{ now()->isoFormat('D MMMM YYYY') }}</p>
      <p>Kepala Sekolah</p>
      <div class="ttd-space"></div>
      <p style="font-weight:bold; text-decoration:underline">{{ $principal }}</p>
    </td>
  </tr>
</table>

</body>
</html>
