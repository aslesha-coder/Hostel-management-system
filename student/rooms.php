<?php
// student/room_types.php



// Optional: protect student login
// if (!isset($_SESSION['student_id'])) {
//     header("Location: ../auth/student_login.php");
//     exit();
// }

$roomTypes = [
    "single" => [
        "name" => "Single Room",
        "price" => 12000,
        "tag" => "Best for privacy",
        "short" => "Ideal for students who want a quiet, personal space.",
        "highlights" => ["1 Person", "High Privacy", "Study-friendly"]
    ],
    "double" => [
        "name" => "Double Room",
        "price" => 9000,
        "tag" => "Balanced choice",
        "short" => "Comfortable shared room for two students.",
        "highlights" => ["2 Persons", "Good Value", "Comfortable"]
    ],
    "dorm" => [
        "name" => "Dorm Room",
        "price" => 6500,
        "tag" => "Most affordable",
        "short" => "Budget-friendly shared room with a social environment.",
        "highlights" => ["4–6 Persons", "Low Cost", "Social"]
    ],
];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Room Types</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
<style>
<style>
/* Base */
body{
  font-family:system-ui,Arial;
  background:#f4f6fb;
  margin:0;
  color:#0f172a;
}

/* Container */
.wrap{
  max-width:1100px;
  margin:36px auto;
  padding:0 18px;
}

/* Header */
.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:14px;
  flex-wrap:wrap;
}

h1{
  margin:0;
  font-size:26px;
  font-weight:900;
  color:#2563eb;
}

.sub{
  margin-top:6px;
  color:#64748b;
  font-weight:600;
}

/* Back button */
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

/* Grid */
.grid{
  margin-top:22px;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:22px;
}

/* Cards */
.card{
  background:#ffffff;
  border:1px solid #e5eaf4;
  border-radius:20px;
  padding:20px;
  box-shadow:0 12px 24px rgba(0,0,0,.06);
  transition:.25s;
  position:relative;
  display:flex;
  flex-direction:column;
}

.card:hover{
  transform:translateY(-4px);
  box-shadow:0 20px 36px rgba(0,0,0,.08);
}

/* Badge */
.pill{
  background:#e0e7ff;
  color:#1e3a8a;
  font-weight:800;
  font-size:12px;
  padding:7px 12px;
  border-radius:999px;
  align-self:flex-start;
}

/* Text */
.name{
  font-size:19px;
  font-weight:900;
  margin-top:10px;
}

.price{
  font-size:24px;
  font-weight:950;
  color:#2563eb;
}

.price small{
  font-size:12px;
  color:#64748b;
  font-weight:800;
}

.desc{
  color:#334155;
  line-height:1.6;
  font-weight:600;
}

/* Highlights */
.list{
  margin:14px 0;
  padding:0;
  list-style:none;
  display:flex;
  gap:8px;
  flex-wrap:wrap;
}

.chip{
  background:#f1f5f9;
  border:1px solid #e2e8f0;
  color:#0f172a;
  font-weight:800;
  font-size:12px;
  padding:7px 10px;
  border-radius:999px;
}

/* FIXED View Details Button */
.btn{
  margin-top:auto;
  align-self:center;   /* centers the button horizontally */
  width:fit-content;   /* button wraps text */
  padding:12px 26px;
  background:#2563eb;
  color:#fff;
  border-radius:14px;
  text-decoration:none;
  font-weight:900;
  transition:.25s;
}


.btn:hover{
  background:#1d4ed8;
}
</style>

</style>

</head>
<body>
  <div class="wrap">
<div class="top">
  <div>
    <h1>Choose Your Room Type</h1>
    <div class="sub">We offer 3 room types. Click any card to view details and facilities.</div>
  </div>

  <a href="dashboard.php" class="back-btn">
      ← Back to Dashboard
  </a>
</div>


    <div class="grid">
      <?php foreach($roomTypes as $key => $rt) { ?>
        <div class="card">
          <div class="pill"><?= htmlspecialchars($rt['tag']) ?></div>
          <p class="name"><?= htmlspecialchars($rt['name']) ?></p>
          <p class="price">NPR <?= number_format((int)$rt['price']) ?> <small>/ month</small></p>
          <p class="desc"><?= htmlspecialchars($rt['short']) ?></p>

          <ul class="list">
            <?php foreach($rt['highlights'] as $h) { ?>
              <li class="chip"><?= htmlspecialchars($h) ?></li>
            <?php } ?>
          </ul>

          <a class="btn" href="room_details.php?type=<?= urlencode($key) ?>">View Details</a>
        </div>
      <?php } ?>
    </div>
  </div>
</body>
</html>
