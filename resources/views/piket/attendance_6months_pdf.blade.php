{{-- resources/views/piket/attendance_month_6m_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rekap 6 Bulan Absensi Siswa</title>
<style>
  @page { size: A4 landscape; margin: 8mm 8mm 8mm 10mm; }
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


  .att th,.att td{border:1px solid #999;padding:2px 3px}
  .att th{background:#f3f4f6;text-align:center;font-weight:700}
  thead{display:table-header-group}
  tfoot{display:table-footer-group}

  .t { color:#7c3aed; font-weight:bold; }   /* T */
  .s { color:#2563eb; font-weight:bold; }   /* S */
  .i { color:#ea580c; font-weight:bold; }   /* I */
  .tk{ color:#ef4444; font-weight:bold; }   /* TK */
  .d { color:#0f766e; font-weight:bold; }   /* D */

  .sumcell{line-height:1.15}
  .sumcell span{display:inline-block; min-width:18px; text-align:center}
</style>
</head>
<body>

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

<div style="text-align:center;font-weight:700;margin:8px 0 4px;font-size:12px">
  REKAP ABSENSI 6 BULAN (S, I, TK, D, T)
</div>
<div style="text-align:center;margin-bottom:6px;font-size:10px">
  Kelas: <b>{{ $class->name }}</b> &middot; Tahun Ajaran <b>{{ $selectedYear->name }}</b>
</div>

@php
  // Lebar subkolom per bulan: 5 (S,I,TK,D,T)
  $monthColSpan = 5;
  $totalHeaderColspan = 1; // kolom ringkas di kanan
  $totalColumns = 2 /*No+Nama*/ + (count($months)*$monthColSpan) + $totalHeaderColspan;
@endphp

<table class="att">
  <thead>
    <tr>
      <th colspan="{{ $totalColumns }}" style="background:#fff;text-align:left;border:none;padding:4px 3px;font-size:12px">
        Rekap per-bulan (S, I, TK, D, T) untuk 6 bulan terakhir. Kolom paling kanan = total 6 bulan (S/I/TK/D/T).
      </th>
    </tr>
    <tr>
      <th style="width:18px">No</th>
      <th>Nama Siswa / NIS</th>

      {{-- Header bulan --}}
      @foreach($months as $m)
        <th colspan="{{ $monthColSpan }}">{{ $m['label'] }}</th>
      @endforeach

      <th style="width:120px">Total 6 bln</th>
    </tr>
    <tr>
      <th></th>
      <th></th>
      @foreach($months as $m)
        <th style="width:18px">S</th>
        <th style="width:18px">I</th>
        <th style="width:22px">TK</th>
        <th style="width:18px">D</th>
        <th style="width:18px">T</th>
      @endforeach
      <th> S&nbsp; I&nbsp; TK&nbsp; D&nbsp; T </th>
    </tr>
  </thead>
  <tbody>
    @foreach($rows as $row)
      <tr>
        <td style="text-align:center">{{ $loop->iteration }}</td>
        <td>
          <div style="font-size:11px">{{ $row['student']['name'] }}</div>
          @if(!empty($row['student']['nis']))
            <div style="font-size:9px;color:#555">NIS: {{ $row['student']['nis'] }}</div>
          @endif
        </td>

        {{-- 6 bulan x (S,I,TK,D,T) --}}
        @foreach($months as $m)
          @php $rec = $row['months'][$m['key']] ?? ['S'=>0,'I'=>0,'TK'=>0,'D'=>0,'T'=>0]; @endphp
          <td class="s" style="text-align:center">{{ $rec['S'] }}</td>
          <td class="i" style="text-align:center">{{ $rec['I'] }}</td>
          <td class="tk" style="text-align:center">{{ $rec['TK'] }}</td>
          <td class="d" style="text-align:center">{{ $rec['D'] }}</td>
          <td class="t" style="text-align:center">{{ $rec['T'] }}</td>
        @endforeach

        {{-- Ringkas total 6 bulan (dalam 1 kolom) --}}
        <td class="sumcell" style="text-align:center">
          <span class="s">S: {{ $row['grand']['S'] }}</span>
          <span class="i">I: {{ $row['grand']['I'] }}</span>
          <span class="tk">TK: {{ $row['grand']['TK'] }}</span>
          <span class="d">D: {{ $row['grand']['D'] }}</span>
          <span class="t">T: {{ $row['grand']['T'] }}</span>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

</body>
</html>
