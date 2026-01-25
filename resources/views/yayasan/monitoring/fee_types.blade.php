<x-app-layout>
    {{-- HEADER HALAMAN --}}
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan Jenis Biaya
            </h2>
        </div>
    </x-slot>

    {{-- KONTENER UTAMA DENGAN ALPINEJS --}}
    <div class="space-y-6"
         x-data="reportDashboard({
             initialSchoolId: '{{ $schoolId }}',
             initialAcademicYearId: '{{ $selectedYearId }}',
             initialMode: '{{ $mode }}',
             initialMonth: '{{ $month }}',
             initialYearForMonth: '{{ $yearForMonth }}',
             chartData: {{ json_encode($chartData ?? []) }}
         })">

        {{-- FILTERS --}}
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">

                    {{-- Filter Sekolah (WAJIB UNTUK YAYASAN) --}}
                    <div>
                        <label class="text-sm font-medium text-gray-700">Sekolah</label>
                        <select x-model="filters.school_id"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($schools as $sch)
                                <option value="{{ $sch->id }}">{{ $sch->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Tahun Ajaran</label>
                        <select x-model="filters.academic_year_id"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($years as $y)
                                <option value="{{ $y->id }}">{{ $y->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Rentang</label>
                        <div class="mt-1 flex flex-col gap-2">
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="filters.mode" value="full_year" class="form-radio">
                                <span class="ml-2 text-sm">Seluruh Tahun Ajaran</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="filters.mode" value="per_bulan" class="form-radio">
                                <span class="ml-2 text-sm">Per Bulan (satu bulan saja)</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="filters.mode" value="to_month" class="form-radio">
                                <span class="ml-2 text-sm">Sampai Bulan Ini (akumulatif)</span>
                            </label>
                        </div>
                    </div>

                    <div
                        x-show="filters.mode === 'per_bulan' || filters.mode === 'to_month'"
                        :class="(filters.mode !== 'per_bulan' && filters.mode !== 'to_month') ? 'opacity-50 pointer-events-none' : ''"
                    >
                        <label class="text-sm font-medium text-gray-700">
                            Bulan
                        </label>
                        <input
                            type="month"
                            x-model="monthInput"
                            class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        >
                    </div>
                </div>
            </div>
        </div>

        {{-- STATUS KONEKSI + REFRESH --}}
        <div class="px-1 flex flex-wrap items-center justify-between gap-3">
            <div>
                @if($statusCode === 200)
                    <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-[11px] font-semibold text-green-800">
                        Status koneksi: OK (HTTP 200)
                    </span>
                @elseif($statusCode)
                    <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-[11px] font-semibold text-red-800">
                        Status koneksi: Error (HTTP {{ $statusCode }})
                    </span>
                    @if($statusMessage && $statusMessage !== 'OK')
                        <span class="ml-2 text-xs text-red-600">{{ $statusMessage }}</span>
                    @endif
                @else
                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-800">
                        Status koneksi: Gagal terhubung atau sekolah belum dipilih.
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @isset($fromCache)
                    @if(!is_null($fromCache))
                        @if($fromCache)
                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-[11px] font-semibold text-yellow-800">
                                Sumber data: Cache (server sekolah)
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-semibold text-emerald-800">
                                Sumber data: Fresh dari sekolah
                            </span>
                        @endif
                    @endif
                @endisset

                <button type="button"
                        @click.prevent="fetchReportContent(true)"
                        class="inline-flex items-center gap-1 rounded-md border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wide text-indigo-700 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3.172 7.172a4 4 0 015.656-5.656 4 4 0 015.313.343A4.002 4.002 0 0116 9h-1a3 3 0 10-3-3H9a3 3 0 10-3 3H3a4 4 0 01.172-1.828zM4 11a4 4 0 007.874 1H14a4 4 0 100-8h-1a4 4 0 00-7.874 1H4a4 4 0 000 8h1.126A4 4 0 004 11z" clip-rule="evenodd" />
                    </svg>
                    <span>Refresh dari Sekolah</span>
                </button>
            </div>
        </div>

        {{-- GRAND TOTAL SUMMARY CARDS --}}
        <div id="grand-total-wrapper" class="bg-white shadow-sm sm:rounded-lg p-6">
            @include('yayasan.monitoring.partials._grand_total_summary', [
                'grandTotal'   => $grandTotal,
                'selectedYear' => $selectedYear,
                'fromCache'    => $fromCache ?? null,
            ])
        </div>

        {{-- AREA KONTEN LAPORAN YANG DI-RELOAD VIA AJAX --}}
        <div class="relative space-y-6">
            <div x-show="loading" x-transition
                 class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-20"
                 style="display: none;">
                <div class="text-center">
                    <svg class="animate-spin h-8 w-8 text-indigo-600 mx-auto"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <p class="mt-2 text-sm font-medium text-gray-700">Memuat Laporan...</p>
                </div>
            </div>
            <div id="report-content-wrapper">
                @include('yayasan.monitoring.partials._report_content')
            </div>
        </div>
    </div>

    {{-- SCRIPT UNTUK LIBRARY DAN LOGIKA AJAX --}}
    @push('scripts')
    <script>
        function reportDashboard(initial) {
            return {
                loading: false,
                filters: {
                    school_id: initial.initialSchoolId ?? '',
                    academic_year_id: initial.initialAcademicYearId ?? '',
                    mode: (initial.initialMode && initial.initialMode !== '') ? initial.initialMode : 'full_year',
                    month: initial.initialMonth ?? null,
                    year_for_month: initial.initialYearForMonth ?? null,
                },
                monthInput: (initial.initialYearForMonth && initial.initialMonth)
                    ? `${initial.initialYearForMonth}-${String(initial.initialMonth).padStart(2, '0')}`
                    : '',

                init() {
                    // watch filters (debounced)
                    this.$watch('filters', _.debounce((newVal, oldVal) => {
                        if (this.filters.mode === 'full_year') {
                            this.filters.month = null;
                            this.filters.year_for_month = null;
                            this.monthInput = '';
                        }
                        this.fetchReportContent();
                    }, 350));

                    // watch monthInput
                    this.$watch('monthInput', (value) => {
                        if (!value) {
                            this.filters.month = null;
                            this.filters.year_for_month = null;
                            if (this.filters.mode === 'per_bulan' || this.filters.mode === 'to_month') {
                                this.fetchReportContent();
                            }
                            return;
                        }
                        const [year, month] = value.split('-');
                        this.filters.year_for_month = year;
                        this.filters.month = parseInt(month, 10);

                        if (this.filters.mode === 'per_bulan' || this.filters.mode === 'to_month') {
                            this.fetchReportContent();
                        }
                    });
                },

                fetchReportContent(forceRefresh = false) {
                    // Jangan fetch jika sekolah atau tahun ajaran belum dipilih
                    if (!this.filters.school_id || !this.filters.academic_year_id) {
                        return;
                    }

                    this.loading = true;
                    const params = new URLSearchParams();

                    if (this.filters.school_id)       params.append('school_id', this.filters.school_id);
                    if (this.filters.academic_year_id) params.append('academic_year_id', this.filters.academic_year_id);
                    if (this.filters.mode)           params.append('mode', this.filters.mode);
                    if (this.filters.month)          params.append('month', this.filters.month);
                    if (this.filters.year_for_month) params.append('year_for_month', this.filters.year_for_month);

                    if (forceRefresh) {
                        params.append('refresh_cache', 1);
                    }

                    const url = `{{ route('yayasan.monitoring.fee_types') }}?${params.toString()}`;

                    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            return response.json();
                        })
                        .then(data => {
                            if (data.report_content_html) {
                                document.getElementById('report-content-wrapper').innerHTML = data.report_content_html;
                            }
                            if (data.grand_total_html) {
                                document.getElementById('grand-total-wrapper').innerHTML = data.grand_total_html;
                            }
                            history.pushState({}, '', url);
                            this.loading = false;
                        })
                        .catch((err) => {
                            console.error(err);
                            alert('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                            this.loading = false;
                        });
                }
            }
        }
    </script>
    @endpush

</x-app-layout>
