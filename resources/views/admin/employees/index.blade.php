<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight">Data Pegawai</h2>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg pt-0 px-6 pb-6">

            {{-- NOTIFIKASI --}}
            @if (session('import_result'))
                @php $r = session('import_result'); @endphp
                <div class="my-4 rounded-md border border-green-300 bg-green-50 p-4 text-green-800">
                    <div class="font-semibold mb-2">Import selesai</div>
                    <ul class="grid sm:grid-cols-3 gap-2 text-sm">
                        <li class="bg-white/60 rounded px-3 py-1.5">Dibuat: <b>{{ $r['created'] ?? 0 }}</b></li>
                        <li class="bg-white/60 rounded px-3 py-1.5">Diperbarui: <b>{{ $r['updated'] ?? 0 }}</b></li>
                        <li class="bg-white/60 rounded px-3 py-1.5">Dilewati: <b>{{ isset($r['skipped']) ? count($r['skipped']) : 0 }}</b></li>
                    </ul>
                    @if (!empty($r['skipped']))
                    <details class="mt-3 text-sm">
                        <summary class="cursor-pointer text-amber-700">Lihat daftar yang dilewati</summary>
                        <ul class="list-disc pl-5 mt-2">
                        @foreach ($r['skipped'] as $s)
                            <li>{{ $s['name'] ?? '-' }} <span class="text-gray-600">(NIK: {{ $s['nik'] ?? '-' }})</span> — {{ $s['reason'] ?? 'Dilewati' }}</li>
                        @endforeach
                        </ul>
                    </details>
                    @endif
                </div>
            @endif
            @if (session('success'))
                <div class="my-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="my-4 p-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">{{ session('error') }}</div>
            @endif
            @if(!$is_active_year)
                <div class="my-4 p-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                    <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi dinonaktifkan.
                </div>
            @endif

            {{-- HEADER STICKY BARU --}}
            <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form id="searchForm" method="GET" class="flex-grow md:flex-grow-0">
                        <input id="searchInput" type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama/NUPTK/No HP..." class="rounded-md border-gray-300 shadow-sm w-full md:w-auto">
                        <button type="submit" class="hidden">Cari</button>
                    </form>
                    <div class="flex flex-wrap items-center justify-start md:justify-end gap-2">
                        @if($is_active_year)
                            <div class="inline-flex rounded-md shadow-sm" role="group">
                                <a href="{{ route('admin.employees.create') }}" class="px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-l-lg hover:bg-blue-700">Tambah GTK</a>
                                <a href="{{ route('admin.employees.import') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border-t border-b border-gray-200 hover:bg-gray-100">Import</a>
                                <a href="{{ route('admin.employees.attachsearch') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-r-lg hover:bg-gray-100">Cari GTK</a>
                            </div>
                            <div id="action-bar" class="inline-flex rounded-md shadow-sm" role="group">
                                <a id="btnEdit" href="#" class="px-3 py-2 text-sm font-medium text-white bg-amber-500 rounded-l-lg hover:bg-amber-600 aria-disabled:opacity-50 aria-disabled:pointer-events-none" aria-disabled="true">Edit</a>
                                <button id="btnHistory" type="button" class="px-3 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 disabled:opacity-50">Riwayat</button>
                                <button id="btnExit" type="button" class="px-3 py-2 text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 disabled:opacity-50">Keluarkan</button>
                                <button id="btnDelete" type="button" class="px-3 py-2 text-sm font-medium text-white bg-red-600 rounded-r-lg hover:bg-red-700 disabled:opacity-50" disabled>Hapus</button>
                            </div>
                        @endif
                         <a href="{{ route('admin.employees.exited') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg hover:bg-gray-100">Lihat GTK Keluar</a>
                    </div>
                </div>
            </div>

            <form id="formExit" method="POST" class="hidden"> @csrf <input type="hidden" name="page" value=""><input type="hidden" name="q" value=""></form>
            <form id="formDelete" method="POST" class="hidden"> @csrf @method('DELETE') <input type="hidden" name="page" value=""><input type="hidden" name="q" value=""></form>
            
            {{-- Tampilan Tabel untuk Desktop --}}
            <div class="hidden sm:block mt-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="py-2 px-4 text-left">Nama</th>
                            <th class="py-2 px-4 text-left">Tempat, Tanggal Lahir</th>
                            <th class="py-2 px-4 text-left">NUPTK</th>
                            <th class="py-2 px-4 text-left">Jabatan</th>
                            <th class="py-2 px-4 text-left">Induk</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($employees as $employee)
                        @php
                            $displayName = trim(($employee->title_prefix ? $employee->title_prefix . ' ' : '') . $employee->full_name . ($employee->title_suffix ? ', ' . $employee->title_suffix : ''));
                            $gender = $employee->gender === 'L' ? 'Laki-laki' : ($employee->gender === 'P' ? 'Perempuan' : '-');
                            $birthInfo = ($employee->birth_place ?? '') . ($employee->birth_date ? ', ' . \Carbon\Carbon::parse($employee->birth_date)->format('d/m/Y') : '');
                            $queryParams = ['page' => $employees->currentPage(), 'q' => request('q')];
                        @endphp
                        <tr class="employee-row border-b hover:bg-blue-50 cursor-pointer"
                            data-id="{{ $employee->id }}"
                            data-edit-url="{{ route('admin.employees.edit', $employee) . '?' . http_build_query($queryParams) }}"
                            data-exit-url="{{ route('admin.employees.exit', $employee) }}"
                            data-delete-url="{{ route('admin.employees.destroy', $employee) }}"
                            data-can-delete="{{ $employee->can_be_deleted ? 'true' : 'false' }}">
                            
                            <td class="py-2 px-4">
                                <div class="flex items-center">
                                    @if ($employee->photo_path)
                                        <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto" class="w-10 h-10 rounded-full mr-3 object-cover flex-shrink-0">
                                    @else
                                        <span class="flex-shrink-0 inline-flex items-center justify-center h-10 w-10 rounded-full bg-gray-400 mr-3">
                                            <span class="text-sm font-medium leading-none text-white">{{ strtoupper(substr($employee->full_name, 0, 2)) }}</span>
                                        </span>
                                    @endif
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $displayName }}</div>
                                        <div class="text-xs text-gray-500">{{ $gender }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-2 px-4 text-sm text-gray-600 align-top">{{ $birthInfo ?: '-' }}</td>
                            <td class="py-2 px-4 align-top">{{ $employee->nuptk ?? '-' }}</td>
                            <td class="py-2 px-4 align-top">{{ $employee->position ?? '-' }}</td>
                            <td class="py-2 px-4 align-top">
                                @if($employee->primaryEmployment)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Induk</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Non-Induk</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Kartu untuk Mobile --}}
            <div class="sm:hidden grid grid-cols-1 gap-4 mt-4">
                @foreach ($employees as $employee)
                    @php
                        $displayName = trim(($employee->title_prefix ? $employee->title_prefix . ' ' : '') . $employee->full_name . ($employee->title_suffix ? ', ' . $employee->title_suffix : ''));
                        $queryParams = ['page' => $employees->currentPage(), 'q' => request('q')];
                    @endphp
                    <div class="employee-row bg-white rounded-lg border p-4 cursor-pointer"
                        data-id="{{ $employee->id }}"
                        data-edit-url="{{ route('admin.employees.edit', $employee) . '?' . http_build_query($queryParams) }}"
                        data-exit-url="{{ route('admin.employees.exit', $employee) }}"
                        data-delete-url="{{ route('admin.employees.destroy', $employee) }}"
                        data-can-delete="{{ $employee->can_be_deleted ? 'true' : 'false' }}">
                        <div class="flex items-center">
                            @if ($employee->photo_path)
                                <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto" class="w-10 h-10 rounded-full mr-3 object-cover flex-shrink-0">
                            @else
                                <span class="flex-shrink-0 inline-flex items-center justify-center h-10 w-10 rounded-full bg-gray-400 mr-3">
                                    <span class="text-sm font-medium leading-none text-white">{{ strtoupper(substr($employee->full_name, 0, 2)) }}</span>
                                </span>
                            @endif
                            <div>
                                <div class="font-bold">{{ $displayName }}</div>
                                <div class="text-sm text-gray-600">{{ $employee->position ?? 'Jabatan tidak diisi' }}</div>
                            </div>
                        </div>
                        <div class="mt-2 text-sm space-y-1 border-t pt-2">
                            <div><strong>NUPTK:</strong> {{ $employee->nuptk ?? '-' }}</div>
                            <div>
                                <strong>Status:</strong>
                                @if($employee->primaryEmployment)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Induk</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Non-Induk</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">{{ $employees->links() }}</div>
        </div>
    </div>
    
    {{-- Modal Riwayat Kerja (AJAX) --}}
    <div id="historyModal" class="fixed inset-0 bg-black/40 hidden z-50" onclick="if(event.target===this) closeModal()">
        <div class="bg-white max-w-2xl mx-auto mt-24 rounded shadow-lg">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="font-semibold text-lg">Riwayat Penempatan Kerja</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeModal()">✕</button>
            </div>
            <div id="historyModalContent" class="p-6">
                <p class="text-center text-gray-500">Memuat data...</p>
            </div>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnEdit = document.getElementById('btnEdit');
    const btnHistory = document.getElementById('btnHistory');
    const btnExit = document.getElementById('btnExit');
    const btnDelete = document.getElementById('btnDelete');
    const formExit = document.getElementById('formExit');
    const formDelete = document.getElementById('formDelete');
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const historyModal = document.getElementById('historyModal');
    const historyModalContent = document.getElementById('historyModalContent');

    let selectedRow = null;
    const IS_ACTIVE_YEAR = {{ $is_active_year ? 'true' : 'false' }};
    let debounceTimer;

    const resetButtons = () => {
        btnEdit.setAttribute('aria-disabled', 'true');
        btnEdit.classList.add('opacity-50', 'pointer-events-none');
        btnEdit.href = '#';
        [btnHistory, btnExit, btnDelete].forEach(btn => {
            btn.disabled = true;
        });
        formExit.action = '#';
        formDelete.action = '#';
    };

    const openHistoryModal = () => {
        if (!selectedRow) return;
        const employeeId = selectedRow.dataset.id;
        historyModal.classList.remove('hidden');
        historyModalContent.innerHTML = '<p class="text-center text-gray-500">Memuat data...</p>';
        
        fetch(`/admin/employments/${employeeId}`)
            .then(response => response.text())
            .then(html => { historyModalContent.innerHTML = html; })
            .catch(error => {
                historyModalContent.innerHTML = '<p class="text-red-500">Gagal memuat data.</p>';
                console.error('Error:', error);
            });
    };

    function updateSelection(rowElement) {
        const isSameRow = selectedRow === rowElement;
        
        document.querySelectorAll('.employee-row').forEach(r => r.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500'));
        
        if (isSameRow) {
            selectedRow = null;
            resetButtons();
            return;
        }

        selectedRow = rowElement;
        selectedRow.classList.add('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
        
        if (IS_ACTIVE_YEAR) {
            btnEdit.removeAttribute('aria-disabled');
            btnEdit.classList.remove('opacity-50', 'pointer-events-none');
            btnEdit.href = selectedRow.dataset.editUrl;

            [btnHistory, btnExit].forEach(btn => { btn.disabled = false; });
            formExit.action = selectedRow.dataset.exitUrl;

            if (selectedRow.dataset.canDelete === 'true') {
                btnDelete.disabled = false;
                formDelete.action = selectedRow.dataset.deleteUrl;
            } else {
                btnDelete.disabled = true;
            }

            const urlParams = new URLSearchParams(window.location.search);
            const currentPage = urlParams.get('page');
            const currentQuery = urlParams.get('q');
            
            formExit.querySelector('input[name="page"]').value = currentPage || '';
            formExit.querySelector('input[name="q"]').value = currentQuery || '';
            formDelete.querySelector('input[name="page"]').value = currentPage || '';
            formDelete.querySelector('input[name="q"]').value = currentQuery || '';
        } else {
            resetButtons();
        }
    }

    document.querySelectorAll('.employee-row').forEach(row => {
        row.addEventListener('click', () => updateSelection(row));
    });

    btnHistory.addEventListener('click', openHistoryModal);
    
    btnExit.addEventListener('click', () => {
        if (!IS_ACTIVE_YEAR || btnExit.disabled) return;
        if (confirm('Apakah Anda yakin ingin mengeluarkan pegawai ini?')) {
            formExit.submit();
        }
    });

    btnDelete.addEventListener('click', () => {
        if (!IS_ACTIVE_YEAR || btnDelete.disabled) return;
        if (confirm('Apakah Anda yakin ingin MENGHAPUS PERMANEN data pegawai ini?')) {
            formDelete.submit();
        }
    });
    
    searchInput.addEventListener('keyup', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const url = new URL(window.location.href);
            url.searchParams.set('q', this.value);
            url.searchParams.set('page', 1);
            window.location.href = url.toString();
        }, 500);
    });
    searchForm.addEventListener('submit', (e) => e.preventDefault());
    
    resetButtons();
});

function closeModal() {
    const modal = document.getElementById('historyModal');
    if (modal) {
        modal.classList.add('hidden');
        document.getElementById('historyModalContent').innerHTML = '<p class="text-center text-gray-500">Memuat data...</p>';
    }
}

function deleteEmployment(employmentId) {
    if (!confirm('Apakah Anda yakin ingin menghapus riwayat kerja ini? Aksi ini tidak bisa dibatalkan.')) return;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/admin/employments/${employmentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json().then(data => ({ ok: response.ok, data })))
    .then(({ ok, data }) => {
        if (!ok) throw new Error(data.message || 'Terjadi kesalahan.');
        if (data.success) {
            document.getElementById('historyModalContent').innerHTML = data.html;
            alert('Riwayat kerja berhasil dihapus.');
            if (data.refresh_main_list) {
                closeModal();
                window.location.reload();
            }
        }
    })
    .catch(error => {
        alert('Gagal menghapus: ' + error.message);
        console.error('Error:', error);
    });
}
</script>
@endpush
</x-app-layout>