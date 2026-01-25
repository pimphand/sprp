{{-- resources/views/walikelas/cases/_form.blade.php --}}
{{-- Variabel $case diharapkan dari parent view --}}
<div class="space-y-4">
    <div>
        <label for="case_date" class="block text-sm font-medium text-gray-700">Tanggal Kejadian <span class="text-red-600">*</span></label>
        <input type="date" name="case_date" id="case_date" value="{{ old('case_date', optional($case->case_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        @error('case_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi Masalah/Kasus <span class="text-red-600">*</span></label>
        <textarea name="description" id="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description', $case->description) }}</textarea>
        @error('description') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="handling_steps" class="block text-sm font-medium text-gray-700">Langkah Penanganan (Opsional)</label>
        <textarea name="handling_steps" id="handling_steps" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('handling_steps', $case->handling_steps) }}</textarea>
        @error('handling_steps') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="decision" class="block text-sm font-medium text-gray-700">Keputusan/Hasil (Opsional)</label>
        <textarea name="decision" id="decision" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('decision', $case->decision) }}</textarea>
        @error('decision') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="agreement_letter" class="block text-sm font-medium text-gray-700">Upload Surat Perjanjian (Opsional)</label>
        <input type="file" name="agreement_letter" id="agreement_letter" accept=".pdf,image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        @if(isset($case) && $case->agreement_letter_path)
        <div class="mt-2 text-xs text-gray-500">File saat ini: <a href="{{ route('walikelas.cases.download.agreement', $case->id) }}" class="text-blue-600 hover:underline">Download Surat</a>. Unggah file baru untuk mengganti.</div>
        @endif
        @error('agreement_letter') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>
</div>