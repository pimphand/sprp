<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Validasi Modul Ajar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            margin: 0;
            padding: 0;
            background: #f3f4f6;
            color: #111827;
        }
        .page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 24px 16px 40px;
            box-sizing: border-box;
        }
        .page-inner {
            width: 100%;
            max-width: 1400px;
        }
        .layout {
            display: grid;
            grid-template-columns: minmax(0, 320px) minmax(0, 1fr);
            gap: 20px;
        }
        @media (max-width: 1100px) {
            .layout {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            padding: 16px;
            box-sizing: border-box;
        }
        .card + .card {
            margin-top: 16px;
        }
        .card-title {
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            margin: 0 0 12px;
        }
        .small {
            font-size: 12px;
            color: #6b7280;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #ecfdf3;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .validation-row {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }
        .validation-qr svg {
            width: 110px;
            height: 110px;
        }
        .validation-link {
            font-size: 12px;
            color: #1d4ed8;
            text-decoration: none;
            word-break: break-all;
        }
        .validation-link:hover {
            text-decoration: underline;
        }
        .meta-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }
        .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .value {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }
        .value-muted {
            font-size: 12px;
            font-weight: 500;
            color: #374151;
        }
        .note-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .note-item + .note-item {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #e5e7eb;
        }
        .note-name {
            font-size: 12px;
            font-weight: 600;
            color: #111827;
        }
        .note-time {
            font-size: 10px;
            color: #9ca3af;
        }
        .note-text {
            margin-top: 6px;
            font-size: 12px;
            color: #4b5563;
            white-space: pre-line;
        }
        .review-stars {
            display: flex;
            gap: 2px;
        }
        .review-stars svg {
            width: 12px;
            height: 12px;
        }
        .review-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .module-preview {
            color: #111827;
            font-size: 0.95rem;
            line-height: 1.65;
        }
        .module-preview h3 {
            font-size: 1.125rem;
            margin: 1.25rem 0 0.5rem;
            font-weight: 600;
        }
        .module-preview h4 {
            font-size: 1rem;
            margin: 1rem 0 0.5rem;
            font-weight: 600;
        }
        .module-preview p {
            margin: 0.5rem 0;
        }
        .module-preview ul,
        .module-preview ol {
            margin: 0.5rem 0 0.5rem 1.25rem;
            padding: 0;
        }
        .module-preview table {
            width: 100%;
            border-collapse: collapse;
            margin: 0.75rem 0;
        }
        .module-preview th,
        .module-preview td {
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
            vertical-align: top;
        }
        .module-preview thead th {
            background: #f9fafb;
            font-weight: 600;
        }
        .module-preview strong {
            font-weight: 600;
        }
        .module-cover-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .module-content-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .module-content {
            width: 100%;
            max-width: 210mm;
            padding: 24mm 20mm 26mm;
            box-sizing: border-box;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #f3f4f6;
        }
        .module-signature {
            margin-top: 32px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            break-inside: avoid;
        }
        .module-signature-date {
            text-align: center;
            font-size: 0.85rem;
            color: #4b5563;
            margin-bottom: 14px;
        }
        .module-signature-grid {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }
        .module-signature-card {
            flex: 1 1 280px;
            color: #111827;
        }
        .module-signature-specimen {
            border: 2px solid #111827;
            border-radius: 16px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            line-height: 1.1;
        }
        .module-signature-logo {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            flex-shrink: 0;
        }
        .module-signature-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 6px;
        }
        .module-signature-logo-placeholder {
            font-weight: 700;
            color: #4f46e5;
        }
        .module-signature-info {
            flex: 1;
            line-height: 1.1;
        }
        .module-signature-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #4b5563;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .module-signature-role {
            font-size: 0.75rem;
            font-weight: 700;
            color: #111827;
        }
        .module-signature-note {
            font-size: 0.7rem;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .module-signature-name {
            font-weight: 700;
            font-size: 0.9rem;
        }
        .module-signature-nip {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 4px;
        }
        .module-validation-footer {
            margin-top: 24px;
            padding-top: 10px;
            border-top: 1px solid #d2cdcd;
            display: flex;
            gap: 14px;
            align-items: flex-start;
            font-size: 0.8rem;
            color: #374151;
            break-inside: avoid;
        }
        .archive-qr-wrapper {
            width: 70px;
            height: 70px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
            overflow: hidden;
            flex-shrink: 0;
        }
        .archive-qr-wrapper svg {
            width: 100%;
            height: 100%;
        }
        .module-validation-title {
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }
        .module-validation-text {
            font-size: 0.8rem;
            color: #4b5563;
            line-height: 0.9;
        }
        .module-validation-link {
            margin-top: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            word-break: break-word;
            line-height: 0.9;
        }
        .module-validation-link a {
            color: #1d4ed8;
            text-decoration: none;
        }
        .module-validation-link a:hover {
            text-decoration: underline;
        }
        .module-validation-note {
            margin-top: 6px;
            font-size: 0.75rem;
            color: #6b7280;
            line-height: 0.9;
        }
        .module-cover {
            position: relative;
            width: 100%;
            max-width: 210mm;
            min-height: 297mm;
            border-radius: 20px;
            padding: 40px 48px;
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 45%, #eef2ff 100%);
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            page-break-after: always;
            break-after: page;
        }
        .cover-orb {
            position: absolute;
            border-radius: 9999px;
            opacity: 0.25;
        }
        .cover-orb--one {
            width: 220px;
            height: 220px;
            background: #c7d2fe;
            top: -80px;
            right: -60px;
        }
        .cover-orb--two {
            width: 180px;
            height: 180px;
            background: #fde68a;
            bottom: -70px;
            left: -50px;
        }
        .cover-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: relative;
            z-index: 1;
        }
        .cover-logo {
            width: 84px;
            height: 84px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        }
        .cover-logo--spacer {
            background: transparent;
            border: none;
            box-shadow: none;
        }
        .cover-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;
        }
        .cover-logo-placeholder {
            font-size: 1.5rem;
            font-weight: 700;
            color: #6366f1;
        }
        .cover-school {
            text-align: center;
        }
        .cover-school-name {
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #111827;
        }
        .cover-school-tag {
            margin-top: 6px;
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.3em;
            color: #4f46e5;
        }
        .cover-body {
            position: relative;
            z-index: 1;
            margin-top: 24px;
        }
        .cover-kicker {
            font-size: 0.75rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 600;
        }
        .cover-title {
            margin-top: 14px;
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
            line-height: 1.25;
        }
        .cover-subject {
            margin-top: 8px;
            font-size: 1rem;
            font-weight: 600;
            color: #4b5563;
        }
        .cover-divider {
            margin-top: 18px;
            height: 3px;
            width: 80px;
            background: linear-gradient(90deg, #6366f1, #a5b4fc);
            border-radius: 9999px;
        }
        .cover-meta {
            margin-top: 26px;
            border-top: 1px dashed #e5e7eb;
            padding-top: 18px;
        }
        .cover-meta-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 8px 0;
            font-size: 0.85rem;
            border-bottom: 1px dashed #f3f4f6;
        }
        .cover-meta-row:last-child {
            border-bottom: none;
        }
        .cover-meta-label {
            color: #6b7280;
            font-weight: 600;
        }
        .cover-meta-value {
            color: #111827;
            font-weight: 600;
            text-align: right;
        }
        .cover-footer {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.75rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 600;
        }
        .cover-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: #9ca3af;
        }
    </style>
</head>
<body>
<div class="page">
    <div class="page-inner">
        <div class="layout">
            <aside>
                <div class="card">
                    <div class="card-title">Validasi Modul</div>
                    <div class="small">
                        <span class="badge">Modul ajar disetujui</span>
                    </div>
                    <div class="divider" style="margin:12px 0;"></div>
                    <div class="meta-grid">
                        <div>
                            <div class="label">Judul Modul</div>
                            <div class="value">{{ $material->title }}</div>
                        </div>
                        <div>
                            <div class="label">Mata Pelajaran</div>
                            <div class="value-muted">{{ $plan?->subject?->name ?? $plan?->classSubject?->subject?->name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="label">Guru</div>
                            <div class="value-muted">
                                {{ $teacherName }}
                                @if($teacherIdValue)
                                    <div class="small">{{ $teacherIdLabel }}. {{ $teacherIdValue }}</div>
                                @endif
                            </div>
                        </div>
                    <div>
                        <div class="label">Disetujui</div>
                        <div class="value-muted">
                            {{ $approvedAt?->locale('id')->translatedFormat('d F Y') }}
                            @if($principalName)
                                <div class="small">{{ $principalName }}</div>
                            @endif
                            @if($principalIdValue)
                                <div class="small">{{ $principalIdLabel }}. {{ $principalIdValue }}</div>
                            @endif
                        </div>
                    </div>
                    </div>
                    <div class="divider" style="margin:12px 0;"></div>
                    <div class="validation-row">
                        <div class="validation-qr">{!! $qrCode !!}</div>
                        <div>
                            <div class="small">Pindai QR code atau buka tautan berikut:</div>
                            <a class="validation-link" href="{{ $validationUrl }}">{{ $validationUrl }}</a>
                            <div class="small" style="margin-top:6px;">
                                Halaman ini menampilkan metadata modul untuk verifikasi publik.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">Catatan Kepala Sekolah</div>
                    @if($plan?->headmasterNotes?->isNotEmpty())
                        <ul class="note-list">
                            @foreach($plan->headmasterNotes as $note)
                                <li class="note-item">
                                    <div class="review-meta">
                                        <div class="note-name">{{ $note->creator?->name ?? 'Kepala Sekolah' }}</div>
                                        <div class="note-time">{{ optional($note->created_at)->format('d M Y H:i') }}</div>
                                    </div>
                                    <div class="note-text">{{ $note->note }}</div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="small">Belum ada catatan kepala sekolah.</div>
                    @endif
                </div>

                <div class="card">
                    <div class="card-title">Catatan Kurikulum</div>
                    @if($material->curriculumNotes?->isNotEmpty())
                        <ul class="note-list">
                            @foreach($material->curriculumNotes as $note)
                                <li class="note-item">
                                    <div class="review-meta">
                                        <div class="note-name">{{ $note->creator?->name ?? 'Kurikulum' }}</div>
                                        <div class="note-time">{{ optional($note->created_at)->format('d M Y H:i') }}</div>
                                    </div>
                                    <div class="note-text">{{ $note->note }}</div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="small">Belum ada catatan kurikulum.</div>
                    @endif
                </div>

                <div class="card">
                    <div class="card-title">Review & Penilaian Guru</div>
                    @if($material->reviews?->isNotEmpty())
                        <ul class="note-list">
                            @foreach($material->reviews as $review)
                                @php
                                    $reviewer = $review->reviewer;
                                    $reviewerName = trim(
                                        ($reviewer?->title_prefix ? $reviewer->title_prefix . ' ' : '')
                                        . ($reviewer?->full_name ?? $reviewer?->user?->name ?? 'Guru')
                                        . ($reviewer?->title_suffix ? ', ' . $reviewer->title_suffix : '')
                                    );
                                @endphp
                                <li class="note-item">
                                    <div class="review-meta">
                                        <div class="note-name">{{ $reviewerName }}</div>
                                        <div class="note-time">{{ optional($review->created_at)->format('d M Y H:i') }}</div>
                                    </div>
                                    <div class="review-stars" aria-hidden="true">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg viewBox="0 0 20 20" fill="currentColor" style="color: {{ $review->rating >= $i ? '#f59e0b' : '#e5e7eb' }};">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.449a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.449a1 1 0 00-1.175 0l-3.37 2.449c-.783.57-1.838-.197-1.539-1.118l1.288-3.955a1 1 0 00-.364-1.118L2.08 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    @if(!empty($review->comment))
                                        <div class="note-text">{{ $review->comment }}</div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="small">Belum ada review dari guru lain.</div>
                    @endif
                </div>
            </aside>

            <main>
                @include('guru.lesson-plans.partials.material-cover', ['material' => $material])
                <div class="module-content-wrapper">
                    <div class="module-content module-preview">
                        {!! $material->content_html !!}
                        @include('guru.lesson-plans.partials.material-signature', ['material' => $material])
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
</body>
</html>
