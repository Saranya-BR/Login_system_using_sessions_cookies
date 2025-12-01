<?php

session_start();

require_once "includes/validation.php";
use includes\Validator;

// Dummy user
$VALID_USER = [
    "username" => "admin",
    "email"    => "admin@example.com",
    "password" => "Admin@123"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // ---------------------------
    // ✅ FORM VALIDATION ERRORS
    // ---------------------------
    $error = '';

    if (!Validator::isValidUsername($username)) {
        $error = 'username';
    } elseif (!Validator::isValidEmail($email)) {
        $error = 'email';
    } elseif (!Validator::isStrongPassword($password)) {
        $error = 'password';
    }

    if ($error !== '') {
        header("Location: login.php?error=$error");
        exit();
    }


    // ---------------------------
    // 🔥 AUTHENTICATION CHECK
    // ---------------------------

    // Username wrong?
    if ($username !== $VALID_USER["username"]) {
        header("Location: login.php?error=wrong_username");
        exit();
    }

    // Email wrong?
    if ($email !== $VALID_USER["email"]) {
        header("Location: login.php?error=wrong_email");
        exit();
    }

    // Password wrong?
    if ($password !== $VALID_USER["password"]) {
        header("Location: login.php?error=wrong_password");
        exit();
    }


    // ---------------------------
    // 🎉 ALL CORRECT → LOGIN SUCCESS
    // ---------------------------
    $_SESSION["username"]  = $username;
    $_SESSION["email"]     = $email;
    $_SESSION["logged_in"] = true;

    // Remember Me
    if (isset($_POST["remember_me"])) {
        setcookie("remember_username", $username, time() + 60, "/");
    } else {
        setcookie("remember_username", "", time() - 3600, "/");
    }

    // Default theme cookie
    if (!isset($_COOKIE["theme"])) {
        setcookie("theme", "light", time() + (86400 * 30), "/");
    }

    header("Location: dashboard.php");
    exit();
}

?>
