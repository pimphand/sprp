{{-- resources/views/surat/partials/modal-upload-signed.blade.php --}}
<div id="modalUploadSigned"
     class="fixed inset-0 bg-black/50 hidden z-50 items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="flex justify-between items-center px-4 py-2 border-b">
            <h3 class="text-sm font-semibold">Upload PDF TTE Tersertifikasi</h3>
            <button type="button"
                    onclick="closeUploadSignedModal()"
                    class="text-gray-400 hover:text-gray-700 text-xl leading-none">
                &times;
            </button>
        </div>
        <form id="formUploadSigned"
              method="POST"
              enctype="multipart/form-data"
              class="px-4 py-3 space-y-3">
            @csrf
            <p class="text-xs text-gray-600">
                Surat: <span id="uploadSignedSubject" class="font-semibold"></span>
            </p>

            <div class="space-y-1">
                <label class="text-xs font-medium text-gray-700">
                    Pilih file PDF yang sudah ditandatangani oleh penyedia TTE (PSrE)
                </label>
                <input type="file"
                       name="signed_file"
                       accept="application/pdf"
                       required
                       class="block w-full text-xs text-gray-700 border border-gray-300 rounded px-2 py-1.5">
            </div>

            <p class="text-[10px] text-gray-500">
                File ini akan disimpan sebagai arsip resmi dan digunakan pada halaman validasi dokumen.
            </p>

            <div class="flex justify-end gap-2 pt-2 border-t mt-2">
                <button type="button"
                        onclick="closeUploadSignedModal()"
                        class="px-3 py-1.5 text-xs rounded border border-gray-300 text-gray-600 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-3 py-1.5 text-xs rounded bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Upload
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openUploadSignedModal(url, subject) {
    const form = document.getElementById('formUploadSigned');
    form.action = url;
    document.getElementById('uploadSignedSubject').textContent = subject || '-';
    document.getElementById('modalUploadSigned').classList.remove('hidden');
    document.getElementById('modalUploadSigned').classList.add('flex');
}

function closeUploadSignedModal() {
    const modal = document.getElementById('modalUploadSigned');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
