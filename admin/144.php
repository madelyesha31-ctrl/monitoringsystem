<?php
session_start();
include "../connect.php";

// Only Admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

// Get Girls
$girls_query = mysqli_query($conn, "
SELECT l.*, p.full_name AS primary_name
FROM leaders_144 l
LEFT JOIN primary_users p ON l.primary_leader = p.id
WHERE l.gender='Female'
ORDER BY l.id DESC
");

$boys_query = mysqli_query($conn, "
SELECT l.*, p.full_name AS primary_name
FROM leaders_144 l
LEFT JOIN primary_users p ON l.primary_leader = p.id
WHERE l.gender='Male'
ORDER BY l.id DESC
"); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>144</title>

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
.btn-add-144,
.btn-save-144 {
    background: linear-gradient(135deg,#4f6f52,#a5d6a7);
    border: none;
    font-weight: 800;
    color: #fff;
}

/* BUTTONS */
.btn-add-144,
.btn-save-144 {
    background: linear-gradient(135deg,#4f6f52,#a5d6a7);
    border: none;
    font-weight: 800;
    color: #fff;
}

.btn-add-144:hover,
.btn-save-144:hover {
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
/* WHITE CARD */
.card {
    background: #ffffff !important;
    color: #000000 !important;
    border-radius: 15px !important;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

/* TABLE WHITE */
.table {
    background: #ffffff !important;
    color: #000000 !important;
}

/* HEADER */
.table thead {
    background: #f1f5f1 !important;
    color: #2f4f2f !important;
}

/* CELLS */
.table td,
.table th {
    color: #000000 !important;
    border-color: #d1d5db !important;
}

/* FIX GREEN NAME */
.text-success {
    color: #2f4f2f !important;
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

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="text-center mb-2">
        <img src="../images/logo.jpg" class="sidebar-logo">
    </div>

    <h4>Christian Life Center Isulan</h4>
    <hr style="border-color:#00e676;">

    <a href="dashboard.php" class="nav-link"><i class="bi bi-house-door-fill"></i> Dashboard</a>
<a href="primary.php" class="nav-link "><i class="bi bi-people-fill"></i> Primary</a>
<a href="144.php" class="nav-link active"><i class="bi bi-diagram-3-fill"></i> 144</a>
<a href="1728.php" class="nav-link"><i class="bi bi-diagram-2-fill"></i> 1728</a>
 <a href="updates.php" class="nav-link"><i class="bi bi-calendar-week"></i> Updates</a>
 <a href="simbalay.php" class="nav-link"><i class="bi bi-house-heart"></i> Simbalay</a>
<a href="pledges.php" class="nav-link"><i class="bi bi-cash-stack"></i> Pledges</a>
<a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<!-- CONTENT -->
<div class="content">

   <h2>144 Leaders</h2>

        <!-- ADD BUTTON -->
   <button type="button"
    class="btn btn-add-144"
    data-bs-toggle="modal"
    data-bs-target="#add144Modal"
    style="background: linear-gradient(135deg, #4f6f52, #a5d6a7);
           color:#ffffff;
           font-weight:700;">
    
    <i class="bi bi-plus-circle me-1"></i>
    Add 144 Leader
</button>
    <div class="row mt-4">

        <!-- GIRLS -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="text-success fw-bold">144 Girls</h5>

                <table class="table table-bordered mt-2">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Primary leader</th>
                            <th>1728 disciples</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                  <tbody>
<?php while($row = mysqli_fetch_assoc($girls_query)) { ?>
<tr>
    <td><?= $row['id'] ?></td>

    <!-- FULL NAME -->
    <td class="fw-bold text-success">
        <?= htmlspecialchars($row['full_name']) ?>
    </td>

    <!-- USERNAME -->
   

    <!-- PRIMARY LEADER (NORMAL TEXT ONLY) -->
    <td>
        <?= htmlspecialchars($row['primary_name']) ?>
    </td>

    <!-- 1728 DISCIPLES (DROPDOWN) -->
    <td>
        <select class="form-select form-select-sm">
            <?php 
            $items = explode("\n", trim($row['disciples_1728'] ?? ''));
            foreach($items as $item):
                $item = trim($item);
                if($item != ""):
            ?>
                <option><?= htmlspecialchars($item) ?></option>
            <?php 
                endif;
            endforeach;
            ?>
        </select>
    </td>

   

    <!-- ACTIONS -->
    <td class="text-center">

        <!-- EDIT -->
        <button 
            class="btn btn-sm btn-outline-success rounded-circle me-1"
            onclick="edit144(
                '<?= addslashes($row['id']) ?>',
                '<?= addslashes($row['full_name']) ?>',
                '<?= addslashes($row['gender']) ?>',
                '<?= addslashes($row['primary_leader']) ?>'
            )">
            <i class="bi bi-pencil"></i>
        </button>

        <!-- DELETE -->
        <a href="delete_144.php?id=<?= $row['id'] ?>"
           class="btn btn-sm btn-outline-danger rounded-circle"
           onclick="return confirm('Delete this leader?')">
            <i class="bi bi-trash"></i>
        </a>

    </td>
</tr>
<?php } ?>
</tbody>
                </table>
            </div>
        </div>

        <!-- BOYS -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="text-success fw-bold">144 Boys</h5>

              <table class="table table-bordered mt-2">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Primary leader</th>
                            <th>1728 disciples</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                   <tbody>
<?php while($row = mysqli_fetch_assoc($boys_query)) { ?>
<tr>
    <td><?= $row['id'] ?></td>

    <!-- FULL NAME -->
    <td class="fw-bold text-success">
        <?= htmlspecialchars($row['full_name']) ?>
    </td>

    <!-- USERNAME -->

    <!-- PRIMARY LEADER (NORMAL TEXT ONLY) -->
    <td>
        <?= htmlspecialchars($row['primary_name']) ?>
    </td>

    <!-- 1728 DISCIPLES (DROPDOWN) -->
    <td>
        <select class="form-select form-select-sm">
            <?php 
            $items = explode("\n", trim($row['disciples_1728'] ?? ''));
            foreach($items as $item):
                $item = trim($item);
                if($item != ""):
            ?>
                <option><?= htmlspecialchars($item) ?></option>
            <?php 
                endif;
            endforeach;
            ?>
        </select>
    </td>

    <!-- CREATED -->

    <!-- ACTIONS -->
    <td class="text-center">
                <!-- EDIT -->
        <button type="button"
            class="btn btn-sm btn-outline-success rounded-circle me-1"
            onclick="edit144(
                '<?= addslashes($row['id']) ?>',
                '<?= addslashes($row['full_name']) ?>',
                '<?= addslashes($row['gender']) ?>',
                '<?= addslashes($row['primary_leader']) ?>'
            )">
            <i class="bi bi-pencil"></i>
        </button>

        <!-- DELETE -->
        <a href="delete_144.php?id=<?= $row['id'] ?>"
           class="btn btn-sm btn-outline-danger rounded-circle"
           onclick="return confirm('Delete this leader?')">
            <i class="bi bi-trash"></i>
        </a>

    </td>
</tr>
<?php } ?>
</tbody>
                </table>

            </div>
        </div>

    </div>
</div>
<!-- ADD 144 MODAL -->
<!-- ADD 144 MODAL -->
<div class="modal fade" id="add144Modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content pro-modal" style="color:#000;">

      <!-- HEADER -->
      <div class="modal-header pro-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-person-plus-fill me-1"></i>
          Add 144 Leader
        </h5>

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" action="add_144.php">

        <div class="modal-body">

          <!-- Full Name -->
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control pro-input" required>
          </div>

          <!-- PRIMARY LEADER -->
         <select name="primary_leader" class="form-control pro-input" required>
  <option value="">Select Primary Leader</option>

  <?php
  $primary = mysqli_query($conn, "SELECT id, full_name FROM primary_users ORDER BY full_name ASC");
  while($p = mysqli_fetch_assoc($primary)) {
  ?>
    <option value="<?= $p['id'] ?>">
        <?= $p['full_name'] ?>
    </option>
  <?php } ?>
</select>

          <!-- USERNAME -->
          

          <!-- GENDER -->
          <div class="mb-3 custom-select-box">
    <label class="form-label">Gender</label>

    <div class="custom-dropdown" id="genderDropdown">

        <div class="dropdown-selected">
            <span id="selectedGender">Select Gender</span>
            <i class="bi bi-chevron-down"></i>
        </div>

        <div class="dropdown-options">
            <div class="option" data-value="Female">Female</div>
            <div class="option" data-value="Male">Male</div>
        </div>

        <input type="hidden" name="gender" id="genderInput">
    </div>
</div>


          <!-- 1728 DISCIPLES -->
          <div class="mb-3">
            <label class="form-label">1728 Disciples</label>
            <textarea name="disciples_1728"
                      class="form-control"
                      rows="4"
                      placeholder="Enter names, one per line"></textarea>
          </div>

        </div>

        <!-- FOOTER -->
        <div class="modal-footer bg-light">
    <button type="button" class="btn btn-secondary px-4" style="border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" name="add_simbalay" class="btn btn-save-primary">Save Leader</button>
</div>

      </form>

    </div>
  </div>
</div>
<!-- EDIT 144 MODAL -->
<div class="modal fade" id="edit144Modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content pro-modal" style="color:#000;">

      <!-- HEADER -->
      <div class="modal-header pro-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-pencil-square me-1"></i>
          Edit 144 Leader
        </h5>

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- FORM -->
      <form method="POST" action="edit_144.php">
        <div class="modal-body">

            <!-- hidden IDs -->
            <input type="hidden" name="id" id="edit_144_id">
            <input type="hidden" name="primary_id" id="edit_144_primary_id">

            <!-- Full Name -->
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" id="edit_144_full_name" class="form-control pro-input" required>
            </div>

            <!-- Username -->
           
            <!-- Gender Dropdown -->
           <!-- Gender Dropdown -->
<div class="mb-3 custom-select-box">
    <label class="form-label">Gender</label>

    <div class="custom-dropdown" id="genderprimaryDropdown">

        <div class="dropdown-selected">
            <span id="edit_144_selectedGender">Select Gender</span>
            <i class="bi bi-chevron-down"></i>
        </div>

        <div class="dropdown-options">
            <div class="option" data-value="Female">Female</div>
            <div class="option" data-value="Male">Male</div>
        </div>

        <input type="hidden" name="gender" id="edit_144_genderInput">
    </div>
</div>

<!-- 1728 DISCIPLES -->
<div class="mb-3">
    <label class="form-label">1728 Disciples</label>
    <textarea 
        name="disciples_1728"
        id="edit_144_disciples_1728"
        class="form-control"
        rows="4"
        placeholder="Enter names, one per line"></textarea>
</div> 

        <!-- FOOTER -->
        <div class="modal-footer">
            <button type="button" class="btn btn-dark" data-bs-dismiss="modal">
                Cancel
            </button>

            <button type="submit" name="update_144" class="btn btn-save-144">
                <i class="bi bi-check-circle me-1"></i>
                Update 144 Leader
            </button>
        </div>

      </form>

    </div>
  </div>
</div>
 
<!-- BOOTSTRAP JS (IMPORTANT FIX) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    function initDropdown(dropdownId, selectedId, inputId) {

        const dropdown = document.getElementById(dropdownId);
        if (!dropdown) return;

        const selected = document.getElementById(selectedId);
        const input = document.getElementById(inputId);

        const options = dropdown.querySelectorAll(".option");

        dropdown.querySelector(".dropdown-selected").addEventListener("click", function (e) {
            e.stopPropagation();
            dropdown.classList.toggle("active");
        });

        options.forEach(option => {
            option.addEventListener("click", function () {
                selected.textContent = this.dataset.value;
                input.value = this.dataset.value;
                dropdown.classList.remove("active");
            });
        });

        document.addEventListener("click", function () {
            dropdown.classList.remove("active");
        });
    }

    // ADD DROPDOWN
    initDropdown("genderDropdown", "selectedGender", "genderInput");

    // EDIT DROPDOWN ✅ IMPORTANT FIX
    initDropdown("genderprimaryDropdown", "edit_144_selectedGender", "edit_144_genderInput");

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  document.querySelectorAll(".view144Btn").forEach(button => {
    button.addEventListener("click", function () {

      let primaryId = this.getAttribute("data-id");

      // show ID in modal
      document.getElementById("viewPrimaryId").innerText = primaryId;

      // show loading
      document.getElementById("view144Content").innerHTML = "Loading...";

      // fetch data
      fetch("fetch_144.php?primary_id=" + primaryId)
        .then(response => response.text())
        .then(data => {
          document.getElementById("view144Content").innerHTML = data;
        })
        .catch(error => {
          document.getElementById("view144Content").innerHTML = "Error loading data";
        });

    });
  });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    function initDropdown(dropdownId, selectedId, inputId) {

        const dropdown = document.getElementById(dropdownId);
        if (!dropdown) return;

        const selected = document.getElementById(selectedId);
        const input = document.getElementById(inputId);

        const options = dropdown.querySelectorAll(".option");

        // open/close dropdown
        dropdown.querySelector(".dropdown-selected").addEventListener("click", function (e) {
            e.stopPropagation();
            dropdown.classList.toggle("active");
        });

        // select option
        options.forEach(option => {
            option.addEventListener("click", function () {
                selected.textContent = this.dataset.value;
                input.value = this.dataset.value;
                dropdown.classList.remove("active");
            });
        });

        // close when clicking outside
        document.addEventListener("click", function () {
            dropdown.classList.remove("active");
        });
    }

    // INIT YOUR 144 DROPDOWN (IMPORTANT)
    initDropdown(
        "gender144Dropdown",
        "selected144Gender",
        "gender144Input"
    );

});
</script>
<script>
function edit144(id, full_name, username, gender, primary_id){

    document.getElementById("edit_144_id").value = id;
    document.getElementById("edit_144_full_name").value = full_name;
    document.getElementById("edit_144_primary_id").value = primary_id;

    // FIXED
    document.getElementById("edit_144_selectedGender").textContent = gender || "Select Gender";
    document.getElementById("edit_144_genderInput").value = gender || "";

    const dropdown = document.getElementById("genderprimaryDropdown");
    if (dropdown) dropdown.classList.remove("active");

    new bootstrap.Modal(document.getElementById('edit144Modal')).show();
}
</script>



</body>
</html>