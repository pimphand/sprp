<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Upload Surat (PDF) – {{ $letter->number ?? 'Nomor belum terbit' }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto py-6">

        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                <strong class="font-bold">Gagal menyimpan!</strong>
                <ul class="list-disc pl-4 mt-1">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded shadow p-5">
            <form action="{{ route('surat.upload-pdf.store', $letter) }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold mb-1">File PDF Surat</h3>
                        <p class="text-xs text-gray-500 mb-2">
                            Unggah dokumen surat dalam format PDF. Setelah berhasil diupload,
                            Anda akan diarahkan ke halaman <span class="font-semibold">Preview Surat</span>
                            untuk mengatur jenis tanda tangan dan mengajukan ke Kepala Sekolah.
                        </p>

                        <input type="file"
                               name="pdf_file"
                               accept="application/pdf"
                               class="block w-full text-sm border rounded px-3 py-2">

                        @if($letter->layout_meta['uploaded_pdf_path'] ?? false)
                            <p class="text-xs text-gray-500 mt-1">
                                File saat ini:
                                <span class="font-mono">
                                    {{ basename($letter->layout_meta['uploaded_pdf_path']) }}
                                </span>
                                (boleh diganti)
                            </p>
                        @endif

                        <p class="text-[11px] text-gray-400 mt-1">
                            * Maksimal 20 MB, hanya file berformat <span class="font-mono">.pdf</span>.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="submit"
                            class="px-4 py-2 rounded bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                        Upload &amp; Tampilkan Preview
                    </button>

                    <a href="{{ route('surat.index') }}"
                       class="px-4 py-2 rounded border border-gray-300 text-sm text-gray-700 hover:bg-gray-100">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
