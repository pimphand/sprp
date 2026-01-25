<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Informasi Modul</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('lesson-plans.update', $lessonPlan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Judul Modul Ajar</label>
                        <input type="text" name="title" value="{{ $lessonPlan->title }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Ringkasan / Deskripsi</label>
                        <textarea name="summary" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $lessonPlan->summary }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Kriteria Ketuntasan Minimal (KKM)</label>
                        <input type="number" name="minimum_passing_score" min="0" max="100" step="0.1"
                               value="{{ old('minimum_passing_score', $lessonPlan->minimum_passing_score) }}"
                               placeholder="75"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('lesson-plans.show', $lessonPlan->id) }}" class="px-4 py-2 border rounded text-gray-600 hover:bg-gray-50">Batal</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
