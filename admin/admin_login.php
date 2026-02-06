<?php
include("../db/config.php");
session_start();

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin_login WHERE username='$username'");
    $row = mysqli_fetch_assoc($result);

    if ($row && $password == $row['password']) { // Note: consider hashing like student login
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
    background: linear-gradient(135deg, #2563eb, #dc2626);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Card Styling */
.card {
    background: linear-gradient(145deg, #2563eb, #ef4444);
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    width: 350px;
    text-align: center;
    border-top: 5px solid #fff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 35px 65px rgba(0,0,0,0.25);
}

/* Heading */
h2 {
    color: #fff;
    margin-bottom: 25px;
    font-size: 30px;
    font-weight: 900;
    letter-spacing: 1px;
}

/* Input Fields */
input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 14px 18px;
    margin: 10px 0 20px 0;
    border: 1px solid #ccc;
    border-radius: 12px;
    box-sizing: border-box;
    font-size: 16px;
    transition: border 0.3s, box-shadow 0.3s;
}

input:focus {
    border: 2px solid #fff;
    box-shadow: 0 6px 12px rgba(255,255,255,0.3);
    outline: none;
    background: rgba(255,255,255,0.05);
}

/* Button */
button {
    width: 100%;
    background-color: #fff;
    color: #2563eb;
    padding: 14px 20px;
    margin-top: 10px;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s, transform 0.2s, box-shadow 0.3s;
    box-shadow: 0 5px 15px rgba(37,99,235,0.3);
}

button:hover {
    background-color: #f0f0f0;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37,99,235,0.4);
}

/* Paragraph / Links */
p {
    text-align: center;
    margin-top: 20px;
    color: #fff;
    font-size: 14px;
}

p a {
    color: #fff;
    text-decoration: underline;
    font-weight: bold;
    transition: color 0.3s;
}

p a:hover {
    color: #ffd700;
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

