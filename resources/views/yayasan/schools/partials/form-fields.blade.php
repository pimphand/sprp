@php
    /** @var \App\Models\ManagedSchool|null $school */
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700" for="name">
            Nama Sekolah <span class="text-red-500">*</span>
        </label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $school->name ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
               required>
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700" for="npsn">
            NPSN
        </label>
        <input type="text" name="npsn" id="npsn"
               value="{{ old('npsn', $school->npsn ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
               placeholder="Contoh: 202xxx">
        @error('npsn')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700" for="base_url">
            Alamat Web Aplikasi <span class="text-red-500">*</span>
        </label>
        <input type="url" name="base_url" id="base_url"
               value="{{ old('base_url', $school->base_url ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
               placeholder="https://smksantana1.sch.id"
               required>
        @error('base_url')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700" for="school_key">
            School Key <span class="text-red-500">*</span>
        </label>
        <input type="text" name="school_key" id="school_key"
               value="{{ old('school_key', $school->school_key ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm font-mono text-sm"
               placeholder="Masukkan key yang diberikan oleh sekolah"
               required>
        @error('school_key')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700" for="notes">
            Catatan (opsional)
        </label>
        <textarea name="notes" id="notes" rows="3"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('notes', $school->notes ?? '') }}</textarea>
        @error('notes')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex items-center gap-2">
        <input type="checkbox" name="is_active" id="is_active" value="1"
               class="rounded border-gray-300 text-indigo-600 shadow-sm"
               {{ old('is_active', ($school->is_active ?? true)) ? 'checked' : '' }}>
        <label for="is_active" class="text-sm text-gray-700">
            Aktifkan koneksi sekolah ini
        </label>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('yayasan.schools.index') }}"
       class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
        Batal
    </a>
    <button type="submit"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        Simpan
    </button>
</div>
