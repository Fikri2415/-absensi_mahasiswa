<?php
$page_title = 'Data Mata Kuliah';
require_once 'includes/header.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
    $kode_mk = sanitize($_POST['kode_mk']);
    $nama_mk = sanitize($_POST['nama_mk']);
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];
    $prodi_id = $_POST['prodi_id'];
    $dosen_pengampu = sanitize($_POST['dosen_pengampu']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, prodi_id, dosen_pengampu) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kode_mk, $nama_mk, $sks, $semester, $prodi_id, $dosen_pengampu]);
        $_SESSION['success'] = 'Data mata kuliah berhasil ditambahkan!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan data: ' . $e->getMessage();
    }
    redirect('mata_kuliah.php');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $kode_mk = sanitize($_POST['kode_mk']);
    $nama_mk = sanitize($_POST['nama_mk']);
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];
    $prodi_id = $_POST['prodi_id'];
    $dosen_pengampu = sanitize($_POST['dosen_pengampu']);
    
    try {
        $stmt = $pdo->prepare("UPDATE mata_kuliah SET kode_mk=?, nama_mk=?, sks=?, semester=?, prodi_id=?, dosen_pengampu=? WHERE id=?");
        $stmt->execute([$kode_mk, $nama_mk, $sks, $semester, $prodi_id, $dosen_pengampu, $id]);
        $_SESSION['success'] = 'Data mata kuliah berhasil diupdate!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal update data: ' . $e->getMessage();
    }
    redirect('mata_kuliah.php');
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $pdo->prepare("DELETE FROM mata_kuliah WHERE id = ?")->execute([$id]);
        $_SESSION['success'] = 'Data mata kuliah berhasil dihapus!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal hapus data: ' . $e->getMessage();
    }
    redirect('mata_kuliah.php');
}

// Ambil data
$mata_kuliah = $pdo->query("
    SELECT mk.*, p.nama_prodi 
    FROM mata_kuliah mk 
    JOIN prodi p ON mk.prodi_id = p.id 
    ORDER BY mk.semester, mk.nama_mk
")->fetchAll();

$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")->fetchAll();

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $pdo->prepare("SELECT * FROM mata_kuliah WHERE id = ?");
    $edit_data->execute([$_GET['edit']]);
    $edit_data = $edit_data->fetch();
}
?>

<!-- Form -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <?= $edit_data ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Mata Kuliah</label>
                    <input type="text" class="form-control" name="kode_mk" value="<?= $edit_data['kode_mk'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" class="form-control" name="nama_mk" value="<?= $edit_data['nama_mk'] ?? '' ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">SKS</label>
                    <input type="number" class="form-control" name="sks" value="<?= $edit_data['sks'] ?? '' ?>" min="1" max="6" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Semester</label>
                    <input type="number" class="form-control" name="semester" value="<?= $edit_data['semester'] ?? '' ?>" min="1" max="14" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Program Studi</label>
                    <select class="form-select" name="prodi_id" required>
                        <option value="">Pilih...</option>
                        <?php foreach ($prodi as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($edit_data['prodi_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                                <?= $p['nama_prodi'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Dosen Pengampu</label>
                    <input type="text" class="form-control" name="dosen_pengampu" value="<?= $edit_data['dosen_pengampu'] ?? '' ?>">
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="mata_kuliah.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Kuliah</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Prodi</th>
                        <th>Dosen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($mata_kuliah as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['kode_mk'] ?></td>
                        <td><?= $row['nama_mk'] ?></td>
                        <td><?= $row['sks'] ?></td>
                        <td><?= $row['semester'] ?></td>
                        <td><?= $row['nama_prodi'] ?></td>
                        <td><?= $row['dosen_pengampu'] ?></td>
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