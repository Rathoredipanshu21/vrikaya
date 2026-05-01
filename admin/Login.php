<?php
session_start();
$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT password FROM admin WHERE username = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index.php");
                exit(); 
            } else {
                $error = "Invalid identity or access key.";
            }
        } else {
            $error = "Invalid identity or access key.";
        }
        $stmt->close();
    } else {
        $error = "System error. Please try again later.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Vrikaya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-dark: #1B1B1B;
            --brand-gold: #AA864C;
            --brand-gray: #4E4E4E;
            --bg-dark: #0f0f0f;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--brand-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-image: radial-gradient(circle at top right, #2a2a2a, var(--bg-dark));
        }

        .main-container { width: 100%; max-width: 440px; }

        .header { text-align: center; margin-bottom: 40px; }
        .header img {
            width: 90px;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.5));
        }

        .header h1 {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .header h1 span { color: var(--brand-gold); }

        .header p {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            margin-top: 8px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            padding: 45px;
            border-radius: 2px; /* Sleeker, less rounded for wood style */
            border: 1px solid rgba(170, 134, 76, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8);
        }

        .login-card h2 {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 35px;
            text-align: center;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .input-group { margin-bottom: 25px; }

        .input-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #999;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--brand-gold);
            font-size: 18px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 16px 20px 16px 52px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            font-size: 15px;
            background: rgba(0, 0, 0, 0.3);
            color: #fff;
            transition: all 0.3s ease;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--brand-gold);
            background: rgba(0, 0, 0, 0.5);
            box-shadow: 0 0 20px rgba(170, 134, 76, 0.15);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            border: none;
            background: linear-gradient(135deg, var(--brand-gold), #7d5e2f);
            color: white;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            margin-top: 10px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .error-toast {
            background: rgba(255, 0, 0, 0.1);
            color: #ff6b6b;
            padding: 15px;
            border-radius: 4px;
            font-size: 13px;
            text-align: center;
            margin-top: 25px;
            font-weight: 600;
            border: 1px solid rgba(255, 0, 0, 0.3);
        }

        .footer-link { text-align: center; margin-top: 35px; }
        .footer-link a { color: #555; text-decoration: none; font-size: 12px; font-weight: 600; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; }
        .footer-link a:hover { color: var(--brand-gold); }
    </style>
</head>
<body>
    <div class="main-container">
        <header class="header">
            <img src="../Assets/logo.png" alt="Vrikaya Logo">
            <h1>VRIKAYA <span>ADMIN</span></h1>
            <p>Secure Enterprise Access</p>
        </header>

        <div class="login-card">
            <h2>Authorized Access</h2>
            <form method="post" action="">
                <div class="input-group">
                    <label>Admin Identity</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" placeholder="Username" required autocomplete="off">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Access Key</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" placeholder="••••••••" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <button type="submit" class="login-btn">Verify Credentials</button>

                <?php if (!empty($error)): ?>
                    <div class="error-toast">
                        <i class="fas fa-circle-exclamation mr-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="footer-link">
            <a href="../index.php"><i class="fas fa-arrow-left"></i> Exit to Main Website</a>
        </div>
    </div>
</body>
</html>