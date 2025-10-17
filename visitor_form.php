<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <title>Visitor Log Form - QR Logbook</title>
  <link rel="stylesheet" href="assets/styles.css?v=<?php echo time(); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    /* === QR CODE SECTION STYLES === */
    .qr-section {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255, 0, 110, 0.3);
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 30px;
      text-align: center;
      animation: qrGlow 3s ease-in-out infinite alternate;
    }

    @keyframes qrGlow {
      0% { box-shadow: 0 0 15px rgba(255, 0, 110, 0.2); }
      100% { box-shadow: 0 0 25px rgba(131, 56, 236, 0.3); }
    }

    .qr-section h3 {
      color: #00ff88;
      font-family: 'Orbitron', monospace;
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 10px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .qr-section p {
      color: #ffffff;
      font-size: 0.9rem;
      margin-bottom: 20px;
      opacity: 0.8;
    }

    .qr-code-display {
      display: inline-block;
      background: white;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease;
    }

    .qr-code-display:hover {
      transform: scale(1.05);
    }

    .qr-code-display img {
      width: 150px;
      height: 150px;
      border-radius: 5px;
    }

    .qr-link-btn {
      display: inline-block;
      background: linear-gradient(45deg, #8338ec, #3a86ff);
      color: white;
      padding: 10px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .qr-link-btn:hover {
      background: linear-gradient(45deg, #3a86ff, #8338ec);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(131, 56, 236, 0.3);
    }

    /* === RESPONSIVE QR SECTION === */
    @media (max-width: 600px) {
      .qr-section {
        padding: 20px 15px;
      }

      .qr-code-display img {
        width: 120px;
        height: 120px;
      }

      .qr-section h3 {
        font-size: 1rem;
      }
    }
  </style>
  <script>
    function showFields() {
      var type = document.getElementById('category').value;
      document.getElementById('student_fields').style.display = (type === 'Student') ? 'block' : 'none';
      document.getElementById('teacher_fields').style.display = (type === 'Teacher') ? 'block' : 'none';
      document.getElementById('visitor_fields').style.display = (type === 'Visitor') ? 'block' : 'none';
    }
  </script>
</head>
<body>
  <div class="cyber-background"></div>
  <div class="grid-overlay"></div>
  
  <div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>

  <div class="scan-lines"></div>

  <div class="form-container">
    <h2>Visitor Logbook</h2>
    
    <div class="qr-section">
      <h3>📱 Share This QR Code</h3>
      <p>Others can scan this QR code to access the visitor form</p>
      <div class="qr-code-display">
        <?php
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $visitor_form_url = $protocol . '://' . $host . '/qr-logbook/visitor_form.php';
        
        $qr_services = [
            'https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=' . urlencode($visitor_form_url) . '&choe=UTF-8&chld=L|0',
            'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($visitor_form_url),
            'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($visitor_form_url) . '&format=png'
        ];
        
        $qr_code_url = $qr_services[0];
        ?>
        <img src="<?php echo $qr_code_url; ?>" alt="QR Code for Visitor Form" title="Scan to access visitor form" onerror="this.onerror=null; this.src='<?php echo $qr_services[1]; ?>';">
      </div>
      <a href="qr_display.php" class="qr-link-btn">🔍 View Full QR Code</a>
    </div>
    
    <form method="POST" action="submit_visitor.php">
      <div class="form-group">
        <label for="category">Category:</label>
        <select name="category" id="category" class="cyber-input" required>
          <option value="">Select type</option>
          <option value="Student">Student</option>
          <option value="Teacher">Teacher</option>
          <option value="Visitor">Visitor</option>
        </select>
      </div>

      <div id="visitor_fields" class="field-section" style="display:none;">
        <label for="company">Company/Organization:</label>
        <input type="text" id="company" name="company" class="cyber-input" placeholder="Enter your company/organization">
      </div>

      <div class="form-group">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" class="cyber-input" placeholder="Enter your full name" required>
      </div>

      <div class="form-group">
        <label for="contact_number">Contact Number:</label>
        <input type="tel" id="contact_number" name="contact_number" class="cyber-input" placeholder="Enter 11-digit phone number (e.g., 09123456789)" required pattern="[0-9]{11}" maxlength="11" minlength="11">
        <small style="color: #00ff88; font-size: 0.8rem; margin-top: 5px; display: block;">Please enter exactly 11 digits (e.g., 09123456789)</small>
      </div>

      <div class="form-group">
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" class="cyber-input" placeholder="Enter your email address" required>
      </div>

      <div class="form-group">
        <label for="purpose">Purpose of Visit:</label>
        <textarea id="purpose" name="purpose" class="cyber-input" rows="3" placeholder="Please describe the reason for your visit" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Submit</button>
      <a href="admin_login.php" class="login-btn">Admin Login</a>
    </form>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', showFields);

    document.querySelectorAll('.cyber-input').forEach(input => {
      input.addEventListener('focus', function() {
        this.style.boxShadow = '0 0 30px rgba(0, 255, 136, 0.5)';
      });

      input.addEventListener('blur', function() {
        this.style.boxShadow = '';
      });
    });

    const contactInput = document.getElementById('contact_number');
    
    contactInput.addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9]/g, '');
      
      if (this.value.length > 11) {
        this.value = this.value.slice(0, 11);
      }
      
      if (this.value.length === 11) {
        this.style.borderColor = '#00ff88';
        this.style.boxShadow = '0 0 10px rgba(0, 255, 136, 0.3)';
      } else {
        this.style.borderColor = 'rgba(255, 0, 110, 0.3)';
        this.style.boxShadow = '';
      }
    });

    contactInput.addEventListener('blur', function() {
      if (this.value.length > 0 && this.value.length !== 11) {
        this.style.borderColor = '#ff006e';
        this.style.boxShadow = '0 0 10px rgba(255, 0, 110, 0.3)';
      }
    });

    document.querySelector('h2').addEventListener('mouseenter', function() {
      this.style.animation = 'titleGlow 0.5s ease-in-out infinite alternate';
    });

    document.querySelector('h2').addEventListener('mouseleave', function() {
      this.style.animation = 'titleGlow 3s ease-in-out infinite alternate';
    });

    function createFloatingElement() {
      const element = document.createElement('div');
      element.style.position = 'fixed';
      element.style.width = Math.random() * 10 + 5 + 'px';
      element.style.height = element.style.width;
      element.style.background = `hsl(${Math.random() * 360}, 70%, 60%)`;
      element.style.borderRadius = '50%';
      element.style.left = Math.random() * 100 + '%';
      element.style.top = '100vh';
      element.style.pointerEvents = 'none';
      element.style.zIndex = '-1';
      element.style.animation = `float ${Math.random() * 4 + 3}s linear infinite`;
      
      document.body.appendChild(element);
      
      setTimeout(() => {
        element.remove();
      }, 8000);
    }

    setInterval(createFloatingElement, 3000);
  </script>
</body>
</html>