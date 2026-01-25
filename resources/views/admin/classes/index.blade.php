<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Kelola Data Kelas</h2>
    </x-slot>

    <div class="space-y-8">
        {{-- 🟡 Peringatan Tahun Ajaran Tidak Aktif --}}
        @if(!$is_active_year)
            <div class="p-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi perubahan data dinonaktifkan.
            </div>
        @endif
        
        {{-- 🟢 Notifikasi Hasil Import --}}
        @if (session('import_result'))
            @php $result = session('import_result'); @endphp
            <div class="p-4 text-sm border rounded-lg {{ (count($result['failed']) > 0) ? 'bg-orange-100 border-orange-300 text-orange-700' : 'bg-green-100 border-green-300 text-green-700' }}">
                <p class="font-bold mb-2">Proses Impor Selesai</p>
                <ul class="list-disc pl-5 space-y-1">
                    <li><span class="font-semibold">{{ $result['created'] }}</span> kelas baru berhasil ditambahkan.</li>
                    <li><span class="font-semibold">{{ $result['updated'] }}</span> kelas berhasil diperbarui.</li>
                    @if (count($result['failed']) > 0)
                        <li><span class="font-semibold">{{ count($result['failed']) }}</span> data gagal diimpor.</li>
                    @endif
                </ul>
                @if (count($result['failed']) > 0)
                    <details class="mt-3">
                        <summary class="cursor-pointer text-sm font-medium">Lihat rincian data yang gagal</summary>
                        <ul class="list-disc pl-5 mt-2 text-xs">
                            @foreach($result['failed'] as $fail)
                                <li><strong>{{ $fail['name'] ?: '(Nama kelas kosong)' }}:</strong> {{ $fail['reason'] }}</li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </div>
        @endif

        {{-- 🔵 Statistik per Jurusan --}}
        @if($statsByMajor->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($statsByMajor as $major)
                    <div class="bg-white border rounded-lg shadow p-4">
                        <h3 class="text-sm font-semibold text-gray-700">{{ $major->name }}</h3>
                        <p class="text-xl font-bold text-blue-600">{{ $major->classes_count }} Kelas</p>
                    </div>
                @endforeach
            </div>
        @elseif($schoolRequiresMajors && !$hasMajors && $is_active_year)
            <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 rounded">
                <p class="font-bold">Perhatian</p>
                <p>Anda harus membuat minimal satu data jurusan sebelum bisa menambah data kelas. Silakan buat <a href="{{ route('admin.majors.index') }}" class="underline font-semibold">Jurusan</a> terlebih dahulu.</p>
            </div>
        @endif

        {{-- ⚪ Daftar Kelas --}}
        <div class="bg-white shadow-sm sm:rounded-lg pt-0 px-6 pb-6">
            <div id="notification" class="mb-4 hidden"></div>
            <div id="page-metadata" data-is-active-year="{{ $is_active_year ? 'true' : 'false' }}"></div>
            
            {{-- 🔸 Toolbar Sticky --}}
            <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex rounded-md shadow-sm" role="group">
                            <button id="btnCreate" type="button" class="px-4 py-2 text-sm font-medium text-white rounded-l-lg bg-blue-600 hover:bg-blue-700 disabled:opacity-50" @disabled(!$is_active_year)>
                                Tambah
                            </button>
                            <a href="{{ route('admin.classes.import') }}" class="px-4 py-2 text-sm font-medium text-gray-900 bg-white border-t border-b border-gray-200 hover:bg-gray-100 @if(!$is_active_year) pointer-events-none opacity-50 @endif">
                                Import
                            </a>
                            <button id="btnEdit" type="button" class="px-4 py-2 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 disabled:opacity-50" disabled>Edit</button>
                            <button id="btnDelete" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-r-lg hover:bg-red-700 disabled:opacity-50" disabled>Hapus</button>
                        </div>

                        @if($showManageMajorsButton)
                            <a href="{{ route('admin.majors.index') }}" class="px-4 py-2 text-sm bg-purple-600 hover:bg-purple-700 text-white rounded-md shadow-sm">Kelola Jurusan</a>
                        @endif

                        {{-- ▼▼▼ GANTI DENGAN LINK TOMBOL INI ▼▼▼ --}}
                        <a href="{{ route('admin.school-subjects.index') }}" 
                        class="px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">
                            Pengaturan Mapel
                        </a>
                        {{-- ▲▲▲ AKHIR PERUBAHAN ▲▲▲ --}}

                        {{-- 🔹 Tombol Kelola Mapel --}}
                        <a id="btnManageSubjects" href="#"
                           class="px-4 py-2 text-sm bg-teal-600 hover:bg-teal-700 text-white rounded-md shadow-sm aria-disabled:opacity-50 aria-disabled:pointer-events-none"
                           aria-disabled="true"
                           title="Pilih satu kelas terlebih dahulu">
                           Pembelajaran
                        </a>
                    </div>

                    {{-- Filter --}}
                    <form id="filterForm" method="GET" class="flex items-center gap-2">
                        <label for="gradeFilter" class="text-sm font-medium text-gray-700">Filter Tingkat:</label>
                        <select name="grade" id="gradeFilter" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Semua Tingkat</option>
                            @foreach($gradeOptions as $grade)
                                <option value="{{ $grade }}" @selected($gradeFilter == $grade)>Tingkat {{ $grade }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            {{-- 📋 Tabel Desktop --}}
            <div class="hidden sm:block mt-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="w-1/12 py-2 px-4 text-left">No</th>
                            <th class="w-4/12 py-2 px-4 text-left">Jurusan</th>
                            <th class="w-3/12 py-2 px-4 text-left">Nama Kelas</th>
                            <th class="w-1/12 py-2 px-4 text-left">Tingkat</th>
                            <th class="w-3/12 py-2 px-4 text-left">Wali Kelas</th>
                        </tr>
                    </thead>
                    <tbody id="classes-table-body" class="divide-y">
                        @include('admin.classes.partials.table-rows', [
                            'classes' => $classes,
                            'availableTeachers' => $availableTeachers,
                            'assignedTeacherIds' => $assignedTeacherIds,
                        ])
                    </tbody>
                </table>
            </div>

            {{-- 📱 Kartu Mobile --}}
            <div id="classes-card-view" class="sm:hidden grid grid-cols-1 gap-4 mt-4">
                @include('admin.classes.partials.table-rows', [
                    'classes' => $classes,
                    'isMobile' => true,
                    'availableTeachers' => $availableTeachers,
                    'assignedTeacherIds' => $assignedTeacherIds,
                ])
            </div>

            {{-- 🔗 Pagination --}}
            <div id="classes-pagination-links" class="mt-4">
                {{ $classes->links() }}
            </div>
        </div>
    </div>
    
    {{-- 🪟 Modal Form --}}
    <div id="formModal" class="fixed inset-0 bg-black/40 hidden z-50">
        <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
            {{-- Konten Modal dimuat via AJAX --}}
        </div>
    </div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paginationWrapper = document.getElementById('classes-pagination-links');
    const notificationDiv = document.getElementById('notification');
    const formModal = document.getElementById('formModal');
    const btnCreate = document.getElementById('btnCreate');
    const btnEdit = document.getElementById('btnEdit');
    const btnDelete = document.getElementById('btnDelete');
    const btnManageSubjects = document.getElementById('btnManageSubjects');
    const filterForm = document.getElementById('filterForm');
    let selectedRow = null;
    const IS_ACTIVE_YEAR = document.getElementById('page-metadata').dataset.isActiveYear === 'true';
    let tomSelectInstances = [];

    // 🔔 Notifikasi
    function showNotification(type, message) {
        const colors = type === 'success'
            ? 'bg-green-100 border-green-300 text-green-700'
            : 'bg-red-100 border-red-300 text-red-700';
        notificationDiv.className = `p-3 rounded border ${colors} mb-4`;
        notificationDiv.textContent = message;
        notificationDiv.classList.remove('hidden');
        setTimeout(() => notificationDiv.classList.add('hidden'), 5000);
    }

    // 🧑‍🏫 TomSelect untuk wali kelas
    function initializeHomeroomSelect() {
        if (!IS_ACTIVE_YEAR) return;
        tomSelectInstances.forEach(select => select.destroy());
        tomSelectInstances = [];
        document.querySelectorAll('.homeroom-teacher-select').forEach(el => {
            const instance = new window.TomSelect(el, {
                create: false,
                sortField: { field: "text", direction: "asc" },
                shouldBeOpen: (query) => query.length >= 4,
                onChange: (value) => {
                    const classId = el.dataset.classId;
                    assignTeacher(classId, value);
                }
            });
            tomSelectInstances.push(instance);
        });
    }

    async function assignTeacher(classId, teacherId) {
        const url = `/admin/classes/${classId}/assign-teacher`;
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ employee_id: teacherId })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Gagal menyimpan.');
            showNotification('success', data.message);
            setTimeout(() => window.location.reload(), 1500);
        } catch (error) {
            showNotification('error', error.message);
            setTimeout(() => window.location.reload(), 2000);
        }
    }

    // 🪟 Modal
    function initializeModalScripts() {
        const majorSelect = document.getElementById('major_id');
        const gradeSelect = document.getElementById('grade_level');
        const school = @json(Auth::user()->school()->with('educationLevel')->first());
        const isSmk = school.education_level.code === 'SMK' || school.education_level.code === 'MAK';
        if (!isSmk || !majorSelect) return;
        const updateGradeOptions = () => {
            const selectedOption = majorSelect.options[majorSelect.selectedIndex];
            if (!selectedOption || !selectedOption.value) return;
            const is4Years = selectedOption.getAttribute('data-is-4years') === 'true';
            const currentGrade = gradeSelect.value;
            gradeSelect.innerHTML = '<option value="">-- Pilih Tingkat --</option>';
            let grades = [10, 11, 12];
            if (is4Years) grades.push(13);
            grades.forEach(grade => {
                const option = document.createElement('option');
                option.value = grade;
                option.textContent = grade;
                gradeSelect.appendChild(option);
            });
            if (grades.includes(parseInt(currentGrade))) gradeSelect.value = currentGrade;
        };
        majorSelect.addEventListener('change', updateGradeOptions);
        updateGradeOptions();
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
            initializeModalScripts();
        } catch (error) {
            formModal.querySelector('div div').innerHTML = `<p class="text-red-500 text-center py-8">${error.message}</p>`;
        }
    }

    function closeModal() {
        formModal.classList.add('hidden');
    }

    async function handleFormSubmit() {
        const form = document.getElementById('classForm');
        if (!form) return;
        const btnSave = formModal.querySelector('[data-action="save"]');
        btnSave.disabled = true;
        btnSave.textContent = 'Menyimpan...';
        const formData = new FormData(form);
        const currentUrlParams = new URLSearchParams(window.location.search);
        for (const [key, value] of currentUrlParams.entries()) {
            if (!formData.has(key)) formData.append(key, value);
        }
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                body: formData
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Terjadi kesalahan.');
            document.getElementById('classes-table-body').innerHTML = data.table_html;
            document.getElementById('classes-card-view').innerHTML = data.card_html;
            if (paginationWrapper) paginationWrapper.innerHTML = data.pagination_html;
            showNotification('success', data.message);
            closeModal();
            resetSelection();
            initializeHomeroomSelect();
        } catch (error) {
            const errorDiv = form.querySelector('#form-error');
            if (errorDiv) {
                errorDiv.textContent = error.message;
                errorDiv.classList.remove('hidden');
            } else {
                showNotification('error', error.message);
            }
        } finally {
            btnSave.disabled = false;
            btnSave.textContent = 'Simpan';
        }
    }

    async function handleDelete() {
        if (!selectedRow || !confirm('Apakah Anda yakin ingin menghapus kelas ini?')) return;
        const url = `/admin/classes/${selectedRow.dataset.id}?${new URLSearchParams(window.location.search).toString()}`;
        try {
            const response = await fetch(url, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Gagal menghapus.');
            document.getElementById('classes-table-body').innerHTML = data.table_html;
            document.getElementById('classes-card-view').innerHTML = data.card_html;
            if (paginationWrapper) paginationWrapper.innerHTML = data.pagination_html;
            showNotification('success', data.message);
            resetSelection();
            initializeHomeroomSelect();
        } catch (error) {
            showNotification('error', error.message);
        }
    }

    function resetSelection() {
        if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
        selectedRow = null;
        btnEdit.disabled = true;
        btnDelete.disabled = true;
        btnManageSubjects.setAttribute('aria-disabled', 'true');
        btnManageSubjects.classList.add('opacity-50', 'pointer-events-none');
    }

    // ⚡ Event Listener
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.ts-control') || e.target.closest('.ts-dropdown')) return;
        const clickedRow = e.target.closest('.class-row');
        if (clickedRow) {
            if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
            if (selectedRow === clickedRow) {
                resetSelection();
            } else {
                selectedRow = clickedRow;
                selectedRow.classList.add('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
                if (IS_ACTIVE_YEAR) {
                    btnEdit.disabled = false;
                    btnDelete.disabled = false;
                    btnManageSubjects.setAttribute('aria-disabled', 'false');
                    btnManageSubjects.classList.remove('opacity-50', 'pointer-events-none');
                    btnManageSubjects.href = `/admin/classes/${selectedRow.dataset.id}/subjects`;
                }
            }
            return;
        }

        const actionTarget = e.target.closest('button, a');
        const action = actionTarget?.id || actionTarget?.dataset.action;
        switch (action) {
            case 'btnCreate': if (IS_ACTIVE_YEAR) openModal('Tambah Kelas Baru', '{{ route("admin.classes.create") }}'); break;
            case 'btnEdit': if (IS_ACTIVE_YEAR && selectedRow) openModal('Edit Kelas', `/admin/classes/${selectedRow.dataset.id}/edit`); break;
            case 'btnDelete': if (IS_ACTIVE_YEAR) handleDelete(); break;
            case 'save': if (IS_ACTIVE_YEAR) handleFormSubmit(); break;
            case 'close': closeModal(); break;
        }
    });

    filterForm?.addEventListener('change', () => filterForm.submit());
    initializeHomeroomSelect();
});
</script>
@endpush
</x-app-layout>
