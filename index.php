<?php
require_once 'config/db.php';
include 'includes/header.php';

// Nama untuk greeting: pakai username dari session, huruf awal kapital
$greetingName = htmlspecialchars(ucfirst($_SESSION['username'] ?? 'Admin'));
$greetingRole = ($_SESSION['role'] ?? 'admin') === 'admin' ? 'Administrator' : 'Petugas';

// Fetch Statistics from Database using existing schemas
try {
    // 1. Total Animals
    $stmtAnimals = $pdo->query("SELECT COUNT(*) AS total FROM animals");
    $totalAnimals = $stmtAnimals->fetch()['total'];

    // 2. Total Categories (calculated dynamically as distinct spesies)
    $stmtSpeciesCount = $pdo->query("SELECT COUNT(DISTINCT spesies) AS total FROM animals");
    $totalCategories = $stmtSpeciesCount->fetch()['total'];

    // 3. Total Users
    $stmtUsers = $pdo->query("SELECT COUNT(*) AS total FROM users");
    $totalUsers = $stmtUsers->fetch()['total'];

    // 4. Fetch dynamic data for species population chart
    $stmtChart = $pdo->query("SELECT spesies, COUNT(*) AS jumlah FROM animals GROUP BY spesies ORDER BY jumlah DESC");
    $chartRows = $stmtChart->fetchAll();

    $chartLabels = [];
    $chartData = [];
    foreach ($chartRows as $row) {
        $chartLabels[] = $row['spesies'];
        $chartData[] = intval($row['jumlah']);
    }

    // 5. Recent Animals (Last 5 registered)
    $stmtRecent = $pdo->query("SELECT * FROM animals ORDER BY id DESC LIMIT 5");
    $recentAnimals = $stmtRecent->fetchAll();

} catch (PDOException $e) {
    $totalAnimals = 0;
    $totalCategories = 0;
    $totalUsers = 0;
    $chartLabels = [];
    $chartData = [];
    $recentAnimals = [];
    $dbError = "Gagal memuat visualisasi statistik: " . $e->getMessage();
}
?>

<!-- Welcome / Greeting Banner -->
<div class="welcome-banner">
    <div class="welcome-text">
        <h2>Hi,
            <?php echo $greetingName; ?> 👋
        </h2>
        <p>Welcome back to Zoo Management System</p>
    </div>
    <div class="welcome-role-badge">
        <?php echo $greetingRole; ?>
    </div>
</div>

<!-- Alert Notification if DB connection throws errors -->
<?php if (isset($dbError)): ?>
    <div class="alert alert-danger">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <span>
            <?php echo htmlspecialchars($dbError); ?>
        </span>
    </div>
<?php endif; ?>

<!-- Flash Alerts -->
<?php if (isset($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <span>
            <?php echo htmlspecialchars($_SESSION['flash_error']); ?>
        </span>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
        </svg>
        <span>
            <?php echo htmlspecialchars($_SESSION['flash_success']); ?>
        </span>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<!-- Stats Grid -->
<div class="stats-grid">
    <!-- Card: Total Animals -->
    <div class="stats-card">
        <div class="stats-info">
            <h4>Total Hewan</h4>
            <div class="stats-number">
                <?php echo $totalAnimals; ?>
            </div>
        </div>
        <div class="stats-icon blue">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2a5 5 0 0 0-5 5v3a5 5 0 0 0 10 0V7a5 5 0 0 0-5-5z" />
                <path d="M17 10h1a3 3 0 0 1 3 3v1a3 3 0 0 1-3 3h-1M6 10H5a3 3 0 0 0-3 3v1a3 3 0 0 0 3 3h1" />
                <path d="M7 22v-3a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v3" />
            </svg>
        </div>
    </div>

    <!-- Card: Total Categories -->
    <div class="stats-card">
        <div class="stats-info">
            <h4>Total Kategori</h4>
            <div class="stats-number">
                <?php echo $totalCategories; ?>
            </div>
        </div>
        <div class="stats-icon green">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
            </svg>
        </div>
    </div>

    <!-- Card: Total Users -->
    <div class="stats-card">
        <div class="stats-info">
            <h4>Total Pengguna</h4>
            <div class="stats-number">
                <?php echo $totalUsers; ?>
            </div>
        </div>
        <div class="stats-icon orange">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
        </div>
    </div>
</div>

<!-- Dashboard Grid (Chart + Recent Entries) -->
<div class="dashboard-grid">
    <!-- Chart.js Box -->
    <div class="dashboard-card">
        <div class="dashboard-card-title">
            <span>Distribusi Populasi Spesies</span>
            <span style="font-size: 11px; color: var(--text-muted); font-weight: 500;">Berdasarkan Jumlah Hewan</span>
        </div>

        <?php if ($totalAnimals > 0): ?>
            <div class="chart-wrap">
                <canvas id="populationChart"></canvas>
            </div>
        <?php else: ?>
            <div
                style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 260px; color: var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                    style="margin-bottom: 8px;">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                    <line x1="9" y1="17" x2="9" y2="10" />
                    <line x1="15" y1="17" x2="15" y2="14" />
                </svg>
                <p style="font-size: 13px;">Tidak ada data hewan untuk digambarkan.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Animals List -->
    <div class="dashboard-card">
        <div class="dashboard-card-title">Hewan Terakhir Terdaftar</div>
        <div class="quick-list">
            <?php if (count($recentAnimals) > 0): ?>
                <?php foreach ($recentAnimals as $animal): ?>
                    <div class="quick-list-item">
                        <img src="assets/images/<?php echo htmlspecialchars($animal['foto']); ?>"
                            alt="<?php echo htmlspecialchars($animal['nama']); ?>" class="quick-list-img">
                        <div class="quick-list-info">
                            <div class="quick-list-name">
                                <?php echo htmlspecialchars($animal['nama']); ?>
                            </div>
                            <div class="quick-list-species">
                                <?php echo htmlspecialchars($animal['spesies']); ?> &bull;
                                <?php echo $animal['umur']; ?> Thn
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px 0; color: var(--text-muted);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        style="margin-bottom: 10px;">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <p style="font-size: 13px;">Belum ada data hewan terdaftar.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// ============================================================
// Data dummy Testimoni Pengunjung
// (Bisa diganti dengan query ke tabel `testimonials` bila ada)
// ============================================================
$testimonials = [
    ['nama' => 'Rina Kartika', 'komentar' => 'Kebun binatangnya bersih dan hewannya lengkap! Anak-anak saya senang sekali.', 'rating' => 5, 'warna' => '#1B9C85'],
    ['nama' => 'Budi Santoso', 'komentar' => 'Pelayanan ramah, kandang tertata rapi. Recommended untuk liburan keluarga.', 'rating' => 5, 'warna' => '#FF8C42'],
    ['nama' => 'Siti Aminah', 'komentar' => 'Suka banget area gajah dan jerapahnya, edukatif buat anak-anak.', 'rating' => 4, 'warna' => '#1F2A44'],
    ['nama' => 'Andi Wijaya', 'komentar' => 'Harga tiket sepadan dengan fasilitas. Toilet dan area istirahat juga bersih.', 'rating' => 5, 'warna' => '#3B82F6'],
    ['nama' => 'Maya Putri', 'komentar' => 'Petugasnya informatif, banyak papan info soal konservasi hewan.', 'rating' => 4, 'warna' => '#EF4444'],
];

// ============================================================
// Data dummy Berita Hewan Terbaru
// (Bisa diganti dengan query ke tabel `news` bila ada; gambar
//  memakai foto yang sudah ada di assets/images sebagai contoh)
// ============================================================
$newsList = [
    [
        'judul' => 'Kelahiran Bayi Gajah Sumatera di Kebun Binatang',
        'deskripsi' => 'Seekor bayi gajah Sumatera lahir dengan sehat di kandang konservasi. Tim medis memantau kondisi induk dan anak secara intensif.',
        'tanggal' => '28 Juni 2026',
        'gambar' => 'gajah.png',
    ],
    [
        'judul' => 'Singa Afrika Menunjukkan Perilaku Baru di Habitat',
        'deskripsi' => 'Pengelola mencatat perubahan pola aktivitas singa jantan koleksi kebun binatang, diduga terkait penataan ulang area habitat.',
        'tanggal' => '20 Juni 2026',
        'gambar' => 'singa.png',
    ],
    [
        'judul' => 'Program Konservasi Jerapah Meningkat Tahun Ini',
        'deskripsi' => 'Populasi jerapah dalam program konservasi bertambah, didukung peningkatan kualitas pakan dan perluasan area jelajah.',
        'tanggal' => '10 Juni 2026',
        'gambar' => 'jerapah.png',
    ],
];
?>

<!-- Testimoni Pengunjung -->
<div class="section-title-row">
    <h3>Testimoni Pengunjung</h3>
    <span class="section-sub">Ulasan terbaru dari pengunjung</span>
</div>
<div class="testimonial-grid">
    <?php foreach ($testimonials as $t): ?>
        <div class="testimonial-card">
            <div class="testimonial-head">
                <div class="testimonial-avatar" style="background-color: <?php echo $t['warna']; ?>;">
                    <?php echo strtoupper(substr($t['nama'], 0, 1)); ?>
                </div>
                <div>
                    <div class="testimonial-name">
                        <?php echo htmlspecialchars($t['nama']); ?>
                    </div>
                    <div class="testimonial-stars">
                        <?php echo str_repeat('★', $t['rating']) . str_repeat('☆', 5 - $t['rating']); ?>
                    </div>
                </div>
            </div>
            <p class="testimonial-comment">&ldquo;
                <?php echo htmlspecialchars($t['komentar']); ?>&rdquo;
            </p>
        </div>
    <?php endforeach; ?>
</div>

<!-- Berita Hewan Terbaru -->
<div class="section-title-row">
    <h3>Berita Hewan Terbaru</h3>
    <span class="section-sub">Update seputar hewan koleksi</span>
</div>
<div class="news-grid">
    <?php foreach ($newsList as $n):
        $imgPath = 'assets/images/' . $n['gambar'];
        $imgExists = file_exists(__DIR__ . '/' . $imgPath);
        ?>
        <div class="news-card">
            <?php if ($imgExists): ?>
                <img class="news-thumb" src="<?php echo htmlspecialchars($imgPath); ?>"
                    alt="<?php echo htmlspecialchars($n['judul']); ?>">
            <?php else: ?>
                <div class="news-thumb-fallback">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <polyline points="21 15 16 10 5 21" />
                    </svg>
                </div>
            <?php endif; ?>
            <div class="news-body">
                <span class="news-date">
                    <?php echo htmlspecialchars($n['tanggal']); ?>
                </span>
                <div class="news-title">
                    <?php echo htmlspecialchars($n['judul']); ?>
                </div>
                <p class="news-desc">
                    <?php echo htmlspecialchars($n['deskripsi']); ?>
                </p>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Chart.js Setup script -->
<?php if ($totalAnimals > 0): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('populationChart').getContext('2d');

            // Inject PHP dynamic arrays
            const labels = <?php echo json_encode($chartLabels); ?>;
            const dataPoints = <?php echo json_encode($chartData); ?>;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Hewan',
                        data: dataPoints,
                        backgroundColor: 'rgba(27, 156, 133, 0.15)',
                        borderColor: 'rgba(27, 156, 133, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(27, 156, 133, 0.3)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1E293B',
                            titleColor: '#FFFFFF',
                            bodyColor: '#FFFFFF',
                            borderColor: '#E2E8F0',
                            borderWidth: 1,
                            cornerRadius: 6,
                            padding: 10
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#64748B',
                                font: {
                                    family: 'Outfit',
                                    size: 11
                                }
                            }
                        },
                        y: {
                            grid: {
                                color: '#E2E8F0',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#64748B',
                                font: {
                                    family: 'Outfit',
                                    size: 11
                                },
                                stepSize: 1
                            },
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>