<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1><?= esc($title) ?></h1>
    <a href="<?= base_url('candidate') ?>" class="btn" style="background: var(--border); color: var(--text);">Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <?php if (isset($validation) && $validation->getErrors()) : ?>
        <div class="alert alert-danger">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <?php $isEdit = isset($candidate); ?>
    <form action="<?= base_url($isEdit ? 'candidate/update/' . $candidate['id'] : 'candidate/store') ?>" method="post" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="name" class="form-label">Nama Kandidat</label>
            <input type="text" name="name" id="name" class="form-control" value="<?= old('name', $isEdit ? $candidate['name'] : '') ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="vision" class="form-label">Visi</label>
            <textarea name="vision" id="vision" class="form-control" rows="3" required><?= old('vision', $isEdit ? $candidate['vision'] : '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="mission" class="form-label">Misi</label>
            <textarea name="mission" id="mission" class="form-control" rows="5" required><?= old('mission', $isEdit ? $candidate['mission'] : '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="photo" class="form-label">Foto Kandidat <?= $isEdit ? '(Kosongkan jika tidak ingin mengganti)' : '' ?></label>
            <?php if ($isEdit && !empty($candidate['photo'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="<?= base_url('uploads/candidates/' . $candidate['photo']) ?>" alt="Foto saat ini" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid var(--primary);">
                    <p style="font-size:0.8rem; color: var(--text-muted); margin-top: 5px;">Foto saat ini</p>
                </div>
            <?php endif; ?>
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Data' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
