<!-- <?php
// session_start();
// include("../db/config.php");

// if(!isset($_SESSION['student_id'], $_POST['id'])) exit;

// $student_id = (int)$_SESSION['student_id'];
// $announcement_id = (int)$_POST['id'];

// mysqli_query($conn,"
//     INSERT IGNORE INTO student_notification_reads (student_id, announcement_id)
//     VALUES ($student_id,$announcement_id)
// ");

// echo "ok"; -->

session_start();
include("../db/config.php");

if (!isset($_SESSION['student_id'])) {
    http_response_code(401);
    exit;
}

if (!isset($_POST['id'])) {
    http_response_code(400);
    exit;
}

$student_id = (int)$_SESSION['student_id'];
$notification_id = (int)$_POST['id'];

// prevent duplicate read entries
$check = mysqli_query($conn, "
    SELECT id 
    FROM student_notification_reads 
    WHERE student_id = $student_id 
      AND announcement_id = $notification_id
");

if (mysqli_num_rows($check) == 0) {
    mysqli_query($conn, "
        INSERT INTO student_notification_reads (student_id, announcement_id)
        VALUES ($student_id, $notification_id)
    ");
}

echo "ok";





