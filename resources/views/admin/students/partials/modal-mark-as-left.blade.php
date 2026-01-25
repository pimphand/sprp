{{-- Modal untuk Tandai Siswa Keluar --}}
<div id="markAsLeftModal" class="fixed inset-0 z-50 hidden">
  {{-- backdrop --}}
  <div class="absolute inset-0 bg-gray-600/50"></div>

  {{-- kotak modal --}}
  <div id="markAsLeftDialog"
       class="relative mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
    <div class="mt-3 text-center">
      <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalTitle">
        Tandai Siswa Keluar
      </h3>

      <div class="mt-2 px-7 py-3">
        <p class="text-sm text-gray-500 mb-4">
          Anda akan mengubah status siswa ini menjadi <b>Keluar</b>.
          Semua tagihan yang belum lunas setelah tanggal keluar akan dihapus.
        </p>

        <form id="markAsLeftForm" method="POST" action="">
          @csrf

          <div class="text-left space-y-4">
            {{-- Alasan Keluar --}}
            <div>
              <label for="alasan_keluar" class="block text-sm font-medium text-gray-700">
                Alasan Keluar
              </label>
              <select name="alasan_keluar" id="alasan_keluar"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                <option value="pindah">Pindah</option>
                <option value="keluar">Keluar (berhenti sendiri)</option>
                <option value="dikeluarkan">Dikeluarkan</option>
                <option value="meninggal_dunia">Meninggal Dunia</option>
                <option value="hilang">Hilang / tidak diketahui</option>
                <option value="lainnya">Lainnya</option>
              </select>
            </div>

            {{-- Tanggal Keluar --}}
            <div>
              <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700">
                Tanggal Keluar
              </label>
              <input type="date" name="tanggal_keluar" id="tanggal_keluar"
                     class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            </div>

            {{-- KHUSUS PINDAH: sekolah tujuan --}}
            <div id="pindahFields" class="space-y-3">
              <div>
                <label for="tujuan_nama_sekolah" class="block text-sm font-medium text-gray-700">
                  Nama Sekolah Tujuan
                </label>
                <input type="text" name="tujuan_nama_sekolah" id="tujuan_nama_sekolah"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                       placeholder="Contoh: SMK Santana 2">
              </div>

              <div>
                <label for="tujuan_alamat_sekolah" class="block text-sm font-medium text-gray-700">
                  Alamat Sekolah Tujuan
                </label>
                <textarea name="tujuan_alamat_sekolah" id="tujuan_alamat_sekolah" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                          placeholder="Jl. ..."></textarea>
              </div>

              <p class="text-xs text-gray-500">
                Untuk alasan <b>Pindah</b>, akan dibuat <b>key khusus</b> yang dicantumkan di surat pindah.
                Sekolah tujuan dapat memakai key tersebut untuk menarik data siswa via API.
              </p>
            </div>

            {{-- KHUSUS: keluar / dikeluarkan / lainnya --}}
            <div id="extraReasonFields" class="space-y-2 hidden">
              <div class="mt-3">
                  <label for="exit_note" class="block text-sm font-medium text-gray-700">
                      Keterangan Alasan
                  </label>
                  <textarea
                      id="exit_note"
                      name="exit_note"
                      rows="3"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm"
                      placeholder="Contoh: Mengundurkan diri karena ikut orang tua pindah tugas, dll.">{{ old('exit_note') }}</textarea>
                  <p class="mt-1 text-xs text-gray-500">
                      Diisi untuk alasan <strong>Keluar</strong>, <strong>Dikeluarkan</strong>, atau <strong>Lainnya</strong>.
                  </p>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="items-center px-4 py-3">
        {{-- Simpan --}}
        <button id="submitModal"
                type="button"
                onclick="document.getElementById('markAsLeftForm').submit();"
                class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
          Simpan dan Proses
        </button>

        {{-- Batal --}}
        <button id="closeModal"
                type="button"
                onclick="closeModal()"
                class="mt-2 px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300">
          Batal
        </button>
      </div>
    </div>
  </div>
</div>
