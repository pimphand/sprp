<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Catatan Kunjungan: {{ $visit->student->full_name }} ({{ $visit->visit_date->isoFormat('D MMM YYYY') }})
        </h2>
    </x-slot>

    <div class="bg-white p-6 shadow sm:rounded-lg">
        <form action="{{ route('walikelas.visits.update', $visit) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('walikelas.home_visits._form', ['visit' => $visit]) 
            <div class="mt-6 flex justify-between items-center border-t pt-4">
                 <a href="{{ route('walikelas.students.visits.show', $visit->student_id) }}" class="text-blue-600 hover:underline">&larr; Kembali ke Detail Kunjungan</a>
                 <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>