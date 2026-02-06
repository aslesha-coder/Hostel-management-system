<?php
include("../db/config.php");
session_start();

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/admin_login.php");
    exit();
}

/* ---------- ADD ROOM ---------- */
if (isset($_POST['add_room'])) {
    $room_number = mysqli_real_escape_string($conn, $_POST['room_number']);
    $capacity = (int)$_POST['capacity'];
    $available_seats = (int)$_POST['available_seats'];

    mysqli_query($conn, "INSERT INTO rooms(room_number, capacity, available_seats)
                         VALUES('$room_number','$capacity','$available_seats')");
    header("Location: rooms.php");
    exit();
}

/* ---------- UPDATE ROOM ---------- */
if (isset($_POST['update_room'])) {
    $id = (int)$_POST['room_id'];
    $room_number = mysqli_real_escape_string($conn, $_POST['room_number']);
    $capacity = (int)$_POST['capacity'];
    $available_seats = (int)$_POST['available_seats'];

    mysqli_query($conn, "UPDATE rooms 
        SET room_number='$room_number',
            capacity='$capacity',
            available_seats='$available_seats'
        WHERE room_id='$id'");
    header("Location: rooms.php");
    exit();
}

/* ---------- DELETE ROOM ---------- */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM rooms WHERE room_id='$id'");
    header("Location: rooms.php");
    exit();
}

/* ---------- FETCH ROOM FOR EDIT ---------- */
$edit_room = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM rooms WHERE room_id='$id'");
    $edit_room = mysqli_fetch_assoc($res);
}

/* ---------- FETCH ALL ROOMS ---------- */
$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_number ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rooms Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ background:#f4f6fb; font-family:system-ui; }
.page-card{
    background:#fff;
    border-radius:18px;
    padding:26px;
    box-shadow:0 10px 24px rgba(0,0,0,.06);
}
.table thead{ background:#eef2ff; }
.badge-seat{
    background:#e0e7ff;
    color:#3730a3;
    padding:6px 12px;
    border-radius:20px;
}
</style>
</head>

<body>
<div class="container mt-4">
<div class="page-card">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">🏠 Rooms Management</h3>

    <a href="dashboard.php" class="btn btn-outline-primary btn-sm">
        ← Back to Dashboard
    </a>
</div>


<!-- ADD / EDIT FORM -->
<form method="post" class="mb-4">
    <input type="hidden" name="room_id" value="<?= $edit_room['room_id'] ?? '' ?>">

    <div class="row g-3">
        <div class="col-md-3">
            <input type="text" name="room_number" class="form-control"
                   placeholder="Room Number" required
                   value="<?= $edit_room['room_number'] ?? '' ?>">
        </div>

        <div class="col-md-3">
            <input type="number" name="capacity" class="form-control"
                   placeholder="Capacity" required
                   value="<?= $edit_room['capacity'] ?? '' ?>">
        </div>

        <div class="col-md-3">
            <input type="number" name="available_seats" class="form-control"
                   placeholder="Available Seats" required
                   value="<?= $edit_room['available_seats'] ?? '' ?>">
        </div>

        <div class="col-md-3 d-grid">
            <?php if ($edit_room) { ?>
                <button type="submit" name="update_room" class="btn btn-warning">
                    ✏ Update Room
                </button>
            <?php } else { ?>
                <button type="submit" name="add_room" class="btn btn-primary">
                    ➕ Add Room
                </button>
            <?php } ?>
        </div>
    </div>
</form>

<!-- ROOMS TABLE -->
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>Room</th>
    <th>Capacity</th>
    <th>Available</th>
    <th width="160">Action</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($rooms)){ ?>
<tr>
    <td class="fw-bold"><?= htmlspecialchars($row['room_number']) ?></td>
    <td><?= $row['capacity'] ?></td>
    <td><span class="badge-seat"><?= $row['available_seats'] ?></span></td>
    <td>
        <a href="rooms.php?edit=<?= $row['room_id'] ?>" class="btn btn-outline-primary btn-sm">
            Edit
        </a>
        <a href="rooms.php?delete=<?= $row['room_id'] ?>"
           class="btn btn-outline-danger btn-sm"
           onclick="return confirm('Delete this room?')">
            Delete
        </a>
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

