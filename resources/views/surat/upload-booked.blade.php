<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Upload Dokumen Surat (Booked)</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6 px-4">
        <form action="{{ route('surat.upload-booked.store', $letter->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <div class="border-b pb-4 mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Detail Surat</h3>
                    <div class="grid grid-cols-2 gap-4 mt-2 text-sm">
                        <div>
                            <span class="text-gray-500 block">Nomor Surat:</span>
                            <span class="font-mono font-bold">{{ $letter->number }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block">Perihal:</span>
                            <span class="font-semibold">{{ $letter->subject }}</span>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-sm text-gray-700 mb-2">File PDF Surat</label>
                    <div class="p-4 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 text-center">
                        <input type="file" name="uploaded_file" accept="application/pdf" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                        <p class="text-xs text-gray-500 mt-2">Pastikan file PDF sudah memiliki Nomor Surat yang diketik sesuai nomor di atas.</p>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-sm text-gray-700 mb-2">Jenis Tanda Tangan</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="border p-3 rounded-lg cursor-pointer hover:bg-blue-50 transition">
                            <input type="radio" name="signature_type" value="tte" checked>
                            <span class="font-bold block">TTE Lokal (QR)</span>
                            <span class="text-xs text-gray-500">Sistem akan menempelkan QR Code tanda tangan di posisi yang ditentukan.</span>
                        </label>
                        <label class="border p-3 rounded-lg cursor-pointer hover:bg-blue-50 transition">
                            <input type="radio" name="signature_type" value="wet">
                            <span class="font-bold block">Tanda Tangan Basah</span>
                            <span class="text-xs text-gray-500">Area tanda tangan dibiarkan kosong di PDF untuk dicap basah. Validasi tetap aktif via footer.</span>
                        </label>
                        <label class="border p-3 rounded-lg cursor-pointer hover:bg-blue-50 transition">
                            <input type="radio" name="signature_type" value="certified">
                            <span class="font-bold block">TTE Eksternal</span>
                            <span class="text-xs text-gray-500">Sama seperti TTE Lokal, tapi nanti diganti file tersertifikasi (BSrE/Privy).</span>
                        </label>
                    </div>
                </div>

                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <h4 class="font-bold text-blue-800 mb-2 text-sm">Pengaturan Posisi Tanda Tangan</h4>
                    <p class="text-xs text-blue-600 mb-4">Tentukan dimana sistem harus menempelkan QR Code (untuk TTE) atau mengetahui posisi blok tanda tangan.</p>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Halaman Ke-</label>
                            <input type="number" name="sig_page" value="1" min="1" class="w-full border rounded text-sm p-2">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Posisi X (dari Kiri mm)</label>
                            <input type="number" name="sig_x" value="130" class="w-full border rounded text-sm p-2">
                            <span class="text-[10px] text-gray-400">Contoh: 130mm (Kanan)</span>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600">Posisi Y (dari Atas mm)</label>
                            <input type="number" name="sig_y" value="200" class="w-full border rounded text-sm p-2">
                            <span class="text-[10px] text-gray-400">Contoh: 200mm (Bawah)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('surat.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-bold">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold shadow hover:bg-blue-700">Simpan & Ajukan</button>
            </div>
        </form>
    </div>
</x-app-layout>