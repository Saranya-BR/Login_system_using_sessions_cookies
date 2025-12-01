<?php
session_start();
$savedUsername = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Secure Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        margin:0;
        padding:0;
        height:100vh;
        background: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1500&q=80') 
                   no-repeat center center/cover;
        display:flex;
        justify-content:center;
        align-items:center;
        font-family:"Poppins", sans-serif;
    }

    .glass-card {
        width: 420px;
        padding: 35px;
        border-radius: 16px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    }

    .btn-login {
        background: #4c6ef5;
        border:none;
        border-radius: 10px;
        height: 48px;
        font-weight: 600;
        transition: 0.3s;
    }
</style>
</head>

<body>

<div class="glass-card">

    <h3 class="text-center mb-4">Welcome Back</h3>

<?php 
if (isset($_GET['error'])) {

    $msg = "";   // default empty
    $class = "alert-warning"; // default color

    switch ($_GET['error']) {

        // ---------- FORM VALIDATION ERRORS ----------
        case "username":
            $msg = "Username must be at least 3 characters.";
            break;

        case "email":
            $msg = "Please enter a valid email address.";
            break;

        case "password":
            $msg = "Password must be strong (letters, numbers & special chars, min 6 chars).";
            break;


        // ---------- AUTHENTICATION ERRORS ----------
        case "wrong_username":
            $msg = "Username incorrect.";
            $class = "alert-danger";
            break;

        case "wrong_email":
            $msg = "Email incorrect.";
            $class = "alert-danger";
            break;

        case "wrong_password":
            $msg = "Password incorrect.";
            $class = "alert-danger";
            break;

        case "auth":
            $msg = "Invalid credentials.";
            $class = "alert-danger";
            break;
    }

    if (!empty($msg)): ?>
        <div class="alert <?php echo $class; ?> text-center p-2">
            <?php echo $msg; ?>
        </div>
    <?php endif;
}
?>
   




    <form action="auth.php" method="POST">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control"
                value="<?php echo htmlspecialchars($savedUsername); ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember_me">
            <label class="form-check-label">Remember Me</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">Login</button>
    </form>

</div>

</body>
</html>
