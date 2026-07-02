<?php
$page_title = 'Laporan Absensi';
require_once 'includes/header.php';

// Filter
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');
$prodi_id = $_GET['prodi_id'] ?? '';
$kelas = $_GET['kelas'] ?? '';

// Query rekap absensi
$where = "WHERE MONTH(a.tanggal) = ? AND YEAR(a.tanggal) = ?";
$params = [$bulan, $tahun];

if ($prodi_id) {
    $where .= " AND m.prodi_id = ?";
    $params[] = $prodi_id;
}
if ($kelas) {
    $where .= " AND m.kelas = ?";
    $params[] = $kelas;
}

$stmt = $pdo->prepare("
    SELECT 
        m.id, m.nim, m.nama, m.kelas, p.nama_prodi,
        COUNT(CASE WHEN a.status = 'hadir' THEN 1 END) as total_hadir,
        COUNT(CASE WHEN a.status = 'izin' THEN 1 END) as total_izin,
        COUNT(CASE WHEN a.status = 'sakit' THEN 1 END) as total_sakit,
        COUNT(CASE WHEN a.status = 'alpha' THEN 1 END) as total_alpha,
        COUNT(a.id) as total_absensi
    FROM mahasiswa m
    JOIN prodi p ON m.prodi_id = p.id
    LEFT JOIN absensi a ON m.id = a.mahasiswa_id AND MONTH(a.tanggal) = ? AND YEAR(a.tanggal) = ?
    $where
    GROUP BY m.id
    ORDER BY m.nama
");
$stmt->execute(array_merge([$bulan, $tahun], $params));
$laporan = $stmt->fetchAll();

// Data untuk filter
$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")->fetchAll();
$kelas_list = $pdo->query("SELECT DISTINCT kelas FROM mahasiswa ORDER BY kelas")->fetchAll();
$bulan_list = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
    '04' => 'April', '05' => 'Mei', '06' => 'Juni',
    '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
    '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Bulan</label>
                    <select class="form-select" name="bulan">
                        <?php foreach ($bulan_list as $key => $val): ?>
                            <option value="<?= $key ?>" <?= $bulan == $key ? 'selected' : '' ?>><?= $val ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="number" class="form-control" name="tahun" value="<?= $tahun ?>" min="2020" max="2030">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Program Studi</label>
                    <select class="form-select" name="prodi_id">
                        <option value="">Semua Prodi</option>
                        <?php foreach ($prodi as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $prodi_id == $p['id'] ? 'selected' : '' ?>><?= $p['nama_prodi'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Kelas</label>
                    <select class="form-select" name="kelas">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($kelas_list as $k): ?>
                            <option value="<?= $k['kelas'] ?>" <?= $kelas == $k['kelas'] ? 'selected' : '' ?>><?= $k['kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
                <a href="laporan.php" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </button>
                <button type="button" class="btn btn-success" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            Rekap Absensi - <?= $bulan_list[$bulan] ?> <?= $tahun ?>
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpha</th>
                        <th>Total</th>
                        <th>% Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($laporan as $row): 
                        $persentase = $row['total_absensi'] > 0 ? round(($row['total_hadir'] / $row['total_absensi']) * 100, 1) : 0;
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nim'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['kelas'] ?></td>
                        <td class="text-center"><span class="badge bg-success"><?= $row['total_hadir'] ?></span></td>
                        <td class="text-center"><span class="badge bg-warning"><?= $row['total_izin'] ?></span></td>
                        <td class="text-center"><span class="badge bg-info"><?= $row['total_sakit'] ?></span></td>
                        <td class="text-center"><span class="badge bg-danger"><?= $row['total_alpha'] ?></span></td>
                        <td class="text-center"><strong><?= $row['total_absensi'] ?></strong></td>
                        <td class="text-center">
                            <span class="badge bg-<?= $persentase >= 75 ? 'success' : ($persentase >= 50 ? 'warning' : 'danger') ?>">
                                <?= $persentase ?>%
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="row mt-4">
    <?php
    $total_semua = array_sum(array_column($laporan, 'total_absensi'));
    $total_hadir = array_sum(array_column($laporan, 'total_hadir'));
    $total_izin = array_sum(array_column($laporan, 'total_izin'));
    $total_sakit = array_sum(array_column($laporan, 'total_sakit'));
    $total_alpha = array_sum(array_column($laporan, 'total_alpha'));
    ?>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3><?= $total_hadir ?></h3>
                <p class="mb-0">Total Hadir</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h3><?= $total_izin ?></h3>
                <p class="mb-0">Total Izin</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3><?= $total_sakit ?></h3>
                <p class="mb-0">Total Sakit</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h3><?= $total_alpha ?></h3>
                <p class="mb-0">Total Alpha</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>