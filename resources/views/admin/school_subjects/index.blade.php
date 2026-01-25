<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl leading-tight">
                Pengaturan Mata Pelajaran (TA: {{ \App\Models\AcademicYear::find($yearId)->name }})
            </h2>

            <a href="{{ route('admin.classes.index') }}"
               class="inline-flex items-center gap-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 text-sm transition-colors">
                ← Kembali ke Daftar Kelas
            </a>
        </div>
    </x-slot>

    {{-- CSS (Biarkan seperti sebelumnya) --}}
    <style>
        .drag-handle {
        cursor: grab;
        user-select: none;
        color: #9ca3af; /* text-gray-400 */
        font-size: 1.2rem;
        margin-right: 6px;
        transition: color 0.15s ease;
        }
        .drag-handle:hover {
        color: #4f46e5; /* indigo-600 */
        }
        .drag-handle:active {
        cursor: grabbing;
        color: #4338ca; /* indigo-700 */
        }

        /* Efek bayangan grup saat di-drag */
        .sortable-ghost {
        opacity: 0.6;
        background: #eef2ff; /* indigo-50 */
        border: 2px dashed #6366f1; /* indigo-500 */
        border-radius: 10px;
        transform: scale(1.01);
        transition: all 0.15s ease;
        }

        /* Efek saat elemen lain bergeser */
        .sortable-chosen {
        background: #f3f4f6; /* gray-100 */
        transition: transform 0.15s ease, background 0.2s ease;
        }

        /* Transisi halus antar grup */
        .group-container {
        transition: transform 0.25s ease, background-color 0.25s ease;
        }

        /* Saat drag handle disentuh */
        .group-container.dragging {
        background-color: #eef2ff;
        box-shadow: 0 6px 18px rgba(99, 102, 241, 0.25);
        border-radius: 10px;
        transform: scale(1.02);
        }
        .notif-toast {
            position: fixed; bottom: 16px; right: 20px;
            background: #16a34a; color: white; padding: 8px 14px;
            border-radius: 6px; font-size: 0.85rem;
            box-shadow: 0 2px 6px rgba(0,0,0,.25);
            opacity: 0; transform: translateY(10px);
            transition: opacity .2s ease, transform .2s ease;
        }
        .notif-toast.show { opacity: 1; transform: translateY(0); } .row-handle { cursor: grab; user-select: none; } .row-handle:active { cursor: grabbing; } .sortable-ghost { opacity: 0.4; background: #fffbeb; } .sortable-chosen {}
    </style>

    <div
        x-data="subjectManager()"
        x-init="initData(@js($initialData), @js($majors), @js($gradeOptions), @js($requiresMajor))"
        class="space-y-8"
    >
        {{-- ================= KELOMPOK MAPEL UMUM ================= --}}
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Kelompok Mapel Umum</h3>
        <div id="sortableGroupsUmum" x-init="initGroupSortable($el, 'umum')">
            <template x-for="(group, gi) in groupsUmum" :key="group.local_id ?? group.id">
                <div class="border rounded-lg p-4 mb-5 bg-gray-50">
                    {{-- Header Grup --}}
                    <div class="flex items-center gap-2 border-b pb-2 mb-3 cursor-grab group-header">
                        <span class="text-gray-400 text-lg mr-1 select-none drag-handle" title="Geser untuk mengubah urutan grup">⇅</span>
                                            <input type="text" x-model="group.name" placeholder="Nama Kelompok..." @change="saveGroup(group)" class="text-lg font-semibold border-b border-gray-300 focus:border-indigo-500 w-1/2">
                                        <button
                                                type="button"
                                                @click="if (group.school_subjects.length === 0) deleteGroup(group)"
                                                :disabled="group.school_subjects.length > 0"
                                                :class="[
                                                    'ml-auto rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold transition-colors',
                                                    group.school_subjects.length > 0
                                                    ? 'bg-red-300 text-white opacity-60 cursor-not-allowed'
                                                    : 'bg-red-500 hover:bg-red-600 text-white'
                                                ]"
                                                aria-label="Hapus kelompok"
                                                title="Hapus kelompok"
                                                >−</button>

                    </div>

                    <table class="w-full text-sm">
                        <thead class="text-gray-600 border-b bg-gray-100">
                            <tr>
                                <th class="w-6 text-center">⇅</th> <th class="text-left">Nama Mapel</th> <th class="w-20 text-center">JJM</th> <th class="text-center">Target Tingkat</th> <th class="w-16 text-center">Aksi</th>
                            </tr>
                        </thead>
                        {{-- Panggil initSortableFinal --}}
                        <tbody x-init="initSortableFinal($el, group)">
                            {{-- :key pada template/tr penting --}}
                            <template x-for="(mapel, mi) in group.school_subjects" :key="mapel.local_id">
                                <tr :data-id="mapel.local_id" class="hover:bg-white even:bg-gray-50">
                                    <td class="row-handle text-center text-gray-400">⋮⋮</td>
                                    <td><input type="text" x-model="mapel.subject.name" @change="updateSubject(mapel)" class="w-full border rounded-md px-2 py-0.5 h-7 text-sm"></td>
                                    <td class="text-center"><input type="number" x-model.number="mapel.total_hours" @change="updateSubject(mapel)" class="w-full border rounded-md px-2 py-0.5 h-7 text-center text-sm"></td>
                                    <td class="text-center">
                                        <div class="flex justify-center gap-1 h-7">
                                            <template x-for="grade in allGrades" :key="grade">
                                                <label class="flex items-center gap-0.5 text-xs">
                                                    <input type="checkbox" :value="grade" x-model="mapel.grade_levels" @change="updateSubject(mapel)" class="h-3.5 w-3.5">
                                                    <span x-text="grade"></span>
                                                </label>
                                            </template>
                                        </div>
                                    </td>
                                     <td class="text-center">
                                        <button
                                            type="button"
                                            @click="if (!mapel.is_used) deleteSubject(group, mapel.id)"
                                            :disabled="mapel.is_used"
                                            :class="[
                                                'rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold transition-colors',
                                                mapel.is_used
                                                    ? 'bg-red-300 text-white opacity-60 cursor-not-allowed'
                                                    : 'bg-red-500 hover:bg-red-600 text-white'
                                            ]"
                                            title="Hapus mapel"
                                            aria-label="Hapus mapel"
                                        >−</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    {{-- Tambah Mapel Baru --}}
                    <div class="flex flex-wrap gap-2 items-end mt-3 border-t pt-3">
                        <input type="text" placeholder="Nama mapel baru" x-model="group.newSubject.name" class="flex-1 border rounded-md px-2 py-1 h-8 text-sm">
                        <input type="number" placeholder="JJM" x-model.number="group.newSubject.total_hours" class="w-20 border rounded-md px-2 py-1 h-8 text-center text-sm">
                        <div class="flex gap-1 items-center h-8">
                            <template x-for="grade in allGrades" :key="grade">
                                <label class="text-xs flex items-center gap-0.5">
                                    <input type="checkbox" :value="grade" x-model="group.newSubject.grade_levels" class="h-3.5 w-3.5">
                                    <span x-text="grade"></span>
                                </label>
                            </template>
                        </div>
                        <button @click="addSubject(group)" class="bg-green-600 hover:bg-green-700 text-white rounded-md px-3 py-1 h-8 text-sm">Tambah</button>
                    </div>
                </div>
            </template>
        </div>
        <button @click="addGroup()" class="inline-flex items-center gap-1 px-3 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700"> + Tambahkan Kelompok Mapel Umum </button>
    </div>

        {{-- ================= KELOMPOK MAPEL KHUSUS ================= --}}
        <template x-if="requiresMajor">
            <div class="bg-white p-6 shadow-sm rounded-lg space-y-4">
                <h3 class="text-lg font-semibold">Kelompok Mapel Khusus</h3>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-700">Pilih Jurusan:</label>
                    <select x-model="selectedMajorId" class="border rounded-md px-2 py-1 text-sm">
                        <option value="">-- Pilih Jurusan --</option>
                        <template x-for="m in allMajors" :key="m.id"> <option :value="m.id" x-text="m.name"></option> </template>
                    </select>
                </div>

                <template x-if="selectedMajorId">
                    <div>
                        <template x-for="(group, gi) in getGroupsForSelectedMajor()" :key="group.local_id ?? group.id">
                            <div class="border rounded-lg p-4 mb-4 bg-gray-50">
                                <div class="flex items-center gap-2 border-b pb-2 mb-3 cursor-grab group-header">
    <span class="text-gray-400 text-lg mr-1 select-none drag-handle" title="Geser untuk mengubah urutan grup">⇅</span>
                                    <input type="text" placeholder="Nama Kelompok..." x-model="group.name" @change="saveGroup(group)" class="font-semibold text-lg border-b border-gray-300 focus:border-indigo-500 w-1/2">
                                    <button
                                    type="button"
                                    @click="if (group.school_subjects.length === 0) deleteGroup(group)"
                                    :disabled="group.school_subjects.length > 0"
                                    :class="[
                                        'ml-auto rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold transition-colors',
                                        group.school_subjects.length > 0
                                        ? 'bg-red-300 text-white opacity-60 cursor-not-allowed'
                                        : 'bg-red-500 hover:bg-red-600 text-white'
                                    ]"
                                    aria-label="Hapus kelompok"
                                    title="Hapus kelompok"
                                    >−</button>
                                </div>

                                <table class="w-full text-sm">
                                    <thead class="text-gray-600 border-b bg-gray-100">
                                        <tr>
                                            <th class="w-6 text-center">⇅</th> <th class="text-left">Nama Mapel</th> <th class="w-20 text-center">JJM</th> <th class="text-center">Target Tingkat</th> <th class="w-16 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody x-init="initSortableFinal($el, group)">
                                        <template x-for="(mapel, mi) in group.school_subjects" :key="mapel.local_id">
                                            <tr :data-id="mapel.local_id" class="hover:bg-white even:bg-gray-50">
                                                <td class="row-handle text-center text-gray-400">⋮⋮</td>
                                                <td><input type="text" x-model="mapel.subject.name" @change="updateSubject(mapel)" class="w-full border rounded-md px-2 py-0.5 h-7 text-sm"></td>
                                                <td class="text-center"><input type="number" x-model.number="mapel.total_hours" @change="updateSubject(mapel)" class="w-full border rounded-md px-2 py-0.5 h-7 text-center text-sm"></td>
                                                <td class="text-center">
                                                    <div class="flex justify-center gap-1 h-7">
                                                        <template x-for="grade in allGrades" :key="grade">
                                                            <label class="flex items-center gap-0.5 text-xs">
                                                                <input type="checkbox" :value="grade" x-model="mapel.grade_levels" @change="updateSubject(mapel)" class="h-3.5 w-3.5">
                                                                <span x-text="grade"></span>
                                                            </label>
                                                        </template>
                                                    </div>
                                                </td>
                                                 <td class="text-center">
                                                    <button
                                                        type="button"
                                                        @click="if (!mapel.is_used) deleteSubject(group, mapel.id)"
                                                        :disabled="mapel.is_used"
                                                        :class="[
                                                            'rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold transition-colors',
                                                            mapel.is_used
                                                                ? 'bg-red-300 text-white opacity-60 cursor-not-allowed'
                                                                : 'bg-red-500 hover:bg-red-600 text-white'
                                                        ]"
                                                        title="Hapus mapel"
                                                        aria-label="Hapus mapel"
                                                    >−</button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>

                                <div class="flex flex-wrap gap-2 items-end mt-3 border-t pt-3">
                                    <input type="text" placeholder="Nama mapel baru" x-model="group.newSubject.name" class="flex-1 border rounded-md px-2 py-1 h-8 text-sm">
                                    <input type="number" placeholder="JJM" x-model.number="group.newSubject.total_hours" class="w-20 border rounded-md px-2 py-1 h-8 text-center text-sm">
                                    <div class="flex gap-1 items-center h-8">
                                        <template x-for="grade in allGrades" :key="grade">
                                            <label class="text-xs flex items-center gap-0.5">
                                                <input type="checkbox" :value="grade" x-model="group.newSubject.grade_levels" class="h-3.5 w-3.5">
                                                <span x-text="grade"></span>
                                            </label>
                                        </template>
                                    </div>
                                    <button @click="addSubject(group)" class="bg-green-600 hover:bg-green-700 text-white rounded-md px-3 py-1 h-8 text-sm">Tambah</button>
                                </div>
                            </div>
                        </template>
                        <button @click="addGroupForMajor(selectedMajorId)" class="inline-flex items-center gap-1 px-3 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700"> + Tambahkan Kelompok Mapel untuk Jurusan Ini </button>
                    </div>
                </template>
            </div>
        </template>
    </div>

    <div id="notifToast" class="notif-toast">✔ Urutan disimpan</div>

@push('scripts')
{{-- Hanya SortableJS --}}
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('subjectManager', () => ({
        groupsUmum: [],
        groupsByMajor: {},
        allMajors: [],
        allGrades: [],
        requiresMajor: false,
        selectedMajorId: '',
        _sortables: {},

        initData(initialData, majors, gradeOptions, requiresMajor) {
            // initData SAMA, pastikan local_id unik
            const addLocal = g => ({
                ...g,
                school_subjects: (g.school_subjects || []).map(m => ({
                    ...m,
                    local_id: 'mapel-' + (m.id ?? (`new-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`))
                })),
                newSubject: { name: '', total_hours: 0, grade_levels: [] }
            });
            this.groupsUmum = (initialData.groupsUmum || []).map(addLocal);
            this.groupsByMajor = Object.fromEntries(Object.entries(initialData.groupsByMajor || {}).map(([k,v]) => [k, v.map(addLocal)]));
            this.allMajors = majors || [];
            this.allGrades = gradeOptions || [];
            this.requiresMajor = !!requiresMajor;
        },

        getGroupsForSelectedMajor() {
            return this.groupsByMajor[this.selectedMajorId] || [];
        },

        // 👇 [FUNGSI KUNCI VERSI FINAL: KOSONGKAN ARRAY SEMENTARA]
        initSortableFinal(el, group) {
            if (!el || el._sortable_init) return;
            el._sortable_init = true;

            const alpineComponent = this; // Simpan 'this'

            new Sortable(el, {
                animation: 150,
                handle: '.row-handle',
                ghostClass: 'sortable-ghost',
                forceFallback: false, // <-- Tidak pakai clone

                onEnd: (evt) => {
                    const { oldIndex, newIndex } = evt;
                    if (oldIndex === newIndex || oldIndex < 0 || newIndex < 0 ) return;

                    // 1. Dapatkan item yang dipindah dari array LAMA (clone dulu!)
                    const originalArrayClone = [...group.school_subjects];
                    const itemToMove = originalArrayClone[oldIndex];
                    if (!itemToMove) return; // Safety check jika item tidak ditemukan

                    // 2. Buat array BARU dengan urutan yang benar
                    const newOrderArray = [...originalArrayClone];
                    newOrderArray.splice(oldIndex, 1);
                    // Pastikan newIndex tidak melebihi batas array baru
                    const safeNewIndex = Math.min(newIndex, newOrderArray.length);
                    newOrderArray.splice(safeNewIndex, 0, itemToMove);

                    // 3. KOSONGKAN array Alpine
                    group.school_subjects = [];

                    // 4. Di frame BERIKUTNYA, isi lagi dengan data baru
                    alpineComponent.$nextTick(() => {
                        group.school_subjects = newOrderArray;

                        // 5. Kirim ke server SETELAH Alpine selesai render
                        alpineComponent.$nextTick(() => {
                            alpineComponent.sendNewOrderToBackend(group);
                        });
                    });
                },
            });
        },

initGroupSortable(containerEl, type) {
    if (!containerEl || containerEl._group_sortable_init) return;
    containerEl._group_sortable_init = true;

    const alpine = this;

    new Sortable(containerEl, {
        animation: 200,
        handle: '.drag-handle',
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',

        onChoose(evt) {
            evt.item.classList.add('dragging');
        },
        onUnchoose(evt) {
            evt.item.classList.remove('dragging');
        },
        onEnd(evt) {
            const { oldIndex, newIndex } = evt;
            if (oldIndex === newIndex || oldIndex == null || newIndex == null) return;

            // Ambil array target
            const arr =
                type === 'umum'
                    ? alpine.groupsUmum
                    : alpine.getGroupsForSelectedMajor();

            // Clone dan ubah urutan
            const newArr = [...arr];
            const moved = newArr.splice(oldIndex, 1)[0];
            newArr.splice(newIndex, 0, moved);

            // Lepaskan kontrol DOM Sortable dulu
            if (evt.item && Sortable.utils?.deselect) {
                Sortable.utils.deselect(evt.item);
            }

            // Kosongkan array biar Alpine reset reaktivitas
            if (type === 'umum') {
                alpine.groupsUmum = [];
            } else {
                alpine.groupsByMajor[alpine.selectedMajorId] = [];
            }

            // Tunggu satu frame baru isi ulang agar DOM sinkron
            requestAnimationFrame(() => {
                if (type === 'umum') {
                    alpine.groupsUmum = newArr;
                } else {
                    alpine.groupsByMajor[alpine.selectedMajorId] = newArr;
                }

                // Simpan ke backend di frame berikutnya (biar re-render dulu selesai)
                requestAnimationFrame(() => {
                    alpine.saveGroupOrder(type);
                });
            });
        },
    });
},





saveGroupOrder(type) {
    let order = [];

    if (type === 'umum') {
        order = this.groupsUmum.map(g => g.id).filter(Boolean);
    } else {
        const arr = this.getGroupsForSelectedMajor();
        order = arr.map(g => g.id).filter(Boolean);
    }

    if (order.length === 0) return;

    fetch('{{ route("admin.subject-groups.reorder") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ order }),
    }).then(res => {
        if (res.ok) this.showToast();
        else console.error('Failed to reorder groups');
    });
},


        // Helper kirim ke backend (SAMA)
        sendNewOrderToBackend(group) {
             const order = group.school_subjects.map(s => s.id).filter(Boolean);
             if (order.length === 0) return;
             const alpineComponent = this;
             fetch(`{{ route('admin.school-subjects.reorder') }}`, {
                 method: 'POST',
                 headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                 body: JSON.stringify({ order })
             }).then(r => r.ok && alpineComponent.showToast());
         },

        // Helper showToast (SAMA)
        showToast() {
          const el = document.getElementById('notifToast');
          if (el) {
              el.classList.add('show');
              setTimeout(() => el.classList.remove('show'), 1500);
          }
        },

        // --- Sisa fungsi (addGroup, saveGroup, ...) --- Biarkan SAMA ---
         addGroup() {
                this.groupsUmum.push({
                    local_id: 'local-' + Date.now(),
                    id: null, name: '', report_order: 99, major_id: null,
                    school_subjects: [], newSubject: { name: '', total_hours: 0, grade_levels: [] }
                });
            },

            addGroupForMajor(majorId) {
                const group = {
                    local_id: 'local-' + Date.now(),
                    id: null, name: '', report_order: 99, major_id: majorId,
                    school_subjects: [],
                    newSubject: { name: '', total_hours: 0, grade_levels: [] }
                };
                if (!this.groupsByMajor[majorId]) this.groupsByMajor[majorId] = [];
                this.groupsByMajor[majorId].push(group);
            },
         async saveGroup(group) {
            if (!group.name?.trim()) return;
            const payload = {
                name: group.name,
                report_order: group.report_order ?? 99,
                major_id: group.major_id ?? null
            };
            let url = '{{ route("admin.subject-groups.store") }}';
            if (group.id) {
                url = `{{ url('admin/subject-groups') }}/${group.id}`;
                payload._method = 'PUT';
            }
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
                body: JSON.stringify(payload)
            });
            if (!res.ok) { console.error('Save group failed', await res.text()); alert('Gagal menyimpan kelompok.'); return; }
            if (!group.id) { const json = await res.json(); group.id = json.id; }
        },
        async deleteGroup(group) {
            if (!group.id) {
                 this.groupsUmum = this.groupsUmum.filter(g => g !== group);
                 for (const k in this.groupsByMajor) {
                     this.groupsByMajor[k] = this.groupsByMajor[k].filter(g => g !== group);
                 }
                 return;
            }
            if (!confirm('Yakin?')) return;
            const res = await fetch(`{{ url('admin/subject-groups') }}/${group.id}`, {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
                body: JSON.stringify({ _method: 'DELETE' })
            });
            if (!res.ok) { console.error('Delete group failed', await res.text()); alert('Gagal hapus kelompok.'); return; }
            this.groupsUmum = this.groupsUmum.filter(g => g.id !== group.id);
             for (const k in this.groupsByMajor) {
                 this.groupsByMajor[k] = this.groupsByMajor[k].filter(g => g.id !== group.id);
             }
        },
        async addSubject(group) {
            const s = group.newSubject; if (!s.name) return alert('Isi nama mapel');
            if (!group.id) { await this.saveGroup(group); if (!group.id) return alert('Gagal buat kelompok.');}
            const payload = {
                 subject_id: null, name: s.name, subject_group_id: group.id,
                 grade_levels: s.grade_levels || [], total_hours: Number(s.total_hours) || 0,
                 sort_order: (group.school_subjects?.length || 0) + 1
            };
            const res = await fetch(`{{ route('admin.school-subjects.store') }}`, {
                 method: 'POST', headers: { 'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
                 body: JSON.stringify(payload)
            });
            if (!res.ok) { console.error('Create subject failed', await res.text()); return alert('Gagal tambah mapel.'); }
            const mapel = await res.json();
            if (!mapel.subject) mapel.subject = { name: s.name };
            if (!Array.isArray(mapel.grade_levels)) mapel.grade_levels = s.grade_levels || [];
             mapel.local_id = 'mapel-' + (mapel.id ?? (`new-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`));
            group.school_subjects.push(mapel);
            group.newSubject = { name: '', total_hours: 0, grade_levels: [] };
        },
        async updateSubject(mapel) {
            if (!mapel.id) return;
             const res = await fetch(`{{ url('admin/school-subjects') }}/${mapel.id}`, {
                 method: 'POST', headers: { 'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
                 body: JSON.stringify({ _method: 'PUT', name: mapel.subject.name, total_hours: Number(mapel.total_hours) || 0, grade_levels: mapel.grade_levels || [] })
             });
             if (!res.ok) { console.error('Update subject failed', await res.text()); alert('Gagal simpan mapel.'); }
        },
        async deleteSubject(group, id) {
             if (!id) { group.school_subjects = group.school_subjects.filter(s => s.id); return; }
             if (!confirm('Hapus mapel?')) return;
             const res = await fetch(`{{ url('admin/school-subjects') }}/${id}`, {
                 method:'POST', headers:{ 'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
                 body: JSON.stringify({ _method: 'DELETE' })
             });
             if (res.ok) { group.school_subjects = group.school_subjects.filter(s => s.id !== id); }
             else { console.error('Delete failed', await res.text()); alert('Gagal hapus mapel.'); }
        }


    }));
});
</script>
@endpush
</x-app-layout>