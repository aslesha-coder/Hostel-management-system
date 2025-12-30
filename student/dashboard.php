<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Student";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Dashboard</title>
  <style>
    :root{
      --bg:#f6f7fb;
      --card:#ffffff;
      --text:#0f172a;
      --muted:#64748b;
      --primary:#2563eb;
      --primary2:#1d4ed8;
      --border:#e8ecf6;
      --shadow: 0 14px 30px rgba(0,0,0,.08);
      --radius:18px;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background:var(--bg);
      color:var(--text);
    }

    /* Top Nav */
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

    /* Main */
    .wrap{
      max-width:1100px;
      margin:22px auto 28px;
      padding:0 16px;
    }
    .welcome{
      margin:8px 0 18px;
      display:flex;
      align-items:flex-end;
      justify-content:space-between;
      gap:10px;
      flex-wrap:wrap;
    }
    .welcome h2{
      margin:0;
      font-size:18px;
      font-weight:950;
    }
    .welcome p{
      margin:6px 0 0;
      color:var(--muted);
      font-weight:650;
      font-size:13px;
    }

    .hero{
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap:16px;
      align-items:stretch;
    }
    .card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
    }

    /* Left hero card */
    .hero-left{
      padding:20px;
    }
    .hero-title{
      margin:0;
      font-size:22px;
      font-weight:980;
      line-height:1.25;
    }
    .hero-sub{
      margin:10px 0 0;
      color:var(--muted);
      font-weight:650;
      line-height:1.6;
      font-size:14px;
      max-width:52ch;
    }
    .btn-row{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      margin-top:16px;
    }
    .btn{
      display:inline-block;
      text-decoration:none;
      font-weight:950;
      font-size:14px;
      padding:12px 14px;
      border-radius:14px;
      border:2px solid transparent;
      transition:.2s;
    }
    .btn.primary{
      background:var(--primary);
      color:#fff;
    }
    .btn.primary:hover{ background:var(--primary2); }
    .btn.outline{
      background:#fff;
      color:var(--primary);
      border-color:var(--primary);
    }
    .btn.outline:hover{
      background:#eff6ff;
    }

    /* Right image card */
    .hero-right{
      padding:14px;
      display:flex;
      flex-direction:column;
      gap:10px;
    }
    .photo-box{
  border-radius:16px;
  border:1px dashed #cbd5e1;
  background:linear-gradient(180deg, #f8fafc, #ffffff);
  background-image: url("../style/build.jpeg");
  background-position: center 20%;
  background-repeat: no-repeat;
  background-size: cover;   /* 🔥 CHANGE THIS */
  height:260px;
}
    

    /* Quick cards row (optional small links) */
    .quick{
      margin-top:16px;
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap:12px;
    }
    .quick a{
      display:block;
      padding:14px;
      border-radius:16px;
      border:1px solid var(--border);
      background:#fff;
      text-decoration:none;
      box-shadow: 0 10px 20px rgba(0,0,0,.05);
      transition:.2s;
      color:var(--text);
    }
    .quick a:hover{ transform:translateY(-2px); box-shadow: 0 14px 26px rgba(0,0,0,.07); }
    .quick .t{font-weight:950; margin:0 0 4px;}
    .quick .d{color:var(--muted); font-weight:650; font-size:13px; margin:0;}

    /* Footer/contact */
    .footer{
      margin-top:18px;
      padding:16px;
      border-radius:18px;
      border:1px solid var(--border);
      background:#fff;
      box-shadow: 0 10px 22px rgba(0,0,0,.05);
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:12px;
    }
    .footer h3{
      margin:0 0 8px;
      font-size:14px;
      font-weight:950;
    }
    .footer .line{
      margin:6px 0;
      color:var(--muted);
      font-weight:650;
      font-size:13px;
    }
    .social{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      margin-top:8px;
    }
    .social a{
      text-decoration:none;
      font-weight:900;
      font-size:12px;
      padding:9px 12px;
      border-radius:999px;
      border:1px solid var(--border);
      color:var(--text);
      background:#f8fafc;
    }

    @media (max-width: 900px){
      .hero{ grid-template-columns:1fr; }
      .photo-box{ height:220px; }
      .footer{ grid-template-columns:1fr; }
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
        Hostel
        <small>Student Dashboard</small>
      </div>
    </div>

    <div class="nav-links">
      <a href="dashboard.php">Home</a>
      <a href="menu.php">Menu</a>
      <a href="room_types.php">Room</a>
      <a href="announcements.php">Notice</a>
      <a href="complaints.php">Contact</a>
      <a class="primary" href="../auth/logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="wrap">
  <div class="welcome">
    <div>
      <h2>Welcome, <?= htmlspecialchars($username) ?> 👋</h2>
      <p>A safe, comfortable & happy place to live and study.</p>
    </div>
    <div style="color:#64748b;font-weight:800;font-size:13px;">
      Tip: Check your application status anytime.
      <a href="application_status.php" style="margin-left:6px;color:#2563eb;font-weight:950;text-decoration:none;">View Status</a>
    </div>
  </div>

  <!-- HERO -->
  <div class="hero">
    <div class="card hero-left">
      <h1 class="hero-title">A safe, comfortable & happy place to live.</h1>
      <p class="hero-sub">
        Choose your room type, check weekly menu, submit complaints, and stay updated with hostel announcements.
      </p>

      <div class="btn-row">
        <a class="btn primary" href="apply.php">Book a room</a>
        <a class="btn outline" href="complaints.php">Complain / Review</a>
      </div>
    </div>

    <div class="card hero-right">
      <div class="photo-box">Photo</div>
      
    </div>
  </div>

  <!-- QUICK LINKS (optional but matches your sketch nicely) -->
  <div class="quick">
    <a href="rooms.php">
      <p class="t">Browse Rooms</p>
      <p class="d">See 3 room types, prices & facilities.</p>
    </a>
    <a href="menu.php">
      <p class="t">Weekly Menu</p>
      <p class="d">Breakfast, lunch & dinner schedule.</p>
    </a>
    <a href="announcements.php">
      <p class="t">Announcements</p>
      <p class="d">Latest hostel notices and updates.</p>
    </a>
    <a href="application_status.php">
      <p class="t">Application Status</p>
      <p class="d">Pending / Approved / Rejected status.</p>
    </a>
  </div>

  <!-- CONTACT / FOOTER -->
  <div class="footer">
    <div>
      <h3>Address</h3>
      <div class="line">Wow Hostel, Baneshwor, Thapatali, Sadobato</div>
      <div class="line">Nepal</div>
    </div>

    <div>
      <h3>Contact</h3>
      <div class="line"><strong>Hostel Phone:</strong> +977-9800000000</div>
      <div class="line"><strong>Contact Person:</strong> Nishchaya KC </div>

      <div class="social">
        <a href="#" onclick="return false;">Facebook</a>
        <a href="#" onclick="return false;">Instagram</a>
        <a href="#" onclick="return false;">YouTube</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>