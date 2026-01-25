<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Impor Absensi Historis
    </h2>
  </x-slot>

  <style>[x-cloak]{display:none !important}</style>

  <div
    x-data="historicalPage({
      serverYearId: '{{ $defaultYearId ?? '' }}',
      serverClassId: '{{ $defaultClassId ?? '' }}',
      serverMonth: '{{ $defaultMonth ?? now()->format('Y-m') }}',
      classesUrlTemplate: '{{ route('admin.attendance.historical.classes', ['yearId' => 'YEAR_ID']) }}',
      downloadRoute: '{{ route('admin.attendance.historical.download') }}',
      importRoute: '{{ route('admin.attendance.historical.import') }}',
      csrf: '{{ csrf_token() }}',
    })"
    x-init="init()"
    class="space-y-8"
  >
    {{-- ALERTS (di dalam x-data) --}}
    <div x-cloak>
      <template x-if="alert.success">
        <div id="hist-alert" class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded" x-html="alert.message" x-transition.opacity></div>
      </template>
      <template x-if="alert.error">
        <div id="hist-alert" class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded" x-html="alert.message" x-transition.opacity></div>
      </template>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
      {{-- Kiri: Pilih --}}
      <section class="bg-white rounded-lg shadow p-6 space-y-4">
        <h3 class="font-semibold">Langkah 1: Pilih Tahun Ajaran, Kelas & Bulan</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="text-sm">Tahun Ajaran</label>
            <select x-model="yearId" class="w-full mt-1 rounded border-gray-300">
              <option value="">-- Pilih --</option>
              @foreach($years as $y)
                <option value="{{ $y->id }}">{{ $y->name }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="text-sm">Kelas</label>
            <select x-model="classId" :disabled="!yearId" class="w-full mt-1 rounded border-gray-300 disabled:bg-gray-100">
              <option value="">-- Pilih --</option>
              <template x-for="c in classes" :key="c.id">
                <option :value="String(c.id)" x-text="c.name"></option>
              </template>
            </select>
          </div>

          <div>
            <label class="text-sm">Bulan</label>
            <input type="month" x-model="month" class="w-full mt-1 rounded border-gray-300">
          </div>
        </div>

        <div class="text-right">
          <a :href="downloadUrl()"
             :class="ready ? '' : 'opacity-50 pointer-events-none'"
             class="inline-flex items-center px-4 py-2 rounded bg-purple-600 text-white hover:bg-purple-700">
            Unduh Template (Horizontal)
          </a>
        </div>

        <p class="text-xs text-gray-600">
          Template: <b>baris = siswa</b>, <b>kolom = tanggal</b>. Weekend abu-abu, libur merah muda & terkunci (“L”).
          Isi hari aktif: <b>H</b>, <b>I</b>, <b>S</b>, <b>TK</b>, <b>D</b>.
        </p>
      </section>

      {{-- Kanan: Upload (AJAX) --}}
      <section class="bg-white rounded-lg shadow p-6 space-y-4">
        <h3 class="font-semibold">Langkah 2: Unggah File</h3>

        <form @submit.prevent="submitImport" class="space-y-3">
          <input type="hidden" name="year_id"  :value="yearId">
          <input type="hidden" name="class_id" :value="classId">
          <input type="hidden" name="month"    :value="month">

          <input x-ref="file" type="file" name="file" accept=".xlsx,.xls"
                 class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                 required>

          <div class="flex items-center justify-end gap-3">
            <span x-show="isSubmitting" class="text-sm text-gray-500" x-text="progressText"></span>
            <button type="submit"
                    :disabled="!ready || isSubmitting"
                    class="px-4 py-2 rounded text-white disabled:bg-gray-400"
                    :class="isSubmitting ? 'bg-gray-500' : 'bg-green-600 hover:bg-green-700'">
              <span x-text="isSubmitting ? 'Proses Import..' : 'Impor Data'"></span>
            </button>
          </div>
        </form>
      </section>
    </div>
  </div>

  <script>
    function historicalPage(cfg){
      return {
        // state
        yearId:'', classId:'', month:'', classes:[], ready:false,
        alert:{success:false,error:false,message:''},
        isSubmitting:false, progressText:'',
        // config
        classesUrlTemplate: cfg.classesUrlTemplate,
        downloadRoute: cfg.downloadRoute,
        importRoute: cfg.importRoute,
        csrf: cfg.csrf,

        // ===== INIT =====
        async init(){
          const url = new URL(window.location.href);
          this.yearId = String(url.searchParams.get('year_id') || localStorage.getItem('hist.year_id') || cfg.serverYearId || '');
          this.month  = String(url.searchParams.get('month')    || localStorage.getItem('hist.month')   || cfg.serverMonth || '');

          // hitung desired class (URL → LS per TA → server default)
          const desiredClass = String(
            url.searchParams.get('class_id')
            || this.getStoredClassForYear(this.yearId)
            || cfg.serverClassId
            || ''
          );

          // watchers
          this.$watch('yearId', (v)=>{
            const stored = this.getStoredClassForYear(v);
            // jangan kosongkan classId di sini; biarkan fetchClasses yang memutuskan
            this.persist();
            this.fetchClasses(stored || null);
          });
          this.$watch('classId', ()=> this.persist());
          this.$watch('month',   ()=> this.persist());

          if (this.yearId) {
            await this.fetchClasses(desiredClass); // ← penting: kirim desired di awal
          }
          this.computeReady();
        },

        // ===== AJAX Import =====
        async submitImport(){
          if (!this.ready || this.isSubmitting) return;

          const f = new FormData();
          f.append('year_id', this.yearId);
          f.append('class_id', this.classId);
          f.append('month', this.month);

          const file = this.$refs.file?.files?.[0];
          if (!file) { this.showError('Silakan pilih file template terlebih dahulu.'); return; }
          f.append('file', file);

          this.isSubmitting = true;
          this.progressText = 'Mengunggah & memproses...';
          this.clearAlerts();

          try{
            const r = await fetch(this.importRoute, {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': this.csrf, 'Accept': 'application/json' },
              body: f,
            });

            const isJson = r.headers.get('content-type')?.includes('application/json');
            const payload = isJson ? await r.json() : { ok: r.ok, message: await r.text() };

            if (!r.ok || payload.ok === false) {
              throw new Error(payload.message || ('Gagal impor. Kode: '+r.status));
            }

            this.showSuccess(payload.message || 'Impor selesai.');
            this.$refs.file.value = '';
          }catch(e){
            this.showError(e.message || 'Gagal impor (jaringan/server).');
          }finally{
            this.isSubmitting = false;
            this.progressText = '';
          }
        },

        // ===== Utilities (alerts, state, storage) =====
        showSuccess(html){
          this.alert = {success:true,error:false,message:html};
          this.$nextTick(()=> document.getElementById('hist-alert')?.scrollIntoView({behavior:'smooth', block:'start'}));
        },
        showError(html){
          this.alert = {success:false,error:true,message:html};
          this.$nextTick(()=> document.getElementById('hist-alert')?.scrollIntoView({behavior:'smooth', block:'start'}));
        },
        clearAlerts(){ this.alert = {success:false,error:false,message:''}; },

        persist(){
          const url = new URL(window.location.href);
          this._updateQuery(url, 'year_id', this.yearId);
          this._updateQuery(url, 'class_id', this.classId);
          this._updateQuery(url, 'month',   this.month);
          window.history.replaceState({}, '', url);

          localStorage.setItem('hist.year_id', this.yearId || '');
          localStorage.setItem('hist.month',   this.month || '');
          this._setStoredClassForYear(this.yearId, this.classId);

          this.computeReady();
        },
        _updateQuery(url,key,val){ if (val) url.searchParams.set(key,val); else url.searchParams.delete(key); },
        computeReady(){ this.ready = !!(this.yearId && this.classId && this.month); },

        getStoredClassForYear(y){
          if (!y) return '';
          try {
            const map = JSON.parse(localStorage.getItem('hist.class_map') || '{}');
            return map[y] ? String(map[y]) : '';
          } catch { return ''; }
        },
        _setStoredClassForYear(y, cid){
          if (!y) return;
          try {
            const map = JSON.parse(localStorage.getItem('hist.class_map') || '{}');
            map[y] = cid ? String(cid) : '';
            localStorage.setItem('hist.class_map', JSON.stringify(map));
          } catch {}
        },

        classesUrl(y){ return this.classesUrlTemplate.replace('YEAR_ID', y); },

        // ← menerima desiredClassId (opsional) agar KELAS MUNCUL & TERPILIH
        async fetchClasses(desiredClassId = null){
          if(!this.yearId){
            this.classes = [];
            this.classId = '';
            this.persist();
            return;
          }
          try{
            const r = await fetch(this.classesUrl(this.yearId));
            if(!r.ok) throw new Error('HTTP '+r.status);
            const list = await r.json();
            this.classes = (list || []).map(c => ({...c, id: String(c.id)}));

            const current = String(this.classId || '');
            const desired = String(desiredClassId || current || this.getStoredClassForYear(this.yearId) || '{{ $defaultClassId ?? '' }}' || '');

            // jika desired valid di daftar, pakai; kalau tidak, pakai current jika valid; kalau masih tidak, kosongkan
            if (desired && this.classes.some(c => String(c.id) === desired)) {
              this.classId = desired;
            } else if (current && this.classes.some(c => String(c.id) === current)) {
              this.classId = current;
            } else {
              this.classId = '';
            }

            this.persist();
          }catch(e){
            console.error('Gagal load kelas:', e);
            this.classes = [];
          }
        },

        downloadUrl(){
          if(!this.ready) return '#';
          const qs = new URLSearchParams({
            year_id: String(this.yearId),
            class_id: String(this.classId),
            month: String(this.month)
          });
          return this.downloadRoute + '?' + qs.toString();
        },
      }
    }

    // redam noise error ekstensi chrome
    window.addEventListener('unhandledrejection', (e) => {
      const msg = String(e.reason && (e.reason.message || e.reason) || '');
      if (msg.includes('A listener indicated an asynchronous response by returning true')) e.preventDefault();
    });
  </script>
</x-app-layout>
