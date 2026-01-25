<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✨ Generator Master Modul Ajar (1 Tahun)
        </h2>
    </x-slot>

    <div class="py-12" x-data="aiGenerator()">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Info Box --}}
            <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 mb-6 shadow-sm">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm text-indigo-700">
                            <strong>Mode Master Plan:</strong> AI akan menyusun Alur Tujuan Pembelajaran (ATP) selama <strong>1 Tahun Ajaran penuh</strong>. 
                            Fase, Model Pembelajaran, dan Profil Pancasila akan dipilihkan otomatis oleh AI sesuai karakteristik setiap materi.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('lesson-plans.generate-master') }}" method="POST" @submit="isLoading = true" x-show="!adoptMode">
                @csrf

                <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-200 space-y-6">
                    
                    {{-- 1. Pilih Mapel & Tingkat --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">
                            Pilih Mata Pelajaran & Tingkat <span class="text-red-500">*</span>
                        </label>
                        <select x-model="selectedAssignment" name="assignment_key" required @change="onAssignmentChange()"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2.5">
                            <option value="">-- Pilih yang Anda Ampu --</option>
                            @foreach($teachingAssignments as $idx => $data)
                                <option value="{{ $idx }}">
                                    {{-- Tampilkan Jurusan jika SMK --}}
                                    {{ $data['subject_name'] }} - Kelas {{ $data['grade_level'] }}
                                    @if(str_contains($data['school_level'], 'SMK') || str_contains($data['school_level'], 'MAK'))
                                        ({{ \Illuminate\Support\Str::limit($data['majors'], 30) }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- INFORMASI JENJANG (READ ONLY UNTUK VERIFIKASI GURU) --}}
                    <div class="mt-1 p-3 bg-blue-50 border border-blue-100 rounded text-sm text-blue-800"
                         x-show="selectedAssignment !== ''">
                        <p class="font-bold mb-1">Konteks AI:</p>
                        <p>Jenjang: <span x-text="currentData.school_level"></span></p>
                        <p>Kurikulum: <span x-text="currentCurriculumLabel"></span></p>

                        {{-- Opsi vokasi khusus SMK/MAK --}}
                        <template x-if="showVocationalOption">
                            <div class="mt-2">
                                <label class="inline-flex items-start gap-2 text-sm text-blue-800">
                                    <input type="checkbox" class="mt-1 rounded border-blue-300 text-indigo-600 focus:ring-indigo-500"
                                           x-model="useVocationalContext">
                                    <span>Gunakan konteks vokasi sesuai jurusan.</span>
                                </label>
                                <p class="text-xs text-blue-600 mt-1" x-show="useVocationalContext && currentData.majors">
                                    Jurusan: <span x-text="currentData.majors"></span>
                                </p>
                                <p class="text-xs text-blue-600 mt-1" x-show="!useVocationalContext">
                                    Konteks vokasi dimatikan.
                                </p>
                            </div>
                        </template>
                    </div>

                    {{-- Data Tersembunyi (Dikirim ke Controller) --}}
                    <input type="hidden" name="subject_id" :value="currentData.subject_id">
                    <input type="hidden" name="grade_level" :value="currentData.grade_level">
                    <input type="hidden" name="subject_name" :value="currentData.subject_name">
                    {{-- Tambahan baru --}}
                    <input type="hidden" name="school_level" :value="currentData.school_level">
                    <input type="hidden" name="majors" :value="currentData.majors">
                    <input type="hidden" name="subject_group_name" :value="currentData.subject_group_name">
                    <input type="hidden" name="use_vocational_context" :value="useVocationalContext ? 1 : 0">
                    <input type="hidden" name="curriculum_type" :value="currentCurriculumType">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- 2. Fase Kurikulum (Otomatis) --}}
                        <div class="bg-gray-50 p-3 rounded border">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">
                                Fase Kurikulum (Otomatis)
                            </label>
                            <input type="text" name="phase" :value="calculatedPhase" readonly
                                   class="w-full bg-transparent border-none p-0 font-semibold text-gray-800 focus:ring-0">
                            <p class="text-[10px] text-gray-400 mt-1">Disesuaikan dengan tingkat kelas.</p>
                        </div>

                        {{-- 3. Durasi JP --}}
                        <div class="bg-gray-50 p-3 rounded border">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">
                                Durasi per JP (Menit)
                            </label>
                            <input type="number" name="duration" x-model="currentData.avg_duration" required
                                   class="w-full bg-white border-gray-300 rounded text-sm focus:ring-indigo-500 h-8">
                            <p class="text-[10px] text-gray-400 mt-1">Berdasarkan data jadwal (bisa diubah).</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded border">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">
                            Kriteria Ketuntasan Minimal (KKM)
                        </label>
                        <input type="number" name="minimum_passing_score" min="0" max="100" step="0.1" value="75"
                               class="w-full bg-white border-gray-300 rounded text-sm focus:ring-indigo-500 h-8">
                        <p class="text-[10px] text-gray-400 mt-1">Dipakai untuk ketuntasan modul di jurnal penilaian.</p>
                    </div>

                    {{-- 4. Catatan Khusus --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">
                            Catatan Khusus untuk AI (Opsional)
                        </label>
                        <textarea name="notes" rows="2"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="Contoh: Sekolah kami berbasis lingkungan hidup, tolong kaitkan materi dengan Adiwiyata..."></textarea>
                    </div>

                    {{-- Submit --}}
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4">
                        <a href="{{ route('lesson-plans.index') }}"
                           class="inline-flex items-center px-5 py-3 bg-white border border-gray-300 rounded-md font-semibold text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                            Kembali
                        </a>
                        <button type="submit"
                                class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-indigo-700 focus:ring ring-indigo-300 transition shadow-lg transform hover:-translate-y-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                            Generate Master Plan (1 Tahun)
                        </button>
                    </div>
                </div>
            </form>

            {{-- Card Adopsi --}}
            <div x-show="adoptMode" class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-green-50 border border-green-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-green-800">Master Plan tersedia</h3>
                    <p class="text-sm text-green-700 mt-1">
                        Master Plan untuk mapel ini sudah ada, dibuat oleh <span class="font-semibold" x-text="existing.author_name"></span>.
                    </p>
                    <p class="text-xs text-gray-600 mt-1">Anda bisa menyalin tanpa generate AI.</p>
                    <form :action="adoptUrl" method="POST" class="mt-4 flex flex-col sm:flex-row gap-3">
                        @csrf
                        <input type="hidden" name="adopt_id" :value="existing.plan_id">
                        <button type="submit" class="px-5 py-3 bg-green-600 text-white rounded-lg font-semibold shadow hover:bg-green-700">
                            Salin ke Rencana Saya
                        </button>
                        <button type="button" @click="cancelAdopt()"
                                class="px-5 py-3 bg-white border border-green-200 text-green-800 rounded-lg font-semibold shadow hover:bg-green-50">
                            Batal
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Loading Overlay --}}
        <div x-show="isLoading" style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-80 backdrop-blur-sm">
            <div class="bg-white p-8 rounded-xl shadow-2xl text-center max-w-sm mx-4">
                <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-indigo-600 mx-auto mb-4"></div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">AI Sedang Meracik Kurikulum...</h3>
                <p class="text-gray-600 text-sm mb-4">
                    Menyusun ATP 1 Tahun, menentukan Model Pembelajaran, dan memilih Profil Pancasila yang relevan.
                </p>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-indigo-600 h-2 rounded-full animate-pulse w-full"></div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('aiGenerator', () => ({
                isLoading: false,
                assignments: @json($teachingAssignments),
                selectedAssignment: '',
                adoptMode: false,
                existing: { exists: false, author_name: '', plan_id: null },
                useVocationalContext: false,
                
                get currentData() {
                    if (this.selectedAssignment === '') {
                        return {
                            subject_id: '',
                            subject_name: '',
                            subject_group_name: '',
                            grade_level: '',
                            avg_duration: 45,
                            school_level: 'SMA', // default value
                            majors: ''
                        };
                    }
                    return this.assignments[this.selectedAssignment];
                },
                get showVocationalOption() {
                    const level = this.currentData.school_level || '';
                    return level.includes('SMK') || level.includes('MAK');
                },
                get currentCurriculumType() {
                    return this.isReligiousSubject() ? 'kemenag' : 'merdeka';
                },
                get currentCurriculumLabel() {
                    return this.isReligiousSubject()
                        ? 'Kemenag (Kurikulum Cinta)'
                        : 'Merdeka (Kemendikdasmen)';
                },

                get calculatedPhase() {
                    const data = this.currentData;
                    const grade = parseInt(data.grade_level);
                    let level = data.school_level || 'SMA'; // Default SMA jika kosong

                    if (!grade) return '-';

                    // Tentukan Label Jenjang
                    let labelLevel = level; 
                    if (level === 'SMK' || level === 'MAK') labelLevel = 'SMK';
                    if (level === 'MA' || level === 'MTS' || level === 'MI') labelLevel = 'MA';

                    // Logika Fase Kurikulum Merdeka
                    if (grade <= 2) return `Fase A (${labelLevel} Kelas 1-2)`;
                    if (grade <= 4) return `Fase B (${labelLevel} Kelas 3-4)`;
                    if (grade <= 6) return `Fase C (${labelLevel} Kelas 5-6)`;
                    if (grade <= 9) return `Fase D (${labelLevel} Kelas 7-9)`;
                    if (grade == 10) return `Fase E (${labelLevel} Kelas 10)`;
                    if (grade >= 11) return `Fase F (${labelLevel} Kelas 11-12)`;
                    
                    return '-';
                },
                isReligiousSubject() {
                    const subject = (this.currentData.subject_name || '').toLowerCase();
                    const group = (this.currentData.subject_group_name || '').toLowerCase();
                    const haystack = `${subject} ${group}`;
                    const keywords = [
                        'agama', 'keagamaan', 'pai', 'akidah', 'akhlak', 'fiqih', 'fikih',
                        'hadis', 'hadits', 'quran', 'alquran', 'al-quran', 'tafsir',
                        'tahfiz', 'tahfidz', 'sirah', 'siroh', 'ski', 'ulumul',
                        'bahasa arab', 'arab', 'kristen', 'katolik', 'hindu',
                        'budha', 'buddha', 'konghucu', 'khonghucu'
                    ];
                    return keywords.some((keyword) => haystack.includes(keyword));
                },

                get adoptUrl() {
                    return this.existing.plan_id ? "{{ url('/guru/rpp/adopt-master') }}/" + this.existing.plan_id : '#';
                },
                onAssignmentChange() {
                    const majors = (this.currentData.majors || '').trim();
                    this.useVocationalContext = this.showVocationalOption && majors !== '';
                    this.checkExisting();
                },

                checkExisting() {
                    if (!this.currentData.subject_id || !this.currentData.grade_level) {
                        this.adoptMode = false;
                        return;
                    }
                    const payload = {
                        subject_id: this.currentData.subject_id,
                        grade_level: this.currentData.grade_level,
                        _token: '{{ csrf_token() }}'
                    };

                    fetch("{{ route('lesson-plans.check-existing-master') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.exists) {
                            this.existing = data;
                            this.adoptMode = true;
                        } else {
                            this.existing = { exists: false, author_name: '', plan_id: null };
                            this.adoptMode = false;
                        }
                    })
                    .catch(() => {
                        this.adoptMode = false;
                    });
                },

                cancelAdopt() {
                    this.adoptMode = false;
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
