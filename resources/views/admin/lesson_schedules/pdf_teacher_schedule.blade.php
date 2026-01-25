<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
@page { size: A4 portrait; margin: 8mm 5mm 10mm 5mm; }
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #000; line-height: 1; }

/* === KOP SEKOLAH === */
.kop-table{width:100%;border-bottom:1px solid #000;border-collapse:collapse;margin-bottom:6px;}
.kop-table td{vertical-align:middle;text-align:center;padding:0 1px;}
.kop-logo{height:70px;}
.identity{font-size:9pt;line-height:1;text-align:center;}
.identity p{margin:0;padding:0}

/* === JUDUL === */
.header-title{text-align:center;font-size:12px;font-weight:bold;margin:3px 0}
.class-name{text-align:center;font-size:12px;margin-bottom:4px}

/* === STRUKTUR === */
.class-schedule-wrapper{page-break-after:always;}
.three-column-layout{width:100%;border-spacing:5px;table-layout:fixed;border-collapse:separate;}
.three-column-layout td{width:33.33%;vertical-align:top}

/* === PANEL PER HARI === */
.day-wrapper-column{
  border-radius:1px;background:#fff;page-break-inside:avoid;
}
.day-header{
  padding:5px 5px;font-weight:bold;font-size:12px;
  border-bottom: 0.6px #000000;
  background:#f7f9f9;display:flex;justify-content:space-between;
}
.day-header .total-jp{font-size:11px;color:#222}

/* === GRID TABEL === */
.slot-table{
    width:100%;
    border-collapse:collapse;
    border-spacing:0;
    border: none; /* Tidak ada border luar */
}
.slot-table th, .slot-table td {
    /* Hapus semua border dari aturan umum */
    border: none; 
    padding: 4px 4px;
    vertical-align: middle;
}
.slot-table th {
    background:#f0f0f0;
    font-size:11px;
    text-align:center;
    /* Beri HANYA border bawah pada header tabel */
    border-bottom: 0.6px solid #000000;
}
.slot-table td.time{
    width:70px;
    text-align:center;
    background:#fafafa;
    font-size:10px;
    /* Pastikan tidak ada border-right */
}
.slot-table td.slot{
    text-align:center;
    font-size: 10px;
    padding:3px 2px;
    white-space:normal;
    line-height:1.2;
}
.slot-table td.block{
    font-size:10px;
    text-align:center;
}

/* ▼▼▼ KODE BARU ▼▼▼ */

/* Warna untuk Istirahat (tetap) */
.slot-table td.block-break{background:#FFE0B2; color:#000;}
/* Warna untuk Kegiatan (tetap) */
.slot-table td.block-event{background:#FFF4BF; color:#000;}

/* Warna selang-seling untuk entri jadwal */
.slot-entry-even {
    background-color: #ffffff; /* Putih */
}
.slot-entry-odd {
    background-color: #f8f8f8; /* Abu-abu sangat muda */
}

/* ▼▼▼ TAMBAHKAN CSS INI ▼▼▼ */
.footer-info {
    text-align: center;
    font-size: 10px;
    color: #333;
    margin-top: 8px; /* Jarak dari tabel di atasnya */
    font-weight: bold;
}
</style>
</head>
<body>

@php
  $weekdayLabel=fn($d)=>['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'][$d]??$d;

  // Jika hanya 1 guru, bungkus agar kompatibel dengan struktur banyak guru
  if (!isset($perClass)) {
      $safeTeacher = $teacherFullName ?? 'Guru ?';
      $safeDays = $daysData ?? [];
      $perClass = [[
          'class' => (object)['name'=>$safeTeacher],
          'daysData' => $safeDays
      ]];
  }
@endphp

@foreach($perClass as $class)
  @php
    $teacherName = data_get($class, 'class.name', 'Guru ?');
    $daysData = data_get($class, 'daysData', []);
    $dayChunks = array_chunk($daysData, 3);
  @endphp

  <div class="class-schedule-wrapper">
    {{-- === KOP SEKOLAH === --}}
    <table class="kop-table">
      <tr>
        <td style="width:15%;text-align:right;">@if(!empty($logoLeft))<img src="{{ $logoLeft }}" class="kop-logo">@endif</td>
        <td class="identity" style="width:70%;">@foreach($identityLines as $line){!! $line->text !!}@endforeach</td>
        <td style="width:15%;text-align:left;">@if(!empty($logoRight))<img src="{{ $logoRight }}" class="kop-logo">@endif</td>
      </tr>
    </table>

    <div class="header-title">Jadwal Mengajar Guru</div>
    <div class="class-name">{{ $teacherName }}</div>

    {{-- === LAYOUT PER 3 HARI === --}}
    @foreach($dayChunks as $chunk)
      <table class="three-column-layout">
        <tr>
          @foreach($chunk as $day)
            <td>
              <div class="day-wrapper-column">
                <div class="day-header">
                  <span>{{ $weekdayLabel($day['weekday']) }}</span>
                  <span class="total-jp">{{ $day['total_jp_text'] }}</span>
                </div>

                <table class="slot-table">
                  <thead>
                    <tr><th>Waktu</th><th>Jadwal (Mapel & Kelas)</th></tr>
                  </thead>
<tbody>
    @php
        $slots = data_get($day,'slots',[]);
        $mergedIndices=[]; $mergeGroups=[]; $i=0;
        while($i<count($slots)){
            $cur=$slots[$i];
            if(($cur['type']??'')!=='entry'){ $mergeGroups[] = [$i]; $i++; continue; }
            $group=[$i]; $j=$i+1;
            while($j<count($slots) && ($slots[$j]['type']??'')==='entry'
                    && $slots[$j]['subject']===$cur['subject']
                    && $slots[$j]['class_name']===$cur['class_name']){
                $group[]=$j; $j++;
            }
            $mergeGroups[]=$group; $i=$j;
        }
        foreach($mergeGroups as $grp){ foreach($grp as $idx){ $mergedIndices[$idx]=$grp; } }
        
        // ▼▼▼ [PERUBAHAN] Inisialisasi counter untuk warna selang-seling
        $entryCounter = 0; 
    @endphp

    @for($r=0;$r<count($slots);$r++)
        @php $slot=$slots[$r]; @endphp
        <tr>
            <td class="time">{{ $slot['time'] }}</td>

            @if(isset($mergedIndices[$r]) && $mergedIndices[$r][0]===$r)
                @php
                    $grp = $mergedIndices[$r]; $rowspan = count($grp);
                    $type = $slot['type'] ?? 'entry';
                    $label = trim((string)($slot['label'] ?? ''));

                    // ▼▼▼ [PERUBAHAN] Logika menentukan kelas warna
                    $entryClass = '';
                    if ($type === 'entry') {
                        $entryCounter++; // Increment hanya jika ini entri jadwal
                        $entryClass = ($entryCounter % 2 == 0) ? 'slot-entry-even' : 'slot-entry-odd';
                    }

                    $isBreak = mb_stripos($label,'istirahat') !== false;
                    $isEvent = !$isBreak && $type === 'block';
                    $blockClass = $isBreak ? 'block-break' : ($isEvent ? 'block-event' : '');
                @endphp

                @if($type === 'entry')
                    {{-- [PERUBAHAN] Terapkan $entryClass di sini --}}
                    <td class="slot {{ $entryClass }}" rowspan="{{ $rowspan }}">
                        <div>
                            <div style="font-size:11px;font-weight:600;">{{ $slot['subject'] }}</div>
                            <div style="font-size:9px;">{{ $slot['class_name'] }}</div>
                        </div>
                    </td>
                @elseif($type === 'block')
                    {{-- Ini untuk Istirahat / Kegiatan (warna tetap) --}}
                    <td class="block {{ $blockClass }}" rowspan="{{ $rowspan }}">{{ $label }}</td>
                @else
                    {{-- Ini untuk slot kosong (Ke-1, Ke-2), beri warna putih --}}
                    <td class="slot slot-entry-even" rowspan="{{ $rowspan }}">{{ $slot['label'] ?? '' }}</td>
                @endif
            @endif
        </tr>
    @endfor
</tbody>
                </table>
              </div>
            </td>
          @endforeach

          @for($i=count($chunk);$i<3;$i++) <td></td> @endfor
        </tr>
      </table>
    @endforeach
    @if(isset($scheduleSet) && $scheduleSet->effective_start_date)
        <div class="footer-info">
            Jadwal Mulai Efektif: 
            {{ \Carbon\Carbon::parse($scheduleSet->effective_start_date)->isoFormat('dddd, D MMMM Y') }}
        </div>
    @endif
  </div>
@endforeach

</body>
</html>
