<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 24px; }
        h1, h2, h3 { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Rencana Pembelajaran (RPP)</h2>
    <p><strong>Guru:</strong> {{ $plan->employee?->full_name ?? '-' }}<br>
    <strong>Mapel/Kelas:</strong> {{ $plan->classSubject?->subject?->name }} / {{ $plan->classSubject?->studentClass?->name }}<br>
    <strong>Status:</strong> {{ strtoupper($plan->status) }}<br>
    <strong>Disetujui:</strong> {{ optional($plan->approved_at)->format('d M Y') }}</p>

    <h3>Judul</h3>
    <p>{{ $plan->title }}</p>
    <h3>Ringkasan</h3>
    <p>{{ $plan->summary }}</p>

    <h3>Materi</h3>
    <table>
        <thead><tr><th>Materi</th><th>Pertemuan</th><th>Bobot</th></tr></thead>
        <tbody>
            @foreach($plan->materials as $material)
                <tr>
                    <td><strong>{{ $material->title }}</strong><br><small>{{ $material->description }}</small></td>
                    <td>{{ $material->planned_sessions }} + ekstra {{ $material->extra_sessions }}</td>
                    <td>Tulis {{ $material->weight_written }}% · Lisan {{ $material->weight_oral }}% · Praktik {{ $material->weight_practice }}% · Tugas {{ $material->weight_assignment }}% · Akhir {{ $material->weight_final }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Pertemuan (terintegrasi jadwal)</h3>
    <table>
        <thead><tr><th>#</th><th>Tanggal</th><th>Waktu</th><th>Materi</th></tr></thead>
        <tbody>
            @foreach($plan->meetings as $meet)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $meet->meeting_date?->format('d M Y') }}</td>
                    <td>{{ $meet->start_time }} - {{ $meet->end_time }}</td>
                    <td>{{ $meet->material?->title ?? '-' }} @if($meet->is_extra)<em>(Ekstra)</em>@endif</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
