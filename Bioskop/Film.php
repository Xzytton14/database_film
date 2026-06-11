<?php
// 1. Menyertakan file koneksi yang sudah kita buat sebelumnya
require_once 'koneksi.php';

// 2. Membuat class Film yang MEWARISI (extends) class Database
class Film extends Database {
    
    // Method untuk mengambil semua data film dari database
    public function tampilkanSemuaFilm() {
        $sql = "SELECT * FROM film";
        
        // $this->koneksi didapatkan dari class Database (parent class)
        $result = $this->koneksi->query($sql);
        
        return $result;
    }
}

// 3. Membuat objek dari class Film
$filmObj = new Film();
$dataFilm = $filmObj->tampilkanSemuaFilm();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Film Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">🍿 Daftar Film Bioskop</h3>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Judul Film</th>
                        <th>Sutradara</th>
                        <th>Durasi</th>
                        <th>Genre</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Memeriksa apakah ada data film di dalam database
                    if ($dataFilm->num_rows > 0) {
                        // Looping untuk menampilkan setiap baris data
                        while($row = $dataFilm->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id_film'] . "</td>";
                            echo "<td><strong>" . $row['judul'] . "</strong></td>";
                            echo "<td>" . $row['sutradara'] . "</td>";
                            echo "<td>" . $row['durasi'] . " Menit</td>";
                            echo "<td><span class='badge bg-secondary'>" . $row['genre'] . "</span></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Belum ada data film.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>