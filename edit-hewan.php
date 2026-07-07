<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

// Access validation: Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['flash_error'] = 'Akses ditolak! Halaman ini hanya dapat diakses oleh Administrator.';
    header('Location: index.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    $_SESSION['flash_error'] = 'ID hewan tidak valid!';
    header('Location: data-hewan.php');
    exit;
}

// Fetch animal data
try {
    $stmt = $pdo->prepare("SELECT * FROM animals WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);
    $animal = $stmt->fetch();

    if (!$animal) {
        $_SESSION['flash_error'] = 'Data hewan tidak ditemukan!';
        header('Location: data-hewan.php');
        exit;
    }
} catch (PDOException $e) {
    die("Kesalahan database: " . htmlspecialchars($e->getMessage()));
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $spesies = isset($_POST['spesies']) ? trim($_POST['spesies']) : '';
    $kandang = isset($_POST['kandang']) ? strtoupper(trim($_POST['kandang'])) : '';
    $umur = isset($_POST['umur']) ? trim($_POST['umur']) : '';
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';

    // Validate inputs
    if (empty($nama) || empty($spesies) || empty($kandang) || empty($umur)) {
        $error = 'Nama, spesies, kode kandang, dan umur wajib diisi!';
    } elseif (mb_strlen($nama) > 100) {
        $error = 'Nama hewan maksimal 100 karakter!';
    } elseif (mb_strlen($spesies) > 100) {
        $error = 'Spesies / jenis maksimal 100 karakter!';
    } elseif (!preg_match('/^[A-Z]{1,3}[0-9]{1,4}$/', $kandang)) {
        $error = 'Format kode kandang tidak valid! Gunakan huruf awal spesies diikuti angka, contoh: J1.';
    } elseif (!is_numeric($umur) || intval($umur) < 0 || intval($umur) > 200) {
        $error = 'Umur harus berupa angka positif yang wajar (0-200 tahun)!';
    } else {
        $photoName = $animal['foto']; // Default to current photo
        $isUploadOk = true;

        // Check if a new file is uploaded
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['foto'];
            $fileName = $file['name'];
            $fileTmpName = $file['tmp_name'];
            $fileSize = $file['size'];
            $fileError = $file['error'];

            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png'];

            if (!in_array($fileExt, $allowedExts)) {
                $error = 'Format file tidak valid! Hanya JPG, JPEG, dan PNG.';
                $isUploadOk = false;
            } elseif ($fileSize > 1024 * 1024) { // 1MB Limit
                $error = 'Ukuran file terlalu besar! Maksimal 1MB.';
                $isUploadOk = false;
            } elseif ($fileError !== UPLOAD_ERR_OK) {
                $error = 'Gagal mengunggah file. Silakan coba lagi.';
                $isUploadOk = false;
            } else {
                // Ensure directory
                $targetDir = 'assets/images/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }

                $photoName = uniqid('animal_', true) . '.' . $fileExt;
                $targetFilePath = $targetDir . $photoName;

                if (move_uploaded_file($fileTmpName, $targetFilePath)) {
                    // Success upload, delete old file
                    $oldFilePath = $targetDir . $animal['foto'];
                    if (!empty($animal['foto']) && file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                } else {
                    $error = 'Gagal menyimpan file baru di server.';
                    $isUploadOk = false;
                }
            }
        }

        if ($isUploadOk) {
            try {
                $sql = "UPDATE animals SET nama = :nama, spesies = :spesies, kandang = :kandang, umur = :umur, deskripsi = :deskripsi, foto = :foto WHERE id = :id";
                $updateStmt = $pdo->prepare($sql);
                $updateStmt->execute([
                    'nama' => $nama,
                    'spesies' => $spesies,
                    'kandang' => $kandang,
                    'umur' => intval($umur),
                    'deskripsi' => $deskripsi,
                    'foto' => $photoName,
                    'id' => $id
                ]);

                $_SESSION['flash_success'] = 'Data hewan berhasil diperbarui!';
                header('Location: data-hewan.php');
                exit;
            } catch (PDOException $e) {
                // Cleanup uploaded file on DB query failure
                if ($photoName !== $animal['foto']) {
                    $uploadedPath = 'assets/images/' . $photoName;
                    if (file_exists($uploadedPath)) {
                        unlink($uploadedPath);
                    }
                }
                $error = 'Gagal memperbarui database: ' . htmlspecialchars($e->getMessage());
            }
        }
    }
}

// Fetch existing cage/kandang codes (excluding this animal) for auto-suggestion
try {
    $stmtKandang = $pdo->prepare("SELECT kandang FROM animals WHERE kandang != '' AND id != :id");
    $stmtKandang->execute(['id' => $id]);
    $existingKandang = $stmtKandang->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $existingKandang = [];
}

include 'includes/header.php';
?>

<div class="dashboard-card form-page-card">
    <div class="dashboard-card-title">
        <span>Edit Informasi Hewan</span>
        <a href="data-hewan.php" class="btn btn-secondary btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12" />
                <polyline points="12 19 5 12 12 5" />
            </svg>
            Batal
        </a>
    </div>

    <!-- Alert Notifications -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>
                <?php echo htmlspecialchars($error); ?>
            </span>
        </div>
    <?php endif; ?>

    <!-- Animal Form -->
    <form action="edit-hewan.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data" id="animalForm"
        data-mode="edit">
        <div class="form-group">
            <label for="nama">Nama Hewan</label>
            <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: Boni"
                value="<?php echo htmlspecialchars($animal['nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="spesies">Spesies / Jenis</label>
            <input type="text" id="spesies" name="spesies" class="form-control" placeholder="Contoh: Gajah"
                value="<?php echo htmlspecialchars($animal['spesies']); ?>" required>
            <span class="form-hint">Ketik spesies dulu, kode kandang akan disarankan otomatis di bawah.</span>
        </div>

        <div class="form-group">
            <label for="kandang">Kode Kandang</label>
            <input type="text" id="kandang" name="kandang" class="form-control"
                placeholder="Contoh: J1 (huruf awal spesies + nomor urut)" maxlength="10"
                value="<?php echo htmlspecialchars($animal['kandang']); ?>" required>
            <span class="form-hint">Format: huruf awal spesies diikuti angka, contoh Jerapah &rarr; J1, Gajah &rarr;
                G1.</span>
        </div>

        <div class="form-group">
            <label for="umur">Umur (Tahun)</label>
            <input type="number" id="umur" name="umur" class="form-control" min="0" placeholder="Contoh: 5"
                value="<?php echo htmlspecialchars($animal['umur']); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi & Catatan Kesehatan</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control"
                placeholder="Tuliskan catatan kondisi fisik..."><?php echo htmlspecialchars($animal['deskripsi']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Foto Hewan</label>

            <!-- Display current photo -->
            <div style="margin-bottom: 15px;">
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 5px;">Foto Saat Ini:</p>
                <img src="assets/images/<?php echo htmlspecialchars($animal['foto']); ?>" alt="Foto Sekarang"
                    style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid var(--light-gray);">
            </div>

            <div class="file-upload-wrapper">
                <div class="file-upload-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <polyline points="21 15 16 10 5 21" />
                    </svg>
                </div>
                <div class="file-upload-text">Pilih Foto Baru untuk Mengganti (Opsional)</div>
                <div class="file-upload-info">Hanya file JPG, JPEG, atau PNG dengan ukuran maksimal 1MB</div>
                <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
                <img id="preview-image" src="#" alt="Preview Foto" class="file-preview">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px;">
            <a href="data-hewan.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>

<!-- Existing cage/kandang codes, used by validation.js to auto-suggest the next code -->
<script>
    window.existingKandangCodes = <?php echo json_encode($existingKandang); ?>;
    window.currentKandangCode = <?php echo json_encode($animal['kandang']); ?>;
</script>

<?php include 'includes/footer.php'; ?>