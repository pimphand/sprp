<x-app-layout>
    <x-slot name="header">
        @php
            // Deteksi jenjang secara cepat dari judul Master Plan
            $level = 'SMA';
            if (\Illuminate\Support\Str::contains($material->plan->title, 'SMK')) $level = 'SMK';
            if (\Illuminate\Support\Str::contains($material->plan->title, 'MA'))  $level = 'MA';

            // Sesuaikan label fase dengan jenjang
            $phaseLabel = $material->plan->phase;
            if ($level === 'SMK') $phaseLabel = str_replace('SMA', 'SMK', $phaseLabel);
            if ($level === 'MA')  $phaseLabel = str_replace('SMA', 'MA',  $phaseLabel);
        @endphp

        <div x-data="{ historyOpen:false }" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-col">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Review Modul: {{ \Illuminate\Support\Str::limit($material->title, 40) }}
                </h2>
                <div class="text-xs text-gray-500 mt-1">
                    {{ $material->plan->subject->name }} - Fase {{ $phaseLabel }}
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button"
                        @click="historyOpen = true"
                        class="inline-flex items-center gap-2 px-3 py-2 border border-indigo-200 rounded-full text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-xs font-semibold uppercase tracking-wide">History</span>
                </button>
                <a href="{{ route('lesson-plans.show', $material->plan->id) }}" class="text-sm text-gray-600 hover:text-gray-900 flex items-center px-3 py-2 rounded-full border border-gray-200 hover:border-gray-300 bg-white shadow-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </div>

            {{-- Sidebar Riwayat Revisi --}}
            <div x-cloak x-show="historyOpen">
                <div class="fixed inset-0 bg-black/30 z-30"></div>
                <div class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl z-40 border-l border-gray-100 transform transition ease-out duration-200"
                     x-transition:enter="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="translate-x-0"
                     x-transition:leave-end="translate-x-full">
                    <div class="flex items-center justify-between px-4 py-3 border-b">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Riwayat Revisi</p>
                            <h3 class="font-bold text-gray-800 text-lg">Version History</h3>
                        </div>
                        <button class="p-2 text-gray-500 hover:text-gray-800 rounded-full hover:bg-gray-100" @click="historyOpen=false">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div class="p-4 space-y-3 overflow-y-auto h-[calc(100vh-160px)] custom-scrollbar">
                        @forelse($versions as $version)
                            @php
                                $creator = $version->creator;
                                $badge = match($version->action_type ?? 'MANUAL_EDIT') {
                                    'AI_REFINE' => ['AI Refine', 'bg-purple-100 text-purple-700 border-purple-200'],
                                    'AI_GENERATE' => ['AI Generate', 'bg-indigo-100 text-indigo-700 border-indigo-200'],
                                    default => ['Manual Edit', 'bg-blue-100 text-blue-700 border-blue-200'],
                                };
                                $isCurrent = $material->current_version_id === $version->id;
                                $restoreLocked = ($material->status ?? 'draft') === 'approved';
                                $restoreDisabled = $isCurrent || $restoreLocked;
                                $restoreLabel = $restoreLocked ? 'Terkunci' : ($isCurrent ? 'Aktif' : 'Pulihkan');
                            @endphp
                            <div class="border border-gray-100 rounded-xl p-3 bg-gray-50 hover:bg-white transition shadow-sm">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center text-sm font-bold">
                                        {{ $creator?->name ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($creator->name,0,1)) : 'U' }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <p class="text-sm font-semibold text-gray-800">{{ $creator->name ?? 'Pengguna Tidak Dikenal' }}</p>
                                                <p class="text-xs text-gray-500">{{ optional($version->created_at)->diffForHumans() }}</p>
                                            </div>
                                            <span class="text-[10px] px-2 py-1 rounded-full border {{ $badge[1] }}">{{ $badge[0] }}</span>
                                        </div>
                                        @if(!empty($version->user_prompt))
                                            <p class="mt-2 text-xs text-gray-600 border-l-4 border-indigo-200 pl-3 italic overflow-hidden">"{{ \Illuminate\Support\Str::limit($version->user_prompt, 120) }}"</p>
                                        @endif
                                        <div class="mt-3 flex gap-2">
                                            <button type="button"
                                                    @click="openVersionModal('{{ $version->id }}', 'Versi #{{ $version->version_number }}')"
                                                    class="flex-1 text-center text-xs font-semibold px-3 py-2 rounded-lg border border-gray-200 hover:border-gray-300 text-gray-700 bg-white">
                                                Lihat Versi Ini
                                            </button>
                                            <form class="flex-1" method="POST" action="{{ route('lesson-plans.material.versions.restore', [$material->id, $version->id]) }}">
                                                @csrf
                                                <button type="submit"
                                                        @if($restoreDisabled) disabled @endif
                                                        class="w-full text-center text-xs font-semibold px-3 py-2 rounded-lg shadow {{ $restoreDisabled ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                                                    {{ $restoreLabel }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-gray-500 text-sm py-6">
                                Belum ada riwayat revisi.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        // Persiapan Data Checklist untuk AlpineJS
        $checklistData = $material->review_checklist;
        if (is_null($checklistData)) $checklistData = [];
        if (is_string($checklistData)) $checklistData = json_decode($checklistData, true) ?? [];
        if (empty($checklistData)) {
            $checklistData = [
                ['title' => 'Kesesuaian Identitas & Profil Lulusan', 'reviewed' => false],
                ['title' => 'Tujuan Pembelajaran (HOTS)', 'reviewed' => false],
                ['title' => 'Pemahaman Bermakna & Pertanyaan Pemantik', 'reviewed' => false],
                ['title' => 'Aktivitas Pembelajaran (Sesuai Pendekatan)', 'reviewed' => false],
                ['title' => 'Asesmen & Instrumen Penilaian', 'reviewed' => false],
                ['title' => 'Kelengkapan Lampiran (LKPD)', 'reviewed' => false],
            ];
        }
        
        $checklistData = array_map(function($item) {
            return [
                'title' => $item['title'] ?? 'Poin Review',
                'reviewed' => (bool) ($item['reviewed'] ?? false)
            ];
        }, $checklistData);

        $isLockedStatus = in_array($material->status ?? 'draft', ['pending', 'approved'], true);
    @endphp

    <div class="bg-gray-100">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8"
             x-data="reviewPage({ checklist: {{ json_encode($checklistData) }} })"
             x-init="initGate()">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs text-red-800">
                    {{ session('error') }}
                </div>
            @endif
        <form id="reviewForm"
              action="{{ route('lesson-plans.material.update', $material->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="document_content" value="{{ $material->content_html }}">
            <input type="hidden" name="review_checklist" id="final_checklist">
            <input type="hidden" name="action" id="form_action" value="save_draft">

            <div class="grid gap-4 lg:grid-cols-12">
                <div class="lg:col-span-3 space-y-4">
                    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                        <div class="bg-blue-50 border border-blue-100 rounded-md p-3 mb-4 text-xs text-blue-800 shadow-sm">
                            <p><strong>Mode Review:</strong> Cermati isi modul, lalu centang poin review.</p>
                        </div>

                        <div class="bg-amber-50 border border-amber-100 rounded-md p-3 mb-4 text-xs text-amber-800 shadow-sm">
                            <p><strong>Gating Baca:</strong> Baca tiap bagian sampai bawah untuk membuka bagian berikutnya (durasi menyesuaikan panjang konten).</p>
                            <div class="mt-2 text-[10px] text-amber-700 font-semibold">
                                <span x-text="'Bagian ' + (currentSectionIndex + 1) + ' dari ' + sectionCount"></span>
                            </div>
                            <div class="mt-2 text-[10px] text-amber-700" x-show="!gateStarted && !gateComplete">
                                Gulir sampai bawah bagian aktif untuk mulai timer.
                            </div>
                            <div class="mt-2" x-show="gateStarted && !gateComplete">
                                <div class="flex items-center justify-between text-[10px] text-amber-700 font-semibold mb-1">
                                    <span>Waktu tersisa</span>
                                    <span x-text="formatSeconds(gateSecondsLeft)"></span>
                                </div>
                                <div class="w-full bg-amber-100 rounded-full h-1.5">
                                    <div class="bg-amber-500 h-1.5 rounded-full transition-all duration-300" :style="'width: ' + gateProgress + '%'"></div>
                                </div>
                            </div>
                            <div class="mt-2 text-[10px] text-amber-700 font-semibold" x-show="gateComplete">
                                Semua bagian terbuka. Silakan checklist review.
                            </div>
                        </div>

                        @if($isOwner)
                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-gray-600">Style Cover</label>
                                <select name="cover_style"
                                        class="mt-1 block w-full rounded-md border-gray-300 text-xs shadow-sm"
                                        @change="syncCoverPreview($event.target.value)"
                                        @if($isLockedStatus) disabled @endif>
                                    @php $currentCover = $material->cover_style ?? 'classic'; @endphp
                                    <option value="classic" @selected($currentCover === 'classic')>Klasik</option>
                                    <option value="center_logo" @selected($currentCover === 'center_logo')>Logo Tengah</option>
                                    <option value="minimal" @selected($currentCover === 'minimal')>Minimal</option>
                                    <option value="sunrise" @selected($currentCover === 'sunrise')>Fajar</option>
                                    <option value="ocean" @selected($currentCover === 'ocean')>Samudra</option>
                                </select>
                                @if(!$isLockedStatus)
                                    <button type="button"
                                            @click="submit('save_draft')"
                                            class="mt-2 w-full inline-flex justify-center items-center px-3 py-2 text-[11px] font-semibold rounded-md border border-indigo-200 text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition">
                                        Simpan Draft
                                    </button>
                                @endif
                            </div>
                        @endif

                        <div class="mb-4 space-y-2">
                             <template x-for="(item, index) in checklist" :key="index">
                                <label class="flex items-start space-x-2 p-2 rounded border border-transparent transition-colors"
                                       :class="(gateComplete && !isLockedStatus) ? 'hover:bg-gray-50 cursor-pointer hover:border-gray-200' : 'opacity-60 cursor-not-allowed'">
                                    <input type="checkbox" x-model="item.reviewed" :disabled="!gateComplete || isLockedStatus" class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="text-xs text-gray-700 leading-snug" x-text="item.title"></span>
                                </label>
                            </template>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-center justify-between text-[10px] text-gray-500 font-semibold mb-1">
                                <span>Progress Review</span>
                                <span x-text="Math.round(progress) + '%'"></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <button type="button"
                                    @click="submit('finish_review')"
                                    :disabled="!canFinish || !gateComplete || !isOwner || isLockedStatus"
                                    class="w-full py-2 px-4 rounded-lg text-xs font-semibold transition-colors shadow-sm"
                                    :class="(canFinish && gateComplete && isOwner && !isLockedStatus) ? 'text-white bg-indigo-600 hover:bg-indigo-700' : 'text-gray-400 bg-gray-200 cursor-not-allowed'">
                                <span x-text="finishLabel"></span>
                            </button>
                        </div>

                        @php
                            $isApprovedExport = ($material->status ?? $material->plan->status ?? 'draft') === 'approved';
                        @endphp
                        @if($isApprovedExport)
                            <div class="mt-4 pt-4 border-t border-gray-100 text-center">
                                <a href="{{ route('lesson-plans.material.download-pdf', $material->id) }}" target="_blank" rel="noopener"
                                   class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                                    Download PDF
                                </a>
                            </div>
                        @endif
                    </div>

                    @php
                        $showAiPanel = !auth()->user()?->hasRole('kurikulum') || $isOwner;
                        $showAiPanel = $showAiPanel && (($material->status ?? 'draft') !== 'approved');
                    @endphp
                    @if($showAiPanel)
                        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Chat AI Revisi</p>
                                    <p class="text-xs text-gray-500">Tulis instruksi perubahan yang diinginkan.</p>
                                </div>
                                <span class="text-[10px] px-2 py-1 rounded-full bg-purple-100 text-purple-700 border border-purple-200">AI</span>
                            </div>
                            <div class="mt-3">
                                <textarea name="user_prompt"
                                          x-model="userPrompt"
                                          rows="8"
                                          class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                          placeholder="Contoh: Tolong ubah bagian asesmen menjadi lebih ringkas."></textarea>
                            </div>
                            <div class="mt-3">
                                <button type="button"
                                        @click="submit('ai_refine')"
                                        :disabled="!isOwner"
                                        class="w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg shadow transition-colors"
                                        :class="isOwner ? 'bg-indigo-600 text-white hover:bg-indigo-700' : 'bg-gray-200 text-gray-400 cursor-not-allowed'">
                                    Revisi dengan AI
                                </button>
                            </div>
                            <p class="mt-3 text-[11px] text-gray-500">
                                AI akan membuat versi baru tanpa menghapus versi sebelumnya.
                            </p>
                        </div>
                    @endif

                    @if(!empty($requiresCurriculumReview))
                        @php
                            $canEditCurriculumNotes = auth()->user()?->hasRole('kurikulum') && !$isOwner;
                        @endphp
                        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Catatan Kurikulum</p>
                                    <p class="text-xs text-gray-500">Arahan perbaikan dari kurikulum.</p>
                                </div>
                                <span class="text-[10px] px-2 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">Catatan</span>
                            </div>
                            @if($canEditCurriculumNotes)
                                <div class="mt-3 space-y-3">
                                    <textarea name="curriculum_notes"
                                              form="curriculum-notes-form"
                                              rows="5"
                                              class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                              placeholder="Tulis catatan perbaikan...">{{ old('curriculum_notes') }}</textarea>
                                    <button type="submit"
                                            form="curriculum-notes-form"
                                            class="w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg shadow transition-colors bg-slate-800 text-white hover:bg-slate-900">
                                        Simpan Catatan
                                    </button>
                                </div>
                            @endif
                            @if($material->curriculumNotes->isNotEmpty())
                                <div class="mt-4 border-t border-gray-100 pt-3 space-y-3">
                                    @foreach($material->curriculumNotes as $note)
                                        <div class="text-xs text-gray-600">
                                            <div class="flex items-center justify-between">
                                                <span class="font-semibold text-gray-700">
                                                    {{ $note->creator?->name ?? 'Kurikulum' }}
                                                </span>
                                                <span class="text-[10px] text-gray-400">{{ optional($note->created_at)->format('d M Y H:i') }}</span>
                                            </div>
                                            <p class="mt-1 text-[11px] text-gray-500 whitespace-pre-line">{{ $note->note }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="mt-3 text-[11px] text-gray-500">Belum ada catatan kurikulum.</p>
                            @endif
                        </div>
                    @endif

                      <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                          <div class="flex items-start justify-between gap-2">
                              <div>
                                  <p class="text-sm font-semibold text-gray-800">Catatan Kepala Sekolah</p>
                                  <p class="text-xs text-gray-500">Arahan persetujuan kepala sekolah.</p>
                            </div>
                            <span class="text-[10px] px-2 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">Catatan</span>
                        </div>
                        @if($material->plan->headmasterNotes->isNotEmpty())
                            <div class="mt-4 space-y-3">
                                @foreach($material->plan->headmasterNotes as $note)
                                    <div class="text-xs text-gray-600">
                                        <div class="flex items-center justify-between">
                                            <span class="font-semibold text-gray-700">
                                                {{ $note->creator?->name ?? 'Kepala Sekolah' }}
                                            </span>
                                            <span class="text-[10px] text-gray-400">{{ optional($note->created_at)->format('d M Y H:i') }}</span>
                                        </div>
                                        <p class="mt-1 text-[11px] text-gray-500 whitespace-pre-line">{{ $note->note }}</p>
                                    </div>
                                @endforeach
                            </div>
                          @else
                              <p class="mt-3 text-[11px] text-gray-500">Belum ada catatan kepala sekolah.</p>
                          @endif
                      </div>

                      @php
                          $currentEmployeeId = auth()->user()?->employee?->id;
                          $otherReviews = $material->reviews->filter(function ($review) use ($currentEmployeeId) {
                              return $review->reviewer_employee_id !== $currentEmployeeId;
                          });
                      @endphp
                      <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                          <div class="flex items-start justify-between gap-2">
                              <div>
                                  <p class="text-sm font-semibold text-gray-800">Review Guru Lain</p>
                                  <p class="text-xs text-gray-500">Bintang dan komentar dari guru lain.</p>
                              </div>
                              <span class="text-[10px] px-2 py-1 rounded-full bg-amber-100 text-amber-700 border border-amber-200">Review</span>
                          </div>
                          @if($otherReviews->isNotEmpty())
                              <div class="mt-4 space-y-3">
                                  @foreach($otherReviews as $review)
                                      @php
                                          $reviewer = $review->reviewer;
                                          $reviewerName = trim(
                                              ($reviewer?->title_prefix ? $reviewer->title_prefix . ' ' : '')
                                              . ($reviewer?->full_name ?? $reviewer?->user?->name ?? 'Guru')
                                              . ($reviewer?->title_suffix ? ', ' . $reviewer->title_suffix : '')
                                          );
                                      @endphp
                                      <div class="text-xs text-gray-600">
                                          <div class="flex items-center justify-between">
                                              <span class="font-semibold text-gray-700">{{ $reviewerName }}</span>
                                              <span class="text-[10px] text-gray-400">{{ optional($review->created_at)->format('d M Y H:i') }}</span>
                                          </div>
                                          <div class="flex items-center gap-1 mt-1">
                                              @for ($i = 1; $i <= 5; $i++)
                                                  <svg class="w-3 h-3 {{ $review->rating >= $i ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.449a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.449a1 1 0 00-1.175 0l-3.37 2.449c-.783.57-1.838-.197-1.539-1.118l1.288-3.955a1 1 0 00-.364-1.118L2.08 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"/>
                                                  </svg>
                                              @endfor
                                          </div>
                                          @if(!empty($review->comment))
                                              <p class="mt-1 text-[11px] text-gray-500 whitespace-pre-line">{{ $review->comment }}</p>
                                          @endif
                                      </div>
                                  @endforeach
                              </div>
                          @else
                              <p class="mt-3 text-[11px] text-gray-500">Belum ada review dari guru lain.</p>
                          @endif
                      </div>

                  </div>

                <div class="lg:col-span-9">
                    @include('guru.lesson-plans.partials.material-cover', ['material' => $material])
                    <div class="module-content-wrapper">
                        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 module-preview module-content">
                            {!! $material->content_html !!}
                            @include('guru.lesson-plans.partials.material-signature', ['material' => $material])
                        </div>
                    </div>
                </div>
            </div>
            <div x-show="isProcessing" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-80 backdrop-blur-sm transition-opacity">
                <div class="bg-white p-8 rounded-xl shadow-2xl text-center max-w-md w-full mx-4 relative overflow-hidden transform transition-all scale-100">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 via-pink-500 to-purple-500 animate-gradient"></div>
                    <div class="mb-5 relative">
                        <div class="w-16 h-16 bg-purple-50 rounded-full flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8 text-purple-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">AI Sedang Bekerja...</h3>
                    <p class="text-xs text-gray-500 mb-6 px-4">
                        Merevisi modul:<br>
                        <span class="font-bold text-purple-700 text-sm" x-text="aiTopic"></span>
                    </p>
                    <div class="relative pt-1 px-4">
                        <div class="flex mb-2 items-center justify-between">
                            <span class="text-[10px] font-semibold uppercase text-purple-600 bg-purple-100 px-2 py-0.5 rounded">Proses</span>
                            <span class="text-[10px] font-semibold text-purple-600" x-text="Math.round(aiProgress) + '%'"></span>
                        </div>
                        <div class="overflow-hidden h-2 mb-2 text-xs flex rounded bg-purple-100">
                            <div :style="'width: ' + aiProgress + '%'" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-purple-600 transition-all duration-300 ease-out"></div>
                        </div>
                        <p class="text-[10px] text-gray-400 italic h-4" x-text="statusMessage"></p>
                    </div>
                </div>
            </div>

            <div x-show="!gateComplete" class="fixed bottom-4 right-4 z-40">
                <div class="bg-white border border-amber-200 shadow-lg rounded-lg px-3 py-2 text-[11px] text-amber-800">
                    <div class="font-semibold">Gating Baca</div>
                    <div class="mt-1">
                        Bagian <span x-text="currentSectionIndex + 1"></span> / <span x-text="sectionCount"></span>
                    </div>
                    <div class="mt-1" x-show="gateStarted">
                        Waktu: <span x-text="formatSeconds(gateSecondsLeft)"></span>
                    </div>
                    <div class="mt-1" x-show="!gateStarted">
                        Gulir ke bawah untuk mulai timer.
                    </div>
                </div>
            </div>
        </form>
        <form id="curriculum-notes-form" method="POST" action="{{ route('lesson-plans.material.curriculum-notes', $material->id) }}" class="hidden">
            @csrf
        </form>
        </div>

    <div id="version-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
        <div id="version-modal-overlay" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full h-[90vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <div class="text-sm font-semibold text-gray-800" id="version-modal-title">Versi</div>
                    <button type="button"
                            class="text-gray-500 hover:text-gray-800"
                            onclick="closeVersionModal()"
                            aria-label="Tutup">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div id="version-modal-body" class="p-6 overflow-y-auto module-preview max-w-none modal-scroll flex-1 min-h-0" style="max-height: calc(90vh - 52px);"></div>
            </div>
        </div>
    </div>

    @foreach($versions as $version)
        <template id="version-content-{{ $version->id }}">
            {!! $version->content_snapshot !!}
        </template>
    @endforeach

    @push('styles')
    <style>
        .module-preview {
            color: #111827;
            font-size: 0.95rem;
            line-height: 1.65;
        }
        .module-preview h3 {
            font-size: 1.125rem;
            margin: 1.25rem 0 0.5rem;
            font-weight: 600;
        }
        .module-preview h4 {
            font-size: 1rem;
            margin: 1rem 0 0.5rem;
            font-weight: 600;
        }
        .module-preview p {
            margin: 0.5rem 0;
        }
        .module-preview ul,
        .module-preview ol {
            margin: 0.5rem 0 0.5rem 1.25rem;
            padding: 0;
        }
        .module-preview table {
            width: 100%;
            border-collapse: collapse;
            margin: 0.75rem 0;
        }
        .module-preview th,
        .module-preview td {
            border: 1px solid #e5e7eb;
            padding: 0.5rem;
            vertical-align: top;
        }
        .module-preview thead th {
            background: #f9fafb;
            font-weight: 600;
        }
        .module-preview strong {
            font-weight: 600;
        }
        .module-cover-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .module-content-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .module-content {
            width: 100%;
            max-width: 210mm;
            padding: 24mm 20mm 26mm;
            box-sizing: border-box;
        }
        .module-signature {
            margin-top: 32px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            break-inside: avoid;
        }
        .module-signature-date {
            text-align: center;
            font-size: 0.85rem;
            color: #4b5563;
            margin-bottom: 14px;
        }
        .module-signature-grid {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: nowrap;
            align-items: stretch;
        }
        .module-signature-card {
            flex: 1 1 0;
            min-width: 0;
            color: #111827;
        }
        .module-signature-specimen {
            border: 2px solid #111827;
            border-radius: 16px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            line-height: 1.1;
        }
        .module-signature-logo {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            flex-shrink: 0;
        }
        .module-signature-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 6px;
        }
        .module-signature-logo-placeholder {
            font-weight: 700;
            color: #4f46e5;
        }
        .module-signature-info {
            flex: 1;
            line-height: 1.1;
        }
        .module-signature-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #4b5563;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .module-signature-role {
            font-size: 0.75rem;
            font-weight: 700;
            color: #111827;
        }
        .module-signature-note {
            font-size: 0.7rem;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .module-signature-name {
            font-weight: 700;
            font-size: 0.9rem;
        }
        .module-signature-nip {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 4px;
        }
        .module-validation-footer {
            margin-top: 24px;
            padding-top: 10px;
            border-top: 1px solid #d2cdcd;
            display: flex;
            gap: 14px;
            align-items: flex-start;
            font-size: 0.8rem;
            color: #374151;
            break-inside: avoid;
        }
        .archive-qr-wrapper {
            width: 70px;
            height: 70px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
            overflow: hidden;
            flex-shrink: 0;
        }
        .archive-qr-wrapper svg {
            width: 100%;
            height: 100%;
        }
        .module-validation-title {
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }
        .module-validation-text {
            font-size: 0.8rem;
            color: #4b5563;
            line-height: 0.9;
        }
        .module-validation-link {
            margin-top: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            word-break: break-word;
            line-height: 0.9;
        }
        .module-validation-link a {
            color: #1d4ed8;
            text-decoration: none;
        }
        .module-validation-link a:hover {
            text-decoration: underline;
        }
        .module-validation-note {
            margin-top: 6px;
            font-size: 0.75rem;
            color: #6b7280;
            line-height: 0.9;
        }
        @media (max-width: 640px) {
            .module-signature-grid {
                flex-wrap: wrap;
            }
        }
        .module-cover {
            position: relative;
            width: 100%;
            max-width: 210mm;
            min-height: 297mm;
            border-radius: 20px;
            padding: 40px 48px;
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 45%, #eef2ff 100%);
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            page-break-after: always;
            break-after: page;
        }
        .cover-orb {
            position: absolute;
            border-radius: 9999px;
            opacity: 0.25;
        }
        .cover-orb--one {
            width: 220px;
            height: 220px;
            background: #c7d2fe;
            top: -80px;
            right: -60px;
        }
        .cover-orb--two {
            width: 180px;
            height: 180px;
            background: #fde68a;
            bottom: -70px;
            left: -50px;
        }
        .cover-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: relative;
            z-index: 1;
        }
        .cover-logo {
            width: 84px;
            height: 84px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        }
        .cover-logo--spacer {
            background: transparent;
            border: none;
            box-shadow: none;
        }
        .cover-center-logo {
            display: none;
            justify-content: center;
            margin-top: 18px;
            position: relative;
            z-index: 1;
        }
        .cover-logo--center {
            width: 140px;
            height: 140px;
            border-radius: 24px;
        }
        .cover-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;
        }
        .cover-logo-placeholder {
            font-size: 1.5rem;
            font-weight: 700;
            color: #6366f1;
        }
        .cover-school {
            text-align: center;
        }
        .cover-school-name {
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #111827;
        }
        .cover-school-tag {
            margin-top: 6px;
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.3em;
            color: #4f46e5;
        }
        .cover-body {
            position: relative;
            z-index: 1;
            margin-top: 24px;
        }
        .cover-kicker {
            font-size: 0.75rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 600;
        }
        .cover-title {
            margin-top: 14px;
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
            line-height: 1.25;
        }
        .cover-subject {
            margin-top: 8px;
            font-size: 1rem;
            font-weight: 600;
            color: #4b5563;
        }
        .cover-divider {
            margin-top: 18px;
            height: 3px;
            width: 80px;
            background: linear-gradient(90deg, #6366f1, #a5b4fc);
            border-radius: 9999px;
        }
        .cover-meta {
            margin-top: 26px;
            border-top: 1px dashed #e5e7eb;
            padding-top: 18px;
        }
        .cover-meta-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 8px 0;
            font-size: 0.85rem;
            border-bottom: 1px dashed #f3f4f6;
        }
        .cover-meta-row:last-child {
            border-bottom: none;
        }
        .cover-meta-label {
            color: #6b7280;
            font-weight: 600;
        }
        .cover-meta-value {
            color: #111827;
            font-weight: 600;
            text-align: right;
        }
        .cover-footer {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.75rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 600;
        }
        .cover-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: #9ca3af;
        }
        .module-cover--center-logo .cover-top {
            justify-content: center;
        }
        .module-cover--center-logo .cover-logo--side,
        .module-cover--center-logo .cover-logo--spacer {
            display: none;
        }
        .module-cover--center-logo .cover-school {
            text-align: center;
        }
        .module-cover--center-logo .cover-center-logo {
            display: flex;
        }
        .module-cover--center-logo .cover-body {
            margin-top: 20px;
        }
        .module-cover--minimal {
            background: #ffffff;
            box-shadow: none;
        }
        .module-cover--minimal .cover-orb {
            display: none;
        }
        .module-cover--minimal .cover-top {
            justify-content: flex-start;
        }
        .module-cover--minimal .cover-school {
            text-align: left;
        }
        .module-cover--minimal .cover-logo {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            box-shadow: none;
        }
        .module-cover--minimal .cover-title {
            font-size: 1.8rem;
        }
        .module-cover--minimal .cover-divider {
            width: 56px;
            background: #111827;
        }
        .module-cover--minimal .cover-footer {
            letter-spacing: 0.12em;
        }
        .module-cover--sunrise {
            background:
                radial-gradient(circle at 18% 18%, rgba(251, 191, 36, 0.18), transparent 45%),
                radial-gradient(circle at 82% 10%, rgba(244, 63, 94, 0.16), transparent 40%),
                linear-gradient(135deg, #fff7ed 0%, #fffbeb 45%, #ffe4e6 100%);
            border-color: #fed7aa;
        }
        .module-cover--sunrise .cover-orb--one {
            background: #fdba74;
            opacity: 0.35;
            top: -90px;
            right: -70px;
        }
        .module-cover--sunrise .cover-orb--two {
            background: #fda4af;
            opacity: 0.3;
            bottom: -80px;
            left: -60px;
        }
        .module-cover--sunrise .cover-school-tag {
            color: #c2410c;
        }
        .module-cover--sunrise .cover-divider {
            background: linear-gradient(90deg, #f97316, #fb7185);
        }
        .module-cover--sunrise .cover-footer {
            color: #9a3412;
        }
        .module-cover--ocean {
            background:
                radial-gradient(circle at 85% 15%, rgba(59, 130, 246, 0.18), transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(14, 165, 233, 0.18), transparent 45%),
                linear-gradient(135deg, #ecfeff 0%, #e0f2fe 45%, #dbeafe 100%);
            border-color: #bae6fd;
        }
        .module-cover--ocean .cover-orb--one {
            background: #7dd3fc;
            opacity: 0.28;
            top: -100px;
            right: -80px;
        }
        .module-cover--ocean .cover-orb--two {
            background: #a5b4fc;
            opacity: 0.25;
            bottom: -70px;
            left: -50px;
        }
        .module-cover--ocean .cover-school-tag {
            color: #0369a1;
        }
        .module-cover--ocean .cover-divider {
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
        }
        .module-cover--ocean .cover-footer {
            color: #0f766e;
        }
        @media print {
            .module-cover {
                box-shadow: none;
                border: 1px solid #d1d5db;
            }
        }
        .module-section {
            position: relative;
        }
        .module-section + .module-section {
            margin-top: 1.5rem;
        }
        .module-section .section-body {
            transition: filter 0.3s ease;
        }
        .module-section.is-locked .section-body {
            filter: blur(4px);
            pointer-events: none;
        }
        .module-section .section-lock {
            display: none;
        }
        .module-section.is-locked .section-lock {
            display: flex;
            position: absolute;
            inset: 0;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.7);
            color: #6b7280;
            font-size: 0.75rem;
            font-weight: 600;
            pointer-events: none;
        }
        .section-sentinel {
            height: 1px;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
        .modal-scroll::-webkit-scrollbar { width: 8px; }
        .modal-scroll::-webkit-scrollbar-track { background: #f3f4f6; }
        .modal-scroll::-webkit-scrollbar-thumb { background: #cbd5f5; border-radius: 4px; }
        @keyframes gradient { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .animate-gradient { background-size: 200% 200%; animation: gradient 3s ease infinite; }
    </style>
    @endpush

    @push('scripts')
    <script>
        window.reviewPage = function(config) {
            return {
                checklist: (config && config.checklist) ? config.checklist : [],
                userPrompt: '',
                isOwner: @json((bool) $isOwner),
                materialStatus: @json($material->status ?? 'draft'),
                isLockedStatus: @json($isLockedStatus),
                isProcessing: false,
                aiProgress: 0,
                aiTopic: @json($material->title ?? 'Modul'),
                statusMessage: 'Menghubungi server AI...',
                messages: [
                    'Menganalisis instruksi revisi...',
                    'Menyelaraskan struktur modul...',
                    'Memperbaiki bagian yang diminta...',
                    'Merapikan format konten...',
                    'Finishing revisi...'
                ],
                gateDuration: 120,
                gateSecondsLeft: 120,
                gateStarted: false,
                gateComplete: false,
                sections: [],
                sectionCount: 0,
                currentSectionIndex: 0,
                gateCompletedFromServer: @json(!empty($material->gate_completed_at)),
                savedGateIndex: @json($material->gate_section_index ?? 0),
                minGateDuration: 60,
                maxGateDuration: 240,
                sectionDurations: [],

                get progress() {
                    if (!this.checklist || this.checklist.length === 0) return 0;
                    const reviewedCount = this.checklist.filter(i => i.reviewed).length;
                    return (reviewedCount / this.checklist.length) * 100;
                },
                get canFinish() {
                    return this.checklist.length === 0 || this.progress >= 100;
                },
                get gateProgress() {
                    if (!this.gateStarted) return 0;
                    return ((this.currentGateDuration - this.gateSecondsLeft) / this.currentGateDuration) * 100;
                },
                get currentGateDuration() {
                    return this.sectionDurations[this.currentSectionIndex] ?? this.gateDuration;
                },
                get finishLabel() {
                    if (this.materialStatus === 'approved') return 'Modul Sudah Disetujui';
                    if (this.materialStatus === 'pending') return 'Menunggu Persetujuan';
                    return 'Selesai Review & Ajukan';
                },
                syncCoverPreview(value) {
                    const cover = document.querySelector('.module-cover');
                    if (!cover) return;
                    const normalized = (value || 'classic').toString().replace('_', '-');
                    Array.from(cover.classList).forEach((cls) => {
                        if (cls.startsWith('module-cover--')) {
                            cover.classList.remove(cls);
                        }
                    });
                    cover.classList.add(`module-cover--${normalized}`);
                },

                initGate() {
                    this.sections = [];
                    this.currentSectionIndex = 0;
                    this.buildSections();
                    this.sectionCount = this.sections.length;
                    if (this.sectionCount === 0 || !('IntersectionObserver' in window)) {
                        this.gateComplete = true;
                        this.clearGateState();
                        return;
                    }

                    if (this.gateCompletedFromServer) {
                        this.gateComplete = true;
                        this.currentSectionIndex = Math.max(this.sectionCount - 1, 0);
                        this.unlockAllSections();
                        return;
                    }

                    this.loadGateState();
                    this.lockSections();
                    this.setupSectionObserver();
                },

                buildSections() {
                    const container = document.querySelector('.module-preview');
                    if (!container) return;

                    const nodes = Array.from(container.childNodes);
                    const hasH3 = container.querySelectorAll('h3').length > 0;
                    const hasH4 = container.querySelectorAll('h4').length > 0;
                    const splitTags = hasH3 ? ['H3'] : (hasH4 ? ['H4'] : []);
                    container.innerHTML = '';

                    let sectionIndex = -1;
                    let sectionEl = null;
                    let bodyEl = null;

                    const startSection = () => {
                        sectionIndex += 1;
                        sectionEl = document.createElement('div');
                        sectionEl.className = 'module-section';
                        sectionEl.dataset.index = sectionIndex;

                        bodyEl = document.createElement('div');
                        bodyEl.className = 'section-body';
                        sectionEl.appendChild(bodyEl);

                        const lockEl = document.createElement('div');
                        lockEl.className = 'section-lock';
                        lockEl.textContent = 'Bagian terkunci. Baca bagian sebelumnya terlebih dahulu.';
                        sectionEl.appendChild(lockEl);

                        const sentinel = document.createElement('div');
                        sentinel.className = 'section-sentinel';
                        sentinel.dataset.index = sectionIndex;
                        sectionEl.appendChild(sentinel);

                        container.appendChild(sectionEl);
                        this.sections.push(sectionEl);
                    };

                    startSection();

                    nodes.forEach(node => {
                        if (
                            node.nodeType === 1 &&
                            splitTags.includes(node.tagName) &&
                            bodyEl.childNodes.length > 0
                        ) {
                            startSection();
                        }
                        bodyEl.appendChild(node);
                    });

                    this.sectionDurations = this.sections.map(section => {
                        const text = section.querySelector('.section-body')?.innerText || '';
                        const words = text.trim().split(/\s+/).filter(Boolean).length;
                        const seconds = this.minGateDuration + Math.ceil(words / 10);
                        return Math.min(this.maxGateDuration, Math.max(this.minGateDuration, seconds));
                    });
                    if (this.sectionDurations.length > 0) {
                        this.sectionDurations[0] = 0;
                    }
                    if (this.sectionDurations.length > 1) {
                        this.sectionDurations[1] = 20;
                    }
                },

                lockSections() {
                    this.sections.forEach((section, index) => {
                        if (index > this.currentSectionIndex) {
                            section.classList.add('is-locked');
                        } else {
                            section.classList.remove('is-locked');
                        }
                    });
                },

                unlockAllSections() {
                    this.sections.forEach(section => {
                        section.classList.remove('is-locked');
                    });
                },

                setupSectionObserver() {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (!entry.isIntersecting) return;
                            const index = parseInt(entry.target.dataset.index, 10);
                            if (index === this.currentSectionIndex) {
                                this.startSectionTimer();
                            }
                        });
                    }, { root: null, threshold: 0.2 });

                    this.sections.forEach(section => {
                        const sentinel = section.querySelector('.section-sentinel');
                        if (sentinel) observer.observe(sentinel);
                    });
                },

                submit(action) {
                    const finalInput = document.getElementById('final_checklist');
                    if (finalInput) finalInput.value = JSON.stringify(this.checklist);

                    const actionInput = document.getElementById('form_action');
                    if (actionInput) actionInput.value = action;

                    if (action === 'ai_refine') {
                        if (!this.userPrompt || this.userPrompt.trim() === '') {
                            alert('Prompt AI masih kosong.');
                            return;
                        }
                        if (!confirm('AI akan merevisi modul sesuai instruksi Anda. Lanjutkan?')) return;
                        this.startAiLoading();
                        setTimeout(() => document.getElementById('reviewForm').submit(), 500);
                        return;
                    }

                    if (action === 'finish_review') {
                        if (!this.canFinish || !this.gateComplete) return;
                    }

                    document.getElementById('reviewForm').submit();
                },

                startAiLoading() {
                    this.isProcessing = true;
                    this.aiProgress = 0;

                    const duration = 22000;
                    const interval = 250;
                    const increment = 95 / (duration / interval);

                    const timer = setInterval(() => {
                        if (this.aiProgress < 95) {
                            this.aiProgress += increment;
                            const msgIndex = Math.floor((this.aiProgress / 100) * this.messages.length);
                            if (this.messages[msgIndex]) this.statusMessage = this.messages[msgIndex];
                        } else {
                            clearInterval(timer);
                        }
                    }, interval);
                },

                startSectionTimer() {
                    if (this.gateStarted || this.gateComplete) return;
                    if (this.currentGateDuration <= 0) {
                        this.advanceSection();
                        return;
                    }
                    this.gateStarted = true;
                    this.gateSecondsLeft = this.currentGateDuration;

                    const timer = setInterval(() => {
                        if (this.gateSecondsLeft <= 1) {
                            this.gateSecondsLeft = 0;
                            clearInterval(timer);
                            this.advanceSection();
                        } else {
                            this.gateSecondsLeft -= 1;
                        }
                    }, 1000);
                },

                advanceSection() {
                    if (this.currentSectionIndex >= this.sectionCount - 1) {
                        this.gateComplete = true;
                        this.unlockAllSections();
                        this.notifyGateComplete();
                        return;
                    }

                    this.currentSectionIndex += 1;
                    this.saveGateState();
                    this.gateStarted = false;
                    this.gateSecondsLeft = this.currentGateDuration;
                    this.lockSections();
                },

                formatSeconds(seconds) {
                    const mins = Math.floor(seconds / 60);
                    const secs = seconds % 60;
                    return `${mins}:${secs.toString().padStart(2, '0')}`;
                },

                notifyGateComplete() {
                    fetch("{{ route('lesson-plans.material.gate-complete', $material->id) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({})
                    }).catch(() => {});
                },

                loadGateState() {
                    const index = Number.isInteger(this.savedGateIndex) ? this.savedGateIndex : 0;
                    const safeIndex = Math.min(Math.max(index, 0), Math.max(this.sectionCount - 1, 0));
                    this.currentSectionIndex = safeIndex;
                    this.gateSecondsLeft = this.currentGateDuration;
                },

                saveGateState() {
                    fetch("{{ route('lesson-plans.material.gate-progress', $material->id) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ index: this.currentSectionIndex })
                    }).catch(() => {});
                },

                clearGateState() {
                    this.gateStarted = false;
                    this.gateSecondsLeft = 0;
                },

                
            };
        };
        
        if (window.Alpine) {
            window.Alpine.data('reviewPage', window.reviewPage);
        }

        function openVersionModal(versionId, title) {
            const modal = document.getElementById('version-modal');
            const modalBody = document.getElementById('version-modal-body');
            const modalTitle = document.getElementById('version-modal-title');
            const template = document.getElementById('version-content-' + versionId);

            if (!modal || !modalBody || !modalTitle || !template) return;

            modalTitle.textContent = title || 'Versi Modul';
            modalBody.innerHTML = template.innerHTML;
            modal.classList.remove('hidden');
            modalBody.scrollTop = 0;
            document.body.classList.add('overflow-hidden');
            document.documentElement.classList.add('overflow-hidden');
        }

        function closeVersionModal() {
            const modal = document.getElementById('version-modal');
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            document.documentElement.classList.remove('overflow-hidden');
        }

        window.openVersionModal = openVersionModal;
        window.closeVersionModal = closeVersionModal;

        document.addEventListener('DOMContentLoaded', () => {
            const overlay = document.getElementById('version-modal-overlay');
            if (overlay) {
                overlay.addEventListener('click', closeVersionModal);
            }
        });
    </script>
    @endpush
</x-app-layout>
