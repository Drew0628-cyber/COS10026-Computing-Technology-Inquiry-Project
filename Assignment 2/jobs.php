<!doctype html>
<html lang="en">
<head>
    <?php include_once "header.inc"; ?>
    <title>Jobs | Steve IT Company</title>
</head>
<body id="jobsPage"> 
    <header class="index-nav">
        <a href="index.php"> <img src="images/Monkey2.0.png" alt="index logo" class="logo"></a>
        <h1 id="h1">Steve IT Company</h1>
        <?php
            $page = "jobsPage";
            include_once "menu.inc";
        ?>
    </header>

    <section id="banner-image">
        <h1>Jobs Vacancies</h1>
    </section>

    <aside>
        <h2 class="asidehead">Finding a new job? Look Here!</h2>
        <nav class="jobsnav">
            <h3>Job List</h3>
            <ul>
                <?php
                    // Database connection
                    require_once 'settings.php';

                    // Create connection
                    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
                    // Check connection
                    if (!$conn) {
                        die("Connection failed: " . mysqli_connect_error());
                    }

                    // Query to fetch database
                    $sql = "SELECT JobTitle, JobReferenceNumber FROM job_description";
                    $result = mysqli_query($conn, $sql);

                    // Output each job as a list item
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo '<li><a href="#' . $row['JobReferenceNumber'] . '">' . $row['JobTitle'] . '</a></li><hr>';
                        }
                    } else {
                        echo "No jobs found";
                    }

                    // Close connection
                    mysqli_close($conn);
                ?>
            </ul>
        </nav>

        <h4 class="asidecontenthead">Tips for you to get into a new job</h4>
        <section class="asidecontent">
            <ul>
                <li>Network on LinkedIn and attend industry events.</li><br>
                <li>Reach out directly to companies you're interested in.</li><br>
                <li>Practice and prepare thoroughly for interviews.</li><br>
                <li>Stay persistent and patient throughout the job search process.</li>
            </ul>
        </section>
        <br>
        <br>
        <h4 class="asidecontenthead">Motto</h4>
        <section class="asidecontent">
            <ul>
                <li>"Do it with passion or not at all."</li><br>
                <li>"Hard work beats talent when talent doesn't work hard."</li><br>
                <li>"The only way to do great work is to love what you do."</li><br>
                <li>"Empowering Tomorrow, One Byte at a Time"</li><br>
                <li>"Connecting Innovation, Powering Progress."</li>
            </ul>
        </section>
    </aside>

    <article class="job-article">
        <?php
            // Create connection
            require_once 'settings.php';
            $conn = @mysqli_connect($host, $user, $pwd, $sql_db);

            // Check connection
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

             // Query to fetch detailed job information
            $sql = "SELECT * FROM job_description";
            $result = mysqli_query($conn, $sql);

            // Generate job sections dynamically
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo '<section class="jobsection1">';
                    echo '<h2 id="' . $row['JobReferenceNumber'] . '">' . $row['JobTitle'] . '</h2>';
                    echo '<h3 class="refcode"> REF: ' . $row['JobReferenceNumber'] . '</h3>';
                    echo '<h3>Position Title</h3>';
                    echo '<p>' . $row['PositionTitle'] . '</p>';
                    echo '<h3>Position Type</h3>';
                    echo '<p>' . $row['PositionType'] . '</p>';
                    echo '<h3>Salary Range</h3>';
                    echo '<p>' . $row['SalaryRange'] . '</p>';
                    echo '<h3>Responsibilities</h3>';
                    echo '<ul>';
                    $responsibilities = explode("\n", $row['Responsibilities']);
                    foreach ($responsibilities as $responsibility) {
                        echo '<li>' . htmlspecialchars($responsibility) . '</li>';
                    }
                    echo '</ul>';
					echo '<h3>Requirements</h3>';
                    echo '<p>' . $row['Requirements'] . '</p>';
					
                    // Displaying Essential requirements
                    if (!empty($row['Essential'])) {
                        echo '<h4>Essential:</h4>';
                        echo '<ul>';
                        $essential_items = explode("\n", $row['Essential']);
                        foreach ($essential_items as $item) {
                            echo '<li>' . htmlspecialchars($item) . '</li>';
                        }
                        echo '</ul>';
                    }

                    // Displaying Preferable requirements
                    if (!empty($row['Preferable'])) {
                        echo '<h4>Preferable:</h4>';
                        echo '<ul>';
                        $preferable_items = explode("\n", $row['Preferable']);
                        foreach ($preferable_items as $item) {
                            echo '<li>' . htmlspecialchars($item) . '</li>';
                        }
                        echo '</ul>';
                    }

                    echo '<h3>Job Description</h3>';
                    echo '<p>' . nl2br($row['Description']) . '</p>'; 

                    echo '<a href="apply.php" class="applybox"> Apply Now </a>'; // Apply button
                    echo '</section>';
                }
            } else {
                echo "No jobs found";
            }

            // Close connection
            mysqli_close($conn);
        ?>
    </article>

    <?php include_once "footer.inc"; ?>
</body>
</html>
