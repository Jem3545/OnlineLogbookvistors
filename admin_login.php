<?php
session_start();
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM admin_user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $hashed);
        $stmt->fetch();
        if (password_verify($password, $hashed)) {
            $_SESSION['admin_id'] = $id;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - QR Logbook</title>
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* === EPIC ADMIN LOGIN STYLES === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background: #0a0a0a;
            overflow: hidden;
            height: 100vh;
            position: relative;
        }

        /* === ANIMATED BACKGROUND === */
        .cyber-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, #ff006e 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, #8338ec 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, #3a86ff 0%, transparent 50%),
                linear-gradient(45deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
            z-index: -2;
        }

        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 0, 110, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 0, 110, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
            z-index: -1;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        /* === FLOATING PARTICLES === */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #ff006e;
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .particle:nth-child(1) { left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 1s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 2s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 3s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 4s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 5s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 0s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 1s; }
        .particle:nth-child(9) { left: 90%; animation-delay: 2s; }

        @keyframes float {
            0%, 100% { 
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
            10% { 
                opacity: 1;
                transform: translateY(90vh) scale(1);
            }
            90% { 
                opacity: 1;
                transform: translateY(10vh) scale(1);
            }
        }

        /* === MAIN CONTAINER === */
        .admin-login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        /* === LOGIN CARD === */
        .cyber-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 0, 110, 0.3);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            position: relative;
            overflow: hidden;
            animation: cardGlow 3s ease-in-out infinite alternate;
        }

        .cyber-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: shimmer 3s infinite;
        }

        .cyber-card::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #ff006e, #8338ec, #3a86ff, #ff006e);
            border-radius: 20px;
            z-index: -1;
            animation: borderGlow 4s linear infinite;
        }

        @keyframes cardGlow {
            0% { box-shadow: 0 0 20px rgba(255, 0, 110, 0.3); }
            100% { box-shadow: 0 0 40px rgba(131, 56, 236, 0.5); }
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        @keyframes borderGlow {
            0% { filter: hue-rotate(0deg); }
            100% { filter: hue-rotate(360deg); }
        }

        /* === HEADER === */
        .cyber-header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .cyber-title {
            font-family: 'Orbitron', monospace;
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(45deg, #ff006e, #8338ec, #3a86ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 3px;
            animation: titleGlow 2s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            0% { text-shadow: 0 0 10px rgba(255, 0, 110, 0.5); }
            100% { text-shadow: 0 0 20px rgba(131, 56, 236, 0.8); }
        }

        .cyber-subtitle {
            color: #00ff88;
            font-size: 1.1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 2px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* === FORM === */
        .cyber-form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .cyber-input-group {
            position: relative;
        }

        .cyber-input-group label {
            display: block;
            color: #00ff88;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
        }

        .cyber-input {
            width: 100%;
            padding: 15px 20px;
            background: rgba(0, 0, 0, 0.7);
            border: 2px solid rgba(255, 0, 110, 0.3);
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            font-family: 'Rajdhani', sans-serif;
            transition: all 0.3s ease;
            position: relative;
        }

        .cyber-input:focus {
            outline: none;
            border-color: #00ff88;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
            transform: translateY(-2px);
        }

        .cyber-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-style: italic;
        }

        /* === BUTTON === */
        .cyber-button {
            background: linear-gradient(45deg, #ff006e, #8338ec);
            color: white;
            border: none;
            padding: 18px 0;
            font-size: 1.2rem;
            font-weight: 700;
            font-family: 'Orbitron', monospace;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 10px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .cyber-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .cyber-button:hover::before {
            left: 100%;
        }

        .cyber-button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 30px rgba(255, 0, 110, 0.4);
            background: linear-gradient(45deg, #8338ec, #ff006e);
        }

        .cyber-button:active {
            transform: translateY(-1px) scale(1.01);
        }

        /* === ERROR MESSAGE === */
        .cyber-error {
            background: rgba(255, 0, 0, 0.2);
            border: 2px solid #ff006e;
            color: #ff6b6b;
            padding: 15px;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
            animation: errorShake 0.5s ease-in-out;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* === BACK LINK === */
        .cyber-back-link {
            text-align: center;
            margin-top: 25px;
        }

        .cyber-back-link a {
            color: #00ff88;
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
        }

        .cyber-back-link a::before {
            content: '← ';
            margin-right: 5px;
        }

        .cyber-back-link a:hover {
            color: #ff006e;
            text-shadow: 0 0 10px rgba(255, 0, 110, 0.5);
            transform: translateX(-5px);
        }

        /* === LOADING STATE === */
        .cyber-button.loading {
            pointer-events: none;
            background: linear-gradient(45deg, #333, #666);
        }

        .cyber-button.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid #00ff88;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* === RESPONSIVE === */
        @media (max-width: 480px) {
            .cyber-card {
                padding: 30px 20px;
                margin: 10px;
            }

            .cyber-title {
                font-size: 2rem;
                letter-spacing: 2px;
            }

            .cyber-subtitle {
                font-size: 1rem;
            }

            .cyber-input {
                padding: 12px 15px;
            }

            .cyber-button {
                padding: 15px 0;
                font-size: 1rem;
            }
        }

        /* === SCAN LINES EFFECT === */
        .scan-lines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                transparent 50%,
                rgba(0, 255, 136, 0.02) 50%
            );
            background-size: 100% 4px;
            animation: scan 10s linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes scan {
            0% { transform: translateY(0); }
            100% { transform: translateY(4px); }
        }
    </style>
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
    </div>

    <div class="scan-lines"></div>

    <div class="admin-login-container">
        <div class="cyber-card">
            <div class="cyber-header">
                <h1 class="cyber-title">Admin Access</h1>
                <p class="cyber-subtitle">Secure Login Portal</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="cyber-error">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="post" class="cyber-form">
                <div class="cyber-input-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="cyber-input"
                        placeholder="Enter your username"
                        required 
                        autocomplete="username"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    >
                </div>

                <div class="cyber-input-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="cyber-input"
                        placeholder="Enter your password"
                        required 
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="cyber-button">
                    Access System
                </button>
            </form>

            <div class="cyber-back-link">
                <a href="visitor_form.php">Back to Visitor Form</a>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.cyber-form').addEventListener('submit', function(e) {
            const btn = document.querySelector('.cyber-button');
            btn.classList.add('loading');
            btn.textContent = 'Authenticating...';
        });

        document.querySelectorAll('.cyber-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.boxShadow = '0 0 30px rgba(0, 255, 136, 0.5)';
            });

            input.addEventListener('blur', function() {
                this.style.boxShadow = '';
            });
        });

        document.querySelector('.cyber-title').addEventListener('mouseenter', function() {
            this.style.animation = 'titleGlow 0.5s ease-in-out infinite alternate';
        });

        document.querySelector('.cyber-title').addEventListener('mouseleave', function() {
            this.style.animation = 'titleGlow 2s ease-in-out infinite alternate';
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

        setInterval(createFloatingElement, 2000);
    </script>
</body>
</html>
