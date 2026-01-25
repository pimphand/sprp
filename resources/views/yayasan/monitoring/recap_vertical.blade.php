<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Generate Laporan Keuangan (Tampilan Vertikal)
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Pilih Kriteria Laporan</h3>

                @if (session('error') || !empty($apiError))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                        {{ session('error') ?? $apiError }}
                    </div>
                @endif

                <form method="GET" action="{{ route('yayasan.monitoring.recap-vertical') }}" id="filterForm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">

                        <div>
                            <label for="school_id" class="block text-sm font-medium text-gray-700">1. Pilih Sekolah</label>
                            <select name="school_id" id="school_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm">
                                <option value="">-- Pilih Sekolah --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" {{ $selectedSchool && $selectedSchool->id == $school->id ? 'selected' : '' }}>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="class_id" class="block text-sm font-medium text-gray-700">2. Pilih Kelas</label>
                            <select name="class_id" id="class_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm" @if(!$selectedSchool) disabled @endif>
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

        {{-- STATUS KONEKSI + INFO CACHE --}}
        @if($selectedSchool && $selectedClass)
            <div class="flex items-center justify-between text-xs px-1">
                <div class="space-x-2">
                    @if($statusCode === 200)
                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 font-semibold text-green-800">
                            Status koneksi: OK (HTTP 200)
                        </span>
                        @if(!is_null($fromCache))
                            <span class="inline-flex items-center rounded-full px-3 py-1 font-semibold {{ $fromCache ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                Sumber data: {{ $fromCache ? 'CACHE (disimpan di sekolah)' : 'HITUNG ULANG TERBARU' }}
                            </span>
                        @endif
                    @elseif($statusCode)
                        <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 font-semibold text-red-800">
                            Status koneksi: Error (HTTP {{ $statusCode }})
                        </span>
                    @endif
                </div>

                <div>
                    @if($statusCode === 200)
                        <a href="{{ route('yayasan.monitoring.recap-vertical', array_merge(request()->query(), ['refresh_cache' => 1])) }}"
                           class="inline-flex items-center gap-1 rounded-md border border-indigo-600 px-3 py-1.5 text-xs font-semibold text-indigo-700 bg-white hover:bg-indigo-50">
                            🔄 Segarkan Data (Clear Cache)
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @if($reportData && $selectedClass)
            @php
                $data = $reportData;
            @endphp
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">
                            Preview Laporan Kelas: {{ $selectedClass->name }}
                        </h3>

                        <div class="inline-flex rounded-md shadow-sm">
                            <a href="{{ route('yayasan.monitoring.recap', request()->query()) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-l-md">
                                Tampilan Lebar (A3)
                            </a>
                            <span class="inline-flex items-center px-4 py-2 -ml-px border border-indigo-600 bg-indigo-600 text-sm font-medium text-white rounded-r-md">
                                Tampilan Vertikal (A4)
                            </span>
                        </div>

                    </div>

                    <div class="overflow-x-auto border rounded-lg">
                        @include('yayasan.monitoring.partials._report_table_vertical', ['data' => $reportData])
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
