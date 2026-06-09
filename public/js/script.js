document.addEventListener('DOMContentLoaded', function() {
    // 1. Dark Mode / Light Mode Management
    const themeToggle = document.getElementById('themeToggle');
    const toggleIcon = themeToggle ? themeToggle.querySelector('i') : null;
    
    // Check local storage for theme preference
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (toggleIcon) {
            toggleIcon.className = 'fas fa-sun';
        }
    } else {
        document.body.classList.remove('dark-mode');
        if (toggleIcon) {
            toggleIcon.className = 'fas fa-moon';
        }
    }
    
    // Toggle click handler
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            let theme = 'light';
            
            if (document.body.classList.contains('dark-mode')) {
                theme = 'dark';
                if (toggleIcon) toggleIcon.className = 'fas fa-sun';
            } else {
                if (toggleIcon) toggleIcon.className = 'fas fa-moon';
            }
            
            localStorage.setItem('theme', theme);
        });
    }

    // 2. Receipt Upload Image Preview
    const uploadInput = document.getElementById('bukti_pembayaran');
    const previewContainer = document.getElementById('imagePreviewContainer');
    
    if (uploadInput && previewContainer) {
        uploadInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Check size limit: 5MB = 5 * 1024 * 1024 bytes
                const maxSize = 5 * 1024 * 1024;
                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File terlalu besar',
                        text: 'Ukuran file maksimal adalah 5 MB.',
                        confirmButtonColor: '#10b981'
                    });
                    uploadInput.value = ''; // Reset input
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `
                        <img src="${e.target.result}" class="img-fluid rounded" alt="Bukti Pembayaran Preview" style="max-height: 100%; object-fit: contain;">
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.innerHTML = `
                    <div class="placeholder-text">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Pilih atau seret gambar bukti transfer di sini</p>
                        <small class="text-muted">Format: JPG, JPEG, PNG (Maks. 5MB)</small>
                    </div>
                `;
            }
        });
    }

    // 3. Responsive Mobile Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const appSidebar = document.querySelector('.app-sidebar');
    
    if (sidebarToggle && appSidebar) {
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            appSidebar.classList.toggle('show');
        });
        
        // Close sidebar when clicking outside of it on mobile
        document.addEventListener('click', function(e) {
            if (appSidebar.classList.contains('show') && !appSidebar.contains(e.target) && e.target !== sidebarToggle) {
                appSidebar.classList.remove('show');
            }
        });
    }

    // 4. Custom SweetAlert confirmations for deletions
    const deleteButtons = document.querySelectorAll('.delete-confirm');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            const targetName = this.getAttribute('data-name') || 'data ini';
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: `Anda akan menghapus ${targetName}. Tindakan ini tidak dapat dibatalkan!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });

    // 5. Matrix Table Horizontal Scroll by Buttons
    window.scrollMatrix = function(direction) {
        const container = document.getElementById('matrixTableContainer');
        if (container) {
            const scrollAmount = 300;
            if (direction === 'left') {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }
    };

    // 6. Matrix Table Drag to Scroll (Desktop Mouse Dragging)
    const matrixContainer = document.getElementById('matrixTableContainer');
    if (matrixContainer) {
        let isDown = false;
        let startX;
        let scrollLeft;

        matrixContainer.addEventListener('mousedown', (e) => {
            isDown = true;
            matrixContainer.classList.add('active-drag');
            startX = e.pageX - matrixContainer.offsetLeft;
            scrollLeft = matrixContainer.scrollLeft;
        });

        matrixContainer.addEventListener('mouseleave', () => {
            isDown = false;
            matrixContainer.classList.remove('active-drag');
        });

        matrixContainer.addEventListener('mouseup', () => {
            isDown = false;
            matrixContainer.classList.remove('active-drag');
        });

        matrixContainer.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - matrixContainer.offsetLeft;
            const walk = (x - startX) * 2; // Speed multiplier
            matrixContainer.scrollLeft = scrollLeft - walk;
        });
    }
});
