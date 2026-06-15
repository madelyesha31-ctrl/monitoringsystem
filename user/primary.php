    <?php
    session_start();
    include "../connect.php";

    // Only Admin can access
   if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
    }

    // Get Girls
    $girls_query = mysqli_query($conn, "SELECT * FROM primary_users WHERE gender='Female' ORDER BY id DESC");

    // Get Boys
    $boys_query = mysqli_query($conn, "SELECT * FROM primary_users WHERE gender='Male' ORDER BY id DESC");
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Primary</title>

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
    color: white;
}

/* TITLES */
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

/* GLASS CARD */
.card {
    background: rgba(255,255,255,0.12) !important;
    border: none !important;
    backdrop-filter: blur(10px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.25);
    color: #fff;
    border-radius: 15px !important;
}

/* TABLE STYLE (DARK GLASS MATCH) */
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

.btn-add-primary:hover,
.btn-save-primary:hover {
    transform: scale(1.05);
}

/* MODAL GLASS */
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
/* FIX GENDER DROPDOWN TEXT VISIBILITY */
.custom-dropdown {
    position: relative;
    width: 100%;
}

/* MAIN BOX */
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

/* TEXT */
.dropdown-selected span {
    color: #000000;
    font-weight: 500;
}

/* ICON */
.dropdown-selected i {
    color: #2f4f2f;
    font-size: 16px;
}

/* DROPDOWN LIST */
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
/* ICON */
.icon-box {
    font-size: 28px;
    color: #a5d6a7;
}
#selectedGender,
#selectedprimaryGender {
    color: #000000 !important;
}
.custom-dropdown {
    position: relative;
    width: 100%;
}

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
    z-index: 9999; /* 🔥 FIX: must be higher than modal */
}

/* Bootstrap modal fix */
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
<a href="primary.php" class="nav-link active"><i class="bi bi-people-fill"></i> Primary</a>
<a href="144.php" class="nav-link"><i class="bi bi-diagram-3-fill"></i> 144</a>
<a href="1728.php" class="nav-link"><i class="bi bi-diagram-2-fill"></i> 1728</a>
<a href="updates.php" class="nav-link"><i class="bi bi-calendar-week"></i> Updates</a>
<a href="simbalay.php" class="nav-link"><i class="bi bi-house-heart"></i> Simbalay</a>
<a href="pledges.php" class="nav-link"><i class="bi bi-cash-stack"></i> Pledges</a>
<a href="../logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <h2>Primary Leaders</h2>

      
       

        <div class="row mt-4">

            <!-- GIRLS -->
            <div class="col-md-6">
                <div class="card p-3" >
                    <h5 class="text-success fw-bold">Primary Girls</h5>

                     <table class="table table-bordered mt-2">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>144 Disciples</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($girls_query)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>

    <!-- FULL NAME (NORMAL TEXT) -->
    <td class="fw-bold text-success">
        <?= $row['full_name'] ?>
    </td>

    <td><?php echo $row['username']; ?></td>

    <!-- ✅ 144 DISCIPLES DROPDOWN -->
    <td>
        <select class="form-select form-select-sm">
            <?php 
            $items = explode("\n", trim($row['144_disciples']));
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

    

   <td class="text-center">

    <span class="badge bg-secondary">
        <i class="bi bi-eye"></i> 
    </span>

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
                    <h5 class="text-success fw-bold">Primary Boys</h5>

                     <table class="table table-bordered mt-2">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>144 Disciples</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                       <tbody>
<?php while($row = mysqli_fetch_assoc($boys_query)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>

    <!-- FULL NAME (NORMAL TEXT) -->
    <td class="fw-bold text-success">
        <?= $row['full_name'] ?>
    </td>

    <td><?php echo $row['username']; ?></td>

    <!-- ✅ 144 DISCIPLES DROPDOWN -->
    <td>
        <select class="form-select form-select-sm">
            <?php 
            $items = explode("\n", trim($row['144_disciples']));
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

   <td class="text-center">

    <span class="badge bg-secondary">
        <i class="bi bi-eye"></i> 
    </span>

</td>
</tr>
<?php } ?>
</tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
    <!-- MODAL -->
    <div class="modal fade" id="addPrimaryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content pro-modal">

        <!-- HEADER -->
        <div class="modal-header pro-header">
            <h5 class="modal-title fw-bold">
                <i class="bi bi-person-plus-fill me-1"></i>
                Add Primary Leader
            </h5>

            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <form method="POST" action="add_primary.php">

    <div class="modal-body">

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control pro-input" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control pro-input" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control pro-input" required>
        </div>

        <textarea name="144_disciples" class="form-control" rows="4"
                placeholder="Enter names, one per line"></textarea>

        <!-- GENDER (FIXED ONLY ONCE) -->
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

    </div>

    <!-- FOOTER (CORRECT POSITION) -->
    <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit" name="add_primary" class="btn btn-save-primary">
            <i class="bi bi-check-circle me-1"></i>
            Save Leader
        </button>
    </div>

</form>

    </div>
  </div>
</div>
<!-- edit -->
    <div class="modal fade" id="editPrimaryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content pro-modal">

      <!-- HEADER -->
      <div class="modal-header pro-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-pencil-square me-1"></i>
          Edit Primary Leader
        </h5>

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- FORM -->
      <form method="POST" action="edit_primary.php">

        <div class="modal-body">

          <!-- hidden ID -->
          <input type="hidden" name="id" id="edit_id">

          <!-- Full Name -->
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" id="edit_full_name" class="form-control pro-input" required>
          </div>

          <!-- Username -->
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" id="edit_username" class="form-control pro-input" required>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" id="edit_password" class="form-control pro-input">
          </div>

          <!-- Gender -->
          <div class="mb-3 custom-select-box">
            <label class="form-label">Gender</label>

            <div class="custom-dropdown" id="genderprimaryDropdown">

              <div class="dropdown-selected">
                <span id="selectedprimaryGender">Select Gender</span>
                <i class="bi bi-chevron-down"></i>
              </div>

              <div class="dropdown-options">
                <div class="option" data-value="Female">Female</div>
                <div class="option" data-value="Male">Male</div>
              </div>

              <input type="hidden" name="gender" id="edit_genderInput">

            </div>
          </div>

        </div>

        <!-- FOOTER (INSIDE FORM, INSIDE MODAL-CONTENT) -->
        <div class="modal-footer">
          <button type="button" class="btn btn-dark" data-bs-dismiss="modal">
            Cancel
          </button>

          <button type="submit" name="update_primary" class="btn btn-save-primary">
            <i class="bi bi-check-circle me-1"></i>
            Save Leader
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

   
    <div class="modal fade" id="primaryViewModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">

    <div class="modal-content"
         style="
            background:#ffffff !important;
            border:1px solid #e5e7eb;
            border-radius:16px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
         ">

      <div class="modal-header"
           style="background:#f9fafb; border-bottom:1px solid #e5e7eb;">

    <h5 class="modal-title fw-bold" style="color:#000000 !important;">
  144 Disciples
</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body"
           style="background:#ffffff !important; color:#111827;">

        <div id="disciplesList">Loading...</div>

      </div>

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

        // toggle open/close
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

    // INIT YOUR DROPDOWN
    initDropdown("genderDropdown", "selectedGender", "genderInput");

});
</script>
    <script>
function editPrimary(id, full_name, username, gender){

    document.getElementById("edit_id").value = id;
    document.getElementById("edit_full_name").value = full_name;
    document.getElementById("edit_username").value = username;

    // FIXED: correct ID
    document.getElementById("selectedprimaryGender").textContent = gender;
    document.getElementById("edit_genderInput").value = gender;

    const modal = new bootstrap.Modal(document.getElementById('editPrimaryModal'));
    modal.show();
}
</script>
    <script>
    function viewPrimary(primary_id){

        console.log("Clicked Primary ID:", primary_id);

        const modalEl = document.getElementById('primaryViewModal');

        if (!modalEl) {
            alert("Modal not found!");
            return;
        }

        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        document.getElementById("disciplesList").innerHTML = "Loading...";

        fetch("get_144.php?primary_id=" + primary_id)
        .then(res => res.text())
        .then(data => {
            document.getElementById("disciplesList").innerHTML = data;
        })
        .catch(err => {
            document.getElementById("disciplesList").innerHTML =
                "<p class='text-danger'>Failed to load</p>";
        });
    }
    </script>
     <script>
    function view144(primary_id){
    fetch("get_144.php?primary_id=" + primary_id)
    .then(res => res.text())
    .then(data => {
        document.getElementById("modalBody").innerHTML = data;
        new bootstrap.Modal(document.getElementById("viewModal")).show();
    });
}
    </script>
    
    </body>
    </html>