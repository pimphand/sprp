<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Generate Laporan Keuangan (Kepsek)
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Pilih Kriteria Laporan</h3>

                @if (session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Kepsek: sekolah otomatis dari user, cukup pilih kelas --}}
                <form method="GET" action="{{ route('kepsek.monitoring.rekap') }}" id="filterForm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                        <div>
                            <label for="class_id" class="block text-sm font-medium text-gray-700">Pilih Kelas</label>
                            <select name="class_id" id="class_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ $selectedClass && $selectedClass->id == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($selectedClass)
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">
                            Preview Laporan Kelas: {{ $selectedClass->name }}
                        </h3>

                        <div class="flex items-center space-x-2">
                            {{-- Pindah ke tampilan vertikal (tanpa PDF) --}}
                            <a href="{{ route('kepsek.monitoring.rekap_vertical.preview', request()->query()) }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Tampilan Vertikal (A4)
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto border rounded-lg">
                        @include('kepsek.reports._report_table', ['title' => 'Siswa Aktif, Lulus & Keluar', 'data' => $existingData])
                        @include('kepsek.reports._report_table', ['title' => 'Siswa Pindahan', 'data' => $transferData])
                        @include('kepsek.reports._report_table', ['title' => 'Siswa Kembali', 'data' => $returningData])
                        @include('kepsek.reports._report_table', ['title' => 'Siswa Titipan (P3KE) - Tunggakan Dibebaskan', 'data' => $p3keData])
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
