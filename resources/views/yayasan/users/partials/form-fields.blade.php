@php
    $isEdit = isset($user);

    // Role terpilih (old() atau dari user)
    $currentRoles = collect(
        old('roles', $isEdit && isset($user)
            ? $user->roles->pluck('name')->all()
            : []
        )
    )->filter()->values()->all();

    // Kalau controller TIDAK mengirim $roleOptions, pakai default ini
    if (!isset($roleOptions) || !is_array($roleOptions)) {
        $roleOptions = [
            'yayasan'          => 'Super Admin Yayasan',
            'yayasan_admin'    => 'Admin Yayasan',
            'yayasan_keuangan' => 'Keuangan Yayasan',
            'yayasan_viewer'   => 'Viewer / Monitoring Yayasan',
        ];
    }
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- NAMA --}}
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">
            Nama Lengkap <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $user->name ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('name')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- EMAIL --}}
    <div class="md:col-span-2">
        <label for="email" class="block text-sm font-medium text-gray-700">
            Email <span class="text-red-500">*</span>
        </label>
        <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email', $user->email ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('email')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- PASSWORD --}}
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">
            Password {{ $isEdit ? '(opsional)' : '' }}
        </label>
        <input
            type="password"
            name="password"
            id="password"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            @unless($isEdit) required @endunless
        >
        @if($isEdit)
            <p class="text-xs text-gray-500 mt-1">
                Kosongkan jika tidak ingin mengubah password.
            </p>
        @endif
        @error('password')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- KONFIRMASI PASSWORD --}}
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
            Konfirmasi Password {{ $isEdit ? '(opsional)' : '' }}
        </label>
        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            @unless($isEdit) required @endunless
        >
    </div>

    {{-- ROLE YAYASAN --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">
            Peran di Yayasan <span class="text-red-500">*</span>
        </label>

        <div class="mt-2 space-y-1">
            @forelse($roleOptions as $name => $label)
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input
                        type="checkbox"
                        name="roles[]"
                        value="{{ $name }}"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        {{ in_array($name, $currentRoles, true) ? 'checked' : '' }}
                    >
                    <span>{{ $label }}</span>
                </label>
            @empty
                <p class="text-xs text-red-600">
                    Belum ada role yayasan yang dikonfigurasi.
                </p>
            @endforelse
        </div>

        @error('roles')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a
        href="{{ route('yayasan.users.index') }}"
        class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
    >
        Batal
    </a>
    <button
        type="submit"
        class="inline-flex items-center px-4 py-2 rounded-md text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
    >
        Simpan
    </button>
</div>
