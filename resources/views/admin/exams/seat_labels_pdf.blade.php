@php
  $cols = 3; $rows = 4;
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Label Kursi - {{ $exam->name }}</title>
<style>
  @page { size: 200mm 145mm; margin: 15mm 4mm 7mm; }
  
  html,body{margin:0;padding:0}
  body{
    font-family:DejaVu Sans,Arial,sans-serif;
    color:#111;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }

  .sheet{width:100%;}
  .sheet + .sheet{ page-break-before: always; }

  table{width:100%; border-collapse:separate; border-spacing: 0 3.8mm; table-layout:fixed}

  td.cell{
    box-sizing:border-box;
    width:64mm;
    height: 27mm;
    padding: 2.3mm 2.5mm 1.5mm 5mm;
    border:.3mm dashed #ffffff;
    border-radius:2mm;
    vertical-align:middle;
    text-align:left;
    overflow:hidden;
  }
  .inner{ display:inline-block; text-align:left; max-width:100% }
  .sch{ font-size:9px; color:#444; line-height:1.15; }
  .seat{ font-size:20px; font-weight:800; line-height:1; margin:.5mm 0 .5mm; }
  .meta{ font-size:9.5px; line-height:1.2; }
  .meta .row{ margin-top:.3mm; display:flex; gap:1mm; }
  .meta .lbl{ min-width:13mm; color:#333; }
</style>
</head>
<body>

@foreach($pages as $page)
  @php
    $currentPageItems = $page->values();

    // Helper ambil nama kelas
    $getClassName = function($item) {
        return optional(optional($item->student)->currentEnrollment->studentClass)->name ?? 'Tanpa Kelas';
    };

    // PALLET WARNA LEBIH TEBAL (BUKAN PASTEL)
    $strongColors = [
        '#D32F2F', // merah
        '#1976D2', // biru
        '#388E3C', // hijau
        '#F57C00', // oranye
        '#7B1FA2', // ungu
        '#00796B', // teal
        '#FBC02D', // kuning tua
        '#5D4037', // coklat
        '#303F9F', // biru tua
        '#C2185B', // magenta
    ];

    // Group per ruangan lalu buat peta warna per (ruang, kelas)
    $groupedByRoom = $currentPageItems->groupBy('room_number');
    $roomClassColorMap = [];

    foreach ($groupedByRoom as $room => $items) {
        $classes = $items->map(fn($it) => $getClassName($it))->unique()->values();
        if ($classes->count() > 1) {
            foreach ($classes as $index => $className) {
                $colorIndex = $index % count($strongColors);
                $roomClassColorMap[$room][$className] = $strongColors[$colorIndex];
            }
        }
    }
  @endphp

  <table class="sheet">
    @for($r=0; $r<$rows; $r++)
      <tr>
        @for($c=0; $c<$cols; $c++)
          @php 
            $idx = $r*$cols + $c; 
            $item = $currentPageItems[$idx] ?? null; 
          @endphp
          <td class="cell">
            @if($item)
              @php
                $grade     = $item->student?->currentEnrollment?->studentClass?->grade_level;
                $className = $getClassName($item);
                $room      = $item->room_number;

                // Warna teks berdasarkan (ruang, kelas) – default tetap hitam jika hanya 1 kelas
                $textColor = $roomClassColorMap[$room][$className] ?? '#111111';
              @endphp
              <div class="inner">
                <div class="sch">{{ $school->name }}</div>
                <div class="sch">{{ $exam->name }}</div>
                
                {{-- Nomor kursi: warna mengikuti kelas (per ruangan) --}}
                <div class="seat" style="color: {{ $textColor }};">
                    No. {{ $item->seat_number ?: '-' }}
                </div>
                
                <div class="meta">
                  <div class="row">
                      <span class="lbl"><strong>Ruang</strong></span>
                      <span>: {{ $room ?: '-' }}</span>
                  </div>
                  <div class="row">
                      <span class="lbl"><strong>Kelas</strong></span>
                      {{-- Nama kelas juga diwarnai dan dibuat sedikit bold --}}
                      <span class="meta-value" style="color: {{ $textColor }}; font-weight: 600;">
                          : {{ $className ?: '-' }}
                      </span>
                  </div>
                  <div class="row">
                      <span class="lbl"><strong>NIS</strong></span>
                      <span>: {{ $item->student?->nis ?: '-' }}</span>
                  </div>
                </div>
              </div>
            @endif
          </td>
        @endfor
      </tr>
    @endfor
  </table>
@endforeach

</body>
</html>
