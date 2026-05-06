<?php
include 'config.php';
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $cat_id = $_GET['id'];
    $sql = "DELETE FROM adoption_cats WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cat_id);
    if ($stmt->execute()) {
        $message = "تم حذف القط بنجاح!";
    } else {
        $message = "حدث خطأ أثناء حذف القط.";
    }
}

$sql = "SELECT * FROM adoption_cats";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة القطط</title>
    <link rel="stylesheet" href="mange.css">
</head>
<body>
    <h1>إدارة القطط</h1>
    <a href="main.php" class="homepage"><h3>الرئيسية</h3></a>

    <!-- رسالة النجاح أو الفشل -->
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>


    <!-- عرض القطط المضافة من قبل الجميع -->
    <h2>القطط المضافة</h2>
    <table>
        <thead>
            <tr>
                <th>اسم القط</th>
                <th>العمر</th>
                <th>الجنس</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($cat = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td><?= htmlspecialchars($cat['age']) ?></td>
                    <td><?= htmlspecialchars($cat['gender']) ?></td>
                    <td>
                        <a href="?action=delete&id=<?= $cat['id'] ?>" onclick="return confirm('هل أنت متأكد من حذف هذا القط؟')">حذف</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>