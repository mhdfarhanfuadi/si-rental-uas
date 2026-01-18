<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SI-RENTAL Adventure</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* RESET AGAR FULL LAYAR */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden; /* Hilangkan scroll samping */
        }

        .main-row {
            height: 100vh; /* KUNCI: Paksa tinggi 100% layar */
        }

        /* --- SISI KIRI (FORM) --- */
        .left-side {
            background-color: #ffffff;
            display: flex;
            align-items: center; /* Tengah secara vertikal */
            justify-content: center; /* Tengah secara horizontal */
            position: relative;
            z-index: 10;
        }

        .form-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        /* --- SISI KANAN (GAMBAR) --- */
        .right-side {
            padding: 0;
            position: relative;
            background-color: #2c3e50; /* Warna cadangan jika gambar lambat */
        }

        .bg-image {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Agar gambar full tanpa gepeng */
            position: absolute;
            top: 0; left: 0;
        }

        .overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to right, rgba(0,0,0,0.6), transparent);
            z-index: 2;
        }

        /* --- STYLING ELEMEN --- */
        .brand-text {
            font-weight: 800;
            letter-spacing: -1px;
            color: #333;
        }
        .text-orange { color: #ff6b35; }

        .form-control {
            border-radius: 8px;
            padding: 12px 15px 12px 45px; /* Padding kiri buat ikon */
            border: 2px solid #eee;
            background-color: #f8f9fa;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #ff6b35;
            box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1);
            background-color: #fff;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #ff6b35;
            z-index: 5;
        }
        
        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .btn-primary-custom {
            background: #ff6b35;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
        }
        .btn-primary-custom:hover {
            background: #e85a2a;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 53, 0.4);
        }

        /* Responsif untuk HP */
        @media (max-width: 991px) {
            .right-side { display: none; } /* Sembunyikan gambar di HP */
            .left-side { height: 100vh; }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0 main-row">
            
            <div class="col-lg-6 left-side">
                <div class="form-wrapper">
                    
                    <div class="mb-5">
                        <h1 class="display-4 brand-text">SI<span class="text-orange">RENTAL</span></h1>
                        <p class="text-muted">Portal Admin & Peminjaman Alat Outdoor</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 mb-4" style="font-size: 14px;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="input-group-custom">
                            <i class="bi bi-envelope-fill input-icon"></i>
                            <input type="email" name="email" class="form-control" placeholder="admin@rental.com" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="input-group-custom">
                            <i class="bi bi-lock-fill input-icon"></i>
                            <input type="password" name="password" class="form-control" placeholder="password" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                                <label class="form-check-label text-muted small" for="remember_me">Ingat Saya</label>
                            </div>
                            @if (Route::has('password.request'))
                                <!-- <a href="{{ route('password.request') }}" class="text-orange text-decoration-none small fw-bold">Lupa Password?</a> -->
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary-custom">
                            Masuk Sekarang
                        </button>
                    </form>

                    <div class="mt-5 text-center text-muted small">
                        &copy; {{ date('Y') }} SI-RENTAL.
                    </div>
                </div>
            </div>

            <div class="col-lg-6 right-side">
                <div class="overlay"></div>
                <img src="https://images.unsplash.com/photo-1517824806704-9040b037703b?q=80&w=1920&auto=format&fit=crop" class="bg-image" alt="Camping View">
            </div>

        </div>
    </div>

</body>
</html>