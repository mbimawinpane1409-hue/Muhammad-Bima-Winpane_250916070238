<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Koperasi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background: #f4f6f9;
      font-family: Arial, sans-serif;
    }
    .sidebar {
      min-height: 100vh;
      width: 220px;
      background: #343a40;
      position: fixed;
      top: 0; left: 0;
      padding-top: 60px;
    }
    .sidebar a {
      color: #ddd;
      display: block;
      padding: 12px 20px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background: #495057;
      color: #fff;
    }
    .navbar {
      position: fixed;
      top: 0; left: 220px; right: 0;
      background: #007bff;
      color: white;
      padding: 12px 20px;
      z-index: 1000;
    }
    .content {
      margin-left: 220px;
      padding: 20px;
      padding-top: 80px; /* supaya tidak ketimpa navbar */
    }
    .card {
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center text-white">KOPERASI</h4>
    <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="customer.php"><i class="fa fa-users"></i> Customer</a>
    <a href="sales.php"><i class="fa fa-user-tie"></i> Sales</a>
    <a href="item.php"><i class="fa fa-box"></i> Item</a>
    <a href="transaksi.php"><i class="fa fa-shopping-cart"></i> Transaksi</a>
    <a href="petugas.php"><i class="fa fa-user-shield"></i> Petugas</a>
    <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Navbar -->
  <div class="navbar">
    <span>Selamat Datang, <b><?= $_SESSION['username']; ?></b></span>
  </div>

  <!-- Content -->
  <div class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang di aplikasi koperasi.</p>

    <!-- Card Statistik -->
    <div class="row mt-4">
      <div class="col-md-3">
        <div class="card text-center p-3">
          <i class="fa fa-users fa-2x text-primary"></i>
          <h5 class="mt-2">Customer</h5>
          <p>Total data customer</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <i class="fa fa-user-tie fa-2x text-success"></i>
          <h5 class="mt-2">Sales</h5>
          <p>Total data sales</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <i class="fa fa-box fa-2x text-warning"></i>
          <h5 class="mt-2">Item</h5>
          <p>Total barang</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <i class="fa fa-shopping-cart fa-2x text-danger"></i>
          <h5 class="mt-2">Transaksi</h5>
          <p>Total transaksi</p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>