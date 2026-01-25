<div class="bg-white border rounded-lg p-4 grid md:grid-cols-2 gap-4">
    
    {{-- KOLOM KIRI: FORM --}}
    <div>
        <h3 class="font-semibold mb-2">Tambah / Ubah Rentang</h3>
        
        {{-- BLOKIR JIKA TANGGAL LEWAT --}}
        <template x-if="currentDate && isPastDate(currentDate)">
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 mb-3">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            Tanggal ini sudah berlalu. Data terkunci (Read-only).
                        </p>
                    </div>
                </div>
            </div>
        </template>
        <template x-if="!canEdit">
            <div class="bg-gray-50 border-l-4 border-gray-300 p-3 mb-3">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm text-gray-600">
                            Akses edit dibatasi sesuai alur kerja. Anda hanya bisa melihat data.
                        </p>
                    </div>
                </div>
            </div>
        </template>

        {{-- Gunakan Fieldset Disabled --}}
        <fieldset :disabled="!canEdit || (currentDate && isPastDate(currentDate))">
            <form @submit.prevent="saveRange" class="space-y-3">
                @csrf
                {{-- Input Tanggal --}}
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-xs text-gray-500">Dari</label>
                        <input name="start" type="date" x-model="form.start" class="w-full rounded border-gray-300 bg-gray-50" readonly>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Sampai</label>
                        <input name="end" type="date" x-model="form.end" class="w-full rounded border-gray-300 bg-gray-50" readonly>
                    </div>
                </div>

                {{-- Input Jenis --}}
                <div>
                    <label class="text-xs text-gray-500">Jenis</label>
                    <select name="type" x-model="form.type" @change="onTypeChanged" class="w-full rounded border-gray-300 disabled:bg-gray-100 disabled:text-gray-500">
                        <option value="KBM">KBM (Normal)</option>
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="Ujian">Ujian</option>
                        <option value="Non-Efektif">Non-Efektif (KBM Ditiadakan)</option> {{-- Opsi Baru --}}
                        <option value="Libur">Libur (Tanggal Merah)</option>
                    </select>
                </div>

                {{-- Target Tingkat (Update Array includes) --}}
                <div x-show="['Kegiatan','Ujian','Libur','Non-Efektif'].includes(form.type)" class="space-y-1">
                    <label class="text-xs text-gray-500">Target Tingkat</label>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="opt in gradeOptions" :key="opt.value">
                            <label class="inline-flex items-center gap-1 text-sm">
                                <input type="checkbox" :value="opt.value" x-model="form.target_grades" class="rounded border-gray-300 disabled:bg-gray-100">
                                <span x-text="opt.label"></span>
                            </label>
                        </template>
                    </div>
                    <p class="text-[11px] text-gray-500">
                        <span x-show="form.type === 'Non-Efektif'" class="text-orange-600 font-semibold">
                            Wajib pilih tingkat (misal: Kelas XII saja).
                        </span>
                        <span x-show="form.type !== 'Non-Efektif'">
                            Kosongkan untuk semua tingkat.
                        </span>
                    </p>
                </div>

                {{-- Warna (Update Array includes) --}}
                <div x-show="['Kegiatan','Ujian','Non-Efektif'].includes(form.type)">
                    <label class="text-xs text-gray-500">Warna</label>
                    <input type="color" x-model="form.color" class="w-full h-9 rounded border-gray-300 p-0 cursor-pointer disabled:opacity-50">
                    <p class="text-[10px] text-gray-400 mt-1" x-show="form.type === 'Non-Efektif'">Default: Abu-abu (Tidak mengurangi absen guru, tapi mengurangi HE siswa)</p>
                </div>

                {{-- Checkbox Libur --}}
                <label class="inline-flex items-center gap-2 text-sm" x-show="form.type === 'Libur'">
                    <input type="checkbox" x-model="form.is_day_off" class="rounded border-gray-300 disabled:bg-gray-100">
                    Tandai sebagai tanggal merah (libur)
                </label>

                {{-- Judul & Notes --}}
                <div>
                    <label class="text-xs text-gray-500">Judul (opsional)</label>
                    <input name="title" type="text" x-model="form.title" class="w-full rounded border-gray-300 disabled:bg-gray-100">
                </div>
                <div>
                    <label class="text-xs text-gray-500">Catatan</label>
                    <textarea name="notes" rows="3" class="w-full rounded border-gray-300 disabled:bg-gray-100" x-model="form.notes"></textarea>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex gap-2">
                    <button type="submit" class="px-3 py-1.5 rounded bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed">
                        Simpan
                    </button>
                    
                    {{-- Tombol Hapus juga ikut mati --}}
                    <button type="button" x-show="form._day_id" @click="deleteDay()" class="px-3 py-1.5 rounded border border-red-300 text-red-600 hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        Hapus
                    </button>
                </div>
            </form>
        </fieldset>
    </div>

    {{-- KOLOM KANAN: DAFTAR ENTRI --}}
    <div>
        <h3 class="font-semibold mb-2">Entri Tanggal Terpilih</h3>
        <div class="text-xs text-gray-500 mb-2" x-text="currentDate ? ('Entri pada ' + currentDate) : 'Klik tanggal untuk melihat entri.'"></div>

        <template x-if="currentDate && (currentItems?.length || 0) > 0">
            <div class="space-y-2">
                <template x-for="it in currentItems" :key="it.id">
                    <div class="text-sm flex items-center justify-between border rounded px-2 py-1 bg-white">
                        <div>
                            <div class="font-medium flex items-center gap-2">
                                <span x-text="it.title || it.type"></span>
                                <template x-if="(it.target_grades||[]).length>0">
                                    <span class="inline-flex flex-wrap gap-1">
                                        <template x-for="tg in it.target_grades" :key="tg">
                                            <span class="px-1 rounded bg-gray-100 text-gray-700 text-[11px]" x-text="gradeOptions.find(o=>o.value==tg)?.label || tg"></span>
                                        </template>
                                    </span>
                                </template>
                            </div>
                            <div class="text-[11px] text-gray-500" x-text="it.notes || ''"></div>
                        </div>
                        
                        {{-- Tombol Edit/Hapus Item Kecil - Sembunyikan jika locked --}}
                        <div class="flex items-center gap-2" x-show="!isPastDate(currentDate)">
                            <button class="text-indigo-600 text-xs hover:underline" @click="editItem(it)">Edit</button>
                            <button class="text-red-600 text-xs hover:underline" @click="deleteById(it.id)">Hapus</button>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <div class="text-sm text-gray-500" x-show="!currentItems || currentItems.length === 0">
            Belum ada entri pada tanggal terpilih.
        </div>
    </div>
</div>
