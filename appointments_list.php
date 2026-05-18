<?php
session_start();
error_reporting(E_ERROR | E_PARSE);

$adminName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';
$adminRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';


if($adminRole != 'admin') {
    header("Location: home.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "hospital");
if (!$conn)
     die("Connection Failed: " . mysqli_connect_error());


// ===== DELETE =====
if (isset($_POST['delete_btn'])) {
    $id = $_POST['delete_id'];
    $a= "DELETE FROM appointments WHERE id=$id";
    mysqli_query($conn, $a);
    $_SESSION['msg'] = "deleted";
    header("Location: appointments_list.php");
    exit();
}

// ===== STATUS UPDATE =====
if (isset($_POST['update_status'])) {
    $id     = $_POST['status_id'];
    $status = $_POST['new_status'];
    $b="UPDATE appointments SET status='$status' WHERE id=$id";
    mysqli_query($conn, $b);
    $_SESSION['msg'] = "updated";
    header("Location: appointments_list.php");
    exit();
}


// ===== EDIT SAVE =====
if (isset($_POST['save_edit'])) {
    $id     = $_POST['edit_id'];
    $app_date  = $_POST['edit_date'];
    $app_time  = $_POST['edit_time'];
    $reason    = $_POST['edit_reason'];
    $condition = $_POST['edit_condition'];
    $status  = $_POST['edit_status'];
   
   $query= "UPDATE appointments SET
        app_date='$app_date', app_time='$app_time',
        reason='$reason', `condition`='$condition', status='$status'
        WHERE id=$id";
    mysqli_query($conn, $query);

    $_SESSION['msg'] = "updated";
    header("Location: appointments_list.php");
    exit();
}

// ===== SESSION MESSAGE =====
$msg = "";
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}


// ===== SEARCH =====
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where  = "";
if (!empty($search)) {
    $where = "AND (p.full_name LIKE '%$search%'
                OR d.full_name LIKE '%$search%'
                OR a.reason    LIKE '%$search%'
               OR a.status    LIKE '%$search%'
               OR a.condition LIKE '%$search%'
               OR CONCAT('PT#', LPAD(a.patient_id, 3, '0')) LIKE '%$search%'
                OR CONCAT('DR#', LPAD(a.doctor_id,  3, '0')) LIKE '%$search%')";
}

// ===== FETCH APPOINTMENTS =====

// Appointment ID
// Patient & Doctor ID from appointments table
// Patient name from patients table
// Doctor name and specialization from doctors table
// Appointment date, time, reason, condition, status

$sql = "SELECT
            a.id,
            a.patient_id,
            a.doctor_id,
            p.full_name  AS patient_name,
            d.full_name  AS doctor_name,
            d.specialization,
            a.app_date,
            a.app_time,
            a.reason,
            a.condition,
            a.status

        FROM appointments a

        JOIN patients p ON a.patient_id = p.id
        JOIN doctors  d ON a.doctor_id  = d.id

        WHERE 1=1 $where

        ORDER BY a.id DESC";

// Run the query
$result = mysqli_query($conn, $sql);

// Count total records found
$total  = mysqli_num_rows($result);

// Get totals for stats
$totalAll = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments"));

$pending  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments WHERE status='Pending'"));

$confirmed= mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments WHERE status='Confirmed'"));
$critical = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM appointments WHERE `condition`='Critical'"));
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments List | Hospital</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="cssF/appointments_list.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header ">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-category">MAIN</div>
        <div class="sidebar-item">
            <a href="adminpage.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
        <div class="sidebar-item">
            <a href="appointment.php">
                <i class="fas fa-calendar-plus"></i> Book Appointment</a></div>
        <div class="sidebar-item active">
            <a href="appointments_list.php"><i class="fas fa-list"></i> Appointments List</a></div>
        <div class="sidebar-category">PEOPLE</div>
        <div class="sidebar-item">
            <a href="patient.php"><i class="fas fa-user-plus"></i> Register Patient</a></div>
        <div class="sidebar-item">
            <a href="patients_list.php"><i class="fas fa-users"></i> Patients List</a></div>
        <div class="sidebar-item">
            <a href="doctor.php"><i class="fas fa-user-md"></i> Register Doctor</a></div>
        <div class="sidebar-item">
            <a href="doctors_list.php"><i class="fas fa-stethoscope"></i> Doctors List</a></div>
            <div class="sidebar-item">
            <i class="fas fa-home"></i>
            <span>Home</span></div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="top-header slide-animation">
        <h2><i class="fas fa-calendar-check"></i> Appointments List</h2>
        <div class="admin-info">
    <i class="fas fa-bell" style="color:#888; cursor:pointer;"></i>
    <img src="https://ui-avatars.com/api/?name=<?php echo $adminName; ?>&background=1e3c72&color=fff&rounded=true&size=40" alt="Admin">
    <span style="font-weight:600;"><?php echo $adminName; ?></span>
</div>
    </div>

    <!-- Alert Message -->
    <?php if ($msg == 'deleted'): ?>
        <div class="alert alert-success" id="alertMsg">Appointment Deleted Successfully!</div>
    <?php elseif ($msg == 'updated'): ?>
        <div class="alert alert-warning" id="alertMsg">Appointment Updated Successfully!</div>
    <?php endif; ?>

     <!-- Stats Cards -->
    <div class="stats-bar">
        <div class="stat-card">
            <div class="stat-icon" style="background:#1e3c72;"><i class="fas fa-calendar-check"></i></div>
            <div><h3><?php echo $totalAll; ?></h3><p>Total</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#f39c12;"><i class="fas fa-clock"></i></div>
            <div><h3><?php echo $pending; ?></h3><p>Pending</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#27ae60;"><i class="fas fa-check-circle"></i></div>
            <div><h3><?php echo $confirmed; ?></h3><p>Confirmed</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#e74c3c;"><i class="fas fa-heartbeat"></i></div>
            <div><h3><?php echo $critical; ?></h3><p>Critical</p></div>
        </div>
    </div>
    

    <!-- Search & Add -->
     <!-- condition if something search then clear btn show otherwise  -->
    <div class="toolbar slide-animation">
        <form method="GET" class="search-box">
            <input type="text" name="search" placeholder="Search by name, doctor, status..." value="<?php echo $search; ?>">
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> Search</button>
            <?php if (!empty($search)): ?>
                <a href="appointments_list.php" class="btn-clear"><i class="fas fa-times"></i> Clear</a>
            <?php endif; ?>
        </form>
        <a href="appointment.php" class="btn-add"><i class="fas fa-plus"></i> New Appointment</a>
    </div>


    <!-- Appointments Table -->
    <div class="table-container slide-animation">
        <div class="table-top">
            <h3><i class="fas fa-list"></i> All Appointments</h3>
            <span><?php echo $total; ?> Record(s)</span>
        </div>

        <?php if ($total > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Patient ID</th>
                    <th>Patient Name</th>
                    <th>Doctor ID</th>
                    <th>Doctor Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Condition</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $sr = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $sr++; ?></td>
                    <td><span class="id-badge pt-badge">
                        PT#<?php echo str_pad($row['patient_id'], 3, '0', STR_PAD_LEFT); ?></span></td>

                    <td><strong><?php echo $row['patient_name']; ?></strong></td>
                    <td><span class="id-badge dr-badge"
                    >DR#<?php echo str_pad($row['doctor_id'], 3, '0', STR_PAD_LEFT); ?></span></td>
                    <td>
                        <div><strong>Dr. <?php echo $row['doctor_name']; ?></strong></div>
                        <small style="color:#888;"><?php echo $row['specialization']; ?></small>
                    </td>
                    <td>
                        <?php echo date('d M Y', strtotime($row['app_date'])); ?>
                    </td>
                    <td>
                        <?php echo date('h:i A', strtotime($row['app_time'])); ?>
                    </td>
                    <td><?php echo $row['reason'] ?: 'N/A'; ?></td>
                    <td>
                        <?php if ($row['condition'] == 'Critical'): ?>
                            <span class="badge badge-critical">Critical</span>
                        <?php else: ?>
                            <span class="badge badge-normal">Normal</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" class="status-form">
                            <input type="hidden" name="status_id" value="<?php echo $row['id']; ?>">
                            <select name="new_status">
                                <option value="Pending" <?php echo ($row['status']=='Pending') ? 'selected' : ''; ?>>
                                    Pending</option>

                                <option value="Confirmed" <?php echo ($row['status']=='Confirmed') ? 'selected' : ''; ?>>
                                    Confirmed</option>
                                <option value="Cancelled" <?php echo ($row['status']=='Cancelled') ? 'selected' : ''; ?>>
                                    Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn-status">Save</button>
                        </form>
                    </td>
                    <td>
                        <div class="action-btns">
                            <button class="btn-edit" onclick="openEditModal(
                                <?php echo $row['id']; ?>,
                                '<?php echo $row['app_date']; ?>',
                                '<?php echo $row['app_time']; ?>',
                                '<?php echo addslashes($row['reason']); ?>',
                                '<?php echo $row['condition']; ?>',
                                '<?php echo $row['status']; ?>'
                            )"><i class="fas fa-edit"></i> Edit</button>
                            
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="delete_btn" class="btn-delete" onclick="return confirm('Delete this appointment?')">
                                    <i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-calendar-times" style="font-size: 40px; color: #ccc;"></i>
            <h3>No Appointments Found</h3>
            <p><?php echo !empty($search) ? "Try different search terms." : "No appointments booked yet."; ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>


<!-- Edit page -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Edit Appointment</h3>
            <button class="close-modal" onclick="closeEditModal()">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="edit_id" id="edit_id">
            
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="edit_date" id="edit_date" required>
            </div>
            
            <div class="form-group">
                <label>Time</label>
                <input type="time" name="edit_time" id="edit_time" required>
            </div>
            
            <div class="form-group">
                <label>Reason</label>
                <input type="text" name="edit_reason" id="edit_reason" placeholder="Reason for appointment">
            </div>
            
            <div class="form-group">
                <label>Condition</label>
                <select name="edit_condition" id="edit_condition">
                    <option value="Normal">Normal</option>
                    <option value="Critical">Critical</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="edit_status" id="edit_status">
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            
            <div class="modal-footer">
                <button type="submit" name="save_edit" class="btn-save">Save Changes</button>
                <button type="button" class="btn-cancel-modal" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
   function openEditModal(id, date, time, reason, condition, status) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_date').value = date;
    document.getElementById('edit_time').value = time;
    document.getElementById('edit_reason').value = reason;
    document.getElementById('edit_condition').value = condition;
    document.getElementById('edit_status').value = status;
    document.getElementById('editModal').classList.add('show');
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('show');
}

// Auto hide alert after 3 seconds
setTimeout(function() {
    var alert = document.getElementById('alertMsg');
    if (alert) {
        alert.style.display = 'none';
    }
}, 3000);

window.onclick = function(event) {
    var modal = document.getElementById('editModal');
    if (event.target == modal) {
        closeEditModal();
    }
}
</script>
</body>
</html>