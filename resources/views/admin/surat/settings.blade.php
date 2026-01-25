<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Pengaturan Surat Menyurat</h2>
            @if(!$is_active_year)
                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold border border-yellow-200">
                    Mode Baca Saja (Arsip Tahun Lalu)
                </span>
            @endif
        </div>
    </x-slot>

    <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        
        {{-- ==================================================== --}}
        {{-- BAGIAN 1: MANAJEMEN DIVISI (KIRI) --}}
        {{-- ==================================================== --}}
        <div class="space-y-6">
            <div class="bg-white p-4 rounded shadow border-t-4 border-blue-500">
                <h3 class="font-bold text-lg mb-4 text-gray-800">Manajemen Divisi</h3>
                
                {{-- HANYA TAMPILKAN FORM JIKA TAHUN AKTIF --}}
                @if($is_active_year)
                <form method="post" action="{{ route('admin.surat.divisions.store') }}" class="space-y-3 mb-6 bg-gray-50 p-3 rounded">
                    @csrf
                    <div>
                        <label class="block mb-1 text-sm font-medium">Nama Divisi</label>
                        <input name="name" class="border rounded px-3 py-2 w-full text-sm" required placeholder="Contoh: Tata Usaha">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">Kode (untuk nomor surat)</label>
                        <input name="code" class="border rounded px-3 py-2 w-full text-sm" required placeholder="Contoh: TU">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded w-full">
                        + Tambah Divisi
                    </button>
                </form>
                @endif

                {{-- Tabel List Divisi --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 text-left">Divisi</th>
                                <th class="p-2">Kode</th>
                                <th class="p-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($divs as $d)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="p-2">{{ $d->name }}</td>
                                    <td class="p-2 text-center font-mono">{{ $d->code }}</td>
                                    <td class="p-2 text-center space-x-1">
                                        <a href="{{ route('admin.surat.divisions.users', $d) }}" class="inline-block bg-sky-100 text-sky-700 hover:bg-sky-200 px-2 py-1 rounded text-xs font-medium" title="Atur Anggota">
                                            Anggota
                                        </a>
                                        
                                        {{-- HANYA TAMPILKAN LOGIKA HAPUS JIKA TAHUN AKTIF --}}
                                        @if($is_active_year)
                                            @if (isset($divisionDependencies[$d->id]) && $divisionDependencies[$d->id])
                                                <span class="inline-block text-gray-400 cursor-help" title="Tidak bisa dihapus (sedang digunakan)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            @else
                                                <form action="{{ route('admin.surat.divisions.destroy',$d) }}" method="post" class="inline" onsubmit="return confirm('Hapus divisi {{ $d->name }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-lg leading-none px-1">&times;</button>
                                                </form>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if($divs->isEmpty())
                                <tr><td colspan="3" class="p-3 text-center text-gray-500 text-xs">Belum ada divisi.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ==================================================== --}}
        {{-- BAGIAN 2: MANAJEMEN PENOMORAN (KANAN) --}}
        {{-- ==================================================== --}}
        <div class="space-y-6">
            <div class="bg-white p-4 rounded shadow border-t-4 border-indigo-500">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg text-gray-800">Format Penomoran</h3>
                    @if($is_active_year)
                        <button id="btnCancelEdit" type="button" class="hidden text-xs bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded">Batal Edit</button>
                    @endif
                </div>

                {{-- Form Penomoran (HANYA TAMPIL JIKA TAHUN AKTIF) --}}
                @if($is_active_year)
                <form id="sequenceForm" method="post" action="{{ route('admin.surat.sequences.store') }}" class="space-y-3 mb-6 bg-indigo-50 p-3 rounded">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    
                    {{-- Input Hidden Tahun Ajaran (Mengambil dari session) --}}
                    <input type="hidden" name="academic_year_id" id="formAcademicYear" value="{{ session('selected_academic_year_id') }}">

                    <div class="grid grid-cols-1 gap-3">
                        <div>
                            <label class="block mb-1 text-xs font-medium">Divisi</label>
                            <select name="letter_division_id" id="formDivision" class="border rounded px-2 py-1.5 w-full text-sm">
                                <option value="">Umum (Tanpa Divisi)</option>
                                @foreach($divs as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1 text-xs font-medium">Format Nomor</label>
                        <input name="format" id="formFormat" class="border rounded px-3 py-2 w-full font-mono text-sm" value="{DIV}/{NNN}/{ROMAN_MONTH}/{YEAR}" required>
                        <div class="text-[10px] text-gray-500 mt-1">
                            Variabel: {DIV}, {NNN}, {ROMAN_MONTH}, {MONTH}, {YEAR}
                        </div>
                    </div>

                    <button type="submit" id="btnSaveSequence" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded w-full">
                        Simpan Format
                    </button>
                </form>
                @else
                    <div class="bg-gray-50 p-3 rounded mb-6 text-center text-sm text-gray-500 italic">
                        Pengaturan format penomoran dikunci karena bukan Tahun Ajaran Aktif.
                    </div>
                @endif

                {{-- List Format --}}
                <form id="deleteSequenceForm" method="POST" class="hidden">@csrf @method('DELETE')</form>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 text-left">Divisi</th>
                                <th class="p-2 text-left">Format</th>
                                <th class="p-2 text-center">No. Akhir</th>
                                <th class="p-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($seqs as $s)
                                <tr class="border-t hover:bg-indigo-50 transition-colors sequence-row @if($is_active_year) cursor-pointer @endif"
                                    @if($is_active_year) onclick="editSequence(this)" @endif
                                    data-id="{{ $s->id }}"
                                    data-division-id="{{ $s->letter_division_id }}"
                                    data-format="{{ $s->format }}"
                                    data-current-number="{{ $s->current_number }}">
                                    
                                    <td class="p-2">{{ $s->letterDivision->name ?? 'Umum' }}</td>
                                    <td class="p-2 font-mono text-xs">{{ $s->format }}</td>
                                    <td class="p-2 text-center">{{ $s->current_number }}</td>
                                    <td class="p-2 text-right">
                                        @if($is_active_year)
                                            @if($s->current_number == 0)
                                                <button type="button" onclick="deleteSequence(event, '{{ $s->id }}')" class="text-red-600 hover:text-red-800 font-bold px-1" title="Hapus">&times;</button>
                                            @else
                                                <span class="text-gray-300 text-xs" title="Sudah digunakan">&#128274;</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-3 text-center text-gray-500 text-xs">Belum ada format penomoran untuk tahun ajaran ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if($is_active_year)
                        <p class="text-xs text-gray-400 mt-2 italic">*Klik baris untuk mengedit format.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

@push('scripts')
@if($is_active_year)
<script>
    // Logic untuk Penomoran (Sequence) - Hanya aktif jika tahun aktif
    const seqForm = document.getElementById('sequenceForm');
    const formDivision = document.getElementById('formDivision');
    // formAcademicYear sudah di-hardcode value-nya via PHP blade, jadi tidak perlu dimanipulasi JS
    const formFormat = document.getElementById('formFormat');
    const btnSaveSequence = document.getElementById('btnSaveSequence');
    const btnCancelEdit = document.getElementById('btnCancelEdit');
    const deleteSequenceForm = document.getElementById('deleteSequenceForm');
    const defaultFormat = '{DIV}/{NNN}/{ROMAN_MONTH}/{YEAR}';

    function editSequence(row) {
        // Highlight row
        document.querySelectorAll('.sequence-row').forEach(r => r.classList.remove('bg-indigo-100', 'font-semibold'));
        row.classList.add('bg-indigo-100', 'font-semibold');

        // Cek apakah sudah digunakan
        const currentNumber = parseInt(row.dataset.currentNumber);
        const isUsed = currentNumber > 0;

        if(isUsed) {
            alert('Format ini sudah digunakan (nomor berjalan) dan tidak dapat diedit lagi.');
            resetSequenceForm();
            return;
        }

        // Populate Form
        formDivision.value = row.dataset.divisionId || '';
        formFormat.value = row.dataset.format;
        
        btnSaveSequence.textContent = 'Update Format';
        btnCancelEdit.classList.remove('hidden');
        
        // Scroll to top of form slightly
        seqForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function deleteSequence(e, id) {
        e.stopPropagation(); // Prevent triggering edit
        if(confirm('Hapus format penomoran ini?')) {
            deleteSequenceForm.action = `{{ url('admin/surat/penomoran') }}/${id}`;
            deleteSequenceForm.submit();
        }
    }

    function resetSequenceForm() {
        seqForm.reset();
        formFormat.value = defaultFormat;
        formDivision.value = "";
        btnSaveSequence.textContent = 'Simpan Format';
        btnCancelEdit.classList.add('hidden');
        document.querySelectorAll('.sequence-row').forEach(r => r.classList.remove('bg-indigo-100', 'font-semibold'));
    }

    btnCancelEdit.addEventListener('click', resetSequenceForm);
</script>
@endif
@endpush
</x-app-layout>