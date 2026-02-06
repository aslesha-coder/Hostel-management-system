<?php
include("../db/config.php");
session_start();

$info_msg = "";
if(isset($_GET['msg']) && $_GET['msg'] == "must_register") {
    $info_msg = "You must register first before applying to the room.";
}

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $gender = $_POST['gender'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $insert_student = mysqli_query($conn, "INSERT INTO students(full_name,email,phone,address,gender)
                                           VALUES('$name','$email','$phone','$address','$gender')");
    $student_id = mysqli_insert_id($conn);

    mysqli_query($conn, "INSERT INTO student_login(student_id,username,password)
                         VALUES('$student_id','$username','$password')");

    echo "<script>alert('Registration Successful! Please login to continue.'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>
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

/* Compact card */
.card {
    background: linear-gradient(145deg, #2563eb, #ef4444);
    border-radius: 18px;
    padding: 25px 20px; /* smaller padding */
    width: 300px; /* smaller width */
    text-align: center;
    border-top: 5px solid #fff;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}

h2 {
    color: #fff;
    margin-bottom: 15px; /* reduced margin */
    font-size: 26px; /* smaller font */
    font-weight: 900;
    letter-spacing: 1px;
}

/* Input Fields */
input[type="text"],
input[type="email"],
input[type="password"],
select {
    width: 100%;
    padding: 10px 12px; /* smaller padding */
    margin: 6px 0 12px 0; /* smaller margin */
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 14px;
    box-sizing: border-box;
    transition: border 0.3s, box-shadow 0.3s;
}

input:focus,
select:focus {
    border: 2px solid #fff;
    box-shadow: 0 4px 8px rgba(255,255,255,0.3);
    outline: none;
    background: rgba(255,255,255,0.05);
}

/* Button */
button {
    width: 100%;
    background-color: #fff;
    color: #2563eb;
    padding: 10px 16px; /* smaller padding */
    margin-top: 8px; /* smaller margin */
    border: none;
    border-radius: 10px;
    font-size: 14px;
    cursor: pointer;
    font-weight: bold;
    box-shadow: 0 4px 10px rgba(37,99,235,0.3);
    transition: background 0.3s, transform 0.2s, box-shadow 0.3s;
}

button:hover {
    background-color: #f0f0f0;
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(37,99,235,0.4);
}

/* Info message */
.info_msg {
    color: #ffdd57;
    font-weight: bold;
    text-align: center;
    margin-bottom: 10px; /* smaller margin */
}

/* Paragraph / login link */
p {
    text-align: center;
    margin-top: 12px;
    color: #fff;
    font-size: 13px;
}

p a {
    color: #fff;
    text-decoration: underline;
    font-weight: bold;
}

p a:hover {
    color: #ffd700;
}
</style>
</head>
<body>

<div class="card">
    <h2>Student Registration</h2>

    <?php if($info_msg) echo '<div class="info_msg">'.$info_msg.'</div>'; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="address" placeholder="Address">
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
        <p>Already have an account? <a href="login.php">Login Here</a></p>
    </form>
</div>

</body>
</html>
