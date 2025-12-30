<?php
include("../db/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

$error = "";
$success = "";

if (!isset($_GET['id'])) {
    header("Location: rooms.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch room
$res = mysqli_query($conn, "SELECT * FROM rooms WHERE room_id=$id LIMIT 1");
if (mysqli_num_rows($res) == 0) {
    header("Location: rooms.php");
    exit();
}
$room = mysqli_fetch_assoc($res);

// Update room
if (isset($_POST['update_room'])) {
    $room_number = mysqli_real_escape_string($conn, trim($_POST['room_number']));
    $capacity = (int)$_POST['capacity'];
    $available_seats = (int)$_POST['available_seats'];

    if ($capacity <= 0) {
        $error = "Capacity must be greater than 0.";
    } elseif ($available_seats < 0) {
        $error = "Available seats cannot be negative.";
    } elseif ($available_seats > $capacity) {
        $error = "Available seats cannot be greater than capacity.";
    } else {
        // Optional: avoid duplicate room number (ignore current room)
        $check = mysqli_query($conn, "SELECT room_id FROM rooms WHERE room_number='$room_number' AND room_id != $id LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = "Room number already exists.";
        } else {
            mysqli_query($conn, "UPDATE rooms 
                                SET room_number='$room_number', capacity=$capacity, available_seats=$available_seats
                                WHERE room_id=$id");
            $success = "Room updated successfully.";

            // Refresh values
            $res = mysqli_query($conn, "SELECT * FROM rooms WHERE room_id=$id LIMIT 1");
            $room = mysqli_fetch_assoc($res);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Room</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Edit Room</h2>
        <a href="rooms.php" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <?php if ($error) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <?php if ($success) { ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Room Number</label>
            <input type="text" name="room_number" class="form-control"
                   value="<?= htmlspecialchars($room['room_number']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control" min="1"
                   value="<?= (int)$room['capacity'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Available Seats</label>
            <input type="number" name="available_seats" class="form-control" min="0"
                   value="<?= (int)$room['available_seats'] ?>" required>
        </div>

        <button type="submit" name="update_room" class="btn btn-primary">Update Room</button>
    </form>
</div>
</body>
</html>
