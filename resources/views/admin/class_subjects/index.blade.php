<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl leading-tight">
                Pembelajaran Kelas: {{ $class->name }}
            </h2>

            <a href="{{ route('admin.classes.index') }}"
               class="inline-flex items-center gap-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 text-sm transition-colors">
                ← Kembali ke Daftar Kelas
            </a>
        </div>
    </x-slot>

    @push('styles')
<style>
    /* --- Tambahan utama: hilangkan scroll body/html --- */
    html, body {
        height: 100%;
        overflow: hidden !important; /* hilangkan scroll luar */
    }

    /* --- Pastikan wrapper utama (Jetstream) bisa scroll --- */
    main {
        overflow-y: auto !important;
        height: 100vh !important;
        -webkit-overflow-scrolling: touch;
    }

    /* --- Styling lain tetap --- */
    .ts-control { border-radius: 0.375rem !important; border-color: #D1D5DB !important; min-height: 38px !important; padding-top: 0.3rem !important; padding-bottom: 0.3rem !important; }
    .ts-input { height: auto !important; }
    .ts-dropdown { border-radius: 0.375rem !important; border-color: #D1D5DB !important; }
    .row-handle { cursor: grab; user-select: none; }
    .row-handle:active { cursor: grabbing; }
    .sortable-ghost { opacity: 0.4; background: #fffbeb; }
    .sortable-chosen { background-color: #f0f9ff; }
    [x-cloak] { display: none !important; }

    .notif-toast {
        position: fixed;
        bottom: 16px;
        right: 20px;
        background: #16a34a;
        color: white;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 0.85rem;
        box-shadow: 0 2px 6px rgba(0,0,0,.25);
        opacity: 0;
        transform: translateY(10px);
        transition: opacity .2s ease, transform .2s ease;
        z-index: 50;
    }
    .notif-toast.show { opacity: 1; transform: translateY(0); }
    .opacity-0 { opacity: 0; }
.transition { transition: all .2s ease; }
.duration-200 { transition-duration: 200ms; }
</style>
    @endpush

    <div class="space-y-6">
        @include('layouts.partials.flash-messages')

        {{-- Header Halaman --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
                <h3 class="text-lg font-semibold">Daftar Mapel Kelas {{ $class->name }}</h3>
                <div class="flex flex-wrap items-center gap-2">
                    @if($class->homeroomTeacher)
                        <form action="{{ route('admin.class-subjects.assign-homeroom', $class->id) }}" method="POST"
                              onsubmit="return confirm('Terapkan wali kelas ke semua mapel? Ini akan mengganti guru utama yang sudah ada.');">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                Terapkan Wali Kelas ke Semua Mapel
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-gray-500">Wali kelas belum diatur.</span>
                    @endif
                    <a href="{{ route('admin.school-subjects.index') }}"
                       class="px-3 py-2 text-sm bg-purple-600 text-white rounded-md hover:bg-purple-700">
                        Atur Struktur Mapel (Template)
                    </a>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">
                Daftar mata pelajaran di bawah ini otomatis disinkronkan dari Struktur Mapel.
                Anda dapat mengatur guru pengampu & jamnya di sini, serta menambahkan mapel manual jika diperlukan.
            </p>
        </div>

        {{-- Loop Grup Mapel --}}
        @if($groupedClassSubjects->isEmpty() && $uncategorizedSubjects->isEmpty())
            <div class="bg-white p-6 shadow sm:rounded-lg text-center text-gray-500">
                Belum ada Kelompok Mata Pelajaran (berdasarkan Struktur Mapel)
                yang cocok untuk Tingkat {{ $class->grade_level }}
                @if($class->major) atau Jurusan {{ $class->major->name }} @endif.
                <a href="{{ route('admin.school-subjects.index') }}" class="text-blue-600 font-semibold underline block mt-2">
                    Atur Struktur Mapel di sini
                </a>.
            </div>
        @else
            @foreach ($groupedClassSubjects as $group)
                @include('admin.class_subjects.partials._group_table', [
                    'group' => $group,
                    'subjects' => $group->subjects,
                    'class' => $class
                ])
            @endforeach

            @if($uncategorizedSubjects->isNotEmpty())
                <h4 class="text-md font-semibold mt-6 mb-2 p-2 bg-yellow-100 text-yellow-800 rounded">
                    Mapel Tanpa Kelompok (Lama)
                </h4>
                @include('admin.class_subjects.partials._group_table', [
                    'group' => null,
                    'subjects' => $uncategorizedSubjects,
                    'class' => $class
                ])
            @endif
        @endif
    </div>

    <div id="notifToast" class="notif-toast">✔ Tersimpan</div>

@push('scripts')
{{-- Library yang dibutuhkan --}}
<script>
  window.__CSRF__ = '{{ csrf_token() }}';

  // pastikan tanpa double slash
  const BASE_CS_URL = @json(url('admin/classes/'.$class->id.'/subjects'));

  function csUrl(id) {
    const _id = String(id ?? '').trim();
    return `${BASE_CS_URL}/${_id}`;
  }
  const CSProxy = {
    async save(id, payload = {}) {
      const res = await fetch(csUrl(id), {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': window.__CSRF__,
        },
        body: JSON.stringify(payload)
      });
      if (!res.ok) {
        const t = await res.text().catch(()=> '');
        throw new Error(`HTTP ${res.status} :: ${t || 'Save gagal'}`);
      }
      return res.json().catch(()=> ({}));
    },


  };
</script>



<script>
document.addEventListener('alpine:init', () => {

Alpine.data('subjectRow', (classSubjectId, initialData) => ({
 id: Number(classSubjectId),
  totalHours: Number(initialData?.total_hours ?? 0),
  mainTeacherId: initialData?.teacher_id ?? null,
  mainTeacherHours: Number(initialData?.teacher_hours ?? 0),
  additionalTeachers: Array.isArray(initialData?.additionalTeachers)
    ? initialData.additionalTeachers.map((t, i) => ({ ...t, _tempId: `existing_${i}` }))
    : [],
  mainTeacherName: initialData?.teacher_name ?? null, // ✅ Tambahkan ini
  status: 'idle',
  errorMessage: '',

    // ===== GETTERS =====
    get totalAllocatedHours() {
      const mainH = Number(this.mainTeacherHours) || 0;
      const addH  = this.additionalTeachers.reduce((s, t) => s + (Number(t.hours) || 0), 0);
      return mainH + addH;
    },
    get remainingHours() {
      return (Number(this.totalHours) || 0) - this.totalAllocatedHours;
    },
    get showAddButton() {
      return (Number(this.mainTeacherHours) || 0) > 0 && this.remainingHours > 0;
    },

    // ===== INIT =====
    init() {
      this.$nextTick(() => {
        this.initMainTomSelect();
        this.initAdditionalTomSelects();
      });
    },

    // ===== TomSelect: GURU UTAMA =====
initMainTomSelect() {
  const mainEl = this.$refs?.mainTeacherSelect ?? this.$el.querySelector('.tom-select-teacher-main');
  if (!mainEl) return;

  // Hancurkan instance lama bila ada
  if (mainEl.tomselect) {
    try { mainEl.tomselect.destroy(); } catch {}
  }

  const ts = initSingleTomSelect(mainEl, '{{ route("admin.api.teachers.search") }}', 2);
  if (!ts) return;
  this.tsMain = ts;

  // Saat ganti guru
  ts.on('change', async (value) => {
    const newVal = value === '' ? null : Number(value);
    this.mainTeacherId = newVal;
    this.status = 'saving';
    await this.save(); // 🔥 panggil save() penuh agar trigger commit ke DB

    // === 💡 Re-init ringan untuk refresh label (tanpa flicker berlebihan)
    this.$nextTick(() => {
      const textOpt = ts.getItem(value)?.textContent || ts.getOption(value)?.textContent || '';
      if (textOpt) {
        mainEl.dataset.initialValue = value;
        mainEl.dataset.initialText = textOpt;
      }
      try { ts.destroy(); } catch {}
      this.initMainTomSelect(); // panggil ulang dirinya sendiri (refresh UI)
    });
  });
},

    // ===== TomSelect: GURU TAMBAHAN (scan by class, no x-ref dinamis) =====
initAdditionalTomSelects() {
  const container = this.$el; // tbody komponen ini
  const nodes = Array.from(container.querySelectorAll('.additional-row .js-add-teacher'));

  nodes.forEach((el, idx) => {
    if (el._ts_init) return;

    // Ambil initial dari atribut yang Alpine sudah set
    const initVal  = String(el.getAttribute('data-initial-value') || '');
    const initText = el.getAttribute('data-initial-text') || '';

    // Hancurkan kalau ada sisa instance
    if (el.tomselect) { try { el.tomselect.destroy(); } catch {} }
    el.classList.remove('tomselected', 'ts-hidden-accessible');
    el._ts_init = true;

    const ts = initSingleTomSelect(el, '{{ route("admin.api.teachers.search") }}', 2);
    if (!ts) return;

    // Preload value TANPA trigger 'change'
    if (initVal) {
      if (!ts.options[initVal] && initText) {
        ts.addOption({ id: initVal, text: initText });
      }
      ts.setValue(initVal, false); // false => no change event
    }

    // Baru daftarkan handler perubahan setelah preload
    ts.on('change', (value) => {
      const id = (value === '' ? null : Number(value));
      const i  = nodes.indexOf(el);
      if (i >= 0 && this.additionalTeachers[i]) {
        if (this.additionalTeachers[i].teacher_id !== id) {
          this.additionalTeachers[i].teacher_id = id;
          this.save();
        }
      }
    });
  });
},


    // ===== VALIDASI =====
    validateMainHours() {
      let val = Number(this.mainTeacherHours) || 0;
      if (val < 0) val = 0;
      const addH = this.additionalTeachers.reduce((s, t) => s + (Number(t.hours) || 0), 0);
      const maxForMain = Math.max(0, (Number(this.totalHours) || 0) - addH);
      if (val > maxForMain) val = maxForMain;

      if (this.mainTeacherHours !== val) {
        this.mainTeacherHours = val;
        const inputEl = this.$refs?.mainHoursInput
          ?? this.$el.querySelector('[data-ref="mainHoursInput"], input[name="teacher_hours_main"]');
        if (inputEl) this.$nextTick(() => { inputEl.value = val; });
      }
      this.clearError();
    },

    validateAdditionalHours(index) {
      const row = this.additionalTeachers[index];
      if (!row) return;

      let val = Number(row.hours) || 0;
      if (val < 0) val = 0;

      const otherSum = this.additionalTeachers.reduce((s, t, i) => s + (i === index ? 0 : (Number(t.hours) || 0)), 0);
      const maxForThis = Math.max(0, (Number(this.totalHours) || 0) - (Number(this.mainTeacherHours) || 0) - otherSum);
      if (val > maxForThis) val = maxForThis;

      if (row.hours !== val) row.hours = val;
      this.clearError();
    },

    // ===== CRUD BARIS TAMBAHAN =====
    addTeacher() {
      // (HANYA SATU DEFINISI — yang lama dihapus)
      this.additionalTeachers.push({ _tempId: `new_${Date.now()}`, teacher_id: null, hours: 0 });
      this.$nextTick(() => this.initAdditionalTomSelects());
    },

    removeTeacher(index) {
      const row = this.additionalTeachers[index];
      if (!row) return;
      // Hancurkan instance TS kalau ada
      const sel = this.$el.querySelectorAll('.additional-row .js-add-teacher')[index];
      if (sel?.tomselect) { try { sel.tomselect.destroy(); } catch {} }
      this.additionalTeachers.splice(index, 1);
      this.save();
    },

    // ===== SAVE =====
async save(opts = {}) {
  if (!this.id) return;
  const { keepMainTS = false } = opts;

  this.clearError();
  this.validateMainHours();
  this.additionalTeachers.forEach((_, i) => this.validateAdditionalHours(i));
  await this.$nextTick();

  if (this.totalAllocatedHours > (Number(this.totalHours) || 0)) {
    return this.setError(`Total jam (${this.totalAllocatedHours}) melebihi batas (${this.totalHours}).`);
  }

  this.status = 'saving';

  const payload = {
    teacher_id: this.mainTeacherId != null ? Number(this.mainTeacherId) : null,
    teacher_hours: Number(this.mainTeacherHours) || 0,
    total_hours: Number(this.totalHours) || 0,
    additional_teachers: this.additionalTeachers
      .filter(t => t.teacher_id)
      .map(t => ({
        teacher_id: Number(t.teacher_id),
        hours: Number(t.hours) || 0
      })),
  };

try {
  const res = await fetch(csUrl(this.id), {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': window.__CSRF__,
    },
    body: JSON.stringify(payload)
  });

    const text = await res.text();
    let data = {};
    try { data = JSON.parse(text); } catch {}
 

    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    if (data.success === false) throw new Error(data.message || 'Gagal menyimpan.');

    this.status = 'saved';
    showToast();

    if (keepMainTS && this.tsMain) {
      const val = this.mainTeacherId != null ? String(this.mainTeacherId) : '';
      const label = data.teacher_name || null;
      if (val) {
        const hasOpt = !!this.tsMain.options[val];
        if (!hasOpt && label) {
          this.tsMain.addOption({ id: val, text: label });
        }
        this.tsMain.setValue(val, true);
      } else {
        this.tsMain.clear(true);
      }
    }

    if (Array.isArray(data.additionalTeachers)) {
      this.additionalTeachers = data.additionalTeachers.map((t, i) => ({
        ...t, _tempId: `existing_${i}_${Date.now()}`
      }));
      this.$nextTick(() => this.initAdditionalTomSelects?.());
    }

  } catch (e) {
    this.setError(e.message);
    console.error(`Save error row ${this.id}:`, e);
  } finally {
    setTimeout(() => { if (this.status !== 'error') this.status = 'idle'; }, 1200);
  }
},


async destroy(idParam) {
  const targetId = Number(idParam ?? this.id);
  if (!Number.isFinite(targetId) || targetId <= 0) return;

  try {
    const res = await fetch(csUrl(targetId), {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': window.__CSRF__,
        'Accept': 'application/json'
      }
    });

    // Pastikan hasil dibaca tanpa error
    const data = await res.json().catch(() => ({}));

    if (!res.ok || data?.success === false) {
      console.warn('[DELETE] gagal:', data);
      // jangan pakai alert, cukup console agar tidak ganggu UX
      return;
    }

    // ✅ Hapus baris dengan animasi dan auto tampilkan template kosong
    removeSubjectRow(targetId);

    // ✅ Toast notifikasi
    showToast('✔ Mapel dihapus');
  } catch (e) {
    console.error('[DELETE] catch:', e);
  }
},

    // ===== ERROR HELPERS =====
    setError(msg) { this.status = 'error'; this.errorMessage = msg; setTimeout(() => { if (this.status === 'error') { this.status = 'idle'; this.errorMessage = ''; } }, 5000); },
    clearError() { if (this.status === 'error') { this.status = 'idle'; this.errorMessage = ''; } },
  }));

});
/* ===========================================================
   TomSelect helper (tetap)
   =========================================================== */
function initSingleTomSelect(elementOrSelector, ajaxUrl = null, minQueryLength = 3) {
  const el = typeof elementOrSelector === 'string'
    ? document.querySelector(elementOrSelector)
    : elementOrSelector;
  if (!el || typeof TomSelect === 'undefined') return null;

  if (el.tomselect && typeof el.tomselect.destroy === 'function') {
    try { el.tomselect.destroy(); } catch {}
  }
  el.classList.remove('tomselected', 'ts-hidden-accessible');

  let initialVal = el.dataset.initialValue || el.value || '';
  let initialTxt = el.dataset.initialText || '';
  if (initialVal && !initialTxt) {
    const opt = el.querySelector(`option[value="${CSS.escape(initialVal)}"]`);
    if (opt) initialTxt = opt.textContent;
  }

  const items   = initialVal ? [String(initialVal)] : [];
  const options = (initialVal && initialTxt) ? [{ id: String(initialVal), text: initialTxt }] : [];

  const config = {
    valueField: 'id',
    labelField: 'text',
    searchField: ['text'],
    create: false,
    allowEmptyOption: true,
    placeholder: el.getAttribute('placeholder') || 'Ketik...',
    items, options,
    render: {
      loading: () => '<div class="p-2 text-sm text-gray-500">Mencari...</div>',
      no_results: () => '<div class="p-2 text-sm text-gray-500">Tidak ditemukan.</div>',
      not_loading: (data) => {
        if (data.input.length < minQueryLength && ajaxUrl) {
          return `<div class="p-2 text-sm text-gray-500">Ketik min ${minQueryLength} huruf...</div>`;
        }
      }
    }
  };

  if (ajaxUrl) {
    config.load = (query, cb) => {
      if (query.length < minQueryLength) return cb();
      const url = `${ajaxUrl}${ajaxUrl.includes('?') ? '&' : '?'}q=${encodeURIComponent(query)}`;
      fetch(url).then(r => r.json()).then(j => cb(j.results || [])).catch(() => cb());
    };
  }

  try { return new TomSelect(el, config); } catch { return null; }
}

/* ===========================================================
   Toast (tetap)
   =========================================================== */
function showToast(message = '✔ Tersimpan') {
  const el = document.getElementById('notifToast');
  if (el) {
    el.textContent = message;
    el.classList.add('show');
    setTimeout(() => el.classList.remove('show'), 1500);
  }
}

function removeSubjectRow(targetId) {
  const row = document.getElementById(`subject-row-${targetId}`);
  if (!row) return;

  const table = row.closest('table');
  if (!table) return;

  // Animasi halus
  row.classList.add('opacity-0', 'transition', 'duration-200');

  setTimeout(() => {
    row.remove();

    // 🔄 Gunakan requestAnimationFrame agar DOM sudah mutakhir sebelum cek sisa baris
    requestAnimationFrame(() => {
      const remainingRows = table.querySelectorAll('tbody[id^="subject-row-"]');
      const hasEmptyTemplate = !!table.querySelector('.empty-template-row');

      if (remainingRows.length === 0 && !hasEmptyTemplate) {
        const emptyTbody = document.createElement('tbody');
        emptyTbody.innerHTML = `
          <tr class="empty-template-row">
            <td colspan="6" class="text-center text-gray-500 py-4 italic">
              Tidak ada mapel di kelompok ini…
            </td>
          </tr>`;
        table.appendChild(emptyTbody);
      }
    });
  }, 200);
}
</script>

@endpush
</x-app-layout>