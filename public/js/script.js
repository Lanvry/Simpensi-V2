document.addEventListener('DOMContentLoaded', function () {
    // Initialize charts

    // Mobile sidebar toggle
    const openSidebarBtn = document.getElementById('open-sidebar');
    const closeSidebarBtn = document.getElementById('close-sidebar');
    const mobileSidebar = document.getElementById('mobile-sidebar');
    const mobileSidebarBackdrop = document.getElementById('mobile-sidebar-backdrop');

    if (openSidebarBtn && closeSidebarBtn && mobileSidebar && mobileSidebarBackdrop) {
        openSidebarBtn.addEventListener('click', function () {
            mobileSidebar.classList.add('open');
            mobileSidebarBackdrop.classList.remove('hidden');
            setTimeout(() => {
                mobileSidebarBackdrop.classList.remove('opacity-0');
            }, 10);
            document.body.style.overflow = 'hidden';
        });

        closeSidebarBtn.addEventListener('click', closeMobileSidebar);
        mobileSidebarBackdrop.addEventListener('click', closeMobileSidebar);

        function closeMobileSidebar() {
            mobileSidebar.classList.remove('open');
            mobileSidebarBackdrop.classList.add('opacity-0');
            setTimeout(() => {
                mobileSidebarBackdrop.classList.add('hidden');
            }, 300);
            document.body.style.overflow = '';
        }
    }

    // User dropdown toggle
    const userMenuBtn = document.getElementById('user-menu');
    const userDropdown = document.getElementById('user-dropdown');

    if (userMenuBtn && userDropdown) {
        userMenuBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            userDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function () {
            if (userDropdown.classList.contains('show')) {
                userDropdown.classList.remove('show');
            }
        });

        // Prevent dropdown from closing when clicking inside
        userDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // Close mobile sidebar on larger screens
    function handleResize() {
        if (window.innerWidth >= 1024 && mobileSidebar) {
            mobileSidebar.classList.remove('open');
            if (mobileSidebarBackdrop) {
                mobileSidebarBackdrop.classList.add('hidden');
                mobileSidebarBackdrop.classList.add('opacity-0');
            }
            document.body.style.overflow = '';
        }
    }

    window.addEventListener('resize', handleResize);

    // Add animation delay classes
    document.querySelectorAll('.animate-slide-up').forEach((el, index) => {
        el.style.animationDelay = `${index * 100}ms`;
    });
    
    const countElements = document.querySelectorAll('#responded-count');

    if (countElements.length === 0) return;
    alert(window.location.origin);
    fetch(`${window.location.origin}/letters/incoming/responded`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            countElements.forEach(el => {
                if (data?.count > 0) {
                    el.textContent = data.count;
                    el.classList.remove('hidden');
                } else {
                    el.classList.add('hidden');
                }
            });
        })
        .catch(error => {
            console.error('Gagal mengambil data:', error);
        });

});
