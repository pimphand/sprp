<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Master Mata Pelajaran</h2></x-slot>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Tambah Mapel Baru</h3>
                <form action="{{ route('admin.subjects.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Mata Pelajaran</label>
                        <input type="text" name="name" id="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700">Kode (Opsional)</label>
                        <input type="text" name="code" id="code" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="e.g., MTK">
                    </div>
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
                </form>
            </div>
        </div>
        <div class="md:col-span-2">
            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Daftar Master Mapel</h3>
                @includeWhen(session('success'), 'layouts.partials.flash', ['message' => session('success'), 'type' => 'success'])
                @includeWhen(session('error'), 'layouts.partials.flash', ['message' => session('error'), 'type' => 'error'])
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium">Nama Mata Pelajaran</th>
                                <th class="px-4 py-2 text-left text-sm font-medium">Kode</th>
                                <th class="px-4 py-2 text-left text-sm font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($subjects as $subject)
                                <tr>
                                    <td class="px-4 py-2">{{ $subject->name }}</td>
                                    <td class="px-4 py-2">{{ $subject->code }}</td>
                                    <td class="px-4 py-2 text-sm flex gap-2">
                                        <button @click.prevent="" class="text-yellow-600 hover:underline">Edit</button> {{-- Implementasi modal edit --}}
                                        <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" onsubmit="return confirm('Hapus mapel ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada master mata pelajaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $subjects->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>