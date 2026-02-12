<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data Mahasiswa - Ocean Theme</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    
    <style>
        body {
            background-color: #e0f7fa; /* Biru air muda */
        }

        /* Warna Card Laut */
        .card {
            border-radius: 15px;
            border: none;
        }

        .card-header {
            background-color: #00838f !important; /* Biru laut dalam */
            color: white;
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
        }

        /* Styling Breadcrumb (Warna Pasir) */
        .breadcrumb {
            background-color: #fcf3cf;
        }

        .breadcrumb a {
            color: #00838f;
        }

        /* Tombol & Input Fokus */
        .btn-ocean {
            background-color: #00838f;
            color: white;
        }

        .btn-ocean:hover {
            background-color: #006064;
            color: white;
        }

        .form-control:focus {
            border-color: #4dd0e1;
            box-shadow: 0 0 0 0.2rem rgba(77, 208, 225, 0.25);
        }

        .hasil-input {
            background-color: white;
            padding: 15px;
            border-radius: 10px;
            border-left: 5px solid #00838f;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-5 mb-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb shadow-sm">
                <li class="breadcrumb-item"><a href="belajar.php">Home</a></li>
                <li class="breadcrumb-item"><a href="tabel.php">Tabel</a></li>
                <li class="breadcrumb-item active" aria-current="page">⚓ Input Data</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header text-center">
                        <h3 class="card-title mb-0">⚓ Form Mahasiswa</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="nama" style="color: #006064; font-weight: bold;">Nama Mahasiswa</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="form-group">
                                <label for="nim" style="color: #006064; font-weight: bold;">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim" placeholder="Contoh: 2024001" required>
                            </div>

                            <div class="form-group">
                                <label for="prodi" style="color: #006064; font-weight: bold;">Program Studi</label>
                                <select class="form-control" id="prodi" name="prodi" required>
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                                    <option value="Teknik Komputer">Teknik Komputer</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="alamat" style="color: #006064; font-weight: bold;">Alamat Domisili</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-ocean btn-block mb-2 shadow-sm">Simpan ke Dermaga</button>
                                <button type="reset" class="btn btn-light btn-block border">Bersihkan Form</button>
                            </div>
                        </form>

                        <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $nama   = htmlspecialchars($_POST['nama']);
                            $nim    = htmlspecialchars($_POST['nim']);
                            $prodi  = htmlspecialchars($_POST['prodi']);
                            $alamat = htmlspecialchars($_POST['alamat']);

                            echo "<div class='hasil-input shadow-sm'>";
                            echo "<h5 style='color: #00838f;'>🌊 Data Terdaftar:</h5>";
                            echo "<b>Nama:</b> $nama <br>";
                            echo "<b>NIM:</b> $nim <br>";
                            echo "<b>Prodi:</b> $prodi <br>";
                            echo "<b>Alamat:</b> $alamat";
                            echo "</div>";
                        }
                        ?>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="tabel.php" class="text-secondary" style="text-decoration: none;">← Kembali ke Daftar Tabel</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>