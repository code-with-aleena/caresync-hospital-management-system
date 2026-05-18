<?php
session_start();
error_reporting(E_ERROR | E_PARSE);

$adminName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';
$adminRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';


if($adminRole != 'admin') {
    header("Location: ../home.php");
    exit();
}

//database connection
$conn = mysqli_connect("localhost", "root", "", "hospital");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
//data collect
if (isset($_POST['submit'])) {

    $name      = $_POST['doc_name'];
    $email     = $_POST['doc_email'];
    $special   = $_POST['doc_special'];
    $timing    = $_POST['doc_timing'];
    $phone     = $_POST['doc_phone'];
    $qual      = $_POST['doc_qual'];

     $photo = "";
    if (!empty($_FILES['doc_photo']['name'])) {
        $img      = $_FILES['doc_photo']['name'];
        $tmp_name = $_FILES['doc_photo']['tmp_name'];
        $folder   = "uploads/" . $img;

        // If the "uploads" folder does not exist, create it automatically
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        move_uploaded_file($tmp_name, $folder);
        $photo = $img;
    }

    //database insetion

    $query ="INSERT INTO `doctors`
            (`full_name`, `email`, `specialization`, `shift_timing`, `contact`, `qualification`, `photo`)
            VALUES ('$name', '$email', '$special', '$timing', '$phone', '$qual', '$photo')";

  $result = mysqli_query($conn, $query);
  if ($result) {
        $_SESSION['status'] = "success";
    } else {
        $_SESSION['status'] = "error";
    }

    // 2. Redirect to the same page
// This clears the form data and prevents duplicate entry on refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

//SESSION MESSAGE CHECK
$message = "";
if (isset($_SESSION['status'])) {
    $message = $_SESSION['status'];
    unset($_SESSION['status']);//DELETE the message from Session memory
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration | CareSync Hospital</title>
    

    <!-- font icon -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <!-- css -->
     <link rel="stylesheet" href="cssF/doctor.css">
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header" id="sidebar">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
        <p>Doctor Registration</p>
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
        <div class="sidebar-item"><a href="patients_list.php"><i class="fas fa-users"></i><span>Patients List</span></a></div>
        <div class="sidebar-item active"><a href="doctor.php"><i class="fas fa-user-md"></i><span>Register Doctor</span></a></div>
        <div class="sidebar-item"><a href="doctor_list.php"><i class="fas fa-hospital-user"></i><span>Doctors List</span></a></div>

        <div class="sidebar-category">FINANCE & MEDICAL</div>
        <div class="sidebar-item"><a href="billing.php"><i class="fas fa-file-invoice-dollar"></i><span>Billing</span></a></div>
        <div class="sidebar-item"><a href="#"><i class="fas fa-flask"></i><span>Laboratory</span></a></div>
        <div class="sidebar-item"><a href="patients_list.php"><i class="fas fa-bed"></i><span>Beds</span></a></div>

        <div class="sidebar-category">ADMIN</div>
        <div class="sidebar-item"><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></div>
    </div>
</div>


<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="top-header slide-animation" >
        <h2><i class="fas fa-user-md"></i> Doctor Registration</h2>
       <div class="admin-info">
    <i class="fas fa-bell" style="color:#888; cursor:pointer;"></i>
    <img src="https://ui-avatars.com/api/?name=<?php echo $adminName; ?>&background=1e3c72&color=fff&rounded=true&size=40" alt="Admin">
    <span style="font-weight:600;"><?php echo $adminName; ?></span>
</div>
    </div>

    <div class="form-container slide-animation">
        <div class="form-header">
            <i class="fas fa-stethoscope"></i>
            <div>
                <h3>Join Medical Team</h3>
                <p>Add new doctors to enhance patient care</p>
            </div>
        </div>

     
        <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

            <!-- Photo Upload -->
           <div class="photo-section">
    <input type="file" name="doc_photo" id="docPhoto" style="display:none">
    
    <img id="imgPreview"
        src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
        class="user-img"
        onclick="uploadPhoto()">

    <p class="photo-text">
        <i class="fas fa-camera"></i> Click to upload profile photo
    </p>
</div>

            <div class="input-row">
                <div class="input-group">
                    <label><i class="fas fa-user"></i> Full Name *</label>
                    <input type="text" name="doc_name" id="docName" placeholder="Enter name">
                </div>
                <div class="input-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="doc_email" placeholder="Enter Email">
                </div>
            </div>

            <div class="input-row">
                <div class="input-group">
                    <label><i class="fas fa-stethoscope"></i> Specialization *</label>
                    <select name="doc_special" id="docSpecial">
                        <option value="" disabled selected>Select Specialization</option>
                        <option>🏥 Cardiologist</option>
                        <option>🧠 Neurologist</option>
                        <option>👶 Pediatrician</option>
                        <option>🩺 Dermatologist</option>
                        <option>🦴 Orthopedic</option>
                        <option>👩‍⚕️ Gynecologist</option>
                        <option>👁️ Ophthalmologist</option>
                    </select>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-clock"></i> Shift Timing *</label>
                    <select name="doc_timing" id="docTiming">
                        <option value="">Select Working Hours</option>
                        <option>🌅 9:00 AM - 5:00 PM (Morning)</option>
                        <option>🌙 5:00 PM - 2:00 AM (Evening)</option>
                        <option>🌃 2:00 AM - 9:00 AM (Night)</option>
                    </select>
                </div>
            </div>

            <div class="input-row">
                <div class="input-group">
                    <label><i class="fas fa-phone"></i> Contact Number *</label>
                    <input type="tel" name="doc_phone" id="docPhone" placeholder="03xx-xxxxxxx">
                </div>
                <div class="input-group">
                    <label><i class="fas fa-graduation-cap"></i> Qualification</label>
                    <input type="text" name="doc_qual" >
                </div>
            </div>

            <button type="submit" name="submit" class="btn-register">
                <i class="fas fa-save"></i> Register Doctor
                <i class="fas fa-arrow-right"></i>
            </button>

        </form>

        <!-- upper delcare mssage and value store aslo  -->
        <div id="responseMessage"
             class="<?php echo ($message == 'success') ? 'success-msg' : 'error-msg'; ?>"
             style="margin-top: 15px; padding: 12px; border-radius: 10px; text-align: center;
                    <?php echo ($message != '') ? 'display: block;' : 'display: none;'; ?>">
            <?php
                if ($message == "success") 
                    echo "✅ Doctor Registered Successfully!";
                if ($message == "error")  
                     echo "❌ Registration Failed! Check database.";
            ?>
        </div>

    </div>
</div>

       <script>

        /* ====== SIDEBAR TOGGLE ====== */
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebarOverlay');
const body     = document.body;
const isMobile = () => window.innerWidth <= 900;
 
function toggleSidebar() {
    if (isMobile()) {
      
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    } else {
        // Desktop: push/pull layout
        body.classList.toggle('sidebar-closed');
    }
}
 

window.addEventListener('resize', () => {
    if (!isMobile()) {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    } else {
        body.classList.remove('sidebar-closed');
    }
});
   
        function uploadPhoto() {
    document.getElementById('docPhoto').click();
}

const input = document.getElementById('docPhoto');
const preview = document.getElementById('imgPreview');

input.addEventListener('change', function() {
    const [file] = this.files;
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.onload = () => {
            URL.revokeObjectURL(preview.src);
        }
    }
});

// Form Validation
function validateForm(){
    const name= document.getElementById('docName');
    const special= document.getElementById('docSpecial');
     const timing    = document.getElementById('docTiming');
    const phone     = document.getElementById('docPhone');
    const responseMsg = document.getElementById('responseMessage');

    let isValid = true;
    
const myFields = [name, special, timing, phone];


myFields.forEach(el => el.classList.remove('error-border')); 
 responseMsg.style.display = 'none';// Hide the old error message box

 //condition
 if(name.value.trim() === "")
 {
    name.classList.add('error-border');
    isValid=false;

 }
 if(special.value ===""){
    special.classList.add('error-border');  isValid = false;  }

    if(timing.value ==="")
{timing.classList.add('error-border');   isValid = false;}
    if(phone.value.trim() === "" || phone.value.length < 11) 
        { phone.classList.add('error-border');    
    isValid = false; }

   if(!isValid) {
     responseMsg.innerHTML = "❌ Please fill all required fields correctly!";
        responseMsg.className = "error-msg";// Change text of the message
        
        responseMsg.style.display = 'block';// Apply the "Red/Error" design from CSS
        setTimeout(() => { responseMsg.style.display = 'none'; }, 4000);
        return false;
    }

    return true; 
}
window.onload = function(){
    const responseMsg =document.getElementById('responseMessage');

    if(responseMsg && responseMsg.innerText.trim() !== ""){
         responseMsg.style.display = 'block';
        setTimeout(() => { responseMsg.style.display = 'none'; }, 4000);
    
    }
};

   

       </script>
    
</body>
</html>s