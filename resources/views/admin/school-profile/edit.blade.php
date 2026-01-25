<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil Sekolah
        </h2>
    </x-slot>

    <div class="space-y-8">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="font-bold">Terjadi Kesalahan:</span>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 md:p-8 text-gray-900">
                <form action="{{ route('admin.school-profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Data Utama & Info Sekolah --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg border">
                            <h3 class="font-semibold mb-2">Data Utama (diatur oleh Yayasan)</h3>
                            <p><strong>Nama Sekolah:</strong> {{ $school->name }}</p>
                            <p><strong>Kepala Sekolah:</strong> {{ $school->principal_name ?? '-' }}</p>
                        </div>
                        <div>
                            <label for="npsn" class="block text-sm font-medium text-gray-700">NPSN</label>
                            <input type="text" name="npsn" id="npsn" value="{{ old('npsn', $school->npsn) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Telepon</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $school->phone) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $school->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="public_url" class="block text-sm font-medium text-gray-700">
                                Website Sekolah (Opsional)
                            </label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <input type="url" name="public_url" id="public_url" 
                                    class="block w-full flex-1 rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                    placeholder="https://sekolah.sch.id" 
                                    value="{{ old('public_url', $school->public_url) }}">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                <span class="font-semibold text-blue-600">Info Fitur Tanda Tangan:</span> 
                                Jika diisi, dokumen (surat/kwitansi) akan menggunakan <b>QR Code Validasi Online</b> (TTE). 
                                Jika dikosongkan, dokumen akan menggunakan format <b>Tanda Tangan Basah</b> (Manual).
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label for="address_line_1" class="block text-sm font-medium text-gray-700">Alamat Baris 1</label>
                            <textarea name="address_line_1" id="address_line_1" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('address_line_1', $school->address_line_1) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="address_line_2" class="block text-sm font-medium text-gray-700">Alamat Baris 2 (Kab./Kota)</label>
                            <input type="text" name="address_line_2" id="address_line_2" value="{{ old('address_line_2', $school->address_line_2) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    {{-- Pengaturan Kop Surat --}}
                    <div class="mt-6 pt-6 border-t">
                        @include('admin.school-profile.partials.form-letterhead-structured', ['school' => $school])
                    </div>
                    
                    {{-- ▼▼▼ BLOK BARU: PENGATURAN HARI DAN JAM KERJA ▼▼▼ --}}
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="text-lg font-medium">Pengaturan Jam Kerja & Kehadiran</h3>
                        <p class="text-sm text-gray-600">Pengaturan ini akan berlaku untuk seluruh sekolah sebagai acuan jam masuk dan pulang.</p>
                        
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Pengaturan Hari Kerja --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hari Kerja Efektif</label>
                                @php
                                    $days = [
                                        '1' => 'Senin', '2' => 'Selasa', '3' => 'Rabu', 
                                        '4' => 'Kamis', '5' => 'Jumat', '6' => 'Sabtu', '0' => 'Minggu'
                                    ];
                                    $work_days = old('work_days', $school->work_days ?? []);
                                @endphp
                                <div class="space-y-2">
                                @foreach($days as $key => $day)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="work_days[]" value="{{ $key }}"
                                               @checked(in_array((string)$key, $work_days))
                                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">{{ $day }}</span>
                                    </label>
                                @endforeach
                                </div>
                            </div>
                            
                            {{-- Pengaturan Jam Kerja --}}
                            <div class="space-y-4">
                                <div>
                                    <label for="attn_start_time" class="block text-sm font-medium text-gray-700">Jam Masuk</label>
                                    <input type="time" name="attn_start_time" id="attn_start_time" value="{{ old('attn_start_time', optional($school->attn_start_time)->format('H:i')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label for="attn_end_time" class="block text-sm font-medium text-gray-700">Jam Pulang</label>
                                    <input type="time" name="attn_end_time" id="attn_end_time" value="{{ old('attn_end_time', optional($school->attn_end_time)->format('H:i')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label for="attn_late_tolerance_min" class="block text-sm font-medium text-gray-700">Toleransi Keterlambatan (menit)</label>
                                    <input type="number" name="attn_late_tolerance_min" id="attn_late_tolerance_min" min="0" value="{{ old('attn_late_tolerance_min', $school->attn_late_tolerance_min ?? 0) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label for="attn_early_tolerance_min" class="block text-sm font-medium text-gray-700">Toleransi Pulang Cepat (menit)</label>
                                    <input type="number" name="attn_early_tolerance_min" id="attn_early_tolerance_min" min="0" value="{{ old('attn_early_tolerance_min', $school->attn_early_tolerance_min ?? 0) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- ▲▲▲ AKHIR BLOK BARU ▲▲▲ --}}

                    {{-- Pengaturan Absensi Geofencing --}}
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="text-lg font-medium">Pengaturan Absensi Geofencing</h3>
                        <div class="mt-4 flex items-center gap-3">
                            <button type="button" id="btnGetLocation" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2 px-3 rounded">
                                Ambil Koordinat Otomatis
                            </button>
                            <span id="geoStatus" class="text-xs text-gray-500"></span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                            <div>
                                <label for="lat" class="block text-sm font-medium text-gray-700">Latitude</label>
                                <input type="text" name="lat" id="lat" value="{{ old('lat', $school->lat) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                            <div>
                                <label for="lng" class="block text-sm font-medium text-gray-700">Longitude</label>
                                <input type="text" name="lng" id="lng" value="{{ old('lng', $school->lng) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                            <div>
                                <label for="geofence_radius_m" class="block text-sm font-medium text-gray-700">Radius Absensi (meter)</label>
                                <input type="number" name="geofence_radius_m" id="geofence_radius_m" min="10" step="1" value="{{ old('geofence_radius_m', $school->geofence_radius_m ?? 100) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            Klik <em>Ambil Koordinat Otomatis</em> untuk mengisi lokasi sekolah berdasarkan posisi Anda saat ini.
                            Anda dapat menyeret marker pada peta untuk koreksi titik. Lingkaran menunjukkan radius geofence.
                        </p>
                        <div class="mt-4">
                            <div id="map" class="w-full rounded-lg border relative overflow-hidden" style="height:380px;"></div>
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Perbarui Profil Sekolah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ====== asset stacks ====== --}}
    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
    <style>
    #map { height: 380px; }
    .leaflet-container { position: relative !important; overflow: hidden; z-index: 0; }
    .leaflet-container img.leaflet-tile,
    .leaflet-container .leaflet-tile-pane img,
    .leaflet-container img.leaflet-image-layer {
        max-width: none !important;
        max-height: none !important;
    }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
    <script>
    (function () {
    const latInput = document.getElementById('lat');
        const lngInput = document.getElementById('lng');
        const radiusInput = document.getElementById('geofence_radius_m');
        const btnGet = document.getElementById('btnGetLocation');
        const statusEl = document.getElementById('geoStatus');

        const DEFAULT = {
            lat: parseFloat(latInput.value) || -2.5489,
            lng: parseFloat(lngInput.value) || 118.0149,
            radius: parseInt(radiusInput.value || '150', 10)
        };

        const map = L.map('map');
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([DEFAULT.lat, DEFAULT.lng], {draggable: true}).addTo(map);
        let circle = L.circle([DEFAULT.lat, DEFAULT.lng], {
            radius: DEFAULT.radius, color: '#2563eb', weight: 1,
            fillColor: '#3b82f6', fillOpacity: 0.15
        }).addTo(map);

        map.setView([DEFAULT.lat, DEFAULT.lng], 16);

        function updateFromInputs() {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(lngInput.value);
            const r   = Math.max(10, parseInt(radiusInput.value || '10', 10));
            if (Number.isFinite(lat) && Number.isFinite(lng)) {
                marker.setLatLng([lat, lng]);
                circle.setLatLng([lat, lng]);
                circle.setRadius(r);
                map.setView([lat, lng]);
                map.invalidateSize();
            }
        }

        marker.on('moveend', (e) => {
            const {lat, lng} = e.target.getLatLng();
            latInput.value = lat.toFixed(6);
            lngInput.value = lng.toFixed(6);
            circle.setLatLng([lat, lng]);
        });

        latInput.addEventListener('change', updateFromInputs);
        lngInput.addEventListener('change', updateFromInputs);
        radiusInput.addEventListener('change', updateFromInputs);

        function setStatus(msg, isError = false) {
            statusEl.textContent = msg || '';
            statusEl.className = 'text-xs ' + (isError ? 'text-red-600' : 'text-gray-500');
        }

        function getLocation() {
            if (!('geolocation' in navigator)) {
                setStatus('Browser Anda tidak mendukung geolokasi.', true);
                return;
            }
            setStatus('Mengambil koordinat... mohon izinkan akses lokasi.');
            btnGet.disabled = true;

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const {latitude, longitude, accuracy} = pos.coords;
                    latInput.value = latitude.toFixed(6);
                    lngInput.value = longitude.toFixed(6);
                    const rNow = parseInt(radiusInput.value || '0', 10);
                    if (!rNow || rNow < 10) radiusInput.value = Math.max(Math.round(accuracy), 100);
                    updateFromInputs();
                    setStatus(`Koordinat: ${latitude.toFixed(6)}, ${longitude.toFixed(6)} (akurasi ~${Math.round(accuracy)}m)`);
                    btnGet.disabled = false;
                },
                (err) => {
                    setStatus(err.code === 1 ? 'Izin lokasi ditolak.'
                            : err.code === 2 ? 'Lokasi tidak tersedia.'
                            : 'Timeout mendapatkan lokasi.', true);
                    btnGet.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }
        btnGet.addEventListener('click', getLocation);

        const mapEl = document.getElementById('map');
        const fixSize = () => map.invalidateSize();
        map.whenReady(fixSize);
        window.addEventListener('load', fixSize);
        window.addEventListener('resize', fixSize);
        if ('ResizeObserver' in window) {
            new ResizeObserver(fixSize).observe(mapEl);
        }
        setTimeout(fixSize, 0);
        setTimeout(fixSize, 250);
        setTimeout(fixSize, 1000);
    })();
    </script>
@endpush
</x-app-layout>
