<?php
session_start();

// Check login status
if(isset($_SESSION['user_id'])) {
    $isLoggedIn = true;
} else {
    $isLoggedIn = false;
}

// Check admin status
if(isset($_SESSION['role'])) {
    if($_SESSION['role'] == 'admin') {
        $isAdmin = true;
    } else {
        $isAdmin = false;
    }
} else {
    $isAdmin = false;
}

// Get user name
if(isset($_SESSION['name'])) {
    $userName = $_SESSION['name'];
} else {
    $userName = '';
}

// Make URL safe
$avatarName = urlencode($userName);

// ===== COOKIE CHECK WITH NAME (15 MINUTES) =====
// Cookie mein name store hai ya nahi?
if(isset($_COOKIE['my_name'])) {
    $cookieName = $_COOKIE['my_name'];
    $cookieAccepted = true;  // Cookie set hai
} else {
    $cookieName = '';
    $cookieAccepted = false;  // Cookie nahi hai
}

// Debug info (teacher ke liye)
echo "<!-- Cookie Name: " . $cookieName . " -->";
echo "<!-- Cookie Time: 15 minutes (900 seconds) -->";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home| CareSync Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #f5f7fb;
      font-family: 'Segoe UI', sans-serif;
    }

    .navbar {
      background: #ffffff;
      box-shadow: 0 1px 3px rgb(180, 179, 179);
    }

    .search-box {
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 3px rgb(206, 199, 199);
    }

    .card {
      border-radius: 20px;
      overflow: hidden;
      padding-bottom: 10px;
      box-shadow: 0 1px 3px rgb(214, 211, 211);
      width: 100%;
      min-height: 100%;
      transition: 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
    }

    .circle {
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 30px;
      background-color: aliceblue;
    }

    .icon {
      border-radius: 50%;
      width: 80px;
      height: 80px;
    }

    .footer {
      background-color: #1f2937;
      color: #d1d5db;
      padding: 50px 0;
    }

    .footer h5,
    .footer h6 {
      color: #ffffff;
    }

    .footer-links li {
      margin-bottom: 10px;
      transition: 0.3s;
      cursor: pointer;
    }

    .footer-links li:hover {
      color: #60a5fa;
      transform: translateX(4px);
    }

    .footer-line {
      border-color: rgba(255, 255, 255, 0.1);
      margin: 25px 0;
    }

    /* WELCOME BAR - logged in user  = */
    .welcome-bar {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
      padding: 8px 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.85rem;
    }
    .welcome-bar img {
       width: 28px; height: 28px;
     border-radius: 50%; border: 2px solid rgba(255,255,255,0.5); }
    .role-badge { background: rgba(255,255,255,0.2); 
    padding: 2px 10px; border-radius: 20px; font-size: 0.73rem; }

    /* ADMIN BUTTON */
    .btn-admin {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white !important;
      font-weight: 700;
      border-radius: 8px;
      padding: 6px 14px;
      font-size: 0.85rem;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: all 0.3s;
    }
    .btn-admin:hover { transform: translateY(-2px); 
    box-shadow: 0 5px 15px rgba(30,60,114,0.35); color: white !important; }

    /* USER AVATA*/
    .user-avatar { width: 32px; height: 32px; 
    border-radius: 50%; border: 2px solid #7494ec; }
    .user-name-text { font-size: 0.85rem; font-weight: 600; color: #333; }

    /* ===== LOGIN POPUP ===== */
    .login-popup-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 9998;
      justify-content: center;
      align-items: center;
    }
    .login-popup-overlay.show { display: flex; }
    .login-popup {
      background: white;
      border-radius: 20px;
      padding: 35px 30px;
      width: 340px;
      text-align: center;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      animation: popIn 0.4s cubic-bezier(0.34,1.56,0.64,1);
      position: relative;
    }
    @keyframes popIn { from { opacity:0; transform:scale(0.8); } to { opacity:1; transform:scale(1); } }
    .login-popup .hosp-icon {
      width: 65px; height: 65px;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 15px;
    }
    .login-popup .hosp-icon i { font-size: 1.6rem; color: white; }
    .login-popup h5 { color: #1e3c72; font-weight: 700; margin-bottom: 8px; }
    .login-popup p  { font-size: 0.82rem; color: #888; margin-bottom: 20px; }
    .popup-close { position: absolute; top: 12px; right: 15px; background: none; border: none; color: #aaa; cursor: pointer; font-size: 1.1rem; }
    .popup-close:hover { color: #e74c3c; }

    /* ===== COOKIE BAR ===== */
   /* ===== COOKIE BAR ===== */
.cookie-bar {
  position: fixed;
  bottom: 0; left: 0; right: 0;
  background: #1f2937;
  color: white;
  padding: 14px 25px;
  z-index: 99999;
  display: flex;  
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  flex-wrap: wrap;
  box-shadow: 0 -3px 15px rgba(0,0,0,0.2);
}
    
    .cookie-bar p { margin: 0; font-size: 0.82rem; color: #d1d5db; }
    .cookie-bar p a { color: #60a5fa; }
    .cookie-btns { display: flex; gap: 8px; }
    .btn-accept-cookie { padding: 7px 18px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-size: 0.82rem; font-weight: 600; cursor: pointer; }
    .btn-reject-cookie { padding: 7px 18px; background: transparent; color: #9ca3af; border: 1px solid #4b5563; border-radius: 8px; font-size: 0.82rem; cursor: pointer; }
    .btn-accept-cookie:hover { background: #2563eb; }
    .btn-reject-cookie:hover { color: white; }
    
  </style>
</head>

<body>

  <?php if ($isLoggedIn): ?>
  <!-- ===== WELCOME BAR - sirf logged in user ko ===== -->
  <div class="welcome-bar">
    <img src="https://ui-avatars.com/api/?name=<?php echo $avatarName; ?>&background=ffffff&color=1e3c72&rounded=true&size=28" alt="">
    <span>Welcome, <strong><?php echo $userName; ?></strong>!</span>
    <span class="role-badge"><?php echo $isAdmin ? '⭐ Admin' : '👤 Member'; ?></span>
    <a href="logout.php" class="ms-auto text-white text-decoration-none" style="font-size:0.78rem; opacity:0.8;">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
  <?php endif; ?>

  <!-- Navbar - EXACT SAME -->
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">

      <a class="navbar-brand" href="#"><b>caresyn</b></a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">

        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"></li>
          <li class="nav-item"><a class="nav-link" href="#">Find Doctors</a></li>
          <li class="nav-item"><a class="nav-link" href="#">video Consult</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Lab Test</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">More</a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="#">Health plan</a></li>
              <li><a class="dropdown-item" href="#">Insurance</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="contact.php">Contact Us</a></li>
            </ul>
          </li>
        </ul>

        <!-- ===== NAVBAR RIGHT - SESSION SE CHANGE HOGA ===== -->
        <div class="d-flex align-items-center gap-2">

          <?php if ($isLoggedIn): ?>

            <?php if ($isAdmin): ?>
            <!-- SIRF ADMIN KO DIKHEGA -->
            <a href="adminpage.php" class="btn-admin">
              <i class="fas fa-shield-alt"></i> Admin Panel
            </a>
            <?php endif; ?>

            <!-- User avatar + naam -->
            <img src="https://ui-avatars.com/api/?name=<?php echo $avatarName; ?>&background=7494ec&color=fff&rounded=true&size=32"
                 class="user-avatar" alt="">
            <span class="user-name-text"><?php echo $userName; ?></span>

          <?php else: ?>

           <button class="btn btn-outline-primary">
    <a href="login/input.php" style="text-decoration: none; color: #7494ec;">Login / Sign up</a>
</button>

          <?php endif; ?>

        </div>

      </div>
    </div>
  </nav>

  <!-- Search - EXACT SAME -->
  <div class="container mt-5 mb-5">
    <div class="search-box row g-2">
      <div class="col-md-4">
        <input type="text" class="form-control" placeholder="Enter your city"></div>
      <div class="col-md-5">
        <input type="text" class="form-control" placeholder="Search doctors"></div>
      <div class="col-md-3"
      ><button class="btn btn-primary w-100">Search</button></div>
    </div>
  </div>

  <!-- Cards  -->
  <div class="container mt-5">
    <div class="row g-3">
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <img src="imgF/card1.jpg" class="img">
          <h6 class="mt-2">Video Consultation</h6>
          <small>Connect within 60 sec</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <img src="imgF/card2.jpg" class="img">
          <h6 class="mt-2">Find Doctors</h6>
          <small>Near you</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <img src="imgF/card3.jpg" class="img">
          <h6 class="mt-2">Lab Tests</h6>
          <small>Trusted labs</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <img src="imgF/card4.jpg" class="img">
          <h6 class="mt-2">Surgeries</h6>
          <small>Safe and Trusted surgery centers</small>
        </div>
      </div>
    </div>
  </div>

  <!-- ICONS - EXACT SAME -->
  <div class="container mt-5 text-center">
    <h4>Consult top doctors online for any health concern.</h4>
    <div class="row mt-4">
      <div class="col">
        <div class="circle"><img src="imgF/icon1.png" class="icon"></div>
        <p>Cold,Fever,cough</p>
        <button class="btn btn-primary rounded-pill">Consult Now</button>
      </div>
      <div class="col">
        <div class="circle"><img src="imgF/icons4.png" class="icon"></div>
        <p>Urologist</p>
        <button class="btn btn-primary rounded-pill">Consult Now</button>
      </div>
      <div class="col">
        <div class="circle"><img src="imgF/icon3.png" class="icon"></div>
        <p>Skin Issues</p>
        <button class="btn btn-primary rounded-pill">Consult Now</button>
      </div>
      <div class="col">
        <div class="circle"><img src="imgF/icon2.png" class="icon"></div>
        <p>Depression or Anxiety</p>
        <button class="btn btn-primary rounded-pill">Consult Now</button>
      </div>
    </div>
  </div>

  <!-- Appointment Slider - EXACT SAME -->
  <div class="container mt-5 mb-5">
    <h4>Book an appointment for an in-clinic consultation</h4>
    <div id="appointmentSlider" class="carousel slide hero-slider" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="row g-3">
            <div class="col-md-3"><div class="card"><img src="imgF/dentist.jpg"><div class="p-2"><h6>Dentist</h6><small>Teeth Care</small></div></div></div>
            <div class="col-md-3"><div class="card"><img src="imgF/dietitian.jpg"><div class="p-2"><h6>Dietitian</h6><small>Get guidance on eating right</small></div></div></div>
            <div class="col-md-3"><div class="card"><img src="imgF/child.jpg"><div class="p-2"><h6>pediatrician</h6><small>Child Specialists</small></div></div></div>
            <div class="col-md-3"><div class="card"><img src="imgF/phy.jpg"><div class="p-2"><h6>Physiotherapist</h6><small>Get rid of body pain</small></div></div></div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="row g-3">
            <div class="col-md-3"><div class="card"><img src="imgF/heart.jpg"><div class="p-2"><h6>Cardiologist</h6><small>Heart care</small></div></div></div>
            <div class="col-md-3"><div class="card"><img src="imgF/ortho.jpg"><div class="p-2"><h6>orthopedist</h6><small>for Bone and Joint Issues</small></div></div></div>
            <div class="col-md-3"><div class="card"><img src="imgF/surgeon.jpg"><div class="p-2"><h6>General Surgeon</h6><small>Find the right Surgeon</small></div></div></div>
            <div class="col-md-3"><div class="card"><img src="imgF/skin.jpg"><div class="p-2"><h6>Skin Specialist</h6><small></small></div></div></div>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#appointmentSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#appointmentSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>

  <!-- Articles - EXACT SAME -->
  <div class="container mt-5 mb-5">
    <hr>
    <h4>Health Articles</h4>
    <div class="row mt-4">
      <div class="col-md-5">
        <div class="card p-2">
          <img src="imgF/covid.jpg " class="img">
          <h6>CORONAVIRUS</h6>
          <small>12 Coronavirus Myths and Facts That You Should Be Aware Of..</small>
          <p>By Diana</p>
        </div>
      </div>
      <div class="col-md-5">
        <div class="card p-2">
          <img src="imgF/vit.jpg" class="img">
          <h6>VITAMINS AND SUPPLEMENTS</h6>
          <small>Eating Right to Build Immunity Against Cold and Viral Infections..</small>
          <p>By Diana</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer - EXACT SAME -->
  <div class="footer">
    <div class="container">
      <div class="row align-items-start">
        <div class="col-md-4 mb-3">
          <h6 class="fw-bold">CareSyn</h6>
          <ul class="list-unstyled footer-links">
            <li>About</li>
            <li>Blog</li>
            <li>Careers</li>
            <li>Contact Us</li>
          </ul>
        </div>
        <div class="col-md-4 mb-3">
          <h6 class="fw-bold">Services</h6>
          <ul class="list-unstyled footer-links">
            <li>Find Doctors</li>
            <li>Video Consultation</li>
            <li>Lab Tests</li>
            <li>Surgeries</li>
          </ul>
        </div>
        <div class="col-md-4 mb-3">
          <li><a href="contact.php" class="text-decoration-none text-light">Contact Us</a></li>
          <p class="mb-1">📧 support@caresyn.com</p>
          <p class="mb-1">📞 +92 300 1234567</p>
          <p class="mb-0">📍 Pakistan</p>
        </div>
      </div>
      <hr class="footer-line">
      <div class="d-flex justify-content-between flex-wrap small">
        <p class="mb-0">© 2026 CareSyn</p>
      </div>
    </div>
  </div>

  <!-- ===== LOGIN POPUP - sirf guest ko, 4 sec baad ===== -->
  <?php if (!$isLoggedIn): ?>
  <div class="login-popup-overlay" id="loginOverlay">
    <div class="login-popup">
      <button class="popup-close" onclick="closePopup()"><i class="fas fa-times"></i></button>
      <div class="hosp-icon"><i class="fas fa-hospital-user"></i></div>
      <h5>Join CareSync!</h5>
      <p>Have an account? Login or Sign up</p>
      <div class="d-flex gap-2 justify-content-center">
        <a href="login/input.php" class="btn btn-primary px-4">Login</a>
        <a href="login/input.php" class="btn btn-outline-primary px-4">Sign Up</a>
      </div>
    </div>
  </div>
  <?php endif; ?>



   
 <!-- ===== COOKIE BAR ===== -->
<?php if (!$cookieAccepted): ?>
<div class="cookie-bar" style="display: flex;">
    <p>🍪 Hi <strong><?php echo $userName ? $userName : 'Guest'; ?></strong>! Save your name in cookie for 15 minutes?</p>
    <div class="cookie-btns">
        <a href="cookie_accept.php" class="btn-accept-cookie">Accept</a>
        <a href="cookie_reject.php" class="btn-reject-cookie">Reject</a>
    </div>
</div>
<?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // LOGIN POPUP
    <?php if (!$isLoggedIn): ?>
    setTimeout(function() {
      var overlay = document.getElementById('loginOverlay');
      if(overlay) overlay.classList.add('show');
    }, 4000);

    function closePopup() {
      document.getElementById('loginOverlay').classList.remove('show');
    }

    var loginOverlay = document.getElementById('loginOverlay');
    if(loginOverlay) {
      loginOverlay.addEventListener('click', function(e) {
        if (e.target === this) closePopup();
      });
    }
    <?php endif; ?>




</script>

</body>
</html>