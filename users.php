<?php
$page_title = 'Manajemen Users';
require_once 'includes/header.php';

// Proses Tambah
if (isset($_POST['tambah'])) {
    $username = sanitize($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    $level = $_POST['level'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, email, level) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password, $nama_lengkap, $email, $level]);
        $_SESSION['success'] = 'User berhasil ditambahkan!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal menambahkan user: ' . $e->getMessage();
    }
    redirect('users.php');
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $username = sanitize($_POST['username']);
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    $level = $_POST['level'];
    $is_active = $_POST['is_active'];
    
    try {
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, nama_lengkap=?, email=?, level=?, is_active=? WHERE id=?");
            $stmt->execute([$username, $password, $nama_lengkap, $email, $level, $is_active, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username=?, nama_lengkap=?, email=?, level=?, is_active=? WHERE id=?");
            $stmt->execute([$username, $nama_lengkap, $email, $level, $is_active, $id]);
        }
        $_SESSION['success'] = 'User berhasil diupdate!';
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Gagal update user: ' . $e->getMessage();
    }
    redirect('users.php');
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($id != $_SESSION['user_id']) {
        try {
            $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
            $_SESSION['success'] = 'User berhasil dihapus!';
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Gagal hapus user: ' . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = 'Tidak bisa menghapus akun sendiri!';
    }
    redirect('users.php');
}

// Ambil data
$users = $pdo->query("SELECT * FROM users ORDER BY nama_lengkap")->fetchAll();

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $edit_data->execute([$_GET['edit']]);
    $edit_data = $edit_data->fetch();
}
?>

<!-- Form -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <?= $edit_data ? 'Edit User' : 'Tambah User' ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" value="<?= $edit_data['username'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama_lengkap" value="<?= $edit_data['nama_lengkap'] ?? '' ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password <?= $edit_data ? '(Kosongkan jika tidak diubah)' : '' ?></label>
                    <input type="password" class="form-control" name="password" <?= $edit_data ? '' : 'required' ?>>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= $edit_data['email'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Level</label>
                    <select class="form-select" name="level" required>
                        <option value="admin" <?= ($edit_data['level'] ?? '') == 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="dosen" <?= ($edit_data['level'] ?? '') == 'dosen' ? 'selected' : '' ?>>Dosen</option>
                    </select>
                </div>
                <?php if ($edit_data): ?>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="is_active">
                        <option value="1" <?= $edit_data['is_active'] ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= !$edit_data['is_active'] ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="users.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($users as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['username'] ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><span class="badge bg-<?= $row['level'] == 'admin' ? 'primary' : 'info' ?>"><?= ucfirst($row['level']) ?></span></td>
                        <td>
                            <span class="badge bg-<?= $row['is_active'] ? 'success' : 'danger' ?>">
                                <?= $row['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td><?= $row['last_login'] ? date('d-m-Y H:i', strtotime($row['last_login'])) : '-' ?></td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($row['id'] != $_SESSION['user_id']): ?>
                            <button class="btn btn-sm btn-danger delete-btn" data-href="?delete=<?= $row['id'] ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>