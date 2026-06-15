<?php
session_start();
include "../connect.php";

/*
TABLES REQUIRED

updates_profiles
---------------
id
cell_leader_name
full_name
contact_number
fb_account

weekly_updates
--------------
id
profile_id
update_year
update_month
week_number
meeting_status
updates
updated_at
*/

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

/* FETCH DATA */
$query = "
    SELECT
        w.id update_id,
        p.id profile_id,
        p.cell_leader_name,
        p.full_name,
        p.contact_number,
        p.fb_account,
        w.update_year,
        w.update_month,
        w.week_number,
        w.meeting_status,
        w.updates,
        w.updated_at
    FROM weekly_updates w
    INNER JOIN updates_profiles p ON w.profile_id = p.id
    ORDER BY
        w.update_year DESC,
        w.update_month DESC,
        w.week_number ASC,
        p.full_name ASC
";

$result = mysqli_query($conn, $query);

function monthName($month){
    return date("F", mktime(0, 0, 0, $month, 1));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Updates</title>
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
    color: #000000;
}

/* ANIMATION */
@keyframes gradientMove {
    0% { background-position: 50% 0%; }
    50% { background-position: 100% 20%; }
    100% { background-position: 50% 0%; }
}

/* SIDEBAR (MATCH DASHBOARD STYLE) */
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

.sidebar h4 {
    text-align: center;
    color: #a5d6a7;
    font-weight: 800;
}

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
    color: #fff;
}

/* TITLE */
h1, h2, h3, h4, h5 {
    font-weight: 800;
}

/* HEADER BOX */
.header-box {
    background: rgba(255,255,255,0.15);
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 20px;
}

/* CARDS (GLASS STYLE LIKE DASHBOARD) */
.card {
    background: rgba(255,255,255,0.12) !important;
    border: none !important;
    backdrop-filter: blur(10px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.25);
    border-radius: 15px !important;
    color: #fff;
}

/* TABLE STYLE */
.table {
    color: #fff !important;
}

.table thead {
    background: rgba(0,0,0,0.4);
    color: #a5d6a7;
}

.table td, .table th {
    border-color: rgba(255,255,255,0.1) !important;
}

/* BUTTONS */
.btn-add-main,
.btn-save-main {
    background: linear-gradient(135deg,#4f6f52,#a5d6a7);
    border: none;
    font-weight: 800;
    color: #fff;
}

.alert-custom:hover {
    transform: scale(1.05);
}

/* MODAL FIX (KEEP CLEAN WHITE) */
.pro-modal {
    background: #ffffff !important;
    border-radius: 15px;
    color: #1b1b1b !important;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* MODAL HEADER */
.pro-header {
    background: #f1f5f1;
    border-bottom: 1px solid #d1d5db;
    color: #1b1b1b;
}

/* INPUTS INSIDE MODAL */
.pro-modal .form-control,
.pro-modal select,
.pro-modal textarea {
    background: #ffffff;
    border: 1px solid #d1d5db;
    color: #1b1b1b;
}

/* FIX BUTTONS INSIDE MODAL */
.modal-footer .btn-dark {
    background: #2f4f2f;
    border: none;
}

.modal-footer .btn-dark:hover {
    background: #1f3a1f;
}

/* DROPDOWN */
.dropdown-options {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    margin-top: 5px;
    display: none;
    z-index: 999;
}

/* OPEN STATE */
.custom-dropdown.active .dropdown-options {
    display: block;
}

/* OPTIONS */
.option {
    padding: 10px;
    cursor: pointer;
    color: #1b1b1b;
}

.option:hover {
    background: #3e6b3e;
    color: #fff;
}

/* ICON COLORS */
.text-success {
    color: #a5d6a7 !important;
}

/* IMPORTANT: keep dropdown inside modal */
.custom-select-box {
    position: relative;
}

/* dropdown container must stay inside modal */
.custom-dropdown {
    position: relative;
    width: 100%;
}
.dropdown-selected {
    width: 100%;
    height: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #ffffff;
    border: 1px solid #d1d5db;   /* ✅ BORDER FIX */
    border-radius: 8px;
    padding: 0 12px;
    cursor: pointer;
}

/* FIX OPTIONS POSITION */
.dropdown-options {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    margin-top: 5px;
    display: none;
    z-index: 9999; /* IMPORTANT FIX */
    max-height: 180px;
    overflow-y: auto; /* prevents overflow outside modal */
}

/* OPEN STATE */
.custom-dropdown.active .dropdown-options {
    display: block;
}

/* PREVENT MODAL CLIPPING ISSUES */
.modal {
    overflow: visible !important;
}

.modal-dialog {
    overflow: visible !important;
}

.modal-content {
    overflow: visible !important;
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
.gap-2 {
    gap: 0.5rem !important;
}

/* 1. Primary Action Button: Add Profile */
.btn-main {
    background: linear-gradient(135deg, #4f6f52, #a5d6a7) !important;
    border: none !important;
    color: #ffffff !important;
    font-weight: 700;
    letter-spacing: 0.3px;
    padding: 10px 20px;
    border-radius: 8px;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    box-shadow: 0 4px 15px rgba(79, 111, 82, 0.2);
}

.btn-main:hover {
    background: linear-gradient(135deg, #3d563f, #8bc34a) !important;
    color: #ffffff !important;
    transform: scale(1.03); /* Premium micro-interaction pop */
    box-shadow: 0 6px 20px rgba(79, 111, 82, 0.4);
}

.btn-main:active {
    transform: scale(0.98);
}

/* 2. Secondary Outline Button: Initialize Month */
.btn-outline-light {
    border: 2px solid rgba(255, 255, 255, 0.4) !important;
    color: #e8f5e9 !important;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.05) !important;
    backdrop-filter: blur(5px);
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.2) !important;
    border-color: #a5d6a7 !important;
    color: #a5d6a7 !important;
    transform: scale(1.03); /* Matching subtle pop animation */
}

.btn-outline-light:active {
    transform: scale(0.98);
}

/* Inside Icon Spacer Controls */
.btn-main i, 
.btn-outline-light i {
    margin-right: 6px;
    font-size: 1.1rem;
    vertical-align: -2px;
}

/* Form Input Styles */
.modal-body .form-label {
    display: block;
    font-weight: 600;
    color: #000000 !important;
    margin-bottom: 6px;
    font-size: 1rem;
    text-align: left;
}

.pro-input {
    background-color: #ffffff !important;
    border: 1px solid #ced4da !important;
    color: #000000 !important;
    border-radius: 6px !important;
    padding: 10px 12px !important;
    font-size: 1rem !important;
    width: 100% !important;
    box-shadow: none !important;
}

.pro-input:focus {
    border-color: #4f6f52 !important;
    box-shadow: 0 0 0 0.2rem rgba(79, 111, 82, 0.25) !important;
}

/* Modal Window Tweaks */
.modal-content {
    background: #ffffff !important; /* Pure crisp white background */
    border-radius: 12px !important;
    border: none !important;
}

.modal-header {
    border-bottom: 1px solid #dee2e6 !important;
    padding: 20px 24px !important;
}

.modal-body {
    padding: 24px 24px 16px 24px !important;
}

.modal-footer {
    border-top: 1px solid #dee2e6 !important;
    padding: 16px 24px 20px 24px !important;
    justify-content: flex-end !important; /* Snaps buttons perfectly to the right side */
    gap: 12px;
}
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="text-center">
            <img src="../images/logo.jpg" class="sidebar-logo" alt="Logo">
        </div>
        <h4>Christian Life Center Isulan</h4>
        <hr>
        <a href="dashboard.php" class="nav-link"><i class="bi bi-house-door-fill"></i> Dashboard</a>
        <a href="primary.php" class="nav-link"><i class="bi bi-people-fill"></i> Primary</a>
        <a href="144.php" class="nav-link"><i class="bi bi-diagram-3-fill"></i> 144</a>
        <a href="1728.php" class="nav-link"><i class="bi bi-diagram-2-fill"></i> 1728</a>
        <a href="updates.php" class="nav-link active"><i class="bi bi-calendar-week"></i> Updates</a>
        <a href="simbalay.php" class="nav-link"><i class="bi bi-house-heart"></i> Simbalay</a>
        <a href="pledges.php" class="nav-link"><i class="bi bi-cash-stack"></i> Pledges</a>
        <a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="content">
        <h2>Weekly Updates</h2>

        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'Admin'): ?>
            <div class="header-box mb-3 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.15);">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-shield-lock-fill fs-5" style="color: #a5d6a7;"></i>
                    <h6 class="mb-0 fw-bold text-uppercase tracking-wider" style="color: #a5d6a7; font-size: 13px;">System Management Console</h6>
                </div>
                <small class="d-block lh-base text-white-50" style="font-size: 13px;">
                    <strong>Admin Notice:</strong> Monitor the structural expansion of Christian Life Group networks systematically. Verify that cell group progress and tracking data (Weeks 1–4) across all layers are comprehensively updated before the close of the reporting window.
                </small>
            </div>
        <?php endif; ?>

        <div class="d-flex gap-2 mb-3">
            <button class="btn btn-main" data-bs-toggle="modal" data-bs-target="#profileModal">
                <i class="bi bi-plus-circle"></i> Add Profile
            </button>
            <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#monthModal">
                Initialize Month
            </button>
        </div>

        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Leader</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Facebook</th>
                            <th>Year</th>
                            <th>Month</th>
                            <th>Week</th>
                            <th>Status</th>
                            <th>Topic</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?=$row['profile_id']?></td>
                                    <td><?=htmlspecialchars($row['cell_leader_name'])?></td>
                                    <td><?=htmlspecialchars($row['full_name'])?></td>
                                    <td><?=htmlspecialchars($row['contact_number'])?></td>
                                    <td><?=htmlspecialchars($row['fb_account'])?></td>
                                    <td><?=$row['update_year']?></td>
                                    <td><?=monthName($row['update_month'])?></td>
                                    <td>Week <?=$row['week_number']?></td>
                                    <td>
                                        <?php if($row['meeting_status'] == "Met"): ?>
                                            <span class="badge bg-success">MET</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">NOT MET</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?=htmlspecialchars($row['updates'])?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-success rounded-circle me-1" onclick="openUpdate(
                                            <?=$row['update_id']?>, 
                                            '<?=addslashes($row['meeting_status'])?>'
                                        )" id="data-btn-<?=$row['update_id']?>" data-updates="<?=htmlspecialchars($row['updates'], ENT_QUOTES)?>">
                                             <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="delete_update.php?id=<?=$row['update_id']?>" class="btn btn-sm btn-outline-danger rounded-circle"
                                        onclick="return confirm('Are you sure you want to delete this record?');"> 
                                            <i class="bi bi-trash"></i> 
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="11" class="text-center">No Records Found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="add_profile.php" style="width: 100%;">
                <div class="modal-content">
                    
                    <div class="modal-header">
                        <h5 class="modal-title text-dark fw-bold">Add Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-dark">

                        <div class="mb-3">
                            <label class="form-label">Cell Leader</label>
                            <input type="text" name="cell_leader_name" class="form-control pro-input" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control pro-input" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control pro-input">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Facebook Account</label>
                            <input type="text" name="fb_account" class="form-control pro-input">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-main">
                            Save Profile
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="monthModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="initialize_month_handler.php" style="width: 100%;">
                <div class="modal-content">
                    
                    <div class="modal-header">
                        <h5 class="modal-title text-dark fw-bold">Initialize Month</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-dark">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Target Year</label>
                            <input type="number" name="target_year" value="<?=date('Y')?>" class="form-control pro-input" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Target Month</label>
                            <select name="target_month" class="form-select pro-input">
                                <?php for($i=1; $i<=12; $i++): ?>
                                    <option value="<?=$i?>" <?=($i == date('n')) ? 'selected' : ''?>>
                                        <?=monthName($i)?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold mb-2">Target Weeks to Generate</label>
                            <div class="d-flex justify-content-between bg-light p-3 rounded-3 border">
                                <?php for($w=1; $w<=4; $w++): ?>
                                    <div class="form-check form-check-inline m-0">
                                        <input class="form-check-input" type="checkbox" name="weeks[]" value="<?=$w?>" id="week_<?=$w?>" checked>
                                        <label class="form-check-label small fw-bold text-secondary" for="week_<?=$w?>">
                                            Week <?=$w?>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" name="initialize_month" class="btn btn-main">
                            <i class="bi bi-check-circle me-1"></i>
                            Generate Months
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="updateModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="update_week_handler.php" style="width: 100%;">
                <div class="modal-content border-0 shadow rounded">

                    <div class="modal-header bg-light py-3">
                        <h4 class="modal-title fw-bold text-dark">
                            <i class="bi bi-calendar-week me-2"></i>
                            Update Weekly Status
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body px-4 py-4 text-dark">
                        <input type="hidden" name="id" id="update_id">

                        <div class="mb-4">
                            <label class="form-label fw-semibold mb-2">Meeting Status</label>
                            <select name="meeting_status" id="status" class="form-select pro-input" required>
                                <option value="" disabled selected>Select Meeting Status</option>
                                <option value="Met">Met</option>
                                <option value="Not Met">Not Met</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold mb-2">Topic</label>
                            <textarea name="updates" id="updates" rows="5" class="form-control pro-input" placeholder=""></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-dark px-4" data-bs-dismiss="modal" style="border-radius:8px; font-weight:600; min-width:120px;">
                            Cancel
                        </button>
                        <button type="submit" name="submit_update" class="btn" style="background:linear-gradient(135deg,#4f6f52,#8bb894); color:white; border:none; border-radius:8px; font-weight:700; min-width:170px;">
                            <i class="bi bi-check-circle me-1"></i>
                            Save Changes
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function openUpdate(id, status){
        document.getElementById('update_id').value = id;
        document.getElementById('status').value = status;
        
        // Safely extract context string without risk of broken quotes breaking inline parameters
        const btnRef = document.getElementById('data-btn-' + id);
        document.getElementById('updates').value = btnRef.getAttribute('data-updates');

        new bootstrap.Modal(document.getElementById('updateModal')).show();
    }
    </script>
</body>
</html>