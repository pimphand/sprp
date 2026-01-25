<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Absensi GTK</h2>
    </x-slot>

    <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-6 text-amber-900 space-y-2">
        <div class="font-semibold">Data GTK tidak ditemukan untuk akun ini.</div>
        <div class="text-sm">
            Akun perlu terhubung ke data GTK agar bisa menggunakan absensi geofencing.
        </div>
        @if(auth()->user()?->hasRole('admin_sekolah'))
            <div>
                <a href="{{ route('admin.employee-accounts.index') }}"
                   class="inline-flex items-center rounded bg-amber-600 px-3 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                    Buka Akun dan Employment GTK
                </a>
            </div>
        @else
            <div class="text-sm text-amber-800">
                Hubungi admin untuk menghubungkan akun ke data GTK.
            </div>
        @endif
    </div>
</x-app-layout>
