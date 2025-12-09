<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pinjam Buku</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { 
    background:#27406b; 
    font-family:"Plus Jakarta Sans",sans-serif; 
    color:#1e293b;
}

/* CARD */
.card {
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    overflow: hidden;
}

/* HEADER */
.card-header {
    background: #1d3a6d;
    color: white;
    padding: 20px;
    font-size: 24px;
    font-weight: 700;
    border-bottom: 3px solid #aac4ff;
}

/* FORM */
label { 
    font-weight: 600;
    color:#1e293b;
}

.form-control { 
    background:#ffffff; 
    border:1px solid #cbd5e1;
    border-radius: 10px; 
    color:#1e293b;
}

.form-control:focus {
    border-color:#2563eb;
    box-shadow:0 0 8px rgba(37,99,235,0.3);
    background:#ffffff;
    color:#1e293b;
}

/* BUTTON */
.btn-edgy {
    padding:10px 20px;
    font-weight:700;
    border:none;
    border-radius:10px;
    transition:0.2s;
}

/* Tombol Kuning (Save / Update) */
.btn-save,
.btn-primary-edgy {
    background:#ffbf00;
    color:#1e293b;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}
.btn-save:hover,
.btn-primary-edgy:hover {
    background:#e3a800;
    transform:scale(1.03);
}

/* Tombol Biru (Batal / Kembali) */
.btn-reset,
.btn-secondary-edgy,
.btn-back {
    background:#2563eb;
    color:white;
}
.btn-reset:hover,
.btn-secondary-edgy:hover,
.btn-back:hover {
    background:#1d4ed8;
}

/* ALERT */
.alert { 
    border-radius:10px; 
}

    </style>
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header text-white">
            📘 Form Peminjaman Buku
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ url('pinjam/save') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="ID_Anggota">👤 Anggota</label>
                    <select name="ID_Anggota" id="ID_Anggota" class="form-control" required>
                        <option value="">- Pilih Anggota -</option>
                        @foreach ($optanggota as $key => $value)
                            <option value="{{ $key }}" {{ old('ID_Anggota') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="ID_Buku">📖 Buku</label>
                    <select name="ID_Buku" id="ID_Buku" class="form-control" required>
                        <option value="">- Pilih Buku -</option>
                        @foreach ($optbuku as $key => $value)
                            <option value="{{ $key }}" {{ old('ID_Buku') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tgl_pinjam">📅 Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control" value="{{ old('tgl_pinjam') }}" required>
                </div>

                <div class="form-group">
                    <label for="tgl_kembali">📆 Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" value="{{ old('tgl_kembali') }}" required>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn-edgy btn-save">💾 Simpan</button>
                    <button type="reset" class="btn-edgy btn-reset">🔄 Batal</button>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="{{ url('perpus') }}" class="btn btn-back">🏠 Kembali ke Menu</a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
