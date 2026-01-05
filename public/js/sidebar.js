document.addEventListener("DOMContentLoaded", () => {

    const sidebar = document.getElementById("sidebar");
    const toggleBtn = document.getElementById("toggleSidebar");

    // Create mobile overlay dynamically
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    overlay.id = 'sidebarOverlay';
    document.body.appendChild(overlay);

    // Create mobile menu button dynamically
    const mobileBtn = document.createElement('div');
    mobileBtn.className = 'mobile-menu-btn';
    mobileBtn.id = 'mobileMenuBtn';
    mobileBtn.innerHTML = '<span>☰</span>';
    document.body.appendChild(mobileBtn);

    // Desktop toggle functionality
    if (toggleBtn) {
        toggleBtn.addEventListener("click", (e) => {
            e.stopPropagation();

            // Only toggle collapsed on desktop
            if (window.innerWidth > 768) {
                sidebar.classList.toggle("collapsed");
            }
        });
    }

    // Mobile menu toggle
    mobileBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        sidebar.classList.toggle("active");
        overlay.classList.toggle("active");
    });

    // Close sidebar when clicking overlay
    overlay.addEventListener("click", () => {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener("click", (e) => {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
                sidebar.classList.remove("active");
                overlay.classList.remove("active");
            }
        }
    });

    // Handle window resize
    window.addEventListener("resize", () => {
        if (window.innerWidth > 768) {
            // Remove mobile-specific classes on desktop
            sidebar.classList.remove("active");
            overlay.classList.remove("active");
        }
    });

    // Dropdown toggles
    document.querySelectorAll(".dropdown-toggle").forEach(toggle => {
        toggle.addEventListener("click", (e) => {
            e.preventDefault();
            const parent = toggle.parentElement;

            // Close other dropdowns on mobile
            if (window.innerWidth <= 768) {
                document.querySelectorAll(".menu-group.open").forEach(group => {
                    if (group !== parent) {
                        group.classList.remove("open");
                    }
                });
            }

            parent.classList.toggle("open");
        });
    });

});
