@extends('layouts.app')

@section('header')
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
    <h1 class="text-lg font-semibold">Impor Data SK Pemberian</h1>

    {{-- ACTIONS: Kembali & Unduh Template --}}
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('admin.pip.nominations.index') }}"
         class="inline-flex items-center gap-2 rounded bg-gray-700 px-3 py-2 text-white hover:bg-gray-800 text-sm">
        ← Kembali ke Daftar
      </a>
      <a href="{{ route('admin.pip.pemberian.template') }}"
         class="inline-flex items-center gap-2 rounded border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
        Unduh Template
      </a>
    </div>
  </div>
@endsection

@section('content')
  @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

  <div class="bg-white rounded shadow p-4">
    @if(!$canEdit)
      <div class="p-3 mb-4 bg-yellow-50 text-yellow-700 rounded">
        Tahun ajaran tidak aktif. Impor dinonaktifkan.
      </div>
    @else
      <div class="prose prose-sm max-w-none">
        <p>Gunakan halaman ini untuk mengunggah data siswa yang langsung menerima <strong>SK Pemberian</strong>.</p>
        <ul>
          <li>Sistem akan mencari siswa berdasarkan <strong>NISN</strong> pada tahun ajaran aktif.</li>
          <li>Jika siswa dengan NISN tersebut <strong>sudah ada</strong> dalam proses nominasi, datanya akan <strong>dilewati</strong>.</li>
          <li>Jika siswa <strong>tidak ditemukan</strong>, data baru akan dibuat dan statusnya otomatis menjadi <em>Siap Dicairkan</em>.</li>
        </ul>
      </div>

      <form method="post" enctype="multipart/form-data"
            action="{{ route('admin.pip.pemberian.store') }}"
            class="space-y-4 mt-4 border-t pt-4">
        @csrf

        <div>
          <label class="block mb-1 font-medium">File Data (XLS/XLSX)</label>
          <input type="file" name="file" accept=".xls,.xlsx" class="border p-2 rounded w-full" required>
          <p class="text-xs text-gray-500 mt-1">Gunakan template yang disediakan untuk format yang benar.</p>
        </div>

        <div class="rounded border bg-gray-50 p-3">
          <div class="font-medium mb-2">Kolom Wajib dalam Template:</div>
          <div class="grid md:grid-cols-2 gap-x-6 gap-y-1 text-sm font-mono">
            <div>nisn</div>
            <div>nama</div>
            <div>no_rekening</div>
            <div>nominal</div>
            <div>pip_id</div>
            <div>tahap_pemberian</div>
            <div>tgl_mulai_cair</div>
            <div>tanggal_sk</div>
            <div>tahun_anggaran</div>
          </div>
        </div>

        <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
          Upload & Impor SK Pemberian
        </button>
      </form>
    @endif
  </div>
@endsection
