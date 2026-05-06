<?php
// Include the database configuration and start the session
include 'config.php';  // Connect to the database (config.php file contains connection settings)
session_start();  // Start a new session or resume the current one

// SQL query to select all data from the 'lost_cats' table
$sql = "SELECT * FROM lost_cats";
$result = $conn->query($sql);  // Execute the query and store the result
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">  <!-- Set the language to Arabic and text direction to RTL -->

<head>
    <meta charset="UTF-8">  <!-- Set character encoding to UTF-8 for Arabic support -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  <!-- Make the page responsive on all devices -->
    <title>إنقاذ لمساعدة القطط</title>  <!-- Set the title of the page -->
    <!-- Link to CSS files -->
    <link rel="stylesheet" href="main.css">  <!-- General page styles -->
    <link rel="stylesheet" href="lost_cat.css">  <!-- Styles specific to the lost cat page -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">  <!-- Font Awesome icons -->
</head>

<body>
    <!-- Header Section -->
    <header>
        <div class="logo">إنقاذ لمساعدة القطط</div>  <!-- Logo of the website -->
    </header>

    <!-- Sidebar Section -->
    <aside class="sidebar">
        <ul>
            <!-- Sidebar navigation links -->
            <li><a href="main.php"><i class="fas fa-home"></i> الرئيسية</a></li>  <!-- Link to the home page -->
            <li><a href="adopt.php"><i class="fas fa-paw"></i> تبني</a></li>  <!-- Link to the adoption page -->
            <li><a href="lost_cat.php"><i class="fas fa-map-marker"></i> قطط مفقودة</a></li>  <!-- Link to the lost cats page -->
            <li><a href="donate.php"><i class="fas fa-hand-holding-heart"></i> تبرع</a></li>  <!-- Link to the donate page -->
            <li><a href="add_cat.php"><i class="fas fa-plus"></i> إضافة إعلان</a></li>  <!-- Link to add a new lost cat ad -->
            <li><a href="login.php" ><i class="fas fa-user-circle"></i>تسجيل الدخول</a> </li>  <!-- Link to login page -->
        </ul>
    </aside>

    <!-- Page Heading -->
    <h1>عرض القطط المفقودة</h1>

    <!-- Check if there are any lost cats in the database -->
    <?php if ($result->num_rows > 0): ?>
        <!-- If there are lost cats, display them in a grid -->
        <div class="cats-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <!-- Loop through each lost cat and display its information in a card -->
                <div class="cat-card org-card">
                    <!-- Display the cat's image -->
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>"> 
                    <!-- Display the cat's name -->
                    <h3>اسم القط: <?= $row['name'] ?></h3>
                    <!-- Display the owner's contact information with a link to contact -->
                    <p><strong>رقم المالك:</strong> <a href="contact.php?owner_contact=<?= urlencode($row['contact_info']) ?>"><?= $row['contact_info'] ?></a></p>
                    <!-- Display the last seen location of the cat -->
                    <p><strong>آخر مكان تم فيه رؤية القط:</strong> <?= $row['location'] ?></p>
                    <!-- Display the description of the cat -->
                    <p><strong>وصف القط:</strong> <?= $row['description'] ?></p>
                    <!-- Display the last seen date of the cat -->
                    <p><strong>تاريخ الإبلاغ:</strong> <?= $row['last_seen'] ?></p>
                    <!-- Display the current status of the cat -->
                    <p><strong>الحالة:</strong> <?= $row['status'] ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <!-- If no lost cats are found, display a message -->
        <p>لا توجد قطط مفقودة حالياً.</p>
    <?php endif; ?>

</body>
</html>
