<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Denah Duduk - Ruang {{ $roomNumber }}</title>
  
  @php
    /* ====== BLOK 1: FUNGSI HELPER ====== */
    if (!function_exists('getClassNamePdf')) {
        function getClassNamePdf($s) {
            return optional(optional($s)->student->currentEnrollment->studentClass)->name ?? 'Tanpa Kelas';
        }
    }
    
    if (!function_exists('abbreviateNamePdf')) {
        function abbreviateNamePdf($fullName) {
            $parts = explode(' ', trim($fullName ?? ''));
            if (count($parts) <= 1) {
                return $fullName;
            }
            $firstName = array_shift($parts);
            $initials = '';
            foreach ($parts as $part) {
                if (!empty($part)) {
                    $initials .= ' ' . mb_strtoupper(mb_substr($part, 0, 1)) . '.';
                }
            }
            return $firstName . $initials;
        }
    }

    if (!function_exists('getSeatIdentifierPdf')) {
        function getSeatIdentifierPdf($student, $format = 'nis') {
            if (empty($student)) return 'N/A';
            switch ($format) {
                case 'full_name': return $student->full_name ?? 'N/A';
                case 'short_name': return abbreviateNamePdf($student->full_name);
                case 'nis':
                default: return $student->nis ?? $student->nisn ?? $student->student_number ?? $student->registration_number ?? $student->id;
            }
        }
    }

    /* ====== BLOK 2: KALKULASI STYLE (DISESUAIKAN) ====== */
    $defaultFontSize = 9; $defaultNomorSize = 11; $defaultPadding = 4; $defaultMinHeight = 18;
    $isFullName = (isset($nameFormat) && $nameFormat === 'full_name');

    if ($seatsPerTable == 1) {
        if ($isFullName) { 
            $baseFontSize = (int)($defaultFontSize * 1.5); 
            $baseNomorSize = (int)($defaultNomorSize * 1.8); 
            $basePadding = (float)($defaultPadding * 1.2); 
            $baseBoxMinHeight = $defaultMinHeight + 4; 
        } else { 
            $baseFontSize = $defaultFontSize * 2; 
            $baseNomorSize = $defaultNomorSize * 2; 
            $basePadding = $defaultPadding * 1.5; 
            $baseBoxMinHeight = $defaultMinHeight + 7; 
        }
    } else {
        // --- LOGIKA BARU UNTUK ISI TABEL ---
        // Jika format bukan nama lengkap (berarti NIS/Singkat), perbesar font & kurangi padding
        if (!$isFullName) {
            $baseFontSize = 13;     // Diperbesar agar NIS & Kelas terbaca jelas
            $baseNomorSize = 17;    // Nomor kursi dibuat menonjol
            $basePadding = 1.5;     // Padding dikurangi agar muat
            $baseBoxMinHeight = $defaultMinHeight;
        } else {
            // Default untuk nama lengkap (font standar agar nama panjang muat)
            $baseFontSize = $defaultFontSize; 
            $baseNomorSize = $defaultNomorSize;
            $basePadding = $defaultPadding; 
            $baseBoxMinHeight = $defaultMinHeight;
        }
    }
    
    if ($tablesPerRow > 6) { $basePadding = max(1, $basePadding * 0.4); $baseFontSize = max(6, $baseFontSize * 0.6); $baseNomorSize = max(8, $baseNomorSize * 0.6); $baseBoxMinHeight = max(12, $baseBoxMinHeight - 6); }
    else if ($tablesPerRow > 4) { $basePadding = max(2, $basePadding * 0.6); $baseFontSize = max(7, $baseFontSize * 0.75); $baseNomorSize = max(9, $baseNomorSize * 0.75); $baseBoxMinHeight = max(15, $baseBoxMinHeight - 3); }
    if ($seatsPerTable > 2 && $seatsPerTable != 1) { $basePadding = max(1, $basePadding - 1); $baseFontSize = max(6, $baseFontSize - 2); $baseNomorSize = max(8, $baseNomorSize - 2); $baseBoxMinHeight = max(12, $baseBoxMinHeight - 3); }
    
    $baseFontSize = (int)round($baseFontSize); $baseNomorSize = (int)round($baseNomorSize); $basePadding = (float)round($basePadding, 1);
    
    $aisleAfter = (isset($aisleAfter) && $aisleAfter > 0 && $aisleAfter < $tablesPerRow) ? (int)$aisleAfter : 0;
    $aisleRatio = (isset($aisleWidth) && $aisleWidth > 0) ? (float)$aisleWidth : 0.5; 
    $totalUnits = $tablesPerRow + ($aisleAfter > 0 ? $aisleRatio : 0);
    $mejaCellWidth = 100 / $totalUnits;
    $aisleCellWidth = $mejaCellWidth * $aisleRatio;
    $kursiCellWidth = 100 / $seatsPerTable;

    $kopMaxHeight = (isset($orientation) && $orientation === 'landscape') ? '25mm' : '25mm';
  @endphp

  <style>
    @page { size: auto; margin: 5mm; }
    body { 
        font-family: DejaVu Sans, Helvetica, Arial, sans-serif; 
        font-size: 10px; 
        -webkit-print-color-adjust: exact; 
        print-color-adjust: exact;
    }
    .container { width: 100%; margin: 0 auto; }
    
    .kop-table { width: 100%; border-collapse: collapse; border-bottom: 3px double #000; margin-bottom: 10px; }
    .kop-td-left { width: 15%; text-align: left; vertical-align: middle; }
    .kop-td-center { width: 70%; text-align: center; vertical-align: middle; line-height: 1; }
    .kop-td-right { width: 15%; text-align: right; vertical-align: middle; }
    .kop-logo { max-height: 80px; width: auto; max-width: 100%; }

    .kop-td-center p { margin: 0; padding: 0; line-height: 1.2; }

    .header { text-align: center; }
    .header h1 { font-size: 13px; margin: 0; font-weight: bold; text-transform: uppercase; }
    .header p.sub { font-size: 12px; margin: 2px 0; }
    .room-box { font-size: 13px; font-weight: bold; margin-top: 6px; border: 2px solid #000; display: inline-block; padding: 3px 14px; }
    table.table-pengawas { width: 100%; border-collapse: collapse; table-layout: fixed; margin: 12px 0 10px; }
    .table-pengawas td { border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold; }
    table.grid { width: 100%; margin: 0 auto; border-collapse: collapse; table-layout: fixed; }
    .grid tr { page-break-inside: avoid; }
    .grid td.meja-cell { vertical-align: top; width: {{ $mejaCellWidth }}%; padding: 1.5mm; }
    .grid td.aisle-cell { vertical-align: top; width: {{ $aisleCellWidth }}%; padding: 1.5mm; }
    .meja-box { border: 1px solid #000; width: 100%; box-sizing: border-box; }
    table.meja-inner { width: 100%; border-collapse: collapse; table-layout: fixed; }
    .meja-inner td {
        width: {{ $kursiCellWidth }}%; padding: {{ $basePadding }}mm {{ max(1, $basePadding - 1) }}mm;
        vertical-align: top; box-sizing: border-box; min-height: {{ $baseBoxMinHeight }}mm;
        font-size: {{ $baseFontSize }}px; overflow: hidden; text-overflow: ellipsis; word-wrap: break-word;
        background-clip: padding-box; 
    }
    .meja-inner td:not(:last-child) { border-right: 1px dashed #999; }
    .kursi-nomor { font-weight: bold; font-size: {{ $baseNomorSize }}px; }
    .kursi-nama  { font-size: {{ max(1, $baseFontSize - 1) }}px; white-space: normal; }
    .kursi-kelas { font-size: {{ max(1, $baseFontSize - 2) }}px; color: #555; }
    .ghost { visibility: hidden; height: {{ max(1, $baseBoxMinHeight - ($basePadding * 2)) }}mm; }
    table.summary { width: 100%; margin-top: 16px; border-collapse: collapse; table-layout: fixed; }
    .summary td { vertical-align: top; }
    .summary .left   { width: 70%; }
    .summary .spacer{ width: auto; }
    .summary .right { width: 38mm; text-align: center; }
    table.rekap { width: 100%; max-width: 100mm; border: 1px solid #000; padding: 8px; font-size: 11px; display: inline-table; table-layout: fixed; }
    .rekap td { padding: 2px 6px; }
    .rekap td:first-child { width: 60%; }
    .rekap td:nth-child(2) { width: 5%; }
    .rekap td:last-child { width: 35%; }
    .qr-img { width: 32mm; height: 32mm; }
    .qr-caption { font-size: 8px; margin-top: 3mm; color: #444; }

    .color-box { display: inline-block; width: 10px; height: 10px; border: 1px solid #ccc; margin-right: 4px; vertical-align: middle; }
  </style>
</head>
<body>

  {{-- LOOP UTAMA: Ulangi semua untuk setiap SESI --}}
  @foreach($sessions as $sessionNumber => $assignments)

    @php
      /* ====== BLOK 3: DATA SPESIFIK SESI ====== */
      $sorted = $assignments; 
      
      if (isset($direction) && $direction === 'zigzag') {
          $rows = $sorted->chunk($tablesPerRow);
          $newSorted = collect();
          foreach ($rows as $index => $row) {
              if ($index % 2 === 1) { 
                  $newSorted = $newSorted->concat($row->reverse());
              } else {
                  $newSorted = $newSorted->concat($row);
              }
          }
          $sorted = $newSorted->values();
      }

      $tables = $sorted->chunk($seatsPerTable);
      $rekap = $sorted->groupBy(fn($s) => getClassNamePdf($s));
      $totalPeserta = $sorted->count();

      /* ====== TAMBAHAN: LOGIKA WARNA KELAS ====== */
      $pastelColors = ['#FFEBEE', '#E3F2FD', '#E8F5E9', '#FFF3E0', '#F3E5F5', '#E0F7FA', '#FFFDE7', '#F1F8E9', '#FBE9E7', '#ECEFF1'];
      $uniqueClasses = $rekap->keys();
      $hasMultipleClasses = $uniqueClasses->count() > 1;
      
      $classColorMap = [];
      if ($hasMultipleClasses) {
          foreach ($uniqueClasses as $index => $className) {
              $colorIndex = $index % count($pastelColors);
              $classColorMap[$className] = $pastelColors[$colorIndex];
          }
      }
    @endphp

    <div class="container">
      
      {{-- ▼▼▼ KOP ▼▼▼ --}}
      @php
          $imgToBase64 = function($path) {
              if (file_exists($path)) {
                  try {
                      $type = pathinfo($path, PATHINFO_EXTENSION);
                      $data = file_get_contents($path);
                      if ($data !== false) {
                          return 'data:image/' . $type . ';base64,' . base64_encode($data);
                      }
                  } catch (\Exception $e) {
                      return null;
                  }
              }
              return null;
          };

          $logoKiriSrc = null;
          if (!empty($school->logo_kiri)) {
             $p = storage_path('app/public/' . ltrim($school->logo_kiri, '/'));
             $logoKiriSrc = $imgToBase64($p);
          }

          $logoKananSrc = null;
          if (!empty($school->logo_kanan)) {
             $p = storage_path('app/public/' . ltrim($school->logo_kanan, '/'));
             $logoKananSrc = $imgToBase64($p);
          }

          $lines = $school->identityLines ?? collect();
          $lines = $lines->sortBy('sort_order');
      @endphp

      <table class="kop-table">
          <tr>
              <td class="kop-td-left">
                  @if($logoKiriSrc)
                      <img src="{{ $logoKiriSrc }}" class="kop-logo" alt="Logo Kiri">
                  @endif
              </td>
              <td class="kop-td-center">
                  @if($lines->count() > 0)
                      @foreach($lines as $line)
                          <div style="font-size: {{ $line->font_size ?? 12 }}pt; font-weight: {{ $line->is_bold ? 'bold' : 'normal' }}; margin-bottom: 2px;">
                              {!! $line->text !!}
                          </div>
                      @endforeach
                  @else
                      <div style="font-size: 14pt; font-weight: bold;">{{ $school->name }}</div>
                      <div style="font-size: 10pt;">{{ $school->address_line_1 }}</div>
                  @endif
              </td>
              <td class="kop-td-right">
                  @if($logoKananSrc)
                      <img src="{{ $logoKananSrc }}" class="kop-logo" alt="Logo Kanan">
                  @endif
              </td>
          </tr>
      </table>
      {{-- ▲▲▲ AKHIR KOP ▲▲▲ --}}

      <div class="header">
        <h1>DENAH TEMPAT DUDUK</h1>
        <p class="sub">{{ strtoupper($exam->name) }}</p>
        <p class="sub">Tahun Ajaran {{ $exam->academicYear->name }}</p>
        <div class="room-box">RUANG: {{ $roomNumber }} - SESI: {{ $sessionNumber }}</div>
      </div>

      <table class="table-pengawas">
        <tr> <td>PENGAWAS 1</td> <td style="border:none;"></td> <td>PENGAWAS 2</td> </tr>
      </table>

      <table class="grid">
        @php $tableCounter = 0; @endphp
        
        @foreach($tables as $table)
        
          @if($tableCounter == 0)
            <tr>
          @endif
          
          <td class="meja-cell">
            <div class="meja-box">
              <table class="meja-inner">
                <tr>
                  @foreach($table as $seat)
                    @php
                        $currentClass = getClassNamePdf($seat);
                        $bgColor = ($hasMultipleClasses && isset($classColorMap[$currentClass])) 
                                    ? $classColorMap[$currentClass] 
                                    : '#ffffff';
                    @endphp

                    <td style="background-color: {{ $bgColor }};">
                      <div class="kursi-nomor">{{ $seat->seat_number }}</div>
                      <div class="kursi-nama">{{ getSeatIdentifierPdf($seat->student, $nameFormat) }}</div>
                      <div class="kursi-kelas">{{ $currentClass }}</div>
                    </td>
                  @endforeach
                  
                  @for($i = $table->count(); $i < $seatsPerTable; $i++)
                    <td><div class="ghost">&nbsp;</div></td>
                  @endfor
                </tr>
              </table>
            </div>
          </td>
          
          @php $tableCounter++; @endphp

          @if($aisleAfter > 0 && $tableCounter == $aisleAfter)
            <td class="aisle-cell">&nbsp;</td>
          @endif

          @if($tableCounter == $tablesPerRow)
            </tr>
            @php $tableCounter = 0; @endphp
          @endif

        @endforeach
        
        @if($tableCounter != 0)
          @for($i = $tableCounter; $i < $tablesPerRow; $i++)
            <td class="meja-cell">
              <div class="meja-box" style="visibility: hidden;">
                <table class="meja-inner"><tr>
                  @for($k = 0; $k < $seatsPerTable; $k++) <td><div class="ghost">&nbsp;</div></td> @endfor
                </tr></table>
              </div>
            </td>
            @if($aisleAfter > 0 && ($i + 1) == $aisleAfter)
              <td class="aisle-cell">&nbsp;</td>
            @endif
          @endfor
          </tr>
        @endif
        
      </table>

      <table class="summary">
        <tr>
          <td class="left">
            <table class="rekap">
              <tr><td colspan="3" style="font-weight:bold; text-transform:uppercase;">REKAPITULASI PESERTA RUANG {{ $roomNumber }} - SESI {{ $sessionNumber }}</td></tr>
              @foreach($rekap as $kls => $items)
                @php
                   $legendColor = ($hasMultipleClasses && isset($classColorMap[$kls])) 
                                  ? $classColorMap[$kls] 
                                  : '#ffffff';
                @endphp
                <tr>
                    <td>
                        @if($hasMultipleClasses)
                            <span class="color-box" style="background-color: {{ $legendColor }};"></span>
                        @endif
                        {{ $kls ?: 'Tanpa Kelas' }}
                    </td>
                    <td>:</td>
                    <td>{{ $items->count() }} Orang</td>
                </tr>
              @endforeach
              <tr style="border-top: 1px solid #999;"><td style="font-weight:bold;">TOTAL</td><td style="font-weight:bold;">:</td><td style="font-weight:bold;">{{ $totalPeserta }} Orang</td></tr>
            </table>
          </td>
          <td class="spacer"></td>
<td class="right">
            @php
              // --- 1. Persiapan URL Validasi ---
              $rawTokenStr = $exam->id . '|' . $roomNumber . '|' . $sessionNumber;
              // Generate Hash Penuh
              $fullHash    = hash_hmac('sha256', $rawTokenStr, config('app.key'));
              // POTONG HASH JADI 10 KARAKTER SAJA
              $shortHash   = substr($fullHash, 0, 10); 
              
              $publicBase  = $school->public_url ?: config('app.url');
              $validasiPath = route('public.exam-room.show', [
                  'exam'    => $exam->id,
                  'room'    => $roomNumber,
                  'session' => $sessionNumber,
                  'token'   => $shortHash // Pakai hash pendek
              ], false); 
              
              $verificationUrl = rtrim($publicBase, '/') . '/' . ltrim($validasiPath, '/');

              // --- 2. Generate QR Code ---
              $qrPngBase64_session = null;
              try {
                  if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                      $qrRaw = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                                  ->size(360)
                                  // GANTI DARI 'H' KE 'M' (Medium) atau 'L' (Low) AGAR LEBIH RENGGANG
                                  ->errorCorrection('M') 
                                  ->margin(1) // Margin tipis
                                  ->generate($verificationUrl);
                      $qrPngBase64_session = base64_encode($qrRaw);
                  } elseif (class_exists(\SimpleSoftwareIO\QrCode\Generator::class)) {
                      $gen = app(\SimpleSoftwareIO\QrCode\Generator::class);
                      $qrRaw = $gen->format('png')
                                   ->size(360)
                                   ->errorCorrection('M') // Ganti ke M
                                   ->margin(1)
                                   ->generate($verificationUrl);
                      $qrPngBase64_session = base64_encode($qrRaw);
                  }
              } catch (\Throwable $e) { 
                  $qrPngBase64_session = null; 
              }
            @endphp

            @if($qrPngBase64_session)
              <img class="qr-img" src="data:image/png;base64,{{ $qrPngBase64_session }}" alt="QR">
              <div class="qr-caption">Scan Untuk Validasi Online</div>
            @endif
          </td>
        </tr>
      </table>

    </div> 

    @if (!$loop->last)
      <div style="page-break-after: always;"></div>
    @endif

  @endforeach

</body>
</html>