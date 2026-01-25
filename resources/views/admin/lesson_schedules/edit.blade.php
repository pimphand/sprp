<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Editor Jadwal: {{ $scheduleSet->school->name }}</h2>
  </x-slot>

  <style>
    .schedule-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1rem}
    .drop-hover{outline:2px dashed #2563eb;outline-offset:-2px}
    @keyframes swapFlash{0%{background:#fff}40%{background:#fee2e2}100%{background:#fff}}
    .flash-swap{animation:swapFlash .6s ease-in-out}
    @media (max-width: 640px){
  .md\:flex-nowrap { flex-wrap: wrap !important; }
}
th[style*="writing-mode"] {
  line-height: 1.1;
  height: 110px;
  white-space: nowrap;
}
  table.min-w-full td {
    padding-top: 2px;
    padding-bottom: 2px;
  }
  table.min-w-full th {
    text-align: center;
  }
  </style>

  <div
    x-data="pageState(
      @js($scheduleSet),
      @js($dayConfigs),
      @js($teachers),
      @js($entries),
      @js($workDays),
      @js($startTime),
      @js($classSubjects ?? []),
      @js($classes->keyBy('id')->map(fn($c)=>$c->name)),
      {{ $canEdit ? 'true' : 'false' }},
      {{ $canPublish ? 'true' : 'false' }},
      {{ $canPublishReady ? 'true' : 'false' }}
    )"
    x-init="init()"
    x-cloak
    class=" space-y-2"
  >
  <div x-show="isPublished" x-cloak
        class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-lg shadow-sm"
        role="alert">
        <div class="flex">
            <div class="py-1">
                <svg class="fill-current h-6 w-6 text-emerald-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16zm-1-11a1 1 0 0 0-1 1v4a1 1 0 1 0 2 0v-4a1 1 0 0 0-1-1zM10 15a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/></svg>
            </div>
            <div>
                <p class="font-bold">Jadwal Telah Dipublikasi</p>
                <p class="text-sm">Anda tidak dapat mengubah jadwal yang sudah dipublikasi. Semua tombol aksi telah dinonaktifkan.</p>
            </div>
        </div>
    </div>

  <div class="bg-white border rounded-lg p-3 flex flex-wrap items-start gap-4">
    <div class="space-y-1">
      <div class="text-sm font-semibold text-gray-800">
        Status:
        <span class="px-2 py-0.5 rounded text-xs text-white {{ $scheduleSet->status === 'published' ? 'bg-emerald-600' : 'bg-yellow-600' }}">
          {{ ucfirst($scheduleSet->status ?? 'draft') }}
        </span>
      </div>
      <div class="text-xs text-gray-500">Alur: {{ $workflowLabel }}</div>
      @if(!$canEdit)
        <div class="text-xs text-rose-600 font-semibold">Mode baca saja. Anda tidak dapat mengubah jadwal.</div>
      @endif
    </div>

    <div class="text-xs text-gray-600 space-y-1">
      <div>Review kurikulum: <span class="font-semibold">{{ $scheduleSet->reviewedBy?->name ?? '-' }}</span></div>
      <div>Acc kepsek: <span class="font-semibold">{{ $scheduleSet->approvedBy?->name ?? '-' }}</span></div>
      <div>Publish: <span class="font-semibold">{{ $scheduleSet->publishedBy?->name ?? '-' }}</span></div>
    </div>

    <div class="ml-auto flex flex-wrap items-center gap-3 text-sm">
      @php
        $scheduleReviewLocked = !empty($scheduleSet->approved_at) && !auth()->user()?->hasRole('admin_sekolah');
      @endphp
      @if($canReview)
        <form method="POST" action="{{ route('admin.lesson-schedules.review', $scheduleSet) }}">
          @csrf
          <input type="hidden" name="reviewed" value="0">
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="reviewed" value="1" onchange="this.form.submit()"
                   @checked(!empty($scheduleSet->reviewed_at)) class="rounded border-gray-300"
                   @disabled($scheduleReviewLocked)>
            Sudah direview kurikulum
          </label>
        </form>
      @endif

      @if($canApprove)
        <form method="POST" action="{{ route('admin.lesson-schedules.approve', $scheduleSet) }}">
          @csrf
          <input type="hidden" name="approved" value="0">
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="approved" value="1" onchange="this.form.submit()"
                   @checked(!empty($scheduleSet->approved_at)) class="rounded border-gray-300">
            Disetujui kepsek
          </label>
        </form>
      @endif
    </div>
  </div>

{{-- ======= TOP BAR: Kembali & Salin dari Jadwal Sebelumnya ======= --}}

{{-- ======= MODAL: Pilih Jadwal Publish ======= --}}
<div x-show="showCopyModal" x-cloak class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6" @click.away="closeCopyModal">
    <h3 class="font-semibold text-lg mb-4">Pilih Jadwal yang Akan Disalin</h3>

    <template x-if="publishedSchedules.length === 0">
      <p class="text-sm text-gray-500">Tidak ada jadwal publish sebelumnya.</p>
    </template>

    <template x-if="publishedSchedules.length > 0">
      <div class="space-y-2 max-h-64 overflow-y-auto border rounded p-2">
        <template x-for="sch in publishedSchedules" :key="sch.id">
          <div
            @click="selectCopy(sch)"
            :class="selectedCopy?.id === sch.id ? 'bg-indigo-100 border-indigo-300' : 'hover:bg-gray-50'"
            class="border rounded p-2 cursor-pointer flex justify-between items-center">
            <div>
              <div class="font-medium" x-text="sch.name"></div>
              <div class="text-xs text-gray-600" x-text="sch.period"></div>
            </div>
            <span class="text-[10px] px-1.5 py-0.5 rounded bg-green-600 text-white">Published</span>
          </div>
        </template>
      </div>
    </template>

    <div class="mt-5 flex justify-end gap-2">
      <button @click="closeCopyModal" class="px-3 py-2 text-sm bg-gray-200 rounded hover:bg-gray-300">Batal</button>

      <button
        @click="applyCopy"
        :disabled="!selectedCopy || copying"
        :class="(!selectedCopy || copying) ? 'bg-gray-300 text-gray-600 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700 text-white'"
        class="px-3 py-2 text-sm rounded inline-flex items-center gap-2">
        <svg x-show="copying" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
          <path class="opacity-75" d="M4 12a8 8 0 018-8v3" stroke="currentColor" stroke-width="3"></path>
        </svg>
        <span x-text="copying ? 'Menerapkan...' : 'Terapkan Jadwal Ini'"></span>
      </button>
    </div>
  </div>
</div>


{{-- ================= TOP ACTION BAR ================= --}}
<div class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-gray-200 px-3 py-2 flex flex-wrap items-center gap-2 justify-between">

  {{-- Kiri: Tombol navigasi dan salin --}}
  <div class="flex flex-wrap items-center gap-2">
    {{-- Kembali --}}
    <a href="{{ route('admin.lesson-schedules.index') }}"
       class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">
      ← Kembali ke Daftar Jadwal
    </a>

    {{-- Salin --}}
<button @click="openCopyModal" 
    :disabled="!hasPublished || isLocked" {{-- Tambahkan || isLocked --}}
    class="px-3 py-2 rounded text-sm font-medium
           bg-indigo-600 hover:bg-indigo-700 text-white
           disabled:bg-gray-300 disabled:text-gray-600 disabled:cursor-not-allowed disabled:opacity-70" {{-- Tambahkan kelas disabled: --}}
    >
    Salin dari Jadwal Sebelumnya
</button>
  </div>

  {{-- Kanan: Tombol mode & cetak --}}
  <div class="flex flex-wrap items-center gap-2">

    {{-- Jadwal per Kelas --}}
    <div class="flex items-center border rounded-md overflow-hidden">
      <button @click="viewMode='class'"
              :class="viewMode==='class' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
              class="px-3 py-1.5 text-sm font-medium focus:outline-none">
        Jadwal per Kelas
      </button>
      <a href="{{ route('admin.lesson-schedules.download-all-pdf', $scheduleSet) }}"
         title="Cetak Jadwal per Kelas"
         class="flex items-center justify-center px-3 py-1.5 bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M6 9V2h12v7M6 18h12v4H6v-4zM6 14h12v2H6v-2zM18 14V9H6v5" />
        </svg>
      </a>
    </div>

    {{-- Jadwal per Guru --}}
    <div class="flex items-center border rounded-md overflow-hidden">
      <button @click="viewMode='teacher'"
              :class="viewMode==='teacher' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
              class="px-3 py-1.5 text-sm font-medium focus:outline-none">
        Jadwal per Guru
      </button>
      <a href="#"
         x-bind:href="activeTeacherId ? '{{ route('admin.lesson-schedules.download-teacher-pdf', [$scheduleSet, ':teacherId']) }}'.replace(':teacherId', activeTeacherId) : '#'"
         x-bind:class="{ 'opacity-50 cursor-not-allowed': !activeTeacherId }"
         target="_blank"
         title="Cetak Jadwal Guru"
         class="flex items-center justify-center px-3 py-1.5 bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none">
         <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                 d="M6 9V2h12v7M6 18h12v4H6v-4zM6 14h12v2H6v-2zM18 14V9H6v5" />
         </svg>
      </a>
    </div>

    {{-- Rekap Semua Kelas --}}
    <div class="flex items-center border rounded-md overflow-hidden">
      <button @click="viewMode='recap'"
              :class="viewMode==='recap' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
              class="px-3 py-1.5 text-sm font-medium focus:outline-none">
        Rekap Semua Kelas
      </button>
      <a href="{{ route('admin.lesson-schedules.download-rekap-a3', $scheduleSet) }}"
         target="_blank"
         title="Cetak Rekap (A3)"
         class="flex items-center justify-center px-3 py-1.5 bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M6 9V2h12v7M6 18h12v4H6v-4zM6 14h12v2H6v-2zM18 14V9H6v5" />
        </svg>
      </a>
    </div>
  </div>
</div>

    {{-- GLOBAL TOOLBAR (tetap) --}}
<div class="bg-white p-4 shadow-sm sm:rounded-lg">
    <div class="flex flex-wrap items-center gap-3">
<button type="button" @click="openConfig=!openConfig" 
    class="px-3 py-1.5 rounded bg-gray-200 hover:bg-gray-300 text-sm 
           disabled:opacity-60 disabled:cursor-not-allowed" {{-- <- Tambahkan ini --}}
    :disabled="isLocked"> {{-- Pastikan :disabled ada --}}
    <span x-show="!openConfig">⚙️ Pengaturan Jadwal</span>
    <span x-show="openConfig">⬆️ Tutup Pengaturan</span>
</button>

        <form method="POST" :action="routes.generate"
              class="inline-flex items-center gap-2"
              @submit.prevent="
                const val=parseInt($refs.ga?.value||20);
                const fd=new FormData($event.target);
                fd.set('generation_attempts',val);
                loading=true;
                fetch(routes.generate,{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})
                  .then(()=>window.location.reload())
                  .catch(()=>alert('Gagal generate jadwal'))
                  .finally(()=>loading=false);
              ">
          @csrf
          <label class="text-sm text-gray-600">Maks. Percobaan:</label>
          <input type="number" x-ref="ga" class="w-20 text-sm rounded border-gray-300 py-1.5" min="1" max="100" value="20">
            <button type="submit" 
                    class="px-3 py-1.5 rounded bg-amber-500 text-white hover:bg-amber-600 text-sm 
                          disabled:opacity-60 disabled:cursor-not-allowed" {{-- <- Tambahkan ini --}}
                    :disabled="isLocked || loading"> 
                    <span x-show="!loading">🔁 Generate</span>
                    <span x-show="loading" class="animate-pulse">⏳ Memproses...</span>
                </button>
        </form>

        @if($canPublish)
        <form
          method="POST"
          :action="routes.publish"
          class="inline-flex items-center gap-2"
          onsubmit="return confirm('Publikasikan jadwal ini?')"
        >
          @csrf

          <div class="flex items-center gap-2">
            <span class="text-xs text-gray-600">
              Mulai berlaku:
            </span>
            <input
              type="date"
              name="effective_start_date"
              value="{{ $scheduleSet->effective_start_date?->toDateString() ?? now()->toDateString() }}"
              class="border-gray-300 rounded text-xs px-2 py-1"
              :disabled="isPublished || !canPublish || !publishReady"
            >
          </div>

          <button 
            type="submit"
            class="px-3 py-1.5 rounded bg-emerald-600 text-white hover:bg-emerald-700 text-sm 
                   disabled:opacity-60 disabled:cursor-not-allowed"
            :disabled="isPublished || !canPublish || !publishReady"
          >
            ✅ Publish
          </button>
        </form>
        @endif
      </div>
    </div>

    {{-- PANEL PENGATURAN (partials/config-panel) --}}
    <div x-show="openConfig && !isLocked" x-transition>
      @include('admin.lesson_schedules.partials.config-panel')
    </div>

    {{-- VIEW KELAS --}}
    <div x-show="viewMode==='class'" x-cloak>
      @include('admin.lesson_schedules.partials.class-view')
    </div>

    {{-- VIEW GURU --}}
    <div x-show="viewMode==='teacher'" x-cloak>
      @include('admin.lesson_schedules.partials.teacher-view')
    </div>
    <div x-show="viewMode==='recap'" x-cloak>
  @include('admin.lesson_schedules.partials.recap-all-classes')
</div>
  </div>

  @push('scripts')
  <script>
  function pageState(set, dayConfigs, teachers, entries, workDays, startTime, classSubjects={}, classNames={}, canEdit=false, canPublish=false, publishReady=false) {
    let validWorkDays = (Array.isArray(workDays)&&workDays.length?workDays:[1,2,3,4,5]).map(Number);

    return {
      // --- state utama ---
      viewMode: 'class',
      openConfig: false,
      loading: false,
      teacherLoading: false,
      canEdit: !!canEdit,
      canPublish: !!canPublish,
      publishReady: !!publishReady,
      isPublished: set.status === 'published',
      isLocked: (set.status === 'published') || !canEdit,
      startTime: startTime || '07:00:00',
      workDays: validWorkDays,
      configs: [],
      teachers: [],
      entries: [],
      classSubjectsByClass: classSubjects || {},
      allClassNames: classNames || {},
      activeClassId: null,
      activeTeacherId: null,
      // ui data
      clashMap:{},
      userExtraSlots:{},
      autoExtraSlots:{},
      clashNotification:'',

      routes: {
        generate: '{{ route("admin.lesson-schedules.generate", $scheduleSet) }}',
        publish:  '{{ route("admin.lesson-schedules.publish",  $scheduleSet) }}',
        config:   '{{ route("admin.lesson-schedules.update-config", $scheduleSet) }}',
        entriesBase: '{{ url("/admin/lesson-schedules/entries") }}',
        createEntry: '{{ route("admin.lesson-schedules.entries.create") }}',
        clearClassBase: '{{ url("/admin/lesson-schedules/". $scheduleSet->id ."/clear-class") }}',
        generateClassBase: '{{ route("admin.lesson-schedules.generate-class", [$scheduleSet, "CLASS_ID_PLACEHOLDER"]) }}',
        // untuk view guru (param teacher di query)
        clearTeacher: '{{ url("/admin/lesson-schedules/". $scheduleSet->id ."/clear-teacher") }}',
      },

      showCopyModal: false,
        copying: false,
        hasPublished: {{ ($publishedSchedules->count() ?? 0) > 0 ? 'true' : 'false' }},
        publishedSchedules: @json($publishedSchedules ?? []),
        selectedCopy: null,

        openCopyModal(){ if (this.isLocked) return; this.showCopyModal = true; },
        closeCopyModal(){ if(!this.copying){ this.showCopyModal = false; this.selectedCopy = null; } },
        selectCopy(sch){ if(!this.copying) this.selectedCopy = sch; },
        async applyCopy(){
          if (this.isLocked) return;
          if(!this.selectedCopy || this.copying) return;
          this.copying = true;
          try{
            const url = `{{ url('/admin/lesson-schedules') }}/${this.selectedCopy.id}/copy-to/{{ $scheduleSet->id }}`;
            const res = await fetch(url, { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} });
            if(!res.ok){
              let msg = 'Gagal menyalin jadwal.';
              try{ const j = await res.json(); if(j?.message) msg = j.message; }catch(e){}
              alert(msg);
            } else {
              alert('Jadwal berhasil disalin.');
              window.location.reload();
            }
          }catch(e){
            console.error(e);
            alert('Gagal terhubung ke server.');
          }finally{
            this.copying = false;
            this.closeCopyModal();
          }
        },
timeAdd(start, minutes) {
  const [h, m] = start.split(':').map(Number);
  const total = h * 60 + m + minutes;
  const hh = Math.floor(total / 60) % 24;
  const mm = total % 60;
  return `${String(hh).padStart(2, '0')}:${String(mm).padStart(2, '0')}`;
},
  timeDiffMinutes(t1, t2) {
  const [h1,m1] = t1.split(':').map(Number);
  const [h2,m2] = t2.split(':').map(Number);
  return (h2*60+m2) - (h1*60+m1);

},




      // ---------- INIT ----------
init(){
  // clone config
  this.configs=(dayConfigs||[]).map(c=>({
    weekday:c.weekday,
    period_length_minutes:Number(c.period_length_minutes)||40,
    periods_per_day:Number(c.periods_per_day)||10,
    breaks:Array.isArray(c.breaks)?c.breaks:[],
    events:Array.isArray(c.events)?c.events:[],
  }));
  this.teachers = teachers||[];
this.teachers = (teachers || []).map(t => {
  // kumpulkan semua subject unik dengan code + name
  const subjMap = {};
  (entries || []).forEach(e => {
    if (this.entryTeacherId(e) === t.id && e.class_subject?.subject) {
      const s = e.class_subject.subject;
      subjMap[s.id] = {
  code: (s.code || s.id.toString()).replace(/^MP/i, ''),
  name: s.name || '-'
};
    }
  });
  return { ...t, subjects: Object.values(subjMap) };
});
  this.entries  = entries || [];

  // restore tab terakhir & pilihan default
  const lastViewMode = localStorage.getItem('lastViewMode');
  if (lastViewMode) this.viewMode = lastViewMode;

  const lastClassId = localStorage.getItem('lastActiveClassId');
  if(lastClassId && this.classSubjectsByClass[lastClassId]) this.activeClassId = lastClassId;
  else this.activeClassId = {{ $classes->first()->id ?? 'null' }};

  const firstTeacher = this.teachers?.[0]?.id || null;
  this.activeTeacherId = firstTeacher;

  // render pertama
  this.$nextTick(()=>{
    this.updateClashList();
    this.buildGrid();            // kelas
    this.buildUnmappedPanel();
    this.renderTeacherPanel();   // guru (panel kiri)
    this.renderTeacherGrid();    // guru (grid)
  });

  // watchers
  this.$watch('viewMode', v => localStorage.setItem('lastViewMode', v));

  this.$watch('activeClassId', ()=>{
    localStorage.setItem('lastActiveClassId', this.activeClassId);
    this.updateClashList();
    this.buildGrid();
    this.buildUnmappedPanel();
    this.renderTeacherPanel();
this.renderTeacherGrid();
  });

  // ganti guru → render ulang panel & grid guru
  this.$watch('activeTeacherId', ()=>{
    this.renderTeacherPanel();
    this.renderTeacherGrid();
  });

  // sinkron TANPA reload antar tampilan
  this.$watch('entries', ()=>{
    this.updateClashList();
    this.buildGrid();
    this.buildUnmappedPanel();
    this.renderTeacherPanel();
    this.renderTeacherGrid();
  }, {deep:true});
},

      // ---------- UTIL ----------
      weekdayName(n){return['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'][n]||n},
      weekdayShort(n){return['','Sen','Sel','Rab','Kam','Jum','Sab','Min'][n]||n},
      timeAdd(base, minutes){const [H,M]=String(base||'07:00').slice(0,5).split(':').map(v=>+v||0);const d=new Date(2000,0,1,H,M,0);d.setMinutes(d.getMinutes()+(+minutes||0));return `${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`},
      subjectColor(id){const h=(Number(id||1)*57)%360;return `hsl(${h} 85% 45%)`},
      classColor(id){
  // gunakan hue berbeda dari subjectColor supaya jelas bedanya
  const h = (Number(id||1)*37)%360;
  return `hsl(${h} 70% 40%)`;
},
      formatTeacherName(t){if(!t) return 'Guru?';let n=t.full_name||'Guru?';if(t.title_prefix?.trim()) n=t.title_prefix.trim()+' '+n; if(t.title_suffix?.trim()) n+=', '+t.title_suffix.trim(); return n;},
      entryTeacher(entry){return entry?.teacher || entry?.class_subject?.teacher || null;},
      entryTeacherId(entry){return entry?.teacher_id || entry?.class_subject?.teacher_id || null;},
      generateClassUrl(){return this.activeClassId?this.routes.generateClassBase.replace('CLASS_ID_PLACEHOLDER',this.activeClassId):'#'},

      // ---------- PENGATURAN (cek all pagi/siang) ----------
      onDragStart(ev, entry) {
  ev.dataTransfer.effectAllowed = 'move';
  ev.dataTransfer.setData('text/plain', JSON.stringify({
    isMove: true,
    id: entry.id,
    weekday: entry.weekday,
    period_start: entry.period_start,
  }));
},
allChecked(day, slot) {
  if (!this.teacherDays.length) return false;
  return this.teacherDays.every(t => t.allowed[day]?.[slot]);
},

anyChecked(day, slot) {
  if (!this.teacherDays.length) return false;
  return this.teacherDays.some(t => t.allowed[day]?.[slot]);
},

// Klik header → toggle semua guru
toggleAllDay(day, slot, value) {
  if(!['pagi','siang'].includes(slot)) return;
  this.teacherDays.forEach(t => {
    if (!t.allowed[day]) t.allowed[day] = { pagi: false, siang: false };
    t.allowed[day][slot] = value;
  });
  this.refreshHeaderState(day, slot);
},

// Sinkronisasi visual header (centang penuh / pudar / kosong)
refreshHeaderState(day, slot) {
  const el = this.$refs['header-' + day + '-' + slot];
  if (!el) return;
  const all = this.allChecked(day, slot);
  const some = this.anyChecked(day, slot);

  el.indeterminate = !all && some;  // tampil pudar
  el.checked = all;                 // tampil centang penuh kalau semua
},
      setTeacherDaysFromOptions(){
        // rakit struktur teacherDays dari teachers + options lama
        const saved = (set.options && set.options.teacher_days) ? set.options.teacher_days : null;
        const map = {}; if(Array.isArray(saved)) saved.forEach(x=>map[+x.id]=x);
        return (this.teachers||[]).map(t=>{
          const allowed={}; this.workDays.forEach(d=>allowed[d]={pagi:false,siang:false});
          const sv = map[+t.id]?.allowed||{};
          Object.keys(sv).forEach(d=>{
            const v=sv[d]; if(typeof v==='object'){allowed[d]={pagi:!!v.pagi,siang:!!v.siang}}
            else if(v===true){allowed[d]={pagi:true,siang:true}}
          });
          return {id:t.id,name:this.formatTeacherName(t),allowed};
        });
      },
      teacherDays: [],

      // ---------- SIMPAN PENGATURAN ----------
      async submitConfig(){
        const fd = new FormData();
        fd.append('day_configs', JSON.stringify(this.configs));
        if(!this.teacherDays.length) this.teacherDays = this.setTeacherDaysFromOptions();
        fd.append('teacher_days_json', JSON.stringify(this.teacherDays));
        const r = await fetch(this.routes.config,{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'},body:fd});
        if(!r.ok){alert('Gagal simpan pengaturan');return}
        alert('✅ Pengaturan disimpan. Memuat ulang...');
        window.location.reload();
      },

      // ---------- PANEL MAPEL KIRI (kelas) ----------
      buildUnmappedPanel(){
        const mount=document.getElementById('unmapped-panel'); if(!mount) return;
        mount.innerHTML='';
        const classId=+this.activeClassId;
        const subjects=this.classSubjectsByClass[classId]||[];
        if(!subjects.length){mount.innerHTML='<p class="text-sm text-gray-500">Tidak ada mapel untuk kelas ini.</p>';return}
        const alloc={}; (this.entries||[]).forEach(e=>{if(+e.student_class_id!==classId) return; alloc[e.class_subject_id]=(alloc[e.class_subject_id]||0)+1;});
        subjects.forEach(s=>{
          const need=+(s.teacher_hours||s.total_hours||0), got=alloc[s.id]||0, remain=need-got;
          const card=document.createElement('div'); card.className='p-2 border rounded text-sm relative';
          if(remain>0){card.classList.add('bg-yellow-50','text-yellow-800');card.draggable=true;card.addEventListener('dragstart',ev=>this.onDragStartUnmapped(ev,s));}
          else {card.classList.add('bg-gray-100','text-gray-400','opacity-70');}
          card.innerHTML=`<div class="font-semibold truncate">${s.subject?.name||'Mapel'}</div>
                          <div class="text-xs truncate">${this.formatTeacherName(s.teacher)||'Tanpa Guru'}</div>
                          <div class="text-xs mt-1">Terpetakan: <b>${got}</b> / Total: ${need} JJM</div>`;
          mount.appendChild(card);
        });
      },

renderTeacherPanel(){
  const mount = document.getElementById('teacher-panel');
  if (!mount) return;
  mount.innerHTML = '';

  const tId = +this.activeTeacherId;
  if (!tId){
    mount.innerHTML = '<p class="text-sm text-gray-500">Pilih guru terlebih dahulu.</p>';
    return;
  }

  // hitung terpetakan per class_subject_id
  const mappedCount = {};
  (this.entries||[]).forEach(e=>{
    if (this.entryTeacherId(e) !== tId) return;
    const key = `${e.student_class_id}::${e.class_subject_id}`;
    mappedCount[key] = (mappedCount[key]||0) + 1;
  });

  // kartu read-only (TIDAK draggable)
  const cards = [];
  Object.keys(this.classSubjectsByClass||{}).forEach(cid=>{
    (this.classSubjectsByClass[cid]||[]).forEach(cs=>{
      if (+cs.teacher_id !== tId) return;

      const className = this.allClassNames[cid] || 'Kelas ?';
      const subjName  = cs.subject?.name || 'Mapel ?';
      const need      = +(cs.teacher_hours || cs.total_hours || 0);
      const got       = mappedCount[`${cid}::${cs.id}`] || 0;

      const el = document.createElement('div');
      el.className = 'p-2 border rounded bg-gray-50 flex flex-col gap-0.5';
      el.innerHTML = `
        <div class="text-[13px] font-semibold truncate">${subjName}</div>
        <div class="text-[12px] text-gray-600 truncate">${className}</div>
        <div class="text-[11px]"><span class="text-gray-600">Terpetakan:</span> <b>${got}</b> / Total: ${need}</div>
      `;
      // ⚠️ tidak ada draggable/dragstart
      cards.push(el);
    });
  });

  if (!cards.length){
    mount.innerHTML = '<p class="text-sm text-gray-500">Guru ini belum terhubung ke mapel/kelas.</p>';
    return;
  }
  cards.forEach(el=>mount.appendChild(el));
},

      onDragStartUnmapped(ev,s){
        ev.dataTransfer.setData('text/plain', JSON.stringify({
          isNew:true,
          classSubjectId:s.id,
          teacherId:s.teacher_id,
          studentClassId:s.student_class_id,
          subject:s.subject||{name:'Mapel?',id:null},
          teacher:s.teacher||{full_name:'Guru?',id:null}
        }));
        ev.dataTransfer.effectAllowed='copy';
      },

      // ---------- GRID KELAS (drag & drop) ----------
      checkCanDropTarget(day, period){
        const cfg=this.configs.find(c=>c.weekday===day);
        const pl=cfg?.period_length_minutes||40, maxP=cfg?.periods_per_day||10;
        if(cfg && period<=maxP){
          const blocks=[...(cfg.breaks||[]),...(cfg.events||[])];
          for(const b of blocks){
            const start=+b.start_period, span=Math.max(1,Math.ceil((+b.duration||pl)/pl));
            if(period>=start && period<(start+span)) return false;
          }
        }
        return true;
      },
      onDragOver(ev){ev.preventDefault();},
      async deleteEntry(entry) {
         if (this.viewMode === 'teacher') return;
  if (this.isLocked) return;
  if (!entry || typeof entry.id === 'undefined' || String(entry.id).startsWith('temp-')) {
    console.error("Attempted to delete entry without valid ID", entry);
    this.clashNotification = "Gagal menghapus: Data jadwal tidak valid atau belum tersimpan.";
    return;
  }
  const originalIndex = this.entries.findIndex(e => e.id === entry.id);
  if (originalIndex === -1) return;

  // langsung hapus di UI
  this.entries.splice(originalIndex, 1);
  this.buildGrid();
  this.buildUnmappedPanel();
  this.clashNotification = '';

  const url = this.routes.entriesBase + '/' + entry.id + '/delete';
  try {
    const res = await fetch(url, {
      method: 'POST',
      headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    });
    if (!res.ok) {
      const err = await res.text();
      console.error('Server Delete Error:', err);
      this.clashNotification = 'Gagal menghapus: ' + (err.includes('<html') ? 'Error Server' : err);
      this.entries.splice(originalIndex, 0, entry);
      this.buildGrid();
      this.buildUnmappedPanel();
    }
  } catch (error) {
    console.error('Delete Network Error:', error);
    this.clashNotification = 'Gagal menghapus: Network error. Cek console (F12).';
    this.entries.splice(originalIndex, 0, entry);
    this.buildGrid();
    this.buildUnmappedPanel();
  }
},

async onDropSwapAware(ev, targetDay, targetPeriod, targetEl) {
  if (this.viewMode === 'teacher') return;
  ev.preventDefault();
  if (this.isLocked) return;

  const dt = JSON.parse(ev.dataTransfer.getData('text/plain') || '{}');
  const headers = { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' };

  if (!this.checkCanDropTarget(targetDay, targetPeriod)) {
    this.clashNotification = '⛔️ Tidak bisa drop ke slot Istirahat atau Kegiatan.';
    return;
  }

  const moving = dt.isMove
    ? this.entries.find(e => e.id && Number(e.id) === Number(dt.id))
    : null;

const isTeacherView = this.viewMode === 'teacher';
const activeClassId = Number(this.activeClassId);

const target = this.entries.find(e =>
  Number(e.weekday) === Number(targetDay) &&
  Number(e.period_start) === Number(targetPeriod) &&
  ( isTeacherView ? true : Number(e.student_class_id) === activeClassId )
);

// === MODE SWAP (kalau ada target apapun) ===
if (moving && target) {
  if (Number(moving.id) === Number(target.id)) return;

  const fromDay    = Number(moving.weekday);
  const fromPeriod = Number(moving.period_start);

  // tukar posisi LOKAL
  moving.weekday      = targetDay;
  moving.period_start = targetPeriod;
  target.weekday      = fromDay;
  target.period_start = fromPeriod;

  // render realtime ke dua tampilan
  this.entries = [...this.entries];
  this.updateClashList();
  this.buildGrid(); this.buildUnmappedPanel();
  this.renderTeacherPanel(); this.renderTeacherGrid();

  // efek flash
  if (targetEl) this.flash(targetEl);
  const grids = [
    document.getElementById('grid-wrapper'),
    document.getElementById('teacher-schedule-grid')
  ];
  grids.forEach(g=>{
    const el = g?.querySelector(`[data-day="${fromDay}"][data-period="${fromPeriod}"]`);
    if (el) this.flash(el);
  });

  // simpan ke server (dua POST /move)
  try {
    const headers = { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' };
    const r1 = await fetch(`${this.routes.entriesBase}/${moving.id}/move`, {
      method:'POST', headers, body: JSON.stringify({ weekday: targetDay, period_start: targetPeriod })
    });
    const r2 = await fetch(`${this.routes.entriesBase}/${target.id}/move`, {
      method:'POST', headers, body: JSON.stringify({ weekday: fromDay, period_start: fromPeriod })
    });
    if (!r1.ok || !r2.ok) throw new Error('server swap failed');
  } catch (e) {
    console.error('Swap gagal:', e);
    this.clashNotification = 'Gagal menyimpan swap. Dibalikkan.';

    // rollback lokal
    moving.weekday      = fromDay;
    moving.period_start = fromPeriod;
    target.weekday      = targetDay;
    target.period_start = targetPeriod;

    this.entries = [...this.entries];
    this.updateClashList();
    this.buildGrid(); this.buildUnmappedPanel();
    this.renderTeacherPanel(); this.renderTeacherGrid();
  }
  return;
}

// === MODE NORMAL (drop ke slot yg benar-benar kosong) ===
return this.onDrop(ev, targetDay, targetPeriod);
},


flash(el) {
  if (!el) return;
  el.classList.remove('flash-swap');
  void el.offsetWidth;
  el.classList.add('flash-swap');
},

async onDrop(ev, targetDay, targetPeriod){
  if (this.viewMode === 'teacher') return;
          ev.preventDefault();
          if (this.isLocked) return;
          
          const dt = JSON.parse(ev.dataTransfer.getData('text/plain')||'{}');

          if (!this.checkCanDropTarget(targetDay, targetPeriod)) {
              this.clashNotification = '⛔️ Gagal! Tidak bisa drop ke slot Istirahat atau Kegiatan.';
              return;
          }

            let url = ''; let payload = {}; let method = 'POST';
          let headers = {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'};

            if (dt.isNew) {
                url = this.routes.createEntry;
                payload = {
                    schedule_set_id: {{ $scheduleSet->id }},
                    class_subject_id: dt.classSubjectId,
                    student_class_id: dt.studentClassId,
                    weekday: targetDay,
                    period_start: targetPeriod
                };
                method = 'POST';
            } else if (dt.isMove) {
                url = this.routes.entriesBase + '/' + dt.id + '/move';
                payload = { weekday: targetDay, period_start: targetPeriod };
                method = 'POST';
            } else {
                console.error('Invalid drop data type'); return;
            }

            let tempEntryId = null;
            if (dt.isNew) {
                tempEntryId = 'temp-' + Date.now();
                const newEntryData = {
                     id: tempEntryId,
                     schedule_set_id: {{ $scheduleSet->id }},
                     class_subject_id: dt.classSubjectId,
                     student_class_id: dt.studentClassId,
                     weekday: targetDay,
                     period_start: targetPeriod,
                     period_span: 1,
                     class_subject: {
                         id: dt.classSubjectId,
                         subject: dt.subject || { name: 'Mapel?', id: null },
                         teacher: dt.teacher || { full_name: 'Guru?', id: null },
                         teacher_id: dt.teacherId
                     }
                };
                this.entries = [...this.entries, newEntryData];

            } else if (dt.isMove) {
            // GANTI: jangan mutasi langsung; buat objek baru + set array baru biar reaktif
            this.entries = this.entries.map(e =>
                e.id && Number(e.id) === Number(dt.id)
                ? { ...e, weekday: targetDay, period_start: targetPeriod }
                : e
            );
            }

            // ⬇️ WAJIB: segarkan state + hitung bentrok + render
            this.updateClashList();
            this.buildGrid();
            this.buildUnmappedPanel();
            this.renderTeacherPanel();
            this.renderTeacherGrid();

 
            try {
                const res = await fetch(url, { method, headers, body: JSON.stringify(payload) });
  

                if (!res.ok){
                    const errorText = await res.text();
                    console.error('Server Error Response:', errorText);
                    let displayError = errorText;
                    if (errorText.includes('<html')) {
                        const titleMatch = errorText.match(/<title>(.*?)<\/title>/);
                        const bodyMatch = errorText.match(/<div class="mt-4 text-lg.*?>(.*?)<\/div>/s);
                        displayError = titleMatch ? titleMatch[1] : (bodyMatch ? bodyMatch[1].trim().replace(/<[^>]+>/g, '') : 'Server Error');
                    }
                    if (!this.clashNotification) {
                        this.clashNotification = 'Gagal: ' + displayError;
                    }

                     if(dt.isNew && tempEntryId) {
                         const idx = this.entries.findIndex(e => e.id === tempEntryId);
                         if (idx > -1) this.entries.splice(idx, 1);
                     } else if (dt.isMove) {
                         console.warn("Move failed on server. UI state might be inconsistent. Please refresh.");
                         const entryIndex = this.entries.findIndex(e => e.id === dt.id);
                         if (entryIndex > -1) {
                            const originalEntry = entries.find(e => e.id === dt.id);
                            if (originalEntry) this.entries[entryIndex] = {...originalEntry};
                         }
                     }
                    this.buildGrid();
                    this.buildUnmappedPanel();
                    return;
                }

                    if (dt.isNew && tempEntryId) {
                    const result = await res.json();
                    const createdEntry = result.entry;
                    this.entries = this.entries.map(e => e.id === tempEntryId ? { ...e, ...createdEntry } : e);
                    this.updateClashList();
                    this.buildGrid();
                    this.buildUnmappedPanel();
                    this.renderTeacherPanel();
                    this.renderTeacherGrid();
                    }


            } catch (error) {
                console.error('Fetch Network Error:', error);
                if (!this.clashNotification) {
                    this.clashNotification = 'Gagal: Network error. Cek console (F12).';
                }
                 if(dt.isNew && tempEntryId) {
                     const idx = this.entries.findIndex(e => e.id === tempEntryId);
                     if (idx > -1) this.entries.splice(idx, 1);
                 } else if (dt.isMove) {
                      console.warn("Network error during move. UI state might be inconsistent. Please refresh.");
                 }
                this.buildGrid();
                this.buildUnmappedPanel();
                this.renderTeacherPanel();
                this.renderTeacherGrid()
            }
        },

        addManualSlot(day) {
        if (this.isLocked) return;
        if (!this.userExtraSlots[day]) this.userExtraSlots[day] = 0;

        const currentCfg = this.configs.find(c => c.weekday === day);
        const periodsPerDay = currentCfg ? currentCfg.periods_per_day : 0;
        if (periodsPerDay < 9) {
            this.clashNotification = '⛔️ Tidak bisa menambah slot manual di hari dengan kurang dari 9 jam pelajaran normal.';
            return;
        }

        if (this.userExtraSlots[day] < 2) {
            this.userExtraSlots[day]++;   // ⬅️ tidak di-reset di buildGrid
            this.buildGrid();
        } else {
            this.clashNotification = '⛔️ Maksimal 2 slot manual per hari.';
        }
        },

      updateClashList() {
  // Peta bentrok per entry di kelas aktif (hanya bentrok guru antar-kelas)
  const map = {};
  if (!this.entries || this.entries.length === 0) {
    this.clashMap = map;
    return;
  }

  const activeClassId = Number(this.activeClassId);

  // Ambil entri kelas aktif saja
  const activeEntries = this.entries.filter(
    e => Number(e?.student_class_id) === activeClassId
  );

  activeEntries.forEach(entry => {
    if (!entry || entry.id == null || !entry.class_subject) return;

    const teacherId = this.entryTeacherId(entry);
    const w = Number(entry.weekday);
    const p = Number(entry.period_start);
    if (!teacherId || !w || !p) return;

    // Cari entri lain (kelas lain) dengan guru & slot yang sama
    const others = this.entries.filter(other =>
      other &&
      other.id !== entry.id &&
      Number(other.student_class_id) !== activeClassId &&
      this.entryTeacherId(other) === teacherId &&
      Number(other.weekday) === w &&
      Number(other.period_start) === p
    );

    if (others.length > 0) {
      // Kumpulkan nama kelas lawan, unik & ringkas
      const names = Array.from(new Set(
        others.map(o => (this.allClassNames[o.student_class_id] || 'kelas lain')
                        .split('/')[0].trim())
      ));
      let msg = '';
      if (names.length === 1) {
        msg = `Bentrok dengan ${names[0]}`;
      } else if (names.length === 2) {
        msg = `Bentrok dengan ${names[0]}, ${names[1]}`;
      } else {
        msg = `Bentrok dengan ${names[0]}, ${names[1]} +${names.length - 2}`;
      }
      map[entry.id] = msg;
    }
  });

  this.clashMap = map;
},

buildGrid () {
  // reset extra otomatis; extra manual TIDAK direset
  this.autoExtraSlots = {};

  // peta config per hari
  const cfgMap = {};
  (this.configs || []).forEach(c => {
    cfgMap[c.weekday] = {
      weekday: c.weekday,
      pl: Number(c.period_length_minutes) || 40,
      total: Number(c.periods_per_day) || 10,
      breaks: Array.isArray(c.breaks) ? c.breaks : [],
      events: Array.isArray(c.events) ? c.events : []
    };
  });

  const mount = document.getElementById('grid-wrapper');
  if (!mount) return;
  mount.innerHTML = '';

  const classId = Number(this.activeClassId);

  // group entries untuk kelas aktif
  const grouped = {};
  (this.entries || []).forEach(e => {
    if (!e || Number(e.student_class_id) !== classId) return;
    const d = Number(e.weekday);
    (grouped[d] ||= []).push(e);
  });
  Object.keys(grouped).forEach(d => grouped[d].sort((a, b) => a.period_start - b.period_start));

  const row = document.createElement('div');
  row.className = 'schedule-grid';

  this.workDays.forEach(day => {
    const cfg = cfgMap[day] || { pl: 40, total: 10, breaks: [], events: [] };
    const pl    = Number(cfg.pl) || 40;
    const total = Number(cfg.total) || 10;

    // OCC: isi slot normal (1..total) dengan block/event & entri
    const occ = {};
    const rawBlocks = [
      ...(cfg.breaks || []).map(b => ({ label: 'Istirahat', start_period: Number(b.start_period || 1), duration: Number(b.duration || pl) })),
      ...(cfg.events || []).map(e => ({ label: (e.label || 'Kegiatan'), start_period: Number(e.start_period || 1), duration: Number(e.duration || pl) }))
    ];

    // tandai block + span / skip (hanya di area normal <= total)
    rawBlocks.forEach(b => {
      const span = Math.max(1, Math.ceil(b.duration / pl));
      for (let i = 0; i < span; i++) {
        const p = Number(b.start_period) + i;
        if (p >= 1 && p <= total) {
          occ[p] = i === 0 ? { type: 'block', label: b.label, duration: b.duration } : { type: 'skip' };
        }
      }
    });

    // letakkan entri kelas aktif & cari p tertinggi (buat autoExtra)
    let actualMaxPeriod = total;
    (grouped[day] || []).forEach(entry => {
      const p = Number(entry.period_start);
      if (p >= 1) {
        if (!entry.class_subject) {
          const pool = this.classSubjectsByClass[classId] || [];
          entry.class_subject =
            pool.find(cs => cs.id === entry.class_subject_id) ||
            { subject: { name: 'Mapel?' }, teacher: { full_name: 'Guru?' } };
        }
        occ[p] = { type: 'entry', entry };
        if (p > actualMaxPeriod) actualMaxPeriod = p;
      }
    });

    // === hitung extra & tinggi grid yang DITAMPILKAN ===
    const autoExtra = Math.max(0, actualMaxPeriod - total);
    const userExtra = this.userExtraSlots[day] || 0;
    this.autoExtraSlots[day] = autoExtra;

    const showRows = total + autoExtra + userExtra; // <-- KUNCI

    // === header kolom ===
    const col  = document.createElement('div');
    col.className = 'bg-white rounded border flex flex-col';

    const head = document.createElement('div');
    head.className = 'px-3 py-2 border-b text-sm font-semibold flex-shrink-0 flex items-baseline justify-between';

    const title = document.createElement('div');
    title.textContent = this.weekdayName(day);

    const sub = document.createElement('div');
    sub.className = 'text-xs text-gray-500 font-normal';
    const extraSum = autoExtra + userExtra;
    sub.textContent = extraSum > 0 ? `${total} + ${extraSum} Jam Pelajaran` : `${total} Jam Pelajaran`;

    head.appendChild(title);
    head.appendChild(sub);
    col.appendChild(head);

    // === body: rail waktu + slot ===
    const bodyWrapper = document.createElement('div');
    bodyWrapper.className = 'flex-grow';

    const body = document.createElement('div');
    body.className = 'p-2 grid grid-cols-[auto_1fr] gap-2';

    // rail waktu
    const rail = document.createElement('div');
    rail.className = 'space-y-1';

    let lastPeriodEndTime = String(this.startTime || '07:00').slice(0, 5);
    for (let p = 1; p <= showRows; p++) {
      let dur = pl;
      let isBlock = false;
      let isSkipped = false;
      const cell = occ[p];

      if (p <= total && cell && cell.type === 'block') { isBlock = true; dur = cell.duration; }
      else if (p <= total && cell && cell.type === 'skip') { isSkipped = true; }

      const tStart = lastPeriodEndTime;
      const tEnd   = this.timeAdd(tStart, dur);

      if (!isSkipped) {
        const t = document.createElement('div');
        t.className = (isBlock ? 'min-h-[3rem]' : 'h-12') +
          ' text-[11px] text-gray-500 flex items-center justify-end pt-1 pr-1 text-right whitespace-nowrap';
        t.textContent = `${tStart}-${tEnd}`;
        rail.appendChild(t);
      }
      lastPeriodEndTime = tEnd;
    }
    body.appendChild(rail);

    // kolom slot
    const slots = document.createElement('div');
    slots.className = 'space-y-1';

for (let p = 1; p <= showRows; p++) {
  const cell = occ[p];

  // === 1) BUAT CONTAINER SLOT SEKALI SAJA ===
  const slotEl = document.createElement('div');
  slotEl.setAttribute('data-day', String(day));
  slotEl.setAttribute('data-period', String(p));

  // helper: pasang listener drop/swap pada slot container
const attachDropListeners = () => {
  if (this.isLocked) return;
  ['dragover','dragenter','dragleave','drop'].forEach(evt => {
    slotEl.removeEventListener(evt, this[`__${evt}_listener`]);
  });

  this.__dragover_listener = ev => { ev.preventDefault(); };
  this.__dragenter_listener = () => slotEl.classList.add('drop-hover');
  this.__dragleave_listener = () => slotEl.classList.remove('drop-hover');
  this.__drop_listener = ev => {
    ev.preventDefault();
    slotEl.classList.remove('drop-hover');
    this.onDropSwapAware(ev, day, p, slotEl);
  };

  slotEl.addEventListener('dragover', this.__dragover_listener);
  slotEl.addEventListener('dragenter', this.__dragenter_listener);
  slotEl.addEventListener('dragleave', this.__dragleave_listener);
  slotEl.addEventListener('drop', this.__drop_listener);
};

  // === 2) CABANG UI ===
  if (!cell) {
    // slot kosong → aktif untuk drop
    slotEl.className =
      'h-12 flex items-center justify-between text-[11px] px-2 border rounded bg-white hover:bg-gray-50';
    slotEl.textContent = `Ke-${p}`;
    if (!this.isLocked) attachDropListeners();
    if (this.isLocked) slotEl.classList.add('opacity-70');

  } else if (cell.type === 'block' && p <= total) {
    // istirahat/kegiatan → TIDAK bisa drop
    slotEl.className =
      'min-h-[3rem] flex items-center text-[12px] px-2 border rounded bg-amber-100 text-amber-800';
    slotEl.textContent = cell.label || 'Kegiatan';

  } else if (cell.type === 'entry') {
    // entry → container slot YANG SAMA, diisi konten kartu
    const e = cell.entry;
    const clashMsg = this.clashMap ? this.clashMap[e.id] : null;

    slotEl.className = 'h-12 border rounded p-1 flex items-center gap-1';
    slotEl.innerHTML = '';

    // aktifkan drop di level slot (untuk swap)
    if (!this.isLocked) attachDropListeners();

    // kartu bisa di-drag (untuk pindah/mulai swap)
    if (!this.isLocked) {
        
      slotEl.classList.add('cursor-move');
      slotEl.draggable = true;
      slotEl.addEventListener('dragstart', ev => this.onDragStart(ev, e));
    }

    const subjectId =
      e.class_subject?.subject_id ||
      e.class_subject?.subject?.id ||
      e.class_subject_id || 1;
    const bg = this.subjectColor(subjectId);

    if (clashMsg) {
      // mode bentrok
      slotEl.style.background = '#ffffff';
      slotEl.style.borderColor = '#ef4444';
      slotEl.style.borderWidth = '2px';

      const info = document.createElement('div');
      info.className =
        'flex-1 flex flex-col justify-center overflow-hidden pointer-events-none';
      info.innerHTML = `
        <div class="text-[11px] font-extrabold text-red-600 truncate leading-tight">
          ${this.formatTeacherName(this.entryTeacher(e)) || 'Guru?'}
        </div>
        <div class="text-[10px] text-gray-600 truncate leading-tight">${clashMsg}</div>
      `;

      const del = document.createElement('button');
      del.type = 'button';
      del.className =
        'flex-shrink-0 w-5 h-5 rounded-full bg-red-100 hover:bg-red-200 text-red-700 flex items-center justify-center text-xs';
      del.innerHTML = '&times;';
      if (!this.isLocked) {
        del.addEventListener('click', ev => {
          ev.stopPropagation();
          this.deleteEntry(e);
        });
      }

      slotEl.appendChild(info);
      slotEl.appendChild(del);
    } else {
      // normal
      slotEl.classList.add('text-white');
      slotEl.style.background = bg;
      slotEl.style.borderColor = bg;
      slotEl.style.borderWidth = '1px';

      const info = document.createElement('div');
      info.className =
        'flex-1 flex flex-col justify-center overflow-hidden pointer-events-none';

      const tDiv = document.createElement('div');
      tDiv.className =
        'text-[11px] font-semibold leading-tight overflow-hidden whitespace-nowrap';
      tDiv.textContent =
        this.formatTeacherName(this.entryTeacher(e)) || 'Guru?';

      const sDiv = document.createElement('div');
      sDiv.className =
        'text-[11px] leading-tight overflow-hidden whitespace-nowrap';
      sDiv.textContent = e.class_subject?.subject?.name || 'Mapel?';

      // penyesuaian teks setelah render
      this.$nextTick(() => {
        this.observeTextFit?.(tDiv, tDiv.textContent || '');
        this.observeTextFit?.(sDiv, sDiv.textContent || '');
      });

      info.appendChild(tDiv);
      info.appendChild(sDiv);

      const del = document.createElement('button');
      del.type = 'button';
      del.className =
        'flex-shrink-0 w-5 h-5 rounded-full bg-black bg-opacity-20 hover:bg-opacity-40 flex items-center justify-center text-xs';
      del.innerHTML = '&times;';
      if (!this.isLocked) {
        del.addEventListener('click', ev => {
          ev.stopPropagation();
          this.deleteEntry(e);
        });
      }

      slotEl.appendChild(info);
      slotEl.appendChild(del);
    }
  }

  // === 3) APPEND SEKALI SAJA ===
  slots.appendChild(slotEl);
}

    body.appendChild(slots);
    bodyWrapper.appendChild(body);

    // tombol tambah slot manual
    const ctrl = document.createElement('div');
    ctrl.className = 'p-2 text-center border-t';

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'text-xs text-indigo-600 hover:text-indigo-800 disabled:opacity-50 disabled:cursor-not-allowed';
    btn.textContent = '+ Tambah Slot Manual';
    btn.disabled = (this.userExtraSlots[day] || 0) >= 2 || total < 9 || this.isLocked;
    btn.addEventListener('click', () => this.addManualSlot(day));

    ctrl.appendChild(btn);
    bodyWrapper.appendChild(ctrl);

    col.appendChild(bodyWrapper);
    row.appendChild(col);
  });

  mount.appendChild(row);
},

      // ---------- GRID GURU ----------
// ==== [TEACHER PATCH: GRID GURU] ganti seluruh renderTeacherGrid() ====
renderTeacherGrid() {
  const mountGrid = document.getElementById('teacher-schedule-grid');
  if (!mountGrid) return;
  mountGrid.innerHTML = '';

  const tId = +this.activeTeacherId;
  if (!tId) {
    mountGrid.innerHTML = '<p class="text-sm text-gray-500">Pilih guru terlebih dahulu.</p>';
    return;
  }

  // peta config per hari
  const cfgMap = {};
  (this.configs || []).forEach(c=>{
    cfgMap[c.weekday] = {
      pl: +c.period_length_minutes||40,
      total: +c.periods_per_day||10,
      breaks: c.breaks||[],
      events: c.events||[]
    };
  });

  // entries guru ini
  const tEntries = (this.entries||[]).filter(e=>this.entryTeacherId(e)===tId);
  const row = document.createElement('div');
  row.className = 'schedule-grid';

  this.workDays.forEach(day=>{
    const cfg = cfgMap[day] || {pl:40,total:10,breaks:[],events:[]};
    const pl = +cfg.pl, total = +cfg.total;

    const occ = {};
    // tandai block/event
    [...(cfg.breaks||[]),...(cfg.events||[])].forEach(b=>{
      const span = Math.max(1, Math.ceil((+b.duration||pl)/pl));
      for(let i=0;i<span;i++){
        const p = (+b.start_period||1)+i;
        if(p>=1 && p<=total){
          occ[p] = i===0
            ? {type:'block', label:b.label||'Kegiatan', duration:+b.duration||pl}
            : {type:'skip'};
        }
      }
    });
    // taruh entry guru
    tEntries.forEach(e=>{ if(+e.weekday===day) occ[+e.period_start] = {type:'entry', entry:e}; });

    // kolom hari
    const col = document.createElement('div');
    col.className = 'bg-white rounded border flex flex-col';
    const head = document.createElement('div');
    head.className = 'px-3 py-2 border-b text-sm font-semibold flex justify-between';
    head.innerHTML = `<div>${this.weekdayName(day)}</div><div class="text-xs text-gray-500">${total} JP</div>`;
    col.appendChild(head);

    const body = document.createElement('div');
    body.className = 'p-2 grid grid-cols-[auto_1fr] gap-2';

    // rail waktu
    const rail = document.createElement('div');
    rail.className = 'space-y-1';
    let last = String(this.startTime||'07:00').slice(0,5);
    for(let p=1;p<=total;p++){
      const cell=occ[p]; let dur=pl;
      if(cell?.type==='block') dur=cell.duration;
      const t1=last, t2=this.timeAdd(t1,dur);
      if(!(cell?.type==='skip')){
        const t=document.createElement('div');
        t.className=(cell?.type==='block'?'min-h-[3rem]':'h-12')+' text-[11px] text-gray-500 flex items-center justify-end pr-1 whitespace-nowrap';
        t.textContent=`${t1}-${t2}`;
        rail.appendChild(t);
      }
      last=t2;
    }
    body.appendChild(rail);

    // slot (read-only, TANPA drop listener & TANPA delete)
    const slots = document.createElement('div');
    slots.className = 'space-y-1';

    for(let p=1;p<=total;p++){
      const cell=occ[p];
      if(cell?.type==='skip') continue;

      const slotEl = document.createElement('div');
      slotEl.setAttribute('data-day', String(day));
      slotEl.setAttribute('data-period', String(p));

      if(!cell){
        slotEl.className='h-12 flex items-center justify-between text-[11px] px-2 border rounded bg-white';
        slotEl.textContent=`Ke-${p}`; // read-only (tidak bisa drop)
      }else if(cell.type==='block'){
        slotEl.className='min-h-[3rem] flex items-center text-[12px] px-2 border rounded bg-amber-100 text-amber-800';
        slotEl.textContent=cell.label||'Kegiatan';
      }else{ // entry
        const e=cell.entry;
        const bg=this.subjectColor(e.class_subject?.subject_id || e.class_subject?.subject?.id || 1);
        const classClr = this.classColor(e.student_class_id);
        const className=this.allClassNames[e.student_class_id]||'Kelas ?';
        const subj=e.class_subject?.subject?.name||'Mapel?';

        slotEl.className='h-12 border rounded p-1 pl-2 flex items-center gap-1 text-white';
        slotEl.style.background=bg; slotEl.style.borderColor=bg;
        slotEl.style.boxShadow = `inset 4px 0 0 0 ${classClr}`;

        // ⛔ TANPA draggable & TANPA drop
        slotEl.draggable = false;
        slotEl.classList.remove('cursor-move');

        const info=document.createElement('div');
        info.className='flex-1 overflow-hidden';
        info.innerHTML=`
          <div class="text-[11px] font-semibold truncate">${subj}</div>
          <div class="text-[10px] opacity-90 truncate">${className}</div>
        `;

        // ⛔ tidak render tombol delete
        slotEl.appendChild(info);
      }

      slots.appendChild(slotEl);
    }

    body.appendChild(slots);
    col.appendChild(body);
    row.appendChild(col);
  });

  mountGrid.appendChild(row);
},


      // ---------- AKSI KHUSUS KELAS/GURU ----------
      async clearClassSchedule(){
        if(this.isLocked) return;
        const classId=+this.activeClassId; if(!classId) return;
        if(!confirm('Hapus semua jadwal kelas ini?')) return;
        const url=`${this.routes.clearClassBase}/${classId}`;
        const bak=[...this.entries];
        this.entries=this.entries.filter(e=>+e.student_class_id!==classId);
        this.buildGrid(); this.buildUnmappedPanel();
        const r=await fetch(url,{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}});
        if(!r.ok){alert('Gagal hapus di server'); this.entries=bak; this.buildGrid(); this.buildUnmappedPanel();}
      },


    };
  }
  </script>
  @endpush
</x-app-layout>

