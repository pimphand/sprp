<div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-6">
  <form @submit.prevent="submitConfig" class="space-y-6">
    {{-- Konfigurasi Hari --}}
    <div>
      <h3 class="font-semibold mb-3">📅 Konfigurasi Hari, Istirahat & Kegiatan</h3>
      <div class="grid md:grid-cols-2 gap-4">
        <template x-for="(cfg,i) in configs" :key="cfg.weekday">
          <div class="border rounded p-3 bg-white">
            <div class="flex items-center gap-2 mb-2">
              <div class="font-semibold" x-text="weekdayName(cfg.weekday)"></div>
              <label class="text-xs">Durasi (menit)</label>
              <input type="number" x-model.number="cfg.period_length_minutes" class="w-20 text-xs rounded border-gray-300">
              <label class="text-xs">Jumlah JP</label>
              <input type="number" x-model.number="cfg.periods_per_day" class="w-20 text-xs rounded border-gray-300">
            </div>

            {{-- Istirahat --}}
            <div class="border rounded p-2 bg-gray-50 mb-2">
              <div class="flex justify-between items-center">
                <span class="font-medium text-sm">⏸️ Istirahat</span>
                <button type="button" class="text-xs text-indigo-600" @click="configs[i].breaks.push({start_period:1,duration:30})">+ Tambah</button>
              </div>
              <template x-if="!cfg.breaks?.length">
                <p class="text-xs text-gray-400 mt-1">Belum ada istirahat</p>
              </template>
              <template x-for="(b,bi) in cfg.breaks" :key="bi">
                <div class="flex items-center gap-2 border p-1.5 rounded mt-1 bg-white">
                  <span class="text-xs">Mulai jam ke</span>
                  <input type="number" x-model.number="b.start_period" class="w-16 text-xs rounded border-gray-300">
                  <span class="text-xs">Durasi (menit)</span>
                  <input type="number" x-model.number="b.duration" class="w-20 text-xs rounded border-gray-300">
                  <button type="button" @click="cfg.breaks.splice(bi,1)" class="text-red-600 text-xs">hapus</button>
                </div>
              </template>
            </div>

            {{-- Kegiatan --}}
{{-- Kegiatan --}}
{{-- Kegiatan --}}
<div class="border rounded p-2 bg-gray-50">
  <div class="flex justify-between items-center">
    <span class="font-medium text-sm">📋 Kegiatan Lain</span>
    <button type="button"
            class="text-xs text-indigo-600"
            @click="configs[i].events.push({label:'', start_period:1, duration:40})">
      + Tambah
    </button>
  </div>

  <template x-if="!cfg.events?.length">
    <p class="text-xs text-gray-400 mt-1">Belum ada kegiatan</p>
  </template>

  <template x-for="(e, ei) in cfg.events" :key="ei">
    <div class="mt-2 border rounded bg-white p-2 flex flex-col sm:flex-row sm:items-center gap-2">
      <div class="flex-1 w-full">
        <input type="text"
               x-model="e.label"
               class="w-full text-xs border-gray-300 rounded-md"
               placeholder="Nama kegiatan">
      </div>

      <div class="flex items-center gap-1 w-full sm:w-auto">
        <span class="text-xs text-gray-600 whitespace-nowrap">Mulai jam ke</span>
        <input type="number"
               x-model.number="e.start_period"
               min="1"
               class="w-16 text-xs rounded border-gray-300">
      </div>

      <div class="flex items-center gap-1 w-full sm:w-auto">
        <span class="text-xs text-gray-600 whitespace-nowrap">Durasi (menit)</span>
        <input type="number"
               x-model.number="e.duration"
               min="1"
               class="w-20 text-xs rounded border-gray-300">
      </div>

      <button type="button"
              @click="cfg.events.splice(ei,1)"
              class="text-xs text-red-600 hover:text-red-800 ml-auto sm:ml-0">
        hapus
      </button>
    </div>
  </template>
</div>


          </div>
        </template>
      </div>
    </div>

{{-- Ketersediaan Guru --}}
<div class="pt-4 border-t">
  <h3 class="font-semibold mb-2">👩‍🏫 Ketersediaan Guru per Hari</h3>
  <p class="text-sm text-gray-600 mb-2">
    Atur waktu guru tersedia (<b>Pagi</b> & <b>Siang</b>). Centang di header untuk pilih/unpilih semua.
  </p>

  <div class="overflow-x-auto">
    <table class="min-w-full text-sm border border-gray-300">
      <thead class="bg-gray-100 text-gray-700">
        <tr>
          <th class="p-2 border text-left">Nama Guru</th>
          <template x-for="d in workDays" :key="'head-'+d">
            <th class="p-2 border text-center">
              <div class="flex flex-col items-center gap-1">
                <span class="font-medium" x-text="weekdayShort(d)"></span>
                <div class="flex items-center gap-3">
                  <label class="flex items-center gap-1">
                    <span>Pagi</span>
                    <input type="checkbox"
                           x-ref="'header-'+d+'-pagi'"
                           :checked="allChecked(d,'pagi')"
                           @change="toggleAllDay(d,'pagi',$event.target.checked)">
                  </label>
                  <label class="flex items-center gap-1">
                    <span>Siang</span>
                    <input type="checkbox"
                           x-ref="'header-'+d+'-siang'"
                           :checked="allChecked(d,'siang')"
                           @change="toggleAllDay(d,'siang',$event.target.checked)">
                  </label>
                </div>
              </div>
            </th>
          </template>
        </tr>
      </thead>

      <tbody>
        <template x-if="!teacherDays.length">
          <tr><td class="p-2 text-gray-500" colspan="10">Memuat guru…</td></tr>
        </template>

        <!-- inisialisasi pertama kali dari options server -->
        <template x-for="t in (teacherDays.length ? teacherDays : (teacherDays = setTeacherDaysFromOptions()))" :key="t.id">
          <tr>
            <td class="p-2 border font-medium text-gray-800" x-text="t.name"></td>
            <template x-for="d in workDays" :key="t.id+'-'+d">
              <td class="p-1 border text-center">
                <!-- hanya 2 checkbox, tanpa label Pg/Sg di sel -->
                <input type="checkbox"
                       class="mr-1"
                       :checked="t.allowed[d]?.pagi"
                       @change="t.allowed[d].pagi = $event.target.checked; refreshHeaderState(d,'pagi')">
                <input type="checkbox"
                       :checked="t.allowed[d]?.siang"
                       @change="t.allowed[d].siang = $event.target.checked; refreshHeaderState(d,'siang')">
              </td>
            </template>
          </tr>
        </template>
      </tbody>
    </table>
  </div>
</div>


    <div class="text-right">
      <button class="px-4 py-2 bg-indigo-600 text-white rounded text-sm">💾 Simpan Pengaturan</button>
    </div>
  </form>
</div>

