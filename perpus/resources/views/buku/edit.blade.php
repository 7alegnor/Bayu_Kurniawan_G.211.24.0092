<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
       body {
    background: #243B6B; /* Biru gelap dashboard */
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
    box-shadow: none; /* Tanpa glow */
    color: #243B6B;
}

/* ===== BUTTONS ===== */
.btn-custom {
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: 600;
}

/* Simpan */
.btn-primary {
    background: #1E88E5 !important;
    border: none;
    color: white;
}
.btn-primary:hover {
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
        <div class="card-header">✏️ Edit Data Buku</div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger"><ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul></div>
            @endif

            <form action="{{ url('buku/save') }}" method="POST">
                @csrf

                <input type="hidden" name="id" value="{{ $query->ID_Buku }}">
                <input type="hidden" name="is_update" value="{{ $is_update ?? 1 }}">

                <div class="form-group">
                    <label>📖 Judul Buku</label>
                    <input type="text" name="Judul" class="form-control"
                           value="{{ $query->Judul }}" maxlength="100" required>
                </div>

                <div class="form-group">
                    <label>✍️ Pengarang</label>
                    <input type="text" name="Pengarang" class="form-control"
                           value="{{ $query->Pengarang }}" maxlength="150" required>
                </div>

                <div class="form-group">
                    <label>🏷️ Kategori</label>
                    <select name="Kategori" class="form-control">
                        @foreach ($optkategori as $key => $value)
                            <option value="{{ $key }}" {{ $query->Kategori == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <button class="btn btn-primary btn-custom">💾 Simpan Perubahan</button>
                    <a href="{{ url('buku') }}" class="btn btn-secondary btn-custom">⬅️ Kembali</a>
                </div>

            </form>

        </div>
    </div>
</div>
</body>
</html>
