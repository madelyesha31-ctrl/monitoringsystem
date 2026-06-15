<?php
session_start();
include "../connect.php";

// Only Admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

// Fetch pledges with their month-by-month payment histories
$query_string = "
    SELECT 
        p.id AS pledge_id,
        p.full_name,
        p.total_pledge_amount,
        pp.id AS payment_id,
        pp.payment_year,
        pp.payment_month,
        pp.is_paid,
        pp.amount_paid,
        pp.paid_at
    FROM pledge_payments pp
    JOIN pledges p ON pp.pledge_id = p.id
    ORDER BY pp.payment_year DESC, pp.payment_month DESC, p.full_name ASC
";

$pledges_query = mysqli_query($conn, $query_string);

// Helper function to convert month numbers to readable strings
function getMonthName($monthNumber) {
    return date("F", mktime(0, 0, 0, $monthNumber, 1));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pledges Ledger</title>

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

/* HEADER BOX (optional if you want upgrade) */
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
.btn-add-primary,
.btn-save-primary {
    background: linear-gradient(135deg,#4f6f52,#a5d6a7);
    border: none;
    font-weight: 800;
    color: #fff;
}

/* BUTTONS */
.btn-add-1728,
.btn-save-1728 {
    background: linear-gradient(135deg,#4f6f52,#a5d6a7);
    border: none;
    font-weight: 800;
    color: #fff;
}

.btn-add-pledges:hover,
.btn-save-pledges:hover {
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
/* PAYMENT STATUS BADGES */
.badge-paid{
background: #d1fae5 !important;
color: #065f46 !important;   /* dark green text */
font-weight: 700;
}

.badge-unpaid{
background: #fee2e2 !important;
color: #991b1b !important;   /* dark red text */
font-weight: 700;
}

/* Force icon colors too */
.badge-paid i,
.badge-unpaid i{
color: inherit !important;
}

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="text-center mb-2">
            <img src="../images/logo.jpg" class="sidebar-logo">
        </div>

        <h4>Christian Life Center Isulan</h4>
        <hr style="border-color:#00e676;">

    <a href="dashboard.php" class="nav-link"><i class="bi bi-house-door-fill"></i> Dashboard</a>
<a href="primary.php" class="nav-link"><i class="bi bi-people-fill"></i> Primary</a>
<a href="144.php" class="nav-link"><i class="bi bi-diagram-3-fill"></i> 144</a>
<a href="1728.php" class="nav-link"><i class="bi bi-diagram-2-fill"></i> 1728</a>
<a href="updates.php" class="nav-link"><i class="bi bi-calendar-week"></i> Updates</a>
<a href="simbalay.php" class="nav-link"><i class="bi bi-house-heart"></i> Simbalay</a>
<a href="pledges.php" class="nav-link active"><i class="bi bi-cash-stack"></i> Pledges</a>
<a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="content">
        <h2>Monthly Pledges</h2>

        <div class="mb-3 d-flex gap-2">
            <button type="button" class="btn btn-add-primary" data-bs-toggle="modal" data-bs-target="#addPledgeModal">
                <i class="bi bi-plus-circle me-1"></i> Add New Profile
            </button>
            <button type="button" class="btn btn-outline-dark fw-bold" data-bs-toggle="modal" data-bs-target="#generateMonthModal">
                <i class="bi bi-calendar-plus me-1"></i> Initialize New Month
            </button>
        </div>

        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-ledger mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Year</th>
                            <th>Month</th>
                            <th>Target Commitment</th>
                            <th>Amount Contributed</th>
                            <th>Payment Status</th>
                            <th>Recorded On</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($pledges_query) > 0) {
                            while($row = mysqli_fetch_assoc($pledges_query)){ 
                        ?>
                        <tr>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= $row['payment_year'] ?></td>
                            <td><?= getMonthName($row['payment_month']) ?></td>
                            <td>₱<?= number_format($row['total_pledge_amount'], 2) ?></td>
                            <td>₱<?= number_format($row['amount_paid'], 2) ?></td>
                            <td>
                                <?php if($row['is_paid'] == 1): ?>
                                    <span class="badge badge-paid rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> PAID</span>
                                <?php else: ?>
                                    <span class="badge badge-unpaid rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> UNPAID</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['paid_at'] ? date("Y-m-d H:i", strtotime($row['paid_at'])) : '—' ?></td>
                            <td class="text-center">
                                <button type="button" 
                                        class="btn btn-sm btn-outline-success rounded-circle me-1"
                                        onclick="openUpdatePaymentModal(
                                            '<?= $row['payment_id'] ?>', 
                                            '<?= htmlspecialchars($row['full_name']) ?>', 
                                            '<?= getMonthName($row['payment_month']) ?> <?= $row['payment_year'] ?>', 
                                            '<?= $row['amount_paid'] ?>', 
                                            '<?= $row['is_paid'] ?>'
                                        )">
                                    <i class="bi bi-currency-exchange me-1"></i> 
                                </button>
                                <a href="delete_payment.php?id=<?= $row['payment_id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle"
                                onclick="return confirm('Are you sure you want to delete this payment record?')"> 
                                <i class="bi bi-trash me-1"></i> 
                            </a>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-muted p-4'>No payment metrics initialization records found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addPledgeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-person-plus-fill me-1"></i> Add New Pledge Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="add_pledge_handler.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required placeholder="e.g. Juan Dela Cruz">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Commitment Amount per Month (₱)</label>
                        <input type="number" step="0.01" name="total_pledge_amount" class="form-control" required placeholder="0.00">
                    </div>
                    <hr>
                    <p class="text-muted small"><i class="bi bi-info-circle"></i> Creating this profile will automatically initialize an **Unpaid** record for the selected month below.</p>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Starting Year</label>
                            <input type="number" name="start_year" class="form-control" value="<?= date('Y') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Starting Month</label>
                            <select name="start_month" class="form-select" required>
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_profile" class="btn btn-save-primary text-dark fw-bold">Save Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="generateMonthModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-calendar-plus me-1"></i> Initialize New Month Ledger</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="initialize_month_handler.php">
                <div class="modal-body">
                    <p class="text-muted mb-3">This action generates an **UNPAID** ledger row for every single active member in your system for the target month selected below.</p>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Target Year</label>
                            <input type="number" name="target_year" class="form-control" value="<?= date('Y') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Target Month</label>
                            <select name="target_month" class="form-select" required>
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="initialize_month" class="btn btn-outline-success fw-bold">Generate Ledger Rows</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <div class="modal fade" id="updatePaymentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark">Update Payment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="update_payment_handler.php">
                    <div class="modal-body">
                        <input type="hidden" name="payment_id" id="modal_payment_id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted mb-0">Contributor</label>
                            <p id="modal_display_name" class="fs-5 fw-bold text-dark mb-0"></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted mb-0">Target Period</label>
                            <p id="modal_display_period" class="fs-6 text-secondary"></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Status</label>
                            <select name="is_paid" id="modal_is_paid" class="form-select" onchange="toggleAmountInput(this.value)">
                                <option value="0">UNPAID</option>
                                <option value="1">PAID</option>
                            </select>
                        </div>

                        <div class="mb-3" id="amount_input_container">
                            <label class="form-label">Amount Contributed (₱)</label>
                            <input type="number" step="0.01" name="amount_paid" id="modal_amount_paid" class="form-control" value="0.00">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_ledger_payment" class="btn btn-add-primary text-dark">Apply Allocation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function openUpdatePaymentModal(id, name, period, amount, isPaid) {
        document.getElementById('modal_payment_id').value = id;
        document.getElementById('modal_display_name').textContent = name;
        document.getElementById('modal_display_period').textContent = period;
        document.getElementById('modal_is_paid').value = isPaid;
        document.getElementById('modal_amount_paid').value = amount;
        
        toggleAmountInput(isPaid);

        const targetModal = new bootstrap.Modal(document.getElementById('updatePaymentModal'));
        targetModal.show();
    }

    function toggleAmountInput(statusValue) {
        const container = document.getElementById('amount_input_container');
        if(statusValue == "1") {
            container.style.display = "block";
        } else {
            document.getElementById('modal_amount_paid').value = "0.00";
            container.style.display = "none";
        }
    }
    </script>
</body>
</html>