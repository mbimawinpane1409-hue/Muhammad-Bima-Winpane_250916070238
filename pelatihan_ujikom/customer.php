<?php
include "koneksi.php";

// Tambah Data
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO customer (id_customer,nama_customer,alamat,telp,email) VALUES 
        ('$_POST[id_customer]','$_POST[nama]','$_POST[alamat]','$_POST[telp]','$_POST[email]')");
    header("Location: customer.php");
    exit;
}

// Hapus Data
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM customer WHERE id_customer='$_GET[hapus]'");
    header("Location: customer.php");
    exit;
}

// Update Data
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE customer SET 
        id_customer='$_POST[id_customer]', 
        nama_customer='$_POST[nama]',
        alamat='$_POST[alamat]',
        telp='$_POST[telp]',
        email='$_POST[email]'
        WHERE id_customer='$_POST[id]'");
    header("Location: customer.php");
    exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customer WHERE id_customer=$id"));
}

// Ambil semua data untuk ditampilkan
$data = mysqli_query($conn, "SELECT * FROM customer");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Customer</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Data Customer</h2>

    <!-- Form Tambah / Edit -->
    <form method="POST" class="row g-2 mb-3">
        <input type="hidden" name="id" value="<?= $editData['id_customer'] ?? ''; ?>">
        <div class="col-md-2">
            <input type="text" name="id_customer" class="form-control" placeholder="id_customer"
                value="<?= $editData['id_customer'] ?? ''; ?>" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="nama" class="form-control" placeholder="Nama"
                value="<?= $editData['nama_customer'] ?? ''; ?>" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="alamat" class="form-control" placeholder="Alamat"
                value="<?= $editData['alamat'] ?? ''; ?>">
        </div>
        <div class="col-md-2">
            <input type="text" name="telp" class="form-control" placeholder="Telp"
                value="<?= $editData['telp'] ?? ''; ?>">
        </div>
        <div class="col-md-2">
            <input type="email" name="email" class="form-control" placeholder="Email"
                value="<?= $editData['email'] ?? ''; ?>">
        </div>
        <div class="col-md-2">
            <?php if ($editData) { ?>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="customer.php" class="btn btn-secondary">Batal</a>
            <?php } else { ?>
                <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
            <?php } ?>
        </div>
    </form>

    <!-- Tabel Data -->
    <table class="table table-bordered table-striped">
        <tr>
            <th>id_customer</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telp</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $row['id_customer']; ?></td>
            <td><?= $row['nama_customer']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['telp']; ?></td>
            <td><?= $row['email']; ?></td>
            <td>
                <a href="customer.php?edit=<?= $row['id_customer']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="customer.php?hapus=<?= $row['id_customer']; ?>" 
                   onclick="return confirm('Yakin hapus data ini?')" 
                   class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <a href="dashboard.php" class="btn">kembali</button>
</body>
</html>