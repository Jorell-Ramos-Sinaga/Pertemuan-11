<?php
session_start(); // 1. Wajib dijalankan paling awal untuk membaca data user login

// --- BAGIAN PROTEKSI KEAMANAN ---
// A. Cek apakah user sudah login? Jika belum, tendang ke login.php
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

// B. Cek Role: Jika BUKAN 'admin', tolak akses & kembalikan ke dashboard
if ($_SESSION['role'] != 'admin') {
    echo "<script>
            alert('AKSES DITOLAK! Halaman Laporan hanya untuk Admin.'); 
            window.location='index.php';
          </script>";
    exit; // Stop script agar konten di bawah tidak dimuat
}
// --- AKHIR PROTEKSI ---

include 'koneksi.php';
include 'header.php';

// Default: Tampilkan data bulan ini jika tidak ada filter
$tgl_mulai = isset($_POST['tgl_mulai']) ? $_POST['tgl_mulai'] : date('Y-m-01');
$tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : date('Y-m-d');
?>

<h2 class="mb-4">Laporan Keuangan</h2>

<div class="card mb-4">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-auto">
                <label>Dari Tanggal:</label>
                <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>">
            </div>
            <div class="col-auto">
                <label>Sampai Tanggal:</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
            </div>
            <div class="col-auto align-self-end">
                <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
            </div>
        </form>
    </div>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Layanan</th>
            <th>Pendapatan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $total_pendapatan = 0;

        // Query Laporan dengan Filter Tanggal
        $query = "SELECT t.*, p.nama, l.nama_layanan 
                  FROM transaksi t 
                  JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                  JOIN layanan l ON t.id_layanan = l.id_layanan
                  WHERE t.tanggal_masuk BETWEEN '$tgl_mulai' AND '$tgl_akhir'
                  ORDER BY t.tanggal_masuk DESC";
        
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                $total_pendapatan += $row['total_harga'];
                echo "<tr>
                    <td>" . $no++ . "</td>
                    <td>".date('d-m-Y', strtotime($row['tanggal_masuk']))."</td>
                    <td>$row[nama]</td>
                    <td>$row[nama_layanan] ($row[berat] Kg)</td>
                    <td class='text-end'>Rp ".number_format($row['total_harga'])."</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>Tidak ada data pada periode ini.</td></tr>";
        }
        ?>
    </tbody>
    <tfoot>
        <tr class="fw-bold bg-light">
            <td colspan="4" class="text-end">Total Pendapatan:</td>
            <td class="text-end">Rp <?= number_format($total_pendapatan) ?></td>
        </tr>
    </tfoot>
</table>

<?php include 'footer.php'; ?>