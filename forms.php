<?php
include 'db.php';

$worker_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_worker'])) {

    $worker_name       = trim($_POST['worker_name']);
    $worker_phone      = trim($_POST['worker_phone']);
    $worker_city       = trim($_POST['worker_city']);
    $worker_profession = trim($_POST['worker_profession']);

    $sql_worker = "INSERT INTO workers (name, phone, city, profession)
                   VALUES ('$worker_name', '$worker_phone', '$worker_city', '$worker_profession')";

    $result_worker = mysqli_query($conn, $sql_worker);

    if ($result_worker) {
        $worker_message = "success";
    } else {
        $worker_message = "error: " . mysqli_error($conn);
    }
}

$job_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_job'])) {

    $job_title       = trim($_POST['job_title']);
    $job_description = trim($_POST['job_description']);
    $job_city        = trim($_POST['job_city']);
    $job_contact     = trim($_POST['job_contact']);

    $sql_job = "INSERT INTO jobs (title, description, city, contact)
                VALUES ('$job_title', '$job_description', '$job_city', '$job_contact')";

    $result_job = mysqli_query($conn, $sql_job);

    if ($result_job) {
        $job_message = "success";
    } else {
        $job_message = "error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MistriSetu - Register and Post Job</title>

    <style>

        body {
            background-color: #f0f4f8;
            color: #1a1a2e;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 850px;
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

        .forms-grid {
            display:centre;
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
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .form-row {
            margin-bottom: 16px;
        }

        .form-row label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 13px;
            color: #16213e;
        }

        .form-row input,
        .form-row select,
        .form-row textarea {
            width: 100%;
            padding: 9px 10px;
            font-size: 14px;
            border: 1px solid #a0b4c8;
            background-color: #f7fafd;
            color: #1a1a2e;
            box-sizing: border-box;
        }

        .form-row input:focus,
        .form-row select:focus,
        .form-row textarea:focus {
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

        .view-all-bar {
            background-color: #16213e;
            text-align: center;
            padding: 16px;
            margin-top: 20px;
        }

        .view-all-bar p {
            margin: 0 0 8px 0;
            color: #c8d6e5;
            font-size: 14px;
        }

        .view-all-btn {
            display: inline-block;
            background-color: #e94560;
            color: white;
            padding: 9px 28px;
            text-decoration: none;
            font-size: 14px;
        }

        .view-all-btn:hover {
            background-color: #c0392b;
        }

        .footer {
            background-color: #1a1a2e;
            color: #a0a8b8;
            text-align: center;
            padding: 15px;
            margin-top: 0;
            font-size: 14px;
            border-top: 4px solid #e94560;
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
        <h2>Register and Post a Job</h2>
        <p>
            Workers can register their profile and
            employers can post job requirements here
        </p>
    </div>

    <div class="container">
            <div class="section">

                <h2>Post a Job</h2>
                <p>
                    Do you need a worker? Fill this form
                    to post your job requirement here.
                </p>

                <div class="form-label-tag">FOR EMPLOYERS</div>

                <?php
                if ($job_message == "success") {
                    echo '<div class="success-box">';
                    echo '<strong>Job Posted Successfully!</strong><br>';
                    echo 'Your job has been saved in the database.';
                    echo '</div>';
                } else if ($job_message != "") {
                    echo '<div class="error-box">';
                    echo '<strong>Something went wrong.</strong><br>';
                    echo $job_message;
                    echo '</div>';
                }
                ?>

                <form method="post" action="">

                    <div class="form-row">
                        <label for="job_title">Job Title</label>
                        <input
                            type="text"
                            id="job_title"
                            name="job_title"
                            placeholder="Example: Need Electrician for Wiring"
                            required>
                    </div>

                    <div class="form-row">
                        <label for="job_description">Job Description</label>
                        <textarea
                            id="job_description"
                            name="job_description"
                            rows="4"
                            placeholder="Describe the work in detail"
                            required></textarea>
                    </div>

                    <div class="form-row">
                        <label for="job_city">City</label>
                        <input
                            type="text"
                            id="job_city"
                            name="job_city"
                            placeholder="Enter city where work is required"
                            required>
                    </div>

                    <div class="form-row">
                        <label for="job_contact">Your Contact Number</label>
                        <input
                            type="text"
                            id="job_contact"
                            name="job_contact"
                            placeholder="Enter your phone number"
                            required>
                    </div>

                    <input type="hidden" name="post_job" value="1">

                    <div class="form-row">
                        <button type="submit" class="btn-submit">
                            Post Job
                        </button>
                    </div>

                </form>

            </div>

        </div>
        <div class="view-all-bar">
            <p>Want to see all registered workers and posted jobs?</p>
            <a href="view.php" class="view-all-btn">View Workers and Jobs</a>
        </div>

    </div>
<style>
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
}</style>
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
        Copyright <?php echo date("Y"); ?> -
        MistriSetu - All Rights Reserved
        Created by Salman Khan
    </p>

</div>

</body>
</html>