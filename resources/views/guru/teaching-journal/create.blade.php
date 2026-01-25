<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500 font-bold">Teaching Mode</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jurnal Mengajar - Mulai Sesi</h2>
                <p class="text-xs text-gray-500">Tahun Ajaran: {{ $activeYear->name ?? 'Aktif' }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('teaching-journal.index') }}" class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:text-gray-800 hover:border-gray-300 bg-white">Kembali ke Jadwal</a>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">Guru Aktif</span>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-emerald-50 py-3">
        <div class="max-w-none mx-auto px-3 sm:px-4 lg:px-6">
            <div class="bg-white/80 backdrop-blur rounded-3xl shadow-xl border border-white/60 p-4 sm:p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <script>
                    window.journalSeed = {
                        students: @json($students),
                        assessments: @json($assessments),
                        customAssessments: [],
                        classSubjects: @json($classSubjects),
                        lessonPlanMaterials: @json($lessonPlanMaterials),
                        attendanceSummary: @json($attendanceSummary ?? []),
                        materialScores: @json($materialScores ?? []),
                        summativeBaseTotals: @json($summativeBaseTotals ?? []),
                        finalFeedback: @json($finalFeedback ?? []),
                        competencyThreshold: @json($competencyThreshold ?? 75),
                        previousScoresEditable: @json($previousScoresEditable ?? false),
                        scoresLocked: @json($scoresLocked ?? false),
                        lastMeetingConfirmed: false,
                        canMarkLastMeeting: false,
                        selectedSchedule: @json($selectedSchedule),
                        selectedDate: @json($selectedDate),
                        selectedClassSubjectId: @json($selectedClassSubjectId),
                        selectedMaterialId: @json($selectedMaterialId),
                        meetingNumber: @json($meetingNumber ?? null),
                        dataUrl: @json(route('teaching-journal.data')),
                        aiReviewUrlTemplate: @json(route('teaching-journal.ai-review', ['session' => '__SESSION__'])),
                        aiDescriptionUrlTemplate: @json(route('teaching-journal.ai-description', ['session' => '__SESSION__'])),
                        aiFinalReviewUrlTemplate: @json(route('teaching-journal.ai-review-final', ['session' => '__SESSION__'])),
                        aiFinalDescriptionUrlTemplate: @json(route('teaching-journal.ai-description-final', ['session' => '__SESSION__'])),
                        csrfToken: @json(csrf_token())
                    };
                </script>

                <form id="journalForm"
                      method="POST"
                      action="{{ route('teaching-journal.store') }}"
                      x-data="journalSession(window.journalSeed || {})"
                      x-init="init()"
                      class="space-y-8">
                    @csrf
                    <input type="hidden" name="attendance_payload" :value="JSON.stringify(statuses)">
                    <input type="hidden" name="scores_payload" :value="JSON.stringify(scoresPayload())">
                    <input type="hidden" name="previous_scores_payload" :value="JSON.stringify(previousScoresPayload())">
                    <input type="hidden" name="previous_competency_payload" :value="JSON.stringify(previousCompetencyPayload())">
                    <input type="hidden" name="previous_weights_payload" :value="JSON.stringify(previousWeightsPayload())">
                    <input type="hidden" name="competency_payload" :value="JSON.stringify(competencyPayload())">
                    <input type="hidden" name="is_last_meeting" :value="(lastMeetingConfirmed && canMarkLastMeeting) ? '1' : ''">
                    <input type="hidden" name="assessments_payload" :value="JSON.stringify(assessmentsPayload())">
                    <input type="hidden" name="schedule_entry_id" :value="selectedSchedule?.id || ''">
                    <input type="hidden" name="session_date" :value="sessionDate">
                    <input type="hidden" name="previous_session_id" :value="previousSession?.id || ''">
                    <input type="hidden" name="confirm_lock" :value="confirmLock ? '1' : ''">
                    <input type="hidden" name="save_action" :value="saveAction">
                    <template x-if="setupSaved">
                        <div>
                            <input type="hidden" name="class_subject_id" :value="selectedClass">
                            <input type="hidden" name="lesson_plan_material_id" :value="selectedMaterial">
                        </div>
                    </template>

                    <div class="bg-white/90 rounded-3xl border border-white/60 shadow-md p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-indigo-500 font-bold">Jadwal Terpilih</p>
                                <h3 class="text-lg font-bold text-gray-800" x-text="scheduleHeadline()"></h3>
                                <p class="text-xs text-gray-600" x-text="selectedModuleLine()"></p>
                                <p class="text-xs text-gray-500" x-text="selectedMeetingLine()"></p>
                                <p class="text-[11px] text-gray-400" x-text="scheduleSubline()"></p>
                            </div>
                            <span class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-semibold">Sesi Mengajar</span>
                        </div>
                        <div class="mt-4 grid sm:grid-cols-3 gap-3 text-sm">
                            <div class="rounded-2xl border border-gray-200 bg-white px-4 py-3">
                                <p class="text-xs text-gray-500">Tanggal</p>
                                <p class="font-semibold text-gray-800" x-text="formattedDate(sessionDate)"></p>
                            </div>
                            <div class="rounded-2xl border border-gray-200 bg-white px-4 py-3">
                                <p class="text-xs text-gray-500">Waktu</p>
                                <p class="font-semibold text-gray-800" x-text="scheduleTime()"></p>
                            </div>
                            <div class="rounded-2xl border border-gray-200 bg-white px-4 py-3">
                                <p class="text-xs text-gray-500">Kelas dan Mapel</p>
                                <p class="font-semibold text-gray-800" x-text="scheduleClassLabel()"></p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-lg font-bold text-gray-800">Menu Jurnal</h3>
                            <div class="text-xs text-gray-500">Mode mobile-friendly untuk guru di kelas</div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button"
                                    @click="setTab(1)"
                                    class="px-4 py-2 rounded-xl text-sm font-semibold border transition"
                                    :class="step === 1 ? 'bg-indigo-600 text-white border-indigo-600 shadow' : 'bg-white text-gray-600 border-gray-200 hover:border-indigo-300 hover:text-indigo-600'">
                                Setup Sesi
                            </button>
                            <button type="button"
                                    @click="setTab(2)"
                                    class="px-4 py-2 rounded-xl text-sm font-semibold border transition"
                                    :disabled="isTabDisabled(2)"
                                    :class="isTabDisabled(2) ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed' : (step === 2 ? 'bg-indigo-600 text-white border-indigo-600 shadow' : 'bg-white text-gray-600 border-gray-200 hover:border-indigo-300 hover:text-indigo-600')">
                                Presensi & Absensi
                            </button>
                            <button type="button"
                                    @click="setTab(3)"
                                    class="px-4 py-2 rounded-xl text-sm font-semibold border transition"
                                    :disabled="isTabDisabled(3)"
                                    :class="isTabDisabled(3) ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed' : (step === 3 ? 'bg-indigo-600 text-white border-indigo-600 shadow' : 'bg-white text-gray-600 border-gray-200 hover:border-indigo-300 hover:text-indigo-600')">
                                Penilaian
                            </button>
                            <button type="button"
                                    @click="setTab(4)"
                                    class="px-4 py-2 rounded-xl text-sm font-semibold border transition"
                                    :disabled="isTabDisabled(4)"
                                    :class="isTabDisabled(4) ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed' : (step === 4 ? 'bg-indigo-600 text-white border-indigo-600 shadow' : 'bg-white text-gray-600 border-gray-200 hover:border-indigo-300 hover:text-indigo-600')">
                                Refleksi
                            </button>
                        </div>
                    </div>

                    <div x-show="step === 1" x-cloak class="grid gap-6" id="setup-section">
                        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 sm:p-6">
                            <h4 class="text-sm font-bold text-indigo-800 uppercase tracking-wide mb-4">Setup Sesi</h4>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-semibold text-gray-600">Pilih Kelas</label>
                                    <template x-if="scheduleLocked">
                                        <div class="mt-1">
                                            <input type="hidden" name="class_subject_id" :value="selectedClass">
                                            <div class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700" x-text="selectedClassLabel()"></div>
                                        </div>
                                    </template>
                                    <template x-if="!scheduleLocked">
                                        <select name="class_subject_id" x-model="selectedClass" @change="onClassChange()"
                                                :disabled="setupSaved"
                                                class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm disabled:bg-gray-100 disabled:text-gray-500 disabled:cursor-not-allowed">
                                            <option value="">Pilih kelas...</option>
                                            <template x-for="cs in classSubjects" :key="cs.id">
                                                <option :value="String(cs.id)" x-text="(cs.student_class?.name || 'Kelas') + ' - ' + (cs.subject?.name || 'Mapel')"></option>
                                            </template>
                                        </select>
                                    </template>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-gray-600">Pilih Modul Ajar</label>
                                    <select name="lesson_plan_material_id" x-model="selectedMaterial" @change="onMaterialChange()"
                                            :disabled="setupSaved"
                                            class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm disabled:bg-gray-100 disabled:text-gray-500 disabled:cursor-not-allowed">
                                        <option value="">Pilih modul...</option>
                                        <template x-for="material in lessonPlanMaterials" :key="material.id">
                                            <option :value="String(material.id)" x-text="materialLabel(material)"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3 text-sm text-indigo-700 font-semibold" x-show="meetingNumber">
                                Pertemuan ke <span x-text="meetingNumber"></span> untuk modul ini.
                            </div>
                            <div class="mt-4">
                                <label class="text-xs font-semibold text-gray-600">Catatan awal / rencana materi</label>
                                <textarea name="note" x-model="note"
                                          rows="3"
                                          class="mt-1 w-full rounded-2xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                          placeholder="Tuliskan rencana singkat, tujuan, atau fokus utama sesi ini..."></textarea>
                            </div>
                            <div class="mt-4">
                                <label class="flex items-start gap-2 text-sm text-gray-600">
                                    <input type="checkbox" x-model="confirmLock" @change="enforceTabAccess()" :disabled="setupSaved" class="mt-1 rounded border-gray-300 text-indigo-600 disabled:cursor-not-allowed">
                                    <span>Modul ajar yang dipilih akan dikunci untuk pertemuan ini. Pastikan modul sudah tepat.</span>
                                </label>
                            </div>
                            <div class="mt-4 flex flex-wrap items-center gap-3">
                                <button type="button"
                                        @click="saveSetup()"
                                        :disabled="!canSaveSetup() || setupSaved"
                                        class="px-4 py-2 rounded-xl text-sm font-semibold transition"
                                        :class="(!canSaveSetup() || setupSaved) ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow'">
                                    Simpan Setup
                                </button>
                                <span class="text-xs text-emerald-600 font-semibold" x-show="setupSaved">Setup tersimpan. Modul terkunci.</span>
                            </div>
                        </div>
                    </div>

                    <div x-show="step === 2" x-cloak class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-bold text-indigo-800 uppercase tracking-wide">Presensi & Absensi</h4>
                            <p class="text-xs text-gray-500" x-show="attendanceEditable()">Klik status untuk mengubah</p>
                            <p class="text-xs text-rose-500 font-semibold" x-show="!attendanceEditable()">Presensi terkunci karena jadwal sudah lewat.</p>
                        </div>
                        <div class="space-y-3">
                            <div class="space-y-3 sm:hidden">
                                <template x-for="(student, index) in students" :key="'mobile-att-' + student.id">
                                    <div class="rounded-2xl border border-gray-200 bg-white p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <div class="text-[10px] uppercase text-gray-400" x-text="'Siswa #' + (index + 1)"></div>
                                                <div class="text-sm font-semibold text-gray-800" x-text="student.name"></div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-[10px] uppercase text-gray-400">Rekap</div>
                                                <div class="text-xs font-semibold text-gray-700" x-text="studentAttendanceRecap(student.id)"></div>
                                            </div>
                                        </div>
                                        <div class="mt-3 flex items-center justify-between gap-2 text-[11px] text-gray-500">
                                            <div>
                                                <div class="text-[10px] uppercase text-gray-400" x-text="previousAttendanceHeader()"></div>
                                                <span class="mt-1 inline-flex items-center justify-center min-w-[28px] rounded-lg border border-gray-200 bg-gray-100 px-2 py-1 text-[11px] font-semibold"
                                                      x-text="previousAttendanceLabel(student.id)"></span>
                                            </div>
                                            <div class="text-[10px] uppercase text-gray-400" x-text="currentAttendanceHeader()"></div>
                                        </div>
                                        <div class="mt-2 flex flex-wrap gap-1">
                                            <template x-for="status in ['hadir','sakit','izin','alpa']" :key="'mobile-att-status-' + student.id + '-' + status">
                                                <button type="button"
                                                        @click.stop="setStatus(student.id, status)"
                                                        :disabled="!attendanceEditable()"
                                                        class="text-[11px] font-semibold px-2 py-1 rounded-lg border transition"
                                                        :class="statusClass(student.id, status)">
                                                    <span x-text="statusShortLabel(status)"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                                        <template x-if="isLoading">
                                    <div class="rounded-2xl border border-dashed border-gray-200 bg-white px-3 py-4 text-center text-sm text-gray-500">Memuat data siswa...</div>
                                </template>
                                <template x-if="!isLoading && students.length === 0">
                                    <div class="rounded-2xl border border-dashed border-gray-200 bg-white px-3 py-4 text-center text-sm text-gray-500">Daftar siswa akan muncul setelah memilih kelas.</div>
                                </template>
                            </div>
                            <div class="hidden sm:block overflow-x-auto bg-white rounded-2xl border border-gray-200">
                                <table class="min-w-full text-xs">
                                    <thead class="bg-gray-50 text-gray-500 uppercase">
                                    <tr>
                                        <th class="px-3 py-2 text-left">No</th>
                                        <th class="px-3 py-2 text-left">Siswa</th>
                                        <th class="px-3 py-2 text-left" x-text="previousAttendanceHeader()"></th>
                                        <th class="px-3 py-2 text-left" x-text="currentAttendanceHeader()"></th>
                                        <th class="px-3 py-2 text-left">Rekap (H/S/I/A)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(student, index) in students" :key="student.id">
                                        <tr :class="competencyRowClass(student.id)">
                                            <td class="px-3 py-2 text-gray-500" x-text="index + 1"></td>
                                            <td class="px-3 py-2">
                                                <div class="font-semibold text-gray-800" x-text="student.name"></div>
                                            </td>
                                            <td class="px-3 py-2 text-gray-500">
                                                <span class="inline-flex items-center justify-center min-w-[28px] rounded-lg border border-gray-200 bg-gray-100 px-2 py-1 text-[11px] font-semibold"
                                                          x-text="previousAttendanceLabel(student.id)"></span>
                                            </td>
                                            <td class="px-3 py-2">
                                                <div class="flex flex-wrap gap-1">
                                                    <template x-for="status in ['hadir','sakit','izin','alpa']" :key="status">
                                                        <button type="button"
                                                                @click.stop="setStatus(student.id, status)"
                                                                :disabled="!attendanceEditable()"
                                                                class="text-[11px] font-semibold px-2 py-1 rounded-lg border transition"
                                                                :class="statusClass(student.id, status)">
                                                            <span x-text="statusShortLabel(status)"></span>
                                                        </button>
                                                    </template>
                                                </div>
                                            </td>
                                            <td class="px-3 py-2 text-[11px] text-gray-600 font-semibold" x-text="studentAttendanceRecap(student.id)"></td>
                                        </tr>
                                    </template>
                                    <template x-if="isLoading">
                                        <tr>
                                            <td colspan="5" class="px-3 py-4 text-center text-sm text-gray-500">Memuat data siswa...</td>
                                        </tr>
                                    </template>
                                    <template x-if="!isLoading && students.length === 0">
                                        <tr>
                                            <td colspan="5" class="px-3 py-4 text-center text-sm text-gray-500">Daftar siswa akan muncul setelah memilih kelas.</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>

                    <div x-show="step === 3" x-cloak class="space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-bold text-indigo-800 uppercase tracking-wide">Penilaian</h4>
                                <p class="text-xs text-gray-500">Daftar siswa tampil langsung, tambah kolom penilaian sesuai kebutuhan.</p>
                                <p class="text-xs text-rose-500 font-semibold mt-1" x-show="scoresLocked">Penilaian terkunci karena sudah ada pertemuan berikutnya. Isi nilai di pertemuan terakhir.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="openAssessmentModal()"
                                        :disabled="scoresLocked"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold"
                                        :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-indigo-600 text-white'">
                                    Tambah Penilaian
                                </button>
                                <button type="button"
                                        @click="submitAssessment()"
                                        :disabled="scoresLocked"
                                        class="px-3 py-1.5 rounded-lg border text-xs font-semibold"
                                        :class="scoresLocked ? 'border-gray-200 text-gray-400 cursor-not-allowed' : 'border-indigo-200 text-indigo-700 hover:border-indigo-300 hover:text-indigo-800'">
                                    Simpan Penilaian
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button"
                                    @click="setScoreTab('formative')"
                                    class="px-3 py-1.5 rounded-xl text-xs font-semibold border transition"
                                    :class="scoreTab === 'formative' ? 'bg-sky-600 text-white border-sky-600 shadow' : 'bg-white text-gray-600 border-gray-200 hover:border-sky-300 hover:text-sky-600'">
                                Formatif
                            </button>
                            <button type="button"
                                    @click="setScoreTab('summative')"
                                    class="px-3 py-1.5 rounded-xl text-xs font-semibold border transition"
                                    :class="scoreTab === 'summative' ? 'bg-amber-600 text-white border-amber-600 shadow' : 'bg-white text-gray-600 border-gray-200 hover:border-amber-300 hover:text-amber-600'">
                                Sumatif
                            </button>
                        </div>

                        <div x-show="scoreTab === 'summative'" x-cloak class="rounded-2xl border border-amber-100 bg-amber-50/60 p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <label class="flex items-start gap-2 text-sm text-amber-700">
                                    <input type="checkbox"
                                           x-model="lastMeetingConfirmed"
                                           :disabled="!canMarkLastMeeting"
                                           class="mt-1 rounded border-amber-300 text-amber-600 disabled:cursor-not-allowed">
                                    <span>Jadikan pertemuan terakhir untuk modul ini. Nilai akhir & ketuntasan akan tampil setelah diaktifkan.</span>
                                </label>
                                <span class="text-[11px] text-gray-500" x-show="!canMarkLastMeeting">Tidak bisa ditandai karena sudah ada pertemuan berikutnya.</span>
                            </div>
                        </div>
                        <div x-show="showFinalSummary()" x-cloak class="rounded-2xl border border-indigo-100 bg-indigo-50/60 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold text-indigo-600 uppercase">Feedback Akhir Modul</p>
                                    <p class="text-[11px] text-gray-500">Rangkuman akhir untuk seluruh pertemuan.</p>
                                </div>
                                <button type="button"
                                        @click="generateFinalAiReview()"
                                        :disabled="finalReviewLoading || !currentSession || !currentSession.id"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                        :class="(finalReviewLoading || !currentSession || !currentSession.id) ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-indigo-600 text-white'">
                                    <span x-show="!finalReviewLoading">Generate Feedback Akhir</span>
                                    <span x-show="finalReviewLoading">Memproses...</span>
                                </button>
                            </div>
                            <div class="mt-2 space-y-1">
                                <div class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg px-3 py-2" x-show="finalReviewMessage" x-text="finalReviewMessage"></div>
                                <div class="text-xs text-rose-700 bg-rose-50 border border-rose-100 rounded-lg px-3 py-2" x-show="finalReviewError" x-text="finalReviewError"></div>
                            </div>
                        </div>

                        <div class="sm:hidden rounded-2xl border border-gray-200 bg-white p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold text-gray-600 uppercase">Pengaturan Bobot</p>
                                    <p class="text-[11px] text-gray-500">Bobot berlaku untuk semua siswa.</p>
                                </div>
                            </div>
                            <div class="mt-3 space-y-4">
                                <div x-show="scoreTab === 'formative'" x-cloak>
                                    <p class="text-[11px] uppercase text-sky-600 font-semibold">Formatif</p>
                                    <template x-if="formativeColumns().length === 0">
                                        <div class="mt-1 text-[11px] text-gray-400">-</div>
                                    </template>
                                    <template x-for="(assessment, fIndex) in formativeColumns()" :key="'mobile-weight-form-' + assessmentKey(assessment)">
                                        <div class="mt-2 flex items-center justify-between rounded-xl border border-sky-100 bg-sky-50/40 px-3 py-2">
                                            <div>
                                                <div class="text-xs font-semibold text-gray-700" x-text="assessmentCode(fIndex, 'formative')"></div>
                                                <div class="text-[11px] text-gray-500" x-text="assessmentFullLabel(assessment)"></div>
                                            </div>
                                            <div class="flex items-center gap-2 text-[10px] text-gray-500">
                                                <span>Bobot</span>
                                               <input type="number" min="0" step="0.1"
                                                       class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                       :disabled="scoresLocked"
                                                       :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                       x-model.number="assessmentWeights[assessmentKey(assessment)]"
                                                       @input="persistWeightsDraft()">
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <div x-show="scoreTab === 'summative'" x-cloak>
                                    <p class="text-[11px] uppercase text-amber-600 font-semibold">Sumatif</p>
                                    <template x-if="summativeColumns().length === 0">
                                        <div class="mt-1 text-[11px] text-gray-400">-</div>
                                    </template>
                                    <template x-for="(assessment, sIndex) in summativeColumns()" :key="'mobile-weight-sum-' + assessmentKey(assessment)">
                                        <div class="mt-2 flex items-center justify-between rounded-xl border border-amber-100 bg-amber-50/40 px-3 py-2">
                                            <div>
                                                <div class="text-xs font-semibold text-gray-700" x-text="assessmentCode(sIndex, 'summative')"></div>
                                                <div class="text-[11px] text-gray-500" x-text="assessmentFullLabel(assessment)"></div>
                                            </div>
                                            <div class="flex items-center gap-2 text-[10px] text-gray-500">
                                                <span>Bobot</span>
                                               <input type="number" min="0" step="0.1"
                                                       class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                       :disabled="scoresLocked"
                                                       :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                       x-model.number="assessmentWeights[assessmentKey(assessment)]"
                                                       @input="persistWeightsDraft()">
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <template x-if="isLoading">
                            <div class="text-center text-sm text-gray-500 py-6 border border-dashed rounded-2xl bg-white">
                                Memuat daftar penilaian...
                            </div>
                        </template>
                        <div x-show="showAssessmentModal" x-cloak class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/40 px-4 py-6 sm:py-8">
                            <div class="w-full max-w-2xl rounded-3xl bg-white shadow-2xl border border-gray-200 p-5 sm:p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <h3 class="text-base font-semibold text-gray-800">Pilih Instrumen Penilaian</h3>
                                        <p class="text-xs text-gray-500">Centang instrumen dari modul ajar untuk sesi ini.</p>
                                    </div>
                                    <button type="button" @click="closeAssessmentModal()" class="text-xs text-gray-500 hover:text-gray-700">Tutup</button>
                                </div>

                                <div class="mt-4 max-h-[45vh] overflow-y-auto space-y-3">
                                    <template x-if="assessments.length === 0">
                                        <div class="text-sm text-gray-500 bg-gray-50 border border-dashed border-gray-200 rounded-2xl p-4 text-center">Belum ada instrumen penilaian dari modul.</div>
                                    </template>
                                    <template x-for="assessment in assessments" :key="'pick-' + assessment.id">
                                        <div class="rounded-2xl border border-gray-200 px-4 py-3 hover:border-indigo-200 hover:bg-indigo-50/40" x-init="initSelectionType(assessment)">
                                            <div class="flex flex-wrap items-start justify-between gap-3">
                                                <div>
                                                    <p class="text-sm font-semibold text-gray-700" x-text="assessmentFullLabel(assessment)"></p>
                                                    <p class="text-[11px] text-gray-500 mt-1" x-text="assessment.goal_text || '-'"></p>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <select x-model="selectionTypeById[assessment.id]"
                                                            class="rounded-xl border-gray-200 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                                                        <template x-for="group in assessmentOptionGroups" :key="'type-group-' + group.label">
                                                            <optgroup :label="group.label">
                                                                <template x-for="option in group.options" :key="'type-' + option.value">
                                                                    <option :value="option.value" x-text="option.label"></option>
                                                                </template>
                                                            </optgroup>
                                                        </template>
                                                    </select>
                                                    <button type="button" @click="addSelectedAssessment(assessment)" class="px-3 py-1 rounded-lg bg-indigo-600 text-white text-xs font-semibold">Tambah</button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <template x-if="assessmentSelectionDraft.length">
                                    <div class="mt-4 border border-gray-200 rounded-2xl p-4 bg-gray-50">
                                        <div class="text-xs font-semibold text-gray-600 uppercase">Instrumen Dipilih</div>
                                        <div class="mt-3 space-y-2">
                                            <template x-for="item in assessmentSelectionDraft" :key="'sel-' + item.key">
                                                <div class="flex items-start justify-between gap-3 rounded-xl border border-gray-200 bg-white px-3 py-2">
                                                    <div>
                                                        <p class="text-xs font-semibold text-gray-700" x-text="item.type_label"></p>
                                                        <p class="text-xs text-gray-600" x-text="item.title"></p>
                                                        <p class="text-[11px] text-gray-500" x-text="item.goal_text || '-'"></p>
                                                    </div>
                                                    <button type="button" @click="removeSelectedAssessment(item.key)" class="text-[11px] text-rose-500 font-semibold">Hapus</button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <div class="mt-5 border-t border-gray-100 pt-4">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold text-gray-700">Penilaian Kustom</p>
                                        <button type="button" @click="toggleCustomForm()" class="text-xs font-semibold text-indigo-600">Tambah Penilaian Kustom</button>
                                    </div>
                                    <div x-show="showCustomForm" x-cloak class="mt-3 bg-gray-50 border border-gray-200 rounded-2xl p-4">
                                        <div class="grid md:grid-cols-2 gap-3">
                                            <div>
                                                <label class="text-xs font-semibold text-gray-600">Jenis Penilaian</label>
                                                <select x-model="newAssessment.typeKey" class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                    <option value="">Pilih jenis...</option>
                                                    <template x-for="group in assessmentOptionGroups" :key="'custom-group-' + group.label">
                                                        <optgroup :label="group.label">
                                                            <template x-for="option in group.options" :key="'custom-opt-' + option.value">
                                                                <option :value="option.value" x-text="option.label"></option>
                                                            </template>
                                                        </optgroup>
                                                    </template>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="text-xs font-semibold text-gray-600">Nama Asesmen (opsional)</label>
                                                <input type="text" x-model="newAssessment.title" class="mt-1 w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Contoh: Proyek Mini Bab 2">
                                            </div>
                                        </div>
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <button type="button" @click="resetAssessmentForm()" class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold">Batal</button>
                                            <button type="button" @click="addAssessmentFromForm()" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold">Tambahkan</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 flex items-center justify-end gap-2">
                                    <button type="button" @click="closeAssessmentModal()" class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600">Batal</button>
                                    <button type="button" @click="applyAssessmentSelection()" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold">Gunakan Penilaian</button>
                                </div>
                            </div>
                        </div>

                        <template x-teleport="body">
                            <div x-show="aiModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4 py-6" @click.self="closeAiModal()">
                                <div class="w-full max-w-2xl rounded-3xl bg-white shadow-xl border border-white/80 p-5 sm:p-6 max-h-[calc(100vh-32px)] overflow-y-auto lg:translate-x-36">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-xs uppercase tracking-wide text-indigo-500 font-bold">Feedback AI</p>
                                            <h4 class="text-lg font-bold text-gray-800" x-text="aiModalTitle()"></h4>
                                            <p class="text-xs text-gray-500" x-text="aiModalSubtitle()"></p>
                                        </div>
                                        <button type="button" class="text-xs text-gray-500 hover:text-gray-700" @click="closeAiModal()">Tutup</button>
                                    </div>
                                    <div class="mt-4">
                                        <textarea rows="6"
                                                  class="w-full rounded-2xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                                  x-model="aiModalText"
                                                  placeholder="Belum ada deskripsi AI. Isi atau edit sesuai kebutuhan."></textarea>
                                    </div>
                                    <div class="mt-3 space-y-2">
                                        <div class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg px-3 py-2" x-show="aiModalMessage" x-text="aiModalMessage"></div>
                                        <div class="text-xs text-rose-700 bg-rose-50 border border-rose-100 rounded-lg px-3 py-2" x-show="aiModalError" x-text="aiModalError"></div>
                                    </div>
                                    <div class="mt-4 flex items-center justify-end gap-2">
                                        <button type="button" class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600" @click="closeAiModal()">Batal</button>
                                        <button type="button"
                                                class="px-4 py-2 rounded-xl text-xs font-semibold transition"
                                                :disabled="aiModalSaving"
                                                :class="aiModalSaving ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-indigo-600 text-white hover:bg-indigo-700' "
                                                @click="saveAiDescription()">
                                            <span x-show="!aiModalSaving">Simpan Feedback</span>
                                            <span x-show="aiModalSaving">Menyimpan...</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div class="space-y-4 sm:hidden">
                            <template x-for="(student, index) in students" :key="'mobile-score-' + student.id">
                                <div class="rounded-2xl border border-gray-200 bg-white p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="text-[10px] uppercase text-gray-400" x-text="'Siswa #' + (index + 1)"></div>
                                            <div class="text-sm font-semibold text-gray-800" x-text="student.name"></div>
                                        </div>
                                        <div class="text-right" x-show="showFinalSummary()">
                                            <div class="text-[10px] uppercase text-gray-400">Nilai Akhir</div>
                                            <div class="text-sm font-semibold text-gray-700" x-text="finalScore(student.id)"></div>
                                        </div>
                                    </div>
                                    <div class="mt-3 flex flex-wrap items-center gap-2">
                                        <select class="w-full rounded-lg border text-xs focus:border-indigo-500 focus:ring-indigo-500"
                                                x-show="showFinalSummary()"
                                                x-model="competencyStatus[student.id]"
                                                :disabled="scoresLocked"
                                                :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : competencySelectClass(student.id)">
                                            <option value="">Pilih status</option>
                                            <option value="tuntas">Tuntas</option>
                                            <option value="needs_guidance">Perlu Bimbingan</option>
                                        </select>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <button type="button"
                                                    x-show="showSessionFeedbackButton()"
                                                    @click="openAiModal(student, 'session')"
                                                    :disabled="!currentSession || !currentSession.id"
                                                    class="px-2 py-1 rounded-lg border text-[10px] font-semibold transition"
                                                    :class="aiButtonClass(student.id, 'session')">
                                                Sesi
                                            </button>
                                            <button type="button"
                                                    x-show="showFinalFeedbackButton()"
                                                    @click="openAiModal(student, 'final')"
                                                    :disabled="!currentSession || !currentSession.id"
                                                    class="px-2 py-1 rounded-lg border text-[10px] font-semibold transition"
                                                    :class="aiButtonClass(student.id, 'final')">
                                                Akhir
                                            </button>
                                            <div class="text-[10px] text-gray-400" x-show="showSessionFeedbackButton() && hasAiDescription(student.id, 'session')">Sesi ✓</div>
                                            <div class="text-[10px] text-gray-400" x-show="showFinalFeedbackButton() && hasAiDescription(student.id, 'final')">Akhir ✓</div>
                                        </div>
                                    </div>
                                    <div class="mt-4 space-y-4">
                                        <div x-show="scoreTab === 'formative'" x-cloak>
                                            <p class="text-[11px] uppercase text-sky-600 font-semibold">Formatif</p>
                                            <template x-if="formativeColumns().length === 0">
                                                <div class="mt-1 text-[11px] text-gray-400">-</div>
                                            </template>
                                            <template x-for="(assessment, fIndex) in formativeColumns()" :key="'mobile-form-' + student.id + '-' + assessmentKey(assessment)">
                                                <div class="mt-2 rounded-xl border border-sky-100 bg-sky-50/40 p-3">
                                                    <div class="flex items-start justify-between gap-2">
                                                        <div>
                                                            <div class="text-xs font-semibold text-gray-700" x-text="assessmentCode(fIndex, 'formative')"></div>
                                                            <div class="text-[11px] text-gray-500" x-text="assessmentFullLabel(assessment)"></div>
                                                        </div>
                                                        <button type="button"
                                                                x-show="showDeleteAssessment(assessment)"
                                                                @click.stop="removeCustomAssessment(assessmentKey(assessment))"
                                                                :disabled="scoresLocked"
                                                                class="px-2 py-0.5 rounded-md border text-[10px] font-semibold"
                                                                :class="scoresLocked ? 'border-gray-200 text-gray-400 cursor-not-allowed' : 'border-rose-200 text-rose-600 hover:text-rose-700 hover:border-rose-300'">
                                                            Hapus
                                                        </button>
                                                    </div>
                                                    <div class="mt-2 flex items-center gap-2 text-[10px] text-gray-500">
                                                        <span>Bobot</span>
                                                        <span class="text-[11px] font-semibold text-gray-700" x-text="assessmentWeights[assessmentKey(assessment)] ?? 1"></span>
                                                    </div>
                                                    <div class="mt-2 grid grid-cols-[72px_minmax(0,1fr)] items-start gap-2">
                                                    <input type="number" step="0.1" min="0"
                                                               class="w-full rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-xs"
                                                               :placeholder="scorePlaceholder(student.id, assessment)"
                                                               :disabled="scoresLocked"
                                                               :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                               x-model="scores[student.id][assessmentKey(assessment)]">
                                                        <select class="w-full rounded-lg border-gray-200 text-[10px] leading-tight focus:border-indigo-500 focus:ring-indigo-500"
                                                                title="Catatan Observasi Cepat"
                                                                :disabled="scoresLocked"
                                                                :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                x-model="scoreNotes[student.id][assessmentKey(assessment)]">
                                                            <template x-for="option in observationOptions" :key="'mobile-obsf-' + option.value">
                                                                <option :value="option.value" x-text="option.label"></option>
                                                            </template>
                                                        </select>
                                                    </div>
                                                    <div class="mt-1 text-[10px] text-gray-400" x-show="showPreviousScoreHint(student.id, assessment)">
                                                        Nilai sebelumnya: <span x-text="previousMaterialScore(student.id, assessment)"></span>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="previousFormativeColumns().length">
                                                <div class="mt-4 border-t border-sky-100 pt-3">
                                                    <div class="flex items-center justify-between text-[10px] text-gray-500">
                                                        <span class="uppercase text-sky-600 font-semibold">Formatif Sebelumnya</span>
                                                        <span x-text="previousScoreHeader()"></span>
                                                    </div>
                                                    <template x-for="(assessment, pIndex) in previousFormativeColumns()" :key="'mobile-prev-form-' + student.id + '-' + assessmentKey(assessment)">
                                                        <div class="mt-2 rounded-xl border border-sky-100 bg-white p-3">
                                                            <div class="flex items-start justify-between gap-2">
                                                                <div>
                                                                    <div class="text-xs font-semibold text-gray-700" x-text="assessmentCode(pIndex, 'formative')"></div>
                                                                    <div class="text-[11px] text-gray-500" x-text="assessmentFullLabel(assessment)"></div>
                                                                </div>
                                                            </div>
                                                            <div class="mt-2 flex items-center gap-2 text-[10px] text-gray-500">
                                                                <span>Bobot</span>
                                                                <input type="number" min="0" step="0.1"
                                                                       class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                                       :disabled="!isLastMeetingActive()"
                                                                       :class="!isLastMeetingActive() ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                       x-model.number="previousAssessmentWeights[assessmentKey(assessment)]">
                                                            </div>
                                                            <div class="mt-2">
                                                                <template x-if="previousScoresEditable">
                                                                    <input type="number" step="0.1" min="0"
                                                                           class="w-full rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-xs"
                                                                           x-model="previousScores[student.id][assessmentKey(assessment)]">
                                                                </template>
                                                                <template x-if="!previousScoresEditable">
                                                                    <div class="text-xs text-gray-600" x-text="previousScore(student.id, assessmentKey(assessment))"></div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                        <div x-show="scoreTab === 'summative'" x-cloak>
                                            <p class="text-[11px] uppercase text-amber-600 font-semibold">Sumatif</p>
                                            <template x-if="summativeColumns().length === 0">
                                                <div class="mt-1 text-[11px] text-gray-400">-</div>
                                            </template>
                                            <template x-for="(assessment, sIndex) in summativeColumns()" :key="'mobile-sum-' + student.id + '-' + assessmentKey(assessment)">
                                                <div class="mt-2 rounded-xl border border-amber-100 bg-amber-50/40 p-3">
                                                    <div class="flex items-start justify-between gap-2">
                                                        <div>
                                                            <div class="text-xs font-semibold text-gray-700" x-text="assessmentCode(sIndex, 'summative')"></div>
                                                            <div class="text-[11px] text-gray-500" x-text="assessmentFullLabel(assessment)"></div>
                                                        </div>
                                                        <button type="button"
                                                                x-show="showDeleteAssessment(assessment)"
                                                                @click.stop="removeCustomAssessment(assessmentKey(assessment))"
                                                                :disabled="scoresLocked"
                                                                class="px-2 py-0.5 rounded-md border text-[10px] font-semibold"
                                                                :class="scoresLocked ? 'border-gray-200 text-gray-400 cursor-not-allowed' : 'border-rose-200 text-rose-600 hover:text-rose-700 hover:border-rose-300'">
                                                            Hapus
                                                        </button>
                                                    </div>
                                                    <div class="mt-2 flex items-center gap-2 text-[10px] text-gray-500">
                                                        <span>Bobot</span>
                                                        <span class="text-[11px] font-semibold text-gray-700" x-text="assessmentWeights[assessmentKey(assessment)] ?? 1"></span>
                                                    </div>
                                                    <div class="mt-2 grid grid-cols-[72px_minmax(0,1fr)] items-start gap-2">
                                                    <input type="number" step="0.1" min="0"
                                                               class="w-full rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-xs"
                                                               :placeholder="scorePlaceholder(student.id, assessment)"
                                                               :disabled="scoresLocked"
                                                               :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                               x-model="scores[student.id][assessmentKey(assessment)]">
                                                        <select class="w-full rounded-lg border-gray-200 text-[10px] leading-tight focus:border-indigo-500 focus:ring-indigo-500"
                                                                title="Catatan Observasi Cepat"
                                                                :disabled="scoresLocked"
                                                                :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                x-model="scoreNotes[student.id][assessmentKey(assessment)]">
                                                            <template x-for="option in observationOptions" :key="'mobile-obss-' + option.value">
                                                                <option :value="option.value" x-text="option.label"></option>
                                                            </template>
                                                        </select>
                                                    </div>
                                                    <div class="mt-1 text-[10px] text-gray-400" x-show="showPreviousScoreHint(student.id, assessment)">
                                                        Nilai sebelumnya: <span x-text="previousMaterialScore(student.id, assessment)"></span>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="previousSummativeColumns().length">
                                                <div class="mt-4 border-t border-amber-100 pt-3">
                                                    <div class="flex items-center justify-between text-[10px] text-gray-500">
                                                        <span class="uppercase text-amber-600 font-semibold">Sumatif Sebelumnya</span>
                                                        <span x-text="previousScoreHeader()"></span>
                                                    </div>
                                                    <template x-for="(assessment, pIndex) in previousSummativeColumns()" :key="'mobile-prev-sum-' + student.id + '-' + assessmentKey(assessment)">
                                                        <div class="mt-2 rounded-xl border border-amber-100 bg-white p-3">
                                                            <div class="flex items-start justify-between gap-2">
                                                                <div>
                                                                    <div class="text-xs font-semibold text-gray-700" x-text="assessmentCode(pIndex, 'summative')"></div>
                                                                    <div class="text-[11px] text-gray-500" x-text="assessmentFullLabel(assessment)"></div>
                                                                </div>
                                                            </div>
                                                            <div class="mt-2 flex items-center gap-2 text-[10px] text-gray-500">
                                                                <span>Bobot</span>
                                                                <input type="number" min="0" step="0.1"
                                                                       class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                                       :disabled="!isLastMeetingActive()"
                                                                       :class="!isLastMeetingActive() ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                       x-model.number="previousAssessmentWeights[assessmentKey(assessment)]">
                                                            </div>
                                                            <div class="mt-2">
                                                                <template x-if="previousScoresEditable">
                                                                    <input type="number" step="0.1" min="0"
                                                                           class="w-full rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-xs"
                                                                           x-model="previousScores[student.id][assessmentKey(assessment)]">
                                                                </template>
                                                                <template x-if="!previousScoresEditable">
                                                                    <div class="text-xs text-gray-600" x-text="previousScore(student.id, assessmentKey(assessment))"></div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template x-if="isLoading">
                                <div class="rounded-2xl border border-dashed border-gray-200 bg-white px-4 py-6 text-center text-sm text-gray-500">Memuat daftar penilaian...</div>
                            </template>
                            <template x-if="!isLoading && students.length === 0">
                                <div class="rounded-2xl border border-dashed border-gray-200 bg-white px-4 py-6 text-center text-sm text-gray-500">Daftar siswa akan muncul setelah memilih kelas.</div>
                            </template>
                        </div>

                        <div class="hidden sm:block overflow-x-auto bg-white rounded-2xl border border-gray-200" x-show="scoreTab === 'formative'" x-cloak>
                            <table class="min-w-full text-xs">
                                <thead class="text-gray-500 uppercase">
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-3 text-left" rowspan="2">No</th>
                                        <th class="px-4 py-3 text-left" rowspan="2">Siswa</th>
                                        <template x-if="previousFormativeColumns().length">
                                            <th class="px-4 py-3 text-center border-l-2 border-sky-200 bg-sky-50 text-sky-700"
                                                :colspan="previousFormativeCount()">
                                                <div class="flex flex-col items-center gap-1">
                                                    <span>Formatif Sebelumnya</span>
                                                    <span class="text-[10px] text-sky-500" x-text="previousScoreHeader()"></span>
                                                </div>
                                            </th>
                                        </template>
                                        <th class="px-4 py-3 text-center bg-sky-50 text-sky-700"
                                            :class="previousFormativeColumns().length ? 'border-l-2 border-sky-300' : 'border-l-2 border-sky-200'"
                                            :colspan="formativeCount()">
                                            <div class="flex flex-col items-center gap-1">
                                                <span>Formatif (Pantauan Proses)</span>
                                                <span class="text-[10px] text-sky-500" x-text="currentScoreHeader()"></span>
                                            </div>
                                        </th>
                                        <th class="px-4 py-3 text-left" rowspan="2">Feedback AI</th>
                                    </tr>
                                    <tr class="bg-gray-50">
                                        <template x-if="previousFormativeColumns().length">
                                            <template x-for="(assessment, pIndex) in previousFormativeColumns()" :key="'prev-form-head-' + assessmentKey(assessment)">
                                                <th class="px-4 py-2 text-left"
                                                    :class="pIndex === 0 ? 'border-l-2 border-sky-200' : ''">
                                                    <div class="min-w-[120px]">
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-semibold text-gray-700" :title="assessmentTooltip(assessment, pIndex)" x-text="assessmentCode(pIndex, 'formative')"></span>
                                                        </div>
                                                        <div class="mt-1 flex items-center gap-2 text-[10px] text-gray-500">
                                                            <span>Bobot</span>
                                                            <input type="number" min="0" step="0.1"
                                                                   class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                                   :disabled="!isLastMeetingActive()"
                                                                   :class="!isLastMeetingActive() ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                   x-model.number="previousAssessmentWeights[assessmentKey(assessment)]">
                                                        </div>
                                                    </div>
                                                </th>
                                            </template>
                                        </template>
                                        <template x-if="formativeColumns().length === 0">
                                            <th class="px-4 py-2 text-center text-[11px] text-gray-400"
                                                :class="previousFormativeColumns().length ? 'border-l-2 border-sky-300' : 'border-l-2 border-sky-200'">-</th>
                                        </template>
                                        <template x-for="(assessment, index) in formativeColumns()" :key="'form-head-' + assessmentKey(assessment)">
                                            <th class="px-4 py-2 text-left"
                                                :class="index === 0 ? (previousFormativeColumns().length ? 'border-l-2 border-sky-300' : 'border-l-2 border-sky-200') : ''">
                                                <div class="min-w-[120px]">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-semibold text-gray-700" :title="assessmentTooltip(assessment, index)" x-text="assessmentCode(index, 'formative')"></span>
                                                        <span x-show="hasPreviousScores(assessment)" title="Ada nilai sebelumnya" class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                                        <button type="button"
                                                                x-show="showDeleteAssessment(assessment)"
                                                                @click.stop="removeCustomAssessment(assessmentKey(assessment))"
                                                                :disabled="scoresLocked"
                                                                class="px-2 py-0.5 rounded-md border text-[10px] font-semibold"
                                                                :class="scoresLocked ? 'border-gray-200 text-gray-400 cursor-not-allowed' : 'border-rose-200 text-rose-600 hover:text-rose-700 hover:border-rose-300'">
                                                            Hapus
                                                        </button>
                                                    </div>
                                                    <div class="mt-1 flex items-center gap-2 text-[10px] text-gray-500">
                                                        <span>Bobot</span>
                                                        <input type="number" min="0" step="0.1"
                                                               class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                               :disabled="scoresLocked"
                                                               :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                               x-model.number="assessmentWeights[assessmentKey(assessment)]"
                                                               @input="persistWeightsDraft()">
                                                    </div>
                                                </div>
                                            </th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(student, index) in students" :key="student.id">
                                        <tr :class="competencyRowClass(student.id)">
                                            <td class="px-4 py-3 text-gray-500" x-text="index + 1"></td>
                                            <td class="px-4 py-3 font-semibold text-gray-800" x-text="student.name"></td>
                                            <template x-for="(assessment, pIndex) in previousFormativeColumns()" :key="'prev-form-score-' + student.id + '-' + assessmentKey(assessment)">
                                                <td class="px-4 py-3"
                                                    :class="pIndex === 0 ? 'border-l-2 border-sky-200' : ''">
                                                    <template x-if="previousScoresEditable">
                                                        <input type="number" step="0.1" min="0"
                                                               class="w-full min-w-[90px] rounded-lg border-gray-200 text-xs focus:border-indigo-500 focus:ring-indigo-500"
                                                               x-model="previousScores[student.id][assessmentKey(assessment)]">
                                                    </template>
                                                    <template x-if="!previousScoresEditable">
                                                        <span class="text-gray-600" x-text="previousScore(student.id, assessmentKey(assessment))"></span>
                                                    </template>
                                                </td>
                                            </template>
                                            <template x-if="formativeColumns().length === 0">
                                                <td class="px-4 py-3 text-center text-gray-400"
                                                    :class="previousFormativeColumns().length ? 'border-l-2 border-sky-300' : 'border-l-2 border-sky-200'">-</td>
                                            </template>
                                            <template x-for="(assessment, fIndex) in formativeColumns()" :key="'form-score-' + student.id + '-' + assessmentKey(assessment)">
                                                <td class="px-4 py-3"
                                                    :class="fIndex === 0 ? (previousFormativeColumns().length ? 'border-l-2 border-sky-300' : 'border-l-2 border-sky-200') : ''">
                                                    <div class="grid min-w-[170px] grid-cols-[72px_minmax(90px,1fr)] items-start gap-1.5">
                                                        <input type="number" step="0.1" min="0"
                                                               class="w-full rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-xs"
                                                               :disabled="scoresLocked"
                                                               :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                               :placeholder="scorePlaceholder(student.id, assessment)"
                                                               x-model="scores[student.id][assessmentKey(assessment)]">
                                                            <select class="w-full max-w-[140px] rounded-lg border-gray-200 text-[10px] leading-tight focus:border-indigo-500 focus:ring-indigo-500"
                                                                    title="Catatan Observasi Cepat"
                                                                    :disabled="scoresLocked"
                                                                    :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                    x-model="scoreNotes[student.id][assessmentKey(assessment)]">
                                                                <template x-for="option in observationOptions" :key="'obsf-' + option.value">
                                                                    <option :value="option.value" x-text="option.label"></option>
                                                                </template>
                                                            </select>
                                                        <div class="text-[10px] text-gray-400 col-span-2" x-show="showPreviousScoreHint(student.id, assessment)">
                                                            Nilai sebelumnya: <span x-text="previousMaterialScore(student.id, assessment)"></span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </template>
                                            <td class="px-4 py-3">
                                                <div class="flex flex-col gap-2">
                                                    <button type="button"
                                                            x-show="showSessionFeedbackButton()"
                                                            @click="openAiModal(student, 'session')"
                                                            :disabled="!currentSession || !currentSession.id"
                                                            class="px-2 py-1 rounded-lg border text-[10px] font-semibold transition"
                                                            :class="aiButtonClass(student.id, 'session')">
                                                        Sesi
                                                    </button>
                                                    <button type="button"
                                                            x-show="showFinalFeedbackButton()"
                                                            @click="openAiModal(student, 'final')"
                                                            :disabled="!currentSession || !currentSession.id"
                                                            class="px-2 py-1 rounded-lg border text-[10px] font-semibold transition"
                                                            :class="aiButtonClass(student.id, 'final')">
                                                        Akhir
                                                    </button>
                                                </div>
                                                <div class="mt-2 text-[10px] text-gray-400" x-show="showSessionFeedbackButton() && hasAiDescription(student.id, 'session')">Sesi ✓</div>
                                                <div class="text-[10px] text-gray-400" x-show="showFinalFeedbackButton() && hasAiDescription(student.id, 'final')">Akhir ✓</div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="students.length === 0">
                                        <tr>
                                            <td :colspan="formativeTableColumns()" class="px-4 py-6 text-center text-sm text-gray-500">Daftar siswa akan muncul setelah memilih kelas.</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="hidden sm:block overflow-x-auto bg-white rounded-2xl border border-gray-200" x-show="scoreTab === 'summative'" x-cloak>
                            <table class="min-w-full text-xs">
                                <thead class="text-gray-500 uppercase">
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-3 text-left" rowspan="2">No</th>
                                        <th class="px-4 py-3 text-left" rowspan="2">Siswa</th>
                                        <template x-if="previousSummativeColumns().length">
                                            <th class="px-4 py-3 text-center border-l-2 border-amber-200 bg-amber-50 text-amber-700"
                                                :colspan="previousSummativeCount()">
                                                <div class="flex flex-col items-center gap-1">
                                                    <span>Sumatif Sebelumnya</span>
                                                    <span class="text-[10px] text-amber-500" x-text="previousScoreHeader()"></span>
                                                </div>
                                            </th>
                                        </template>
                                        <th class="px-4 py-3 text-center bg-amber-50 text-amber-700"
                                            :class="previousSummativeColumns().length ? 'border-l-2 border-amber-300' : 'border-l-2 border-amber-200'"
                                            :colspan="summativeCount()">
                                            <div class="flex flex-col items-center gap-1">
                                                <span>Sumatif (Nilai Rapor)</span>
                                                <span class="text-[10px] text-amber-500" x-text="currentScoreHeader()"></span>
                                            </div>
                                        </th>
                                        <template x-if="showFinalSummary()">
                                            <th class="px-4 py-3 text-left" rowspan="2">Nilai Akhir</th>
                                        </template>
                                        <template x-if="showFinalSummary()">
                                            <th class="px-4 py-3 text-left" rowspan="2">Ketuntasan</th>
                                        </template>
                                        <th class="px-4 py-3 text-left" rowspan="2">Feedback AI</th>
                                    </tr>
                                    <tr class="bg-gray-50">
                                        <template x-if="previousSummativeColumns().length">
                                            <template x-for="(assessment, pIndex) in previousSummativeColumns()" :key="'prev-sum-head-' + assessmentKey(assessment)">
                                                <th class="px-4 py-2 text-left"
                                                    :class="pIndex === 0 ? 'border-l-2 border-amber-200' : ''">
                                                    <div class="min-w-[120px]">
                                                        <div class="flex items-center gap-2">
                                                            <span class="font-semibold text-gray-700" :title="assessmentTooltip(assessment, pIndex)" x-text="assessmentCode(pIndex, 'summative')"></span>
                                                        </div>
                                                        <div class="mt-1 flex items-center gap-2 text-[10px] text-gray-500">
                                                            <span>Bobot</span>
                                                            <input type="number" min="0" step="0.1"
                                                                   class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                                   :disabled="!isLastMeetingActive()"
                                                                   :class="!isLastMeetingActive() ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                   x-model.number="previousAssessmentWeights[assessmentKey(assessment)]">
                                                        </div>
                                                    </div>
                                                </th>
                                            </template>
                                        </template>
                                        <template x-if="summativeColumns().length === 0">
                                            <th class="px-4 py-2 text-center text-[11px] text-gray-400"
                                                :class="previousSummativeColumns().length ? 'border-l-2 border-amber-300' : 'border-l-2 border-amber-200'">-</th>
                                        </template>
                                        <template x-for="(assessment, index) in summativeColumns()" :key="'sum-head-' + assessmentKey(assessment)">
                                            <th class="px-4 py-2 text-left"
                                                :class="index === 0 ? (previousSummativeColumns().length ? 'border-l-2 border-amber-300' : 'border-l-2 border-amber-200') : ''">
                                                <div class="min-w-[120px]">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-semibold text-gray-700" :title="assessmentTooltip(assessment, index)" x-text="assessmentCode(index, 'summative')"></span>
                                                        <span x-show="hasPreviousScores(assessment)" title="Ada nilai sebelumnya" class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                                        <button type="button"
                                                                x-show="showDeleteAssessment(assessment)"
                                                                @click.stop="removeCustomAssessment(assessmentKey(assessment))"
                                                                :disabled="scoresLocked"
                                                                class="px-2 py-0.5 rounded-md border text-[10px] font-semibold"
                                                                :class="scoresLocked ? 'border-gray-200 text-gray-400 cursor-not-allowed' : 'border-rose-200 text-rose-600 hover:text-rose-700 hover:border-rose-300'">
                                                            Hapus
                                                        </button>
                                                    </div>
                                                    <div class="mt-1 flex items-center gap-2 text-[10px] text-gray-500">
                                                        <span>Bobot</span>
                                                        <input type="number" min="0" step="0.1"
                                                               class="w-16 rounded-md border border-gray-200 px-1 py-0.5 text-[11px] text-gray-700 focus:border-indigo-500 focus:ring-indigo-500"
                                                               :disabled="scoresLocked"
                                                               :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                               x-model.number="assessmentWeights[assessmentKey(assessment)]"
                                                               @input="persistWeightsDraft()">
                                                    </div>
                                                </div>
                                            </th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(student, index) in students" :key="student.id">
                                        <tr :class="competencyRowClass(student.id)">
                                            <td class="px-4 py-3 text-gray-500" x-text="index + 1"></td>
                                            <td class="px-4 py-3 font-semibold text-gray-800" x-text="student.name"></td>
                                            <template x-for="(assessment, pIndex) in previousSummativeColumns()" :key="'prev-sum-score-' + student.id + '-' + assessmentKey(assessment)">
                                                <td class="px-4 py-3"
                                                    :class="pIndex === 0 ? 'border-l-2 border-amber-200' : ''">
                                                    <template x-if="previousScoresEditable">
                                                        <input type="number" step="0.1" min="0"
                                                               class="w-full min-w-[90px] rounded-lg border-gray-200 text-xs focus:border-indigo-500 focus:ring-indigo-500"
                                                               x-model="previousScores[student.id][assessmentKey(assessment)]">
                                                    </template>
                                                    <template x-if="!previousScoresEditable">
                                                        <span class="text-gray-600" x-text="previousScore(student.id, assessmentKey(assessment))"></span>
                                                    </template>
                                                </td>
                                            </template>
                                            <template x-if="summativeColumns().length === 0">
                                                <td class="px-4 py-3 text-center text-gray-400"
                                                    :class="previousSummativeColumns().length ? 'border-l-2 border-amber-300' : 'border-l-2 border-amber-200'">-</td>
                                            </template>
                                            <template x-for="(assessment, sIndex) in summativeColumns()" :key="'sum-score-' + student.id + '-' + assessmentKey(assessment)">
                                                <td class="px-4 py-3"
                                                    :class="sIndex === 0 ? (previousSummativeColumns().length ? 'border-l-2 border-amber-300' : 'border-l-2 border-amber-200') : ''">
                                                    <div class="grid min-w-[170px] grid-cols-[72px_minmax(90px,1fr)] items-start gap-1.5">
                                                           <input type="number" step="0.1" min="0"
                                                               class="w-full rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 text-xs"
                                                               :disabled="scoresLocked"
                                                               :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                               :placeholder="scorePlaceholder(student.id, assessment)"
                                                               x-model="scores[student.id][assessmentKey(assessment)]">
                                                            <select class="w-full max-w-[140px] rounded-lg border-gray-200 text-[10px] leading-tight focus:border-indigo-500 focus:ring-indigo-500"
                                                                    title="Catatan Observasi Cepat"
                                                                    :disabled="scoresLocked"
                                                                    :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : ''"
                                                                    x-model="scoreNotes[student.id][assessmentKey(assessment)]">
                                                                <template x-for="option in observationOptions" :key="'obs-' + option.value">
                                                                    <option :value="option.value" x-text="option.label"></option>
                                                                </template>
                                                            </select>
                                                        <div class="text-[10px] text-gray-400 col-span-2" x-show="showPreviousScoreHint(student.id, assessment)">
                                                            Nilai sebelumnya: <span x-text="previousMaterialScore(student.id, assessment)"></span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </template>
                                            <template x-if="showFinalSummary()">
                                                <td class="px-4 py-3 font-semibold text-gray-700" x-text="finalScore(student.id)"></td>
                                            </template>
                                            <template x-if="showFinalSummary()">
                                                <td class="px-4 py-3">
                                                    <select class="w-full min-w-[140px] rounded-lg border text-xs focus:border-indigo-500 focus:ring-indigo-500"
                                                            x-model="competencyStatus[student.id]"
                                                            :disabled="scoresLocked"
                                                            :class="scoresLocked ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : competencySelectClass(student.id)">
                                                        <option value="">Pilih status</option>
                                                        <option value="tuntas">Tuntas</option>
                                                        <option value="needs_guidance">Perlu Bimbingan</option>
                                                    </select>
                                                </td>
                                            </template>
                                            <td class="px-4 py-3">
                                                <div class="flex flex-col gap-2">
                                                    <button type="button"
                                                            x-show="showSessionFeedbackButton()"
                                                            @click="openAiModal(student, 'session')"
                                                            :disabled="!currentSession || !currentSession.id"
                                                            class="px-2 py-1 rounded-lg border text-[10px] font-semibold transition"
                                                            :class="aiButtonClass(student.id, 'session')">
                                                        Sesi
                                                    </button>
                                                    <button type="button"
                                                            x-show="showFinalFeedbackButton()"
                                                            @click="openAiModal(student, 'final')"
                                                            :disabled="!currentSession || !currentSession.id"
                                                            class="px-2 py-1 rounded-lg border text-[10px] font-semibold transition"
                                                            :class="aiButtonClass(student.id, 'final')">
                                                        Akhir
                                                    </button>
                                                </div>
                                                <div class="mt-2 text-[10px] text-gray-400" x-show="showSessionFeedbackButton() && hasAiDescription(student.id, 'session')">Sesi ✓</div>
                                                <div class="text-[10px] text-gray-400" x-show="showFinalFeedbackButton() && hasAiDescription(student.id, 'final')">Akhir ✓</div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="students.length === 0">
                                        <tr>
                                            <td :colspan="summativeTableColumns()" class="px-4 py-6 text-center text-sm text-gray-500">Daftar siswa akan muncul setelah memilih kelas.</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <template x-if="!isLoading && assessmentColumns().length === 0 && previousAssessmentColumns(scoreTab).length === 0">
                            <div class="text-center text-sm text-gray-500 py-6 border border-dashed rounded-2xl bg-white">
                                Belum ada penilaian. Klik "Tambah Penilaian" untuk membuat kolom nilai.
                            </div>
                        </template>
                        <template x-if="!isLoading && (assessmentLegend(scoreTab).length || previousAssessmentLegend(scoreTab).length)">
                            <div class="bg-white border border-gray-200 rounded-2xl p-4">
                                <h4 class="text-xs font-bold text-gray-600 uppercase">Keterangan Instrumen Penilaian</h4>
                                <template x-if="previousAssessmentLegend(scoreTab).length">
                                    <div class="mt-3">
                                        <p class="text-[11px] font-semibold text-gray-500 uppercase" x-text="'Pertemuan Sebelumnya (' + previousScoreHeader() + ')'"></p>
                                        <div class="mt-2 space-y-2">
                                            <template x-for="legend in previousAssessmentLegend(scoreTab)" :key="'legend-prev-' + legend.code">
                                                <div class="flex flex-wrap items-start gap-2 rounded-xl border border-gray-100 bg-gray-50 px-3 py-2">
                                                    <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-700 text-[10px] font-semibold" x-text="legend.code"></span>
                                                    <div class="text-xs text-gray-700">
                                                        <p class="text-[11px] text-gray-500 uppercase" x-text="legend.type_label || '-'"></p>
                                                        <p class="font-semibold text-gray-700" x-text="legend.title"></p>
                                                        <p class="text-[11px] text-gray-500" x-text="legend.goal_text || '-'"></p>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="assessmentLegend(scoreTab).length">
                                    <div class="mt-3">
                                        <p class="text-[11px] font-semibold text-gray-500 uppercase" x-text="'Pertemuan Ini (' + currentScoreHeader() + ')'"></p>
                                        <div class="mt-2 space-y-2">
                                            <template x-for="legend in assessmentLegend(scoreTab)" :key="'legend-' + legend.code">
                                                <div class="flex flex-wrap items-start gap-2 rounded-xl border border-gray-100 bg-gray-50 px-3 py-2">
                                                    <span class="px-2 py-1 rounded-lg bg-indigo-100 text-indigo-700 text-[10px] font-semibold" x-text="legend.code"></span>
                                                    <div class="text-xs text-gray-700">
                                                        <p class="text-[11px] text-gray-500 uppercase" x-text="legend.type_label || '-'"></p>
                                                        <p class="font-semibold text-gray-700" x-text="legend.title"></p>
                                                        <p class="text-[11px] text-gray-500" x-text="legend.goal_text || '-'"></p>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <div x-show="step === 4" x-cloak class="space-y-4">
                        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 sm:p-6">
                            <h4 class="text-sm font-bold text-emerald-800 uppercase tracking-wide mb-3">Refleksi dan Selesai</h4>
                            <label class="text-xs font-semibold text-gray-600">Catatan refleksi guru</label>
                            <textarea name="reflection" x-model="reflection"
                                      rows="4"
                                      class="mt-2 w-full rounded-2xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm"
                                      placeholder="Apa yang berhasil? Apa yang perlu diperbaiki di pertemuan berikutnya?"></textarea>
                            <div class="mt-4 flex items-center gap-3 text-sm text-gray-600">
                                <span class="inline-flex items-center gap-2 px-3 py-2 bg-white rounded-xl border border-gray-200 shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Data absensi tersimpan
                                </span>
                                <span class="inline-flex items-center gap-2 px-3 py-2 bg-white rounded-xl border border-gray-200 shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Nilai tersimpan
                                </span>
                            </div>
                            <div class="mt-5 rounded-2xl border border-indigo-100 bg-white p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">AI Pedagogical Assistant</p>
                                        <p class="text-xs text-gray-500">Analisis nilai sumatif/formatif, catatan observasi, dan refleksi guru.</p>
                                    </div>
                                    <button type="button"
                                            @click="generateAiReview()"
                                            :disabled="aiReviewLoading || !currentSession || !currentSession.id"
                                            class="px-4 py-2 rounded-xl text-xs font-semibold transition"
                                            :class="(aiReviewLoading || !currentSession || !currentSession.id) ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow'">
                                        <span x-show="!aiReviewLoading">Analisis Sesi Ini dengan AI</span>
                                        <span x-show="aiReviewLoading">AI sedang menganalisis...</span>
                                    </button>
                                </div>
                                <div class="mt-3 space-y-2">
                                    <div class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg px-3 py-2" x-show="aiReviewMessage" x-text="aiReviewMessage"></div>
                                    <div class="text-xs text-rose-700 bg-rose-50 border border-rose-100 rounded-lg px-3 py-2" x-show="aiReviewError" x-text="aiReviewError"></div>
                                    <template x-if="currentSession && currentSession.ai_suggestion">
                                        <div class="rounded-xl border border-indigo-100 bg-indigo-50/40 px-3 py-2">
                                            <p class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wide">Saran Tindak Lanjut</p>
                                            <div class="mt-1 text-xs text-gray-700 whitespace-pre-line" x-text="currentSession.ai_suggestion"></div>
                                        </div>
                                    </template>
                                    <div class="text-[11px] text-gray-400" x-show="!currentSession || !currentSession.ai_suggestion">
                                        Hasil AI akan tampil di sini setelah proses selesai.
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                                <button type="button" class="flex-1 px-4 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold transition" @click="prev()">Kembali</button>
                                <button type="button" class="flex-1 px-4 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-lg shadow-emerald-200" @click="submitSession()">
                                    Akhiri Sesi
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function journalSession(seed) {
            return {
                step: 1,
                note: '',
                reflection: '',
                confirmLock: false,
                statuses: {},
                scores: {},
                scoreNotes: {},
                previousScores: {},
                previousCompetencyStatus: {},
                previousAssessmentWeights: {},
                students: seed.students || [],
                assessments: seed.assessments || [],
                customAssessments: seed.customAssessments || [],
                attendanceSummary: seed.attendanceSummary || {},
                materialScores: seed.materialScores || {},
                summativeBaseTotals: seed.summativeBaseTotals || {},
                finalFeedback: seed.finalFeedback || {},
                previousScoresEditable: !!seed.previousScoresEditable,
                scoresLocked: !!seed.scoresLocked,
                scoreTab: 'formative',
                lastMeetingConfirmed: !!seed.lastMeetingConfirmed,
                canMarkLastMeeting: !!seed.canMarkLastMeeting,
                classSubjects: seed.classSubjects || [],
                lessonPlanMaterials: seed.lessonPlanMaterials || [],
                selectedSchedule: seed.selectedSchedule || null,
                sessionDate: seed.selectedDate || '',
                selectedClass: seed.selectedClassSubjectId ? String(seed.selectedClassSubjectId) : '',
                selectedMaterial: seed.selectedMaterialId ? String(seed.selectedMaterialId) : '',
                meetingNumber: seed.meetingNumber || null,
                previousSession: seed.previousSession || null,
                currentSession: seed.currentSession || null,
                studentMeta: seed.studentMeta || {},
                competencyStatus: {},
                competencyThreshold: Number(seed.competencyThreshold ?? 75),
                scheduleLocked: !!seed.selectedSchedule,
                saveAction: 'complete',
                dataUrl: seed.dataUrl || '',
                aiReviewUrlTemplate: seed.aiReviewUrlTemplate || '',
                aiDescriptionUrlTemplate: seed.aiDescriptionUrlTemplate || '',
                aiFinalReviewUrlTemplate: seed.aiFinalReviewUrlTemplate || '',
                aiFinalDescriptionUrlTemplate: seed.aiFinalDescriptionUrlTemplate || '',
                csrfToken: seed.csrfToken || '',
                aiReviewLoading: false,
                aiReviewMessage: '',
                aiReviewError: '',
                finalReviewLoading: false,
                finalReviewMessage: '',
                finalReviewError: '',
                aiModalOpen: false,
                aiModalStudent: null,
                aiModalText: '',
                aiModalMode: 'session',
                aiModalSaving: false,
                aiModalMessage: '',
                aiModalError: '',
                isLoading: false,
                showAssessmentModal: false,
                showCustomForm: false,
                assessmentSelectionDraft: [],
                selectionTypeById: {},
                setupSaved: false,
                assessmentWeights: {},
                newAssessment: {
                    typeKey: '',
                    title: ''
                },
                assessmentOptionGroups: [
                    {
                        label: 'Kelompok Formatif (Untuk Umpan Balik Proses)',
                        options: [
                            { value: 'formative_diagnostic', label: 'Formatif - Asesmen Awal (Diagnostic)' },
                            { value: 'formative_observasi', label: 'Formatif - Observasi Diskusi' },
                            { value: 'formative_tanya', label: 'Formatif - Tanya Jawab Lisan' },
                            { value: 'formative_asesmen', label: 'Formatif - Asesmen Diri' },
                            { value: 'formative_reflection', label: 'Formatif - Refleksi Diri/Antarteman' },
                            { value: 'formative_portfolio', label: 'Formatif - Portofolio/Ceklis Progres' }
                        ]
                    },
                    {
                        label: 'Kelompok Sumatif (Untuk Nilai Rapor)',
                        options: [
                            { value: 'summative_task', label: 'Sumatif - Tugas' },
                            { value: 'summative_mid', label: 'Sumatif - Tengah Semester' },
                            { value: 'summative_post', label: 'Sumatif - Post Test' },
                            { value: 'summative_project', label: 'Sumatif - Proyek' },
                            { value: 'summative_scope', label: 'Sumatif - Lingkup Materi' },
                            { value: 'summative_sas', label: 'Sumatif - Akhir Semester (SAS)' },
                            { value: 'remedial', label: 'Remedial - Perbaikan Nilai' },
                            { value: 'pengayaan', label: 'Pengayaan - Tugas Lanjutan' }
                        ]
                    }
                ],
                assessmentOptions: [],
                observationOptions: [
                    { value: '', label: 'Catatan Observasi Cepat' },
                    { value: 'Bingung di konsep', label: 'Bingung di konsep' },
                    { value: 'Sangat Aktif', label: 'Sangat Aktif' },
                    { value: 'Pasif', label: 'Pasif' }
                ],
                init() {
                    this.assessmentOptions = this.flattenAssessmentOptions();
                    if (!this.sessionDate) {
                        this.sessionDate = this.localDateString(new Date());
                    }
                    if (this.selectedSchedule && this.selectedSchedule.class_subject_id) {
                        this.selectedClass = String(this.selectedSchedule.class_subject_id);
                    }
                    this.restoreSetupState();
                    this.restoreTab();
                    this.initStatuses();
                    this.initScores();
                    this.initPreviousScores();
                    this.initPreviousCompetency();
                    this.initPreviousWeights();
                    this.initWeights();
                    if (this.currentSession && this.currentSession.student_meta) {
                        this.studentMeta = this.currentSession.student_meta;
                    }
                    this.initCompetencyStatus();
                    if (this.selectedClass) {
                        this.fetchData();
                    }
                },
                initStatuses() {
                    this.statuses = {};
                    const currentAttendance = (this.currentSession && this.currentSession.attendance) ? this.currentSession.attendance : {};
                    const draftAttendance = this.restoreAttendanceDraft();
                    this.students.forEach(student => {
                        this.statuses[student.id] = currentAttendance[student.id] || draftAttendance[student.id] || 'hadir';
                    });
                    this.persistAttendanceDraft();
                },
                initScores() {
                    this.scores = {};
                    this.scoreNotes = {};
                    const currentScores = (this.currentSession && this.currentSession.scores) ? this.currentSession.scores : {};
                    this.students.forEach(student => {
                        const studentKey = String(student.id);
                        this.scores[student.id] = {};
                        this.scoreNotes[student.id] = {};
                        const scoresByAssessment = currentScores[studentKey] || currentScores[student.id] || {};
                        Object.keys(scoresByAssessment).forEach(key => {
                            const entry = scoresByAssessment[key];
                            if (entry && typeof entry === 'object') {
                                this.scores[student.id][key] = entry.score ?? '';
                                this.scoreNotes[student.id][key] = entry.note ?? '';
                            } else {
                                this.scores[student.id][key] = entry;
                            }
                        });
                    });
                },
                initPreviousScores() {
                    this.previousScores = {};
                    const prevScores = (this.previousSession && this.previousSession.scores) ? this.previousSession.scores : {};
                    this.students.forEach(student => {
                        const studentKey = String(student.id);
                        const scoresByAssessment = prevScores[studentKey] || prevScores[student.id] || {};
                        this.previousScores[student.id] = {};
                        Object.keys(scoresByAssessment).forEach(key => {
                            const entry = scoresByAssessment[key];
                            if (entry && typeof entry === 'object') {
                                this.previousScores[student.id][key] = entry.score ?? '';
                            } else {
                                this.previousScores[student.id][key] = entry;
                            }
                        });
                    });
                },
                initPreviousCompetency() {
                    this.previousCompetencyStatus = {};
                    const raw = (this.previousSession && this.previousSession.competency) ? this.previousSession.competency : {};
                    this.students.forEach(student => {
                        const value = raw[String(student.id)] ?? raw[student.id];
                        if (value === true || value === 1 || value === '1') {
                            this.previousCompetencyStatus[student.id] = 'tuntas';
                            return;
                        }
                        if (value === false || value === 0 || value === '0') {
                            this.previousCompetencyStatus[student.id] = 'needs_guidance';
                            return;
                        }
                        this.previousCompetencyStatus[student.id] = '';
                    });
                },
                initPreviousWeights() {
                    const next = {};
                    const assessments = Array.isArray(this.previousSession?.assessments)
                        ? this.previousSession.assessments
                        : [];
                    assessments.forEach(assessment => {
                        const key = this.assessmentKey(assessment);
                        let weight = assessment?.config?.weight;
                        if (weight === undefined || weight === null || weight === '') {
                            weight = 1;
                        }
                        weight = Number(weight);
                        if (Number.isNaN(weight) || weight <= 0) {
                            weight = 1;
                        }
                        next[key] = weight;
                    });
                    this.previousAssessmentWeights = next;
                },
                initCompetencyStatus() {
                    const next = {};
                    const stored = this.studentMeta || {};
                    this.students.forEach(student => {
                        const studentId = student.id;
                        const meta = stored[studentId] || stored[String(studentId)] || {};
                        let status = null;
                        if (meta && meta.is_competent !== undefined && meta.is_competent !== null) {
                            status = meta.is_competent ? 'tuntas' : 'needs_guidance';
                        } else {
                            const scoreValue = this.finalScoreValue(studentId);
                            if (scoreValue !== null) {
                                status = scoreValue >= this.competencyThreshold ? 'tuntas' : 'needs_guidance';
                            }
                        }
                        next[studentId] = status || '';
                    });
                    this.competencyStatus = next;
                },
                onClassChange() {
                    this.selectedMaterial = '';
                    this.assessments = [];
                    this.customAssessments = [];
                    this.meetingNumber = null;
                    this.previousSession = null;
                    this.currentSession = null;
                    this.confirmLock = false;
                    this.setupSaved = false;
                    this.scoresLocked = false;
                    this.previousScoresEditable = false;
                    this.lastMeetingConfirmed = false;
                    this.canMarkLastMeeting = false;
                    this.previousScores = {};
                    this.previousCompetencyStatus = {};
                    this.previousAssessmentWeights = {};
                    this.summativeBaseTotals = {};
                    this.persistSetupState();
                    this.enforceTabAccess();
                    this.fetchData();
                },
                onMaterialChange() {
                    this.confirmLock = false;
                    this.setupSaved = false;
                    this.scoresLocked = false;
                    this.previousScoresEditable = false;
                    this.lastMeetingConfirmed = false;
                    this.canMarkLastMeeting = false;
                    this.previousScores = {};
                    this.previousCompetencyStatus = {};
                    this.previousAssessmentWeights = {};
                    this.summativeBaseTotals = {};
                    this.persistSetupState();
                    this.enforceTabAccess();
                    this.fetchData();
                },
                fetchData() {
                    if (!this.dataUrl || !this.selectedClass) return;
                    const params = new URLSearchParams();
                    params.append('class_subject_id', this.selectedClass);
                    if (this.selectedMaterial) params.append('lesson_plan_material_id', this.selectedMaterial);
                    if (this.sessionDate) params.append('session_date', this.sessionDate);
                    if (this.selectedSchedule && this.selectedSchedule.id) params.append('schedule_entry_id', this.selectedSchedule.id);
                    this.isLoading = true;
                    fetch(`${this.dataUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(resp => resp.ok ? resp.json() : Promise.reject(resp))
                    .then(data => {
                        this.students = data.students || [];
                        if (Array.isArray(data.lessonPlanMaterials)) {
                            this.lessonPlanMaterials = data.lessonPlanMaterials;
                        }
                        this.assessments = data.assessments || [];
                        this.customAssessments = data.customAssessments || [];
                        this.attendanceSummary = data.attendanceSummary || {};
                        this.materialScores = data.materialScores || {};
                        this.summativeBaseTotals = data.summativeBaseTotals || {};
                        this.finalFeedback = data.finalFeedback || {};
                        this.competencyThreshold = Number(data.competencyThreshold ?? this.competencyThreshold ?? 75);
                        this.scoresLocked = !!data.scoresLocked;
                        this.previousScoresEditable = !!data.previousScoresEditable;
                        this.lastMeetingConfirmed = !!data.lastMeetingConfirmed;
                        this.canMarkLastMeeting = !!data.canMarkLastMeeting;
                        this.meetingNumber = data.meetingNumber || null;
                        this.previousSession = data.previousSession || null;
                        this.currentSession = data.currentSession || null;
                        this.studentMeta = (this.currentSession && this.currentSession.student_meta) ? this.currentSession.student_meta : {};
                        if (this.currentSession && Array.isArray(this.customAssessments)) {
                            this.initWeights();
                        }
                        this.initStatuses();
                        this.initScores();
                        this.initPreviousScores();
                        this.initPreviousCompetency();
                        this.initPreviousWeights();
                        this.initWeights();
                        this.initCompetencyStatus();
                        if (this.selectedMaterial && !this.lessonPlanMaterials.find(p => String(p.id) === String(this.selectedMaterial))) {
                            this.selectedMaterial = '';
                            this.assessments = [];
                            this.customAssessments = [];
                            this.meetingNumber = null;
                            this.setupSaved = false;
                            this.persistSetupState();
                            this.initWeights();
                        }
                        this.enforceTabAccess();
                    })
                    .catch(() => {
                        alert('Gagal memuat data jurnal. Coba ulangi.');
                    })
                    .finally(() => {
                        this.isLoading = false;
                    });
                },
                setTab(tab) {
                    const nextTab = Number(tab);
                    if (Number.isNaN(nextTab) || nextTab < 1 || nextTab > 4) return;
                    if (this.isTabDisabled(nextTab)) {
                        return;
                    }
                    this.step = nextTab;
                    this.persistTab();
                },
                setScoreTab(tab) {
                    if (tab !== 'formative' && tab !== 'summative') {
                        return;
                    }
                    this.scoreTab = tab;
                },
                isLastMeetingActive() {
                    return !!(this.lastMeetingConfirmed && this.canMarkLastMeeting);
                },
                showFinalSummary() {
                    return this.scoreTab === 'summative' && this.isLastMeetingActive();
                },
                isSingleMeeting() {
                    return this.isLastMeetingActive() && !this.previousSession;
                },
                showSessionFeedbackButton() {
                    return !this.isSingleMeeting();
                },
                showFinalFeedbackButton() {
                    return this.isLastMeetingActive();
                },
                isTabDisabled(tab) {
                    return Number(tab) > 1 && !this.canAccessTabs();
                },
                canAccessTabs() {
                    return !!this.setupSaved;
                },
                enforceTabAccess() {
                    if (this.isTabDisabled(this.step)) {
                        this.step = 1;
                        this.persistTab();
                    }
                },
                canSaveSetup() {
                    return !!(this.selectedMaterial && this.confirmLock);
                },
                saveSetup() {
                    if (!this.canSaveSetup()) {
                        alert('Pilih modul ajar dan centang penguncian terlebih dahulu.');
                        return;
                    }
                    this.setupSaved = true;
                    this.persistSetupState();
                },
                setupStorageKey() {
                    const scheduleId = this.selectedSchedule?.id || 'manual';
                    const dateKey = this.sessionDate || 'today';
                    return `teachingJournalSetup:${scheduleId}:${dateKey}`;
                },
                persistSetupState() {
                    try {
                        localStorage.setItem(this.setupStorageKey(), JSON.stringify({
                            saved: this.setupSaved,
                            material: this.selectedMaterial || '',
                            confirmed: !!this.confirmLock
                        }));
                    } catch (e) {
                        // ignore storage errors
                    }
                },
                restoreSetupState() {
                    try {
                        const raw = localStorage.getItem(this.setupStorageKey());
                        if (!raw) return;
                        const parsed = JSON.parse(raw);
                        if (!parsed || typeof parsed !== 'object') return;
                        if (parsed.material && this.selectedMaterial && parsed.material !== this.selectedMaterial) {
                            return;
                        }
                        if (parsed.material && !this.selectedMaterial) {
                            this.selectedMaterial = parsed.material;
                        }
                        this.confirmLock = !!parsed.confirmed;
                        this.setupSaved = !!parsed.saved;
                    } catch (e) {
                        // ignore storage errors
                    }
                },
                persistTab() {
                    try {
                        localStorage.setItem(this.tabStorageKey(), String(this.step));
                    } catch (e) {
                        // ignore storage errors
                    }
                },
                restoreTab() {
                    try {
                        const stored = localStorage.getItem(this.tabStorageKey());
                        const parsed = stored ? Number(stored) : null;
                        if (parsed && parsed >= 1 && parsed <= 4) {
                            this.step = parsed;
                        }
                    } catch (e) {
                        // ignore storage errors
                    }
                    this.enforceTabAccess();
                },
                tabStorageKey() {
                    const scheduleId = this.selectedSchedule?.id || 'manual';
                    const dateKey = this.sessionDate || 'today';
                    return `teachingJournalTab:${scheduleId}:${dateKey}`;
                },
                next() {
                    if (this.step === 1) {
                        if (!this.selectedClass) {
                            alert('Pilih kelas terlebih dahulu.');
                            return;
                        }
                        if (!this.selectedMaterial) {
                            alert('Pilih modul ajar terlebih dahulu.');
                            return;
                        }
                        if (!this.confirmLock) {
                            alert('Konfirmasi penguncian modul ajar terlebih dahulu.');
                            return;
                        }
                    }
                    if (this.step < 4) this.setTab(this.step + 1);
                },
                prev() { if (this.step > 1) this.setTab(this.step - 1); },
                submitSession() {
                    if (!this.selectedClass || !this.selectedMaterial || !this.confirmLock) {
                        alert('Lengkapi setup modul ajar terlebih dahulu.');
                        return;
                    }
                    this.saveAction = 'complete';
                    const form = document.getElementById('journalForm');
                    if (form) form.submit();
                },
                submitAssessment() {
                    if (!this.selectedClass || !this.selectedMaterial || !this.confirmLock) {
                        alert('Lengkapi setup modul ajar terlebih dahulu.');
                        return;
                    }
                    if (this.scoresLocked) {
                        alert('Penilaian terkunci karena sudah ada pertemuan berikutnya. Isi nilai di pertemuan terakhir.');
                        return;
                    }
                    this.saveAction = 'save_scores';
                    const form = document.getElementById('journalForm');
                    if (form) form.submit();
                },
                aiReviewUrl() {
                    if (!this.aiReviewUrlTemplate || !this.currentSession || !this.currentSession.id) {
                        return '';
                    }
                    return this.aiReviewUrlTemplate.replace('__SESSION__', this.currentSession.id);
                },
                aiFinalReviewUrl() {
                    if (!this.aiFinalReviewUrlTemplate || !this.currentSession || !this.currentSession.id) {
                        return '';
                    }
                    return this.aiFinalReviewUrlTemplate.replace('__SESSION__', this.currentSession.id);
                },
                generateAiReview() {
                    if (!this.currentSession || !this.currentSession.id) {
                        alert('Simpan jurnal terlebih dahulu sebelum generate review AI.');
                        return;
                    }
                    const url = this.aiReviewUrl();
                    if (!url) return;
                    this.aiReviewLoading = true;
                    this.aiReviewMessage = '';
                    this.aiReviewError = '';

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken || ''
                        },
                        body: JSON.stringify({})
                    })
                    .then(resp => resp.json().then(data => ({ ok: resp.ok, data })))
                    .then(({ ok, data }) => {
                        if (!ok) {
                            throw new Error(data?.message || 'Gagal menghasilkan review AI.');
                        }
                        this.aiReviewMessage = data?.message || 'Analisis AI berhasil dibuat.';
                        if (data?.ai_suggestion) {
                            this.currentSession.ai_suggestion = data.ai_suggestion;
                        }
                        if (data?.student_meta && typeof data.student_meta === 'object') {
                            const updated = { ...(this.studentMeta || {}) };
                            Object.keys(data.student_meta || {}).forEach(key => {
                                updated[key] = {
                                    ...(updated[key] || {}),
                                    ...(data.student_meta[key] || {})
                                };
                            });
                            this.studentMeta = updated;
                            if (this.currentSession) {
                                this.currentSession.student_meta = updated;
                            }
                        }
                    })
                    .catch(err => {
                        this.aiReviewError = err?.message || 'Gagal menghasilkan review AI.';
                    })
                    .finally(() => {
                        this.aiReviewLoading = false;
                    });
                },
                generateFinalAiReview() {
                    if (!this.currentSession || !this.currentSession.id) {
                        alert('Simpan jurnal terlebih dahulu sebelum generate feedback akhir.');
                        return;
                    }
                    if (!this.showFinalSummary()) {
                        alert('Aktifkan pertemuan terakhir terlebih dahulu untuk menghasilkan feedback akhir.');
                        return;
                    }
                    const url = this.aiFinalReviewUrl();
                    if (!url) return;
                    this.finalReviewLoading = true;
                    this.finalReviewMessage = '';
                    this.finalReviewError = '';

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken || ''
                        },
                        body: JSON.stringify({})
                    })
                    .then(resp => resp.json().then(data => ({ ok: resp.ok, data })))
                    .then(({ ok, data }) => {
                        if (!ok) {
                            throw new Error(data?.message || 'Gagal menghasilkan feedback akhir.');
                        }
                        this.finalReviewMessage = data?.message || 'Feedback akhir berhasil dibuat.';
                        if (data?.final_feedback && typeof data.final_feedback === 'object') {
                            this.finalFeedback = data.final_feedback;
                        }
                    })
                    .catch(err => {
                        this.finalReviewError = err?.message || 'Gagal menghasilkan feedback akhir.';
                    })
                    .finally(() => {
                        this.finalReviewLoading = false;
                    });
                },
                openAssessmentModal() {
                    if (this.scoresLocked) {
                        alert('Penilaian terkunci karena sudah ada pertemuan berikutnya. Isi nilai di pertemuan terakhir.');
                        return;
                    }
                    const selectedFromCustom = (this.customAssessments || [])
                        .filter(item => item.source_id)
                        .map(item => ({
                            key: item.selection_key || item.key || this.selectionKeyFor(item.source_id, item.type || 'formative'),
                            selection_key: item.selection_key || item.key || this.selectionKeyFor(item.source_id, item.type || 'formative'),
                            source_id: item.source_id,
                            title: item.title || '',
                            goal_text: item.goal_text || '',
                            type: item.type || item.assessment_type || 'formative',
                            type_label: item.type_label || this.assessmentTypeLabel(item),
                            max_score: item.max_score || 100,
                            passing_score: item.passing_score || null,
                            notes: item.notes || ''
                        }));
                    this.assessmentSelectionDraft = selectedFromCustom;
                    selectedFromCustom.forEach(item => {
                        if (item.source_id) {
                            this.selectionTypeById[item.source_id] = item.type || 'formative';
                        }
                    });
                    this.showAssessmentModal = true;
                    this.showCustomForm = false;
                    this.resetAssessmentForm(false);
                },
                closeAssessmentModal() {
                    this.showAssessmentModal = false;
                    this.showCustomForm = false;
                },
                selectionKeyFor(assessmentId, typeKey) {
                    const safeId = String(assessmentId || '').trim();
                    const safeType = String(typeKey || '').trim() || 'formative';
                    return `source-${safeId}-${safeType}`;
                },
                flattenAssessmentOptions() {
                    return (this.assessmentOptionGroups || [])
                        .flatMap(group => group.options || []);
                },
                isSummativeType(typeKey) {
                    const key = String(typeKey || '').toLowerCase();
                    if (key.startsWith('summative')) return true;
                    return ['summative', 'assignment', 'project', 'post', 'pre', 'remedial', 'pengayaan', 'enrichment', 'task'].includes(key);
                },
                isFormativeType(typeKey) {
                    const key = String(typeKey || '').toLowerCase();
                    if (key.startsWith('formative')) return true;
                    return ['formative', 'quiz', 'presentation', 'attendance', 'kokurikuler'].includes(key);
                },
                normalizeSelectionType(assessment) {
                    const raw = String(assessment?.type || assessment?.assessment_type || '').toLowerCase();
                    if (this.assessmentOptions.find(option => option.value === raw)) {
                        return raw;
                    }
                    if (this.isSummativeType(raw)) {
                        return 'summative_task';
                    }
                    return 'formative_observasi';
                },
                initSelectionType(assessment) {
                    if (!assessment || !assessment.id) return;
                    if (this.selectionTypeById[assessment.id]) return;
                    this.selectionTypeById[assessment.id] = this.normalizeSelectionType(assessment);
                },
                addSelectedAssessment(assessment) {
                    if (!assessment || !assessment.id) return;
                    const typeKey = this.selectionTypeById[assessment.id] || assessment.type || 'formative';
                    const key = this.selectionKeyFor(assessment.id, typeKey);
                    const exists = (this.assessmentSelectionDraft || []).some(item => item.key === key)
                        || (this.customAssessments || []).some(item => this.assessmentKey(item) === key);
                    if (exists) {
                        alert('Instrumen dengan TP dan jenis penilaian ini sudah dipilih.');
                        return;
                    }
                    this.assessmentSelectionDraft.push({
                        key,
                        selection_key: key,
                        source_id: assessment.id,
                        title: assessment.title || '',
                        goal_text: assessment.goal_text || '',
                        type: typeKey,
                        type_label: this.assessmentTypeLabel({ type: typeKey }),
                        max_score: assessment.max_score || 100,
                        passing_score: assessment.passing_score || null,
                        notes: assessment.notes || ''
                    });
                },
                removeSelectedAssessment(key) {
                    this.assessmentSelectionDraft = (this.assessmentSelectionDraft || []).filter(item => item.key !== key);
                },
                applyAssessmentSelection() {
                    const next = Array.isArray(this.assessmentSelectionDraft)
                        ? this.assessmentSelectionDraft
                        : [];
                    const existingKeys = new Set((this.customAssessments || []).map(item => this.assessmentKey(item)));
                    next.forEach(item => {
                        const key = item.selection_key || item.key;
                        if (!key || existingKeys.has(key)) {
                            return;
                        }
                        this.customAssessments.push({
                            key,
                            selection_key: key,
                            source_id: item.source_id || null,
                            title: item.title || '',
                            goal_text: item.goal_text || '',
                            type: item.type || 'formative',
                            type_label: item.type_label || this.assessmentTypeLabel(item),
                            max_score: item.max_score || 100,
                            passing_score: item.passing_score || null,
                            notes: item.notes || ''
                        });
                        if (this.assessmentWeights[key] === undefined) {
                            this.assessmentWeights[key] = 1;
                        }
                        existingKeys.add(key);
                    });
                    this.persistWeightsDraft();
                    this.initWeights();
                    this.showAssessmentModal = false;
                },
                toggleCustomForm() {
                    this.showCustomForm = !this.showCustomForm;
                    if (this.showCustomForm) {
                        this.resetAssessmentForm(false);
                    }
                },
                resetAssessmentForm(close = true) {
                    this.newAssessment = { typeKey: '', title: '' };
                    if (close) {
                        this.showCustomForm = false;
                    }
                },
                addAssessmentFromForm() {
                    const typeKey = this.newAssessment.typeKey;
                    if (!typeKey) {
                        alert('Pilih jenis penilaian terlebih dahulu.');
                        return;
                    }

                    const typeLabel = this.assessmentTypeLabel({ type: typeKey }) || 'Penilaian';
                    const title = this.newAssessment.title?.trim() || typeLabel;
                    const key = `new-${Date.now()}-${this.customAssessments.length}`;
                    this.customAssessments.push({
                        key,
                        title,
                        type: typeKey,
                        type_label: typeLabel,
                        max_score: 100,
                        passing_score: '',
                        notes: ''
                    });
                    this.assessmentWeights[key] = 1;
                    this.persistWeightsDraft();
                    this.resetAssessmentForm();
                },
                removeCustomAssessment(key) {
                    const target = String(key);
                    this.customAssessments = this.customAssessments.filter(item => this.assessmentKey(item) !== target);
                    if (this.assessmentWeights[target] !== undefined) {
                        delete this.assessmentWeights[target];
                        this.persistWeightsDraft();
                    }
                },
                assessmentsPayload() {
                    return (this.customAssessments || []).map(item => ({
                        key: item.key,
                        selection_key: item.selection_key || item.key,
                        source_id: item.source_id || null,
                        id: item.id || null,
                        title: item.title || '',
                        goal_text: item.goal_text || '',
                        type: item.type || 'formative',
                        type_label: item.type_label || this.assessmentTypeLabel(item),
                        weight: this.assessmentWeights[item.selection_key || item.key] || 1,
                        max_score: item.max_score || 100,
                        passing_score: item.passing_score || null,
                        notes: item.notes || ''
                    }));
                },
                assessmentColumns() {
                    const custom = Array.isArray(this.customAssessments) ? this.customAssessments : [];
                    if (custom.length) {
                        return [...custom];
                    }
                    return Array.isArray(this.assessments) ? this.assessments : [];
                },
                assessmentKey(assessment) {
                    return String(assessment.selection_key || assessment.key || assessment.id);
                },
                assessmentTypeLabel(assessment) {
                    if (assessment.type_label) {
                        return assessment.type_label;
                    }
                    const key = assessment.type || assessment.assessment_type;
                    const option = this.assessmentOptions.find(opt => opt.value === key);
                    if (option) {
                        return option.label;
                    }
                    if (this.isSummativeType(key)) {
                        return 'Sumatif';
                    }
                    if (this.isFormativeType(key)) {
                        return 'Formatif';
                    }
                    return key || 'Penilaian';
                },
                assessmentFullLabel(assessment) {
                    const title = (assessment.title || '').trim();
                    if (title) return title;
                    return this.assessmentTypeLabel(assessment);
                },
                assessmentGroup(assessment) {
                    const key = assessment.type || assessment.assessment_type;
                    if (this.isSummativeType(key)) {
                        return 'summative';
                    }
                    return 'formative';
                },
                summativeColumns() {
                    return this.assessmentColumns().filter(item => this.assessmentGroup(item) === 'summative');
                },
                formativeColumns() {
                    return this.assessmentColumns().filter(item => this.assessmentGroup(item) === 'formative');
                },
                previousAssessmentColumns(group) {
                    if (!this.previousSession || !Array.isArray(this.previousSession.assessments)) {
                        return [];
                    }
                    return this.previousSession.assessments.filter(item => this.assessmentGroup(item) === group);
                },
                previousSummativeColumns() {
                    return this.previousAssessmentColumns('summative');
                },
                previousFormativeColumns() {
                    return this.previousAssessmentColumns('formative');
                },
                summativeCount() {
                    return Math.max(1, this.summativeColumns().length);
                },
                formativeCount() {
                    return Math.max(1, this.formativeColumns().length);
                },
                previousSummativeCount() {
                    return this.previousSummativeColumns().length;
                },
                previousFormativeCount() {
                    return this.previousFormativeColumns().length;
                },
                formativeTableColumns() {
                    return 2 + this.previousFormativeCount() + this.formativeCount() + 1;
                },
                summativeTableColumns() {
                    const summaryCols = this.showFinalSummary() ? 2 : 0;
                    return 2 + this.previousSummativeCount() + this.summativeCount() + summaryCols + 1;
                },
                totalAssessmentColumns() {
                    return 2 + this.summativeCount() + this.formativeCount() + 3;
                },
                assessmentCode(index, group) {
                    if (group === 'summative') {
                        return `S${index + 1}`;
                    }
                    return `F${index + 1}`;
                },
                assessmentTooltip(assessment, index) {
                    const goal = (assessment.goal_text || '').trim();
                    const typeLabel = this.assessmentTypeLabel(assessment);
                    return goal ? `${typeLabel} - ${goal}` : typeLabel;
                },
                assessmentLegend(group = null) {
                    const target = group || this.scoreTab;
                    const columns = target === 'summative' ? this.summativeColumns() : this.formativeColumns();
                    return columns.map((assessment, index) => ({
                        code: this.assessmentCode(index, target),
                        title: this.assessmentFullLabel(assessment),
                        type_label: this.assessmentTypeLabel(assessment),
                        goal_text: assessment.goal_text || ''
                    }));
                },
                previousAssessmentLegend(group = null) {
                    const target = group || this.scoreTab;
                    const columns = this.previousAssessmentColumns(target);
                    return columns.map((assessment, index) => ({
                        code: this.assessmentCode(index, target),
                        title: this.assessmentFullLabel(assessment),
                        type_label: this.assessmentTypeLabel(assessment),
                        goal_text: assessment.goal_text || ''
                    }));
                },
                isCustomAssessment(assessment) {
                    return !!(assessment.key || assessment.selection_key);
                },
                isAssessmentEmpty(assessment) {
                    const key = this.assessmentKey(assessment);
                    return !this.students.some(student => {
                        const value = this.scores?.[student.id]?.[key];
                        return value !== undefined && value !== null && value !== '';
                    });
                },
                showDeleteAssessment(assessment) {
                    return this.isCustomAssessment(assessment) && this.isAssessmentEmpty(assessment);
                },
                scoresPayload() {
                    const allowed = new Set(this.assessmentColumns().map(item => this.assessmentKey(item)));
                    const payload = {};
                    this.students.forEach(student => {
                        const row = {};
                        const scores = this.scores?.[student.id] || {};
                        const notes = this.scoreNotes?.[student.id] || {};
                        Object.keys(scores).forEach(key => {
                            if (!allowed.has(String(key))) {
                                return;
                            }
                            const scoreValue = scores[key];
                            const noteValue = notes[key] || '';
                            if ((scoreValue === undefined || scoreValue === null || scoreValue === '') && noteValue === '') {
                                return;
                            }
                            row[key] = {
                                score: scoreValue,
                                note: noteValue
                            };
                        });
                        Object.keys(notes).forEach(key => {
                            if (!allowed.has(String(key)) || row[key]) {
                                return;
                            }
                            const noteValue = notes[key];
                            if (noteValue !== undefined && noteValue !== null && noteValue !== '') {
                                row[key] = { score: '', note: noteValue };
                            }
                        });
                        if (Object.keys(row).length) {
                            payload[student.id] = row;
                        }
                    });
                    return payload;
                },
                competencyPayload() {
                    if (!this.isLastMeetingActive()) {
                        return {};
                    }
                    const payload = {};
                    this.students.forEach(student => {
                        const status = this.competencyStatus?.[student.id];
                        if (!status) {
                            return;
                        }
                        payload[student.id] = status;
                    });
                    return payload;
                },
                initWeights() {
                    const stored = this.restoreWeightsDraft();
                    const next = {};
                    this.assessmentColumns().forEach(assessment => {
                        const key = this.assessmentKey(assessment);
                        let weight = stored[key];
                        if (weight === undefined && assessment?.config?.weight !== undefined) {
                            weight = assessment.config.weight;
                        }
                        if (weight === undefined || weight === null || weight === '') {
                            weight = 1;
                        }
                        weight = Number(weight);
                        if (Number.isNaN(weight) || weight <= 0) {
                            weight = 1;
                        }
                        next[key] = weight;
                    });
                    this.assessmentWeights = next;
                    this.persistWeightsDraft();
                },
                persistWeightsDraft() {
                    try {
                        localStorage.setItem(this.weightsStorageKey(), JSON.stringify(this.assessmentWeights || {}));
                    } catch (e) {
                        // ignore storage errors
                    }
                },
                restoreWeightsDraft() {
                    try {
                        const raw = localStorage.getItem(this.weightsStorageKey());
                        if (!raw) return {};
                        const parsed = JSON.parse(raw);
                        return parsed && typeof parsed === 'object' ? parsed : {};
                    } catch (e) {
                        return {};
                    }
                },
                weightsStorageKey() {
                    const scheduleId = this.selectedSchedule?.id || 'manual';
                    const dateKey = this.sessionDate || 'today';
                    const classKey = this.selectedClass || 'class';
                    const materialKey = this.selectedMaterial || 'material';
                    return `teachingJournalWeights:${scheduleId}:${classKey}:${materialKey}:${dateKey}`;
                },
                finalScoreValue(studentId) {
                    const base = this.summativeBaseTotals?.[String(studentId)] || this.summativeBaseTotals?.[studentId] || {};
                    let total = Number(base.total || 0);
                    let weightSum = Number(base.weight || 0);

                    const addScore = (assessment, rawValue, weightValue) => {
                        if (rawValue === undefined || rawValue === null || rawValue === '') {
                            return;
                        }
                        const score = Number(rawValue);
                        if (Number.isNaN(score)) {
                            return;
                        }
                        let weight = Number(weightValue ?? 1);
                        if (Number.isNaN(weight) || weight <= 0) {
                            weight = 1;
                        }
                        const maxScore = Number(assessment?.max_score || 100);
                        const normalized = maxScore > 0 ? (score / maxScore) * 100 : score;
                        total += normalized * weight;
                        weightSum += weight;
                    };

                    this.previousSummativeColumns().forEach(assessment => {
                        const key = this.assessmentKey(assessment);
                        const raw = this.previousScores?.[studentId]?.[key];
                        const weight = this.previousAssessmentWeights?.[key] ?? assessment?.config?.weight ?? 1;
                        addScore(assessment, raw, weight);
                    });

                    this.summativeColumns().forEach(assessment => {
                        const key = this.assessmentKey(assessment);
                        const raw = this.scores?.[studentId]?.[key];
                        const weight = this.assessmentWeights?.[key] ?? 1;
                        addScore(assessment, raw, weight);
                    });

                    if (!weightSum) return null;
                    return total / weightSum;
                },
                finalScore(studentId) {
                    const result = this.finalScoreValue(studentId);
                    if (result === null) return '-';
                    const formatted = result.toFixed(1);
                    return formatted.endsWith('.0') ? formatted.slice(0, -2) : formatted;
                },
                competencySelectClass(studentId) {
                    const status = this.competencyStatus?.[studentId];
                    if (status === 'tuntas') {
                        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    }
                    if (status === 'needs_guidance') {
                        return 'bg-rose-50 text-rose-700 border-rose-200';
                    }
                    return 'bg-white text-gray-600 border-gray-200';
                },
                previousCompetencySelectClass(studentId) {
                    const status = this.previousCompetencyStatus?.[studentId];
                    if (status === 'tuntas') {
                        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    }
                    if (status === 'needs_guidance') {
                        return 'bg-rose-50 text-rose-700 border-rose-200';
                    }
                    return 'bg-white text-gray-600 border-gray-200';
                },
                previousCompetencyLabel(studentId) {
                    const status = this.previousCompetencyStatus?.[studentId];
                    if (status === 'tuntas') return 'Tuntas';
                    if (status === 'needs_guidance') return 'Perlu Bimbingan';
                    return '-';
                },
                competencyRowClass(studentId) {
                    const status = this.competencyStatus?.[studentId];
                    return status === 'needs_guidance' ? 'bg-rose-50/60' : '';
                },
                hasAiDescription(studentId, mode = 'session') {
                    const source = mode === 'final' ? this.finalFeedback : this.studentMeta;
                    const meta = source?.[studentId] || source?.[String(studentId)] || {};
                    const text = (meta.ai_description || '').trim();
                    return text !== '';
                },
                aiButtonClass(studentId, mode = 'session') {
                    if (!this.currentSession || !this.currentSession.id) {
                        return 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed';
                    }
                    if (mode === 'final' && !this.showFinalFeedbackButton()) {
                        return 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed';
                    }
                    if (this.hasAiDescription(studentId, mode)) {
                        return 'bg-indigo-50 text-indigo-600 border-indigo-200 hover:border-indigo-300';
                    }
                    return 'bg-white text-gray-500 border-gray-200 hover:border-indigo-300 hover:text-indigo-600';
                },
                aiDescriptionUrl(mode = 'session') {
                    if (!this.currentSession || !this.currentSession.id) {
                        return '';
                    }
                    if (mode === 'final') {
                        if (!this.aiFinalDescriptionUrlTemplate) {
                            return '';
                        }
                        return this.aiFinalDescriptionUrlTemplate.replace('__SESSION__', this.currentSession.id);
                    }
                    if (!this.aiDescriptionUrlTemplate) {
                        return '';
                    }
                    return this.aiDescriptionUrlTemplate.replace('__SESSION__', this.currentSession.id);
                },
                aiModalTitle() {
                    if (!this.aiModalStudent) return 'Feedback AI';
                    const name = this.aiModalStudent.name || 'Feedback AI';
                    return this.aiModalMode === 'final' ? `${name} - Feedback Akhir` : name;
                },
                aiModalSubtitle() {
                    if (!this.aiModalStudent) return '';
                    if (this.aiModalMode === 'final') {
                        return 'Rangkuman akhir capaian siswa untuk seluruh modul.';
                    }
                    return 'Lihat dan edit narasi capaian personal untuk siswa ini.';
                },
                openAiModal(student, mode = 'session') {
                    if (!this.currentSession || !this.currentSession.id) {
                        alert('Simpan jurnal terlebih dahulu sebelum membuka feedback AI.');
                        return;
                    }
                    if (mode === 'final' && !this.showFinalFeedbackButton()) {
                        return;
                    }
                    this.aiModalMode = mode;
                    this.aiModalStudent = student;
                    if (mode === 'final') {
                        const meta = this.finalFeedback?.[student.id] || this.finalFeedback?.[String(student.id)] || {};
                        this.aiModalText = meta.ai_description || '';
                    } else {
                        const meta = this.studentMeta?.[student.id] || this.studentMeta?.[String(student.id)] || {};
                        this.aiModalText = meta.ai_description || '';
                    }
                    this.aiModalOpen = true;
                    this.aiModalMessage = '';
                    this.aiModalError = '';
                },
                closeAiModal() {
                    this.aiModalOpen = false;
                    this.aiModalStudent = null;
                    this.aiModalText = '';
                    this.aiModalMode = 'session';
                    this.aiModalMessage = '';
                    this.aiModalError = '';
                },
                saveAiDescription() {
                    if (!this.aiModalStudent) {
                        return;
                    }
                    const url = this.aiDescriptionUrl(this.aiModalMode);
                    if (!url) {
                        return;
                    }
                    this.aiModalSaving = true;
                    this.aiModalMessage = '';
                    this.aiModalError = '';

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken || ''
                        },
                        body: JSON.stringify({
                            student_id: this.aiModalStudent.id,
                            ai_description: this.aiModalText
                        })
                    })
                    .then(resp => resp.json().then(data => ({ ok: resp.ok, data })))
                    .then(({ ok, data }) => {
                        if (!ok) {
                            throw new Error(data?.message || 'Gagal menyimpan feedback AI.');
                        }
                        const nextText = data?.ai_description !== undefined ? data.ai_description : this.aiModalText;
                        const studentId = this.aiModalStudent.id;
                        if (this.aiModalMode === 'final') {
                            if (!this.finalFeedback) {
                                this.finalFeedback = {};
                            }
                            const existing = this.finalFeedback[studentId] || {};
                            this.finalFeedback[studentId] = {
                                ...existing,
                                ai_description: nextText
                            };
                        } else {
                            if (!this.studentMeta) {
                                this.studentMeta = {};
                            }
                            const existing = this.studentMeta[studentId] || {};
                            this.studentMeta[studentId] = {
                                ...existing,
                                ai_description: nextText
                            };
                            if (this.currentSession) {
                                this.currentSession.student_meta = this.studentMeta;
                            }
                        }
                        this.aiModalText = nextText;
                        this.aiModalMessage = data?.message || 'Feedback AI tersimpan.';
                    })
                    .catch(err => {
                        this.aiModalError = err?.message || 'Gagal menyimpan feedback AI.';
                    })
                    .finally(() => {
                        this.aiModalSaving = false;
                    });
                },
                materialLabel(material) {
                    const title = material?.title || 'Modul';
                    const jp = material?.estimated_meetings ? `${material.estimated_meetings} JP` : null;
                    return jp ? `${title} - ${jp}` : title;
                },
                selectedModuleTitle() {
                    if (!this.selectedMaterial) return '';
                    const material = this.lessonPlanMaterials.find(item => String(item.id) === String(this.selectedMaterial));
                    return material?.title || '';
                },
                selectedClassLabel() {
                    const match = this.classSubjects.find(cs => String(cs.id) === String(this.selectedClass));
                    if (!match) return 'Kelas belum dipilih';
                    return `${match.student_class?.name || 'Kelas'} - ${match.subject?.name || 'Mapel'}`;
                },
                scheduleHeadline() {
                    if (!this.selectedSchedule) return 'Belum memilih jadwal';
                    return `${this.selectedSchedule.subject_name || 'Mapel'} - ${this.selectedSchedule.class_name || 'Kelas'}`;
                },
                selectedModuleLine() {
                    const title = this.selectedModuleTitle();
                    return `Modul: ${title || '-'}`;
                },
                selectedMeetingLine() {
                    return `Pertemuan ke ${this.meetingNumber || '-'}`;
                },
                previousAttendanceHeader() {
                    if (!this.previousSession || !this.previousSession.date) {
                        return '-';
                    }
                    return this.formatShortDate(this.previousSession.date);
                },
                currentAttendanceHeader() {
                    return this.formatShortDate(this.sessionDate);
                },
                previousScoreHeader() {
                    if (!this.previousSession || !this.previousSession.date) {
                        return '-';
                    }
                    return this.formatShortDate(this.previousSession.date);
                },
                currentScoreHeader() {
                    return this.formatShortDate(this.sessionDate);
                },
                scheduleSubline() {
                    if (!this.selectedSchedule) return 'Pilih jadwal dari kalender untuk memulai sesi.';
                    return `Tanggal ${this.formattedDate(this.selectedSchedule.date)}`;
                },
                scheduleTime() {
                    if (!this.selectedSchedule || !this.selectedSchedule.start_time) return '-';
                    return `${this.formatTime(this.selectedSchedule.start_time)} - ${this.formatTime(this.selectedSchedule.end_time)}`;
                },
                scheduleClassLabel() {
                    if (this.selectedSchedule) {
                        return `${this.selectedSchedule.class_name || 'Kelas'} - ${this.selectedSchedule.subject_name || 'Mapel'}`;
                    }
                    return this.selectedClassLabel();
                },
                formattedDate(dateStr) {
                    if (!dateStr) return '-';
                    const date = new Date(dateStr);
                    if (Number.isNaN(date.getTime())) return dateStr;
                    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                },
                formatShortDate(dateStr) {
                    if (!dateStr) return '-';
                    const date = new Date(dateStr);
                    if (Number.isNaN(date.getTime())) return dateStr;
                    const day = String(date.getDate()).padStart(2, '0');
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const year = String(date.getFullYear()).slice(-2);
                    return `${day}/${month}/${year}`;
                },
                formatTime(value) {
                    if (!value) return '-';
                    return String(value).slice(0, 5);
                },
                localDateString(date) {
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },
                setStatus(id, status) {
                    if (!this.attendanceEditable()) {
                        return;
                    }
                    this.statuses[id] = status;
                    this.persistAttendanceDraft();
                },
                persistAttendanceDraft() {
                    try {
                        localStorage.setItem(this.attendanceStorageKey(), JSON.stringify(this.statuses || {}));
                    } catch (e) {
                        // ignore storage errors
                    }
                },
                restoreAttendanceDraft() {
                    try {
                        const raw = localStorage.getItem(this.attendanceStorageKey());
                        if (!raw) return {};
                        const parsed = JSON.parse(raw);
                        return parsed && typeof parsed === 'object' ? parsed : {};
                    } catch (e) {
                        return {};
                    }
                },
                attendanceStorageKey() {
                    const scheduleId = this.selectedSchedule?.id || 'manual';
                    const dateKey = this.sessionDate || 'today';
                    const classKey = this.selectedClass || 'class';
                    const materialKey = this.selectedMaterial || 'material';
                    return `teachingJournalAttendance:${scheduleId}:${classKey}:${materialKey}:${dateKey}`;
                },
                attendanceRecap() {
                    const summary = { hadir: 0, sakit: 0, izin: 0, alpa: 0, total: this.students.length };
                    Object.values(this.statuses || {}).forEach(value => {
                        const status = String(value || '').toLowerCase();
                        if (status === 'hadir') summary.hadir += 1;
                        else if (status === 'sakit') summary.sakit += 1;
                        else if (status === 'izin') summary.izin += 1;
                        else if (status === 'alpa') summary.alpa += 1;
                    });
                    return summary;
                },
                previousAttendanceLabel(studentId) {
                    if (!this.previousSession || !this.previousSession.attendance) return '-';
                    return this.attendanceLabel(this.previousSession.attendance[studentId]);
                },
                studentAttendanceRecap(studentId) {
                    const base = this.attendanceSummary?.[studentId] || { hadir: 0, sakit: 0, izin: 0, alpa: 0 };
                    const recap = {
                        hadir: base.hadir || 0,
                        sakit: base.sakit || 0,
                        izin: base.izin || 0,
                        alpa: base.alpa || 0
                    };
                    const current = String(this.statuses?.[studentId] || '').toLowerCase();
                    if (current && recap[current] !== undefined) {
                        recap[current] += 1;
                    }
                    return `H:${recap.hadir} S:${recap.sakit} I:${recap.izin} A:${recap.alpa}`;
                },
                statusClass(id, status) {
                    const active = this.statuses[id] === status;
                    const locked = !this.attendanceEditable();
                    const lockClass = locked ? 'opacity-60 cursor-not-allowed' : '';
                    if (status === 'hadir') return active ? `bg-emerald-100 text-emerald-700 border-emerald-200 ${lockClass}` : `bg-white border-gray-200 text-gray-600 ${lockClass}`;
                    if (status === 'sakit') return active ? `bg-amber-100 text-amber-700 border-amber-200 ${lockClass}` : `bg-white border-gray-200 text-gray-600 ${lockClass}`;
                    if (status === 'izin') return active ? `bg-blue-100 text-blue-700 border-blue-200 ${lockClass}` : `bg-white border-gray-200 text-gray-600 ${lockClass}`;
                    return active ? `bg-red-100 text-red-700 border-red-200 ${lockClass}` : `bg-white border-gray-200 text-gray-600 ${lockClass}`;
                },
                attendanceEditable() {
                    if (!this.selectedSchedule || !this.selectedSchedule.end_time) {
                        return true;
                    }
                    const dateKey = this.sessionDate || this.localDateString(new Date());
                    const todayKey = this.localDateString(new Date());
                    if (dateKey !== todayKey) {
                        return false;
                    }
                    const startTime = this.normalizeTime(this.selectedSchedule.start_time);
                    const endTime = this.normalizeTime(this.selectedSchedule.end_time);
                    const startAt = new Date(`${dateKey}T${startTime}`);
                    const endAt = new Date(`${dateKey}T${endTime}`);
                    if (Number.isNaN(startAt.getTime()) || Number.isNaN(endAt.getTime())) {
                        return false;
                    }
                    const now = new Date().getTime();
                    return now >= startAt.getTime() && now <= endAt.getTime();
                },
                normalizeTime(value) {
                    const raw = String(value || '').trim();
                    return raw.length >= 5 ? raw.slice(0, 5) : raw;
                },
                statusShortLabel(status) {
                    const value = String(status || '').toLowerCase();
                    if (value === 'hadir') return 'H';
                    if (value === 'sakit') return 'S';
                    if (value === 'izin') return 'I';
                    if (value === 'alpa') return 'A';
                    return '-';
                },
                attendanceLabel(status) {
                    if (!status) return '-';
                    const value = String(status).toLowerCase();
                    if (value === 'hadir') return 'H';
                    if (value === 'sakit') return 'S';
                    if (value === 'izin') return 'I';
                    if (value === 'alpa') return 'A';
                    return status;
                },
                previousScore(studentId, assessmentKey) {
                    if (!this.previousSession || !this.previousSession.scores) return '-';
                    const scores = this.previousSession.scores[String(studentId)] || this.previousSession.scores[studentId] || {};
                    const value = scores[String(assessmentKey)] ?? scores[assessmentKey];
                    if (value && typeof value === 'object') {
                        const score = value.score ?? '';
                        return score !== undefined && score !== null && score !== '' ? score : '-';
                    }
                    return value !== undefined && value !== null && value !== '' ? value : '-';
                },
                previousMaterialScore(studentId, assessment) {
                    const key = this.assessmentKey(assessment);
                    const scores = this.materialScores?.[String(studentId)] || this.materialScores?.[studentId] || {};
                    const value = scores[String(key)] ?? scores[key];
                    return value !== undefined && value !== null && value !== '' ? value : '';
                },
                hasPreviousScores(assessment) {
                    const key = this.assessmentKey(assessment);
                    const scoresByStudent = this.materialScores || {};
                    return Object.values(scoresByStudent).some(scores => {
                        if (!scores) return false;
                        const value = scores[String(key)] ?? scores[key];
                        return value !== undefined && value !== null && value !== '';
                    });
                },
                showPreviousScoreHint(studentId, assessment) {
                    if (this.hasCurrentScore(studentId, assessment)) {
                        return false;
                    }
                    return this.previousMaterialScore(studentId, assessment) !== '';
                },
                hasCurrentScore(studentId, assessment) {
                    const key = this.assessmentKey(assessment);
                    const value = this.scores?.[studentId]?.[key];
                    return value !== undefined && value !== null && value !== '';
                },
                scorePlaceholder(studentId, assessment) {
                    if (this.hasCurrentScore(studentId, assessment)) {
                        return 'Nilai';
                    }
                    const prev = this.previousMaterialScore(studentId, assessment);
                    return prev !== '' ? `Nilai sebelumnya: ${prev}` : 'Nilai';
                },
                previousScoresPayload() {
                    if (!this.previousScoresEditable || !this.previousSession || !Array.isArray(this.previousSession.assessments)) {
                        return {};
                    }
                    const payload = {};
                    this.students.forEach(student => {
                        const studentScores = this.previousScores?.[student.id] || {};
                        const mapped = {};
                        this.previousSession.assessments.forEach(assessment => {
                            const key = this.assessmentKey(assessment);
                            const value = studentScores[key];
                            if (value !== undefined && value !== null && value !== '') {
                                mapped[key] = value;
                            }
                        });
                        if (Object.keys(mapped).length) {
                            payload[student.id] = mapped;
                        }
                    });
                    return payload;
                },
                previousWeightsPayload() {
                    if (!this.isLastMeetingActive() || !this.previousSession || !Array.isArray(this.previousSession.assessments)) {
                        return [];
                    }
                    return this.previousSession.assessments.map(assessment => {
                        const key = this.assessmentKey(assessment);
                        let weight = this.previousAssessmentWeights?.[key];
                        if (weight === undefined || weight === null || weight === '') {
                            weight = assessment?.config?.weight;
                        }
                        if (weight === undefined || weight === null || weight === '') {
                            weight = 1;
                        }
                        weight = Number(weight);
                        if (Number.isNaN(weight) || weight <= 0) {
                            weight = 1;
                        }
                        return {
                            id: assessment.id,
                            weight
                        };
                    });
                },
                previousCompetencyPayload() {
                    if (!this.previousScoresEditable || !this.previousSession) {
                        return {};
                    }
                    const payload = {};
                    this.students.forEach(student => {
                        const status = this.previousCompetencyStatus?.[student.id];
                        if (!status) {
                            return;
                        }
                        payload[student.id] = status;
                    });
                    return payload;
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
