<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập | Trang quản trị Thảo Hương</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #f8f9fa;
    }

    .login-card {
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(160, 99, 245, 0.2);
      width: 380px;
      padding: 40px 30px;
      text-align: center;
    }

    .login-card h3 {
      color: #6a0dad;
      font-weight: 600;
      margin-bottom: 25px;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #cdb4db;
    }

    .form-control:focus {
      box-shadow: 0 0 0 0.2rem rgba(160, 99, 245, 0.2);
      border-color: #a364d9;
    }

    .btn-login {
      background-color: #a364d9;
      border: none;
      color: white;
      font-weight: 500;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-login:hover {
      background-color: #8b48c6;
    }

    .register-link {
      margin-top: 15px;
      font-size: 0.9rem;
    }

    .register-link a {
      color: #6a0dad;
      text-decoration: none;
      font-weight: 500;
    }

    .register-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3>Đăng nhập</h3>

    {{-- Hiển thị thông báo lỗi --}}
    @if (session('error'))
      <div class="alert alert-danger text-start">
        {{ session('error') }}
      </div>
    @endif

    @if (session('success'))
      <div class="alert alert-success text-start">
        {{ session('success') }}
      </div>
    @endif

    {{-- Hiển thị lỗi validate --}}
    @if ($errors->any())
      <div class="alert alert-danger text-start">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ url('/admin/xu-ly-dang-nhap') }}" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label for="username" class="form-label">Tên đăng nhập</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Nhập tên đăng nhập" required>
      </div>

      <div class="mb-3 text-start">
        <label for="pswd" class="form-label">Mật khẩu</label>
        <input type="password" id="pswd" name="pswd" class="form-control" placeholder="Nhập mật khẩu" required>
      </div>

      <button type="submit" class="btn btn-login w-100 py-2 mt-3">Đăng nhập</button>
    </form>

    <div class="register-link">
      <p>Chưa có tài khoản? <a href="{{ url('/admin/register') }}">Đăng ký</a></p>
    </div>
  </div>

</body>
</html>
