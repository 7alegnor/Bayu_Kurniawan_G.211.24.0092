<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
    background: #243B6B; /* biru gelap */
    font-family: "Plus Jakarta Sans", sans-serif;
    color: #243B6B;
    margin: 0;
    padding: 0;
}

/* ===== CARD ===== */
.card {
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    border: none;
}

/* ===== HEADER ===== */
.card-header {
    background: #ffffff;
    border-bottom: 1px solid #e5e8f2;
    padding: 20px 25px;
    font-weight: 700;
    font-size: 22px;
    color: #243B6B;
}

/* ===== LABEL ===== */
label {
    font-weight: 600;
    color: #243B6B;
}

/* ===== FORM INPUT ===== */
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
    box-shadow: none; /* bersih */
    color: #243B6B;
}

/* ===== BUTTON STYLE ===== */
.btn-edgy {
    padding: 10px 18px;
    font-weight: 600;
    border-radius: 10px;
    border: none;
}

/* SIMPAN */
.btn-success-edgy {
    background: #1E88E5 !important;
    color: white !important;
}
.btn-success-edgy:hover {
    background: #1565C0 !important;
}

/* KEMBALI */
.btn-secondary-edgy {
    background: #506DA9 !important;
    color: white !important;
}
.btn-secondary-edgy:hover {
    background: #3f5a8c !important;
}

/* ALERT */
.alert {
    border-radius: 10px;
}

    </style>
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header text-white">
            👥 Form Tambah Anggota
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

            <form action="{{ url('anggota/save') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="">
                <input type="hidden" name="is_update" value="{{ $is_update ?? 0 }}">

                <div class="form-group">
                    <label for="nim">🆔 NIM</label>
                    <input type="text"
                           name="nim"
                           id="nim"
                           class="form-control"
                           placeholder="Masukkan NIM"
                           value="{{ old('nim') }}"
                           maxlength="20"
                           required>
                </div>

                <div class="form-group">
                    <label for="nama">👤 Nama</label>
                    <input type="text"
                           name="nama"
                           id="nama"
                           class="form-control"
                           placeholder="Masukkan nama lengkap"
                           value="{{ old('nama') }}"
                           maxlength="100"
                           required>
                </div>

                <div class="form-group">
                    <label for="progdi">🎓 Program Studi</label>
                    <select name="progdi" id="progdi" class="form-control" required>
                        <option value="">- Pilih Program Studi -</option>
                        @foreach ($optprogdi as $key => $value)
                            <option value="{{ $key }}" {{ old('progdi') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn-edgy btn-success-edgy">
                        💾 Simpan
                    </button>
                    <a href="{{ url('anggota') }}" class="btn-edgy btn-secondary-edgy">
                        ⬅️ Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
