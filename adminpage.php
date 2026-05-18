<?php
session_start();
error_reporting(E_ERROR | E_PARSE);


// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login/input.php");
    exit();
}

// Get user info from session
$userName = $_SESSION['name'];
$userRole = $_SESSION['role'];


$conn = mysqli_connect("localhost", "root", "", "hospital");
if (!$conn) die("Connection Failed: " . mysqli_connect_error());

// 1. Total Patients
$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM patients");
$total_patients = mysqli_fetch_assoc($r)['total'];

// 2. Total Doctors
$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM doctors");
$total_doctors = mysqli_fetch_assoc($r)['total'];

// 3. Total Appointments
$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments");
$total_appointments = mysqli_fetch_assoc($r)['total'];

// 4. Emergency Alerts - Critical appointments
$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments WHERE `condition` = 'Critical'");
$emergency_count = mysqli_fetch_assoc($r)['total'];

// 5. Ambulance - from ambulances table
$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM ambulances");
$total_ambulances = mysqli_fetch_assoc($r)['total'];

$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM ambulances WHERE status = 'available'");
$available_ambulances = mysqli_fetch_assoc($r)['total'];

$ambulance_text = $available_ambulances . "/" . $total_ambulances;

// 6. Bed Occupancy - Admitted patients se
$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM patients WHERE status = 'Admitted'");
$occupied_beds  = mysqli_fetch_assoc($r)['total'];
$total_beds     = 45;
$available_beds = $total_beds - $occupied_beds;
$bed_text       = $available_beds . "/" . $total_beds;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareSync Hospital | Dashboard</title>
    <!-- font link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <!-- css link -->
    <link rel="stylesheet" href="cssF/adminpage.css">
</head>
<body>
  
<!-- menu-toggle btn -->
<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

    <!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-hospital-user"></i>
        <h4>CareSync Hospital</h4>
        <p>Admin Dashboard</p>
    </div>
    <div class="sidebar-menu">
        <div class="sidebar-category">MAIN</div>
        <div class="sidebar-item active">
            <i class="fas fa-tachometer-alt"></i>
            <span><a href="#">Dashboard</a></span></div>

        <div class="sidebar-item">
            <i class="fas fa-calendar-check"></i>
            <span><a href="appointment.php">Appointments</a></span></div>

        <div class="sidebar-category">PEOPLE</div>
        <div class="sidebar-item">
            <i class="fas fa-user-md"></i><span>
                <a href="doctor.php">Doctors</a></span></div>

        <div class="sidebar-item">
            <i class="fas fa-users"></i>
            <span><a href="patient.php">Patients</a></span></div>

        <div class="sidebar-category">FINANCE & MEDICAL</div>
        <div class="sidebar-item">
            <i class="fas fa-file-invoice-dollar"></i>
            <span><a href="billing.php">Billing</a></span></div>

        <div class="sidebar-item">
            <i class="fas fa-flask"></i><span><a href="">Laboratory</a>
        </span></div>
        <div class="sidebar-item">
            <i class="fas fa-ambulance"></i>
            <span><a href="ambulance.php">Ambulance</a></span></div>

        <div class="sidebar-item">
            <i class="fas fa-bed"></i>
            <span><a href="patients_list.php">Beds</a></span></div>

        <div class="sidebar-item">
            <i class="fas fa-chart-line"></i>
            <span><a href="">Reports</a></span></div>

        <div class="sidebar-category">ADMIN</div>
        <div class="sidebar-item">
            <i class="fas fa-building"></i>
            <span><a href="">Departments</a></span></div>

        <div class="sidebar-item">
            <i class="fas fa-cog"></i>
            <span>Settings</span></div>
            <div class="sidebar-item">
            <i class="fas fa-home"></i>
            <span><a href="home.php">Home</a></span></div>
    </div>
    </div>
    
</div>


<!-- MAIN CONTENT -->
<div class="main-content">

   <header class="header">
    <h3><i class="fas fa-chalkboard-user"></i> Welcome back, <?php echo $_SESSION['name']; ?>!</h3>
    <div class="header-right">
        <i class="fas fa-bell bell-icon"></i>
        <!-- weather icon -->
          <i class="fas fa-cloud-sun" onclick="showWeather()" style="cursor: pointer; font-size: 1.2rem; color: #1e3c72;"></i>

        <div class="admin-info">
            <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['name']; ?>&background=1e3c72&color=fff&rounded=true&size=40" alt="Admin">
            <span><?php echo $_SESSION['name']; ?></span>
        </div>
    </div>
</header>


    <div class="content-body">

        <!-- OVERVIEW CARDS c -->
        <div class="section-title">Overview</div>
        <div class="card-container">
               
               <!-- Total Patients -->
            <div class="action-card">
                <i class="fas fa-user-plus card-icon" style="color:#007bff;"></i>
                <div class="card-title">Total Patients</div>
                <div class="card-count"><?php echo $total_patients; ?></div>
                <div class="card-sub">Total Registered</div>
            </div>
               <!-- Doctors -->
            <div class="action-card">
                <i class="fas fa-stethoscope card-icon" style="color:#6f42c1;"></i>
                <div class="card-title">Doctors</div>
                <div class="card-count"><?php echo $total_doctors; ?></div>
                <div class="card-sub">Total</div>
            </div>
                      
            <!-- Appointments -->
            <div class="action-card">
                <i class="fas fa-calendar-check card-icon" style="color:#28a745;"></i>
                <div class="card-title">Appointments</div>
                <div class="card-count"><?php echo $total_appointments; ?></div>
                <div class="card-sub">Total Bookings</div>
            </div>
                 
            <!-- Emergency -->
            <div class="action-card">
                <i class="fas fa-heart-pulse card-icon" style="color:#dc3545;"></i>
                <div class="card-title">Emergency Alerts</div>
                <div class="card-count"><?php echo $emergency_count; ?></div>
                <div class="card-sub">Critical Cases</div>
            </div>

            <!-- Ambulance - -->
            <div class="action-card">
                <i class="fas fa-ambulance card-icon" style="color:#fd7e14;"></i>
                <div class="card-title">Ambulance</div>
                <div class="card-count"><?php echo $ambulance_text; ?></div>
                <div class="card-sub">Available / Total</div>
            </div>

            <!-- Bed Occupancy -  -->
            <div class="action-card">
                <i class="fas fa-bed card-icon" style="color:#20c997;"></i>
                <div class="card-title">Bed Occupancy</div>
                <div class="card-count"><?php echo $bed_text; ?></div>
                <div class="card-sub">Available / Total (<?php echo $occupied_beds; ?> Occupied)</div>
            </div>

        </div>

         <!-- QUICK ACTIONS -->
        <div class="section-title">Quick Actions</div>
        <div class="quick-actions-box">
            <div class="qa-grid">
                <a href="appointment.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#f59e0b;">
                        <i class="fas fa-plus"></i></div>
                    <span>Book Appointment</span>
                </a>

                <a href="patient.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#10b981;">
                        <i class="fas fa-user-plus"></i></div>
                    <span>New Patient</span>
                </a>

                <a href="doctor.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#8b5cf6;">
                        <i class="fas fa-user-md"></i></div>
                    <span>Add Doctor</span>
                </a>

                <a href="patients_list.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#ef4444;">
                        <i class="fas fa-bed"></i></div>
                    <span>Beds List</span>
                </a>

                <a href="appointments_list.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#3b82f6;">
                        <i class="fas fa-calendar-check"></i></div>
                    <span>All Appointments</span>
                </a>

                <a href="patients_list.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#06b6d4;">
                        <i class="fas fa-users"></i></div>
                    <span>Patient List</span>
                </a>

                <a href="billing.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#64748b;">
                        <i class="fas fa-file-invoice"></i></div>
                    <span>Invoices</span>
                </a>

                <a href="ambulance.php" class="qa-item">
                    <div class="qa-icon-circle" style="background:#ef4444;">
                        <i class="fas fa-ambulance"></i></div>
                    <span>Ambulance</span>
                </a>
            </div>
        </div>

        <!-- CHARTS -->
        <div class="section-title">Analytics</div>
        <div class="charts-row">

            <div class="chart-box">
                <div class="chart-header">
                    <div>
                        <div class="chart-title"><i class="fas fa-chart-line" style="color:#1e3c72;"></i> Hospital Traffic</div>
                        <div class="chart-sub">Weekly patient visits</div>
                    </div>
                    <span class="chart-badge">This Week</span>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="trafficChart"></canvas>
                </div>
            </div>

            <div class="chart-box">
                <div class="chart-header">
                    <div>
                        <div class="chart-title"><i class="fas fa-chart-pie" style="color:#8b5cf6;"></i> Patient Demographics</div>
                        <div class="chart-sub">Age group distribution</div>
                    </div>
                    <span class="chart-badge">All Time</span>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="demoChart"></canvas>
                </div>
                <div class="demo-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background:#3b82f6;"></span>0-18</div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background:#10b981;"></span>19-35</div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background:#f59e0b;"></span>36-60</div>
                    <div class="legend-item"><span class="legend-dot" style="background:#ef4444;"></span>60+</div>
                </div>
            </div>

        </div>

    </div>
</div>
 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

    
    // Switch visibility
     function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
    // Close sidebar when clicking outside on mobile
     document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggle  = document.querySelector('.menu-toggle');
        if (window.innerWidth <= 768 && !sidebar.contains(event.target) && !toggle.contains(event.target)) {
            sidebar.classList.remove('show');
        }
    });

    new Chart(document.getElementById('trafficChart'), {

    // Chart type - line graph
    type: 'line',

    data: {
        // X-axis labels - days of week
        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],

        datasets: [{
            label: 'Patients',

            // Y-axis data - patients per day
            data: [30, 50, 40, 60, 80, 55, 70],

            // Line color
            borderColor: '#1e3c72',

            // Fill color under line
            backgroundColor: 'rgba(30,60,114,0.08)',

            // Line thickness
            borderWidth: 2.5,

            // Dot size on each point
            pointRadius: 5,

            // Dot color
            pointBackgroundColor: '#1e3c72',

            // Line curve smoothness
            tension: 0.4,

            // Fill area under line
            fill: true
        }]
    },

    options: {
        // Fit any screen size
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            // Hide legend
            legend: { display: false }
        },

        scales: {
            y: {
                beginAtZero: true,  // Start from 0
                max: 100,           // Max value 100
                grid: { color: 'rgba(0,0,0,0.04)' },  // Grid line color
                ticks: { color: '#999', font: { size: 11 } } // Y-axis text
            },
            x: {
                grid: { display: false }, // Hide vertical grid lines
                ticks: { color: '#999', font: { size: 11 } } // X-axis text
            }
        }
    }
});

new Chart(document.getElementById('demoChart'), {

    // Chart type - doughnut (ring shape)
    type: 'doughnut',

    data: {
        // Age group labels
        labels: ['0-18 yrs', '19-35 yrs', '36-60 yrs', '60+ yrs'],

        datasets: [{
            // Data for each age group
            data: [20, 35, 30, 15],

            // Each slice ka color
            backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'],

            // Slice border thickness
            borderWidth: 3,

            // Slice border color
            borderColor: '#fff',

            // Hover par slice bahar nikle
            hoverOffset: 6
        }]
    },

    options: {
        // Fit any screen size
        responsive: true,
        maintainAspectRatio: false,

        // Center hole size (65% empty)
        cutout: '65%',

        plugins: {
            // Hide legend
            legend: { display: false },

            // Tooltip format - "0-18 yrs: 20%"
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}: ${ctx.parsed}%`
                }
            }
        }
    }
});

//showWeather

 async function showWeather() {
    document.getElementById('weatherBox').style.display = 'block';
    
    
    try {
        //Open-Meteo
        let res = await fetch('https://api.open-meteo.com/v1/forecast?latitude=31.4504&longitude=73.1350&current_weather=true&current=temperature_2m,wind_speed_10m,relative_humidity_2m');
        let data = await res.json();
        
        let temp = Math.round(data.current.temperature_2m);
        let wind = data.current.wind_speed_10m;
        let hum = data.current.relative_humidity_2m || 45;
        
        let emoji = "🌤️";
        if(temp > 30) emoji = "☀️";
        if(temp < 18) emoji = "☁️";
        
        document.getElementById('weatherEmoji').innerHTML = emoji;
        document.getElementById('weatherTemp').innerHTML = temp + "°C";
        document.getElementById('weatherWind').innerHTML = wind;
        document.getElementById('weatherHumidity').innerHTML = hum;
        
    } catch(e) {
        document.getElementById('weatherTemp').innerHTML = "27°C";
        document.getElementById('weatherWind').innerHTML = "12";
        document.getElementById('weatherHumidity').innerHTML = "45";
    }
}

function closeWeather() {
    document.getElementById('weatherBox').style.display = 'none';
}


</script>

<!-- Weather Popup -->
<div id="weatherBox" class="weather-card">
    <div class="weather-card-header">
        <button onclick="closeWeather()">✖</button>
    </div>
    <div class="weather-card-body">
        <div class="weather-emoji" id="weatherEmoji">🌤️</div>
        <div class="weather-temp" id="weatherTemp">--°C</div>
        <div class="weather-city">Faisalabad, Pakistan</div>
        <div class="weather-row">
            <div>💨 <span id="weatherWind">--</span> km/h</div>
            <div>💧 <span id="weatherHumidity">--</span>%</div>
        </div>
    </div>
</div>
</div>

</body>
</html>