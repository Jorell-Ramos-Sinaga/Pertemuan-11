<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Laundry - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Cek Status Cucian Anda</h4>
                </div>
                <div class="card-body">
                    <form method="GET">
                        <div class="mb-3">
                            <label>Masukkan Nomor HP Anda:</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Cari Cucian</button>
                    </form>
                </div>
            </div>

            <?php
            if (isset($_GET['no_hp'])) {
                include 'koneksi.php';
                $hp = $_GET['no_hp'];

                // Cari data berdasarkan No HP
                $query = "SELECT t.*, p.nama, l.nama_layanan 
                          FROM transaksi t 
                          JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                          JOIN layanan l ON t.id_layanan = l.id_layanan
                          WHERE p.no_hp = '$hp'
                          ORDER BY t.id_transaksi DESC";
                
                $result = mysqli_query($conn, $query);
            ?>
            
            <div class="card mt-4 shadow">
                <div class="card-header">Hasil Pencarian untuk: <b><?= $hp ?></b></div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Layanan</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($row['tanggal_masuk'])) ?></td>
                                            <td><?= $row['nama_layanan'] ?></td>
                                            <td>Rp <?= number_format($row['total_harga']) ?></td>
                                            <td>
                                                <?php 
                                                $status = $row['status'];
                                                $warna = ($status == 'Selesai') ? 'success' : (($status == 'Diambil') ? 'secondary' : 'warning');
                                                ?>
                                                <span class="badge bg-<?= $warna ?>"><?= $status ?></span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning text-center">Data tidak ditemukan. Pastikan Nomor HP benar.</div>
                    <?php endif; ?>
                </div>
            </div>
            <?php } ?>
            
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none text-muted">Login Admin/Kasir</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>