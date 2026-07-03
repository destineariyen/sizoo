document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('animalForm');
    const fileInput = document.getElementById('foto');
    const previewImg = document.getElementById('preview-image');
    
    // Live image preview & fast client validation
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const fileSizeMB = file.size / 1024 / 1024;
                const fileType = file.type;
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];

                // Check file type
                if (!allowedTypes.includes(fileType)) {
                    alert('Format file tidak valid! Harap pilih gambar dengan format JPG, JPEG, atau PNG.');
                    this.value = '';
                    if (previewImg) previewImg.style.display = 'none';
                    return;
                }

                // Check file size (1MB limit)
                if (fileSizeMB > 1) {
                    alert('Ukuran file terlalu besar! Maksimum ukuran file adalah 1MB.');
                    this.value = '';
                    if (previewImg) previewImg.style.display = 'none';
                    return;
                }

                // Load preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImg) {
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'inline-block';
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Submit Validation
    if (form) {
        form.addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const spesies = document.getElementById('spesies').value.trim();
            const umur = document.getElementById('umur').value.trim();
            const isEditMode = form.getAttribute('data-mode') === 'edit';

            if (!nama) {
                alert('Nama hewan tidak boleh kosong!');
                e.preventDefault();
                return;
            }

            if (!spesies) {
                alert('Spesies hewan tidak boleh kosong!');
                e.preventDefault();
                return;
            }

            if (!umur || isNaN(umur) || parseInt(umur) < 0) {
                alert('Umur harus diisi dengan angka positif!');
                e.preventDefault();
                return;
            }

            // Image is mandatory on Create, optional on Update (Edit)
            if (!isEditMode && (!fileInput || fileInput.files.length === 0)) {
                alert('Silakan unggah foto hewan terlebih dahulu!');
                e.preventDefault();
                return;
            }
        });
    }
});
