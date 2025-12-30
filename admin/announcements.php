<?php
include("../db/config.php");
session_start();

// Admin check
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/admin_login.php");
    exit();
}

$error = "";
$success = "";

// ---------------- ADD ANNOUNCEMENT ----------------
if (isset($_POST['add_announcement'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    $posted_by = "Admin";

    if ($title == "" || $message == "") {
        $error = "Title and message are required.";
    } else {
        mysqli_query($conn, "
            INSERT INTO announcements (title, message, posted_by)
            VALUES ('$title', '$message', '$posted_by')
        ");
        $success = "Announcement posted successfully.";
    }
}

// ---------------- DELETE ANNOUNCEMENT ----------------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM announcements WHERE announcement_id=$id");
    header("Location: announcement.php");
    exit();
}

// ---------------- FETCH ANNOUNCEMENT FOR EDIT ----------------
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM announcements WHERE announcement_id=$id LIMIT 1");
    if (mysqli_num_rows($res) > 0) {
        $editData = mysqli_fetch_assoc($res);
    }
}

// ---------------- UPDATE ANNOUNCEMENT ----------------
if (isset($_POST['update_announcement'])) {
    $id = (int)$_POST['announcement_id'];
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if ($title == "" || $message == "") {
        $error = "Title and message are required.";
    } else {
        mysqli_query($conn, "
            UPDATE announcements
            SET title='$title', message='$message'
            WHERE announcement_id=$id
        ");
        $success = "Announcement updated successfully.";
        $editData = null;
    }
}

// ---------------- FETCH ALL ANNOUNCEMENTS ----------------
$announcements = mysqli_query($conn, "
    SELECT * FROM announcements
    ORDER BY announcement_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Announcements</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Announcements</h2>
        <a href="admin_dashboard.php" class="btn btn-secondary btn-sm">Back to Dashboard</a>
    </div>

    <?php if ($error) { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <?php if ($success) { ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php } ?>

    <!-- ADD / EDIT FORM -->
    <div class="card mb-4">
        <div class="card-header">
            <?= $editData ? "Edit Announcement" : "Add Announcement" ?>
        </div>
        <div class="card-body">
            <form method="post">
                <?php if ($editData) { ?>
                    <input type="hidden" name="announcement_id" value="<?= $editData['announcement_id'] ?>">
                <?php } ?>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control"
                           value="<?= $editData ? htmlspecialchars($editData['title']) : '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="4" required><?= 
                        $editData ? htmlspecialchars($editData['message']) : '' 
                    ?></textarea>
                </div>

                <?php if ($editData) { ?>
                    <button type="submit" name="update_announcement" class="btn btn-primary">
                        Update Announcement
                    </button>
                    <a href="announcement.php" class="btn btn-secondary">Cancel</a>
                <?php } else { ?>
                    <button type="submit" name="add_announcement" class="btn btn-success">
                        Post Announcement
                    </button>
                <?php } ?>
            </form>
        </div>
    </div>

    <!-- ANNOUNCEMENT LIST -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="70">ID</th>
                <th>Title</th>
                <th>Posted By</th>
                <th width="200">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($announcements)) { ?>
                <tr>
                    <td><?= $row['announcement_id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['posted_by']) ?></td>
                    <td>
                        <a href="announcement.php?edit=<?= $row['announcement_id'] ?>"
                           class="btn btn-sm btn-primary">Edit</a>

                        <a href="announcement.php?delete=<?= $row['announcement_id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this announcement?');">
                           Delete
                        </a>
                    </td>
                </tr>
                <tr>
                    <td colspan="4">
                        <strong>Message:</strong><br>
                        <?= nl2br(htmlspecialchars($row['message'])) ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>