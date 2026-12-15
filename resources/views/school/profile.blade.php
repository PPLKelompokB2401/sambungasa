@extends('layouts.dashboard')

@section('title', 'Profil & Lokasi Sekolah: ' . $school->school_name)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    .map-picker-container {
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        overflow: hidden;
        background: #fff;
        margin-bottom: 16px;
    }
    .map-picker-toolbar {
        padding: 12px 14px;
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        justify-content: space-between;
    }
    #school-map-picker {
        width: 100%;
        height: 360px;
        z-index: 1;
    }
    .map-status-bar {
        padding: 8px 14px;
        background: #FFFDF9;
        border-top: 1px solid var(--border);
        font-size: 12px;
        color: var(--text-secondary);
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <h1 style="font-size: 22px; font-weight: 700;">Profil & Lokasi Sekolah 3T (F-01)</h1>
    <p class="text-sm text-muted">Pastikan data lokasi sesuai referensi wilayah 3T untuk verifikasi administrator.</p>
</div>

<div class="card" style="max-width: 860px;">
    <div class="card-header d-flex justify-between align-center">
        <h3 style="font-size: 16px;">Formulir Profil Sekolah</h3>
        <div>
            Status 3T: 
            <span class="badge {{ $school->isVerified() ? 'badge-success' : ($school->verification_status == 'needs_revision' ? 'badge-warning' : 'badge-neutral') }}">
                {{ $school->verification_status }}
            </span>
        </div>
    </div>

    <div class="card-body">
        @if($school->verification_notes)
            <div class="alert alert-info mb-4">
                <span>ℹ</span>
                <div>
                    <strong>Catatan Admin Verifikator:</strong>
                    <div class="mt-1">{{ $school->verification_notes }}</div>
                </div>
            </div>
        @endif

        <form action="{{ route('school.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div class="form-group" style="grid-column: span 2;">
                    <label for="school_name" class="form-label required">Nama Resmi Sekolah</label>
                    <input type="text" id="school_name" name="school_name" class="form-control" value="{{ old('school_name', $school->school_name) }}" required placeholder="contoh: SD Inpres Waisilip">
                </div>

                <div class="form-group">
                    <label for="npsn" class="form-label">Nomor Pokok Sekolah Nasional (NPSN)</label>
                    <input type="text" id="npsn" name="npsn" class="form-control" value="{{ old('npsn', $school->npsn) }}" placeholder="8 digit angka">
                </div>

                <div class="form-group">
                    <label for="principal_name" class="form-label">Nama Kepala Sekolah / Penanggung Jawab</label>
                    <input type="text" id="principal_name" name="principal_name" class="form-control" value="{{ old('principal_name', $school->principal_name) }}" placeholder="Nama beserta gelar">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Nomor Kontak / WhatsApp Sekolah</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $school->phone) }}" placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label for="postal_code" class="form-label">Kode Pos</label>
                    <input type="text" id="postal_code" name="postal_code" class="form-control" value="{{ old('postal_code', $school->postal_code) }}">
                </div>
            </div>

            <h3 style="font-size: 16px; margin: 20px 0 14px; border-top: 1px solid var(--border); padding-top: 16px;">
                Lokasi & Wilayah 3T (F-04)
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label for="province_id" class="form-label required">Provinsi</label>
                    <select name="province_id" id="province_id" class="form-select" required onchange="filterRegencies(this.value)">
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->id }}" {{ old('province_id', $school->province_id) == $prov->id ? 'selected' : '' }}>
                                {{ $prov->name }} ({{ $prov->island }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="regency_id" class="form-label required">Kabupaten / Kota</label>
                    <select name="regency_id" id="regency_id" class="form-select" required>
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                        @foreach($regencies as $reg)
                            <option value="{{ $reg->id }}" data-parent="{{ $reg->parent_id }}" {{ old('regency_id', $school->regency_id) == $reg->id ? 'selected' : '' }}>
                                {{ $reg->name }} {{ $reg->is_3t ? '★ [Wilayah 3T]' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-hint">Tanda ★ [Wilayah 3T] menandakan daerah prioritas 3T resmi.</div>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="district" class="form-label">Kecamatan / Distrik</label>
                    <input type="text" id="district" name="district" class="form-control" value="{{ old('district', $school->district) }}" placeholder="contoh: Distrik Ilaga">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="address" class="form-label required">Alamat Lengkap Sekolah</label>
                    <textarea name="address" id="address" class="form-textarea" required placeholder="Jalan, kampung/desa, RT/RW...">{{ old('address', $school->address) }}</textarea>
                </div>

                <!-- Interactive Map Picker -->
                <div class="form-group" style="grid-column: span 2; margin-bottom: 8px;">
                    <label class="form-label">Pilih Titik Lokasi Sekolah pada Peta Interaktif</label>
                    <div class="form-hint mb-2">
                        Klik langsung pada peta atau geser pin merah ke lokasi sekolah agar koordinat Latitude & Longitude terisi otomatis dengan akurat.
                    </div>

                    <div class="map-picker-container">
                        <div class="map-picker-toolbar">
                            <div class="d-flex align-center gap-2" style="flex: 1; min-width: 220px;">
                                <input type="text" id="map-search-input" class="form-control" placeholder="Cari nama distrik, kota, atau sekolah..." style="height: 34px; font-size: 13px;">
                                <button type="button" id="btn-map-search" class="btn btn-dark btn-sm" style="white-space: nowrap;">
                                    🔍 Cari Peta
                                </button>
                            </div>
                            <div class="d-flex align-center gap-2">
                                <button type="button" id="btn-gps-locate" class="btn btn-outline btn-sm" title="Deteksi lokasi perangkat saat ini">
                                    📍 Gunakan Lokasi GPS Saya
                                </button>
                                <button type="button" id="btn-reset-coords" class="btn btn-outline btn-sm" title="Hapus titik koordinat">
                                    Reset
                                </button>
                            </div>
                        </div>

                        <div id="school-map-picker"></div>

                        <div class="map-status-bar">
                            <span id="map-feedback-text">
                                @if(old('latitude', $school->latitude) && old('longitude', $school->longitude))
                                    ✓ Titik koordinat aktif: <strong>{{ old('latitude', $school->latitude) }}, {{ old('longitude', $school->longitude) }}</strong>
                                @else
                                    Klik pada peta atau cari wilayah untuk menentukan titik koordinat sekolah.
                                @endif
                            </span>
                            <span class="text-xs text-muted">Format: Desimal WGS84 (7 digit presisi)</span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="latitude" class="form-label">Latitude Koordinat Geografis</label>
                    <input type="text" id="latitude" name="latitude" class="form-control" value="{{ old('latitude', $school->latitude) }}" placeholder="contoh: -3.7381200" style="font-family: var(--font-mono);">
                </div>

                <div class="form-group">
                    <label for="longitude" class="form-label">Longitude Koordinat Geografis</label>
                    <input type="text" id="longitude" name="longitude" class="form-control" value="{{ old('longitude', $school->longitude) }}" placeholder="contoh: 137.6482100" style="font-family: var(--font-mono);">
                </div>
            </div>

            <h3 style="font-size: 16px; margin: 20px 0 14px; border-top: 1px solid var(--border); padding-top: 16px;">
                Informasi Kapasitas
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label for="student_count" class="form-label">Jumlah Murid Aktif</label>
                    <input type="number" min="0" id="student_count" name="student_count" class="form-control" value="{{ old('student_count', $school->student_count) }}">
                </div>

                <div class="form-group">
                    <label for="teacher_count" class="form-label">Jumlah Tenaga Pendidik / Guru</label>
                    <input type="number" min="0" id="teacher_count" name="teacher_count" class="form-control" value="{{ old('teacher_count', $school->teacher_count) }}">
                </div>
            </div>

            <div class="mt-6 pt-4" style="border-top: 1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Simpan Profil Sekolah</button>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    function filterRegencies(provId) {
        const regSelect = document.getElementById('regency_id');
        const options = regSelect.querySelectorAll('option');

        options.forEach(opt => {
            if (!opt.value) return;
            const parent = opt.getAttribute('data-parent');
            if (!provId || parent === provId) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const provSelect = document.getElementById('province_id');
        if (provSelect.value) {
            filterRegencies(provSelect.value);
        }

        // Interactive Leaflet Map Picker
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const feedbackEl = document.getElementById('map-feedback-text');
        const searchInput = document.getElementById('map-search-input');
        const btnSearch = document.getElementById('btn-map-search');
        const btnGps = document.getElementById('btn-gps-locate');
        const btnReset = document.getElementById('btn-reset-coords');

        const initialLat = parseFloat(latInput.value);
        const initialLng = parseFloat(lngInput.value);
        const hasInitialCoords = !isNaN(initialLat) && !isNaN(initialLng);

        const defaultCenter = hasInitialCoords ? [initialLat, initialLng] : [-2.548926, 118.0148634];
        const defaultZoom = hasInitialCoords ? 14 : 5;

        const map = L.map('school-map-picker').setView(defaultCenter, defaultZoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = null;

        function setFeedback(html) {
            feedbackEl.innerHTML = html;
        }

        function updateMarkerAndInputs(lat, lng, panTo = false, zoomLevel = null) {
            const fixedLat = parseFloat(lat).toFixed(7);
            const fixedLng = parseFloat(lng).toFixed(7);

            latInput.value = fixedLat;
            lngInput.value = fixedLng;

            if (marker) {
                marker.setLatLng([fixedLat, fixedLng]);
            } else {
                marker = L.marker([fixedLat, fixedLng], { draggable: true }).addTo(map);
                marker.on('dragend', function(e) {
                    const pos = e.target.getLatLng();
                    updateMarkerAndInputs(pos.lat, pos.lng, false);
                });
            }

            const schoolTitle = document.getElementById('school_name').value || 'Lokasi Sekolah';
            marker.bindPopup(`<strong>${schoolTitle}</strong><br>Lat: ${fixedLat}<br>Lng: ${fixedLng}`).openPopup();

            if (panTo) {
                if (zoomLevel) {
                    map.setView([fixedLat, fixedLng], zoomLevel);
                } else {
                    map.panTo([fixedLat, fixedLng]);
                }
            }

            setFeedback(`✓ Koordinat dipilih: <strong>${fixedLat}, ${fixedLng}</strong> (geser pin untuk menyesuaikan)`);
        }

        if (hasInitialCoords) {
            updateMarkerAndInputs(initialLat, initialLng, false);
        }

        // Click map to place/move marker
        map.on('click', function(e) {
            updateMarkerAndInputs(e.latlng.lat, e.latlng.lng, false);
        });

        // Manual input synchronization
        function syncFromInputs() {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(lngInput.value);
            if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                updateMarkerAndInputs(lat, lng, true, 14);
            }
        }
        latInput.addEventListener('change', syncFromInputs);
        lngInput.addEventListener('change', syncFromInputs);

        // Search place with OpenStreetMap Nominatim
        async function searchLocation() {
            const query = searchInput.value.trim();
            if (!query) return;

            btnSearch.disabled = true;
            btnSearch.textContent = 'Mencari...';
            setFeedback('Mencari lokasi pada peta...');

            try {
                const url = `https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&limit=1&q=${encodeURIComponent(query)}`;
                const res = await fetch(url, { headers: { 'Accept-Language': 'id' } });
                const results = await res.json();

                if (results && results.length > 0) {
                    const place = results[0];
                    updateMarkerAndInputs(place.lat, place.lon, true, 13);
                    setFeedback(`✓ Ditemukan: <strong>${place.display_name}</strong>. Klik/geser pin untuk titik tepat sekolah.`);
                } else {
                    setFeedback('⚠ Lokasi tidak ditemukan. Coba gunakan nama kabupaten/kecamatan terdekat.');
                }
            } catch (err) {
                setFeedback('⚠ Gagal menghubungi layanan pencarian peta. Anda tetap dapat menggeser peta & klik titik secara manual.');
            } finally {
                btnSearch.disabled = false;
                btnSearch.textContent = '🔍 Cari Peta';
            }
        }

        btnSearch.addEventListener('click', searchLocation);
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchLocation();
            }
        });

        // GPS Geolocation
        btnGps.addEventListener('click', function() {
            if (!navigator.geolocation) {
                setFeedback('⚠ Browser Anda tidak mendukung fitur GPS.');
                return;
            }
            btnGps.disabled = true;
            setFeedback('Mendeteksi posisi GPS perangkat...');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    btnGps.disabled = false;
                    updateMarkerAndInputs(position.coords.latitude, position.coords.longitude, true, 15);
                },
                function() {
                    btnGps.disabled = false;
                    setFeedback('⚠ Izin lokasi GPS ditolak atau sinyal tidak tersedia. Silakan klik langsung pada peta.');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });

        // Reset coordinates
        btnReset.addEventListener('click', function() {
            latInput.value = '';
            lngInput.value = '';
            if (marker) {
                map.removeLayer(marker);
                marker = null;
            }
            map.setView([-2.548926, 118.0148634], 5);
            setFeedback('Koordinat direset. Klik pada peta untuk memilih titik baru.');
        });
    });
</script>
@endsection
