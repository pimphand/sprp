<x-app-layout>
    <x-slot name="header">
        @php
            $backUrl = $targetPlanId
                ? route('lesson-plans.show', $targetPlanId)
                : route('lesson-plans.index');
        @endphp
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500 font-semibold">Pratinjau Modul</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $material->title }}
                </h2>
                <p class="text-xs text-gray-500">
                    {{ $plan?->subject?->name ?? 'Mapel' }} ƒ?› Kelas {{ $plan?->grade_level ?? '-' }}
                    @if(optional($plan?->classSubject?->studentClass)->name)
                        ƒ?› {{ $plan?->classSubject?->studentClass?->name }}
                    @endif
                    ƒ?› Oleh {{ $plan?->employee?->user?->name ?? 'Guru' }}
                </p>
            </div>
            <a href="{{ $backUrl }}" class="inline-flex items-center px-3 py-1.5 border border-gray-200 text-xs font-semibold rounded-md text-gray-600 bg-white hover:text-gray-800 hover:border-gray-300 transition">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-4">
        @php
            $status = $material->status ?? ($plan?->status ?? 'draft');
            $statusLabel = strtoupper($status);
            $statusClasses = match ($status) {
                'approved' => 'bg-green-100 text-green-800 border-green-200',
                'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                default => 'bg-gray-100 text-gray-600 border-gray-200',
            };
            $versionNumber = $material->latest_version_number ?? ($material->current_version_id ? 1 : 0);
            $versionLabel = $versionNumber > 0 ? 'v' . $versionNumber : '-';
            $versionsCount = $material->versions_count ?? 0;
            $lastUpdated = $material->currentVersion?->created_at ?? $material->updated_at;
            $reviewCount = $reviewStats['count'] ?? 0;
            $avgRating = $reviewStats['avg'] ?? 0;
        @endphp

        <div class="grid gap-4 lg:grid-cols-12">
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Informasi Modul</p>
                            <p class="text-xs text-gray-500">Ringkasan status dan versi.</p>
                        </div>
                        <span class="text-[10px] px-2 py-1 rounded-full border {{ $statusClasses }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                    <div class="space-y-2 text-xs text-gray-600">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-gray-700">Versi aktif</span>
                            <span>{{ $versionLabel }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-gray-700">Total versi</span>
                            <span>{{ $versionsCount }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-gray-700">Terakhir update</span>
                            <span>{{ optional($lastUpdated)->format('d M Y H:i') ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-3">
                        <p class="text-sm text-gray-700">Anda bisa menyalin modul ini ke rencana Anda.</p>
                        <div class="mt-3 flex items-center justify-between gap-2">
                            @if($targetPlanId)
                                @if(!empty($alreadyCopied))
                                    <span class="px-3 py-2 bg-gray-100 text-gray-500 text-xs font-semibold rounded-lg border border-gray-200">
                                        Sudah Disalin
                                    </span>
                                @else
                                    <form action="{{ route('lesson-plans.material.duplicate', $material->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <input type="hidden" name="target_plan_id" value="{{ $targetPlanId }}">
                                        <button type="submit" class="w-full px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-emerald-700">
                                            Salin ke Plan Saya
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="text-xs text-gray-500">Buka dari plan Anda untuk menyalin.</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Review Guru</p>
                            <p class="text-xs text-gray-500">Berikan bintang dan komentar.</p>
                        </div>
                        <span class="text-[10px] px-2 py-1 rounded-full bg-amber-100 text-amber-700 border border-amber-200">Review</span>
                    </div>
                    <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                        <div class="flex items-center gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-3 h-3 {{ $avgRating >= $i ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.449a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.449a1 1 0 00-1.175 0l-3.37 2.449c-.783.57-1.838-.197-1.539-1.118l1.288-3.955a1 1 0 00-.364-1.118L2.08 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"/>
                                </svg>
                            @endfor
                        </div>
                        @if($reviewCount > 0)
                            <span>{{ number_format((float) $avgRating, 1) }} / 5</span>
                            <span>({{ $reviewCount }} review)</span>
                        @else
                            <span>Belum ada review</span>
                        @endif
                    </div>

                    @if($canReview)
                        <form method="POST" action="{{ route('lesson-plans.material.reviews.store', $material->id) }}" class="mt-3">
                            @csrf
                            @php
                                $selectedRating = (int) old('rating', $existingReview?->rating ?? 0);
                            @endphp
                            <div class="review-stars flex items-center gap-1">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio"
                                           id="rating-{{ $material->id }}-{{ $i }}"
                                           name="rating"
                                           value="{{ $i }}"
                                           class="sr-only"
                                           required
                                           @checked($selectedRating === $i)>
                                    <label for="rating-{{ $material->id }}-{{ $i }}" class="cursor-pointer">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.449a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.449a1 1 0 00-1.175 0l-3.37 2.449c-.783.57-1.838-.197-1.539-1.118l1.288-3.955a1 1 0 00-.364-1.118L2.08 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"/>
                                        </svg>
                                    </label>
                                @endfor
                            </div>
                            <div class="mt-3">
                                <textarea name="comment"
                                          rows="4"
                                          class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                          placeholder="Tulis komentar...">{{ old('comment', $existingReview?->comment ?? '') }}</textarea>
                            </div>
                            <div class="mt-3">
                                <button type="submit"
                                        class="w-full inline-flex justify-center items-center px-4 py-2 text-sm font-semibold rounded-lg shadow transition-colors bg-amber-500 text-white hover:bg-amber-600">
                                    Simpan Review
                                </button>
                            </div>
                            @if($existingReview)
                                <p class="mt-2 text-[11px] text-gray-500">Anda sudah memberi review. Kirim ulang untuk memperbarui.</p>
                            @endif
                        </form>
                    @else
                        <p class="mt-3 text-[11px] text-gray-500">Review hanya tersedia untuk modul ajar yang disetujui dan bukan milik Anda.</p>
                    @endif

                    @if($material->reviews?->isNotEmpty())
                        <div class="mt-4 border-t border-gray-100 pt-3 space-y-3">
                            @foreach($material->reviews as $review)
                                <div class="text-xs text-gray-600">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-gray-700">
                                            {{ $review->reviewer?->user?->name ?? 'Guru' }}
                                            @if($review->reviewer_employee_id === auth()->user()?->employee?->id)
                                                <span class="text-[10px] text-indigo-500">(Anda)</span>
                                            @endif
                                        </span>
                                        <span class="text-[10px] text-gray-400">{{ optional($review->created_at)->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex items-center gap-1 mt-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-3 h-3 {{ $review->rating >= $i ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.449a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.449a1 1 0 00-1.175 0l-3.37 2.449c-.783.57-1.838-.197-1.539-1.118l1.288-3.955a1 1 0 00-.364-1.118L2.08 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    @if(!empty($review->comment))
                                        <p class="mt-1 text-[11px] text-gray-500">{{ $review->comment }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if($relatedMaterials->isNotEmpty())
                    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-4 space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Versi Lain dari Guru Mapel Sama</p>
                                <p class="text-xs text-gray-500">Pilih untuk melihat modul versi lain yang sudah dibuat.</p>
                            </div>
                            <span class="text-[10px] px-2 py-1 rounded-full bg-indigo-100 text-indigo-700 border border-indigo-200">
                                {{ $relatedMaterials->count() }} versi
                            </span>
                        </div>
                        <div class="space-y-2">
                            @foreach($relatedMaterials as $alt)
                                <a href="{{ route('lesson-plans.material.preview-copy', [$alt->id, 'target_plan_id' => $targetPlanId]) }}"
                                   class="border border-gray-100 rounded-xl p-3 bg-gray-50 hover:bg-white hover:border-indigo-200 transition shadow-sm block">
                                    <p class="text-xs text-gray-500">
                                        Oleh {{ $alt?->plan?->employee?->user?->name ?? 'Guru' }}
                                    </p>
                                    <p class="text-sm font-bold text-gray-800 mt-1">{{ $alt->title }}</p>
                                    <p class="text-[11px] text-gray-500 mt-1">
                                        Kelas/Tingkat: {{ $alt?->plan?->grade_level ?? '-' }}
                                        @if(optional($alt?->plan?->classSubject?->studentClass)->name)
                                            ƒ?› {{ $alt?->plan?->classSubject?->studentClass?->name }}
                                        @endif
                                    </p>
                                    <p class="text-[10px] text-gray-400 mt-1">
                                        Update: {{ optional($alt?->updated_at)->format('d M Y H:i') ?? '-' }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-8">
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 module-preview max-w-none">
                    {!! $material->content_html !!}
                </div>
            </div>
        </div>
    </div>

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
        .review-stars {
            display: inline-flex;
            flex-direction: row-reverse;
        }
        .review-stars label svg {
            color: #d1d5db;
            transition: color 0.2s ease;
        }
        .review-stars input:checked ~ label svg,
        .review-stars label:hover ~ label svg,
        .review-stars label:hover svg {
            color: #fbbf24;
        }
    </style>
    @endpush
</x-app-layout>
