<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Anggota</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
    body {
    background: #243B6B; /* biru gelap */
    font-family: "Plus Jakarta Sans", sans-serif;
    margin: 0;
    padding: 0;
    color: #243B6B;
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

/* ===== TOMBOL TAMBAH ===== */
.btn-add {
    background: #1E88E5 !important;
    border-radius: 10px;
    padding: 8px 16px;
    color: white !important;
    font-weight: 600;
    border: none;
}
.btn-add:hover {
    background: #1565C0 !important;
}

/* ===== TABLE ===== */
table {
    background: white;
    color: #243B6B;
    font-size: 15px;
}

thead {
    background: #eef3ff;
    font-weight: 700;
    color: #243B6B;
}

tbody tr:hover {
    background: #f2f6ff;
}

td, th {
    border-color: #d7dced !important;
}

/* ===== BUTTON EDIT ===== */
.btn-edit {
    background: #FFB300 !important;
    color: #2b2b2b !important;
    border-radius: 10px;
    padding: 6px 12px;
    font-weight: 600;
    border: none;
}
.btn-edit:hover {
    background: #ffa000 !important;
}

/* ===== BUTTON DELETE ===== */
.btn-delete {
    background: #E53935 !important;
    color: white !important;
    border-radius: 10px;
    padding: 6px 12px;
    font-weight: 600;
    border: none;
}
.btn-delete:hover {
    background: #c62828 !important;
}

/* Aksi */
.table-action {
    display: inline-flex;
    gap: 10px;
}

/* ===== BUTTON BACK ===== */
.btn-back {
    background: #506DA9 !important;
    color: white !important;
    border-radius: 10px;
    font-weight: 600;
    padding: 6px 14px;
    border: none;
}
.btn-back:hover {
    background: #3f5a8c !important;
}

/* PAGINATION */
.pagination li a,
.pagination span {
    background: white !important;
    color: #243B6B !important;
    border: 1px solid #d7dced !important;
}

.pagination .active span {
    background: #1E88E5 !important;
    color: white !important;
    border-color: #1E88E5 !important;
}

    </style>
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center text-white">
            <h2 class="mb-0">👥 Daftar Anggota</h2>
            <a href="{{ url('anggota/add') }}" class="btn-edgy btn-add btn-sm">+ Tambah Anggota</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="text-center">
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Progdi</th>
                            <th style="width:160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($query as $row)
                        <tr>
                            <td class="text-center">
                                {{ ($query->currentPage() - 1) * $query->perPage() + $loop->iteration }}
                            </td>
                            <td>{{ $row->nim }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $optprogdi[$row->progdi] ?? $row->progdi }}</td>
                            <td class="text-center">
                                <div class="table-action">
                                    <a href="{{ url('anggota/edit/'.$row->ID_Anggota) }}" class="btn-edgy btn-edit btn-sm">Edit</a>

                                    <a href="{{ url('anggota/delete/'.$row->ID_Anggota) }}"
                                       class="btn-edgy btn-delete btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data anggota.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <a href="{{ url('/perpus') }}" class="btn btn-back btn-sm">← Kembali ke Home</a>
                <div>{{ $query->links('pagination::bootstrap-4') }}</div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
