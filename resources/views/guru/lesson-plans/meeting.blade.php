<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Agenda Pembelajaran
            </h2>
            <a href="{{ route('lesson-plans.show', $meeting->lesson_plan_id) }}" class="text-sm text-gray-600 hover:text-gray-900 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke RPP
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ALERT SUKSES --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('lesson-plans.meeting.save', $meeting->id) }}" method="POST">
                @csrf

                {{-- 1. INFO MATERI HARI INI --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 mb-1">
                                    {{ $meeting->lessonPlan->classSubject->subject->name }}
                                </h3>
                                <p class="text-indigo-600 font-semibold text-sm">
                                    Kelas {{ $meeting->lessonPlan->classSubject->studentClass->name }}
                                </p>
                                <div class="mt-4 text-sm text-gray-600">
                                    <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($meeting->meeting_date)->translatedFormat('l, d F Y') }}</p>
                                    <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($meeting->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($meeting->end_time)->format('H:i') }}</p>
                                    <p><strong>Pertemuan Ke:</strong> {{ $meeting->order }}</p>
                                </div>
                            </div>
                            
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <h4 class="font-semibold text-gray-700 mb-2 border-b pb-1">Topik & Kegiatan (Rencana)</h4>
                                <div class="text-sm">
                                    <p class="font-medium text-gray-900 mb-1">
                                        {{ $meeting->material->title ?? $meeting->topic ?? 'Belum ada topik' }}
                                    </p>
                                    <p class="text-gray-600 italic leading-relaxed">
                                        "{{ $meeting->activities ?? 'Belum ada rincian kegiatan.' }}"
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. JURNAL GURU --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Catatan / Jurnal Guru</h3>
                        <textarea name="teacher_notes" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Catat kejadian penting, kemajuan siswa, atau kendala materi hari ini...">{{ old('teacher_notes', $meeting->teacher_notes) }}</textarea>
                    </div>
                </div>

                {{-- 3. ABSENSI SISWA --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 flex justify-between items-center">
                            <span>Absensi Siswa</span>
                            <span class="text-xs font-normal text-gray-500 bg-gray-100 px-2 py-1 rounded">Total: {{ $students->count() }} Siswa</span>
                        </h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status Kehadiran</th>
                                    </tr>
                                </thead>
<tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($students as $student)
                                        @php
                                            // Ambil status dari DB
                                            // Jika kosong (belum diabsen), default kita pilih 'H'
                                            $currentStatus = $attendances[$student->id] ?? 'H'; 
                                        @endphp
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $student->full_name }}</div>
                                                <div class="text-xs text-gray-500">{{ $student->nisn }}</div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                <div class="flex justify-center gap-4">
                                                    {{-- Hadir (Value = H) --}}
                                                    <label class="inline-flex items-center cursor-pointer hover:bg-green-50 px-2 py-1 rounded">
                                                        <input type="radio" name="attendance[{{ $student->id }}]" value="H" class="text-green-600 focus:ring-green-500" {{ $currentStatus == 'H' ? 'checked' : '' }}>
                                                        <span class="ml-2 text-sm font-bold {{ $currentStatus == 'H' ? 'text-green-700' : 'text-gray-500' }}">H</span>
                                                    </label>
                                                    
                                                    {{-- Sakit (Value = S) --}}
                                                    <label class="inline-flex items-center cursor-pointer hover:bg-yellow-50 px-2 py-1 rounded">
                                                        <input type="radio" name="attendance[{{ $student->id }}]" value="S" class="text-yellow-600 focus:ring-yellow-500" {{ $currentStatus == 'S' ? 'checked' : '' }}>
                                                        <span class="ml-2 text-sm font-bold {{ $currentStatus == 'S' ? 'text-yellow-700' : 'text-gray-500' }}">S</span>
                                                    </label>
                                                    
                                                    {{-- Izin (Value = I) --}}
                                                    <label class="inline-flex items-center cursor-pointer hover:bg-blue-50 px-2 py-1 rounded">
                                                        <input type="radio" name="attendance[{{ $student->id }}]" value="I" class="text-blue-600 focus:ring-blue-500" {{ $currentStatus == 'I' ? 'checked' : '' }}>
                                                        <span class="ml-2 text-sm font-bold {{ $currentStatus == 'I' ? 'text-blue-700' : 'text-gray-500' }}">I</span>
                                                    </label>
                                                    
                                                    {{-- Alpha (Value = A) --}}
                                                    <label class="inline-flex items-center cursor-pointer hover:bg-red-50 px-2 py-1 rounded">
                                                        <input type="radio" name="attendance[{{ $student->id }}]" value="A" class="text-red-600 focus:ring-red-500" {{ $currentStatus == 'A' ? 'checked' : '' }}>
                                                        <span class="ml-2 text-sm font-bold {{ $currentStatus == 'A' ? 'text-red-700' : 'text-gray-500' }}">A</span>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL SIMPAN --}}
                <div class="flex justify-end pb-10">
                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-base text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Laporan Pertemuan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>