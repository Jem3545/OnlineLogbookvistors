<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code - Visitor Logbook</title>
    <link rel="stylesheet" href="assets/styles.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* === QR CODE DISPLAY STYLES === */
        .qr-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            text-align: center;
        }

        .qr-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 0, 110, 0.3);
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: cardFloat 3s ease-in-out infinite alternate;
        }

        @keyframes cardFloat {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-10px); }
        }

        .qr-title {
            font-family: 'Orbitron', monospace;
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .qr-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 30px;
            font-family: 'Rajdhani', sans-serif;
        }

        .qr-code {
            margin: 30px 0;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 3px solid #f0f0f0;
        }

        .qr-code img {
            max-width: 300px;
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .qr-instructions {
            background: linear-gradient(45deg, #ff006e, #8338ec);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            font-family: 'Rajdhani', sans-serif;
        }

        .qr-instructions h3 {
            margin-bottom: 15px;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .qr-instructions ol {
            text-align: left;
            margin-left: 20px;
        }

        .qr-instructions li {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .qr-links {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .qr-btn {
            background: linear-gradient(45deg, #8338ec, #3a86ff);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-family: 'Rajdhani', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .qr-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(131, 56, 236, 0.3);
            background: linear-gradient(45deg, #3a86ff, #8338ec);
        }

        .qr-btn.secondary {
            background: linear-gradient(45deg, #28a745, #20c997);
        }

        .qr-btn.secondary:hover {
            background: linear-gradient(45deg, #20c997, #28a745);
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
        }

        /* === RESPONSIVE DESIGN === */
        @media (max-width: 600px) {
            .qr-card {
                padding: 30px 20px;
                margin: 10px;
            }

            .qr-title {
                font-size: 1.5rem;
            }

            .qr-code img {
                max-width: 250px;
            }

            .qr-links {
                flex-direction: column;
                align-items: center;
            }

            .qr-btn {
                width: 100%;
                max-width: 250px;
            }
        }

        /* === PRINT STYLES === */
        @media print {
            .qr-card {
                box-shadow: none;
                border: 2px solid #333;
            }

            .qr-links {
                display: none;
            }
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
        <div class="particle"></div>
    </div>

    <div class="scan-lines"></div>

    <div class="qr-container">
        <div class="qr-card">
            <h1 class="qr-title">Visitor Logbook</h1>
            <p class="qr-subtitle">Scan QR Code to Access Visitor Form</p>
            
            <div class="qr-code">
                <?php
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                $host = $_SERVER['HTTP_HOST'];
                $visitor_form_url = $protocol . '://' . $host . '/qr-logbook/visitor_form.php';
                
                $qr_services = [
                    'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($visitor_form_url) . '&choe=UTF-8&chld=L|0',
                    'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($visitor_form_url),
                    'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($visitor_form_url) . '&format=png'
                ];
                
                $qr_code_url = $qr_services[0];
                ?>
                <img src="<?php echo $qr_code_url; ?>" alt="QR Code for Visitor Form" title="Scan to access visitor form" onerror="this.onerror=null; this.src='<?php echo $qr_services[1]; ?>';">
            </div>

            <div class="qr-instructions">
                <h3>📱 How to Use:</h3>
                <ol>
                    <li><strong>Open your phone's camera app</strong> or any QR code scanner</li>
                    <li><strong>Point the camera</strong> at the QR code above</li>
                    <li><strong>Tap the notification</strong> that appears on your screen</li>
                    <li><strong>Fill out the visitor form</strong> that opens in your browser</li>
                </ol>
            </div>

            <div class="qr-links">
                <a href="visitor_form.php" class="qr-btn">📝 Fill Form Directly</a>
                <a href="admin_login.php" class="qr-btn secondary">🔐 Admin Access</a>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.qr-code').addEventListener('click', function() {
            this.style.transform = 'scale(1.05)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
        });

        document.querySelector('.qr-code img').addEventListener('mouseenter', function() {
            this.style.filter = 'brightness(1.1)';
        });

        document.querySelector('.qr-code img').addEventListener('mouseleave', function() {
            this.style.filter = 'brightness(1)';
        });

        document.querySelector('.qr-code img').addEventListener('error', function() {
            console.log('QR code image failed to load, trying alternative service...');
        });
    </script>
</body>
</html>
