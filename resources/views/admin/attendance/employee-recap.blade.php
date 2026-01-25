<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Rekap Kehadiran GTK Per Bulan</h2>
    </x-slot>

    <div class="space-y-4">
        <div class="rounded border bg-white px-4 py-4 space-y-3">
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="space-y-1">
                    <label class="text-sm font-medium text-gray-700">Pilih GTK</label>
                    <select id="recap-employee" class="w-full rounded border-gray-300 text-sm">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->position }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-medium text-gray-700">Bulan</label>
                    <input type="month" id="recap-month" class="rounded border-gray-300 text-sm w-full" value="{{ now()->format('Y-m') }}">
                </div>
                <div class="flex items-end">
                    <button id="recap-refresh" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 w-full sm:w-auto">Muat Rekap</button>
                </div>
            </div>
        </div>

        <div class="rounded border bg-white px-4 py-4 space-y-3">
            <div id="recap-header" class="text-sm text-gray-700"></div>
            <div id="recap-periods" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 text-xs"></div>
            <div id="recap-stats" class="grid grid-cols-2 sm:grid-cols-6 gap-2 text-center text-xs"></div>
            <div id="recap-days" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2 text-xs"></div>
        </div>
    </div>

    <script>
        const recapEmployee = document.getElementById('recap-employee');
        const recapMonth = document.getElementById('recap-month');
        const recapHeader = document.getElementById('recap-header');
        const recapStats = document.getElementById('recap-stats');
        const recapDays = document.getElementById('recap-days');
        const recapPeriods = document.getElementById('recap-periods');
        const btnRefresh = document.getElementById('recap-refresh');

        async function loadRecap() {
            recapStats.innerHTML = 'Memuat...';
            recapDays.innerHTML = '';
            recapPeriods.innerHTML = '';
            const empId = recapEmployee.value;
            const month = recapMonth.value;
            try {
                const res = await fetch(`{{ route('admin.attendance.requests.recap.data') }}?employee_id=${empId}&month=${month}`);
                const data = await res.json();
                recapHeader.textContent = `${data.employee.full_name} (${data.employee.position}) - ${data.month}`;
                const periods = data.periods || {};
                const labelMap = {
                    month: 'Bulan ini',
                    semester: 'Semester berjalan',
                    academic_year: 'Tahun ajaran',
                    ytd: 'S.d hari ini (mulai 1 Juli)'
                };
                recapPeriods.innerHTML = Object.entries(labelMap).map(([key, label]) => {
                    const p = periods[key] || {counts:{}};
                    const c = p.counts || {};
                    return `<div class="rounded border px-3 py-2 space-y-1 bg-gray-50">
                        <div class="text-sm font-semibold text-gray-900">${label}</div>
                        <div class="text-[11px] text-gray-700">H:${c.hadir||0} I:${c.izin||0} S:${c.sakit||0} P:${c.pending||0} A:${c.alpa||0} L:${c.off||0}</div>
                        <div class="text-[11px] text-gray-700">Terlambat: ${p.late_count||0}x (${p.late_minutes||0} m)</div>
                        <div class="text-[11px] text-gray-700">Pulang awal: ${p.early_count||0}x (${p.early_minutes||0} m)</div>
                    </div>`;
                }).join('');

                const counts = periods.month?.counts || {};
                const statItems = [
                    {label: 'Hadir', code: 'hadir', color: 'text-emerald-700'},
                    {label: 'Izin', code: 'izin', color: 'text-indigo-700'},
                    {label: 'Sakit', code: 'sakit', color: 'text-amber-700'},
                    {label: 'Pending', code: 'pending', color: 'text-amber-700'},
                    {label: 'Alpa', code: 'alpa', color: 'text-rose-700'},
                    {label: 'Libur', code: 'off', color: 'text-gray-600'},
                ];
                recapStats.innerHTML = statItems.map(item => `<div class="rounded border px-2 py-2 ${item.color} font-semibold">${item.label}<div class="text-lg text-gray-900">${counts[item.code] ?? 0}</div></div>`).join('');
                recapDays.innerHTML = (data.days || []).map(day => {
                    const badge = day.code === 'hadir' ? 'bg-emerald-100 text-emerald-700'
                        : day.code === 'izin' ? 'bg-indigo-100 text-indigo-700'
                        : day.code === 'sakit' ? 'bg-amber-100 text-amber-700'
                        : day.code === 'pending' ? 'bg-yellow-100 text-yellow-800'
                        : day.code === 'off' ? 'bg-gray-100 text-gray-600'
                        : 'bg-rose-100 text-rose-700';
                    const extras = [];
                    if (day.late_minutes) extras.push(`Telat ${day.late_minutes}m`);
                    if (day.early_minutes) extras.push(`Pulang awal ${day.early_minutes}m`);
                    return `<div class="rounded border ${badge} px-2 py-2">
                        <div class="font-semibold">${day.date}</div>
                        <div class="text-[11px]">${day.label}</div>
                        <div class="text-[10px] text-gray-700">${day.note}</div>
                        ${extras.length ? `<div class="text-[10px] text-rose-700">${extras.join(' · ')}</div>` : ''}
                    </div>`;
                }).join('');
            } catch (e) {
                recapStats.innerHTML = '<div class="text-rose-700">Gagal memuat data.</div>';
            }
        }

        if (btnRefresh) {
            btnRefresh.addEventListener('click', loadRecap);
        }
        document.addEventListener('DOMContentLoaded', loadRecap);
    </script>
</x-app-layout>
