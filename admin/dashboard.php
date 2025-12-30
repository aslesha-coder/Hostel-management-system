<?php
include("../db/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/login.php");
    exit();
}

$students_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$rooms_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rooms"))['total'];
$applications_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM applications WHERE status='Pending'"))['total'];
$complaints_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE status='Pending'"))['total'];

$students = mysqli_query($conn, "SELECT * FROM students ORDER BY student_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6fb;
    font-family: system-ui, Arial, sans-serif;
}

/* Navbar */
.navbar{
    box-shadow:0 6px 16px rgba(0,0,0,.08);
}

/* Cards */
.stat-card{
    border:none;
    border-radius:18px;
    color:#fff;
    padding:20px;
    box-shadow:0 12px 28px rgba(0,0,0,.12);
}
.stat-card h6{
    opacity:.85;
    font-weight:700;
}
.stat-card h2{
    font-weight:900;
    margin-top:10px;
}

/* Gradients */
.bg-blue{ background:linear-gradient(135deg,#2563eb,#1d4ed8); }
.bg-green{ background:linear-gradient(135deg,#16a34a,#15803d); }
.bg-orange{ background:linear-gradient(135deg,#f59e0b,#d97706); }
.bg-red{ background:linear-gradient(135deg,#dc2626,#b91c1c); }

/* Table */
.table-card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 10px 22px rgba(0,0,0,.06);
}
.table thead{
    background:#2563eb;
    color:#fff;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">🏠 Hostel Admin</a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="applications.php">Applications</a></li>
        <li class="nav-item"><a class="nav-link" href="complaints.php">Complaints</a></li>
        <li class="nav-item"><a class="nav-link" href="announcements.php">Announcements</a></li>
        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Logout</a></li>
    </ul>
</div>
</nav>

<div class="container mt-4">

<h3 class="fw-bold mb-4">Dashboard Overview</h3>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-blue">
            <h6>Total Students</h6>
            <h2><?= $students_count ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-green">
            <h6>Total Rooms</h6>
            <h2><?= $rooms_count ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-orange">
            <h6>Pending Applications</h6>
            <h2><?= $applications_pending ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-red">
            <h6>Pending Complaints</h6>
            <h2><?= $complaints_pending ?></h2>
        </div>
    </div>
</div>

<!-- STUDENT TABLE -->
<div class="table-card">
<h5 class="fw-bold mb-3">Student Details</h5>

<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
        </tr>
    </thead>
    <tbody>
    <?php $i=1; while($row=mysqli_fetch_assoc($students)){ ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>
</div>

</div>

</body>
</html>
