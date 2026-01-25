<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Kartu Peserta Ujian</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #475569;
            --border: #cbd5e1;
            --accent: #0ea5e9;
            --bg: #f8fafc;
            --card: #ffffff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            padding: 24px;
        }
        .page {
            max-width: 960px;
            margin: 0 auto 32px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 24px 24px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }
        .header {
            display: grid;
            grid-template-columns: 72px 1fr 72px;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
        }
        .identity {
            text-align: center;
            line-height: 1.2;
        }
        .identity * { margin: 0; padding: 0; }
        .title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }
        .title h1 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 0.4px;
        }
        .badge {
            background: rgba(14, 165, 233, 0.12);
            color: var(--accent);
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.2px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        .panel {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            background: #fdfefe;
        }
        .panel h3 {
            margin: 0 0 8px;
            font-size: 14px;
            letter-spacing: 0.1px;
        }
        .row { display: flex; font-size: 14px; line-height: 1.25; margin: 3px 0; }
        .row .label { width: 120px; color: var(--muted); }
        .row .value { flex: 1; font-weight: 600; }
        .schedule {
            margin-top: 4px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            overflow-x: auto;
        }
        .schedule table { width: 100%; min-width: 560px; border-collapse: collapse; font-size: 13px; }
        .schedule th, .schedule td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
        }
        .schedule th {
            background: #f1f5f9;
            text-align: left;
            font-size: 12px;
            letter-spacing: 0.3px;
        }
        .schedule tr:last-child td { border-bottom: none; }
        .foot {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            margin-top: 18px;
        }
        .verify {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.4;
        }
        .verify strong { color: var(--ink); }
        .qr-box {
            text-align: center;
            min-width: 140px;
        }
        .qr-box img {
            width: 128px;
            height: 128px;
            object-fit: contain;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 6px;
            background: #fff;
        }
        .qr-box .hint {
            margin-top: 6px;
            font-size: 12px;
            color: var(--muted);
        }
        @media (max-width: 640px) {
            body { padding: 16px; }
            .header { grid-template-columns: 60px 1fr 60px; }
            .logo { width: 60px; height: 60px; }
            .grid { grid-template-columns: 1fr; }
            .foot { flex-direction: column-reverse; align-items: flex-start; }
            .qr-box { width: 100%; text-align: left; }
            .qr-box img { width: 160px; height: 160px; }
            .schedule table { min-width: 480px; }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="card">
        <div class="header">
            <div>
                @if($school?->logo_kiri)
                    <img src="{{ asset('storage/'.$school->logo_kiri) }}" alt="Logo Sekolah" class="logo">
                @endif
            </div>
            <div class="identity">
                @forelse($identityLines as $line)
                    <div>{!! $line->text !!}</div>
                @empty
                    <div style="font-weight:700;">{{ $school->name ?? 'Sekolah' }}</div>
                @endforelse
            </div>
            <div>
                @if($school?->logo_kanan)
                    <img src="{{ asset('storage/'.$school->logo_kanan) }}" alt="Logo" class="logo">
                @endif
            </div>
        </div>

        <div class="title">
            <div>
                <h1>Validasi Kartu Peserta Ujian</h1>
                <div style="color:var(--muted); font-size:13px;">
                    {{ $exam?->name }} &middot; Tahun Ajaran {{ $exam?->academicYear?->name }}
                </div>
            </div>
            <span class="badge">Terdaftar</span>
        </div>

        <div class="grid">
            <div class="panel">
                <h3>Data Peserta</h3>
                <div class="row"><div class="label">Nama</div><div class="value">{{ $student?->full_name ?? '-' }}</div></div>
                <div class="row"><div class="label">NIS / NISN</div><div class="value">{{ $student?->nis ?? '-' }} / {{ $student?->nisn ?? '-' }}</div></div>
                <div class="row">
                    <div class="label">Lahir</div>
                    <div class="value">
                        {{ $student?->birth_place ?? '-' }},
                        {{ $student?->birth_date ? \Carbon\Carbon::parse($student->birth_date)->translatedFormat('d F Y') : '-' }}
                    </div>
                </div>
                <div class="row"><div class="label">Kelas</div><div class="value">{{ $studentClass?->name ?? '—' }}</div></div>
            </div>
            <div class="panel">
                <h3>Detail Ujian</h3>
                <div class="row"><div class="label">Ujian</div><div class="value">{{ $exam?->name ?? '-' }}</div></div>
                <div class="row">
                    <div class="label">Periode</div>
                    <div class="value">
                        {{ $exam?->start_date ? \Carbon\Carbon::parse($exam->start_date)->translatedFormat('d M Y') : '—' }}
                        &ndash;
                        {{ $exam?->end_date ? \Carbon\Carbon::parse($exam->end_date)->translatedFormat('d M Y') : '—' }}
                    </div>
                </div>
                <div class="row"><div class="label">Ruang</div><div class="value">{{ $assignment->room_number ?? '—' }}</div></div>
                <div class="row"><div class="label">Kursi</div><div class="value">{{ $assignment->seat_number ?? '—' }}</div></div>
            </div>
        </div>

        <div class="panel" style="margin-bottom:14px;">
            <h3>Jadwal Ujian</h3>
            <div class="schedule">
                <table>
                    <thead>
                        <tr>
                            <th style="width:26%;">Tanggal</th>
                            <th style="width:20%;">Waktu</th>
                            <th>Mata Pelajaran</th>
                            <th style="width:18%;">Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('l, d F Y') }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                    &ndash;
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </td>
                                <td>{{ $schedule->subject_name }}</td>
                                <td>
                                    @if($schedule->student_class_id)
                                        {{ $studentClass?->name ?? 'Kelas terkait' }}
                                    @else
                                        Semua Kelas
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; color:var(--muted);">Jadwal belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="foot">
            <div class="verify">
                <div><strong>Sekolah:</strong> {{ $school->name ?? 'Sekolah' }}</div>
                <div><strong>Alamat:</strong> {{ $school->address_line_2 ?? $school->address ?? '-' }}</div>
                <div style="margin-top:6px;">Halaman ini memuat data validasi kartu peserta ujian sesuai pencetakan.</div>
                <div>Jika data berbeda, silakan hubungi panitia ujian di sekolah.</div>
                <div style="margin-top:10px;"><strong>URL Validasi:</strong> <a href="{{ $verificationUrl }}" target="_blank">{{ $verificationUrl }}</a></div>
            </div>
            <div class="qr-box">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($verificationUrl) }}" alt="QR Validasi">
                <div class="hint">Scan untuk validasi kartu</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
