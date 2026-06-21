<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h1>Verifikasi Integritas Data</h1>

<div class="card mb-3" style="background: #eef2ff; border-left: 4px solid var(--primary);">
    <p style="color: #374151;">
        <strong>Sistem Simulasi Integrity Check:</strong> Halaman ini melakukan pengecekan integritas data secara real-time. Sistem menghitung ulang kombinasi Hash (SHA-256) dari data saat ini di database dan membandingkannya dengan <strong>hash_code</strong> yang tersimpan saat pembuatan/pengubahan data terakhir melalui sistem. Jika statusnya <strong>Rusak</strong>, berarti data telah dimanipulasi secara ilegal dari luar aplikasi (misalnya langsung mengubah database via phpMyAdmin).
    </p>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="10%">Tipe Data</th>
                    <th width="20%">ID / Referensi</th>
                    <th width="25%">Hash Tersimpan (DB)</th>
                    <th width="25%">Hash Terhitung (Live)</th>
                    <th width="20%">Status Integritas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row) : ?>
                    <tr style="background-color: <?= $row['is_valid'] ? 'transparent' : '#fef2f2' ?>;">
                        <td><strong><?= esc($row['data_type']) ?></strong></td>
                        <td><?= esc($row['name_ref']) ?></td>
                        <td>
                            <code style="font-size: 0.7rem; color: #4b5563; word-break: break-all; display: block;">
                                <?= esc($row['stored_hash']) ?: 'NULL' ?>
                            </code>
                        </td>
                        <td>
                            <code style="font-size: 0.7rem; color: #4b5563; word-break: break-all; display: block;">
                                <?= esc($row['computed_hash']) ?>
                            </code>
                        </td>
                        <td>
                            <?php if ($row['is_valid']) : ?>
                                <span class="badge badge-success" style="padding: 6px 10px;">Data Valid (Terverifikasi)</span>
                            <?php else : ?>
                                <span class="badge badge-danger" style="padding: 6px 10px;">Data Rusak/Dimanipulasi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                
                <?php if (empty($results)) : ?>
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 30px;">Belum ada data (Kandidat atau Suara) untuk diverifikasi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
