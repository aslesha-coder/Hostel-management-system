<?php
include("../db/config.php");
session_start();

// Admin check
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

$error = "";
$success = "";

$days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

// ---------------- ADD MENU ----------------
if (isset($_POST['add_menu'])) {
    $day = mysqli_real_escape_string($conn, trim($_POST['day']));
    $breakfast = mysqli_real_escape_string($conn, trim($_POST['breakfast']));
    $lunch = mysqli_real_escape_string($conn, trim($_POST['lunch']));
    $dinner = mysqli_real_escape_string($conn, trim($_POST['dinner']));

    if ($day == "" || $breakfast == "" || $lunch == "" || $dinner == "") {
        $error = "All fields are required.";
    } elseif (!in_array($day, $days)) {
        $error = "Invalid day selected.";
    } else {
        $check = mysqli_query($conn, "SELECT menu_id FROM menu WHERE day='$day' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = "Menu for $day already exists. Please edit it instead.";
        } else {
            mysqli_query($conn, "INSERT INTO menu(day, breakfast, lunch, dinner)
                                 VALUES('$day', '$breakfast', '$lunch', '$dinner')");
            $success = "Menu added successfully.";

            // ---------------- STEP 3: Notify students ----------------
            mysqli_query($conn, "
                INSERT INTO student_notifications (student_id, type, message, link)
                VALUES (NULL, 'menu', 'New Menu Added for $day', 'student/menu.php')
            ");
        }
    }
}

// ---------------- UPDATE MENU ----------------
if (isset($_POST['update_menu'])) {
    $id = (int)$_POST['menu_id'];
    $day = mysqli_real_escape_string($conn, trim($_POST['day']));
    $breakfast = mysqli_real_escape_string($conn, trim($_POST['breakfast']));
    $lunch = mysqli_real_escape_string($conn, trim($_POST['lunch']));
    $dinner = mysqli_real_escape_string($conn, trim($_POST['dinner']));

    if ($day == "" || $breakfast == "" || $lunch == "" || $dinner == "") {
        $error = "All fields are required.";
    } elseif (!in_array($day, $days)) {
        $error = "Invalid day selected.";
    } else {
        $check = mysqli_query($conn, "SELECT menu_id FROM menu WHERE day='$day' AND menu_id!=$id LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = "Menu for $day already exists. Choose another day.";
        } else {
            mysqli_query($conn, "UPDATE menu
                                 SET day='$day', breakfast='$breakfast', lunch='$lunch', dinner='$dinner'
                                 WHERE menu_id=$id");
            $success = "Menu updated successfully.";
            $editData = null;

            // ---------------- STEP 3: Notify students ----------------
            mysqli_query($conn, "
                INSERT INTO student_notifications (student_id, type, message, link)
                VALUES (NULL, 'menu', 'Menu Updated for $day', 'student/menu.php')
            ");
        }
    }
}

// ---------------- DELETE MENU ----------------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM menu WHERE menu_id=$id");
    header("Location: menu.php");
    exit();
}

// ---------------- FETCH FOR EDIT ----------------
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM menu WHERE menu_id=$id LIMIT 1");
    if (mysqli_num_rows($res) > 0) {
        $editData = mysqli_fetch_assoc($res);
    }
}

// ---------------- FETCH ALL MENU ----------------
$menus = mysqli_query($conn, "SELECT * FROM menu ORDER BY FIELD(day,'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Menu Management</title>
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
.badge-meal {
    background:#fef3c7;
    color:#b45309;
    padding:6px 12px;
    border-radius:20px;
}
</style>
</head>
<body>

<div class="container mt-4">
<div class="page-card">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">🍽️ Hostel Menu Management</h3>
    <a href="dashboard.php" class="btn btn-outline-primary btn-sm">← Back to Dashboard</a>
</div>

<?php if ($error) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>
<?php if ($success) { ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php } ?>

<!-- ADD / EDIT MENU FORM -->
<div class="mb-4">
<form method="post">
    <input type="hidden" name="menu_id" value="<?= $editData['menu_id'] ?? '' ?>">

    <div class="row g-3">
        <div class="col-md-3">
            <select name="day" class="form-control" required>
                <option value="">-- Select Day --</option>
                <?php foreach($days as $d) { ?>
                    <option value="<?= $d ?>" <?= ($editData && $editData['day'] == $d) ? "selected" : "" ?>>
                        <?= $d ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-3">
            <input type="text" name="breakfast" class="form-control" placeholder="Breakfast" required
                   value="<?= $editData ? htmlspecialchars($editData['breakfast']) : "" ?>">
        </div>

        <div class="col-md-3">
            <input type="text" name="lunch" class="form-control" placeholder="Lunch" required
                   value="<?= $editData ? htmlspecialchars($editData['lunch']) : "" ?>">
        </div>

        <div class="col-md-3">
            <input type="text" name="dinner" class="form-control" placeholder="Dinner" required
                   value="<?= $editData ? htmlspecialchars($editData['dinner']) : "" ?>">
        </div>
    </div>

    <div class="mt-3 d-grid gap-2 d-md-flex justify-content-md-end">
        <?php if ($editData) { ?>
            <button type="submit" name="update_menu" class="btn btn-warning">✏ Update Menu</button>
            <a href="menu.php" class="btn btn-secondary">Cancel</a>
        <?php } else { ?>
            <button type="submit" name="add_menu" class="btn btn-primary">➕ Add Menu</button>
        <?php } ?>
    </div>
</form>
</div>

<!-- MENU TABLE -->
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>Day</th>
    <th>Breakfast</th>
    <th>Lunch</th>
    <th>Dinner</th>
    <th width="160">Action</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($menus)){ ?>
<tr>
    <td class="fw-bold"><?= htmlspecialchars($row['day']) ?></td>
    <td><span class="badge-meal"><?= htmlspecialchars($row['breakfast']) ?></span></td>
    <td><span class="badge-meal"><?= htmlspecialchars($row['lunch']) ?></span></td>
    <td><span class="badge-meal"><?= htmlspecialchars($row['dinner']) ?></span></td>
    <td>
        <a href="menu.php?edit=<?= $row['menu_id'] ?>" class="btn btn-outline-primary btn-sm">Edit</a>
        <a href="menu.php?delete=<?= $row['menu_id'] ?>" class="btn btn-outline-danger btn-sm"
           onclick="return confirm('Delete this menu item?')">Delete</a>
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
