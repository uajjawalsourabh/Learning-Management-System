<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole(['superadmin', 'admin', 'moderator']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_message'] = "Invalid CSRF token.";
    } else {
        $action = $_POST['action'] ?? '';
        $report_id = (int)($_POST['report_id'] ?? 0);
        
        if ($report_id > 0) {
            if ($action === 'dismiss') {
                $pdo->prepare("UPDATE community_reports SET status = 'dismissed' WHERE id = ?")->execute([$report_id]);
                $_SESSION['success_message'] = "Report dismissed.";
            } elseif ($action === 'resolve') {
                $pdo->prepare("UPDATE community_reports SET status = 'reviewed' WHERE id = ?")->execute([$report_id]);
                $_SESSION['success_message'] = "Report marked as reviewed.";
            }
        }
        redirect('/community/reports.php');
    }
}

$query = "SELECT r.*, u.full_name as reporter_name, p.title as post_title 
          FROM community_reports r 
          JOIN users u ON r.reporter_id = u.id 
          LEFT JOIN community_posts p ON r.post_id = p.id 
          ORDER BY r.created_at DESC";
$reports = $pdo->query($query)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Moderation Reports</h3>
    </div>
    
    <?php displayFlashMessages(); ?>
    
    <ul class="nav nav-pills mb-4 bg-white p-2 rounded shadow-sm border">
        <li class="nav-item"><a class="nav-link text-muted fw-semibold" href="index.php"><i data-lucide="list" style="width: 16px; margin-top:-2px;" class="me-1"></i> Feed</a></li>
        <li class="nav-item"><a class="nav-link text-muted fw-semibold" href="trending.php"><i data-lucide="trending-up" style="width: 16px; margin-top:-2px;" class="me-1"></i> Trending</a></li>
        <li class="nav-item"><a class="nav-link text-muted fw-semibold" href="tags.php"><i data-lucide="hash" style="width: 16px; margin-top:-2px;" class="me-1"></i> Tags</a></li>
        <li class="nav-item"><a class="nav-link text-muted fw-semibold" href="my_posts.php"><i data-lucide="user" style="width: 16px; margin-top:-2px;" class="me-1"></i> My Posts</a></li>
        <li class="nav-item ms-auto"><a class="nav-link active bg-danger fw-semibold" href="reports.php"><i data-lucide="shield-alert" style="width: 16px; margin-top:-2px;" class="me-1"></i> Reports</a></li>
    </ul>

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Reporter</th>
                        <th>Post Title</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $r): ?>
                    <tr>
                        <td class="small text-muted"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($r['reporter_name']) ?></td>
                        <td><?php if ($r['post_id']): ?><a href="view_post.php?id=<?= $r['post_id'] ?>" class="text-decoration-none fw-bold"><?= htmlspecialchars($r['post_title'] ?? 'Deleted Post') ?></a><?php else: ?><span class="text-muted">N/A</span><?php endif; ?></td>
                        <td><span class="text-danger"><?= htmlspecialchars($r['reason']) ?></span></td>
                        <td>
                            <?php if ($r['status'] === 'pending'): ?><span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif ($r['status'] === 'reviewed'): ?><span class="badge bg-success">Reviewed</span>
                            <?php else: ?><span class="badge bg-secondary">Dismissed</span><?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($r['status'] === 'pending'): ?>
                                <form method="POST" action="" class="d-inline"><input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>"><input type="hidden" name="report_id" value="<?= $r['id'] ?>"><button type="submit" name="action" value="resolve" class="btn btn-sm btn-outline-success">Mark Reviewed</button> <button type="submit" name="action" value="dismiss" class="btn btn-sm btn-outline-secondary">Dismiss</button></form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($reports)): ?><tr><td colspan="6" class="text-center py-4 text-muted">No reports to review.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>