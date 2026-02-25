// ============================================
// PROFESSIONAL LIBRARY DASHBOARD - JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
});

// Initialize Dashboard
function initializeDashboard() {
    console.log('Dashboard initialized');
    addInteractiveFeatures();
    setupMenuItemAnimations();
    displayCurrentDateTime();
}

// Add Interactive Features
function addInteractiveFeatures() {
    const menuLinks = document.querySelectorAll('nav a');
    
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Add active state
            menuLinks.forEach(item => item.style.opacity = '0.7');
            this.style.opacity = '1';
            
            // Show feedback
            showNotification(`Navigating to ${this.textContent.trim()}...`, 'info');
        });

        link.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
        });

        link.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
}

// Setup Menu Item Animations
function setupMenuItemAnimations() {
    const navItems = document.querySelectorAll('nav li');
    
    navItems.forEach((item, index) => {
        item.style.animation = `fadeIn 0.5s ease forwards`;
        item.style.animationDelay = `${index * 0.1}s`;
    });
}

// Display Current Date and Time
function displayCurrentDateTime() {
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    
    const now = new Date().toLocaleDateString('en-US', options);
    
    // You can use this to update a timestamp element if needed
    console.log('Current Date & Time:', now);
}

// Notification System
function showNotification(message, type = 'info') {
    // Create notification container if it doesn't exist
    let notificationContainer = document.getElementById('notification-container');
    
    if (!notificationContainer) {
        notificationContainer = document.createElement('div');
        notificationContainer.id = 'notification-container';
        notificationContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        `;
        document.body.appendChild(notificationContainer);
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        background: ${getNotificationColor(type)};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        animation: slideIn 0.3s ease;
        font-weight: 500;
        position: relative;
        padding-left: 45px;
    `;

    // Add icon
    const icon = document.createElement('span');
    icon.style.cssText = `
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
    `;
    icon.textContent = getNotificationIcon(type);
    notification.insertBefore(icon, notification.firstChild);

    notificationContainer.appendChild(notification);

    // Auto remove after 4 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Get Notification Color
function getNotificationColor(type) {
    const colors = {
        'success': '#27ae60',
        'error': '#e74c3c',
        'warning': '#f39c12',
        'info': '#3498db'
    };
    return colors[type] || colors['info'];
}

// Get Notification Icon
function getNotificationIcon(type) {
    const icons = {
        'success': '✓',
        'error': '✕',
        'warning': '⚠',
        'info': 'ℹ'
    };
    return icons[type] || icons['info'];
}

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);

// Smooth scroll behavior
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Page visibility detection
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        console.log('User left the page');
    } else {
        console.log('User returned to the page');
    }
});

// Export for use in other scripts
window.DashboardUtils = {
    showNotification,
    displayCurrentDateTime
};