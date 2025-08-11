// Document Ready Function
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // File input label update
    document.querySelectorAll('.file-input').forEach(function(input) {
        input.addEventListener('change', function(e) {
            let fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file';
            let label = e.target.nextElementSibling;
            label.innerText = fileName;
        });
    });

    // Confirm before delete actions
    document.querySelectorAll('.confirm-action').forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin melanjutkan?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const fade = new bootstrap.Alert(alert);
            fade.close();
        });
    }, 5000);

    // Dynamic file icon colors
    document.querySelectorAll('.file-icon').forEach(function(icon) {
        const fileType = icon.classList.contains('fa-file-pdf') ? 'pdf' : 
                        icon.classList.contains('fa-file-word') ? 'doc' :
                        icon.classList.contains('fa-file-excel') ? 'xls' :
                        icon.classList.contains('fa-file-powerpoint') ? 'ppt' :
                        icon.classList.contains('fa-file-image') ? 'image' :
                        icon.classList.contains('fa-file-archive') ? 'archive' : 'other';
        
        const colors = {
            'pdf': '#ff3d3d',
            'doc': '#2b579a',
            'xls': '#217346',
            'ppt': '#d24726',
            'image': '#4caf50',
            'archive': '#ff9800',
            'other': '#9e9e9e'
        };
        
        icon.style.color = colors[fileType];
    });

    // Table row hover effect
    document.querySelectorAll('.table tbody tr').forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(0, 0, 0, 0.02)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});

// Function to preview image before upload
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    const reader = new FileReader();

    reader.onloadend = function() {
        preview.src = reader.result;
        preview.style.display = 'block';
    }

    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}

// Function to format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Function to handle file upload progress
function handleUploadProgress(event) {
    const percent = Math.round((event.loaded / event.total) * 100);
    const progressBar = document.getElementById('uploadProgressBar');
    if (progressBar) {
        progressBar.style.width = percent + '%';
        progressBar.setAttribute('aria-valuenow', percent);
        progressBar.textContent = percent + '%';
    }
}