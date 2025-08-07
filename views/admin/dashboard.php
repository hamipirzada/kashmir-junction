<!-- Dashboard Statistics -->
<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
        </div>
        <div class="stat-number"><?php echo $totalPackages; ?></div>
        <div class="stat-label">Active Packages</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up"></i>
            <span>+2 this month</span>
        </div>
    </div>
    
    <div class="stat-card bookings">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
        <div class="stat-number"><?php echo $totalBookings; ?></div>
        <div class="stat-label">Total Bookings</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up"></i>
            <span>+12 this week</span>
        </div>
    </div>
    
    <div class="stat-card revenue">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-rupee-sign"></i>
            </div>
        </div>
        <div class="stat-number">₹<?php echo number_format($monthlyRevenue); ?></div>
        <div class="stat-label">Monthly Revenue</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up"></i>
            <span>+18% vs last month</span>
        </div>
    </div>
    
    <div class="stat-card packages">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
        </div>
        <div class="stat-number">4.9</div>
        <div class="stat-label">Average Rating</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up"></i>
            <span>Based on 124 reviews</span>
        </div>
    </div>
</div>

<!-- Dashboard Content Grid -->
<div class="dashboard-grid">
    <!-- Recent Bookings -->
    <div class="data-table">
        <div class="table-header">
            <h3 class="table-title">Recent Bookings</h3>
            <div class="table-actions">
                <a href="/KashmirJunction/admin/bookings" class="btn btn-outline btn-sm">
                    <i class="fas fa-eye"></i>
                    View All
                </a>
            </div>
        </div>
        
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recentBookings as $booking): ?>
                    <tr>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="customer-details">
                                    <strong><?php echo htmlspecialchars($booking['name']); ?></strong>
                                    <small><?php echo htmlspecialchars($booking['email']); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="package-info">
                                <strong><?php echo htmlspecialchars($booking['package_title'] ?? 'Unknown Package'); ?></strong>
                                <small><?php echo $booking['preferred_date'] ? date('M d, Y', strtotime($booking['preferred_date'])) : 'Not specified'; ?></small>
                            </div>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                        <td>₹<?php echo number_format($booking['package_price'] ?? 0); ?></td>
                        <td>
                            <span class="status-badge <?php echo strtolower($booking['status']); ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn view" onclick="viewBooking(<?php echo $booking['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn edit" onclick="updateBookingStatus(<?php echo $booking['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($recentBookings)): ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 2rem; color: var(--text-secondary);">
                            <i class="fas fa-calendar-times" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <br>No bookings yet
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions-card">
        <div class="card-header">
            <h3>Quick Actions</h3>
        </div>
        <div class="quick-actions-grid">
            <a href="/KashmirJunction/admin/packages/add" class="quick-action-item">
                <div class="action-icon">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <div class="action-content">
                    <h4>Add Package</h4>
                    <p>Create a new tour package</p>
                </div>
                <i class="fas fa-arrow-right action-arrow"></i>
            </a>
            
            <a href="/KashmirJunction/admin/bookings" class="quick-action-item">
                <div class="action-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="action-content">
                    <h4>View Bookings</h4>
                    <p>Manage all customer bookings</p>
                </div>
                <i class="fas fa-arrow-right action-arrow"></i>
            </a>
            
            <a href="/KashmirJunction/" target="_blank" class="quick-action-item">
                <div class="action-icon">
                    <i class="fas fa-external-link-alt"></i>
                </div>
                <div class="action-content">
                    <h4>View Website</h4>
                    <p>See the live website</p>
                </div>
                <i class="fas fa-arrow-right action-arrow"></i>
            </a>
            
            <div class="quick-action-item">
                <div class="action-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="action-content">
                    <h4>Analytics</h4>
                    <p>View detailed reports</p>
                </div>
                <span class="coming-soon">Coming Soon</span>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="activity-card">
        <div class="card-header">
            <h3>Recent Activity</h3>
        </div>
        <div class="activity-timeline">
            <div class="activity-item">
                <div class="activity-icon booking">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <div class="activity-content">
                    <p><strong>New booking</strong> received for Spring Blossom Kashmir</p>
                    <small>5 minutes ago</small>
                </div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon contact">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="activity-content">
                    <p><strong>Contact form</strong> submitted by potential customer</p>
                    <small>1 hour ago</small>
                </div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon review">
                    <i class="fas fa-star"></i>
                </div>
                <div class="activity-content">
                    <p><strong>5-star review</strong> posted for Luxury Kashmir Experience</p>
                    <small>3 hours ago</small>
                </div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon booking">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="activity-content">
                    <p><strong>Booking confirmed</strong> for Adventure Kashmir Trek</p>
                    <small>6 hours ago</small>
                </div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon package">
                    <i class="fas fa-box"></i>
                </div>
                <div class="activity-content">
                    <p><strong>Package updated:</strong> Winter Wonderland Kashmir</p>
                    <small>1 day ago</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard Specific Styles */
.dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.quick-actions-card,
.activity-card {
    background: var(--bg-white);
    border-radius: 12px;
    box-shadow: var(--shadow);
}

.card-header {
    padding: 1.5rem 1.5rem 0;
}

.card-header h3 {
    margin: 0;
    color: var(--text-primary);
    font-size: 1.25rem;
    font-weight: 600;
}

/* Quick Actions */
.quick-actions-grid {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.quick-action-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    text-decoration: none;
    color: inherit;
    transition: var(--transition);
    position: relative;
}

.quick-action-item:hover {
    border-color: var(--primary-color);
    background: rgba(44, 85, 48, 0.02);
}

.action-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: var(--primary-color);
    color: var(--text-light);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.action-content {
    flex: 1;
    min-width: 0;
}

.action-content h4 {
    margin: 0 0 4px;
    color: var(--text-primary);
    font-size: 0.875rem;
    font-weight: 600;
}

.action-content p {
    margin: 0;
    color: var(--text-secondary);
    font-size: 0.8125rem;
}

.action-arrow {
    color: var(--text-secondary);
    transition: var(--transition);
}

.quick-action-item:hover .action-arrow {
    color: var(--primary-color);
    transform: translateX(4px);
}

.coming-soon {
    background: var(--secondary-color);
    color: var(--text-light);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.6875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Activity Timeline */
.activity-timeline {
    padding: 0 1.5rem 1.5rem;
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid var(--border-color);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    color: var(--text-light);
    flex-shrink: 0;
}

.activity-icon.booking {
    background: var(--secondary-color);
}

.activity-icon.contact {
    background: var(--primary-color);
}

.activity-icon.review {
    background: var(--success-color);
}

.activity-icon.package {
    background: var(--accent-color);
}

.activity-content p {
    margin: 0 0 4px;
    color: var(--text-primary);
    font-size: 0.875rem;
    line-height: 1.4;
}

.activity-content small {
    color: var(--text-secondary);
    font-size: 0.75rem;
}

/* Customer Info */
.customer-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.customer-avatar {
    color: var(--text-secondary);
    font-size: 1.5rem;
}

.customer-details {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.customer-details strong {
    color: var(--text-primary);
    font-size: 0.875rem;
}

.customer-details small {
    color: var(--text-secondary);
    font-size: 0.75rem;
}

/* Package Info */
.package-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.package-info strong {
    color: var(--text-primary);
    font-size: 0.875rem;
}

.package-info small {
    color: var(--text-secondary);
    font-size: 0.75rem;
}

/* Responsive Dashboard */
@media (max-width: 1024px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .dashboard-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .customer-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.25rem;
    }
}

@media (max-width: 480px) {
    .dashboard-stats {
        grid-template-columns: 1fr;
    }
    
    .table-wrapper {
        font-size: 0.8125rem;
    }
    
    .table th,
    .table td {
        padding: 0.75rem 0.5rem;
    }
    
    .quick-action-item {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
    
    .action-arrow {
        display: none;
    }
}
</style>

<script>
// Dashboard Functions
function viewBooking(bookingId) {
    // In a real application, this would open a modal or navigate to booking details
    alert(`View booking details for booking ID: ${bookingId}`);
}

function updateBookingStatus(bookingId) {
    // In a real application, this would open a status update modal
    const newStatus = prompt('Enter new status (pending/confirmed/cancelled):', 'confirmed');
    
    if (newStatus && ['pending', 'confirmed', 'cancelled'].includes(newStatus.toLowerCase())) {
        fetch(`/KashmirJunction/admin/bookings/${bookingId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ status: newStatus.toLowerCase() })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Booking status updated successfully');
                location.reload(); // Refresh the page to show updated status
            } else {
                alert('Error updating booking status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating booking status');
        });
    }
}

// Real-time updates simulation
function simulateRealtimeUpdates() {
    // In a real application, this would use WebSockets
    // For demo purposes, we'll just update the notification badge
    setInterval(() => {
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            const currentCount = parseInt(badge.textContent);
            // Randomly update notification count (demo only)
            if (Math.random() > 0.9) {
                badge.textContent = currentCount + 1;
            }
        }
    }, 30000); // Check every 30 seconds
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    simulateRealtimeUpdates();
});
</script>