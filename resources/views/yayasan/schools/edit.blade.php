<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Sekolah Terhubung
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">

                    {{-- ERROR VALIDASI --}}
                    @if ($errors->any())
                        <div class="mb-4 rounded-md border-l-4 border-red-500 bg-red-50 p-4 text-sm text-red-700">
                            <p class="font-semibold mb-2">Terjadi kesalahan:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('yayasan.schools.update', $school) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Nama Sekolah --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Sekolah <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name"
                                   value="{{ old('name', $school->name) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>

                        {{-- NPSN --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                NPSN
                            </label>
                            <input type="text" name="npsn"
                                   value="{{ old('npsn', $school->npsn) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        </div>

                        {{-- BASE URL --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Alamat Web Aplikasi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="base_url"
                                   placeholder="https://sprspdev.smksantana1.smksantana1.sch.id"
                                   value="{{ old('base_url', $school->base_url ?? '') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <p class="mt-1 text-xs text-gray-500">
                                Gunakan alamat lengkap dengan protokol, misalnya: <code>https://domainsekolah.sch.id</code>
                            </p>
                        </div>

                        {{-- SCHOOL KEY --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                School Key (X-Spr-School-Key) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="school_key"
                                   value="{{ old('school_key', $school->school_key) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <p class="mt-1 text-xs text-gray-500">
                                Salin dari menu <strong>Integrasi Yayasan</strong> di aplikasi sekolah.
                            </p>
                        </div>

                        {{-- CATATAN --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Catatan (opsional)
                            </label>
                            <textarea name="notes" rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">{{ old('notes', $school->notes) }}</textarea>
                        </div>

                        {{-- AKTIF --}}
                        <div class="flex items-center">
                            <input id="is_active" name="is_active" type="checkbox" value="1"
                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                   {{ old('is_active', $school->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                Aktifkan koneksi sekolah ini
                            </label>
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <a href="{{ route('yayasan.schools.index') }}"
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 bg-white hover:bg-gray-50">
                                Batal
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
