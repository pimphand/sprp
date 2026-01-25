<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Validasi Kalender Pendidikan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Sora:wght@400;500;600;700&display=swap');

        :root {
            --ink: #0f172a;
            --muted: #475569;
            --card: #ffffff;
            --border: rgba(148, 163, 184, 0.35);
            --accent: #0ea5e9;
            --accent-strong: #0284c7;
            --accent-soft: rgba(14, 165, 233, 0.12);
            --warn: #f97316;
            --warn-soft: rgba(249, 115, 22, 0.12);
            --shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Sora", "Trebuchet MS", sans-serif;
            margin: 0;
            color: var(--ink);
            background: radial-gradient(circle at top left, #fef3c7 0%, #f8fafc 45%, #e0f2fe 100%);
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 15% 20%, rgba(14, 165, 233, 0.16), transparent 40%),
                radial-gradient(circle at 85% 0%, rgba(249, 115, 22, 0.16), transparent 38%),
                linear-gradient(120deg, rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0));
            pointer-events: none;
            z-index: 0;
        }

        .page {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            padding: 28px 16px 40px;
        }

        .container {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
        }

        .card {
            background: var(--card);
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 18px;
            box-shadow: var(--shadow);
            animation: floatIn 0.7s ease both;
            animation-delay: var(--delay, 0ms);
        }

        .card + .card {
            margin-top: 16px;
        }

        .hero-card {
            position: relative;
            overflow: hidden;
        }

        .hero-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(14, 165, 233, 0.08), rgba(249, 115, 22, 0.04), transparent 65%);
            pointer-events: none;
        }

        .hero-grid {
            display: grid;
            gap: 18px;
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            font-size: 11px;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--accent-strong);
            font-weight: 600;
        }

        .hero-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .title {
            font-family: "Fraunces", "Georgia", serif;
            font-size: 26px;
            margin: 8px 0 4px;
            letter-spacing: 0.01em;
        }

        .subtitle {
            font-size: 13px;
            color: var(--muted);
            margin: 4px 0 0;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            color: #0f766e;
            background: rgba(13, 148, 136, 0.14);
            border: 1px solid rgba(13, 148, 136, 0.25);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
            margin-top: 16px;
        }

        .meta-item {
            background: #f8fafc;
            border-radius: 14px;
            padding: 10px 12px;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: #64748b;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .value {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
        }

        .value-muted {
            font-size: 12px;
            font-weight: 500;
            color: #334155;
        }

        .approval-panel {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border-radius: 16px;
            background: var(--accent-soft);
            border: 1px solid rgba(14, 165, 233, 0.2);
        }

        .seal {
            width: 88px;
            height: 88px;
            border-radius: 999px;
            border: 2px dashed var(--accent);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            color: var(--accent-strong);
            font-weight: 700;
            gap: 2px;
        }

        .seal span {
            font-size: 9px;
            letter-spacing: 0.2em;
        }

        .seal strong {
            font-size: 12px;
            letter-spacing: 0.12em;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 10px;
            color: var(--ink);
        }

        .qr-row {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .qr-box {
            width: 120px;
            height: 120px;
            border-radius: 16px;
            padding: 6px;
            background: linear-gradient(140deg, rgba(14, 165, 233, 0.2), rgba(249, 115, 22, 0.18));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-box svg {
            width: 100%;
            height: 100%;
            display: block;
            background: #ffffff;
            border-radius: 12px;
            padding: 6px;
        }

        .validation-link {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: var(--accent-strong);
            text-decoration: none;
            word-break: break-all;
            margin-top: 6px;
        }

        .validation-link:hover {
            text-decoration: underline;
        }

        .qr-note {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
        }

        .month-block + .month-block {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed rgba(148, 163, 184, 0.5);
        }

        .month-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .month-title {
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
        }

        .month-count {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .event-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 10px;
        }

        .event-item {
            border-radius: 16px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            padding: 12px 14px;
            background: #ffffff;
            border-left: 4px solid var(--accent);
            animation: floatIn 0.6s ease both;
            animation-delay: calc(var(--i, 0) * 35ms);
        }

        .event-item.is-off {
            border-left-color: var(--warn);
            background: rgba(249, 115, 22, 0.06);
        }

        .event-title-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .event-title {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
        }

        .event-date {
            font-size: 11px;
            color: #64748b;
        }

        .event-tags {
            margin-top: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pill {
            font-size: 10px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.5);
            color: #1f2937;
            background: #f8fafc;
        }

        .pill-type {
            border-color: rgba(14, 165, 233, 0.35);
            background: rgba(14, 165, 233, 0.12);
            color: #0c4a6e;
        }

        .pill-on {
            border-color: rgba(15, 118, 110, 0.25);
            background: rgba(15, 118, 110, 0.12);
            color: #0f766e;
        }

        .pill-off {
            border-color: rgba(249, 115, 22, 0.3);
            background: rgba(249, 115, 22, 0.14);
            color: #c2410c;
        }

        .pill-target {
            border-color: rgba(148, 163, 184, 0.4);
            background: rgba(148, 163, 184, 0.12);
            color: #334155;
        }

        .event-notes {
            margin-top: 8px;
            font-size: 12px;
            color: #475569;
            white-space: pre-line;
        }

        .empty {
            font-size: 12px;
            color: var(--muted);
        }

        @media (min-width: 720px) {
            .meta-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .event-title-row {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }

        @media (min-width: 860px) {
            .hero-grid {
                grid-template-columns: 1.4fr 0.6fr;
                align-items: center;
            }
        }

        @media (min-width: 980px) {
            .meta-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .event-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                scroll-behavior: auto !important;
            }
        }

        @keyframes floatIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="container">
        <div class="card hero-card" style="--delay: 0ms;">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow">Validasi Publik</div>
                    <div class="hero-title-row">
                        <h1 class="title">Kalender Pendidikan</h1>
                        <span class="badge">Disetujui</span>
                    </div>
                    <p class="subtitle">Kalender ini sudah disetujui kepala sekolah dan siap diverifikasi publik.</p>
                    <div class="meta-grid">
                        <div class="meta-item">
                            <div class="label">Sekolah</div>
                            <div class="value">{{ $school?->name ?? 'Sekolah' }}</div>
                        </div>
                        <div class="meta-item">
                            <div class="label">Nama Kalender</div>
                            <div class="value">{{ $calendar->name ?? 'Kalender Pendidikan' }}</div>
                        </div>
                        <div class="meta-item">
                            <div class="label">Tahun Ajaran</div>
                            <div class="value-muted">
                                {{ $calendar->starts_on?->translatedFormat('d M Y') ?? '-' }}
                                - {{ $calendar->ends_on?->translatedFormat('d M Y') ?? '-' }}
                            </div>
                        </div>
                        <div class="meta-item">
                            <div class="label">Masa Aktif</div>
                            <div class="value-muted">
                                {{ $calendar->effective_start_date?->translatedFormat('d M Y') ?? '-' }}
                                - {{ $calendar->effective_end_date?->translatedFormat('d M Y') ?? 'sekarang' }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="approval-panel">
                    <div class="seal">
                        <span>disetujui</span>
                        <strong>kepsek</strong>
                    </div>
                    <div>
                        <div class="label">Disetujui oleh</div>
                        <div class="value">{{ $calendar->approvedBy?->name ?? 'Kepala Sekolah' }}</div>
                        @if($calendar->approved_at)
                            <div class="value-muted">{{ $calendar->approved_at->translatedFormat('d M Y H:i') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card" style="--delay: 80ms;">
            <div class="section-title">Tautan Validasi</div>
            <div class="qr-row">
                <div class="qr-box">{!! $qrCode !!}</div>
                <div>
                    <div class="subtitle">Pindai QR atau buka tautan berikut:</div>
                    <a class="validation-link" href="{{ $validationUrl }}">{{ $validationUrl }}</a>
                    <div class="qr-note">Tautan ini hanya tersedia untuk kalender yang sudah disetujui.</div>
                </div>
            </div>
        </div>

        <div class="card" style="--delay: 120ms;">
            <div class="section-title">Riwayat Perubahan</div>
            @if($approvedChanges->isNotEmpty())
                <div class="event-list">
                    @foreach($approvedChanges as $change)
                    <div class="event-item" style="--i: {{ $loop->index }}">
                        <div class="event-title-row">
                            <div class="event-title">{{ $change->description ?? 'Perubahan kalender' }}</div>
                            <div class="event-date">
                                @if($change->approved_at)
                                    {{ $change->approved_at->translatedFormat('d M Y H:i') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                        <div class="event-tags">
                            <span class="pill pill-type">Disetujui</span>
                            <span class="pill pill-target">
                                Pengaju: {{ $change->requestedBy?->name ?? '-' }}
                            </span>
                            <span class="pill pill-target">
                                Disetujui: {{ $change->approvedBy?->name ?? '-' }}
                            </span>
                        </div>
                        @if($change->approved_at)
                            <div class="event-notes">Disetujui pada {{ $change->approved_at->translatedFormat('d M Y H:i') }}.</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty">Belum ada perubahan yang disetujui.</div>
            @endif
        </div>

        <div class="card" style="--delay: 160ms;">
            <div class="section-title">Daftar Kegiatan dan Libur</div>
            @forelse($daysByMonth as $monthKey => $items)
                @php
                    $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $monthKey)->locale('id')->translatedFormat('F Y');
                @endphp
                <div class="month-block">
                    <div class="month-head">
                        <div class="month-title">{{ $monthLabel }}</div>
                        <div class="month-count">{{ $items->count() }} entri</div>
                    </div>
                    <ul class="event-list">
                        @foreach($items as $day)
                            @php
                                $dateLabel = $day->date->locale('id')->translatedFormat('d M Y');
                                $title = trim((string) ($day->title ?? ''));
                                $label = $title !== '' ? $title : ($day->type ?? 'Kegiatan');
                                $targets = $day->target_grades ?: [];
                                $romanMap = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII',13=>'XIII'];
                                $targetLabels = [];
                                foreach ($targets as $target) {
                                    $num = is_numeric($target) ? (int) $target : $target;
                                    $targetLabels[] = $romanMap[$num] ?? (string) $target;
                                }
                                $targetLabels = array_values(array_unique($targetLabels));
                                $isDayOff = (bool) $day->is_day_off;
                            @endphp
                            <li class="event-item {{ $isDayOff ? 'is-off' : 'is-on' }}" style="--i: {{ $loop->index }}">
                                <div class="event-title-row">
                                    <div class="event-title">{{ $label }}</div>
                                    <div class="event-date">{{ $dateLabel }}</div>
                                </div>
                                <div class="event-tags">
                                    <span class="pill pill-type">{{ $day->type ?? 'Kegiatan' }}</span>
                                    <span class="pill {{ $isDayOff ? 'pill-off' : 'pill-on' }}">
                                        {{ $isDayOff ? 'Tanggal merah' : 'Hari efektif' }}
                                    </span>
                                    @if(!empty($targetLabels))
                                        <span class="pill pill-target">Target: {{ implode(', ', $targetLabels) }}</span>
                                    @endif
                                </div>
                                @if(!empty($day->notes))
                                    <div class="event-notes">{{ $day->notes }}</div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <div class="empty">Belum ada entri kalender untuk versi ini.</div>
            @endforelse
        </div>
    </div>
</div>
</body>
</html>
