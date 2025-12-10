        // Image modal functions
        function viewImage(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('imageModal').style.display = 'flex';
        }

        function closeImageModal() {
            document.getElementById('imageModal').style.display = 'none';
        }

        // Action modal functions
        function showActionModal(action, orderId) {
            const modalTitle = document.getElementById('actionModalTitle');
            const actionOrderId = document.getElementById('actionOrderId');
            const actionType = document.getElementById('actionType');
            const actionSubmitBtn = document.getElementById('actionSubmitBtn');
            
            let title = '';
            let btnText = '';
            let btnClass = '';
            
            switch(action) {
                case 'confirm':
                    title = 'Konfirmasi Pesanan';
                    btnText = 'Konfirmasi';
                    btnClass = 'btn-confirm';
                    break;
                case 'processing':
                    title = 'Proses Pesanan';
                    btnText = 'Proses';
                    btnClass = 'btn-processing';
                    break;
                case 'reject':
                    title = 'Tolak Pesanan';
                    btnText = 'Tolak';
                    btnClass = 'btn-reject';
                    break;
            }
            
            modalTitle.innerHTML = `<i class="fas fa-${action === 'confirm' ? 'check' : action === 'processing' ? 'cog' : 'times'}"></i> ${title} #${orderId}`;
            actionOrderId.value = orderId;
            actionType.value = action;
            
            actionSubmitBtn.className = 'action-btn ' + btnClass;
            actionSubmitBtn.innerHTML = `<i class="fas fa-${action === 'confirm' ? 'check' : action === 'processing' ? 'cog' : 'times'}"></i> ${btnText}`;
            
            document.getElementById('actionModal').style.display = 'flex';
        }

        function closeActionModal() {
            document.getElementById('actionModal').style.display = 'none';
        }

        // Filter functionality
        document.getElementById('statusFilter').addEventListener('change', filterTable);
        document.getElementById('gameFilter').addEventListener('change', filterTable);
        document.getElementById('dateFilter').addEventListener('change', filterTable);

        function filterTable() {
            const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
            const gameFilter = document.getElementById('gameFilter').value.toLowerCase();
            const dateFilter = document.getElementById('dateFilter').value;
            
            const rows = document.querySelectorAll('#ordersTable tbody tr');
            
            rows.forEach(row => {
                const status = row.getAttribute('data-status').toLowerCase();
                const game = row.getAttribute('data-game').toLowerCase();
                const date = row.getAttribute('data-date');
                
                let show = true;
                
                if (statusFilter && status !== statusFilter) {
                    show = false;
                }
                
                if (gameFilter && game !== gameFilter) {
                    show = false;
                }
                
                if (dateFilter && date !== dateFilter) {
                    show = false;
                }
                
                row.style.display = show ? '' : 'none';
            });
        }

        // View order details
        function viewOrder(orderId) {
            // In a real implementation, this would open a detail modal
            alert('Detail untuk pesanan #' + orderId + ' akan ditampilkan di sini.');
        }

        // Close modals on outside click
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });

        document.getElementById('actionModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeActionModal();
            }
        });

        // Close modals on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
                closeActionModal();
            }
        });

        // Auto refresh every 60 seconds
        setTimeout(() => location.reload(), 60000);