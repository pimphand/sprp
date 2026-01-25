{{-- resources/views/admin/backups/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Backup & Restore Data</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-800">
                Backup dan restore akan mempengaruhi seluruh data sekolah. Pastikan dilakukan oleh admin.
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Buat Backup</h3>
                    <form method="POST" action="{{ route('admin.backups.store') }}" class="space-y-4">
                        @csrf
                        <label class="flex items-center gap-2 text-sm text-gray-700">
                            <input type="checkbox" name="include_storage" value="1" class="rounded border-gray-300">
                            Sertakan file upload (storage/app/public)
                        </label>
                        <div class="text-xs text-gray-500">
                            Jika dicentang, ukuran backup akan lebih besar.
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                            Buat Backup
                        </button>
                    </form>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Restore Data</h3>
                    <form method="POST" action="{{ route('admin.backups.restore') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pilih file backup (.zip atau .sql)</label>
                            <input type="file" name="backup_file" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        @if(!empty($files))
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Atau pilih backup yang sudah ada</label>
                                <select name="backup_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">-- Pilih file --</option>
                                    @foreach($files as $file)
                                        <option value="{{ $file['name'] }}">{{ $file['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="space-y-2">
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="restore_storage" value="1" class="rounded border-gray-300">
                                Pulihkan file upload dari backup (jika ada)
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="purge_storage" value="1" class="rounded border-gray-300">
                                Hapus file upload lama sebelum restore
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ketik RESTORE untuk konfirmasi</label>
                            <input type="text" name="confirm_text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="RESTORE" required>
                        </div>

                        <button type="submit" class="bg-rose-600 text-white px-4 py-2 rounded-md hover:bg-rose-700">
                            Restore Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Daftar Backup</h3>
                @php
                    $formatSize = function ($bytes) {
                        if ($bytes === null) {
                            return '-';
                        }
                        $units = ['B', 'KB', 'MB', 'GB'];
                        $size = (float) $bytes;
                        $unit = 0;
                        while ($size >= 1024 && $unit < count($units) - 1) {
                            $size /= 1024;
                            $unit++;
                        }
                        return number_format($size, 2) . ' ' . $units[$unit];
                    };
                @endphp

                @if(empty($files))
                    <div class="text-sm text-gray-500">Belum ada file backup.</div>
                @else
                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">File</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Ukuran</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Waktu</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($files as $file)
                                    <tr>
                                        <td class="px-4 py-2">{{ $file['name'] }}</td>
                                        <td class="px-4 py-2">{{ $formatSize($file['size'] ?? null) }}</td>
                                        <td class="px-4 py-2">{{ \Carbon\Carbon::createFromTimestamp($file['last_modified'])->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-2 space-x-2">
                                            <a href="{{ route('admin.backups.download', $file['name']) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded bg-indigo-600 text-white text-xs hover:bg-indigo-700">
                                                Download
                                            </a>
                                            <form method="POST" action="{{ route('admin.backups.destroy', $file['name']) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Hapus file backup ini?')"
                                                        class="inline-flex items-center px-3 py-1.5 rounded bg-gray-100 text-gray-800 text-xs hover:bg-gray-200">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
