<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl">Pesan Nomor Surat Keluar</h2>
            @if(!$is_active_year)
                 <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold border border-yellow-200">
                    Mode Baca Saja (Arsip)
                </span>
            @endif
        </div>
    </x-slot>

    @if(!$is_active_year)
        {{-- TAMPILAN JIKA BUKAN TAHUN AJARAN AKTIF --}}
        <div class="p-6">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800">
                <p class="font-medium">Fitur Nonaktif</p>
                <p class="text-sm mt-1">Pemesanan nomor surat tidak tersedia untuk Tahun Ajaran Arsip. Silakan kembali ke tahun ajaran aktif untuk melakukan pemesanan.</p>
            </div>
        </div>
    @else
        {{-- TAMPILAN FORM JIKA TAHUN AJARAN AKTIF --}}
        <form action="{{ route('surat.book.process') }}" method="post" class="p-6 space-y-4">
            @csrf
            <div class="bg-white p-4 rounded shadow">
                
                {{-- Dropdown untuk Admin --}}
                @can('surat.full')
                <div class="mb-4">
                    <label for="divisionSelector" class="block mb-1 text-sm font-medium">Tampilkan Nomor Untuk Divisi:</label>
                    <select id="divisionSelector" class="rounded-md border-gray-300 shadow-sm w-full md:w-1/2">
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}">{{ $div->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endcan

                <p class="mb-4 text-sm text-gray-600">Gunakan tombol +/- untuk menambah atau mengurangi baris nomor surat. Centang nomor untuk digunakan, lalu isi kolom perihal.</p>
                
                <div id="booking-rows" class="space-y-3"></div>
                <div class="bg-blue-50 border border-blue-200 p-4 rounded-md mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Tujuan Pemesanan Nomor:</label>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="booking_type" value="upload_pdf" checked class="text-blue-600 focus:ring-blue-500">
                            <div class="text-sm">
                                <span class="font-bold block">Digital (Upload PDF)</span>
                                <span class="text-xs text-gray-500">Saya akan mengupload file PDF surat untuk diproses sistem.</span>
                            </div>
                        </label>
                        
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="booking_type" value="external" class="text-blue-600 focus:ring-blue-500">
                            <div class="text-sm">
                                <span class="font-bold block">Manual / Eksternal (Arsip Saja)</span>
                                <span class="text-xs text-gray-500">Surat dibuat manual (ketik/tulis tangan). Hanya butuh nomor & upload scan arsip.</span>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="flex items-center gap-4 mt-6">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md transition-colors">
                        Pesan Nomor Terpilih
                    </button>
                    
                    <div class="flex items-center gap-1">
                        <button type="button" id="addRow" class="bg-green-500 hover:bg-green-600 text-white rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold transition-colors">+</button>
                        <button type="button" id="removeRow" class="bg-red-500 hover:bg-red-600 text-white rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold transition-colors">-</button>
                    </div>
                </div>
            </div>
        </form>
    @endif 
    {{-- Pastikan @endif ada di sini untuk menutup logika layout --}}

    {{-- Script diletakkan di luar @if/@else agar aman --}}
    @if($is_active_year)
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sequencesData = @json($sequencesData ?? []);
        const container = document.getElementById('booking-rows');
        const addBtn = document.getElementById('addRow');
        const removeBtn = document.getElementById('removeRow');
        const divisionSelector = document.getElementById('divisionSelector');

        // Jika container tidak ada (misal terjadi error render), hentikan script
        if (!container) return;

        // Jika tidak ada selector (untuk non-admin), gunakan divisi pertama yang tersedia
        const defaultDivisionId = divisionSelector ? divisionSelector.value : '{{ $divisions->first()->id ?? '' }}';

        // Objek untuk melacak berapa banyak nomor yang sudah ditambahkan per divisi
        let counters = {};
        // Inisialisasi counter
        if (sequencesData) {
            Object.keys(sequencesData).forEach(id => counters[id] = 0);
        }

        const getSelectedDivisionId = () => divisionSelector ? divisionSelector.value : defaultDivisionId;

        const generateNumber = (sequence, offset) => {
            const n = sequence.current_number + 1 + offset;
            const now = new Date();
            const year = now.getFullYear();
            const month = now.getMonth() + 1;
            const roman = ['','I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][month];
            
            return sequence.format
                .replace('{DIV}', sequence.code)
                .replace('{NNN}', String(n).padStart(3, '0'))
                .replace('{ROMAN_MONTH}', roman)
                .replace('{MONTH}', String(month).padStart(2, '0'))
                .replace('{YEAR}', year);
        };

        const createRow = () => {
            const selectedDivisionId = getSelectedDivisionId();
            if (!selectedDivisionId || !sequencesData || !sequencesData[selectedDivisionId]) {
                if (container.children.length === 0) {
                     container.innerHTML = `<div class="text-sm text-red-600 p-2">Tidak ada format penomoran yang diatur untuk divisi ini pada tahun ajaran aktif.</div>`;
                }
                return;
            }

            // Jika sebelumnya ada pesan error, hapus
            if (container.children.length === 1 && container.firstElementChild.textContent.includes('Tidak ada format')) {
                container.innerHTML = '';
            }

            const sequence = sequencesData[selectedDivisionId];
            const offset = counters[selectedDivisionId];
            const newNumber = generateNumber(sequence, offset);
            const index = Date.now() + Math.floor(Math.random() * 1000); // Random ID

            const rowHtml = `
                <div class="flex items-start gap-4 p-2 border-b" data-division-id="${selectedDivisionId}">
                    <input type="checkbox" name="bookings[${index}][number]" value="${newNumber}" class="mt-1 booking-checkbox">
                    <input type="hidden" name="bookings[${index}][division_id]" value="${sequence.division_id}">
                    <div class="flex-grow">
                        <label class="font-mono font-semibold">${newNumber}</label>
                        <div class="text-xs text-gray-500">${sequence.name}</div>
                        <div class="grid md:grid-cols-2 gap-2 mt-2">
                            <input name="bookings[${index}][subject]" placeholder="Perihal Surat..." class="text-sm border-gray-300 rounded-md w-full subject-input" disabled>
                            <input name="bookings[${index}][recipient]" placeholder="Ditujukan Kepada (opsional)..." class="text-sm border-gray-300 rounded-md w-full" disabled>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', rowHtml);
            counters[selectedDivisionId]++;
        };

        if (divisionSelector) {
            divisionSelector.addEventListener('change', function() {
                container.innerHTML = '';
                if (sequencesData) Object.keys(counters).forEach(id => counters[id] = 0);
                createRow();
            });
        }

        addBtn.addEventListener('click', createRow);

        removeBtn.addEventListener('click', () => {
            if (container.children.length > 0) {
                const lastRow = container.lastElementChild;
                if (lastRow.dataset.divisionId) {
                    const divisionId = lastRow.dataset.divisionId;
                    if (counters[divisionId] > 0) {
                        counters[divisionId]--;
                    }
                    lastRow.remove();
                }
            }
        });

        container.addEventListener('change', function(e) {
            if (e.target.classList.contains('booking-checkbox')) {
                const row = e.target.closest('div.flex');
                const inputs = row.querySelectorAll('.subject-input, input[name*="[recipient]"]');
                
                inputs.forEach(input => {
                    input.disabled = !e.target.checked;
                    if (input.classList.contains('subject-input')) {
                        input.required = e.target.checked;
                    }
                });
            }
        });

        // Buat satu baris saat halaman dimuat
        createRow();
    });
    </script>
    @endpush
    @endif

</x-app-layout>