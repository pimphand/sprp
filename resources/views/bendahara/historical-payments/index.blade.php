{{-- resources/views/bendahara/historical-payments/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Impor Pembayaran Historis & Kelola Jenis Biaya Lampau
        </h2>
    </x-slot>

    <div class="space-y-8">
        {{-- ===== NOTIFIKASI ===== --}}
        <div id="notification-container">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{!! session('success') !!}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Gagal!</strong>
                    <span class="block sm:inline">{!! session('error') !!}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <strong class="font-bold">Oops! Terjadi kesalahan validasi.</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- ===== PETUNJUK PENGGUNAAN ===== --}}
        <div class="mb-6 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-800 rounded">
            <p class="font-bold">Petunjuk Penggunaan</p>
            <ol class="list-decimal list-inside text-sm mt-2 space-y-1">
                <li><strong>Langkah 1:</strong> Pilih Tahun Ajaran, lalu kelola (tambah/edit/hapus) jenis biaya "Lainnya".</li>
                <li><strong>Langkah 2:</strong> Setelah jenis biaya siap, pilih Kelas dan Format Template, lalu klik <em>Unduh Template</em>.</li>
                <li>Buka file Excel dan isi nominal pembayaran sesuai kolom.</li>
                <li><strong>Langkah 3:</strong> Kembali ke halaman ini, unggah file Excel yang sudah diisi.</li>
            </ol>
        </div>

        {{-- ===== ALPINE WRAPPER ===== --}}
        <div x-data="historicalPaymentsManager()" class="space-y-8">

            {{-- ================= KOLOM KIRI: KELOLA JENIS BIAYA ================= --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                <section class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h3 class="text-lg font-semibold">Langkah 1: Kelola Jenis Biaya "Lainnya"</h3>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                    class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-lg"
                                    @click="showFeeTable = !showFeeTable">
                                    <span x-show="showFeeTable">Sembunyikan Tabel</span>
                                    <span x-show="!showFeeTable" x-cloak>Tampilkan Tabel</span>
                                </button>

                                <button @click="addFeeType()" :disabled="!yearId"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm disabled:bg-gray-400">
                                    + Tambah Jenis Biaya
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-3 items-end mb-3">
                            <div>
                                <label for="fee_year_select" class="block text-sm font-medium">Pilih Tahun Ajaran</label>
                                <select id="fee_year_select" x-model="yearId" @change="fetchData"
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                    <option value="">-- Pilih Tahun Ajaran --</option>
                                    @foreach($yearsForImport as $year)
                                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="border rounded-lg overflow-hidden">
                            <div x-show="showFeeTable" x-transition.opacity x-transition.scale.origin.top id="fee-type-table-container">
                                <div class="p-4 text-center text-gray-500">Pilih tahun ajaran untuk menampilkan data.</div>
                            </div>
                            <div x-show="!showFeeTable" x-cloak class="p-4 text-gray-500 text-center">
                                Tabel disembunyikan.
                            </div>
                        </div>
                    </div>
                </section>

                {{-- ================= KOLOM KANAN: PILIH DATA & IMPOR ================= --}}
                <aside class="lg:sticky top-6 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 space-y-6">
                            <h3 class="text-lg font-semibold">Langkah 2: Pilih Data & Unduh Template</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium">Tahun Ajaran</label>
                                    <input type="text" readonly :value="getYearName()"
                                           class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Kelas</label>
                                    <select x-model="classId" :disabled="!yearId"
                                            class="mt-1 block w-full rounded-md border-gray-300 disabled:bg-gray-100">
                                        <option value="">-- Pilih Kelas --</option>
                                        <template x-for="cls in classes" :key="cls.id">
                                            <option :value="cls.id" x-text="cls.name"></option>
                                        </template>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium">Format Template</label>
                                    <select x-model="importType" :disabled="!classId"
                                            class="mt-1 block w-full rounded-md border-gray-300 disabled:bg-gray-100">
                                        <option value="">-- Pilih Format --</option>
                                        <option value="spp">Biaya SPP (Bulanan)</option>
                                        <option value="lainnya">Biaya Lainnya (Gabungan)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="text-right">
                                <a :href="downloadUrl()"
                                   :class="!isDownloadReady() ? 'opacity-50 cursor-not-allowed' : ''"
                                   class="inline-flex items-center bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded text-sm">
                                    Unduh Template
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-semibold mb-4">Langkah 3: Unggah File Pembayaran</h3>
                            <form id="importForm"
                                  action="{{ route('bendahara.historical-payments.import') }}"
                                  method="POST" enctype="multipart/form-data"
                                  class="mt-4 space-y-4">
                                @csrf
                                <input type="hidden" name="historical_year_id" :value="yearId">
                                <input type="hidden" name="class_id" :value="classId">
                                <input type="hidden" name="import_type" :value="importType">

                                <input id="payment_file" type="file" name="payment_file" required
                                       class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"/>

                                <div class="flex justify-end mt-4">
                                    <button id="btnImport" type="submit" :disabled="!isDownloadReady()"
                                            class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded disabled:bg-gray-400">
                                        Impor Data Pembayaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- ================= MODAL FORM ================= --}}
            <div id="formModal" class="fixed inset-0 bg-black/40 hidden z-50">
                <div class="bg-white max-w-2xl mx-auto mt-12 mb-12 rounded shadow-lg">
                    <div class="flex justify-between items-center p-4 border-b">
                        <h3 id="modalTitle" class="font-semibold text-lg"></h3>
                        <button type="button" onclick="closeModal()" class="text-gray-500 hover:text-gray-700">✕</button>
                    </div>
                    <div id="modalContent" class="p-6 max-h-[70vh] overflow-y-auto"></div>
                    <div class="flex justify-end p-4 bg-gray-50 border-t">
                        <button type="button" onclick="closeModal()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2">Batal</button>
                        <button id="btnSave" type="button" class="bg-blue-600 text-white px-4 py-2 rounded-md">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
/* ======================================================
 *  === GLOBAL UTILITY: Modal, TomSelect, dan Notifikasi ===
 * ====================================================== */
let modalYearId = null;
let currentFormAction = '';
let currentFormMethod = 'POST';
const formModal = document.getElementById('formModal');
const modalTitle = document.getElementById('modalTitle');
const modalContent = document.getElementById('modalContent');
const btnSave = document.getElementById('btnSave');

/* --- Tutup Modal --- */
function closeModal() {
    if (formModal) formModal.classList.add('hidden');
}

/* --- Buka Modal Dinamis --- */
async function openModal(title, url, actionUrl, method = 'POST') {
    if (!formModal) return alert('Modal tidak ditemukan di halaman.');
    modalTitle.textContent = title;
    currentFormAction = actionUrl;
    currentFormMethod = method;
    formModal.classList.remove('hidden');
    modalContent.innerHTML = '<p class="text-center py-8">Memuat...</p>';

    try {
        modalYearId = document.getElementById('fee_year_select')?.value || null;
        if (!modalYearId && !url.includes('edit')) {
            throw new Error('Silakan pilih Tahun Ajaran di Langkah 1 terlebih dahulu.');
        }

        const response = await fetch(url);
        if (!response.ok) throw new Error(`Server merespon status ${response.status}`);
        const html = await response.text();
        modalContent.innerHTML = html;

        // Reinit Alpine untuk konten modal
        if (window.Alpine) {
            Alpine.initTree(modalContent);
        }

    } catch (error) {
        modalContent.innerHTML = `<p class="text-red-500 text-center py-8">Gagal memuat form: ${error.message}</p>`;
        setTimeout(closeModal, 2000);
    }
}

/* --- Simpan Form dari Modal --- */
if (btnSave) {
    btnSave.addEventListener('click', async () => {
        const form = modalContent.querySelector('#feeTypeForm');
        if (!form) return alert('Form tidak ditemukan di modal.');

        const formData = new FormData(form);
        if (currentFormMethod === 'PUT') formData.append('_method', 'PUT');

        btnSave.disabled = true;
        const original = btnSave.textContent;
        btnSave.textContent = 'Menyimpan...';
        const excludedSelect = document.getElementById('excluded_students')?.tomselect;
        const specificSelect = document.getElementById('specific_students')?.tomselect;

        if (excludedSelect) {
            formData.set('excluded_students', JSON.stringify(excludedSelect.getValue()));
        }
        if (specificSelect) {
            formData.set('specific_students', JSON.stringify(specificSelect.getValue()));
        }
            try {
            const response = await fetch(currentFormAction, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Terjadi kesalahan.');

            document.getElementById('fee-type-table-container').innerHTML = data.html;
            closeModal();
        } catch (err) {
            alert('Gagal menyimpan: ' + err.message);
        } finally {
            btnSave.disabled = false;
            btnSave.textContent = original;
        }
    });
}

/* --- Notifikasi Dinamis --- */
function renderNotice(type, message, errors = null) {
    const wrap = document.getElementById('notification-container');
    const color = type === 'success' ? ['green','Berhasil!'] : ['red','Gagal!'];
    let details = '';
    if (errors && typeof errors === 'object') {
        const items = Object.values(errors).flat().map(e => `<li>${e}</li>`).join('');
        details = `<ul class="mt-2 list-disc list-inside text-sm">${items}</ul>`;
    }
    wrap.innerHTML = `
        <div class="mb-6 bg-${color[0]}-100 border border-${color[0]}-400 text-${color[0]}-700 px-4 py-3 rounded relative transition" role="alert">
            <strong class="font-bold">${color[1]}</strong>
            <span class="block sm:inline">${message ?? ''}</span>
            ${details}
        </div>
    `;
    setTimeout(() => {
        const el = wrap.firstElementChild;
        if (!el) return;
        el.style.opacity = '0';
        el.style.transition = 'opacity .5s ease';
        setTimeout(() => { wrap.innerHTML = '' }, 600);
    }, 4000);
}

/* ======================================================
 * === INIT TOMSELECT UNTUK SISWA SPESIFIK & PENGECUALIAN ===
 * ====================================================== */
/* ======================================================
 * === INIT TOMSELECT UNTUK SISWA SPESIFIK & PENGECUALIAN ===
 * ====================================================== */
window.initializeFeeFormScripts = function(yearId, alpineData, initialExcluded = [], initialSpecific = []) {
  // --- PENGECUALIAN SISWA ---
  if (document.getElementById('excluded_students')) {
    new TomSelect('#excluded_students', {
      plugins: ['remove_button'],
      valueField: 'id',
      labelField: 'name',              // ⬅️ konsisten pakai 'name'
      searchField: ['name', 'nisn'],
      preload: false,
      options: (initialExcluded || []).map(i => ({
        id: i.id,
        name: i.name ?? '',
        nisn: i.nisn ?? ''
      })),
      items: (initialExcluded || []).map(i => i.id),
      load: function(query, callback) {
        const selectedGrades = alpineData.selectedGrades || [];
        if (!yearId || selectedGrades.length === 0) return callback([]);
        const gradesQuery = selectedGrades.filter(g => g !== 'semua')
                          .map(g => `grade_levels[]=${g}`).join('&');
        if (!gradesQuery) return callback([]);
        const url = `{{ route('bendahara.historical-payments.get-students-by-grades', ['yearId' => ':yearId']) }}`
                      .replace(':yearId', yearId) + `?${gradesQuery}`;
        fetch(url)
          .then(r => r.json())
          .then(json => callback(Array.isArray(json) ? json : []))
          .catch(() => callback());
      },
      render: {
        option: (item, escape) => `
          <div>
            <div class="font-medium">${escape(item.name || '')}</div>
            <div class="text-xs text-gray-500">${escape(item.nisn || '')}</div>
          </div>
        `,
        item: (item, escape) => `<div>${escape(item.name || '')}</div>`
      },
      placeholder: 'Ketik nama siswa...'
    });
  }

  // --- SISWA SPESIFIK ---
  if (document.getElementById('specific_students')) {
    new TomSelect('#specific_students', {
      plugins: ['remove_button'],
      valueField: 'id',
      labelField: 'name',             // ⬅️ konsisten pakai 'name'
      searchField: ['name', 'nisn'],
      preload: false,
      options: (initialSpecific || []).map(i => ({
        id: i.id,
        name: i.name ?? '',
        nisn: i.nisn ?? ''
      })),
      items: (initialSpecific || []).map(i => i.id),
      load: function(query, callback) {
        if (!yearId || query.length < 2) return callback();
        const url = `{{ route('bendahara.historical-payments.search-students', ['yearId' => ':yearId']) }}`
                      .replace(':yearId', yearId) + `?q=${encodeURIComponent(query)}`;
        fetch(url)
          .then(r => r.json())
          .then(json => callback(Array.isArray(json) ? json : []))
          .catch(() => callback());
      },
      render: {
        option: (item, escape) => `
          <div>
            <div class="font-medium">${escape(item.name || '')}</div>
            <div class="text-xs text-gray-500">${escape(item.nisn || '')}</div>
          </div>
        `,
        item: (item, escape) => `<div>${escape(item.name || '')}</div>`
      },
      placeholder: 'Ketik nama siswa...'
    });
  }
};


/* ======================================================
 * === ALPINE COMPONENT UNTUK FORM JENIS BIAYA (MODAL) ===
 * ====================================================== */
window.feeFormManager = function(
  initialFeeType,
  initialMode,
  initialGrades,
  yearId,
  allGradesList,
  initialExcludedArr = [],
  initialSpecificArr = [],
  initialHasPayments = false
) {
  return {
    // properti yang bisa di-bind dari template
    yearId: yearId,                   // <<< expose agar :value="yearId" bekerja
    hasPayments: !!initialHasPayments, // <<< bisa dipakai :disabled="hasPayments"

    feeType: initialFeeType,
    targetMode: initialMode,
    selectedGrades: (initialGrades || []).includes('semua')
      ? ['semua', ...(allGradesList || [])]
      : (initialGrades || []).filter(g => g),
    allGrades: allGradesList || [],
    showExclude: false,
    isUpdating: false,

    init() {
      initializeFeeFormScripts(this.yearId, this, initialExcludedArr, initialSpecificArr);
      this.updateGradeCheck();
      this.$watch('selectedGrades', () => {
        if (!this.isUpdating) this.updateGradeCheck();
      });
    },

    toggleAllGrades(checked) {
      this.isUpdating = true;
      this.selectedGrades = checked ? ['semua', ...this.allGrades] : [];
      this.isUpdating = false;
    },

    updateGradeCheck() {
      this.isUpdating = true;
      const checkAll = document.getElementById('checkAllGrades');
      if (!checkAll) { this.isUpdating = false; return; }

      const gradesOnly = this.selectedGrades.filter(g => g && g !== 'semua');
      const totalGrades = this.allGrades.length;
      const allSelected = gradesOnly.length === totalGrades;

      checkAll.checked = allSelected;

      if (allSelected && !this.selectedGrades.includes('semua')) {
        this.selectedGrades.unshift('semua');
      } else if (!allSelected && this.selectedGrades.includes('semua')) {
        this.selectedGrades = gradesOnly;
      }
      this.isUpdating = false;
    }
  };
};


/* ======================================================
 * === ALPINE UTAMA: HALAMAN HISTORICAL PAYMENTS ===
 * ====================================================== */
document.addEventListener('alpine:init', () => {
    window.historicalPaymentsManager = function() {
        return {
            yearId: '',
            classId: '',
            importType: '',
            classes: [],
            showFeeTable: true,
            years: @json($yearsForImport->pluck('name', 'id')),
            fetchData() {
                this.fetchClasses();
                this.fetchFeeTypes();
            },
            fetchClasses() {
                if (!this.yearId) { this.classes = []; this.classId = ''; return; }
                fetch(`/bendahara/historical-payments/get-classes/${this.yearId}`)
                    .then(res => res.json())
                    .then(data => { this.classes = data; this.classId = ''; });
            },
            fetchFeeTypes() {
                const container = document.getElementById('fee-type-table-container');
                if (!this.yearId) {
                    container.innerHTML = '<div class="p-4 text-center text-gray-500">Pilih tahun ajaran untuk menampilkan data.</div>';
                    return;
                }
                container.innerHTML = '<div class="p-4 text-center text-gray-500">Memuat...</div>';
                fetch(`/bendahara/historical-payments/get-fee-types/${this.yearId}`)
                    .then(res => res.json())
                    .then(data => { container.innerHTML = data.html; });
            },
            getYearName() {
                return this.yearId ? this.years[this.yearId] : '-- Pilih Tahun Ajaran --';
            },
            isDownloadReady() {
                return this.yearId && this.classId && this.importType;
            },
            downloadUrl() {
                return this.isDownloadReady()
                    ? `{{ url('bendahara/historical-payments/download-template') }}?year_id=${this.yearId}&class_id=${this.classId}&type=${this.importType}`
                    : '#';
            },
            addFeeType() {
                openModal(
                    'Tambah Jenis Biaya Historis',
                    `/bendahara/historical-payments/fee-types/create?academic_year_id=${this.yearId}`,
                    '{{ route("bendahara.historical-payments.fee-types.store") }}',
                    'POST'
                );
            }
        };
    };
});

/* ======================================================
 * === FORM IMPOR FILE PEMBAYARAN ===
 * ====================================================== */
document.addEventListener('DOMContentLoaded', function(){
    const form = document.getElementById('importForm');
    const btn = document.getElementById('btnImport');
    const fileI = document.getElementById('payment_file');
    if (!form) return;

    form.addEventListener('submit', function(e){
        e.preventDefault();
        if (!fileI.files.length) {
            renderNotice('error','Silakan pilih file Excel terlebih dahulu.');
            return;
        }

        const fd = new FormData(form);
        btn.disabled = true;
        const original = btn.textContent;
        btn.textContent = 'Mengimpor...';

        fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: fd
        })
        .then(async res => {
            const body = await res.json();
            if (!res.ok || body.ok === false) throw new Error(body.message || 'Impor gagal.');
            renderNotice('success', body.message || 'Impor berhasil.');
            fileI.value = '';
        })
        .catch(err => renderNotice('error','Terjadi kesalahan: ' + err.message))
        .finally(() => { btn.disabled = false; btn.textContent = original; });
    });
});
window.deleteFeeType = async function(id, name) {
    if (!confirm(`Hapus jenis biaya "${name}"?`)) return;

    const btns = document.querySelectorAll('button[onclick^="deleteFeeType"]');
    btns.forEach(b => b.disabled = true);

    try {
        const res = await fetch(
            "{{ route('bendahara.historical-payments.fee-types.destroy', ['feeType' => '__ID__']) }}".replace('__ID__', id),
            {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }
        );
        const data = await res.json();

        if (!res.ok || !data.success) {
            throw new Error(data.message || 'Gagal menghapus.');
        }

        // update tabel
        const c = document.getElementById('fee-type-table-container');
        if (c) c.innerHTML = data.html;

        renderNotice('success', `Jenis biaya "${name}" berhasil dihapus.`);
    } catch (e) {
        renderNotice('error', e.message);
    } finally {
        btns.forEach(b => b.disabled = false);
    }
}
async function deleteFeeType(id, name) {
    if (!confirm(`Yakin ingin menghapus jenis biaya "${name}"? Semua tagihan terkait akan dihapus.`)) return;

    const url = `/bendahara/historical-payments/fee-types/${id}`;
    try {
        const res = await fetch(url, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Gagal menghapus.');

        document.getElementById('fee-type-table-container').innerHTML = data.html;
        renderNotice('success', `Jenis biaya "${name}" berhasil dihapus.`);
    } catch (err) {
        renderNotice('error', err.message);
    }
}

</script>
@endpush

</x-app-layout>
