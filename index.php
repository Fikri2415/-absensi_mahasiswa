<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';

// Statistik
$total_mahasiswa = $pdo->query("SELECT COUNT(*) FROM mahasiswa WHERE status = 'aktif'")->fetchColumn();
$total_mk = $pdo->query("SELECT COUNT(*) FROM mata_kuliah")->fetchColumn();
$total_jadwal = $pdo->query("SELECT COUNT(*) FROM jadwal_kuliah")->fetchColumn();
$absensi_hari_ini = $pdo->query("SELECT COUNT(*) FROM absensi WHERE tanggal = CURDATE()")->fetchColumn();

// Statistik absensi hari ini
$stmt = $pdo->prepare("
    SELECT status, COUNT(*) as jumlah 
    FROM absensi 
    WHERE tanggal = CURDATE() 
    GROUP BY status
");
$stmt->execute();
$stat_hari_ini = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Absensi terbaru
$absensi_terbaru = $pdo->query("
    SELECT a.*, m.nim, m.nama, mk.nama_mk 
    FROM absensi a 
    JOIN mahasiswa m ON a.mahasiswa_id = m.id 
    JOIN mata_kuliah mk ON a.mata_kuliah_id = mk.id 
    ORDER BY a.created_at DESC 
    LIMIT 10
")->fetchAll();

// Mahasiswa dengan absensi alpha terbanyak
$alpha_terbanyak = $pdo->query("
    SELECT m.nim, m.nama, m.kelas, COUNT(a.id) as total_alpha
    FROM mahasiswa m
    JOIN absensi a ON m.id = a.mahasiswa_id
    WHERE a.status = 'alpha'
    GROUP BY m.id
    ORDER BY total_alpha DESC
    LIMIT 5
")->fetchAll();
?>

<!-- Dashboard Modern dengan Bootstrap 5 -->
<div class="dashboard-wrapper">
    <!-- Header Dashboard -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
        <h1 class="h2 fw-bold dashboard-title">
            <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <span class="text-muted me-3" id="clockDisplay">
                <i class="far fa-clock me-1"></i>
                <span id="clock"></span>
            </span>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Statistik Cards dengan Animasi -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-primary h-100 animate-card" data-delay="0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Total Mahasiswa</div>
                            <div class="stat-number">
                                <span class="counter" data-target="<?= $total_mahasiswa ?>">0</span>
                            </div>
                            <div class="stat-subtitle">
                                <span class="badge bg-primary bg-opacity-10 text-primary">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 p-0">
                    <div class="stat-progress-bar"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-success h-100 animate-card" data-delay="100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Mata Kuliah</div>
                            <div class="stat-number">
                                <span class="counter" data-target="<?= $total_mk ?>">0</span>
                            </div>
                            <div class="stat-subtitle">
                                <span class="badge bg-success bg-opacity-10 text-success">Total</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 p-0">
                    <div class="stat-progress-bar"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-info h-100 animate-card" data-delay="200">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3">
                            <i class="fas fa-calendar-alt fa-2x"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Jadwal Kuliah</div>
                            <div class="stat-number">
                                <span class="counter" data-target="<?= $total_jadwal ?>">0</span>
                            </div>
                            <div class="stat-subtitle">
                                <span class="badge bg-info bg-opacity-10 text-info">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 p-0">
                    <div class="stat-progress-bar"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card stat-card-warning h-100 animate-card" data-delay="300">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Absensi Hari Ini</div>
                            <div class="stat-number">
                                <span class="counter" data-target="<?= $absensi_hari_ini ?>">0</span>
                            </div>
                            <div class="stat-subtitle">
                                <span class="badge bg-warning bg-opacity-10 text-warning">Update</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 p-0">
                    <div class="stat-progress-bar"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Absensi Hari Ini -->
    <?php if ($absensi_hari_ini > 0): ?>
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card animate-card" data-delay="400">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-chart-pie me-2 text-primary"></i>Statistik Absensi Hari Ini
                    </h6>
                    <span class="badge bg-primary rounded-pill"><?= date('d F Y') ?></span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php 
                        $status_config = [
                            'hadir' => ['color' => 'success', 'icon' => 'fa-check-circle', 'label' => 'Hadir'],
                            'izin' => ['color' => 'warning', 'icon' => 'fa-clock', 'label' => 'Izin'],
                            'sakit' => ['color' => 'info', 'icon' => 'fa-heartbeat', 'label' => 'Sakit'],
                            'alpha' => ['color' => 'danger', 'icon' => 'fa-times-circle', 'label' => 'Alpha']
                        ];
                        foreach ($status_config as $status => $config): 
                        ?>
                        <div class="col-md-3 col-6">
                            <div class="stat-item stat-item-<?= $config['color'] ?>">
                                <div class="stat-item-icon">
                                    <i class="fas <?= $config['icon'] ?>"></i>
                                </div>
                                <div class="stat-item-content">
                                    <div class="stat-item-number">
                                        <?= $stat_hari_ini[$status] ?? 0 ?>
                                    </div>
                                    <div class="stat-item-label"><?= $config['label'] ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabel & Alpha Terbanyak -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card animate-card" data-delay="500">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-history me-2 text-primary"></i>Absensi Terbaru
                    </h6>
                    <a href="absensi.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-right me-1"></i>Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Mata Kuliah</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($absensi_terbaru) > 0): ?>
                                    <?php foreach ($absensi_terbaru as $row): ?>
                                    <tr class="fade-in-row">
                                        <td><span class="fw-bold"><?= $row['nim'] ?></span></td>
                                        <td><?= $row['nama'] ?></td>
                                        <td><?= $row['nama_mk'] ?></td>
                                        <td><?= formatTanggal($row['tanggal']) ?></td>
                                        <td>
                                            <span class="badge badge-status badge-<?= getStatusBadge($row['status']) ?>">
                                                <i class="fas <?= $row['status'] == 'hadir' ? 'fa-check-circle' : ($row['status'] == 'izin' ? 'fa-clock' : ($row['status'] == 'sakit' ? 'fa-heartbeat' : 'fa-times-circle')) ?> me-1"></i>
                                                <?= ucfirst($row['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fas fa-inbox fa-2x text-muted d-block mb-2"></i>
                                            <span class="text-muted">Belum ada data absensi</span>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card animate-card" data-delay="600">
                <div class="card-header bg-transparent">
                    <h6 class="m-0 fw-bold text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Mahasiswa Alpha Terbanyak
                    </h6>
                </div>
                <div class="card-body p-0">
                    <?php if (count($alpha_terbanyak) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($alpha_terbanyak as $index => $row): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center fade-in-row" style="animation-delay: <?= $index * 100 ?>ms">
                                <div class="d-flex align-items-center">
                                    <div class="alpha-rank me-3 <?= $index === 0 ? 'rank-1' : ($index === 1 ? 'rank-2' : ($index === 2 ? 'rank-3' : '')) ?>">
                                        <?= $index + 1 ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold"><?= $row['nama'] ?></div>
                                        <small class="text-muted"><?= $row['nim'] ?> • <?= $row['kelas'] ?></small>
                                    </div>
                                </div>
                                <span class="badge bg-danger rounded-pill fs-6"><?= $row['total_alpha'] ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3 d-block"></i>
                            <p class="text-muted mb-0">Tidak ada data alpha</p>
                            <small class="text-success">Semua mahasiswa baik</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== Global Dashboard Styles ===== */
.dashboard-wrapper {
    animation: fadeInUp 0.6s ease;
}

.dashboard-title {
    background: linear-gradient(135deg, #2c3e50, #3498db);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ===== Stat Cards ===== */
.stat-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    position: relative;
}

.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.stat-card .card-body {
    padding: 1.5rem;
}

.stat-icon-wrapper {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-card-primary .stat-icon-wrapper {
    background: linear-gradient(135deg, #e8f0fe, #d1e4fd);
    color: #0d6efd;
}

.stat-card-success .stat-icon-wrapper {
    background: linear-gradient(135deg, #e6f9ed, #b8e6cf);
    color: #198754;
}

.stat-card-info .stat-icon-wrapper {
    background: linear-gradient(135deg, #e3f6fc, #b3e5f7);
    color: #0dcaf0;
}

.stat-card-warning .stat-icon-wrapper {
    background: linear-gradient(135deg, #fef3e2, #fde4b8);
    color: #ffc107;
}

.stat-content {
    flex: 1;
    min-width: 0;
}

.stat-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #6c757d;
    font-weight: 600;
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 700;
    line-height: 1.2;
    color: #2c3e50;
}

.stat-subtitle {
    margin-top: 4px;
}

.stat-subtitle .badge {
    font-size: 0.65rem;
    padding: 0.35rem 0.65rem;
    font-weight: 500;
}

.stat-progress-bar {
    height: 3px;
    width: 0;
    transition: width 1.5s ease;
}

.stat-card-primary .stat-progress-bar {
    background: linear-gradient(90deg, #0d6efd, #4dabf7);
}

.stat-card-success .stat-progress-bar {
    background: linear-gradient(90deg, #198754, #63e6be);
}

.stat-card-info .stat-progress-bar {
    background: linear-gradient(90deg, #0dcaf0, #66d9f7);
}

.stat-card-warning .stat-progress-bar {
    background: linear-gradient(90deg, #ffc107, #ffd43b);
}

.stat-card:hover .stat-progress-bar {
    width: 100%;
}

/* ===== Stat Items (Absensi) ===== */
.stat-item {
    padding: 1rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.stat-item:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.stat-item-success { background: #e6f9ed; }
.stat-item-warning { background: #fef3e2; }
.stat-item-info { background: #e3f6fc; }
.stat-item-danger { background: #fce4e4; }

.stat-item-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.stat-item-success .stat-item-icon { 
    background: #198754; 
    color: #fff;
}
.stat-item-warning .stat-item-icon { 
    background: #ffc107; 
    color: #fff;
}
.stat-item-info .stat-item-icon { 
    background: #0dcaf0; 
    color: #fff;
}
.stat-item-danger .stat-item-icon { 
    background: #dc3545; 
    color: #fff;
}

.stat-item-number {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.2;
    color: #2c3e50;
}

.stat-item-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    color: #6c757d;
    font-weight: 600;
}

/* ===== Badge Status ===== */
.badge-status {
    padding: 0.4rem 0.8rem;
    border-radius: 50px;
    font-weight: 500;
    font-size: 0.75rem;
}

.badge-hadir { background: #d1e7dd; color: #0f5132; }
.badge-izin { background: #fff3cd; color: #856404; }
.badge-sakit { background: #cfe2ff; color: #084298; }
.badge-alpha { background: #f8d7da; color: #842029; }

/* ===== Alpha Rank ===== */
.alpha-rank {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    background: #e9ecef;
    color: #6c757d;
    flex-shrink: 0;
}

.rank-1 { background: #ffd700; color: #856404; }
.rank-2 { background: #c0c0c0; color: #495057; }
.rank-3 { background: #cd7f32; color: #fff; }

/* ===== Animations ===== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.animate-card {
    opacity: 0;
    animation: fadeInUp 0.6s ease forwards;
}

.fade-in-row {
    opacity: 0;
    animation: slideInLeft 0.4s ease forwards;
}

/* ===== Clock ===== */
#clock {
    font-weight: 500;
    color: #2c3e50;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .stat-number {
        font-size: 1.25rem;
    }
    .stat-icon-wrapper {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }
    .dashboard-title {
        font-size: 1.25rem;
    }
    .stat-item {
        padding: 0.75rem;
    }
}
</style>

<script>
// ===== Animated Counter =====
document.addEventListener('DOMContentLoaded', function() {
    // Animate counters
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 1500;
        const step = Math.max(1, Math.floor(target / 60));
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current >= target) {
                counter.textContent = target;
                clearInterval(interval);
                return;
            }
            counter.textContent = current;
        };
        
        const interval = setInterval(updateCounter, 20);
    });

    // ===== Clock =====
    function updateClock() {
        const now = new Date();
        const options = { 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit',
            hour12: false
        };
        document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID', options);
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ===== Animasi Cards =====
    const cards = document.querySelectorAll('.animate-card');
    cards.forEach((card, index) => {
        const delay = parseInt(card.getAttribute('data-delay')) || 0;
        card.style.animationDelay = delay + 'ms';
        card.style.opacity = '0';
        
        setTimeout(() => {
            card.style.opacity = '1';
        }, 50);
    });

    // ===== Fade In Rows =====
    const rows = document.querySelectorAll('.fade-in-row');
    rows.forEach((row, index) => {
        const delay = parseInt(row.style.animationDelay) || 0;
        row.style.animationDelay = (delay + 200) + 'ms';
        setTimeout(() => {
            row.style.opacity = '1';
        }, 200 + index * 100);
    });
});

// ===== Refresh Function =====
function refreshData() {
    const btn = document.querySelector('.btn-outline-primary');
    const icon = btn.querySelector('.fa-sync-alt');
    icon.classList.add('fa-spin');
    btn.disabled = true;
    
    setTimeout(() => {
        location.reload();
    }, 500);
}

// ===== Tooltip =====
document.addEventListener('DOMContentLoaded', function() {
    // Optional: Add tooltips if needed
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>