<?php
include("../db/config.php");

include("../style/header.php");

// Require student login
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/student_login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];
$error = "";
$success = "";

// Submit complaint
if (isset($_POST['submit_complaint'])) {
    $complaint = mysqli_real_escape_string($conn, trim($_POST['complaint']));

    if ($complaint == "") {
        $error = "Please write your complaint.";
    } else {
        // If your column is named complaint_text instead of complaint, change below
        mysqli_query($conn, "
            INSERT INTO complaints (student_id, complaint, status)
            VALUES ($student_id, '$complaint', 'Pending')
        ");
        $success = "Complaint submitted successfully.";
    }
}

// Fetch own complaints
$complaints = mysqli_query($conn, "
    SELECT * FROM complaints
    WHERE student_id = $student_id
    ORDER BY complaint_id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Complaints</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial; background:#f6f7fb; margin:0;}
        .wrap{max-width:980px; margin:28px auto; padding:0 16px;}
        h1{margin:0; font-size:24px; font-weight:950; color:#0f172a;}
        .sub{margin-top:6px; color:#64748b; font-weight:650; font-size:14px;}
        .card{background:#fff; border:1px solid #eaeef7; border-radius:18px; padding:16px;
              box-shadow:0 10px 22px rgba(0,0,0,.06); margin-top:14px;}
        label{font-weight:850; color:#0f172a; font-size:13px;}
        textarea{width:100%; border-radius:14px; border:1px solid #e2e8f0; padding:12px;
                 font-size:14px; outline:none; margin-top:8px;}
        .btn{display:inline-block; margin-top:10px; padding:12px 14px; border-radius:14px;
             border:0; background:#2563eb; color:#fff; font-weight:950; cursor:pointer;}
        .alert{margin-top:14px; padding:12px 14px; border-radius:14px; font-weight:800;}
        .danger{background:#ffecec; color:#b42318; border:1px solid #ffd1d1;}
        .success{background:#e8fff2; color:#0a7a3f; border:1px solid #b7f0cf;}
        .row{display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:center;}
        .badge{padding:7px 10px; border-radius:999px; font-size:12px; font-weight:950;}
        .b-pending{background:#fff7ed; color:#9a3412; border:1px solid #fed7aa;}
        .b-progress{background:#eef2ff; color:#3730a3; border:1px solid #c7d2fe;}
        .b-resolved{background:#e8fff2; color:#0a7a3f; border:1px solid #b7f0cf;}
        .msg{margin-top:10px; color:#0f172a; font-weight:650; line-height:1.7;}
        .reply{margin-top:10px; background:#f8fafc; border:1px solid #e2e8f0; padding:12px; border-radius:14px;}
        .reply h4{margin:0 0 6px; font-size:13px; font-weight:950; color:#0f172a;}
        .muted{color:#64748b; font-weight:700; font-size:13px;}
    </style>
</head>
<body>
<div class="wrap">
    <h1>Complaints</h1>
    <div class="sub">Submit your issue and track admin response.</div>

    <?php if ($error) { ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php } ?>
    <?php if ($success) { ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php } ?>

    <div class="card">
        <form method="post">
            <label>Write your complaint</label>
            <textarea name="complaint" rows="4" placeholder="Example: Water problem on 2nd floor..." required></textarea>
            <button class="btn" type="submit" name="submit_complaint">Submit Complaint</button>
        </form>
    </div>

    <?php if (mysqli_num_rows($complaints) == 0) { ?>
        <div class="card">
            <div class="muted">You have not submitted any complaints yet.</div>
        </div>
    <?php } ?>

    <?php while($c = mysqli_fetch_assoc($complaints)) {
        $st = $c['status'] ?? 'Pending';
        $badgeClass = "b-pending";
        if ($st == "In Progress") $badgeClass = "b-progress";
        if ($st == "Resolved") $badgeClass = "b-resolved";
    ?>
        <div class="card">
            <div class="row">
                <div class="muted">Complaint ID: <?= (int)$c['complaint_id'] ?></div>
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($st) ?></span>
            </div>

            <div class="msg"><?= nl2br(htmlspecialchars($c['complaint'])) ?></div>

            <div class="reply">
                <h4>Admin Reply</h4>
                <?php if (!empty($c['admin_reply'])) { ?>
                    <div><?= nl2br(htmlspecialchars($c['admin_reply'])) ?></div>
                <?php } else { ?>
                    <div class="muted">No reply yet.</div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
</body>
</html>