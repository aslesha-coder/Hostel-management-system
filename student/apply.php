<?php
include("../db/config.php");

include("../style/header.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/student_login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];
$error = "";
$success = "";

// 3 constant types
$roomTypes = [
    "single" => ["name"=>"Single Room", "price"=>12000, "rule"=>"capacity = 1"],
    "double" => ["name"=>"Double Room", "price"=>9000,  "rule"=>"capacity = 2"],
    "dorm"   => ["name"=>"Dorm Room",   "price"=>6500,  "rule"=>"capacity >= 4"],
];

// Prevent multiple applications (recommended)
$existing = mysqli_query($conn, "
    SELECT application_id, status
    FROM applications
    WHERE student_id = $student_id
      AND status IN ('Pending','Approved')
    LIMIT 1
");
$hasActive = (mysqli_num_rows($existing) > 0);
$existingRow = $hasActive ? mysqli_fetch_assoc($existing) : null;

// Apply
if (isset($_POST['apply_type'])) {
    $type = strtolower(trim($_POST['type']));

    if (!isset($roomTypes[$type])) {
        $error = "Invalid room type.";
    } elseif ($hasActive) {
        $error = "You already have an active application (" . $existingRow['status'] . ").";
    } else {

        // Select an available room based on capacity rule
        if ($type == "single") {
            $roomQ = mysqli_query($conn, "SELECT room_id FROM rooms WHERE capacity=1 AND available_seats>0 ORDER BY room_number ASC LIMIT 1");
        } elseif ($type == "double") {
            $roomQ = mysqli_query($conn, "SELECT room_id FROM rooms WHERE capacity=2 AND available_seats>0 ORDER BY room_number ASC LIMIT 1");
        } else { // dorm
            $roomQ = mysqli_query($conn, "SELECT room_id FROM rooms WHERE capacity>=4 AND available_seats>0 ORDER BY room_number ASC LIMIT 1");
        }

        if (mysqli_num_rows($roomQ) == 0) {
            $error = "No available seats for " . $roomTypes[$type]['name'] . " right now.";
        } else {
            $room_id = (int)mysqli_fetch_assoc($roomQ)['room_id'];

            mysqli_query($conn, "
                INSERT INTO applications (student_id, room_id, status)
                VALUES ($student_id, $room_id, 'Pending')
            ");

            $success = "Application submitted successfully. Please wait for admin approval.";
            $hasActive = true;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply for Hostel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body{font-family:system-ui,Arial; background:#f6f7fb; margin:0;}
        .wrap{max-width:1100px; margin:28px auto; padding:0 16px;}
        h1{margin:0; font-size:24px; font-weight:950; color:#0f172a;}
        .sub{margin-top:6px; color:#64748b; font-weight:650; font-size:14px;}
        .grid{margin-top:16px; display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:16px;}
        .card{background:#fff; border:1px solid #eaeef7; border-radius:18px; padding:18px;
              box-shadow:0 10px 22px rgba(0,0,0,.06);}
        .name{font-size:18px; font-weight:950; color:#0f172a; margin:0 0 6px;}
        .price{font-size:22px; font-weight:950; color:#0f172a; margin:10px 0 2px;}
        .price small{font-size:12px; color:#64748b; font-weight:800;}
        .rule{margin-top:10px; color:#334155; font-weight:650; line-height:1.6;}
        .btn{width:100%; margin-top:14px; padding:12px 14px; border-radius:14px; border:0;
             background:#2563eb; color:#fff; font-weight:950; cursor:pointer;}
        .btn.disabled{background:#cbd5e1; color:#475569; cursor:not-allowed;}
        .alert{margin-top:14px; padding:12px 14px; border-radius:14px; font-weight:800;}
        .danger{background:#ffecec; color:#b42318; border:1px solid #ffd1d1;}
        .success{background:#e8fff2; color:#0a7a3f; border:1px solid #b7f0cf;}
        .note{margin-top:10px; color:#64748b; font-weight:650; font-size:13px;}
    </style>
</head>
<body>
<div class="wrap">
    <h1>Apply for Hostel</h1>
    <div class="sub">Choose a room type and submit your application.</div>

    <?php if ($error) { ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php } ?>
    <?php if ($success) { ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php } ?>

    <div class="grid">
        <?php foreach($roomTypes as $key => $rt) { ?>
            <div class="card">
                <p class="name"><?= htmlspecialchars($rt['name']) ?></p>
                <p class="price">NPR <?= number_format((int)$rt['price']) ?> <small>/ month</small></p>
                <div class="rule">
                    <strong>Type rule:</strong> <?= htmlspecialchars($rt['rule']) ?><br>
                    <span class="note">Seats are confirmed only after admin approval.</span>
                </div>

                <form method="post">
                    <input type="hidden" name="type" value="<?= htmlspecialchars($key) ?>">
                    <button class="btn <?= $hasActive ? "disabled" : "" ?>"
                            type="submit" name="apply_type" <?= $hasActive ? "disabled" : "" ?>>
                        <?= $hasActive ? "Application Already Submitted" : "Apply Now" ?>
                    </button>
                </form>
            </div>
        <?php } ?>
        
    </div>
    <br>
    <div style="margin-top:10px:">
            <a href="application_status.php"
                style="text-decoration:none;font-weight:900;color:#2566eb;">
                View My Application</a>
        </div>

    <div class="note">
        If your application is approved, your room will be assigned automatically from available rooms.
    </div>

    <
</div>
</body>
</html>