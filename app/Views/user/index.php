<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1>Manajemen User (DPT)</h1>
    <a href="<?= base_url('user/create') ?>" class="btn btn-primary">+ Tambah User / DPT</a>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
        <form action="" method="get" style="display: flex; gap: 10px; max-width: 400px; width: 100%;">
            <input type="text" name="keyword" class="form-control" placeholder="Cari username..." value="<?= esc($keyword) ?>">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
        <span style="font-size: 0.9rem; color: var(--text-muted);">
            Total Data: <strong><?= count($users) ?></strong> pemilih terdaftar
        </span>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Username</th>
                    <th width="15%">Role</th>
                    <th width="20%">Status Akun</th>
                    <th width="20%">Token Aktivasi</th>
                    <th width="25%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1 + (10 * ($pager->getCurrentPage('users') - 1)); ?>
                <?php foreach ($users as $u) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <strong style="font-size: 1.05rem;"><?= esc($u['username']) ?></strong>
                            <?php if ($u['id'] == session()->get('id')): ?>
                                <span class="badge badge-success" style="margin-left:8px; background: #e0f2fe; color: #0369a1;">Anda</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'badge-danger' : 'badge-success' ?>" style="font-weight: 600;">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge" style="background: #dcfce7; color: #15803d; font-weight: 600;">✓ Aktif (Sistem)</span>
                            <?php else: ?>
                                <?php if (isset($u['is_verified']) && $u['is_verified'] == 1): ?>
                                    <span class="badge" style="background: #dcfce7; color: #15803d; font-weight: 600;">✓ Aktif / Terverifikasi</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #fee2e2; color: #b91c1c; font-weight: 600;">✗ Belum Aktif</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['role'] === 'user'): ?>
                                <?php if (!empty($u['token'])): ?>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <code style="background: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.9rem; color: var(--primary);">
                                            <?= esc($u['token']) ?>
                                        </code>
                                        <a href="<?= base_url('user/token/' . $u['id']) ?>" 
                                           class="btn btn-warning" 
                                           style="padding: 2px 6px; font-size: 0.65rem; border-radius: 4px;"
                                           onclick="return confirm('Regenerasi token akan menonaktifkan akun sampai diaktivasi ulang. Lanjutkan?');"
                                           title="Regenerasi Token PIN">
                                            ↻ Baru
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <a href="<?= base_url('user/token/' . $u['id']) ?>" class="btn btn-primary" style="padding: 4px 8px; font-size: 0.75rem;">
                                        + Generate Token
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 0.85rem;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a href="<?= base_url('user/edit/' . $u['id']) ?>" class="btn btn-warning" style="padding: 6px 12px; font-size: 0.75rem;">Edit</a>
                                
                                <?php if ($u['role'] === 'user' && isset($u['is_verified']) && $u['is_verified'] == 0): ?>
                                    <a href="<?= base_url('user/verify/' . $u['id']) ?>" 
                                       class="btn btn-success" 
                                       style="padding: 6px 12px; font-size: 0.75rem; background: #10b981; color: white;"
                                       onclick="return confirm('Verifikasi manual akun <?= esc($u['username']) ?> tanpa token?');">
                                        Verifikasi
                                    </a>
                                <?php endif; ?>

                                <?php if ($u['id'] != session()->get('id')): ?>
                                    <a href="<?= base_url('user/delete/' . $u['id']) ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.75rem;" onclick="return confirm('Yakin ingin menghapus user ini?');">Hapus</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 30px;">Belum ada user terdaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <style>
        .pagination { display: flex; list-style: none; padding: 0; gap: 5px; margin-top: 20px; }
        .pagination li a { padding: 8px 12px; background: var(--surface); border: 1px solid var(--border); border-radius: 4px; color: var(--text); text-decoration: none; }
        .pagination li.active a { background: var(--primary); color: white; border-color: var(--primary); }
    </style>
    <?= $pager->links('users') ?>
</div>
<?= $this->endSection() ?>