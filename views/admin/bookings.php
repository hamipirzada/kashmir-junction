<!-- Bookings Management -->
<div class="page-actions">
    <div class="page-info">
        <h2>All Bookings</h2>
        <p>Manage and track all customer bookings</p>
    </div>
    
    <div class="page-actions-buttons">
        <button class="btn btn-outline" onclick="exportBookings()">
            <i class="fas fa-download"></i>
            Export CSV
        </button>
        <div class="filter-dropdown" x-data="{ open: false }">
            <button class="btn btn-outline" @click="open = !open">
                <i class="fas fa-filter"></i>
                Filter
            </button>
            <div class="dropdown-menu" x-show="open" @click.outside="open = false">
                <a href="#" onclick="filterBookings('all')">All Bookings</a>
                <a href="#" onclick="filterBookings('pending')">Pending</a>
                <a href="#" onclick="filterBookings('confirmed')">Confirmed</a>
                <a href="#" onclick="filterBookings('cancelled')">Cancelled</a>
            </div>
        </div>
    </div>
</div>

<!-- Bookings Summary Stats -->
<div class="bookings-stats">
    <div class="stat-item">
        <div class="stat-icon pending">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo count(array_filter($bookings, function($b) { return $b['status'] === 'pending'; })); ?></div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    
    <div class="stat-item">
        <div class="stat-icon confirmed">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo count(array_filter($bookings, function($b) { return $b['status'] === 'confirmed'; })); ?></div>
            <div class="stat-label">Confirmed</div>
        </div>
    </div>
    
    <div class="stat-item">
        <div class="stat-icon cancelled">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo count(array_filter($bookings, function($b) { return $b['status'] === 'cancelled'; })); ?></div>
            <div class="stat-label">Cancelled</div>
        </div>
    </div>
    
    <div class="stat-item">
        <div class="stat-icon total">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?php echo count($bookings); ?></div>
            <div class="stat-label">Total</div>
        </div>
    </div>
</div>

<!-- Bookings Table -->
<div class="data-table">
    <div class="table-header">
        <h3 class="table-title">All Bookings</h3>
        <div class="search-box">
            <input type="text" id="bookingSearch" placeholder="Search bookings..." class="search-input">
            <i class="fas fa-search"></i>
        </div>
    </div>
    
    <div class="table-wrapper">
        <table class="table" id="bookingsTable">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Travel Date</th>
                    <th>Booking Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($bookings as $booking): ?>
                <tr class="booking-row" data-status="<?php echo $booking['status']; ?>">
                    <td>
                        <strong>#<?php echo str_pad($booking['id'], 4, '0', STR_PAD_LEFT); ?></strong>
                    </td>
                    <td>
                        <div class="customer-info">
                            <div class="customer-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="customer-details">
                                <strong><?php echo htmlspecialchars($booking['name']); ?></strong>
                                <small><?php echo htmlspecialchars($booking['email']); ?></small>
                                <small><?php echo htmlspecialchars($booking['phone']); ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="package-info">
                            <strong><?php echo htmlspecialchars($booking['package_title'] ?? 'Unknown Package'); ?></strong>
                            <small>Package ID: #<?php echo $booking['package_id']; ?></small>
                        </div>
                    </td>
                    <td>
                        <?php if($booking['preferred_date']): ?>
                            <strong><?php echo date('M d, Y', strtotime($booking['preferred_date'])); ?></strong>
                            <small><?php echo date('l', strtotime($booking['preferred_date'])); ?></small>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></span>
                        <small><?php echo date('g:i A', strtotime($booking['created_at'])); ?></small>
                    </td>
                    <td>
                        <strong>₹<?php echo number_format($booking['package_price'] ?? 0); ?></strong>
                    </td>
                    <td>
                        <div class="status-select" x-data="{ editing: false }">
                            <span class="status-badge <?php echo strtolower($booking['status']); ?>" 
                                  x-show="!editing" 
                                  @click="editing = true">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                            <select class="status-dropdown" 
                                    x-show="editing" 
                                    @change="updateStatus(<?php echo $booking['id']; ?>, $event.target.value); editing = false"
                                    @blur="editing = false">
                                <option value="pending" <?php echo $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="cancelled" <?php echo $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" onclick="viewBookingDetails(<?php echo $booking['id']; ?>)" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="action-btn edit" onclick="editBooking(<?php echo $booking['id']; ?>)" title="Edit Booking">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn delete" onclick="deleteBooking(<?php echo $booking['id']; ?>)" title="Delete Booking">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($bookings)): ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 3rem; color: var(--text-secondary);">
                        <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <br>
                        <strong>No bookings found</strong>
                        <br>
                        <small>Bookings will appear here when customers make reservations</small>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Booking Details Modal -->
<div class="modal" id="bookingModal" x-data="bookingModal()">
    <div class="modal-content modal-large" @click.outside="closeModal()">
        <div class="modal-header">
            <h3>Booking Details</h3>
            <button class="modal-close" @click="closeModal()">&times;</button>
        </div>
        
        <div class="modal-body" id="bookingModalContent">
            <!-- Booking details will be loaded here -->
        </div>
        
        <div class="modal-footer">
            <button class="btn btn-outline" @click="closeModal()">Close</button>
            <button class="btn btn-primary" onclick="printBooking()">
                <i class="fas fa-print"></i>
                Print
            </button>
        </div>
    </div>
</div>

<style>
/* Bookings Page Styles */
.page-actions {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    gap: 2rem;
}

.page-info h2 {
    margin: 0 0 0.5rem;
    color: var(--text-primary);
}

.page-info p {
    margin: 0;
    color: var(--text-secondary);
}

.page-actions-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.filter-dropdown {
    position: relative;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: var(--bg-white);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    box-shadow: var(--shadow-lg);
    min-width: 150px;
    z-index: 100;
}

.dropdown-menu a {
    display: block;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: var(--text-primary);
    transition: var(--transition);
    border-bottom: 1px solid var(--border-color);
}

.dropdown-menu a:last-child {
    border-bottom: none;
}

.dropdown-menu a:hover {
    background: var(--bg-light);
}

/* Bookings Stats */
.bookings-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-item {
    background: var(--bg-white);
    border-radius: 8px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--text-light);
}

.stat-icon.pending {
    background: var(--secondary-color);
}

.stat-icon.confirmed {
    background: var(--success-color);
}

.stat-icon.cancelled {
    background: var(--accent-color);
}

.stat-icon.total {
    background: var(--primary-color);
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1;
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 0.25rem;
}

/* Search Box */
.search-box {
    position: relative;
}

.search-input {
    padding: 8px 16px 8px 40px;
    border: 2px solid var(--border-color);
    border-radius: 6px;
    font-size: 0.875rem;
    width: 250px;
    transition: var(--transition);
}

.search-input:focus {
    outline: none;
    border-color: var(--primary-color);
}

.search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-secondary);
}

/* Status Select */
.status-select {
    position: relative;
}

.status-badge {
    cursor: pointer;
    user-select: none;
}

.status-dropdown {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    padding: 4px 8px;
    border: 1px solid var(--border-color);
    border-radius: 20px;
    font-size: 0.75rem;
    background: var(--bg-white);
}

/* Customer Info Enhancements */
.customer-details {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.customer-details strong {
    color: var(--text-primary);
    font-size: 0.875rem;
    line-height: 1.2;
}

.customer-details small {
    color: var(--text-secondary);
    font-size: 0.75rem;
    line-height: 1.2;
}

/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal.show {
    display: flex;
}

.modal-large {
    max-width: 800px;
    width: 90%;
}

.modal-content {
    background: var(--bg-white);
    border-radius: 12px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-lg);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.modal-header h3 {
    margin: 0;
    color: var(--primary-color);
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--text-secondary);
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    padding: 1.5rem;
    border-top: 1px solid var(--border-color);
}

/* Responsive Design */
@media (max-width: 768px) {
    .page-actions {
        flex-direction: column;
        gap: 1rem;
    }
    
    .bookings-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .search-input {
        width: 100%;
    }
    
    .customer-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .table th,
    .table td {
        padding: 0.75rem 0.5rem;
        font-size: 0.8125rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.25rem;
    }
}

@media (max-width: 480px) {
    .bookings-stats {
        grid-template-columns: 1fr;
    }
    
    .modal-large {
        width: 95%;
        margin: 1rem;
    }
}
</style>

<script>
// Bookings Management Functions
function filterBookings(status) {
    const rows = document.querySelectorAll('.booking-row');
    
    rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function updateStatus(bookingId, newStatus) {
    fetch(`/KashmirJunction/admin/bookings/${bookingId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the status badge
            const row = document.querySelector(`[data-booking-id="${bookingId}"]`);
            if (row) {
                row.dataset.status = newStatus;
                location.reload(); // Refresh to show updated status
            }
        } else {
            alert('Error updating booking status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating booking status');
    });
}

function viewBookingDetails(bookingId) {
    // In a real application, this would fetch booking details via AJAX
    const modalContent = `
        <div class="booking-details">
            <h4>Booking #${String(bookingId).padStart(4, '0')}</h4>
            <div class="detail-grid">
                <div class="detail-section">
                    <h5>Customer Information</h5>
                    <p><strong>Name:</strong> Sample Customer</p>
                    <p><strong>Email:</strong> customer@example.com</p>
                    <p><strong>Phone:</strong> +91 9876543210</p>
                </div>
                <div class="detail-section">
                    <h5>Package Information</h5>
                    <p><strong>Package:</strong> Spring Blossom Kashmir</p>
                    <p><strong>Duration:</strong> 6 Days / 5 Nights</p>
                    <p><strong>Amount:</strong> ₹45,000</p>
                </div>
                <div class="detail-section">
                    <h5>Travel Information</h5>
                    <p><strong>Preferred Date:</strong> March 15, 2024</p>
                    <p><strong>Booking Date:</strong> February 20, 2024</p>
                    <p><strong>Status:</strong> Confirmed</p>
                </div>
                <div class="detail-section">
                    <h5>Special Notes</h5>
                    <p>Vegetarian meals required. Celebrating anniversary.</p>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('bookingModalContent').innerHTML = modalContent;
    document.getElementById('bookingModal').classList.add('show');
}

function editBooking(bookingId) {
    // In a real application, this would open an edit form
    alert(`Edit booking functionality would open here for booking ID: ${bookingId}`);
}

function deleteBooking(bookingId) {
    if (confirm('Are you sure you want to delete this booking? This action cannot be undone.')) {
        // In a real application, this would send a delete request
        alert(`Booking ${bookingId} would be deleted`);
    }
}

function exportBookings() {
    // In a real application, this would generate and download a CSV file
    alert('Export functionality would generate a CSV file with all bookings');
}

function printBooking() {
    window.print();
}

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('bookingSearch');
    const table = document.getElementById('bookingsTable');
    
    if (searchInput && table) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});

// Booking Modal Component
function bookingModal() {
    return {
        closeModal() {
            document.getElementById('bookingModal').classList.remove('show');
        }
    }
}
</script>