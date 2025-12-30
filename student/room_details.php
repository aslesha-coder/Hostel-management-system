<?php
// student/room_details.php

include("../style/header.php");

$type = isset($_GET['type']) ? $_GET['type'] : "";
$type = strtolower(trim($type));

$types = [
    "single" => [
        "name" => "Single Room",
        "price" => 12000,
        "desc"  => "A quiet and private room designed for focused study and personal comfort.",
        "facilities" => [
            "1 Bed + Mattress",
            "Personal Study Table & Chair",
            "Wardrobe / Storage Space",
            "24/7 Water Supply",
            "Wi-Fi Access",
            "Regular Cleaning (Common Areas)",
            "CCTV Security + Warden Support",
        ],
        "rules" => ["Best for students who prefer privacy", "Limited seats available", "Quiet hours maintained"]
    ],
    "double" => [
        "name" => "Double Room",
        "price" => 9000,
        "desc"  => "A comfortable shared room for two students with balanced privacy and affordability.",
        "facilities" => [
            "2 Beds + Mattresses",
            "Shared Study Setup",
            "Storage Space",
            "24/7 Water Supply",
            "Wi-Fi Access",
            "Regular Cleaning (Common Areas)",
            "CCTV Security + Warden Support",
        ],
        "rules" => ["Good value option", "Ideal for friends / roommates", "Shared responsibility for cleanliness"]
    ],
    "dorm" => [
        "name" => "Dorm Room",
        "price" => 6500,
        "desc"  => "A budget-friendly shared room with a social environment and essential facilities.",
        "facilities" => [
            "Shared Beds + Mattresses",
            "Common Study Area",
            "Shared Storage",
            "24/7 Water Supply",
            "Wi-Fi Access",
            "Regular Cleaning (Common Areas)",
            "CCTV Security + Warden Support",
        ],
        "rules" => ["Most affordable option", "Suitable for social students", "Follow hostel discipline & schedule"]
    ],
];

if (!isset($types[$type])) {
    header("Location: room_types.php");
    exit();
}

$rt = $types[$type];
$images = [
    "single" => [
        "../style/single/1.png",
        "../style/single/2.png",
        "../style/single/3.jpeg",
    ],
    "double" => [
        "../style/double/1.png",
        "../style/double/2.jpeg",
        "../style/double/3.jpeg",
    ],
    "dorm" => [
        "../style/dorm/1.png",
        "../style/dorm/2.png",
        "../style/dorm/3.jpg",
    ],
];

$roomImages = $images[$type];
?>
<!DOCTYPE html>
<html>
<head>
  <title><?= htmlspecialchars($rt['name']) ?> Details</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,Arial; background:#f6f7fb; margin:0;}
    .wrap{max-width:980px; margin:32px auto; padding:0 16px;}
    .back{display:inline-block; margin-bottom:14px; text-decoration:none; font-weight:900; color:#2563eb;}
    .hero{background:linear-gradient(135deg,#0f172a,#1f2937); color:#fff; border-radius:20px; padding:22px;
          box-shadow:0 16px 34px rgba(0,0,0,.12);}
    .hero h1{margin:0; font-size:24px; font-weight:950;}
    .hero p{margin:8px 0 0; opacity:.92; font-weight:600; line-height:1.6;}
    .price{margin-top:14px; display:inline-block; background:#22c55e; color:#052e16; font-weight:950;
           padding:10px 12px; border-radius:999px;}
    .grid{margin-top:16px; display:grid; grid-template-columns:1.2fr .8fr; gap:16px;}
    .card{background:#fff; border:1px solid #eaeef7; border-radius:18px; padding:18px;
          box-shadow:0 10px 22px rgba(0,0,0,.06);}
    h3{margin:0 0 10px; font-size:16px; font-weight:950; color:#0f172a;}
    ul{margin:0; padding-left:18px; color:#0f172a; line-height:1.9; font-weight:650;}
    .note{margin-top:10px; color:#64748b; font-weight:650; font-size:13px;}
    .cta{margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;}
    .btn{display:inline-block; padding:12px 14px; border-radius:14px; text-decoration:none; font-weight:950;}
    .btn.primary{background:#2563eb; color:#fff;}
    .btn.outline{border:2px solid #2563eb; color:#2563eb; background:#fff;}
    .gallery{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:10px;
  margin-top:14px;
}
.gallery img{
  width:100%;
  height:160px;
  object-fit:cover;
  border-radius:14px;
  border:1px solid #eaeef7;
  cursor:pointer;
  transition:.2s;
}
.gallery img:hover{
  transform:scale(1.02);
  box-shadow:0 12px 24px rgba(0,0,0,.15);
}
.full{
  grid-column:1 / -1;
  height:240px;
}

    @media(max-width:860px){ .grid{grid-template-columns:1fr;} }
  </style>
</head>
<body>
  <div class="wrap">
    <a class="back" href="rooms.php">← Back to Room Types</a>

    <div class="hero">
      <h1><?= htmlspecialchars($rt['name']) ?></h1>
      <p><?= htmlspecialchars($rt['desc']) ?></p>
      <div class="price">NPR <?= number_format((int)$rt['price']) ?> / month</div>
    </div>

    <div class="grid">
      <div class="card">
        <h3>Facilities Included</h3>
        <ul>
          <?php foreach($rt['facilities'] as $f) { ?>
            <li><?= htmlspecialchars($f) ?></li>
          <?php } ?>
        </ul>

        <div class="cta">
          <!-- Connect this to your apply form if you have it -->
          <a class="btn primary" href="apply_room.php?type=<?= urlencode($type) ?>">Apply for this Room</a>
          <a class="btn outline" href="rooms.php">Browse Other Types</a>
        </div>

        <div class="note">Note: Room allocation is confirmed only after admin approval.</div>
      </div>

      <div class="card">
    <h3>Room Photos</h3>

    <div class="gallery">
        <img src="<?= $roomImages[0] ?>" class="full" alt="Room photo">
        <img src="<?= $roomImages[1] ?>" alt="Room photo">
        <img src="<?= $roomImages[2] ?>" alt="Room photo">
    </div>

    <p class="note">
        Actual room appearance may vary slightly.
    </p>
</div>
    </div>
  </div>
</body>
</html>
