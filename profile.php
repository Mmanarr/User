<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

checkLogin();
$user = getLoggedInUser();

$success = '';
$error = '';

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$u_data = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    if ($stmt->execute([$name, $phone, $address, $user['id']])) {
        $success = "تم تحديث البيانات بنجاح!";
        $_SESSION['user_name'] = $name;
        $u_data['name'] = $name;
        $u_data['phone'] = $phone;
        $u_data['address'] = $address;
    } else {
        $error = "حدث خطأ أثناء التحديث.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ملفي الشخصي - يداً بيد</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <?php include '../includes/header.php'; ?>
    <div style="max-width: 500px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 20px; border: 2px solid var(--dark-green);">
        <h2 style="text-align: center; margin-bottom: 25px;">تعديل الملف الشخصي</h2>
        <?php if ($success): ?><div style="color: green; text-align: center; margin-bottom: 15px;"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $error; ?></div><?php endif; ?>
        <form action="profile.php" method="POST">
            <div class="input-box"><i class="fa fa-user"></i><input type="text" name="name" value="<?php echo htmlspecialchars($u_data['name']); ?>" required placeholder="الاسم الكامل"></div>
            <div class="input-box"><i class="fa fa-envelope"></i><input type="email" value="<?php echo htmlspecialchars($u_data['email']); ?>" disabled style="background: #f9f9f9;"></div>
            <div class="input-box"><i class="fa fa-phone"></i><input type="text" name="phone" value="<?php echo htmlspecialchars($u_data['phone']); ?>" placeholder="رقم الهاتف" required></div>
            <div class="input-box"><i class="fa fa-map-marker-alt"></i><textarea name="address" placeholder="العنوان بالتفصيل..." required><?php echo htmlspecialchars($u_data['address']); ?></textarea></div>
            <button type="submit" class="submit-btn">حفظ التغييرات</button>
        </form>
    </div>
</div>
</body>
</html>
