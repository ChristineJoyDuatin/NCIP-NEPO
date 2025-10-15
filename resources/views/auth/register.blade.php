<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no"/>
  <title>NCIP Sign Up</title>
    <link rel="icon" href="{{ asset('images/ncip_logo.jpg') }}" type="image/jpeg">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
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

    .signup-card {
      display: flex;
      width: 100%;
      max-width: 1100px;
      background: white;
      border-radius: 5px;
      overflow: hidden;
      border: 1px solid #e5e5e5;
      margin: 20px 0;
    }

    /* LEFT PANEL */
    .left-panel {
      flex: 0 0 400px;
      position: relative;
      overflow: hidden;
      min-height: 500px;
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

    /* RIGHT PANEL */
    .right-panel {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
      overflow-y: auto;
      max-height: 90vh;
    }

    .logo {
      width: 70px;
      height: auto;
      margin-bottom: 15px;
    }

    .right-panel h2 {
      text-align: center;
      color: #333;
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 25px;
      line-height: 1.4;
    }

    /* Alert Messages */
    .alert {
      width: 100%;
      max-width: 600px;
      padding: 12px 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-danger {
      background: #fee;
      color: #c33;
      border: 1px solid #f5c6cb;
    }

    .alert ul {
      margin: 0;
      padding-left: 20px;
    }

    .alert li {
      margin: 5px 0;
    }

    /* Form Styles */
    .signup-form {
      width: 100%;
      max-width: 600px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 15px;
    }

    .form-row.triple {
      grid-template-columns: 1fr 1fr 1fr;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      color: #333;
      font-size: 14px;
      font-weight: 500;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px 15px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      font-size: 15px;
      font-family: 'Inter', sans-serif;
      transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border: 2px solid #222;
    }

    .form-group select:disabled {
      background-color: #f5f5f5;
      cursor: not-allowed;
    }

    .password-wrapper {
      position: relative;
    }

    .password-wrapper input {
      padding-right: 45px;
    }

    .password-wrapper .toggle-icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      cursor: pointer;
      font-size: 16px;
    }

    .form-group input[type="file"] {
      padding: 10px;
      font-size: 14px;
    }

    #file-preview {
      margin-top: 8px;
      font-size: 13px;
      color: #059669;
    }

    /* Submit Button */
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
      margin-top: 10px;
      transition: background 0.3s;
    }

    button[type="submit"]:hover {
      background: linear-gradient(135deg, #2c5530, #1a3d1f);
    }

    .login-text {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #333;
    }

    .login-text a {
      text-decoration: none;
      font-weight: 600;
      color: #222;
    }

    .login-text a:hover {
      text-decoration: underline;
    }

    /* Modal Styles */
    #approvalModal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1000;
      align-items: center;
      justify-content: center;
    }

    .modal-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
      position: relative;
      background: white;
      padding: 35px;
      border-radius: 12px;
      max-width: 450px;
      width: 90%;
      text-align: center;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
      z-index: 1001;
    }

    .modal-content h3 {
      color: #333;
      font-size: 22px;
      margin-bottom: 15px;
      font-weight: 600;
    }

    .modal-content p {
      color: #666;
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 12px;
    }

    .modal-content button {
      margin-top: 20px;
      padding: 12px 30px;
      background: linear-gradient(135deg, #3E7B27, #2c5530);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      font-family: 'Inter', sans-serif;
    }

    .modal-content button:hover {
      background: linear-gradient(135deg, #2c5530, #1a3d1f);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      .signup-card {
        max-width: 900px;
      }

      .left-panel {
        flex: 0 0 350px;
      }

      .form-row.triple {
        grid-template-columns: 1fr 1fr;
      }

      .form-row.triple .form-group:last-child {
        grid-column: 1 / -1;
      }
    }

    @media (max-width: 768px) {
      .signup-card {
        flex-direction: column;
      }

      .left-panel {
        flex: none;
        min-height: 250px;
        width: 100%;
      }

      .overlay-text {
        font-size: clamp(18px, 4vw, 26px);
      }

      .right-panel {
        padding: 30px 20px;
        max-height: none;
      }

      .form-row,
      .form-row.triple {
        grid-template-columns: 1fr;
      }

      .form-row.triple .form-group:last-child {
        grid-column: auto;
      }

      .signup-form {
        max-width: 100%;
      }
    }

    @media (max-width: 480px) {
      body {
        padding: 10px;
      }

      .left-panel {
        min-height: 200px;
      }

      .overlay-text {
        font-size: clamp(16px, 5vw, 22px);
        padding: 4px 10px;
        top: 10px;
      }

      .right-panel {
        padding: 25px 15px;
      }

      .logo {
        width: 60px;
      }

      .right-panel h2 {
        font-size: 16px;
        margin-bottom: 20px;
      }

      .form-group label {
        font-size: 13px;
      }

      .form-group input,
      .form-group select {
        padding: 10px 12px;
        font-size: 14px;
      }

      button[type="submit"] {
        padding: 12px;
        font-size: 15px;
      }

      .modal-content {
        padding: 25px 20px;
        width: 95%;
      }

      .modal-content h3 {
        font-size: 19px;
      }

      .modal-content p {
        font-size: 14px;
      }
    }

    @media (max-width: 360px) {
      .form-group input,
      .form-group select {
        font-size: 13px;
        padding: 9px 10px;
      }

      .right-panel h2 {
        font-size: 15px;
      }
    }

    /* Hide default password reveal */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
      display: none !important;
      width: 0;
      height: 0;
    }
  </style>
</head>
<body>
  <div class="signup-card">
    <!-- LEFT PANEL -->
    <div class="left-panel">
      <img src="{{ asset('images/Banner_04-scaled.jpg') }}" alt="Background">
      <div class="overlay-text">NCIP Nueve Ecija Provincial Office</div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <img src="{{ asset('images/ncip logo.png') }}" alt="NCIP Logo" class="logo" />
      <h2>NATIONAL COMMISION ON<BR> INDIGENOUS PEOPLE</h2>

      <!-- Flash Messages -->
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}" class="signup-form" enctype="multipart/form-data">
        @csrf

        <!-- First and Last name -->
        <div class="form-row">
          <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" value="{{ old('first_name') }}" required>
          </div>
          <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" value="{{ old('last_name') }}" required>
          </div>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="Enter your email address" value="{{ old('email') }}" required>
        </div>

        <!-- Province / Municipality / Barangay -->
        <div class="form-row triple">
          <div class="form-group">
            <label for="province_code">Province</label>
            <select id="province_code" name="province_code" required>
              <option disabled selected>Select Province</option>
            </select>
            <input type="hidden" name="province_name" id="province_name" value="{{ old('province_name') }}">
          </div>
          <div class="form-group">
            <label for="municipality_code">Municipality</label>
            <select id="municipality_code" name="municipality_code" required disabled>
              <option disabled selected>Select Municipality</option>
            </select>
            <input type="hidden" name="municipality_name" id="municipality_name" value="{{ old('municipality_name') }}">
          </div>
          <div class="form-group">
            <label for="barangay_code">Barangay</label>
            <select id="barangay_code" name="barangay_code" required disabled>
              <option disabled selected>Select Barangay</option>
            </select>
            <input type="hidden" name="barangay_name" id="barangay_name" value="{{ old('barangay_name') }}">
          </div>
        </div>

        <!-- Tribe & Contact -->
        <div class="form-row">
          <div class="form-group">
            <label for="tribe">Indigenous Group/Tribe</label>
            <input type="text" id="tribe" name="tribe" placeholder="Enter your IP group" value="{{ old('tribe') }}" required>
          </div>
          <div class="form-group">
            <label for="contact">Phone Number</label>
            <input type="tel" id="contact" name="contact" placeholder="Enter your phone number" value="{{ old('contact') }}" required>
          </div>
        </div>

        <!-- Leader -->
        <div class="form-group">
          <label for="leader">Elder/Chieftain/Leader</label>
          <input type="text" id="leader" name="leader" placeholder="Enter your Elder/Chieftain/Leader name" value="{{ old('leader') }}" required>
        </div>

        <!-- Password -->
        <div class="form-row">
          <div class="form-group">
            <label for="password">Password</label>
            <div class="password-wrapper">
              <input type="password" id="password" name="password" placeholder="Create a strong password" required>
              <span class="toggle-icon" onclick="togglePassword('password', this)">
                <i class="fas fa-eye"></i>
              </span>
            </div>
          </div>
          <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <div class="password-wrapper">
              <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
              <span class="toggle-icon" onclick="togglePassword('password_confirmation', this)">
                <i class="fas fa-eye"></i>
              </span>
            </div>
          </div>
        </div>

        <!-- Birth Certificate Upload -->
        <div class="form-group">
          <label for="birth_certificate">Upload Birth Certificate</label>
          <input type="file" id="birth_certificate" name="birth_certificate" accept=".jpg,.jpeg,.png,.pdf" required>
          <p id="file-preview"></p>
        </div>

        <!-- Submit Button -->
        <button type="submit">Create Account</button>

        <!-- Link to Login -->
        <p class="login-text">
          Already have an account? <a href="{{ route('login') }}">Sign in here</a>
        </p>
      </form>
    </div>
  </div>

  <!-- Approval Modal -->
  <div id="approvalModal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
      <h3>Account Pending Approval</h3>
      <p>Your registration has been submitted successfully. Your account is now pending approval from the administrator.</p>
      <p>You will receive an email notification once your account has been approved.</p>
      <button type="button" id="closeModal">Got it, thanks!</button>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    // Password toggle functionality
    function togglePassword(fieldId, toggleIcon) {
      const passwordField = document.getElementById(fieldId);
      const icon = toggleIcon.querySelector('i');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }

    document.addEventListener('DOMContentLoaded', async () => {
      const provinceSelect = document.getElementById('province_code');
      const municipalitySelect = document.getElementById('municipality_code');
      const barangaySelect = document.getElementById('barangay_code');
      const fileInput = document.getElementById('birth_certificate');
      const filePreview = document.getElementById('file-preview');

      // Loading states
      const showLoading = (element, text = 'Loading...') => {
        element.innerHTML = `<option disabled selected>${text}</option>`;
        element.disabled = true;
      };

      const hideLoading = (element, defaultText) => {
        element.innerHTML = `<option disabled selected>${defaultText}</option>`;
        element.disabled = false;
      };

      try {
        // Load locations JSON with error handling
        showLoading(provinceSelect, 'Loading provinces...');
        
        const [provincesResponse, municipalitiesResponse, barangaysResponse] = await Promise.all([
          fetch('/data/provinces.json'),
          fetch('/data/mun.json'),
          fetch('/data/brgy.json')
        ]);

        if (!provincesResponse.ok || !municipalitiesResponse.ok || !barangaysResponse.ok) {
          throw new Error('Failed to load location data');
        }

        const provinces = (await provincesResponse.json()).RECORDS;
        const municipalitiesData = (await municipalitiesResponse.json()).RECORDS;
        const barangaysData = (await barangaysResponse.json()).RECORDS;

        // Sort provinces alphabetically by provDesc
        provinces.sort((a, b) => a.provDesc.localeCompare(b.provDesc));

        // Populate provinces
        hideLoading(provinceSelect, 'Select Province');
        provinces.forEach(p => {
          const option = document.createElement('option');
          option.value = p.provCode;
          option.textContent = p.provDesc;
          provinceSelect.appendChild(option);
        });

        // Province change handler
        provinceSelect.addEventListener('change', function() {
          const selectedProvCode = this.value;
          const selectedProvName = this.options[this.selectedIndex].text;
          
          document.getElementById('province_name').value = selectedProvName;
          
          showLoading(municipalitySelect, 'Loading municipalities...');
          barangaySelect.innerHTML = '<option disabled selected>Select Barangay</option>';
          barangaySelect.disabled = true;
          
          setTimeout(() => {
            hideLoading(municipalitySelect, 'Select Municipality');
            const municipalities = municipalitiesData.filter(m => m.provCode === selectedProvCode);
            
            // Sort municipalities alphabetically
            municipalities.sort((a, b) => a.citymunDesc.localeCompare(b.citymunDesc));
            
            municipalities.forEach(m => {
              const option = document.createElement('option');
              option.value = m.citymunCode;
              option.textContent = m.citymunDesc;
              municipalitySelect.appendChild(option);
            });
          }, 300);
        });

        // Municipality change handler
        municipalitySelect.addEventListener('change', function() {
          const selectedMunCode = this.value;
          const selectedMunName = this.options[this.selectedIndex].text;
          
          document.getElementById('municipality_name').value = selectedMunName;
          
          showLoading(barangaySelect, 'Loading barangays...');
          
          setTimeout(() => {
            hideLoading(barangaySelect, 'Select Barangay');
            const barangays = barangaysData.filter(b => b.citymunCode === selectedMunCode);
            
            // Sort barangays alphabetically
            barangays.sort((a, b) => a.brgyDesc.localeCompare(b.brgyDesc));
            
            barangays.forEach(b => {
              const option = document.createElement('option');
              option.value = b.brgyCode;
              option.textContent = b.brgyDesc;
              barangaySelect.appendChild(option);
            });
          }, 300);
        });

        // Barangay change handler
        barangaySelect.addEventListener('change', function() {
          const selectedBrgyName = this.options[this.selectedIndex].text;
          document.getElementById('barangay_name').value = selectedBrgyName;
        });

      } catch (error) {
        console.error('Error loading location data:', error);
        provinceSelect.innerHTML = '<option disabled selected>Error loading provinces</option>';
        
        // Show user-friendly error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger';
        errorDiv.textContent = 'Unable to load location data. Please refresh the page and try again.';
        document.querySelector('.signup-form').insertBefore(errorDiv, document.querySelector('.signup-form').firstChild);
      }

      // File preview with validation
      fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
          const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
          const maxSize = 5; // 5MB limit
          
          if (fileSize > maxSize) {
            filePreview.textContent = `File too large (${fileSize}MB). Maximum size is ${maxSize}MB.`;
            filePreview.style.color = '#dc2626';
            this.value = '';
          } else {
            filePreview.textContent = `Selected: ${file.name} (${fileSize}MB)`;
            filePreview.style.color = '#059669';
          }
        } else {
          filePreview.textContent = '';
        }
      });

      // Form submission with modal
      const form = document.querySelector('.signup-form');
      const modal = document.getElementById('approvalModal');
      const closeBtn = document.getElementById('closeModal');

      form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Basic client-side validation
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        
        if (password !== confirmPassword) {
          alert('Passwords do not match. Please try again.');
          return;
        }
        
        if (password.length < 8) {
          alert('Password must be at least 8 characters long.');
          return;
        }

        // Show the modal
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
      });

      // Close modal and submit form
      closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        form.submit();
      });

      // Close modal when clicking overlay
      modal.querySelector('.modal-overlay').addEventListener('click', function() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
      });
    });

    // Prevent form resubmission on page refresh
    if (window.history.replaceState) {
      window.history.replaceState(null, null, window.location.href);
    }
  </script>
</body>
</html>
