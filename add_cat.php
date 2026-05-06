<?php
include 'config.php';
// التحقق من إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات المشتركة
    $cat_type = $_POST['cat_type'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    // تحديد مجلد الصورة بناءً على نوع القط
    if ($cat_type == 'adoption') {
        $target_dir = "uploads/images/cats/";
    } else if ($cat_type == 'lost') {
        $target_dir = "uploads/images/lost/";
    }

    // التأكد من وجود المجلد، وإذا لم يكن موجودًا نقوم بإنشائه
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // إعداد اسم الملف وتحديد المسار الكامل
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // التحقق من أن الملف صورة حقيقية
    if(isset($_FILES["image"])) {
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            echo "الملف ليس صورة.";
            $uploadOk = 0;
        }
    }
    
    // رفع الصورة إذا كان كل شيء على ما يرام
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
            
            if ($cat_type == 'adoption') {
                // إدخال بيانات القط للتبني
                $age = $_POST['age'];
                $gender = $_POST['gender'];
                $breed = $_POST['breed'];
                $location = $_POST['adoption_location'];
                
                $sql = "INSERT INTO adoption_cats (name, age, gender, breed, location, description, image_url) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sisssss", $name, $age, $gender, $breed, $location, $description, $image_path);
                
            } else if ($cat_type == 'lost') {
                // إدخال بيانات القط المفقود
                $lost_location = $_POST['lost_location'];
                $last_seen = $_POST['last_seen'];
                $contact_info = $_POST['contact_info'];
                
                $sql = "INSERT INTO lost_cats (name, location, last_seen, contact_info, description, image_url) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssss", $name, $lost_location, $last_seen, $contact_info, $description, $image_path);
            }
            
            if ($stmt->execute()) {
                echo "<script>alert('تمت إضافة القط بنجاح');</script>";
                // إعادة التوجيه بناءً على نوع الإضافة
                if ($cat_type == 'adoption') {
                    echo "<script>window.location.href = 'adopt.php';</script>";
                } else {
                    echo "<script>window.location.href = 'lost_cat.php';</script>";
                }
            } else {
                echo "حدث خطأ أثناء إضافة القط: " . $stmt->error;
            }
            
            $stmt->close();
        } else {
            echo "عذراً، حدث خطأ أثناء رفع الصورة.";
        }
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة قط جديد</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="add_cat.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">إنقاذ لمساعدة القطط</div>
        </nav>
    </header>

    <aside class="sidebar">
        <ul>
            <li><a href="main.php"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="adopt.php"><i class="fas fa-paw"></i> تبني</a></li>
            <li><a href="lost_cat.php"><i class="fas fa-map-marker"></i> قطط مفقودة</a></li>
            <li><a href="donate.php"><i class="fas fa-hand-holding-heart"></i> تبرع</a></li>
            <li><a href="add_cat.php"><i class="fas fa-plus"></i> اضافة اعلان</a></li>
            <li><a href="login.php"><i class="fas fa-user-circle"></i> تسجيل الدخول</a></li>
        </ul>
    </aside>

    <div class="add-cat-form">
        <h2>إضافة قط جديد</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="cat_type">نوع الإضافة:</label>
                <select name="cat_type" id="cat_type" required>
                    <option value="">اختر النوع</option>
                    <option value="adoption">للتبني</option>
                    <option value="lost">مفقود</option>
                </select>
            </div>

            <div id="mainForm">
                <div class="form-group">
                    <label for="name">اسم القط:</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div id="adoptionFields" style="display: none;">
                    <div class="form-group">
                        <label for="age">العمر (بالسنوات):</label>
                        <input type="number" id="age" name="age" min="0">
                    </div>

                    <div class="form-group">
                        <label for="gender">الجنس:</label>
                        <select name="gender" id="gender">
                            <option value="ذكر">ذكر</option>
                            <option value="أنثى">أنثى</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="breed">الفصيلة:</label>
                        <input type="text" id="breed" name="breed">
                    </div>

                    <div class="form-group">
                        <label for="adoption_location">الموقع:</label>
                        <input type="text" id="adoption_location" name="adoption_location">
                    </div>
                </div>

                <div id="lostFields" style="display: none;">
                    <div class="form-group">
                        <label for="lost_location">الموقع:</label>
                        <input type="text" id="lost_location" name="lost_location">
                    </div>

                    <div class="form-group">
                        <label for="last_seen">تاريخ ووقت الاختفاء:</label>
                        <input type="datetime-local" id="last_seen" name="last_seen">
                    </div>

                    <div class="form-group">
                        <label for="contact_info">معلومات التواصل:</label>
                        <input type="text" id="contact_info" name="contact_info">
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">وصف القط:</label>
                    <textarea id="description" name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="image">صورة القط:</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>

                <button type="submit" class="submit-btn">إضافة القط</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('cat_type').addEventListener('change', function() {
            const mainForm = document.getElementById('mainForm');
            const adoptionFields = document.getElementById('adoptionFields');
            const lostFields = document.getElementById('lostFields');
            
            if (this.value === '') {
                mainForm.style.display = 'none';
            } else {
                mainForm.style.display = 'block';
                
                if (this.value === 'adoption') {
                    adoptionFields.style.display = 'block';
                    lostFields.style.display = 'none';
                } else if (this.value === 'lost') {
                    adoptionFields.style.display = 'none';
                    lostFields.style.display = 'block';
                }
            }
        });
    </script>
</body>
</html>
