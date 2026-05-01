<?php
include 'config/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$error = "";
if (isset($_POST['login_btn'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE username = '$user' AND password = '$pass'");
    if ($res->num_rows > 0) {
        $data = $res->fetch_assoc();
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['full_name'] = $data['full_name'];
        header("Location: index");
        exit();
    } else {
        $error = "Access Denied: Invalid Credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Access | Vrikaya Luxury</title>
    <link rel="icon" type="image/png" href="Assets/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; }
        body { font-family: 'Montserrat', sans-serif; height: 100vh; margin: 0; overflow-x: hidden; }

        .auth-wrapper { display: flex; height: 100vh; }

        /* Left Side Image Panel */
        .auth-img-panel {
            flex: 1;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&q=80&w=1600');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            color: #fff;
        }

        /* Right Side Form Panel */
        .auth-form-panel {
            width: 450px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
        }

        .auth-logo { height: 60px; margin-bottom: 30px; }
        .auth-form-panel h2 { font-weight: 800; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 10px; }
        .auth-sub { color: #888; font-size: 13px; margin-bottom: 40px; }

        .form-label { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--v-gold); }
        .form-control { 
            border: none; border-bottom: 2px solid #eee; border-radius: 0; 
            padding: 12px 0; font-size: 14px; margin-bottom: 25px; transition: 0.3s;
        }
        .form-control:focus { box-shadow: none; border-bottom-color: var(--v-gold); }

        .btn-auth { 
            width: 100%; background: var(--v-dark); color: #fff; border: none; 
            padding: 18px; font-weight: 800; text-transform: uppercase; 
            letter-spacing: 2px; margin-top: 15px; transition: 0.3s;
        }
        .btn-auth:hover { background: var(--v-gold); color: #fff; transform: translateY(-3px); }

        .auth-footer { margin-top: 40px; font-size: 13px; text-align: center; }
        .auth-link { color: var(--v-gold); font-weight: 700; text-decoration: none; }

        @media (max-width: 991px) {
            .auth-img-panel { display: none; }
            .auth-form-panel { width: 100%; padding: 40px; }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-img-panel">
            <h1 class="display-4 fw-900">VRIKAYA</h1>
            <p class="h5 fw-300 mb-4" style="letter-spacing: 5px;">Luxury Charcoal Louvers</p>
            <div style="width: 50px; height: 3px; background: var(--v-gold);"></div>
            <p class="mt-4 small opacity-75">Elevate your living environment with India's premier collection of textured wall panels and decorative surfaces.</p>
        </div>

        <div class="auth-form-panel">
            <img src="Assets/logo.png" class="auth-logo" alt="Vrikaya">
            <h2>Welcome Back</h2>
            <p class="auth-sub">Enter your credentials to access your luxury dashboard.</p>

            <?php if($error): ?>
                <div class="alert alert-danger border-0 rounded-0 small py-2 mb-4"><i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="your_id" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="login_btn" class="btn-auth">Log In Now</button>
            </form>

            <div class="auth-footer">
                New on our platform? <a href="register" class="auth-link">Create Account</a>
            </div>
        </div>
    </div>

</body>
</html>