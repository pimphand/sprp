<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Buat Jadwal Baru</h2>
    </x-slot>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded text-sm mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- === FORM SEDERHANA === --}}
    <form method="POST" action="{{ route('admin.lesson-schedules.store') }}" class="bg-white p-6 shadow sm:rounded-lg space-y-6">
        @csrf

        <div class="grid md:grid-cols-2 gap-4">
            {{-- Nama Jadwal --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Jadwal</label>
                <input
                    name="name"
                    required
                    class="mt-1 w-full rounded border-gray-300"
                    placeholder="Contoh: Jadwal Semester Ganjil">
            </div>

            {{-- Mulai Berlaku --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Mulai Berlaku</label>
                <input
                    type="date"
                    name="effective_start_date"
                    required
                    class="mt-1 w-full rounded border-gray-300">
            </div>

            {{-- Selesai (opsional) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Selesai (Opsional)</label>
                <input
                    type="date"
                    name="effective_end_date"
                    class="mt-1 w-full rounded border-gray-300">
            </div>
        </div>

        <div class="text-right pt-4">
            <button type="submit"
                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Simpan & Lanjut
            </button>
        </div>
    </form>
</x-app-layout>
