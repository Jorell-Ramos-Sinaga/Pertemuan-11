<?php
session_start(); // <--- WAJIB DITAMBAHKAN DI SINI

// (Opsional) Cek apakah user sudah login. Jika belum, lempar ke login
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

include 'koneksi.php';
include 'header.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Proses Update ketika tombol ditekan
if (isset($_POST['update'])) {
    $status_baru = $_POST['status'];
    mysqli_query($conn, "UPDATE transaksi SET status='$status_baru' WHERE id_transaksi='$id'");
    
    // Redirect kembali ke dashboard setelah update
    echo "<script>alert('Status berhasil diperbarui!'); window.location='index.php';</script>";
}

// Ambil data transaksi saat ini
$query = mysqli_query($conn, "SELECT * FROM transaksi WHERE id_transaksi='$id'");
$data = mysqli_fetch_assoc($query);
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">Update Status Cucian</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Status Saat Ini</label>
                        <input type="text" class="form-control" value="<?= $data['status'] ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label>Ubah Status Ke</label>
                        <select name="status" class="form-select">
                            <option value="Proses" <?= ($data['status']=='Proses')?'selected':'' ?>>Sedang Proses</option>
                            <option value="Selesai" <?= ($data['status']=='Selesai')?'selected':'' ?>>Selesai (Siap Ambil)</option>
                            <option value="Diambil" <?= ($data['status']=='Diambil')?'selected':'' ?>>Sudah Diambil</option>
                        </select>
                    </div>

                    <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>