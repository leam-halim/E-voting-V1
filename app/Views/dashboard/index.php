<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h1>Dashboard</h1>

<!-- Stat Cards -->
<div class="grid-3" style="margin-bottom: 30px;">
    <div class="card stat-card">
        <h3>Total Pengguna</h3>
        <div class="value"><?= $total_users ?></div>
    </div>
    <div class="card stat-card">
        <h3>Total Kandidat</h3>
        <div class="value"><?= $total_candidates ?></div>
    </div>
    <div class="card stat-card">
        <h3>Total Suara Masuk</h3>
        <div class="value"><?= $total_votes ?></div>
    </div>
</div>

<?php if (!empty($vote_results)) : ?>

<!-- Charts -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 30px;">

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
    <h2 style="margin-bottom: 15px;">Rekap Hasil Voting</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="5%">Peringkat</th>
                    <th>Nama Kandidat</th>
                    <th width="20%">Jumlah Suara</th>
                    <th width="30%">Persentase</th>
                </tr>
            </thead>
            <tbody>
                <?php $rank = 1; foreach ($vote_results as $r) : ?>
                    <tr>
                        <td><strong>#<?= $rank++ ?></strong></td>
                        <td><?= esc($r['name']) ?></td>
                        <td><strong style="color: var(--primary); font-size: 1.1rem;"><?= $r['total'] ?></strong></td>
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
<div class="card" style="text-align: center; padding: 40px;">
    <p style="font-size: 2rem; margin-bottom: 10px;">🗳️</p>
    <h2 style="color: var(--text-muted);">Belum Ada Suara</h2>
    <p style="color: var(--text-muted); margin-top: 8px;">Hasil voting akan tampil di sini setelah pemilihan berlangsung.</p>
</div>
<?php endif; ?>

<!-- Digital Trust Info -->
<div class="card" style="background: #eef2ff; border-left: 4px solid var(--primary);">
    <h2 style="margin-bottom: 8px;">Digital Trust Sovereignty</h2>
    <p style="color: #374151;">
        Setiap data kandidat dan suara diamankan menggunakan <strong>SHA-256 Hash</strong>. Jika ada manipulasi data langsung pada database, sistem akan mendeteksinya di halaman <a href="<?= base_url('verify') ?>" style="color: var(--primary); font-weight: 600;">Verify Data</a>.
    </p>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Data from PHP
    const labels  = <?= json_encode(array_column($vote_results, 'name')) ?>;
    const totals  = <?= json_encode(array_map('intval', array_column($vote_results, 'total'))) ?>;

    // Color palette
    const palette = [
        '#4f46e5', '#10b981', '#f59e0b', '#ef4444',
        '#8b5cf6', '#06b6d4', '#f97316', '#84cc16'
    ];
    const bgColors = labels.map((_, i) => palette[i % palette.length]);
    const bgAlpha  = bgColors.map(c => c + '33'); // 20% opacity for bar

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

<?= $this->endSection() ?>
