@extends('layouts.app')

@section('header')
    @php
        // Ambil query string dari URL sebelumnya atau request saat ini
        $backQueryString = request()->server('HTTP_REFERER') ? parse_url(request()->server('HTTP_REFERER'), PHP_URL_QUERY) : request()->getQueryString();
        $backParams = [];
        if ($backQueryString) parse_str($backQueryString, $backParams);
    @endphp
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-semibold">Detail PIP: {{ $n->student_name }}</h1>&nbsp;
        <a href="{{ route('walikelas.pip.index', $backParams) }}" class="inline-flex items-center gap-2 rounded bg-gray-700 px-2 py-2 text-white hover:bg-gray-800">
            ← Kembali ke Daftar
        </a>
    </div>
@endsection

@section('content')
    @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

    <div class="p-4 text-sm text-blue-800 rounded-lg bg-blue-50 mb-4" role="alert">
        <span class="font-medium">Mode Lihat Saja!</span> Anda hanya dapat melihat data PIP. Perubahan data hanya bisa dilakukan oleh Staf TU atau Admin.
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Kartu Data Nominasi --}}
        <div class="bg-white rounded shadow p-4">
            <h2 class="font-semibold mb-3">Data Nominasi</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Nama di Nominasi</dt><dd class="text-right">{{ $n->student_name }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Siswa Tercocokkan</dt><dd class="text-right">{{ $n->student?->full_name ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">NISN</dt><dd class="text-right">{{ $n->nisn ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">PIP ID</dt><dd class="text-right">{{ $n->pip_id ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Rekening</dt><dd class="text-right">{{ $n->bank_account_number ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Nominal</dt><dd class="text-right">Rp {{ number_format((int)$n->amount,0,',','.') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Batas Aktivasi</dt><dd class="text-right">{{ optional($n->activation_deadline)->format('d M Y') ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Tahap Nominasi</dt><dd class="text-right">{{ $n->nomination_stage ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Tahun Anggaran</dt><dd class="text-right">{{ $n->fiscal_year ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500">Status</dt><dd class="text-right font-medium">{{ $n->statusLabel() }}</dd></div>
            </dl>
            {{-- Tombol rematch dihapus --}}
        </div>

        {{-- Bukti Buku Tabungan --}}
        <div class="bg-white rounded shadow p-4">
            <h2 class="font-semibold mb-3">Bukti Aktivasi / Buku Tabungan</h2>
            @if($n->passbook_image_path)
                <img src="{{ Storage::disk('public')->url($n->passbook_image_path) }}" class="max-h-64 rounded border" alt="Buku Tabungan">
                <div class="mt-2">
                    <a class="text-blue-600 underline" href="{{ Storage::disk('public')->url($n->passbook_image_path) }}" target="_blank">Lihat ukuran penuh</a>
                </div>
            @else
                <div class="text-gray-500 text-sm">Belum ada unggahan dari siswa.</div>
            @endif
        </div>
    </div>

    {{-- Persyaratan Aktivasi --}}
    <div class="mt-6 bg-white rounded shadow p-4">
        <h2 class="font-semibold mb-3">Persyaratan Aktivasi</h2>
        @if($n->requirements->isEmpty())
            <div class="text-sm text-gray-500">Tidak ada daftar persyaratan yang berlaku.</div>
        @else
            <div class="divide-y">
                @foreach($n->requirements->sortBy('sort_order') as $req)
                    <div class="flex items-start gap-3 py-3">
                        <input type="checkbox" {{ $req->checked_admin_at ? 'checked':'' }} class="h-4 w-4 mt-0.5" disabled>
                        <div class="grow">
                            <div class="font-medium">{{ $req->title }}</div>
                            <div class="text-xs text-gray-500">
                                Wajib: {{ $req->is_required ? 'Ya':'Tidak' }} ·
                                Siswa: {{ $req->checked_student_at ? 'Sudah':'Belum' }}
                                @if($req->checked_student_at) ({{ optional($req->checked_student_at)->format('d M Y H:i') }}) @endif ·
                                Admin: {{ $req->checked_admin_at ? 'Sudah':'Belum' }}
                                @if($req->checked_admin_at) ({{ optional($req->checked_admin_at)->format('d M Y H:i') }}) @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Info Proses Admin --}}
    <div class="mt-6 bg-white rounded shadow p-4">
        <h2 class="font-semibold mb-3">Informasi Proses</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div><label class="block text-gray-500 mb-1">Tgl Form/Berkas Terkumpul</label><input type="date" value="{{ optional($n->formulir_simplel_submitted_at)->toDateString() }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div><label class="block text-gray-500 mb-1">Tgl Kirim Berkas ke Bank</label><input type="date" value="{{ optional($n->school_sent_docs_to_bank_at)->toDateString() }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div><label class="block text-gray-500 mb-1">Tgl Jadwal Aktivasi</label><input type="date" value="{{ optional($n->activation_schedule_date)->toDateString() }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div><label class="block text-gray-500 mb-1">Nama Bank Penyalur</label><input type="text" value="{{ $n->bank_distributor_name }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div class="md:col-span-2"><label class="block text-gray-500 mb-1">Persyaratan Tambahan</label><textarea rows="2" class="border p-2 rounded w-full bg-gray-50" disabled>{{ $n->activation_extra_requirements }}</textarea></div>
            <div><label class="block text-gray-500 mb-1">Tgl Aktivasi di Bank (Aktual)</label><input type="date" value="{{ optional($n->bank_activation_at)->toDateString() }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div><label class="block text-gray-500 mb-1">Tgl SK Pemberian</label><input type="date" value="{{ optional($n->sk_pemberian_date)->toDateString() }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div><label class="block text-gray-500 mb-1">Tahap SK Pemberian</label><input type="text" value="{{ $n->sk_number }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div><label class="block text-gray-500 mb-1">Tgl Mulai Bisa Dicairkan</label><input type="date" value="{{ optional($n->disbursement_start_date)->toDateString() }}" class="border p-2 rounded w-full bg-gray-50" disabled></div>
            <div class="md:col-span-2"><label class="block text-gray-500 mb-1">Catatan Admin</label><textarea rows="3" class="border p-2 rounded w-full bg-gray-50" disabled>{{ $n->notes }}</textarea></div>
        </div>
    </div>

    {{-- RIWAYAT PENCAIRAN --}}
    <div class="mt-6 bg-white rounded shadow p-4">
        <h2 class="font-semibold mb-3">Riwayat Pencairan Dana (Dilaporkan Siswa)</h2>
        @if($n->disbursements->isEmpty())
            <div class="text-sm text-gray-500 border rounded p-4 text-center bg-gray-50">Belum ada riwayat pencairan yang dilaporkan oleh siswa.</div>
        @else
            <div class="border rounded overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-2 text-left font-semibold">No</th>
                            <th class="p-2 text-left font-semibold">Tanggal Penarikan</th>
                            <th class="p-2 text-right font-semibold">Nominal</th>
                            <th class="p-2 text-center font-semibold">Bukti</th>
                            <th class="p-2 text-left font-semibold">Status Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($n->disbursements as $disbursement)
                            <tr>
                                <td class="p-2">{{ $loop->iteration }}</td>
                                <td class="p-2">{{ \Carbon\Carbon::parse($disbursement->withdrawal_date)->format('d M Y') }}</td>
                                <td class="p-2 text-right">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</td>
                                <td class="p-2 text-center">
                                    @if($disbursement->proof_image_path)
                                        <a href="{{ Storage::disk('public')->url($disbursement->proof_image_path) }}" target="_blank" class="text-blue-600 hover:underline">Lihat Bukti</a>
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>
                                <td class="p-2">
                                    @if($disbursement->rejected_at)
                                        <span class="text-red-600 font-medium">Ditolak</span>
                                        <span class="block text-xs text-gray-500">{{ $disbursement->rejection_reason }}</span>
                                    @else
                                        <span class="text-green-600 font-medium">Diterima</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection