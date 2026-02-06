<?php
// apply.php

// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../db/config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/student_login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];
$error = "";
$success = "";

// Room types
$roomTypes = [
    "single" => ["name"=>"Single Room", "price"=>12000, "rule"=>"capacity = 1"],
    "double" => ["name"=>"Double Room", "price"=>9000,  "rule"=>"capacity = 2"],
    "dorm"   => ["name"=>"Dorm Room",   "price"=>6500,  "rule"=>"capacity = 4"],
];
// $room_id = null; // Default to null if no available seats
// mysqli_query($conn, "
//     INSERT INTO applications (student_id, room_id, status)
//     VALUES ($student_id, " . ($room_id !== null ? $room_id : "NULL") . ", 'Pending')
// ");


// Check existing applications
$existing = mysqli_query($conn, "
    SELECT application_id, status
    FROM applications
    WHERE student_id = $student_id
      AND status IN ('Pending','Approved')
    LIMIT 1
");
$hasActive = (mysqli_num_rows($existing) > 0);
$existingRow = $hasActive ? mysqli_fetch_assoc($existing) : null;

// Handle form submission
if (isset($_POST['apply_submit'])) {
    $type = strtolower(trim($_POST['type']));
    $fullName = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $college = mysqli_real_escape_string($conn, $_POST['college']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!isset($roomTypes[$type])) {
        $error = "Invalid room type.";
    } elseif ($hasActive) {
        $error = "You already have an active application (" . $existingRow['status'] . ").";
    } else {
        // Select available room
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
                INSERT INTO applications 
                (student_id, room_id, full_name, email, phone, college, message, status)
                VALUES ($student_id, $room_id, '$fullName', '$email', '$phone', '$college', '$message', 'Pending')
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, Arial; background:#f4f6fb; margin:0; color:#0f172a; }
        .wrap { max-width:1100px; margin:28px auto; padding:0 16px; }
        h1 { margin:0; font-size:26px; font-weight:950; color:#2563eb; }
        .sub { margin-top:6px; color:#64748b; font-weight:650; font-size:14px; }

        .back-btn {
            display:inline-block;
            text-decoration:none;
            font-weight:800;
            padding:10px 16px;
            border-radius:14px;
            border:1px solid #2563eb;
            color:#2563eb;
            background:#fff;
            transition:.25s;
            margin-top:10px;
        }
        .back-btn:hover { background:#2563eb; color:#fff; }

        .grid { margin-top:22px; display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:22px; }
        .card { background:#fff; border:1px solid #eaeef7; border-radius:20px; padding:20px;
               box-shadow:0 12px 24px rgba(0,0,0,.06); position:relative; transition:.25s; }
        .card:hover { transform:translateY(-4px); box-shadow:0 20px 36px rgba(0,0,0,.08); }

        .name { font-size:18px; font-weight:950; margin:0 0 6px; }
        .price { font-size:22px; font-weight:950; margin:10px 0 6px; color:#2563eb; }
        .rule { color:#334155; font-weight:650; line-height:1.6; margin-bottom:10px; }

        .btn { width:100%; padding:12px 14px; border-radius:14px; border:none; background:#2563eb; color:#fff; font-weight:950; cursor:pointer; transition:.25s; }
        .btn:hover { background:#1d4ed8; }
        .btn.disabled { background:#cbd5e1; color:#475569; cursor:not-allowed; }

        .form-section { margin-top:16px; display:none; background:#f9fafb; padding:16px; border-radius:14px; border:1px solid #e2e8f0; }
        .form-section input, .form-section textarea { width:100%; padding:10px; margin-top:6px; border-radius:12px; border:1px solid #cbd5e1; font-size:14px; }
        .form-section textarea { resize:none; }
        .alert { margin-top:14px; padding:12px 14px; border-radius:14px; font-weight:800; }
        .danger { background:#ffecec; color:#b42318; border:1px solid #ffd1d1; }
        .success { background:#e8fff2; color:#0a7a3f; border:1px solid #b7f0cf; }

        .note { margin-top:10px; color:#64748b; font-weight:650; font-size:13px; }
    </style>
    <script>
        function toggleForm(id) {
            const form = document.getElementById(id);
            form.style.display = form.style.display === 'block' ? 'none' : 'block';
        }
    </script>
</head>
<body>
<div class="wrap">
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
    <div>
        <h1>Apply for Hostel</h1>
        <div class="sub">Choose a room type and submit your application.</div>
    </div>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>


    <?php if($error) { ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php } ?>
    <?php if($success) { ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php } ?>

    <div class="grid">
        <?php foreach($roomTypes as $key => $rt) { 
            $formId = "form_".$key;
        ?>
            <div class="card">
                <p class="name"><?= htmlspecialchars($rt['name']) ?></p>
                <p class="price">NPR <?= number_format((int)$rt['price']) ?> <small>/ month</small></p>
                <div class="rule"><?= htmlspecialchars($rt['rule']) ?></div>

                <button class="btn <?= $hasActive ? 'disabled' : '' ?>" 
                        type="button" 
                        onclick="toggleForm('<?= $formId ?>')" 
                        <?= $hasActive ? 'disabled' : '' ?>>
                    <?= $hasActive ? "Application Already Submitted" : "Apply Now" ?>
                </button>

                <div class="form-section" id="<?= $formId ?>">
                    <form method="POST">
                        <input type="hidden" name="type" value="<?= htmlspecialchars($key) ?>">
                        <label>Full Name</label>
                        <input type="text" name="full_name" required>
                        <label>Email</label>
                        <input type="email" name="email" required>
                        <label>Phone</label>
                        <input type="text" name="phone" required>
                        <label>College / Institute</label>
                        <input type="text" name="college">
                        <label>Message (Optional)</label>
                        <textarea name="message" rows="3"></textarea>
                        <button class="btn" type="submit" name="apply_submit">Submit Application</button>
                    </form>
                </div>

            </div>
        <?php } ?>
    </div>

    <div style="margin-top:16px;">
        <a href="application_status.php" style="text-decoration:none; font-weight:900; color:#2563eb;">
            View My Applications
        </a>
    </div>

    <div class="note">
        Seats are confirmed only after admin approval. Once approved, room will be assigned automatically.
    </div>
</div>
</body>
</html>

