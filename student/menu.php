<?php
include("../db/config.php");
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch weekly menu in correct day order
$menus = mysqli_query($conn, "
    SELECT * FROM menu
    ORDER BY FIELD(day,'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Weekly Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6fb;
    font-family:system-ui;
    color:#0f172a;
    margin:0;
}

.wrap{
    max-width:1200px;
    margin:30px auto;
    padding:0 20px;
}

/* Header */
.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:14px;
    margin-bottom:30px;
}

h1{
    margin:0;
    font-size:28px;
    font-weight:900;
    color:#2563eb;
}

.sub{
    color:#64748b;
    font-weight:600;
    font-size:14px;
}

/* Back Button */
.back-btn{
    text-decoration:none;
    font-weight:800;
    padding:12px 18px;
    border-radius:16px;
    border:1px solid #2563eb;
    color:#2563eb;
    background:#fff;
    transition:.25s;
}
.back-btn:hover{
    background:#2563eb;
    color:#fff;
}

/* Grid */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:24px;
}

/* Card */
.card{
    background:#fff;
    border-radius:20px;
    padding:22px;
    box-shadow:0 12px 26px rgba(0,0,0,.07);
    border:none;
    transition:.25s;
}
.card:hover{
    transform:translateY(-4px);
}

/* Day Header */
.day{
    font-size:18px;
    font-weight:900;
    color:#2563eb;
    margin-bottom:12px;
    display:flex;
    align-items:center;
    gap:8px;
}
.day::before{
    content:"";
    width:10px;
    height:10px;
    border-radius:50%;
    background:#2563eb;
}

/* Meal box */
.meal{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:16px;
    padding:14px;
    margin-top:12px;
}

.meal h3{
    font-size:13px;
    font-weight:900;
    margin:0;
    color:#334155;
    text-transform:uppercase;
}

.meal p{
    margin:6px 0 0;
    font-size:14px;
    font-weight:600;
    line-height:1.5;
}

/* Note */
.note{
    margin-top:14px;
    font-size:12px;
    color:#64748b;
    font-weight:600;
}
</style>
</head>

<body>

<div class="wrap">

    <!-- Header -->
    <div class="top">
        <div>
            <h1>🍽️ Weekly Hostel Menu</h1>
            <div class="sub">Breakfast, Lunch & Dinner Schedule</div>
        </div>

        <!-- ✅ FIXED PATH -->
        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Menu Grid -->
    <div class="grid">

        <?php if (mysqli_num_rows($menus) == 0) { ?>
            <div class="card">
                <div class="day">Menu Not Available</div>
                <p class="sub">Admin has not added the weekly menu yet.</p>
            </div>
        <?php } ?>

        <?php while($row = mysqli_fetch_assoc($menus)) { ?>
            <div class="card">
                <div class="day"><?= htmlspecialchars($row['day']) ?></div>

                <div class="meal">
                    <h3>Breakfast</h3>
                    <p><?= nl2br(htmlspecialchars($row['breakfast'])) ?></p>
                </div>

                <div class="meal">
                    <h3>Lunch</h3>
                    <p><?= nl2br(htmlspecialchars($row['lunch'])) ?></p>
                </div>

                <div class="meal">
                    <h3>Dinner</h3>
                    <p><?= nl2br(htmlspecialchars($row['dinner'])) ?></p>
                </div>

                <div class="note">
                    Note: Menu may change based on availability.
                </div>
            </div>
        <?php } ?>

    </div>

</div>

</body>
</html>
