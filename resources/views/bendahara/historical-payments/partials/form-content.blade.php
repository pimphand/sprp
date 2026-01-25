@php
    // ==============================
    // Inisialisasi variabel dasar
    // ==============================
        /** @var bool $hasPayments */
    $hasPayments = (bool)($hasPayments ?? false);
    $feeType->type = $feeType->type ?? 'lainnya';
    $feeType->target_grade_level = $feeType->target_grade_level ?? '';

    // Tentukan mode target
    $targetMode = 'grade';
    if (old('target_mode')) {
        $targetMode = old('target_mode');
    } elseif ($isEdit && $feeType->specific_students) {
        $targetMode = 'specific';
    } elseif ($isEdit && $feeType->target_grade_level === 'individual') {
        $targetMode = 'specific';
    }

    // ==============================
    // Ambil siswa pengecualian & spesifik
    // ==============================
    $selectedExcluded = \App\Models\Student::whereIn('id', $selectedExcludedStudents ?? [])
        ->get(['id', \DB::raw("full_name || ' (' || nis || ')' as text")]);

    $selectedSpecific = \App\Models\Student::whereIn('id', $selectedSpecificStudents ?? [])
        ->get(['id', \DB::raw("full_name || ' (' || nis || ')' as text")]);

    // ==============================
    // Format data untuk JavaScript (TomSelect)
    // ==============================
    $initialExcluded = $selectedExcluded->map(function ($s) {
        return [
            'id'   => $s->id,
            'name' => $s->text ?? '',
            'nisn' => '',
        ];
    })->values()->all();

    $initialSpecific = $selectedSpecific->map(function ($s) {
        return [
            'id'   => $s->id,
            'name' => $s->text ?? '',
            'nisn' => '',
        ];
    })->values()->all();
@endphp

{{-- 
    PENTING: Kita kirim data dari PHP ke Alpine melalui atribut data-* di form.
--}}
<form id="feeTypeForm" method="POST" action="{{ $actionUrl }}"
      x-data="feeFormManager(
        @js(old('type', $feeType->type)),
        @js($targetMode),
        @js(old('target_grades', $selectedLevels)),
        @js($academic_year_id),                // <-- kita expose jadi properti Alpine
        @js($gradeLevels->toArray()),
        @js($initialExcluded),
        @js($initialSpecific),
        @js($hasPayments)                      // <-- expose hasPayments ke Alpine
      )">
    <input type="hidden" name="academic_year_id" :value="yearId">
    @csrf
    @if($isEdit ?? false) @method('PUT') @endif

    <div class="space-y-6">
        {{-- ==================== TIPE ==================== --}}
        <div>
            <label class="block font-medium text-sm text-gray-700">Tipe</label>
            <select name="type" x-model="feeType" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
                <option value="lainnya">Lainnya (Ujian, Gedung, dll)</option>
                <option value="bulanan">Bulanan (SPP)</option>
            </select>
            @if($isEdit && ($hasPayments ?? false))
                <p class="text-xs text-red-600 mt-1">Tipe tidak bisa diubah karena sudah ada pembayaran.</p>
            @endif
        </div>

        {{-- ==================== NAMA & NOMINAL ==================== --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div x-show="feeType === 'lainnya'" x-transition>
            <label for="name" class="block font-medium text-sm text-gray-700">Nama Biaya</label>

            @if(($isEdit ?? false) && ($hasPayments ?? false))
            {{-- disabled di UI + kirim nilai lama lewat hidden agar validasi tidak gagal --}}
            <input type="text" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100"
                    value="{{ old('name', $feeType->name ?? '') }}" disabled>
            <input type="hidden" name="name" value="{{ old('name', $feeType->name ?? '') }}">
            <p class="text-xs text-yellow-700 mt-1">Terkunci karena sudah ada pembayaran.</p>
            @else
            <input type="text" name="name" id="name"
                    value="{{ old('name', $feeType->name ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    placeholder="Contoh: Uang Gedung">
            @endif
        </div>

        <div :class="feeType === 'lainnya' ? '' : 'md:col-span-2'">
            <label for="amount" class="block font-medium text-sm text-gray-700">Nominal (Rp)</label>

            @if(($isEdit ?? false) && ($hasPayments ?? false))
            {{-- disabled di UI + kirim nilai lama lewat hidden agar validasi 'required' tetap terpenuhi --}}
            <input type="number" id="amount"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100"
                    value="{{ old('amount', $feeType->amount ?? '') }}" disabled>
            <input type="hidden" name="amount" value="{{ old('amount', $feeType->amount ?? '') }}">
            <p class="text-xs text-yellow-700 mt-1">Nominal terkunci karena sudah ada pembayaran.</p>
            @else
            <input type="number" name="amount" id="amount"
                    value="{{ old('amount', $feeType->amount ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @endif
        </div>
        </div>

        {{-- ==================== JATUH TEMPO ==================== --}}
        <div x-show="feeType === 'lainnya'" x-transition>
            <label for="start_billing_date" class="block font-medium text-sm text-gray-700">
                Tanggal Jatuh Tempo
            </label>
            <input type="date" name="start_billing_date" id="start_billing_date"
                   value="{{ old('start_billing_date', isset($feeType->start_billing_date) ? \Carbon\Carbon::parse($feeType->start_billing_date)->format('Y-m-d') : '') }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                   {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
        </div>

        {{-- ==================== TANGGAL BULANAN ==================== --}}
        <div x-show="feeType === 'bulanan'" x-transition>
            <label for="due_day" class="block font-medium text-sm text-gray-700">
                Tanggal Jatuh Tempo Setiap Bulan
            </label>
            <input type="number" name="due_day" id="due_day"
                   value="{{ old('due_day', $feeType->due_day ?? 10) }}" min="1" max="28"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                   {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
        </div>

        {{-- ==================== OPSIONAL ==================== --}}
        <div class="md:col-span-2 mb-2">
            <label class="inline-flex items-start gap-3">
                <input type="checkbox" id="is_optional" name="is_optional" value="1"
                       class="mt-1 rounded border-gray-300"
                       {{ old('is_optional', $feeType->is_optional ?? false) ? 'checked' : '' }}
                       {{ isset($hasPayments) && $hasPayments ? 'disabled' : '' }}>
                <span>
                    <span class="font-semibold text-gray-800">Biaya Opsional</span>
                    <span class="block text-sm text-gray-500">Menandai biaya sebagai sukarela / non-wajib.</span>
                </span>
            </label>
        </div>

        {{-- ==================== TARGET PENERIMA ==================== --}}
        <div class="border-t pt-6">
            <h4 class="text-base font-semibold text-gray-800 mb-2">Target Penerima Tagihan</h4>

            <input type="hidden" name="target_mode" :value="targetMode">

<div class="flex rounded-md shadow-sm mb-4">
    <button type="button" @click="targetMode = 'grade'"
            :disabled="{{ $hasPayments ? 'true' : 'false' }}"
            :class="targetMode === 'grade' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
            class="flex-1 px-4 py-2 border border-gray-300 rounded-l-md">
        Per Tingkat
    </button>
    <button type="button" @click="targetMode = 'specific'"
            :disabled="{{ $hasPayments ? 'true' : 'false' }}"
            :class="targetMode === 'specific' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
            class="flex-1 px-4 py-2 border border-gray-300 rounded-r-md">
        Siswa Spesifik (Pindahan)
    </button>
</div>

            @if($isEdit && ($hasPayments ?? false))
                <p class="text-xs text-red-600 -mt-2 mb-4">
                    Target tidak bisa diubah karena sudah ada pembayaran.
                </p>
            @endif

            {{-- === Per Tingkat === --}}
            <div x-show="targetMode === 'grade'" class="space-y-4 border rounded-md p-4 bg-gray-50" x-transition>
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-full">
                        <label class="flex items-center">
                            <input type="checkbox" id="checkAllGrades" 
                                   @change="toggleAllGrades($event.target.checked)"
                                   class="rounded border-gray-300 text-blue-600 shadow-sm"
                                   {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
                            <span class="ml-2 font-medium">Semua Tingkat</span>
                        </label>
                    </div>
                    @forelse($gradeLevels as $level)
                        <label class="flex items-center">
                            <input type="checkbox" name="target_grades[]" value="{{ $level }}"
                                   x-model="selectedGrades" @change="updateGradeCheck"
                                   class="rounded border-gray-300 text-blue-600 shadow-sm grade-checkbox"
                                   {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
                            <span class="ml-2">Tingkat {{ $level }}</span>
                        </label>
                    @empty
                        <p class="col-span-full text-sm text-gray-500">
                            Tidak ada data kelas/tingkat di tahun ajaran ini.
                        </p>
                    @endforelse
                </div>

                <button type="button" @click="showExclude = !showExclude" :disabled="selectedGrades.length === 0"
                        class="text-sm text-blue-600 hover:text-blue-800 disabled:text-gray-400">
                    <span x-show="!showExclude">Kecualikan Siswa →</span>
                    <span x-show="showExclude" x-cloak>← Sembunyikan Pengecualian</span>
                </button>

                <div x-show="showExclude" x-cloak x-transition>
                    <label for="excluded_students" class="block text-sm font-medium text-gray-700">
                        Siswa yang Dikecualikan
                    </label>

                    {{-- ✅ tetap aktif walau sudah ada pembayaran --}}
                    <select id="excluded_students" name="excluded_students[]" multiple></select>

                    <p class="text-xs text-gray-500 mt-1">Pilih siswa yang tidak akan menerima tagihan ini.</p>
                </div>
            </div>

            {{-- === Siswa Spesifik === --}}
            <div x-show="targetMode === 'specific'" class="border rounded-md p-4 bg-gray-50" x-transition x-cloak>
                <label for="specific_students" class="block text-sm font-medium text-gray-700">Pilih Siswa</label>

                {{-- ✅ tetap aktif walau sudah ada pembayaran --}}
                <select id="specific_students" name="specific_students[]" multiple></select>

                <p class="text-xs text-gray-500 mt-1">
                    Buat tagihan hanya untuk siswa yang dipilih. Gunakan ini untuk siswa pindahan.
                </p>
            </div>
        </div>
    </div>

    <div id="form-error" class="text-sm text-red-600 hidden mt-4"></div>
</form>
@if($hasPayments)
<p class="text-xs text-amber-600 mt-2">
Hanya daftar siswa & opsi "Biaya Opsional" yang dapat diubah karena sudah ada pembayaran.
</p>
@endif
<script>
    // Kirim data siswa agar TomSelect langsung muncul
    window.modalInitialExcluded = @json($initialExcluded);
    window.modalInitialSpecific = @json($initialSpecific);
</script>
