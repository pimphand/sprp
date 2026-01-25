<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Kelola Tahun Ajaran</h2>
    </x-slot>

    @php $active = $activeYear ?? null; @endphp

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <div id="notification" class="mb-4 hidden"></div>

            {{-- BAR AKSI + FILTER --}}
            <div class="sticky top-0 z-10 bg-white border-b py-4 pb-1">
                <div class="flex items-center gap-4">
                    <div class="inline-flex rounded-md shadow-sm" role="group">
                        <button id="btnCreate"
                                type="button"
                                class="px-4 py-2 text-sm font-medium text-white rounded-l-lg bg-blue-600 hover:bg-blue-700">
                            Tambah Tahun Ajaran
                        </button>
                        <button id="btnEdit"
                                type="button"
                                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed"
                                disabled>
                            Edit
                        </button>
                        <button id="btnDelete"
                                type="button"
                                class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-r-lg -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed"
                                disabled>
                            Hapus
                        </button>
                    </div>

                    {{-- Filter rentang 5 tahunan --}}
                    <form id="filterForm" method="GET" class="ml-auto flex items-center gap-2">
                        <label for="range" class="text-sm font-medium text-gray-700">Rentang Tahun:</label>
                        <select name="range" id="range" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Semua</option>
                            @foreach($rangeBuckets as $bucket)
                                <option value="{{ $bucket['value'] }}" @selected($selectedRange === $bucket['value'])>
                                    {{ $bucket['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            {{-- TABEL --}}
            <div class="mt-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="w-4/12 py-2 px-4 text-left">Nama Tahun Ajaran</th>
                            <th class="w-3/12 py-2 px-4 text-left">Tanggal Mulai</th>
                            <th class="w-3/12 py-2 px-4 text-left">Tanggal Selesai</th>
                            <th class="w-2/12 py-2 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="years-table-body" class="divide-y">
                        @include('yayasan.academic-years.partials.table-rows', [
                            'academicYears' => $academicYears,
                            'activeYear'    => $active,
                        ])
                    </tbody>
                </table>
            </div>
            <div id="years-pagination-links" class="mt-4">
                {{ $academicYears->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div id="formModal" class="fixed inset-0 bg-black/40 hidden z-50">
        <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
            {{-- Diisi via AJAX --}}
        </div>
    </div>

@push('scripts')
<script>
(function () {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const BASE        = '/yayasan/academic-years';
    const tableBody   = document.getElementById('years-table-body');
    const pagination  = document.getElementById('years-pagination-links');
    const notificationDiv = document.getElementById('notification');
    const formModal   = document.getElementById('formModal');
    const rangeSelect = document.getElementById('range');
    const filterForm  = document.getElementById('filterForm');

    const btnCreate   = document.getElementById('btnCreate');
    const btnEdit     = document.getElementById('btnEdit');
    const btnDelete   = document.getElementById('btnDelete');

    let selectedRow = null;

    function notify(type, message) {
        const cls = type === 'success'
            ? 'bg-green-100 border-green-300 text-green-800'
            : 'bg-red-100 border-red-300 text-red-700';
        notificationDiv.className = `p-3 rounded border ${cls}`;
        notificationDiv.textContent = message;
        notificationDiv.classList.remove('hidden');
        clearTimeout(notify._t);
        notify._t = setTimeout(() => notificationDiv.classList.add('hidden'), 4000);
    }

    function currentQuery() {
        const params = new URLSearchParams(window.location.search);
        const o = {};
        params.forEach((v, k) => o[k] = v);
        return o;
    }

    function buildUrl(path, paramsObj) {
        const u = new URL(path, window.location.origin);
        if (paramsObj) {
            Object.entries(paramsObj).forEach(([k, v]) => {
                if (v !== undefined && v !== null && v !== '') {
                    u.searchParams.set(k, v);
                }
            });
        }
        return u.pathname + (u.search || '');
    }

    function syncFilterFromUrl() {
        if (!rangeSelect) return;
        const q = new URLSearchParams(window.location.search);
        const val = q.get('range') || '';
        if (rangeSelect.value !== val) {
            rangeSelect.value = val;
        }
    }

    function resetSelection() {
        if (selectedRow) {
            selectedRow.classList.remove('bg-blue-100', 'font-semibold');
            selectedRow = null;
        }
        btnEdit.disabled   = true;
        btnDelete.disabled = true;
    }

    function setBusy(btn, text) {
        if (!btn) return () => {};
        const old = btn.textContent;
        btn.disabled = true;
        btn.textContent = text;
        return () => {
            btn.disabled = false;
            btn.textContent = old;
        };
    }

    async function fetchAndHydrate(url) {
        try {
            const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
            const data = await res.json();
            tableBody.innerHTML   = data.table_html;
            pagination.innerHTML  = data.pagination_html;
            if (data.push_state_url) {
                window.history.replaceState({}, '', data.push_state_url);
            }
            attachRowHandler();
            attachPaginationHandler();
            resetSelection();
            syncFilterFromUrl();
        } catch (e) {
            notify('error', e.message || 'Gagal memuat data.');
        }
    }

    // ====== MODAL ======
    function openModalSkeleton() {
        formModal.innerHTML = `
            <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
                <div class="p-6 text-center text-gray-500">Memuat form...</div>
            </div>`;
        formModal.classList.remove('hidden');
    }

    function closeModal() {
        formModal.classList.add('hidden');
    }

    async function openModalWith(url, title) {
        try {
            openModalSkeleton();
            const res = await fetch(url, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('Gagal memuat form.');
            const html = await res.text();
            formModal.innerHTML = `
                <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
                    <div class="flex justify-between items-center p-4 border-b">
                        <h3 class="font-semibold text-lg">${title}</h3>
                        <button type="button" class="text-gray-500 hover:text-gray-700" data-action="close">✕</button>
                    </div>
                    <div class="p-6">${html}</div>
                    <div class="flex justify-end p-4 bg-gray-50 border-t">
                        <button type="button" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2" data-action="close">Batal</button>
                        <button type="button" class="bg-blue-600 text-white px-4 py-2 rounded-md" data-action="save">Simpan</button>
                    </div>
                </div>`;
        } catch (e) {
            formModal.innerHTML = `
                <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
                    <div class="p-6 text-center text-red-600">${e.message}</div>
                    <div class="flex justify-end p-4 bg-gray-50 border-t">
                        <button type="button" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md" data-action="close">Tutup</button>
                    </div>
                </div>`;
        }
    }

    async function submitModalForm() {
        const form = document.getElementById('academicYearForm');
        if (!form) return;

        const free = setBusy(formModal.querySelector('[data-action="save"]'), 'Menyimpan...');
        const fd   = new FormData(form);

        const q = currentQuery();
        Object.entries(q).forEach(([k, v]) => {
            if (!fd.has(k)) fd.append(k, v);
        });

        try {
            const res  = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: fd
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal menyimpan.');

            tableBody.innerHTML  = data.table_html;
            pagination.innerHTML = data.pagination_html;
            if (data.push_state_url) {
                window.history.replaceState({}, '', data.push_state_url);
            }

            attachRowHandler();
            attachPaginationHandler();
            resetSelection();
            syncFilterFromUrl();
            closeModal();
            notify('success', data.message || 'Berhasil menyimpan.');
        } catch (e) {
            const err = document.getElementById('form-error');
            if (err) {
                err.textContent = e.message;
                err.classList.remove('hidden');
            } else {
                notify('error', e.message);
            }
        } finally {
            free();
        }
    }

    // ====== CRUD ======
    async function doDeleteSelected() {
        if (!selectedRow) return;
        if (!confirm('Hapus tahun ajaran ini?')) return;

        const free = setBusy(btnDelete, 'Menghapus...');
        const q    = currentQuery();
        const url  = buildUrl(`${BASE}/${selectedRow.dataset.id}`, q);

        try {
            const res  = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                }
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal menghapus.');

            tableBody.innerHTML  = data.table_html;
            pagination.innerHTML = data.pagination_html;
            if (data.push_state_url) {
                window.history.replaceState({}, '', data.push_state_url);
            }

            attachRowHandler();
            attachPaginationHandler();
            resetSelection();
            syncFilterFromUrl();
            notify('success', data.message || 'Berhasil menghapus.');
        } catch (e) {
            notify('error', e.message);
        } finally {
            free();
        }
    }

    // ====== ROW & PAGINATION ======
    function onRowSelected(row) {
        if (selectedRow) {
            selectedRow.classList.remove('bg-blue-100', 'font-semibold');
        }
        selectedRow = row;
        selectedRow.classList.add('bg-blue-100', 'font-semibold');

        btnEdit.disabled   = false;
        btnDelete.disabled = false;
    }

    function attachRowHandler() {
        tableBody.querySelectorAll('.year-row').forEach(row => {
            row.addEventListener('click', (e) => {
                e.preventDefault();
                if (selectedRow === row) {
                    resetSelection();
                } else {
                    onRowSelected(row);
                }
            });
        });
    }

    function attachPaginationHandler() {
        pagination.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('href');
                if (url) fetchAndHydrate(url);
            });
        });
    }

    // ====== FILTER ======
    function attachFilterHandler() {
        if (!filterForm || !rangeSelect) return;
        rangeSelect.addEventListener('change', function () {
            const q = currentQuery();
            if (this.value) q.range = this.value; else delete q.range;
            q.page = 1;
            const url = buildUrl(window.location.pathname, q);
            fetchAndHydrate(url);
        });
        filterForm.addEventListener('submit', e => e.preventDefault());
    }

    // ====== GLOBAL CLICKS ======
    function attachGlobalClicks() {
        document.body.addEventListener('click', function (e) {
            const id   = e.target.id;
            const act  = e.target.dataset.action;

            if (id === 'btnCreate') {
                const url = `${BASE}/create${window.location.search || ''}`;
                openModalWith(url, 'Tambah Tahun Ajaran');
            } else if (id === 'btnEdit') {
                if (!selectedRow) return;
                const url = `${BASE}/${selectedRow.dataset.id}/edit${window.location.search || ''}`;
                openModalWith(url, 'Edit Tahun Ajaran');
            } else if (id === 'btnDelete') {
                doDeleteSelected();
            } else if (act === 'save') {
                submitModalForm();
            } else if (act === 'close') {
                closeModal();
            }
        });
    }

    function init() {
        attachRowHandler();
        attachPaginationHandler();
        attachFilterHandler();
        attachGlobalClicks();
        resetSelection();
        syncFilterFromUrl();
    }

    init();
})();
</script>
@endpush
</x-app-layout>
