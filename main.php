<?php
// Connect to the database and start the session
include 'config.php';  // Includes the database connection settings
session_start();  // Starts a new session or resumes the existing one
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">  <!-- Set the page direction to right-to-left and language to Arabic -->

<head>
    <meta charset="UTF-8">  <!-- Defines the character encoding to support Arabic characters -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  <!-- Ensures the page is responsive on different devices -->
    <title>إنقاذ لمساعدة القطط</title>  <!-- Title of the page displayed on the browser tab -->
    <!-- Linking CSS stylesheets for design and Font Awesome for icons -->
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">  <!-- Includes Font Awesome icons -->
</head>

<body>
    <!-- Header Section -->
    <header>
        <div class="logo">إنقاذ لمساعدة القطط</div>  <!-- Logo for the website -->
    </header>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <ul>
            <li><a href="main.php"><i class="fas fa-home"></i> الرئيسية</a></li>  <!-- Main page link with a home icon -->
            <li><a href="adopt.php"><i class="fas fa-paw"></i> تبني</a></li>  <!-- Adoption page link with a paw icon -->
            <li><a href="lost_cat.php"><i class="fas fa-map-marker"></i> قطط مفقودة</a></li>  <!-- Lost cats page link with a location pin icon -->
            <li><a href="donate.php"><i class="fas fa-hand-holding-heart"></i> تبرع</a></li>  <!-- Donation page link with a heart icon -->
            <li><a href="add_cat.php"><i class="fas fa-plus"></i> إضافة إعلان</a></li>  <!-- Add cat ad page link with a plus icon -->
            <li><a href="login.php"><i class="fas fa-user-circle"></i> تسجيل الدخول</a></li>  <!-- Login page link with a user icon -->
        </ul>
    </aside>

    <!-- Main Content Section -->
    <main>
        <!-- Adoption Section -->
        <section class="adoption-section">
            <h2>تبني</h2>  <!-- Heading for the adoption section -->
            <div class="cats-carousel">  <!-- Carousel for displaying adoption cats -->
                <?php
                // Query to get all adoption cats from the database
                $sql = "SELECT * FROM adoption_cats";  // SQL query to fetch data
                $result = $conn->query($sql);  // Execute the query

                if ($result->num_rows > 0) {  // If there are results
                    while ($row = $result->fetch_assoc()) {  // Loop through the results
                        echo '<div class="cat-card">';  // Start a div for each cat
                        echo '<img src="' . $row["image_url"] . '" alt="' . $row["name"] . '">';  // Display cat image
                        echo '<h3>' . $row["name"] . '</h3>';  // Display cat name
                        echo '</div>';  // Close the cat card div
                    }
                }
                ?>
                <!-- Next button to navigate the carousel -->
                <a href="adopt.php" class="carousel-nav next">→</a>
            </div>
        </section>

        <!-- Lost Cats Section -->
        <section class="lost-cats-section">
            <h2>قطط مفقودة</h2>  <!-- Heading for the lost cats section -->
            <div class="cats-grid">  <!-- Grid for displaying lost cats -->
                <?php
                // Query to get all lost cats from the database
                $sql = "SELECT * FROM lost_cats";  // SQL query to fetch data
                $result = $conn->query($sql);  // Execute the query

                if ($result->num_rows > 0) {  // If there are results
                    while ($row = $result->fetch_assoc()) {  // Loop through the results
                        echo '<div class="cat-card">';  // Start a div for each lost cat
                        echo '<img src="' . $row["image_url"] . '" alt="' . $row["name"] . '">';  // Display cat image
                        echo '<h3>' . $row["name"] . '</h3>';  // Display cat name
                        echo '<p>' . $row["location"] . '</p>';  // Display cat location
                        echo '</div>';  // Close the lost cat card div
                    }
                }
                ?>
                <!-- Next button to navigate the lost cats page -->
                <a href="lost_cat.php" class="carousel-nav next">→</a>
            </div>
        </section>

        <!-- Donations Section -->
        <section class="donations-section">
            <h2>تبرع لجمعيات القطط</h2>  <!-- Heading for the donations section -->
            <div class="organizations-grid">  <!-- Grid for displaying donation organizations -->
                <!-- Next button to navigate the donation page -->
                <a href="donate.php" class="carousel-nav next">→</a>
            </div>
        </section>
    </main>

</body>
</html>
