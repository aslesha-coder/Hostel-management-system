<?php 
include("../db/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/login.php");
    exit();
}

// ----------------- KPI COUNTS -----------------
$students_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$rooms_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rooms"))['total'];
$applications_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM applications WHERE status='Pending'"))['total'];
$complaints_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints WHERE status='Pending'"))['total'];

// ----------------- STUDENTS LIST -----------------
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY student_id DESC");

// ----------------- NOTIFICATIONS -----------------
$notifications = mysqli_query($conn, "
    SELECT *
    FROM admin_notifications
    WHERE is_read = 0 AND type = 'complaint'
    ORDER BY created_at DESC
    LIMIT 5
");
$notification_count = mysqli_num_rows($notifications);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background:#f4f6fb;
    font-family:system-ui, sans-serif;
    margin:0;
}

/* Layout */
.wrapper{
    display:flex;
    min-height:100vh;
}

/* Sidebar */
.sidebar{
    width:260px;
    background:#fff;
    border-right:1px solid #e5e7eb;
    padding:20px;
}
.sidebar h4{
    font-weight:800;
    margin-bottom:30px;
}
.sidebar a{
    display:block;
    padding:12px 16px;
    margin-bottom:6px;
    color:#374151;
    text-decoration:none;
    border-radius:10px;
    font-weight:500;
}
.sidebar a.active,
.sidebar a:hover{
    background:#eef2ff;
    color:#2563eb;
}

/* Main */
.main{
    flex:1;
    padding:30px;
}

/* Top bar */
.topbar{
    background:#fff;
    padding:18px 24px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.05);
    margin-bottom:30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* KPI cards */
.kpi-card{
    position:relative;
    overflow:hidden;
    border-radius:16px;
    padding:20px;
    background:#fff;
    box-shadow:0 6px 20px rgba(0,0,0,.05);
    transition:0.2s;
}
.kpi-card:hover{ box-shadow:0 10px 24px rgba(0,0,0,.1); }
.kpi-card::after{
    content:'';
    position:absolute;
    width:60px;
    height:60px;
    border-radius:50%;
    opacity:0.15;
    top:-15px;
    right:-15px;
}
.kpi-primary{ border-left:5px solid #4f46e5; }
.kpi-primary::after{ background:#4f46e5; }
.kpi-success{ border-left:5px solid #22c55e; }
.kpi-success::after{ background:#22c55e; }
.kpi-warning{ border-left:5px solid #f59e0b; }
.kpi-warning::after{ background:#f59e0b; }
.kpi-danger{ border-left:5px solid #ef4444; }
.kpi-danger::after{ background:#ef4444; }

/* Chart cards */
.chart-card{
    background:#fff;
    border-radius:18px;
    padding:22px;
    box-shadow:0 10px 24px rgba(0,0,0,.06);
}

/* Table */
.table-card{
    background:#fff;
    border-radius:18px;
    padding:22px;
    box-shadow:0 10px 24px rgba(0,0,0,.06);
}
.table thead{ background:#f9fafb; }
.table th{ font-weight:700; color:#374151; }

/* Dark mode */
.dark body{ background:#0f172a; color:#e5e7eb; }
.dark .sidebar, .dark .topbar, .dark .kpi-card, .dark .chart-card, .dark .table-card{ background:#111827 !important; color:#e5e7eb; }
.dark .sidebar a{ color:#9ca3af; }
.dark .sidebar a.active{ background:#1f2933; color:#fff; }
.dark table{ color:#e5e7eb; }

/* Sidebar collapse */
.sidebar.collapsed{ width:80px; }
.sidebar.collapsed a{ text-align:center; font-size:0; }
.sidebar.collapsed a::before{ content:'•'; font-size:20px; }

/* Notification dropdown */
.dropdown-menu { max-height: 350px; overflow-y: auto; }
</style>
</head>

<body>
<div class="wrapper">

<!-- Sidebar -->
<div class="sidebar">
    <h4>🏠 Hostel Admin</h4>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="rooms.php">Rooms</a>
    <a href="menu.php">Menu</a>
    <a href="applications.php">Applications</a>
    <a href="complaints.php">Complaints</a>
    <a href="announcements.php">Announcements</a>
    <a href="logout.php" class="text-danger fw-bold">Logout</a>
</div>

<!-- Main -->
<div class="main">

<!-- Topbar -->
<div class="topbar">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Overview</h4>
        <small class="text-muted">Welcome back, Admin</small>
    </div>

    <!-- 🔔 Notification Bell + Dark/Sidebar Buttons -->
    <div class="d-flex align-items-center gap-2">

        <!-- 🔔 Notification Bell -->
        <div class="dropdown">
            <button class="btn btn-light position-relative" data-bs-toggle="dropdown">
                🔔
                <?php if ($notification_count > 0) { ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= $notification_count ?>
                    </span>
                <?php } ?>
            </button>

            <ul class="dropdown-menu dropdown-menu-end p-2" style="width:300px;">
                <li class="fw-bold px-2 mb-1">Complaint Notifications</li>
                <hr class="my-1">

                <?php if ($notification_count == 0) { ?>
                    <li class="px-2 text-muted">No new complaints</li>
                <?php } ?>

                <?php while ($n = mysqli_fetch_assoc($notifications)) { ?>
                    <li class="px-2 small mb-2">
                        <?= htmlspecialchars($n['message']) ?><br>
                        <span class="text-muted small"><?= $n['created_at'] ?></span>
                    </li>
                <?php } ?>

                <hr class="my-1">
                <li class="text-center">
                    <a href="complaints.php" class="small fw-bold">View All</a>
                </li>
            </ul>
        </div>

        <button onclick="toggleDark()" class="btn btn-sm btn-outline-primary">🌙</button>
        <button onclick="toggleSidebar()" class="btn btn-sm btn-light">☰</button>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="kpi-card kpi-primary">
            <h6>Total Students</h6>
            <h2><?= $students_count ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card kpi-success">
            <h6>Total Rooms</h6>
            <h2><?= $rooms_count ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card kpi-warning">
            <h6>Pending Applications</h6>
            <h2><?= $applications_pending ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card kpi-danger">
            <h6>Pending Complaints</h6>
            <h2><?= $complaints_pending ?></h2>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="chart-card">
            <h6 class="fw-bold mb-3">Students Growth</h6>
            <canvas id="lineChart" height="110"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="chart-card">
            <h6 class="fw-bold mb-3">Applications Status</h6>
            <canvas id="pieChart"></canvas>
        </div>
    </div>
</div>

<!-- Table -->
<div class="table-card">
    <h5 class="fw-bold mb-3">Student Details</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($row=mysqli_fetch_assoc($students)){ ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</div>
</div>

<script>
function toggleDark(){ document.documentElement.classList.toggle('dark'); }
function toggleSidebar(){ document.querySelector('.sidebar').classList.toggle('collapsed'); }

// Charts
document.addEventListener('DOMContentLoaded', function () {
    // Line Chart
    new Chart(document.getElementById('lineChart'), {
        type:'line',
        data:{
            labels:['Jan','Feb','Mar','Apr','May','Jun'],
            datasets:[{
                label:'Students',
                data:[10,30,55,80,120,<?= $students_count ?>],
                borderColor:'#4f46e5',
                backgroundColor:'rgba(79,70,229,.12)',
                pointRadius:4,
                tension:0.45,
                fill:true
            }]
        },
        options:{
            plugins:{ legend:{ display:false } },
            scales:{ y:{ beginAtZero:true } }
        }
    });

    // Pie Chart
    new Chart(document.getElementById('pieChart'), {
        type:'doughnut',
        data:{
            labels:['Pending','Approved'],
            datasets:[{
                data:[<?= $applications_pending ?>,<?= max(1,$students_count-$applications_pending) ?>],
                backgroundColor:['#f59e0b','#22c55e']
            }]
        },
        options:{
            plugins:{ legend:{ position:'bottom' } },
            cutout:'65%'
        }
    });
});
</script>

<!-- Bootstrap JS for dropdown -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
