{{-- resources/views/walikelas/home_visits/_form.blade.php --}}
{{-- Variabel $visit diharapkan dari parent view --}}
<div class="space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="visit_date" class="block text-sm font-medium text-gray-700">Tanggal Visitasi <span class="text-red-600">*</span></label>
            <input type="date" name="visit_date" id="visit_date" value="{{ old('visit_date', optional($visit->visit_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
            @error('visit_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>
    </div>
    <div>
        <label for="reason" class="block text-sm font-medium text-gray-700">Alasan Visitasi <span class="text-red-600">*</span></label>
        <textarea name="reason" id="reason" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">{{ old('reason', $visit->reason) }}</textarea>
        <p class="mt-1 text-xs text-gray-500">Jelaskan terkait masalah apa atau kehadiran tanggal berapa.</p>
        @error('reason') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
     <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="received_by_name" class="block text-sm font-medium text-gray-700">Diterima oleh <span class="text-red-600">*</span></label>
            <input type="text" name="received_by_name" id="received_by_name" value="{{ old('received_by_name', $visit->received_by_name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
            @error('received_by_name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="received_by_relation" class="block text-sm font-medium text-gray-700">Hubungan dengan Siswa <span class="text-red-600">*</span></label>
            <input type="text" name="received_by_relation" id="received_by_relation" value="{{ old('received_by_relation', $visit->received_by_relation) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm" placeholder="Orang Tua/Wali/Kakak/Bibi/dll.">
            @error('received_by_relation') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>
    </div>
    <div>
        <label for="visit_result" class="block text-sm font-medium text-gray-700">Hasil Visitasi <span class="text-red-600">*</span></label>
        <textarea name="visit_result" id="visit_result" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">{{ old('visit_result', $visit->visit_result) }}</textarea>
        @error('visit_result') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="photo" class="block text-sm font-medium text-gray-700">Foto Selfie dengan Penerima (Opsional)</label>
        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        @if($visit->photo_path)
        <div class="mt-2 text-xs text-gray-500">File saat ini: <a href="{{ Storage::disk('public')->url($visit->photo_path) }}" target="_blank" class="text-blue-600 hover:underline">Lihat Foto</a>. Unggah file baru untuk mengganti.</div>
        @endif
        @error('photo') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="visit_sheet" class="block text-sm font-medium text-gray-700">Upload Lembar Visitasi Bertandatangan (Opsional)</label>
        <input type="file" name="visit_sheet" id="visit_sheet" accept=".pdf,image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        @if($visit->visit_sheet_path)
        <div class="mt-2 text-xs text-gray-500">File saat ini: <a href="{{ route('walikelas.visits.download.sheet', $visit->id) }}" class="text-blue-600 hover:underline">Download Lembar Visitasi</a>. Unggah file baru untuk mengganti.</div>
        @endif
        @error('visit_sheet') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
</div>