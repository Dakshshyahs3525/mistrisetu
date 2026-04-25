<?php
session_start();

include 'db.php';

$login_message    = "";
$register_message = "";
$login_error      = "";
$register_error   = "";

if (isset($_GET['logout'])) {

    session_destroy();

    header("Location: account.php");

    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login_submit'])) {

    $login_email    = trim($_POST['login_email']);
    $login_password = trim($_POST['login_password']);

    $hashed_password = md5($login_password);

    $sql_login = "SELECT * FROM users 
                  WHERE email = '$login_email' 
                  AND password = '$hashed_password'";

    $result_login = mysqli_query($conn, $sql_login);

    if (mysqli_num_rows($result_login) == 1) {

        $user_data = mysqli_fetch_assoc($result_login);

        $_SESSION['user_id']       = $user_data['id'];
        $_SESSION['user_name']     = $user_data['full_name'];
        $_SESSION['user_email']    = $user_data['email'];
        $_SESSION['user_type']     = $user_data['account_type'];
        $_SESSION['user_city']     = $user_data['city'];

        header("Location: account.php");
        exit();

    } else {

        $login_error = "Invalid email or password. Please try again.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_submit'])) {

    $reg_name     = trim($_POST['reg_name']);
    $reg_email    = trim($_POST['reg_email']);
    $reg_password = trim($_POST['reg_password']);
    $reg_type     = trim($_POST['reg_type']);
    $reg_city     = trim($_POST['reg_city']);

    $hashed_reg_password = md5($reg_password);

    $sql_check = "SELECT id FROM users WHERE email = '$reg_email'";
    $result_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {

        $register_error = "This email is already registered. Please login.";

    } else {

        $sql_register = "INSERT INTO users 
                         (full_name, email, password, account_type, city)
                         VALUES 
                         ('$reg_name', '$reg_email', '$hashed_reg_password', '$reg_type', '$reg_city')";

        $result_register = mysqli_query($conn, $sql_register);

        if ($result_register) {

            $register_message = "success";

        } else {

            $register_error = "Registration failed. Please try again.";
        }
    }
}

$current_year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MistriSetu - My Account</title>

    <style>

        body {
            background-color: #f0f4f8;
            color: #1a1a2e;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #1a1a2e;
            color: white;
            text-align: center;
            padding: 28px 20px;
            border-bottom: 4px solid #e94560;
        }

        .header h1 {
            margin: 0;
            font-size: 36px;
            color: #ffffff;
            letter-spacing: 2px;
        }

        .header p {
            margin: 8px 0 0 0;
            font-size: 16px;
            color: #e94560;
            letter-spacing: 1px;
        }
        .navbar {
            background-color: #16213e;
            padding: 10px 20px;
            text-align: center;
            border-bottom: 2px solid #0f3460;
        }

        .navbar a {
            color: #e0e0e0;
            text-decoration: none;
            margin: 0 15px;
            font-size: 15px;
        }

        .navbar a:hover {
            color: #e94560;
            text-decoration: underline;
        }

        .page-title-bar {
            background-color: #0f3460;
            color: white;
            text-align: center;
            padding: 18px 20px;
        }

        .page-title-bar h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #ffffff;
        }

        .page-title-bar p {
            margin: 0;
            font-size: 14px;
            color: #c8d6e5;
        }

        .dashboard-welcome {
            background-color: #1a1a2e;
            color: white;
            padding: 25px 30px;
            margin-top: 20px;
            border-bottom: 4px solid #e94560;
        }

        .dashboard-welcome h2 {
            margin: 0 0 5px 0;
            font-size: 22px;
            color: #ffffff;
        }

        .dashboard-welcome p {
            margin: 0;
            color: #c8d6e5;
            font-size: 14px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .info-card {
            background-color: #ffffff;
            border: 1px solid #d0dce8;
            border-top: 3px solid #0f3460;
            padding: 20px;
            box-shadow: 2px 2px 6px #d0d8e4;
        }

        .info-card .card-label {
            font-size: 12px;
            color: #7f8c8d;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .info-card .card-value {
            font-size: 18px;
            font-weight: bold;
            color: #1a1a2e;
        }

        .type-badge {
            display: inline-block;
            background-color: #0f3460;
            color: white;
            padding: 3px 14px;
            font-size: 13px;
        }

        .dashboard-actions {
            background-color: #ffffff;
            border: 1px solid #d0dce8;
            border-left: 4px solid #0f3460;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 2px 2px 6px #d0d8e4;
        }

        .dashboard-actions h3 {
            margin-top: 0;
            font-size: 17px;
            color: #1a1a2e;
            border-bottom: 1px solid #d0dce8;
            padding-bottom: 8px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 15px;
        }

        .action-btn {
            display: block;
            background-color: #f0f4f8;
            border: 1px solid #d0dce8;
            border-left: 3px solid #e94560;
            padding: 14px 16px;
            text-decoration: none;
            color: #1a1a2e;
            font-size: 14px;
        }

        .action-btn:hover {
            background-color: #eaf0f8;
            border-left-color: #0f3460;
        }

        .action-btn span {
            display: block;
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 3px;
        }

        .logout-btn {
            display: inline-block;
            background-color: #e94560;
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            font-size: 14px;
            margin-top: 20px;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .forms-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .section {
            background-color: #ffffff;
            border: 1px solid #d0dce8;
            border-top: 4px solid #0f3460;
            padding: 25px;
            box-shadow: 2px 2px 6px #d0d8e4;
        }

        .section h2 {
            margin-top: 0;
            font-size: 19px;
            color: #1a1a2e;
            border-bottom: 1px solid #d0dce8;
            padding-bottom: 10px;
            margin-bottom: 5px;
        }

        .section p {
            font-size: 13px;
            color: #7f8c8d;
            margin-top: 5px;
            margin-bottom: 18px;
        }

        .form-label-tag {
            display: inline-block;
            background-color: #0f3460;
            color: white;
            font-size: 11px;
            padding: 2px 10px;
            margin-bottom: 18px;
            letter-spacing: 1px;
        }

        .form-row {
            margin-bottom: 15px;
        }

        .form-row label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 13px;
            color: #16213e;
        }

        .form-row input,
        .form-row select {
            width: 100%;
            padding: 9px 10px;
            font-size: 14px;
            border: 1px solid #a0b4c8;
            background-color: #f7fafd;
            color: #1a1a2e;
            box-sizing: border-box;
        }

        .form-row input:focus,
        .form-row select:focus {
            outline: none;
            border: 1px solid #0f3460;
            background-color: #ffffff;
        }

        .btn-submit {
            background-color: #0f3460;
            color: white;
            padding: 10px 0;
            border: none;
            font-size: 15px;
            cursor: pointer;
            width: 100%;
            letter-spacing: 0.5px;
        }

        .btn-submit:hover {
            background-color: #e94560;
        }

        .success-box {
            background-color: #e6f9f0;
            border: 1px solid #2ecc71;
            border-left: 4px solid #27ae60;
            padding: 12px 15px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #1e6b3c;
        }

        .error-box {
            background-color: #fdf0f0;
            border: 1px solid #e74c3c;
            border-left: 4px solid #c0392b;
            padding: 12px 15px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #922b21;
        }

        .info-box {
            background-color: #eaf0f8;
            border: 1px solid #a0b4c8;
            border-left: 4px solid #0f3460;
            padding: 12px 15px;
            margin-top: 15px;
            font-size: 13px;
            color: #2c3e50;
        }

        .footer {
            background-color: #1a1a2e;
            color: #a0a8b8;
            text-align: center;
            padding: 20px 15px;
            margin-top: 30px;
            font-size: 14px;
            border-top: 4px solid #e94560;
        }

        .footer-links {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #c8d6e5;
            text-decoration: none;
            font-size: 13px;
            margin: 0 5px;
        }

        .footer-links a:hover {
            color: #e94560;
            text-decoration: underline;
        }

        .footer-divider {
            color: #555e7a;
            font-size: 13px;
        }

        .footer-copy {
            margin: 0;
            font-size: 13px;
            color: #a0a8b8;
        }

    </style>

</head>

<body>

    <div class="header">
        <h1>MistriSetu</h1>
        <p>Connecting Labourers and Employers</p>
    </div>

    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="forms.php">Register / Post Job</a>
        <a href="view.php">View Workers and Jobs</a>
        <a href="account.php">My Account</a>
    </div>

    <div class="page-title-bar">
        <h2>My Account</h2>
        <p>Login or create a new account on MistriSetu</p>
    </div>

    <div class="container">

        <?php
      

        if (isset($_SESSION['user_id'])) {

           ?>

           <div class="dashboard-welcome">
                <h2>
                    Welcome, <?php echo $_SESSION['user_name']; ?>
                </h2>
                <p>
                    You are logged in as
                    <?php echo $_SESSION['user_email']; ?>
                </p>
            </div>

           
            <div class="dashboard-grid">

                <div class="info-card">
                    <div class="card-label">FULL NAME</div>
                    <div class="card-value">
                        <?php echo $_SESSION['user_name']; ?>
                    </div>
                </div>

                <div class="info-card">
                    <div class="card-label">ACCOUNT TYPE</div>
                    <div class="card-value">
                        <span class="type-badge">
                            <?php echo strtoupper($_SESSION['user_type']); ?>
                        </span>
                    </div>
                </div>

                <div class="info-card">
                    <div class="card-label">CITY</div>
                    <div class="card-value">
                        <?php echo $_SESSION['user_city']; ?>
                    </div>
                </div>

            </div>
         
            <div class="dashboard-actions">
                <h3>Quick Actions</h3>

                <div class="actions-grid">

                   
                    <a href="forms.php" class="action-btn">
                        Register as Worker
                        <span>Add your worker profile</span>
                    </a>

                   
                    <a href="forms.php" class="action-btn">
                        Post a Job
                        <span>Post your job requirement</span>
                    </a>

                    <a href="view.php" class="action-btn">
                        View All Workers
                        <span>Browse registered workers</span>
                    </a>

                    <a href="view.php" class="action-btn">
                        View All Jobs
                        <span>Browse posted jobs</span>
                    </a>

                    <a href="feedback.php" class="action-btn">
                        Send Feedback
                        <span>Share your thoughts with us</span>
                    </a>

                    <a href="index.php" class="action-btn">
                        Go to Home
                        <span>Back to main page</span>
                    </a>

                </div>

            </div>
            
            <a href="account.php?logout=1" class="logout-btn">
                Logout from Account
            </a>

            <div class="info-box">
                <strong>Note:</strong>
                Clicking logout will end your current session.
                You will need to login again to access your account.
            </div>

        <?php

        } else {

        ?>

           <div class="forms-grid">
 <div class="section">

                    <h2>Login to Account</h2>
                    <p>
                        Already have an account?
                        Enter your email and password to login.
                    </p>

                    <div class="form-label-tag">EXISTING USER</div>

                    <?php
                    if ($login_error != "") {
                        echo '<div class="error-box">';
                        echo $login_error;
                        echo '</div>';
                    }

                   if ($register_message == "success") {
                        echo '<div class="success-box">';
                        echo '<strong>Account Created!</strong><br>';
                        echo 'You can now login with your email and password.';
                        echo '</div>';
                    }
                    ?>

                   <form method="post" action="">

                       <div class="form-row">
                            <label for="login_email">Email Address</label>
                            <input
                                type="email"
                                id="login_email"
                                name="login_email"
                                placeholder="Enter your email"
                                required>
                        </div>

                        <div class="form-row">
                            <label for="login_password">Password</label>
                            <input
                                type="password"
                                id="login_password"
                                name="login_password"
                                placeholder="Enter your password"
                                required>
                        </div>

                        <input type="hidden" name="login_submit" value="1">

                        <div class="form-row">
                            <button type="submit" class="btn-submit">
                                Login Now
                            </button>
                        </div>

                    </form>

                </div>
              <div class="section">

                    <h2>Create New Account</h2>
                    <p>
                        New to MistriSetu?
                        Create a free account to get started.
                    </p>

                    <div class="form-label-tag">NEW USER</div>

                    <?php
                   if ($register_error != "") {
                        echo '<div class="error-box">';
                        echo $register_error;
                        echo '</div>';
                    }
                    ?>

                    <form method="post" action="">

                        <div class="form-row">
                            <label for="reg_name">Full Name</label>
                            <input
                                type="text"
                                id="reg_name"
                                name="reg_name"
                                placeholder="Enter your full name"
                                required>
                        </div>

                       <div class="form-row">
                            <label for="reg_email">Email Address</label>
                            <input
                                type="email"
                                id="reg_email"
                                name="reg_email"
                                placeholder="Enter your email address"
                                required>
                        </div>

                        <div class="form-row">
                            <label for="reg_password">Password</label>
                            <input
                                type="password"
                                id="reg_password"
                                name="reg_password"
                                placeholder="Create a password"
                                required>
                        </div>

                        <div class="form-row">
                            <label for="reg_type">I am a</label>
                            <select id="reg_type" name="reg_type" required>
                                <option value="">-- Select Account Type --</option>
                                <option value="worker">Worker</option>
                                <option value="employer">Employer</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <label for="reg_city">City</label>
                            <input
                                type="text"
                                id="reg_city"
                                name="reg_city"
                                placeholder="Enter your city"
                                required>
                        </div>

                        <input type="hidden" name="register_submit" value="1">

                        <div class="form-row">
                            <button type="submit" class="btn-submit">
                                Create Account
                            </button>
                        </div>

                    </form>

                    <div class="info-box">
                        Registration is completely free.
                        No hidden charges.
                    </div>

                </div>

            </div>

        <?php } ?>

    </div>
   
    <div class="footer">
        <div class="footer-links">
            <a href="privacy.php">Privacy Policy</a>
            <span class="footer-divider">|</span>
            <a href="terms.php">Terms and Conditions</a>
            <span class="footer-divider">|</span>
            <a href="cookies.php">Cookie Policy</a>
            <span class="footer-divider">|</span>
            <a href="feedback.php">Feedback</a>
        </div>
        <p class="footer-copy">
            Copyright <?php echo $current_year; ?> -
            MistriSetu - All Rights Reserved
        </p>
    </div>

</body>
</html>