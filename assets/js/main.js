/**
 * DevsJ - Main JavaScript File
 * Handles animations, form interactions, and UI enhancements
 */

// Mobile Sidebar Toggle - Initialize immediately
(function() {
    'use strict';
    
    let sidebarInitialized = false;
    
    function initSidebar() {
        // Prevent multiple initializations
        if (sidebarInitialized) return;
        
        const sidebar = document.getElementById('mobileSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        if (!sidebar || !sidebarToggle) {
            // Retry if elements not loaded yet
            setTimeout(initSidebar, 100);
            return;
        }
        
        sidebarInitialized = true;
        
        // Remove any Bootstrap data attributes that might interfere
        sidebarToggle.removeAttribute('data-bs-toggle');
        sidebarToggle.removeAttribute('data-bs-target');
        sidebarToggle.removeAttribute('aria-expanded');
        
        // Toggle sidebar function
        function toggleSidebar() {
            if (!sidebar) return;
            
            const isActive = sidebar.classList.contains('active');
            
            if (isActive) {
                // Close sidebar
                sidebar.classList.remove('active');
                document.body.classList.remove('sidebar-open');
                
                // Remove inline styles after animation
                setTimeout(() => {
                    sidebar.style.visibility = '';
                    sidebar.style.opacity = '';
                    sidebar.style.pointerEvents = '';
                }, 400);
            } else {
                // Open sidebar
                sidebar.classList.add('active');
                document.body.classList.add('sidebar-open');
                
                // Force apply styles
                sidebar.style.visibility = 'visible';
                sidebar.style.opacity = '1';
                sidebar.style.pointerEvents = 'all';
            }
        }
        
        // Open/Close sidebar on toggle button click
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            // Force remove Bootstrap collapse classes if any
            const collapseElements = document.querySelectorAll('.navbar-collapse');
            collapseElements.forEach(el => {
                el.classList.remove('show');
            });
            
            toggleSidebar();
        }, true); // Use capture phase to run before Bootstrap
        
        // Also add mousedown event as backup
        sidebarToggle.addEventListener('mousedown', function(e) {
            e.preventDefault();
        }, true);
        
        // Close sidebar function
        function closeSidebar() {
            if (!sidebar) return;
            
            sidebar.classList.remove('active');
            document.body.classList.remove('sidebar-open');
            
            // Remove inline styles after animation
            setTimeout(() => {
                sidebar.style.visibility = '';
                sidebar.style.opacity = '';
                sidebar.style.pointerEvents = '';
            }, 400);
        }
        
        if (sidebarClose) {
            sidebarClose.addEventListener('click', function(e) {
                e.preventDefault();
                closeSidebar();
            });
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function(e) {
                e.preventDefault();
                closeSidebar();
            });
        }
        
        // Close sidebar when clicking on a link
        const sidebarLinks = document.querySelectorAll('.sidebar-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                setTimeout(() => {
                    closeSidebar();
                }, 300);
            });
        });
        
        // Close sidebar on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar && sidebar.classList.contains('active')) {
                closeSidebar();
            }
        });
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebar);
    } else {
        initSidebar();
    }
})();

document.addEventListener('DOMContentLoaded', function() {
    
    // Animate skill progress bars on scroll
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBar = entry.target;
                const width = progressBar.getAttribute('data-width');
                progressBar.style.width = width + '%';
                observer.unobserve(progressBar);
            }
        });
    }, observerOptions);

    // Observe all progress bars
    document.querySelectorAll('.neon-progress-bar').forEach(bar => {
        observer.observe(bar);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    // Close sidebar if open
                    if (sidebar && sidebar.classList.contains('active')) {
                        closeSidebar();
                        setTimeout(() => {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }, 300);
                    } else {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            }
        });
    });
    
    // Highlight active navigation item based on hash
    function updateActiveNav() {
        const hash = window.location.hash;
        const currentPage = window.location.pathname.split('/').pop();
        
        // Remove all active classes first
        document.querySelectorAll('.nav-link, .sidebar-link').forEach(link => {
            link.classList.remove('active');
        });
        
        // Add active class to current page links
        document.querySelectorAll('.nav-link, .sidebar-link').forEach(link => {
            const linkHref = link.getAttribute('href');
            const linkPage = linkHref.split('#')[0].split('/').pop();
            
            if (hash && linkHref.includes(hash)) {
                link.classList.add('active');
            } else if (!hash && linkPage === currentPage) {
                link.classList.add('active');
            }
        });
    }
    
    // Update on page load and hash change
    updateActiveNav();
    window.addEventListener('hashchange', updateActiveNav);

    // Contact form handler
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = {
                name: document.getElementById('contactName').value,
                email: document.getElementById('contactEmail').value,
                message: document.getElementById('contactMessage').value
            };

            // Simple validation
            if (!formData.name || !formData.email || !formData.message) {
                showNotification('لطفاً تمام فیلدها را پر کنید', 'error');
                return;
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(formData.email)) {
                showNotification('ایمیل معتبر نیست', 'error');
                return;
            }

            // Simulate form submission (you can replace this with actual AJAX call)
            showNotification('پیام شما با موفقیت ارسال شد!', 'success');
            contactForm.reset();
        });
    }

    // Add animation to cards on scroll
    const cardObserver = new IntersectionObserver(function(entries) {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 100);
                cardObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.neon-card, .skill-card, .project-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        cardObserver.observe(card);
    });
});

/**
 * Show notification message
 */
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Style the notification
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        padding: 1rem 2rem;
        border-radius: 50px;
        z-index: 9999;
        animation: slideDown 0.3s ease;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
    `;

    if (type === 'success') {
        notification.style.background = 'linear-gradient(90deg, #00FFC6, #6C63FF)';
        notification.style.color = '#fff';
    } else if (type === 'error') {
        notification.style.background = 'rgba(220, 53, 69, 0.9)';
        notification.style.color = '#fff';
    } else {
        notification.style.background = 'linear-gradient(90deg, #6C63FF, #FF0080)';
        notification.style.color = '#fff';
    }

    document.body.appendChild(notification);

    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideUp 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideDown {
        from {
            transform: translateX(-50%) translateY(-100%);
            opacity: 0;
        }
        to {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
    }
    
    @keyframes slideUp {
        from {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
        to {
            transform: translateX(-50%) translateY(-100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

