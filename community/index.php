<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

// Mark all as read if requested via GET query
if (isset($_GET['mark_all'])) {
    $pdo->prepare("UPDATE notification_recipients SET is_read = 1 WHERE user_id = ? AND is_read = 0")->execute([$_SESSION['user_id']]);
    redirect('/notifications/index.php');
}

// Pagination Configuration
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$countQuery = "SELECT COUNT(nr.id) FROM notification_recipients nr WHERE nr.user_id = ?";
$countStmt = $pdo->prepare($countQuery);
$countStmt->execute([$_SESSION['user_id']]);
$totalNotifs = $countStmt->fetchColumn();
$totalPages = ceil($totalNotifs / $limit);

$query = "SELECT nr.id as recipient_id, nr.is_read, n.title, n.message, n.icon, n.action_url, n.created_at 
          FROM notification_recipients nr 
          JOIN notifications n ON nr.notification_id = n.id 
          WHERE nr.user_id = ? 
          ORDER BY n.created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Notification History</h3>
        <a href="?mark_all=1" class="btn btn-outline-primary btn-sm d-flex align-items-center">
            <i data-lucide="check-square" class="me-2" style="width: 16px;"></i> Mark All as Read
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="list-group list-group-flush">
            <?php foreach ($notifications as $notif): ?>
                <a href="<?= $notif['action_url'] ? htmlspecialchars($notif['action_url']) : '#' ?>" class="list-group-item list-group-item-action p-4 <?= !$notif['is_read'] ? 'bg-primary bg-opacity-10' : '' ?>" onclick="markRead(event, <?= $notif['recipient_id'] ?>, '<?= htmlspecialchars($notif['action_url'] ?? '') ?>')">
                    <div class="d-flex align-items-start">
                        <div class="bg-white rounded-circle p-3 shadow-sm border me-4">
                            <i data-lucide="<?= htmlspecialchars($notif['icon']) ?>" class="text-primary" style="width:24px; height:24px;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($notif['title']) ?></h6>
                                <small class="text-muted"><?= timeElapsedString($notif['created_at']) ?></small>
                            </div>
                            <p class="text-muted mb-0"><?= htmlspecialchars($notif['message']) ?></p>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
            <?php if(empty($notifications)): ?><div class="p-5 text-center text-muted"><i data-lucide="bell-off" style="width: 48px; height: 48px; opacity: 0.5;" class="mb-3"></i><h5>No notifications yet</h5><p>When you receive alerts, they will appear here.</p></div><?php endif; ?>
        </div>
    </div>
    
    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a></li>
                <?php for($i=1; $i<=$totalPages; $i++): ?><li class="page-item <?= $i == $page ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li><?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>"><a class="page-link" href="?page=<?= $page + 1 ?>">Next</a></li>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>