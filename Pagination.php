<?php
// Total data (misalnya ada 10 data)
$total_data = 10;

// Jumlah data per halaman
$limit = 3;

// Ambil halaman sekarang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung total halaman
$total_pages = ceil($total_data / $limit);

// Tentukan data awal
$start = ($page - 1) * $limit + 1;
$end = min($start + $limit - 1, $total_data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagination Sederhana - Ocean Theme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #e0f7fa; /* Biru air muda */
        }

        /* Styling List Data */
        .list-group-item {
            border-left: 5px solid #00838f;
            color: #006064;
            margin-bottom: 5px;
            border-radius: 5px !important;
        }

        /* Styling Pagination */
        .page-link {
            color: #00838f;
            border-color: #4dd0e1;
        }

        .page-item.active .page-link {
            background-color: #00838f;
            border-color: #00838f;
            color: white;
        }

        .page-link:hover {
            background-color: #b2ebf2;
            color: #006064;
        }

        .page-item.disabled .page-link {
            background-color: #f8f9fa;
            color: #adb5bd;
        }

        h3 {
            color: #006064;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <div class="card shadow-sm p-4" style="border-radius: 15px; border: none;">
        <h3>🌊 Daftar Log Kapal</h3>
        <p class="text-muted">Menampilkan data ke-<?= $start ?> sampai <?= $end ?> dari total <?= $total_data ?></p>

        <ul class="list-group mb-4">
            <?php for ($i = $start; $i <= $end; $i++) : ?>
                <li class="list-group-item shadow-sm">
                    ⚓ Data Penumpang ke-<?= $i ?>
                </li>
            <?php endfor; ?>
        </ul>

        <nav>
            <ul class="pagination">

                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                </li>

                <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                </li>

            </ul>
        </nav>
        
        <div class="mt-3">
            <a href="tabel.php" style="color: #00838f; text-decoration: none;">← Kembali ke Tabel Utama</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>