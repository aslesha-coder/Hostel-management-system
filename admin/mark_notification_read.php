<?php
include("../db/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    exit();
}

$nid = (int)$_GET['id'];

mysqli_query($conn, "
    UPDATE admin_notifications
    SET is_read = 1
    WHERE notification_id = $nid
");

