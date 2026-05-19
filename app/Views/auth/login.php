<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Voting</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">E-Voting Trust</div>
            
            <?php if (session()->getFlashdata('msg')) : ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('msg') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login') ?>" method="post">
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required autofocus autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block mt-3" style="padding: 12px; font-size: 1rem;">Sign In</button>
            </form>
            
            <div class="text-center" style="margin-top: 25px; font-size: 0.85rem; color: var(--text-muted); background: #f9fafb; padding: 10px; border-radius: 6px;">
                <b>Demo Akun:</b><br>
                Admin: admin / admin123<br>
                User: user / user123
            </div>
        </div>
    </div>
</body>
</html>
