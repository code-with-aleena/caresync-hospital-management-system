<?php
session_start();

// Agar user logged in nahi hai to input.php 
if (!isset($_SESSION['user_id'])) {
    header("Location: http://localhost/hospital/login/input.php");
    exit();
}

$userName = $_SESSION['name'];
$userRole = $_SESSION['role'];
$avatarName = urlencode($userName);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout | CareSync Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logout-card {
            background: white;
            border-radius: 28px;
            padding: 45px 40px;
            text-align: center;
            width: 400px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
        }
        .hospital-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .hospital-icon i { font-size: 2rem; color: white; }
        h2 { color: #1e3c72; margin-bottom: 8px; }
        .subtitle { color: #888; font-size: 0.88rem; margin-bottom: 30px; }
        .session-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f0f4ff;
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 25px;
        }
        .session-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }
        .session-name { font-weight: 700; color: #1e3c72; }
        .session-role { font-size: 0.75rem; color: #888; margin-top: 3px; }
        .btn-logout {
            width: 100%;
            padding: 14px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 10px;
        }
        .btn-logout:hover { background: #c0392b; }
        .btn-cancel {
            display: block;
            width: 100%;
            padding: 12px;
            background: #eef2ff;
            color: #555;
            text-decoration: none;
            border-radius: 12px;
        }
        .btn-cancel:hover { background: #e2e8f0; }
    </style>
</head>
<body>

<div class="logout-card">
    <div class="hospital-icon">
        <i class="fas fa-sign-out-alt"></i>
    </div>

    <h2>Logout Confirmation</h2>
    <p class="subtitle">Are you sure you want to logout?</p>

    <div class="session-info">
        <img src="https://ui-avatars.com/api/?name=<?php echo $avatarName; ?>&background=1e3c72&color=fff&rounded=true&size=50"
             class="session-avatar">
        <div>
            <div class="session-name"><?php echo htmlspecialchars($userName); ?></div>
            <div class="session-role"><?php echo $userRole == 'admin' ? '👑 Admin Account' : '👤 User Account'; ?></div>
        </div>
    </div>

    <form method="POST" action="">
        <button type="submit" name="confirm_logout" class="btn-logout">
            <i class="fas fa-check-circle"></i> Yes, Logout
        </button>
    </form>

    <a href="home.php" class="btn-cancel">
        <i class="fas fa-arrow-left"></i> Cancel, Go Back
    </a>
</div>

</body>
</html>

<?php

if (isset($_POST['confirm_logout'])) {
    session_destroy();
    header("Location: http://localhost/hospital/index.html?logout=success");
    exit();
}
?>