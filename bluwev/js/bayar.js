 document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const uploadArea = document.getElementById('upload-area');
            const fileInput = document.getElementById('file-input');
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');
            const fileName = document.getElementById('file-name');
            const removeFileBtn = document.getElementById('remove-file');
            const submitBtn = document.getElementById('submit-btn');
            const uploadForm = document.getElementById('upload-form');
            const countdownTimer = document.getElementById('countdown-timer');

            let uploadedFile = null;
            // Read countdown seconds safely from data-time or fall back to displayed MM:SS
            let countdownTime = 0;
            if (countdownTimer) {
                const dt = countdownTimer.dataset ? countdownTimer.dataset.time : undefined;
                if (dt !== undefined && dt !== '') {
                    const n = parseInt(dt, 10);
                    countdownTime = isNaN(n) ? 0 : n;
                } else {
                    // fallback parse displayed text like "MM:SS"
                    const txt = countdownTimer.textContent ? countdownTimer.textContent.trim() : '';
                    const m = txt.match(/(\d{1,2}):(\d{2})/);
                    if (m) {
                        countdownTime = parseInt(m[1], 10) * 60 + parseInt(m[2], 10);
                    } else {
                        countdownTime = 0;
                    }
                }
            }

            // Countdown timer
            function updateCountdown() {
                if (!countdownTimer) return; // nothing to update

                if (countdownTime <= 0) {
                    if (typeof countdownInterval !== 'undefined' && countdownInterval) clearInterval(countdownInterval);
                    countdownTimer.innerHTML = '<span style="color: #e74c3c;">WAKTU HABIS</span>';
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-clock"></i> Waktu Habis';
                    }

                    // Reload page after 3 seconds to update status
                    setTimeout(() => location.reload(), 3000);
                    return;
                }

                const minutes = Math.floor(countdownTime / 60);
                const seconds = countdownTime % 60;

                countdownTimer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                countdownTime--;
            }

            let countdownInterval = null;
            if (countdownTimer) countdownInterval = setInterval(updateCountdown, 1000);
            
            // File upload handling
            uploadArea.addEventListener('click', function() {
                fileInput.click();
            });
            
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });
            
            uploadArea.addEventListener('dragleave', function() {
                uploadArea.classList.remove('dragover');
            });
            
            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                
                if (e.dataTransfer.files.length) {
                    handleFile(e.dataTransfer.files[0]);
                }
            });
            
            fileInput.addEventListener('change', function() {
                if (this.files.length) {
                    handleFile(this.files[0]);
                }
            });
            
            function handleFile(file) {
                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Harap unggah file JPG, PNG, atau GIF.');
                    return;
                }
                
                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 5MB.');
                    return;
                }
                
                uploadedFile = file;
                fileName.textContent = file.name;
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.add('active');
                };
                reader.readAsDataURL(file);
                
                // Enable submit button
                submitBtn.disabled = false;
            }
            
            // Remove file
            removeFileBtn.addEventListener('click', function() {
                uploadedFile = null;
                fileInput.value = '';
                previewContainer.classList.remove('active');
                submitBtn.disabled = true;
            });
            
            // Form submission
            const uploadFormElement = document.getElementById('uploadForm');
            if (uploadFormElement) {
                uploadFormElement.addEventListener('submit', function(e) {
                    if (!uploadedFile) {
                        e.preventDefault();
                        alert('Harap pilih file bukti pembayaran terlebih dahulu.');
                        return;
                    }
                    
                    // Show loading
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload...';
                });
            }
            
            // Auto refresh if time is critical
            if (countdownTime < 300) { // Less than 5 minutes
                setTimeout(() => location.reload(), 60000); // Refresh every minute
            }
        });