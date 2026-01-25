<!DOCTYPE html>
<html lang="id">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <title>Bukti Pembayaran - {{ $payment->receipt_number }}</title>
  <style>
    @page { margin: 8mm 13mm 4mm 13mm; }
    body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; color:#333; font-size: 12pt; line-height:1.05; }
    table { width:100%; border-collapse: collapse; }
    .text-right{ text-align:right } .text-center{ text-align:center } .font-bold{ font-weight:700 }
    .kop-wrap{ text-align:center; border-bottom: 3px double #000; padding-bottom:6px; margin-bottom:10px; }
    .kop-table td{ vertical-align: middle; border:none; }
    .kop-logo{ width:80px; text-align:center; } .kop-logo img{ max-height:75px; }
    .kop-text{ line-height:1; font-size:12pt; }
    .kop-text h1,.kop-text h2,.kop-text h3,.kop-text h4,
    .kop-text p,.kop-text div,.kop-text span{margin:0.6mm 0; padding:0;}
    .title{ font-size:14pt; font-weight:700; text-decoration:underline; text-align:center; margin:10px 0 12px; }
    .info td{ padding:2px 0; vertical-align:top; }
    .tbl{ margin-top:8px; } .tbl th,.tbl td{ border:1px solid #888; padding:6px 8px; }
    .tbl th{ background:#f2f2f2; text-align:center; }
    .section{ margin-top:16px; font-weight:700; }
    .note{ margin-top:8px; font-size:9pt; color:#666; }
    .foot{ margin-top:14px; page-break-inside:avoid; }
    .qr{ text-align:right; }
    .pagebreak{ page-break-after: always; }
    .muted{ color:#666; }
  </style>
</head>
<body>

  {{-- KOP SURAT --}}
  <div class="kop-wrap">
    <table class="kop-table">
      <tr>
        <td class="kop-logo">@if(isset($logoLeft))<img src="{{ $logoLeft }}" alt="Logo Kiri">@endif</td>
        <td class="kop-text">
          @forelse($identityLines as $line)
            {!! $line->text !!}
          @empty
            <h3>{{ $school->name ?? 'Nama Sekolah' }}</h3>
          @endforelse
        </td>
        <td class="kop-logo">@if(isset($logoRight))<img src="{{ $logoRight }}" alt="Logo Kanan">@endif</td>
      </tr>
    </table>
  </div>

  <div class="title">BUKTI PEMBAYARAN</div>

  {{-- Header informasi --}}
  <table class="info">
    <tr>
      <td style="width:20%"><b>No. Kwitansi</b></td><td style="width:40%">: {{ $payment->receipt_number }}</td>
      <td style="width:15%"><b>Metode</b></td><td>: {{ ucfirst($payment->payment_method) }}</td>
    </tr>
    <tr>
      <td><b>Tanggal</b></td><td>: {{ \Carbon\Carbon::parse($payment->payment_date)->isoFormat('D MMMM YYYY') }}</td>
      <td><b>NIS</b></td><td>: {{ $header['nis'] }}</td>
    </tr>
    <tr>
      <td><b>Petugas</b></td><td>: {{ $officerNameWithTitle }}</td>
      <td><b>Kelas</b></td><td>: {{ $header['class_name'] }}</td>
    </tr>
    <tr>
      <td><b>Nama Siswa</b></td><td colspan="3">: <b>{{ $header['student_name'] }}</b></td>
    </tr>
  </table>

  @php $paymentOffset = 0; $arrearsOffset = 0; @endphp

  @foreach($contentPages as $pageIndex => $pageItems)
    @php
      $paymentsOnThisPage = $pageItems->where('type','payment');
      $arrearsOnThisPage  = $pageItems->where('type','arrear');
    @endphp

    {{-- Rincian Pembayaran --}}
    @if($paymentsOnThisPage->isNotEmpty())
      <div class="section">{{ $paymentOffset===0 ? 'Rincian Pembayaran' : 'Rincian Pembayaran (Lanjutan)' }}</div>
      <table class="tbl">
        <thead>
          <tr>
            <th style="width:8%">No</th>
            <th>Jenis Tagihan</th>
            <th style="width:28%" class="text-right">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          @foreach($paymentsOnThisPage as $item)
            <tr>
              <td class="text-center">{{ $paymentOffset + $loop->iteration }}</td>
              <td>
                {{ $item['data']->bill->feeType->name ?? 'Pembayaran' }}
                @if(($item['data']->bill->feeType->type ?? null) === 'bulanan' && $item['data']->bill->period_month)
                  ({{ \Carbon\Carbon::create($item['data']->bill->period_year, $item['data']->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
                @endif
              </td>
              <td class="text-right">Rp {{ number_format((float)$item['data']->amount_paid, 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          @if($paymentPageCount > 1)
            <tr class="font-bold">
              <th colspan="2" class="text-right">Subtotal Pembayaran Halaman Ini</th>
              <th class="text-right">
                Rp {{ number_format($paymentsOnThisPage->sum('data.amount_paid'), 0, ',', '.') }}
              </th>
            </tr>
          @endif
          @if($pageIndex === $lastPaymentPageIndex)
            <tr class="font-bold" style="background:#eaeaea">
              <th colspan="2" class="text-right">Total Dibayar</th>
              <th class="text-right">Rp {{ number_format($payments->sum('amount_paid'), 0, ',', '.') }}</th>
            </tr>
          @endif
        </tfoot>
      </table>
      @php $paymentOffset += $paymentsOnThisPage->count(); @endphp
    @endif

    {{-- Tunggakan --}}
    @if($arrearsOnThisPage->isNotEmpty())
      <div class="section">Tunggakan per {{ \Carbon\Carbon::parse($payment->payment_date)->isoFormat('D MMMM YYYY') }}</div>
      <table class="tbl">
        <thead>
          <tr>
            <th style="width:8%">No</th>
            <th>Keterangan Tunggakan</th>
            <th style="width:28%" class="text-right">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          @foreach($arrearsOnThisPage as $item)
            <tr>
              <td class="text-center">{{ $arrearsOffset + $loop->iteration }}</td>
              <td>{{ $item['data']->name }}</td>
              <td class="text-right">Rp {{ number_format($item['data']->amount, 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          @if($arrearsPageCount > 1)
            <tr class="font-bold">
              <th colspan="2" class="text-right">Subtotal Tunggakan Halaman Ini</th>
              <th class="text-right">
                Rp {{ number_format(collect($pageItems)->where('type','arrear')->sum('data.amount'), 0, ',', '.') }}
              </th>
            </tr>
          @endif
          @if($pageIndex === $lastArrearsPageIndex)
            <tr class="font-bold" style="background:#eaeaea">
              <th colspan="2" class="text-right">Total Tunggakan</th>
              <th class="text-right">Rp {{ number_format($snapshotArrears['total'] ?? 0, 0, ',', '.') }}</th>
            </tr>
          @endif
        </tfoot>
      </table>
      @php $arrearsOffset += $arrearsOnThisPage->count(); @endphp
    @endif

    {{-- FOOTER (QR + disclaimer, TANPA tanda tangan bendahara) --}}
    <div class="foot">
      <table>
        <tr>
          <td class="muted">
            Halaman {{ $pageIndex+1 }} dari {{ $totalPages }}<br>
            Dokumen ini dihasilkan otomatis dari Portal Siswa dan **tidak memuat tanda tangan bendahara**.
          </td>
          <td class="qr">
            @if(!empty($qrImageBase64))
              <img src="data:image/png;base64,{{ $qrImageBase64 }}" alt="QR" style="height:100px;">
            @endif
          </td>
        </tr>
      </table>
    </div>

    @unless($loop->last)
      <div class="pagebreak"></div>
    @endunless
  @endforeach

</body>
</html>
