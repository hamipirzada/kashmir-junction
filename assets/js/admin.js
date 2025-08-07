// Kashmir Junction - Admin Panel JavaScript

// WebSocket connection for real-time notifications
let websocket = null;
let reconnectAttempts = 0;
const maxReconnectAttempts = 5;
const reconnectDelay = 3000;

// Initialize WebSocket connection
function initWebSocket() {
    try {
        const wsProtocol = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
        const wsUrl = `${wsProtocol}//${window.location.hostname}:8080`;
        
        websocket = new WebSocket(wsUrl);
        
        websocket.onopen = function(event) {
            console.log('✅ WebSocket connected');
            reconnectAttempts = 0;
            
            // Send admin login notification
            websocket.send(JSON.stringify({
                type: 'admin_login',
                admin: 'Admin User', // Replace with actual admin name
                timestamp: new Date().toISOString()
            }));
            
            // Update connection status
            updateConnectionStatus(true);
        };
        
        websocket.onmessage = function(event) {
            try {
                const data = JSON.parse(event.data);
                handleWebSocketMessage(data);
            } catch (error) {
                console.error('❌ Error parsing WebSocket message:', error);
            }
        };
        
        websocket.onclose = function(event) {
            console.log('🔌 WebSocket connection closed');
            updateConnectionStatus(false);
            
            // Attempt to reconnect
            if (reconnectAttempts < maxReconnectAttempts) {
                setTimeout(() => {
                    reconnectAttempts++;
                    console.log(`🔄 Attempting to reconnect... (${reconnectAttempts}/${maxReconnectAttempts})`);
                    initWebSocket();
                }, reconnectDelay * reconnectAttempts);
            } else {
                console.error('❌ Max reconnection attempts reached');
                showNotification('Connection lost. Please refresh the page.', 'error');
            }
        };
        
        websocket.onerror = function(error) {
            console.error('❌ WebSocket error:', error);
        };
        
    } catch (error) {
        console.error('❌ Failed to initialize WebSocket:', error);
    }
}

// Handle incoming WebSocket messages
function handleWebSocketMessage(data) {
    switch (data.type) {
        case 'connection':
            console.log('📡 Connected to server:', data.message);
            break;
            
        case 'notification':
            handleRealTimeNotification(data.data);
            break;
            
        case 'heartbeat':
            // Silent heartbeat - just log for debugging
            console.log('💓 Heartbeat received');
            break;
            
        case 'pong':
            console.log('🏓 Pong received');
            break;
            
        default:
            console.log('📨 Received message:', data);
    }
}

// Handle real-time notifications
function handleRealTimeNotification(notification) {
    console.log('🔔 New notification:', notification);
    
    // Update notification badge
    updateNotificationBadge();
    
    // Add to notification dropdown
    addNotificationToDropdown(notification);
    
    // Show toast notification
    showToastNotification(notification);
    
    // Play notification sound (optional)
    playNotificationSound();
}

// Update notification badge count
function updateNotificationBadge() {
    const badge = document.querySelector('.notification-badge');
    if (badge) {
        const currentCount = parseInt(badge.textContent) || 0;
        badge.textContent = currentCount + 1;
        badge.style.display = 'flex';
        
        // Add pulse animation
        badge.classList.add('pulse');
        setTimeout(() => {
            badge.classList.remove('pulse');
        }, 1000);
    }
}

// Add notification to dropdown
function addNotificationToDropdown(notification) {
    const notificationList = document.querySelector('.notification-list');
    if (!notificationList) return;
    
    const notificationItem = document.createElement('div');
    notificationItem.className = 'notification-item';
    notificationItem.innerHTML = `
        <i class="fas fa-${notification.icon || 'bell'}"></i>
        <div class="notification-content">
            <p><strong>${notification.title}</strong></p>
            <p>${notification.message}</p>
            <small>Just now</small>
        </div>
    `;
    
    // Add to top of list
    notificationList.insertBefore(notificationItem, notificationList.firstChild);
    
    // Limit to 10 notifications
    const items = notificationList.querySelectorAll('.notification-item');
    if (items.length > 10) {
        items[items.length - 1].remove();
    }
}

// Show toast notification
function showToastNotification(notification) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast toast-${notification.priority || 'info'}`;
    toast.innerHTML = `
        <div class="toast-icon">
            <i class="fas fa-${notification.icon || 'bell'}"></i>
        </div>
        <div class="toast-content">
            <h4>${notification.title}</h4>
            <p>${notification.message}</p>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    // Add to toast container
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    }
    
    toastContainer.appendChild(toast);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.add('fade-out');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }
    }, 5000);
}

// Play notification sound
function playNotificationSound() {
    try {
        // Create audio element for notification sound
        const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LBdSoFJHbN8tmJOAgSaLvr458NEAwOp+HvwW0ec');
        audio.volume = 0.3;
        audio.play().catch(e => console.log('Could not play notification sound:', e));
    } catch (error) {
        console.log('Notification sound not available:', error);
    }
}

// Update connection status indicator
function updateConnectionStatus(connected) {
    const statusIndicator = document.querySelector('.connection-status');
    if (statusIndicator) {
        statusIndicator.className = `connection-status ${connected ? 'connected' : 'disconnected'}`;
        statusIndicator.title = connected ? 'Real-time updates connected' : 'Real-time updates disconnected';
    }
}

// Show general notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} notification-alert`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
        ${message}
    `;
    
    const container = document.querySelector('.admin-content');
    if (container) {
        container.insertBefore(notification, container.firstChild);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }
}

// Dashboard refresh functionality
function refreshDashboardData() {
    // In a real application, this would fetch updated data via AJAX
    console.log('🔄 Refreshing dashboard data...');
    
    // Simulate data refresh
    setTimeout(() => {
        console.log('✅ Dashboard data refreshed');
        showNotification('Dashboard data updated', 'success');
    }, 1000);
}

// Export data functionality
function exportData(type) {
    console.log(`📊 Exporting ${type} data...`);
    
    // In a real application, this would generate and download the file
    setTimeout(() => {
        showNotification(`${type} data exported successfully`, 'success');
    }, 1500);
}

// Confirmation dialogs
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Form validation helpers
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePhone(phone) {
    const phoneRegex = /^[\+]?[1-9][\d]{9,14}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

// Auto-save functionality for forms
function enableAutoSave(formId) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    const inputs = form.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('input', debounce(() => {
            saveFormData(formId);
        }, 1000));
    });
}

function saveFormData(formId) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    localStorage.setItem(`form_${formId}`, JSON.stringify(data));
    console.log('💾 Form data auto-saved');
}

function loadFormData(formId) {
    const savedData = localStorage.getItem(`form_${formId}`);
    if (!savedData) return;
    
    try {
        const data = JSON.parse(savedData);
        const form = document.getElementById(formId);
        
        Object.entries(data).forEach(([name, value]) => {
            const field = form.querySelector(`[name="${name}"]`);
            if (field) {
                field.value = value;
            }
        });
        
        console.log('📁 Form data loaded from auto-save');
    } catch (error) {
        console.error('Error loading saved form data:', error);
    }
}

// Debounce utility function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Keyboard shortcuts
function initKeyboardShortcuts() {
    document.addEventListener('keydown', (e) => {
        // Ctrl/Cmd + S: Save current form
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            const form = document.querySelector('form');
            if (form) {
                form.dispatchEvent(new Event('submit'));
            }
        }
        
        // Ctrl/Cmd + R: Refresh dashboard data
        if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
            if (window.location.pathname.includes('dashboard')) {
                e.preventDefault();
                refreshDashboardData();
            }
        }
        
        // ESC: Close modals
        if (e.key === 'Escape') {
            const modal = document.querySelector('.modal.show');
            if (modal) {
                modal.classList.remove('show');
            }
        }
    });
}

// Initialize admin panel
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Kashmir Junction Admin Panel Initialized');
    
    // Initialize WebSocket connection
    initWebSocket();
    
    // Initialize keyboard shortcuts
    initKeyboardShortcuts();
    
    // Add connection status indicator
    const header = document.querySelector('.admin-header .header-right');
    if (header) {
        const statusIndicator = document.createElement('div');
        statusIndicator.className = 'connection-status disconnected';
        statusIndicator.innerHTML = '<i class="fas fa-circle"></i>';
        statusIndicator.title = 'Real-time updates status';
        header.insertBefore(statusIndicator, header.firstChild);
    }
    
    // Auto-save enabled forms
    const forms = document.querySelectorAll('form[data-autosave]');
    forms.forEach(form => {
        enableAutoSave(form.id);
        loadFormData(form.id);
    });
    
    // Initialize tooltips
    const tooltipElements = document.querySelectorAll('[title]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
});

// Tooltip functions
function showTooltip(e) {
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = e.target.title;
    e.target.title = ''; // Remove title to prevent browser tooltip
    
    document.body.appendChild(tooltip);
    
    const rect = e.target.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
}

function hideTooltip(e) {
    const tooltip = document.querySelector('.tooltip');
    if (tooltip) {
        e.target.title = tooltip.textContent; // Restore title
        tooltip.remove();
    }
}

// Window beforeunload handler for unsaved changes
window.addEventListener('beforeunload', function(e) {
    const unsavedForms = document.querySelectorAll('form.unsaved-changes');
    if (unsavedForms.length > 0) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Mark forms as having unsaved changes
document.addEventListener('input', function(e) {
    if (e.target.form) {
        e.target.form.classList.add('unsaved-changes');
    }
});

document.addEventListener('submit', function(e) {
    if (e.target.tagName === 'FORM') {
        e.target.classList.remove('unsaved-changes');
    }
});

// Export admin utilities for global use
window.AdminUtils = {
    showNotification,
    confirmAction,
    validateEmail,
    validatePhone,
    refreshDashboardData,
    exportData,
    debounce
};