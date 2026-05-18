<?php
session_start();
error_reporting(E_ERROR | E_PARSE);

$adminName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';

$conn = mysqli_connect("localhost", "root", "", "hospital_db");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['add_ambulance'])) {
    $vehicle = $_POST['vehicle_number'];
    $driver  = $_POST['driver_name'];
    $phone   = $_POST['driver_phone'];
    $query   = "INSERT INTO `ambulances` (`vehicle_number`, `driver_name`, `driver_phone`) VALUES ('$vehicle', '$driver', '$phone')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['message']      = "Ambulance Added Successfully!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message']      = "Error: " . mysqli_error($conn);
        $_SESSION['message_type'] = "error";
    }
    header("Location: ambulance.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM ambulances WHERE id=$id");
    $_SESSION['message']      = "Ambulance Deleted!";
    $_SESSION['message_type'] = "success";
    header("Location: ambulance.php");
    exit();
}

if (isset($_POST['update_status'])) {
    $id     = $_POST['ambulance_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE ambulances SET status='$status' WHERE id=$id");
    $_SESSION['message']      = "Status Updated!";
    $_SESSION['message_type'] = "success";
    header("Location: ambulance.php");
    exit();
}

if (isset($_POST['dispatch_ambulance'])) {
    $ambulance_id = $_POST['ambulance_id'];
    $patient_name = $_POST['patient_name'];
    $pickup       = $_POST['pickup_location'];
    $hospital     = $_POST['hospital_name'];
    $emergency    = $_POST['emergency_type'];
    $query = "INSERT INTO `ambulance_dispatches` (`ambulance_id`, `patient_name`, `pickup_location`, `hospital_name`, `emergency_type`) VALUES ('$ambulance_id', '$patient_name', '$pickup', '$hospital', '$emergency')";
    if (mysqli_query($conn, $query)) {
        mysqli_query($conn, "UPDATE ambulances SET status='busy' WHERE id=$ambulance_id");
        $_SESSION['message']      = "Ambulance Dispatched Successfully!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message']      = "Error: " . mysqli_error($conn);
        $_SESSION['message_type'] = "error";
    }
    header("Location: ambulance.php");
    exit();
}

$total_query      = mysqli_query($conn, "SELECT id FROM ambulances");
$total_ambulances = mysqli_num_rows($total_query);

$available_query = mysqli_query($conn, "SELECT id FROM ambulances WHERE status='available'");
$available       = mysqli_num_rows($available_query);

$emergency_query  = mysqli_query($conn, "SELECT id FROM ambulance_dispatches WHERE emergency_type='critical'");
$emergency_alerts = mysqli_num_rows($emergency_query);

$ambulances_list = mysqli_query($conn, "SELECT * FROM ambulances ORDER BY id DESC");

$show_message = "";
if (isset($_SESSION['message'])) {
    $show_message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambulance Management | CareSync Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="cssF/ambulance.css">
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

         /* Small Map Icon Button */
.map-icon-small {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    border: none;
    width: 42px;
    height: 42px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 1.2rem;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.map-icon-small:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, #2a5298, #1e3c72);
}

/* Map Modal */
.map-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    z-index: 9999;
    justify-content: center;
    align-items: center;
}

.map-modal.show {
    display: flex;
}

.map-modal-content {
    background: white;
    width: 90%;
    max-width: 800px;
    border-radius: 16px;
    overflow: hidden;
}

.map-modal-header {
    padding: 15px 20px;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.map-modal-header h4 {
    margin: 0;
}

.map-modal-header .close-map {
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
}

.map-modal-body {
    padding: 15px;
}

#modalPickupMap {
    width: 100%;
    height: 380px;
    border-radius: 12px;
}

.map-modal-footer {
    padding: 15px;
    background: #f8f9fa;
    text-align: right;
}

.map-modal-footer button {
    padding: 10px 20px;
    background: #1e3c72;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

    </style>
     <!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCW1Tv4n8TqdXrqOoTcxFRQ_ZbLfdrE-yg&callback=initModalMap" async defer></script>

</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
        <p>Ambulance Management</p>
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
            <a href="doctor.php"><i class="fas fa-user-md"></i><span>Register Doctor</span></a></div>
        <div class="sidebar-item"><a href="doctor_list.php"><i class="fas fa-users"></i><span>Doctors List</span></a></div>
        <div class="sidebar-category">SERVICES</div>
        <div class="sidebar-item active"><a href="ambulance.php"><i class="fas fa-ambulance"></i><span>Ambulance</span></a></div>
        <div class="sidebar-item">
            <a href="patients_list.php"><i class="fas fa-bed"></i><span>Beds</span></a></div>
        <div class="sidebar-category">ADMIN</div>
        <div class="sidebar-item">
            <a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></div>
        <div class="sidebar-item">
            <a href="home.php"><i class="fas fa-home"></i><span>Home</span></a></div>
    </div>
</div>

<div class="main-content">
    <div class="top-header slide-animation">
        <h2><i class="fas fa-ambulance"></i> Ambulance Management</h2>
        <div class="admin-info">
            <i class="fas fa-bell" style="color: #888; cursor: pointer;"></i>
            <img src="https://ui-avatars.com/api/?name=<?php echo $adminName; ?>&background=1e3c72&color=fff&rounded=true&size=40" alt="<?php echo $adminName; ?>">
            <span style="font-weight: 600;"><?php echo $adminName; ?></span>
        </div>
    </div>

    <?php if (!empty($show_message)): ?>
    <div class="message <?php echo $message_type; ?>">
        <i class="fas fa-<?php echo ($message_type == 'success') ? 'check-circle' : 'exclamation-circle'; ?>"></i>
        <?php echo $show_message; ?>
    </div>
    <?php endif; ?>
 
    <div class="stats-row slide-animation">
        <div class="stat-card">
            <div class="stat-info">
                <h4>Available Ambulances</h4>
                <div class="number"><?php echo $available; ?></div>
            </div>
            <div class="stat-icon"><i class="fas fa-truck"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <h4>Total Ambulances</h4>
                <div class="number"><?php echo $total_ambulances; ?></div>
            </div>
            <div class="stat-icon"><i class="fas fa-ambulance"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <h4>Emergency Alerts</h4>
                <div class="number"><?php echo $emergency_alerts; ?></div>
            </div>
            <div class="stat-icon"><i class="fas fa-heart-pulse"></i></div>
        </div>
    </div>

    <div class="tab-buttons">
        <button class="tab-btn active" onclick="switchTab('dispatch')">🚑 Dispatch Ambulance</button>
        <button class="tab-btn" onclick="switchTab('fleet')">📋 Ambulance </button>
    </div>

    <div id="dispatchTab" class="tab-content active">
        <div class="form-container slide-animation">
            <h3 style="margin-bottom: 20px; color: #1e3c72;"><i class="fas fa-truck-fast"></i> Dispatch Ambulance</h3>
            <form method="POST" action="">
                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-user"></i> Patient Name *</label>
                        <input type="text" name="patient_name" placeholder="Enter patient full name" required>
                    </div>
                     <div class="input-group">
    <label><i class="fas fa-map-marker-alt"></i> Pickup Location *</label>
    <div style="display: flex; gap: 8px; align-items: center;">
        <input type="text" name="pickup_location" id="pickup_location" placeholder="Enter pickup address" required style="flex: 1;">
        <button type="button" class="map-icon-small" onclick="openMapModal()" title="Select from map">
            <i class="fas fa-map-marker-alt"></i>
        </button>
    </div>
</div>

<!-- Coordinates display -->
<div class="map-coords" id="coordsBox" style="margin-top: 8px; display: none;">
    📍 Location Set: <span id="latDisplay"></span>, <span id="lngDisplay"></span>
</div>
                </div>
                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-hospital"></i> Hospital Name *</label>
                        <input type="text" name="hospital_name" placeholder="Enter hospital name" required>
                    </div>
                    <div class="input-group">
                        <label><i class="fas fa-exclamation-triangle"></i> Emergency Type *</label>
                        <select name="emergency_type" required>
                            <option value="normal">🟡 Normal</option>
                            <option value="critical">🔴 Critical</option>
                        </select>
                    </div>
                </div>
                <div class="input-row">
                    <div class="input-group">
                        <label><i class="fas fa-ambulance"></i> Select Ambulance *</label>
                        <select name="ambulance_id" required>
                            <option value="">-- Select Ambulance --</option>
                            <?php
                            $available_ambulances = mysqli_query($conn, "SELECT * FROM ambulances WHERE status='available'");
                            while ($amb = mysqli_fetch_assoc($available_ambulances)) {
                                echo "<option value='{$amb['id']}'>" . $amb['vehicle_number'] . " - Driver: " . $amb['driver_name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <button type="submit" name="dispatch_ambulance" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Dispatch Now
                </button>
            </form>
        </div>
    </div>

    <div id="fleetTab" class="tab-content">
        <div class="form-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="color: #1e3c72;"><i class="fas fa-list"></i> Ambulance Fleet</h3>
                <button class="btn-small btn-info" onclick="openAddModal()" style="padding: 8px 15px;">
                    <i class="fas fa-plus"></i> Add Ambulance
                </button>
            </div>
            <div class="table-container">
                <table>
                    <tr>
                        <th>#</th>
                        <th>Vehicle Number</th>
                        <th>Driver Name</th>
                        <th>Driver Phone</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $count = 1;
                    while ($row = mysqli_fetch_assoc($ambulances_list)):
                    ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo $row['vehicle_number']; ?></td>
                        <td><?php echo $row['driver_name']; ?></td>
                        <td><?php echo $row['driver_phone']; ?></td>
                        <td>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="ambulance_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="update_status" value="1">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="available" <?php echo ($row['status'] == 'available') ? 'selected' : ''; ?>>Available</option>
                                    <option value="busy"      <?php echo ($row['status'] == 'busy')      ? 'selected' : ''; ?>>Busy</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="?delete_id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Delete this ambulance?')"
                               class="btn-small btn-danger">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($ambulances_list) == 0): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No ambulances found. Add one!</td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="addModal" class="modal">
    <div class="modal-content">
        <h3><i class="fas fa-plus-circle"></i> Add New Ambulance</h3>
        <form method="POST" action="">
            <input type="text" name="vehicle_number" placeholder="Vehicle Number (e.g., LEB-1234)" required>
            <input type="text" name="driver_name" placeholder="Driver Name" required>
            <input type="text" name="driver_phone" placeholder="Driver Phone" required>
            <div class="modal-buttons">
                <button type="submit" name="add_ambulance" class="btn-save">Add Ambulance</button>
                <button type="button" class="btn-cancel" onclick="closeAddModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Map Modal -->
<div id="mapModal" class="map-modal">
    <div class="map-modal-content">
        <div class="map-modal-header">
            <h4><i class="fas fa-map-marker-alt"></i> Select Location - Faisalabad</h4>
            <button class="close-map" onclick="closeMapModal()">&times;</button>
        </div>
        <div class="map-modal-body">
            <div id="modalPickupMap"></div>
            <p style="text-align:center; margin-top:8px; font-size:12px; color:#666;">📍 Click on map or drag marker</p>
        </div>
        <div class="map-modal-footer">
            <button onclick="confirmLocation()">Confirm Location</button>
        </div>
    </div>
    
    <!-- Map Modal -->
<div id="mapModal" class="map-modal">
    <div class="map-modal-content">
        <div class="map-modal-header">
            <h4>📍 Select Location - Faisalabad</h4>
            <button class="close-map" onclick="closeMap()">✖</button>
        </div>
        <div class="map-modal-body">
            <div id="map" style="width:100%; height:400px;"></div>
        </div>
        <div class="map-modal-footer">
            <button onclick="saveLocation()">Confirm</button>
        </div>
    </div>
</div>

<script>

     // Map Modal Functions
var modalMap, modalMarker;
var tempLat = 31.4504;
var tempLng = 73.1350;

async function initModalMap() {
    var { Map } = await google.maps.importLibrary("maps");
    var { Marker } = await google.maps.importLibrary("marker");
    
    var faisalabad = { lat: 31.4504, lng: 73.1350 };
    
    modalMap = new Map(document.getElementById("modalPickupMap"), {
        center: faisalabad,
        zoom: 13,
        mapTypeControl: true,
        zoomControl: true,
        streetViewControl: false
    });
    
    modalMarker = new Marker({
        position: faisalabad,
        map: modalMap,
        draggable: true,
        animation: google.maps.Animation.DROP,
        icon: {
            url: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
            scaledSize: new google.maps.Size(40, 40)
        }
    });
    
    modalMarker.addListener("dragend", function(e) {
        tempLat = e.latLng.lat();
        tempLng = e.latLng.lng();
    });
    
    modalMap.addListener("click", function(e) {
        tempLat = e.latLng.lat();
        tempLng = e.latLng.lng();
        modalMarker.setPosition({ lat: tempLat, lng: tempLng });
    });
}

function openMapModal() {
    document.getElementById('mapModal').classList.add('show');
    if (!modalMap) {
        initModalMap();
    } else {
        google.maps.event.trigger(modalMap, 'resize');
        modalMap.setCenter({ lat: 31.4504, lng: 73.1350 });
    }
}

function closeMapModal() {
    document.getElementById('mapModal').classList.remove('show');
}

//tab
function switchTab(tab) {
    document.getElementById('dispatchTab').classList.remove('active');
    document.getElementById('fleetTab').classList.remove('active');
    document.querySelector('.tab-btn:nth-child(1)').classList.remove('active');
    document.querySelector('.tab-btn:nth-child(2)').classList.remove('active');
    if (tab == 'dispatch') {
        document.getElementById('dispatchTab').classList.add('active');
        document.querySelector('.tab-btn:nth-child(1)').classList.add('active');
    } else {
        document.getElementById('fleetTab').classList.add('active');
        document.querySelector('.tab-btn:nth-child(2)').classList.add('active');
    }
}

function openAddModal() {
    document.getElementById('addModal').classList.add('show');
}

function closeAddModal() {
    document.getElementById('addModal').classList.remove('show');
}

var msg = document.querySelector('.message');
if (msg) {
    setTimeout(function() {
        msg.style.display = 'none';
    }, 3000);
}

var modal = document.getElementById('addModal');
if (modal) {
    modal.onclick = function(e) {
        if (e.target == modal) {
            closeAddModal();
        }
    }
}
</script>

</body>
</html>