<?php
$page_title = 'Manajemen Prodi';
require_once 'includes/header.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
    $fakultas_id = $_POST['fakultas_id'];
    $kode_prodi = sanitize($_POST['kode_prodi']);
    $nama_prodi = sanitize($_POST['nama_prodi']);
    $jenjang = $_POST['jenjang'];
    $kaprodi = sanitize($_POST['kaprodi']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO prodi (fakultas_id, kode_prodi, nama_prodi, jenjang, kaprodi) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$fakultas_id, $kode_prodi, $nama_prodi, $jenjang, $kaprodi]);
        $_SESSION['success'] = 'Data prodi berhasil ditambahkan!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan data: ' . $e->getMessage();
    }
    redirect('prodi.php');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $fakultas_id = $_POST['fakultas_id'];
    $kode_prodi = sanitize($_POST['kode_prodi']);
    $nama_prodi = sanitize($_POST['nama_prodi']);
    $jenjang = $_POST['jenjang'];
    $kaprodi = sanitize($_POST['kaprodi']);
    
    try {
        $stmt = $pdo->prepare("UPDATE prodi SET fakultas_id=?, kode_prodi=?, nama_prodi=?, jenjang=?, kaprodi=? WHERE id=?");
        $stmt->execute([$fakultas_id, $kode_prodi, $nama_prodi, $jenjang, $kaprodi, $id]);
        $_SESSION['success'] = 'Data prodi berhasil diupdate!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal update data: ' . $e->getMessage();
    }
    redirect('prodi.php');
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $pdo->prepare("DELETE FROM prodi WHERE id = ?")->execute([$id]);
        $_SESSION['success'] = 'Data prodi berhasil dihapus!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal hapus data: ' . $e->getMessage();
    }
    redirect('prodi.php');
}

// Ambil data prodi
$prodi = $pdo->query("
    SELECT p.*, f.nama_fakultas 
    FROM prodi p 
    JOIN fakultas f ON p.fakultas_id = f.id 
    ORDER BY f.nama_fakultas, p.nama_prodi
")->fetchAll();

// Ambil data fakultas untuk dropdown
$fakultas = $pdo->query("SELECT * FROM fakultas ORDER BY nama_fakultas")->fetchAll();

// Data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $pdo->prepare("SELECT * FROM prodi WHERE id = ?");
    $edit_data->execute([$_GET['edit']]);
    $edit_data = $edit_data->fetch();
}
?>

<!-- Form Tambah/Edit -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <?= $edit_data ? 'Edit Program Studi' : 'Tambah Program Studi' ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fakultas</label>
                    <select class="form-select" name="fakultas_id" required>
                        <option value="">Pilih Fakultas...</option>
                        <?php foreach ($fakultas as $f): ?>
                            <option value="<?= $f['id'] ?>" <?= ($edit_data['fakultas_id'] ?? '') == $f['id'] ? 'selected' : '' ?>>
                                <?= $f['nama_fakultas'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Program Studi</label>
                    <input type="text" class="form-control" name="kode_prodi" value="<?= $edit_data['kode_prodi'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Program Studi</label>
                    <input type="text" class="form-control" name="nama_prodi" value="<?= $edit_data['nama_prodi'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenjang</label>
                    <select class="form-select" name="jenjang" required>
                        <option value="">Pilih Jenjang...</option>
                        <option value="D3" <?= ($edit_data['jenjang'] ?? '') == 'D3' ? 'selected' : '' ?>>D3</option>
                        <option value="S1" <?= ($edit_data['jenjang'] ?? '') == 'S1' ? 'selected' : '' ?>>S1</option>
                        <option value="S2" <?= ($edit_data['jenjang'] ?? '') == 'S2' ? 'selected' : '' ?>>S2</option>
                        <option value="S3" <?= ($edit_data['jenjang'] ?? '') == 'S3' ? 'selected' : '' ?>>S3</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Ketua Program Studi</label>
                    <input type="text" class="form-control" name="kaprodi" value="<?= $edit_data['kaprodi'] ?? '' ?>">
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="prodi.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Program Studi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Fakultas</th>
                        <th>Kode Prodi</th>
                        <th>Nama Program Studi</th>
                        <th>Jenjang</th>
                        <th>Kaprodi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($prodi)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data program studi</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($prodi as $i => $p): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($p['nama_fakultas']) ?></td>
                                <td><?= htmlspecialchars($p['kode_prodi']) ?></td>
                                <td><?= htmlspecialchars($p['nama_prodi']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $p['jenjang'] == 'D3' ? 'info' : ($p['jenjang'] == 'S1' ? 'primary' : ($p['jenjang'] == 'S2' ? 'warning' : 'danger')) ?>">
                                        <?= $p['jenjang'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($p['kaprodi']) ?></td>
                                <td>
                                    <a href="?edit=<?= $p['id'] ?>" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')" data-bs-toggle="tooltip" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>