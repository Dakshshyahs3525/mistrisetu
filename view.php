<?php
include 'db.php';

$search_worker_city       = "";
$search_worker_profession = "";

if (isset($_GET['search_worker'])) {
    $search_worker_city       = trim($_GET['worker_city']);
    $search_worker_profession = trim($_GET['worker_profession']);
}

$search_job_city  = "";
$search_job_title = "";

if (isset($_GET['search_job'])) {
    $search_job_city  = trim($_GET['job_city']);
    $search_job_title = trim($_GET['job_title']);
}

$sql_workers = "SELECT * FROM workers WHERE 1=1";


if ($search_worker_city != "") {
    $sql_workers .= " AND city LIKE '%$search_worker_city%'";
}

if ($search_worker_profession != "") {
    $sql_workers .= " AND profession LIKE '%$search_worker_profession%'";
}

$sql_workers .= " ORDER BY id DESC";

$result_workers = mysqli_query($conn, $sql_workers);
$total_workers  = mysqli_num_rows($result_workers);


$sql_jobs = "SELECT * FROM jobs WHERE 1=1";

if ($search_job_city != "") {
    $sql_jobs .= " AND city LIKE '%$search_job_city%'";
}

if ($search_job_title != "") {
    $sql_jobs .= " AND title LIKE '%$search_job_title%'";
}

$sql_jobs .= " ORDER BY id DESC";

$result_jobs = mysqli_query($conn, $sql_jobs);
$total_jobs  = mysqli_num_rows($result_jobs);

$current_year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MistriSetu - View Workers and Jobs</title>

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

        .summary-bar {
            background-color: #16213e;
            color: white;
            padding: 12px 20px;
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 40px;
            font-size: 14px;
        }

        .summary-item {
            text-align: center;
        }

        .summary-number {
            display: block;
            font-size: 26px;
            font-weight: bold;
            color: #e94560;
        }

        .summary-label {
            font-size: 13px;
            color: #c8d6e5;
        }

        .section {
            background-color: #ffffff;
            border: 1px solid #d0dce8;
            border-left: 4px solid #0f3460;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 2px 2px 6px #d0d8e4;
        }

        .section-heading-row {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #d0dce8;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .section h2 {
            margin: 0;
            font-size: 20px;
            color: #1a1a2e;
        }

        .section p {
            font-size: 14px;
            color: #2c3e50;
            margin: 5px 0 10px 0;
        }
        .count-badge {
            display: inline-block;
            background-color: #e94560;
            color: white;
            padding: 3px 12px;
            font-size: 13px;
            margin-left: 12px;
        }

        .search-box {
            background-color: #f0f4f8;
            border: 1px solid #d0dce8;
            padding: 15px 20px;
            margin-bottom: 15px;
        }

        .search-box p {
            margin: 0 0 10px 0;
            font-size: 13px;
            font-weight: bold;
            color: #0f3460;
        }

        .search-row {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-row input,
        .search-row select {
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #a0b4c8;
            background-color: #ffffff;
            color: #1a1a2e;
            flex: 1;
        }

        .search-row input:focus,
        .search-row select:focus {
            outline: none;
            border: 1px solid #0f3460;
        }

        .btn-search {
            background-color: #0f3460;
            color: white;
            padding: 8px 20px;
            border: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-search:hover {
            background-color: #e94560;
        }

        .btn-clear {
            display: inline-block;
            background-color: #7f8c8d;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-clear:hover {
            background-color: #555e7a;
        }

        .search-result-info {
            font-size: 13px;
            color: #0f3460;
            background-color: #eaf0f8;
            border: 1px solid #a0b4c8;
            padding: 7px 12px;
            margin-bottom: 10px;
            display: inline-block;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }

        .data-table th {
            background-color: #1a1a2e;
            color: #ffffff;
            padding: 11px 10px;
            text-align: left;
            border: 1px solid #0f3460;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .data-table td {
            padding: 10px;
            border: 1px solid #d0dce8;
            background-color: #ffffff;
            vertical-align: top;
            color: #2c3e50;
            font-size: 14px;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f7fafd;
        }

        .data-table tr:hover td {
            background-color: #eaf0f8;
        }

        .id-cell {
            background-color: #0f3460;
            color: white;
            text-align: center;
            font-weight: bold;
            width: 40px;
        }

        .profession-tag {
            display: inline-block;
            background-color: #eaf0f8;
            border: 1px solid #a0b4c8;
            color: #0f3460;
            padding: 2px 10px;
            font-size: 13px;
        }

        .date-cell {
            color: #7f8c8d;
            font-size: 13px;
        }

        .no-record {
            padding: 18px;
            background-color: #fffbe6;
            border: 1px solid #f0c040;
            border-left: 4px solid #f0c040;
            font-size: 14px;
            margin-top: 15px;
            color: #7a6000;
        }

        .no-record a {
            color: #0f3460;
            font-weight: bold;
        }

        .action-link {
            display: inline-block;
            background-color: #0f3460;
            color: white;
            padding: 8px 18px;
            text-decoration: none;
            font-size: 14px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .action-link:hover {
            background-color: #e94560;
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
        <h2>Workers and Jobs Directory</h2>
        <p>Search and browse registered workers and posted jobs</p>
    </div>

    <div class="container">

        <div class="summary-bar">
            <div class="summary-item">
                <span class="summary-number">
                    <?php echo $total_workers; ?>
                </span>
                <span class="summary-label">Workers Found</span>
            </div>
            <div class="summary-item">
                <span class="summary-number">
                    <?php echo $total_jobs; ?>
                </span>
                <span class="summary-label">Jobs Found</span>
            </div>
        </div>

        <div class="section">

            <div class="section-heading-row">
                <h2>Registered Workers</h2>
                <span class="count-badge">
                    Total: <?php echo $total_workers; ?>
                </span>
            </div>

            <div class="search-box">
                <p>Search Workers:</p>
                <form method="GET" action="">

                    <div class="search-row">

                        <input
                            type="text"
                            name="worker_city"
                            placeholder="Search by city"
                            value="<?php
                                echo $search_worker_city;
                            ?>">

                        <select name="worker_profession">
                            <option value="">-- All Professions --</option>

                            <?php
                            $professions = array(
                                "Electrician",
                                "Plumber",
                                "Mason",
                                "Carpenter",
                                "Painter",
                                "Welder",
                                "Helper",
                                "Tile Fitter",
                                "AC Mechanic",
                                "House Cleaning"
                            );

                            foreach ($professions as $prof) {
                                $selected = "";
                                if ($search_worker_profession == $prof) {
                                    $selected = "selected";
                                }
                                echo '<option value="' . $prof . '" ' . $selected . '>';
                                echo $prof;
                                echo '</option>';
                            }
                            ?>

                        </select>

                        <input type="hidden" name="search_worker" value="1">

                        <button type="submit" class="btn-search">Search</button>

                        <a href="view.php" class="btn-clear">Clear</a>

                    </div>

                </form>
            </div>

            <?php
            if (isset($_GET['search_worker'])) {
                echo '<div class="search-result-info">';
                echo 'Showing results for ';

                if ($search_worker_city != "") {
                    echo 'City: <strong>' . $search_worker_city . '</strong> ';
                }
                if ($search_worker_profession != "") {
                    echo 'Profession: <strong>' . $search_worker_profession . '</strong>';
                }
                if ($search_worker_city == "" && $search_worker_profession == "") {
                    echo '<strong>All Workers</strong>';
                }

                echo '</div>';
            }
            ?>

            <a href="forms.php" class="action-link">Register New Worker</a>

            <?php
            if ($total_workers > 0) {

                echo '<table class="data-table">';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Name</th>';
                echo '<th>Phone</th>';
                echo '<th>City</th>';
                echo '<th>Profession</th>';
                echo '<th>Registered On</th>';
                echo '</tr>';

                while ($row = mysqli_fetch_assoc($result_workers)) {
                    echo '<tr>';
                    echo '<td class="id-cell">' . $row['id'] . '</td>';
                    echo '<td>' . $row['name'] . '</td>';
                    echo '<td>' . $row['phone'] . '</td>';
                    echo '<td>' . $row['city'] . '</td>';
                    echo '<td>';
                    echo '<span class="profession-tag">' . $row['profession'] . '</span>';
                    echo '</td>';
                    $date = date("d-m-Y", strtotime($row['created_at']));
                    echo '<td class="date-cell">' . $date . '</td>';
                    echo '</tr>';
                }

                echo '</table>';

            } else {

                echo '<div class="no-record">';
                echo 'No workers found matching your search. ';
                echo '<a href="view.php">Click here to see all workers.</a>';
                echo '</div>';
            }
            ?>

        </div>
       
        <div class="section">

            <div class="section-heading-row">
                <h2>Posted Jobs</h2>
                <span class="count-badge">
                    Total: <?php echo $total_jobs; ?>
                </span>
            </div>

            <div class="search-box">
                <p>Search Jobs:</p>
                <form method="GET" action="">

                    <div class="search-row">

                        <input
                            type="text"
                            name="job_title"
                            placeholder="Search by job title"
                            value="<?php echo $search_job_title; ?>">

                        <input
                            type="text"
                            name="job_city"
                            placeholder="Search by city"
                            value="<?php echo $search_job_city; ?>">

                        <input type="hidden" name="search_job" value="1">

                        <button type="submit" class="btn-search">Search</button>

                        <a href="view.php" class="btn-clear">Clear</a>

                    </div>

                </form>
            </div>

            <?php
            if (isset($_GET['search_job'])) {
                echo '<div class="search-result-info">';
                echo 'Showing results for ';

                if ($search_job_title != "") {
                    echo 'Title: <strong>' . $search_job_title . '</strong> ';
                }
                if ($search_job_city != "") {
                    echo 'City: <strong>' . $search_job_city . '</strong>';
                }
                if ($search_job_title == "" && $search_job_city == "") {
                    echo '<strong>All Jobs</strong>';
                }

                echo '</div>';
            }
            ?>
            <a href="forms.php" class="action-link">Post New Job</a>

            <?php
            if ($total_jobs > 0) {

                echo '<table class="data-table">';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Job Title</th>';
                echo '<th>Description</th>';
                echo '<th>City</th>';
                echo '<th>Contact</th>';
                echo '<th>Posted On</th>';
                echo '</tr>';

                while ($row = mysqli_fetch_assoc($result_jobs)) {
                    echo '<tr>';
                    echo '<td class="id-cell">' . $row['id'] . '</td>';
                    echo '<td>' . $row['title'] . '</td>';
                    echo '<td>' . $row['description'] . '</td>';
                    echo '<td>' . $row['city'] . '</td>';
                    echo '<td>' . $row['contact'] . '</td>';
                    $date = date("d-m-Y", strtotime($row['created_at']));
                    echo '<td class="date-cell">' . $date . '</td>';
                    echo '</tr>';
                }

                echo '</table>';

            } else {

                echo '<div class="no-record">';
                echo 'No jobs found matching your search. ';
                echo '<a href="view.php">Click here to see all jobs.</a>';
                echo '</div>';
            }
            ?>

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

<?php
mysqli_close($conn);
?>