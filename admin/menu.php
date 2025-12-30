<?php
include("../db/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/admin_login.php");
    exit();
}

$error = "";
$success = "";

// Days list (to keep consistent)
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
        // prevent duplicate day
        $check = mysqli_query($conn, "SELECT menu_id FROM menu WHERE day='$day' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = "Menu for $day already exists. Please edit it instead.";
        } else {
            mysqli_query($conn, "INSERT INTO menu(day, breakfast, lunch, dinner)
                                 VALUES('$day', '$breakfast', '$lunch', '$dinner')");
            $success = "Menu added successfully.";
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
        // avoid duplicate day for other rows
        $check = mysqli_query($conn, "SELECT menu_id FROM menu WHERE day='$day' AND menu_id!=$id LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = "Menu for $day already exists. Choose another day.";
        } else {
            mysqli_query($conn, "UPDATE menu
                                 SET day='$day', breakfast='$breakfast', lunch='$lunch', dinner='$dinner'
                                 WHERE menu_id=$id");
            $success = "Menu updated successfully.";
            $editData = null;
        }
    }
}

// ---------------- FETCH ALL MENU ----------------
$menus = mysqli_query($conn, "SELECT * FROM menu ORDER BY FIELD(day,'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Menu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Hostel Menu Management</h2>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">Back to Dashboard</a>
    </div>

    <?php if ($error) { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <?php if ($success) { ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php } ?>

    <!-- Add/Edit Menu Form -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $editData ? "Edit Menu" : "Add Menu" ?>
        </div>
        <div class="card-body">
            <form method="post">
                <?php if ($editData) { ?>
                    <input type="hidden" name="menu_id" value="<?= (int)$editData['menu_id'] ?>">
                <?php } ?>

                <div class="mb-3">
                    <label class="form-label">Day</label>
                    <select name="day" class="form-control" required>
                        <option value="">-- Select Day --</option>
                        <?php foreach($days as $d) { ?>
                            <option value="<?= $d ?>"
                                <?= ($editData && $editData['day'] == $d) ? "selected" : "" ?>>
                                <?= $d ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Breakfast</label>
                    <input type="text" name="breakfast" class="form-control"
                           value="<?= $editData ? htmlspecialchars($editData['breakfast']) : "" ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lunch</label>
                    <input type="text" name="lunch" class="form-control"
                           value="<?= $editData ? htmlspecialchars($editData['lunch']) : "" ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dinner</label>
                    <input type="text" name="dinner" class="form-control"
                           value="<?= $editData ? htmlspecialchars($editData['dinner']) : "" ?>" required>
                </div>

                <?php if ($editData) { ?>
                    <button type="submit" name="update_menu" class="btn btn-primary">Update Menu</button>
                    <a href="menu.php" class="btn btn-secondary">Cancel</a>
                <?php } else { ?>
                    <button type="submit" name="add_menu" class="btn btn-success">Add Menu</button>
                <?php } ?>
            </form>
        </div>
    </div>

    <!-- Menu List -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Day</th>
                <th>Breakfast</th>
                <th>Lunch</th>
                <th>Dinner</th>
                <th style="width:180px;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($menus)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['day']) ?></td>
                    <td><?= htmlspecialchars($row['breakfast']) ?></td>
                    <td><?= htmlspecialchars($row['lunch']) ?></td>
                    <td><?= htmlspecialchars($row['dinner']) ?></td>
                    <td>
                        <a class="btn btn-sm btn-primary" href="menu.php?edit=<?= (int)$row['menu_id'] ?>">Edit</a>
                        <a class="btn btn-sm btn-danger" href="menu.php?delete=<?= (int)$row['menu_id'] ?>"
                           onclick="return confirm('Delete this menu item?');">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</div>
</body>
</html>
