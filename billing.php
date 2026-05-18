
<?php

session_start();
error_reporting(E_ERROR| E_PARSE);

//database connection
$conn = mysqli_connect("localhost", "root", "", "hospital");
if (!$conn) 
    die("Connection Failed: " . mysqli_connect_error());

if(isset($_POST['submit'])){

$patient_id =$_POST['patient_id'];
$doctor_id= $_POST['doctor_id'];
$bill_date =$_POST['bill_date'];
$status =$_POST['status'];
$item_names = $_POST['item_name'];
$item_amounts= $_POST['amount'];

//Total calculate
$total = 0;
 foreach($item_amounts as $amt){
    $total += floatval($amt);
 }

 // in bill table, values entr
  $sql = "INSERT INTO `bills` (`patient_id`, `doctor_id`, `bill_date`, `total`, `status`)
            VALUES ('$patient_id', '$doctor_id', '$bill_date', '$total', '$status')";
   
   mysqli_query($conn,$sql);
   $bill_id = mysqli_insert_id($conn);

   //bill items table ,save
   foreach($item_names as $key => $name){
    if(!empty($name)){
        $amt= floatval($item_amounts[$key]);
         mysqli_query($conn, "INSERT INTO `bill_items` (`bill_id`, `item_name`, `amount`)
                                 VALUES ('$bill_id', '$name', '$amt')");
    }
   }
   
    $_SESSION['status']  = "success";
    $_SESSION['bill_id'] = $bill_id;
    header("Location: http://localhost/hospital/billing.php");
    exit();
}

// ===== SESSION MESSAGE =====
$message     = "";
$new_bill_id = 0;
if (isset($_SESSION['status'])) {
    $message     = $_SESSION['status'];
    $new_bill_id = $_SESSION['bill_id'];
    unset($_SESSION['status']);
    unset($_SESSION['bill_id']);
}

// ===== DROPDOWNS =====
$patients = mysqli_query($conn, "SELECT id, full_name FROM patients ORDER BY id ASC");
$doctors  = mysqli_query($conn, "SELECT id, full_name FROM doctors ORDER BY id ASC");


// This query fetches all bill records along with patient and doctor names.
// Data is sorted in descending order so the latest bills appear first.

$query= "
    SELECT b.id, b.bill_date, b.total, b.status,
           p.full_name AS patient_name,
           d.full_name AS doctor_name,
           b.patient_id, b.doctor_id
    FROM bills b
    JOIN patients p ON b.patient_id = p.id
    JOIN doctors  d ON b.doctor_id  = d.id
    ORDER BY b.id DESC
";

$bills = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing | CareSync Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="cssF/billing.css">
</head>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
        <p>Billing</p>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-category">MAIN</div>
        <div class="sidebar-item">
            <a href="adminpage.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></div>
        <div class="sidebar-item">
            <a href="appointment.php"><i class="fas fa-calendar-check"></i><span>Book Appointment</span></a></div>
        <div class="sidebar-item">
            <a href="appointments_list.php"><i class="fas fa-list-alt"></i><span>Appointments List</span></a></div>
        <div class="sidebar-category">PEOPLE</div>
        <div class="sidebar-item">
            <a href="patient.php"><i class="fas fa-user-plus"></i><span>Register Patient</span></a></div>
        <div class="sidebar-item">
            <a href="patients_list.php"><i class="fas fa-users"></i><span>Patients List</span></a></div>
        <div class="sidebar-item">
            <a href="doctor.php"><i class="fas fa-user-md"></i><span>Register Doctor</span></a></div>
        <div class="sidebar-item">
            <a href="doctors_list.php"><i class="fas fa-hospital-user"></i><span>Doctors List</span></a></div>
        <div class="sidebar-category">FINANCE & MEDICAL</div>
        <div class="sidebar-item active"><a href="billing.php"><i class="fas fa-file-invoice-dollar"></i><span>Billing</span></a></div>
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
        <h2><i class="fas fa-file-invoice-dollar"></i> Billing & Invoice</h2>
        <div class="admin-info">
            <i class="fas fa-bell" style="color:#888; cursor:pointer;"></i>
            <img src="https://ui-avatars.com/api/?name=Admin&background=1e3c72&color=fff&rounded=true&size=40" alt="Admin">
            <span style="font-weight:600;">Admin</span>
        </div>
    </div>

     <div class="layout">

       <!-- LEFT: FORM -->
        <div class="col-form">

        <div class="form-container">
                <div class="form-header">
                    <i class="fas fa-file-invoice"></i>
                    <div><h3>Generate Bill</h3></div>
                </div>

                <?php if ($message == 'success'): ?>
                    <div class="success-msg">
                        ✅ Bill saved!
                        <a href="get_invoice.php?id=<?php echo $new_bill_id; ?>" target="_blank" style="color:#1e3c72; margin-left:8px;">
                            <i class="fas fa-print"></i> Print Invoice
                        </a>
                    </div>
                <?php endif; ?>

                <!-- form -->

                <form action="" method="POST" onsubmit="return validateBill()">
                <!-- patient -->
                <div class="input-row">
                        <div class="input-group">
                            <label><i class="fas fa-user"></i> Patient *</label>
                            <select name="patient_id" id="patient_id">
                                 <option value="">-- Select Patient --</option>
                                 <?php while ($p=mysqli_fetch_assoc($patients)): ?>
                                    <option value="<?php echo $p['id']; ?>">
                                      PT#<?php echo str_pad($p['id'], 3, '0', STR_PAD_LEFT); ?> — <?php echo $p['full_name']; ?>  
                                    </option>
                                     <?php endwhile; ?>
                                     </select>
                        </div>
                    </div>
           <!-- doctor -->
                 <div class="input-row">
                        <div class="input-group">
                            <label><i class="fas fa-user-md"></i> Doctor *</label>
                            <select name="doctor_id" id="doctor_id">
                                <option value="">-- Select Doctor --</option>
                                <?php while ($d = mysqli_fetch_assoc($doctors)): ?>
                                    <option value="<?php echo $d['id']; ?>">
                                        DR#<?php echo str_pad($d['id'], 3, '0', STR_PAD_LEFT); ?> — Dr. <?php echo $d['full_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>    

              <div class="input-row">
                        <div class="input-group">
                            <label><i class="fas fa-calendar"></i> Bill Date</label>
                            <input type="date" name="bill_date" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-info-circle"></i> Status</label>
                            <select name="status">
                                <option value="Unpaid">Unpaid</option>
                                <option value="Paid">Paid</option>
                            </select>
                        </div>
                    </div>
<!-- // min="0" → Negative values are not allowed (minimum value is 0)

// oninput="calcTotal()" → Whenever the input value changes,
// this function runs automatically and recalculates the total in real-time
                    
-------------items -->
                     <div class="items-section">
                        <h4><i class="fas fa-list"></i>Bill Items</h4>

                        <div id="itemsContainer">
                            <div class="item-row">  
                                <input type="text" name="item_name[]" placeholder="Item name" value="Consultation Fee">
                                <input type="number" name="amount[]" class="amt" placeholder="Rs." min="0" oninput="calcTotal()">
                                 <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i></button>
                        
                            </div>
                            <div class="item-row">
                                <input type="text" name="item_name[]" placeholder="Item name" value="Medicine">
                                <input type="number" name="amount[]" class="amt" placeholder="Rs." min="0" oninput="calcTotal()">
                                <button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                         <button type="button" class="btn-add-item" onclick="addItem()">
                            <i class="fas fa-plus"></i> Add Item
                        </button>
                     </div>

                     <!-- TOTAL -->
                    <div class="total-box">
                        <span>Total Amount:</span>
                        <strong>Rs. <span id="totalAmount">0</span></strong>
                    </div>

                    <button type="submit" name="submit" class="btn-register">
                        <i class="fas fa-save"></i> Generate Bill
                    </button>

                </form>
            </div>
        </div>

         <!-- RIGHT: BILLS LIST/table -->
          <div class="col-bills">
            <div class="table-container">

                 <div class="table-top">
                      <h3><i class="fas fa-list" style="margin-right:8px;color:#1e3c72;"></i>Recent Bills</h3>
                    <span><?php echo mysqli_num_rows($bills); ?> Bills</span>
                </div>
                <?php if (mysqli_num_rows($bills) > 0): ?>

                    <!-- table  -->
                     <table>
                          <tr>
                            <th>Bill#</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Invoice</th>
                        </tr>

                         <?php while ($b = mysqli_fetch_assoc($bills)): ?>
                            <tr>
                        <td style="font-weight:700;color:#1e3c72;">
                            #<?php echo str_pad($b['id'], 3, '0', STR_PAD_LEFT); ?>
                        </td>
                        <td>
                            <div class="pt-name"><?php echo $b['patient_name']; ?></div>
                            <div style="font-size:0.72rem;color:#999;">
                                PT#<?php echo str_pad($b['patient_id'], 3, '0', STR_PAD_LEFT); ?></div>
                        </td>
                        <td><div class="dr-name">
                            Dr. <?php echo $b['doctor_name']; ?></div></td>
                        <td><?php echo date('d M Y', strtotime($b['bill_date'])); ?></td>
                        <td class="amount-cell">Rs. <?php echo number_format($b['total'], 0); ?></td>
                        <td>
                            <?php if ($b['status'] == 'Paid'): ?>
                                <span class="badge badge-paid">✅ Paid</span>
                            <?php else: ?>
                                <span class="badge badge-unpaid">⏳ Unpaid</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!--  link - in new tab ,invoice open-->
                            <a href="get_invoice.php?id=<?php echo $b['id']; ?>" target="_blank" class="btn-view">
                                <i class="fas fa-print"></i> Print
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                   
                </table>
                <?php else: ?>
                <div style="text-align:center;padding:40px;color:#bbb;">
                    <i class="fas fa-file-invoice" style="font-size:3rem;color:#ddd;display:block;margin-bottom:15px;"></i>
                    <p>No bills generated yet.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
<script>
    // item add
    function addItem(){
        var container =document.getElementById('itemsContainer');//target element 
        var div = document.getElementById('div');//div create
        // Assigns a CSS class to an element using JavaScript
      div.className = 'item-row';
    div.innerHTML =
        '<input type="text" name="item_name[]" placeholder="Item name">' +
        '<input type="number" name="amount[]" class="amt" placeholder="Rs." min="0" oninput="calcTotal()">' +
        '<button type="button" class="btn-remove" onclick="removeItem(this)"><i class="fas fa-times"></i></button>';
    container.appendChild(div);
}

// Item remove 
function removeItem(btn) {
    var rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) {
        btn.parentElement.remove();
        calcTotal();
    }
}
function calcTotal() {
    var amounts = document.querySelectorAll('.amt');
    var total = 0;
    for (var i = 0; i < amounts.length; i++) {
        var val = parseFloat(amounts[i].value);
        if (!isNaN(val)) {  //  NaN check
            total += val;
        }
    }
    document.getElementById('totalAmount').innerText = total.toLocaleString();
}
// Validation
function validateBill() {
    var patient = document.getElementById('patient_id').value;
    var doctor  = document.getElementById('doctor_id').value;
    if (patient === "") 
        { alert("Patient select karein!"); 
    return false; }
    if (doctor  === "") 
        { alert("Doctor select karein!"); 
     return false; }
    return true;
}
    
</script>

</body>
</html>