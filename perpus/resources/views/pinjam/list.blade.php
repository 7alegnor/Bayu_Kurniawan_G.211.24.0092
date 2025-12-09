<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Peminjaman Buku</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

   <style>
    body { 
        background: #27406b; 
        font-family:"Plus Jakarta Sans",sans-serif; 
        color:#1a2c46;
    }

    .card {
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        overflow: hidden;
        border: none;
    }

    .card-header {
        background: #ffffff;
        color: #1c2e4a;
        padding: 20px 25px;
        font-weight: 700;
        font-size: 24px;
        border-bottom: 2px solid #e7e7e7;
    }

    /* TABEL */

    table { 
        background: white; 
        color:#1a2c46; 
        font-size:15px; 
    }

    thead { 
        background:#f1f5f9; 
        border-bottom: 2px solid #e5e7eb;
        color:#1a2c46;
        font-weight:700; 
    }

    tbody td { 
        border-color:#e5e7eb; 
        color:#1e293b;
        padding: 12px;
    }

    tbody tr:hover { 
        background:#f0f4ff; 
        transition:.2s;
    }

    /* BUTTON */

    .btn-add {
        background: #ffbf00;
        color:#1e293b;
        font-weight:700;
        border-radius: 10px;
        border: none;
        padding: 8px 16px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        transition: 0.2s;
    }

    .btn-add:hover {
        background: #e5a800;
        transform: scale(1.03);
    }

    .btn-delete {
        background: #dc2626;
        color:white;
        border-radius: 8px;
        padding: 6px 12px;
        border:none;
        font-weight:600;
        transition:0.2s;
    }

    .btn-delete:hover {
        background: #b91c1c;
        transform:scale(1.04);
    }

    .btn-back {
        background:#2563eb;
        color:white;
        border:none;
        padding: 6px 12px;
        border-radius:8px;
        font-weight:600;
    }
    .btn-back:hover {
        background:#1d4ed8;
    }

    /* PAGINATION */

    .pagination li a, 
    .pagination span {
        background:white !important;
        border:1px solid #d1d5db !important;
        color:#1e293b !important;
    }

    .pagination .active span {
        background:#1d4ed8 !important;
        color:white !important;
        border:none !important;
    }

</style>

</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center text-white">
            <h2 class="mb-0">📚 Daftar Peminjaman Buku</h2>
            <a href="{{ url('pinjam/add') }}" class="btn-edgy btn-add btn-sm">+ Tambah Peminjaman</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="text-center">
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tgl. Pinjam</th>
                            <th>Tgl. Kembali</th>
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($query as $row)
                        <tr>
                            <td class="text-center">{{ ($query->currentPage() - 1) * $query->perPage() + $loop->iteration }}</td>
                            <td>{{ $row->nim }} - {{ $row->nama }}</td>
                            <td>{{ $row->Judul }}</td>
                            <td class="text-center">{{ $row->tgl_pinjam }}</td>
                            <td class="text-center">{{ $row->tgl_kembali }}</td>
                            <td class="text-center">
                                <div class="table-action">
                                    <a href="{{ url('pinjam/delete/'.$row->ID_Pinjam) }}"
                                       class="btn-edgy btn-delete btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data peminjaman.</td>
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
