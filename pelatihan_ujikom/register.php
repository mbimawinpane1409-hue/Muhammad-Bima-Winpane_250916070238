<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']); // bisa diganti password_hash untuk lebih aman
    $level    = $_POST['level'];

    // cek username sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM petugas WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location='register.php';</script>";
    } else {
        $query = "INSERT INTO petugas (username, password, level) 
          VALUES ('$username', '$password', '$level')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Registrasi gagal!'); window.location='register.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Registrasi Petugas / Manager</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-body">
          <h4 class="text-center">Registrasi Akun</h4>
          <form method="POST">
            <div class="mb-3">
              <label>Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Level</label>
              <select name="level" class="form-control" required>
                <option value="">-- Pilih Level --</option>
                <option value="petugas">Petugas</option>
                <option value="manager">Manager</option>
              </select>
            </div>
            <button type="submit" name="register" class="btn btn-success w-100">Daftar</button>
          </form>
          <p class="mt-3 text-center">
            Sudah punya akun? <a href="index.php">Login di sini</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>