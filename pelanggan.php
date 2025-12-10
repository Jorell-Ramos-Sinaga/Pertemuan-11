<?php
session_start(); // <--- WAJIB DITAMBAHKAN DI SINI

// (Opsional) Cek apakah user sudah login. Jika belum, lempar ke login
if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

include 'koneksi.php';
include 'header.php';

// --- LOGIKA TAMBAH DATA (UPDATE) ---
if (isset($_POST['tambah'])) {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $hp     = $_POST['no_hp'];
    // Password default untuk pelanggan baru bisa diset manual atau default '123456'
    $password = $_POST['password'];

    $query = "INSERT INTO pelanggan (nama, alamat, no_hp, password) VALUES ('$nama', '$alamat', '$hp', '$password')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Pelanggan berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Gagal: " . mysqli_error($conn) . "</div>";
    }
}

// --- LOGIKA HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Cek apakah pelanggan ini punya transaksi? Kalau ada, sebaiknya jangan dihapus sembarangan (opsional)
    $cek = mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");
    
    if ($cek) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='pelanggan.php';</script>";
    }
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">Tambah Pelanggan Baru</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nomor HP (Akan jadi Username Login)</label>
                        <input type="text" name="no_hp" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password Login</label>
                        <input type="text" name="password" class="form-control" placeholder="Contoh: 123456" required>
                    </div>
                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-success w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Pelanggan</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
                        while ($data = mysqli_fetch_array($sql)) {
                            echo "<tr>
                                <td>" . $no++ . "</td>
                                <td>$data[nama]</td>
                                <td>$data[no_hp]</td>
                                <td>$data[alamat]</td>
                                <td>
                                    <a href='edit_pelanggan.php?id=$data[id_pelanggan]' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='pelanggan.php?hapus=$data[id_pelanggan]' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php include 'footer.php'; ?>
</div>