<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Validasi Denah Ruang {{ $room }}</title>
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #475569;
            --bg: #f1f5f9;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --accent: #3b82f6;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--primary);
            margin: 0;
            padding: 15px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        
        /* Header Card */
        .header-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            text-align: center;
            border-bottom: 4px solid var(--accent);
        }
        .school-name { font-size: 1.15rem; font-weight: bold; margin-bottom: 5px; }
        .exam-title { font-size: 1rem; color: var(--secondary); margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .meta-badges { display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; }
        .badge {
            background: #e0f2fe; color: #0369a1; padding: 5px 10px;
            border-radius: 20px; font-size: 0.85rem; font-weight: 600; border: 1px solid #bae6fd;
        }

        /* Legend Kelas */
        .class-legend { display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-top: 15px; font-size: 0.8rem; }
        .legend-item {
            display: flex; align-items: center; gap: 6px; background: #fff; padding: 4px 10px;
            border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

        /* Denah Grid */
        .seating-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(135px, 1fr));
            gap: 10px;
            margin-top: 20px;
        }

        /* Kartu Siswa */
        .seat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-top-width: 5px; 
            border-radius: 10px;
            padding: 12px 8px;
            display: flex; flex-direction: column; align-items: center; text-align: center;
            position: relative; overflow: hidden; height: 100%;
            cursor: pointer; /* Menandakan bisa diklik */
            transition: transform 0.2s, box-shadow 0.2s;
            /* Disable text selection biar pas tap di HP gak ke-blok biru */
            user-select: none; -webkit-user-select: none;
        }
        .seat-card:active { transform: scale(0.98); } /* Efek pencet */
        
        .seat-number {
            position: absolute; top: 0; left: 0;
            background: var(--secondary); color: white; font-size: 0.75rem; font-weight: bold;
            padding: 3px 10px; border-bottom-right-radius: 10px; box-shadow: 1px 1px 3px rgba(0,0,0,0.1);
        }

        .student-icon {
            width: 45px; height: 45px; background: #f8fafc; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 8px; margin-top: 15px; border: 2px solid #e2e8f0; color: #94a3b8;
        }
        .student-icon svg { width: 24px; height: 24px; }

        .student-name {
            font-size: 0.9rem; font-weight: 700; line-height: 1.2; margin-bottom: 4px; color: var(--primary);
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.4em;
        }
        .student-class {
            font-size: 0.75rem; color: var(--secondary); background: #f1f5f9; padding: 2px 8px;
            border-radius: 4px; border: 1px solid transparent; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;
        }
        .student-nis { font-size: 0.7rem; color: #94a3b8; margin-top: 4px; }

        .footer { text-align: center; margin-top: 30px; font-size: 0.75rem; color: var(--secondary); padding-bottom: 20px; }
        .empty-room { grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--secondary); background: white; border-radius: 12px; }

        /* MODAL STYLES (POPUP) */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
            z-index: 999; display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none; transition: opacity 0.3s ease;
            padding: 20px;
        }
        .modal-overlay.active { opacity: 1; pointer-events: auto; }

        .modal-content {
            background: white; width: 100%; max-width: 400px;
            border-radius: 16px; overflow: hidden;
            transform: scale(0.9); transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .modal-overlay.active .modal-content { transform: scale(1); }

        .modal-header {
            padding: 20px; text-align: center; color: white; position: relative;
        }
        .modal-close {
            position: absolute; top: 10px; right: 10px;
            background: rgba(0,0,0,0.2); color: white; border: none;
            width: 30px; height: 30px; border-radius: 50%; font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }
        .modal-icon-wrapper {
            width: 80px; height: 80px; background: white; border-radius: 50%;
            margin: 0 auto 10px; display: flex; align-items: center; justify-content: center;
            border: 4px solid rgba(255,255,255,0.3); color: #94a3b8;
        }
        .modal-icon-wrapper svg { width: 40px; height: 40px; }
        .modal-student-name { font-size: 1.2rem; font-weight: 800; line-height: 1.2; margin-bottom: 5px; }
        .modal-seat-badge {
            display: inline-block; background: rgba(0,0,0,0.2); padding: 4px 12px;
            border-radius: 15px; font-size: 0.85rem; font-weight: 600;
        }

        .modal-body { padding: 20px; }
        .detail-row {
            display: flex; justify-content: space-between; border-bottom: 1px solid #f1f5f9;
            padding: 10px 0; font-size: 0.9rem;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: var(--secondary); font-weight: 500; }
        .detail-value { font-weight: 700; color: var(--primary); text-align: right; }

        @media (max-width: 480px) {
            body { padding: 10px; }
            .header-card { padding: 15px; margin-bottom: 15px; }
            .seating-grid { gap: 8px; }
        }
    </style>
</head>
<body>

@php
    $colors = ['#ef4444', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16'];
    $examYearId = $exam->academic_year_id;

    $classStats = $assignments->groupBy(function($item) use ($examYearId) {
        $enrollment = $item->student->enrollments->firstWhere('academic_year_id', $examYearId);
        return $enrollment->studentClass->name ?? 'Tanpa Kelas';
    })->map(function($group) { return $group->count(); });

    $classColorMap = [];
    $i = 0;
    foreach($classStats as $className => $count) {
        $classColorMap[$className] = $colors[$i % count($colors)];
        $i++;
    }
@endphp

<div class="container">
    <div class="header-card">
        <div class="school-name">{{ $school->name ?? 'Sekolah' }}</div>
        <div class="exam-title">{{ $exam->name }} ({{ $exam->academicYear->name }})</div>
        <div class="meta-badges">
            <div class="badge">Validasi Ruang {{ $room }}</div>
            <div class="badge">Sesi {{ $session }}</div>
            <div class="badge">{{ count($assignments) }} Peserta</div>
        </div>
        @if($classStats->isNotEmpty())
            <div class="class-legend">
                @foreach($classStats as $className => $total)
                    @php $clr = $classColorMap[$className] ?? '#ccc'; @endphp
                    <div class="legend-item">
                        <span class="legend-dot" style="background-color: {{ $clr }};"></span>
                        <span>{{ $className }} <strong>({{ $total }})</strong></span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="seating-grid">
        @forelse($assignments as $item)
            @php
                $student = $item->student;
                $enrollment = $student->enrollments->firstWhere('academic_year_id', $examYearId);
                $kelasName = $enrollment->studentClass->name ?? 'Tanpa Kelas';
                $myColor = $classColorMap[$kelasName] ?? '#94a3b8';
                
                // Format Data untuk Modal
                $ttl = ($student->birth_place ?? '-') . ', ' . ($student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->translatedFormat('d F Y') : '-');
            @endphp

            {{-- Kartu dengan Data Attribute untuk Javascript --}}
            <div class="seat-card" 
                 style="border-top-color: {{ $myColor }};"
                 onclick="openModal(this)"
                 data-name="{{ $student->full_name }}"
                 data-class="{{ $kelasName }}"
                 data-seat="{{ $item->seat_number }}"
                 data-nis="{{ $student->nis ?? '-' }}"
                 data-nisn="{{ $student->nisn ?? '-' }}"
                 data-ttl="{{ $ttl }}"
                 data-color="{{ $myColor }}">
                 
                <div class="seat-number" style="background-color: {{ $myColor }};">
                    {{ $item->seat_number }}
                </div>
                
                <div class="student-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>

                <div class="student-name">{{ $student->full_name }}</div>
                
                <div class="student-class" style="color: {{ $myColor }}; border-color: {{ $myColor }}40; background-color: {{ $myColor }}10;">
                    {{ $kelasName }}
                </div>
                
                <div class="student-nis">{{ $student->nis ?? '-' }}</div>
            </div>
        @empty
            <div class="empty-room">
                <p>Belum ada data peserta di ruangan ini.</p>
            </div>
        @endforelse
    </div>

    <div class="footer">
        Dicetak oleh sistem pada {{ now()->translatedFormat('d F Y H:i') }}<br>
        Tap pada kartu siswa untuk melihat detail lengkap.
    </div>
</div>

{{-- MODAL STRUCTURE --}}
<div class="modal-overlay" id="studentModal" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header" id="modalHeader">
            <button class="modal-close" onclick="closeModal(event)">&times;</button>
            <div class="modal-icon-wrapper" id="modalIcon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <div class="modal-student-name" id="modalName">Nama Siswa</div>
            <div class="modal-seat-badge">Kursi No. <span id="modalSeat">0</span></div>
        </div>
        <div class="modal-body">
            <div class="detail-row">
                <span class="detail-label">Kelas</span>
                <span class="detail-value" id="modalClass">-</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">NIS</span>
                <span class="detail-value" id="modalNis">-</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">NISN</span>
                <span class="detail-value" id="modalNisn">-</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tempat, Tgl Lahir</span>
                <span class="detail-value" id="modalTtl" style="max-width: 60%;">Garut, 01 Jan 2000</span>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal(card) {
        // Ambil data dari attribute
        const name = card.getAttribute('data-name');
        const className = card.getAttribute('data-class');
        const seat = card.getAttribute('data-seat');
        const nis = card.getAttribute('data-nis');
        const nisn = card.getAttribute('data-nisn');
        const ttl = card.getAttribute('data-ttl');
        const color = card.getAttribute('data-color');

        // Isi ke elemen Modal
        document.getElementById('modalName').innerText = name;
        document.getElementById('modalClass').innerText = className;
        document.getElementById('modalSeat').innerText = seat;
        document.getElementById('modalNis').innerText = nis;
        document.getElementById('modalNisn').innerText = nisn;
        document.getElementById('modalTtl').innerText = ttl;

        // Ubah warna header modal & icon
        const header = document.getElementById('modalHeader');
        header.style.backgroundColor = color;
        
        const icon = document.getElementById('modalIcon');
        icon.style.color = color;

        // Tampilkan Modal
        document.getElementById('studentModal').classList.add('active');
    }

    function closeModal(e) {
        // Jika parameter event ada, prevent default
        if(e) e.preventDefault();
        document.getElementById('studentModal').classList.remove('active');
    }

    // Tutup dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape') closeModal();
    });
</script>

</body>
</html>