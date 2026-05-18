<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title>Document</title>




    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;

        }

        body,
        input,
        textarea {
            font-family: ' Poppins', sans-serif;

        }

        .container {
            position: relative;
            width: 100%;
            min-height: 100vh;
            padding: 32px;
            background-color: #fafafa;
            overflow: hidden;
            align-items: center;
            display: flex;
            justify-content: center;
        }

        .form {
            width: 100%;

            max-width: 820px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px 1px rgba(0, 0, 0, 0.5);
            /* [  .smjhna ha] */
            z-index: 1000;
            overflow: hidden;
            display: grid;
            /* [  .smjhna ha] */
            grid-template-columns: repeat(2, 1fr);
        }

        .contact-form {
            position: relative;

            background-color: #0d6efd;
        }


        .circle {

            border-radius: 50%;

            position: absolute;
        }

        /* [  .smjhna ha] */

        .circle.one {
            width: 130px;
            height: 130px;
            right: -40px;
            top: 130px;
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
        }

        .circle.two {
            width: 80px;
            height: 80px;
            right: 30px;
            top: 10px;
            background: linear-gradient(135deg, #6ea8fe, #0b5ed7);
        }

        form {
            padding: 36px 35px;
            z-index: 10;
            overflow: hidden;
            position: relative;
        }

        .title {
            color: #fff;
            font-weight: 500;
            font-size: 24px;
            /* [  .smjhna ha] */

            line-height: 1;
            margin-bottom: 11.2px;
        }

        .input-container {
            position: relative;
            margin: 1rem 0;
        }

        .input {
            width: 100%;
            outline: none;
            border: 2px solid rgba(255, 255, 255, 0.6);
            background: none;
            padding: 9px 19px;
            color: #fff;
            letter-spacing: 1px;
            font-weight: 500;
            font-size: 15px;
            border-radius: 25px;
            transition: 0.3s;
        }

        .input::placeholder {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 400;
        }

        textarea.input {
            resize: none;
            min-height: 150px;
            border-radius: 22px;
            padding: 12px 19px;


            overflow-y: auto;
        }

        .btn {
            padding: 9px 20px;
            background-color: #fff;
            border: 2px solid #fff;
            font-size: 15px;
            color: #0d6efd;
            line-height: 1;
            border-radius: 25px;
            outline: none;
            cursor: pointer;
            transition: 0.9s;
            background-color: #fff;


        }

        .btn:hover {
            background-color: transparent;
            color: #fff;
        }

        .icon {
            width: 30px;
            margin-right: 10px;
        }

        .contact-info {
            padding: 36px 35px;
            position: relative;
        }

        .contact-info .title {

            color: #0d6efd;

        }

        .text {

            color: #6c757d;

            margin: 24px 0 32px 0;
        }

        .information {
            display: flex;
            color: #212529;
            margin: 11px 0;
            align-items: center;
            font-size: 15px;

        }

        .social-media {
            padding: 32px 0 0 0;
        }

        .social-icon {
            display: flex;
            margin-top: 11px;
        }

        .sicons {
            width: 35px;
            height: 35px;
            border-radius: 5px;
            color: #fff;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            text-align: center;
            line-height: 35px;
            margin-right: 11px;
            transition: 0.3s;
        }

        .sicons:hover {
            transform: scale(1.05);

        }

        .contact-info:before {
            width: 110px;
            height: 100px;
            border: 22px solid #1abc9c;
            border-radius: 50%;
            position: absolute;
            bottom: -77px;
            content: "";
            right: 50px;
            opacity: 0.3;

        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form">
            <div class="contact-info">

                <h2 class="title"><b>We're here to care for you</b></h2>

                <p class="text">Have questions about appointments, doctors, or lab tests? Our support team is available
                    7 days a week to help you get the care you need.</p>
                <!-- icon -->
                <div class="info">
                    <div class="information">
                        <img src="imgF/location.png" class="icon">
                        <p>Faisalabad, Punjab, Pakistan</p>
                    </div>
                    <div class="information">
                        <img src="imgF/emal.png" class="icon">
                        <p>support@caresyn.com</p>
                    </div>
                    <div class="information">
                        <img src="imgF/phone.png" class="icon">
                        <p>+92 300 123 4567</p>
                    </div>
                </div>
                <!-- social icons -->
                <div class="social-media">
                    <p>Contact With Us</p>
                    <div class="social-icon">
                        <a href="#" class="sicons">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="sicons">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="sicons">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="sicons">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="contact-form">
                <!-- circle style -->
                <span class="circle one"></span>
                <span class="circle two"></span>
                 <?php if($isLoggedIn): ?>
                    <!-- LOGGED IN USER - FORM show-->
                <!-- form -->
                <form action="contact_process.php" method="POST">
                    <h3 class="title">Contact Us</h3>
                    <!-- inputs -->
                    <div class="input-container">
                        <input type="text" name="name" class="input" placeholder="Username"  >

                    </div>
                    <div class="input-container">
                        <input type="email" name="email" class="input" placeholder="Enter ur email" value="<?php echo $_SESSION['email']; ?>" readonly>

                    </div>
                    <div class="input-container">
                        <input type="tel" name="phone" class="input" placeholder="Phone">

                    </div>
                    <div class="input-container textarea">
                        <textarea name="msg" class="input" placeholder="Message"></textarea>

                    </div>

                    <input type="submit" name="submit" value="send" class="btn">
                </form>
                  <!-- GUEST - TEXT MESSAGE -->
                <?php else: ?>
                    <div style="text-align: center; padding: 30px; background: #dc5e68; border: 1px solid #f78590;">
    <p><strong>⚠️ Access Denied!</strong> </p>Please  <a href="login/input.php">Create Account</a> 
<?php endif; ?></div>

            </div>
        </div>

    </div>
</body>

</html>