<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kunjungan Rumah: {{ $student->full_name }} ({{ $student->nis }}) - Kelas {{ $homeroomClass->name }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

        {{-- Form Tambah Kunjungan Baru --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Tambah Catatan Kunjungan Baru</h3>
            <form action="{{ route('walikelas.students.visits.store', $student) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('walikelas.home_visits._form', ['visit' => new \App\Models\HomeVisit()]) 
                <div class="mt-4 text-right">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Simpan Catatan Kunjungan
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Kunjungan yang Sudah Ada --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Riwayat Kunjungan</h3>
            @if($student->homeVisits->isEmpty())
                <p class="text-gray-500 text-center">Belum ada catatan kunjungan untuk siswa ini.</p>
            @else
                <div class="space-y-4">
                    @foreach($student->homeVisits as $visit)
                        <div class="border rounded-md p-4 {{ $loop->odd ? 'bg-gray-50' : '' }}">
                            <div class="flex justify-between items-start mb-3 pb-3 border-b">
                                <div>
                                    <span class="font-semibold">{{ $visit->visit_date->isoFormat('dddd, D MMMM YYYY') }}</span>
                                    <span class="text-sm text-gray-600 ml-2">(Dikunjungi oleh: {{ $visit->visitor->full_name ?? 'N/A' }})</span>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('walikelas.visits.edit', $visit) }}" class="text-sm text-yellow-600 hover:underline">Edit</a>
                                    <form action="{{ route('walikelas.visits.destroy', $visit) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus catatan kunjungan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p><strong>Alasan Visitasi:</strong><br>{{ nl2br(e($visit->reason)) }}</p>
                                </div>
                                <div>
                                    <p><strong>Diterima oleh:</strong> {{ $visit->received_by_name }}</p>
                                    <p><strong>Hubungan:</strong> {{ $visit->received_by_relation }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p><strong>Hasil Visitasi:</strong><br>{{ nl2br(e($visit->visit_result)) }}</p>
                                </div>
                                @if($visit->photo_path)
                                <div class="md:col-span-2">
                                    <p><strong>Dokumentasi:</strong></p>
                                    <a href="{{ Storage::disk('public')->url($visit->photo_path) }}" target="_blank">
                                        <img src="{{ Storage::disk('public')->url($visit->photo_path) }}" alt="Foto Kunjungan" class="mt-1 max-h-40 border rounded">
                                    </a>
                                </div>
                                @endif
                                @if($visit->visit_sheet_path)
                                <div class="md:col-span-1 {{ !$visit->photo_path ? 'md:col-start-2' : '' }}"> {{-- Atur posisi jika tidak ada foto --}}
                                    <p><strong>Dokumentasi (Lembar Visitasi):</strong></p>
                                    <a href="{{ route('walikelas.visits.download.sheet', $visit->id) }}" class="mt-1 inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200">
                                        Download File
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="mt-6 border-t pt-4">
            <a href="{{ $backUrl }}" class="text-blue-600 hover:underline">&larr; Kembali ke Daftar Kasus Siswa</a>
            </div>
        </div>
    </div>
</x-app-layout>