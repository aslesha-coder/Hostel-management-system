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

$notifCount = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM admin_notifications 
        WHERE is_read = 0 AND type = 'complaint'
    ")
)['total'];

// ---------------- UPDATE (Reply + Status) ----------------
if (isset($_POST['update_complaint'])) {
    $complaint_id = (int)$_POST['complaint_id'];
    $status = mysqli_real_escape_string($conn, trim($_POST['status']));
    $admin_reply = mysqli_real_escape_string($conn, trim($_POST['admin_reply']));

    $allowed = ["Pending", "In Progress", "Resolved"];
    if (!in_array($status, $allowed)) {
        $error = "Invalid status.";
    } else {
        mysqli_query($conn, "
            UPDATE complaints
            SET status='$status', admin_reply='$admin_reply'
            WHERE complaint_id=$complaint_id
        ");
        $success = "Complaint updated successfully.";
    }
}

// ---------------- DELETE ----------------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM complaints WHERE complaint_id=$id");
    header("Location: complaints.php");
    exit();
}

// ---------------- FILTER ----------------
$filter = isset($_GET['status']) ? trim($_GET['status']) : "All";
$where = "";

$allowedFilter = ["All", "Pending", "In Progress", "Resolved"];
if (!in_array($filter, $allowedFilter)) $filter = "All";

if ($filter != "All") {
    $safeFilter = mysqli_real_escape_string($conn, $filter);
    $where = "WHERE c.status='$safeFilter'";
}

// 🔔 MARK NOTIFICATIONS AS READ (SAFE LOCATION)
mysqli_query($conn, "
    UPDATE admin_notifications
    SET is_read = 1
    WHERE type = 'complaint'
");

// ---------------- FETCH ALL COMPLAINTS ----------------
$complaints = mysqli_query($conn, "
    SELECT c.*, s.full_name, s.email
    FROM complaints c
    JOIN students s ON c.student_id = s.student_id
    $where
    ORDER BY c.complaint_id DESC
");




?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Complaints</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f6fb; font-family:system-ui; }
.page-card { background:#fff; border-radius:18px; padding:26px; box-shadow:0 10px 24px rgba(0,0,0,.06); }
.card-status { padding:6px 12px; border-radius:20px; font-weight:500; }
</style>
</head>
<body>

<div class="container mt-4">

<div class="page-card">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">
    📝 Complaints Management
    <?php if ($notifCount > 0) { ?>
        <span class="badge bg-danger"><?= $notifCount ?></span>
    <?php } ?>
</h3>

    <a href="../admin/dashboard.php" class="btn btn-outline-primary btn-sm">← Back to Dashboard</a>
</div>

<?php if ($error) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>
<?php if ($success) { ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php } ?>

<!-- Filter -->
<form method="get" class="mb-4 d-flex gap-2">
    <select name="status" class="form-select" style="max-width:220px;">
        <?php foreach($allowedFilter as $opt) { ?>
            <option value="<?= $opt ?>" <?= $filter==$opt ? "selected" : "" ?>><?= $opt ?></option>
        <?php } ?>
    </select>
    <button class="btn btn-primary">Filter</button>
</form>

<?php if (mysqli_num_rows($complaints) == 0) { ?>
    <div class="alert alert-info">No complaints found.</div>
<?php } ?>

<?php while($c = mysqli_fetch_assoc($complaints)) { ?>
<div class="card mb-3">
    <div class="card-body">

        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="mb-1">
                    <?= htmlspecialchars($c['subject']) ?>
                    <span class="badge bg-<?= 
                        ($c['status']=="Pending" ? "warning" :
                        ($c['status']=="In Progress" ? "primary" : "success"))
                    ?> card-status">
                        <?= htmlspecialchars($c['status']) ?>
                    </span>
                </h5>
                <div class="text-muted small">
                    <strong>Student:</strong> <?= htmlspecialchars($c['full_name']) ?>
                    | <strong>Email:</strong> <?= htmlspecialchars($c['email']) ?>
                    | <strong>Complaint ID:</strong> <?= (int)$c['complaint_id'] ?>
                    <?php if (!empty($c['created_at'])) { ?>
                        | <strong>Date:</strong> <?= htmlspecialchars($c['created_at']) ?>
                    <?php } ?>
                </div>
            </div>
            <div>
                <a href="complaints.php?delete=<?= (int)$c['complaint_id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this complaint?');">
                   Delete
                </a>
            </div>
        </div>

        <hr>

        <p class="mb-2"><strong>Description:</strong></p>
        <div class="p-2 rounded" style="background:#f8f9fa;">
            <?= nl2br(htmlspecialchars($c['description'])) ?>
        </div>

        <hr>

        <form method="post">
            <input type="hidden" name="complaint_id" value="<?= (int)$c['complaint_id'] ?>">

            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label"><strong>Status</strong></label>
                    <select name="status" class="form-select" required>
                        <option value="Pending" <?= $c['status']=="Pending" ? "selected" : "" ?>>Pending</option>
                        <option value="In Progress" <?= $c['status']=="In Progress" ? "selected" : "" ?>>In Progress</option>
                        <option value="Resolved" <?= $c['status']=="Resolved" ? "selected" : "" ?>>Resolved</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label"><strong>Admin Reply</strong></label>
                    <textarea name="admin_reply" class="form-control" rows="2"
                              placeholder="Write reply to student..."><?= htmlspecialchars($c['admin_reply']) ?></textarea>
                </div>
            </div>

            <button type="submit" name="update_complaint" class="btn btn-success mt-2">Save Reply / Update</button>
        </form>

    </div>
</div>
<?php } ?>

</div>
</div>

</body>
</html>
