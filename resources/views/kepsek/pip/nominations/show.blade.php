@extends('layouts.app')

@section('header')
  <div class="flex items-center justify-between">
    <h1 class="text-lg font-semibold">Detail PIP Nominasi</h1>&nbsp;&nbsp;
    <a href="{{ route('kepsek.pip.nominations.index', request()->query()) }}"
       class="inline-flex items-center gap-2 rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-400">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4A1 1 0 018 6.586L5.414 9H17a1 1 0 110 2H5.414L8 13.414a1 1 0 01-.293 1.293z" clip-rule="evenodd" />
      </svg>
      Kembali
    </a>
  </div>
@endsection

@section('content')
  @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    {{-- Info utama --}}
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-3">Data Nominasi</h2>
      <dl class="text-sm space-y-2">
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Nama</dt><dd class="text-right">{{ $n->student_name }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Siswa</dt><dd class="text-right">{{ $n->student?->full_name ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">NISN</dt><dd class="text-right">{{ $n->nisn ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">PIP ID</dt><dd class="text-right">{{ $n->pip_id ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Rekening</dt><dd class="text-right">{{ $n->bank_account_number ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Nominal</dt><dd class="text-right">Rp {{ number_format((int)$n->amount,0,',','.') }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Batas Aktivasi</dt><dd class="text-right">{{ $n->activation_deadline?->format('d M Y') ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Tahap Nominasi</dt><dd class="text-right">{{ $n->nomination_stage ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Tahun Anggaran</dt><dd class="text-right">{{ $n->fiscal_year ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Status</dt><dd class="text-right">{{ $n->statusLabel() }}</dd></div>
      </dl>
    </div>

    {{-- Bukti buku tabungan --}}
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-3">Bukti Aktivasi / Buku Tabungan</h2>
      @if($n->passbook_image_path)
        <img src="{{ Storage::disk('public')->url($n->passbook_image_path) }}"
             class="max-h-64 rounded border" alt="Buku Tabungan">
        <div class="mt-2">
          <a class="text-blue-600 underline"
             href="{{ Storage::disk('public')->url($n->passbook_image_path) }}" target="_blank">Lihat ukuran penuh</a>
        </div>
      @else
        <div class="text-gray-500 text-sm">Belum ada unggahan dari siswa.</div>
      @endif
    </div>
  </div>

  {{-- Persyaratan (read-only) --}}
  <div class="mt-6 bg-white rounded shadow p-4">
    <div class="flex items-center justify-between mb-3">
      <h2 class="font-semibold">Persyaratan Aktivasi</h2>
      <div class="text-sm text-gray-600">
        Progres Admin: {{ $doneAdmin }}/{{ $totalReq }}
      </div>
    </div>

    @if($n->requirements->isEmpty())
      <div class="text-sm text-gray-500">Belum ada daftar persyaratan.</div>
    @else
      <div class="divide-y">
        @foreach($n->requirements->sortBy('sort_order') as $req)
          <div class="flex items-start gap-3 py-3">
            <input type="checkbox" class="h-4 w-4" disabled {{ $req->checked_admin_at ? 'checked':'' }}>
            <div class="grow">
              <div class="font-medium">{{ $req->title }}</div>
              <div class="text-xs text-gray-500">
                Wajib: {{ $req->is_required ? 'Ya':'Tidak' }} ·
                Siswa: {{ $req->checked_student_at ? 'Sudah':'Belum' }}
                @if($req->checked_student_at)
                  ({{ optional($req->checked_student_at)->format('d M Y H:i') }})
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  {{-- Riwayat Pencairan (read-only) --}}
  <div class="mt-6 bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Riwayat Pencairan Dana (Dilaporkan Siswa)</h2>
    @if($n->disbursements->isEmpty())
      <div class="text-sm text-gray-500 border rounded p-4 text-center bg-gray-50">
        Belum ada riwayat pencairan yang dilaporkan oleh siswa.
      </div>
    @else
      <div class="border rounded overflow-hidden">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="p-2 text-left font-semibold">No</th>
              <th class="p-2 text-left font-semibold">Tanggal Penarikan</th>
              <th class="p-2 text-right font-semibold">Nominal</th>
              <th class="p-2 text-center font-semibold">Bukti</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @foreach($n->disbursements as $disb)
              <tr>
                <td class="p-2">{{ $loop->iteration }}</td>
                <td class="p-2">{{ \Carbon\Carbon::parse($disb->withdrawal_date)->format('d M Y') }}</td>
                <td class="p-2 text-right">Rp {{ number_format($disb->amount, 0, ',', '.') }}</td>
                <td class="p-2 text-center">
                  @if($disb->proof_image_path)
                    <a href="{{ Storage::disk('public')->url($disb->proof_image_path) }}" target="_blank" class="text-blue-600 underline">Lihat</a>
                  @else
                    <span class="text-gray-400">—</span>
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
