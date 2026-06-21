document.addEventListener('DOMContentLoaded', function() {
    const mobileMenu = document.querySelector('.mobile-menu');
    const navbar = document.querySelector('.navbar');
    const authButtons = document.querySelector('.auth-buttons');
    
    if (mobileMenu) {
        mobileMenu.addEventListener('click', function() {
            if (navbar && authButtons) {
                if (navbar.style.display === 'flex') {
                    navbar.style.display = '';
                    authButtons.style.display = '';
                } else {
                    navbar.style.display = 'flex';
                    authButtons.style.display = 'flex';
                    navbar.style.flexDirection = 'column';
                    navbar.style.position = 'absolute';
                    navbar.style.top = '70px';
                    navbar.style.left = '0';
                    navbar.style.width = '100%';
                    navbar.style.backgroundColor = 'white';
                    navbar.style.padding = '20px';
                    navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
                    
                    authButtons.style.position = 'absolute';
                    authButtons.style.top = '250px';
                    authButtons.style.left = '0';
                    authButtons.style.width = '100%';
                    authButtons.style.backgroundColor = 'white';
                    authButtons.style.padding = '20px';
                    authButtons.style.justifyContent = 'center';
                }
            }
        });
    }

    // Prevent default for dropdown toggle
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
        });
    });

    // Smooth scroll for in-page anchors
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if(targetId.length > 1) {
                const target = document.querySelector(targetId);
                if(target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    target.focus({preventScroll:true});
                }
            }
        });
    });

    // Reveal on scroll for elements with .fade-in
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
});

function showMessage(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = message;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '80px';
    alertDiv.style.right = '20px';
    alertDiv.style.padding = '15px 20px';
    alertDiv.style.backgroundColor = type === 'success' ? '#28a745' : '#dc3545';
    alertDiv.style.color = 'white';
    alertDiv.style.borderRadius = '5px';
    alertDiv.style.zIndex = '9999';
    
    document.body.appendChild(alertDiv);
    setTimeout(() => alertDiv.remove(), 3000);
}