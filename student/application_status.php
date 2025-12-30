<?php
include("../db/config.php");

include("../style/header.php");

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
<html>
<head>
    <title>My Application Status</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial; background:#f6f7fb; margin:0;}
        .wrap{max-width:700px; margin:40px auto; padding:0 16px;}
        h1{margin:0; font-size:24px; font-weight:950; color:#0f172a;}
        .sub{margin-top:6px; color:#64748b; font-weight:650;}
        .card{margin-top:18px; background:#fff; border:1px solid #eaeef7; border-radius:18px;
              padding:22px; box-shadow:0 12px 26px rgba(0,0,0,.07);}
        .status{display:inline-block; padding:10px 14px; border-radius:999px;
                font-weight:950; font-size:14px;}
        .pending{background:#fff7ed; color:#9a3412; border:1px solid #fed7aa;}
        .approved{background:#e8fff2; color:#0a7a3f; border:1px solid #b7f0cf;}
        .rejected{background:#ffecec; color:#b42318; border:1px solid #ffd1d1;}
        .removed{background:#f1f5f9; color:#334155; border:1px solid #e2e8f0;}
        .row{margin-top:16px; font-weight:700; color:#0f172a;}
        .note{margin-top:10px; font-size:13px; color:#64748b; line-height:1.6;}
        .btn{display:inline-block; margin-top:18px; padding:12px 16px; border-radius:14px;
             background:#2563eb; color:#fff; font-weight:950; text-decoration:none;}
    </style>
</head>
<body>
<div class="wrap">
    <h1>My Hostel Application</h1>
    <div class="sub">Track your hostel application status here.</div>

    <?php if (!$app) { ?>
        <div class="card">
            <p class="row">No application found</p>
            <p class="note">
                You have not applied for hostel yet.
            </p>
            <a class="btn" href="apply_hostel.php">Apply for Hostel</a>
        </div>
    <?php } else { ?>

        <?php
            $status = $app['status'];
            $cls = "pending";
            if ($status == "Approved") $cls = "approved";
            if ($status == "Rejected") $cls = "rejected";
            if ($status == "Removed")  $cls = "removed";
        ?>

        <div class="card">
            <span class="status <?= $cls ?>"><?= htmlspecialchars($status) ?></span>

            <?php if ($status == "Approved") { ?>
                <div class="row">Assigned Room: <?= htmlspecialchars($app['room_number']) ?></div>
                <p class="note">
                    🎉 Congratulations! Your hostel application has been approved.
                    Please contact the hostel office for further instructions.
                </p>
            <?php } elseif ($status == "Pending") { ?>
                <p class="note">
                    ⏳ Your application is currently under review.
                    Please wait for admin approval.
                </p>
            <?php } elseif ($status == "Rejected") { ?>
                <p class="note">
                    ❌ Your application was rejected.
                    You may apply again later if seats become available.
                </p>
            <?php } elseif ($status == "Removed") { ?>
                <p class="note">
                    ℹ️ You were removed from the assigned room by admin.
                    Please contact the hostel office for clarification.
                </p>
            <?php } ?>
        </div>

    <?php } ?>
</div>
</body>
</html>