{{-- resources/views/admin/students/transfer-find.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tarik Siswa Lintas Sekolah via Kode Pindah
        </h2>
    </x-slot>

    @php
        // Parameter pencarian terakhir (supaya tetap keisi di form)
        $sp = isset($searchParams) ? $searchParams : [];
    @endphp

    <div class="space-y-8">
        {{-- FLASH MESSAGE --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! session('success') !!}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! session('error') !!}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
                        <div class="font-semibold mb-1">Terjadi kesalahan:</div>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM PENCARIAN BERDASARKAN KODE PINDAH --}}
                <div class="bg-gray-50 border rounded-lg p-4 mb-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-2">
                        1. Cari Siswa Berdasarkan Kode Pindah
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Masukkan alamat web sekolah asal, NPSN, NISN siswa, dan
                        <strong>kode pindah (exit_transfer_key)</strong> yang tertera pada surat pindah.
                    </p>

                    <form method="GET"
                          action="{{ route('admin.students.transfer.find') }}"
                          class="grid md:grid-cols-2 gap-4 items-start">

                        {{-- Alamat Web Sekolah Asal --}}
                        <div>
                            <label for="remote_base_url" class="block text-sm font-medium text-gray-700">
                                Alamat Web Sekolah Asal <span class="text-red-500">*</span>
                            </label>
                            <input type="url"
                                   name="remote_base_url"
                                   id="remote_base_url"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="https://smk-asal.sch.id"
                                   value="{{ old('remote_base_url', $sp['remote_base_url'] ?? '') }}"
                                   required>
                            <p class="mt-1 text-xs text-gray-500">
                                Sertakan <code>https://</code> atau <code>http://</code>.
                            </p>
                        </div>

                        {{-- NPSN Sekolah Asal --}}
                        <div>
                            <label for="remote_npsn" class="block text-sm font-medium text-gray-700">
                                NPSN Sekolah Asal <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="remote_npsn"
                                   id="remote_npsn"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="Contoh: 2020xxxx"
                                   value="{{ old('remote_npsn', $sp['remote_npsn'] ?? '') }}"
                                   required>
                        </div>

                        {{-- NISN Siswa --}}
                        <div>
                            <label for="remote_nisn" class="block text-sm font-medium text-gray-700">
                                NISN Siswa <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="remote_nisn"
                                   id="remote_nisn"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="NISN sesuai surat pindah"
                                   value="{{ old('remote_nisn', $sp['remote_nisn'] ?? '') }}"
                                   required>
                        </div>

                        {{-- Kode Pindah --}}
                        <div>
                            <label for="remote_key" class="block text-sm font-medium text-gray-700">
                                Kode Pindah (Transfer Key) <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="remote_key"
                                   id="remote_key"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm font-mono focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="Salin dari surat pindah"
                                   value="{{ old('remote_key', $sp['remote_key'] ?? '') }}"
                                   required>
                            <p class="mt-1 text-xs text-gray-500">
                                Kode ini hanya bisa digunakan <strong>sekali</strong>. Setelah siswa didaftarkan,
                                key akan otomatis dinonaktifkan di sekolah asal.
                            </p>
                        </div>

                        <div class="md:col-span-2 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between pt-2">
                            <p class="text-xs text-gray-500">
                                Pastikan alamat dan NPSN benar agar terhubung ke sekolah asal yang tepat.
                            </p>
                            <div class="flex gap-2 w-full sm:w-auto">
                                <button type="submit"
                                        class="w-full sm:w-auto bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md text-sm">
                                    Cari Siswa
                                </button>
                                <a href="{{ route('admin.students.index') }}"
                                   class="w-full sm:w-auto bg-white hover:bg-gray-100 text-gray-700 font-bold py-2 px-4 rounded-md text-sm border text-center">
                                    Kembali
                                </a>
                            </div>
                        </div>
                    </form>

                    @isset($remoteError)
                        <div class="mt-4 bg-yellow-50 border border-yellow-300 text-yellow-800 px-4 py-3 rounded text-sm">
                            {{ $remoteError }}
                        </div>
                    @endisset
                </div>

                {{-- HASIL PENCARIAN --}}
                <div x-data="{ showModal: false }">
                    @if (isset($remote) && is_array($remote) && !empty($remote['student'] ?? null))
                        @php
                            $rs = $remote['student'] ?? [];
                            $re = $remote['enrollment'] ?? [];
                            $rc = $remote['school'] ?? [];
                        @endphp

                        <div class="border rounded-lg p-4 space-y-4 mb-4 bg-white">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-800">
                                        2. Data Siswa Ditemukan
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        Periksa kembali data berikut sebelum mendaftarkan siswa ke sekolah ini.
                                    </p>
                                </div>

                                <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700 border border-green-200">
                                    Data ditemukan dari sekolah asal
                                </span>
                            </div>

{{-- DATA SISWA + SEKOLAH ASAL --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm mt-2">
    {{-- KOLOM KIRI: DATA SISWA --}}
    <div class="space-y-2">
        <h4 class="text-xs font-semibold tracking-wide text-gray-500 uppercase">
            Data Siswa
        </h4>

        <dl class="space-y-1">
            <div class="flex">
                <dt class="w-32 text-gray-500">Nama Lengkap</dt>
                <dd class="flex-1 font-medium text-gray-900">
                    {{ $rs['full_name'] ?? '-' }}
                </dd>
            </div>

            <div class="flex">
                <dt class="w-32 text-gray-500">NIS / NISN</dt>
                <dd class="flex-1 text-gray-900">
                    {{ $rs['nis'] ?? '-' }}
                    <span class="mx-1 text-gray-400">•</span>
                    {{ $rs['nisn'] ?? '-' }}
                </dd>
            </div>

            <div class="flex">
                <dt class="w-32 text-gray-500">NIK</dt>
                <dd class="flex-1 text-gray-900">
                    {{ $rs['nik'] ?? '-' }}
                </dd>
            </div>

            <div class="flex">
                <dt class="w-32 text-gray-500">JK</dt>
                <dd class="flex-1 text-gray-900">
                    {{ $rs['gender'] ?? '-' }}
                </dd>
            </div>

            <div class="flex items-start">
                <dt class="w-32 text-gray-500">Alamat</dt>
                <dd class="flex-1 text-gray-900">
                    {{ $rs['address'] ?? '-' }}
                </dd>
            </div>
        </dl>
    </div>

    {{-- KOLOM KANAN: SEKOLAH ASAL & RIWAYAT --}}
    <div class="space-y-2">
        <h4 class="text-xs font-semibold tracking-wide text-gray-500 uppercase">
            Sekolah Asal &amp; Riwayat
        </h4>

        <dl class="space-y-1">
            <div class="flex items-start">
                <dt class="w-36 text-gray-500">Sekolah Asal</dt>
                <dd class="flex-1 text-gray-900">
                    <div>{{ $rc['name'] ?? '-' }}</div>
                    <div class="text-xs text-gray-500">
                        NPSN: {{ $rc['npsn'] ?? '-' }}
                        <span class="mx-1 text-gray-400">•</span>
                        Jenjang: {{ $rc['education_level'] ?? '-' }}
                    </div>
                </dd>
            </div>

            <div class="flex">
                <dt class="w-36 text-gray-500">Kelas Terakhir</dt>
                <dd class="flex-1 text-gray-900">
                    {{ $re['class_name'] ?? '-' }}
                </dd>
            </div>

            <div class="flex">
                <dt class="w-36 text-gray-500">Status Akhir</dt>
                <dd class="flex-1">
                    @php
                        $statusLabel = $re['status'] ?? null;
                    @endphp
                    @if($statusLabel)
                        <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 border border-red-200">
                            {{ ucfirst($statusLabel) }}
                        </span>
                    @else
                        <span class="text-gray-900">-</span>
                    @endif
                </dd>
            </div>

            <div class="flex">
                <dt class="w-36 text-gray-500">Alasan Keluar</dt>
                <dd class="flex-1 text-gray-900">
                    {{ $re['exit_reason'] ?? '-' }}
                </dd>
            </div>

            <div class="flex">
                <dt class="w-36 text-gray-500">Tanggal Keluar</dt>
                <dd class="flex-1 text-gray-900">
                    {{ $re['exit_date'] ?? '-' }}
                </dd>
            </div>

            @if (!empty($re['exit_note']))
                <div class="flex items-start">
                    <dt class="w-36 text-gray-500">Keterangan</dt>
                    <dd class="flex-1 text-gray-900">
                        {{ $re['exit_note'] }}
                    </dd>
                </div>
            @endif
        </dl>
    </div>
</div>


                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3 border-t border-gray-100">
                                <p class="text-xs text-gray-500">
                                    Setelah siswa didaftarkan, kode pindah ini akan otomatis <strong>dinonaktifkan</strong> di sekolah asal
                                    dan tidak dapat digunakan kembali.
                                </p>
                                <button type="button"
                                        @click="showModal = true"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md bg-teal-600 text-white text-sm font-medium shadow-sm hover:bg-teal-700">
                                    Tarik &amp; Daftarkan Siswa Ini
                                </button>
                            </div>
                        </div>
                    @elseif(request()->has('remote_base_url') || request()->has('remote_npsn') || request()->has('remote_nisn') || request()->has('remote_key'))
                        {{-- Jika sudah submit tapi remote kosong dan tidak ada error khusus --}}
                        @empty($remoteError)
                            <div class="border rounded-lg p-4 bg-white text-sm text-gray-600">
                                Data siswa tidak ditemukan untuk kombinasi NISN + kode pindah yang dimasukkan.
                                Silakan cek kembali data dan coba lagi.
                            </div>
                        @endempty
                    @endif

                    {{-- MODAL: PILIH KELAS & TANGGAL MASUK --}}
                    <div x-cloak
                         x-show="showModal"
                         x-transition.opacity
                         class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">

                        <div x-show="showModal"
                             x-transition.scale
                             class="bg-white max-w-md w-full mx-4 rounded-md shadow-lg overflow-hidden"
                             @click.outside="showModal = false">

                            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                                <h3 class="text-base font-semibold text-gray-800">
                                    Daftarkan Siswa Pindahan
                                </h3>
                                <button type="button"
                                        class="text-gray-400 hover:text-gray-600"
                                        @click="showModal = false">
                                    <span class="sr-only">Tutup</span>
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <form method="POST"
                                  action="{{ route('admin.students.transfer.adopt_by_key') }}"
                                  class="px-5 py-4 space-y-4">
                                @csrf

                                {{-- Hidden: kirim ulang info API & key --}}
                                <input type="hidden" name="remote_base_url" value="{{ $sp['remote_base_url'] ?? '' }}">
                                <input type="hidden" name="remote_npsn"     value="{{ $sp['remote_npsn'] ?? '' }}">
                                <input type="hidden" name="remote_nisn"     value="{{ $sp['remote_nisn'] ?? '' }}">
                                <input type="hidden" name="remote_key"      value="{{ $sp['remote_key'] ?? '' }}">

                                <p class="text-sm text-gray-600">
                                    Tentukan <strong>tanggal masuk</strong> dan <strong>kelas tujuan</strong> untuk siswa ini.
                                    Status pendaftaran akan diset sebagai
                                    <span class="font-semibold text-teal-700">aktif_pindahan</span>.
                                </p>

                                {{-- Tanggal Masuk --}}
                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-gray-700">
                                        Tanggal Masuk di Sekolah Ini <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date"
                                           name="start_date"
                                           id="start_date"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                           value="{{ old('start_date', now()->toDateString()) }}"
                                           required>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Default diisi tanggal hari ini, bisa disesuaikan.
                                    </p>
                                </div>

                                {{-- Kelas Tujuan --}}
                                <div>
                                    <label for="class_id" class="block text-sm font-medium text-gray-700">
                                        Masukkan ke Kelas <span class="text-red-500">*</span>
                                    </label>
                                    <select name="class_id"
                                            id="class_id"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                            required>
                                        <option value="">-- Pilih Kelas Tujuan --</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Daftar kelas berasal dari tahun ajaran aktif sekolah ini.
                                    </p>
                                </div>

                                <div class="pt-2 border-t border-gray-100 flex flex-col sm:flex-row sm:justify-end gap-2">
                                    <button type="button"
                                            class="w-full sm:w-auto px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md shadow-sm hover:bg-gray-300"
                                            @click="showModal = false">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="w-full sm:w-auto px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-md shadow-sm hover:bg-teal-700">
                                        Simpan &amp; Daftarkan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div> {{-- end modal --}}
                </div> {{-- end x-data --}}
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            [x-cloak] { display: none !important; }
        </style>
    @endpush
</x-app-layout>
