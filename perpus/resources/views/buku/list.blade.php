<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
    background: #243B6B; /* biru tua seperti gambar */
    font-family: "Plus Jakarta Sans", sans-serif;
    color: #ffffff;
    margin: 0;
    padding: 0;
}

/* ===== CARD ===== */
.card {
    border-radius: 18px;
    background: #ffffff;
    color: #243B6B;
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    border: none;
}

.card-header {
    background: #ffffff;
    color: #243B6B;
    padding: 22px;
    font-weight: 700;
    font-size: 26px;
    border-bottom: 1px solid #dfe6f1;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* ===== TABEL ===== */

.table {
    color: #243B6B !important;
    font-size: 15px;
}

thead {
    background: #EEF3FC;
    color: #243B6B;
    font-weight: 700;
}

thead th {
    border-color: #d4dcef !important;
}

tbody td {
    color: #243B6B;
    border-color: #e5eaf3 !important;
}

tbody tr:hover {
    background: #f4f7fc;
    transition: 0.2s ease;
}

/* ===== BUTTON STYLE ===== */

.btn-edgy {
    padding: 8px 18px;
    font-weight: 600;
    border: none;
    color: white;
    border-radius: 10px;
    margin: 4px 5px;
    transition: 0.2s;
}

/* Add Buku */
.btn-add {
    background: #1E88E5;
}
.btn-add:hover {
    background: #1565C0;
}

/* Edit */
.btn-edit {
    background: #F9A825;
}
.btn-edit:hover {
    background: #F57F17;
}

/* Delete */
.btn-delete {
    background: #E53935;
}
.btn-delete:hover {
    background: #C62828;
}

/* Aksi */
.table-action {
    display: inline-flex;
    gap: 8px;
    justify-content: center;
}

/* Back button */
.btn-back {
    background: #506DA9;
    color: white;
    border-radius: 8px;
    font-weight: 600;
}
.btn-back:hover {
    background: #3f5a8c;
}

/* Pagination */
.pagination li a,
.pagination span {
    background: #EEF3FC !important;
    color: #243B6B !important;
    border: none !important;
    font-weight: 600;
}

.pagination .active span {
    background: #243B6B !important;
    color: white !important;
}

</style>
</head>


<body>

<div class="container my-5">
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center text-white">
            <h2 class="mb-0">📖 Daftar Buku</h2>

            <!-- Tambah Buku -->
            <a href="{{ url('buku/add') }}" class="btn-edgy btn-add btn-sm">
                + Tambah Buku
            </a>
        </div>


        <div class="card-body">

            <!-- TABEL -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="text-center">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Kategori</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($query as $row)
                        <tr>
                            <td class="text-center">
                                {{ ($query->currentPage() - 1) * $query->perPage() + $loop->iteration }}
                            </td>
                            <td>{{ $row['Judul'] }}</td>
                            <td>{{ $row['Pengarang'] }}</td>
                            <td>{{ $optkategori[$row['Kategori']] ?? '-' }}</td>

                            <td class="text-center">

                                <div class="table-action">

                                    <!-- EDIT -->
                                    <a href="{{ url('buku/edit/'.$row['ID_Buku']) }}"
                                       class="btn-edgy btn-edit btn-sm">
                                       Edit
                                    </a>

                                    <!-- HAPUS -->
                                    <a href="{{ url('buku/delete/'.$row['ID_Buku']) }}"
                                       class="btn-edgy btn-delete btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                       Hapus
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Tidak ada data buku.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>


            <!-- FOOTER -->
            <div class="d-flex justify-content-between align-items-center mt-3">

                <a href="{{ url('/perpus') }}" class="btn btn-back btn-sm">
                    ← Kembali ke Home
                </a>

                <div>
                    {{ $query->links('pagination::bootstrap-4') }}
                </div>

            </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
    