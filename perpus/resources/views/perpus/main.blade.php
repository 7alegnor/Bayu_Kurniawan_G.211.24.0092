<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Perpustakaan</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Font Gen-Z: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;

            /* Background foto + overlay biru */
            background:
                linear-gradient(rgba(0, 32, 91, 0.82), rgba(0, 32, 91, 0.82)),
                url('background.jpg') center/cover no-repeat;

            font-family: "Plus Jakarta Sans", sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wrapper {
            width: 85%;
            max-width: 1350px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* ---------------- TEKS SAMBUTAN KIRI ---------------- */
        .left-info {
            width: 48%;
            color: #ffffff;
        }

        .left-info h1 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .left-info p {
            font-size: 17px;
            line-height: 1.6;
            opacity: 0.9;
        }

        /* ---------------- CARD DASHBOARD ---------------- */
        .card-dashboard {
            width: 42%;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.18);
            border: none;
            padding-bottom: 20px;
        }

        .card-header {
            background: #ffffff !important;
            text-align: center;
            border-bottom: 1px solid #eee;
            padding: 25px;
            font-size: 1.7rem;
            font-weight: 800;
            color: #0c2d62;
        }

        .list-group-item {
            border: none;
            padding: 18px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #0c2d62;
            border-bottom: 1px solid #eee;
            transition: 0.2s;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .list-group-item:hover {
            background: #f6f9ff;
            transform: translateX(4px);
        }

        .list-group-item a {
            color: #0c2d62 !important;
            text-decoration: none;
        }

        .logout-btn {
            background: #f3b40d;
            border: none;
            color: #0c2d62;
            font-weight: 700;
            padding: 10px 30px;
            border-radius: 8px;
            transition: 0.25s;
        }

        .logout-btn:hover {
            background: #d99f0b;
            transform: translateY(-2px);
        }

        .footer-text {
            color: #555;
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
        }
    </style>

</head>

<body>

<div class="wrapper">

    <!-- --------------------------------------- -->
    <!-- TEKS DI KIRI -->
    <!-- --------------------------------------- -->
    <div class="left-info">
        <h1>Selamat Datang di<br>Aplikasi Perpustakaan FTIK USM</h1>
        <p>
            Aplikasi ini membantu pengelolaan buku, anggota, dan transaksi peminjaman.
            Gunakan menu pada panel kanan untuk mengakses fitur yang Anda butuhkan.
        </p>
    </div>

    <!-- --------------------------------------- -->
    <!-- CARD DASHBOARD DI KANAN -->
    <!-- --------------------------------------- -->
    <div class="card card-dashboard">
        <div class="card-header">
            📚 Aplikasi Perpustakaan FTIK USM
        </div>

        <div class="card-body">
            <p class="text-center font-weight-bold mb-3">Pilih menu berikut:</p>

            <ul class="list-group">
                <li class="list-group-item">
                    <a href="{{ url('buku') }}">📖 Kelola Data Buku</a>
                </li>
                <li class="list-group-item">
                    <a href="{{ url('anggota') }}">👥 Kelola Data Anggota</a>
                </li>
                <li class="list-group-item">
                    <a href="{{ url('pinjam') }}">📦 Kelola Transaksi Peminjaman</a>
                </li>
            </ul>

            <div class="text-center mt-4">
                <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn logout-btn">
                        🚪 Logout
                    </button>
                </form>
            </div>

            <p class="text-center footer-text">© 2025 Perpustakaan FTIK USM</p>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>