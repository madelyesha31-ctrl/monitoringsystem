<?php
session_start();
include "../connect.php";

/* ONLY USER ACCESS */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

/* COUNTS (customize for user) */
$primary_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM primary_users"))['total'] ?? 0;
$level144_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM leaders_144"))['total'] ?? 0;
$level1728_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM leaders_1728"))['total'] ?? 0;
$updates_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM updates_profiles"))['total'] ?? 0;
$pledges_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pledges"))['total'] ?? 0;

// Dynamic placeholder for update metrics if table doesn't track counts separately yet
$updates_count = $updates_count ?? 0; 
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
body {
    margin: 0;
    font-family: "Segoe UI", sans-serif;
    background: linear-gradient(135deg,#2f3e2f,#4f6f52,#ffffff);
    background-size: 300% 300%;
    animation: gradientMove 10s ease infinite;
    font-weight: 500;
    color: #fff;
}

/* 🔥 ANIMATION FIX */
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: #2f4f2f;
    backdrop-filter: blur(12px);
    padding-top: 25px;
    color: white;
    overflow-y: auto;
}

/* SIDEBAR TITLE */
.sidebar h4 {
    text-align: center;
    color: #a5d6a7;
    font-weight: 800;
}

/* SIDEBAR LINKS */
.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #ccc;
    padding: 12px 20px;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 700;
    font-size: 15px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    color: #a5d6a7;
}

/* LOGO */
.sidebar-logo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 2px solid #a5d6a7;
    object-fit: cover;
    display: block;
    margin: 0 auto 10px;
}

/* CONTENT */
.content {
    margin-left: 250px;
    padding: 30px;
    color: white;
    font-weight: 500;
    overflow-x: hidden;
}

/* HEADINGS */
h1, h2, h3, h4, h5 {
    font-weight: 800;
}

/* HEADER CARD */
.header-card {
    background: rgba(255,255,255,0.15);
    border-radius: 12px;
    padding: 15px;
}

/* CARD BOX */
.card-box {
    padding: 20px;
    border-radius: 15px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(10px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.25);
    transition: 0.3s;
    font-weight: 600;
    color: #fff;
}

.card-box:hover {
    transform: translateY(-6px) scale(1.03);
    box-shadow: 0 10px 35px rgba(0,0,0,0.35);
}

/* ICON */
.icon-box {
    font-size: 32px;
    opacity: 0.9;
}

/* BUTTON */
.quick-btn {
    background: linear-gradient(135deg,#4f6f52,#a5d6a7);
    border: none;
    font-weight: 800;
    letter-spacing: 0.5px;
    color: #fff;
}

/* STRONG TEXT */
strong {
    font-weight: 800;
}

/* SMALL TEXT FIX */
small {
    color: #e0e0e0;
}

/* TABLE SAFETY (if you use tables later) */
table {
    color: #fff;
}
/* SIDEBAR LINKS */
.sidebar .nav-link {
    display: flex;
    align-items: center;
    gap: 12px;

    font-size: 17px; /* BIGGER TEXT */
    font-weight: 700;

    padding: 14px 20px;
    color: #ccc;

    border-radius: 10px;
    margin: 5px 10px;

    transition: all 0.3s ease;
}

/* ICON SIZE */
.sidebar .nav-link i {
    font-size: 20px;
    transition: transform 0.3s ease;
}

/* HOVER EFFECT 🔥 */
.sidebar .nav-link:hover {
    background: rgba(165, 214, 167, 0.15);
    color: #a5d6a7;

    transform: translateX(8px) scale(1.05); /* MOVE + GROW */
}

/* ICON ANIMATION */
.sidebar .nav-link:hover i {
    transform: scale(1.2) rotate(-5deg);
}

/* ACTIVE PAGE */
.sidebar .nav-link.active {
    background: linear-gradient(135deg, #4f6f52, #a5d6a7);
    color: #fff;

    transform: scale(1.05);
}

/* ACTIVE ICON */
.sidebar .nav-link.active i {
    transform: scale(1.2);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="text-center mb-3">
        <img src="../images/logo.jpg" class="sidebar-logo">
    </div>

    <h4>Christian Life Center Isulan</h4>
    <hr style="border-color:#a5d6a7;">

    <a href="dashboard.php" class="nav-link active"><i class="bi bi-house-door-fill"></i> Dashboard</a>
    <a href="primary.php" class="nav-link"><i class="bi bi-people-fill"></i> Primary</a>
    <a href="144.php" class="nav-link"><i class="bi bi-diagram-3-fill"></i> 144</a>
    <a href="1728.php" class="nav-link"><i class="bi bi-diagram-2-fill"></i> 1728</a>
    <a href="updates.php" class="nav-link"><i class="bi bi-calendar-week"></i> Updates</a>
    <a href="simbalay.php" class="nav-link"><i class="bi bi-house-heart"></i> Simbalay</a>
    <a href="pledges.php" class="nav-link"><i class="bi bi-cash-stack"></i> Pledges</a>
    <a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- CONTENT WRAPPER -->
<div class="content">

    <!-- HEADER SECTION -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-white border-opacity-10 gap-3">
        <div>
            <h2 class="mb-1" style="letter-spacing: -0.5px;">Admin Dashboard</h2>
            <p class="mb-0 text-white-50 small">Network overview and weekly structural progress monitoring</p>
        </div>
        <div>
            <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 border border-white border-opacity-10 rounded-2">
                <i class="bi bi-calendar3 me-2"></i>Active Cycle Track
            </span>
        </div>
    </div>

    <!-- HEADER SYSTEM NOTICE -->
    <div class="card-box header-card mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-shield-check-fill fs-5" style="color: #a5d6a7;"></i>
            <h5 class="mb-0" style="color: #a5d6a7;">CLC Monitoring System</h5>
        </div>
        <small class="d-block lh-base" style="color: #e2ebe2;">
        <strong>Admin Notice:</strong> Monitor the structural expansion of Christian Life Group networks systematically. Verify that cell group progress and tracking data (Weeks 1–4) across all layers are comprehensively updated before the close of the reporting window.
    </small>
    </div>

    <!-- TOP ROW: NETWORKS (3 CARDS) -->
    <div class="row g-4 mb-4">

        <!-- Primary Leaders -->
        <div class="col-md-4">
            <div class="card-box h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="text-white-50 text-uppercase tracking-wider small">Primary Leaders</h6>
                        <i class="bi bi-people-fill icon-box" style="color: #a5d6a7;"></i>
                    </div>
                    <h2 class="my-2 display-6 fw-bold"><?php echo number_format($primary_count); ?></h2>
                </div>
                <div class="pt-2 border-top border-white border-opacity-10 mt-2">
                    <small style="font-size: 12px; color: #b2cbb2;">
                        <i class="bi bi-check-circle-fill me-1"></i> Direct Core Team
                    </small>
                </div>
            </div>
        </div>

        <!-- 144 Leaders -->
        <div class="col-md-4">
            <div class="card-box h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="text-white-50 text-uppercase tracking-wider small">144 Network</h6>
                        <i class="bi bi-diagram-3-fill icon-box" style="color: #90caf9;"></i>
                    </div>
                    <h2 class="my-2 display-6 fw-bold"><?php echo number_format($level144_count); ?></h2>
                </div>
                <div class="pt-2 border-top border-white border-opacity-10 mt-2">
                    <small style="font-size: 12px; color: #b3cde2;">
                        <i class="bi bi-graph-up me-1"></i> Generation 2 Leaders
                    </small>
                </div>
            </div>
        </div>

        <!-- 1728 Leaders -->
        <div class="col-md-4">
            <div class="card-box h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="text-white-50 text-uppercase tracking-wider small">1728 Network</h6>
                        <i class="bi bi-diagram-2-fill icon-box" style="color: #80deea;"></i>
                    </div>
                    <h2 class="my-2 display-6 fw-bold"><?php echo number_format($level1728_count); ?></h2>
                </div>
                <div class="pt-2 border-top border-white border-opacity-10 mt-2">
                    <small style="font-size: 12px; color: #addce2;">
                        <i class="bi bi-layers me-1"></i> Generation 3 Expansion
                    </small>
                </div>
            </div>
        </div>

    </div>

    <!-- BOTTOM ROW: SYSTEM TRACKING (2 CARDS) -->
    <div class="row g-4 mb-4">

        <!-- Updates -->
        <div class="col-md-6">
            <div class="card-box h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="text-white-50 text-uppercase tracking-wider small">Weekly Progress Updates</h6>
                        <i class="bi bi-calendar-week icon-box" style="color: #b39ddb;"></i>
                    </div>
                    <h2 class="my-2 display-6 fw-bold"><?php echo number_format($updates_count); ?></h2>
                </div>
                <div class="pt-2 border-top border-white border-opacity-10 mt-2">
                    <small style="font-size: 12px; color: #d1c4e9;">
                        <i class="bi bi-arrow-repeat me-1"></i> Submissions logged this week
                    </small>
                </div>
            </div>
        </div>

        <!-- Pledges -->
        <div class="col-md-6">
            <div class="card-box h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="text-white-50 text-uppercase tracking-wider small">Active Pledges</h6>
                        <i class="bi bi-cash-stack icon-box" style="color: #ffe082;"></i>
                    </div>
                    <h2 class="my-2 display-6 fw-bold"><?php echo number_format($pledges_count); ?></h2>
                </div>
                <div class="pt-2 border-top border-white border-opacity-10 mt-2">
                    <small style="font-size: 12px; color: #e2d9b3;">
                        <i class="bi bi-clock-history me-1"></i> Financial tracking matrix
                    </small>
                </div>
            </div>
        </div>

    </div>

</div> <!-- /CONTENT -->

</body>
</html>