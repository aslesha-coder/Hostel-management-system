<?php
include("../db/config.php");
session_start();

$redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : "../student/dashboard.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM student_login WHERE username='$username'");
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['username'] = $username;
        header("Location: $redirect_url"); // Redirect back to the room page or dashboard
        exit();
    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>
<style>
    /* body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #2563eb, #dc2626);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    h2 {
        color: #2563eb;
        margin-bottom: 25px;
        font-size: 28px;
        font-weight: 900;
    }

    form {
        background: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        width: 300px;
        max-width: 400px;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin: 10px 0 20px 0;
        border: 1px solid #ccc;
        border-radius: 12px;
        box-sizing: border-box;
        font-size: 16px;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input:focus{
        border: 2px solid #2563eb;
        box-shadow: 0 4px 10px rgba(37,99,235,0.3);
        outline: none;
    }

    button {
        width: 100%;
        background-color: #2563eb;
        color: white;
        padding: 14px 20px;
        margin-top: 10px;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s, transform 0.2s;
    }

    .card{
        background:#fff; 
        border-radius:18px; 
        padding:40px 30px;
        box-shadow:0 15px 30px rgba(0,0,0,0.1);
        width: 350px;
        text-align:center;
        border-top:5px solid #2563eb;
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
    } */
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #2563eb, #dc2626);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Card Styling with subtle gradient */
.card {
    background: linear-gradient(145deg, #2563eb, #ef4444); /* subtle blue → red */
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    width: 350px;
    text-align: center;
    border-top: 5px solid #fff; /* white top accent for contrast */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 35px 65px rgba(0,0,0,0.25);
}

/* Heading */
h2 {
    color: #fff; /* white text for contrast */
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

input:focus{
    border: 2px solid #fff; /* white focus border for theme */
    box-shadow: 0 6px 12px rgba(255,255,255,0.3); /* subtle glow effect */
    outline: none;
    background: rgba(255,255,255,0.05); /* subtle transparent fill */
}

/* Button */
button {
    width: 100%;
    background-color: #fff; /* inverted for gradient card */
    color: #2563eb; /* primary theme color */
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

/* Paragraph / Register Link */
p {
    text-align: center;
    margin-top: 20px;
    color: #fff; /* white text for visibility */
    font-size: 14px;
}

p a {
    color: #fff;
    text-decoration: underline;
    font-weight: bold;
    transition: color 0.3s;
}

p a:hover {
    color: #ffd700; /* gold accent hover */
}


</style>
</head>
<body>

<div class = "card">
    <h2>Student Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register Here</a></p>
</div>

</body>
</html>

