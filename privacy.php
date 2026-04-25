<?php
$current_year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MistriSetu - Privacy Policy</title>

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

        .section {
            background-color: #ffffff;
            border: 1px solid #d0dce8;
            border-left: 4px solid #0f3460;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 2px 2px 6px #d0d8e4;
        }

        .section h2 {
            margin-top: 0;
            font-size: 20px;
            color: #1a1a2e;
            border-bottom: 1px solid #d0dce8;
            padding-bottom: 8px;
        }

        .section h3 {
            font-size: 16px;
            color: #0f3460;
            margin-top: 20px;
            margin-bottom: 6px;
        }

        /* Paragraph */
        .section p {
            font-size: 15px;
            line-height: 1.8;
            color: #2c3e50;
        }

        /* List */
        .section ul {
            font-size: 15px;
            line-height: 1.9;
            color: #2c3e50;
            padding-left: 20px;
        }

        .section ul li {
            margin-bottom: 5px;
        }

        /* Last updated note */
        .last-updated {
            font-size: 13px;
            color: #7f8c8d;
            margin-bottom: 15px;
        }

        /* Footer */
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
        <h2>Privacy Policy</h2>
        <p>How we collect, use, and protect your information</p>
    </div>

    <div class="container">

        <div class="section">

            <h2>Privacy Policy</h2>
            <p class="last-updated">Last Updated: <?php echo date("d F Y"); ?></p>

            <p>
                Welcome to MistriSetu. We respect your privacy and are committed
                to protecting the personal information you share with us. This
                Privacy Policy explains what information we collect, how we use
                it, and what rights you have regarding your data.
            </p>

            <h3>1. Information We Collect</h3>
            <p>When you use MistriSetu, we may collect the following information:</p>
            <ul>
                <li>Full name of the worker or employer</li>
                <li>Phone number for contact purposes</li>
                <li>City or location information</li>
                <li>Profession or job title</li>
                <li>Job description posted by employers</li>
            </ul>

            <h3>2. How We Use Your Information</h3>
            <p>The information you provide is used for the following purposes:</p>
            <ul>
                <li>To display your profile to potential employers or workers</li>
                <li>To help employers and workers connect with each other</li>
                <li>To improve the platform and add better features</li>
                <li>To respond to any feedback or queries you submit</li>
            </ul>

            <h3>3. Who Can See Your Information</h3>
            <p>
                The information you register on MistriSetu such as your name,
                city, and profession will be visible to other users of the
                platform. Your phone number will also be visible so that
                employers or workers can contact you directly.
            </p>
            <p>
                We do not sell or share your personal information with any
                third party companies for advertising or marketing purposes.
            </p>

            <h3>4. Data Storage</h3>
            <p>
                All data entered on MistriSetu is stored in a secure MySQL
                database on our server. We take reasonable steps to protect
                your data from unauthorized access.
            </p>

            <h3>5. Your Rights</h3>
            <p>You have the right to:</p>
            <ul>
                <li>Request to view the data we have stored about you</li>
                <li>Request deletion of your data from our database</li>
                <li>Contact us if you believe your data is being misused</li>
            </ul>

            <h3>6. Contact Us</h3>
            <p>
                If you have any questions about this Privacy Policy, please
                use our Feedback form to get in touch with us. We will
                respond as soon as possible.
            </p>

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