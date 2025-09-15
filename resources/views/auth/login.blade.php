<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NCIP Login</title>
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>
  <div class="page-background">
    <div class="login-card">

      <!-- LEFT PANEL -->
      <div class="left-panel">
        <img src="{{ asset('images/ncipbg.png') }}" alt="Background" class="background-image" />
      </div>

      <!-- RIGHT PANEL -->
      <div class="right-panel">
        <img src="{{ asset('images/ncip logo.png') }}" alt="NCIP Logo" class="logo">
        <h2>NATIONAL COMMISSION ON<br/>INDIGENOUS PEOPLE</h2>

        <form method="POST" action="{{ route('login') }}" class="login-form">
          @csrf

          <!-- EMAIL INPUT -->
          <div class="input-group">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus />
            <span class="icon"><i class="fas fa-envelope"></i></span>
          </div>

          <!-- PASSWORD INPUT -->
          <div class="input-group">
            <input type="password" name="password" id="password" placeholder="Password" required />
            <span class="icon" onclick="togglePassword()">
              <i id="eye-icon" class="fas fa-eye"></i>
            </span>
          </div>

          <!-- ERROR MESSAGES -->
          @if ($errors->any())
            <div class="error">
              @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
              @endforeach
            </div>
          @endif

          <!-- REMEMBER ME -->
          <div class="remember-me">
            <label>
              <input type="checkbox" name="remember" /> Remember me
            </label>
          </div>

          <!-- FORGOT PASSWORD LINK -->
          <a href="{{ route('password.request') }}" class="forgot">Forgot password?</a>

          <!-- LOGIN BUTTON -->
          <button type="submit">Login</button>

          <!-- SIGN UP LINK -->
          <p class="signup-text">
            Don’t have an account? 
            <a href="{{ route('register') }}">Sign Up</a>
          </p>
        </form>
      </div>
    </div>
  </div>

  <!-- Password Toggle Script -->
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eye-icon');
      if (passwordInput.type === "password") {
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
