@php
    $initialStep = 1;
    if ($errors->has('agreed_terms')) {
        $initialStep = 4;
    } elseif ($errors->has('foto_ktp') || $errors->has('selfie_ktp')) {
        $initialStep = 3;
    } elseif ($errors->has('password') || $errors->has('password_confirmation')) {
        $initialStep = 2;
    } elseif ($errors->any()) {
        $initialStep = 1;
    }
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register Pemilik - FindKos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="icon" href="{{ asset('images/logo2.png') }}" type="image/png">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background: #f8fafc;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .left {
            width: 50%;
            background: linear-gradient(135deg, #0d8bff, #0056b3);
            color: white;
            padding: 40px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            position: absolute;
            top: 20px;
            left: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 22px;
        }

        .logo img {
            width: 40px;
            height: auto;
        }

        .left-content {
            margin-top: 60px;
            padding-left: 40px;
        }

        .left-content img {
            width: min(100%, 380px);
            display: block;
            margin-bottom: 30px;
        }

        .left-content h1 {
            margin: 0;
            font-size: clamp(24px, 3vw, 38px);
            font-weight: 700;
            line-height: 1.2;
        }

        .left-content p {
            margin-top: 12px;
            font-size: clamp(14px, 1.5vw, 16px);
            line-height: 1.7;
            max-width: 32rem;
            opacity: 0.9;
        }

        .right {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2.5rem 2rem;
            background: #ffffff;
        }

        .card {
            width: min(100%, 440px);
        }

        .card h2 {
            font-weight: 700;
            margin-bottom: 6px;
            color: #1e293b;
            font-size: 22px;
        }

        .card .subtitle {
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 20px;
        }

        /* STEP CONTENT DISPLAY CONTROL */
        .step-content {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }

        .step-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* DOTS PAGINATION */
        .dots-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #cbd5e1;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .dot.active {
            background: #0d8bff;
            width: 28px;
            border-radius: 6px;
        }

        .dot.completed {
            background: #22c55e;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
        }

        .form-group label .required {
            color: #ef4444;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="date"] {
            width: 100%;
            padding: 11px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #1e293b;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0d8bff;
            box-shadow: 0 0 0 3px rgba(13, 139, 255, 0.15);
        }

        .form-group .hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            padding-right: 42px !important;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            z-index: 5;
            display: flex;
            align-items: center;
            padding: 4px;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #0d8bff;
        }

        /* UPLOAD AREA */
        .upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .upload-area:hover {
            border-color: #0d8bff;
            background: #f0f7ff;
        }

        .upload-area.has-file {
            border-color: #22c55e;
            background: #f0fdf4;
        }

        .upload-area input[type="file"] {
            display: none;
        }

        .upload-icon {
            font-size: 28px;
            color: #0d8bff;
            margin-bottom: 6px;
        }

        .upload-text {
            font-size: 13px;
            color: #475569;
        }

        .upload-text small {
            color: #94a3b8;
        }

        .preview-img {
            max-width: 100%;
            max-height: 120px;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
            border: 1px solid #e2e8f0;
            object-fit: cover;
        }

        /* CHECKBOX */
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 12px;
            padding: 14px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .checkbox-group input[type="checkbox"] {
            margin-top: 3px;
            width: 18px;
            height: 18px;
            accent-color: #0d8bff;
            cursor: pointer;
        }

        .checkbox-group label {
            font-size: 13px;
            color: #475569;
            line-height: 1.5;
            cursor: pointer;
        }

        .checkbox-group label a {
            color: #0d8bff;
            font-weight: 600;
            text-decoration: none;
        }

        /* BUTTONS */
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 22px;
        }

        .btn {
            flex: 1;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            text-decoration: none;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-back:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-next,
        .btn-submit {
            background: #0d8bff;
            color: white;
            box-shadow: 0 4px 12px rgba(13, 139, 255, 0.25);
        }

        .btn-next:hover,
        .btn-submit:hover {
            background: #0077e6;
            box-shadow: 0 6px 16px rgba(13, 139, 255, 0.35);
        }

        /* ALERT */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13.5px;
        }

        .alert-warning {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .alert-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .error-text {
            color: #ef4444;
            font-size: 12.5px;
            margin-top: 5px;
            margin-bottom: 0;
        }

        .error-input {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
        }

        a {
            color: #0d8bff;
            text-decoration: none;
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .container {
                flex-direction: column;
            }

            .left,
            .right {
                width: 100%;
            }

            .left {
                padding: 4rem 2rem 2.5rem;
                text-align: center;
                align-items: center;
            }

            .logo {
                left: 20px;
            }

            .left-content {
                margin-top: 2rem;
                padding-left: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .right {
                padding: 2rem 1.25rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <!-- LEFT -->
        <div class="left">
            <div class="logo">
                <img src="{{ asset('images/logo2.png') }}" alt="FindKos Logo">
                <span>FindKos</span>
            </div>

            <div class="left-content">
                <img src="{{ asset('images/kos.png') }}" alt="Ilustrasi Kos">
                <h1>Daftar Sebagai Pemilik Kos</h1>
                <p>Mulai kelola dan sewakan kamar kos Anda di wilayah Lohbener Indramayu dengan mudah.</p>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="right">
            <div class="card">
                <h2>Registrasi Akun Pemilik</h2>
                <div class="subtitle" id="stepSubtitle">Langkah 1 dari 4: Data Diri</div>

                <!-- ALERT -->
                @if (session('pending_verification'))
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ session('pending_verification') }}
                    </div>
                @endif

                @if (session('rejected'))
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle me-1"></i>
                        {{ session('rejected') }}
                    </div>
                @endif

                <!-- DOTS -->
                <div class="dots-pagination">
                    <div class="dot {{ $initialStep === 1 ? 'active' : ($initialStep > 1 ? 'completed' : '') }}" data-step="1" onclick="goToStep(1)"></div>
                    <div class="dot {{ $initialStep === 2 ? 'active' : ($initialStep > 2 ? 'completed' : '') }}" data-step="2" onclick="goToStep(2)"></div>
                    <div class="dot {{ $initialStep === 3 ? 'active' : ($initialStep > 3 ? 'completed' : '') }}" data-step="3" onclick="goToStep(3)"></div>
                    <div class="dot {{ $initialStep === 4 ? 'active' : '' }}" data-step="4" onclick="goToStep(4)"></div>
                </div>

                <!-- FORM -->
                <form action="/register-pemilik" method="POST" enctype="multipart/form-data" id="registerForm">
                    @csrf

                    <!-- STEP 1: DATA DIRI -->
                    <div class="step-content {{ $initialStep === 1 ? 'active' : '' }}" id="step1">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="required">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="@error('name') error-input @enderror" placeholder="Sesuai KTP">
                            @error('name')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Email <span class="required">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="@error('email') error-input @enderror" placeholder="Email Aktif">
                            @error('email')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>No WhatsApp <span class="required">*</span></label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                class="@error('no_hp') error-input @enderror" placeholder="08xxx"
                                inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            @error('no_hp')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Tanggal Lahir <span class="required">*</span></label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                                    class="@error('tanggal_lahir') error-input @enderror"
                                    max="{{ date('Y-m-d', strtotime('-17 years')) }}">
                                @error('tanggal_lahir')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                                <div class="hint">Minimal usia 17 tahun</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Alamat Lengkap <span class="required">*</span></label>
                            <input type="text" name="alamat" value="{{ old('alamat') }}"
                                class="@error('alamat') error-input @enderror" placeholder="Jl. ...">
                            @error('alamat')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="btn-group">
                            <a href="/login" class="btn btn-back">Kembali</a>
                            <button type="button" class="btn btn-next" onclick="nextStep(2)">Selanjutnya <i class="bi bi-arrow-right ms-1"></i></button>
                        </div>
                    </div>

                    <!-- STEP 2: PASSWORD -->
                    <div class="step-content {{ $initialStep === 2 ? 'active' : '' }}" id="step2">
                        <div class="form-group">
                            <label>Password <span class="required">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" name="password" id="password"
                                    class="@error('password') error-input @enderror" placeholder="Minimal 6 karakter">
                                <span onclick="togglePassword('password', this)" class="password-toggle">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                            @error('password')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password <span class="required">*</span></label>
                            <div class="password-wrapper">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="@error('password_confirmation') error-input @enderror" placeholder="Ulangi password">
                                <span onclick="togglePassword('password_confirmation', this)" class="password-toggle">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                            @error('password_confirmation')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-back" onclick="prevStep(1)"><i class="bi bi-arrow-left me-1"></i> Kembali</button>
                            <button type="button" class="btn btn-next" onclick="nextStep(3)">Selanjutnya <i class="bi bi-arrow-right ms-1"></i></button>
                        </div>
                    </div>

                    <!-- STEP 3: VERIFIKASI KTP -->
                    <div class="step-content {{ $initialStep === 3 ? 'active' : '' }}" id="step3">
                        <div class="form-group">
                            <label>Foto KTP <span class="required">*</span></label>
                            <div class="upload-area" id="uploadKtp" onclick="document.getElementById('foto_ktp').click();">
                                <input type="file" name="foto_ktp" id="foto_ktp" accept="image/*" capture="environment"
                                    onchange="previewUpload(this, 'preview_ktp', 'uploadKtp')">
                                <div class="upload-icon"><i class="bi bi-card-image"></i></div>
                                <div class="upload-text">Klik untuk foto KTP<br><small>Arahkan kamera ke KTP (Maks 2MB)</small></div>
                            </div>
                            <img id="preview_ktp" class="preview-img">
                            @error('foto_ktp')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Selfie Memegang KTP <span class="required">*</span></label>
                            <div class="upload-area" id="uploadSelfie" onclick="document.getElementById('selfie_ktp').click();">
                                <input type="file" name="selfie_ktp" id="selfie_ktp" accept="image/*" capture="user"
                                    onchange="previewUpload(this, 'preview_selfie', 'uploadSelfie')">
                                <div class="upload-icon"><i class="bi bi-camera"></i></div>
                                <div class="upload-text">Klik untuk selfie pegang KTP<br><small>Pastikan wajah dan KTP terlihat jelas (Maks 2MB)</small></div>
                            </div>
                            <img id="preview_selfie" class="preview-img">
                            @error('selfie_ktp')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-back" onclick="prevStep(2)"><i class="bi bi-arrow-left me-1"></i> Kembali</button>
                            <button type="button" class="btn btn-next" onclick="nextStep(4)">Selanjutnya <i class="bi bi-arrow-right ms-1"></i></button>
                        </div>
                    </div>

                    <!-- STEP 4: PERSETUJUAN -->
                    <div class="step-content {{ $initialStep === 4 ? 'active' : '' }}" id="step4">
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px; margin-bottom:16px; max-height:180px; overflow-y:auto; font-size:13px; color:#475569; line-height:1.7;">
                            <p style="margin-bottom:8px; color:#1e293b;"><strong>Syarat & Ketentuan FindKos</strong></p>
                            <p>Dengan mendaftar sebagai Pemilik Kos, Anda menyetujui:</p>
                            <ul style="padding-left:18px; margin-top:6px;">
                                <li>Memberikan informasi yang akurat dan dapat diverifikasi</li>
                                <li>Mengunggah foto KTP dan selfie yang valid</li>
                                <li>Mematuhi Syarat & Ketentuan dan Kebijakan Privasi</li>
                                <li>Bertanggung jawab atas data yang diunggah</li>
                            </ul>
                        </div>

                        <div class="checkbox-group">
                            <input type="checkbox" name="agreed_terms" id="agreed_terms" value="1"
                                {{ old('agreed_terms') ? 'checked' : '' }}>
                            <label for="agreed_terms">
                                Saya menyetujui <a href="{{ route('syarat-ketentuan') }}" target="_blank">Syarat & Ketentuan</a>
                                dan <a href="{{ route('kebijakan-privasi') }}" target="_blank">Kebijakan Privasi</a> FindKos.
                            </label>
                        </div>
                        @error('agreed_terms')
                            <p class="error-text" style="margin-top:8px;">{{ $message }}</p>
                        @enderror

                        <div class="btn-group">
                            <button type="button" class="btn btn-back" onclick="prevStep(3)"><i class="bi bi-arrow-left me-1"></i> Kembali</button>
                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-check-circle me-1"></i> Daftar Sekarang
                            </button>
                        </div>
                    </div>
                </form>

                <p style="text-align:center;margin-top:16px;font-size:14px;color:#64748b;">
                    Sudah punya akun? <a href="/login">Login</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        let currentStep = {{ $initialStep }};
        const totalSteps = 4;
        const stepTitles = {
            1: "Data Diri",
            2: "Keamanan Akun",
            3: "Verifikasi KTP",
            4: "Persetujuan & Finalisasi"
        };

        document.addEventListener("DOMContentLoaded", function() {
            showStep(currentStep);
        });

        function showStep(step) {
            document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
            const activeDiv = document.getElementById('step' + step);
            if (activeDiv) activeDiv.classList.add('active');

            updateDots(step);

            const subtitle = document.getElementById('stepSubtitle');
            if (subtitle) {
                subtitle.innerText = `Langkah ${step} dari ${totalSteps}: ${stepTitles[step] || ''}`;
            }

            currentStep = step;
        }

        function goToStep(targetStep) {
            if (targetStep < currentStep) {
                showStep(targetStep);
            } else if (targetStep > currentStep) {
                if (validateStep(currentStep)) {
                    showStep(targetStep);
                }
            }
        }

        function nextStep(step) {
            if (!validateStep(currentStep)) return;
            showStep(step);
        }

        function prevStep(step) {
            showStep(step);
        }

        function updateDots(step) {
            document.querySelectorAll('.dot').forEach((dot, index) => {
                dot.classList.remove('active', 'completed');
                const dotStep = index + 1;
                if (dotStep < step) {
                    dot.classList.add('completed');
                } else if (dotStep === step) {
                    dot.classList.add('active');
                }
            });
        }

        function validateStep(step) {
            let isValid = true;

            if (step === 1) {
                const name = document.querySelector('input[name="name"]');
                const email = document.querySelector('input[name="email"]');
                const noHp = document.querySelector('input[name="no_hp"]');
                const alamat = document.querySelector('input[name="alamat"]');
                const tanggalLahir = document.querySelector('input[name="tanggal_lahir"]');

                [name, email, noHp, alamat, tanggalLahir].forEach(input => {
                    if (input) input.classList.remove('error-input');
                });

                if (!name || !name.value.trim()) { if(name) name.classList.add('error-input'); isValid = false; }
                if (!email || !email.value.trim()) { if(email) email.classList.add('error-input'); isValid = false; }
                if (!noHp || !noHp.value.trim()) { if(noHp) noHp.classList.add('error-input'); isValid = false; }
                if (!alamat || !alamat.value.trim()) { if(alamat) alamat.classList.add('error-input'); isValid = false; }
                if (!tanggalLahir || !tanggalLahir.value) { if(tanggalLahir) tanggalLahir.classList.add('error-input'); isValid = false; }

                if (!isValid) alert('Harap lengkapi semua data diri!');
            }

            if (step === 2) {
                const password = document.getElementById('password');
                const passwordConfirm = document.getElementById('password_confirmation');

                if(password) password.classList.remove('error-input');
                if(passwordConfirm) passwordConfirm.classList.remove('error-input');

                if (!password || password.value.length < 6) {
                    if(password) password.classList.add('error-input');
                    isValid = false;
                }

                if (!passwordConfirm || password.value !== passwordConfirm.value) {
                    if(passwordConfirm) passwordConfirm.classList.add('error-input');
                    isValid = false;
                }

                if (!isValid) alert('Password minimal 6 karakter dan konfirmasi password harus sama!');
            }

            if (step === 3) {
                const fotoKtp = document.getElementById('foto_ktp');
                const selfieKtp = document.getElementById('selfie_ktp');
                const previewKtp = document.getElementById('preview_ktp');
                const previewSelfie = document.getElementById('preview_selfie');

                const hasFotoKtp = (fotoKtp && fotoKtp.files.length) || (previewKtp && previewKtp.src && previewKtp.style.display !== 'none');
                const hasSelfieKtp = (selfieKtp && selfieKtp.files.length) || (previewSelfie && previewSelfie.src && previewSelfie.style.display !== 'none');

                if (!hasFotoKtp) {
                    alert('Foto KTP wajib diunggah!');
                    isValid = false;
                }

                if (!hasSelfieKtp) {
                    alert('Selfie pegang KTP wajib diunggah!');
                    isValid = false;
                }
            }

            return isValid;
        }

        function togglePassword(id, el) {
            const input = document.getElementById(id);
            const icon = el.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }

        function previewUpload(input, previewId, areaId) {
            const preview = document.getElementById(previewId);
            const area = document.getElementById(areaId);

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    area.classList.add('has-file');
                    area.querySelector('.upload-text').innerHTML = '<strong style="color:#22c55e"><i class="bi bi-check-circle"></i> File terpilih</strong><br><small>Klik untuk mengganti</small>';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>

</html>

