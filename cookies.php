<?php
$current_year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MistriSetu - Cookie Policy</title>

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

        /* Cookie type table */
        .cookie-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 14px;
        }

        .cookie-table th {
            background-color: #1a1a2e;
            color: white;
            padding: 10px;
            text-align: left;
            border: 1px solid #0f3460;
        }

        .cookie-table td {
            padding: 10px;
            border: 1px solid #d0dce8;
            color: #2c3e50;
            background-color: #ffffff;
        }

        .cookie-table tr:nth-child(even) td {
            background-color: #f7fafd;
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
        <h2>Cookie Policy</h2>
        <p>Information about how MistriSetu uses cookies</p>
    </div>

    <div class="container">

        <div class="section">

            <h2>Cookie Policy</h2>
            <p class="last-updated">Last Updated: <?php echo date("d F Y"); ?></p>

            <p>
                This Cookie Policy explains what cookies are, how MistriSetu
                uses them, and what choices you have regarding cookies.
                Please read this policy carefully.
            </p>

            <h3>1. What Are Cookies</h3>
            <p>
                Cookies are small text files that are stored on your computer
                or mobile device when you visit a website. They are widely used
                to make websites work properly and to provide basic information
                to the website owners.
            </p>
            <h3>2. How MistriSetu Uses Cookies</h3>
            <p>
                MistriSetu is a basic PHP and MySQL project. We currently
                use minimal cookies only for essential functions such as
                maintaining your session while you are using the platform.
                We do not use cookies for advertising or tracking purposes.
            </p>

            <h3>3. Types of Cookies We Use</h3>

            <table class="cookie-table">
                <tr>
                    <th>Cookie Type</th>
                    <th>Purpose</th>
                    <th>Duration</th>
                </tr>
                <tr>
                    <td>Session Cookie</td>
                    <td>Keeps you logged in during your visit</td>
                    <td>Deleted when browser is closed</td>
                </tr>
                <tr>
                    <td>Functional Cookie</td>
                    <td>Remembers basic preferences on the site</td>
                    <td>Short term</td>
                </tr>
                <tr>
                    <td>Security Cookie</td>
                    <td>Helps protect the platform from misuse</td>
                    <td>Session based</td>
                </tr>
            </table>

            <h3>4. Third Party Cookies</h3>
            <p>
                MistriSetu does not use any third party cookies from
                advertising networks or social media platforms. Your
                browsing activity on our platform is not tracked by
                any external services.
            </p>

            <h3>5. How to Manage Cookies</h3>
            <p>
                You can control and manage cookies through your browser
                settings. Most browsers allow you to:
            </p>
            <ul>
                <li>View what cookies are stored on your device</li>
                <li>Delete all cookies or specific cookies</li>
                <li>Block cookies from specific websites</li>
                <li>Block all cookies from being set</li>
            </ul>
            <p>
                Please note that blocking all cookies may affect how some
                parts of our website work.
            </p>

            <h3>6. Questions</h3>
            <p>
                If you have any questions about our use of cookies, please
                contact us using the Feedback form on our website.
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