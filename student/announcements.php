<?php
include("../db/config.php");
include("../style/header.php");

// Optional: protect student login
// if (!isset($_SESSION['student_id'])) {
//     header("Location: ../auth/student_login.php");
//     exit();
// }

$ann = mysqli_query($conn, "SELECT * FROM announcements ORDER BY announcement_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hostel Announcements</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial; background:#f6f7fb; margin:0;}
        .wrap{max-width:980px; margin:30px auto; padding:0 16px;}
        .top{display:flex; justify-content:space-between; align-items:flex-end; gap:12px; flex-wrap:wrap;}
        h1{margin:0; font-size:24px; font-weight:950; color:#0f172a;}
        .sub{margin-top:6px; color:#64748b; font-weight:650; font-size:14px;}
        .card{background:#fff; border:1px solid #eaeef7; border-radius:18px; padding:16px;
              box-shadow:0 10px 22px rgba(0,0,0,.06); margin-top:14px;}
        .title{font-size:16px; font-weight:950; color:#0f172a; margin:0;}
        .meta{margin-top:6px; color:#64748b; font-size:12px; font-weight:700;}
        .msg{margin-top:10px; color:#0f172a; font-weight:650; line-height:1.7;}
        .empty{margin-top:14px; padding:18px; background:#fff; border:1px solid #eaeef7; border-radius:18px;
               box-shadow:0 10px 22px rgba(0,0,0,.06); color:#64748b; font-weight:700;}
               .nav{
      position:sticky;
      top:0;
      z-index:10;
      background:rgba(255,255,255,.85);
      backdrop-filter: blur(10px);
      border-bottom:1px solid var(--border);
    }
    .nav-inner{
      max-width:1100px;
      margin:0 auto;
      padding:14px 16px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
    }
    .brand{
      display:flex;
      align-items:center;
      gap:10px;
      font-weight:950;
      letter-spacing:.2px;
    }
    .logo{
      width:34px;
      height:34px;
      border-radius:12px;
      background:linear-gradient(135deg, #111827, #334155);
      display:grid;
      place-items:center;
      color:#fff;
      font-size:14px;
      box-shadow: 0 8px 16px rgba(0,0,0,.12);
    }
    .brand small{
      display:block;
      font-weight:800;
      color:var(--muted);
      font-size:12px;
      margin-top:2px;
    }
    .nav-links{
      display:flex;
      align-items:center;
      gap:10px;
      flex-wrap:wrap;
      justify-content:flex-end;
    }
    .nav-links a{
      text-decoration:none;
      font-weight:900;
      font-size:13px;
      color:var(--text);
      padding:9px 12px;
      border-radius:999px;
      border:1px solid transparent;
      transition:.2s;
    }
    .nav-links a:hover{
      background:#fff;
      border-color:var(--border);
      box-shadow: 0 8px 14px rgba(0,0,0,.06);
    }
    .nav-links a.primary{
      background:var(--primary);
      color:#fff;
      border-color:transparent;
    }
    .nav-links a.primary:hover{ background:var(--primary2); }

        .badge{display:inline-block; font-size:12px; font-weight:900; padding:6px 10px; border-radius:999px;
               background:#eef2ff; color:#3730a3; margin-left:8px;}
    </style>
</head>
<body>

<div class="wrap">

    <div class="top">
        <div>
            <h1>Announcements <span class="badge">Hostel</span></h1>
            <div class="sub">Latest notices and updates from the hostel administration.</div>
        </div>
        <!-- Optional back button -->
        <!-- <a href="student_dashboard.php" style="text-decoration:none;font-weight:900;color:#2563eb;">← Back</a> -->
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
