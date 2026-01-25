<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Akun Siswa
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="pt-0 px-6 pb-6 text-gray-900">
                
                @if(session('success'))
                    <div class="my-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                        {!! session('success') !!}
                    </div>
                @endif
                @if(session('error'))
                    <div class="my-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4">{!! session('error') !!}</div>
                @endif

                {{-- ▼▼▼ HEADER STICKY BARU ▼▼▼ --}}
                <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        
                        {{-- Form Filter & Pencarian --}}
                        <form id="filterForm" method="GET" action="{{ route('admin.student-accounts.index') }}" class="flex flex-wrap items-center gap-2">
                            <input id="searchInput" type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama atau NIS..." class="rounded-md border-gray-300 shadow-sm text-sm">
                            <select name="class_id" id="classFilter" class="rounded-md border-gray-300 shadow-sm text-sm">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <select name="account_status" id="accountStatusFilter" class="rounded-md border-gray-300 shadow-sm text-sm">
                                <option value="">Semua Status Akun</option>
                                <option value="with_account" @selected(request('account_status') == 'with_account')>Sudah Punya Akun</option>
                                <option value="without_account" @selected(request('account_status') == 'without_account')>Belum Punya Akun</option>
                            </select>
                        </form>

                        {{-- Tombol Aksi --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <form id="mainForm" action="{{ route('admin.student-accounts.generate') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm">
                                    Generate Akun (Terpilih)
                                </button>
                            </form>
                            <div id="action-bar" class="inline-flex rounded-md shadow-sm" role="group">
                                <button id="btnResetPassword" type="button" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg disabled:opacity-50" disabled>
                                    Reset Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- ▲▲▲ AKHIR HEADER STICKY ▲▲▲ --}}

                <form id="formResetPassword" method="POST" class="hidden">@csrf</form>

                {{-- Tampilan Tabel untuk Desktop --}}
                <div class="hidden sm:block mt-4 overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-3"><input type="checkbox" id="checkAll"></th>
                                <th class="py-2 px-4 text-left">Nama Siswa</th>
                                <th class="py-2 px-4 text-left">NIS / Kelas</th>
                                <th class="py-2 px-4 text-left">Email Akun</th>
                                <th class="py-2 px-4 text-left">Password Default</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                @php
                                    $user = $student->user;
                                    $enrollment = $student->enrollments->first();
                                    $defaultPassword = !empty($student->birth_date) ? \Carbon\Carbon::parse($student->birth_date)->format('dmY') : $student->nis;
                                @endphp
                                <tr class="student-row border-b hover:bg-blue-50 cursor-pointer"
                                    data-user-id="{{ $user?->id }}"
                                    data-student-name="{{ $student->full_name }}"
                                    data-reset-url="{{ $user ? route('admin.student-accounts.reset-password', $user) : '' }}">
                                    <td class="py-2 px-3">
                                        @if(!$user)
                                            <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="row-checkbox" form="mainForm" @click.stop>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4">
                                        <div class="font-medium">{{ $student->full_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                    </td>
                                    <td class="py-2 px-4">
                                        <span class="font-mono">{{ $student->nis }}</span>
                                        <p class="text-xs text-gray-500">{{ $enrollment->studentClass->name ?? 'N/A' }}</p>
                                    </td>
                                    <td class="py-2 px-4">
                                        @if($user)
                                            <span class="font-mono text-sm">{{ $user->email }}</span>
                                        @else
                                            <span class="text-xs text-red-500">Belum Dibuat</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4">
                                        @if($user)
                                            <span class="text-xs text-gray-500 font-mono">{{ $defaultPassword }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4">Tidak ada data siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tampilan Kartu untuk Mobile --}}
                <div class="sm:hidden grid grid-cols-1 gap-4 mt-4">
                    @forelse ($students as $student)
                        @php
                            $user = $student->user;
                            $enrollment = $student->enrollments->first();
                            $defaultPassword = !empty($student->birth_date) ? \Carbon\Carbon::parse($student->birth_date)->format('dmY') : $student->nis;
                        @endphp
                        <div class="student-row bg-white rounded-lg border p-4 cursor-pointer"
                            data-user-id="{{ $user?->id }}"
                            data-student-name="{{ $student->full_name }}"
                            data-reset-url="{{ $user ? route('admin.student-accounts.reset-password', $user) : '' }}">
                            
                            <div class="font-bold">{{ $student->full_name }}</div>
                            <div class="text-sm text-gray-600">NIS: {{ $student->nis }}</div>
                            
                            <div class="mt-2 text-sm space-y-1">
                                <div><strong>Kelas:</strong> {{ $enrollment->studentClass->name ?? 'N/A' }}</div>
                                @if($user)
                                    <div><strong>Email Akun:</strong> <span class="font-mono">{{ $user->email }}</span></div>
                                    <div><strong>Pass Default:</strong> <span class="font-mono">{{ $defaultPassword }}</span></div>
                                @else
                                    <div class="text-red-600 font-semibold">Akun Belum Dibuat</div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 col-span-1 bg-white rounded-lg border">Data siswa tidak ditemukan.</div>
                    @endforelse
                </div>

                <div class="mt-4">{{ $students->links() }}</div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const searchInput = document.getElementById('searchInput');
        const classFilter = document.getElementById('classFilter');
        const accountStatusFilter = document.getElementById('accountStatusFilter');
        let debounceTimer;

        const submitFilter = () => {
            filterForm.submit();
        };

        classFilter.addEventListener('change', submitFilter);
        accountStatusFilter.addEventListener('change', submitFilter);
        searchInput.addEventListener('keyup', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(submitFilter, 500);
        });
        
        const checkAll = document.getElementById('checkAll');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const btnResetPassword = document.getElementById('btnResetPassword');
        const formResetPassword = document.getElementById('formResetPassword');
        const rows = document.querySelectorAll('.student-row');
        let selectedRow = null;

        if (checkAll) {
            checkAll.addEventListener('change', (e) => {
                rowCheckboxes.forEach(checkbox => checkbox.checked = e.target.checked);
            });
        }
        
        const resetButtons = () => {
            if(btnResetPassword) btnResetPassword.disabled = true;
        };

        rows.forEach(row => {
            row.addEventListener('click', (e) => {
                if (e.target.matches('input[type="checkbox"]')) return;
                
                rows.forEach(r => r.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500'));
                
                if (selectedRow === row) {
                    selectedRow = null;
                    resetButtons();
                    return;
                }
                selectedRow = row;
                selectedRow.classList.add('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');

                if (selectedRow.dataset.userId) {
                    btnResetPassword.disabled = false;
                    formResetPassword.action = selectedRow.dataset.resetUrl;
                } else {
                    resetButtons();
                }
            });
        });

        if(btnResetPassword) {
            btnResetPassword.addEventListener('click', () => {
                if(selectedRow && confirm(`Yakin ingin reset password siswa ${selectedRow.dataset.studentName} ke default?`)) {
                    formResetPassword.submit();
                }
            });
        }

        resetButtons();
    });
    </script>
    @endpush
</x-app-layout>