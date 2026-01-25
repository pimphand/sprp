<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Sekolah Terhubung
        </h2>
    </x-slot>

    <div class="py-6"
         x-data="managedSchoolsTable()">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- FLASH MESSAGE --}}
            @if (session('success'))
                <div class="rounded-md border-l-4 border-green-500 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- TOOLBAR ATAS --}}
            <div
                class="flex flex-wrap items-center justify-between gap-3 bg-white px-4 py-3 shadow-sm sm:rounded-lg">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">
                        Daftar Sekolah Terhubung
                    </h3>
                    <p class="text-xs text-gray-500">
                        Klik baris sekolah untuk mengaktifkan tombol aksi.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    {{-- Tambah --}}
                    <a href="{{ route('yayasan.schools.create') }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-md border border-transparent text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                        + Tambah Sekolah
                    </a>

                    {{-- Edit --}}
                    <button type="button"
                            @click="goEdit()"
                            :disabled="!selectedId"
                            class="inline-flex items-center px-3 py-1.5 rounded-md border text-sm font-medium
                                   border-gray-300 text-gray-700 bg-white hover:bg-gray-50
                                   disabled:opacity-50 disabled:cursor-not-allowed">
                        Edit
                    </button>

                    {{-- Tes Koneksi --}}
                    <button type="button"
                            @click="testConnection()"
                            :disabled="!selectedId || loading"
                            class="inline-flex items-center px-3 py-1.5 rounded-md border text-sm font-medium
                                   border-gray-300 text-gray-700 bg-white hover:bg-gray-50
                                   disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <svg x-show="loading" xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4 mr-1.5 animate-spin" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke-width="4"></circle>
                            <path class="opacity-75" stroke-width="4" d="M4 12a8 8 0 018-8v4"></path>
                        </svg>
                        <span x-show="!loading">Tes Koneksi</span>
                        <span x-show="loading">Menguji…</span>
                    </button>

                    {{-- Hapus --}}
                    <button type="button"
                            @click="confirmDelete()"
                            :disabled="!selectedId || deleting"
                            class="inline-flex items-center px-3 py-1.5 rounded-md border text-sm font-medium
                                   border-red-300 text-red-700 bg-white hover:bg-red-50
                                   disabled:opacity-50 disabled:cursor-not-allowed">
                        Hapus
                    </button>
                </div>
            </div>

            {{-- PESAN HASIL TES KONEKSI --}}
            <template x-if="message">
                <div class="max-w-6xl mx-auto">
                    <div class="rounded-md px-4 py-2 text-xs"
                         :class="ok ? 'bg-green-50 text-green-700 border border-green-200'
                                    : 'bg-red-50 text-red-700 border border-red-200'">
                        <span class="font-semibold" x-text="selectedName ? ('[' + selectedName + '] ') : ''"></span>
                        <span x-text="message"></span>
                    </div>
                </div>
            </template>

            {{-- TABEL SEKOLAH --}}
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    Nama Sekolah
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    NPSN
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    Base URL
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    Status Koneksi
                                </th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    Terakhir Dicek
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($schools as $school)
                                @php
                                    $status  = $school->health_last_status;
                                    $checked = $school->health_last_checked_at;
                                    if ($status === 200) {
                                        $badgeClass = 'bg-green-100 text-green-800 border-green-200';
                                        $label      = 'OK (200)';
                                    } elseif ($status === null) {
                                        $badgeClass = 'bg-gray-100 text-gray-600 border-gray-200';
                                        $label      = 'Belum dicek';
                                    } else {
                                        $badgeClass = 'bg-red-100 text-red-800 border-red-200';
                                        $label      = 'Error ' . $status;
                                    }
                                @endphp
                                <tr class="cursor-pointer hover:bg-indigo-50"
                                    @click="select({ id: {{ $school->id }}, name: @js($school->name) })"
                                    :class="selectedId === {{ $school->id }} ? 'bg-indigo-50' : ''">
                                    <td class="px-4 py-2 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">
                                            {{ $school->name }}
                                            @if(!$school->is_active)
                                                <span class="ml-1 text-xs px-1.5 py-0.5 rounded bg-gray-100 text-gray-500 border border-gray-200">
                                                    non-aktif
                                                </span>
                                            @endif
                                        </div>
                                        @if($school->notes)
                                            <div class="text-xs text-gray-500 mt-0.5">
                                                {{ \Illuminate\Support\Str::limit($school->notes, 80) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-gray-700">
                                        {{ $school->npsn ?: '-' }}
                                    </td>
                                    <td class="px-4 py-2 text-gray-700">
                                        <span class="text-xs font-mono">{{ $school->base_url }}</span>
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 border rounded-full text-xs {{ $badgeClass }}">
                                            {{ $label }}
                                        </span>
                                        @if($school->health_last_message)
                                            <div class="text-[11px] text-gray-500 mt-0.5">
                                                {{ \Illuminate\Support\Str::limit($school->health_last_message, 60) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-xs text-gray-600">
                                        @if($checked)
                                            {{ $school->health_last_checked_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500 text-sm">
                                        Belum ada sekolah terhubung.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if(method_exists($schools, 'links'))
                    <div class="px-4 py-3 border-t border-gray-100">
                        {{ $schools->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>

            {{-- FORM DELETE (HIDDEN) --}}
            <form x-ref="deleteForm" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function managedSchoolsTable() {
                return {
                    selectedId: null,
                    selectedName: '',
                    loading: false,
                    deleting: false,
                    message: '',
                    ok: false,

                    testUrlTemplate: @json(route('yayasan.schools.test-connection', ['school' => '___ID___'])),
                    editUrlTemplate: @json(route('yayasan.schools.edit', ['school' => '___ID___'])),
                    deleteUrlTemplate: @json(route('yayasan.schools.destroy', ['school' => '___ID___'])),

                    select(row) {
                        this.selectedId = row.id;
                        this.selectedName = row.name;
                    },

                    goEdit() {
                        if (!this.selectedId) return;
                        const url = this.editUrlTemplate.replace('___ID___', this.selectedId);
                        window.location.href = url;
                    },

                    async testConnection() {
                        if (!this.selectedId || this.loading) return;

                        this.loading = true;
                        this.message = '';
                        this.ok = false;

                        const url = this.testUrlTemplate.replace('___ID___', this.selectedId);

                        try {
                            const res = await fetch(url, {
                                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document
                                        .querySelector('meta[name="csrf-token"]')
                                        .getAttribute('content'),
                                },
                            });

                            const data = await res.json();
                            this.ok = !!data.ok;
                            this.message = data.message || 'Tes koneksi selesai.';

                            // Biar status di tabel ikut update, paling gampang reload
                            if (data.ok !== undefined) {
                                setTimeout(() => window.location.reload(), 800);
                            }
                        } catch (e) {
                            this.ok = false;
                            this.message = 'Tes koneksi gagal: ' + (e.message || 'Unknown error');
                        } finally {
                            this.loading = false;
                        }
                    },

                    confirmDelete() {
                        if (!this.selectedId || this.deleting) return;

                        if (!confirm('Yakin ingin menghapus sekolah terhubung ini?')) {
                            return;
                        }

                        this.deleting = true;

                        const form = this.$refs.deleteForm;
                        form.action = this.deleteUrlTemplate.replace('___ID___', this.selectedId);
                        form.submit();
                    }
                }
            }
        </script>
    @endpush
</x-app-layout>
