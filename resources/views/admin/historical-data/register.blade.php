<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Lengkapi Data Historis (Tahap 3): Registrasi Siswa untuk T.A. {{ $historicalYear->name }}
    </h2>
  </x-slot>

  @php
    // ... (Blok PHP di atas sini SAMA, tidak ada perubahan) ...
$sourceBuckets = collect($unenrolledStudentsByClass ?? [])
      ->map(function ($g) {
        $key = ($g['source_id'] ?? 0) . '|||' . $g['class_name'];
        return [
          'key'     => $key,
          'label'   => $g['class_name'].' — '.$g['source_year'],
          'students'=> $g['students']->map(function($enr){
            $s = $enr->student;
            return [
              'id'   => $enr->student_id,
              'nis'  => $s->nis ?? $s->nisn ?? '',
              'name' => $s->full_name ?? 'Tanpa Nama',
            ];
          })->values(),

          // --- TAMBAHKAN BARIS INI ---
          'is_primary' => (bool) ($g['is_primary_source'] ?? false),
          
        ];
      })->values();

    $targetOptions = ($classes ?? collect())->map(fn($c)=>['id'=>$c->id,'name'=>$c->name])->values();

$enrolledByClass = [];
    if(isset($enrolledStudentsByClass)){
      foreach($enrolledStudentsByClass as $group){
        foreach($group as $enr){ // $enr adalah enrollment di T.A. HISTORIS

          // --- UBAHAN: Cari data enrollment SUMBER-nya ---
          $sourceEnrollment = $sourceEnrollmentsMap->get($enr->student_id);
          $source_key = null;
          if ($sourceEnrollment) {
              // Buat 'source_key' (format: "year_id|||class_name")
              $className = $sourceEnrollment->studentClass?->name ?? 'Tanpa Kelas';
              $yearId = $sourceEnrollment->academic_year_id;
              $source_key = $yearId . '|||' . $className;
          }
          // --- AKHIR UBAHAN ---

          $enrolledByClass[$enr->class_id][] = [
            'id'            => $enr->student_id,
            'enrollment_id' => $enr->id,
            'nis'           => $enr->student->nis ?? $enr->student->nisn ?? '',
            'name'          => $enr->student->full_name ?? 'Tanpa Nama',
            'start_date'    => $enr->start_date,
            'has_bills'     => (bool) ($enr->bills()->exists()),
            
            // --- UBAHAN: Selipkan source_key ---
            'source_key'    => $source_key
          ];
        }
      }
    }
  @endphp

  <div
    x-data="historicalEnroll({
      buckets: @js($sourceBuckets),
      targets: @js($targetOptions),
      enrolledByClass: @js($enrolledByClass),
      historicalYearId: @js($historicalYear->id),
      historicalYearName: @js($historicalYear->name),
      defaultStartDate: @js(optional($historicalYear->start_date)->format('Y-m-d')),
      defaultEndDate: @js($historicalYearEndDate ?? null),
      canAct: @js($is_active_year === true),
      csrf: @js(csrf_token()),
      urls: {
        register: @js(route('admin.historical-data.register.process')),
        cancelBase: '/admin/historical-data/enrollment',
        updateBase: '/admin/historical-data/enrollment',
      }
    })"
    class="space-y-2"
  >
  <div class="flex justify-start">
      <a href="{{ route('admin.historical-data.setup.show', ['academic_year_id' => $historicalYear->id]) }}"
         class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:border-gray-800 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
        &larr; Kembali ke Tahap 2
      </a>
    </div>
    {{-- Banner mode readonly --}}
    <template x-if="!canAct">
      <div class="p-4 mb-1 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
        <span class="font-medium">Mode Hanya Lihat!</span> Anda harus berada di tahun ajaran aktif untuk bisa mengubah data historis.
      </div>
    </template>

    {{-- ====== 2 Panel ====== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

      {{-- ========== KIRI: SUMBER ========== --}}
      <section class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-semibold">Pilih Siswa (Sumber)</h3>
          <span class="text-xs text-gray-500" x-text="`Ringkasan Sumber Data`"></span>
        </div>

        {{-- Panel Ringkasan sudah dihapus --}}

        <div class="mt-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kelas (Sumber TA)</label>
          <select class="w-full rounded-md border-gray-300 text-sm"
                  x-model="selectedBucketKey" @change="onSelectBucket">
            <option value="">-- Pilih Kelas Sumber --</option>
            <template x-for="b in bucketMap" :key="b.key">
            <option :value="b.key" 
                    x-text="`${b.label} (${b.students.length} siswa)`"
                    {{-- UBAHAN: Tambahkan :class --}}
                    :class="!b.is_primary ? 'bg-yellow-100 text-yellow-800 font-medium' : ''">
            </option>
            </template>
          </select>
        </div>

        <div class="mt-4 border rounded-md">
          <div class="px-3 py-2 border-b text-sm font-medium text-gray-700 flex items-center justify-between">
            <span x-text="currentSourceLabel() || 'Daftar Siswa'"></span>
            <button type="button"
                    class="text-xs px-2 py-1 rounded bg-blue-600 text-white disabled:opacity-50"
                    :disabled="!canAct || checkedLeft.size===0"
                    @click="moveCheckedToRight">
              Tambah yg dipilih
            </button>
          </div>

          <div id="leftList" class="p-2 min-h-[260px]">
            <template x-if="leftStudents.length === 0">
              <div class="text-sm text-gray-500 px-2 py-4">Pilih kelas sumber terlebih dahulu.</div>
            </template>

            <template x-for="stu in leftStudents" :key="`L-${stu.id}`">
              <div
                class="flex items-center gap-3 px-3 py-2 border-b last:border-b-0 hover:bg-gray-50 cursor-pointer select-none"
                :data-id="stu.id"
                @click="toggleChecked(stu.id, !$el.querySelector('input[type=checkbox]').checked)"
              >
                <input type="checkbox" class="rounded border-gray-300"
                       :checked="checkedLeft.has(stu.id)"
                       @click.stop
                       @change="toggleChecked(stu.id, $event.target.checked)">
                <div class="flex-1">
                  <div class="text-sm font-medium" x-text="stu.name"></div>
                  <div class="text-xs text-gray-500" x-text="stu.nis"></div>
                </div>
                <button type="button" class="text-[11px] px-2 py-1 rounded border"
                        :disabled="!canAct"
                        @click.stop="moveOneToRight(stu.id)">
                  &rarr; Pindah
                </button>
              </div>
            </template>
          </div>

          <div class="px-3 py-2 border-t text-xs text-gray-500">
            {{-- UBAHAN: Menghilangkan sisa teks drag --}}
            Tips: klik baris untuk centang, lalu <em>Tambah yg dipilih</em>.
          </div>
        </div>
      </section>

      {{-- ========== KANAN: TUJUAN ========== --}}
      <section class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-semibold">Kelas Tujuan (T.A. {{ $historicalYear->name }})</h3>
          <span class="text-xs text-gray-500" x-text="rightStudents.length + ' siswa'"></span>
        </div>

        <div class="mt-3">
          <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kelas Tujuan</label>
          <select class="w-full rounded-md border-gray-300 text-sm"
                  x-model="targetClassId" @change="onChangeTarget">
            <option value="">-- Pilih Kelas Tujuan --</option>
            <template x-for="t in targets" :key="t.id">
              <option :value="t.id" x-text="t.name"></option>
            </template>
          </select>
        </div>

        <div class="mt-4 border rounded-md">
        <div class="px-3 py-2 border-b text-sm font-medium text-gray-700 flex items-center justify-between">
            <span x-text="currentTargetLabel() || 'Daftar Siswa'"></span>
            <span class="text-xs text-gray-500" x-text="`${rightStudents.length} siswa`"></span>
          </div>

          <div id="rightList" class="p-2 min-h-[260px]">
            <template x-if="targetClassId === ''">
              <div class="text-sm text-gray-500 px-2 py-4">Pilih kelas tujuan terlebih dahulu…</div>
            </template>

            <template x-if="targetClassId !== '' && rightStudents.length === 0">
              {{-- UBAHAN: Menghilangkan sisa teks drag --}}
              <div class="text-sm text-gray-500 px-2 py-4">Pilih siswa dari panel kiri.</div>
            </template>

            <template x-for="stu in rightStudents" :key="`R-${stu.id}-${stu.enrollment_id || 'new'}`">
              <div
                class="flex items-center gap-3 px-3 py-2 border-b last:border-b-0 hover:bg-gray-50 select-none"
                :data-id="stu.id"
              >
                <div class="flex-1">
                  <div class="text-sm font-medium">
                    <span x-text="stu.name"></span>
                    <span class="ml-2 text-[10px] px-2 py-0.5 rounded bg-green-100 text-green-700 align-middle"
                          x-show="!!stu.enrollment_id">Terdaftar</span>
                  </div>
                  <div class="text-xs text-gray-500" x-text="stu.nis"></div>
                </div>

                {{-- tanggal masuk --}}
                <div class="flex items-center gap-2">
<input type="date"
       class="rounded-md border-gray-300 text-xs"
       {{-- UBAHAN: Tampilkan default JIKA stu.start_date (dari DB) null --}}
       :value="stu.start_date || defaultStartDate" 
       :disabled="!canAct || stu.has_bills"
       :min="defaultStartDate || undefined"
       :max="defaultEndDate || undefined"
       @change="onChangeStartDate(stu, $event.target.value)"
>
                  <template x-if="stu.has_bills">
                    <span class="text-[10px] text-gray-500">h/bb/ttt</span>
                  </template>
                </div>

                {{-- batalkan --}}
                <template x-if="canAct && !stu.has_bills && !!stu.enrollment_id">
                  <button type="button"
                          class="text-xs text-red-600 hover:underline"
                          @click="cancelEnroll(stu)">
                    Batalkan
                  </button>
                </template>
              </div>
            </template>
          </div>

          <div class="px-3 py-2 border-t text-xs text-gray-500">
            {{-- UBAHAN: Menghilangkan sisa teks drag --}}
            Gunakan tombol 'Batalkan' untuk mengembalikan siswa (hanya untuk yang belum punya tagihan).
          </div>
        </div>
      </section>
    </div>

    {{-- ... (Panel Impor Alumni SAMA, tidak ada perubahan) ... --}}
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        @php
          $highestGrade = $highestGrade ?? 12;
          $example = $highestGrade === 12 ? 'XII TKR 1' : ($highestGrade === 9 ? 'IX A' : 'VI A');
        @endphp
        <h3 class="text-lg font-semibold border-b pb-2 mb-4">
          Langkah 3.B: Impor Alumni (Lulusan Tingkat {{ $highestGrade }})
        </h3>
        <p class="text-sm text-gray-600 mb-4">
          Gunakan fitur ini untuk mengimpor data siswa yang status terakhirnya adalah 'lulus'
          dari tingkat {{ $highestGrade }} pada tahun ajaran <strong>{{ $historicalYear->name }}</strong>.
        </p>
        <form action="{{ route('admin.historical-data.register.import-alumni') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="academic_year_id" value="{{ $historicalYear->id }}">
          <label class="block text-sm font-medium text-gray-700">Pilih File Excel Alumni</label>
          <input type="file" name="alumni_file" class="mt-1 block w-full text-sm text-gray-500
            file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm
            file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
          <p class="mt-1 text-xs text-gray-500">Format kolom: <code>nis</code>, <code>nama_lengkap</code>, <code>nama_kelas_terakhir</code> (Contoh: {{ $example }})</p>
          <div class="flex justify-end mt-4">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg"
              @if(!$is_active_year) disabled @endif>Impor Data Alumni</button>
          </div>
        </form>
      </div>
    </div>

    {{-- ... (Panel TOASTS SAMA, tidak ada perubahan) ... --}}
    <div x-show="$store.toasts.items.length"
         class="fixed bottom-4 right-4 z-50 space-y-2">
      <template x-for="t in $store.toasts.items" :key="t.id">
        <div class="px-4 py-3 rounded shadow text-white"
             :class="t.type==='error' ? 'bg-red-600' : (t.type==='warn' ? 'bg-amber-600' : 'bg-emerald-600')"
             x-text="t.text"></div>
      </template>
    </div>
  </div>

  @push('scripts')
    {{-- UBAHAN: Script SortableJS (drag & drop) dihapus --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script> --}}

    <script>
      document.addEventListener('alpine:init', () => {
        // Store untuk toasts
        Alpine.store('toasts', {
          items: [],
          push(text, type='success', timeout=2800){
            const id = Date.now() + Math.random();
            this.items.push({id, text, type});
            setTimeout(()=> this.items = this.items.filter(i=>i.id!==id), timeout);
          }
        });
      });

      function historicalEnroll(cfg){
        return {
          // ---- state utama ----
          canAct: cfg.canAct ?? false,
          historicalYearId: cfg.historicalYearId,
          historicalYearName: cfg.historicalYearName,
          defaultStartDate: cfg.defaultStartDate || null,
          defaultEndDate: cfg.defaultEndDate || null,
          csrf: cfg.csrf,
          urls: cfg.urls,

          // clone data utama agar tidak merusak state asli saat di-splice
          bucketMap: JSON.parse(JSON.stringify(cfg.buckets || [])),
          targets: cfg.targets || [],
          enrolledByClass: cfg.enrolledByClass || {},

          selectedBucketKey: '',
          targetClassId: '',

          leftStudents: [],
          rightStudents: [],

          checkedLeft: new Set(),

          // ---- helpers ----
          currentSourceLabel(){
            const b = this.bucketMap.find(x => x.key === this.selectedBucketKey);
            return b ? b.label : '';
          },
currentTargetLabel(){
            if (!this.targetClassId) return ''; // Biarkan default
            const t = this.targets.find(x => String(x.id) === String(this.targetClassId));
            
            {{-- UBAHAN 2: Tambahkan T.A. di header --}}
            if (t && this.historicalYearName) {
              return `${t.name} — ${this.historicalYearName}`;
            }
            return t ? t.name : '';
          },

          // ---- init ----
          init(){
            const savedSrc = localStorage.getItem('hist_src_key');
            const savedDst = localStorage.getItem('hist_dst_class');

            // --- UBAHAN 1 (FIX PERSISTENCE) ---
            if (this.bucketMap.length > 0) {
              let foundBucket = null;
              if (savedSrc) {
                foundBucket = this.bucketMap.find(b => b.key === savedSrc);
              }
              this.selectedBucketKey = foundBucket ? foundBucket.key : '';
              this.onSelectBucket(false);
            }

            if (this.targets.length > 0) {
              let foundTarget = null;
              if (savedDst) {
                // Cari target yg ID-nya (number) sama dengan savedDst (string)
                foundTarget = this.targets.find(t => String(t.id) === String(savedDst));
              }
              // Set ke ID numerik asli, BUKAN string dari localStorage
              this.targetClassId = foundTarget ? foundTarget.id : '';
              this.onChangeTarget(false);
            }
            // --- AKHIR UBAHAN 1 ---
          },

          // ---- pilih kelas sumber ----
          onSelectBucket(persist = true){
            const b = this.bucketMap.find(x => x.key === this.selectedBucketKey);
            this.leftStudents = b ? JSON.parse(JSON.stringify(b.students)) : [];
            this.checkedLeft.clear();
            if (persist) localStorage.setItem('hist_src_key', this.selectedBucketKey);
          },

          // ---- pilih kelas tujuan ----
          onChangeTarget(persist = true){
            const list = this.enrolledByClass[this.targetClassId] || [];
            this.rightStudents = JSON.parse(JSON.stringify(list));
            if (persist) localStorage.setItem('hist_dst_class', this.targetClassId || '');
          },

          // ---- centang kiri ----
          toggleChecked(id, checked){
            if (checked) this.checkedLeft.add(id);
            else this.checkedLeft.delete(id);
          },

          // ---- pindahkan satu / banyak ----
          moveOneToRight(id){
            if (!this.canAct || !this.targetClassId) {
              Alpine.store('toasts').push('Pilih kelas tujuan dulu.', 'warn');
              return;
            }
            const idx = this.leftStudents.findIndex(s=>s.id===id);
            if (idx < 0) return;

            // Hapus dari panel kiri
            const raw = this.leftStudents.splice(idx,1)[0];
            
            // --- UBAHAN 2 (FIX BATALKAN) ---
            // Tandai asalnya darimana (source_key)
            const item = {
              ...raw,
              start_date: this.defaultStartDate,
              has_bills:false,
              enrollment_id:null,
              source_key: this.selectedBucketKey // <-- Tanda asal
            };
            
            // Hapus juga dari data master bucketMap
            const sourceBucket = this.bucketMap.find(b => b.key === this.selectedBucketKey);
            if (sourceBucket) {
              sourceBucket.students = sourceBucket.students.filter(s => s.id !== id);
            }
            // --- AKHIR UBAHAN 2 ---

            // hindari duplikat
            if (!this.rightStudents.some(s=>s.id===item.id)){
              this.rightStudents.push(item);
              this._autoRegister(item);
            }
          },

          moveCheckedToRight(){
            if (!this.canAct || !this.targetClassId) {
              Alpine.store('toasts').push('Pilih kelas tujuan dulu.', 'warn');
              return;
            }
            const ids = Array.from(this.checkedLeft);
            if (ids.length === 0) return;

            const moving = this.leftStudents.filter(s=>ids.includes(s.id));
            
            // Hapus dari panel kiri
            this.leftStudents = this.leftStudents.filter(s=>!ids.includes(s.id));
            
            // --- UBAHAN 2 (FIX BATALKAN) ---
            // Hapus juga dari data master bucketMap
            const sourceBucket = this.bucketMap.find(b => b.key === this.selectedBucketKey);
            if (sourceBucket) {
              sourceBucket.students = sourceBucket.students.filter(s => !ids.includes(s.id));
            }
            // --- AKHIR UBAHAN 2 ---

            moving.forEach(raw => {
              // --- UBAHAN 2 (FIX BATALKAN) ---
              // Tandai asalnya darimana (source_key)
              const item = {
                ...raw,
                start_date: this.defaultStartDate,
                has_bills:false,
                enrollment_id:null,
                source_key: this.selectedBucketKey // <-- Tanda asal
              };
              // --- AKHIR UBAHAN 2 ---

              if (!this.rightStudents.some(s=>s.id===item.id)){
                this.rightStudents.push(item);
                this._autoRegister(item);
              }
            });
            this.checkedLeft.clear();
          },

          // ---- auto register ke backend per-siswa ----
          _autoRegister(stu) {
            if (!this.canAct) return;
            if (!this.targetClassId) return;

            const studentId = stu.id;
            const fd = new FormData();
            fd.append('_token', this.csrf);
            fd.append('academic_year_id', this.historicalYearId);
            fd.append('class_id', this.targetClassId);
            fd.append('student_ids[]', studentId);
            if (stu.start_date) fd.append(`start_dates[${studentId}]`, stu.start_date);

            fetch(this.urls.register, {
              method: 'POST',
              body: fd,
              headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
              .then(r => r.json().catch(() => ({})).then(j => ({ ok: r.ok, data: j })))
              .then(({ ok, data }) => {
                if (!ok) throw new Error(data?.message || 'Gagal mendaftarkan siswa.');

                const studentInRightPanel = this.rightStudents.find(s => s.id === studentId);
                if (!studentInRightPanel) return;

                if (data?.enrollment_id) {
                  studentInRightPanel.enrollment_id = data.enrollment_id;
                }
                Alpine.store('toasts').push(data?.message || 'Siswa terdaftar.');

                // sinkron ke cache "sudah terdaftar"
                if (!this.enrolledByClass[this.targetClassId]) this.enrolledByClass[this.targetClassId] = [];
                if (!this.enrolledByClass[this.targetClassId].some(s => s.id === studentId)) {
                  // Saat sinkron ke cache, bawa serta source_key jika ada
                  this.enrolledByClass[this.targetClassId].push({
                    ...studentInRightPanel,
                    id: studentId,
                    enrollment_id: studentInRightPanel.enrollment_id,
                    has_bills: false
                  });
                }
              })
              .catch(err => {
                Alpine.store('toasts').push(err.message || 'Gagal mendaftarkan siswa.', 'error');
                
                // REVERT (Kembalikan ke kiri)
                this.rightStudents = this.rightStudents.filter(s => s.id !== stu.id);
                
                // --- UBAHAN 2 (FIX BATALKAN) ---
                // Kembalikan ke bucketMap master
                if (stu.source_key) {
                    const sourceBucket = this.bucketMap.find(b => b.key === stu.source_key);
                    if (sourceBucket && !sourceBucket.students.some(s => s.id === stu.id)) {
                        sourceBucket.students.push({ id: stu.id, nis: stu.nis, name: stu.name });
                    }
                    // Jika user masih melihat bucket yg sama, kembalikan ke panel kiri
                    if (this.selectedBucketKey === stu.source_key) {
                        this.leftStudents.push({ id: stu.id, nis: stu.nis, name: stu.name });
                    }
                }
                // --- AKHIR UBAHAN 2 ---
              });
          },

          // ---- batalkan (DELETE) ----
// ---- batalkan (DELETE) ----
cancelEnroll(stu){
            if (!this.canAct) return;
            if (!stu.enrollment_id) {
              Alpine.store('toasts').push('Data belum lengkap, segarkan halaman.', 'warn');
              return;
            }
            
            // Simpan data siswa sebelum hilang
            const studentData = { id: stu.id, nis: stu.nis, name: stu.name };
            // Sekarang SEMUA siswa (termasuk pre-loaded) punya source_key
            const studentSourceKey = stu.source_key || null; 

            fetch(`${this.urls.cancelBase}/${stu.enrollment_id}/cancel`, {
              method: 'DELETE',
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': this.csrf
              }
            })
            .then(r => r.json().catch(()=>({})).then(j => ({ok:r.ok, data:j})))
            .then(({ok, data}) => {
              if (!ok) throw new Error(data?.message || 'Gagal membatalkan.');
              Alpine.store('toasts').push(data?.message || 'Dibatalkan.');

              // 1. Hapus dari panel kanan (UI)
              this.rightStudents = this.rightStudents.filter(s=>s.id !== stu.id);
              
              // 2. Hapus dari cache 'enrolledByClass'
              this.enrolledByClass[this.targetClassId] =
                (this.enrolledByClass[this.targetClassId] || []).filter(s=>s.id!==stu.id);

              // --- UBAHAN: Logika Skenario 2 (toast) tidak diperlukan lagi ---
              
              if (studentSourceKey) {
                // Cari bucket asalnya di data master (this.bucketMap)
                let originalBucket = this.bucketMap.find(b => b.key === studentSourceKey);

                // Jika bucket asalnya tidak ada di dropdown (karena sudah kosong)?
                if (!originalBucket) {
                  // Kita buatkan bucket baru di sisi frontend
                  const parts = studentSourceKey.split('|||');
                  const sourceYearId = parts[0];
                  const sourceClassName = parts[1];
                  
                  // Coba cari nama T.A. dari bucket lain (agak hacky tapi efektif)
                  let sourceYearName = '';
                  const anyBucket = this.bucketMap.find(b => b.key.startsWith(sourceYearId + '|||'));
                  if (anyBucket) {
                    sourceYearName = anyBucket.label.split(' — ')[1];
                  } else {
                    sourceYearName = 'T.A. Sumber'; // Fallback
                  }

                  const newBucket = {
                    key: studentSourceKey,
                    label: `${sourceClassName} — ${sourceYearName} (Baru)`,
                    students: [] // Mulai kosong
                  };
                  
                  this.bucketMap.push(newBucket); // Tambah ke data master
                  originalBucket = newBucket;     // Set sebagai bucket tujuan
                }

                // Tambahkan kembali siswa ke data master, HINDARI DUPLIKAT
                if (!originalBucket.students.some(s => s.id === studentData.id)) {
                  originalBucket.students.push(studentData);
                }
                
                // Jika user SEDANG MELIHAT bucket asalnya, refresh panel kiri
                if (this.selectedBucketKey === studentSourceKey) {
                  this.onSelectBucket(false); // Panggil onSelectBucket untuk me-refresh `leftStudents`
                } else {
                  // Jika tidak, beri tahu user (opsional tapi bagus)
                  Alpine.store('toasts').push(
                    `Siswa dikembalikan ke: ${originalBucket.label}.`, 
                    'warn', 
                    3000
                  );
                }
              } else {
                // Fallback jika source_key-nya null (seharusnya tidak terjadi, tapi untuk jaga-jaga)
                Alpine.store('toasts').push(
                  'Siswa dikembalikan. Muat ulang halaman untuk melihatnya.', 
                  'warn', 
                  4000
                );
              }
              // --- AKHIR UBAHAN ---
            })
            .catch(err => Alpine.store('toasts').push(err.message || 'Batal gagal.', 'error'));
          },

          // ---- ubah tanggal masuk (PUT) ----
onChangeStartDate(stu, newDate){
            if (!this.canAct) return;
            if (stu.has_bills) return; 
            if (!stu.enrollment_id) {
              Alpine.store('toasts').push('Belum ada nomor pendaftaran. Segarkan halaman jika perlu.', 'warn');
              return;
            }

            // --- PERBAIKAN ERROR 422 ---
            // Jika user menghapus tanggal (newDate kosong), gunakan tanggal default T.A.
            const dateToSend = newDate || this.defaultStartDate;
            const originalDate = stu.start_date; // Simpan tanggal asli untuk revert jika gagal
            
            // Update UI langsung
            stu.start_date = dateToSend; 

            fetch(`${this.urls.updateBase}/${stu.enrollment_id}/update-start-date`, {
              method: 'PUT',
              headers:{
                'Accept':'application/json',
                'Content-Type':'application/json',
                'X-Requested-With':'XMLHttpRequest',
                'X-CSRF-TOKEN': this.csrf
              },
              body: JSON.stringify({ start_date: dateToSend }) // Kirim tanggal yang sudah valid
            })
            .then(r => r.json().catch(()=>({})).then(j => ({ok:r.ok, data:j})))
            .then(({ok, data}) => {
              if (!ok) throw new Error(data?.message || 'Gagal memperbarui tanggal.');
              Alpine.store('toasts').push(data?.message || 'Tanggal masuk diperbarui.');
              
              // Sinkron ke cache 'enrolledByClass'
              const arr = this.enrolledByClass[this.targetClassId] || [];
              const it = arr.find(s=>s.id===stu.id);
              if (it) it.start_date = dateToSend;
            })
            .catch(err => {
                Alpine.store('toasts').push(err.message || 'Gagal simpan tanggal.', 'error');
                // Kembalikan tanggal di UI ke tanggal asli sebelum diubah
                stu.start_date = originalDate; 
            });
          },

          // --- UBAHAN: Fungsi _wireSortables() dihapus ---
        }
      }
    </script>
  @endpush
</x-app-layout>