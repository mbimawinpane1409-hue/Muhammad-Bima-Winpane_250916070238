<?php
include "koneksi.php";

// Tambah Data
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO sales (id_customer, do_number, status) VALUES 
        ('$_POST[id_customer]','$_POST[do_number]','$_POST[status]')");
    header("Location: sales.php");
    exit;
}

// Hapus Data
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM sales WHERE id_sales='$_GET[hapus]'");
    header("Location: sales.php");
    exit;
}

// Update Data
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE sales SET 
        id_customer='$_POST[id_customer]',
        do_number='$_POST[do_number]',
        status='$_POST[status]'
        WHERE id_sales='$_POST[id]'");
    header("Location: sales.php");
    exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sales WHERE id_sales=$id"));
}

// Ambil semua data untuk ditampilkan
$data = mysqli_query($conn, "SELECT s.*, c.nama_customer 
                             FROM sales s 
                             LEFT JOIN customer c ON s.id_customer=c.id_customer");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Sales</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Data Sales</h2>

    <!-- Form Tambah / Edit -->
    <form method="POST" class="row g-2 mb-3">
        <input type="hidden" name="id" value="<?= $editData['id_sales'] ?? ''; ?>">

        <div class="col-md-3">
            <select name="id_customer" class="form-control" required>
                <option value="">-- Pilih Customer --</option>
                <?php
                $customers = mysqli_query($conn, "SELECT * FROM customer");
                while($c = mysqli_fetch_assoc($customers)) {
                    $selected = ($editData && $editData['id_customer'] == $c['id_customer']) ? "selected" : "";
                    echo "<option value='{$c['id_customer']}' $selected>{$c['nama_customer']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" name="do_number" class="form-control" placeholder="DO Number"
                value="<?= $editData['do_number'] ?? ''; ?>" required>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-control" required>
                <option value="Belum Lunas" <?= ($editData && $editData['status']=='Belum Lunas')?'selected':''; ?>>Belum Lunas</option>
                <option value="Lunas" <?= ($editData && $editData['status']=='Lunas')?'selected':''; ?>>Lunas</option>
            </select>
        </div>
        <div class="col-md-3">
            <?php if ($editData) { ?>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="sales.php" class="btn btn-secondary">Batal</a>
            <?php } else { ?>
                <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
            <?php } ?>
        </div>
    </form>

    <!-- Tabel Data -->
    <table class="table table-bordered table-striped">
        <tr>
            <th>ID Sales</th>
            <th>Customer</th>
            <th>DO Number</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php if (mysqli_num_rows($data) > 0) { ?>
            <?php while($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $row['id_sales']; ?></td>
                <td><?= $row['nama_customer']; ?></td>
                <td><?= $row['do_number']; ?></td>
                <td><?= $row['status']; ?></td>
                <td>
                    <a href="sales.php?edit=<?= $row['id_sales']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="sales.php?hapus=<?= $row['id_sales']; ?>" 
                       onclick="return confirm('Yakin hapus data ini?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td colspan="5" class="text-center">Belum ada data sales</td></tr>
        <?php } ?>
    </table>
    <a href="dashboard.php" class="btn">kembali</button>
</body>
</html>