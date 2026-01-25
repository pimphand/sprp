<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Data Siswa
        </h2>
    </x-slot>

    <div class="space-y-8">
        @if(!$is_active_year)
            <div class="p-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi perubahan data dinonaktifkan.
            </div>
        @endif
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="pt-0 px-6 pb-6 text-gray-900">

                @if ($message = Session::get('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! $message !!}</span>
                    </div>
                @endif
                @if ($message = Session::get('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! $message !!}</span>
                    </div>
                @endif
                
                {{-- ▼▼▼ HEADER STICKY DIPERBAIKI ▼▼▼ --}}
                <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3">
                    <div class="flex flex-col md:flex-row md:items-center md:gap-4">
                        {{-- Form Pencarian dan Filter (kiri) --}}
                        <form id="filterForm" method="GET" action="{{ route('admin.students.index') }}" class="flex flex-wrap items-center gap-2">
                            <input id="searchInput" type="text" name="search" value="{{ request('search') }}" placeholder="NIS atau Nama" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <select id="classFilter" name="class_filter" class="rounded-md border-gray-300 shadow-sm text-sm">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" @selected(request('class_filter') == $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="hidden">Terapkan</button>
                        </form>

                        {{-- WADAH UNTUK SEMUA TOMBOL AKSI (kanan) --}}
                        <div class="flex flex-wrap items-center gap-2 mt-2 md:mt-0 md:ml-auto">
                            @if($is_active_year)
                                <div class="inline-flex rounded-md shadow-sm" role="group">
                                    <a href="{{ route('admin.students.import.form') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-l-lg hover:bg-gray-100 focus:z-10 focus:ring-2 focus:ring-blue-700">Import Siswa Eksisting</a>
                                    <a href="{{ route('admin.students.create') }}" class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 hover:bg-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700">➕ Siswa Pindahan</a>
                                    <a href="{{ route('admin.students.out.index') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-r-md hover:bg-gray-100 focus:z-10 focus:ring-2 focus:ring-blue-700">Siswa Keluar</a>
                                </div>
                                <div class="inline-flex rounded-md shadow-sm" role="group">
                                    <a href="{{ route('admin.students.year-end.form') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-l-lg hover:bg-gray-100 focus:z-10 focus:ring-2 focus:ring-purple-700">Proses Awal Tahun</a>
                                    <a href="{{ route('admin.students.transfer.find') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border-t border-b border-gray-200 hover:bg-gray-100 focus:z-10 focus:ring-2 focus:ring-teal-700">Tarik Siswa</a>
                                    <a href="{{ route('admin.students.export.excel', request()->query()) }}" target="_blank" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-r-lg hover:bg-gray-100 focus:z-10 focus:ring-2 focus:ring-emerald-700">Download</a>
                                </div>
                                <div id="actionBar" class="inline-flex rounded-md shadow-sm" role="group">
                                    <button id="btnMoveClass" type="button" class="px-3 py-2 text-sm font-medium text-white bg-cyan-600 rounded-l-lg hover:bg-cyan-700 disabled:opacity-50" disabled>Pindah Kelas</button>
                                    <a id="btnEdit" href="#" class="px-3 py-2 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 aria-disabled:opacity-50 aria-disabled:pointer-events-none" aria-disabled="true">Edit</a>
                                    <button id="btnMarkAsLeft" type="button" class="px-3 py-2 text-sm font-medium text-white bg-gray-500 hover:bg-gray-600 disabled:opacity-50" disabled>Keluar</button>
                                    <button id="btnDelete" type="button" class="px-3 py-2 text-sm font-medium text-white bg-red-600 rounded-r-lg hover:bg-red-700 disabled:opacity-50" disabled>Hapus</button>
                                </div>
                            @else
                                <a href="{{ route('admin.students.out.index') }}" class="px-3 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 focus:z-10 focus:ring-2 focus:ring-blue-700">Lihat Siswa Keluar</a>
                            @endif
                        </div>
                    </div>
                </div>
                {{-- ▲▲▲ AKHIR DARI HEADER STICKY ▲▲▲ --}}

                <form id="formDelete" method="POST" class="hidden"> @csrf @method('DELETE') </form>
                
                {{-- Tampilan Tabel untuk Desktop (sm and up) --}}
                <div class="hidden sm:block mt-4 overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-4 w-12"><input type="checkbox" id="checkAllTable"></th>
                                <th class="py-2 px-4 text-left">NIS</th>
                                <th class="py-2 px-4 text-left">Nama Lengkap</th>
                                <th class="py-2 px-4 text-left">Tempat, Tgl Lahir</th>
                                <th class="py-2 px-4 text-left">Kelas</th>
                                <th class="py-2 px-4 text-left">Tingkat</th>
                                <th class="py-2 px-4 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($enrollments as $enrollment)
                                @if ($enrollment->student)
                                    @php
                                        $canBeDeleted = !$enrollment->student->payments()->exists() && !$enrollment->student->bills()->exists();
                                    @endphp
                                    <tr class="student-row border-b hover:bg-blue-50 cursor-pointer"
                                        data-id="{{ $enrollment->student->id }}"
                                        data-name="{{ $enrollment->student->full_name }}"
                                        data-edit-url="{{ route('admin.students.edit', ['student' => $enrollment->student->id, 'back' => request()->fullUrl()]) }}"
                                        data-delete-url="{{ route('admin.students.destroy', $enrollment->student->id) }}"
                                        data-exit-url="{{ route('admin.students.mark-as-left', $enrollment->student->id) }}"
                                        data-move-url="{{ route('admin.students.move-class', $enrollment->student) }}"
                                        data-can-delete="{{ $canBeDeleted ? 'true' : 'false' }}"
                                        data-grade-level="{{ $enrollment->grade_level ?? '' }}">
                                        
                                        <td class="py-2 px-4"><input type="checkbox" class="row-checkbox" value="{{ $enrollment->student->id }}" @click.stop></td>
                                        <td class="py-2 px-4">{{ $enrollment->student->nis }}</td>
                                        <td class="py-2 px-4">
                                            <div class="font-medium">{{ $enrollment->student->full_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $enrollment->student->gender == 'L' ? 'Laki-laki' : ($enrollment->student->gender == 'P' ? 'Perempuan' : '-') }}</div>
                                            @if($enrollment->notes)
                                                <div class="text-xs text-blue-600 mt-1 italic">{{ $enrollment->notes }}</div>
                                            @endif
                                        </td>
                                        <td class="py-2 px-4">
                                            @php
                                                $birthInfo = ($enrollment->student->birth_place ?? '') . ($enrollment->student->birth_date ? ', ' . \Carbon\Carbon::parse($enrollment->student->birth_date)->format('d/m/Y') : '');
                                            @endphp
                                            {{ $birthInfo ?: '-' }}
                                        </td>
                                        <td class="py-2 px-4">{{ $enrollment->studentClass->name ?? '-' }}</td>
                                        <td class="py-2 px-4">{{ $enrollment->grade_level ?? '-' }}</td>
                                        <td class="py-2 px-4">
                                            @php
                                                $statusConfig = [
                                                    'aktif'           => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => 'Aktif'],
                                                    'aktif_kembali'   => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'label' => 'Aktif Kembali'],
                                                    'aktif_pindahan' => ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-800', 'label' => 'Pindahan'],
                                                    'lulus'           => ['bg' => 'bg-indigo-200', 'text' => 'text-indigo-900', 'label' => 'Lulus'],
                                                    'keluar'          => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => 'Keluar'],
                                                ];
                                                $config = $statusConfig[$enrollment->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => ucfirst(str_replace('_', ' ', $enrollment->status))];
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                                {{ $config['label'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr><td colspan="7" class="text-center py-4">Data siswa tidak ditemukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tampilan Kartu untuk Mobile (sm and below) --}}
                <div class="sm:hidden grid grid-cols-1 gap-4 mt-4">
                    @forelse ($enrollments as $enrollment)
                        @if ($enrollment->student)
                            @php
                                $canBeDeleted = !$enrollment->student->payments()->exists() && !$enrollment->student->bills()->exists();
                            @endphp
                            <div class="student-row bg-white rounded-lg border p-4 cursor-pointer"
                                data-id="{{ $enrollment->student->id }}"
                                data-name="{{ $enrollment->student->full_name }}"
                                data-edit-url="{{ route('admin.students.edit', ['student' => $enrollment->student->id, 'back' => request()->fullUrl()]) }}"
                                data-delete-url="{{ route('admin.students.destroy', $enrollment->student->id) }}"
                                data-exit-url="{{ route('admin.students.mark-as-left', $enrollment->student->id) }}"
                                data-move-url="{{ route('admin.students.move-class', $enrollment->student) }}"
                                data-can-delete="{{ $canBeDeleted ? 'true' : 'false' }}"
                                data-grade-level="{{ $enrollment->grade_level ?? '' }}">
                                
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="font-bold">{{ $enrollment->student->full_name }}</div>
                                        <div class="text-sm text-gray-600">NIS: {{ $enrollment->student->nis }}</div>
                                    </div>
                                    {{-- Checkbox dihilangkan dari tampilan mobile --}}
                                </div>
                                <div class="mt-2 text-sm space-y-1">
                                    <div><strong>TTL:</strong> {{ ($enrollment->student->birth_place ?? '') . ($enrollment->student->birth_date ? ', ' . \Carbon\Carbon::parse($enrollment->student->birth_date)->format('d/m/Y') : '') ?: '-' }}</div>
                                    <div><strong>Kelas:</strong> {{ $enrollment->studentClass->name ?? '-' }} (Tingkat {{ $enrollment->grade_level ?? '-' }})</div>
                                    <div>
                                        @php
                                            $statusConfig = [
                                                'aktif'           => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => 'Aktif'],
                                                'aktif_kembali'   => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'label' => 'Aktif Kembali'],
                                                'aktif_pindahan' => ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-800', 'label' => 'Pindahan'],
                                                'lulus'           => ['bg' => 'bg-indigo-200', 'text' => 'text-indigo-900', 'label' => 'Lulus'],
                                                'keluar'          => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => 'Keluar'],
                                            ];
                                            $config = $statusConfig[$enrollment->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => ucfirst(str_replace('_', ' ', $enrollment->status))];
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                            {{ $config['label'] }}
                                        </span>
                                    </div>
                                    @if($enrollment->notes)
                                        <div class="text-xs text-blue-600 pt-1 italic">Catatan: {{ $enrollment->notes }}</div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-4 col-span-1 bg-white rounded-lg border">Data siswa tidak ditemukan.</div>
                    @endforelse
                </div>
                
                <div class="mt-4">{{ $enrollments->links() }}</div>
            </div>
        </div>
    </div>
    
    @if($is_active_year)
        @include('admin.students.partials.modal-mark-as-left')
    @endif
    @if(!$is_active_year)
        @include('admin.students.partials.modal-edit-historical')
    @endif

{{-- MODAL PINDAH KELAS --}}
    {{-- ▼▼▼ PERBAIKAN: Tambahkan class 'flex' di baris ini ▼▼▼ --}}
<div id="moveClassModal" class="fixed inset-0 bg-black/40 hidden z-50 flex items-center justify-center">
    <div class="bg-white max-w-lg w-full rounded shadow p-6">
        <h3 class="font-semibold text-lg mb-1">Pindahkan Siswa</h3>
        <p class="text-sm mb-4">Siswa: <b id="modalStudentName"></b></p>
        <form id="moveClassForm" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="new_class_id" class="block mb-1">Pindahkan ke Kelas:</label>
                    <select name="new_class_id" id="new_class_id" class="w-full border-gray-300 rounded-md" required>
                        <option value="">-- Pilih Kelas Tujuan --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" data-grade-level="{{ $class->grade_level }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="transfer_date" class="block mb-1">Tanggal Pindah:</label>
                    <input
                        type="date"
                        name="transfer_date"
                        id="transfer_date"
                        class="w-full border-gray-300 rounded-md"
                        value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">Tanggal efektif pindah — akan digunakan sebagai <code>end_date</code> enrollment lama dan <code>start_date</code> enrollment baru.</p>
                </div>

                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeMoveModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-4 py-2 rounded-md transition-colors">Batal</button>
                    <button id="moveClassSubmitBtn" type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md transition-colors">Pindahkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnMoveClass = document.getElementById('btnMoveClass');
    const btnEdit = document.getElementById('btnEdit');
    const btnMarkAsLeft = document.getElementById('btnMarkAsLeft');
    const btnDelete = document.getElementById('btnDelete');
    const formDelete = document.getElementById('formDelete');
    const rows = document.querySelectorAll('.student-row');
    
    let selectedRow = null;

    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const classFilter = document.getElementById('classFilter');
    let debounceTimer;

    const moveClassModal = document.getElementById('moveClassModal');
    const moveClassForm = document.getElementById('moveClassForm');
    const modalStudentName = document.getElementById('modalStudentName');

    const markAsLeftModal = document.getElementById('markAsLeftModal');
    const modalTitle = document.getElementById('modalTitle');
    const formExit = document.getElementById('markAsLeftForm');
    const alasanKeluarSelect   = document.getElementById('alasan_keluar');
    const pindahFieldsWrapper  = document.getElementById('pindahFields');
    const tanggalKeluarInput   = document.getElementById('tanggal_keluar');
    const extraReasonFields    = document.getElementById('extraReasonFields');
    const extraReasonInput     = document.getElementById('alasan_keterangan');

    function togglePindahFields() {
        if (!alasanKeluarSelect) return;

        const val = alasanKeluarSelect.value;
        const isPindah = val === 'pindah';
        const needsExtraReason = ['keluar', 'dikeluarkan', 'lainnya'].includes(val);

        // handle field Pindah
        if (pindahFieldsWrapper) {
            if (isPindah) {
                pindahFieldsWrapper.classList.remove('hidden');
            } else {
                pindahFieldsWrapper.classList.add('hidden');
                const nama = document.getElementById('tujuan_nama_sekolah');
                const alamat = document.getElementById('tujuan_alamat_sekolah');
                if (nama) nama.value = '';
                if (alamat) alamat.value = '';
            }
        }

        // handle keterangan alasan untuk keluar/dikeluarkan/lainnya
        if (extraReasonFields) {
            if (needsExtraReason) {
                extraReasonFields.classList.remove('hidden');
            } else {
                extraReasonFields.classList.add('hidden');
                if (extraReasonInput) extraReasonInput.value = '';
            }
        }
    }

    if (alasanKeluarSelect) {
        alasanKeluarSelect.addEventListener('change', togglePindahFields);
        togglePindahFields();
    }

    if (tanggalKeluarInput) {
        tanggalKeluarInput.valueAsDate = new Date();
    }

    const checkAllTable = document.getElementById('checkAllTable');
    const allCheckboxes = document.querySelectorAll('.row-checkbox');

    const resetButtons = () => {
        btnMoveClass.disabled = true;
        btnMarkAsLeft.disabled = true;
        btnDelete.disabled = true;
        btnEdit.setAttribute('aria-disabled', 'true');
        btnEdit.classList.add('pointer-events-none', 'opacity-50');
        btnEdit.href = '#';
        formDelete.action = '#';
    };

    const updateRowSelection = (rowElement) => {
        if (selectedRow) {
            selectedRow.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
        }
        if (selectedRow === rowElement) {
            selectedRow = null;
            resetButtons();
            return;
        }
        selectedRow = rowElement;
        selectedRow.classList.add('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');

        const isActiveYear = {{ $is_active_year ? 'true' : 'false' }};
        if (isActiveYear) {
            btnMoveClass.disabled = false;
            btnMarkAsLeft.disabled = false;
            btnEdit.removeAttribute('aria-disabled');
            btnEdit.classList.remove('pointer-events-none', 'opacity-50');
            btnEdit.href = selectedRow.dataset.editUrl;
            
            if (selectedRow.dataset.canDelete === 'true') {
                btnDelete.disabled = false;
                const url = new URL(selectedRow.dataset.deleteUrl);
                url.search = new URLSearchParams(window.location.search).toString();
                formDelete.action = url.toString();
            } else {
                btnDelete.disabled = true;
            }
        } else {
            resetButtons();
        }
    };

    rows.forEach(row => {
        row.addEventListener('click', (e) => {
            if (e.target.tagName !== 'INPUT') {
                updateRowSelection(row);
            }
        });
    });

    if (filterForm) {
        classFilter.addEventListener('change', () => filterForm.submit());
        searchInput.addEventListener('keyup', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => filterForm.submit(), 500);
        });
    }

if (btnMoveClass) {
    btnMoveClass.addEventListener('click', () => {
        if (selectedRow) {
            const currentGrade = selectedRow.dataset.gradeLevel ?? '';
            modalStudentName.textContent = selectedRow.dataset.name;
            moveClassForm.action = selectedRow.dataset.moveUrl;
            // reset form first
            moveClassForm.reset();

            // filter select options by grade level
            const select = document.getElementById('new_class_id');
            if (select) {
                let anyVisible = false;
                // show/hide options based on data-grade-level
                Array.from(select.options).forEach(opt => {
                    // keep the placeholder always visible (value == '')
                    if (!opt.value) {
                        opt.hidden = false;
                        opt.disabled = false;
                        return;
                    }
                    const optGrade = opt.dataset.gradeLevel ?? '';
                    if (optGrade.toString() === currentGrade.toString()) {
                        opt.hidden = false;
                        opt.disabled = false;
                        anyVisible = true;
                    } else {
                        opt.hidden = true;
                        opt.disabled = true;
                    }
                });

                if (!anyVisible) {
                    alert('Tidak ada kelas tujuan dengan tingkat yang sama untuk siswa ini.');
                    return; // jangan buka modal
                }

                // set default selected to first visible option (if any)
                for (let i=0;i<select.options.length;i++){
                    const o = select.options[i];
                    if (!o.hidden && o.value) { select.value = o.value; break; }
                }
            }

            // isi default tanggal hari ini
            const today = new Date().toISOString().slice(0, 10);
            const transferDateInput = document.getElementById('transfer_date');
            if (transferDateInput) transferDateInput.value = today;

            if (moveClassModal) moveClassModal.classList.remove('hidden');
        }
    });
}

        if (moveClassForm) {
        const submitBtn = document.getElementById('moveClassSubmitBtn');
        moveClassForm.addEventListener('submit', function (e) {
            // biarkan form submit normal ke server; tapi disable tombol agar tidak double-click
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        });
    }

    if (markAsLeftModal && btnMarkAsLeft) {
        btnMarkAsLeft.addEventListener('click', () => {
            if (!selectedRow) return;
            modalTitle.textContent = `Tandai ${selectedRow.dataset.name} Keluar`;
            const url = new URL(selectedRow.dataset.exitUrl);
            url.search = new URLSearchParams(window.location.search).toString();
            formExit.action = url.toString();
            // reset alasan ke default & toggle field pindah
            if (alasanKeluarSelect) {
                alasanKeluarSelect.value = 'pindah';
                togglePindahFields();
            }
            if (tanggalKeluarInput) {
                tanggalKeluarInput.valueAsDate = new Date();
            }
            markAsLeftModal.classList.remove('hidden');
        });
    }

    if (btnDelete) {
        btnDelete.addEventListener('click', () => {
            if (selectedRow && confirm('Anda yakin ingin MENGHAPUS PERMANEN data siswa ini? Aksi ini tidak bisa dibatalkan.')) {
                formDelete.submit();
            }
        });
    }

    if(checkAllTable) {
        checkAllTable.addEventListener('change', (e) => {
            allCheckboxes.forEach(cb => cb.checked = e.target.checked);
        });
    }

    resetButtons();
});

function closeMoveModal() {
    if(document.getElementById('moveClassModal')) {
        document.getElementById('moveClassModal').classList.add('hidden');
    }
}
function closeModal() {
    if(document.getElementById('markAsLeftModal')) {
        document.getElementById('markAsLeftModal').classList.add('hidden');
    }
}
</script>
@endpush
</x-app-layout>