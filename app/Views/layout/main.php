<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'E-Voting') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                E-Voting Trust
            </div>
            <nav class="sidebar-nav">
                <a href="<?= base_url('dashboard') ?>" class="nav-item <?= current_url() == base_url('dashboard') ? 'active' : '' ?>">Dashboard</a>
                
                <?php if (session()->get('role') == 'admin') : ?>
                    <a href="<?= base_url('candidate') ?>" class="nav-item <?= strpos(current_url(), base_url('candidate')) !== false ? 'active' : '' ?>">Manajemen Kandidat</a>
                    <a href="<?= base_url('user') ?>" class="nav-item <?= strpos(current_url(), base_url('user')) !== false ? 'active' : '' ?>">Manajemen User</a>
                <?php endif; ?>

                <?php if (session()->get('role') == 'user') : ?>
                    <a href="<?= base_url('vote') ?>" class="nav-item <?= current_url() == base_url('vote') ? 'active' : '' ?>">Pilih Kandidat</a>
                <?php endif; ?>

                <a href="<?= base_url('verify') ?>" class="nav-item <?= current_url() == base_url('verify') ? 'active' : '' ?>">Verify Data</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div>
                    Hi, <strong><?= session()->get('username') ?></strong> (<?= session()->get('role') ?>)
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger" style="margin-left: 15px; padding: 6px 12px; font-size: 0.8rem;">Logout</a>
                </div>
            </header>

            <div class="content">
                <?php if (session()->getFlashdata('pesan')) : ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('pesan') ?>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>
</body>
</html>
