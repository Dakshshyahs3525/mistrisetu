<?php
include 'db.php';

$feedback_message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_feedback'])) {

    $fb_name    = trim($_POST['fb_name']);
    $fb_email   = trim($_POST['fb_email']);
    $fb_subject = trim($_POST['fb_subject']);
    $fb_message = trim($_POST['fb_message']);

    $sql_feedback = "INSERT INTO feedback (name, email, subject, message)
                     VALUES ('$fb_name', '$fb_email', '$fb_subject', '$fb_message')";

    $result_feedback = mysqli_query($conn, $sql_feedback);

    if ($result_feedback) {
        $feedback_message = "success";
    } else {
        $feedback_message = "error: " . mysqli_error($conn);
    }
}

$current_year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MistriSetu - Feedback</title>

    <style>

        body {
            background-color: #f0f4f8;
            color: #1a1a2e;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 650px;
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
        }

        .page-title-bar p {
            margin: 0;
            font-size: 14px;
            color: #c8d6e5;
        }

        .section {
            background-color: #ffffff;
            border: 1px solid #d0dce8;
            border-top: 4px solid #0f3460;
            padding: 30px;
            margin-top: 20px;
            box-shadow: 2px 2px 6px #d0d8e4;
        }

        .section h2 {
            margin-top: 0;
            font-size: 20px;
            color: #1a1a2e;
            border-bottom: 1px solid #d0dce8;
            padding-bottom: 10px;
        }

        .section p {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 5px;
            margin-bottom: 20px;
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
            padding: 11px 0;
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
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #1e6b3c;
        }

        .error-box {
            background-color: #fdf0f0;
            border: 1px solid #e74c3c;
            border-left: 4px solid #c0392b;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #922b21;
        }

        .info-box {
            background-color: #eaf0f8;
            border: 1px solid #a0b4c8;
            border-left: 4px solid #0f3460;
            padding: 15px;
            margin-top: 20px;
            font-size: 14px;
            color: #2c3e50;
        }

        .info-box p {
            margin: 0;
            color: #2c3e50;
            font-size: 14px;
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
        <h2>Feedback</h2>
        <p>We value your feedback. Please share your thoughts with us.</p>
    </div>

    <div class="container">

        <div class="section">

            <h2>Send Us Your Feedback</h2>
            <p>
                Have a suggestion, complaint, or compliment?
                Fill the form below and we will get back to you.
            </p>

            <div class="form-label-tag">FEEDBACK FORM</div>

            <?php
            if ($feedback_message == "success") {
                echo '<div class="success-box">';
                echo '<strong>Thank You for Your Feedback!</strong><br>';
                echo 'Your message has been saved successfully. ';
                echo 'We will get back to you soon.';
                echo '</div>';
            } else if ($feedback_message != "") {
                echo '<div class="error-box">';
                echo '<strong>Something went wrong.</strong><br>';
                echo $feedback_message;
                echo '</div>';
            }
            ?>

            <form method="post" action="">

                <div class="form-row">
                    <label for="fb_name">Your Name</label>
                    <input
                        type="text"
                        id="fb_name"
                        name="fb_name"
                        placeholder="Enter your full name"
                        required>
                </div>

                <div class="form-row">
                    <label for="fb_email">Email Address</label>
                    <input
                        type="email"
                        id="fb_email"
                        name="fb_email"
                        placeholder="Enter your email address"
                        required>
                </div>

                <div class="form-row">
                    <label for="fb_subject">Subject</label>
                    <select id="fb_subject" name="fb_subject" required>
                        <option value="">-- Select Subject --</option>
                        <option value="General Feedback">General Feedback</option>
                        <option value="Suggestion">Suggestion</option>
                        <option value="Complaint">Complaint</option>
                        <option value="Bug Report">Bug Report</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="fb_message">Your Message</label>
                    <textarea
                        id="fb_message"
                        name="fb_message"
                        rows="5"
                        placeholder="Write your feedback here"
                        required></textarea>
                </div>

                <input type="hidden" name="submit_feedback" value="1">

                <div class="form-row">
                    <button type="submit" class="btn-submit">
                        Submit Feedback
                    </button>
                </div>

            </form>
            <div class="info-box">
                <p>
                    Your feedback is important to us. We read every message
                    and use it to improve MistriSetu for workers and employers.
                </p>
            </div>

        </div>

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
            Created by Salman Khan
        </p>
    </div>

</body>
</html>