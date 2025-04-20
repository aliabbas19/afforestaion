<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: signup.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$campaign_id = $_POST['campaign_id'] ?? null;

if (!$campaign_id) {
    $_SESSION['register_message'] = "طلب غير صالح.";
    header('Location: currentcampaign.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM volunteers WHERE user_id = ? AND campaign_id = ?");
$stmt->execute([$user_id, $campaign_id]);

if ($stmt->rowCount() > 0) {
    $_SESSION['register_message'] = "أنت مسجّل بالفعل في هذه الحملة.";
    $_SESSION['register_campaign_id'] = $campaign_id;
} else {
    $insertStmt = $conn->prepare("INSERT INTO volunteers (user_id, campaign_id, joined_at) VALUES (?, ?, NOW())");
    if ($insertStmt->execute([$user_id, $campaign_id])) {
        $_SESSION['register_message'] = "تم تسجيلك في الحملة بنجاح.";
        $_SESSION['register_campaign_id'] = $campaign_id;
    } else {
        $_SESSION['register_message'] = "حدث خطأ أثناء التسجيل.";
        $_SESSION['register_campaign_id'] = $campaign_id;
    }
}

header('Location: currentcampaign.php');
exit;
