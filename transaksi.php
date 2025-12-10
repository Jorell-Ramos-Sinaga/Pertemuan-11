<?php
session_start(); // Jangan lupa session start
include 'koneksi.php';
include 'header.php';

// --- LOGIKA SIMPAN DATA ---
if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_layanan   = $_POST['id_layanan'];
    $tgl_masuk    = date('Y-m-d');
    $tgl_selesai  = $_POST['tgl_selesai'];
    $berat        = $_POST['berat'];
    
    // Ambil harga layanan
    $qry_layanan = mysqli_query($conn, "SELECT harga_per_kg FROM layanan WHERE id_layanan = '$id_layanan'");
    $dt_layanan  = mysqli_fetch_array($qry_layanan);
    $total_harga = $dt_layanan['harga_per_kg'] * $berat;

    $query = "INSERT INTO transaksi (id_pelanggan, id_layanan, tanggal_masuk, tanggal_selesai, berat, total_harga, status) 
              VALUES ('$id_pelanggan', '$id_layanan', '$tgl_masuk', '$tgl_selesai', '$berat', '$total_harga', 'Proses')";
    
    if(mysqli_query($conn, $query)){
        echo "<div class='alert alert-success'>Transaksi Berhasil Disimpan!</div>";
    }
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">Input Transaksi Baru</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Pelanggan</label>
                        <select name="id_pelanggan" class="form-control" required>
                            <option value="">Pilih Pelanggan</option>
                            <?php
                            $sql = mysqli_query($conn, "SELECT * FROM pelanggan");
                            while($data = mysqli_fetch_array($sql)){
                                echo "<option value='$data[id_pelanggan]'>$data[nama]</option>";
                            }
                            ?>
                        </select>
                        <small><a href="pelanggan.php">Tambah Pelanggan Baru</a></small>
                    </div>

                    <div class="mb-3">
                        <label>Jenis Layanan</label>
                        <select name="id_layanan" id="id_layanan" class="form-control" required onchange="hitungTotal()">
                            <option value="" data-harga="0">Pilih Layanan</option>
                            <?php
                            $sql = mysqli_query($conn, "SELECT * FROM layanan");
                            while($data = mysqli_fetch_array($sql)){
                                echo "<option value='$data[id_layanan]' data-harga='$data[harga_per_kg]'>$data[nama_layanan] (Rp $data[harga_per_kg]/kg)</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Berat (Kg)</label>
                        <input type="number" step="0.1" name="berat" id="berat" class="form-control" required oninput="hitungTotal()">
                    </div>

                    <div class="mb-3">
                        <label>Estimasi Selesai</label>
                        <input type="date" name="tgl_selesai" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <h4>Total: Rp <span id="total_display">0</span></h4>
                    </div>

                    <button type="submit" name="simpan" class="btn btn-success w-100">Simpan Transaksi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">Semua Riwayat Transaksi</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Tampilkan SEMUA data (tanpa LIMIT)
                            $query = "SELECT t.*, p.nama, l.nama_layanan 
                                      FROM transaksi t 
                                      JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                                      JOIN layanan l ON t.id_layanan = l.id_layanan
                                      ORDER BY t.id_transaksi DESC";
                            
                            $result = mysqli_query($conn, $query);
                            
                            while($row = mysqli_fetch_assoc($result)){
                                $badge = ($row['status'] == 'Selesai') ? 'success' : (($row['status'] == 'Diambil') ? 'info' : 'warning');
                                echo "<tr>
                                    <td>" . $no++ . "</td> <td>".date('d/m/Y', strtotime($row['tanggal_masuk']))."</td>
                                    <td>$row[nama]</td>
                                    <td>$row[nama_layanan] ($row[berat] kg)</td>
                                    <td><span class='badge bg-$badge'>$row[status]</span></td>
                                    <td>
                                        <a href='update_status.php?id=$row[id_transaksi]' class='btn btn-sm btn-primary'>Update</a>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function hitungTotal() {
    var layanan = document.getElementById('id_layanan');
    var harga = layanan.options[layanan.selectedIndex].getAttribute('data-harga');
    var berat = document.getElementById('berat').value;
    var total = harga * berat;
    document.getElementById('total_display').innerText = total.toLocaleString('id-ID');
}
</script>

<?php include 'footer.php'; // Jika punya footer, kalau tidak hapus saja ?>
</div>
</body>
</html>