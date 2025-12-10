<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username']; // Bisa Username Admin atau No HP Pelanggan
    $password = $_POST['password'];

    // 1. CEK KE TABEL USER (ADMIN / KASIR)
    $q_admin = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    
    if (mysqli_num_rows($q_admin) > 0) {
        $data = mysqli_fetch_assoc($q_admin);
        if ($password == $data['password']) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role']; 
            $_SESSION['id_user'] = $data['id_user'];
            header("location: index.php"); // Masuk ke Dashboard Utama
            exit;
        }
    } 
    
    // 2. JIKA BUKAN ADMIN, CEK KE TABEL PELANGGAN
    $q_cust = mysqli_query($conn, "SELECT * FROM pelanggan WHERE no_hp='$username'");
    
    if (mysqli_num_rows($q_cust) > 0) {
        $data = mysqli_fetch_assoc($q_cust);
        if ($password == $data['password']) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $data['nama'];
            $_SESSION['role'] = 'pelanggan'; // Role khusus pelanggan
            $_SESSION['id_pelanggan'] = $data['id_pelanggan']; // Simpan ID untuk filter data
            header("location: dashboard_pelanggan.php"); // Masuk ke Dashboard Khusus Pelanggan
            exit;
        }
    }

    $error = "Username/No HP atau Password salah!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - LaundryCrafty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #e9ecef; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-login { width: 400px; }
    </style>
</head>
<body>
    <div class="card card-login shadow">
        <div class="card-body">
            <h3 class="text-center mb-4">Login System</h3>
            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label>Username / No. HP</label>
                    <input type="text" name="username" class="form-control" placeholder="Admin atau No HP Pelanggan" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
            </form>
        </div>
    <?php include 'footer.php'; // Jika punya footer, kalau tidak hapus saja ?>
    </div>
</body>
</html>