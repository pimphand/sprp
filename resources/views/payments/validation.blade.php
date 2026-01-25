<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Validasi Bukti Pembayaran {{ $payment->receipt_number }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            margin:0;
            padding:0;
            background:#f3f4f6;
            color:#111827;
        }

        .page {
            min-height:100vh;
            display:flex;
            align-items:flex-start;
            justify-content:center;
            padding:32px 16px;
            box-sizing:border-box;
        }

        .page-inner {
            max-width:1100px;
            width:100%;
        }

        /* ====== KOP SURAT (samakan dengan template PDF) ====== */
        .header-card {
            background:#ffffff;
            border-radius:16px;
            box-shadow:0 10px 25px rgba(15,23,42,0.08);
            padding:16px 24px 20px;
            box-sizing:border-box;
            margin-bottom:20px;
        }

        .badge-row {
            text-align:center;
            margin-bottom:6px;
        }

        .badge {
            display:inline-flex;
            align-items:center;
            padding:2px 10px;
            border-radius:999px;
            font-size:11px;
            font-weight:600;
        }
        .badge-success {
            background:#ecfdf3;
            color:#166534;
            border:1px solid #bbf7d0;
        }

        .kop-surat-wrapper {
            text-align:center;
            border-bottom:3px double #111827;
            padding-bottom:8px;
            margin-bottom:8px;
        }
        .kop-surat-table {
            width:100%;
            border-collapse:collapse;
        }
        .kop-surat-table td {
            vertical-align:middle;
            border:none;
        }
        .kop-logo {
            width:80px;
            text-align:center;
        }
        .kop-logo img {
            max-width:120%;
            max-height:70px;
        }
        .kop-text {
            text-align:center;
            line-height:1;
            font-size:12pt;
        }
        .kop-text * {
            margin:0;
            padding:0;
        }

        @media (max-width:640px) {
            .kop-surat-table td {
                display:block;
                width:100%;
            }
            .kop-logo {
                margin-bottom:6px;
            }
        }

        /* ====== LAYOUT KONTEN BAWAH ====== */
        .layout {
            width:100%;
            display:grid;
            grid-template-columns: minmax(0, 320px) minmax(0, 1fr);
            gap:24px;
        }
        @media (max-width: 768px) {
            .layout {
                grid-template-columns:minmax(0,1fr);
            }
        }

        .card {
            background:#ffffff;
            border-radius:16px;
            box-shadow:0 10px 25px rgba(15,23,42,0.08);
            padding:20px 24px;
            box-sizing:border-box;
        }

        .label {
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:#6b7280;
            margin-bottom:4px;
        }
        .value {
            font-size:14px;
            font-weight:600;
            color:#111827;
        }
        .value-muted {
            font-size:13px;
            font-weight:500;
            color:#374151;
        }
        .section-title {
            font-size:13px;
            font-weight:700;
            color:#374151;
            margin-top:16px;
            margin-bottom:8px;
        }
        .divider {
            height:1px;
            background:#e5e7eb;
            margin:16px 0;
        }

        .meta-grid {
            display:grid;
            grid-template-columns:minmax(0,1fr);
            row-gap:10px;
            column-gap:16px;
        }
        @media (min-width:640px) {
            .meta-grid {
                grid-template-columns:repeat(2, minmax(0,1fr));
            }
        }

        .table-wrapper {
            width:100%;
            overflow-x:auto;
        }
        table {
            width:100%;
            border-collapse:collapse;
            font-size:13px;
            min-width:380px;
        }
        th, td {
            padding:8px 10px;
            text-align:left;
        }
        thead th {
            background:#f9fafb;
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.06em;
            color:#6b7280;
            border-bottom:1px solid #e5e7eb;
        }
        tbody tr:nth-child(even) td { background:#f9fafb; }
        tbody tr:nth-child(odd)  td { background:#ffffff; }
        td.num {
            text-align:right;
            white-space:nowrap;
            font-variant-numeric:tabular-nums;
        }
        tfoot td {
            border-top:1px solid #e5e7eb;
            font-weight:700;
            background:#f3f4f6;
        }

        .small { font-size:11px; color:#6b7280; }
        .highlight { font-size:18px; font-weight:700; color:#111827; }
        .text-right { text-align:right; }

        .mt-2 { margin-top:8px; }
        .link { color:#1d4ed8; text-decoration:none; word-break:break-all; } 
        .link:hover { text-decoration:underline; }

        @media (max-width:480px) {
            .card { padding:16px 14px; }
            table { font-size:12px; }
            .highlight { font-size:16px; }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="page-inner">

        {{-- ===== HEADER: Badge + kop surat dengan logo kiri/kanan ===== --}}
        <div class="header-card">
            <div class="badge-row">
                <span class="badge badge-success">Kwitansi valid</span>
            </div>

            <div class="kop-surat-wrapper">
                <table class="kop-surat-table">
                    <tr>
                        <td class="kop-logo">
                            @if(isset($logoLeft))
                                <img src="{{ $logoLeft }}" alt="Logo Kiri">
                            @endif
                        </td>
                        <td class="kop-text">
                            @forelse($identityLines as $line)
                                {!! $line->text !!}
                            @empty
                                {{-- fallback kalau belum ada identity lines --}}
                                <h3>{{ $school->name ?? 'Nama Sekolah' }}</h3>
                            @endforelse
                        </td>
                        <td class="kop-logo">
                            @if(isset($logoRight))
                                <img src="{{ $logoRight }}" alt="Logo Kanan">
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- ===== 2 KARTU BAWAH: informasi & rincian pembayaran ===== --}}
        <div class="layout">
            {{-- PANEL KIRI --}}
            <div class="card">
                <div class="section-title" style="margin-top:0;">Informasi Kwitansi</div>

                <div class="label">Nomor Kwitansi</div>
                <div class="value">{{ $payment->receipt_number }}</div>

                <div class="section-title">Data Pembayaran</div>
                <div class="meta-grid">
                    <div>
                        <div class="label">Tanggal Pembayaran</div>
                        <div class="value-muted">
                            {{ \Carbon\Carbon::parse($payment->payment_date)->isoFormat('D MMMM YYYY') }}
                        </div>
                    </div>
                    <div>
                        <div class="label">Metode</div>
                        <div class="value-muted">{{ ucfirst($payment->payment_method) }}</div>
                    </div>
                    <div>
                        <div class="label">Total Dibayar</div>
                        <div class="highlight">
                            Rp {{ number_format($payments->sum('amount_paid'), 0, ',', '.') }}
                        </div>
                    </div>
                    <div>
                        <div class="label">Petugas Penerima</div>
                        <div class="value-muted">{{ $officerNameWithTitle }}</div>
                    </div>
                </div>

                <div class="section-title">Data Siswa</div>
                <div class="meta-grid">
                    <div>
                        <div class="label">Nama Siswa</div>
                        <div class="value">{{ $header['student_name'] ?? '' }}</div>
                    </div>
                    <div>
                        <div class="label">NIS</div>
                        <div class="value-muted">{{ $header['nis'] ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="label">Kelas</div>
                        <div class="value-muted">{{ $header['class_name'] ?? '-' }}</div>
                    </div>
                </div>

                @if(!empty($validationUrl))
                    <div class="divider"></div>
                    <div class="label">URL Validasi</div>
                    <div class="small">
                        Halaman ini dapat diakses melalui QR Code pada kwitansi, atau langsung membuka:
                        <br>
                        <a class="link" href="{{ $validationUrl }}">{{ $validationUrl }}</a>
                    </div>
                @endif

                <div class="divider"></div>
                <div class="small">
                    Jika data di halaman ini tidak sesuai dengan kwitansi fisik,
                    harap konfirmasi ke bagian tata usaha atau bendahara sekolah.
                </div>
            </div>

            {{-- PANEL KANAN --}}
            <div class="card">
                <div class="section-title" style="margin-top:0;">Rincian Pembayaran</div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                        <tr>
                            <th style="width:40px;">No</th>
                            <th>Uraian</th>
                            <th class="num" style="width:120px;">Jumlah (Rp)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $no = 1; @endphp
                        @foreach($payments as $p)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>
                                    {{ $p->bill->feeType->name ?? 'Pembayaran' }}
                                    @if(($p->bill->feeType->type ?? null) === 'bulanan'
                                        && $p->bill->period_month && $p->bill->period_year)
                                        <span class="small">
                                            ({{ \Carbon\Carbon::create(
                                                    $p->bill->period_year,
                                                    $p->bill->period_month,
                                                    1
                                                )->isoFormat('MMMM YYYY') }})
                                        </span>
                                    @endif
                                </td>
                                <td class="num">
                                    {{ number_format($p->amount_paid, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="2" class="text-right">Total Dibayar</td>
                            <td class="num">{{ number_format($payments->sum('amount_paid'), 0, ',', '.') }}</td>
                        </tr>
                        @if(($snapshotArrears['total'] ?? 0) > 0)
                            <tr>
                                <td colspan="2" class="text-right">Total Tunggakan Saat Itu</td>
                                <td class="num">{{ number_format($snapshotArrears['total'], 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        </tfoot>
                    </table>
                </div>

                @if(!empty($snapshotArrears['bills']))
                    <div class="section-title">Ringkasan Tunggakan Saat Pembayaran</div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                            <tr>
                                <th style="width:40px;">No</th>
                                <th>Keterangan</th>
                                <th class="num" style="width:120px;">Jumlah (Rp)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($snapshotArrears['bills'] as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row['name'] }}</td>
                                    <td class="num">{{ number_format($row['amount'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="small mt-2">
                    Halaman ini hanya menampilkan informasi, tanpa blok tanda tangan bendahara.
                    Tanda tangan resmi ada pada kwitansi yang diterbitkan sekolah.
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>
