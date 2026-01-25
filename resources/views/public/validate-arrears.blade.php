<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Dokumen Resmi - {{ $letter->school->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        
        /* === STYLE UTAMA KERTAS === */
        .paper-preview {
            font-family: 'Times New Roman', Times, serif;
            background: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            /* Padding disesuaikan agar muat banyak */
            padding: 1.2cm 1.6cm; 
            min-height: 29.7cm; /* A4 */
            width: 100%;
            color: #000;
            position: relative;
        }

        /* === PENGATURAN TYPOGRAPHY SURAT (AGAR TIDAK LOMPAT) === */
        .letter-content {
            font-size: 12pt;
            line-height: 1; /* Jarak baris 1.3 (Cukup padat tapi terbaca) */
            text-align: justify;
        }
        
        /* Mengatur jarak antar paragraf di dalam body_html */
        .letter-content p {
            margin-bottom: 0.8em; /* Jarak antar paragraf tidak terlalu jauh */
        }

        /* === TABEL TAGIHAN (COMPACT) === */
        .bill-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 10px 0; /* Margin atas bawah tabel dikurangi */
            font-size: 11pt; 
        }
        .bill-table th, .bill-table td { 
            border: 1px solid #000; 
            padding: 4px 6px; /* Padding sel diperkecil */
            vertical-align: top; 
        }
        .bill-table th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        .bill-table .text-right { text-align: right; }
        .bill-table .text-center { text-align: center; }
        .bill-table .font-bold { font-weight: bold; }
        
        /* === KOP SURAT === */
        .kop-container { width: 100%; margin-bottom: 5px; font-family: 'Times New Roman', Times, serif; }
        .kop-table { width: 100%; border-collapse: collapse; border: none; }
        .kop-table td { vertical-align: middle; text-align: center; padding: 0 5px; border: none; }
        
        /* Logo tetap diatur ukurannya agar rapi */
        .logo-wrapper img { width: 85px; height: auto; display: block; margin: 0 auto; }
        
        /* TEKS KOP DINAMIS */
        .kop-text { 
            text-align: center; 
            line-height: 1.05; 
            color: #000; 
            /* Hapus text-transform: uppercase; agar mengikuti inputan admin */
        }

        /* Reset margin jika editor admin menggunakan tag <p> */
        .kop-text p, .kop-text div {
            margin: 0;
            padding: 0;
        }

        /* Kita HAPUS semua aturan nth-child di sini */
        /* Biarkan style inline dari database yang bekerja */

        .kop-separator { margin-top: 5px; margin-bottom: 15px; border-bottom: 4px double #000; }
        
        .recipient-box {
            margin-top: 15px;    /* Jarak dari garis kop ke Yth */
            margin-bottom: 15px; /* Jarak dari Tempat ke Dengan hormat */
            line-height: 0.7;    /* Jarak antar baris agar enak dibaca */
            font-size: 11pt;
        }

        .recipient-box .label {
            font-weight: bold;   /* Untuk 'Bapak/Ibu...' */
        }

        .recipient-box .student-name {
            font-weight: bold;
            font-size: 12pt;     /* Nama siswa sedikit lebih besar agar jelas */
            text-transform: uppercase; /* Opsional: Nama jadi KAPITAL semua */
        }
        /* === TANDA TANGAN (MENCEGAH PECAH HALAMAN) === */
        .signature-area {
            margin-top: 20px;
            page-break-inside: avoid; /* Usahakan tidak terpotong */
            line-height: 1.1;
        }

        @media (max-width: 1024px) { .paper-preview { padding: 1.5rem; min-height: auto; } }

        /* === LOGIKA CETAK / PRINT === */
        @media print {
            .no-print, header, .sidebar-info, .print-button-area { display: none !important; }
            body, main, .grid, .col-span-2 {
                display: block !important; background-color: white !important;
                height: auto !important; width: 100% !important; margin: 0 !important; padding: 0 !important;
            }
            .paper-preview {
                box-shadow: none !important; margin: 0 !important; width: 100% !important;
                max-width: 100% !important; padding: 0 !important;
                position: relative !important; left: 0 !important; top: 0 !important; border: none !important;
            }
            @page { size: A4; margin: 1.3cm 1.7cm; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col text-gray-900">

    {{-- HEADER UTAMA --}}
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="https://img.icons8.com/fluency/48/checked-checkbox.png" alt="Verified" class="w-8 h-8">
                <div>
                    <h1 class="text-lg font-bold text-gray-900 leading-tight">Verifikasi Dokumen Resmi</h1>
                    <p class="text-xs text-gray-500">Sistem Validasi Digital {{ $letter->school->name }}</p>
                </div>
            </div>
            <div class="hidden md:block">
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                    ✓ DOKUMEN VALID & ASLI
                </span>
            </div>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- SIDEBAR INFORMASI (Kiri) --}}
            <div class="lg:col-span-1 space-y-6 sidebar-info no-print">
                
                {{-- 1. Kartu Status Umum --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-green-50 px-6 py-4 border-b border-green-100">
                        <h3 class="text-green-800 font-bold text-sm uppercase tracking-wide">Status Dokumen</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="text-center py-2">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-3">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">Dokumen Sah</h2>
                            <p class="text-sm text-gray-500 mt-1">Telah ditandatangani secara elektronik (TTE Lokal).</p>
                        </div>
                        <hr class="border-gray-100">
                        <dl class="text-sm space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Nomor Dokumen</dt>
                                <dd class="font-medium text-gray-900 text-right">{{ $letter->number }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Tanggal Terbit</dt>
                                <dd class="font-medium text-gray-900 text-right">{{ $letter->approved_at ? $letter->approved_at->translatedFormat('d F Y, H:i') : '-' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">ID Validasi</dt>
                                <dd class="font-mono text-xs text-gray-600 bg-gray-100 px-2 py-1 rounded text-right">{{ Str::limit($letter->validation_token, 8, '') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- 2. Kartu Integritas Data --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    @if(isset($isIntegrityValid) && $isIntegrityValid)
                        <div class="bg-green-50 px-6 py-4 border-b border-green-100">
                            <h3 class="text-green-800 font-bold text-sm uppercase tracking-wide">Status: VALID & UTUH</h3>
                        </div>
                        <div class="p-6">
                             <div class="text-green-600 text-sm font-semibold flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                 Integritas Data Terverifikasi
                             </div>
                             <p class="text-xs text-gray-500 mt-1 ml-7">
                                 Dokumen ini tidak mengalami perubahan sejak ditandatangani.
                             </p>
                        </div>
                    @else
                        <div class="bg-red-50 px-6 py-4 border-b border-red-100">
                            <h3 class="text-red-800 font-bold text-sm uppercase tracking-wide">Status: PERINGATAN</h3>
                        </div>
                        <div class="p-6">
                             <div class="text-red-600 text-sm font-bold flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                 Data Tidak Konsisten
                             </div>
                             <p class="text-xs text-red-600 mt-1 ml-7">
                                 Terdeteksi perubahan data setelah penandatanganan. Dokumen mungkin tidak asli.
                             </p>
                        </div>
                    @endif

                    <div class="px-6 pb-4">
                        <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Digital Fingerprint (SHA-256)</p>
                        <code class="text-[10px] text-gray-500 break-all font-mono bg-gray-100 p-2 rounded block">
                            {{ $letter->tte_hash ?? 'N/A' }}
                        </code>
                    </div>
                </div>

                {{-- 3. Kartu Penanda Tangan --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-gray-800 font-bold text-sm uppercase tracking-wide">Penanda Tangan</h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                @if($letter->school->principal_photo) 
                                    <img class="h-12 w-12 rounded-full object-cover border border-gray-200" src="{{ asset('storage/'.$letter->school->principal_photo) }}" alt="Foto Kepsek">
                                @else
                                    <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-lg">{{ substr($letter->school->principal_name ?? 'K', 0, 1) }}</div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ $letter->signer_name ?? $letter->school->principal_name }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $letter->signer_title ?? 'Kepala Sekolah' }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $letter->school->name }}</p>
                                @php $nip = $letter->signer_nip ?? ($letter->school->principal_nip ?? null); @endphp
                                @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                                    <p class="text-xs text-gray-500 mt-1">NIP. {{ $nip }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="mt-4 bg-blue-50 rounded-lg p-3 text-xs text-blue-800 border border-blue-100">
                            <p class="font-semibold mb-1">Keaslian Dijamin:</p>
                            <p>Dokumen ini diterbitkan langsung dari sistem database sekolah yang aman.</p>
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-col gap-3 print-button-area">
                    <button onclick="window.print()" class="w-full flex items-center justify-center px-4 py-3 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Dokumen (Print)
                    </button>
                    <a href="{{ route('login') }}" class="w-full block text-center px-4 py-3 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">Login ke Sistem Sekolah</a>
                    <p class="text-center text-xs text-gray-400">&copy; {{ date('Y') }} {{ $letter->school->name }}</p>
                </div>
            </div>

            {{-- KONTEN SURAT (Kanan) --}}
            <div class="lg:col-span-2">
                <div class="bg-gray-200 p-1 rounded-lg shadow-inner no-print-bg"> 
                    <div class="paper-preview">
                            @php
                                // URL halaman validasi saat ini
                                $validationUrl = request()->fullUrl();
                            @endphp
                        {{-- 1. KOP SURAT --}}
                        @if($letter->school && $letter->use_letterhead)
                        <div class="kop-container">
                            <table class="kop-table">
                                <tr>
                                    <td width="15%">
                                        @if($letter->school->logo_kiri)
                                            <div class="logo-wrapper"><img src="{{ asset('storage/'.$letter->school->logo_kiri) }}" alt="Logo"></div>
                                        @else &nbsp; @endif
                                    </td>
<td width="70%">
                <div class="kop-text">
                    @foreach($letter->school->identityLines as $line)
                        {{-- 
                           PENTING: 
                           Kita gunakan div pembungkus untuk menjaga struktur, 
                           tapi isinya adalah RAW HTML dari database ({!! !!}).
                           Jadi kalau di admin di-set Bold 14pt, disini akan tampil Bold 14pt.
                        --}}
                        <div>{!! $line->text !!}</div> 
                    @endforeach
                </div>
            </td>
                                    <td width="15%">
                                        @if($letter->school->logo_kanan)
                                            <div class="logo-wrapper"><img src="{{ asset('storage/'.$letter->school->logo_kanan) }}" alt="Logo"></div>
                                        @else &nbsp; @endif
                                    </td>
                                </tr>
                            </table>
                            <div class="kop-separator"></div>
                        </div>
                        @endif

                        {{-- KONTEN SURAT (Compact) --}}
                        <div class="letter-content">
                            
                            {{-- Header Surat (Nomor & Tanggal) --}}
                            <div class="text-right mb-2">
                                Garut, {{ $letter->created_at->translatedFormat('d F Y') }}
                            </div>

                            <table class="mb-4 w-full" style="border-collapse: collapse; font-size: 12pt;">
                                <tr><td width="80" style="vertical-align: top;"><strong>Nomor</strong></td><td style="vertical-align: top;">: {{ $letter->number }}</td></tr>
                                <tr><td style="vertical-align: top;"><strong>Lampiran</strong></td><td style="vertical-align: top;">: 1 (satu) lembar</td></tr>
                                <tr><td style="vertical-align: top;"><strong>Perihal</strong></td><td style="vertical-align: top;">: <strong>{{ $letter->subject }}</strong></td></tr>
                            </table>

                            {{-- 3. PENERIMA --}}
<div class="recipient-box">
    <p>Kepada Yth.</p>
    
    <p class="label">Bapak/Ibu Orang Tua/Wali dari:</p>
    
    {{-- LOGIC MENCARI KELAS (SNAPSHOT) --}}
    @php
        $className = null;
        // 1. Cari siswa berdasarkan Nama yang tertera di surat & Sekolah ID
        // Menggunakan Full Namespace agar aman di view
        $studentObj = \App\Models\Student::where('full_name', $letter->recipient)
            ->whereHas('enrollments', fn($q) => $q->where('school_id', $letter->school_id))
            ->first();

        if ($studentObj) {
            // 2. Cari Enrollment/Kelas yang cocok dengan Tahun Ajaran SURAT ini
            // Jadi kalau surat tahun lalu, kelasnya tetap kelas tahun lalu.
            $enrollment = $studentObj->enrollments
                ->where('academic_year_id', $letter->academic_year_id)
                ->first();
            
            if ($enrollment && $enrollment->studentClass) {
                $className = $enrollment->studentClass->name;
            }
        }
    @endphp

    {{-- TAMPILAN NAMA + KELAS --}}
    <p class="student-name">
        {{ $letter->recipient }}
        
        @if($className)
            {{-- Kelas ditampilkan dengan font normal (tidak bold) agar manis --}}
            <span style="font-weight: normal; font-size: 11pt; margin-left: 4px;">
                ({{ $className }})
            </span>
        @endif
    </p>
    
    {{-- Alamat --}}
    @php
        $meta = $letter->layout_meta ?? [];
        $addressType = $meta['address_type'] ?? 'place';
        $fullAddress = $meta['full_address'] ?? '';
    @endphp

    @if($addressType === 'place')
        <p>di Tempat</p>
    @else
        <p>di</p>
        <p style="max-width: 60%;">{{ $fullAddress }}</p>
    @endif
</div>

                                    
                            {{-- Tabel Tagihan --}}
                            <div class="mb-2">
                                <p>Dengan hormat,</p>
                                {!! $letter->body_html !!}
                                <p>Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>

                            </div>
                        </div>

                        {{-- 5. TANDA TANGAN --}}
{{-- 5. TANDA TANGAN --}}
<div class="mt-8 flex justify-end signature-area">
    <div class="text-center w-64">
        <p class="mb-1">Hormat kami,</p>
        <p class="mb-1">{{ $letter->signer_title ?? 'Kepala Sekolah' }},</p>
        
        {{-- CONTAINER FLEXBOX (Agar Teks PASTI di bawah QR) --}}
        <div class="flex flex-col items-center justify-center mt-2 mb-1">
            
            {{-- 1. Kotak QR Code --}}
            {{-- Kita beri display flex juga biar QR code pas di tengah kotak --}}
            <div style="width: 90px; height: 90px; display: flex; align-items: center; justify-content: center;">
                {!! $qrCode !!}
            </div>
            
            {{-- 2. Teks TTE --}}
            {{-- margin-top (mt-1) memastikan ada jarak, tidak nempel --}}
            <p class="text-[9px] text-gray-500 italic mt-1 leading-tight">
                Ditandatangani secara elektronik
            </p>
        </div>

        {{-- NAMA & NIP --}}
        <p class="font-bold underline text-sm">
            {{ $letter->signer_name ?? ($letter->school->principal_name ?? '(Nama Kepala Sekolah)') }}
        </p>
        
        @php $nip = $letter->signer_nip ?? ($letter->school->principal_nip ?? null); @endphp
        @if(!empty($nip) && $nip !== '-' && $nip !== '0')
            <p class="text-xs">NIP. {{ $nip }}</p>
        @endif
    </div>
</div>
@if(!empty($validationUrl))
    <div class="mt-6 text-[10px] font-bold text-gray-800">
        Informasi Validasi Dokumen
    </div>
    <div class="mt-1 text-[9px] text-gray-600 leading-tight">
        Dokumen ini telah ditandatangani secara elektronik
        (<span class="font-semibold">TTE Lokal</span>).
        Untuk memverifikasi keaslian dan integritas dokumen, lakukan pemindaian
        QR Code pada blok tanda tangan atau kunjungi halaman validasi berikut:
    </div>
    <div class="mt-1 text-[8px] text-gray-400 font-mono break-all">
        {{ $validationUrl }}
    </div>
@endif
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>