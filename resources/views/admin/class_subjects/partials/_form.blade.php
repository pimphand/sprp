{{-- Digunakan di index (store) dan edit (update) --}}
<div class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
    <div class="md:col-span-1">
        <label for="sort_order" class="block text-sm font-medium text-gray-700">No. Urut</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $classSubject->sort_order ?? '0') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
    </div>
    <div class="md:col-span-3">
        <label for="subject_id" class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
        <select name="subject_id" id="subject_search" placeholder="Ketik min 3 huruf..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
            {{-- TomSelect akan mengisi ini via AJAX atau data inisial --}}
        </select>
    </div>
    <div class="md:col-span-2">
        <label for="subject_group_id" class="block text-sm font-medium text-gray-700">Kelompok Mapel</label>
        <select name="subject_group_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
            <option value="">-- Pilih Kelompok --</option>
            @foreach($subjectGroups as $group)
                <option value="{{ $group->id }}" @selected(old('subject_group_id', $classSubject->subject_group_id) == $group->id)>{{ $group->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-4">
        <label for="teacher_id" class="block text-sm font-medium text-gray-700">Guru Pengampu</label>
        <select name="teacher_id" id="teacher_search" placeholder="Ketik min 3 huruf..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
            {{-- TomSelect akan mengisi ini via AJAX atau data inisial --}}
        </select>
    </div>
    <div class="md:col-span-1">
        <label for="teacher_hours" class="block text-sm font-medium text-gray-700">Jam Guru</label>
        <input type="number" name="teacher_hours" value="{{ old('teacher_hours', $classSubject->teacher_hours) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
    </div>
    <div class="md:col-span-1">
        <label for="total_hours" class="block text-sm font-medium text-gray-700">Jam Total</label>
        <input type="number" name="total_hours" value="{{ old('total_hours', $classSubject->total_hours) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
    </div>
</div>