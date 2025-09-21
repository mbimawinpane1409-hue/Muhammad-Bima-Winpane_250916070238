<?php
include "koneksi.php";

if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $level = trim($_POST['level']);

    // Validasi input tidak boleh kosong
    if ($nama == "" || $username == "" || $password == "" || $level == "") {
        echo "<script>alert('Semua kolom harus diisi!'); window.location='petugas.php';</script>";
    } else {
        $pass = md5($password);
        mysqli_query($conn, "INSERT INTO petugas (nama_user,username,password,level) VALUES 
            ('$nama','$username','$pass','$level')");
        header("Location: petugas.php");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM petugas WHERE id_user='$_GET[hapus]'");
    header("Location: petugas.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM petugas");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Petugas</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
<h2>Data Petugas</h2>
<form method="POST" class="row g-2">
  <div class="col-md-2"><input type="text" name="nama" class="form-control" placeholder="Nama" required></div>
  <div class="col-md-2"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
  <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
  <div class="col-md-2">
    <select name="level" class="form-control" required>
      <option value="">-- Pilih Level --</option>
      <option value="petugas">Petugas</option>
      <option value="manager">Manager</option>
      <option value="admin">Admin</option>
    </select>
  </div>
  <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-success">Tambah</button></div>
</form>

<table class="table table-bordered mt-3">
<tr><th>Nama</th><th>Username</th><th>Level</th><th>Aksi</th></tr>
<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
  <td><?= $row['nama_user']; ?></td>
  <td><?= $row['username']; ?></td>
  <td><?= $row['level']; ?></td>
  <td><a href="?hapus=<?= $row['id_user']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a></td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</body>
</html>