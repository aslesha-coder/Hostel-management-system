<?php
include("../db/config.php"); // Keep this for DB connection

// Fetch announcements
$ann = mysqli_query($conn, "SELECT * FROM announcements ORDER BY announcement_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hostel Announcements</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:'Inter', system-ui,Arial,sans-serif; background:#f4f6fb; margin:0;}
        .wrap{max-width:980px; margin:30px auto; padding:0 16px;}

        /* Header section */
        .header{display:flex; justify-content:space-between; align-items:flex-end; gap:12px; flex-wrap:wrap;}
        h1{margin:0; font-size:28px; font-weight:950; color:#2563eb;}
        .sub{margin-top:6px; color:#64748b; font-weight:650; font-size:14px;}
        .btn-dashboard {
            text-decoration: none;
            background: #2563eb;
            color: #fff;
            padding: 10px 16px;
            border-radius: 14px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-dashboard:hover { background: #1d4ed8; }

        /* Announcement cards */
        .card{background:#fff; border:1px solid #eaeef7; border-radius:18px; padding:18px;
              box-shadow:0 12px 26px rgba(0,0,0,.07); margin-top:14px;}
        .title{font-size:18px; font-weight:950; color:#0f172a; margin:0;}
        .meta{margin-top:6px; color:#64748b; font-size:12px; font-weight:700;}
        .msg{margin-top:10px; color:#0f172a; font-weight:650; line-height:1.7;}
        .empty{margin-top:14px; padding:18px; background:#fff; border:1px solid #eaeef7; border-radius:18px;
               box-shadow:0 12px 26px rgba(0,0,0,.07); color:#64748b; font-weight:700;}
        .badge{display:inline-block; font-size:12px; font-weight:900; padding:6px 10px; border-radius:999px;
               background:#eef2ff; color:#3730a3; margin-left:8px;}
    </style>
</head>
<body>

<div class="wrap">

    <!-- Header with Back to Dashboard button -->
    <div class="header">
        <div>
            <h1>Announcements <span class="badge">Hostel</span></h1>
            <div class="sub">Latest notices and updates from the hostel administration.</div>
        </div>
        <a href="dashboard.php" class="btn-dashboard">← Back to Dashboard</a>
    </div>

    <?php if (mysqli_num_rows($ann) == 0) { ?>
        <div class="empty">No announcements available right now.</div>
    <?php } ?>

    <?php while($row = mysqli_fetch_assoc($ann)) { ?>
        <div class="card">
            <p class="title"><?= htmlspecialchars($row['title']) ?></p>
            <div class="meta">
                Posted by: <?= htmlspecialchars($row['posted_by']) ?>
                <?php if (isset($row['created_at'])) { ?>
                    • <?= htmlspecialchars($row['created_at']) ?>
                <?php } ?>
            </div>
            <div class="msg"><?= nl2br(htmlspecialchars($row['message'])) ?></div>
        </div>
    <?php } ?>

</div>
</body>
</html>




