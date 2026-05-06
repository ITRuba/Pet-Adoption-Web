<?php
include 'config.php';
session_start();

// التحقق من أن المعرف موجود في الرابط
if (isset($_GET['id'])) {
    $cat_id = $_GET['id'];
    
    // جلب بيانات القطة بناءً على id
    $sql = "SELECT * FROM adoption_cats WHERE id = " . intval($cat_id); // Using intval for security
    $result = $conn->query($sql);

    // التأكد من أن هناك نتائج
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "لا توجد بيانات لهذه القطة.";
        exit;
    }
} else {
    echo "لم يتم تحديد القطة.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استمارة التبني - <?= htmlspecialchars($row['name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="adoptform.css">
    <link rel="stylesheet" href="main.css">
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

    <div class="content">
        <h1>استمارة التبني للقطة <?= htmlspecialchars($row['name']) ?></h1>

        <div id="cat-details">
            <h2>تفاصيل القطة</h2>
            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="cat-image">
            <p>اسم القطة: <?= htmlspecialchars($row['name']) ?></p>
            <p>العمر: <?= htmlspecialchars($row['age']) ?> <?= $row['age'] > 12 ? 'شهرًا' : 'أشهر' ?></p>
            <p>الموقع: <?= htmlspecialchars($row['location']) ?></p>
        </div>

        <form action="main.php" method="POST">
            <input type="hidden" name="cat_id" value="<?= htmlspecialchars($cat_id) ?>">
            
            <h3>معلومات المتبني</h3>
            
            <label for="full_name">الاسم الكامل:</label>
            <input type="text" id="full_name" name="full_name" required>
            
            <label for="email">البريد الإلكتروني:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="phone">رقم الهاتف:</label>
            <input type="tel" id="phone" name="phone" required>
            
            <label for="address">عنوان السكن:</label>
            <input type="text" id="address" name="address" required>
            
            <h3>معلومات حول التبني</h3>
            
            <label for="adoption_reason">سبب التبني:</label>
            <textarea id="adoption_reason" name="adoption_reason" required></textarea>
            <label for="experience_with_pets">هل لديك خبرة مع الحيوانات الأليفة؟</label>
            <div class="radio-buttons">
                 <label for="experience_yes">نعم</label>
                 <input type="radio" id="experience_yes" name="experience_with_pets" value="yes">
 
                 <label for="experience_no">لا</label>
                 <input type="radio" id="experience_no" name="experience_with_pets" value="no">
            </div>

                <label for="other_pets">هل لديك حيوانات أليفة أخرى؟</label>
            <div class="radio-buttons">
                 <label for="other_pets_yes">نعم</label>
                 <input type="radio" id="other_pets_yes" name="other_pets" value="yes">

                 <label for="other_pets_no">لا</label>
                <input type="radio" id="other_pets_no" name="other_pets" value="no">
            </div>

                 <label for="home_space">هل لديك مساحة مناسبة في المنزل؟</label>
            <div class="radio-buttons">
                 <label for="home_space_yes">نعم</label>
                 <input type="radio" id="home_space_yes" name="home_space" value="yes">

               <label for="home_space_no">لا</label>
               <input type="radio" id="home_space_no" name="home_space" value="no">
            </div>

            
            <h3>معلومات إضافية</h3>
            
            <label for="care_plan">كيف تخطط للاعتناء بالقطة؟</label>
            <textarea id="care_plan" name="care_plan" required></textarea>
            
            <label for="indoor_or_outdoor">هل ستكون القطة في الداخل أم في الخارج؟</label>
            <select id="indoor_or_outdoor" name="indoor_or_outdoor" required>
                <option value="indoor">داخل المنزل</option>
                <option value="outdoor">خارج المنزل</option>
            </select>
            
            <div class="checkbox-container">
                <label for="responsibility_confirm">أنا مستعد لتحمل المسؤولية الكاملة للعناية بالقطة</label>
                <input type="checkbox" id="responsibility_confirm" name="responsibility_confirm" required>
            </div>

            <div class="checkbox-container">
                <label for="terms_and_conditions">أوافق على شروط التبني</label>
                <input type="checkbox" id="terms_and_conditions" name="terms_and_conditions" required>
            </div>
            
            <button type="submit">إرسال طلب التبني</button>
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>