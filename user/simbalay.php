<?php
session_start();
include "../connect.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

/* FETCH DATA */
$query = "SELECT id, cell_leader_name, family_name FROM simbalay_profile ORDER BY cell_leader_name ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simbalay - Christian Life Center</title>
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
            50% { background-position: 100% 0%; }
            100% { background-position: 50% 0%; }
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
            z-index: 100;
        }

        .sidebar h4 {
            text-align: center;
            color: #a5d6a7;
            font-weight: 800;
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
            padding: 40px 30px;
        }

        .page-title {
            color: #ffffff;
            font-size: 2.25rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.15);
            font-weight: 800;
        }

        /* CARDS PANELS (MATCHING UPLOADED SCREENS) */
        .card-panel {
            background: #ffffff !important;
            border: none !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            border-radius: 16px !important;
            color: #000000 !important;
            padding: 24px;
        }

        .panel-heading {
            color: #2f4f2f;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        /* EXACT SPEC TABLE LAYOUT STYLE */
        .table {
            color: #000000 !important;
            background-color: #ffffff !important;
        }

        .table thead th {
            background-color: #ffffff !important;
            color: #000000 !important;
            font-weight: 700;
            border-bottom: 2px solid #dee2e6 !important;
            padding: 12px 8px;
        }

        .table td {
            border-bottom: 1px solid #dee2e6 !important;
            padding: 16px 8px;
            vertical-align: middle;
        }

        /* CIRCULAR SYSTEM ACTION BUTTONS */
        .action-btn-circle {
            width: 32px;
            height: 32px;
            border-radius: 50% !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            font-size: 0.85rem;
            line-height: 1;
        }

        /* SIDEBAR LINKS */
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: 700;
            padding: 14px 20px;
            color: #ccc;
            border-radius: 10px;
            margin: 5px 10px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link i {
            font-size: 20px;
            transition: transform 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(165, 214, 167, 0.15);
            color: #a5d6a7;
            transform: translateX(8px) scale(1.05);
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.2) rotate(-5deg);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #4f6f52, #a5d6a7);
            color: #fff;
            transform: scale(1.05);
        }

        /* Button: Add Profile */
        .btn-main {
            background: linear-gradient(135deg, #4f6f52, #a5d6a7) !important;
            border: none !important;
            color: #ffffff !important;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 111, 82, 0.2);
        }

        .btn-main:hover {
            background: linear-gradient(135deg,#4f6f52,#a5d6a7);
            border: none;
            font-weight: 800;
            color: #fff;
        }

        /* Modal Settings */
        .pro-input {
            background-color: #ffffff !important;
            border: 1px solid #ced4da !important;
            color: #000000 !important;
            border-radius: 6px !important;
            padding: 10px 12px !important;
            width: 100% !important;
        }
        .modal-body .form-label {
            font-weight: 600;
            margin-bottom: 6px;
        }
        /* Custom Modal Primary Action Buttons */
.btn-save-primary {
    background: linear-gradient(135deg, #4f6f52, #a5d6a7) !important;
    border: none !important;
    font-weight: 800 !important;
    color: #ffffff !important;
    padding: 10px 24px;
    border-radius: 8px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-save-primary:hover {
    transform: scale(1.05);
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(79, 111, 82, 0.3);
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
        <a href="simbalay.php" class="nav-link active"><i class="bi bi-house-heart"></i> Simbalay</a>
        <a href="pledges.php" class="nav-link"><i class="bi bi-cash-stack"></i> Pledges</a>
        <a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="content">
        <h2 class="page-title">Simbalay Leaders</h2>
        
        <div class="mb-4">
            <button class="btn btn-main d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#profileModal">
                <i class="bi bi-plus-circle"></i> Add Simbalay Profile
            </button>
        </div>

        <div class="card-panel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 15%;">ID</th>
                            <th>Cell Leader Name</th>
                            <th>Family Name</th>
                            <th style="width: 15%;" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($row['id']) ?>
                                    </td>
                                    <td class="fw-bold text-uppercase">
                                        <?= htmlspecialchars($row['cell_leader_name']) ?>
                                    </td>
                                    <td class="text-uppercase text-secondary">
                                        <?= htmlspecialchars($row['family_name']) ?>
                                    </td>
                                    <td class="text-center">
                                       <button type="button" class="btn btn-sm btn-outline-success action-btn-circle me-1" 
                                            onclick="editSimbalay('<?php echo $row['id']; ?>', '<?php echo addslashes($row['cell_leader_name']); ?>', '<?php echo addslashes($row['family_name']); ?>')">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                        <a href="delete_simbalay.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger action-btn-circle" 
                                           onclick="return confirm('Delete this Simbalay profile?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="add_simbalay.php">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold" id="profileModalLabel">Add New Simbalay Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="form-label">Cell Leader Name</label>
                            <input type="text" name="cell_leader_name" class="pro-input" placeholder="Enter cell leader's name" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Family Name</label>
                            <input type="text" name="family_name" class="pro-input" placeholder="Enter family surname" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary px-4" style="border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_simbalay" class="btn btn-save-primary">Save Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="edit_simbalay.php">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="editProfileModalLabel">Edit Simbalay Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Cell Leader Name</label>
                        <input type="text" name="cell_leader_name" id="edit_cell_leader_name" class="pro-input" placeholder="Enter cell leader's name" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold">Family Name</label>
                        <input type="text" name="family_name" id="edit_family_name" class="pro-input" placeholder="Enter family surname" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-4" style="border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="update_simbalay" class="btn btn-save-primary">Update Record</button>
            </div>
            </form>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function editSimbalay(id, leader, family) {
            // Edit modal hooks go here
        }
    </script>
    <script>
function editSimbalay(id, leader, family) {
    // 1. Verify fields exist and assign database records to input values
    if(document.getElementById('edit_id')) {
        document.getElementById('edit_id').value = id;
    }
    if(document.getElementById('edit_cell_leader_name')) {
        document.getElementById('edit_cell_leader_name').value = leader;
    }
    if(document.getElementById('edit_family_name')) {
        document.getElementById('edit_family_name').value = family;
    }

    // 2. Safely initialize and show the Bootstrap 5 modal view layer
    // Note: 'bootstrap' must be lowercase to map correctly to bundle.min.js
    var myModalElement = document.getElementById('editProfileModal');
    if (myModalElement) {
        var editModal = new bootstrap.Modal(myModalElement);
        editModal.show();
    } else {
        console.error("Error: Could not find HTML element with id='editProfileModal'");
    }
}
</script>
</body>
</html>