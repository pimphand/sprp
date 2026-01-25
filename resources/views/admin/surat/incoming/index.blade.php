<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Arsip Surat Masuk</h2>
            @if(!$is_active_year)
                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold border border-yellow-200">
                    Mode Baca Saja (Arsip Tahun Lalu)
                </span>
            @endif
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        {{-- FORM INPUT SURAT MASUK --}}
        {{-- Hanya tampil jika Tahun Ajaran Aktif --}}
        @if($is_active_year)
            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold text-lg mb-4 border-b pb-2">Input Arsip Baru</h3>
                <form action="{{ route('admin.surat.incoming.store') }}" method="post" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-6">
                    @csrf
                    {{-- Kolom Kiri --}}
                    <div class="space-y-4">
                        <div>
                            <label class="block mb-1 font-medium">Dari (Pengirim)</label>
                            <input name="from_name" class="border rounded px-3 py-2 w-full text-sm" required>
                        </div>
                        <div>
                            <label class="block mb-1 font-medium">Nomor Surat (dari pengirim)</label>
                            <input name="external_number" class="border rounded px-3 py-2 w-full text-sm">
                        </div>
                        <div>
                            <label class="block mb-1 font-medium">Perihal</label>
                            <input name="subject" class="border rounded px-3 py-2 w-full text-sm" required>
                        </div>
                    </div>
                    {{-- Kolom Kanan --}}
                    <div class="space-y-4">
                         <div>
                            <label class="block mb-1 font-medium">Tanggal Diterima</label>
                            <input name="received_date" type="date" class="border rounded px-3 py-2 w-full text-sm">
                        </div>
                        <div>
                            <label class="block mb-1 font-medium">Divisi Tujuan</label>
                            <select name="letter_division_id" class="border rounded px-3 py-2 w-full text-sm">
                                <option value="">Umum</option>
                                @foreach($divs as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1 font-medium">Upload Scan (PDF/JPG/PNG, ≤5MB)</label>
                            <input type="file" name="scan">
                        </div>
                    </div>
                    <div class="md:col-span-2 pt-4 border-t mt-2">
                        <button class="btn btn-primary px-4 py-2">Simpan Arsip</button>
                    </div>
                </form>
            </div>
        @endif

        {{-- DAFTAR ARSIP SURAT MASUK --}}
        <div class="bg-white p-4 rounded shadow">
            {{-- HEADER STICKY --}}
            <div class="sticky top-0 z-10 bg-white border-b py-2 pb-1 -mx-4 px-4 mb-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <form id="filterForm" method="GET" class="flex gap-2 items-center">
                        <input id="searchInput" type="text" name="s" value="{{ $searchQuery ?? '' }}" placeholder="Cari perihal, pengirim..." class="rounded border-gray-300 text-sm">
                        <select name="division_id" id="divisionSelect" class="rounded border-gray-300 text-sm">
                            <option value="">Semua Divisi</option>
                            @foreach($divs as $div)
                                <option value="{{ $div->id }}" @selected(($divisionId ?? null) == $div->id)>{{ $div->name }}</option>
                            @endforeach
                        </select>
                    </form>

                    {{-- Action Bar --}}
                    <div id="actionBar" class="ml-auto inline-flex rounded-md shadow-sm" role="group">
                        <button id="btnView" type="button" class="hidden items-center px-4 py-2 text-sm text-white bg-sky-600 rounded-l-lg hover:bg-sky-700">Lihat Scan</button>
                        
                        {{-- Tombol Edit & Hapus dirender di HTML tapi dikontrol JS --}}
                        <a id="btnEdit" href="#" class="hidden items-center px-4 py-2 text-sm text-white bg-yellow-500 hover:bg-yellow-600 -ml-px">Edit</a>
                        <button id="btnDelete" type="button" class="hidden items-center px-4 py-2 text-sm text-white bg-red-600 rounded-r-md hover:bg-red-700 -ml-px">Hapus</button>
                    </div>
                </div>
            </div>
            
            <form id="deleteForm" method="POST" class="hidden">@csrf @method('DELETE')</form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3 text-left">Tgl. Terima</th>
                            <th class="p-3 text-left">No. Surat</th>
                            <th class="p-3 text-left">Pengirim</th>
                            <th class="p-3 text-left">Tujuan</th>
                            <th class="p-3 text-left">Perihal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $it)
                        <tr class="item-row border-t hover:bg-blue-50 cursor-pointer"
                            data-edit-url="{{ route('admin.surat.incoming.edit', $it) }}"
                            data-delete-url="{{ route('admin.surat.incoming.destroy', $it) }}"
                            data-scan-url="{{ $it->scan_path ? asset('storage/'.$it->scan_path) : '' }}">
                            <td class="p-3">{{ $it->received_date?->format('d/m/Y') }}</td>
                            <td class="p-3">{{ $it->external_number }}</td>
                            <td class="p-3">{{ $it->from_name }}</td>
                            <td class="p-3">{{ $it->division?->name ?? 'Umum' }}</td>
                            <td class="p-3">{{ $it->subject }}</td>
                        </tr>
                        @empty
                        <tr><td class="p-3 text-center" colspan="5">Belum ada arsip surat masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
             <div class="mt-4">{{ $items->withQueryString()->links() }}</div>
        </div>
    </div>

    {{-- MODAL PREVIEW SCAN --}}
    <div id="scanPreviewModal" class="fixed inset-0 bg-black/60 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl h-[90vh] flex flex-col">
            <div class="flex justify-between items-center p-2 border-b">
                <h3 class="font-semibold text-lg ml-2">Preview Dokumen</h3>
                <button onclick="closeScanModal()" class="text-gray-400 hover:text-gray-800 text-2xl w-8 h-8">&times;</button>
            </div>
            <div class="flex-grow p-2"><iframe id="scanFrame" src="" class="w-full h-full border-0"></iframe></div>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedRow = null;
    const rows = document.querySelectorAll('.item-row');
    const btnView = document.getElementById('btnView');
    const btnEdit = document.getElementById('btnEdit');
    const btnDelete = document.getElementById('btnDelete');
    const deleteForm = document.getElementById('deleteForm');
    
    const isAdminSurat = @json(auth()->user()->can('surat.full'));
    // Variabel ini dikirim dari Controller
    const isActiveYear = @json($is_active_year);

    const resetButtons = () => {
        [btnView, btnEdit, btnDelete].forEach(btn => btn.classList.add('hidden'));
    };

    rows.forEach(row => {
        row.addEventListener('click', () => {
            document.querySelectorAll('.item-row').forEach(r => r.classList.remove('bg-blue-100', 'font-semibold'));
            if (selectedRow === row) {
                selectedRow = null;
                resetButtons();
                return;
            }
            selectedRow = row;
            selectedRow.classList.add('bg-blue-100', 'font-semibold');
            
            resetButtons();
            const scanUrl = selectedRow.dataset.scanUrl;

            if (scanUrl) {
                btnView.classList.remove('hidden');
            }

            // --- LOGIKA PENTING: Hanya tampil tombol Edit/Hapus jika Tahun Aktif ---
            if (isActiveYear && isAdminSurat) {
                btnEdit.classList.remove('hidden');
                btnEdit.href = selectedRow.dataset.editUrl;
                
                btnDelete.classList.remove('hidden');
                // Perbaiki style border-radius jika btnView tidak muncul
                if (!scanUrl) {
                     btnEdit.classList.remove('-ml-px');
                     btnEdit.classList.add('rounded-l-lg');
                } else {
                     btnEdit.classList.add('-ml-px');
                     btnEdit.classList.remove('rounded-l-lg');
                }
            }
        });
    });

    btnView.addEventListener('click', () => {
        if (selectedRow) {
            const url = selectedRow.dataset.scanUrl;
            if (url) {
                scanFrame.src = url;
                scanPreviewModal.classList.remove('hidden');
            }
        }
    });

    btnDelete.addEventListener('click', () => {
        if (selectedRow && confirm('Anda yakin ingin menghapus arsip surat ini?')) {
            deleteForm.action = selectedRow.dataset.deleteUrl;
            deleteForm.submit();
        }
    });

    // Filter otomatis
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const divisionSelect = document.getElementById('divisionSelect');
    let debounceTimer;
    const submitFilter = () => filterForm.submit();
    divisionSelect.addEventListener('change', submitFilter);
    searchInput.addEventListener('keyup', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(submitFilter, 500);
    });

    resetButtons();
});

function closeScanModal() {
    document.getElementById('scanFrame').src = '';
    document.getElementById('scanPreviewModal').classList.add('hidden');
}
</script>
@endpush
</x-app-layout>