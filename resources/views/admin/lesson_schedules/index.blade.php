<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Jadwal Pelajaran</h2>
  </x-slot>

  {{-- SweetAlert2 untuk konfirmasi & toast --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  @php
    // Cek apakah sudah ada draft
    $hasDraft = $sets->contains('status', 'draft');
    $isKepsek = auth()->user()?->hasRole('kepala_sekolah');
  @endphp

  <div x-data="lessonSchedulePage()" class="bg-white p-4 sm:p-6 shadow sm:rounded-lg">

    {{-- Toolbar atas --}}
    <div class="sticky top-0 z-10 -mt-4 -mx-4 sm:-mx-6 px-4 sm:px-6 pt-4 pb-3 bg-white/95 backdrop-blur supports-backdrop-blur:bg-white/60 border-b border-gray-200">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-gray-600">
          Daftar jadwal beserta masa berlakunya. Anda bisa membuat banyak versi sepanjang tahun ajaran.
        </p>

        <div class="flex flex-wrap items-center gap-2">

          @if(!$isKepsek)
            {{-- Tombol Buat Jadwal Baru (buka modal) --}}
            <button
                type="button"
                @if($hasDraft)
                    disabled
                @else
                    @click="showCreateModal = true; newName = ''"
                @endif
                class="px-3 py-2 rounded text-white text-sm
                    @if($hasDraft)
                        bg-gray-300 cursor-not-allowed opacity-60
                    @else
                        bg-indigo-600 hover:bg-indigo-700
                    @endif
                ">
              Buat Jadwal Baru
            </button>
          @endif

          {{-- Tombol Buka --}}
          <a :href="selected ? editUrl(selected.id) : '#'"
             :class="selected ? 'bg-blue-600 hover:bg-blue-700 cursor-pointer' : 'bg-gray-300 cursor-not-allowed'"
             class="px-3 py-2 rounded text-white text-sm transition">
            Buka
          </a>

          @if(!$isKepsek)
            {{-- Tombol Hapus --}}
            <button
              @click="confirmDelete"
              :disabled="!selected || selected.status === 'published' || deleting"
              :class="(!selected || selected.status === 'published')
                ? 'bg-gray-300 cursor-not-allowed'
                : 'bg-rose-600 hover:bg-rose-700'"
              class="px-3 py-2 rounded text-white text-sm transition disabled:opacity-60">
              <span x-show="!deleting">Hapus</span>
              <span x-show="deleting" class="animate-pulse">Menghapus...</span>
            </button>
          @endif
        </div>
      </div>
    </div>

    {{-- Tabel desktop --}}
    <div class="overflow-x-auto mt-4">
      <table class="min-w-full text-sm hidden md:table">
        <thead>
          <tr class="bg-gray-50 text-gray-600">
            <th class="px-3 py-2 text-left">Nama</th>
            <th class="px-3 py-2 text-center">Periode</th>
            <th class="px-3 py-2 text-center">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($sets as $s)
            <tr
              @click="select({ id: {{ $s->id }}, name: @js($s->name), status: @js($s->status) })"
              :class="selected?.id === {{ $s->id }} ? 'bg-indigo-50/80 ring-1 ring-indigo-200' : 'hover:bg-gray-50 cursor-pointer'">
              <td class="px-3 py-2 font-medium text-gray-900">{{ $s->name }}</td>
              <td class="px-3 py-2 text-center whitespace-nowrap">
                  @if($s->status === 'published')
                      {{ $s->effective_start_date->format('d M Y') }}
                      — {{ optional($s->effective_end_date)?->format('d M Y') ?? '—' }}
                  @else
                      <span class="text-xs text-gray-400 italic">
                          Belum dipublish
                      </span>
                  @endif
              </td>
              <td class="px-3 py-2 text-center">
                <span class="px-2 py-0.5 rounded text-white text-xs
                  {{ $s->status=='published'?'bg-green-600':($s->status=='archived'?'bg-gray-500':'bg-yellow-600') }}">
                  {{ ucfirst($s->status) }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-3 py-6 text-center text-gray-500">
                Belum ada jadwal.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      {{-- List mobile --}}
      <div class="md:hidden space-y-3">
        @forelse($sets as $s)
          <div
            @click="select({ id: {{ $s->id }}, name: @js($s->name), status: @js($s->status) })"
            :class="selected?.id === {{ $s->id }} ? 'ring-2 ring-indigo-300' : 'ring-1 ring-gray-200'"
            class="rounded-lg p-3 bg-white shadow-sm cursor-pointer">
            <div class="flex justify-between items-start">
              <div>
                <div class="font-semibold text-gray-900">{{ $s->name }}</div>
                <div class="text-xs text-gray-600 mt-1">
                    @if($s->status === 'published')
                        {{ $s->effective_start_date->format('d M Y') }}
                        — {{ optional($s->effective_end_date)?->format('d M Y') ?? '—' }}
                    @else
                        <span class="italic text-gray-400">Belum dipublish</span>
                    @endif
                </div>
              </div>
              <span class="px-2 py-0.5 rounded text-white text-[10px]
                {{ $s->status=='published'?'bg-green-600':($s->status=='archived'?'bg-gray-500':'bg-yellow-600') }}">
                {{ ucfirst($s->status) }}
              </span>
            </div>
          </div>
        @empty
          <div class="text-center text-gray-500 py-10">
            Belum ada jadwal.
          </div>
        @endforelse
      </div>
    </div>

    @if(!$isKepsek)
      {{-- ================= MODAL BUAT JADWAL BARU ================= --}}
      <div
        x-cloak
        x-show="showCreateModal"
        class="fixed inset-0 z-20 flex items-center justify-center bg-black/40"
        @keydown.escape.window="showCreateModal = false"
      >
        <div
          class="bg-white rounded-lg shadow-lg w-full max-w-md mx-4"
          @click.away="showCreateModal = false"
        >
          <div class="px-4 py-3 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-800 text-sm">
              Buat Jadwal Baru
            </h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" @click="showCreateModal = false">
              x
            </button>
          </div>

          <form method="POST" action="{{ route('admin.lesson-schedules.store') }}" class="px-4 py-4 space-y-4">
            @csrf

            <div>
              <label class="block text-sm font-medium text-gray-700">
                Nama Jadwal
              </label>
              <input
                type="text"
                name="name"
                x-model="newName"
                required
                class="mt-1 w-full rounded border-gray-300 text-sm"
                placeholder="Contoh: Jadwal Semester Ganjil"
              >
              <p class="mt-1 text-xs text-gray-500">
                Mis: "Jadwal Semester Genap 2025" atau "Jadwal Ulangan Umum".
              </p>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t">
              <button
                type="button"
                class="px-3 py-1.5 rounded border border-gray-300 text-sm text-gray-700 hover:bg-gray-50"
                @click="showCreateModal = false"
              >
                Batal
              </button>
              <button
                type="submit"
                class="px-4 py-1.5 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700"
              >
                Simpan & Lanjut
              </button>
            </div>
          </form>
        </div>
      </div>
      {{-- ================= END MODAL ================= --}}
    @endif

  </div>

  @push('scripts')
  <script>
    function lessonSchedulePage() {
      return {
        selected: null,
        deleting: false,

        // state modal
        showCreateModal: false,
        newName: '',

        select(item) {
          this.selected = item;
          const colorMap = {
            draft: '#4f46e5',
            published: '#16a34a',
            archived: '#6b7280'
          };
          Swal.fire({
            toast: true,
            position: 'bottom-end',
            showConfirmButton: false,
            timer: 2000,
            icon: 'info',
            title: `Jadwal "${item.name}" (${item.status}) dipilih`,
            background: colorMap[item.status] || '#4f46e5',
            color: '#fff',
            customClass: { popup: 'rounded-lg shadow-lg px-4 py-2 text-sm font-medium' },
          });
        },

        editUrl(id) {
          return "{{ url('/admin/lesson-schedules') }}/" + id + "/edit";
        },

        deleteUrl(id) {
          return "{{ url('/admin/lesson-schedules') }}/" + id + "/delete";
        },

        async confirmDelete() {
          if (!this.selected || this.selected.status === 'published') return;

          const result = await Swal.fire({
            title: 'Hapus Jadwal?',
            text: `Apakah Anda yakin ingin menghapus jadwal "${this.selected.name}"? Aksi ini tidak bisa dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
          });

          if (!result.isConfirmed) return;
          this.onDelete();
        },

        async onDelete() {
          this.deleting = true;
          try {
            const res = await fetch(this.deleteUrl(this.selected.id), {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });

            if (res.ok) {
              await Swal.fire({
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 2000,
                icon: 'success',
                title: 'Jadwal berhasil dihapus',
              });
              window.location.reload();
            } else {
              const txt = await res.text();
              Swal.fire('Gagal Menghapus', txt || res.statusText, 'error');
            }
          } catch (e) {
            Swal.fire('Kesalahan', 'Tidak dapat terhubung ke server.', 'error');
          } finally {
            this.deleting = false;
          }
        }
      }
    }
  </script>
  @endpush
</x-app-layout>
