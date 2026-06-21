<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1>Manajemen Kandidat</h1>
    <a href="<?= base_url('candidate/create') ?>" class="btn btn-primary">+ Tambah Kandidat</a>
</div>

<div class="card">
    <form action="" method="get" class="mb-3" style="display: flex; gap: 10px; max-width: 400px;">
        <input type="text" name="keyword" class="form-control" placeholder="Cari nama kandidat..." value="<?= esc($keyword) ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="8%">Foto</th>
                    <th width="17%">Nama Kandidat</th>
                    <th width="28%">Visi</th>
                    <th width="27%">Misi</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1 + (5 * ($pager->getCurrentPage('candidates') - 1)); ?>
                <?php foreach ($candidates as $c) : ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <?php if (!empty($c['photo'])): ?>
                                <img src="<?= base_url('uploads/candidates/' . $c['photo']) ?>" alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                            <?php else: ?>
                                <div style="width:50px;height:50px;border-radius:50%;background:var(--border);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">👤</div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= esc($c['name']) ?></strong></td>
                        <td><?= esc($c['vision']) ?></td>
                        <td><?= esc($c['mission']) ?></td>
                        <td>
                            <a href="<?= base_url('candidate/edit/' . $c['id']) ?>" class="btn btn-warning" style="padding: 6px 12px; font-size: 0.75rem;">Edit</a>
                            <a href="<?= base_url('candidate/delete/' . $c['id']) ?>" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.75rem;" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($candidates)): ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 30px;">Belum ada data kandidat yang terdaftar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Minimal Pagination Styling -->
    <style>
        .pagination { display: flex; list-style: none; padding: 0; gap: 5px; margin-top: 20px; }
        .pagination li a { padding: 8px 12px; background: var(--surface); border: 1px solid var(--border); border-radius: 4px; color: var(--text); text-decoration: none; }
        .pagination li.active a { background: var(--primary); color: white; border-color: var(--primary); }
    </style>
    <?= $pager->links('candidates') ?>
</div>
<?= $this->endSection() ?>
