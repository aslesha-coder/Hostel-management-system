<?php
include("../db/config.php");
session_start();

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/admin_login.php");
    exit();
}

// Handle add room
if (isset($_POST['add_room'])) {
    $room_number = mysqli_real_escape_string($conn, $_POST['room_number']);
    $capacity = (int)$_POST['capacity'];
    $available_seats = (int)$_POST['available_seats'];

    mysqli_query($conn, "INSERT INTO rooms(room_number, capacity, available_seats) 
                         VALUES('$room_number', '$capacity', '$available_seats')");
    header("Location: rooms.php");
}

// Handle delete room
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM rooms WHERE room_id='$id'");
    header("Location: rooms.php");
}

// Fetch all rooms
$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Rooms</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Rooms Management</h2>

    <!-- Add Room Form -->
    <form method="post" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <input type="text" name="room_number" class="form-control" placeholder="Room Number" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="capacity" class="form-control" placeholder="Capacity" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="available_seats" class="form-control" placeholder="Available Seats" required>
            </div>
            <div class="col-md-3">
                <button type="submit" name="add_room" class="btn btn-success">Add Room</button>
            </div>
        </div>
    </form>

    <!-- Rooms Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Room Number</th>
                <th>Capacity</th>
                <th>Available Seats</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($rooms)) { ?>
            <tr>
                <td><?= $row['room_number'] ?></td>
                <td><?= $row['capacity'] ?></td>
                <td><?= $row['available_seats'] ?></td>
                <td>
                    <a href="rooms.php?delete=<?= $row['room_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this room?')">Delete</a>
                    <a href="rooms.php?edit=<?= $row['room_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this room?')">Edit</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
