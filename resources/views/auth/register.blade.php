<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NCIP Sign Up</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="page-background">
    <div class="signup-card">

      <!-- LEFT PANEL -->
      <div class="left-panel">
        <img src="{{ asset('images/ncip logo.png') }}" alt="NCIP Logo" class="logo-image" />
      </div>

      <!-- RIGHT PANEL -->
      <div class="right-panel">
        <h2>Sign Up</h2>

        <!-- 🔔 Flash Messages -->
        @if(session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger">
            {{ session('error') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="signup-form">
          @csrf

          <!-- First and Last name -->
          <div class="row">
            <div class="form-group">
              <label for="first_name">First name</label>
              <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" required>
            </div>
            <div class="form-group">
              <label for="last_name">Last name</label>
              <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" required>
            </div>
          </div>

          <!-- Email -->
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
          </div>

          <!-- Address -->
          <div class="form-group">
            <label for="address">Address</label>
            <input type="text" id="address" name="address" placeholder="Enter your address" required>
          </div>

          <!-- Indigenous Group / Tribe + Contact -->
          <div class="row">
            <div class="form-group">
              <label for="tribe">Indigenous Group/Tribe</label>
              <input type="text" id="tribe" name="tribe" placeholder="Enter your IP group" required>
            </div>
            <div class="form-group">
              <label for="contact">Phone Number</label>
              <input type="text" id="contact" name="contact" placeholder="Enter your number" required>
            </div>
          </div>

          <!-- Elder / Chieftain / Leader -->
          <div class="form-group">
            <label for="leader">Elder/Chieftain/Leader</label>
            <input type="text" id="leader" name="leader" placeholder="Enter your Elder/Chieftain/Leader" required>
          </div>

          <!-- Password -->
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
          </div>

          <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" required>
          </div>

          <!-- Submit Button -->
          <button type="submit">Sign Up</button>

          <!-- Link to Login -->
          <p class="login-text">
            Already have an Account? <a href="{{ route('login') }}">Login</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
