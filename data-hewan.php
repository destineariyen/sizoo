<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

// Redirect to login if user session is not active
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_error'] = 'Anda harus login terlebih dahulu untuk mengakses halaman ini!';
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Retrieve session flash alerts if available
if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
if (isset($_SESSION['flash_error'])) {
    $error = $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}

// Process Animal Deletion - RESTRICTED TO ADMIN ONLY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $animalId = isset($_POST['id']) ? intval($_POST['id']) : 0;

        if ($animalId > 0) {
            try {
                // Retrieve image filename before database deletion
                $stmt = $pdo->prepare("SELECT foto FROM animals WHERE id = :id");
                $stmt->execute(['id' => $animalId]);
                $animal = $stmt->fetch();

                if ($animal) {
                    // Delete photo file if exists
                    $filePath = 'assets/images/' . $animal['foto'];
                    if (!empty($animal['foto']) && file_exists($filePath)) {
                        unlink($filePath);
                    }

                    // Delete database record
                    $deleteStmt = $pdo->prepare("DELETE FROM animals WHERE id = :id");
                    $deleteStmt->execute(['id' => $animalId]);

                    $_SESSION['flash_success'] = 'Data hewan dan fotonya berhasil dihapus!';
                } else {
                    $_SESSION['flash_error'] = 'Data hewan tidak ditemukan!';
                }
            } catch (PDOException $e) {
                $_SESSION['flash_error'] = 'Gagal menghapus data: ' . htmlspecialchars($e->getMessage());
            }
        }
    } else {
        $_SESSION['flash_error'] = 'Akses ditolak! Anda tidak memiliki izin untuk menghapus data.';
    }

    header('Location: data-hewan.php');
    exit;
}

// Fetch all animals
try {
    $stmt = $pdo->query("SELECT * FROM animals ORDER BY nama ASC");
    $animals = $stmt->fetchAll();

    // Fetch distinct species for dynamic select dropdown options
    $stmtSpecies = $pdo->query("SELECT DISTINCT spesies FROM animals ORDER BY spesies ASC");
    $allSpecies = $stmtSpecies->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $animals = [];
    $allSpecies = [];
    $error = 'Gagal mengambil data dari database: ' . htmlspecialchars($e->getMessage());
}

include 'includes/header.php';
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<!-- Alerts -->
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <span>
            <?php echo htmlspecialchars($error); ?>
        </span>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
        </svg>
        <span>
            <?php echo htmlspecialchars($success); ?>
        </span>
    </div>
<?php endif; ?>

<!-- Action & Search Bar -->
<div class="action-bar">
    <div class="search-filter-group">
        <!-- Live Keyword Search Input -->
        <div class="search-input-wrapper">
            <div class="search-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
            </div>
            <input type="text" id="search-hewan" class="form-control" placeholder="Cari nama hewan...">
        </div>

        <!-- Dynamic Species Filter Select -->
        <select id="filter-spesies" class="form-control" style="max-width: 220px;">
            <option value="">Semua Spesies</option>
            <?php foreach ($allSpecies as $spec): ?>
                <option value="<?php echo htmlspecialchars($spec); ?>">
                    <?php echo htmlspecialchars($spec); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Add Animal Trigger - Visible for Admin Only -->
    <?php if ($isAdmin): ?>
        <a href="tambah-hewan.php" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Daftarkan Hewan
        </a>
    <?php endif; ?>
</div>

<!-- Table View -->
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th style="width: 80px;">Foto</th>
                <th>Nama Hewan</th>
                <th>Spesies</th>
                <th style="width: 100px;">Kandang</th>
                <th style="width: 120px;">Umur</th>
                <th>Deskripsi</th>
                <?php if ($isAdmin): ?>
                    <th style="width: 180px; text-align: center;">Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (count($animals) > 0): ?>
                <?php foreach ($animals as $animal): ?>
                    <tr data-nama="<?php echo htmlspecialchars($animal['nama']); ?>"
                        data-spesies="<?php echo htmlspecialchars($animal['spesies']); ?>">
                        <td>
                            <img src="assets/images/<?php echo htmlspecialchars($animal['foto']); ?>"
                                alt="<?php echo htmlspecialchars($animal['nama']); ?>" class="animal-thumb">
                        </td>
                        <td>
                            <strong style="color: var(--text-dark);">
                                <?php echo htmlspecialchars($animal['nama']); ?>
                            </strong>
                        </td>
                        <td>
                            <span class="species-badge">
                                <?php echo htmlspecialchars($animal['spesies']); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo !empty($animal['kandang']) ? htmlspecialchars($animal['kandang']) : '-'; ?>
                        </td>
                        <td>
                            <?php echo $animal['umur']; ?> Tahun
                        </td>
                        <td>
                            <span style="font-size: 13px; color: var(--text-muted);">
                                <?php
                                $desc = htmlspecialchars($animal['deskripsi']);
                                echo (strlen($desc) > 80) ? substr($desc, 0, 77) . '...' : $desc;
                                ?>
                            </span>
                        </td>
                        <?php if ($isAdmin): ?>
                            <td>
                                <div class="action-buttons" style="justify-content: center;">
                                    <a href="edit-hewan.php?id=<?php echo $animal['id']; ?>" class="btn btn-success btn-sm"
                                        title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                        Edit
                                    </a>

                                    <form action="data-hewan.php" method="POST" style="display: inline;"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus hewan ini? Foto hewan juga akan terhapus.');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $animal['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6" />
                                                <path
                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                <line x1="14" y1="11" x2="14" y2="17" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?php echo $isAdmin ? '7' : '6'; ?>" class="empty-state">
                        <div class="empty-state-icon" style="display: flex; justify-content: center; margin-bottom: 15px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                                stroke="var(--text-muted)" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                        </div>
                        <div class="empty-state-title">Belum Ada Data Hewan</div>
                        <div class="empty-state-desc">Silakan tambahkan data hewan baru melalui tombol "Daftarkan Hewan".
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>