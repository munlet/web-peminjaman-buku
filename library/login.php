<?php
require 'config.php';

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === ''){
        $errors[] = 'Username dan password wajib diisi.';
    } else {
        $stmt = pdo()->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if($admin && password_verify($password, $admin['password'])){
            $_SESSION['admin'] = $admin['username'];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Username atau password salah.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Perpustakaan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 1rem;
      position: relative;
      overflow: hidden;
    }
    
    body::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      animation: rotate 30s linear infinite;
    }
    
    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    
    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 480px;
      animation: slideUp 0.6s ease;
    }
    
    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .login-card {
      background: rgba(255, 255, 255, 0.98);
      border-radius: 25px;
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
      overflow: hidden;
    }
    
    .login-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 3rem 2rem;
      text-align: center;
      color: white;
      position: relative;
    }
    
    .login-icon {
      width: 90px;
      height: 90px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.5rem;
      backdrop-filter: blur(10px);
      animation: float 3s ease-in-out infinite;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }
    
    .login-icon i {
      font-size: 3rem;
      filter: drop-shadow(0 4px 10px rgba(0,0,0,0.2));
    }
    
    .login-title {
      font-size: 2rem;
      font-weight: 800;
      margin: 0 0 0.5rem 0;
      text-shadow: 0 3px 15px rgba(0, 0, 0, 0.2);
      letter-spacing: 0.5px;
    }
    
    .login-subtitle {
      font-size: 1rem;
      opacity: 0.95;
      margin: 0;
      font-weight: 400;
    }
    
    .login-body {
      padding: 2.5rem;
    }
    
    .alert-custom {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      color: white;
      border: none;
      border-radius: 15px;
      padding: 1.2rem 1.5rem;
      margin-bottom: 2rem;
      box-shadow: 0 6px 20px rgba(255, 107, 107, 0.3);
      animation: shake 0.5s;
    }
    
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-8px); }
      75% { transform: translateX(8px); }
    }
    
    .alert-custom-header {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    
    .alert-custom-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding-left: 2rem;
    }
    
    .form-group {
      margin-bottom: 1.8rem;
    }
    
    .form-label {
      font-weight: 700;
      color: #333;
      margin-bottom: 0.7rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.95rem;
    }
    
    .form-label i {
      color: #667eea;
      font-size: 1rem;
    }
    
    .input-group-custom {
      position: relative;
    }
    
    .input-icon {
      position: absolute;
      left: 1.2rem;
      top: 50%;
      transform: translateY(-50%);
      color: #667eea;
      font-size: 1.1rem;
      z-index: 10;
    }
    
    .form-control {
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      padding: 1rem 1.2rem 1rem 3.2rem;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: white;
    }
    
    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.3rem rgba(102, 126, 234, 0.15);
      background: white;
      transform: translateY(-1px);
    }
    
    .password-toggle {
      position: absolute;
      right: 1.2rem;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      cursor: pointer;
      font-size: 1.1rem;
      z-index: 10;
      transition: all 0.3s ease;
    }
    
    .password-toggle:hover {
      color: #667eea;
    }
    
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      padding: 1.1rem 2rem;
      border-radius: 12px;
      color: white;
      font-weight: 700;
      font-size: 1.1rem;
      transition: all 0.3s ease;
      box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
      margin-top: 1rem;
      position: relative;
      overflow: hidden;
    }
    
    .btn-login::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }
    
    .btn-login:hover::before {
      width: 400px;
      height: 400px;
    }
    
    .btn-login:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 35px rgba(102, 126, 234, 0.6);
      color: white;
    }
    
    .btn-login:active {
      transform: translateY(-1px);
    }
    
    .login-footer {
      margin-top: 2rem;
      padding-top: 2rem;
      border-top: 2px solid #f0f0f0;
    }
    
    .info-box {
      background: linear-gradient(135deg, #e3f2fd 0%, #e8eaf6 100%);
      border-left: 4px solid #667eea;
      padding: 1rem 1.2rem;
      border-radius: 10px;
      display: flex;
      gap: 0.8rem;
      align-items: start;
    }
    
    .info-box i {
      color: #667eea;
      font-size: 1.2rem;
      margin-top: 0.1rem;
    }
    
    .info-box-content {
      flex: 1;
    }
    
    .info-box-title {
      font-weight: 700;
      color: #667eea;
      font-size: 0.85rem;
      margin-bottom: 0.3rem;
    }
    
    .info-box-text {
      color: #666;
      font-size: 0.8rem;
      margin: 0;
      line-height: 1.4;
    }
    
    .remember-me {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-top: 1rem;
    }
    
    .remember-me input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: #667eea;
    }
    
    .remember-me label {
      margin: 0;
      font-size: 0.9rem;
      color: #666;
      cursor: pointer;
      user-select: none;
    }
    
    @media (max-width: 576px) {
      .login-header {
        padding: 2.5rem 1.5rem;
      }
      
      .login-body {
        padding: 2rem 1.5rem;
      }
      
      .login-title {
        font-size: 1.6rem;
      }
      
      .login-icon {
        width: 75px;
        height: 75px;
      }
      
      .login-icon i {
        font-size: 2.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <div class="login-icon">
          <i class="fas fa-book-reader"></i>
        </div>
        <h1 class="login-title">Perpustakaan</h1>
        <p class="login-subtitle">Sistem Manajemen Perpustakaan Digital</p>
      </div>
      
      <div class="login-body">
        <?php if($errors): ?>
          <div class="alert-custom">
            <div class="alert-custom-header">
              <i class="fas fa-exclamation-circle"></i>
              Login Gagal!
            </div>
            <?php foreach($errors as $e): ?>
              <div class="alert-custom-item">
                <i class="fas fa-times-circle"></i>
                <?= $e ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        
        <form method="post" novalidate>
          <div class="form-group">
            <label class="form-label">
              <i class="fas fa-user"></i>
              Username
            </label>
            <div class="input-group-custom">
              <i class="fas fa-user input-icon"></i>
              <input name="username" class="form-control" placeholder="Masukkan username" required autofocus value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">
              <i class="fas fa-lock"></i>
              Password
            </label>
            <div class="input-group-custom">
              <i class="fas fa-lock input-icon"></i>
              <input name="password" type="password" id="passwordInput" class="form-control" placeholder="Masukkan password" required>
              <i class="fas fa-eye password-toggle" id="togglePassword"></i>
            </div>
          </div>
          
          <div class="remember-me">
            <input type="checkbox" id="rememberMe">
            <label for="rememberMe">Ingat saya</label>
          </div>
          
          <button class="btn-login" type="submit">
            <i class="fas fa-sign-in-alt"></i> Masuk ke Dashboard
          </button>
        </form>
        
        <div class="login-footer">
          <div class="info-box">
            <i class="fas fa-info-circle"></i>
            <div class="info-box-content">
              <div class="info-box-title">Admin Default</div>
              <div class="info-box-text">
                Username: <strong>admin</strong> | Password: <strong>admin123</strong><br>
                <small style="color: #f57c00;">⚠️ Harap ubah setelah login pertama kali</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Password toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');
    
    togglePassword.addEventListener('click', function() {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });
    
    // Remember me functionality (optional)
    const rememberMe = document.getElementById('rememberMe');
    const usernameInput = document.querySelector('input[name="username"]');
    
    // Load saved username if exists
    if(localStorage.getItem('rememberedUsername')) {
      usernameInput.value = localStorage.getItem('rememberedUsername');
      rememberMe.checked = true;
    }
    
    // Save username on form submit
    document.querySelector('form').addEventListener('submit', function() {
      if(rememberMe.checked) {
        localStorage.setItem('rememberedUsername', usernameInput.value);
      } else {
        localStorage.removeItem('rememberedUsername');
      }
    });
  </script>
</body>
</html>