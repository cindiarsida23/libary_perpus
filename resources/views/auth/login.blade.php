<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Madrasah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        .login-wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* BAGIAN KIRI: GAMBAR PERPUSTAKAAN */
        .side-image {
            flex: 1.2;
            /* Pastikan file gambar ada di public/images/perpus.jpg */
            background: url('{{ asset("img/minpo.png") }}') no-repeat center center;
            background-size: cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Overlay gelap agar teks di atas gambar terbaca */
        .side-image::after {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4);
        }

        .image-text {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
        }

        /* BAGIAN KANAN: FORM LOGIN (HIJAU/BIRU SESUAI KODE KAMU) */
        .side-form {
            flex: 0.8;
            background-color: #007ba1; /* Warna biru/hijau asal kodingan kamu */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 15px;
            background-color: #ffffff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-signin {
            background-color: #007ba1;
            color: white;
            font-weight: bold;
            padding: 12px;
            border: none;
            transition: 0.3s;
        }

        .btn-signin:hover {
            background-color: #005f7d;
            color: white;
        }

        .form-control {
            height: 45px;
            border: 1px solid #dee2e6;
        }

        /* Responsif untuk HP: Gambar hilang, form full layar */
        @media (max-width: 768px) {
            .side-image { display: none; }
            .side-form { flex: 1; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="side-image">
        <div class="image-text">
            <h1 class="display-4 fw-bold">Selamat Datang</h1>
            <p class="lead">E-Perpus Madrasah Digital</p>
        </div>
    </div>

    <div class="side-form">
        <div class="login-card">
            <h2 class="text-center mb-4 text-secondary fw-bold">LOGIN</h2>

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter email" required>
                </div>

                <div class="mb-3">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="showPassword" onclick="togglePassword()">
                    <label class="form-check-label text-muted small" for="showPassword">Show Password</label>
                </div>

                <button type="submit" class="btn btn-signin w-100 mb-4">SIGN IN</button>

                <div class="text-center small">
                    <p class="mb-1 text-muted">Forgot <a href="#" class="text-decoration-none">Username / Password</a>?</p>
                    <p class="text-muted">Don't have an account? <a href="#" class="text-decoration-none">Sign up</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        var x = document.getElementById("password");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>

</body>
</html>