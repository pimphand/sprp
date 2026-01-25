<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Edit RPP - {{ $plan->classSubject?->subject?->name }} ({{ $plan->classSubject?->studentClass?->name }})</h2>
            <a href="{{ route('lesson-plans.index') }}" class="text-sm text-indigo-700">Kembali</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if($plan->status === 'rejected' && $plan->review_notes)
            <div class="rounded border border-rose-200 bg-rose-50 px-4 py-2 text-rose-800 text-sm">Catatan reviewer: {{ $plan->review_notes }}</div>
        @endif

        <form method="POST" action="{{ route('lesson-plans.update', $plan) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid gap-3">
                <label class="text-sm font-semibold text-gray-800">Judul</label>
                <input type="text" name="title" value="{{ old('title', $plan->title) }}" class="rounded border-gray-300 text-sm">
                <label class="text-sm font-semibold text-gray-800">Ringkasan</label>
                <textarea name="summary" rows="3" class="rounded border-gray-300 text-sm">{{ old('summary', $plan->summary) }}</textarea>
                <label class="text-sm font-semibold text-gray-800">Strategi Remedial</label>
                <select name="grading_strategy" class="rounded border-gray-300 text-sm w-40">
                    <option value="replace" @selected($plan->grading_strategy==='replace')>Ganti nilai dengan remedial</option>
                    <option value="average" @selected($plan->grading_strategy==='average')>Rata-rata dengan remedial</option>
                </select>
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-semibold text-gray-800">Daftar Materi</div>
                    <button type="button" id="add-material" class="text-xs text-indigo-700">+ Tambah Materi</button>
                </div>
                <div id="materials" class="space-y-3">
                    @foreach($plan->materials as $idx => $material)
                        <div class="rounded border bg-white p-3 space-y-2">
                            <input type="hidden" name="materials[{{ $idx }}][id]" value="{{ $material->id }}">
                            <div class="grid gap-2 sm:grid-cols-2">
                                <div>
                                    <label class="text-xs font-semibold">Judul</label>
                                    <input type="text" name="materials[{{ $idx }}][title]" value="{{ $material->title }}" class="w-full rounded border-gray-300 text-sm">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Jumlah Pertemuan</label>
                                    <input type="number" min="1" name="materials[{{ $idx }}][planned_sessions]" value="{{ $material->planned_sessions }}" class="w-full rounded border-gray-300 text-sm">
                                    <label class="text-xs font-semibold">Pertemuan Tambahan</label>
                                    <input type="number" min="0" name="materials[{{ $idx }}][extra_sessions]" value="{{ $material->extra_sessions }}" class="w-full rounded border-gray-300 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold">Deskripsi</label>
                                <textarea name="materials[{{ $idx }}][description]" rows="2" class="w-full rounded border-gray-300 text-sm">{{ $material->description }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                                @php $weights = ['weight_written'=>'Tulis','weight_oral'=>'Lisan','weight_practice'=>'Praktik','weight_assignment'=>'Tugas','weight_final'=>'Nilai Akhir']; @endphp
                                @foreach($weights as $field => $label)
                                    <div>
                                        <label class="text-[11px] font-semibold">{{ $label }}</label>
                                        <input type="number" min="0" max="100" name="materials[{{ $idx }}][{{ $field }}]" value="{{ $material->$field }}" class="w-full rounded border-gray-300 text-xs">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <button class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Simpan & Generate Pertemuan</button>
        </form>
    </div>

    <script>
        const addBtn = document.getElementById('add-material');
        const container = document.getElementById('materials');
        let idx = {{ $plan->materials->count() }};
        addBtn?.addEventListener('click', () => {
            const div = document.createElement('div');
            div.className = 'rounded border bg-white p-3 space-y-2';
            div.innerHTML = `
                <div class="grid gap-2 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold">Judul</label>
                        <input type="text" name="materials[${idx}][title]" class="w-full rounded border-gray-300 text-sm" required>
                    </div>
                    <div>
                        <label class="text-xs font-semibold">Jumlah Pertemuan</label>
                        <input type="number" min="1" name="materials[${idx}][planned_sessions]" value="1" class="w-full rounded border-gray-300 text-sm">
                        <label class="text-xs font-semibold">Pertemuan Tambahan</label>
                        <input type="number" min="0" name="materials[${idx}][extra_sessions]" value="0" class="w-full rounded border-gray-300 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold">Deskripsi</label>
                    <textarea name="materials[${idx}][description]" rows="2" class="w-full rounded border-gray-300 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    ${[['weight_written','Tulis'],['weight_oral','Lisan'],['weight_practice','Praktik'],['weight_assignment','Tugas'],['weight_final','Nilai Akhir']].map(([f,l])=>`
                        <div>
                            <label class="text-[11px] font-semibold">${l}</label>
                            <input type="number" min="0" max="100" name="materials[${idx}][${f}]" value="0" class="w-full rounded border-gray-300 text-xs">
                        </div>`).join('')}
                </div>
            `;
            container.appendChild(div);
            idx++;
        });
    </script>
</x-app-layout>
