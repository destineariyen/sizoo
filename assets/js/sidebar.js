document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const toggleBtn = document.getElementById('sidebar-toggle');

    // Restore collapsible layout choice from browser cache
    if (localStorage.getItem('sidebar-collapsed') === 'true') {
        if (sidebar) sidebar.classList.add('collapsed');
        if (mainContent) mainContent.classList.add('expanded');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (sidebar) sidebar.classList.toggle('collapsed');
            if (mainContent) mainContent.classList.toggle('expanded');
            
            const isNowCollapsed = sidebar && sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebar-collapsed', isNowCollapsed ? 'true' : 'false');
        });
    }
});
