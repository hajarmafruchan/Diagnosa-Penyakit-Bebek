// Modern Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all dashboard components
    initDashboardAnimations();
    initCFCircles();
    initProgressBars();
    initHoverEffects();
    initResponsiveBehavior();
});

// Dashboard animations
function initDashboardAnimations() {
    // Animate cards on load
    const cards = document.querySelectorAll('.userdash-stat-card, .userdash-card, .userdash-action-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease-out';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Animate welcome section
    const welcomeSection = document.querySelector('.userdash-header');
    if (welcomeSection) {
        welcomeSection.style.opacity = '0';
        welcomeSection.style.transform = 'scale(0.95)';
        
        setTimeout(() => {
            welcomeSection.style.transition = 'all 0.8s ease-out';
            welcomeSection.style.opacity = '1';
            welcomeSection.style.transform = 'scale(1)';
        }, 200);
    }
}

// Initialize CF circles
function initCFCircles() {
    const cfCircles = document.querySelectorAll('.cf-circle');
    cfCircles.forEach(circle => {
        const cf = circle.getAttribute('data-cf');
        if (cf) {
            circle.style.setProperty('--cf', cf);
            
            // Animate circle on scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'cfProgress 1.5s ease-out forwards';
                    }
                });
            });
            
            observer.observe(circle);
        }
    });
}

// Initialize progress bars
function initProgressBars() {
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.width = width;
                    }, 300);
                }
            });
        });
        
        observer.observe(bar);
    });
}

// Initialize hover effects
function initHoverEffects() {
    // Add ripple effect to action cards
    const actionCards = document.querySelectorAll('.userdash-action-card');
    actionCards.forEach(card => {
        card.addEventListener('mouseenter', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const ripple = document.createElement('span');
            ripple.style.position = 'absolute';
            ripple.style.width = '0';
            ripple.style.height = '0';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'rgba(255, 255, 255, 0.3)';
            ripple.style.transform = 'translate(-50%, -50%)';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.transition = 'all 0.6s ease-out';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.style.width = '300px';
                ripple.style.height = '300px';
                ripple.style.opacity = '0';
            }, 10);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // Add floating effect to stat cards
    const statCards = document.querySelectorAll('.userdash-stat-card');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
}

// Initialize responsive behavior
function initResponsiveBehavior() {
    // Handle mobile menu toggle with enhanced animations
    const sidebarToggle = document.getElementById('sidebarToggleTop');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function(e) {
            // Add ripple effect
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple-effect');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
            
            // Toggle sidebar with smooth animation
            document.body.classList.toggle('sidebar-toggled');
            
            // Add click animation
            this.style.transform = 'scale(0.9)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
        
        // Add hover effects
        sidebarToggle.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1) rotate(5deg)';
        });
        
        sidebarToggle.addEventListener('mouseleave', function() {
            if (!document.body.classList.contains('sidebar-toggled')) {
                this.style.transform = '';
            }
        });
    }

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            document.body.classList.remove('sidebar-toggled');
        }
    });

    // Add smooth scrolling to anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Utility functions
function animateValue(element, start, end, duration) {
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        element.textContent = Math.floor(current);
        
        if (current >= end) {
            element.textContent = end;
            clearInterval(timer);
        }
    }, 16);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes cfProgress {
        from {
            background: conic-gradient(#4e73df 0deg, #4e73df 0deg, #e2e8f0 0deg, #e2e8f0 360deg);
        }
        to {
            background: conic-gradient(#4e73df 0deg, #4e73df calc(var(--cf) * 3.6deg), #e2e8f0 calc(var(--cf) * 3.6deg), #e2e8f0 360deg);
        }
    }
    
    .userdash-stat-card, .userdash-card, .userdash-action-card {
        transition: all 0.3s ease-out;
    }
    
    .userdash-header {
        transition: all 0.8s ease-out;
    }
    
    .progress-bar {
        transition: width 1s ease-out;
    }
    
    .cf-circle {
        transition: all 1.5s ease-out;
    }
    
    /* Loading animation */
    .loading-shimmer {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }
    
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    
    /* Pulse animation for icons */
    .pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    /* Slide in animation */
    .slide-in {
        animation: slideIn 0.6s ease-out;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* Fade in animation */
    .fade-in {
        animation: fadeIn 0.6s ease-out;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    /* Scale in animation */
    .scale-in {
        animation: scaleIn 0.6s ease-out;
    }
    
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    /* Ripple effect for hamburger button */
    .ripple-effect {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: scale(0);
        animation: ripple 0.6s linear;
        pointer-events: none;
    }
    
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    /* Enhanced sidebar toggle animation */
    .sidebar {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    body.sidebar-toggled .sidebar {
        transform: translateX(-100%);
    }
    
    /* Smooth content transition */
    #content-wrapper {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    body.sidebar-toggled #content-wrapper {
        margin-left: 0;
    }
`;

document.head.appendChild(style);

// Export functions for global use
window.DashboardModern = {
    initDashboardAnimations,
    initCFCircles,
    initProgressBars,
    initHoverEffects,
    initResponsiveBehavior,
    animateValue
}; 