{{-- Baris Pilih Kelas & aksi kelas --}}
<div class="flex items-center gap-3 pt-4">
    <label class="text-sm text-gray-600">Pilih Kelas</label>
    
    {{-- ▼▼▼ PERUBAHAN DI SINI ▼▼▼ --}}
<select x-model="activeClassId" 
            class="rounded border-gray-300 text-sm w-72">
        @foreach ($classes as $cls)
            <option value="{{ $cls->id }}">{{ $cls->name }}</option>
        @endforeach
    </select>
    
    <form class="inline-flex items-center gap-2"
          x-show="activeClassId"
          @submit.prevent="
            const val=parseInt($refs.ga?.value||20);
            const url=generateClassUrl();
            const fd=new FormData(); fd.set('generation_attempts',val);
            loading=true;
            fetch(url,{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})
              .then(()=>window.location.reload())
              .catch(()=>alert('Gagal generate kelas'))
              .finally(()=>loading=false);
          ">
        @csrf
        
        {{-- ▼▼▼ PERUBAHAN DI SINI ▼▼▼ --}}
        <button type="submit"
                class="px-3 py-1.5 rounded bg-sky-600 text-white hover:bg-sky-700 text-sm
                       disabled:bg-gray-300 disabled:opacity-70 disabled:cursor-not-allowed" {{-- Ditambahkan styling disabled --}}
                :disabled="isLocked || !activeClassId || loading">
            <span x-show="!loading" x-text="'🔁 Generate Kelas ' + (allClassNames[activeClassId]?.split('/')[0]?.trim() || 'Ini')"></span>
            <span x-show="loading" class="animate-pulse">⏳ Memproses...</span>
        </button>
    </form>
    
    @if(!empty($scheduleSet->effective_start_date))
    <div class="text-center text-sm text-gray-600 font-medium mt-1 mb-2">
        Jadwal mulai efektif tanggal
        <span class="font-semibold text-gray-800">
            {{ \Carbon\Carbon::parse($scheduleSet->effective_start_date)->isoFormat('dddd, D MMMM Y') }}
        </span>
    </div>
    @else
    <div class="text-center text-sm text-gray-500 italic mt-1 mb-2">
        Jadwal belum dipublikasikan.
    </div>
    @endif
    
    {{-- ▼▼▼ PERUBAHAN DI SINI ▼▼▼ --}}
    <button type="button"
            @click="clearClassSchedule()"
            class="px-3 py-1.5 rounded bg-red-600 text-white hover:bg-red-700 text-sm ml-auto
                   disabled:bg-gray-300 disabled:opacity-70 disabled:cursor-not-allowed" {{-- Ditambahkan styling disabled --}}
            :disabled="isLocked">🗑️ Hapus Jadwal Kelas Ini</button>
</div>

{{-- Grid Jadwal & Panel Mapel --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mt-4">
    <div class="lg:col-span-1 space-y-4">
        <div class="bg-white p-4 shadow-sm sm:rounded-lg">
        <h3 class="font-semibold text-lg mb-3">Mapel Belum Terpetakan</h3>
        <div id="unmapped-panel" class="space-y-2">
            <p class="text-sm text-gray-500">Memuat...</p>
        </div>
        </div>

        <div class="bg-white p-4 shadow-sm sm:rounded-lg">
            <div class="text-sm font-semibold text-gray-800 mb-2">Log Aktivitas Jadwal</div>
            <div class="space-y-2 text-xs text-gray-600 max-h-64 overflow-y-auto pr-1">
                @forelse($scheduleLogs as $log)
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-gray-500">{{ $log->created_at?->format('d M Y H:i') ?? '-' }}</span>
                        <span class="font-semibold">{{ $log->user?->name ?? '-' }}</span>
                        <span>{{ $log->description ?? $log->action }}</span>
                    </div>
                @empty
                    <div class="text-gray-500">Belum ada log.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 bg-white p-4 shadow-sm sm:rounded-lg relative">
        <div id="grid-wrapper" class="overflow-x-auto relative"></div>
    </div>
</div>
