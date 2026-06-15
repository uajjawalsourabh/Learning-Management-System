<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// If they don't have a pending 2FA session, kick them back to login
if (empty($_SESSION['2fa_pending_user_id'])) {
    redirect('/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_message'] = "Invalid CSRF token. Please try again.";
    } else {
        $otp = preg_replace('/[^0-9]/', '', $_POST['otp'] ?? '');
        
        if (strlen($otp) !== 6) {
            $_SESSION['error_message'] = "Please enter a valid 6-digit code.";
        } else {
            // Fetch the user's secret
            $stmt = $pdo->prepare("
                SELECT u.id, u.full_name, u.email, u.role_id, u.two_factor_secret, r.name AS role_name 
                FROM users u 
                JOIN roles r ON u.role_id = r.id 
                WHERE u.id = ?
            ");
            $stmt->execute([$_SESSION['2fa_pending_user_id']]);
            $user = $stmt->fetch();

            if ($user && !empty($user['two_factor_secret'])) {
                
                // Verify the OTP code
                $tfa = new \RobThree\Auth\TwoFactorAuth(APP_NAME);
                $isValid = $tfa->verifyCode($user['two_factor_secret'], $otp);
                
                if ($isValid) {
                    // Code is valid - Log them in completely!
                    session_regenerate_id(true);
                    
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['role_id']    = $user['role_id'];
                    $_SESSION['role_name']  = $user['role_name'];
                    $_SESSION['full_name']  = $user['full_name'];
                    $_SESSION['email']      = $user['email'];
                    
                    unset($_SESSION['2fa_pending_user_id']); // Clear the temp session
                    
                    redirectDashboard($user['role_name']);
                } else {
                    $_SESSION['error_message'] = "Invalid authentication code.";
                }
            } else {
                $_SESSION['error_message'] = "An error occurred with your 2FA configuration.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { min-height: 100vh; background: var(--bg-surface); display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <div class="card p-5 shadow-lg border-0" style="max-width: 450px; width: 100%; border-radius: var(--radius-xl);">
        <div class="text-center mb-4">
            <div class="icon-box bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width: 64px; height: 64px;"><i data-lucide="shield-check" style="width: 32px; height: 32px;"></i></div>
            <h3 class="fw-bolder text-dark mb-1">Two-Factor Authentication</h3>
            <p class="text-muted small">Enter the 6-digit code from your authenticator app.</p>
        </div>
        
        <?php displayFlashMessages(); ?>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <div class="mb-4">
                <input type="text" name="otp" class="form-control form-control-lg text-center fw-bold" placeholder="000000" maxlength="6" autocomplete="one-time-code" required style="letter-spacing: 4px; font-size: 1.5rem;">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Verify Code</button>
        </form>
        
        <div class="text-center mt-4"><a href="logout.php" class="text-muted small text-decoration-none">Cancel & Return to Login</a></div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>