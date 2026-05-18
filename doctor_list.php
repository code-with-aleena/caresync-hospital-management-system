<?php

//session start
session_start();
error_reporting(E_ERROR | E_PARSE);  //warning ignore

$adminName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';
$adminRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Agar admin nahi hai to home page pe bhejo
if($adminRole != 'admin') {
    header("Location: ../home.php");
    exit();
}
//database connection
$conn = mysqli_connect("localhost", "root", "", "hospital");
if (!$conn)
     die("Connection Failed: " . mysqli_connect_error());

// delete button post
if(isset($_POST['delete_btn'])){

     $id = $_POST['delete_id'];
     // --- PHOTO DELETION PART ---
     $query ="SELECT photo FROM doctors WHERE id=$id";
     $res = mysqli_query($conn,$query);
     $row = mysqli_fetch_assoc($res);  //fetch

     //  Check: If photo name exists AND the file is actually present in the folder
    if (!empty($row['photo']) && file_exists("uploads/" . $row['photo'])) {
        //  Delete the physical file from the "uploads" folder
        unlink("uploads/" . $row['photo']);
    }

    //---DATABASE DELETION PART
    $delete = "DELETE FROM doctors WHERE id=$id";
    mysqli_query($conn, $delete);

    $_SESSION['msg'] = "deleted"; //Save message in session
    header("Location: http://localhost/hospital/doctor_list.php");
    exit();
}


// ---Edit save button
if (isset($_POST['save_edit'])) {
    $id      = $_POST['edit_id'];
    $name    = $_POST['edit_name'];
    $email   = $_POST['edit_email'];
    $special = $_POST['edit_special'];
    $timing  = $_POST['edit_timing'];
    $phone   = $_POST['edit_phone'];
    $qual    = $_POST['edit_qual'];

    //update photo
    $photoUpdate = "";

    if (!empty($_FILES['edit_photo']['name'])) {
        //  Get the new image name and its temporary location
        $img = $_FILES['edit_photo']['name'];
        $tmp = $_FILES['edit_photo']['tmp_name'];

        //  Create "uploads" folder if it doesn't exist
        if (!is_dir("uploads"))
             mkdir("uploads", 0777, true);

        //  Save the new file to your folder
        move_uploaded_file($tmp, "uploads/" . $img);

        //  Create a piece of SQL code to update the photo column
        $photoUpdate = ", photo='$img'";
    }

    $update = "UPDATE doctors SET
                   full_name='$name', email='$email', specialization='$special',
                   shift_timing='$timing', contact='$phone', qualification='$qual'
                   $photoUpdate WHERE id=$id";
    mysqli_query($conn, $update);

    $_SESSION['msg'] = "updated";
    header("Location: http://localhost/hospital/doctor_list.php");
    exit();
}

// SESSION MESSAGE
$msg = "";
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}

//  SEARCH
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where  = "";
if (!empty($search)) {
    $where = "WHERE full_name LIKE '%$search%' OR specialization LIKE '%$search%' OR contact LIKE '%$search%'";
}

// FETCH DOCTORS
$doctors_sql = "SELECT * FROM doctors $where ORDER BY id DESC";
$result      = mysqli_query($conn, $doctors_sql);
$total       = mysqli_num_rows($result);

//  ALL DOCTORS COUNT
$all_sql  = "SELECT id FROM doctors";
$totalAll = mysqli_num_rows(mysqli_query($conn, $all_sql));

// Morning Shift
$m_sql   = "SELECT id FROM doctors WHERE shift_timing LIKE '%Morning%'";
$morning = mysqli_num_rows(mysqli_query($conn, $m_sql));

// Evening Shift
$e_sql   = "SELECT id FROM doctors WHERE shift_timing LIKE '%Evening%'";
$evening = mysqli_num_rows(mysqli_query($conn, $e_sql));

// Night Shift
$n_sql   = "SELECT id FROM doctors WHERE shift_timing LIKE '%Night%'";
$night   = mysqli_num_rows(mysqli_query($conn, $n_sql));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors List | CareSync Hospital</title>
    <!-- font link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- css link -->
    <link rel="stylesheet" href="cssF/doctor_list.css">
</head>
<body>
    <!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
        <p>Medical Staff</p>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-category">MAIN</div>
        <div class="sidebar-item">
            <a href="adminpage.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></div>
        <div class="sidebar-item">
            <a href="appointment.php"><i class="fas fa-calendar-check"></i><span>Appointments</span></a></div>
        <div class="sidebar-category">PEOPLE</div>
        <div class="sidebar-item">
            <a href="patient.php"><i class="fas fa-user-plus"></i><span>Register Patient</span></a></div>
        <div class="sidebar-item">
            <a href="patients_list.php"><i class="fas fa-users"></i><span>Patients List</span></a></div>
        <div class="sidebar-item">
            <a href="doctor.php"><i class="fas fa-user-md"></i><span>Register Doctor</span></a></div>
        <div class="sidebar-item active">
            <a href="doctor_list.php"><i class="fas fa-hospital-user"></i><span>Doctors List</span></a></div>
        <div class="sidebar-category">FINANCE & MEDICAL</div>
        <div class="sidebar-item">
            <a href="billing.php"><i class="fas fa-file-invoice-dollar"></i><span>Billing</span></a></div>
        <div class="sidebar-item">
            <a href="#"><i class="fas fa-flask"></i><span>Laboratory</span></a></div>
        <div class="sidebar-item">
            <a href="patients_list.php"><i class="fas fa-bed"></i><span>Beds</span></a></div>
        <div class="sidebar-category">ADMIN</div>
        <div class="sidebar-item">
            <a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></div>
            <div class="sidebar-item">
            <i class="fas fa-home"></i>
            <span>Home</span></div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="top-header">
        <h2><i class="fas fa-user-md"></i> Doctors List</h2>
        <div class="admin-info">
    <i class="fas fa-bell" style="color:#888; cursor:pointer;"></i>
    <img src="https://ui-avatars.com/api/?name=<?php echo $adminName; ?>&background=1e3c72&color=fff&rounded=true&size=40" alt="Admin">
    <span style="font-weight:600;"><?php echo $adminName; ?></span>
</div>
    </div>

    <!-- Alert message -->
    <?php if($msg == 'deleted'): ?>
        <div class="alert alert-success" id="alertBox">
            🗑️ Doctor deleted successfully!
        </div>
    <?php elseif($msg == 'updated'): ?>
        <div class="alert alert-warning" id="alertBox">
            ✅ Doctor updated successfully!
        </div>
    <?php endif; ?>

    <!-- 4box (stats) -->
    <div class="stats-bar">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#667eea,#764ba2);">
                <i class="fas fa-user-md"></i></div> <!-- doctor icon -->
            <div>
                <h3><?php echo $totalAll; ?></h3><p>Total Doctors</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#f39c12;">
                <i class="fas fa-sun"></i></div>
            <div>
                <h3><?php echo $morning; ?></h3><p>Morning Shift</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#27ae60;">
                <i class="fas fa-cloud-sun"></i></div>
            <div>
                <h3><?php echo $evening; ?></h3><p>Evening Shift</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#8e44ad;">
                <i class="fas fa-moon"></i></div>
            <div><h3><?php echo $night; ?></h3><p>Night Shift</p></div>
        </div>
    </div>

    <!-- Toolbar - Search + Add Doctor  -->
    <div class="toolbar">
        <form method="GET" class="search-box">
            <input type="text" name="search"
                   placeholder="Search name, specialization, contact..."
                   value="<?php echo $search; ?>">
            <button type="submit" class="btn-search">
                <i class="fas fa-search"></i> Search
            </button>
            <?php if (!empty($search)): ?>
                <a href="doctor_list.php" class="btn-clear">
                    <i class="fas fa-times"></i> Clear
                </a>
            <?php endif; ?>
        </form>
        <a href="doctor.php" class="btn-add">
            <i class="fas fa-plus"></i> Add Doctor
        </a>
    </div>

    <!-- table -->
    <div class="table-container">
        <div class="table-top">
            <h3><i class="fas fa-list" style="margin-right:8px;color:#667eea;"></i>All Doctors</h3>
            <span><?php echo $total; ?> Record<?php echo $total != 1 ? 's' : ''; ?></span>
        </div>

        <?php if ($total > 0): ?>
            <table>
                <tr>
                    <th>#</th>
                    <th>Doctor</th>
                    <th>Specialization</th>
                    <th>Contact</th>
                    <th>Qualification</th>
                    <th>Shift</th>
                    <th>Actions</th>
                </tr>

                <?php
                $sr = 1;
                while ($doc = mysqli_fetch_assoc($result)):

                    // PHOTO CHECK
                    if (!empty($doc['photo']) && file_exists("uploads/" . $doc['photo'])) {
                        $photoPath = "uploads/" . $doc['photo'];
                    } else {
                        $photoPath = "https://ui-avatars.com/api/?name=" . urlencode($doc['full_name']) . "&background=667eea&color=fff&size=44&rounded=true";
                    }

                    // SHIFT COLOR CHECK
                    $shift = $doc['shift_timing'];
                    if (str_contains($shift, 'Morning')) {
                        $shiftClass = 'badge-morning';   // Blue
                    } elseif (str_contains($shift, 'Evening')) {
                        $shiftClass = 'badge-evening';   // Orange
                    } elseif (str_contains($shift, 'Night')) {
                        $shiftClass = 'badge-night';     // Dark
                    } else {
                        $shiftClass = 'badge-morning';   // Default
                    }
                ?>
                <tr>
                    <td style="font-weight:700;color:#bbb;"><?php echo $sr++; ?></td>
                    <td>
                        <div class="doc-info">
                            <img src="<?php echo $photoPath; ?>" class="doc-avatar"
                                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($doc['full_name']); ?>&background=667eea&color=fff&size=44'">
                            <div>
                                <div class="doc-name">Dr. <?php echo $doc['full_name']; ?></div>
                                <!-- ternary operator -->
                                <div class="doc-email"><?php echo !empty($doc['email']) ? $doc['email'] : 'N/A'; ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-spec">
                        <?php echo $doc['specialization']; ?></span></td>
                    <td><?php echo !empty($doc['contact']) ? $doc['contact'] : 'N/A'; ?></td>
                    <td><?php echo !empty($doc['qualification']) ? $doc['qualification'] : 'N/A'; ?></td>
                    <td><span class="badge <?php echo $shiftClass; ?>"><?php echo $doc['shift_timing']; ?></span></td>
                    <td>
                        <div class="action-btns">
                            <!-- EDIT BUTTON -->
                            <button class="btn-edit-row"
                                onclick="openEdit(
                                    '<?php echo $doc['id']; ?>',
                                    '<?php echo addslashes($doc['full_name']); ?>',
                                    '<?php echo addslashes($doc['email']); ?>',
                                    '<?php echo addslashes($doc['specialization']); ?>',
                                    '<?php echo addslashes($doc['shift_timing']); ?>',
                                    '<?php echo addslashes($doc['contact']); ?>',
                                    '<?php echo addslashes($doc['qualification']); ?>',
                                    '<?php echo $photoPath; ?>'
                                )">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <!-- DELETE - POST form -->
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?php echo $doc['id']; ?>">
                                <button type="submit" name="delete_btn" class="btn-delete-row"
                                        onclick="return confirm('Delete Dr. <?php echo addslashes($doc['full_name']); ?>?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>

        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-md"></i>
                <h3>No Doctors Found</h3>
                <p style="font-size:0.85rem;margin-top:5px;">
                    <?php echo !empty($search) ? "Try different search terms." : "No doctors registered yet."; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
    <!-- end table logic -->

    <!-- EDIT Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-user-edit" style="color:#667eea;margin-right:8px;"></i>Edit Doctor</h3>
                <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" id="edit_id">

                <div class="modal-photo-sec">
                    <input type="file" name="edit_photo" id="editPhoto" accept="image/*" hidden>
                    <img id="modalAvatar" src="" class="modal-avatar"
                         onclick="document.getElementById('editPhoto').click()">
                    <p class="modal-photo-text"><i class="fas fa-camera"></i> Click photo to change</p>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="edit_name" id="edit_name" placeholder="Full Name">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="edit_email" id="edit_email" placeholder="Email">
                    </div>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-stethoscope"></i> Specialization</label>
                        <select name="edit_special" id="edit_special">
                            <option value="">Select</option>
                            <option>Cardiologist</option>
                            <option>Neurologist</option>
                            <option>Pediatrician</option>
                            <option>Dermatologist</option>
                            <option>Orthopedic</option>
                            <option>Gynecologist</option>
                            <option>Ophthalmologist</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-clock"></i> Shift Timing</label>
                        <select name="edit_timing" id="edit_timing">
                            <option value="">Select</option>
                            <option>9:00 AM - 5:00 PM (Morning)</option>
                            <option>5:00 PM - 2:00 AM (Evening)</option>
                            <option>2:00 AM - 9:00 AM (Night)</option>
                        </select>
                    </div>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-phone"></i> Contact</label>
                        <input type="tel" name="edit_phone" id="edit_phone" placeholder="03xx-xxxxxxx">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-graduation-cap"></i> Qualification</label>
                        <input type="text" name="edit_qual" id="edit_qual" placeholder="MBBS, FCPS">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" name="save_edit" class="btn-save">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <button type="button" class="btn-cancel" onclick="closeModal()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>

// 1. OPEN EDIT MODAL
function openEdit(id, name, email, special, timing, phone, qual, photo) {
    document.getElementById('edit_id').value    = id;
    document.getElementById('edit_name').value  = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_qual').value  = qual;
    document.getElementById('modalAvatar').src  = photo;
    setSelect('edit_special', special);
    setSelect('edit_timing', timing);
    document.getElementById('editModal').classList.add('active');
}

// 2. SET DROPDOWN VALUE
function setSelect(id, val) {
    const sel = document.getElementById(id);
    for (let i = 0; i < sel.options.length; i++) {
        if (sel.options[i].text === val)
             sel.selectedIndex = i;
    }
}

// 3. CLOSE MODAL
function closeModal() {
    document.getElementById('editModal').classList.remove('active');
}

// 4. CLICK OUTSIDE = CLOSE
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) 
        closeModal();
});

// 5. PHOTO PREVIEW
document.getElementById('editPhoto').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('modalAvatar').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// 6. HIDE ALERT AFTER 4 SEC
window.onload = function() {
    const alertBox = document.getElementById('alertBox');
    if (alertBox) setTimeout(function() { 
        alertBox.style.display = 'none'; }, 4000);
};

</script>


</body>
</html>