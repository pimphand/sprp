<div class="overflow-x-auto border rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="py-2 px-1 w-8"></th> {{-- Handle Drag --}}
                <th class="py-2 px-3 text-left text-sm">Urutan</th>
                <th class="py-2 px-3 text-left text-sm">Mata Pelajaran</th>
                <th class="py-2 px-3 text-left text-sm">Kelompok</th>
                <th class="py-2 px-3 text-left text-sm">Tingkat</th>
                <th class="py-2 px-3 text-center text-sm">Jam Total</th>
                <th class="py-2 px-3 text-center text-sm">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y" id="{{ $group_id }}">
            @forelse ($subjects as $cs)
            <tr data-id="{{ $cs->id }}">
                <td class="py-2 px-1 text-center text-gray-400 cursor-move drag-handle">⠿</td>
                <td class="py-2 px-3">{{ $cs->sort_order }}</td>
                <td class="py-2 px-3">{{ $cs->subject->name }}</td>
                <td class="py-2 px-3">{{ $cs->subjectGroup->name ?? '-' }}</td>
                <td class="py-2 px-3">{{ implode(', ', $cs->grade_levels) }}</td>
                <td class="py-2 px-3 text-center">{{ $cs->total_hours }}</td>
                <td class="py-2 px-3 text-center text-sm flex gap-2 justify-center">
                    {{-- TODO: Buat logic Alpine untuk 'Edit' --}}
                    <button type="button" class="text-yellow-600 hover:underline">Edit</button>
                    <form action="{{ route('admin.school-subjects.destroy', $cs) }}" method="POST" onsubmit="return confirm('Hapus mapel ini dari struktur?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-3 py-4 text-center text-gray-500">Belum ada mata pelajaran untuk kelompok ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>