<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home to Nadya - Ocean Breeze</title>
</head>
<body style="background-color: #e0f7fa;"> <style>
        /* Mengubah warna teks menjadi biru tua laut */
        .lorem {
            text-align: justify;
            color: #006064; 
        }

        /* Warna Card bertema pantai */
        .card {
            border: 2px solid #4dd0e1;
            border-radius: 15px;
        }

        .card-header {
            background-color: #00acc1; /* Biru laut cerah */
            color: white;
        }

        /* Tombol nuansa biru dalam */
        .btn-primary {
            background-color: #00838f;
            border-color: #006064;
        }

        .btn-primary:hover {
            background-color: #006064;
            border-color: #00363a;
        }

        /* Breadcrumb warna pasir */
        .breadcrumb {
            background-color: #fcf3cf;
        }
    </style>

    <?php include 'navbar.php'; ?>

    <div class="container mt-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">🌊 Home</li>
            </ol>
        </nav>

        <div class="container mt-1">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header text-center">
                            <h1 class="card-title">🌊 Home to Nadya 🌊</h1>
                        </div>
                        <div class="card-body text-center">
                            <p class="card-text">Selamat datang di dermaga kecil Nadya.</p>
                            <p class="lorem"></p>
                            <a href="tabel.php" class="btn btn-primary">🛟Get Started</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>