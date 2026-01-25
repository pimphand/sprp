<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inisialisasi Aplikasi - SPR School Project</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; display: grid; place-items: center; min-height: 100vh; background-color: #f3f4f6; margin: 0; }
        .container { background: #ffffff; border: 1px solid #e5e7eb; padding: 2.5rem; border-radius: 8px; width: 100%; max-width: 550px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #1f2937; margin-top: 0; }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: #374151; }
        .form-group input[type="text"], .form-group input[type="email"], .form-group input[type="password"], .form-group select { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; transition: border-color 0.2s; }
        .form-group input:focus, .form-group select:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 2px rgba(59,130,246,0.2); }
        .error-message { color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; }
        .radio-group { display: flex; gap: 1.5rem; margin-bottom: 1.5rem; padding: 1rem; background-color: #f9fafb; border-radius: 6px; }
        .radio-group label { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; }
        .btn-submit { background-color: #3b82f6; color: white; width: 100%; padding: 0.875rem; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; font-weight: 500; transition: background-color 0.2s; }
        .btn-submit:hover { background-color: #2563eb; }
        .hidden { display: none; }
        .alert-error { background-color: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Inisialisasi Aplikasi</h2>
        <p style="text-align: center; color: #6b7280; margin-top: -1rem; margin-bottom: 2rem;">
            Silakan daftarkan lembaga Anda untuk memulai.
        </p>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 0.5rem 0 0 1rem; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('registrasi.store') }}" method="POST" id="registrationForm">
            @csrf
            
            <div class="form-group">
                <label>Pilih Tipe Lembaga</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="registration_type" value="sekolah"
                               {{ old('registration_type', 'sekolah') == 'sekolah' ? 'checked' : '' }}>
                        Sekolah
                    </label>
                    <label>
                        <input type="radio" name="registration_type" value="yayasan"
                               {{ old('registration_type') == 'yayasan' ? 'checked' : '' }}>
                        Yayasan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="lembaga_name">Nama Lembaga</label>
                <input type="text"
                       id="lembaga_name"
                       name="lembaga_name"
                       value="{{ old('lembaga_name') }}"
                       placeholder="Contoh: SMK Santana 1 Cibatu Garut / Yayasan SPR"
                       required>
            </div>

            {{-- NPSN untuk sekolah --}}
            <div class="form-group {{ old('registration_type', 'sekolah') == 'sekolah' ? '' : 'hidden' }}" id="npsnField">
                <label for="npsn">NPSN (Sekolah)</label>
                <input type="text"
                       id="npsn"
                       name="npsn"
                       value="{{ old('npsn') }}"
                       maxlength="20"
                       placeholder="Contoh: 20212345">
            </div>

            {{-- NPYP untuk yayasan --}}
            <div class="form-group {{ old('registration_type') == 'yayasan' ? '' : 'hidden' }}" id="npypField">
                <label for="npyp">NPYP (Yayasan)</label>
                <input type="text"
                       id="npyp"
                       name="npyp"
                       value="{{ old('npyp') }}"
                       maxlength="20"
                       placeholder="Contoh: NPYP-123456">
            </div>

            {{-- Jenjang hanya untuk sekolah --}}
            <div class="form-group {{ old('registration_type', 'sekolah') == 'sekolah' ? '' : 'hidden' }}" id="jenjangField">
                <label for="education_level_id">Jenjang Pendidikan</label>
                <select id="education_level_id" name="education_level_id">
                    <option value="">-- Pilih Jenjang --</option>
                    @foreach($educationLevels as $level)
                        <option value="{{ $level->id }}" {{ old('education_level_id') == $level->id ? 'selected' : '' }}>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 2rem 0;">

            <h4 style="color: #1f2937; margin-bottom: 1.5rem;">Buat Akun Admin Utama</h4>

            <div class="form-group">
                <label for="admin_name">Nama Lengkap Admin</label>
                <input type="text" id="admin_name" name="admin_name" value="{{ old('admin_name') }}" required>
            </div>
            
            <div class="form-group">
                <label for="admin_email">Email Admin</label>
                <input type="email" id="admin_email" name="admin_email" value="{{ old('admin_email') }}" required>
            </div>

            <div class="form-group">
                <label for="admin_password">Password</label>
                <input type="password" id="admin_password" name="admin_password" required>
            </div>

            <div class="form-group">
                <label for="admin_password_confirmation">Konfirmasi Password</label>
                <input type="password" id="admin_password_confirmation" name="admin_password_confirmation" required>
            </div>

            <button type="submit" class="btn-submit">Buat Akun dan Mulai</button>
        </form>
    </div>

    <script>
        document.querySelectorAll('input[name="registration_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const jenjangField = document.getElementById('jenjangField');
                const npsnField = document.getElementById('npsnField');
                const npypField = document.getElementById('npypField');

                if (this.value === 'sekolah') {
                    jenjangField.classList.remove('hidden');
                    npsnField.classList.remove('hidden');
                    npypField.classList.add('hidden');
                } else {
                    jenjangField.classList.add('hidden');
                    npsnField.classList.add('hidden');
                    npypField.classList.remove('hidden');
                }
            });
        });
    </script>
</body>
</html>
