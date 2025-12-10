 // Store original data
        let originalUserId = '';
        let originalServerId = '';
        
        // Open edit modal
        function openEditModal(orderId, userId, serverId, status) {
            if (status !== 'waiting') {
                alert('Hanya transaksi dengan status "waiting" yang dapat diedit.');
                return;
            }
            
            // Save original data
            originalUserId = userId;
            originalServerId = serverId;
            
            // Fill form with current data
            document.getElementById('editOrderId').value = orderId;
            document.getElementById('editUserId').value = userId;
            document.getElementById('editServerId').value = serverId;
                // reset mark paid checkbox
                if (document.getElementById('editMarkPaid')) {
                    document.getElementById('editMarkPaid').checked = false;
                }
            
            // Show modal
            document.getElementById('editModal').style.display = 'flex';
        }
        
        // Close edit modal
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Handle form submission
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const userId = document.getElementById('editUserId').value.trim();
            const serverId = document.getElementById('editServerId').value.trim();
            
            if (!userId || !serverId) {
                e.preventDefault();
                alert('User ID dan Server ID tidak boleh kosong!');
                return;
            }
            
                // Check if data actually changed or user marked as paid
                const markPaid = document.getElementById('editMarkPaid').checked;
                if (userId === originalUserId && serverId === originalServerId && !markPaid) {
                    e.preventDefault();
                    alert('Tidak ada perubahan data!');
                    return;
                }
            
            // Confirm changes
            if (!confirm('Apakah Anda yakin ingin mengubah data ini?')) {
                e.preventDefault();
            }
        });
        
        // Close modal on outside click or ESC
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEditModal();
            }
        });