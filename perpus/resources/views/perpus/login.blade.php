<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Perpustakaan - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Font Gen-Z: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

   <style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        font-family: "Plus Jakarta Sans", sans-serif;

        /* Background biru sesuai tema website */
        background: linear-gradient(
            to right,
            #0b2f6a,
            #1b4f8c
        );
    }

    .login-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 35px 30px;
        box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        border: none;
    }

    h3 {
        font-weight: 700;
        color: #0b2f6a;
        text-align: center;
        margin-bottom: 10px;
    }

    .subtitle-login {
        color: #555;
        font-size: 14px;
        text-align: center;
        margin-bottom: 25px;
    }

    label {
        color: #333;
        font-weight: 500;
    }

    .form-control {
        background: #f8f8f8;
        border: 1px solid #d1d1d1;
        height: 45px;
        border-radius: 8px;
        transition: 0.2s;
    }

    .form-control:focus {
        background: #fff;
        border-color: #f3b40d; /* kuning seperti di website */
        box-shadow: 0 0 5px rgba(243, 180, 13, 0.4);
        color: #000;
    }

    .btn-login {
        background: #f3b40d; /* tombol kuning ala Esa Unggul */
        border: none;
        color: #ffffffff;
        font-weight: 700;
        height: 45px;
        border-radius: 8px;
        transition: 0.25s ease;
    }

    .btn-login:hover {
        background: #d99f0b; /* kuning sedikit lebih gelap */
        transform: translateY(-2px);
    }

    .alert {
        border-radius: 8px;
        font-size: 14px;
    }
</style>

</head>

<body>

    <div class="container h-100">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-md-4">

                <div class="login-card">

                    <h3 class="text-center mb-4">🔐 Silahkan Login</h3>

                    <p class="text-center subtitle-login">
                        Silahkan login untuk masuk ke perpustakaan FTIK USM
                    </p>


                    <!-- Pesan error -->
                    @if(session('loginError'))
                        <div class="alert alert-danger text-center">
                            {{ session('loginError') }}
                        </div>
                    @endif

                    <!-- Pesan sukses logout -->
                    @if(session('success'))
                        <div class="alert alert-success text-center">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ url('login') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input 
                                type="text" 
                                name="username" 
                                id="username" 
                                class="form-control" 
                                placeholder="Masukkan username"
                                required 
                                autofocus
                            >
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="form-control" 
                                placeholder="Masukkan password"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-login btn-block">
                            Login
                        </button>

                    </form>

                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
