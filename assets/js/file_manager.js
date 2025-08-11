// File Manager Specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize file manager functionality
    
    // File upload form handling
    const uploadForm = document.getElementById('uploadForm');
    if (uploadForm) {
        uploadForm.addEventListener('submit', function(e) {
            const fileInput = document.getElementById('file');
            if (fileInput.files.length === 0) {
                e.preventDefault();
                alert('Silakan pilih file terlebih dahulu!');
                return false;
            }
            
            // Show loading state
            const submitBtn = uploadForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengupload...';
            
            // You can add AJAX upload here if needed
        });
    }
    
    // File search functionality
    const fileSearch = document.getElementById('fileSearch');
    if (fileSearch) {
        fileSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const fileCards = document.querySelectorAll('.file-card');
            
            fileCards.forEach(function(card) {
                const fileName = card.querySelector('.file-name').textContent.toLowerCase();
                const fileDesc = card.querySelector('.file-desc') ? card.querySelector('.file-desc').textContent.toLowerCase() : '';
                
                if (fileName.includes(searchTerm) || fileDesc.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
    // File sorting functionality
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortBy = this.value;
            const fileContainer = document.querySelector('.file-container');
            const fileCards = Array.from(document.querySelectorAll('.file-card'));
            
            fileCards.sort(function(a, b) {
                const aValue = sortBy === 'name' ? 
                    a.querySelector('.file-name').textContent.toLowerCase() :
                    sortBy === 'date' ? 
                    new Date(a.querySelector('.file-date').getAttribute('data-date')) :
                    a.querySelector('.file-size').getAttribute('data-size');
                
                const bValue = sortBy === 'name' ? 
                    b.querySelector('.file-name').textContent.toLowerCase() :
                    sortBy === 'date' ? 
                    new Date(b.querySelector('.file-date').getAttribute('data-date')) :
                    b.querySelector('.file-size').getAttribute('data-size');
                
                return sortBy === 'date' || sortBy === 'size' ? bValue - aValue : aValue.localeCompare(bValue);
            });
            
            // Re-append sorted cards
            fileCards.forEach(function(card) {
                fileContainer.appendChild(card);
            });
        });
    }
    
    // File preview modal
    const previewButtons = document.querySelectorAll('.file-preview-btn');
    previewButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const fileId = this.getAttribute('data-file-id');
            // Here you would typically make an AJAX call to get file details
            // For now we'll just show a basic modal
            const previewModal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
            previewModal.show();
        });
    });
    
    // Bulk actions
    const bulkCheckboxes = document.querySelectorAll('.file-checkbox');
    const bulkActionSelect = document.getElementById('bulkActionSelect');
    const bulkActionBtn = document.getElementById('bulkActionBtn');
    
    if (bulkCheckboxes.length && bulkActionSelect && bulkActionBtn) {
        // Enable/disable bulk action button based on selections
        bulkCheckboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const checkedBoxes = document.querySelectorAll('.file-checkbox:checked');
                bulkActionBtn.disabled = checkedBoxes.length === 0;
            });
        });
        
        // Handle bulk actions
        bulkActionBtn.addEventListener('click', function() {
            const action = bulkActionSelect.value;
            const checkedBoxes = document.querySelectorAll('.file-checkbox:checked');
            const fileIds = Array.from(checkedBoxes).map(function(checkbox) {
                return checkbox.value;
            });
            
            if (action === 'download') {
                // Handle bulk download
                alert('Downloading files: ' + fileIds.join(', '));
            } else if (action === 'delete') {
                if (confirm('Apakah Anda yakin ingin menghapus file yang dipilih?')) {
                    // Handle bulk delete
                    alert('Deleting files: ' + fileIds.join(', '));
                    // In a real app, you would make an AJAX call here
                }
            }
        });
    }
});