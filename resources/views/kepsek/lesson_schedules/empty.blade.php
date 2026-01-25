<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Jadwal Pelajaran (Kepsek)</h2>
  </x-slot>

  <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded my-4">
    <div class="font-semibold text-yellow-800">Belum ada jadwal aktif.</div>
    <div class="text-yellow-700 text-sm">
      Jadwal yang dapat ditampilkan hanya yang <b>status = published</b> dan berada pada <b>periode aktif</b>.
      Silakan hubungi admin/kurikulum untuk mempublikasikan jadwal yang berlaku.
    </div>
  </div>
</x-app-layout>