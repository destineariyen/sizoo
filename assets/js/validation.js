document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('animalForm');
    const fileInput = document.getElementById('foto');
    const previewImg = document.getElementById('preview-image');
    const spesiesInput = document.getElementById('spesies');
    const kandangInput = document.getElementById('kandang');

    if (!form) return;

    const isEditMode = form.getAttribute('data-mode') === 'edit';

    // List of kandang codes already used by other animals (injected by PHP)
    const existingKandangCodes = Array.isArray(window.existingKandangCodes) ? window.existingKandangCodes : [];
    const kandangPattern = /^[A-Za-z]{1,3}[0-9]{1,4}$/;

    let kandangDirty = false; // becomes true once the user manually edits the kode kandang field
    let isAutoFilling = false; // guards the programmatic value changes below

    // In edit mode the field already has a value on page load, so we should
    // not silently overwrite it just because the species field is re-focused.
    if (kandangInput && kandangInput.value.trim() !== '') {
        kandangDirty = true;
    }

    // ------------------------------------------------------------------
    // Inline error helpers
    // ------------------------------------------------------------------
    function showError(input, message) {
        if (!input) return;
        input.classList.add('is-invalid');

        let errorEl = input.parentElement.querySelector('.field-error');
        if (!errorEl) {
            errorEl = document.createElement('span');
            errorEl.className = 'field-error';
            input.insertAdjacentElement('afterend', errorEl);
        }
        errorEl.textContent = message;
    }

    function clearError(input) {
        if (!input) return;
        input.classList.remove('is-invalid');
        const errorEl = input.parentElement.querySelector('.field-error');
        if (errorEl) errorEl.remove();
    }

    // Clear a field's error as soon as the user starts fixing it
    [document.getElementById('nama'), spesiesInput, kandangInput, document.getElementById('umur'), fileInput].forEach(function (el) {
        if (!el) return;
        const evt = (el.type === 'file') ? 'change' : 'input';
        el.addEventListener(evt, function () { clearError(el); });
    });

    // ------------------------------------------------------------------
    // Kode Kandang auto-suggestion (e.g. Jerapah -> J1, Gajah -> G1)
    // ------------------------------------------------------------------
    function suggestKandangCode(spesiesValue) {
        const trimmed = spesiesValue.trim();
        if (!trimmed) return '';

        // Take the first alphabetic character of the species name as the cage prefix
        const match = trimmed.match(/[A-Za-z]/);
        if (!match) return '';
        const letter = match[0].toUpperCase();

        let maxNumber = 0;
        existingKandangCodes.forEach(function (code) {
            if (typeof code !== 'string') return;
            const upperCode = code.toUpperCase();
            if (upperCode.startsWith(letter)) {
                const numPart = upperCode.slice(letter.length);
                const num = parseInt(numPart, 10);
                if (!isNaN(num) && num > maxNumber) {
                    maxNumber = num;
                }
            }
        });

        return letter + (maxNumber + 1);
    }

    if (spesiesInput && kandangInput) {
        spesiesInput.addEventListener('input', function () {
            if (kandangDirty) return; // respect a code the user already typed themselves
            const suggestion = suggestKandangCode(this.value);
            if (suggestion) {
                isAutoFilling = true;
                kandangInput.value = suggestion;
                clearError(kandangInput);
                isAutoFilling = false;
            }
        });

        kandangInput.addEventListener('input', function () {
            if (isAutoFilling) return;
            // Keep cage codes consistently uppercase (e.g. "j1" -> "J1")
            const upper = this.value.toUpperCase();
            if (upper !== this.value) {
                this.value = upper;
            }
            // If the user clears the field, allow auto-suggestion again
            kandangDirty = this.value.trim() !== '';
        });
    }

    // ------------------------------------------------------------------
    // Live image preview & fast client-side file validation
    // ------------------------------------------------------------------
    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const fileSizeMB = file.size / 1024 / 1024;
            const fileType = file.type;
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];

            // Check file type
            if (!allowedTypes.includes(fileType)) {
                showError(fileInput, 'Format file tidak valid! Harap pilih gambar JPG, JPEG, atau PNG.');
                this.value = '';
                if (previewImg) previewImg.style.display = 'none';
                return;
            }

            // Check file size (1MB limit)
            if (fileSizeMB > 1) {
                showError(fileInput, 'Ukuran file terlalu besar! Maksimum ukuran file adalah 1MB.');
                this.value = '';
                if (previewImg) previewImg.style.display = 'none';
                return;
            }

            clearError(fileInput);

            // Load preview
            const reader = new FileReader();
            reader.onload = function (e) {
                if (previewImg) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'inline-block';
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // ------------------------------------------------------------------
    // Full form validation on submit (checks every field, shows every error)
    // ------------------------------------------------------------------
    form.addEventListener('submit', function (e) {
        let hasError = false;
        let firstInvalidField = null;

        function fail(input, message) {
            showError(input, message);
            hasError = true;
            if (!firstInvalidField) firstInvalidField = input;
        }

        const namaInput = document.getElementById('nama');
        const umurInput = document.getElementById('umur');

        const nama = namaInput.value.trim();
        const spesies = spesiesInput ? spesiesInput.value.trim() : '';
        const kandang = kandangInput ? kandangInput.value.trim() : '';
        const umur = umurInput.value.trim();

        // Nama Hewan
        if (!nama) {
            fail(namaInput, 'Nama hewan tidak boleh kosong!');
        } else if (nama.length > 100) {
            fail(namaInput, 'Nama hewan maksimal 100 karakter!');
        } else {
            clearError(namaInput);
        }

        // Spesies / Jenis
        if (!spesies) {
            fail(spesiesInput, 'Spesies hewan tidak boleh kosong!');
        } else if (spesies.length > 100) {
            fail(spesiesInput, 'Spesies maksimal 100 karakter!');
        } else {
            clearError(spesiesInput);
        }

        // Kode Kandang
        if (!kandang) {
            fail(kandangInput, 'Kode kandang tidak boleh kosong!');
        } else if (!kandangPattern.test(kandang)) {
            fail(kandangInput, 'Format kode kandang tidak valid! Contoh: J1, G2, H1.');
        } else {
            clearError(kandangInput);
        }

        // Umur
        if (!umur || isNaN(umur) || parseInt(umur, 10) < 0) {
            fail(umurInput, 'Umur harus diisi dengan angka positif!');
        } else if (parseInt(umur, 10) > 200) {
            fail(umurInput, 'Umur tidak wajar, maksimal 200 tahun!');
        } else {
            clearError(umurInput);
        }

        // Foto Hewan: mandatory on Create, optional on Update (Edit)
        if (!isEditMode && (!fileInput || fileInput.files.length === 0)) {
            fail(fileInput, 'Silakan unggah foto hewan terlebih dahulu!');
        }

        if (hasError) {
            e.preventDefault();
            if (firstInvalidField && typeof firstInvalidField.scrollIntoView === 'function') {
                firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalidField.focus({ preventScroll: true });
            }
        }
    });
});
