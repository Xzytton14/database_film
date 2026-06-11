<?php
// Menyertakan file koneksi untuk mengambil data statistik (opsional namun bagus untuk dashboard)
require_once 'koneksi.php';

// Membuat class Dashboard untuk menghitung jumlah film secara dinamis
class Dashboard extends Database {
    public function getJumlahFilm() {
        $sql = "SELECT COUNT(*) as total FROM film";
        $result = $this->koneksi->query($sql);
        $data = $result->fetch_assoc();
        return $data['total'];
    }
}

$dashObj = new Dashboard();
$jumlahFilm = $dashObj->getJumlahFilm();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #212529;
            color: #fff;
        }
        .sidebar .nav-link {
            color: #f8f9fa;
            padding: 12px 20px;
            margin: 4px 0;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
        }
        .dashboard-card {
            border: none;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3 shadow">
            <div class="d-flex align-items-center mb-4 px-2">
                <i class="fa-solid fa-film fa-2x text-primary me-2"></i>
                <h4 class="m-0 fw-bold text-white">CiRitt</h4>
            </div>
            <hr class="text-secondary">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="fa-solid fa-chart-pie me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="film.php">
                        <i class="fa-solid fa-clapperboard me-2"></i> Menu Film
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="jadwal.php">
                        <i class="fa-solid fa-calendar-days me-2"></i> Jadwal Tayang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="booking.php">
                        <i class="fa-solid fa-ticket me-2"></i> Booking Tiket
                    </a>
                </li>
            </ul>
            <hr class="text-secondary mt-5">
            <div class="px-2">
                <small class="text-muted d-block">Login sebagai:</small>
                <span class="text-light fw-semibold"><i class="fa-solid fa-user-shield me-1 text-success"></i> Admin Bioskop</span>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
                <h1 class="h2 fw-bold text-dark">Dashboard Utama</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <span class="badge bg-secondary p-2"><i class="fa-regular fa-clock me-1"></i> <?php echo date('d M Y'); ?></span>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="card dashboard-card bg-white shadow-sm p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-semibold mb-1">Total Film</h6>
                                <h2 class="fw-bold mb-0 text-dark"><?php echo $jumlahFilm; ?></h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                                <i class="fa-solid fa-clapperboard fa-2x"></i>
                            </div>
                        </div>
                        <a href="film.php" class="text-primary text-decoration-none small mt-3 d-block">Lihat Detail Film <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="card dashboard-card bg-white shadow-sm p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-semibold mb-1">Jadwal Aktif</h6>
                                <h2 class="fw-bold mb-0 text-dark">12</h2> </div>
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                                <i class="fa-solid fa-calendar-days fa-2x"></i>
                            </div>
                        </div>
                        <a href="jadwal.php" class="text-success text-decoration-none small mt-3 d-block">Kelola Jadwal <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="card dashboard-card bg-white shadow-sm p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted text-uppercase fw-semibold mb-1">Total Booking</h6>
                                <h2 class="fw-bold mb-0 text-dark">48</h2> </div>
                            <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                                <i class="fa-solid fa-ticket fa-2x"></i>
                            </div>
                        </div>
                        <a href="booking.php" class="text-warning text-decoration-none small mt-3 d-block">Lihat Transaksi <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm bg-dark text-white p-4 mb-4" style="border-radius: 15px;">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-2">Selamat Datang di Sistem Manajemen Bioskop!</h3>
                        <p class="text-white-50 m-0">Melalui panel ini, kamu bisa dengan mudah mengelola ketersediaan film, mengatur jam tayang di setiap studio, serta memantau pesanan tiket masuk secara langsung.</p>
                    </div>
                    <div class="col-md-4 text-end d-none d-md-block">
                        <i class="fa-solid fa-popcorn text-warning fa-5x opacity-75"></i>
                    </div>
                </div>
            </div>
            
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>