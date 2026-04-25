<?php
$site_name = "MistriSetu";
$tagline = "Connecting Labourers and Employers";
$current_year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> - Labour Service Platform</title>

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

        .hero {
            background-color: #0f3460;
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        .hero h2 {
            margin: 0 0 10px 0;
            font-size: 22px;
            color: #ffffff;
        }

        .hero p {
            margin: 0 0 18px 0;
            font-size: 15px;
            color: #c8d6e5;
        }

        .hero-btn {
            display: inline-block;
            background-color: #e94560;
            color: white;
            padding: 10px 28px;
            text-decoration: none;
            font-size: 15px;
            margin: 0 5px;
        }

        .hero-btn:hover {
            background-color: #c0392b;
        }

        .hero-btn-outline {
            display: inline-block;
            background-color: transparent;
            color: white;
            padding: 9px 28px;
            text-decoration: none;
            font-size: 15px;
            border: 1px solid white;
            margin: 0 5px;
        }

        .hero-btn-outline:hover {
            background-color: #ffffff;
            color: #0f3460;
        }
        .section {
            background-color: #ffffff;
            border: 1px solid #d0dce8;
            border-left: 4px solid #0f3460;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 2px 2px 6px #d0d8e4;
        }

        .section h2 {
            margin-top: 0;
            font-size: 20px;
            border-bottom: 1px solid #d0dce8;
            padding-bottom: 8px;
            color: #1a1a2e;
        }

        .section p {
            font-size: 15px;
            line-height: 1.7;
            color: #2c3e50;
        }

        .section ul {
            font-size: 15px;
            line-height: 1.9;
            color: #2c3e50;
            padding-left: 20px;
        }

        .section ul li {
            margin-bottom: 4px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 15px;
        }

        .service-box {
            background-color: #f0f4f8;
            border: 1px solid #d0dce8;
            border-top: 3px solid #e94560;
            padding: 12px 15px;
            font-size: 14px;
            color: #1a1a2e;
            text-align: center;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .step-box {
            background-color: #f0f4f8;
            border: 1px solid #d0dce8;
            padding: 15px;
            font-size: 14px;
            color: #2c3e50;
        }

        .step-box h3 {
            margin: 0 0 8px 0;
            font-size: 15px;
            color: #0f3460;
            border-bottom: 1px solid #d0dce8;
            padding-bottom: 6px;
        }

        .step-box ul {
            margin: 8px 0 0 0;
            padding-left: 18px;
            line-height: 1.8;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .benefit-box {
            background-color: #f0f4f8;
            border: 1px solid #d0dce8;
            border-left: 4px solid #e94560;
            padding: 15px;
            font-size: 14px;
        }

        .benefit-box h3 {
            margin: 0 0 8px 0;
            font-size: 15px;
            color: #1a1a2e;
        }

        .benefit-box ul {
            margin: 0;
            padding-left: 18px;
            line-height: 1.9;
            color: #2c3e50;
        }

        strong {
            color: #0f3460;
        }

        .footer {
            background-color: #1a1a2e;
            color: #a0a8b8;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
            font-size: 14px;
            border-top: 4px solid #e94560;
        }

    </style>

</head>

<body>

    <div class="header">
        <h1><?php echo $site_name; ?></h1>
        <p><?php echo $tagline; ?></p>
    </div>

    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="forms.php">Register / Post Job</a>
        <a href="view.php">View Workers and Jobs</a>
        <a href="account.php">My Account</a>
    </div>

    <div class="hero">
        <h2>Find Skilled Workers Near You</h2>
        <p>
            Register as a worker or post a job today.
            MistriSetu connects you directly with the right people.
        </p>
        <a href="forms.php" class="hero-btn">Register as Worker</a>
        <a href="forms.php" class="hero-btn-outline">Post a Job</a>
    </div>

    <div class="container">

        <div class="section">
            <h2>Introduction</h2>
            <p>
                <?php echo $site_name; ?> is a simple online platform that helps daily wage workers
                like electricians, plumbers, and masons find work easily. It also helps
                people who need such workers to find them quickly without any middleman.
            </p>
            <p>
                The name "MistriSetu" means "Bridge for Skilled Workers". This platform
                acts as a bridge between workers and the people who need their services.
            </p>
        </div>

        <div class="section">
            <h2>Problem Statement</h2>
            <p>
                In India, many skilled workers like carpenters, painters, and plumbers
                do not have a proper way to find work. They stand on roadsides and wait
                for someone to hire them. This is not a reliable or safe way to find work.
            </p>
            <p>
                On the other hand, people who need workers find it difficult to locate
                a trustworthy and skilled worker in their area. There is no central
                place where they can search and contact workers easily.
            </p>
            <ul>
                <li>Workers do not get regular work</li>
                <li>No proper platform to showcase their skills</li>
                <li>Employers cannot find reliable workers easily</li>
                <li>No contact information available for workers</li>
                <li>Too much dependency on middlemen</li>
            </ul>
        </div>

        <div class="section">
            <h2>Services Offered</h2>
            <p>MistriSetu provides the following labour services:</p>

            <?php
            $services = array(
                "Electrician",
                "Plumber",
                "Mason (Raj Mistri)",
                "Carpenter",
                "Painter",
                "Welder",
                "Helper / General Labour",
                "Tile Fitter",
                "AC Mechanic",
                "House Cleaning Worker"
            );
            ?>

            <div class="services-grid">
                <?php
                foreach ($services as $service) {
                    echo '<div class="service-box">' . $service . '</div>';
                }
                ?>
            </div>
        </div>

        <div class="section">
            <h2>How It Works</h2>
            <p>Using MistriSetu is very simple. Follow these steps:</p>

            <div class="steps-grid">

                <div class="step-box">
                    <h3>For Workers</h3>
                    <ul>
                        <li>Register with name, city, and profession</li>
                        <li>Your profile becomes visible to employers</li>
                        <li>Employers contact you on your phone</li>
                        <li>Go to work and earn money</li>
                    </ul>
                </div>

                <div class="step-box">
                    <h3>For Employers</h3>
                    <ul>
                        <li>Post a job with title and description</li>
                        <li>Workers from your city see your posting</li>
                        <li>Workers contact you directly</li>
                        <li>Hire the right worker for your need</li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="section">
            <h2>Benefits</h2>

            <div class="benefits-grid">

                <div class="benefit-box">
                    <h3>For Workers</h3>
                    <ul>
                        <li>Get regular work opportunities</li>
                        <li>No need to stand on roadside</li>
                        <li>Skills visible to many employers</li>
                        <li>Direct contact, no middleman</li>
                        <li>Free to register</li>
                    </ul>
                </div>

                <div class="benefit-box">
                    <h3>For Employers</h3>
                    <ul>
                        <li>Find skilled workers easily</li>
                        <li>Contact workers directly</li>
                        <li>Save time finding right worker</li>
                        <li>Post jobs for free</li>
                        <li>Get multiple options to choose</li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="section">
            <h2>Conclusion</h2>
            <p>
                MistriSetu is a simple but very useful platform for the people of India.
                It brings workers and employers together on one platform. It removes the
                need for middlemen and helps workers get fair wages.
            </p>
            <p>
                This project is built using PHP and MySQL as a beginner-level web development
                project. It demonstrates how a real-world problem can be solved using
                basic web technologies.
            </p>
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