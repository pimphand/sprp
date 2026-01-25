<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Akun GTK & Penugasan Role</h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg pt-0 px-6 pb-6">

            {{-- Menampilkan notifikasi --}}
            @if (session('success'))
                <div class="my-4 p-3 rounded border border-green-300 bg-green-50 text-green-700">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="my-4 p-3 rounded border border-red-300 bg-red-50 text-red-700">{{ session('error') }}</div>
            @endif
            @if(!$is_active_year)
            <div class="my-4 p-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
              <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi dinonaktifkan.
            </div>
            @endif
            <div id="page-metadata" data-is-active-year="{{ $is_active_year ? 'true' : 'false' }}"></div>

            {{-- HEADER STICKY BARU --}}
            <div class="sticky top-0 z-10 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200 py-3">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    {{-- Form Filter & Pencarian --}}
                    <form id="filterForm" method="GET" action="{{ route('admin.employee-accounts.index') }}" class="flex flex-wrap items-center gap-2">
                        <input id="searchInput" type="text" name="q" value="{{ $q }}" placeholder="Cari nama/jabatan..." class="rounded-md border-gray-300 shadow-sm text-sm">
                        <select name="filter" id="filterInput" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="all" @selected($filter==='all')>Semua</option>
                            <option value="with" @selected($filter==='with')>Sudah Punya Akun</option>
                            <option value="without" @selected($filter==='without')>Belum Punya Akun</option>
                        </select>
                    </form>

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap items-center justify-start md:justify-end gap-2">
                        <form id="bulkGenForm" method="POST" action="{{ route('admin.employee-accounts.generate') }}" class="inline-flex">
                            @csrf
                            <button type="button" id="btnGenerateSelected"
                                    class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 disabled:opacity-50"
                                    title="Buat akun untuk pegawai yang belum memiliki akun (yang dicentang)"
                                    @if(!$is_active_year) disabled @endif>
                                Generate Akun
                            </button>
                        </form>
                        <div id="action-bar" class="inline-flex rounded-md shadow-sm" role="group">
                            <button id="btnManageRole" type="button" class="px-4 py-2 text-sm font-medium text-white bg-sky-600 rounded-l-lg hover:bg-sky-700 disabled:opacity-50" disabled>Role</button>
                            <a id="btnManagePermission" href="#" class="items-center px-4 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 disabled:opacity-50" style="display: none;">Izin</a>
                            <button id="btnResetPass" type="button" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50" disabled>Reset Pass</button>
                            <button id="btnDeleteAccount" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-r-md hover:bg-red-700 disabled:opacity-50" disabled>Hapus Akun</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <form id="formResetPass" method="POST" class="hidden">@csrf</form>
            <form id="formDeleteAccount" method="POST" class="hidden">@csrf @method('DELETE')<input type="hidden" name="page" value=""><input type="hidden" name="q" value=""><input type="hidden" name="filter" value=""></form>

            {{-- Tampilan Tabel untuk Desktop --}}
            <div class="hidden sm:block mt-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="py-2 px-3"><input type="checkbox" id="chkAll"></th>
                            <th class="py-2 px-4 text-left">Nama</th>
                            <th class="py-2 px-4 text-left">Jabatan</th> 
                            <th class="py-2 px-4 text-left">Email Akun</th>
                            <th class="py-2 px-4 text-left">Role & Hak Akses</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $e)
                            @php
                                $displayName = trim(($e->title_prefix ? $e->title_prefix.' ' : '').$e->full_name.($e->title_suffix ? ', '.$e->title_suffix : ''));
                                $user = $e->user;
                                $activeRoles = $e->roleAssignments->pluck('role_name')->unique()->values(); 
                            @endphp
                            <tr class="account-row border-b align-top hover:bg-blue-50 cursor-pointer {{ $user ? 'has-account' : '' }}"
                                data-employee-id="{{ $e->id }}"
                                data-display-name="@js($displayName)"
                                data-reset-url="{{ $user ? route('admin.employee-accounts.reset', $e) : '' }}"
                                data-delete-url="{{ $user ? route('admin.employee-accounts.destroy', $e) : '' }}"
                                data-permission-url="{{ $user ? route('admin.users.permissions', $user) : '' }}">
                                <td class="py-2 px-3">
                                    @if (!$user)
                                        <input type="checkbox" class="chkRow" value="{{ $e->id }}" @click.stop> 
                                    @endif
                                </td>
                                <td class="py-2 px-4">
                                    <div class="font-medium">{{ $displayName }}</div> 
                                    <div class="text-xs text-gray-500">{{ $e->gender === 'L' ? 'Laki-laki' : ($e->gender === 'P' ? 'Perempuan' : '-') }}</div> 
                                </td>
                                <td class="py-2 px-4">{{ $e->position ?: '-' }}</td>
                                <td class="py-2 px-4">{{ $user?->email ?? '— belum ada —' }}</td> 
                                <td class="py-2 px-4">
                                    @if ($user)
                                        <div id="rolePills-{{ $e->id }}" class="flex flex-wrap gap-1 mb-2"> 
                                            @forelse ($activeRoles as $rn)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-800 font-medium">{{ __('roles.' . $rn) }}</span>
                                            @empty
                                                <span class="text-xs text-gray-400">— Belum ada role —</span>
                                            @endforelse
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span> 
                                    @endif
                                </td>
                            </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-6 text-gray-500">Tidak ada data GTK.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Kartu untuk Mobile --}}
            <div class="sm:hidden grid grid-cols-1 gap-4 mt-4">
                @forelse ($employees as $e)
                    @php
                        $displayName = trim(($e->title_prefix ? $e->title_prefix.' ' : '').$e->full_name.($e->title_suffix ? ', '.$e->title_suffix : ''));
                        $user = $e->user;
                        $activeRoles = $e->roleAssignments->pluck('role_name')->unique()->values(); 
                    @endphp
                    <div class="account-row bg-white rounded-lg border p-4 cursor-pointer {{ $user ? 'has-account' : '' }}"
                        data-employee-id="{{ $e->id }}"
                        data-display-name="@js($displayName)"
                        data-reset-url="{{ $user ? route('admin.employee-accounts.reset', $e) : '' }}"
                        data-delete-url="{{ $user ? route('admin.employee-accounts.destroy', $e) : '' }}"
                        data-permission-url="{{ $user ? route('admin.users.permissions', $user) : '' }}">
                        
                        <div class="font-bold">{{ $displayName }}</div>
                        <div class="text-sm text-gray-600">{{ $e->position ?: 'Jabatan tidak diisi' }}</div>

                        <div class="mt-2 text-sm space-y-1 border-t pt-2">
                             @if ($user)
                                <div><strong>Email:</strong> <span class="font-mono">{{ $user->email }}</span></div>
                                <div><strong>Roles:</strong> 
                                    <div class="flex flex-wrap gap-1 mt-1">
                                    @forelse ($activeRoles as $rn)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-800 font-medium">{{ __('roles.' . $rn) }}</span>
                                    @empty
                                        <span class="text-xs text-gray-400">—</span>
                                    @endforelse
                                    </div>
                                </div>
                            @else
                                <div class="font-semibold text-red-600">Akun Belum Dibuat</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 col-span-1 bg-white rounded-lg border text-gray-500">Tidak ada data GTK.</div>
                @endforelse
            </div>

            <div class="mt-4">{{ $employees->links() }}</div>
        </div>
    </div>

  {{-- Modal --}}
  <div id="roleModal" class="fixed inset-0 bg-black/40 hidden z-50" onclick="if(event.target===this) closeRoleModal()">
    <div class="bg-white max-w-2xl mx-auto mt-24 rounded shadow p-4">
      <div class="flex justify-between items-center mb-3">
        <div class="font-semibold">Manajemen Role Pegawai</div>
        <button class="text-gray-500 hover:text-gray-700" onclick="closeRoleModal()">✕</button>
      </div>
      <div class="mb-2 text-sm">Pegawai: <b id="roleEmpName">-</b></div>
      <div class="flex flex-wrap gap-2 items-end mb-4">
        <div>
          <label class="text-sm">Role</label>
          <select id="roleSelect" class="rounded border-gray-300">
            <option value="">— pilih role —</option>
            @foreach($roles as $r)
              <option value="{{ $r }}">{{ $r }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="text-sm">Tanggal Mulai</label>
          <input id="roleStart" type="date" class="rounded border-gray-300" value="{{ now()->toDateString() }}">
        </div>
        <button id="btnAddRole" class="px-3 py-2 rounded bg-emerald-600 text-white" onclick="roleAdd()">Tambah Role</button>
      </div>
      <table class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-3 py-2 text-left">Role</th>
            <th class="px-3 py-2">Mulai</th>
            <th class="px-3 py-2">Berakhir</th>
            <th class="px-3 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody id="roleRows"><tr><td colspan="4" class="py-4 text-center text-gray-500">Memuat…</td></tr></tbody>
      </table>
    </div>
  </div>

<meta name="csrf-token" content="{{ csrf_token() }}">

@push('scripts')
<script>
    // --- FUNGSI-FUNGSI GLOBAL UNTUK MODAL ROLE ---
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let currentEmpId = null;
    let currentEmpName = '';

    const jsonGuard = async (resp) => {
        const ct = resp.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
            const text = await resp.text();
            throw new Error('Respon bukan JSON.\n\n' + text.slice(0, 400));
        }
        return resp.json();
    };

    function openRoleModal(empId, name) {
        currentEmpId = empId;
        currentEmpName = name || '';
        document.getElementById('roleEmpName').textContent = currentEmpName;
        document.getElementById('roleModal').classList.remove('hidden');
        document.getElementById('roleRows').innerHTML = '<tr><td colspan="4" class="py-4 text-center text-gray-500">Memuat…</td></tr>';
        
        const url = `{{ route('admin.employee-accounts.roles.index') }}?employee_id=${empId}`;
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(jsonGuard)
            .then(res => {
                if(res.html) document.getElementById('roleRows').innerHTML = res.html;
            })
            .catch(e => {
                alert('Gagal memuat riwayat role:\n' + e.message);
                closeRoleModal();
            });
    }

    function closeRoleModal() {
        document.getElementById('roleModal').classList.add('hidden');
    }

    function roleAdd() {
        const role = document.getElementById('roleSelect').value;
        const start = document.getElementById('roleStart').value;
        if (!role || !start) { alert('Pilih role dan tanggal mulai.'); return; }

        const btn = document.getElementById('btnAddRole');
        btn.disabled = true;
        const body = { employee_id: currentEmpId, role_name: role, start_date: start };

        fetch(`{{ route('admin.employee-accounts.roles.store') }}`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(body)
        })
        .then(jsonGuard)
        .then(data => {
            if (!data.ok) throw new Error(data.message || 'Gagal menambah role');
            document.getElementById('roleRows').innerHTML = data.html || '';
            
            // Perbarui tampilan di daftar utama (tabel dan kartu)
            const rolePillsContainer = document.querySelector(`.account-row[data-employee-id='${currentEmpId}']`).querySelector('#rolePills-' + currentEmpId + ', .role-pills-mobile');
            if (rolePillsContainer && data.pills) {
                rolePillsContainer.innerHTML = data.pills;
            }

            document.getElementById('roleSelect').value = '';
        })
        .catch(e => alert(e.message))
        .finally(() => btn.disabled = false);
    }

    function roleEdit(id, start, end) {
        const ns = prompt('Tanggal mulai (YYYY-MM-DD):', start || '');
        if (ns === null) return;
        const ne = prompt('Tanggal berakhir (YYYY-MM-DD atau kosong):', end || '');
        if (ne === null) return;

        const body = { start_date: ns || null, end_date: (ne || '') === '' ? null : ne };
        fetch(`{{ url('admin/employee-accounts/roles') }}/${id}`, {
            method: 'PATCH',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(body)
        })
        .then(jsonGuard)
        .then(data => {
            if (!data.ok) throw new Error(data.message || 'Gagal menyimpan');
            document.getElementById('roleRows').innerHTML = data.html || '';
            const rolePillsContainer = document.querySelector(`.account-row[data-employee-id='${currentEmpId}']`).querySelector('#rolePills-' + currentEmpId + ', .role-pills-mobile');
             if (rolePillsContainer && data.pills) {
                rolePillsContainer.innerHTML = data.pills;
            }
        })
        .catch(e => alert(e.message));
    }

    function roleDelete(id) {
        if (!confirm('Hapus riwayat role ini?')) return;
        fetch(`{{ url('admin/employee-accounts/roles') }}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        })
        .then(jsonGuard)
        .then(data => {
            if (!data.ok) throw new Error(data.message || 'Gagal menghapus');
            document.getElementById('roleRows').innerHTML = data.html || '';
            const rolePillsContainer = document.querySelector(`.account-row[data-employee-id='${currentEmpId}']`).querySelector('#rolePills-' + currentEmpId + ', .role-pills-mobile');
             if (rolePillsContainer && data.pills) {
                rolePillsContainer.innerHTML = data.pills;
            }
        })
        .catch(e => alert(e.message));
    }

    // --- SKRIP UTAMA HALAMAN ---
     document.addEventListener('DOMContentLoaded', function() {
        const btnManagePermission = document.getElementById('btnManagePermission');
        const btnManageRole = document.getElementById('btnManageRole');
        const btnResetPass = document.getElementById('btnResetPass');
        const btnDeleteAccount = document.getElementById('btnDeleteAccount');
        const formResetPass = document.getElementById('formResetPass');
        const formDeleteAccount = document.getElementById('formDeleteAccount');
        const rows = document.querySelectorAll('.account-row');
        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('searchInput');
        const filterInput = document.getElementById('filterInput');
        const chkAll = document.getElementById('chkAll');
        const chkRows = document.querySelectorAll('.chkRow');
        const btnGenerateSelected = document.getElementById('btnGenerateSelected');
        const formBulkGenerate = document.getElementById('bulkGenForm');
        let selectedRow = null;
        let debounceTimer;
        const IS_ACTIVE_YEAR = document.getElementById('page-metadata').dataset.isActiveYear === 'true';
        
        const resetActionButtons = () => {
            [btnManageRole, btnResetPass, btnDeleteAccount].forEach(btn => btn.disabled = true); 
            btnManagePermission.style.display = 'none';
        };

        rows.forEach(row => {
            row.addEventListener('click', (e) => {
                if (e.target.matches('input[type="checkbox"]')) return;
                
                rows.forEach(r => r.classList.remove('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500'));
                
                if (selectedRow === row) {
                    selectedRow = null;
                    resetActionButtons();
                    return;
                }
                
                selectedRow = row;
                selectedRow.classList.add('bg-blue-100', 'font-semibold', 'ring-2', 'ring-blue-500');

                const hasAccount = selectedRow.classList.contains('has-account');
                btnManageRole.disabled = !hasAccount || !IS_ACTIVE_YEAR;
                btnResetPass.disabled = !hasAccount || !IS_ACTIVE_YEAR;
                btnDeleteAccount.disabled = !hasAccount || !IS_ACTIVE_YEAR;

                if (hasAccount) {
                    formResetPass.action = selectedRow.dataset.resetUrl;
                    formDeleteAccount.action = selectedRow.dataset.deleteUrl;
                    btnManagePermission.href = selectedRow.dataset.permissionUrl;
                    btnManagePermission.style.display = 'inline-flex';

                    const urlParams = new URLSearchParams(window.location.search);
                    formDeleteAccount.querySelector('input[name="page"]').value = urlParams.get('page') || '';
                    formDeleteAccount.querySelector('input[name="q"]').value = urlParams.get('q') || '';
                    formDeleteAccount.querySelector('input[name="filter"]').value = urlParams.get('filter') || 'all';
                } else {
                    btnManagePermission.style.display = 'none';
                }
            });
        });

        if(btnManageRole) btnManageRole.addEventListener('click', () => {
            if (selectedRow) openRoleModal(selectedRow.dataset.employeeId, selectedRow.dataset.displayName);
        });
        if(btnResetPass) btnResetPass.addEventListener('click', () => {
            if (confirm('Reset password ke tanggal lahir?')) formResetPass.submit();
        });
        if(btnDeleteAccount) btnDeleteAccount.addEventListener('click', () => {
            if (confirm('Hapus akun pegawai ini? Aksi ini tidak bisa dibatalkan.')) formDeleteAccount.submit();
        });

        if(searchForm) {
            const submitSearch = () => searchForm.submit();
            searchInput.addEventListener('keyup', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(submitSearch, 500);
            });
            filterInput.addEventListener('change', submitSearch);
            searchForm.addEventListener('submit', (e) => e.preventDefault());
        }

        if(chkAll) chkAll.addEventListener('change', () => chkRows.forEach(cb => cb.checked = chkAll.checked));
        
        if(btnGenerateSelected) btnGenerateSelected.addEventListener('click', () => {
            if (!IS_ACTIVE_YEAR) return;
            const ids = Array.from(document.querySelectorAll('.chkRow:checked')).map(cb => cb.value);
            if (!ids.length) { alert('Pilih minimal satu pegawai tanpa akun.'); return; }
            formBulkGenerate.querySelectorAll('input[name="ids[]"]').forEach(n => n.remove());
            ids.forEach(id => {
                const h = document.createElement('input');
                h.type = 'hidden'; h.name = 'ids[]'; h.value = id;
                formBulkGenerate.appendChild(h);
            });
            formBulkGenerate.submit();
        });

        resetActionButtons();
    });
</script>
@endpush
</x-app-layout>
