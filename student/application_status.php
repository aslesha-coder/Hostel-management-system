<?php
session_start();
include("../db/config.php");

// Require student login
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/student_login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];

// Fetch latest application of this student
$appQ = mysqli_query($conn, "
    SELECT a.application_id, a.status, r.room_number
    FROM applications a
    LEFT JOIN rooms r ON a.room_id = r.room_id
    WHERE a.student_id = $student_id
    ORDER BY a.application_id DESC
    LIMIT 1
");

$app = (mysqli_num_rows($appQ) > 0) ? mysqli_fetch_assoc($appQ) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Application Status</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{
    font-family:system-ui,Arial;
    background:#f6f7fb;
    margin:0;
}
.wrap{
    max-width:720px;
    margin:40px auto;
    padding:0 16px;
}
.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
}
h1{
    margin:0;
    font-size:24px;
    font-weight:900;
    color:#0f172a;
}
.back{
    text-decoration:none;
    font-weight:800;
    color:#2563eb;
}
.card{
    margin-top:20px;
    background:#fff;
    border-radius:18px;
    padding:22px;
    border:1px solid #eaeef7;
    box-shadow:0 12px 26px rgba(0,0,0,.07);
}
.btn{
    display:inline-block;
    margin-top:18px;
    padding:12px 18px;
    border-radius:14px;
    background:#2563eb;
    color:#fff;
    font-weight:900;
    text-decoration:none;
}
.btn:hover{
    background:#1d4ed8;
}
.back-btn{
    text-decoration:none;
    font-weight:800;
    padding:10px 16px;
    border-radius:14px;
    border:1px solid #2563eb;
    color:#2563eb;
    background:#fff;
    transition:.25s;
}
.back-btn:hover{
    background:#2563eb;
    color:#fff;
}


.badge{
    display:inline-block;
    padding:10px 14px;
    border-radius:999px;
    font-weight:900;
    font-size:14px;
}
.pending{background:#fff7ed;color:#9a3412;border:1px solid #fed7aa;}
.approved{background:#e8fff2;color:#0a7a3f;border:1px solid #b7f0cf;}
.rejected{background:#ffecec;color:#b42318;border:1px solid #ffd1d1;}
.removed{background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;}
.note{
    margin-top:14px;
    color:#475569;
    font-weight:650;
    line-height:1.6;
}
</style>
</head>

<body>
<div class="wrap">

<div class="top">
    <h1>My Hostel Application</h1>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>



    <?php if (!$app) { ?>

        <div class="card">
            <p class="note">
                You have not applied for hostel yet.<br>
                Please go to the Apply Hostel page to submit your application.
            </p>
        </div>

    <?php } else {

        $status = $app['status'];
        $cls = "pending";
        if ($status === "Approved") $cls = "approved";
        if ($status === "Rejected") $cls = "rejected";
        if ($status === "Removed")  $cls = "removed";
    ?>

        <div class="card">
            <span class="badge <?= $cls ?>"><?= htmlspecialchars($status) ?></span>

            <?php if ($status === "Approved") { ?>
                <p class="note">
                    🎉 <strong>Congratulations!</strong><br>
                    Your application has been approved.<br>
                    <strong>Room Number:</strong> <?= htmlspecialchars($app['room_number']) ?>
                </p>

            <?php } elseif ($status === "Pending") { ?>
                <p class="note">
                    ⏳ Your application is currently under review.<br>
                    Please wait for admin approval.
                </p>

            <?php } elseif ($status === "Rejected") { ?>
                <p class="note">
                    ❌ Your application was rejected.<br>
                    You may apply again if seats become available.
                </p>

            <?php } elseif ($status === "Removed") { ?>
                <p class="note">
                    ℹ️ You were removed from the assigned room by admin.<br>
                    Please contact the hostel office.
                </p>
            <?php } ?>
        </div>

    <?php } ?>

</div>
</body>
</html>
