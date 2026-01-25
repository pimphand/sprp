<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modul Ajar & RPP
        </h2>
    </x-slot>

    <div class="pt-0 pb-8 lg:-mt-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(isset($isReadOnly) && $isReadOnly)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong>Mode Arsip:</strong> Anda sedang melihat data tahun ajaran lalu. Data ini bersifat <em>Read Only</em> (hanya baca).
                            </p>
                        </div>
                    </div>
                </div>
            @endif
            
            {{-- ALERT NOTIFIKASI --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    {{ session('error') }}
                </div>
            @endif

            {{-- PENGATURAN API KEY GURU --}}
            <div class="bg-white border border-indigo-100 shadow-sm sm:rounded-lg p-5 mb-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-indigo-600">Pengaturan AI</p>
                        <h3 class="text-lg font-semibold text-gray-800">Pilih sumber API Key</h3>
                        <p class="text-sm text-gray-500">
                            @php
                                $modeLabel = $currentMode === 'personal' ? 'API Key Pribadi' : 'API Key Sekolah';
                                $status = $currentMode === 'personal'
                                    ? ($personalKeySet ? 'Menggunakan kunci pribadi Anda.' : 'Kunci pribadi belum diset.')
                                    : ($schoolKeyAvailable ? 'Menggunakan kunci dari sekolah.' : 'Subsidi sekolah belum diatur.');
                                $providerLabel = $currentMode === 'personal'
                                    ? strtoupper($personalProvider ?? 'gemini')
                                    : strtoupper($activeProvider ?? 'gemini');
                            @endphp
                            Aktif: <span class="font-semibold text-indigo-700">{{ $modeLabel }}</span> — {{ $status }} Provider: {{ $providerLabel }}.
                        </p>
                    </div>
                    <form method="POST" action="{{ route('lesson-plans.ai-preference') }}" class="flex-1">
                        @csrf
                        <div class="grid md:grid-cols-3 gap-3">
                            <label id="label-school" class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer hover:border-indigo-300 transition-colors {{ $currentMode==='school' ? 'border-indigo-300 bg-indigo-50/60' : 'border-gray-200' }}">
                                <input type="radio" name="mode" value="school" {{ $currentMode === 'school' ? 'checked' : '' }} class="mt-1 text-indigo-600 border-gray-300 focus:ring-indigo-500" onchange="toggleAiMode()">
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-800">Gunakan API Key Sekolah</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $schoolKeyAvailable ? 'Kunci tersedia.' : 'Belum ada kunci sekolah.' }}
                                        @if(!$schoolSubsidyEnabled)
                                            <span class="text-red-500 font-semibold">Subsidi dimatikan oleh admin.</span>
                                        @endif
                                    </p>
                                </div>
                            </label>
                            <label id="label-personal" class="flex items-start gap-3 border rounded-lg p-3 cursor-pointer hover:border-indigo-300 transition-colors {{ $currentMode==='personal' ? 'border-indigo-300 bg-indigo-50/60' : 'border-gray-200' }}">
                                <input type="radio" name="mode" value="personal" {{ $currentMode === 'personal' ? 'checked' : '' }} class="mt-1 text-indigo-600 border-gray-300 focus:ring-indigo-500" onchange="toggleAiMode()">
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-800">Gunakan API Key Pribadi</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $personalKeySet ? 'Kunci pribadi tersimpan (terenkripsi).' : 'Tempel kunci untuk pertama kali.' }}
                                    </p>
                                </div>
                            </label>
                            <div id="personal-settings" class="border rounded-lg p-3 bg-gray-50 transition-opacity {{ $currentMode === 'personal' ? 'opacity-100' : 'opacity-50 pointer-events-none' }}">
                                <label class="text-xs font-semibold text-gray-600 block mb-1">API Key Pribadi (opsional)</label>
                                <input type="password" name="personal_key" class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Isi untuk update/override">
                                <p class="text-[11px] text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah kunci pribadi.</p>
                                <label class="text-xs font-semibold text-gray-600 block mt-3">Provider</label>
                                <select name="personal_provider" class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="gemini" {{ ($personalProvider ?? 'gemini') === 'gemini' ? 'selected' : '' }}>Gemini</option>
                                    <option value="openai" {{ ($personalProvider ?? 'gemini') === 'openai' ? 'selected' : '' }}>OpenAI</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700 shadow">
                                Simpan Preferensi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- BAGIAN TOMBOL ATAS --}}
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Daftar Modul Ajar
                </h2>

                {{-- HANYA SATU TOMBOL UTAMA --}}
                @if(empty($isReadOnly))
                    <a href="{{ route('lesson-plans.create_ai') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-wider hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md transform hover:-translate-y-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        Buat Master Plan Baru
                    </a>
                @endif
            </div>

            {{-- TABS NAVIGASI --}}
            <div class="mb-4 border-b border-gray-200" x-data="{ activeTab: 'my_plans' }">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                    <li class="mr-2" role="presentation">
                        <button @click="activeTab = 'my_plans'" :class="activeTab === 'my_plans' ? 'border-indigo-600 text-indigo-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300'" class="inline-block p-4 rounded-t-lg border-b-2" type="button">Modul Saya</button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button @click="activeTab = 'shared_plans'" :class="activeTab === 'shared_plans' ? 'border-indigo-600 text-indigo-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300'" class="inline-block p-4 rounded-t-lg border-b-2" type="button">
                            Bank Modul Guru Lain
                            <span class="bg-gray-100 text-gray-800 text-xs font-medium ml-2 px-2.5 py-0.5 rounded-full">{{ $sharedMaterials->count() }}</span>
                        </button>
                    </li>
                    @if(isset($pendingPlans) && $pendingPlans->isNotEmpty())
                    <li class="mr-2" role="presentation">
                        <button @click="activeTab = 'pending_plans'" :class="activeTab === 'pending_plans' ? 'border-red-600 text-red-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300'" class="inline-block p-4 rounded-t-lg border-b-2" type="button">
                            Perlu Persetujuan
                            <span class="bg-red-100 text-red-800 text-xs font-medium ml-2 px-2.5 py-0.5 rounded-full">{{ $pendingPlans->count() }}</span>
                        </button>
                    </li>
                    @endif
                </ul>

                {{-- TAB 1: MODUL SAYA --}}
                <div x-show="activeTab === 'my_plans'" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mt-4">
                <div class="p-0"> {{-- Padding 0 agar tabel full width --}}
                    @if($plans->isEmpty())
                        <div class="text-center py-10">
                            <div class="mb-4">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada Modul Ajar</h3>
                            <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat modul ajar pertama Anda.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Master Plan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kelas / Mapel</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kurikulum</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider w-40">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($plans as $plan)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            {{-- KOLOM 1: JUDUL --}}
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    @if($plan->is_master)
                                                        <div class="flex-shrink-0 h-10 w-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mr-3" title="Master Plan">
                                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                                        </div>
                                                    @else
                                                        <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-3" title="RPP Kelas">
                                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <div class="text-sm font-bold text-gray-900">{{ preg_replace('/^master\\s*plan\\s*[-:]*\\s*/i', '', $plan->title) }}</div>
                                                        <div class="text-xs text-gray-500">
                                                            {{ $plan->created_at->format('d M Y') }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            {{-- KOLOM 2: KELAS/MAPEL --}}
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($plan->is_master)
                                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                                        Template Tingkat {{ $plan->grade_level }}
                                                    </span>
                                                @else
                                                    <div class="text-sm text-gray-900 font-medium">{{ $plan->classSubject->subject->name ?? '-' }}</div>
                                                    <div class="text-xs text-indigo-600 font-bold bg-indigo-50 inline-block px-2 py-0.5 rounded mt-1">
                                                        {{ $plan->classSubject->studentClass->name ?? '-' }}
                                                    </div>
                                                @endif
                                            </td>

                                            {{-- KOLOM 3: KURIKULUM --}}
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                                    {{ ucfirst($plan->phase ?? 'Umum') }}
                                                </span>
                                            </td>

                                            {{-- KOLOM 4: AKSI (Satu Kolom Rapi) --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex items-center justify-end gap-3">
                                                    
                                                    {{-- Tombol Detail --}}
                                                    <a href="{{ route('lesson-plans.show', $plan->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold hover:underline">
                                                        Buka Detail
                                                    </a>

                                                    {{-- Tombol Hapus (Hanya jika tidak ReadOnly) --}}
                                                    @if(empty($isReadOnly))
                                                        <form action="{{ route('lesson-plans.destroy', $plan->id) }}" method="POST" 
                                                              onsubmit="return confirm('Yakin ingin menghapus Master Plan ini? Semua materi di dalamnya akan ikut terhapus.');"
                                                              class="inline-block">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-500 hover:text-red-700 p-1.5 rounded-full hover:bg-red-50 transition" title="Hapus Permanen">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                            </button>
                                                        </form>
                                                    @endif

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $plans->links() }}
                        </div>
                    @endif
                </div>
                </div>

                {{-- TAB 2: BANK MODUL (SHARED) --}}
                <div x-show="activeTab === 'shared_plans'" style="display: none;" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mt-4">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800">Bank Modul Ajar (Semua Guru)</h3>
                        <p class="text-xs text-gray-500 mb-4">Menampilkan modul ajar tahun ajaran yang dipilih.</p>
                        @if($sharedMaterials->isEmpty())
                            <p class="text-gray-500 italic">Belum ada modul ajar dari guru lain pada tahun ajaran ini.</p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($sharedMaterials as $material)
                                    @php
                                        $plan = $material->plan;
                                        $avgRating = round((float) ($material->reviews_avg_rating ?? 0), 1);
                                        $reviewCount = (int) ($material->reviews_count ?? 0);
                                        $subjectName = $plan?->classSubject?->subject?->name ?? $plan?->subject?->name ?? 'Mapel';
                                        $className = $plan?->classSubject?->studentClass?->name ?? $plan?->grade_level ?? '-';
                                        $teacherName = $plan?->employee?->user?->name ?? 'Guru';
                                        $status = $material->status ?? 'draft';
                                        $statusLabel = strtoupper($status);
                                        $statusClasses = match ($status) {
                                            'approved' => 'bg-green-100 text-green-800',
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                    @endphp
                                    <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition bg-white">
                                        <div class="flex justify-between items-start">
                                            <span class="{{ $statusClasses }} text-xs font-semibold px-2 py-0.5 rounded">{{ $statusLabel }}</span>
                                            <span class="text-xs text-gray-500">{{ optional($material->updated_at)->format('d M Y') }}</span>
                                        </div>
                                        <h4 class="font-bold text-gray-900 mt-2">{{ $material->title }}</h4>
                                        <p class="text-sm text-gray-600 mt-1">
                                            Oleh: <span class="font-semibold">{{ $teacherName }}</span>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $subjectName }} - Kelas {{ $className }}
                                        </p>
                                        <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                                            <div class="flex items-center gap-1">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3 h-3 {{ $avgRating >= $i ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.449a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.449a1 1 0 00-1.175 0l-3.37 2.449c-.783.57-1.838-.197-1.539-1.118l1.288-3.955a1 1 0 00-.364-1.118L2.08 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"/>
                                                    </svg>
                                                @endfor
                                            </div>
                                            @if($reviewCount > 0)
                                                <span>{{ number_format($avgRating, 1) }} / 5</span>
                                                <span>({{ $reviewCount }} review)</span>
                                            @else
                                                <span>Belum ada review</span>
                                            @endif
                                        </div>
                                        <div class="mt-4 flex gap-2">
                                            <a href="{{ route('lesson-plans.material.preview-copy', $material->id) }}" class="flex-1 text-center px-3 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                                Lihat & Review
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- TAB 3: APPROVAL (PENDING) --}}
                @if(isset($pendingPlans) && $pendingPlans->isNotEmpty())
                <div x-show="activeTab === 'pending_plans'" style="display: none;" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mt-4">
                    <div class="p-0">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-red-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-red-800 uppercase">Guru Pengaju</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-red-800 uppercase">Master Plan</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-red-800 uppercase">Mapel / Kelas</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-red-800 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($pendingPlans as $plan)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-gray-900">{{ $plan->employee->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $plan->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 font-medium">{{ preg_replace('/^master\\s*plan\\s*[-:]*\\s*/i', '', $plan->title) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs rounded bg-gray-100 border">
                                                {{ $plan->classSubject->subject->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('lesson-plans.show', $plan->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold text-xs border border-indigo-200 bg-indigo-50 px-3 py-1 rounded">
                                                    Review Detail
                                                </a>
                                                <form action="{{ route('lesson-plans.approve', $plan->id) }}" method="POST" onsubmit="return confirm('Setujui modul ajar ini?');">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900 font-bold text-xs border border-green-200 bg-green-50 px-3 py-1 rounded">
                                                        Approve
                                                    </button>
                                                </form>
                                                <button type="button" onclick="promptReject('{{ route('lesson-plans.reject', $plan->id) }}')" class="text-red-600 hover:text-red-900 font-bold text-xs border border-red-200 bg-red-50 px-3 py-1 rounded">
                                                    Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <script>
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
                @endif

            </div>
        </div>
    </div>

    <script>
        function toggleAiMode() {
            const mode = document.querySelector('input[name="mode"]:checked').value;
            const labelSchool = document.getElementById('label-school');
            const labelPersonal = document.getElementById('label-personal');
            const personalSettings = document.getElementById('personal-settings');

            if (mode === 'school') {
                labelSchool.classList.add('border-indigo-300', 'bg-indigo-50/60');
                labelSchool.classList.remove('border-gray-200');
                
                labelPersonal.classList.remove('border-indigo-300', 'bg-indigo-50/60');
                labelPersonal.classList.add('border-gray-200');
                
                personalSettings.classList.add('opacity-50', 'pointer-events-none');
            } else {
                labelPersonal.classList.add('border-indigo-300', 'bg-indigo-50/60');
                labelPersonal.classList.remove('border-gray-200');
                
                labelSchool.classList.remove('border-indigo-300', 'bg-indigo-50/60');
                labelSchool.classList.add('border-gray-200');
                
                personalSettings.classList.remove('opacity-50', 'pointer-events-none');
            }
        }
    </script>
</x-app-layout>
