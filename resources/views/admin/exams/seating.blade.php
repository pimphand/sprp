<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Pengaturan Ruangan & Kursi Ujian </h2>
    <p class="text-sm text-gray-600">Untuk Acara Ujian: {{ $exam->name }}</p>
  </x-slot>
    @php
     $isEnded = \Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($exam->end_date));
   @endphp
  <div
    x-data="seatingArrangement()"
    x-init="setup($el.dataset)"
    data-ended="{{ $isEnded ? '1' : '0' }}"
    data-filter-url="{{ route('admin.exams.seating', $exam) }}"
    data-save-url="{{ route('admin.exams.seating.autosave', $exam) }}"
    data-csrf="{{ csrf_token() }}"
    data-print-base="{{ route('admin.exams.cards.print', $exam) }}"
    data-download-base="{{ route('admin.exams.seating.download', $exam) }}"
    data-enrollments='@json($enrollments)'
  >
        
<div class="bg-white p-4 shadow-sm sm:rounded-lg mb-6 sticky top-0 z-10">
      <div class="flex flex-wrap justify-between items-center gap-4">
        <a href="{{ route('admin.exams.index') }}"
           class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-md hover:bg-gray-300">
          &larr; Kembali ke Daftar Ujian
        </a>
        @if($isEnded)
  <span class="px-2.5 py-1 rounded-full text-xs bg-yellow-50 text-yellow-800 border border-yellow-200">
    Ujian telah berakhir — denah read-only
  </span>
@endif
        <div class="flex items-center gap-2">
          <label for="class_filter" class="text-sm font-medium">Filter Kelas:</label>
          <select x-model="selectedClass" @change="filterStudents"
                  id="class_filter" class="form-select rounded-md text-sm">
            <option value="">Semua Kelas</option>
            @foreach($classes as $class)
              <option value="{{ $class->id }}">{{ $class->name }}</option>
            @endforeach
          </select>
        </div>

        {{-- Impor denah --}}
        <div x-data="{ showImport: false }" class="relative">
  <button
    @click="if(!ended) showImport = !showImport"
    class="px-4 py-2 text-sm font-semibold rounded-md
            " :class="ended ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-green-600 text-white hover:bg-green-700'"
    :disabled="ended" :aria-disabled="ended"
    :title="ended ? 'Ujian telah berakhir' : ''">
    Impor Denah
  </button>

  {{-- dropdown form hanya tampil jika belum berakhir --}}
  <template x-if="!ended">
    <div x-show="showImport" @click.away="showImport = false" x-cloak
         class="absolute right-0 mt-2 bg-white border p-4 rounded-lg shadow-lg w-72 z-20">
      <form action="{{ route('admin.exams.seating.import', $exam) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label class="block text-sm font-medium mb-2">Unggah File Denah (XLSX, XLS)</label>
        <input type="file" name="seating_file" required
               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        <button type="submit" class="mt-3 w-full px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold">
          Proses Impor
        </button>
        <p class="text-xs mt-2 text-gray-500">
          <a href="{{ route('admin.exams.seating.export_template', $exam) }}"
             class="text-indigo-600 font-bold hover:underline">
            Unduh template yang sudah terisi data siswa di sini.
          </a>
        </p>
      </form>
    </div>
  </template>
</div>

{{-- ▼▼▼ BAGIAN INI DITAMBAHKAN INPUT BARU ▼▼▼ --}}
        <div class="flex flex-wrap items-center gap-2 p-2 border rounded-md">
          <label for="room_download" class="text-sm font-medium">Unduh Denah:</label>
          <select x-model="selectedRoom" id="room_download" class="form-select rounded-md text-sm">
            <template x-for="room in rooms" :key="room">
              <option :value="room" x-text="`Ruang ${room}`"></option>
            </template>
          </select>

            {{-- ▼▼▼ INPUT BARU ▼▼▼ --}}
          <label for="pdf_name_fmt" class="text-sm font-medium ml-2">Tampilkan:</label>
          <select x-model="displayName" id="pdf_name_fmt" class="form-select rounded-md text-sm">
              <option value="nis">NIS/NISN</option>
              <option value="full_name">Nama Lengkap</option>
              <option value="short_name">Nama Disingkat</option>
          </select>
          {{-- ▲▲▲ INPUT BARU ▲▲▲ --}}
          
          {{-- ▼▼▼ INPUT BARU ▼▼▼ --}}
          <label for="pdf_direction" class="text-sm font-medium ml-2">Arah Nomor:</label>
          <select x-model="direction" id="pdf_direction" class="form-select rounded-md text-sm">
              <option value="normal">Normal (Kiri ke Kanan)</option>
              <option value="zigzag">Zigzag/Ular (Kiri-Kanan, Kanan-Kiri)</option>
          </select>
          {{-- ▲▲▲ INPUT BARU ▲▲▲ --}}
          
          <label for="pdf_cols" class="text-sm font-medium ml-2">Kolom Meja:</label>
          <input type="number" x-model.number="tablesPerRow" id="pdf_cols" min="1" max="10"
                 class="form-input rounded-md text-sm w-16">
          
          <label for="pdf_aisle" class="text-sm font-medium">Lorong stlh Kolom:</label>
          <input type="number" x-model.number="aisleAfter" id="pdf_aisle" min="" max="9"
                 class="form-input rounded-md text-sm w-16" placeholder="Kosong">

          {{-- ▼▼▼ INPUT BARU ▼▼▼ --}}
          <label for="pdf_aisle_width" class="text-sm font-medium">Lebar Lorong:</label>
          <select x-model.number="aisleWidth" id="pdf_aisle_width" class="form-select rounded-md text-sm">
              <option value="1.0">Penuh (1x Meja)</option>
              <option value="0.5">Setengah (0.5x)</option>
              <option value="0.3">Kecil (0.3x)</option>
              <option value="0.15">Lebih Kecil (0.15x)</option>
          </select>
          {{-- ▲▲▲ INPUT BARU ▲▲▲ --}}

          <label for="pdf_seats" class="text-sm font-medium">Kursi/Meja:</label>
          <input type="number" x-model.number="seatsPerTable" id="pdf_seats" min="1" max="4"
                 class="form-input rounded-md text-sm w-16">
          
          <label for="pdf_paper" class="text-sm font-medium ml-2">Kertas:</label>
          <select x-model="paperSize" id="pdf_paper" class="form-select rounded-md text-sm">
            <option value="a4">A4</option>
            <option value="a3">A3</option>
            <option value="folio">F4/Folio</option>
          </select>
          
          <label for="pdf_orientation" class="text-sm font-medium">Orientasi:</label>
          <select x-model="paperOrientation" id="pdf_orientation" class="form-select rounded-md text-sm">
            <option value="portrait">Portrait</option>
            <option value="landscape">Landscape</option>
          </select>
          
          <a :href="downloadUrl()"
             :class="selectedRoom ? 'bg-red-600 hover:bg-red-700' : 'bg-red-300 cursor-not-allowed'"
             class="px-4 py-2 text-white text-sm font-semibold rounded-md ml-2">
            Download PDF
          </a>
        </div>
        {{-- ▲▲▲ AKHIR BAGIAN ▲▲▲ --}}
        
        {{-- Cetak Label Kursi (PDF) --}}
        <a href="{{ route('admin.exams.seating.labels_all', $exam) }}"
           class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-md hover:bg-red-700">
          Download Label (Semua Ruang)
        </a>
        
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

      <template x-if="isLoading">
        <p class="text-gray-500 col-span-full text-center">Memuat data siswa...</p>
      </template>

      <template x-if="!isLoading">
        <template x-for="enrollment in students" :key="enrollment.id">
          <div class="border rounded-lg shadow-sm p-3 bg-white">
            <div class="font-bold text-sm" x-text="enrollment.student.full_name"></div>
            <div class="text-xs text-gray-500" x-text="enrollment.student_class?.name || '-'"></div>

            {{-- ▼▼▼ UBAH grid-cols-2 MENJADI grid-cols-3 ▼▼▼ --}}
            <div class="mt-2 grid grid-cols-3 gap-2">
              <input type="text"
                     x-model="enrollment.student.exam_seat_assignment.room_number"
                     @input.debounce.600ms="autosave(
                       enrollment.student_id,
                       enrollment.student.exam_seat_assignment.room_number,
                       enrollment.student.exam_seat_assignment.seat_number,
                       enrollment.student.exam_seat_assignment.session
                     )"
                     placeholder="Ruang" class="form-input text-xs"
                     :disabled="ended" :class="ended ? 'bg-gray-100 cursor-not-allowed' : ''">
               <input type="text"
                     x-model="enrollment.student.exam_seat_assignment.seat_number"
                     @input.debounce.600ms="autosave(
                       enrollment.student_id,
                       enrollment.student.exam_seat_assignment.room_number,
                       enrollment.student.exam_seat_assignment.seat_number,
                       enrollment.student.exam_seat_assignment.session
                     )"
                     placeholder="Kursi" class="form-input text-xs"
                     :disabled="ended" :class="ended ? 'bg-gray-100 cursor-not-allowed' : ''">
               
               {{-- ▼▼▼ INPUT BARU UNTUK SESI ▼▼▼ --}}
               <input type="text"
                     x-model="enrollment.student.exam_seat_assignment.session"
                     @input.debounce.600ms="autosave(
                       enrollment.student_id,
                       enrollment.student.exam_seat_assignment.room_number,
                       enrollment.student.exam_seat_assignment.seat_number,
                       enrollment.student.exam_seat_assignment.session
                     )"
                     placeholder="Sesi" class="form-input text-xs"
                     :disabled="ended" :class="ended ? 'bg-gray-100 cursor-not-allowed' : ''">
               {{-- ▲▲▲ INPUT BARU UNTUK SESI ▲▲▲ --}}
            </div>

            <div class="text-right text-xs mt-1 h-4">
              <span x-show="getStatus(enrollment.student_id) === 'saving'" class="text-gray-400">Menyimpan...</span>
              <span x-show="getStatus(enrollment.student_id) === 'saved'" class="text-green-500">Tersimpan ✓</span>
              <span x-show="getStatus(enrollment.student_id) === 'error'" class="text-red-500">Gagal!</span>
            </div>
          </div>
        </template>
      </template>

    </div>
  </div>

  @push('scripts')
  <script>
    function seatingArrangement() {
      return {
        // state
        students: [],
        selectedClass: '',
        selectedRoom: '',
        isLoading: false,
        saveStatus: {},
        ended: false,
        // ▼▼▼ STATE BARU ▼▼▼
        tablesPerRow: 4,
        seatsPerTable: 2,
        paperSize: 'a4',
        paperOrientation: 'portrait',
        aisleAfter: '',
        aisleWidth: 0.5,
        // ▲▲▲ STATE BARU ▲▲▲
        direction: 'normal',
         displayName: 'nis',
        // config
        filterUrl: '',
        saveUrl: '',
        csrf: '',
        downloadBase: '',

setup(ds) {
          this.filterUrl   = ds.filterUrl;
          this.saveUrl     = ds.saveUrl;
          this.csrf        = ds.csrf;
          this.downloadBase= ds.downloadBase;
          this.ended       = String(ds.ended) === '1';
          let arr = [];
          try { arr = JSON.parse(ds.enrollments || '[]'); } catch (e) { arr = []; }
          this.students = arr.map(e => this.normalize(e));
          this.$nextTick(() => this.ensureSelectedRoom());
          this.$watch('students', () => this.ensureSelectedRoom());
        },

        normalize(e) {
          e = e || {};
          e.student = e.student || {};
          e.student_class = e.student_class || { name: '' };
          e.student.exam_seat_assignment = e.student.exam_seat_assignment || { room_number: '', seat_number: '', session: '' };
          return e;
        },

        get rooms() {
          const set = new Set();
          (this.students || []).forEach(e => {
            const r = e.student?.exam_seat_assignment?.room_number;
            if (r) set.add(String(r));
          });
          return Array.from(set).sort((a,b)=> a.localeCompare(b, 'id', { numeric:true }));
        },

        ensureSelectedRoom() {
          if (!this.selectedRoom && this.rooms.length) this.selectedRoom = this.rooms[0];
          if (this.selectedRoom && !this.rooms.includes(this.selectedRoom)) {
            this.selectedRoom = this.rooms[0] || '';
          }
        },

        // ▼▼▼ UBAH FUNGSI INI ▼▼▼
downloadUrl() {
          if (!this.selectedRoom) return '#';
          try {
            const url = new URL(this.downloadBase, window.location.origin);
            url.searchParams.set('room', this.selectedRoom);
            url.searchParams.set('cols', this.tablesPerRow || 4);
            url.searchParams.set('seats', this.seatsPerTable || 2);
            url.searchParams.set('paper', this.paperSize || 'a4');
            url.searchParams.set('orientation', this.paperOrientation || 'portrait');
            url.searchParams.set('aisle', this.aisleAfter || '');
            url.searchParams.set('aisle_w', this.aisleWidth || 0.5);
            url.searchParams.set('dir', this.direction || 'normal'); // <-- TAMBAHKAN INI
             url.searchParams.set('name_fmt', this.displayName || 'nis');
            return url.toString();
          } catch(e) {
            // fallback
            return this.downloadBase + '?room=' + encodeURIComponent(this.selectedRoom);
          }
        },
        // ▲▲▲ UBAH FUNGSI INI ▲▲▲

        getStatus(id) { return this.saveStatus[id] || ''; },

        async filterStudents() {
          this.isLoading = true;
          try {
            const url = new URL(this.filterUrl, window.location.origin);
            if (this.selectedClass) url.searchParams.set('class_id', this.selectedClass);
            const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            this.students = (data || []).map(e => this.normalize(e));
          } catch (e) {
            alert('Gagal memfilter data.');
          } finally {
            this.isLoading = false;
          }
        },

        // ▼▼▼ UBAH FUNGSI INI ▼▼▼
        async autosave(studentId, room, seat, session) {
      if (this.ended) return; // <— blokir simpan saat ujian berakhir
      this.saveStatus[studentId] = 'saving';
      try {
        const res = await fetch(this.saveUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': this.csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            student_id: studentId,
            room: room || '',
            seat: seat || '',
            session: session || '' // Tambahkan session
          })
        });
        if (!res.ok) throw new Error('network');
        await res.json();
        this.saveStatus[studentId] = 'saved';
        setTimeout(() => { this.saveStatus[studentId] = '' }, 1500);
      } catch (e) {
        this.saveStatus[studentId] = 'error';
      }
        }
        // ▲▲▲ UBAH FUNGSI INI ▲▲▲
      }
    }
  </script>
  @endpush
</x-app-layout>