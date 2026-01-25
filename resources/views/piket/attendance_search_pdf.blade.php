{{-- resources/views/piket/attendance_search_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Absensi Per Siswa - {{ $q }}</title>
<style>
  @page { size: A4 landscape; margin: 5mm 8mm 5mm 10mm; }
  * { box-sizing: border-box; }
  body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 10px; color: #111; }
  table { width:100%; border-collapse: collapse; }
  .att, .att th, .att td { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; }

  /* kop */
  .kop td { border:none; vertical-align: middle; }
  .kop .ident { line-height: 1; }
  .kop .ident * { margin:0; padding:0; line-height:1; }
  .kop .logo img { max-height: 65px; }
  .kop .logo { width: 95px; text-align:center; }
  .kop .ident { text-align:center; line-height: 1; font-size: 13px; }
  .divider-1 { border-top: 3px solid #000; margin-top: 4px; }
  .divider-2 { border-top: 1px solid #000; margin-top: 1px; }
  .title { text-align:center; font-weight:700; text-transform:uppercase; margin: 8px 0 4px; font-size: 12px; }
  .subtitle { text-align:center; margin: 2px 0; font-size: 10px; }

  .att, .att th, .att td { border: 1px solid #999; padding: 2px 3px; }
  .att th { background: #f3f4f6; text-align: center; }
  .att th.hol { background: #fdeaea; color:#b91c1c; }
  .att col.holiday { background:#fdeaea; }
  .hol { background: #fdeaea; }
  .cell { text-align:center; height: 14px; }

  .t  { color:#7c3aed; font-weight:bold; } /* Terlambat (ungu) */
  .h  { color:#047857; }                   /* Hadir (hijau) */
  .s  { color:#1d4ed8; }                   /* Sakit (biru) */
  .i  { color:#ea580c; }                   /* Izin (oranye) */
  .tk { color:#6b7280; }                   /* Tanpa Keterangan (abu) */
  .d  { color:#0f766e; }                   /* Dispensasi (teal) */

  thead { display: table-header-group; }
  tfoot { display: table-footer-group; }

  .thead-info th{ background:#fff; text-align:left;  font-size:12px; border: none; }
  .sign td { border:none; }
  .right { width:55%; text-align:center; float:right; }
  .ttd-space { height: 45px; }
  .keterangan { line-height: 1}
</style>
</head>
<body>

{{-- KOP --}}
<table class="kop" width="100%">
  <tr>
    <td class="logo">@if($logoKiriBase64)<img src="{{ $logoKiriBase64 }}">@endif</td>
    <td class="ident">
      @foreach($identityLines as $line){!! $line->text !!}@endforeach
    </td>
    <td class="logo">@if($logoKananBase64)<img src="{{ $logoKananBase64 }}">@endif</td>
  </tr>
</table>
<div class="divider-1"></div>
<div class="divider-2"></div>

<div class="title">LAPORAN ABSENSI PER SISWA</div>
<div class="subtitle">TAHUN AJARAN {{ $selectedYear?->name }}</div>

@php
  // helper kecil untuk render satu blok bulan
  $renderBlock = function($block) {
      $days = (int)($block['days'] ?? 0);
      $rows = $block['rows'] ?? [];
      $startDate = \Carbon\Carbon::parse($block['startDate'] ?? now())->startOfMonth();
      $daysInMonth = $days ?: $startDate->daysInMonth;
      $holidays = $block['holidays'] ?? [];
      $holidayCols = [];
      for ($d=1; $d <= $daysInMonth; $d++) {
          $date = $startDate->copy()->day($d)->toDateString();
          $holidayCols[$d] = in_array($date, $holidays ?? [], true) || \Carbon\Carbon::parse($date)->isSunday();
      }
      $colCount = 2 + $daysInMonth + 6;
      return [$daysInMonth, $rows, $holidayCols, $colCount, $startDate];
  };
@endphp

@foreach($blocks as $block)
  @php [$daysInMonth, $rows, $holidayCols, $colCount, $bMonth] = $renderBlock($block); @endphp


  <table class="att" style="margin-top:6px;">
    <colgroup>
      <col style="width:18px"><!-- No -->
      <col><!-- Nama -->
      @for($d=1; $d<=$daysInMonth; $d++)
        <col class="{{ $holidayCols[$d] ? 'holiday' : '' }}">
      @endfor
      <col span="6"><!-- S I TK D Total T -->
    </colgroup>
    <thead>
      <tr class="thead-info">
        <th colspan="{{ $colCount }}">Bulan: {{ $bMonth->isoFormat('MMMM YYYY') }}</th>
      </tr>
      <tr>
        <th style="width:18px">No</th>
        <th>Nama Siswa / NIS / Kelas</th>
        @for($d=1; $d <= $daysInMonth; $d++)
          <th class="{{ $holidayCols[$d] ? 'hol' : '' }}" style="width:16px">{{ $d }}</th>
        @endfor
        <th style="width:18px">S</th>
        <th style="width:18px">I</th>
        <th style="width:22px">TK</th>
        <th style="width:18px">D</th>
        <th style="width:26px">Total</th>
        <th style="width:18px">T</th>
      </tr>
    </thead>
    <tbody>
      @foreach($rows as $row)
        <tr>
          <td style="text-align:center;">{{ $loop->iteration }}</td>
          <td>
            <div style="font-size:11px;">{{ $row['student']['name'] }}</div>
            <div style="font-size:9px;color:#555;">
              @if(!empty($row['student']['nis'])){{ $row['student']['nis'] }} @endif
              @if(!empty($row['student']['class'])) — {{ $row['student']['class'] }} @endif
            </div>
          </td>

          @foreach($row['cells'] as $cell)
            @php
              $char = ''; $cls = ''; $isHol = $cell['holiday'] ?? false;
              if (!$isHol) {
                if (!empty($cell['present'])) {
                    $char = 'H'; $cls = 'h';
                } elseif (!empty($cell['status'])) {
                    $st = strtolower($cell['status']);
                    if ($st === 'tk') { $char='TK'; $cls='tk'; }
                    elseif ($st === 'izin') { $char='I'; $cls='i'; }
                    elseif ($st === 'sakit') { $char='S'; $cls='s'; }
                    elseif ($st === 'dispensasi' || $st==='d') { $char='D'; $cls='d'; }
                    elseif ($st === 't' || $st==='terlambat') { $char='T'; $cls='t'; }
                }
              }
            @endphp
            <td class="cell {{ $isHol ? 'hol' : '' }}">
              @if($char !== '') <span class="{{ $cls }}">{{ $char }}</span> @endif
            </td>
          @endforeach

          <td class="cell">{{ $row['totals']['S'] }}</td>
          <td class="cell">{{ $row['totals']['I'] }}</td>
          <td class="cell">{{ $row['totals']['TK'] }}</td>
          <td class="cell">{{ $row['totals']['D'] ?? 0 }}</td>
          <td class="cell">{{ $row['totals']['TOTAL'] }}</td>
          <td class="cell">{{ $row['totals']['T'] ?? 0 }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endforeach

<table class="sign" style="margin-top:10px;" width="100%">
  <tr>
    <td class="keterangan">
      Keterangan :<br>
      <div style="color:#15803d;">&nbsp;&nbsp;&nbsp;H : Hadir</div>
      <div style="color:#ea580c;">&nbsp;&nbsp;&nbsp;I : Izin</div>
      <div style="color:#1d4ed8;">&nbsp;&nbsp;&nbsp;S : Sakit</div>
      <div style="color:#6b7280;">&nbsp;&nbsp;&nbsp;TK : Tanpa Keterangan (Alfa)</div>
      <div style="color:#0f766e;">&nbsp;&nbsp;&nbsp;D : Dispensasi</div>
      <div style="color:#7c3aed;">&nbsp;&nbsp;&nbsp;T : Terlambat</div>
    </td>
    <td class="right">
      <div>{{ $cityLine }}, {{ now()->isoFormat('D MMMM YYYY') }}</div>
      <div>Kepala Sekolah</div>
      <div class="ttd-space"></div>
      <div style="font-weight:bold; text-decoration:underline">{{ $principal }}</div>
    </td>
  </tr>
</table>

</body>
</html>
