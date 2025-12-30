<?php
include("../db/config.php");

include("../style/header.php");

// Optional: protect student login
// if (!isset($_SESSION['student_id'])) {
//     header("Location: ../auth/student_login.php");
//     exit();
// }

// Fetch weekly menu in correct day order
$menus = mysqli_query($conn, "
    SELECT * FROM menu
    ORDER BY FIELD(day,'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hostel Weekly Menu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial; background:#f6f7fb; margin:0;}
        .wrap{max-width:1100px; margin:30px auto; padding:0 16px;}
        .top{display:flex; justify-content:space-between; align-items:flex-end; gap:12px; flex-wrap:wrap;}
        h1{margin:0; font-size:24px; font-weight:950; color:#0f172a;}
        .sub{margin-top:6px; color:#64748b; font-weight:650; font-size:14px;}
        .grid{margin-top:16px; display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:16px;}
        .card{background:#fff; border:1px solid #eaeef7; border-radius:18px; padding:16px;
              box-shadow:0 10px 22px rgba(0,0,0,.06);}
        .day{font-size:16px; font-weight:950; color:#0f172a; margin-bottom:10px;}
        .meal{background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:12px; margin-top:10px;}
        .meal h3{margin:0; font-size:13px; font-weight:950; color:#334155; letter-spacing:.2px;}
        .meal p{margin:6px 0 0; font-size:14px; font-weight:650; color:#0f172a; line-height:1.5;}
        .note{margin-top:14px; font-size:12px; color:#64748b; font-weight:650;}
        .back{display:inline-block; text-decoration:none; font-weight:900; color:#2563eb;}
    </style>
</head>
<body>
<div class="wrap">

    <div class="top">
        <div>
            <h1>Hostel Weekly Menu</h1>
            <div class="sub">Breakfast, Lunch, and Dinner schedule for each day.</div>
        </div>
        <!-- Optional back button -->
        <!-- <a class="back" href="student_dashboard.php">← Back</a> -->
    </div>

    <div class="grid">
        <?php if (mysqli_num_rows($menus) == 0) { ?>
            <div class="card">
                <div class="day">Menu not available</div>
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

                <div class="note">Note: Menu may change based on availability.</div>
            </div>
        <?php } ?>
    </div>

</div>
</body>
</html>
