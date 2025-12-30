<?php
include("../db/config.php");

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $gender = $_POST['gender'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into students table
    $insert_student = mysqli_query($conn, "INSERT INTO students(full_name,email,phone,address,gender)
                                           VALUES('$name','$email','$phone','$address','$gender')");
    $student_id = mysqli_insert_id($conn);

    // Insert into login table
    mysqli_query($conn, "INSERT INTO student_login(student_id,username,password)
                         VALUES('$student_id','$username','$password')");

    echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
}
?>
<style>
    /* General body styling */
body {
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Container for the form */
form {
    background: #ffffff;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    width: 350px;
}

/* Form heading */
h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

/* Input fields and select box */
input[type="text"],
input[type="email"],
input[type="password"],
select {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    transition: 0.3s;
}

/* Focus effect */
input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus,
select:focus {
    border-color: #007bff;
    outline: none;
}

/* Button styling */
button {
    width: 100%;
    padding: 12px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #0056b3;
}

/* Placeholder text styling */
::placeholder {
    color: #aaa;
}

/* Optional: style select dropdown */
select {
    background-color: #fff;
    cursor: pointer;
}
.card{background:#fff; border:1px solid #eaeef7; border-radius:18px; padding:18px;
              box-shadow:0 10px 22px rgba(0,0,0,.06);}

</style>
<div class="card">
<h2>Student Registration</h2>
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="phone" placeholder="Phone"><br>
    <input type="text" name="address" placeholder="Address"><br>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select><br>
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="register">Register</button><br><br>
    Already Have A Account? <a href="login.php"> Sign up </a>
</form>
</div>
