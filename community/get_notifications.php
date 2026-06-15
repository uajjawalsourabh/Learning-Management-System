<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$notifStmt = $pdo->prepare("SELECT nr.id as recipient_id, nr.is_read, n.title, n.message, n.icon, n.action_url, n.created_at FROM notification_recipients nr JOIN notifications n ON nr.notification_id = n.id WHERE nr.user_id = ? ORDER BY n.created_at DESC LIMIT 10");
$notifStmt->execute([$_SESSION['user_id']]);
$notifications = $notifStmt->fetchAll();

echo json_encode(['success' => true, 'notifications' => $notifications]);