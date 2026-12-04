
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIP-UMKM</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0;
    overflow: hidden;
}

.login-page {
    width: 100%;
    height: 100vh;
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
}

        /* CLOUDS */
        .cloud {
            position: absolute;
            background: #F5FAFF;
            border-radius: 100px;
            z-index: 1;
        }

        .cloud-one {
            width: 460px;
            height: 80px;
            left: 40px;
            top: 55px;
        }

        .cloud-two {
            width: 550px;
            height: 70px;
            right: 90px;
            top: 12px;
        }

        .cloud-three {
            width: 360px;
            height: 54px;
            right: 20px;
            top: 142px;
        }

        /* MOUNTAIN AND HILLS */
        .mountain {
            position: absolute;
            width: 100%;
            height: 58%;
            bottom: 0;
            left: 0;
            background: #84A8CF;
            clip-path: polygon(0 15%, 20% 0, 42% 22%, 62% 5%, 82% 20%, 100% 4%, 100% 100%, 0 100%);
            z-index: 2;
        }

        .hill {
            position: absolute;
            width: 100%;
            height: 44%;
            bottom: 0;
            left: 0;
            background: #6894C1;
            clip-path: ellipse(75% 65% at 50% 100%);
            z-index: 3;
        }

        .valley {
            position: absolute;
            width: 100%;
            height: 24%;
            bottom: 0;
            left: 0;
            background: #5683B1;
            clip-path: ellipse(85% 70% at 50% 100%);
            z-index: 4;
        }

        /* BUILDINGS */
        .building {
            position: absolute;
            bottom: 9%;
            background: #4676A8;
            z-index: 5;
        }

        .building-one {
            width: 72px;
            height: 90px;
            left: 8%;
        }

        .building-two {
            width: 56px;
            height: 90px;
            left: 15%;
            bottom: 12%;
        }

        .building-three {
            width: 72px;
            height: 90px;
            left: 25%;
        }

        .building-four {
            width: 56px;
            height: 90px;
            right: 22%;
            bottom: 12%;
        }

        .building-five {
            width: 72px;
            height: 90px;
            right: 14%;
        }

        .building-six {
            width: 56px;
            height: 90px;
            right: 8%;
            bottom: 12%;
        }

        .ground {
            position: absolute;
            width: 100%;
            height: 11%;
            bottom: 0;
            left: 0;
            background: #416E9B;
            z-index: 6;
        }

        /* LOGIN CARD */
        .login-card {
    position: relative;
    z-index: 13;
    width: 420px;
    height: 668px;
    max-width: calc(100vw - 32px);
    padding: 32px;

    background: rgba(255, 255, 255, 0.96);
    border-radius: 12px;
    box-shadow: 0 12px 40px rgba(34, 77, 125, 0.188);

    display: flex;
    flex-direction: column;
    gap: 16px;

    flex-shrink: 0;
    overflow: hidden;
}

        /* LOGO AND IDENTITY */
        .system-identity {
            width: 100%;
            height: 166px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .logo-shield {
            width: 82px;
            height: 82px;
            background: #F5D92D;
            border: 3px solid #1768CA;
            border-radius: 12px 12px 25px 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .logo-emblem {
            width: 49px;
            height: 41px;
            background: #EAF7FF;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1768CA;
            font-size: 35px;
        }

        .logo-ribbon {
            position: absolute;
            width: 61px;
            height: 8px;
            left: 8px;
            bottom: 7px;
            background: #29973E;
            border-radius: 3px;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            color: #152D4D;
            line-height: 1.4;
            margin: 0;
        }

        .system-name {
            font-size: 15px;
            font-weight: 700;
            color: #152D4D;
            text-align: center;
            margin: 0;
        }

        .system-location {
            font-size: 12px;
            color: #7B8DA5;
            margin: 0;
        }

        /* FORM */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-item label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #152D4D;
            margin-bottom: 7px;
        }

        .input-wrapper {
            width: 100%;
            height: 40px;
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            padding: 0 12px;
            gap: 10px;
        }

        .input-wrapper i {
            color: #7B8DA5;
            font-size: 16px;
        }

        .input-wrapper input,
        .input-wrapper select {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 13px;
            color: #152D4D;
        }

        .input-wrapper input::placeholder {
            color: #152D4D;
            opacity: 1;
        }

        .password-toggle {
            border: none;
            background: transparent;
            color: #7B8DA5;
            padding: 0;
            cursor: pointer;
        }

        /* REMEMBER */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #7B8DA5;
        }

        .remember-row input {
            width: 14px;
            height: 14px;
            accent-color: #1054B9;
            margin: 0;
        }

        /* BUTTON */
        .login-button {
            width: 100%;
            height: 42px;
            border: none;
            border-radius: 6px;
            background: #1054B9;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #0B4399;
        }

        /* NOTE */
        .login-note {
            width: 100%;
            padding: 12px;
            background: #EAF2FF;
            border-radius: 6px;
            color: #527BB3;
            font-size: 12px;
            line-height: 1.5;
        }

        .login-message {
            font-size: 12px;
            text-align: center;
            color: #7B8DA5;
            margin: 0;
        }

        .login-footer {
            position: absolute;
            bottom: 25px;
            left: 0;
            width: 100%;
            text-align: center;
            color: #BDD2E5;
            font-size: 10px;
            z-index: 12;
        }

        /* ERROR */
        .invalid-feedback {
            font-size: 11px;
        }

        .logo-container {
    width: 82px;
    height: 82px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.logo-walantaka {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.role-wrapper {
    position: relative;
    cursor: pointer;
}

.role-wrapper select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;

    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    background: transparent;

    cursor: pointer;
    padding-right: 25px;
}

.role-wrapper .role-arrow {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);

    font-size: 13px;
    color: #7B8DA5;

    pointer-events: none;
}
        /* RESPONSIVE */
@media (max-width: 576px) {
    .login-card {
        width: 420px;
        max-width: calc(100vw - 24px);
        padding: 24px;
        gap: 12px;
    }

    .system-identity {
        height: 145px;
    }

    .cloud-one {
        left: -180px;
    }

    .cloud-two {
        right: -250px;
    }

    .cloud-three {
        display: none;
    }

    .login-footer {
        bottom: 8px;
        font-size: 9px;
    }
}

/* Layar laptop lebih pendek */
@media (max-height: 800px) {
    .login-card {
        zoom: 0.90;
    }
}

@media (max-height: 720px) {
    .login-card {
        zoom: 0.82;
    }
}

@media (max-height: 650px) {
    .login-card {
        zoom: 0.72;
    }
}

@media (max-height: 560px) {
    .login-card {
        zoom: 0.62;
    }
}
    </style>
</head>

<body>

<div class="login-page">

    <!-- Background -->
    <div class="cloud cloud-one"></div>
    <div class="cloud cloud-two"></div>
    <div class="cloud cloud-three"></div>

    <div class="mountain"></div>
    <div class="hill"></div>
    <div class="valley"></div>

    <div class="building building-one"></div>
    <div class="building building-two"></div>
    <div class="building building-three"></div>
    <div class="building building-four"></div>
    <div class="building building-five"></div>
    <div class="building building-six"></div>

    <div class="ground"></div>

    <!-- Login Card -->
    <div class="login-card">

        <!-- Identity -->
        <div class="system-identity">

            <div class="logo-container">
             <img
        src="{{ asset('images/logo-walantaka.png') }}"
        alt="Logo Kecamatan Walantaka"
        class="logo-walantaka"
            >
        </div>

            <h1 class="brand-name">SIP-UMKM</h1>

            <p class="system-name">
                Sistem Informasi Pengarsipan UMKM
            </p>

            <p class="system-location">
                Kecamatan Walantaka
            </p>

        </div>

        <!-- Login Form -->
        <form action="{{ route('login.process') }}" method="POST" class="login-form">
            @csrf

            <!-- Email -->
            <div class="form-item">
                <label for="email">Email</label>

                <div class="input-wrapper">
                    <i class="bi bi-person"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                @error('email')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-item">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Hak Akses -->
<div class="form-item">
    <label for="role">Hak Akses</label>

    <div class="input-wrapper role-wrapper">
        <i class="bi bi-person-badge"></i>

        <select name="role" id="role" required>
            <option value="">Pilih hak akses</option>

            <option value="Ketua PMK"
                {{ old('role') == 'Ketua PMK' ? 'selected' : '' }}>
                Ketua PMK
            </option>

            <option value="Staf PMK"
                {{ old('role') == 'Staf PMK' ? 'selected' : '' }}>
                Staf PMK
            </option>
        </select>

        <i class="bi bi-chevron-down role-arrow"></i>
    </div>

    @error('role')
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>
            <!-- Button -->
            <button type="submit" class="login-button">
                Masuk
            </button>

        </form>

        <!-- Note -->
        <div class="login-note">
            <i class="bi bi-info-circle me-1"></i>
            Gunakan email dan password yang telah diberikan oleh
            administrator untuk mengakses sistem SIP-UMKM.
        </div>

        <!-- Message -->
        <p class="login-message">
            Silakan masuk untuk melanjutkan ke sistem.
        </p>

    </div>

    <!-- Footer -->
    <div class="login-footer">
        © 2026 SIP-UMKM Kecamatan Walantaka
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>
