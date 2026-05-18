<?php
session_start();
$hostname = "localhost";
$username = "root";
$password = "";
$database = "hospital";

$conn = mysqli_connect($hostname, $username, $password, $database);

//  DELETE 
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM patients WHERE id = '$del_id'");
    echo "<script>alert('Patient record delete success!'); window.location.href='patients_list.php';</script>";
    exit();
}

//UPDATE 
if (isset($_POST['update'])) {
    $uid     = $_POST['uid'];
    $uname   = $_POST['p_name'];
    $ucontact = $_POST['p_contact'];
    $uage    = $_POST['p_age'];
    $ugender   = $_POST['p_gender'];
    $ublood    = $_POST['p_blood'];
    $udisease  = $_POST['p_disease'];
    $uaddress  = $_POST['p_address'];
    $ustatus  = $_POST['p_status'];  

    $usql = "UPDATE patients SET
             full_name='$uname', contact='$ucontact', age='$uage',
             gender='$ugender', blood_group='$ublood', disease='$udisease',
             address='$uaddress', status='$ustatus'
             WHERE id='$uid'";
    mysqli_query($conn, $usql);
    echo "<script>alert('Patient record update success!'); window.location.href='patients_list.php';</script>";
    exit();
}

// SEARCH 
$search = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];
    $sql = "SELECT * FROM patients WHERE id LIKE '%$search%' OR full_name LIKE '%$search%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM patients ORDER BY id DESC";
}
$result = mysqli_query($conn, $sql);

// EDIT DATA FETCH
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id  = $_GET['edit'];
    $edit_res = mysqli_query($conn, "SELECT * FROM patients WHERE id = '$edit_id'");
    $edit_data = mysqli_fetch_assoc($edit_res);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareSync - Patient Records</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
 <link rel="stylesheet" href="cssF/patientlist.css">
</head>
    <body>
   
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
        <p>Patient Management</p>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-category">MAIN</div>
        <div class="sidebar-item">
            <a href="adminpage.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></div>
        <div class="sidebar-item">
            <a href="appointment.php" > <i class="fas fa-calendar-check"></i><span>Appointments</span></a></div>
        <div class="sidebar-category">PEOPLE</div>
        <div class="sidebar-item">
            <a href="patient.php"><i class="fas fa-user-plus"></i><span>Register Patient</span></a></div>
        <div class="sidebar-item">
            <a href="doctor.php"><i class="fas fa-user-md"></i><span>Doctors</span></a></div>
        <div class="sidebar-item active"><a href="patients_list.php"><i class="fas fa-users"></i><span>Patients List</span></a></div>
        <div class="sidebar-category">FINANCE & MEDICAL</div>
        <div class="sidebar-item">
            <a href="billing.php"><i class="fas fa-file-invoice-dollar"></i><span>Billing</span></a></div>
        <div class="sidebar-item"><a href="laboratory.php"><i class="fas fa-flask"></i><span>Laboratory</span></a></div>
        <div class="sidebar-item"><a href="patients_list.php"><i class="fas fa-bed"></i><span>Beds</span></a></div>
        <div class="sidebar-category">ADMIN</div>
        <div class="sidebar-item"><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content slide-animation">
<div class="container">

   <div class="header">
    <h2><i class="fas fa-users"></i> Patient Records</h2>
    <a href="patient.php" class="btn-add">
        <i class="fas fa-plus"></i> Add New Patient
    </a>
</div>

    <!-- Search -->
    <div class="search-box">
        <form action="patients_list.php" method="GET" style="display:flex; width:100%; gap:10px; align-items:center;">
            <input type="text" name="search" class="search-input"
                   placeholder="🔍 Name or ID  search "
                   value="<?php echo $search; ?>">
            <button type="submit" class="btn-add">
                <i class="fas fa-search"></i> Search
            </button>
            <?php if ($search != ""): ?>
                <a href="patients_list.php" class="btn-clear">
                    <i class="fas fa-times"></i> Clear
                </a>
            <?php endif; ?>
        </form>
     </div>

    <!-- Table -->
    <div class="table-container">
        <table class="patient-table">
           
                <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Contact</th>
                    <th>Age / Gender</th>
                    <th>Blood Group</th>
                    <th>Disease</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
           
           
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><span class="id-badge">#<?php echo $row['id']; ?></span></td>
                    <td><strong><?php echo $row['full_name']; ?></strong></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><?php echo $row['age']; ?> Yrs / <?php echo $row['gender']; ?></td>
                    <td><span class="badge blood-badge"><?php echo $row['blood_group']; ?></span></td>
                    <td><?php echo !empty($row['disease']) ? $row['disease'] : 'N/A'; ?></td>
                    <td>
                        <?php
                        $st = isset($row['status']) ? $row['status'] : 'OPD';
                        if ($st == 'Admitted'):
                        ?>
                            <span class="status-admitted">🛏️ Admitted</span>
                        <?php elseif ($st == 'Discharged'): ?>
                            <span class="status-discharged">✅ Discharged</span>
                        <?php else: ?>
                            <span class="status-opd">🏥 OPD</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <a href="patients_list.php?edit=<?php echo $row['id']; ?>" class="btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="patients_list.php?delete=<?php echo $row['id']; ?>"
                           class="btn-delete" title="Delete"
                           onclick="return confirm('confirm delete?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">
                    <div class="no-data">
                        <i class="fas fa-search"></i>
                        no data
                    </div>
                </td></tr>
            <?php endif; ?>
            
           </table>
         </div>

      </div>
</div>

<!-- EDIT MODAL -->
<?php if ($edit_data): ?>
<div class="modal-bg show">
    <div class="modal">
        <h3><i class="fas fa-user-edit"></i> Patient Edit Karein</h3>
        <form action="patients_list.php" method="POST">
            <input type="hidden" name="uid" value="<?php echo $edit_data['id']; ?>">

            <div class="modal-row">
                <div class="modal-group">
                    <label>Full Name</label>
                    <input type="text" name="p_name" value="<?php echo $edit_data['full_name']; ?>" required>
                </div>
                <div class="modal-group">
                    <label>Contact</label>
                    <input type="text" name="p_contact" value="<?php echo $edit_data['contact']; ?>">
                </div>
            </div>

            <div class="modal-row">
                <div class="modal-group">
                    <label>Age</label>
                    <input type="number" name="p_age" value="<?php echo $edit_data['age']; ?>">
                </div>
                <div class="modal-group">
                    <label>Gender</label>
                    <select name="p_gender">
                 <option <?php if($edit_data['gender']=='Male') 
                              echo 'selected'; ?>>Male</option>
                         <option <?php if($edit_data['gender']=='Female')
                             echo 'selected'; ?>>Female</option>
                        <option <?php if($edit_data['gender']=='Other')
                              echo 'selected'; ?>>Other</option>
                    </select>
                </div>
            </div>

            <div class="modal-row">
                <div class="modal-group">
                    <label>Blood Group</label>
                    <select name="p_blood">
                        <?php
                        $bloods = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
                        foreach ($bloods as $b) {
                            $sel = ($edit_data['blood_group'] == $b) ? 'selected' : '';
                            echo "<option $sel>$b</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-group">
                    <label>Disease</label>
                    <input type="text" name="p_disease" value="<?php echo $edit_data['disease']; ?>">
                </div>
            </div>

        
            <div class="modal-row">
                <div class="modal-group">
                    <label><i class="fas fa-bed"></i> Patient Status</label>
                    <select name="p_status">
                        <option value="OPD"        <?php if(isset($edit_data['status']) && $edit_data['status']=='OPD')       
                            
                            echo 'selected'; ?>>🏥 OPD — Outpatient</option>
                        <option value="Admitted"   <?php if(isset($edit_data['status']) && $edit_data['status']=='Admitted')
                            
                            echo 'selected'; ?>>🛏️ Admitted — Inpatient</option>
                        <option value="Discharged" <?php if(isset($edit_data['status']) && $edit_data['status']=='Discharged')
                             echo 'selected'; ?>>✅ Discharged</option>
                    </select>
                </div>
                <div class="modal-group">
                    <label>Address</label>
                    <textarea name="p_address" rows="2">
                        <?php 
                    echo $edit_data['address']; ?></textarea>
                </div>
            </div>

            <div class="modal-btns">
                <button type="submit" name="update" class="btn-update">
                    <i class="fas fa-save"></i> Update 
                </button>
                <a href="patients_list.php" class="btn-cancel-modal">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

</body>
</html>