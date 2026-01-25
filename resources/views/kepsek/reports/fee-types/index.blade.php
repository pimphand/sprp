<x-app-layout>
    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Laporan Keuangan
            </h2>

            {{-- EXPORT EXCEL --}}
            <a id="export-link" href="#"
               class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:border-green-800 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </a>
        </div>
    </x-slot>

    <div class="space-y-6"
         x-data="reportDashboard({
            initialSchoolId: '{{ $schoolId }}',
            initialAcademicYearId: '{{ $selectedYearId }}',
            initialMode: '{{ $mode }}',
            initialMonth: '{{ $month }}',
            initialYearForMonth: '{{ $yearForMonth }}',
         })">

        {{-- FILTERS --}}
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    @role('yayasan')
                    <div>
                        <label class="text-sm font-medium text-gray-700">Sekolah</label>
                        <select x-model="filters.school_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($schools as $sch)
                                <option value="{{ $sch->id }}">{{ $sch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endrole

                    <div>
                        <label class="text-sm font-medium text-gray-700">Tahun Ajaran</label>
                        <select x-model="filters.academic_year_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($years as $y)
                                <option value="{{ $y->id }}">{{ $y->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Rentang</label>
                        <div class="mt-1 flex flex-col gap-2">
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="filters.mode" value="per_bulan" class="form-radio">
                                <span class="ml-2 text-sm">Per Bulan (satu bulan saja)</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="filters.mode" value="sd_bulan_ini" class="form-radio">
                                <span class="ml-2 text-sm">Sampai Bulan Ini (akumulatif)</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="filters.mode" value="sd_semester_ini" class="form-radio">
                                <span class="ml-2 text-sm">Sampai Semester Ini (akumulatif)</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="filters.mode" value="sd_tahun_ini" class="form-radio">
                                <span class="ml-2 text-sm">Sampai Tahun Ajaran Ini</span>
                            </label>
                        </div>
                    </div>

                    <div
                        x-show="filters.mode === 'per_bulan'"
                        :class="filters.mode !== 'per_bulan' ? 'opacity-50 pointer-events-none' : ''"
                    >
                        <label class="text-sm font-medium text-gray-700">
                            Bulan (untuk mode Per Bulan)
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

        {{-- GRAND TOTAL SUMMARY CARDS --}}
        <div id="grand-total-wrapper" class="bg-white shadow-sm sm:rounded-lg p-6">
            @include('kepsek.reports.fee-types._grand_total_summary', ['grandTotal' => $grandTotal, 'selectedYear' => $selectedYear])
        </div>

        {{-- AREA KONTEN LAPORAN YANG DI-RELOAD VIA AJAX --}}
        <div class="relative space-y-6">
            <div x-show="loading" x-transition class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-20" style="display: none;">
                <div class="text-center">
                    <svg class="animate-spin h-8 w-8 text-indigo-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <p class="mt-2 text-sm font-medium text-gray-700">Memuat Laporan...</p>
                </div>
            </div>

            <div id="report-content-wrapper">
                @include('kepsek.reports.fee-types._report_content')
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>

    <script>
        function reportDashboard(initial) {
            return {
                loading: false,
                filters: {
                    school_id: initial.initialSchoolId ?? '',
                    academic_year_id: initial.initialAcademicYearId ?? '',
                    mode: initial.initialMode || 'sd_tahun_ini',
                    month: initial.initialMonth ?? null,
                    year_for_month: initial.initialYearForMonth ?? null,
                },
                monthInput: (initial.initialYearForMonth && initial.initialMonth)
                    ? `${initial.initialYearForMonth}-${String(initial.initialMonth).padStart(2, '0')}`
                    : '',

                init() {
                    this.$watch('filters', _.debounce(() => {
                        if (this.filters.mode !== 'per_bulan') {
                            this.filters.month = null;
                            this.filters.year_for_month = null;
                            this.monthInput = '';
                        }
                        this.fetchReportContent();
                        this.updateExportLink();
                    }, 350));

                    this.$watch('monthInput', (value) => {
                        if (!value) {
                            this.filters.month = null;
                            this.filters.year_for_month = null;

                            if (this.filters.mode === 'per_bulan') {
                                this.fetchReportContent();
                                this.updateExportLink();
                            }
                            return;
                        }
                        const [year, month] = value.split('-');
                        this.filters.year_for_month = year;
                        this.filters.month = parseInt(month, 10);
                        if (this.filters.mode === 'per_bulan') {
                            this.fetchReportContent();
                            this.updateExportLink();
                        }
                    });

                    this.updateExportLink();
                },

                fetchReportContent() {
                    this.loading = true;
                    const params = new URLSearchParams();
                    if (this.filters.school_id) params.append('school_id', this.filters.school_id);
                    if (this.filters.academic_year_id) params.append('academic_year_id', this.filters.academic_year_id);
                    if (this.filters.mode) params.append('mode', this.filters.mode);
                    if (this.filters.month) params.append('month', this.filters.month);
                    if (this.filters.year_for_month) params.append('year_for_month', this.filters.year_for_month);
                    const query = params.toString();
                    const url = query
                        ? `{{ route('kepsek.monitoring.fee_type') }}?${query}`
                        : `{{ route('kepsek.monitoring.fee_type') }}`;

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
                        .catch(() => {
                            alert('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                            this.loading = false;
                        });
                },

                updateExportLink() {
                    const params = new URLSearchParams();
                    if (this.filters.school_id) params.set('school_id', this.filters.school_id);
                    if (this.filters.academic_year_id) params.set('academic_year_id', this.filters.academic_year_id);
                    if (this.filters.mode) params.set('mode', this.filters.mode);
                    if (this.filters.month) params.set('month', this.filters.month);
                    if (this.filters.year_for_month) params.set('year_for_month', this.filters.year_for_month);
                    params.set('export', 'excel');
                    const exportEl = document.getElementById('export-link');
                    if (exportEl) {
                        const query = params.toString();
                        exportEl.href = query
                            ? `{{ route('kepsek.monitoring.fee_type') }}?${query}`
                            : `{{ route('kepsek.monitoring.fee_type') }}`;
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
