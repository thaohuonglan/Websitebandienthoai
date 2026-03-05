<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký | Trang quản trị Thảo Hương</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .register-card {
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(160, 99, 245, 0.2);
      width: 420px;
      padding: 40px 30px;
      text-align: center;
    }

    .register-card h3 {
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

    .btn-register {
      background-color: #a364d9;
      border: none;
      color: white;
      font-weight: 500;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-register:hover {
      background-color: #8b48c6;
    }

    .login-link {
      margin-top: 15px;
      font-size: 0.9rem;
    }

    .login-link a {
      color: #6a0dad;
      text-decoration: none;
      font-weight: 500;
    }

    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="register-card">
    <h3>Tạo tài khoản quản trị</h3>

    <form action="{{ url('/admin/xu-ly-dang-ky') }}" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label for="name" class="form-label">Họ và tên</label>
        <input type="text" id="name" name="name" class="form-control" placeholder="Nhập họ tên" required>
      </div>

      <div class="mb-3 text-start">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Nhập email" required>
      </div>

      <div class="mb-3 text-start">
        <label for="password" class="form-label">Mật khẩu</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
      </div>

      <div class="mb-3 text-start">
        <label for="confirm" class="form-label">Xác nhận mật khẩu</label>
        <input type="password" id="confirm" name="password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu" required>
      </div>

      <button type="submit" class="btn btn-register w-100 py-2 mt-3">Đăng ký</button>
    </form>

    <div class="login-link">
      <p>Đã có tài khoản? <a href="{{ url('/admin/login') }}">Đăng nhập</a></p>
    </div>
  </div>

</body>
</html>
