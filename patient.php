
<?php
session_start();

//Database conncetion
$hostname = "localhost";
$username = "root";
$password = "";
$database = "hospital";

$conn = mysqli_connect($hostname, $username, $password, $database);

//  form submit
if(isset($_POST['submit'])){

$name     = $_POST['p_name'];
$contact  = $_POST['p_contact'];
$age     = $_POST['p_age'];
$gender = $_POST['p_gender'];
$blood =$_POST['p_blood'];
$disease =$_POST['p_disease'];
$address= $_POST['p_address'];
$status = $_POST['p_status'];

 $sql = "INSERT INTO `patients`(`full_name`, `contact`, `age`, `gender`, `blood_group`, `disease`, `address`, `status`)
        VALUES ('$name', '$contact', '$age', '$gender', '$blood', '$disease', '$address', '$status')";

$result= mysqli_query($conn,$sql);

if($result){
    //Succesfully save  msg
    $_SESSION['status'] = "success";
    }else{
        $_SESSION['status'] = "error";
    }
    //  Redirect: After form submit, reload the same page
  header("Location:" . $_SERVER['PHP_SELF']);
  exit();

}
//  When page loads, check if there is any message in session

$message = ""; 
if (isset($_SESSION['status'])) {
    $message = $_SESSION['status'];
    unset($_SESSION['status']);   
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Patient Registration | CareSync Hospital</title>
   <!-- Font-Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="cssF/patient.css">
   
    

    </style>
</head>
<body>
     <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-hospital-user"></i>
            <h4>CareSync Hospital</h4>
            <p>Patient Registration</p>
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-category">MAIN</div>
            <div class="sidebar-item"><a href="adminpage.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></div>
            <div class="sidebar-item"><a href="appointment.php"><i class="fas fa-calendar-check"></i><span>Appointments</span></a></div>

            <div class="sidebar-category">PEOPLE</div>
            <div class="sidebar-item active"><a href="patient.php"><i class="fas fa-user-plus"></i><span>Register Patient</span></a></div>
            <div class="sidebar-item"><a href="patients_list.php"><i class="fas fa-users"></i><span>Patients List</span></a></div>
            <div class="sidebar-item"><a href="doctor.php"><i class="fas fa-user-md"></i><span>Doctors</span></a></div>

            <div class="sidebar-category">FINANCE & MEDICAL</div>
            <div class="sidebar-item"><a href="billing.php"><i class="fas fa-file-invoice-dollar"></i><span>Billing</span></a></div>
            <div class="sidebar-item"><a href="laboratory.php"><i class="fas fa-flask"></i><span>Laboratory</span></a></div>
            <div class="sidebar-item"><a href="patientlist.php"><i class="fas fa-bed"></i><span>Beds</span></a></div>

            <div class="sidebar-category">ADMIN</div>
            <div class="sidebar-item"><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content ">

        <div class="top-header slide-animation">
            <h2><i class="fas fa-notes-medical"></i> Patient Registration</h2>
            <div class="admin-info">
                <i class="fas fa-bell" style="color: #888; cursor: pointer;"></i>
                <img src="https://ui-avatars.com/api/?name=Admin&background=1e3c72&color=fff&rounded=true&size=40" alt="Admin">
                <span style="font-weight: 600;">Admin</span>
            </div>
        </div>

        <div class="form-container  slide-animation ">
            <div class="form-header">
                <i class="fas fa-user-injured"></i>
                <div>
                    <h3>New Patient Registration</h3>
                    <p>Enter patient details to create a new medical record</p>
                </div>
            </div>

            <!-- FORM -  -->
            <form action="" method="POST" onsubmit="return validateForm()">

                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-user"></i> Full Name *</label>
                        <input type="text" name="p_name"  id="p_name" placeholder="Enter patient full name" required>
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-phone"></i> Contact Number</label>
                        <input type="tel" name="p_contact" id="p_contact" placeholder="03xx-xxxxxxx">
                    </div>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-calendar-alt"></i> Age</label>
                        <input type="number" name="p_age" id="p_age" placeholder="Years">
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-venus-mars"></i> Gender</label>
                        <select name="p_gender">
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-tint"></i> Blood Group</label>
                        <select name="p_blood">
                             <option value="" disabled selected>-- Select Blood Group --</option>
                            <option>A+</option>
                            <option>A-</option>
                            <option>B+</option>
                            <option>B-</option>
                            <option>O+</option>
                            <option>O-</option>
                            <option>AB+</option>
                            <option>AB-</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-stethoscope"></i> Disease / Illness</label>
                        <input type="text" name="p_disease" placeholder="Diseases">
                    </div>
                </div>
                <div class="input-row">
    <div class="input-group">
        <label><i class="fas fa-bed"></i> Patient Status</label>
        <select name="p_status">
            <option value="OPD">OPD — Outpatient</option>
            <option value="Admitted">Admitted — Inpatient</option>
            <option value="Discharged">Discharged</option>
        </select>
    </div>
</div>

                <div class="input-group" style="margin-bottom: 18px;">
                    <label><i class="fas fa-map-marker-alt"></i> Permanent Address</label>
                    <textarea name="p_address" rows="2" placeholder="Street, City, Postal Code"></textarea>
                </div>

                <button type="submit" name="submit" class="btn-register">
                    <i class="fas fa-save"></i> Register Patient
                </button>

            </form>
           <!-- PHP  Message  -->
<div id="responseMessage" 
     class="<?php echo ($message == 'success') ? 'success-msg' : 'error-msg'; ?>" 
     style="margin-top: 15px; padding: 12px; border-radius: 10px; text-align: center;
      <?php echo ($message != '') ? 'display: block;' : 'display: none;'; ?>">
    <?php 
        if($message == "success") 
            echo "✅ Patient Registered Successfully!";
        if($message == "error") 
            echo "❌ Registration Failed!";
    ?>
</div>

    </div>      
    <!-- form end -->

    <script>
       function validateForm() {
    const name = document.getElementById('p_name');
    const contact = document.getElementById('p_contact');
    const age = document.getElementById('p_age');
    const responseMsg = document.getElementById('responseMessage');
    
    let isValid = true;

    // Reset styles and hide message before re-validation
    [name, contact, age].forEach(el => el.classList.remove('error-border'));
    responseMsg.style.display = 'none';

    // Validation Checks
    if (name.value.trim() === "") {
        name.classList.add('error-border');
        isValid = false;
    }
    if (contact.value.trim() === "" || contact.value.length < 11) {
        contact.classList.add('error-border');
        isValid = false;
    }
    if (age.value.trim() === "") {
        age.classList.add('error-border');
        isValid = false;
    }

    if (!isValid) {
        responseMsg.innerHTML = "❌ Please fill all fields correctly!";
        responseMsg.className = "error-msg"; 
        responseMsg.style.display = 'block';

        setTimeout(function() {
            responseMsg.style.display = 'none';
        }, 4000); 

        return false;
    }
    return true; 
}


window.onload = function() {
    const responseMsg = document.getElementById('responseMessage');
    
  
    if (responseMsg && responseMsg.innerText.trim() !== "") {
        responseMsg.style.display = 'block'; // Ensure it's visible
        
        setTimeout(function() {
            responseMsg.style.display = 'none';
        }, 4000); 
    }
};

    </script>



    
</body>
</html>