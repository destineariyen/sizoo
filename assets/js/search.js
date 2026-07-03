document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-hewan');
    const filterSpesies = document.getElementById('filter-spesies');
    const tableBody = document.querySelector('.table tbody');
    const tableRows = document.querySelectorAll('.table tbody tr');
    
    // Check if table exists
    if (!tableBody) return;

    // Create a dynamic "No Results" row to append if search has zero matches
    let emptyRow = document.getElementById('no-results-row');
    if (!emptyRow) {
        emptyRow = document.createElement('tr');
        emptyRow.id = 'no-results-row';
        emptyRow.style.display = 'none';
        emptyRow.innerHTML = `
            <td colspan="6" class="empty-state">
                <div class="empty-state-icon" style="display: flex; justify-content: center; margin-bottom: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <div class="empty-state-title" style="font-weight: 600; color: var(--dark-navy);">Data Tidak Ditemukan</div>
                <div class="empty-state-desc" style="font-size: 13px; color: var(--text-muted);">Tidak ada hewan yang cocok dengan pencarian atau filter Anda.</div>
            </td>
        `;
        tableBody.appendChild(emptyRow);
    }

    function performFiltering() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const speciesVal = filterSpesies ? filterSpesies.value.toLowerCase().trim() : '';
        
        let visibleCount = 0;

        tableRows.forEach(row => {
            // Skip the helper no-results row itself
            if (row.id === 'no-results-row') return;

            const name = row.getAttribute('data-nama') ? row.getAttribute('data-nama').toLowerCase() : '';
            const species = row.getAttribute('data-spesies') ? row.getAttribute('data-spesies').toLowerCase() : '';

            const matchesQuery = name.includes(query);
            const matchesSpecies = (speciesVal === '' || species === speciesVal);

            if (matchesQuery && matchesSpecies) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Toggle "No Results" state visibility
        if (visibleCount === 0) {
            emptyRow.style.display = '';
        } else {
            emptyRow.style.display = 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', performFiltering);
    }
    
    if (filterSpesies) {
        filterSpesies.addEventListener('change', performFiltering);
    }
});
