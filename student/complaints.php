<?php
session_start();
include("../db/config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/student_login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];
$error = "";
$success = "";
$complaint = ""; // initialize to avoid undefined variable

// Submit complaint
if (isset($_POST['submit_complaint'])) {
    $complaint = mysqli_real_escape_string($conn, trim($_POST['complaint']));

    if ($complaint == "") {
        $error = "Please write your complaint.";
    } else {
        $subject = "Student Complaint"; // default subject
        $description = $complaint;

        $insert = mysqli_query($conn, "
            INSERT INTO complaints (student_id, subject, description, status)
            VALUES ($student_id, '$subject', '$description', 'Pending')
        ");

        // if ($insert) {
        //     $success = "Complaint submitted successfully.";
        //     $complaint = ""; // clear textarea
        // } else {
        if ($insert) {

    // 🔔 ADMIN NOTIFICATION
    mysqli_query($conn, "
        INSERT INTO admin_notifications (type, message)
        VALUES (
            'complaint',
            'New complaint submitted by Student ID: $student_id'
        )
    ");

    $success = "Complaint submitted successfully.";
    $complaint = ""; // clear textarea
} else {

            $error = "Database error: " . mysqli_error($conn);
        }
    }
}

// Fetch own complaints
$complaints = mysqli_query($conn, "
    SELECT *
    FROM complaints
    WHERE student_id = $student_id
    ORDER BY complaint_id DESC
");

if (!$complaints) {
    die("Database query failed: " . mysqli_error($conn));
}
?>




<!DOCTYPE html>
<html>
<head>
    <title>Complaints</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family:'Inter', system-ui, -apple-system, BlinkMacSystemFont, Arial, sans-serif;
            background:#f6f7fb;
            margin:0;
        }
        .wrap{
            max-width:980px;
            margin:28px auto;
            padding:0 16px;
        }
        .top-bar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:16px;
        }
        h1 {
            margin:0;
            font-size:28px;
            font-weight:900;
            color:#2563eb;
        }
        .sub {
            margin-top:4px;
            font-size:14px;
            font-weight:600;
            color:#64748b;
        }
        .back-btn {
            text-decoration:none;
            font-weight:800;
            padding:10px 16px;
            border-radius:14px;
            border:1px solid #2563eb;
            color:#2563eb;
            background:#fff;
            transition:.25s;
        }
        .back-btn:hover {
            background:#2563eb;
            color:#fff;
        }
        .card{
            background:#fff;
            border:1px solid #e5eaf4;
            border-radius:18px;
            padding:20px;
            box-shadow:0 12px 24px rgba(0,0,0,.06);
            margin-top:16px;
        }
        label{
            font-weight:800;
            color:#0f172a;
            font-size:14px;
        }
        textarea{
            width:100%;
            border-radius:14px;
            border:1px solid #e2e8f0;
            padding:12px;
            font-size:14px;
            outline:none;
            margin-top:8px;
        }
        .btn{
            display:inline-block;
            margin-top:12px;
            padding:12px 20px;
            border-radius:14px;
            border:0;
            background:#2563eb;
            color:#fff;
            font-weight:900;
            cursor:pointer;
            transition:.25s;
        }
        .btn:hover{ background:#1d4ed8; }
        .alert{
            margin-top:12px;
            padding:12px 16px;
            border-radius:14px;
            font-weight:800;
        }
        .danger{background:#ffecec; color:#b42318; border:1px solid #ffd1d1;}
        .success{background:#e8fff2; color:#0a7a3f; border:1px solid #b7f0cf;}
        .badge{
            padding:7px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:800;
        }
        .b-pending{background:#fff7ed; color:#9a3412; border:1px solid #fed7aa;}
        .b-progress{background:#eef2ff; color:#3730a3; border:1px solid #c7d2fe;}
        .b-resolved{background:#e8fff2; color:#0a7a3f; border:1px solid #b7f0cf;}
        .msg{margin-top:8px; color:#334155; font-weight:600; line-height:1.6;}
        .reply{margin-top:10px; background:#f8fafc; border:1px solid #e2e8f0; padding:12px; border-radius:14px;}
        .reply h4{margin:0 0 6px; font-size:13px; font-weight:900; color:#0f172a;}
        .muted{color:#64748b; font-weight:600; font-size:13px;}
    </style>
</head>
<body>
<div class="wrap">

    <div class="top-bar">
        <div>
            <h1>Complaints</h1>
            <div class="sub">Submit your issue and track admin response.</div>
        </div>
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <?php if ($error) { ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php } ?>
    <?php if ($success) { ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php } ?>

    <!-- Complaint Form -->
    <div class="card">
        <form method="post">
            <label>Write your complaint</label>
            <textarea name="complaint" rows="4" placeholder="Example: Water problem on 2nd floor..." required></textarea>
            <button class="btn" type="submit" name="submit_complaint">Submit Complaint</button>
        </form>
    </div>

    <!-- List of Complaints -->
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
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <div class="muted">Complaint ID: <?= (int)$c['complaint_id'] ?></div>
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($st) ?></span>
            </div>

            <div class="msg"><?= nl2br(htmlspecialchars($c['description'])) ?></div>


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
