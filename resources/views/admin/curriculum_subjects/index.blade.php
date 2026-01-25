<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Struktur Kurikulum (TA: {{ \App\Models\AcademicYear::find($yearId)->name }})
        </h2>
    </x-slot>

    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <style>.ts-control { border-radius: 0.375rem !important; border-color: #D1D5DB !important; } .ts-dropdown { border-radius: 0.375rem !important; border-color: #D1D5DB !important; }</style>
    @endpush

    <div class="space-y-6">
        @includeWhen(session('success'), 'layouts.partials.flash', ['message' => session('success'), 'type' => 'success'])
        @includeWhen(session('error'), 'layouts.partials.flash', ['message' => session('error'), 'type' => 'error'])
        @if ($errors->any())<div class="p-4 rounded-md bg-red-50 text-red-700 border border-red-300"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        {{-- Form Tambah Struktur Kurikulum --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
             <h3 class="text-lg font-semibold mb-4">Tambahkan Mapel ke Struktur Kurikulum</h3>
             <form action="{{ route('admin.curriculum.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mata Pelajaran*</label>
                        <select name="subject_id" id="subject_search" placeholder="Cari Master Mapel..." required></select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kelompok Mapel*</label>
                        <select name="subject_group_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="">-- Pilih Kelompok --</option>
                            @foreach($subjectGroups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if($requiresMajor)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jurusan (Kosongkan jika Mapel Umum)</label>
                        <select name="major_id" id="major_search" placeholder="Cari Jurusan..."></select>
                    </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tingkat*</label>
                        <select name="grade_levels[]" multiple placeholder="Pilih tingkat..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" id="grade_select" required>
                            @foreach($gradeOptions as $grade)
                                <option value="{{ $grade }}">Tingkat {{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Urutan Rapor*</label>
                        <input type="number" name="default_sort_order" value="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jam Total (Mingguan)</label>
                        <input type="number" name="default_total_hours" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                </div>
                <div class="mt-4 text-right">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        + Tambahkan ke Struktur
                    </button>
                </div>
             </form>
        </div>

        {{-- Daftar Struktur Kurikulum yang Sudah Ada --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Daftar Struktur Kurikulum (TA: {{ \App\Models\AcademicYear::find($yearId)->name }})</h3>
            
            @forelse ($curricula as $groupName => $subjects)
                <h4 class="text-md font-semibold mt-4 mb-2 p-2 bg-gray-100 rounded">{{ $groupName }}</h4>
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-sm">Urutan</th>
                                <th class="px-3 py-2 text-left text-sm">Mata Pelajaran</th>
                                <th class="px-3 py-2 text-left text-sm">Kelompok</th>
                                <th class="px-3 py-2 text-left text-sm">Tingkat</th>
                                <th class="px-3 py-2 text-center text-sm">Jam Total</th>
                                <th class="px-3 py-2 text-center text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($subjects as $cs)
                            <tr>
                                <td class="px-3 py-2">{{ $cs->default_sort_order }}</td>
                                <td class="px-3 py-2">{{ $cs->subject->name }}</td>
                                <td class="px-3 py-2">{{ $cs->subjectGroup->name }}</td>
                                <td class="px-3 py-2">{{ implode(', ', $cs->grade_levels) }}</td>
                                <td class="px-3 py-2 text-center">{{ $cs->default_total_hours }}</td>
                                <td class="px-3 py-2 text-center">
                                    <form action="{{ route('admin.curriculum.destroy', $cs) }}" method="POST" onsubmit="return confirm('Hapus mapel ini dari struktur kurikulum?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Belum ada struktur kurikulum yang dibuat untuk tahun ajaran ini.</p>
            @endforelse
            <div class="mt-6 border-t pt-4">
                 <a href="{{ route('admin.classes.index') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Daftar Kelas</a>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        new TomSelect('#grade_select', { plugins: ['remove_button'] });
        
        new TomSelect('#subject_search', {
            valueField: 'id', labelField: 'text', searchField: 'text', create: false,
            load: function(query, callback) {
                if (query.length < 2) return callback();
                fetch(`{{ route("admin.api.subjects.search") }}?q=${encodeURIComponent(query)}`)
                    .then(response => response.json()).then(json => callback(json.results)).catch(() => callback());
            }
        });

        @if($requiresMajor)
        new TomSelect('#major_search', {
            valueField: 'id', labelField: 'text', searchField: 'text', create: false,
            load: function(query, callback) {
                if (query.length < 2) return callback();
                fetch(`{{ route("admin.api.majors.search") }}?q=${encodeURIComponent(query)}`)
                    .then(response => response.json()).then(json => callback(json.results)).catch(() => callback());
            }
        });
        @endif
    </script>
    @endpush
</x-app-layout>