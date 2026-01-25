<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Modul Ajar Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('lesson-plans.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Pilih Mata Pelajaran & Kelas</label>
                        <select name="class_subject_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($classSubjects as $cs)
                                <option value="{{ $cs->id }}">
                                    Kelas {{ $cs->studentClass->name }} - {{ $cs->subject->name }} 
                                </option>
                            @endforeach
                        </select>
                        @if($classSubjects->isEmpty())
                            <p class="text-red-500 text-xs mt-1">Anda belum memiliki jadwal mengajar di tahun ajaran ini.</p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Judul Modul Ajar</label>
                        <input type="text" name="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Contoh: Modul Ajar Matematika Semester Ganjil">
                    </div>

                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                        <div class="flex">
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Info:</strong> Setelah disimpan, sistem akan otomatis menghitung 
                                    jumlah pertemuan efektif berdasarkan <strong>Jadwal Pelajaran</strong> dan 
                                    <strong>Kalender Pendidikan</strong>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            Simpan & Generate Jadwal
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>