<h3 class="text-lg font-semibold mb-4">Edit Mata Pelajaran di Kelas</h3>
<form id="editClassSubjectForm" 
      action="{{ route('admin.subjects.update', $subject) }}" 
      method="POST"
      data-action-url="{{ route('admin.subjects.update', $subject) }}" {{-- Simpan URL update di sini --}}
      >
    @csrf
    @method('PUT')
    @include('admin.class_subjects.partials._form', [
        'classSubject' => $subject,
        'subjectGroups' => $subjectGroups
    ])
    <div class="mt-6 flex justify-between">
        <button type="button" @click="document.getElementById('editModal').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan Perubahan</button>
    </div>
</form>

<script>
    // Inisialisasi TomSelect untuk form Edit
    // Hancurkan instance lama jika ada
    if (document.querySelector('#subject_search').tomselect) document.querySelector('#subject_search').tomselect.destroy();
    if (document.querySelector('#teacher_search').tomselect) document.querySelector('#teacher_search').tomselect.destroy();
    
    initializeTomSelect('#subject_search', '{{ route("api.subjects.search") }}', @json($subjectInitial));
    initializeTomSelect('#teacher_search', '{{ route("api.teachers.search") }}', @json($teacherInitial));
    
    // Logika untuk submit form modal via AJAX (jika Anda mau)
    // ...
</script>