<?php
session_start();
include 'koneksi.php';

// Cek Keamanan: Harus login DAN harus role 'pelanggan'
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pelanggan') {
    header("location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];
$nama_pelanggan = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Pelanggan - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success mb-4">
  <div class="container">
    <span class="navbar-brand mb-0 h1">LaundryCrafty (Pelanggan)</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-success">
                Selamat Datang, <strong><?= $nama_pelanggan ?></strong>! Berikut adalah riwayat cucian Anda.
            </div>

            <div class="card shadow">
                <div class="card-header bg-white">Riwayat Transaksi Saya</div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal Masuk</th>
                                <th>Layanan</th>
                                <th>Berat</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Estimasi Selesai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query HANYA mengambil data milik pelanggan yang sedang login ($id_pelanggan)
                            $query = "SELECT t.*, l.nama_layanan 
                                      FROM transaksi t 
                                      JOIN layanan l ON t.id_layanan = l.id_layanan
                                      WHERE t.id_pelanggan = '$id_pelanggan'
                                      ORDER BY t.id_transaksi DESC";
                            
                            $result = mysqli_query($conn, $query);

                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){
                                    $status_color = 'warning';
                                    if($row['status'] == 'Selesai') $status_color = 'success';
                                    if($row['status'] == 'Diambil') $status_color = 'secondary';

                                    echo "<tr>
                                        <td>".date('d/m/Y', strtotime($row['tanggal_masuk']))."</td>
                                        <td>$row[nama_layanan]</td>
                                        <td>$row[berat] Kg</td>
                                        <td>Rp ".number_format($row['total_harga'])."</td>
                                        <td><span class='badge bg-$status_color'>$row[status]</span></td>
                                        <td>".date('d/m/Y', strtotime($row['tanggal_selesai']))."</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center'>Belum ada riwayat transaksi.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php include 'footer.php'; ?>
</div>

</body>
</html>