<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Google Font Gen-Z -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
    background: #243B6B; /* Biru gelap seperti gambar dashboard */
    color: #243B6B;
    font-family: "Plus Jakarta Sans", sans-serif;
    margin: 0;
    padding: 0;
}

/* ===== CARD ===== */
.card {
    border-radius: 18px;
    background: #ffffff;
    color: #243B6B;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    border: none;
}

.card-header {
    background: #ffffff;
    border-bottom: 1px solid #e6eaf3;
    font-weight: 700;
    text-align: center;
    font-size: 22px;
    padding: 20px;
    border-top-left-radius: 18px;
    border-top-right-radius: 18px;
}

/* ===== LABEL ===== */
label {
    font-weight: 600;
    color: #243B6B;
}

/* ===== INPUT FIELD ===== */
.form-control {
    background: #f5f7fb;
    color: #243B6B;
    border: 1px solid #d3d9e7;
    border-radius: 10px;
    padding: 10px 12px;
}

.form-control:focus {
    background: #ffffff;
    border-color: #506DA9;
    box-shadow: none; /* no glow */
    color: #243B6B;
}

/* ===== BUTTONS ===== */
.btn-custom {
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: 600;
}

/* Simpan */
.btn-success {
    background: #1E88E5 !important;
    border: none;
    color: white;
}
.btn-success:hover {
    background: #1565C0 !important;
}

/* Kembali */
.btn-secondary {
    background: #506DA9 !important;
    border: none;
    color: white;
}
.btn-secondary:hover {
    background: #3f5a8c !important;
}

/* Alert */
.alert-danger {
    border-radius: 10px;
}

    </style>
</head>

<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header">
            📚 Form Tambah Buku
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('buku/save') }}" method="POST">
                @csrf

                <input type="hidden" name="id">
                <input type="hidden" name="is_update" value="{{ $is_update }}">

                <div class="form-group">
                    <label for="Judul">📖 Judul Buku</label>
                    <input type="text" name="Judul" id="Judul" class="form-control"
                           placeholder="Masukkan judul buku"
                           value="{{ old('Judul') }}" maxlength="100" required>
                </div>

                <div class="form-group">
                    <label for="Pengarang">✍️ Pengarang</label>
                    <input type="text" name="Pengarang" id="Pengarang" class="form-control"
                           placeholder="Masukkan nama pengarang"
                           value="{{ old('Pengarang') }}" maxlength="150" required>
                </div>

                <div class="form-group">
                    <label for="Kategori">🏷️ Kategori</label>
                    <select name="Kategori" id="Kategori" class="form-control" required>
                        @foreach ($optkategori as $key => $value)
                            <option value="{{ $key }}" {{ old('Kategori') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success btn-custom">💾 Simpan</button>
                    <a href="{{ url('buku') }}" class="btn btn-secondary btn-custom">⬅️ Kembali</a>
                </div>
            </form>

        </div>
    </div>
</div>
</body>
</html>
