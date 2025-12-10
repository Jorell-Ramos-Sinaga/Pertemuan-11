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

// Proses Update Data
if (isset($_POST['update'])) {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $hp     = $_POST['no_hp'];

    $query = "UPDATE pelanggan SET nama='$nama', alamat='$alamat', no_hp='$hp' WHERE id_pelanggan='$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='pelanggan.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal: " . mysqli_error($conn) . "</div>";
    }
}

// Ambil data lama untuk ditampilkan di form
$sql_edit = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$data = mysqli_fetch_array($sql_edit);
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">Edit Data Pelanggan</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Nomor HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= $data['alamat'] ?></textarea>
                    </div>
                    
                    <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>