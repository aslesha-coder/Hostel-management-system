<?php
include("../db/config.php");
session_start();

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin_login WHERE username='$username'");
    $row = mysqli_fetch_assoc($result);

    if ($row && $password == $row['password']) {
        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['admin_username'] = $row['username'];
        header("Location: ../admin/dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Admin Username or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.card {
    background: #fff;
    padding: 40px 30px;
    border-radius: 18px;
    box-shadow: 0 10px 22px rgba(0,0,0,.06);
    width: 300px;
    max-width: 400px;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
}

input[type="text"],
input[type="password"] {
    width: 90%;
    padding: 12px 15px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

button {
    width: 100%;
    background-color: #2563eb;
    color: white;
    padding: 14px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
}

button:hover {
    background-color: #1d4ed8;
}

p {
    text-align: center;
    margin-top: 20px;
    color: #555;
}

p a {
    color: #2563eb;
    text-decoration: none;
    font-weight: bold;
}

p a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="card">
    <h2>Admin Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Back to <a href="login.php">Student Login</a></p>
</div>

</body>
</html>
