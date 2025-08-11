// Admin Specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // User management functionality
    
    // Password strength indicator
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            const strengthIndicator = this.nextElementSibling;
            if (strengthIndicator && strengthIndicator.classList.contains('password-strength')) {
                const strength = calculatePasswordStrength(this.value);
                strengthIndicator.innerHTML = '';
                
                const strengthText = ['Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'][strength];
                const strengthColors = ['danger', 'warning', 'info', 'success'];
                
                const strengthBar = document.createElement('div');
                strengthBar.className = 'progress mt-2';
                strengthBar.innerHTML = `
                    <div class="progress-bar bg-${strengthColors[strength]}" role="progressbar" 
                         style="width: ${(strength + 1) * 25}%" 
                         aria-valuenow="${(strength + 1) * 25}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        ${strengthText}
                    </div>
                `;
                
                strengthIndicator.appendChild(strengthBar);
            }
        });
    });
    
    // Role-based UI adjustments
    const roleSelects = document.querySelectorAll('select[name="role"]');
    roleSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            // You can add role-specific UI changes here
            // For example, show/hide certain fields based on role
        });
    });
    
    // User search functionality
    const userSearch = document.getElementById('userSearch');
    if (userSearch) {
        userSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const userRows = document.querySelectorAll('#usersTable tbody tr');
            
            userRows.forEach(function(row) {
                const userName = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                const fullName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                
                if (userName.includes(searchTerm) || fullName.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // User status toggles
    const statusToggles = document.querySelectorAll('.user-status-toggle');
    statusToggles.forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const userId = this.getAttribute('data-user-id');
            const isActive = this.checked;
            
            // Here you would typically make an AJAX call to update user status
            fetch(`/api/users/${userId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ active: isActive })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    this.checked = !isActive; // Revert if failed
                    alert('Gagal memperbarui status pengguna');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.checked = !isActive; // Revert on error
            });
        });
    });
});

// Helper function to calculate password strength
function calculatePasswordStrength(password) {
    let strength = 0;
    
    // Length check
    if (password.length > 10) strength++;
    if (password.length > 15) strength++;
    
    // Character variety checks
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    // Cap at 3 (for our 4 levels)
    return Math.min(3, strength);
}