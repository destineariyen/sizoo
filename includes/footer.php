<!-- App Footer -->
<footer class="app-footer">
    <p>SI-ZOO 2026 | Sistem Manajemen Kebun Binatang &mdash; oleh Destine Ariyen</p>
</footer>
</main>
</div>

<!-- Global Layout Collapsible Sidebar Script -->
<script src="assets/js/sidebar.js"></script>

<!-- Conditional JS Script Asset Loading -->
<?php if ($current_page === 'index.php'): ?>
    <!-- Load Chart.js CDN dynamically -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php elseif ($current_page === 'tambah-hewan.php' || $current_page === 'edit-hewan.php'): ?>
    <script src="assets/js/validation.js"></script>
<?php elseif ($current_page === 'data-hewan.php'): ?>
    <script src="assets/js/search.js"></script>
<?php endif; ?>

</body>

</html>