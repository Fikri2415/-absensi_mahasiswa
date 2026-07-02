<?php
$page_title = 'Jadwal Kuliah';
require_once 'includes/header.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
    $mata_kuliah_id = $_POST['mata_kuliah_id'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $ruang = sanitize($_POST['ruang']);
    $kelas = sanitize($_POST['kelas']);
    $tahun_ajaran = sanitize($_POST['tahun_ajaran']);
    $semester = $_POST['semester'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO jadwal_kuliah (mata_kuliah_id, hari, jam_mulai, jam_selesai, ruang, kelas, tahun_ajaran, semester) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$mata_kuliah_id, $hari, $jam_mulai, $jam_selesai, $ruang, $kelas, $tahun_ajaran, $semester]);
        $_SESSION['success'] = 'Jadwal berhasil ditambahkan!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan data: ' . $e->getMessage();
    }
    redirect('jadwal.php');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $mata_kuliah_id = $_POST['mata_kuliah_id'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $ruang = sanitize($_POST['ruang']);
    $kelas = sanitize($_POST['kelas']);
    $tahun_ajaran = sanitize($_POST['tahun_ajaran']);
    $semester = $_POST['semester'];
    
    try {
        $stmt = $pdo->prepare("UPDATE jadwal_kuliah SET mata_kuliah_id=?, hari=?, jam_mulai=?, jam_selesai=?, ruang=?, kelas=?, tahun_ajaran=?, semester=? WHERE id=?");
        $stmt->execute([$mata_kuliah_id, $hari, $jam_mulai, $jam_selesai, $ruang, $kelas, $tahun_ajaran, $semester, $id]);
        $_SESSION['success'] = 'Jadwal berhasil diupdate!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal update data: ' . $e->getMessage();
    }
    redirect('jadwal.php');
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $pdo->prepare("DELETE FROM jadwal_kuliah WHERE id = ?")->execute([$id]);
        $_SESSION['success'] = 'Jadwal berhasil dihapus!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal hapus data: ' . $e->getMessage();
    }
    redirect('jadwal.php');
}

// Ambil data jadwal dengan perbaikan query
$jadwal = $pdo->query("
    SELECT 
        j.id, j.mata_kuliah_id, j.hari, j.jam_mulai, j.jam_selesai, 
        j.ruang, j.kelas, j.tahun_ajaran, j.semester, j.created_at,
        mk.nama_mk, mk.kode_mk 
    FROM jadwal_kuliah j 
    JOIN mata_kuliah mk ON j.mata_kuliah_id = mk.id 
    ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), j.jam_mulai
")->fetchAll();

// Ambil data mata kuliah untuk dropdown
$mata_kuliah = $pdo->query("SELECT * FROM mata_kuliah ORDER BY nama_mk")->fetchAll();

// Data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $pdo->prepare("SELECT * FROM jadwal_kuliah WHERE id = ?");
    $edit_data->execute([$_GET['edit']]);
    $edit_data = $edit_data->fetch();
}
?>

<!-- Form Tambah/Edit -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <?= $edit_data ? 'Edit Jadwal' : 'Tambah Jadwal' ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mata Kuliah</label>
                    <select class="form-select" name="mata_kuliah_id" required>
                        <option value="">Pilih...</option>
                        <?php foreach ($mata_kuliah as $mk): ?>
                            <option value="<?= $mk['id'] ?>" <?= ($edit_data['mata_kuliah_id'] ?? '') == $mk['id'] ? 'selected' : '' ?>>
                                <?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Hari</label>
                    <select class="form-select" name="hari" required>
                        <option value="">Pilih...</option>
                        <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h): ?>
                            <option value="<?= $h ?>" <?= ($edit_data['hari'] ?? '') == $h ? 'selected' : '' ?>><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" class="form-control" name="jam_mulai" value="<?= $edit_data['jam_mulai'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" class="form-control" name="jam_selesai" value="<?= $edit_data['jam_selesai'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Ruang</label>
                    <input type="text" class="form-control" name="ruang" value="<?= $edit_data['ruang'] ?? '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $edit_data['kelas'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Semester</label>
                    <input type="number" class="form-control" name="semester" value="<?= $edit_data['semester'] ?? '' ?>" min="1" max="14" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text" class="form-control" name="tahun_ajaran" value="<?= $edit_data['tahun_ajaran'] ?? '2024/2025' ?>" placeholder="2024/2025" required>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="jadwal.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Kuliah</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Ruang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($jadwal as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['hari'] ?></td>
                        <td><?= formatJam($row['jam_mulai']) ?> - <?= formatJam($row['jam_selesai']) ?></td>
                        <td><?= $row['nama_mk'] ?></td>
                        <td><?= $row['kelas'] ?></td>
                        <td><?= $row['ruang'] ?></td>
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