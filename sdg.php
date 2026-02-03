<?php
// --------------------
// User Storage (demo)
// --------------------
// In a real application, this should be in a database
$users = [
    "admin" => password_hash("admin123", PASSWORD_DEFAULT),
    "test" => password_hash("123456", PASSWORD_DEFAULT)
];

// Initialize messages
$loginMessage = "";
$registerMessage = "";

// --------------------
// Handle Registration
// --------------------
if (isset($_POST['register'])) {
    $username = trim($_POST['reg_username']);
    $password = trim($_POST['reg_password']);

    if (isset($users[$username])) {
        $registerMessage = "Username already exists!";
    } elseif (strlen($password) < 6) {
        $registerMessage = "Password must be at least 6 characters!";
    } else {
        $users[$username] = password_hash($password, PASSWORD_DEFAULT);
        $registerMessage = "Registration successful! You can now log in.";
    }
}

// --------------------
// Handle Login
// --------------------
if (isset($_POST['login'])) {
    $username = trim($_POST['login_username']);
    $password = trim($_POST['login_password']);

    if (isset($users[$username])) {
        if (password_verify($password, $users[$username])) {
            $loginMessage = "Login successful! Welcome, $username.";
        } else {
            $loginMessage = "Incorrect password!";
        }
    } else {
        $loginMessage = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login & Registration Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
            background-color: #f0f8ff;
        }
        h1 {
            color: #ff69b4;
            margin-bottom: 40px;
        }
        form {
            display: inline-block;
            text-align: left;
            background: #fff0f5;
            padding: 20px 30px;
            border-radius: 10px;
            margin: 20px;
        }
        input {
            width: 250px;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ff69b4;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #ff69b4;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #ff85c1;
        }
        .message {
            color: #ff1493;
            font-weight: bold;
            margin: 10px 0;
        }
        .container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        .form-title {
            text-align: center;
            font-weig