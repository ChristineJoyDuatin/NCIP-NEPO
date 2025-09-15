<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NCIP Sign Up</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">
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

        <!-- Flash Messages -->
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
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

        <form method="POST" action="{{ route('register') }}" class="signup-form" enctype="multipart/form-data">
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

          <!-- Province / Municipality / Barangay -->
          <div class="row">
            <div class="form-group">
              <label for="province_code">Province</label>
              <select id="province_code" name="province_code" required>
                <option disabled selected>Select Province</option>
              </select>
              <input type="hidden" name="province_name" id="province_name">
            </div>
            <div class="form-group">
              <label for="municipality_code">Municipality</label>
              <select id="municipality_code" name="municipality_code" required>
                <option disabled selected>Select Municipality</option>
              </select>
              <input type="hidden" name="municipality_name" id="municipality_name">
            </div>
            <div class="form-group">
              <label for="barangay_code">Barangay</label>
              <select id="barangay_code" name="barangay_code" required>
                <option disabled selected>Select Barangay</option>
              </select>
              <input type="hidden" name="barangay_name" id="barangay_name">
            </div>
          </div>

          <!-- Tribe & Contact -->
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

          <!-- Leader -->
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

          <!-- Birth Certificate Upload -->
          <div class="form-group">
            <label for="birth_certificate">Upload Birth Certificate</label>
            <input type="file" id="birth_certificate" name="birth_certificate" accept=".jpg,.jpeg,.png" required>
            <p id="file-preview"></p>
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

  <!-- JS for Province → Municipality → Barangay & File Preview -->
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      const provinceSelect = document.getElementById('province_code');
      const municipalitySelect = document.getElementById('municipality_code');
      const barangaySelect = document.getElementById('barangay_code');
      const fileInput = document.getElementById('birth_certificate');
      const filePreview = document.getElementById('file-preview');

      // Load locations JSON
      const provinces = (await (await fetch('/data/provinces.json')).json()).RECORDS;
      const municipalitiesData = (await (await fetch('/data/mun.json')).json()).RECORDS;
      const barangaysData = (await (await fetch('/data/brgy.json')).json()).RECORDS;

      // Populate provinces
      provinceSelect.innerHTML = '<option disabled selected>Select Province</option>';
      provinces.forEach(p => provinceSelect.innerHTML += `<option value="${p.provCode}">${p.provDesc}</option>`);

      provinceSelect.addEventListener('change', function() {
        document.getElementById('province_name').value = this.options[this.selectedIndex].text;
        const selectedProvCode = this.value;
        municipalitySelect.innerHTML = '<option disabled selected>Select Municipality</option>';
        barangaySelect.innerHTML = '<option disabled selected>Select Barangay</option>';
        municipalitiesData.filter(m => m.provCode === selectedProvCode)
                          .forEach(m => municipalitySelect.innerHTML += `<option value="${m.citymunCode}">${m.citymunDesc}</option>`);
      });

      municipalitySelect.addEventListener('change', function() {
        document.getElementById('municipality_name').value = this.options[this.selectedIndex].text;
        const selectedMunCode = this.value;
        barangaySelect.innerHTML = '<option disabled selected>Select Barangay</option>';
        barangaysData.filter(b => b.citymunCode === selectedMunCode)
                     .forEach(b => barangaySelect.innerHTML += `<option value="${b.brgyCode}">${b.brgyDesc}</option>`);
      });

      barangaySelect.addEventListener('change', function() {
        document.getElementById('barangay_name').value = this.options[this.selectedIndex].text;
      });

      // File preview
      fileInput.addEventListener('change', function() {
        filePreview.textContent = this.files.length > 0 ? `Selected file: ${this.files[0].name}` : '';
      });
    });
  </script>
</body>
</html>
