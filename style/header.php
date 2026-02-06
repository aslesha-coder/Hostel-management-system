<?php
// student/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Student";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Panel</title>

    <style>
        :root{
            --bg:#f6f7fb;
            --card:#ffffff;
            --text:#0f172a;
            --muted:#64748b;
            --primary:#2563eb;
            --primary2:#1d4ed8;
            --border:#e8ecf6;
        }

        *{box-sizing:border-box}

        body{
            margin:0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            background:var(--bg);
            color:var(--text);
        }

        /* NAVBAR */
        .nav{
            position:sticky;
            top:0;
            z-index:100;
            background:rgba(255,255,255,.9);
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
        }
        .logo{
            width:34px;
            height:34px;
            border-radius:12px;
            background:linear-gradient(135deg,#111827,#334155);
            display:grid;
            place-items:center;
            color:#fff;
            font-size:14px;
        }
        .brand small{
            display:block;
            font-size:12px;
            color:var(--muted);
            font-weight:800;
        }

        .nav-links{
            display:flex;
            align-items:center;
            gap:10px;
            flex-wrap:wrap;
        }
        .nav-links a{
            text-decoration:none;
            font-weight:900;
            font-size:13px;
            color:var(--text);
            padding:9px 12px;
            border-radius:999px;
            transition:.2s;
        }
        .nav-links a:hover{
            background:#f1f5f9;
        }
        .nav-links a.primary{
            background:var(--primary);
            color:#fff;
        }
        .nav-links a.primary:hover{
            background:var(--primary2);
        }

        /* Page wrapper */
        .wrap{
            max-width:1100px;
            margin:24px auto;
            padding:0 16px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="nav">
    <div class="nav-inner">
        <div class="brand">
            <div class="logo">H</div>
            <div>
                Wow Residency 
                <small>Student Panel</small>
            </div>
        </div>

        <div class="nav-links">
            <a href="../index.php">Home</a>
            <a href="rooms.php">Rooms</a>
            <a href="menu.php">Menu</a>
            <a href="announcements.php">Announcements</a>
            <a href="complaints.php">Complaints</a>
            <a href="application_status.php">Status</a>
            <a class="primary" href="../auth/logout.php">Logout</a>
        </div>
    </div>
</div>

<div class="wrap">
