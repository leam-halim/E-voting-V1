<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h1>E-Voting Kandidat</h1>

<?php if ($hasVoted && $myCandidate) : ?>

    <!-- ===== RIWAYAT PILIHAN ===== -->
    <div style="
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 12px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 8px 24px rgba(79,70,229,0.35);
    ">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px;">
            <span style="font-size: 1.5rem;">✅</span>
            <h2 style="color: white; margin: 0;">Suara Anda Telah Direkam</h2>
        </div>

        <div style="display: flex; align-items: center; gap: 24px; background: rgba(255,255,255,0.15); border-radius: 10px; padding: 20px; flex-wrap: wrap;">
            <!-- Foto Kandidat -->
            <div style="flex-shrink: 0;">
                <?php if (!empty($myCandidate['photo'])): ?>
                    <img src="<?= base_url('uploads/candidates/' . $myCandidate['photo']) ?>"
                         alt="Foto <?= esc($myCandidate['name']) ?>"
                         style="width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(255,255,255,0.8); box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                <?php else: ?>
                    <div style="width:90px;height:90px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:2.5rem;border:4px solid rgba(255,255,255,0.5);">👤</div>
                <?php endif; ?>
            </div>

            <!-- Info Pilihan -->
            <div style="flex: 1; min-width: 200px;">
                <p style="opacity: 0.8; font-size: 0.85rem; margin-bottom: 4px;">Kandidat Pilihan Anda</p>
                <h2 style="color: white; margin: 0 0 8px 0; font-size: 1.4rem;"><?= esc($myCandidate['name']) ?></h2>
                <p style="opacity: 0.85; font-size: 0.9rem; margin: 0;"><?= esc($myCandidate['vision']) ?></p>
            </div>

            <!-- Info Waktu & Hash -->
            <div style="flex-shrink: 0; text-align: left; min-width: 200px;">
                <p style="opacity: 0.7; font-size: 0.75rem; margin-bottom: 4px;">Waktu Voting</p>
                <p style="font-weight: 600; margin-bottom: 12px; margin-top: 0;"><?= date('d M Y, H:i', strtotime($myVote['created_at'])) ?></p>
                <p style="opacity: 0.7; font-size: 0.75rem; margin-bottom: 4px;">Bukti Hash (SHA-256)</p>
                <code style="font-size: 0.65rem; opacity: 0.9; word-break: break-all; display: block; max-width: 250px; background: rgba(0,0,0,0.2); padding: 4px 8px; border-radius: 4px;">
                    <?= esc($myVote['hash_code']) ?>
                </code>
            </div>
        </div>

        <div style="margin-top: 16px; display: flex; align-items: center; gap: 8px; opacity: 0.85; font-size: 0.85rem;">
            <span>🔒</span>
            <span>Suara Anda telah diamankan secara kriptografi dan tidak dapat diubah. Untuk memverifikasi keaslian data, cek halaman <a href="<?= base_url('verify') ?>" style="color: white; font-weight: 700; text-decoration: underline;">Verify Data</a>.</span>
        </div>
    </div>

    <!-- Semua Kandidat (tampilan readonly) -->
    <div class="card" style="margin-bottom: 20px;">
        <h2 style="margin-bottom: 20px;">Semua Kandidat Pemilihan</h2>
        <div class="grid-3">
            <?php foreach ($candidates as $c) : $isPilihan = ($c['id'] == $myCandidate['id']); ?>
                <div class="card" style="
                    border: 2px solid <?= $isPilihan ? 'var(--primary)' : 'var(--border)' ?>;
                    position: relative;
                    opacity: <?= $isPilihan ? '1' : '0.65' ?>;
                    text-align: center;
                    padding: 20px;
                    transition: all 0.2s;
                ">
                    <?php if ($isPilihan): ?>
                        <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--primary); color: white; font-size: 0.7rem; font-weight: 700; padding: 3px 12px; border-radius: 999px; white-space: nowrap;">
                            ✅ Pilihan Anda
                        </div>
                    <?php endif; ?>

                    <div style="display: flex; justify-content: center; margin-bottom: 12px;">
                        <?php if (!empty($c['photo'])): ?>
                            <img src="<?= base_url('uploads/candidates/' . $c['photo']) ?>" alt="Foto" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid <?= $isPilihan ? 'var(--primary)' : 'var(--border)' ?>;">
                        <?php else: ?>
                            <div style="width:80px;height:80px;border-radius:50%;background:var(--border);display:flex;align-items:center;justify-content:center;font-size:2rem;">👤</div>
                        <?php endif; ?>
                    </div>
                    <h3 style="color: var(--primary); margin-bottom: 6px;"><?= esc($c['name']) ?></h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted);"><?= esc($c['vision']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php else : ?>

    <!-- CHECK VOTING SCHEDULE FIRST -->
    <?php if ($voting_status === 'pending') : ?>
        
        <div class="card" style="text-align: center; padding: 60px 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 2px dashed var(--border);">
            <p style="font-size: 4rem; margin-bottom: 15px;">📅</p>
            <h2 style="color: #b45309; margin-bottom: 12px;">Pemilihan Belum Dimulai</h2>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto 20px auto; font-size: 0.95rem; line-height: 1.6;">
                Masa pemungutan suara (voting) belum dibuka. Silakan kembali lagi setelah jadwal dimulai pada:<br>
                <strong style="color: var(--text); font-size: 1.1rem; display: inline-block; margin-top: 8px;">
                    <?= !empty($voting_start) ? date('d F Y, H:i', strtotime($voting_start)) . ' WIB' : 'Jadwal belum ditentukan' ?>
                </strong>
            </p>
            <div style="display: inline-block; background: #fef3c7; color: #b45309; padding: 10px 20px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                ⏳ Hitung Mundur Menuju Pemilihan Aktif
            </div>
        </div>

    <?php elseif ($voting_status === 'ended') : ?>

        <div class="card" style="text-align: center; padding: 60px 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 2px dashed var(--border);">
            <p style="font-size: 4rem; margin-bottom: 15px;">🔒</p>
            <h2 style="color: #b91c1c; margin-bottom: 12px;">Pemilihan Telah Ditutup</h2>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto 20px auto; font-size: 0.95rem; line-height: 1.6;">
                Masa pemungutan suara e-voting telah berakhir pada:<br>
                <strong style="color: var(--text); font-size: 1.1rem; display: inline-block; margin-top: 8px;">
                    <?= !empty($voting_end) ? date('d F Y, H:i', strtotime($voting_end)) . ' WIB' : 'Jadwal berakhir' ?>
                </strong>
            </p>
            <div style="display: inline-block; background: #fee2e2; color: #b91c1c; padding: 10px 20px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                ✓ Terima kasih atas partisipasi Anda dalam menyukseskan demokrasi digital
            </div>
        </div>

    <?php else: ?>

        <!-- ===== BELUM VOTING (ACTIVE STATUS) ===== -->
        <div class="alert" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; margin-bottom: 25px; padding: 16px; border-radius: 8px;">
            📢 <strong>Informasi Penting:</strong> Silakan pilih salah satu kandidat di bawah ini. Keputusan Anda bersifat <strong>final</strong> dan akan diamankan ke dalam database secara otomatis menggunakan enkripsi SHA-256. Satu akun hanya dapat memberikan suara <strong>satu kali</strong>.
        </div>

        <div class="grid-3">
            <?php foreach ($candidates as $c) : ?>
                <div class="card" style="display: flex; flex-direction: column; text-align: center; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s;">
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: center; margin-bottom: 15px;">
                            <?php if (!empty($c['photo'])): ?>
                                <img src="<?= base_url('uploads/candidates/' . $c['photo']) ?>" alt="Foto <?= esc($c['name']) ?>" style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:4px solid var(--primary);box-shadow:0 4px 12px rgba(79,70,229,0.2);">
                            <?php else: ?>
                                <div style="width:100px;height:100px;border-radius:50%;background:var(--border);display:flex;align-items:center;justify-content:center;font-size:2.5rem;border:4px solid var(--primary);">👤</div>
                            <?php endif; ?>
                        </div>
                        <h2 style="color: var(--primary); border-bottom: 1px solid var(--border); padding-bottom: 10px; margin-bottom: 15px;"><?= esc($c['name']) ?></h2>
                        <div style="margin-top: 15px; text-align: left;">
                            <strong>Visi:</strong>
                            <p style="font-size: 0.9rem; margin-top: 5px; color: var(--text-muted); line-height: 1.5;"><?= nl2br(esc($c['vision'])) ?></p>
                        </div>
                        <div style="margin-top: 15px; margin-bottom: 20px; text-align: left;">
                            <strong>Misi:</strong>
                            <p style="font-size: 0.9rem; margin-top: 5px; color: var(--text-muted); white-space: pre-wrap; line-height: 1.5;"><?= esc($c['mission']) ?></p>
                        </div>
                    </div>
                    <form action="<?= base_url('vote/store') ?>" method="post">
                        <input type="hidden" name="candidate_id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-primary btn-block" style="padding: 12px; font-weight: bold;" onclick="return confirm('Apakah Anda yakin memilih <?= esc($c['name']) ?>? Pilihan ini bersifat mutlak dan tidak dapat diubah.');">
                            🗳️ Coblos / Vote Kandidat
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>

            <?php if (empty($candidates)): ?>
                <div style="grid-column: 1/-1;" class="card" style="text-align:center; padding: 40px;">
                    <p style="font-size: 2.5rem;">🗳️</p>
                    <p style="color: var(--text-muted);">Belum ada kandidat yang terdaftar saat ini.</p>
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>

<?php endif; ?>
<?= $this->endSection() ?>