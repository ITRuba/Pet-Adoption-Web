<?php
session_start();

if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}

include 'config.php';

// إعدادات عرض الأخطاء
if ($_SERVER['SERVER_NAME'] === 'localhost') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

function validatePassword($password) {
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

// معالجة الطلبات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] > 3) {
            if (time() - $_SESSION['last_attempt'] < 900) {
                $error_message = "لقد تجاوزت عدد المحاولات المسموح. يرجى المحاولة بعد 15 دقيقة.";
                exit;
            }
            $_SESSION['login_attempts'] = 0;
        }

        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {
                    $_SESSION['email'] = $email;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['login_attempts'] = 0;

                    // سجل فحص البريد الإلكتروني
                    error_log("Login successful for: " . $email);

                    // فحص ما إذا كان البريد الإلكتروني يحتوي على "admin"
                    if (stripos($email, 'admin') !== false) {
                        error_log("Redirecting to manage.php for admin.");
                        header("Location: mange.php");
                        exit(); // إيقاف تنفيذ الكود بعد التوجيه
                    } else {
                        error_log("Redirecting to add_cat.php for regular user.");
                        header("Location: add_cat.php");
                        exit(); // إيقاف تنفيذ الكود بعد التوجيه
                    }
                } else {
                    $_SESSION['login_attempts'] = isset($_SESSION['login_attempts']) ? $_SESSION['login_attempts'] + 1 : 1;
                    $_SESSION['last_attempt'] = time();
                    $error_message = "كلمة المرور غير صحيحة.";
                }
            } else {
                $error_message = "البريد الإلكتروني غير موجود.";
            }
        } else {
            $error_message = "البريد الإلكتروني غير صالح.";
        }
    }
    // تعديل جزء التسجيل في الكود
    elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (!validatePassword($password)) {
            $error_message = "كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل، حرف كبير، حرف صغير، ورقم.";
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) && $password === $confirm_password) {
            // التحقق من وجود البريد الإلكتروني
            $check_email = "SELECT COUNT(*) as count FROM users WHERE email = ?";
            $stmt = $conn->prepare($check_email);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $count = $result->fetch_assoc()['count'];

            if ($count > 0) {
                $error_message = "هذا البريد الإلكتروني مسجل مسبقاً";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                // تعديل الاستعلام ليتناسب مع هيكل جدول users الحالي
                $sql = "INSERT INTO users (email, password, created_at) VALUES (?, ?, NOW())";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $email, $hashed_password);

                if ($stmt->execute()) {
                    $success_message = "تم تسجيل الحساب بنجاح. يمكنك تسجيل الدخول الآن.";
                } else {
                    $error_message = "حدث خطأ أثناء إنشاء الحساب.";
                }
            }
        } else {
            $error_message = "تأكد من صحة البريد الإلكتروني وتطابق كلمات المرور.";
        }
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول أو إنشاء حساب</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hidden { display: none; }
        .error { color: red; margin: 10px 0; }
        .success { color: green; margin: 10px 0; }

        @media screen and (max-width: 768px) {
            .content {
                padding: 20px;
                margin: 10px;
            }
            
            form {
                width: 100%;
                max-width: 400px;
            }
            
            .sidebar {
                width: 100%;
                position: relative;
            }
        }

        .password-requirements {
            font-size: 0.8em;
            color: #666;
            margin: 5px 0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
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
            <li><a href="add_cat.php"><i class="fas fa-add"></i> إضافة إعلان</a></li>
            <li><a href="login.php"><i class="fas fa-user-circle"></i> تسجيل الدخول</a></li>
        </ul>
    </aside>

    <div class="content">
        <?php if (isset($error_message)) : ?>
            <p class="error"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>

        <?php if (isset($success_message)) : ?>
            <p class="success"><?= htmlspecialchars($success_message) ?></p>
        <?php endif; ?>

        <form id="loginForm" action="login.php" method="POST">
            <h1>تسجيل الدخول</h1>
            <div class="form-group">
                <label for="login-email">البريد الإلكتروني:</label>
                <input type="email" id="login-email" name="email" placeholder="Username@gmail.com" required>
            </div>

            <div class="form-group">
                <label for="login-password">كلمة المرور:</label>
                <input type="password" id="login-password" name="password" placeholder="············" required>
            </div>

            <input type="hidden" name="action" value="login">
            <button type="submit">تسجيل الدخول</button>
            <p>ليس لديك حساب؟ <a href="#" onclick="toggleForms()">إنشاء حساب جديد</a></p>
        </form>

        <form id="registerForm" class="hidden" action="login.php" method="POST">
            <h1>إنشاء حساب جديد</h1>
            
            <div class="form-group">
                <label for="register-email">البريد الإلكتروني:</label>
                <input type="email" id="register-email" name="email" placeholder="Username@gmail.com" required>
            </div>

            <div class="form-group">
                <label for="register-password">كلمة المرور:</label>
                <input type="password" id="register-password" name="password" placeholder="············" required>
                <p class="password-requirements">
                    كلمة المرور يجب أن تحتوي على:
                    <br>- 8 أحرف على الأقل
                    <br>- حرف كبير واحد على الأقل
                    <br>- حرف صغير واحد على الأقل
                    <br>- رقم واحد على الأقل
                </p>
            </div>

            <div class="form-group">
                <label for="register-confirm-password">تأكيد كلمة المرور:</label>
                <input type="password" id="register-confirm-password" name="confirm_password" placeholder="············" required>
            </div>

            <input type="hidden" name="action" value="register">
            <button type="submit">إنشاء حساب</button>
            <p>لديك حساب؟ <a href="#" onclick="toggleForms()">تسجيل الدخول</a></p>
        </form>
    </div>

    <script>
        function toggleForms() {
            document.getElementById('loginForm').classList.toggle('hidden');
            document.getElementById('registerForm').classList.toggle('hidden');
        }
    </script>
</body>
</html>
