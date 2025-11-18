<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f3f4f6;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-card {
      width: 400px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }
    .login-card h3 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }
    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
    }
    .btn-primary {
      width: 100%;
    }
    .text-small {
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3>Admin Login</h3>

    {{--  login route --}}
     <form action="{{ route('admins.login.submit') }}" method="POST"> 
      @csrf
      {{-- Email --}}
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input 
          type="email" 
          class="form-control @error('email') is-invalid @enderror" 
          id="email" 
          name="email" 
          value="{{ old('email') }}" 
          required 
          autofocus
        >
        @error('email')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Password --}}
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input 
          type="password" 
          class="form-control @error('password') is-invalid @enderror" 
          id="password" 
          name="password" 
          required
        >
        @error('password')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      {{-- Remember Me --}}
      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label text-small" for="remember">Remember me</label>
      </div>

      {{-- Submit --}}
      <button type="submit" class="btn btn-primary">Login</button>
    </form>

    {{-- Forgot password link --}}
    <div class="text-center mt-3">
      Forgot password?
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
