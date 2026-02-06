<?php
include("../db/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

$msg = "";
$error = "";

// -------------------- ACTIONS --------------------
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $appQ = mysqli_query($conn, "SELECT application_id, student_id, room_id, status FROM applications WHERE application_id=$id LIMIT 1");
    if (mysqli_num_rows($appQ) == 0) {
        $error = "Invalid application.";
    } else {
        $app = mysqli_fetch_assoc($appQ);
        if ($app['status'] != 'Pending') {
            $error = "Only Pending applications can be approved.";
        } else {
            $check = mysqli_query($conn, "SELECT application_id FROM applications WHERE student_id={$app['student_id']} AND status='Approved' LIMIT 1");
            if (mysqli_num_rows($check) > 0) {
                $error = "This student already has an approved room.";
            } else {
                $roomQ = mysqli_query($conn, "SELECT available_seats FROM rooms WHERE room_id={$app['room_id']} LIMIT 1");
                $room = mysqli_fetch_assoc($roomQ);
                if ((int)$room['available_seats'] <= 0) {
                    $error = "No available seats in this room.";
                } else {
                    mysqli_query($conn, "UPDATE applications SET status='Approved' WHERE application_id=$id");
                    mysqli_query($conn, "UPDATE rooms SET available_seats = available_seats - 1 WHERE room_id={$app['room_id']}");
                    header("Location: applications.php?msg=approved");
                    exit();
                }
            }
        }
    }
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $appQ = mysqli_query($conn, "SELECT status FROM applications WHERE application_id=$id LIMIT 1");
    if (mysqli_num_rows($appQ) == 0) {
        $error = "Invalid application.";
    } else {
        $app = mysqli_fetch_assoc($appQ);
        if ($app['status'] != 'Pending') {
            $error = "Only Pending applications can be rejected.";
        } else {
            mysqli_query($conn, "UPDATE applications SET status='Rejected' WHERE application_id=$id");
            header("Location: applications.php?msg=rejected");
            exit();
        }
    }
}

if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    $appQ = mysqli_query($conn, "SELECT room_id, status FROM applications WHERE application_id=$id LIMIT 1");
    if (mysqli_num_rows($appQ) == 0) {
        $error = "Invalid application.";
    } else {
        $app = mysqli_fetch_assoc($appQ);
        if ($app['status'] != 'Approved') {
            $error = "Only Approved applications can be removed.";
        } else {
            mysqli_query($conn, "UPDATE applications SET status='Removed' WHERE application_id=$id");
            mysqli_query($conn, "UPDATE rooms SET available_seats = LEAST(available_seats + 1, capacity) WHERE room_id={$app['room_id']}");
            header("Location: applications.php?msg=removed");
            exit();
        }
    }
}

// -------------------- FETCH APPLICATIONS --------------------
// $applications = mysqli_query($conn, "
//     SELECT a.application_id, a.status,
//            s.full_name, s.email,
//            r.room_number
//     FROM applications a
//     LEFT JOIN students s ON a.student_id = s.student_id
//     LEFT JOIN rooms r ON a.room_id = r.room_id
//     ORDER BY a.application_id DESC
// ");
// $applications = mysqli_query($conn, "
//     SELECT 
//         a.application_id,
//         a.status,
//         a.student_id,
//         IFNULL(s.full_name, 'Unknown Student') AS full_name,
//         IFNULL(s.email, 'N/A') AS email,
//         IFNULL(r.room_number, 'Not Assigned') AS room_number
//     FROM applications a
//     LEFT JOIN students s ON a.student_id = s.student_id
//     LEFT JOIN rooms r ON a.room_id = r.room_id
//     ORDER BY a.application_id DESC
// ");
$applications = mysqli_query($conn, "
    SELECT *
    FROM applications
    ORDER BY application_id DESC
");




if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'approved') $msg = "Application approved and seat updated.";
    if ($_GET['msg'] == 'rejected') $msg = "Application rejected.";
    if ($_GET['msg'] == 'removed')  $msg = "Student removed and seat increased.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hostel Applications</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f6fb; font-family:system-ui; }
.page-card {
    background:#fff;
    border-radius:18px;
    padding:26px;
    box-shadow:0 10px 24px rgba(0,0,0,.06);
}
.table thead { background:#eef2ff; }
.badge-status {
    padding:6px 12px;
    border-radius:20px;
    font-weight:500;
}
</style>
</head>
<body>

<div class="container mt-4">
<div class="page-card">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">📄 Hostel Applications</h3>
    <!-- Fixed Back to Dashboard path -->
    <a href="../admin/dashboard.php" class="btn btn-outline-primary btn-sm">← Back to Dashboard</a>
</div>

<?php if ($error) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>
<?php if ($msg) { ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php } ?>

<div class="table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Email</th>
    <th>Room</th>
    <th>Status</th>
    <th width="260">Action</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($applications)) { ?>
<tr>
    <td><?= (int)$row['application_id'] ?></td>
<td class="fw-bold"><?= htmlspecialchars($row['full_name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td><?= htmlspecialchars($row['college']) ?></td>

    <td>
        <?php
            $st = $row['status'];
            $badgeClass = "secondary";
            if ($st == "Pending") $badgeClass = "warning";
            if ($st == "Approved") $badgeClass = "success";
            if ($st == "Rejected") $badgeClass = "danger";
            if ($st == "Removed") $badgeClass = "dark";
        ?>
        <span class="badge bg-<?= $badgeClass ?> badge-status"><?= htmlspecialchars($st) ?></span>
    </td>
    <td>
        <?php if ($row['status'] == 'Pending') { ?>
            <a class="btn btn-success btn-sm"
               href="?approve=<?= (int)$row['application_id'] ?>"
               onclick="return confirm('Approve this application?');">Approve</a>
            <a class="btn btn-danger btn-sm"
               href="?reject=<?= (int)$row['application_id'] ?>"
               onclick="return confirm('Reject this application?');">Reject</a>
        <?php } elseif ($row['status'] == 'Approved') { ?>
            <a class="btn btn-warning btn-sm"
               href="?remove=<?= (int)$row['application_id'] ?>"
               onclick="return confirm('Remove student from room and increase seat?');">Remove</a>
        <?php } else { ?>
            -
        <?php } ?>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>

</body>
</html>

