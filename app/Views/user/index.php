<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1>Manajemen User</h1>
    <a href="<?= base_url('user/create') ?>" class="btn btn-primary">+ Tambah User</a>
</div>

<div class="card">
    <form action="" method="get" class="mb-3" style="display: flex; gap: 10px; max-width: 400px;">
        <input type="text" name="keyword" class="form-control" placeholder="Cari username..." value="<?= esc($keyword) ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="40%">Username</th>
                    <th width="20%">Role</th>
                    <th width="35%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1 + (10 * ($pager->getCurrentPage('users') - 1)); ?>
                <?php foreach ($users as $u) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <strong><?= esc($u['username']) ?></strong>
                            <?php if ($u['id'] == session()->get('id')): ?>
                                <span class="badge badge-success" style="margin-left:8px;">Anda</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'badge-danger' : 'badge-success' ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('user/edit/' . $u['id']) ?>" class="btn btn-warning" style="padding: 6px 12px; font-size: 0.75rem;">Edit</a>
                            <?php if ($u['id'] != session()->get('id')): ?>
                                <a href="<?= base_url('user/delete/' . $u['id']) ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.75rem;" onclick="return confirm('Yakin ingin menghapus user ini?');">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="4" class="text-center" style="padding: 30px;">Belum ada user terdaftar.</td>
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
