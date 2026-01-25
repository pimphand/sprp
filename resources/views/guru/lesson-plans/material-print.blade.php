<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Modul Ajar - {{ $material->title }}</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }
        html, body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            color: #111827;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        body {
            font-family: "Helvetica", Arial, sans-serif;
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
            page-break-inside: auto;
            break-inside: auto;
            border: 1px solid #e5e7eb;
            box-shadow: inset 0 -1px 0 #e5e7eb;
        }
        .module-preview tbody {
            border-bottom: 1px solid #e5e7eb;
        }
        .module-preview th,
        .module-preview td {
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
            vertical-align: top;
            page-break-inside: auto;
            break-inside: auto;
        }
        .module-preview thead th {
            background: #f9fafb;
            font-weight: 600;
        }
        .module-preview tr {
            page-break-inside: auto;
            page-break-after: auto;
            break-inside: auto;
        }
        .module-preview tbody tr:last-child td {
            border-bottom: 1px solid #e5e7eb;
        }
        .module-preview tbody tr:last-child td {
            border-bottom: 1px solid #e5e7eb;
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
            background: #ffffff;
            padding-bottom: 0;
        }
        .module-content {
            width: 100%;
            max-width: 210mm;
            padding: 24mm 20mm 26mm;
            box-sizing: border-box;
            background: #ffffff;
            border-radius: 16px;
            border: none;
            break-inside: auto;
        }
        .module-signature {
            margin-top: 32px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            break-inside: avoid;
            page-break-inside: avoid;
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
        .module-signature-grid--blank {
            justify-content: center;
            text-align: center;
        }
        .module-signature-grid--blank .module-signature-card {
            flex: 0 1 44%;
        }
        .module-signature-grid--blank {
            gap: 36px;
        }
        .module-signature-grid--blank .module-signature-role,
        .module-signature-grid--blank .module-signature-name,
        .module-signature-grid--blank .module-signature-nip {
            text-align: center;
        }
        .module-signature-specimen {
            border: 2px solid #111827;
            border-radius: 16px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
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
        .module-signature-blank {
            border: none;
            border-radius: 0;
            padding: 6px 0;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: transparent;
        }
        .module-signature-box {
            border: none;
            height: 70px;
            margin: 10px 0 6px;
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
            page-break-inside: avoid;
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
            height: 297mm;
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
            box-sizing: border-box;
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
        .cover-center-logo {
            display: none;
            justify-content: center;
            margin-top: 18px;
            position: relative;
            z-index: 1;
        }
        .cover-logo--center {
            width: 140px;
            height: 140px;
            border-radius: 24px;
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
        .module-cover--center-logo .cover-top {
            justify-content: center;
        }
        .module-cover--center-logo .cover-logo--side,
        .module-cover--center-logo .cover-logo--spacer {
            display: none;
        }
        .module-cover--center-logo .cover-school {
            text-align: center;
        }
        .module-cover--center-logo .cover-center-logo {
            display: flex;
        }
        .module-cover--center-logo .cover-body {
            margin-top: 20px;
        }
        .module-cover--minimal {
            background: #ffffff;
            box-shadow: none;
        }
        .module-cover--minimal .cover-orb {
            display: none;
        }
        .module-cover--minimal .cover-top {
            justify-content: flex-start;
        }
        .module-cover--minimal .cover-school {
            text-align: left;
        }
        .module-cover--minimal .cover-logo {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            box-shadow: none;
        }
        .module-cover--minimal .cover-title {
            font-size: 1.8rem;
        }
        .module-cover--minimal .cover-divider {
            width: 56px;
            background: #111827;
        }
        .module-cover--minimal .cover-footer {
            letter-spacing: 0.12em;
        }
        .module-cover--sunrise {
            background:
                radial-gradient(circle at 18% 18%, rgba(251, 191, 36, 0.18), transparent 45%),
                radial-gradient(circle at 82% 10%, rgba(244, 63, 94, 0.16), transparent 40%),
                linear-gradient(135deg, #fff7ed 0%, #fffbeb 45%, #ffe4e6 100%);
            border-color: #fed7aa;
        }
        .module-cover--sunrise .cover-orb--one {
            background: #fdba74;
            opacity: 0.35;
            top: -90px;
            right: -70px;
        }
        .module-cover--sunrise .cover-orb--two {
            background: #fda4af;
            opacity: 0.3;
            bottom: -80px;
            left: -60px;
        }
        .module-cover--sunrise .cover-school-tag {
            color: #c2410c;
        }
        .module-cover--sunrise .cover-divider {
            background: linear-gradient(90deg, #f97316, #fb7185);
        }
        .module-cover--sunrise .cover-footer {
            color: #9a3412;
        }
        .module-cover--ocean {
            background:
                radial-gradient(circle at 85% 15%, rgba(59, 130, 246, 0.18), transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(14, 165, 233, 0.18), transparent 45%),
                linear-gradient(135deg, #ecfeff 0%, #e0f2fe 45%, #dbeafe 100%);
            border-color: #bae6fd;
        }
        .module-cover--ocean .cover-orb--one {
            background: #7dd3fc;
            opacity: 0.28;
            top: -100px;
            right: -80px;
        }
        .module-cover--ocean .cover-orb--two {
            background: #a5b4fc;
            opacity: 0.25;
            bottom: -70px;
            left: -50px;
        }
        .module-cover--ocean .cover-school-tag {
            color: #0369a1;
        }
        .module-cover--ocean .cover-divider {
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
        }
        .module-cover--ocean .cover-footer {
            color: #0f766e;
        }
        @media print {
            html, body {
                background: #ffffff !important;
            }
            .module-cover-wrapper,
            .module-content-wrapper {
                margin: 0;
            }
            .module-cover {
                box-shadow: none;
                border: none;
                border-radius: 0;
                width: 190mm;
                height: 277mm;
                padding: 32px 36px;
            }
            .module-content {
                max-width: 190mm;
                width: 190mm;
                border-radius: 0;
                padding: 20mm 16mm;
                border: none;
            }
            .module-validation-footer {
                margin-bottom: 0;
            }
            .module-preview table {
                page-break-inside: auto;
            }
            .module-preview tr {
                page-break-inside: auto;
                page-break-after: auto;
            }
            .module-preview thead {
                display: table-header-group;
            }
            .module-preview tfoot {
                display: table-footer-group;
            }
            .module-preview h3,
            .module-preview h4 {
                page-break-after: avoid;
            }
        }
    </style>
</head>
<body>
    @include('guru.lesson-plans.partials.material-cover', ['material' => $material])
    <div class="module-content-wrapper">
        <div class="module-content module-preview">
            {!! $material->content_html !!}
            @include('guru.lesson-plans.partials.material-signature', [
                'material' => $material,
                'signatureMode' => 'blank'
            ])
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 300);
        });
    </script>
</body>
</html>
