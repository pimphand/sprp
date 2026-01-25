<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Catatan Kasus Siswa: {{ $case->student->full_name }}
        </h2>
    </x-slot>

    @php
        $caseRoutePrefix = $caseRoutePrefix ?? 'walikelas.cases';
    @endphp
    <div class="bg-white p-6 shadow sm:rounded-lg">
        <form action="{{ route($caseRoutePrefix . '.update', $case) }}" method="POST" enctype="multipart/form-data"> 
            @csrf
            @method('PUT')
            @include('walikelas.cases._form', ['case' => $case]) 
            <div class="mt-6 flex justify-between items-center border-t pt-4">
                 <a href="{{ route($caseRoutePrefix . '.show', $case->student_id) }}" class="text-blue-600 hover:underline">&larr; Kembali ke Detail Siswa</a>
                 <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
