<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - SIPGAR</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fffe, #f0f9f6);
        }
    </style>
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 520px;">
        <div class="card-body p-4 p-md-5">

            <!-- Header -->
            <div class="text-center mb-4">
                <h3 class="fw-bold">Buat Akun Baru ✨</h3>
                <p class="text-muted small">
                    Isi data diri Anda untuk mendaftar
                </p>
            </div>

            <!-- Error -->
            @if($errors->any())
                <div class="alert alert-danger small">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text"
                           name="name"
                           class="form-control form-control-lg"
                           value="{{ old('name') }}"
                           placeholder="Nama Anda"
                           required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control form-control-lg"
                           value="{{ old('email') }}"
                           placeholder="email@contoh.com"
                           required>
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Daftar Sebagai</label>
                    <select name="role" class="form-select form-select-lg" required>
                        <option value="pengunjung" {{ old('role') == 'pengunjung' ? 'selected' : '' }}>
                            👤 Pengunjung
                        </option>
                        <option value="penyedia_wisata" {{ old('role') == 'penyedia_wisata' ? 'selected' : '' }}>
                            🏪 Penyedia Wisata
                        </option>
                        <option value="penyedia_penginapan" {{ old('role') == 'penyedia_penginapan' ? 'selected' : '' }}>
                            🏨 Penyedia Penginapan
                        </option>
                        <option value="tour_guide" {{ old('role') == 'tour_guide' ? 'selected' : '' }}>
                            👨‍✈️ Tour Guide
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">No. Telepon</label>
                    <input type="text"
                           name="phone"
                           class="form-control form-control-lg"
                           value="{{ old('phone') }}"
                           placeholder="08xxxxxxxxxx">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control form-control-lg"
                           placeholder="Minimal 8 karakter"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control form-control-lg"
                           placeholder="Ulangi password"
                           required>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                    🚀 Daftar Sekarang
                </button>
            </form>

            <hr class="my-4">

            <p class="text-center small text-muted mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                   class="fw-bold text-success text-decoration-none">
                    Masuk
                </a>
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
