<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1><?= esc($title) ?></h1>
    <a href="<?= base_url('user') ?>" class="btn" style="background: var(--border); color: var(--text);">Kembali</a>
</div>

<div class="card" style="max-width: 500px;">
    <?php if (isset($validation) && $validation->getErrors()) : ?>
        <div class="alert alert-danger">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <?php $isEdit = isset($user); ?>
    <form action="<?= base_url($isEdit ? 'user/update/' . $user['id'] : 'user/store') ?>" method="post">

        <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control"
                   value="<?= old('username', $isEdit ? $user['username'] : '') ?>"
                   required autofocus autocomplete="off">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">
                Password <?= $isEdit ? '<small style="color:var(--text-muted);">(Kosongkan jika tidak ingin mengganti)</small>' : '' ?>
            </label>
            <input type="password" name="password" id="password" class="form-control"
                   <?= $isEdit ? '' : 'required' ?> autocomplete="new-password"
                   placeholder="<?= $isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Minimal 6 karakter' ?>">
        </div>

        <div class="form-group">
            <label for="role" class="form-label">Role</label>
            <select name="role" id="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?= old('role', $isEdit ? $user['role'] : '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user"  <?= old('role', $isEdit ? $user['role'] : '') === 'user'  ? 'selected' : '' ?>>User</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah User' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
