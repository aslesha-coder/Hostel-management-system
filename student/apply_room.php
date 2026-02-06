<?php
// student/apply_room.php
session_start();


include("../db/config.php");


$type = isset($_GET['type']) ? strtolower(trim($_GET['type'])) : "";

$roomQ = mysqli_query($conn, "SELECT room_id, room_type, price FROM rooms WHERE room_type='$type' LIMIT 1");
if (mysqli_num_rows($roomQ) == 0) {
    die("Room not found");
}
$dbRoom = mysqli_fetch_assoc($roomQ);


$rooms = [
    "single" => ["name" => "Single Room", "price" => 12000],
    "double" => ["name" => "Double Room", "price" => 9000],
    "dorm"   => ["name" => "Dorm Room",   "price" => 6500],
];

if (!isset($rooms[$type])) {
    header("Location: room_types.php");
    exit();
}

$room = $rooms[$type];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Apply for <?= htmlspecialchars($room['name']) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <style>
    body{
      font-family:'Inter', system-ui, Arial;
      background:#f4f6fb;
      margin:0;
    }
    .wrap{
      max-width:520px;
      margin:40px auto;
      background:#fff;
      padding:24px;
      border-radius:18px;
      box-shadow:0 16px 32px rgba(0,0,0,.08);
    }
    h1{
      margin:0;
      font-size:22px;
      font-weight:900;
      color:#2563eb;
    }
    .price{
      margin:10px 0 18px;
      font-weight:800;
      color:#16a34a;
    }
    label{
      font-weight:700;
      display:block;
      margin-top:14px;
    }
    input, textarea{
      width:100%;
      padding:12px;
      margin-top:6px;
      border-radius:12px;
      border:1px solid #cbd5e1;
      font-size:14px;
    }
    textarea{resize:none;}
    .btn{
      margin-top:18px;
      width:100%;
      padding:14px;
      border-radius:14px;
      border:none;
      background:#2563eb;
      color:#fff;
      font-weight:900;
      cursor:pointer;
    }
    .btn:hover{background:#1d4ed8;}
    .back{
      display:inline-block;
      margin-bottom:14px;
      text-decoration:none;
      font-weight:800;
      color:#2563eb;
    }
  </style>
</head>

<body>
  <div class="wrap">
    <a class="back" href="room_details.php?type=<?= urlencode($type) ?>">
      ← Back to Room Details
    </a>

    <h1>Apply for <?= htmlspecialchars($room['name']) ?></h1>
    <div class="price">
      Monthly Price: NPR <?= number_format($room['price']) ?>
    </div>

    <form method="POST" action="apply_room_submit.php">
<input type="hidden" name="room_id" value="<?= $dbRoom['room_id'] ?>">
<input type="hidden" name="room_type" value="<?= htmlspecialchars($type) ?>">
<input type="hidden" name="price" value="<?= $dbRoom['price'] ?>">


      <label>Full Name</label>
      <input type="text" name="full_name" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Phone Number</label>
      <input type="text" name="phone" required>

      <label>College / Institute</label>
      <input type="text" name="college">

      <label>Message (optional)</label>
      <textarea name="message" rows="3"></textarea>

      <button class="btn" type="submit">
        Submit Application
      </button>
    </form>
  </div>
</body>
</html>
