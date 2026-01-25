<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Absensi GTK</h2>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-lg border bg-white px-4 py-3">
                <div class="text-sm text-gray-500">Jadwal Datang</div>
                <div class="text-xl font-semibold text-gray-900">{{ $expected['start'] ?? '-' }}</div>
                <div class="text-xs uppercase text-gray-500">Mode {{ $expected['mode'] }}</div>
            </div>
            <div class="rounded-lg border bg-white px-4 py-3">
                <div class="text-sm text-gray-500">Jadwal Pulang</div>
                <div class="text-xl font-semibold text-gray-900">{{ $expected['end'] ?? '-' }}</div>
                <div class="text-xs uppercase text-gray-500">Mode {{ $expected['mode'] }}</div>
            </div>
            <div class="rounded-lg border bg-white px-4 py-3">
                <div class="text-sm text-gray-500">Status Hari Ini</div>
                @if($activeRequest)
                    <div class="text-sm font-semibold text-indigo-700">{{ strtoupper($activeRequest->type) }} ({{ $activeRequest->status === 'pending' ? 'Menunggu' : 'Disetujui' }})</div>
                @endif
                <div class="text-sm text-gray-800">Check-in: {{ optional($checkin?->recorded_at)->format('H:i') ?? '-' }}</div>
                <div class="text-sm text-gray-800">Check-out: {{ optional($checkout?->recorded_at)->format('H:i') ?? '-' }}</div>
            </div>
        </div>

        <div class="rounded-lg border bg-white px-4 py-4 space-y-3" id="geo-panel">
            @if($isOff)
                <div class="rounded border border-amber-200 bg-amber-50 px-3 py-2 text-amber-800 text-sm">Hari ini bukan hari kerja Anda. Absensi dinonaktifkan.</div>
            @endif
            <div class="text-sm text-gray-700">
                Titik sekolah: <b>{{ number_format((float) $school->lat, 6) }}, {{ number_format((float) $school->lng, 6) }}</b>
                | Radius: <b>{{ $radiusMeter }} m</b>
                <span class="ml-2 text-gray-600" id="location-text">Lokasi belum diambil.</span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" id="btn-locate" @if($isOff) disabled @endif class="rounded bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300 disabled:bg-gray-100 disabled:text-gray-500">Ambil Lokasi</button>
                <form method="POST" action="{{ route('employee.attendance.store') }}" class="inline-flex items-center gap-2">
                    @csrf
                    <input type="hidden" name="lat" id="lat-in">
                    <input type="hidden" name="lng" id="lng-in">
                    <input type="hidden" name="accuracy" id="acc-in">
                    <input type="hidden" name="type" value="in">
                    <button type="submit" id="btn-checkin" @if($isOff) disabled @endif disabled class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white disabled:bg-gray-300 disabled:text-gray-600">Check-in</button>
                </form>
                <form method="POST" action="{{ route('employee.attendance.store') }}" class="inline-flex items-center gap-2">
                    @csrf
                    <input type="hidden" name="lat" id="lat-out">
                    <input type="hidden" name="lng" id="lng-out">
                    <input type="hidden" name="accuracy" id="acc-out">
                    <input type="hidden" name="type" value="out">
                    <button type="submit" id="btn-checkout" @if($isOff) disabled @endif disabled class="rounded bg-sky-600 px-4 py-2 text-sm font-semibold text-white disabled:bg-gray-300 disabled:text-gray-600">Check-out</button>
                </form>
            </div>
            <div class="text-sm text-gray-700" id="distance-text"></div>
        </div>

        <div class="rounded-lg border bg-white px-4 py-4 space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <div class="text-base font-semibold text-gray-900">Permohonan Izin/Sakit</div>
                    <p class="text-sm text-gray-600">Ajukan permohonan dengan rentang tanggal. Lampiran opsional (foto/surat dokter).</p>
                </div>
            </div>
            <form class="grid gap-3 sm:grid-cols-2" method="POST" action="{{ route('employee.attendance.request.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="space-y-1">
                    <label class="text-sm font-medium text-gray-700">Jenis Permohonan</label>
                    <select name="type" class="rounded border-gray-300 text-sm w-full">
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-medium text-gray-700">Lampiran (opsional)</label>
                    <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="text-sm">
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-medium text-gray-700">Mulai Tanggal</label>
                    <input type="date" name="start_date" value="{{ now()->toDateString() }}" class="rounded border-gray-300 text-sm w-full" required>
                </div>
                <div class="space-y-1">
                    <label class="text-sm font-medium text-gray-700">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ now()->toDateString() }}" class="rounded border-gray-300 text-sm w-full">
                    <p class="text-xs text-gray-500">Kosongkan untuk satu hari.</p>
                </div>
                <div class="sm:col-span-2 space-y-1">
                    <label class="text-sm font-medium text-gray-700">Alasan</label>
                    <textarea name="reason" rows="3" class="w-full rounded border-gray-300 text-sm" placeholder="Tulis alasan singkat"></textarea>
                </div>
                <div class="sm:col-span-2 flex justify-end">
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Kirim Permohonan</button>
                </div>
            </form>

            <div class="space-y-2">
                <div class="text-sm font-semibold text-gray-800">Riwayat Permohonan Terakhir</div>
                <div class="divide-y divide-gray-100 rounded border">
                    @forelse($requests as $req)
                        <div class="px-3 py-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                            <div>
                                <div class="text-sm font-semibold text-gray-900">{{ ucfirst($req->type) }} ({{ $req->start_date->format('d M Y') }}{{ $req->end_date ? ' - '.$req->end_date->format('d M Y') : '' }})</div>
                                <div class="text-xs text-gray-600">{{ $req->reason ?: 'Tanpa keterangan' }}</div>
                            </div>
                            <div class="text-xs font-semibold {{ $req->status === 'approved' ? 'text-emerald-700' : ($req->status === 'rejected' ? 'text-rose-700' : 'text-amber-700') }}">
                                {{ strtoupper($req->status) }}
                                @if($req->handled_by_role)
                                    <span class="text-gray-600 font-normal">oleh {{ $req->handled_by_role }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="px-3 py-2 text-sm text-gray-500">Belum ada permohonan.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="rounded-lg border bg-white px-4 py-4 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="text-base font-semibold text-gray-900">Rekap Kehadiran</div>
                    <p class="text-sm text-gray-600">Pilih bulan; lihat ringkasan bulan, semester, tahun ajaran, dan s.d hari ini.</p>
                </div>
                <input type="month" id="recap-month" class="rounded border-gray-300 text-sm" value="{{ now()->format('Y-m') }}">
            </div>
            <div id="recap-periods" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 text-xs"></div>
            <div id="recap-stats" class="grid grid-cols-2 sm:grid-cols-6 gap-2 text-center text-xs"></div>
            <div id="recap-days" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2 text-xs"></div>
        </div>
    </div>

    <script>
        const recapMonth = document.getElementById('recap-month');
        const recapStats = document.getElementById('recap-stats');
        const recapDays = document.getElementById('recap-days');
        const recapPeriods = document.getElementById('recap-periods');
        async function loadRecap(month) {
            recapStats.innerHTML = 'Memuat...';
            recapDays.innerHTML = '';
            recapPeriods.innerHTML = '';
            try {
                const res = await fetch(`{{ route('employee.attendance.recap') }}?month=${month}`);
                const data = await res.json();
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
                recapStats.innerHTML = '<div class="text-rose-700">Gagal memuat rekap.</div>';
            }
        }
        if (recapMonth) {
            loadRecap(recapMonth.value);
            recapMonth.addEventListener('change', (e) => loadRecap(e.target.value));
        }

        const schoolLat = {{ (float) $school->lat }};
        const schoolLng = {{ (float) $school->lng }};
        const radius = {{ (int) $radiusMeter }};
        const btnLocate = document.getElementById('btn-locate');
        const locText = document.getElementById('location-text');
        const distText = document.getElementById('distance-text');
        const btnIn = document.getElementById('btn-checkin');
        const btnOut = document.getElementById('btn-checkout');
        const latIn = document.getElementById('lat-in');
        const lngIn = document.getElementById('lng-in');
        const accIn = document.getElementById('acc-in');
        const latOut = document.getElementById('lat-out');
        const lngOut = document.getElementById('lng-out');
        const accOut = document.getElementById('acc-out');

        function haversine(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
            return 2 * R * Math.asin(Math.sqrt(a));
        }

        function updateLocation(lat, lng, acc) {
            const dist = haversine(lat, lng, schoolLat, schoolLng);
            const ok = dist <= radius;
            latIn.value = latOut.value = lat;
            lngIn.value = lngOut.value = lng;
            accIn.value = accOut.value = acc ?? '';
            btnIn.disabled = !ok;
            btnOut.disabled = !ok;
            locText.textContent = `Lokasi: ${lat.toFixed(6)}, ${lng.toFixed(6)} (akurasi ${Math.round(acc ?? 0)} m)`;
            distText.textContent = `Jarak ke sekolah: ${Math.round(dist)} m`;
            if (!ok) {
                distText.classList.add('text-red-600');
            } else {
                distText.classList.remove('text-red-600');
            }
        }

        if (btnLocate) {
            btnLocate.addEventListener('click', () => {
                btnLocate.disabled = true;
                btnLocate.textContent = 'Memuat...';
                navigator.geolocation.getCurrentPosition((pos) => {
                    const {latitude, longitude, accuracy} = pos.coords;
                    updateLocation(latitude, longitude, accuracy);
                    btnLocate.textContent = 'Ambil Ulang Lokasi';
                    btnLocate.disabled = false;
                }, () => {
                    locText.textContent = 'Gagal mengambil lokasi.';
                    btnLocate.textContent = 'Coba Lagi';
                    btnLocate.disabled = false;
                }, {enableHighAccuracy: true, timeout: 8000});
            });
        }
    </script>
</x-app-layout>
