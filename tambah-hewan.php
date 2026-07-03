<?php
require_once 'config/db.php';
include 'includes/header.php';

// Access validation: Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['flash_error'] = 'Akses ditolak! Halaman ini hanya dapat diakses oleh Administrator.';
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $spesies = isset($_POST['spesies']) ? trim($_POST['spesies']) : '';
    $umur = isset($_POST['umur']) ? trim($_POST['umur']) : '';
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';

    // Serverside Validation
    if (empty($nama) || empty($spesies) || empty($umur)) {
        $error = 'Nama, spesies, dan umur wajib diisi!';
    } elseif (!is_numeric($umur) || intval($umur) < 0) {
        $error = 'Umur harus berupa angka positif!';
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
        $error = 'Foto hewan wajib diunggah!';
    } else {
        $file = $_FILES['foto'];
        $fileName = $file['name'];
        $fileTmpName = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileError = $file['error'];

        // Extract and check extension
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png'];

        if (!in_array($fileExt, $allowedExts)) {
            $error = 'Format file tidak diizinkan! Hanya JPG, JPEG, dan PNG.';
        } elseif ($fileSize > 1024 * 1024) { // 1MB limit
            $error = 'Ukuran file terlalu besar! Maksimal adalah 1MB.';
        } elseif ($fileError !== UPLOAD_ERR_OK) {
            $error = 'Terjadi kesalahan saat mengunggah file. Silakan coba lagi.';
        } else {
            // Ensure target directory exists
            $targetDir = 'assets/images/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // Generate unique name for the file
            $newFileName = uniqid('animal_', true) . '.' . $fileExt;
            $targetFilePath = $targetDir . $newFileName;

            if (move_uploaded_file($fileTmpName, $targetFilePath)) {
                try {
                    $sql = "INSERT INTO animals (nama, spesies, umur, deskripsi, foto) VALUES (:nama, :spesies, :umur, :deskripsi, :foto)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'nama' => $nama,
                        'spesies' => $spesies,
                        'umur' => intval($umur),
                        'deskripsi' => $deskripsi,
                        'foto' => $newFileName
                    ]);
                    
                    $success = 'Data hewan berhasil ditambahkan!';
                    // Clear post data
                    $nama = $spesies = $umur = $deskripsi = '';
                } catch (PDOException $e) {
                    // Remove uploaded file if database query fails
                    if (file_exists($targetFilePath)) {
                        unlink($targetFilePath);
                    }
                    $error = 'Gagal menyimpan data ke database: ' . htmlspecialchars($e->getMessage());
                }
            } else {
                $error = 'Gagal menyimpan gambar di server.';
            }
        }
    }
}
?>

<div class="dashboard-card" style="max-width: 800px; margin: 0 auto;">
    <div class="dashboard-card-title">
        <span>Form Registrasi Hewan Baru</span>
        <a href="data-hewan.php" class="btn btn-secondary btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            Kembali
        </a>
    </div>

    <!-- Alert Notifications -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
            <span><?php echo htmlspecialchars($success); ?></span>
        </div>
    <?php endif; ?>

    <!-- Animal Form -->
    <form action="tambah-hewan.php" method="POST" enctype="multipart/form-data" id="animalForm" data-mode="create">
        <div class="form-group">
            <label for="nama">Nama Hewan</label>
            <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: Boni, Rocky, Bruno" value="<?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="spesies">Spesies / Jenis</label>
            <input type="text" id="spesies" name="spesies" class="form-control" placeholder="Contoh: Gajah Sumatera, Singa Afrika, Harimau" value="<?php echo isset($spesies) ? htmlspecialchars($spesies) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="umur">Umur (Tahun)</label>
            <input type="number" id="umur" name="umur" class="form-control" min="0" placeholder="Contoh: 5" value="<?php echo isset($umur) ? htmlspecialchars($umur) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi & Catatan Kesehatan</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Tuliskan catatan kondisi fisik, makanan, dan perilaku hewan..."><?php echo isset($deskripsi) ? htmlspecialchars($deskripsi) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label>Foto Hewan</label>
            <div class="file-upload-wrapper">
                <div class="file-upload-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                    </svg>
                </div>
                <div class="file-upload-text">Pilih atau Seret Foto Hewan di Sini</div>
                <div class="file-upload-info">Hanya file JPG, JPEG, atau PNG dengan ukuran maksimal 1MB</div>
                <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" required>
                <img id="preview-image" src="#" alt="Preview Foto" class="file-preview">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px;">
            <button type="reset" class="btn btn-secondary" onclick="document.getElementById('preview-image').style.display='none'">Reset Form</button>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
