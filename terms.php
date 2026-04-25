<?php
$current_year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MistriSetu - Terms and Conditions</title>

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

        .section p {
            font-size: 15px;
            line-height: 1.8;
            color: #2c3e50;
        }

        .section ul {
            font-size: 15px;
            line-height: 1.9;
            color: #2c3e50;
            padding-left: 20px;
        }

        .section ul li {
            margin-bottom: 5px;
        }

        .last-updated {
            font-size: 13px;
            color: #7f8c8d;
            margin-bottom: 15px;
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

    <!-- ===== HEADER ===== -->
    <div class="header">
        <h1>MistriSetu</h1>
        <p>Connecting Labourers and Employers</p>
    </div>

    <!-- ===== NAVIGATION ===== -->
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="forms.php">Register / Post Job</a>
        <a href="view.php">View Workers and Jobs</a>
        <a href="account.php">My Account</a>
    </div>

    <!-- ===== PAGE TITLE BAR ===== -->
    <div class="page-title-bar">
        <h2>Terms and Conditions</h2>
        <p>Please read these terms carefully before using MistriSetu</p>
    </div>

    <!-- ===== MAIN CONTAINER ===== -->
    <div class="container">

        <div class="section">

            <h2>Terms and Conditions</h2>
            <p class="last-updated">Last Updated: <?php echo date("d F Y"); ?></p>

            <p>
                By using the MistriSetu platform, you agree to follow these
                Terms and Conditions. If you do not agree with any of these
                terms, please do not use our platform.
            </p>

            <!-- Term 1 -->
            <h3>1. Acceptance of Terms</h3>
            <p>
                By registering as a worker or posting a job on MistriSetu,
                you confirm that you have read, understood, and agreed to
                these Terms and Conditions. These terms may be updated
                from time to time.
            </p>

            <!-- Term 2 -->
            <h3>2. User Responsibilities</h3>
            <p>All users of MistriSetu agree to:</p>
            <ul>
                <li>Provide accurate and truthful information</li>
                <li>Not post fake or misleading job listings</li>
                <li>Not register with false identity or profession</li>
                <li>Use the platform only for genuine work related purposes</li>
                <li>Treat other users with respect and professionalism</li>
            </ul>

            <!-- Term 3 -->
            <h3>3. Worker Registration</h3>
            <p>
                Workers who register on MistriSetu must ensure that the
                information they provide such as name, phone number, city,
                and profession is correct. MistriSetu is not responsible
                for any incorrect information provided by workers.
            </p>

            <!-- Term 4 -->
            <h3>4. Job Postings</h3>
            <p>
                Employers who post jobs on MistriSetu must ensure that the
                job details are genuine and accurate. Posting fake jobs or
                jobs with misleading descriptions is strictly not allowed.
            </p>

            <!-- Term 5 -->
            <h3>5. No Guarantee of Work</h3>
            <p>
                MistriSetu is a platform that connects workers and employers.
                We do not guarantee that a worker will get work or that an
                employer will find a suitable worker. The final decision of
                hiring is between the worker and the employer.
            </p>

            <!-- Term 6 -->
            <h3>6. Limitation of Liability</h3>
            <p>
                MistriSetu is not responsible for any disputes, losses, or
                damages that occur between workers and employers. Any
                agreement made between them is their own responsibility.
            </p>

            <!-- Term 7 -->
            <h3>7. Changes to Terms</h3>
            <p>
                MistriSetu reserves the right to update or change these
                Terms and Conditions at any time. It is your responsibility
                to check this page regularly for any updates.
            </p>

            <!-- Term 8 -->
            <h3>8. Contact</h3>
            <p>
                If you have any questions about these Terms and Conditions,
                please contact us through our Feedback form.
            </p>

        </div>

    </div>
    <!-- End container -->

    <!-- ===== FOOTER ===== -->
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