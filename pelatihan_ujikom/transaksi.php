<?php
include "koneksi.php";
session_start();

// set session id unik
$session_id = session_id();

// Tambah item ke keranjang (transactio_temp)
if (isset($_POST['tambah'])) {
    $id_transaction = $_POST['id_transaction'];
    $id_item = $_POST['id_item'];
    $quantity = $_POST['quantity'];
    $remark = $_POST['remark'];

    // ambil harga dari tabel item
    $item = mysqli_query($conn, "SELECT harga_jual FROM item WHERE id_item='$id_item'");
    $row = mysqli_fetch_assoc($item);
    $price = $row['harga_jual'];

    $amount = $quantity * $price;

    mysqli_query($conn, "INSERT INTO transactio_temp 
        (id_transaction, id_item, quantity, price, amount, session_id, remark)
        VALUES 
        ('$id_transaction', '$id_item', '$quantity', '$price', '$amount', '$session_id', '$remark')");
}

// Hapus item dari keranjang
if (isset($_GET['hapus'])) {
    $id_temp = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transactio_temp WHERE id_transaction='$id_temp' AND session_id='$session_id'");
    header("Location: transaksi.php");
    exit;
}

// Simpan transaksi ke tabel transaction & sales
if (isset($_POST['simpan'])) {
    $id_transaction = $_POST['id_transaction'];
    $id_customer = $_POST['id_customer'];

    // buat sales record
    mysqli_query($conn, "INSERT INTO sales (id_sales, id_customer, do_number, status) 
        VALUES (NULL, '$id_customer', 'DO-".time()."', 'pending')");
    $id_sales = mysqli_insert_id($conn);

    // ambil semua item dari temp
    $result = mysqli_query($conn, "SELECT * FROM transactio_temp WHERE session_id='$session_id'");
    while ($row = mysqli_fetch_assoc($result)) {
        mysqli_query($conn, "INSERT INTO transaction 
            (id_transaction, id_item, quantity, price, amount)
            VALUES 
            ('$id_transaction', '".$row['id_item']."', '".$row['quantity']."', '".$row['price']."', '".$row['amount']."')");
    }

    // kosongkan keranjang temp
    mysqli_query($conn, "DELETE FROM transactio_temp WHERE session_id='$session_id'");

    echo "<script>alert('Transaksi berhasil disimpan!');window.location='transaksi.php';</script>";
    exit;
}

// Data customer & item untuk dropdown
$customers = mysqli_query($conn, "SELECT * FROM customer");
$items = mysqli_query($conn, "SELECT * FROM item");

// Data keranjang sementara
$cart = mysqli_query($conn, "SELECT t.*, i.nama_item 
    FROM transactio_temp t
    JOIN item i ON t.id_item=i.id_item
    WHERE t.session_id='$session_id'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
<h2>Transaksi</h2>

<form method="POST" class="row g-2 mb-3">
    <div class="col-md-2">
        <select name="id_customer" class="form-control" required>
            <option value="">--Pilih Customer--</option>
            <?php while($c=mysqli_fetch_assoc($customers)){ ?>
                <option value="<?= $c['id_customer'] ?>"><?= $c['nama_customer'] ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col-md-2">
        <input type="text" name="id_transaction" class="form-control" placeholder="ID Transaksi" required>
    </div>
    <div class="col-md-2">
        <select name="id_item" class="form-control" required>
            <option value="">--Pilih Item--</option>
            <?php while($i=mysqli_fetch_assoc($items)){ ?>
                <option value="<?= $i['id_item'] ?>"><?= $i['nama_item'] ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col-md-2">
        <input type="number" name="quantity" class="form-control" placeholder="Jumlah" required>
    </div>
    <div class="col-md-2">
        <input type="text" name="remark" class="form-control" placeholder="Keterangan">
    </div>
    <div class="col-md-2">
        <button type="submit" name="tambah" class="btn btn-success">Tambah Item</button>
    </div>
</form>

<table class="table table-bordered">
    <tr>
        <th>Nama Item</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>
    <?php $grand=0; while($r=mysqli_fetch_assoc($cart)){ $grand += $r['amount']; ?>
    <tr>
        <td><?= $r['nama_item']; ?></td>
        <td><?= $r['quantity']; ?></td>
        <td><?= number_format($r['price']); ?></td>
        <td><?= number_format($r['amount']); ?></td>
        <td>
            <a href="transaksi.php?hapus=<?= $r['id_transaction']; ?>" class="btn btn-danger btn-sm">Hapus</a>
        </td>
    </tr>
    <?php } ?>
    <tr>
        <th colspan="3">Grand Total</th>
        <th colspan="2"><?= number_format($grand); ?></th>
    </tr>
</table>

<form method="POST">
    <input type="hidden" name="id_transaction" value="<?= time(); ?>">
    <input type="hidden" name="id_customer" value="">
    <button type="submit" name="simpan" class="btn btn-primary">Simpan Transaksi</button>
    <a href="download_transaksi.php" class="btn btn-warning">Download</a>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</form>

</body>
</html>