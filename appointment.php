<?php
session_start();
error_reporting(E_ERROR | E_PARSE);


$adminName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';
$adminRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';


// agar session set nahi ya role admin nahi to redirect
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../home.php");
    exit();}
    
$conn = mysqli_connect("localhost", "root", "", "hospital");
if (!$conn) 
    die("Connection Failed: " . mysqli_connect_error());

if(isset($_POST['submit'])){
    
    $patient_id = $_POST['patient_id'];
    $doctor_id  = $_POST['doctor_id'];
    $app_date   = $_POST['app_date'];
    $app_time  = $_POST['app_time'];
    $reason    = $_POST['reason'];
    $condition  = $_POST['condition'];
    $status     = "Pending";

    $sql = "INSERT INTO `appointments`
            (`patient_id`, `doctor_id`, `app_date`, `app_time`, `reason`, `condition`, `status`)
            VALUES ('$patient_id', '$doctor_id', '$app_date', '$app_time', '$reason', '$condition', '$status')";

            //excution
            $result = mysqli_query($conn, $sql);
           
            ///msg pass
            if ($result) {
        $_SESSION['status'] = "success";
    } else {
        $_SESSION['status'] = "error";
    }

    header("Location: http://localhost/hospital/appointment.php");
    exit();

}

//  SESSION MESSAGE 
$message = "";
if (isset($_SESSION['status'])) {
    $message = $_SESSION['status'];
    unset($_SESSION['status']);
}
// ===== PATIENTS DROPDOWN =====
$a= "SELECT id, full_name FROM patients ORDER BY id ASC";
$patients = mysqli_query($conn,$a );

// ===== DOCTORS DROPDOWN =====
$b="SELECT id, full_name, specialization FROM doctors ORDER BY id ASC";
$doctors = mysqli_query($conn, $b);
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | CareSync Hospital</title>

    <!-- font icon -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <!-- css -->
     <link rel="stylesheet" href="cssF/appointment.css">
     <style>
        .sidebar {  scrollbar-width: thin;}
        @keyframes slide-from-right {
    0% {
        opacity: 0;
        transform: translateX(200px); /* Right side */
    }
    100% {
        opacity: 1;
        transform: translateX(0); /*stop in original place*/
    }
}

.slide-animation {
    animation: slide-from-right 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
}

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { padding: 15px; }
            .input-row { flex-direction: column; gap: 15px; }
        }
    </style>
</head>
<body>


<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
        <p>Appointments</p>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-category">MAIN</div>
        <div class="sidebar-item"><a href="adminpage.php">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span></a></div>
        <div class="sidebar-item active">
            <a href="appointment.php">
                <i class="fas fa-calendar-check"></i>
                <span>Appointments</span></a></div>
         <div class="sidebar-item ">
            <a href="appointments_list.php">
                <i class="fas fa-list"></i> Appointments List</a></div>
        <div class="sidebar-category">PEOPLE</div>
        <div class="sidebar-item">
            <a href="patient.php"><i class="fas fa-user-plus">

            </i><span>Register Patient</span></a></div>
        <div class="sidebar-item">
            <a href="patients_list.php">
                <i class="fas fa-users"></i><span>Patients List</span></a></div>
        <div class="sidebar-item">
            <a href="doctor.php"><i class="fas fa-user-md"></i>
            <span>Register Doctor</span></a></div>
        <div class="sidebar-item">
            <a href="doctors_list.php">
                <i class="fas fa-hospital-user"></i><span>Doctors List</span></a></div>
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
  

<!-- Main content -->
 <div class="main-content ">

 <div class="top-header  slide-animation">
    <h2><i class="fas fa-calendar-check"></i>Book Appointment</h2>
    <div class="admin-info">
    <i class="fas fa-bell" style="color:#888; cursor:pointer;"></i>
    <img src="https://ui-avatars.com/api/?name=<?php echo $adminName; ?>&background=1e3c72&color=fff&rounded=true&size=40" alt="Admin">
    <span style="font-weight:600;"><?php echo $adminName; ?></span>
</div>
 </div>

 <div class="form-container slide-animation">
    <div class="form-header">
        <i class="fas fa-calendar-plus"></i>
        <div>
                <h3>New Appointment</h3>
                <p>Fill details to book an appointment</p>
            </div>
    </div>
 
     <form action="" method="POST" onsubmit="return validateForm()">

            <!-- Patient + Doctor -->
            <div class="input-row">
                <div class="input-group">
                    <label><i class="fas fa-user-injured"></i> Select Patient *</label>
                    <select name="patient_id" id="patient_id">
                        <option value="">-- Select Patient --</option>
                        <?php while ($p = mysqli_fetch_assoc($patients)): ?>
                            <option value="<?php echo $p['id']; ?>">
                                PT#<?php echo str_pad($p['id'], 3, '0', STR_PAD_LEFT); ?> — <?php echo $p['full_name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-user-md"></i> Select Doctor *</label>
                    <select name="doctor_id" id="doctor_id">
                        <option value="">-- Select Doctor --</option>
                        <?php while ($d = mysqli_fetch_assoc($doctors)): ?>
                            <option value="<?php echo $d['id']; ?>">
                                DR#<?php echo str_pad($d['id'], 3, '0', STR_PAD_LEFT); ?> — Dr. <?php echo $d['full_name']; ?> — <?php echo $d['specialization']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <!-- Date + Time -->
            <div class="input-row">
                <div class="input-group">
                    <label><i class="fas fa-calendar-alt"></i> Appointment Date *</label>
                    <input type="date" name="app_date" id="app_date"
                           min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="input-group">
                    <label><i class="fas fa-clock"></i> Appointment Time *</label>
                    <input type="time" name="app_time" id="app_time">
                </div>
            </div>

            <!-- Reason + Condition -->
            <div class="input-row">
                <div class="input-group">
                    <label><i class="fas fa-stethoscope"></i> Reason / Disease</label>
                    <input type="text" name="reason" placeholder="e.g., Fever, Checkup">
                </div>
                <div class="input-group">
                    <label><i class="fas fa-heartbeat"></i> Patient Condition *</label>
                    <select name="condition" id="condition">
                        <option value="Normal">Normal — Routine checkup</option>
                        <option value="Critical">Critical — Emergency / Urgent</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-register">
                <i class="fas fa-save"></i> Book Appointment
            </button>

        </form>

        
        <!-- PHP Success/Error Message -->
         <!-- in css , classes define success-msg,error-msg-->
         <div  id="responseMessage"
         class="<?php echo($message == 'success') ? 'success-msg' : 'error-msg';?>"
        style="margin-top: 15px; padding: 12px; border-radius: 10px; text-align: center;
         <?php echo ($message != '') ? 'display: block;' : 'display: none;'; ?>" >
    <?php
                if ($message == "success") 
                    echo "✅ Appointment Booked Successfully!";
                if ($message == "error")   
                    echo "❌ Booking Failed! Try again.";
            ?>
    
    </div>
     </div>
</div>
<script>
    function validateForm(){
        const patient = document.getElementById('patient_id');
        const doctor = document.getElementById('doctor_id');
        const date = document.getElementById('app_date');
         const time  = document.getElementById('app_time');
    const responseMsg = document.getElementById('responseMessage');

    let isValid = true;
    const myfield = [patient, doctor, date, time];
     myfield.forEach(el => el.classList.remove('error-border'));
    responseMsg.style.display = 'none';

     if (patient.value === "")
         { patient.classList.add('error-border');
      isValid = false; }

    if (doctor.value === "") 
         { doctor.classList.add('error-border'); 
     isValid = false; }
    if (date.value === "")   
         { date.classList.add('error-border'); 
       isValid = false; }
    if (time.value === "")   
         { time.classList.add('error-border');  
      isValid = false; }

    if (!isValid) {
        responseMsg.innerHTML = "❌ Please fill all required fields!";
        responseMsg.className = "error-msg";
        responseMsg.style.cssText = "display:block; margin-top:15px; padding:12px; border-radius:10px; text-align:center;";
        setTimeout(function() 
        { responseMsg.style.display = 'none'; }, 4000);
        return false;
    }
    return true;
}
    // PHP message auto hide
window.onload = function() {
    const responseMsg = document.getElementById('responseMessage');
    if (responseMsg && responseMsg.innerText.trim() !== "") {
        responseMsg.style.display = 'block';
        setTimeout(function() { responseMsg.style.display = 'none'; }, 4000);
    }
};
</script>

</body>
</html>