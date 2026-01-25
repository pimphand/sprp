<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Kelola Kelompok Mata Pelajaran (TA: {{ \App\Models\AcademicYear::find($yearId)->name }})</h2></x-slot>
    
    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <style>.ts-control { border-radius: 0.375rem !important; border-color: #D1D5DB !important; } .ts-dropdown { border-radius: 0.375rem !important; border-color: #D1D5DB !important; }</style>
    @endpush
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Tambah Kelompok Baru</h3>
                <form action="{{ route('admin.subject-groups.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="academic_year_id" value="{{ $yearId }}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Kelompok*</label>
                        <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="e.g., Kelompok A (Umum)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Urutan di Rapor*</label>
                        <input type="number" name="report_order" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="1">
                    </div>
                    @if($requiresMajor)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Untuk Jurusan (Kosongkan = Umum)</label>
                        <select name="major_id" class="tom-select-basic">
                            <option value="">-- Mapel Umum --</option>
                            @foreach($majors as $major)
                                <option value="{{ $major->id }}">{{ $major->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Berlaku untuk Tingkat*</label>
                        <select name="grade_levels[]" multiple placeholder="Pilih tingkat..." class="tom-select-grades" required>
                            @foreach($gradeOptions as $grade)
                                <option value="{{ $grade }}">Tingkat {{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
                </form>
            </div>
        </div>
        <div class="md:col-span-2">
            <div class="bg-white p-6 shadow rounded-lg">
                {{-- ... (Tabel Daftar Kelompok Mapel) ... --}}
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm">Urutan</th>
                                <th class="px-4 py-2 text-left text-sm">Nama Kelompok</th>
                                <th class="px-4 py-2 text-left text-sm">Jurusan</th>
                                <th class="px-4 py-2 text-left text-sm">Tingkat</th>
                                <th class="px-4 py-2 text-left text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($groups as $group)
                                <tr>
                                    <td class="px-4 py-2">{{ $group->report_order }}</td>
                                    <td class="px-4 py-2">{{ $group->name }}</td>
                                    <td class="px-4 py-2">{{ $group->major->name ?? 'UMUM' }}</td>
                                    <td class="px-4 py-2">{{ implode(', ', $group->grade_levels ?? []) }}</td>
                                    <td class="px-4 py-2 text-sm flex gap-2">
                                        {{-- Edit (TODO: Modal) --}}
                                        <form action="{{ route('admin.subject-groups.destroy', $group) }}" method="POST" onsubmit="return confirm('Hapus kelompok ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada kelompok mapel.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        new TomSelect('.tom-select-basic', { allowEmptyOption: true });
        new TomSelect('.tom-select-grades', { plugins: ['remove_button'] });
    </script>
    @endpush
</x-app-layout>