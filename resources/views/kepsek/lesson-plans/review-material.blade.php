<x-app-layout>
    <x-slot name="header">
        @php
            $level = 'SMA';
            if (\Illuminate\Support\Str::contains($material->plan->title, 'SMK')) $level = 'SMK';
            if (\Illuminate\Support\Str::contains($material->plan->title, 'MA'))  $level = 'MA';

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
                <a href="{{ route('kepsek.lesson-plans.show', $material->plan->id) }}" class="text-sm text-gray-600 hover:text-gray-900 flex items-center px-3 py-2 rounded-full border border-gray-200 hover:border-gray-300 bg-white shadow-sm">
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
                                        <div class="mt-3">
                                            <button type="button"
                                                    @click="openVersionModal('{{ $version->id }}', 'Versi #{{ $version->version_number }}')"
                                                    class="w-full text-center text-xs font-semibold px-3 py-2 rounded-lg border border-gray-200 hover:border-gray-300 text-gray-700 bg-white">
                                                Lihat Versi Ini
                                            </button>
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
        $checklistData = $material->review_checklist;
        if (is_null($checklistData)) $checklistData = [];
        if (is_string($checklistData)) $checklistData = json_decode($checklistData, true) ?? [];

        $checklistData = array_map(function($item) {
            return [
                'title' => $item['title'] ?? 'Poin Review',
                'reviewed' => (bool) ($item['reviewed'] ?? false)
            ];
        }, $checklistData);
        $materialStatus = $material->status ?? $material->plan->status ?? 'draft';
        $curriculumReviewed = !empty($material->curriculum_reviewed_at);
    @endphp

    <div class="bg-gray-100">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="space-y-4">
                @if(session('success'))
                    <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
                @endif
            </div>

            <div class="grid gap-4 lg:grid-cols-12 mt-4">
                <div class="lg:col-span-3 space-y-4">
                    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                        <div class="bg-blue-50 border border-blue-100 rounded-md p-3 mb-4 text-xs text-blue-800 shadow-sm">
                            <p><strong>Checklist Guru:</strong> Menampilkan hasil checklist dari guru pemilik modul.</p>
                        </div>

                        <div class="mb-4 space-y-2">
                            @forelse($checklistData as $item)
                                <label class="flex items-start space-x-2 p-2 rounded border border-gray-100 bg-gray-50">
                                    <input type="checkbox"
                                           disabled
                                           @checked($item['reviewed'])
                                           class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm">
                                    <span class="text-xs text-gray-700 leading-snug">{{ $item['title'] }}</span>
                                </label>
                            @empty
                                <p class="text-xs text-gray-500">Checklist belum tersedia.</p>
                            @endforelse
                        </div>

                        <p class="text-[11px] text-gray-500">
                            {{ $material->reviewed_at ? 'Terakhir direview: ' . $material->reviewed_at->format('d M Y H:i') : 'Belum ada tanda selesai review.' }}
                        </p>
                    </div>

                    @php
                        $isApprovedExport = ($material->status ?? $material->plan->status ?? 'draft') === 'approved';
                    @endphp
                    @if($isApprovedExport)
                        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Ekspor Modul</p>
                                    <p class="text-xs text-gray-500">Download modul dalam format PDF.</p>
                                </div>
                                <span class="text-[10px] px-2 py-1 rounded-full bg-indigo-100 text-indigo-700 border border-indigo-200">Export</span>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('lesson-plans.material.download-pdf', $material->id) }}" target="_blank" rel="noopener"
                                   class="w-full inline-flex justify-center items-center px-4 py-2 text-xs font-semibold rounded-lg border border-indigo-200 text-indigo-600 bg-indigo-50 hover:bg-indigo-100">
                                    Download PDF
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(!empty($requiresCurriculumReview))
                        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Catatan Kurikulum</p>
                                    <p class="text-xs text-gray-500">Arahan perbaikan dari kurikulum.</p>
                                </div>
                                <span class="text-[10px] px-2 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">Catatan</span>
                            </div>
                            @if($material->curriculumNotes->isNotEmpty())
                                <div class="mt-4 space-y-3">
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
                                  <p class="text-xs text-gray-500">Catatan review untuk guru.</p>
                            </div>
                            <span class="text-[10px] px-2 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">Catatan</span>
                        </div>
                        <form method="POST" action="{{ route('kepsek.lesson-plans.notes.store', $material->plan->id) }}" class="mt-3 space-y-3">
                            @csrf
                            <textarea name="note"
                                      rows="5"
                                      class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Tulis catatan review...">{{ old('note') }}</textarea>
                            <button type="submit"
                                    class="w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg shadow transition-colors bg-slate-800 text-white hover:bg-slate-900">
                                Simpan Catatan
                            </button>
                        </form>
                        @if($material->plan->headmasterNotes->isNotEmpty())
                            <div class="mt-4 border-t border-gray-100 pt-3 space-y-3">
                                @foreach($material->plan->headmasterNotes as $note)
                                    <div class="text-xs text-gray-600">
                                        <div class="flex items-center justify-between">
                                            <span class="font-semibold text-gray-700">{{ $note->creator?->name ?? 'Kepala Sekolah' }}</span>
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

                      <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                          <div class="flex items-start justify-between gap-2">
                              <div>
                                  <p class="text-sm font-semibold text-gray-800">Persetujuan Kepala Sekolah</p>
                                  <p class="text-xs text-gray-500">Hanya bisa menyetujui jika modul berstatus pending.</p>
                            </div>
                            <span class="text-[10px] px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">Approve</span>
                        </div>
                        @if($materialStatus === 'pending')
                            @if(!empty($requiresCurriculumReview) && !$curriculumReviewed)
                                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-700">
                                    Menunggu konfirmasi review dari kurikulum sebelum bisa disetujui.
                                </div>
                                <button type="button" disabled class="mt-3 w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg border border-gray-200 text-gray-400 bg-gray-100 cursor-not-allowed">
                                    Menunggu Review Kurikulum
                                </button>
                            @else
                                <form method="POST" action="{{ route('kepsek.lesson-plans.materials.approve', $material->id) }}" class="mt-3 space-y-3">
                                    @csrf
                                    <label class="flex items-start gap-2 text-xs text-gray-700">
                                        <input type="checkbox" name="confirm_approve" required class="mt-1 rounded border-gray-300 text-emerald-600 shadow-sm">
                                        <span>Saya menyetujui modul ajar ini untuk disahkan.</span>
                                    </label>
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg shadow transition-colors bg-emerald-600 text-white hover:bg-emerald-700">
                                        Setujui Modul
                                    </button>
                                </form>
                            @endif
                        @elseif($materialStatus === 'approved')
                            <p class="mt-3 text-[11px] text-gray-500">Status modul: {{ strtoupper($materialStatus) }}.</p>
                            <button type="button" disabled class="mt-3 w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg border border-gray-200 text-gray-400 bg-gray-100 cursor-not-allowed">
                                Modul Sudah Disetujui
                            </button>
                        @else
                            <p class="mt-3 text-[11px] text-gray-500">Status modul: {{ strtoupper($materialStatus) }}.</p>
                            <button type="button" disabled class="mt-3 w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg border border-gray-200 text-gray-400 bg-gray-100 cursor-not-allowed">
                                Menunggu Pengajuan Guru
                            </button>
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
        </div>
    </div>

    <div id="version-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
        <div id="version-modal-overlay" class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full h-[90vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <div class="text-sm font-semibold text-gray-800" id="version-modal-title">Versi</div>
                    <button type="button" onclick="closeVersionModal()" class="text-xs font-semibold text-gray-500 hover:text-gray-700">Tutup</button>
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
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 3px; }
        .modal-scroll::-webkit-scrollbar { width: 8px; }
        .modal-scroll::-webkit-scrollbar-track { background: #f3f4f6; }
        .modal-scroll::-webkit-scrollbar-thumb { background: #cbd5f5; border-radius: 4px; }
    </style>
    @endpush

    @push('scripts')
    <script>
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
