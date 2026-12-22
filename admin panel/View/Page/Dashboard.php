<?php
session_start();
if (empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }
require_once __DIR__ . "/../../Model/db.php";
$db = new Database();
$totalUsers = $db->userCount() + $db->countRows("staff");
$totalBuses = $db->countRows("buses");
$totalTrips = $db->countRows("routes");
$totalBookings = $db->countRows("bookings");
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Style.css">
    <script src="../JS/admin.js" defer></script>
    <title>Admin Dashboard - Bus Management</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../Images/logo.jpg" id="logo" alt="Bus Logo">
        <h1>Bus Management System</h1>
        <p>Administration &amp; Fleet Operations Control</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="../../../index.php" class="nav-home">&larr; Portal Home</a>
            <a href="Logout.php" class="nav-logout">Logout</a>
            <a href="Dashboard.php" class="active">Dashboard</a>
            <a href="BusManagement.php">Bus Fleet</a>
            <a href="RouteSchedule.php">Routes &amp; Schedules</a>
            <a href="BookingManagement.php">Bookings</a>
            <a href="UserManagement.php">Users</a>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <h2 id="totalBusesCount"><?php echo $totalBuses; ?></h2>
                <p>Total Registered Buses</p>
            </div>
            <div class="stat-box">
                <h2 id="totalTripsCount"><?php echo $totalTrips; ?></h2>
                <p>Active Routes &amp; Trips</p>
            </div>
            <div class="stat-box">
                <h2 id="totalBookingsCount"><?php echo $totalBookings; ?></h2>
                <p>Passenger Bookings</p>
            </div>
            <div class="stat-box">
                <h2 id="totalUsersCount"><?php echo $totalUsers; ?></h2>
                <p>Authorized Users</p>
            </div>
        </div>
    </div>

    <div class="site-footer">
        <h5>Bus Management System &bull; Final Course Project</h5>
    </div>
</body>
</html>
