<?php
session_start();
include("../db/config.php");

// safety: show SQL errors during development
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];
$username = $_SESSION['username'] ?? "Student";

/* ---------------- FETCH NOTIFICATIONS ---------------- */

// last 5 notifications
$notifications = mysqli_query($conn, "
    SELECT a.notification_id, a.message, a.link, r.id AS read_id
    FROM student_notifications a
    LEFT JOIN student_notification_reads r
        ON a.notification_id = r.announcement_id
        AND r.student_id = $student_id
    WHERE (a.student_id IS NULL OR a.student_id = $student_id)
    ORDER BY a.notification_id DESC
    LIMIT 5
");

// unread count
$unread_result = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM student_notifications a
    LEFT JOIN student_notification_reads r
        ON a.notification_id = r.announcement_id
        AND r.student_id = $student_id
    WHERE (a.student_id IS NULL OR a.student_id = $student_id)
      AND r.id IS NULL
");

$unread_count = mysqli_fetch_assoc($unread_result)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f4f6fb;font-family:system-ui;color:#0f172a;margin:0}

/* Sidebar */
.sidebar{height:100vh;width:220px;position:fixed;top:0;left:0;background:#fff;
border-right:1px solid #e8ecf6;box-shadow:2px 0 14px rgba(0,0,0,.03);
display:flex;flex-direction:column;padding:20px}
.sidebar h4{font-weight:700;margin-bottom:30px}
.sidebar a{display:block;text-decoration:none;color:#0f172a;font-weight:500;
padding:10px 14px;border-radius:12px;margin-bottom:8px}
.sidebar a:hover{background:#eef2ff;color:#2563eb}
.sidebar .logout-btn{margin-top:auto;color:#ef4444;font-weight:600}
.sidebar i{margin-right:8px}

/* Content */
.content{margin-left:240px;padding:30px}

/* Top bar */
.topbar{display:flex;justify-content:flex-end;margin-bottom:20px}

/* Bell */
.bell{position:relative;font-size:1.5rem;color:#2563eb;cursor:pointer}
.bell .badge{position:absolute;top:-5px;right:-10px;background:#ef4444;
font-size:.65rem;border-radius:50%}

/* Dropdown */
.dropdown-menu{max-width:320px;border-radius:14px;padding:0}
.notification-item{padding:10px 14px;border-bottom:1px solid #f1f1f1}
.notification-item:last-child{border-bottom:none}
.notification-item.unread{font-weight:600;background:#f8fafc}

/* Cards */
.page-card{background:#fff;border-radius:18px;padding:26px;
box-shadow:0 10px 24px rgba(0,0,0,.06);margin-bottom:30px}

.dashboard-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:30px}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

/* Dashboard Card Style */
.dashboard-card {
    background: #fff;
    border-radius: 18px;
    padding: 26px;
    box-shadow: 0 12px 26px rgba(0,0,0,.08);
    display: flex;
    align-items: center;
    gap: 18px;
    transition: .25s ease;
    text-decoration: none;
    color: #0f172a;
    position: relative;
    overflow: hidden;
    min-height: 160px;
}

.dashboard-card i {
    font-size: 34px;
    flex-shrink: 0;
}

.dashboard-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 32px rgba(0,0,0,.10);
}

/* Accent circle */
.dashboard-card::after {
    content: "";
    position: absolute;
    width: 90px;
    height: 90px;
    border-radius: 50%;
    opacity: .15;
    top: -25px;
    right: -25px;
}

/* Individual colors */
.card-rooms::after { background: #2563eb; }
.card-menu::after { background: #10b981; }
.card-announcements::after { background: #f59e0b; }
.card-application::after { background: #8b5cf6; }
.card-complaints::after { background: #ef4444; }
.card-book::after { background: #3b82f6; }

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>🏠 Wow Residency</h4>
    <a href="../index.php"><i class="bi bi-house-door-fill"></i> Home</a>
    <a href="menu.php"><i class="bi bi-journal-bookmark-fill"></i> Menu</a>
    <a href="rooms.php"><i class="bi bi-door-open-fill"></i> Rooms</a>
    <a href="announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
    <a href="complaints.php"><i class="bi bi-chat-left-text-fill"></i> Complaints</a>
    <a href="application_status.php"><i class="bi bi-file-earmark-check-fill"></i> Applications</a>
    <a href="apply.php"><i class="bi bi-pencil-square"></i> Book Room</a>
    <a href="../auth/logout.php" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="dropdown">
            <i class="bi bi-bell bell" data-bs-toggle="dropdown">
                <?php if($unread_count>0): ?>
                    <span class="badge"><?= $unread_count ?></span>
                <?php endif; ?>
            </i>

            <ul class="dropdown-menu dropdown-menu-end shadow">
                <?php if(mysqli_num_rows($notifications)==0): ?>
                    <li class="text-center text-muted p-3">No notifications</li>
                <?php else: ?>
                    <?php while($note=mysqli_fetch_assoc($notifications)): ?>
                        <li class="notification-item <?= $note['read_id'] ? '' : 'unread' ?>"
                            data-id="<?= $note['notification_id'] ?>">
                            <?php
$link = trim($note['link'] ?? '');
$message = strtolower($note['message'] ?? '');

/* Decide destination */
if (
    $link === 'menu.php' ||
    strpos($message, 'menu') !== false
) {
    $finalLink = 'menu.php';

} elseif (
    $link === 'announcements.php' ||
    strpos($message, 'announcement') !== false
) {
    $finalLink = 'announcements.php';

} else {
    $finalLink = 'announcements.php';
}
?>

                            


<a href="<?= $finalLink ?>" class="text-decoration-none text-dark">

                            


                                <?= htmlspecialchars($note['message']) ?>
                            </a>
                        </li>
                    <?php endwhile; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <!-- WELCOME -->
    <div class="page-card">
        <h3>Welcome, <?= htmlspecialchars($username) ?> 👋</h3>
        <p class="text-muted mb-0">A safe, comfortable & happy place to live and study.</p>
    </div>

    <!-- DASHBOARD -->
<div class="dashboard-grid">

    <a href="rooms.php" class="dashboard-card card-rooms">
        <i class="bi bi-door-open-fill"></i>
        <div>
            <h5 class="mb-1">Browse Rooms</h5>
            <small class="text-muted">Check available rooms & facilities</small>
        </div>
    </a>

    <a href="menu.php" class="dashboard-card card-menu">
        <i class="bi bi-journal-bookmark-fill"></i>
        <div>
            <h5 class="mb-1">Weekly Menu</h5>
            <small class="text-muted">Breakfast, lunch & dinner</small>
        </div>
    </a>

    <a href="announcements.php" class="dashboard-card card-announcements">
        <i class="bi bi-megaphone-fill"></i>
        <div>
            <h5 class="mb-1">Announcements</h5>
            <small class="text-muted">Latest hostel notices</small>
        </div>
    </a>

    <a href="application_status.php" class="dashboard-card card-application">
        <i class="bi bi-file-earmark-check-fill"></i>
        <div>
            <h5 class="mb-1">Application Status</h5>
            <small class="text-muted">Pending / Approved / Rejected</small>
        </div>
    </a>

    <a href="complaints.php" class="dashboard-card card-complaints">
        <i class="bi bi-chat-left-text-fill"></i>
        <div>
            <h5 class="mb-1">Complaints</h5>
            <small class="text-muted">Submit or review complaints</small>
        </div>
    </a>

    <a href="apply.php" class="dashboard-card card-book">
        <i class="bi bi-pencil-square"></i>
        <div>
            <h5 class="mb-1">Book Room</h5>
            <small class="text-muted">Apply for your preferred room</small>
        </div>
    </a>

</div>


</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).on('click','.notification-item a',function(e){
    e.preventDefault();
    let li=$(this).closest('.notification-item');
    let id=li.data('id');
    let link=$(this).attr('href');

    $.post('mark_read_ajax.php',{id:id},function(){
        li.remove();
        let badge=$('.bell .badge');
        if(badge.length){
            let c=parseInt(badge.text())-1;
            c>0?badge.text(c):badge.remove();
        }
        window.location.href=link;
    });
});
</script>

</body>
</html>
