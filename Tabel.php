<?php
// 1. DATA (Anggap saja ini manifest penumpang kapal)
$data = [
    ["Ahmad Hidayat", "ahmad@email.com", "Jakarta"],
    ["Siti Nurhaliza", "siti@email.com", "Bandung"],
    ["Budi Santoso", "budi@email.com", "Surabaya"],
    ["Rina Wijaya", "rina@email.com", "Semarang"],
    ["Dewi Lestari", "dewi@email.com", "Yogyakarta"],
    ["Eko Kurniawan", "eko@email.com", "Malang"],
    ["Fajar Nugraha", "fajar@email.com", "Makassar"],
    ["Gilang Ramadhan", "gilang@email.com", "Medan"],
    ["Hesti Purwanti", "hesti@email.com", "Denpasar"],
    ["Indra Lesmana", "indra@email.com", "Balikpapan"],
    ["Joko Anwar", "joko@email.com", "Solo"],
    ["Kiki Amalia", "kiki@email.com", "Bogor"]
];

// 2. LOGIKA PAGINATION (Harus ada agar tidak error)
$limit = 2; // Berapa data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$total = count($data);
$total_pages = ceil($total / $limit);

// Memotong data sesuai halaman
$paginated_data = array_slice($data, $start, $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tabel Mahasiswa - Nuansa Laut</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #e0f7fa; /* Biru air muda */
        }

        /* Styling Tabel */
        .table-ocean {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #4dd0e1;
        }

        .table-ocean thead {
            background-color: #00838f; /* Biru laut dalam */
            color: white !important;
        }

        .table-ocean thead th {
            color: white !important;
        }

        .table-hover tbody tr:hover {
            background-color: #b2ebf2 !important; 
        }

        /* Styling Breadcrumb */
        .breadcrumb {
            background-color: #fcf3cf;
        }

        /* Styling Pagination */
        .page-link {
            color: #00838f;
            border-color: #4dd0e1;
        }

        .page-item.active .page-link {
            background-color: #00838f;
            border-color: #00838f;
            color: white !important;
        }

        /* Tombol Custom */
        .btn-ocean {
            background-color: #00838f;
            color: white;
        }
        .btn-ocean:hover {
            background-color: #006064;
            color: white;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb p-2 px-3 shadow-sm rounded">
            <li class="breadcrumb-item"><a href="belajar.php" style="color: #00838f; text-decoration: none;">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">🚢 Data Tabel</li>
        </ol>
    </nav>

    <h2 class="mb-4" style="color: #006064;">Daftar Penumpang (Mahasiswa)</h2>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover table-ocean mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Kota</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = $start + 1; 
                if (!empty($paginated_data)) :
                    foreach ($paginated_data as $row) : 
                ?>
                    <tr>
                        <td class="fw-bold" style="color: #00838f;"><?= $no++ ?></td>
                        <td><?= $row[0] ?></td>
                        <td><?= $row[1] ?></td>
                        <td><span class="badge bg-info text-dark"><?= $row[2] ?></span></td>
                    </tr>
                <?php 
                    endforeach; 
                else :
                ?>
                    <tr>
                        <td colspan="4" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page - 1 ?>">Sebelumnya</a>
            </li>

            <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page + 1 ?>">Selanjutnya</a>
            </li>
        </ul>
    </nav>

    <div class="d-flex gap-2 mb-5">
        <a href="form.php" class="btn btn-ocean">⚓ Tambah Data</a>
        <a href="belajar.php" class="btn btn-outline-secondary">Kembali</a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>