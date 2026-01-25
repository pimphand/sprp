<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Kelola Jurusan</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <div id="notification" class="mb-4 hidden"></div>

            <div id="page-metadata" 
                 data-is-vocational="{{ $is_vocational ? 'true' : 'false' }}"
                 data-uses-majors="{{ $school_uses_majors ? 'true' : 'false' }}"
                 data-is-active-year="{{ $is_active_year ? 'true' : 'false' }}">
            </div>

            @if(!$is_active_year)
            <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi dinonaktifkan.
            </div>
            @endif

            <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3 mb-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    @php
                        $canAddOrEdit = $school_uses_majors && $is_active_year;
                    @endphp
                    <div class="inline-flex rounded-md shadow-sm" role="group">
                        <button id="btnCreate" type="button" class="px-4 py-2 text-sm font-medium text-white rounded-l-lg bg-blue-600 hover:bg-blue-700 disabled:opacity-50" 
                            @if(!$canAddOrEdit) 
                                disabled 
                                title="Tambah Jurusan hanya untuk SMA/MA/SMK/MAK di tahun ajaran aktif" 
                            @endif
                        >
                            Tambah
                        </button>
                        <button id="btnEdit" type="button" class="px-4 py-2 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 disabled:opacity-50" disabled>Edit</button>
                        <button id="btnDelete" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-r-lg hover:bg-red-700 disabled:opacity-50" disabled>Hapus</button>
                    </div>
                    <a href="{{ route('admin.classes.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                        Kembali ke Kelas
                    </a>
                </div>
            </div>

            {{-- Tampilan Tabel untuk Desktop --}}
            <div class="hidden sm:block overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="w-1/12 py-2 px-4 text-left">No</th>
                            <th class="w-6/12 py-2 px-4 text-left">Nama Jurusan</th>
                            <th class="w-5/12 py-2 px-4 text-left">Singkatan</th>
                        </tr>
                    </thead>
                    <tbody id="majors-table-body" class="divide-y">
                        @include('admin.majors.partials.table-rows', ['majors' => $majors])
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Kartu untuk Mobile --}}
            <div class="sm:hidden grid grid-cols-1 gap-4">
                @php $no = 1; @endphp
                @forelse ($majors as $major)
                    <div class="major-row bg-white rounded-lg border p-4 cursor-pointer" data-id="{{ $major->id }}">
                        <div class="font-bold">{{ $major->name }}</div>
                        <div class="text-sm text-gray-600">Singkatan: {{ $major->short_name }}</div>
                    </div>
                @empty
                    <div class="text-center py-6 col-span-1 bg-white rounded-lg border text-gray-500">
                        Tidak ada data jurusan.
                    </div>
                @endforelse
            </div>
            
        </div>
    </div>
    
    {{-- Modal --}}
    <div id="formModal" class="fixed inset-0 bg-black/40 hidden z-50">
        <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
            {{-- Konten Modal akan diisi via AJAX --}}
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

@push('scripts')
<script>
    const formModal = document.getElementById('formModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');
    const tableBody = document.getElementById('majors-table-body');
    const notificationDiv = document.getElementById('notification');
    let selectedRow = null;

    function showNotification(type, message) {
        const colors = type === 'success' ? 'bg-green-100 border-green-300 text-green-700' : 'bg-red-100 border-red-300 text-red-700';
        notificationDiv.className = `p-3 rounded border ${colors} mb-4`;
        notificationDiv.textContent = message;
        notificationDiv.classList.remove('hidden');
        setTimeout(() => notificationDiv.classList.add('hidden'), 5000);
    }

    function initializeTomSelect() {
        const selectEl = document.getElementById('major-select');
        if (!selectEl || selectEl.tomselect) return;

        const isEdit = !!selectEl.dataset.editName;

        new TomSelect(selectEl, {
            valueField: 'text',
            labelField: 'text',
            searchField: 'text',
            create: true,
            options: isEdit ? [{ text: selectEl.dataset.editName }] : [],
            items: isEdit ? [selectEl.dataset.editName] : [],
            load: async (query, callback) => {
                if (!query || query.length < 2) return callback();
                try {
                    const res = await fetch(`{{ route('api.ref-majors.search') }}?q=${encodeURIComponent(query)}`);
                    callback(await res.json());
                } catch (e) {
                    callback();
                }
            },
        });
    }

    async function openModal(title, url) {
        formModal.innerHTML = '<div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg"><div class="p-6 text-center text-gray-500">Memuat form...</div></div>';
        formModal.classList.remove('hidden');
        try {
            const response = await fetch(url, { headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Gagal memuat form.');
            const html = await response.text();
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
            initializeTomSelect();
        } catch (error) {
            formModal.querySelector('div div').innerHTML = `<p class="text-red-500 text-center py-8">${error.message}</p>`;
        }
    }

    function closeModal() {
        formModal.classList.add('hidden');
    }

    async function handleFormSubmit() {
        const form = document.getElementById('majorForm');
        if (!form) return;
        const btnSave = formModal.querySelector('[data-action="save"]');
        btnSave.disabled = true;
        btnSave.textContent = 'Menyimpan...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                body: new FormData(form)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Terjadi kesalahan.');
            
            // Perlu merefresh halaman penuh untuk melihat kartu baru di mobile
            window.location.reload(); 

        } catch (error) {
            const errorDiv = document.getElementById('form-error');
            if(errorDiv) {
                errorDiv.textContent = error.message;
                errorDiv.classList.remove('hidden');
            } else { showNotification('error', error.message); }
        } finally {
            btnSave.disabled = false;
            btnSave.textContent = 'Simpan';
        }
    }

async function handleDelete() {
        if (!selectedRow || !confirm('Apakah Anda yakin ingin menghapus jurusan ini?')) return;
        try {
            const response = await fetch(`/admin/majors/${selectedRow.dataset.id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Gagal menghapus.');

            window.location.reload();

        } catch (error) {
            showNotification('error', error.message);
        }
    }

    function resetSelection() {
        if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
        selectedRow = null;
        document.getElementById('btnEdit').disabled = true;
        document.getElementById('btnDelete').disabled = true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        resetSelection();

        const metadata = document.getElementById('page-metadata').dataset;
        const isVocational = metadata.isVocational === 'true';
        const usesMajors = metadata.usesMajors === 'true'; // <-- Variabel baru
        const isActiveYear = metadata.isActiveYear === 'true';

        document.body.addEventListener('click', function(e) {
            const clickedRow = e.target.closest('.major-row');
            if (clickedRow) {
                if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
                
                if (selectedRow === clickedRow) {
                    resetSelection();
                } else {
                    selectedRow = clickedRow;
                    selectedRow.classList.add('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
                    
                    const canEditOrDelete = usesMajors && isActiveYear; // <-- Logika baru
                    
                    document.getElementById('btnEdit').disabled = !canEditOrDelete;
                    document.getElementById('btnDelete').disabled = !canEditOrDelete;
                    
                    const disabledTitle = "Aksi hanya bisa dilakukan untuk jenjang (SMA/MA/SMK/MAK) di tahun ajaran aktif.";
                    
                    document.getElementById('btnEdit').title = canEditOrDelete ? '' : disabledTitle;
                    document.getElementById('btnDelete').title = canEditOrDelete ? '' : disabledTitle;
                }
                return;
            }

            const action = e.target.id || e.target.dataset.action;
            switch (action) {
                case 'btnCreate': openModal('Tambah Jurusan Baru', '{{ route('admin.majors.create') }}'); break;
                case 'btnEdit': if(selectedRow) openModal('Edit Jurusan', `/admin/majors/${selectedRow.dataset.id}/edit`); break;
                case 'btnDelete': handleDelete(); break;
                case 'save': handleFormSubmit(); break;
                case 'close': closeModal(); break;
            }
        });
    });
</script>
@endpush
</x-app-layout>