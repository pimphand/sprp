<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Siswa Keluar / Lulus
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="pt-0 px-6 pb-6 text-gray-900">
                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! session('success') !!}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! session('error') !!}</span>
                    </div>
                @endif
                
                {{-- Header Sticky --}}
                <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <form id="filterForm" method="GET" action="{{ route('admin.students.out.index') }}" class="flex-grow">
                            <input id="searchInput" type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan NIS atau Nama" class="rounded-md border-gray-300 shadow-sm text-sm w-full md:w-auto">
                            <button type="submit" class="hidden">Cari</button>
                        </form>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.students.index') }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                                ← Kembali
                            </a>
                            <div id="action-bar" class="inline-flex rounded-md shadow-sm" role="group">
                                <button id="btnPrintLetter" type="button" class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg disabled:opacity-50" disabled>
                                    Cetak Surat Keluar
                                </button>
                                <button id="btnReAdmit" type="button" class="ml-2 px-3 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg disabled:opacity-50" disabled>
                                    Aktifkan Kembali
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tampilan Tabel untuk Desktop --}}
                <div class="hidden sm:block mt-4 overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-4 text-left">NIS</th>
                                <th class="py-2 px-4 text-left">Nama Lengkap</th>
                                <th class="py-2 px-4 text-left">Kelas Terakhir</th>
                                <th class="py-2 px-4 text-left">Status</th>
                                <th class="py-2 px-4 text-left">Alasan</th>
                                <th class="py-2 px-4 text-left">Tanggal Non Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($outStudents as $row)
                            @if ($row->student)
@php
    $elsewhere = optional($row->student)->enrollmentsAll->first();
    $isActiveElsewhere = !is_null($elsewhere);
    $elsewhereSchool = optional(optional($elsewhere)->studentClass)->school->name ?? null;
    $endDateStr = $row->end_date ? \Carbon\Carbon::parse($row->end_date)->format('d/m/Y') : '-';

    $reasonMap = [
        'pindah'          => 'Pindah',
        'keluar'          => 'Keluar (berhenti sendiri)',
        'dikeluarkan'     => 'Dikeluarkan',
        'meninggal_dunia' => 'Meninggal Dunia',
        'hilang'          => 'Hilang / tidak diketahui',
        'lainnya'         => 'Lainnya',
    ];
    $reasonLabel = $row->exit_reason ? ($reasonMap[$row->exit_reason] ?? $row->exit_reason) : '-';
@endphp

                                <tr class="student-row border-b hover:bg-blue-50 cursor-pointer"
                                    data-student-id="{{ $row->student->id }}"
                                    data-student-name="{{ $row->student->full_name }}"
                                    data-is-active-elsewhere="{{ $isActiveElsewhere ? 'true' : 'false' }}"
                                    data-status="{{ $row->status }}"
                                    data-letter-url="{{ $row->status === 'keluar' ? route('admin.students.out.letter', $row->id) : '' }}">
                                    <td class="py-2 px-4 align-top">{{ $row->student->nis }}</td>
                                    <td class="py-2 px-4 align-top">
                                        <div class="font-medium">{{ $row->student->full_name }}</div>
                                        @if($isActiveElsewhere)
                                            <div class="text-xs text-blue-600">
                                                Aktif di: {{ $elsewhereSchool ?? 'Sekolah lain' }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 align-top">{{ $row->studentClass->name ?? '-' }}</td>
                                    <td class="py-2 px-4 align-top">
                                        @if($row->status === 'lulus')
                                            <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">Lulus</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 align-top">
                                        <div>{{ $reasonLabel }}</div>
                                        @if($row->exit_note)
                                            <div class="text-xs text-gray-500 italic mt-1">
                                                {{ $row->exit_note }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 align-top">{{ $endDateStr }}</td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Tidak ada data siswa non-aktif.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tampilan Kartu untuk Mobile --}}
                <div class="sm:hidden grid grid-cols-1 gap-4 mt-4">
                    @forelse ($outStudents as $row)
                        @if ($row->student)
                            @php
                                $elsewhere = optional($row->student)->enrollmentsAll->first();
                                $isActiveElsewhere = !is_null($elsewhere);
                                $elsewhereSchool = optional(optional($elsewhere)->studentClass)->school->name ?? null;
                                $endDateStr = $row->end_date ? \Carbon\Carbon::parse($row->end_date)->format('d/m/Y') : '-';

                                $reasonMap = [
                                    'pindah'          => 'Pindah',
                                    'keluar'          => 'Keluar (berhenti sendiri)',
                                    'dikeluarkan'     => 'Dikeluarkan',
                                    'meninggal_dunia' => 'Meninggal Dunia',
                                    'hilang'          => 'Hilang / tidak diketahui',
                                    'lainnya'         => 'Lainnya',
                                ];
                                $reasonLabel = $row->exit_reason ? ($reasonMap[$row->exit_reason] ?? $row->exit_reason) : '-';
                            @endphp
                            <div class="student-row bg-white rounded-lg border p-4 cursor-pointer"
                                data-student-id="{{ $row->student->id }}"
                                data-student-name="{{ $row->student->full_name }}"
                                data-is-active-elsewhere="{{ $isActiveElsewhere ? 'true' : 'false' }}"
                                data-status="{{ $row->status }}"
                                data-letter-url="{{ $row->status === 'keluar' ? route('admin.students.out.letter', $row->id) : '' }}">
                                <div class="font-bold">{{ $row->student->full_name }}</div>
                                <div class="text-sm text-gray-600">NIS: {{ $row->student->nis }}</div>
                                <div class="mt-2 text-sm space-y-1">
                                    <div><strong>Kelas Terakhir:</strong> {{ $row->studentClass->name ?? '-' }}</div>
                                    <div><strong>Tanggal Keluar:</strong> {{ $endDateStr }}</div>
                                    <div><strong>Status:</strong> 
                                        @if($row->status === 'lulus')
                                            <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">Lulus</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">Keluar</span>
                                        @endif
                                    </div>
                                    <div><strong>Alasan:</strong> {{ $reasonLabel }}</div>
                                    @if($row->exit_note)
                                        <div class="text-xs text-gray-500 italic">
                                            {{ $row->exit_note }}
                                        </div>
                                    @endif
                                    @if($isActiveElsewhere)
                                        <div class="text-xs text-blue-600 pt-1">
                                            Saat ini aktif di: {{ $elsewhereSchool ?? 'Sekolah lain' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-4 col-span-1 bg-white rounded-lg border">Tidak ada data siswa non-aktif.</div>
                    @endforelse
                </div>

                <div class="mt-4">
                    {{ $outStudents->links() }}
                </div>
            </div>
        </div>
    </div>


    @include('admin.students.out-modal-re-admit')

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('reAdmitModal');
                const btnReAdmit = document.getElementById('btnReAdmit');
                const btnPrintLetter = document.getElementById('btnPrintLetter');
                const rows = document.querySelectorAll('.student-row');
                let selectedRow = null;

                if (modal) {
                    const modalTitle = document.getElementById('reAdmitModalTitle');
                    const form = document.getElementById('reAdmitForm');
                    const closeBtn = document.getElementById('closeReAdmitModal');
                    const submitBtn = document.getElementById('submitReAdmit');
                    const dateInput = document.getElementById('re_admission_date');
                    const taSelect = document.getElementById('academic_year_id');
                    const classSelect = document.getElementById('new_class_id');
                    const classesByYear = @json($classesByYear ?? []);

                    if(dateInput) dateInput.valueAsDate = new Date();
                    
                    function renderClassOptions(yearId) {
                        const list = classesByYear[yearId] || [];
                        classSelect.innerHTML = '<option value="">-- Pilih Kelas --</option>';
                        list.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.name;
                            classSelect.appendChild(opt);
                        });
                    }

                    if(taSelect) {
                        renderClassOptions(taSelect.value);
                        taSelect.addEventListener('change', () => renderClassOptions(taSelect.value));
                    }
                    if(closeBtn) closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
                    window.addEventListener('click', (e) => { if (e.target.id === 'reAdmitModal') modal.classList.add('hidden'); });
                    window.addEventListener('keydown', (e) => { if (e.key === 'Escape') modal.classList.add('hidden'); });

                    if (btnReAdmit) {
                        btnReAdmit.addEventListener('click', function () {
                            if (this.disabled || !selectedRow) return;
                            
                            const studentId = selectedRow.dataset.studentId;
                            const studentName = selectedRow.dataset.studentName;
                            
                            modalTitle.textContent = `Aktifkan Kembali: ${studentName}`;
                            form.setAttribute('action', `{{ url('admin/students') }}/${studentId}/re-admit`);
                            
                            if(taSelect) {
                                taSelect.value = "{{ $activeYearId }}";
                                taSelect.dispatchEvent(new Event('change'));
                            }
                            document.getElementById('new_class_id').value = '';
                            modal.classList.remove('hidden');
                        });
                    }
                }

                const resetButtons = () => {
                    if (btnReAdmit) {
                        btnReAdmit.disabled = true;
                        btnReAdmit.setAttribute('title', '');
                    }
                    if (btnPrintLetter) {
                        btnPrintLetter.disabled = true;
                        btnPrintLetter.setAttribute('title', '');
                    }
                };

                rows.forEach(row => {
                    row.addEventListener('click', () => {
                        if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
                        if (selectedRow === row) {
                            selectedRow = null;
                            resetButtons();
                            return;
                        }
                        selectedRow = row;
                        selectedRow.classList.add('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');
                        
                        const isActiveElsewhere = selectedRow.dataset.isActiveElsewhere === 'true';
                        const status = selectedRow.dataset.status;
                        const letterUrl = selectedRow.dataset.letterUrl;

                        if (!isActiveElsewhere) {
                            btnReAdmit.disabled = false;
                            btnReAdmit.setAttribute('title', 'Aktifkan kembali siswa ini');
                        } else {
                            btnReAdmit.disabled = true;
                            btnReAdmit.setAttribute('title', 'Siswa sudah aktif di sekolah lain.');
                        }

                        if (btnPrintLetter) {
                            if (status === 'keluar' && letterUrl) {
                                btnPrintLetter.disabled = false;
                                btnPrintLetter.setAttribute('title', 'Cetak surat keterangan keluar');
                            } else {
                                btnPrintLetter.disabled = true;
                                if (status === 'lulus') {
                                    btnPrintLetter.setAttribute('title', 'Surat keluar hanya untuk siswa dengan status KELUAR.');
                                } else {
                                    btnPrintLetter.setAttribute('title', '');
                                }
                            }
                        }
                    });
                });
                resetButtons();

                if (btnPrintLetter) {
                    btnPrintLetter.addEventListener('click', function () {
                        if (this.disabled || !selectedRow) return;
                        const url = selectedRow.dataset.letterUrl;
                        if (!url) return;
                        window.open(url, '_blank');
                    });
                }

                const filterForm = document.getElementById('filterForm');
                const searchInput = document.getElementById('searchInput');
                let debounceTimer;
                if (filterForm && searchInput) {
                    searchInput.addEventListener('keyup', () => {
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(() => filterForm.submit(), 500);
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>
