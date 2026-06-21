<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Akun - E-Voting</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">E-Voting Trust</div>
            <h2 style="text-align: center; margin-bottom: 20px; font-size: 1.25rem; color: var(--primary);">Aktivasi Akun Pemilih</h2>
            
            <?php if (session()->getFlashdata('msg')) : ?>
                <div class="alert alert-danger" style="margin-bottom: 15px; padding: 10px; border-radius: 6px; font-size: 0.9rem;">
                    <?= session()->getFlashdata('msg') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success" style="margin-bottom: 15px; padding: 10px; border-radius: 6px; font-size: 0.9rem;">
                    <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/activate') ?>" method="post">
                <?php if (!session()->get('isLoggedIn')) : ?>
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" required autofocus autocomplete="off" placeholder="Masukkan username Anda">
                    </div>
                <?php else: ?>
                    <div class="form-group" style="background: #f3f4f6; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
                        <span style="font-size: 0.85rem; color: var(--text-muted); display: block;">Username Terhubung</span>
                        <strong style="font-size: 1rem; color: var(--text);"><?= esc(session()->get('username')) ?></strong>
                    </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="token" class="form-label">Token / PIN Aktivasi</label>
                    <input type="text" name="token" id="token" class="form-control" required placeholder="Masukkan PIN/Token dari Admin" autocomplete="off" style="letter-spacing: 2px; text-align: center; font-weight: bold; font-size: 1.1rem; text-transform: uppercase;">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block mt-3" style="padding: 12px; font-size: 1rem;">Aktifkan Akun</button>
            </form>
            
            <div class="text-center" style="margin-top: 20px;">
                <?php if (session()->get('isLoggedIn')) : ?>
                    <a href="<?= base_url('auth/logout') ?>" style="font-size: 0.85rem; color: #ef4444; font-weight: 600; text-decoration: none;">Keluar / Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('auth') ?>" style="font-size: 0.85rem; color: var(--primary); font-weight: 600; text-decoration: none;">Kembali ke Halaman Login</a>
                <?php endif; ?>
            </div>
            
            <?php if (session()->get('isLoggedIn') && session()->get('username') === 'user') : ?>
                <div class="text-center" style="margin-top: 25px; font-size: 0.85rem; color: var(--text-muted); background: #f9fafb; padding: 10px; border-radius: 6px;">
                    <b>Token demo untuk user:</b><br>
                    <code style="font-weight: bold; color: var(--primary); font-size: 0.95rem;">VOTE-TOKEN-123</code>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
