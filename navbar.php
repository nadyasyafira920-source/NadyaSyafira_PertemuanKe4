<style>
    /* Kostumisasi navbar agar serasi dengan tema laut */
    .navbar-ocean {
        background-color: #00838f !important; /* Biru laut (Deep Teal) */
        border-bottom: 3px solid #4dd0e1;    /* Garis bawah warna air dangkal */
    }
    
    .navbar-ocean .navbar-brand, 
    .navbar-ocean .nav-link {
        color: #ffffff !important;
    }

    .navbar-ocean .nav-link:hover {
        color: #fcf3cf !important; /* Warna pasir saat kursor menempel */
    }

    /* Warna dropdown agar tidak kontras sendirian */
    .dropdown-menu {
        background-color: #ffffff;
        border: 1px solid #00838f;
    }
    
    .dropdown-item:hover {
        background-color: #e0f7fa;
        color: #00838f;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-ocean">
  <div class="container"> <a class="navbar-brand" href="#">⚓ Sistem Informasi Mahasiswa</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="tabel.php">Data Mahasiswa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="pagination.php">Pagination</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
      </ul>

      <div class="d-flex align-items-center ml-auto">
    <span class="mr-3 font-weight-bold" style="color: #c7e5f0; font-size: 0.9rem;">
        Halo, Nadyaa! ✨
    </span>
    <div style="width: 35px; height: 35px; background: #164d4f; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
        <i class="bi bi-person-fill"></i>
    </div>
</div>

    </div>
  </div>
</nav>
    </div>
  </div>
</nav>