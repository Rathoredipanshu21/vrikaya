<?php
include 'config/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$msg = "";
if (isset($_POST['register_btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $pass = $_POST['password'];

    // Check if username exists
    $check = $conn->query("SELECT id FROM users WHERE username = '$user'");
    if($check->num_rows > 0) {
        $msg = "Username already taken, please choose another.";
    } else {
        $sql = "INSERT INTO users (full_name, username, contact_number, password) VALUES ('$name', '$user', '$contact', '$pass')";
        if($conn->query($sql)) {
            header("Location: login?status=registered");
            exit();
        } else {
            $msg = "Registration failed: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Vrikaya | Luxury Registration</title>
    <link rel="icon" type="image/png" href="Assets/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --v-gold: #AA864C; --v-dark: #1B1B1B; }
        body { font-family: 'Montserrat', sans-serif; height: 100vh; margin: 0; overflow-x: hidden; }

        .auth-wrapper { display: flex; height: 100vh; }

        .auth-img-panel {
            flex: 1;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&q=80&w=1600');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            color: #fff;
        }

        .auth-form-panel {
            width: 500px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
            overflow-y: auto;
        }

        .auth-logo { height: 50px; margin-bottom: 25px; }
        .auth-form-panel h2 { font-weight: 800; text-transform: uppercase; letter-spacing: 3px; }
        .auth-sub { color: #888; font-size: 12px; margin-bottom: 30px; }

        .form-label { font-size: 9px; font-weight: 800; text-transform: uppercase; color: var(--v-gold); letter-spacing: 1px; }
        .form-control { border: none; border-bottom: 2px solid #eee; border-radius: 0; padding: 10px 0; font-size: 13px; margin-bottom: 20px; transition: 0.3s; }
        .form-control:focus { box-shadow: none; border-bottom-color: var(--v-gold); }

        .btn-auth { 
            width: 100%; background: var(--v-dark); color: #fff; border: none; 
            padding: 16px; font-weight: 800; text-transform: uppercase; 
            letter-spacing: 2px; margin-top: 10px; transition: 0.3s;
        }
        .btn-auth:hover { background: var(--v-gold); transform: translateY(-3px); }

        .auth-footer { margin-top: 30px; font-size: 12px; text-align: center; }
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
            <h1 class="display-4 fw-900">JOIN US</h1>
            <p class="h5 fw-300" style="letter-spacing: 5px;">THE VRIKAYA CIRCLE</p>
            <p class="mt-4 small opacity-75">Register now to track your luxury panel orders, save exclusive designs to your wishlist, and receive early access to new collections.</p>
        </div>

        <div class="auth-form-panel">
            <img src="Assets/logo.png" class="auth-logo" alt="Vrikaya">
            <h2>Register</h2>
            <p class="auth-sub">Enter your details to create your luxury account.</p>

            <?php if($msg): ?>
                <div class="alert alert-warning border-0 rounded-0 small py-2 mb-4"><?php echo $msg; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Contact Number</label>
                    <input type="tel" name="contact_number" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="register_btn" class="btn-auth">Register Now</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="login" class="auth-link">Log In Here</a>
            </div>
        </div>
    </div>

</body>
</html>