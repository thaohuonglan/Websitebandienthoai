<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (icon chuẩn backend) -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body {
      background: #f4f6f9;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      width: 240px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background: #0d2b45;
      color: #fff;
      padding-top: 20px;
    }

    .sidebar h4 {
      color: #fff;
      text-align: center;
      font-weight: bold;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 14px 20px;
      color: #cfd8dc;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .sidebar a i {
      margin-right: 10px;
      width: 18px;
      text-align: center;
    }

    .sidebar a:hover {
      background: #123b5d;
      color: #fff;
    }

    .sidebar a.text-danger {
      color: #ffb3b3 !important;
    }

    /* ===== TOPBAR ===== */
    .topbar {
      height: 64px;
      background: #0d2b45;
      margin-left: 240px;
      display: flex;
      align-items: center;
      padding: 0 30px;
      color: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* ===== CONTENT ===== */
    .content {
      margin-left: 240px;
      margin-top: 64px;
      padding: 30px;
    }
  </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h4>Admin Panel</h4>

    <a href="/home">
        <i class="fa-solid fa-house"></i> Home
    </a>

    <a href="/admin/danh-sach-nguoi-dung">
        <i class="fa-solid fa-users"></i> Người dùng
    </a>

    <a href="/admin/danh-sach-san-pham">
        <i class="fa-solid fa-boxes-stacked"></i> Sản phẩm
    </a>

    <a href="/admin/danh-sach-danh-muc">
        <i class="fa-solid fa-folder-tree"></i> Danh mục
    </a>

    <a href="/admin/don-hang">
        <i class="fa-solid fa-file-invoice-dollar"></i> Đơn hàng
    </a>

    <hr style="border-color:#1f4b6e">

    @if(session()->has('user'))
        <a href="#">
            <i class="fa-solid fa-user"></i>
            {{ session('user')['username'] }}
        </a>

        <a href="/admin/thoat" class="text-danger">
            <i class="fa-solid fa-right-from-bracket"></i> Thoát
        </a>
    @else
        <a href="/admin/dang-nhap">
            <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
        </a>
    @endif
</div>

<!-- ===== TOPBAR ===== -->
<div class="topbar">
    <!-- ĐÃ BỎ CHỮ DASHBOARD -->
</div>

<!-- ===== CONTENT ===== -->
<div class="content">
