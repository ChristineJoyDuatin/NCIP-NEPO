<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NCIP Login</title>
<link rel="icon" href="{{ asset('images/ncip_logo.jpg') }}" type="image/jpeg">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet"/>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: #ffffff;
    }

    .login-card {
      display: flex;
      width: 100%;
      max-width: 900px;
      background: white;
      border-radius: 5px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    /* LEFT PANEL */
    .left-panel {
      flex: 1;
      position: relative;
      overflow: hidden;
      min-height: 400px;
    }

    .left-panel img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: blur(4px);
      transform: scale(1.05);
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1;
    }

     .overlay-text {
      position: absolute;
      top: 20px; 
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      color: #fff;
      font-size: clamp(14px, 2vw, 18px); 
      font-weight: 600;
      text-align: center;
      line-height: 1.3;
      letter-spacing: 1px;
      text-transform: uppercase;
      text-shadow: 0 2px 5px rgba(0,0,0,0.7), 
                  0 0 10px rgba(0,0,0,0.5);
      padding: 6px 14px;
      border-radius: 6px;
      background: rgba(27, 59, 24, 0.3); 
    }

    @media (max-width: 768px) {
      .overlay-text {
        font-size: clamp(18px, 4vw, 26px);
        top: 10px;
        padding: 6px 12px;
      }
    }

    @media (max-width: 480px) {
      .overlay-text {
        font-size: clamp(16px, 5vw, 22px);
        top: 8px;
        padding: 4px 10px;
      }
    }

    /* RIGHT PANEL */
    .right-panel {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .logo {
      width: 80px;
      height: auto;
      margin-bottom: 20px;
    }

    .right-panel h2 {
      text-align: center;
      color: #333;
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 30px;
      line-height: 1.4;
    }

    .login-form {
      width: 100%;
      max-width: 350px;
    }

    .input-group {
      position: relative;
      margin-bottom: 20px;
    }

    .input-group input {
      width: 100%;
      padding: 14px 45px 14px 15px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 15px;
      font-family: 'Inter', sans-serif;
    }

    .input-group .icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      cursor: pointer;
    }

    .error {
      background: #fee;
      color: #c33;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .remember-me {
      margin-bottom: 15px;
    }

    .remember-me label {
      display: flex;
      align-items: center;
      font-size: 14px;
      color: #666;
      cursor: pointer;
    }

    .remember-me input[type="checkbox"] {
      margin-right: 8px;
      cursor: pointer;
    }

    .forgot {
      display: inline-block;
      text-decoration: none;
      font-size: 14px;
      margin-bottom: 25px;
    }

    .forgot:hover {
      text-decoration: underline;
    }

    button[type="submit"] {
      width: 100%;
      padding: 14px;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #3E7B27, #2c5530);
    }

    button[type="submit"]:hover {
      background: linear-gradient(135deg, #2c5530, #1a3d1f);
    }

    .signup-text {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #333;
    }

    .signup-text a {
      text-decoration: none;
      font-weight: 600;
      color: #222
    }

    .signup-text a:hover {
      text-decoration: underline;
    }
    
    /* remove icon eye while typing */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear,
    input[type="password"]::-webkit-credentials-auto-fill-button,
    input[type="password"]::-webkit-textfield-decoration-container,
    input[type="password"]::-webkit-inner-spin-button,
    input[type="password"]::-webkit-outer-spin-button {
      display: none !important;
    }

    /*generic fix */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
      display: none;
      width: 0;
      height: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .login-card { flex-direction: column; }
      .left-panel { min-height: 250px; }
      .overlay-text { font-size: clamp(18px, 4vw, 26px); }
    }

    @media (max-width: 480px) {
      .left-panel { min-height: 200px; }
      .overlay-text { font-size: clamp(16px, 5vw, 22px); padding:0 10px; }
      .right-panel { padding: 20px; }
      .logo { width: 60px; }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <!-- LEFT PANEL -->
    <div class="left-panel">
      <img src="{{ asset('images/Banner_04-scaled.jpg') }}" alt="Background">
      <div class="overlay-text">NCIP Nueva Ecija Provincial Office </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <img src="{{ asset('images/ncip logo.png') }}" alt="NCIP Logo" class="logo">
      <h2>NATIONAL COMMISSION ON<br/>INDIGENOUS PEOPLE</h2>

      <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
        <div class="input-group">
          <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus />
          <span class="icon"><i class="fas fa-envelope"></i></span>
        </div>
        <div class="input-group">
          <input type="password" name="password" id="password" placeholder="Password" required />
          <span class="icon" onclick="togglePassword()">
            <i id="eye-icon" class="fas fa-eye"></i>
          </span>
        </div>
        @if ($errors->any())
        <div class="error">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
        @endif
        <a href="{{ route('password.request') }}" class="forgot">Forgot password?</a>
        <button type="submit">Login</button>
        <p class="signup-text">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
      </form>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eye-icon');
      if(passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
      } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
      }
    }
  </script>
</body>
</html>
