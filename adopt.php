<?php
include 'config.php';  // Include database configuration file
session_start();  // Start a new session or resume the existing session

// Capture filter values from URL parameters (location and gender)
$selected_location = $_GET['location'] ?? '';  // If 'location' parameter exists, use it; otherwise, set to empty
$selected_gender = $_GET['gender'] ?? '';  // If 'gender' parameter exists, use it; otherwise, set to empty

// Prepare SQL query with placeholders for filtering cats based on location and gender
$sql = "SELECT * FROM adoption_cats WHERE (location = ? OR ? = '') AND (gender = ? OR ? = '') AND status = 'متاح'";
// Prepare the SQL query to prevent SQL injection
$stmt = $conn->prepare($sql);
// Bind the parameters to the SQL query. The 'ssss' indicates four string parameters.
$stmt->bind_param('ssss', $selected_location, $selected_location, $selected_gender, $selected_gender);
// Execute the query
$stmt->execute();
// Get the result of the query
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنقاذ لمساعدة القطط</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="adopt.css">  <!-- Link to the adoption-specific CSS file -->
</head>
<body>
    <header>
        <nav>
            <div class="logo">إنقاذ لمساعدة القطط</div>
            <div class="menu-icons"></div>
        </nav>
    </header>

    <aside class="sidebar">
       <ul>
           <li><a href="main.php"><i class="fas fa-home"></i> الرئيسية</a></li>
           <li><a href="adopt.php"><i class="fas fa-paw"></i> تبني</a></li>
           <li><a href="lost_cat.php"><i class="fas fa-map-marker"></i> قطط مفقودة</a></li>
           <li><a href="donate.php"><i class="fas fa-hand-holding-heart"></i> تبرع</a></li> 
           <li><a href="add_cat.php"><i class="fas fa-add"></i> إضافة إعلان</a></li>
           <li><a href="login.php" ><i class="fas fa-user-circle"></i>تسجيل الدخول</a> </li>

       </ul>
    </aside>

    <main>
        <section class="adoption-section">
            <h2>تبني</h2>
            
            <div class="filter-container">
                <h3>تصفية القطط</h3>
                <form method="GET" action="">
                    <!-- Location filter -->
                    <div style="margin-bottom: 10px;">
                        <label for="location">الموقع:</label>
                        <select name="location" id="location">
                            <option value="">اختر الموقع</option> <!-- Default option to select location -->
                            <option value="القصيم" <?= $selected_location == 'القصيم' ? 'selected' : '' ?>>القصيم</option>
                            <option value="الرياض" <?= $selected_location == 'الرياض' ? 'selected' : '' ?>>الرياض</option>
                            <option value="جده" <?= $selected_location == 'جده' ? 'selected' : '' ?>>جده</option>
                            <option value="الشرقية" <?= $selected_location == 'الشرقية' ? 'selected' : '' ?>>الشرقية</option>

                        </select>
                    </div>

                    <!-- فلتر الجنس -->
                    <div style="margin-bottom: 10px;">
                        <label for="gender">الجنس:</label>
                        <select name="gender" id="gender">
                            <option value="">اختر الجنس</option> <!-- Default option to select gender -->
                            <option value="ذكر" <?= $selected_gender == 'ذكر' ? 'selected' : '' ?>>ذكر</option>
                            <option value="أنثى" <?= $selected_gender == 'أنثى' ? 'selected' : '' ?>>أنثى</option>
                        </select>
                    </div>

                    <button type="submit">تصفية</button> 
                </form>
            </div>

            <div class="cats-carousel">
                <?php
                // Check if there are any matching results
                if ($result->num_rows > 0) {
                 // Loop through the result set and display each cat's details
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="cat-card">';
                        echo '<img src="' . htmlspecialchars($row["image_url"]) . '" alt="' . htmlspecialchars($row["name"]) . '">';
                        echo '<h3>' . htmlspecialchars($row["name"]) . '</h3>';
                        echo '<p><strong>العمر:</strong> ' . ($row["age"] !== null ? htmlspecialchars($row["age"]) . ' سنة' : 'غير محدد') . '</p>';
                        echo '<p><strong>الجنس:</strong> ' . ($row["gender"] !== null ? htmlspecialchars($row["gender"]) : 'غير محدد') . '</p>';
                        echo '<p><strong>السلالة:</strong> ' . ($row["breed"] !== null ? htmlspecialchars($row["breed"]) : 'غير محددة') . '</p>';
                        echo '<p><strong>الموقع:</strong> ' . ($row["location"] !== null ? htmlspecialchars($row['location']) : 'لا يوجد موقع') . '</p>';
                        echo '<p><strong>الحالة:</strong> ' . htmlspecialchars($row["status"]) . '</p>';
                        
                        // Check if the cat is available for adoption
                        if ($row["status"] == 'متاح') {
                            echo '<form action="adoptform.php" method="GET">';
                            echo '<input type="hidden" name="id" value="' . htmlspecialchars($row["id"]) . '">';
                            echo '<button type="submit" class="adopt-button">تبني</button>';
                            echo '</form>';
                        } else {
                        // If not available, show a message indicating the cat has already been adopted
                            echo '<p>هذه القطة تم تبنيها بالفعل.</p>';
                        }
                        echo '</div>';
                    }
                } else {
                  // If no matching results, display a message
                    echo '<p>عذراً، لم يتم العثور على قطط مطابقة للمعايير المحددة.</p>';
                }
                ?>
            </div>
        </section>
    </main>

    <script src="main.js"></script>
</body>
</html>
