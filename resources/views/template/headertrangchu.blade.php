<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyStore</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 999;
      background-color: #b4e8d2ff;
      padding: 12px 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
      transition: all 0.3s ease;
    }

    body {
      padding-top: 90px;
    }

    .navbar .nav-link {
      color: #333;
      font-weight: 500;
      margin: 0 6px;
      padding-bottom: 6px;
      transition: color 0.25s ease, border-bottom 0.25s ease;
    }

    .navbar .nav-link:hover {
      color: #e64d85;
    }

    .navbar .nav-link.active {
      color: #e64d85;
      font-weight: 600;
      border-bottom: 2px solid #e64d85;
    }

    .navbar-brand img {
      height: 55px;
      object-fit: contain;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/home') }}">
      <img src="{{ asset('img/logo.png') }}" alt="MyStore Logo">
    </a>

    <form class="d-flex ms-3 me-auto align-items-center" action="{{ url('/san-pham') }}" method="GET" style="max-width:420px; width:35%;">
      <input class="form-control form-control-sm rounded-pill" type="search" name="search"
             placeholder="Tìm sản phẩm..." aria-label="Tìm">
      <button class="btn btn-outline-secondary btn-sm ms-2 rounded-pill" type="submit">
        <i class="bi bi-search"></i>
      </button>
    </form>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarUser">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarUser">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link {{ Request::is('home') ? 'active' : '' }}"
             href="{{ url('/home') }}">
             Trang chủ
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::is('san-pham') ? 'active' : '' }}"
             href="{{ url('/san-pham') }}">
             Sản phẩm
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::is('gioi-thieu') ? 'active' : '' }}"
             href="{{ url('/gioi-thieu') }}">
             Giới thiệu
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::is('lien-he') ? 'active' : '' }}"
             href="{{ url('/lien-he') }}">
             Liên hệ
          </a>
        </li>

        {{-- MENU ĐƠN HÀNG --}}
        @if(session()->has('user'))
        <li class="nav-item">
          <a class="nav-link {{ Request::is('don-hang*') ? 'active' : '' }}"
             href="{{ url('/don-hang') }}">
             Đơn hàng
          </a>
        </li>
        @endif

        {{-- GIỎ HÀNG --}}
        <li class="nav-item ms-3 position-relative">
          <a href="{{ url('/gio-hang') }}" class="nav-link position-relative">
            <i class="bi bi-cart3 fs-4"></i>

            @php
              $cartQty = session('cart')
                ? array_sum(array_column(session('cart'), 'quantity'))
                : 0;
            @endphp

            @if($cartQty > 0)
            <span class="position-absolute top-0 start-100 translate-middle
                         badge rounded-pill bg-danger">
              {{ $cartQty }}
            </span>
            @endif
          </a>
        </li>

        {{-- USER --}}
        @if(session()->has('user'))
          <li class="nav-item ms-3">
            <span class="nav-link">
              <i class="bi bi-person-circle"></i>
              {{ session('user')['username'] }}
            </span>
          </li>
          <li class="nav-item ms-2">
            <a href="{{ url('/admin/thoat') }}"
               class="btn btn-outline-danger btn-sm">
               Thoát
            </a>
          </li>
        @else
          <li class="nav-item ms-3">
            <a href="{{ url('/admin/dang-nhap') }}"
               class="btn btn-primary btn-sm">
              <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
            </a>
          </li>
        @endif

      </ul>
    </div>
  </div>
</nav>
