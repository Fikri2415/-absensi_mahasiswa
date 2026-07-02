<?php
$page_title = 'Data Mahasiswa';
require_once 'includes/header.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
    $nim = sanitize($_POST['nim']);
    $nama = sanitize($_POST['nama']);
    $tempat_lahir = sanitize($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = sanitize($_POST['alamat']);
    $no_telp = sanitize($_POST['no_telp']);
    $email = sanitize($_POST['email']);
    $prodi_id = $_POST['prodi_id'];
    $kelas = sanitize($_POST['kelas']);
    $tahun_masuk = $_POST['tahun_masuk'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telp, email, prodi_id, kelas, tahun_masuk) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nim, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $alamat, $no_telp, $email, $prodi_id, $kelas, $tahun_masuk]);
        $_SESSION['success'] = 'Data mahasiswa berhasil ditambahkan!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan data: ' . $e->getMessage();
    }
    redirect('mahasiswa.php');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nim = sanitize($_POST['nim']);
    $nama = sanitize($_POST['nama']);
    $tempat_lahir = sanitize($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = sanitize($_POST['alamat']);
    $no_telp = sanitize($_POST['no_telp']);
    $email = sanitize($_POST['email']);
    $prodi_id = $_POST['prodi_id'];
    $kelas = sanitize($_POST['kelas']);
    $tahun_masuk = $_POST['tahun_masuk'];
    $status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("UPDATE mahasiswa SET nim=?, nama=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, alamat=?, no_telp=?, email=?, prodi_id=?, kelas=?, tahun_masuk=?, status=? WHERE id=?");
        $stmt->execute([$nim, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $alamat, $no_telp, $email, $prodi_id, $kelas, $tahun_masuk, $status, $id]);
        $_SESSION['success'] = 'Data mahasiswa berhasil diupdate!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal update data: ' . $e->getMessage();
    }
    redirect('mahasiswa.php');
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?")->execute([$id]);
        $_SESSION['success'] = 'Data mahasiswa berhasil dihapus!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal hapus data: ' . $e->getMessage();
    }
    redirect('mahasiswa.php');
}

// Ambil data mahasiswa
$mahasiswa = $pdo->query("
    SELECT m.*, p.nama_prodi 
    FROM mahasiswa m 
    JOIN prodi p ON m.prodi_id = p.id 
    ORDER BY m.nama
")->fetchAll();

// Ambil data prodi untuk dropdown
$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")->fetchAll();

// Data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_data = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
    $edit_data->execute([$id]);
    $edit_data = $edit_data->fetch();
}
?>

<!-- Form Tambah/Edit -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <?= $edit_data ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa' ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" class="form-control" name="nim" value="<?= $edit_data['nim'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" value="<?= $edit_data['nama'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" name="tempat_lahir" value="<?= $edit_data['tempat_lahir'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tanggal_lahir" value="<?= $edit_data['tanggal_lahir'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select class="form-select" name="jenis_kelamin" required>
                        <option value="">Pilih...</option>
                        <option value="Laki-laki" <?= ($edit_data['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= ($edit_data['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Program Studi</label>
                    <select class="form-select" name="prodi_id" required>
                        <option value="">Pilih...</option>
                        <?php foreach ($prodi as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($edit_data['prodi_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                                <?= $p['nama_prodi'] ?> (<?= $p['jenjang'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= $edit_data['kelas'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Masuk</label>
                    <input type="number" class="form-control" name="tahun_masuk" value="<?= $edit_data['tahun_masuk'] ?? date('Y') ?>" min="2000" max="2030" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" name="no_telp" value="<?= $edit_data['no_telp'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= $edit_data['email'] ?? '' ?>">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="2"><?= $edit_data['alamat'] ?? '' ?></textarea>
                </div>
                <?php if ($edit_data): ?>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="aktif" <?= $edit_data['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="cuti" <?= $edit_data['status'] == 'cuti' ? 'selected' : '' ?>>Cuti</option>
                        <option value="lulus" <?= $edit_data['status'] == 'lulus' ? 'selected' : '' ?>>Lulus</option>
                        <option value="dropout" <?= $edit_data['status'] == 'dropout' ? 'selected' : '' ?>>Dropout</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="mahasiswa.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Mahasiswa</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($mahasiswa as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nim'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['nama_prodi'] ?></td>
                        <td><?= $row['kelas'] ?></td>
                        <td>
                            <span class="badge bg-<?= $row['status'] == 'aktif' ? 'success' : ($row['status'] == 'lulus' ? 'info' : 'secondary') ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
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