                </div>
            </main>
    
    <!-- Theme Selector -->
    <div class="theme-selector" id="themeSelector">
        <div class="p-3">
            <h6 class="mb-3">Choose Theme</h6>
            <div class="d-flex flex-wrap">
                <div class="theme-color blue <?php echo $current_theme == 'blue' ? 'active' : ''; ?>" 
                     onclick="changeTheme('blue')" title="Blue"></div>
                <div class="theme-color green <?php echo $current_theme == 'green' ? 'active' : ''; ?>" 
                     onclick="changeTheme('green')" title="Green"></div>
                <div class="theme-color red <?php echo $current_theme == 'red' ? 'active' : ''; ?>" 
                     onclick="changeTheme('red')" title="Red"></div>
                <div class="theme-color purple <?php echo $current_theme == 'purple' ? 'active' : ''; ?>" 
                     onclick="changeTheme('purple')" title="Purple"></div>
                <div class="theme-color classic <?php echo $current_theme == 'classic' ? 'active' : ''; ?>" 
                     onclick="changeTheme('classic')" title="Classic"></div>
            </div>
        </div>
    </div>
    
    <button class="theme-toggle" onclick="toggleThemeSelector()">
        <i class="fas fa-palette"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Theme Management
        function changeTheme(theme) {
            fetch('ajax/change_theme.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'theme=' + theme
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
        
        function toggleThemeSelector() {
            const selector = document.getElementById('themeSelector');
            selector.classList.toggle('open');
        }
        
        function toggleDarkMode() {
            fetch('ajax/toggle_dark_mode.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
        
        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert.classList.contains('alert-success') || alert.classList.contains('alert-info')) {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }
            });
        }, 3000);
        
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.querySelector('[data-bs-target="#sidebar"]');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(event) {
                    if (window.innerWidth <= 768) {
                        if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                            sidebar.classList.remove('show');
                        }
                    }
                });
            }
        });
        
        // QR Scanner functionality
        function startQRScanner() {
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
                    .then(function(stream) {
                        const video = document.getElementById('qr-video');
                        if (video) {
                            video.srcObject = stream;
                            video.play();
                        }
                    })
                    .catch(function(err) {
                        console.error('Error accessing camera:', err);
                        Swal.fire('Error', 'Could not access camera for QR scanning', 'error');
                    });
            } else {
                Swal.fire('Error', 'Camera not supported on this device', 'error');
            }
        }
        
        // Stop QR Scanner
        function stopQRScanner() {
            const video = document.getElementById('qr-video');
            if (video && video.srcObject) {
                const tracks = video.srcObject.getTracks();
                tracks.forEach(track => track.stop());
                video.srcObject = null;
            }
        }
        
        // Format currency
        function formatCurrency(amount) {
            return '$' + parseFloat(amount).toFixed(2);
        }
        
        // Show loading
        function showLoading() {
            Swal.fire({
                title: 'Processing...',
                text: 'Please wait',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
        }
        
        // Hide loading
        function hideLoading() {
            Swal.close();
        }
        
        // Show success message
        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        }
        
        // Show error message
        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: message
            });
        }
        
        // Confirm action
        function confirmAction(message, callback) {
            Swal.fire({
                title: 'Are you sure?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, do it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    callback();
                }
            });
        }
    </script>
    
    <?php if (isset($additional_scripts)): ?>
        <?php echo $additional_scripts; ?>
    <?php endif; ?>
</body>
</html>
