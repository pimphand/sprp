@extends('layouts.app')

@section('header')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-lg font-semibold">Pengaturan PIP — Persyaratan, Ketentuan &amp; Formulir</h1>
      <p class="mt-1 text-xs text-gray-500">
        Menampilkan pengaturan untuk <strong>TA {{ $selectedFiscalYear }}</strong>.
      </p>
    </div>

    <div class="flex items-center gap-3">
      {{-- Filter Tahun Anggaran (compact, di header) --}}

      {{-- Tombol kembali: ada jarak (gap-3) dan padding nyaman --}}
      <a href="{{ route('admin.pip.nominations.index') }}"
         class="inline-flex items-center gap-2 rounded bg-gray-700 px-3 py-2 text-white hover:bg-gray-800 text-sm">
        ← Kembali ke Daftar
      </a>
    </div>
  </div>
@endsection
{{-- Filter Tahun Anggaran (POST -> simpan di session) --}}
@section('content')
  @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

  <div class="max-w-6xl mx-auto space-y-6">

    {{-- 0) KETENTUAN PENGGUNAAN (GLOBAL) --}}
    <div class="bg-white rounded shadow p-5">
      <h2 class="font-semibold mb-2">Ketentuan Penggunaan Dana PIP (Berlaku untuk Semua Siswa)</h2>

      {{-- Petunjuk admin --}}
      <div class="rounded border border-amber-200 bg-amber-50 text-amber-900 p-3 text-sm mb-4">
        <div class="font-medium mb-1">Petunjuk penulisan:</div>
        <ul class="list-disc ms-5 space-y-1">
          <li>Gunakan <strong>baris berakhiran tanda titik dua</strong> <code>:</code> untuk heading. Contoh:
            <code>Untuk apa saja:</code>, <code>Pembatasan penggunaan:</code></li>
          <li>Setiap <strong>2 spasi di awal baris</strong> = satu level <em>sub-poin</em>.</li>
          <li>Awalan <code>-</code> / <code>*</code> akan dibersihkan otomatis.</li>
          <li>Preview di bawah identik dengan tampilan di halaman siswa (kartu kuning + toggle).</li>
        </ul>
      </div>

      {{-- Form simpan ketentuan --}}
      <form method="post" action="{{ route('admin.pip.settings.update') }}" class="space-y-3">
        @csrf
        <div>
          <label for="usage_terms_text" class="block text-sm font-medium mb-1">
            Ketentuan Penggunaan Dana PIP
          </label>
          <textarea id="usage_terms_text" name="usage_terms_text" rows="8"
            class="border rounded p-3 w-full text-sm"
            placeholder="Contoh:
Untuk apa saja:
- Membeli perlengkapan sekolah
  - Buku, alat tulis, seragam
- Biaya transportasi

Pembatasan penggunaan:
- Tidak untuk kebutuhan di luar pendidikan"
            @disabled(!$canEdit)>{{ old('usage_terms_text', (string)($setting->usage_terms_text ?? '')) }}</textarea>
          <p class="text-xs text-gray-500 mt-1">Heading akhiri dengan <code>:</code>, sub-poin gunakan indentasi 2 spasi.</p>
        </div>

        <div class="flex justify-end border-t pt-4 mt-4">
          <button type="submit" class="px-5 py-2 rounded bg-blue-600 text-white hover:bg-blue-700" @disabled(!$canEdit)>
            Simpan Ketentuan
          </button>
        </div>
      </form>

      {{-- PREVIEW (identik halaman siswa) --}}
      @php
        $__termsRaw = old('usage_terms_text', (string)($setting->usage_terms_text ?? ''));

        $renderTerms = function (string $text): string {
            $lines = preg_split("/\r\n|\n|\r/", rtrim($text));
            $html  = '';
            $lvl   = 0;

            $openUL = function() use (&$html){ $html .= '<ul class="list-disc ms-6 space-y-1">'; };
            $closeUL= function() use (&$html){ $html .= '</ul>'; };

            foreach ($lines as $ln) {
                if (trim($ln) === '') continue;

                preg_match('/^( *)(.*)$/', $ln, $m);
                $spaces = strlen($m[1] ?? '');
                $body   = $m[2] ?? '';

                // buang prefix -/* jika ada
                if (preg_match('/^[-*]\s+(.+)$/', $body, $mb)) {
                    $body = $mb[1];
                }

                $newLvl = intdiv($spaces, 2);

                // heading berakhiran :
                if (str_ends_with(trim($body), ':')) {
                    while ($lvl > 0) { $closeUL(); $lvl--; }
                    $title = e(rtrim($body, ':'));
                    $html .= '<h3 class="font-semibold text-sm mt-2 mb-1">'.$title.'</h3>';
                    continue;
                }

                // sesuaikan level <ul>
                while ($lvl < $newLvl) { $openUL(); $lvl++; }
                while ($lvl > $newLvl) { $closeUL(); $lvl--; }
                if ($lvl === 0) { $openUL(); $lvl = 1; }

                $html .= '<li>'.e($body).'</li>';
            }
            while ($lvl > 0) { $closeUL(); $lvl--; }

            return $html;
        };
      @endphp

      <div class="mt-6">
        <div x-data="{ open: true }" class="bg-yellow-50 border border-yellow-200 rounded shadow p-4">
          <div class="flex items-center justify-between mb-2">
            <h3 class="font-semibold text-base">Preview untuk Siswa</h3>
            <button type="button" @click="open = !open"
              class="text-sm text-yellow-800/80 hover:text-yellow-900 underline underline-offset-4">
              <span x-show="!open">Lihat Detail</span>
              <span x-show="open">Sembunyikan</span>
            </button>
          </div>

          <div x-show="open" x-cloak class="max-w-none mt-2 text-sm leading-6 text-gray-800">
            {!! $renderTerms($__termsRaw) !!}
          </div>
        </div>
      </div>
    </div>

    {{-- 1. FORMULIR SIMPEL --}}
    <div class="bg-white rounded shadow p-5">
      <h2 class="font-semibold mb-2">Formulir SIMPEL (untuk diunduh siswa)</h2>
      <div class="rounded border p-3">
        <div class="text-sm mb-3">
          @if($setting?->simpel_form_path)
            File saat ini:
            <a href="{{ Storage::disk('public')->url($setting->simpel_form_path) }}" class="text-blue-600 underline" target="_blank">
              Unduh/Lihat
            </a>
          @else
            <span class="text-gray-500">Belum ada file.</span>
          @endif
        </div>
        <form method="post" enctype="multipart/form-data" action="{{ route('admin.pip.settings.upload-simpel') }}" class="flex items-center gap-3">
          @csrf
          <input type="file" name="simpel_form" class="border rounded p-2 w-full text-sm"
                 accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" @disabled(!$canEdit)>
          <button class="shrink-0 px-4 py-2 rounded bg-gray-800 text-white text-sm" @disabled(!$canEdit)>Unggah</button>
        </form>
        <p class="text-xs text-gray-500 mt-2">Mengunggah file baru akan menimpa file sebelumnya.</p>
      </div>
    </div>

    {{-- 2. FORM BUAT SKEMA PERSYARATAN BARU (berdasar target tahap) --}}
    <div class="bg-white rounded shadow p-5">
      <h2 class="font-semibold mb-3 text-base">Buat Skema Persyaratan Baru</h2>
      @if(!$canEdit)
        <div class="p-3 bg-yellow-50 text-yellow-700 rounded text-sm">
          Tahun ajaran tidak aktif. Perubahan dinonaktifkan.
        </div>
      @else
        <form method="post" action="{{ route('admin.pip.requirement-schemas.store') }}">
          @csrf
          <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Target Tahap Nominasi</label>
            <p class="text-xs text-gray-500 mb-2">
              Pilih satu atau lebih Tahap Nominasi yang akan menggunakan daftar persyaratan ini.
            </p>
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
              @forelse($nominationStages as $stage)
                <label class="flex items-center gap-2 p-2 border rounded hover:bg-gray-50 cursor-pointer">
                  <input type="checkbox" name="target_nomination_stages[]" value="{{ $stage }}" class="rounded">
                  <span class="text-sm font-medium">{{ $stage }}</span>
                </label>
              @empty
                <div class="col-span-full text-sm text-gray-500">
                  Belum ada data "Tahap Nominasi" di daftar siswa. Impor data nominasi terlebih dahulu.
                </div>
              @endforelse
            </div>
          </div>

          <div class="mb-3">
            <label class="block text-sm font-medium mb-1">Daftar Persyaratan</label>
            <div id="schema-list-create" class="space-y-2">
              <div class="flex gap-2 items-center">
                <input type="text" name="requirements_json[]" class="border rounded p-2 w-full text-sm"
                       placeholder="contoh: Fotokopi Kartu Keluarga" required>
                <button type="button" class="px-2 py-1 rounded bg-red-600 text-white text-xs"
                        onclick="this.closest('div').remove();">Hapus</button>
              </div>
            </div>
            <button type="button" id="btn-add-schema" class="mt-2 px-3 py-1.5 rounded bg-gray-700 text-white text-xs">
              + Tambah Baris
            </button>
          </div>

          <div class="flex justify-end border-t pt-4 mt-4">
            <button type="submit" class="px-5 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">
              Simpan Skema Baru
            </button>
          </div>
        </form>
      @endif
    </div>

    {{-- 3. TABEL DAFTAR SKEMA PERSYARATAN --}}
    <div class="bg-white rounded shadow p-5">
      <h2 class="font-semibold mb-3 text-base">Daftar Skema Persyaratan Aktif</h2>
      @if($schemas->isEmpty())
        <div class="text-sm text-gray-500 border rounded p-4 text-center bg-gray-50">
          Belum ada skema persyaratan yang dibuat untuk tahun ajaran ini.
        </div>
      @else
        <div class="border rounded overflow-hidden">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="p-2 text-left font-semibold">Target Tahap Nominasi</th>
                <th class="p-2 text-left font-semibold">Daftar Persyaratan</th>
                <th class="p-2 text-left font-semibold">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              @foreach($schemas as $schema)
                <tr>
                  <td class="p-2 align-top w-48">
                    <div class="flex flex-wrap gap-1">
                      @foreach($schema->target_nomination_stages as $stage)
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded">{{ $stage }}</span>
                      @endforeach
                    </div>
                  </td>
                  <td class="p-2 align-top">
                    <ul class="list-disc list-inside space-y-1">
                      @foreach($schema->requirements_json as $req)
                        <li>{{ $req }}</li>
                      @endforeach
                    </ul>
                  </td>
                  <td class="p-2 align-top w-32">
                    <div class="flex items-center gap-3">
                      <a href="{{ route('admin.pip.requirement-schemas.edit', $schema) }}"
                         class="text-blue-600 hover:underline font-medium">Edit</a>
                      <form action="{{ route('admin.pip.requirement-schemas.destroy', $schema) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus skema ini? Tindakan ini tidak akan menghapus data siswa yang sudah ada.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  @push('scripts')
  <script>
    (function(){
      const list = document.getElementById('schema-list-create');
      const btn  = document.getElementById('btn-add-schema');
      if (!list || !btn) return;

      btn.addEventListener('click', function(){
        const row = document.createElement('div');
        row.className = 'flex gap-2 items-center';
        row.innerHTML = `
          <input type="text" name="requirements_json[]" class="border rounded p-2 w-full text-sm"
                 placeholder="Nama persyaratan" required>
          <button type="button" class="px-2 py-1 rounded bg-red-600 text-white text-xs"
                  onclick="this.closest('div').remove();">Hapus</button>
        `;
        list.appendChild(row);
      });
    })();
  </script>
  @endpush
@endsection
