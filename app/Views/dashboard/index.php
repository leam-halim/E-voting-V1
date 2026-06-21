<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;" class="no-print">
    <h1>Dashboard Utama</h1>
    <?php if (session()->get('role') === 'admin') : ?>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-warning" style="background: #f59e0b; color: white; display: flex; align-items: center; gap: 6px;">
                🖨️ Cetak / PDF
            </button>
            <a href="<?= base_url('dashboard/report') ?>" class="btn btn-success" style="background: #10b981; color: white; display: flex; align-items: center; gap: 6px;">
                📊 Unduh Excel (CSV)
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Printable Header -->
<div class="print-only" style="display: none; text-align: center; margin-bottom: 30px;">
    <h2>LAPORAN AKHIR HASIL PEROLEHAN SUARA E-VOTING</h2>
    <p>Tanggal Cetak: <?= date('d F Y, H:i') ?></p>
    <hr style="border: 1px solid var(--border); margin: 20px 0;">
</div>

<!-- Status Pemilihan Banner -->
<div class="card no-print" style="
    background: <?= $voting_status === 'active' ? 'linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%)' : ($voting_status === 'pending' ? 'linear-gradient(135deg, #fef3c7 0%, #fde68a 100%)' : 'linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)') ?>;
    color: <?= $voting_status === 'active' ? '#15803d' : ($voting_status === 'pending' ? '#b45309' : '#b91c1c') ?>;
    border-radius: 10px;
    padding: 18px 24px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
">
    <div>
        <span style="font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Status Pemilihan</span>
        <h3 style="margin: 4px 0 0 0; color: inherit; font-size: 1.25rem; font-weight: bold;">
            <?php if ($voting_status === 'active'): ?>
                ⚡ Pemilihan Sedang Berlangsung (Aktif)
            <?php elseif ($voting_status === 'pending'): ?>
                ⏳ Pemilihan Belum Dimulai (Terjadwal)
            <?php else: ?>
                🛑 Pemilihan Telah Berakhir
            <?php endif; ?>
        </h3>
        <p style="margin: 6px 0 0 0; font-size: 0.85rem; opacity: 0.9;">
            Jadwal: <strong><?= !empty($voting_start) ? date('d M Y, H:i', strtotime($voting_start)) : '—' ?></strong> s.d 
            <strong><?= !empty($voting_end) ? date('d M Y, H:i', strtotime($voting_end)) : '—' ?></strong>
        </p>
    </div>
    <div style="font-size: 2.2rem; opacity: 0.85;">
        <?= $voting_status === 'active' ? '🗳️' : ($voting_status === 'pending' ? '📅' : '🔒') ?>
    </div>
</div>

<!-- Stat Cards -->
<div class="grid-3" style="margin-bottom: 30px;">
    <div class="card stat-card">
        <h3>Total Pemilih Tetap (DPT)</h3>
        <div class="value"><?= $total_users ?></div>
    </div>
    <div class="card stat-card">
        <h3>Total Kandidat / Paslon</h3>
        <div class="value"><?= $total_candidates ?></div>
    </div>
    <div class="card stat-card">
        <h3>Total Suara Masuk</h3>
        <div class="value"><?= $total_votes ?></div>
    </div>
</div>

<div class="grid-2 no-print" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 30px;">
    <!-- Admin Settings Panel -->
    <?php if (session()->get('role') === 'admin') : ?>
        <div class="card" style="box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
            <h2 style="margin-bottom: 20px; border-bottom: 2px solid var(--border); padding-bottom: 10px;">⚙️ Atur Jadwal & Privasi Pemilihan</h2>
            <form action="<?= base_url('dashboard/settings') ?>" method="post">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label class="form-label">Waktu Mulai Pemilihan</label>
                    <input type="datetime-local" name="voting_start" class="form-control" 
                           value="<?= !empty($voting_start) ? date('Y-m-d\TH:i', strtotime($voting_start)) : '' ?>">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label class="form-label">Waktu Selesai Pemilihan</label>
                    <input type="datetime-local" name="voting_end" class="form-control" 
                           value="<?= !empty($voting_end) ? date('Y-m-d\TH:i', strtotime($voting_end)) : '' ?>">
                </div>
                <div class="form-group" style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="show_results" id="show_results" value="1" <?= $show_results === '1' ? 'checked' : '' ?> style="width: 20px; height: 20px; cursor: pointer;">
                    <label for="show_results" style="cursor: pointer; font-weight: 600;">Publikasikan Hasil Pemilihan Real-time</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="padding: 10px;">Simpan Pengaturan</button>
            </form>
        </div>
    <?php endif; ?>

    <!-- Digital Trust Sovereignty Info Card -->
    <div class="card" style="background: #f8fafc; border-left: 4px solid var(--primary); display: flex; flex-direction: column; justify-content: center;">
        <h2 style="margin-bottom: 8px;">🔐 Digital Trust Sovereignty</h2>
        <p style="color: #475569; font-size: 0.95rem; line-height: 1.5; margin-bottom: 12px;">
            Sistem e-voting menggunakan integritas hashing <strong>SHA-256</strong>. Setiap suara pemilih dikunci bersama dengan stempel waktu dan ID unik. Manipulasi database langsung akan merusak hash dan langsung terdeteksi.
        </p>
        <a href="<?= base_url('verify') ?>" class="btn btn-primary" style="align-self: flex-start; padding: 6px 16px; font-size: 0.85rem; background: var(--primary);">
            Periksa Validitas Data ➔
        </a>
    </div>
</div>

<!-- RESULTS SECTION -->
<?php if ($hide_results) : ?>
    <!-- Locked/Hidden Results Graphic for Users -->
    <div class="card" style="text-align: center; padding: 60px 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 2px dashed var(--border);">
        <p style="font-size: 4rem; margin-bottom: 15px; animation: pulse 2s infinite;">🔒</p>
        <h2 style="color: var(--primary); margin-bottom: 12px;">Hasil Suara Sementara Dirahasiakan</h2>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto 20px auto; font-size: 0.95rem; line-height: 1.6;">
            Untuk menjaga netralitas dan asas kerahasiaan pemilihan, perolehan suara saat ini sedang disembunyikan oleh sistem. Hasil akhir akan ditampilkan otomatis setelah waktu pemilihan berakhir pada:<br>
            <strong style="color: var(--text); font-size: 1.1rem; display: inline-block; margin-top: 8px;">
                <?= !empty($voting_end) ? date('d F Y, H:i', strtotime($voting_end)) . ' WIB' : 'Waktu yang ditentukan Admin' ?>
            </strong>
        </p>
        <div style="display: inline-block; background: #eff6ff; color: #1e40af; padding: 10px 20px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
            ✓ Hak suara Anda tetap aman & terenkripsi menggunakan SHA-256
        </div>
    </div>
<?php else: ?>

    <?php if (!empty($vote_results)) : ?>

    <!-- Charts -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 30px;" class="no-print">

        <!-- Bar Chart -->
        <div class="card">
            <h2 style="margin-bottom: 20px;">Diagram Batang — Perolehan Suara</h2>
            <div style="position: relative; height: 280px;">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="card" style="display: flex; flex-direction: column; align-items: center;">
            <h2 style="margin-bottom: 20px; align-self: flex-start;">Diagram Lingkaran — Persentase Suara</h2>
            <div style="position: relative; height: 280px; width: 280px;">
                <canvas id="pieChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Results Table -->
    <div class="card">
        <h2 style="margin-bottom: 15px;">Rekap Perolehan Suara</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th width="5%">Peringkat</th>
                        <th>Nama Kandidat / Paslon</th>
                        <th width="20%">Jumlah Suara</th>
                        <th width="30%">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; foreach ($vote_results as $r) : ?>
                        <tr>
                            <td><strong>#<?= $rank++ ?></strong></td>
                            <td><strong style="color: var(--primary); font-size: 1.05rem;"><?= esc($r['name']) ?></strong></td>
                            <td><strong style="color: var(--primary); font-size: 1.1rem;"><?= $r['total'] ?> suara</strong></td>
                            <td>
                                <?php $pct = $total_votes > 0 ? round(($r['total'] / $total_votes) * 100, 1) : 0; ?>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="flex:1; background: var(--border); border-radius: 999px; height: 10px; overflow: hidden;">
                                        <div style="width: <?= $pct ?>%; height: 100%; background: var(--primary); border-radius: 999px; transition: width 0.6s ease;"></div>
                                    </div>
                                    <span style="font-weight: 600; min-width: 45px;"><?= $pct ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php else : ?>
    <div class="card" style="text-align: center; padding: 45px;">
        <p style="font-size: 2.5rem; margin-bottom: 10px;">🗳️</p>
        <h2 style="color: var(--text-muted);">Belum Ada Suara yang Masuk</h2>
        <p style="color: var(--text-muted); margin-top: 8px;">Hasil pemungutan suara akan muncul di sini setelah pemilih memberikan suara.</p>
    </div>
    <?php endif; ?>

<?php endif; ?>

<!-- CSS Helper for Printing and Animations -->
<style>
    @media print {
        body { background: white; color: black; font-size: 12pt; }
        .no-print, aside.sidebar, header.header { display: none !important; }
        main.main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
        .card { box-shadow: none !important; border: 1px solid #ccc !important; background: transparent !important; }
        .print-only { display: block !important; }
        table { border-collapse: collapse; width: 100%; }
        table th, table td { border: 1px solid #ddd; padding: 8px; }
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.08); }
        100% { transform: scale(1); }
    }
</style>

<!-- Chart.js scripts -->
<?php if (!$hide_results && !empty($vote_results)) : ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const labels  = <?= json_encode(array_column($vote_results, 'name')) ?>;
    const totals  = <?= json_encode(array_map('intval', array_column($vote_results, 'total'))) ?>;

    const palette = [
        '#4f46e5', '#10b981', '#f59e0b', '#ef4444',
        '#8b5cf6', '#06b6d4', '#f97316', '#84cc16'
    ];
    const bgColors = labels.map((_, i) => palette[i % palette.length]);
    const bgAlpha  = bgColors.map(c => c + '33');

    // Bar Chart
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Jumlah Suara',
                data: totals,
                backgroundColor: bgAlpha,
                borderColor: bgColors,
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} suara`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 }
                }
            }
        }
    });

    // Pie Chart
    new Chart(document.getElementById('pieChart'), {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: totals,
                backgroundColor: bgColors,
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '55%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, font: { size: 13 } }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct   = ((ctx.parsed / total) * 100).toFixed(1);
                            return ` ${ctx.label}: ${ctx.parsed} suara (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
</script>
<?php endif; ?>

<?= $this->endSection() ?>