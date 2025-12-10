<?php
session_start();

// 1. Cek apakah user sudah login? Kalau belum, arahkan ke login
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

include 'koneksi.php';
include 'header.php';

// 2. Logika Mengambil Data Statistik (Dashboard)
// Hitung jumlah pelanggan
$q_pelanggan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan");
$d_pelanggan = mysqli_fetch_assoc($q_pelanggan);

// Hitung jumlah transaksi
$q_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
$d_transaksi = mysqli_fetch_assoc($q_transaksi);

// Hitung total pendapatan
$q_pendapatan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transaksi");
$d_pendapatan = mysqli_fetch_assoc($q_pendapatan);
$total_pendapatan = $d_pendapatan['total'] ? $d_pendapatan['total'] : 0;
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Dashboard LaundryCrafty</h2>
        <p class="text-muted">Selamat datang, <strong><?= $_SESSION['username']; ?></strong>!</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <h5 class="card-title">Total Pelanggan</h5>
                <h2 class="fw-bold"><?= $d_pelanggan['total']; ?></h2>
                <a href="pelanggan.php" class="text-white text-decoration-none small">Lihat Detail &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <h5 class="card-title">Total Pendapatan</h5>
                <h2 class="fw-bold">Rp <?= number_format($total_pendapatan); ?></h2>
                <a href="laporan.php" class="text-white text-decoration-none small">Lihat Laporan &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body">
                <h5 class="card-title">Total Transaksi</h5>
                <h2 class="fw-bold"><?= $d_transaksi['total']; ?></h2>
                <a href="transaksi.php" class="text-dark text-decoration-none small">Buat Baru &rarr;</a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header bg-white py-3">
        <h5 class="m-0 font-weight-bold text-primary">10 Transaksi Terakhir</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Tgl Masuk</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query mengambil 10 transaksi terakhir (DESC)
                    $query = "SELECT t.*, p.nama, l.nama_layanan 
                              FROM transaksi t 
                              JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                              JOIN layanan l ON t.id_layanan = l.id_layanan
                              ORDER BY t.id_transaksi DESC LIMIT 10";
                    
                    $result = mysqli_query($conn, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)){
                            // Warna badge status
                            $badge_color = 'secondary';
                            if($row['status'] == 'Proses') $badge_color = 'warning';
                            if($row['status'] == 'Selesai') $badge_color = 'success';
                            if($row['status'] == 'Diambil') $badge_color = 'info';

                            echo "<tr>
                                <td>" . $no++ . "</td>
                                <td>$row[nama]</td>
                                <td>$row[nama_layanan]</td>
                                <td>".date('d/m/Y', strtotime($row['tanggal_masuk']))."</td>
                                <td><span class='badge bg-$badge_color'>$row[status]</span></td>
                                <td>Rp " . number_format($row['total_harga']) . "</td>
                                <td>
                                    <a href='update_status.php?id=$row[id_transaksi]' class='btn btn-sm btn-primary'>Update</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>Belum ada transaksi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</div> 
</body>
</html>