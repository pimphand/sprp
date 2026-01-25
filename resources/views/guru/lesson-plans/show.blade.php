<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                {{-- TOMBOL KEMBALI --}}
                <a href="{{ route('lesson-plans.index') }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight border-l pl-4 border-gray-300">
                    {{ $lessonPlan->title }}
                </h2>
            </div>

            <div class="text-sm text-gray-500">
                @if($lessonPlan->is_master)
                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-md text-xs font-bold uppercase border border-purple-200">
                        Master Plan Template
                    </span>
                @else
                    Status: 
                    <span class="font-bold uppercase 
                        {{ $lessonPlan->status == 'approved' ? 'text-green-600' : 
                          ($lessonPlan->status == 'pending' ? 'text-yellow-600' : 
                          ($lessonPlan->status == 'rejected' ? 'text-red-600' : 'text-gray-600')) }}">
                        {{ $lessonPlan->status }}
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- ALERT MESSAGES --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            {{-- APPROVAL SECTION (Untuk Kepsek/Kurikulum) --}}
            @if($lessonPlan->status == 'pending' && auth()->user()->hasAnyRole(['kepala_sekolah', 'waka_kurikulum', 'admin_sekolah', 'yayasan']))
                <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-lg shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-yellow-800">Menunggu Persetujuan Anda</h3>
                        <p class="text-sm text-yellow-700">Silakan review konten modul ajar ini sebelum menyetujui.</p>
                    </div>
                    <div class="flex gap-3">
                        <form action="{{ route('lesson-plans.approve', $lessonPlan->id) }}" method="POST" onsubmit="return confirm('Setujui modul ajar ini?');">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md font-bold hover:bg-green-700 shadow">
                                ✓ Setujui (Approve)
                            </button>
                        </form>
                        <button type="button" onclick="promptReject('{{ route('lesson-plans.reject', $lessonPlan->id) }}')" class="px-4 py-2 bg-red-600 text-white rounded-md font-bold hover:bg-red-700 shadow">
                            ✕ Tolak (Revisi)
                        </button>
                    </div>
                </div>
            @endif

            {{-- REJECTION NOTES (Untuk Guru) --}}
            @if($lessonPlan->status == 'draft' && !empty($lessonPlan->review_notes))
                <div class="bg-red-50 border-l-4 border-red-500 p-4">
                    <div class="flex">
                        <div class="ml-3">
                            <h3 class="text-sm font-bold text-red-800">Catatan Revisi (Ditolak)</h3>
                            <p class="text-sm text-red-700 mt-1">{{ $lessonPlan->review_notes }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 1. HEADER INFO & ACTIONS --}}
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                <div>
                    {{-- MODE MASTER PLAN --}}
                    @if($lessonPlan->is_master)
                        <h3 class="font-bold text-xl text-gray-800">
                            {{ $lessonPlan->subject->name ?? 'Mata Pelajaran Umum' }} - Tingkat {{ $lessonPlan->grade_level }}
                        </h3>
                        <div class="mt-1 text-gray-600 flex items-center gap-2 text-sm">
                            <span class="bg-gray-100 px-2 py-0.5 rounded border border-gray-300">Fase {{ $lessonPlan->phase }}</span>
                            <span>• {{ $lessonPlan->materials->count() }} Topik Materi</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-500 italic max-w-2xl">
                            "{{ Str::limit(strip_tags($lessonPlan->document_content), 150) }}"
                        </p>
                    @else
                        {{-- MODE RPP BIASA --}}
                        <h3 class="font-bold text-xl text-gray-800">
                            {{ $lessonPlan->classSubject->subject->name ?? 'Mapel' }}
                            @if($lessonPlan->employee_id != auth()->user()->employee->id)
                                <span class="text-sm font-normal text-gray-500 ml-2">(Oleh: {{ $lessonPlan->employee->user->name }})</span>
                            @endif
                        </h3>
                        <div class="mt-1 text-gray-600 flex items-center gap-2">
                            Kelas: {{ $lessonPlan->classSubject->studentClass->name ?? '-' }}
                        </div>
                        <div class="mt-1 text-gray-500 text-sm flex items-center gap-2">
                            Total Pertemuan Efektif:
                            <span class="font-semibold">{{ $lessonPlan->meetings->count() }}</span>
                        </div>
                    @endif
                </div>
                
                <div class="flex flex-wrap gap-2">
                    {{-- TOMBOL SALIN (Jika melihat punya orang lain) --}}
                    @if($lessonPlan->employee_id != auth()->user()->employee->id)
                        <form action="{{ route('lesson-plans.copy', $lessonPlan->id) }}" method="POST" onsubmit="return confirm('Salin modul ini ke daftar Anda?');">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                                </svg>
                                Salin Modul Ini
                            </button>
                        </form>
                    @endif

                </div>
            </div>

            {{-- 2. KONTEN UTAMA --}}
            @if($lessonPlan->is_master)
                {{-- TAMPILAN MASTER: LIST TOPIK / SILABUS DENGAN ALPINE LOADING --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200" 
                     x-data="materialGenerator()">

                    <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                        <h4 class="font-semibold text-gray-700">Struktur Materi (Silabus)</h4>
                        <span class="text-xs text-gray-500 bg-white px-2 py-1 rounded border">Total: {{ $lessonPlan->materials->count() }} Topik</span>
                    </div>

                    <div class="p-0 overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 w-10">No</th>
                                    <th class="px-6 py-3">Topik / Materi</th>
                                    <th class="px-6 py-3 w-32 text-center">Estimasi</th>
                                    <th class="px-6 py-3 w-40">Model</th>
                                    <th class="px-6 py-3">Profil Pancasila</th>
                                    <th class="px-6 py-3 text-center w-40">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($lessonPlan->materials as $material)
                                    <tr class="bg-white hover:bg-gray-50">
                                        <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <div class="font-bold text-gray-900">{{ $material->title }}</div>
                                                @php
                                                    $materialStatus = $material->status ?? 'draft';
                                                    $statusStyles = [
                                                        'approved' => 'bg-green-100 text-green-700 border-green-200',
                                                        'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                                        'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                                        'draft' => 'bg-gray-100 text-gray-600 border-gray-200',
                                                    ];
                                                    $statusClass = $statusStyles[$materialStatus] ?? $statusStyles['draft'];
                                                @endphp
                                                <span class="text-[10px] px-2 py-0.5 rounded-full border {{ $statusClass }}">
                                                    {{ strtoupper($materialStatus) }}
                                                </span>
                                                
                                                {{-- LOGIKA BARU: Prioritas Master Plan -> Guru Lain -> Cari Manual --}}
                                                @if( !empty($material->master_material_id) )
                                                    {{-- OPSI 1: Ada Master Plan (Standar Sekolah) --}}
                                                    <a href="{{ route('lesson-plans.material.similar', [$material->id, 'target_plan_id' => $lessonPlan->id]) }}"
                                                       class="text-[10px] font-bold text-white bg-green-600 hover:bg-green-700 px-2 py-1 rounded shadow-sm flex items-center gap-1 transition"
                                                       title="Tersedia versi Standar Sekolah (Master Plan)">
                                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                        Salin Standar Sekolah
                                                    </a>
                                                @elseif( !empty($material->similar_count) && $material->similar_count > 0 )
                                                    @php
                                                        $similarCount = (int) $material->similar_count;
                                                        $similarPreviewId = $material->similar_material_id;
                                                        $similarRoute = ($similarCount > 1 || empty($similarPreviewId))
                                                            ? route('lesson-plans.material.similar', [$material->id, 'target_plan_id' => $lessonPlan->id])
                                                            : route('lesson-plans.material.preview-copy', [$similarPreviewId, 'target_plan_id' => $lessonPlan->id]);
                                                    @endphp
                                                    {{-- OPSI 2: Ada punya guru lain --}}
                                                    <a href="{{ $similarRoute }}"
                                                       class="text-[10px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-200 hover:bg-indigo-100 px-2 py-1 rounded flex items-center gap-1 transition"
                                                       title="Ditemukan {{ $similarCount }} modul serupa">
                                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                        {{ $similarCount > 1 ? 'Lihat Modul Teman (' . $similarCount . ')' : 'Lihat Modul Teman' }}
                                                    </a>
                                                @elseif( empty($material->getRawOriginal('content_html')) && !$lessonPlan->is_master )
                                                    {{-- OPSI 3: Kosong & Tidak ada referensi --}}
                                                    <a href="{{ route('lesson-plans.material.similar', [$material->id, 'target_plan_id' => $lessonPlan->id]) }}"
                                                       class="text-gray-400 hover:text-indigo-600 transition"
                                                       title="Cari manual referensi di kelas lain">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                                    </a>
                                                @endif
                                                <button type="button" 
                                                        @click="openEditModal({{ $material->id }}, {{ Js::from($material->title) }}, {{ $material->estimated_meetings }}, {{ Js::from($material->learning_model) }}, {{ Js::from($material->pancasila_profile) }}, {{ Js::from($material->cover_style ?? 'classic') }})"
                                                        class="text-gray-400 hover:text-indigo-600 transition" 
                                                        title="Edit Metadata">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                </button>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">{{ Str::limit($material->description, 80) }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                                {{ $material->estimated_meetings }} JP
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-xs">
                                            {{ $material->learning_model ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-xs">
                                            @php
                                                $profiles = $material->pancasila_profile;
                                                // Handle format data yang mungkin beragam
                                                if (is_null($profiles)) { $profiles = []; }
                                                elseif (is_string($profiles) && Str::startsWith($profiles, '[')) { $profiles = json_decode($profiles, true); }
                                                elseif (is_string($profiles)) { $profiles = explode(',', $profiles); }
                                                if (!is_array($profiles)) { $profiles = []; }
                                            @endphp

                                            <div class="flex flex-wrap gap-1">
                                                @forelse($profiles as $p)
                                                    <span class="bg-gray-100 border border-gray-300 px-1.5 py-0.5 rounded text-[10px] text-gray-600">
                                                        {{ trim(str_replace('"', '', $p)) }}
                                                    </span>
                                                @empty
                                                    <span class="text-gray-400 italic">-</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        
                                        {{-- KOLOM AKSI --}}
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex flex-col gap-2">
                                                @php
                                                    $rawContentExists = !empty($material->content_html)
                                                        || !empty($material->getRawOriginal('content_html'))
                                                        || $material->current_version_id;
                                                    $isOwner = auth()->user()->employee && $lessonPlan->employee_id === auth()->user()->employee->id;
                                                    $generatedByOwner = $isOwner && $rawContentExists;
                                                    $canEdit = $generatedByOwner;
                                                    $canReviewMaterial = !$isOwner && $rawContentExists;
                                                    $isLockedStatus = in_array($material->status, ['pending', 'approved'], true);
                                                    $isApprovedStatus = $material->status === 'approved';
                                                @endphp
                                                @if($canEdit)
                                                    <div class="flex flex-col gap-2">
                                                        <a href="{{ route('lesson-plans.material.editor', $material->id) }}" 
                                                           class="w-full inline-flex justify-center items-center px-3 py-1.5 bg-white text-indigo-600 text-xs font-bold rounded border border-indigo-200 hover:bg-indigo-50 transition">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                            {{ $isApprovedStatus ? 'View' : 'Review / Edit' }}
                                                        </a>
                                                        @unless($isLockedStatus)
                                                            <form action="{{ route('lesson-plans.material.generate', $material->id) }}" 
                                                                  method="POST"
                                                                  @submit.prevent="startGenerating($el, {{ Js::from($material->title) }})"> 
                                                                @csrf
                                                                <button type="submit" class="w-full inline-flex justify-center items-center px-3 py-1.5 bg-purple-100 text-purple-700 text-xs font-bold rounded hover:bg-purple-200 transition shadow-sm border border-purple-200 group">
                                                                    <svg class="w-3 h-3 mr-1 text-purple-500 group-hover:animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                                    Generate Ulang
                                                                </button>
                                                            </form>
                                                        @endunless
                                                    </div>
                                                    @if($material->reviewed_at)
                                                        <span class="text-[10px] text-green-600 flex items-center justify-center gap-1 font-bold bg-green-50 px-2 py-0.5 rounded-full border border-green-100">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                            Siap
                                                        </span>
                                                    @endif
                                                @else
                                                    <div class="flex flex-col gap-2">
                                                        @if($canReviewMaterial)
                                                            <a href="{{ route('lesson-plans.material.editor', $material->id) }}" 
                                                               class="w-full inline-flex justify-center items-center px-3 py-1.5 bg-white text-amber-600 text-xs font-bold rounded border border-amber-200 hover:bg-amber-50 transition">
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.449a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.449a1 1 0 00-1.175 0l-3.37 2.449c-.783.57-1.838-.197-1.539-1.118l1.288-3.955a1 1 0 00-.364-1.118L2.08 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"></path></svg>
                                                                Beri Review
                                                            </a>
                                                        @endif
                                                        <form action="{{ route('lesson-plans.material.generate', $material->id) }}" 
                                                              method="POST"
                                                              @submit.prevent="startGenerating($el, {{ Js::from($material->title) }})"> 
                                                            @csrf
                                                            <button type="submit" class="w-full inline-flex justify-center items-center px-3 py-1.5 bg-purple-100 text-purple-700 text-xs font-bold rounded hover:bg-purple-200 transition shadow-sm border border-purple-200 group">
                                                                <svg class="w-3 h-3 mr-1 text-purple-500 group-hover:animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                                Buat Modul
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- MODAL LOADING --}}
                    <div x-show="isProcessing" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-80 backdrop-blur-sm transition-opacity">
                        <div class="bg-white p-8 rounded-xl shadow-2xl text-center max-w-md w-full mx-4 relative overflow-hidden transform transition-all scale-100">
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 animate-gradient"></div>
                            <div class="mb-5 relative">
                                <div class="w-16 h-16 bg-purple-50 rounded-full flex items-center justify-center mx-auto">
                                    <svg class="w-8 h-8 text-purple-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-1">AI Sedang Bekerja...</h3>
                            <p class="text-xs text-gray-500 mb-6 px-4">
                                Menyusun detail modul untuk topik:<br>
                                <span class="font-bold text-purple-700 text-sm" x-text="currentTopic"></span>
                            </p>
                            <div class="relative pt-1 px-4">
                                <div class="flex mb-2 items-center justify-between">
                                    <span class="text-[10px] font-semibold uppercase text-purple-600 bg-purple-100 px-2 py-0.5 rounded">Proses</span>
                                    <span class="text-[10px] font-semibold text-purple-600" x-text="Math.round(progress) + '%'"></span>
                                </div>
                                <div class="overflow-hidden h-2 mb-2 text-xs flex rounded bg-purple-100">
                                    <div :style="'width: ' + progress + '%'" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-purple-600 transition-all duration-300 ease-out"></div>
                                </div>
                                <p class="text-[10px] text-gray-400 italic h-4" x-text="statusMessage"></p>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL EDIT METADATA --}}
                    <div x-show="isEditModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 backdrop-blur-sm" x-transition>
                        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg p-6 relative">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Edit Metadata Materi</h3>
                            <form :action="editUrl" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Topik / Materi</label>
                                        <input type="text" name="title" x-model="editData.title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Estimasi JP</label>
                                            <input type="number" name="estimated_meetings" x-model="editData.meetings" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Model Pembelajaran</label>
                                            <select name="learning_model" x-model="editData.model" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                                <option value="Problem Based Learning">Problem Based Learning</option>
                                                <option value="Project Based Learning">Project Based Learning</option>
                                                <option value="Discovery Learning">Discovery Learning</option>
                                                <option value="Inquiry Learning">Inquiry Learning</option>
                                                <option value="Cooperative Learning">Cooperative Learning</option>
                                                <option value="Direct Instruction">Direct Instruction</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Style Cover</label>
                                        <select name="cover_style" x-model="editData.coverStyle" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                            <option value="classic">Klasik</option>
                                            <option value="center_logo">Logo Tengah</option>
                                            <option value="minimal">Minimal</option>
                                            <option value="sunrise">Fajar</option>
                                            <option value="ocean">Samudra</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Dimensi Profil Lulusan</label>
                                        <div class="grid grid-cols-2 gap-2">
                                            @php
                                                // DAFTAR BARU SESUAI REQUEST
                                                $allProfiles = [
                                                    'Keimanan & Ketakwaan',
                                                    'Kewargaan',
                                                    'Penalaran Kritis',
                                                    'Kreativitas',
                                                    'Kolaborasi',
                                                    'Kemandirian',
                                                    'Kesehatan',
                                                    'Komunikasi'
                                                ];
                                            @endphp
                                            @foreach($allProfiles as $p)
                                                <label class="inline-flex items-center">
                                                    <input type="checkbox" name="pancasila_profile[]" value="{{ $p }}" 
                                                        :checked="editData.profiles.includes('{{ $p }}')"
                                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                    <span class="ml-2 text-xs text-gray-600">{{ $p }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-end gap-3">
                                    <button type="button" @click="isEditModalOpen = false" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-medium">Batal</button>
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium shadow">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            @else
                {{-- TAMPILAN RPP BIASA (Optional/Legacy) --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-10 text-center text-gray-500">
                        Mode RPP Kelas (Legacy) - Silakan gunakan Master Plan.
                    </div>
                </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('materialGenerator', () => ({
                // ... existing code ...
            }));
        });

        function promptReject(url) {
            let reason = prompt("Masukkan catatan revisi/penolakan:");
            if (reason) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                let csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                let note = document.createElement('input');
                note.type = 'hidden';
                note.name = 'notes';
                note.value = reason;
                form.appendChild(csrf);
                form.appendChild(note);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('materialGenerator', () => ({
                isProcessing: false,
                progress: 0,
                currentTopic: '',
                statusMessage: 'Menghubungi server AI...',
                messages: [
                    'Menganalisis Capaian Pembelajaran...',
                    'Merumuskan Tujuan & Pemahaman Bermakna...',
                    'Menyusun Langkah Kegiatan (Pendahuluan, Inti, Penutup)...',
                    'Membuat Instrumen Asesmen & Rubrik...',
                    'Menyusun LKPD & Bahan Bacaan...',
                    'Finishing dokumen HTML...',
                    'Sedikit lagi...'
                ],
                
                // DATA MODAL EDIT
                isEditModalOpen: false,
                editData: { title: '', meetings: 0, model: '', profiles: [], coverStyle: 'classic' },
                editUrl: '',

                openEditModal(id, title, meetings, model, profiles, coverStyle) {
                    this.editData = { 
                        title: title, 
                        meetings: meetings, 
                        model: model, 
                        profiles: profiles || [],
                        coverStyle: coverStyle || 'classic'
                    };
                    let baseUrl = "{{ route('lesson-plans.material.update-metadata', 'ID_PLACEHOLDER') }}";
                    this.editUrl = baseUrl.replace('ID_PLACEHOLDER', id);
                    this.isEditModalOpen = true;
                },

                startGenerating(form, topic) {
                    if(!confirm('AI akan menyusun detail Modul Ajar (Informasi Umum, Kegiatan, Asesmen, LKPD) untuk topik ini. Lanjutkan?')) return;

                    this.isProcessing = true;
                    this.currentTopic = topic;
                    this.progress = 0;
                    
                    let duration = 25000; 
                    let interval = 250; 
                    let increment = 95 / (duration / interval); 

                    let timer = setInterval(() => {
                        if (this.progress < 95) {
                            this.progress += increment;
                            let msgIndex = Math.floor((this.progress / 100) * this.messages.length);
                            if(this.messages[msgIndex]) this.statusMessage = this.messages[msgIndex];
                        } else {
                            clearInterval(timer);
                        }
                    }, interval);

                    setTimeout(() => {
                        form.submit(); 
                    }, 500); 
                }
            }));
        });
    </script>
    <style>
        @keyframes gradient { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .animate-gradient { background-size: 200% 200%; animation: gradient 3s ease infinite; }
    </style>
    @endpush
</x-app-layout>
