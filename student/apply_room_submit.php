<?php
include("../db/config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/student_login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];

$type = $_GET['type'] ?? '';
$type = strtolower($type);

$rooms = [
    "single" => ["name"=>"Single Room", "price"=>12000],
    "double" => ["name"=>"Double Room", "price"=>9000],
    "dorm"   => ["name"=>"Dorm Room", "price"=>6500],
];

if (!isset($rooms[$type])) {
    die("Invalid room type");
}

$msg = "";

/* Apply */
if (isset($_POST['apply'])) {

    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone     = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $college   = mysqli_real_escape_string($conn, trim($_POST['college']));
    $message   = mysqli_real_escape_string($conn, trim($_POST['message']));
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);

    // check existing application
    $chk = mysqli_query($conn,"SELECT application_id 
        FROM applications 
        WHERE student_id=$student_id 
        AND status IN ('Pending','Approved') 
        LIMIT 1
    ");

    if (mysqli_num_rows($chk) > 0) {
        $msg = "You already have an active application.";
    } else {

        // select available room of requested type
$roomQ = mysqli_query($conn,"
    SELECT room_id 
    FROM rooms 
    WHERE available_seats > 0 
      AND capacity = " . ($room_type === 'single' ? 1 : ($room_type === 'double' ? 2 : 4)) . "
    ORDER BY room_id ASC
    LIMIT 1
");


        if (mysqli_num_rows($roomQ) == 0) {
            $msg = "No rooms available for this room type right now.";
        } else {
            $room_id = mysqli_fetch_assoc($roomQ)['room_id'];

            mysqli_query($conn,"
                INSERT INTO applications 
                (student_id, room_id, status, full_name, email, phone, college, message)
                VALUES 
                ($student_id, $room_id, 'Pending', '$full_name', '$email', '$phone', '$college', '$message')
            ");

            $msg = "Application submitted successfully.";
        }
    }
}


?>
<!DOCTYPE html>
<html>
<head>
<title>Apply Room</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body{font-family:system-ui;background:#f6f7fb;margin:0}
.wrap{max-width:600px;margin:40px auto;padding:20px}
.card{background:#fff;border-radius:18px;padding:22px;
box-shadow:0 12px 26px rgba(0,0,0,.08)}
h1{margin:0;color:#2563eb;font-weight:900}
.price{font-size:22px;font-weight:900;margin:10px 0}
.btn{margin-top:16px;width:100%;padding:12px;border-radius:14px;
background:#2563eb;color:#fff;border:0;font-weight:900}
.note{margin-top:12px;color:#64748b}
.back{display:inline-block;margin-bottom:14px;
text-decoration:none;color:#2563eb;font-weight:800}
</style>
</head>
<body>

<div class="wrap">
<a class="back" href="dashboard.php">← Back to Dashboard</a>

<div class="card">
<h1><?= htmlspecialchars($rooms[$type]['name']) ?></h1>
<div class="price">NPR <?= number_format($rooms[$type]['price']) ?> / month</div>

<form method="post">
    <input type="hidden" name="room_type" value="<?= htmlspecialchars($type) ?>">
    <button class="btn" name="apply">Apply for this room</button>
</form>


<?php if ($msg) { ?>
    <p class="note"><?= htmlspecialchars($msg) ?></p>
<?php } ?>
</div>
</div>

</body>
</html>

