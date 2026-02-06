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

// ---------------- ADD ANNOUNCEMENT ----------------
if (isset($_POST['add_announcement'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    $posted_by = "Admin";

    if ($title == "" || $message == "") {
        $error = "Title and message are required.";
    } else {
        // Insert announcement
        mysqli_query($conn, "
            INSERT INTO announcements (title, message, posted_by)
            VALUES ('$title', '$message', '$posted_by')
        ");
        $success = "Announcement posted successfully.";

        // Add student notification with link
        mysqli_query($conn, "
            INSERT INTO student_notifications (student_id, type, message, link)
            VALUES (NULL, 'announcement', 'New Announcement: $title', 'student/announcements.php')
        ");
    }
}

// ---------------- DELETE ANNOUNCEMENT ----------------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = mysqli_query($conn, "DELETE FROM announcements WHERE announcement_id=$id");
    
    // Check if delete affected any row
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: announcement.php");
        exit();
    } else {
        $error = "Announcement not found.";
    }
}

// ---------------- FETCH ANNOUNCEMENT FOR EDIT ----------------
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM announcements WHERE announcement_id=$id LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $editData = mysqli_fetch_assoc($res);
    } else {
        $error = "Announcement not found.";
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
        // Update announcement
        mysqli_query($conn, "
            UPDATE announcements
            SET title='$title', message='$message'
            WHERE announcement_id=$id
        ");
        $success = "Announcement updated successfully.";
        $editData = null;

        // Add student notification with link
        mysqli_query($conn, "
            INSERT INTO student_notifications (student_id, type, message, link)
            VALUES (NULL, 'announcement', 'Updated Announcement: $title', 'student/announcements.php')
        ");
    }
}

// ---------------- FETCH ALL ANNOUNCEMENTS ----------------
$announcements = mysqli_query($conn, "
    SELECT * FROM announcements
    ORDER BY announcement_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Announcements</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f6fb; font-family:system-ui; }
.page-card { background:#fff; border-radius:18px; padding:26px; box-shadow:0 10px 24px rgba(0,0,0,.06); }
.card-message { background:#f8f9fa; padding:10px 14px; border-radius:12px; }
</style>
</head>
<body>

<div class="container mt-4">

<div class="page-card">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">📢 Announcements</h3>
    <a href="../admin/dashboard.php" class="btn btn-outline-primary btn-sm">← Back to Dashboard</a>
</div>

<?php if ($error) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>
<?php if ($success) { ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php } ?>

<!-- Add / Edit Announcement Form -->
<div class="card mb-4">
    <div class="card-header"><?= $editData ? "Edit Announcement" : "Add Announcement" ?></div>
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
                <button type="submit" name="update_announcement" class="btn btn-primary">Update Announcement</button>
                <a href="announcement.php" class="btn btn-secondary">Cancel</a>
            <?php } else { ?>
                <button type="submit" name="add_announcement" class="btn btn-success">Post Announcement</button>
            <?php } ?>
        </form>
    </div>
</div>

<!-- Announcement List -->
<?php if (mysqli_num_rows($announcements) == 0) { ?>
    <div class="alert alert-info">No announcements found.</div>
<?php } ?>

<?php while($row = mysqli_fetch_assoc($announcements)) { ?>
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="mb-1"><?= htmlspecialchars($row['title']) ?></h5>
                <div class="text-muted small">
                    <strong>Posted By:</strong> <?= htmlspecialchars($row['posted_by']) ?>
                    | <strong>ID:</strong> <?= (int)$row['announcement_id'] ?>
                </div>
            </div>
            <div>
                <a href="announcement.php?edit=<?= $row['announcement_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="announcement.php?delete=<?= $row['announcement_id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this announcement?');">Delete</a>
            </div>
        </div>

        <hr>

        <div class="card-message"><?= nl2br(htmlspecialchars($row['message'])) ?></div>
    </div>
</div>
<?php } ?>

</div>
</div>

</body>
</html>
