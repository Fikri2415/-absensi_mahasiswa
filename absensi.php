<?php
$page_title = 'Absensi Mahasiswa';
require_once 'includes/header.php';

// Proses Tambah Absensi
if (isset($_POST['tambah'])) {
    $mahasiswa_id = $_POST['mahasiswa_id'];
    $mata_kuliah_id = $_POST['mata_kuliah_id'];
    $jadwal_id = $_POST['jadwal_id'] ?: null;
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $status = $_POST['status'];
    $keterangan = sanitize($_POST['keterangan']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO absensi (mahasiswa_id, mata_kuliah_id, jadwal_id, tanggal, jam, status, keterangan, input_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$mahasiswa_id, $mata_kuliah_id, $jadwal_id, $tanggal, $jam, $status, $keterangan, $_SESSION['user_id']]);
        $_SESSION['success'] = 'Absensi berhasil ditambahkan!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan absensi: ' . $e->getMessage();
    }
    redirect('absensi.php');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $keterangan = sanitize($_POST['keterangan']);
    
    try {
        $stmt = $pdo->prepare("UPDATE absensi SET status=?, keterangan=? WHERE id=?");
        $stmt->execute([$status, $keterangan, $id]);
        $_SESSION['success'] = 'Absensi berhasil diupdate!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal update absensi: ' . $e->getMessage();
    }
    redirect('absensi.php');
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $pdo->prepare("DELETE FROM absensi WHERE id = ?")->execute([$id]);
        $_SESSION['success'] = 'Absensi berhasil dihapus!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal hapus data: ' . $e->getMessage();
    }
    redirect('absensi.php');
}

// Filter
$where = "1=1";
$params = [];

if (!empty($_GET['tanggal'])) {
    $where .= " AND a.tanggal = ?";
    $params[] = $_GET['tanggal'];
}
if (!empty($_GET['kelas'])) {
    $where .= " AND m.kelas = ?";
    $params[] = $_GET['kelas'];
}
if (!empty($_GET['mata_kuliah_id'])) {
    $where .= " AND a.mata_kuliah_id = ?";
    $params[] = $_GET['mata_kuliah_id'];
}

// Ambil data absensi
$stmt = $pdo->prepare("
    SELECT a.*, m.nim, m.nama, m.kelas, mk.nama_mk, mk.kode_mk 
    FROM absensi a 
    JOIN mahasiswa m ON a.mahasiswa_id = m.id 
    JOIN mata_kuliah mk ON a.mata_kuliah_id = mk.id 
    WHERE $where
    ORDER BY a.tanggal DESC, m.nama
");
$stmt->execute($params);
$absensi = $stmt->fetchAll();

// Data untuk form
$mahasiswa = $pdo->query("SELECT * FROM mahasiswa WHERE status = 'aktif' ORDER BY nama")->fetchAll();
$mata_kuliah = $pdo->query("SELECT * FROM mata_kuliah ORDER BY nama_mk")->fetchAll();
$jadwal = $pdo->query("SELECT j.*, mk.nama_mk FROM jadwal_kuliah j JOIN mata_kuliah mk ON j.mata_kuliah_id = mk.id ORDER BY mk.nama_mk")->fetchAll();
$kelas = $pdo->query("SELECT DISTINCT kelas FROM mahasiswa ORDER BY kelas")->fetchAll();

$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("
        SELECT a.*, m.nim, m.nama, mk.nama_mk 
        FROM absensi a 
        JOIN mahasiswa m ON a.mahasiswa_id = m.id 
        JOIN mata_kuliah mk ON a.mata_kuliah_id = mk.id 
        WHERE a.id = ?
    ");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch();
}
?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Filter Absensi</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="<?= $_GET['tanggal'] ?? '' ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Kelas</label>
                    <select class="form-select" name="kelas">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($kelas as $k): ?>
                            <option value="<?= $k['kelas'] ?>" <?= ($_GET['kelas'] ?? '') == $k['kelas'] ? 'selected' : '' ?>>
                                <?= $k['kelas'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Mata Kuliah</label>
                    <select class="form-select" name="mata_kuliah_id">
                        <option value="">Semua Mata Kuliah</option>
                        <?php foreach ($mata_kuliah as $mk): ?>
                            <option value="<?= $mk['id'] ?>" <?= ($_GET['mata_kuliah_id'] ?? '') == $mk['id'] ? 'selected' : '' ?>>
                                <?= $mk['nama_mk'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Form Tambah/Edit -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <?= $edit_data ? 'Edit Absensi' : 'Tambah Absensi' ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <?php if ($edit_data): ?>
                <div class="alert alert-info">
                    <strong><?= $edit_data['nim'] ?> - <?= $edit_data['nama'] ?></strong><br>
                    <small><?= $edit_data['nama_mk'] ?> | <?= formatTanggal($edit_data['tanggal']) ?></small>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <?php foreach (['hadir', 'izin', 'sakit', 'alpha'] as $s): ?>
                                <option value="<?= $s ?>" <?= $edit_data['status'] == $s ? 'selected' : '' ?>>
                                    <?= ucfirst($s) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" class="form-control" name="keterangan" value="<?= $edit_data['keterangan'] ?>">
                    </div>
                </div>
            <?php else: ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mahasiswa</label>
                        <select class="form-select" name="mahasiswa_id" required>
                            <option value="">Pilih Mahasiswa...</option>
                            <?php foreach ($m as $mhs): ?>
                                <option value="<?= $mhs['id'] ?>"><?= $mhs['nim'] ?> - <?= $mhs['nama'] ?> (<?= $mhs['kelas'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mata Kuliah</label>
                        <select class="form-select" name="mata_kuliah_id" required>
                            <option value="">Pilih Mata Kuliah...</option>
                            <?php foreach ($mata_kuliah as $mk): ?>
                                <option value="<?= $mk['id'] ?>"><?= $mk['nama_mk'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jadwal</label>
                        <select class="form-select" name="jadwal_id">
                            <option value="">Pilih Jadwal...</option>
                            <?php foreach ($jadwal as $j): ?>
                                <option value="<?= $j['id'] ?>"><?= $j['nama_mk'] ?> - <?= $j['hari'] ?> <?= formatJam($j['jam_mulai']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam</label>
                        <input type="time" class="form-control" name="jam" value="<?= date('H:i') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" class="form-control" name="keterangan" placeholder="Opsional">
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="d-flex gap-2">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="absensi.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Absensi</h6>
        <span class="badge bg-primary"><?= count($absensi) ?> Data</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Mata Kuliah</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($absensi as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= formatTanggal($row['tanggal']) ?></td>
                        <td><?= $row['nim'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['nama_mk'] ?></td>
                        <td>
                            <span class="badge bg-<?= getStatusBadge($row['status']) ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                        <td><?= $row['keterangan'] ?></td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-danger delete-btn" data-href="?delete=<?= $row['id'] ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>