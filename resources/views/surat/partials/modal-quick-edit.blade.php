{{-- Modal untuk Edit Cepat Subject & Tujuan --}}
<div id="quickEditModal" class="fixed inset-0 bg-black/40 hidden z-50 flex items-center justify-center">
    <div class="bg-white max-w-lg w-full rounded shadow-lg p-6">
        <h3 class="font-semibold text-lg mb-4">Edit Cepat Data Surat</h3>
        <form id="quickEditForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="space-y-4">
                <div>
                    <label for="editSubject" class="block mb-1 text-sm">Subjek / Perihal</label>
                    <input type="text" name="subject" id="editSubject" required class="w-full border-gray-300 rounded-md">
                </div>
                <div>
                    <label for="editRecipient" class="block mb-1 text-sm">Tujuan Surat</label>
                    <input type="text" name="recipient" id="editRecipient" class="w-full border-gray-300 rounded-md">
                </div>
                <div class="flex gap-2 justify-end pt-4">
                    <button type="button" onclick="closeQuickEditModal()" class="btn px-4 py-2">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const quickEditModal = document.getElementById('quickEditModal');
    const quickEditForm = document.getElementById('quickEditForm');
    const editSubject = document.getElementById('editSubject');
    const editRecipient = document.getElementById('editRecipient');

    function openQuickEditModal(actionUrl, subject, recipient) {
        quickEditForm.action = actionUrl;
        editSubject.value = subject;
        editRecipient.value = recipient || '';
        quickEditModal.classList.remove('hidden');
    }

    function closeQuickEditModal() {
        quickEditModal.classList.add('hidden');
    }
</script>
@endpush