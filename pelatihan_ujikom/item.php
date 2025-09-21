<?php
include "koneksi.php";

// Tambah Data
if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO item (nama_item, uom, harga_beli, harga_jual) VALUES 
        ('{$_POST['nama_item']}','{$_POST['uom']}','{$_POST['harga_beli']}','{$_POST['harga_jual']}')")
        or die(mysqli_error($conn));
    header("Location: item.php");
    exit;
}

// Hapus Data
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM item WHERE id_item='{$_GET['hapus']}'") 
        or die(mysqli_error($conn));
    header("Location: item.php");
    exit;
}

// Update Data
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE item SET 
        nama_item='{$_POST['nama_item']}',
        uom='{$_POST['uom']}',
        harga_beli='{$_POST['harga_beli']}',
        harga_jual='{$_POST['harga_jual']}'
        WHERE id_item='{$_POST['id']}'") 
        or die(mysqli_error($conn));
    header("Location: item.php");
    exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
    $editData = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM item WHERE id_item={$_GET['edit']}")
    );
}

// Ambil semua data untuk tabel
$data = mysqli_query($conn, "SELECT * FROM item") or die(mysqli_error($conn));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Item</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Data Item</h2>

    <!-- Form Tambah / Edit -->
    <form method="POST" class="row g-2 mb-3">
        <input type="hidden" name="id" value="<?= $editData['id_item'] ?? ''; ?>">

        <div class="col-md-3">
            <input type="text" name="nama_item" class="form-control" placeholder="Nama Item"
                value="<?= $editData['nama_item'] ?? ''; ?>" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="uom" class="form-control" placeholder="uom/stok"
                value="<?= $editData['uom'] ?? ''; ?>" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="harga_beli" class="form-control" placeholder="Harga Beli"
                value="<?= $editData['harga_beli'] ?? ''; ?>" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="harga_jual" class="form-control" placeholder="Harga Jual"
                value="<?= $editData['harga_jual'] ?? ''; ?>" required>
        </div>
        <div class="col-md-3">
            <?php if ($editData) { ?>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="item.php" class="btn btn-secondary">Batal</a>
            <?php } else { ?>
                <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
            <?php } ?>
        </div>
    </form>

    <!-- Tabel Data -->
    <table class="table table-bordered table-striped">
        <tr>
            <th>ID Item</th>
            <th>Nama Item</th>
            <th>Uom/Stok</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Aksi</th>
        </tr>
        <?php if (mysqli_num_rows($data) > 0) { ?>
            <?php while($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $row['id_item']; ?></td>
                <td><?= $row['nama_item']; ?></td>
                <td><?= $row['uom']; ?></td>
                <td><?= $row['harga_beli']; ?></td>
                <td><?= $row['harga_jual']; ?></td>
                <td>
                    <a href="item.php?edit=<?= $row['id_item']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="item.php?hapus=<?= $row['id_item']; ?>" 
                       onclick="return confirm('Yakin hapus data ini?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td colspan="6" class="text-center">Belum ada data item</td></tr>
        <?php } ?>
    </table>
    <a href="dashboard.php" class="btn">kembali</button>
</body>
</html>