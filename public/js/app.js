(function () {
    function getTheme() {
        return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function setTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
        localStorage.setItem('wafa-theme', theme);
        updateThemeIcons();
    }

    function updateThemeIcons() {
        const isDark = getTheme() === 'dark';
        document.querySelectorAll('#theme-toggle .icon-sun').forEach(el => {
            el.style.display = isDark ? 'none' : 'block';
        });
        document.querySelectorAll('#theme-toggle .icon-moon').forEach(el => {
            el.style.display = isDark ? 'block' : 'none';
        });
    }

    function initTheme() {
        const saved = localStorage.getItem('wafa-theme');
        if (saved === 'dark' || saved === 'light') {
            setTheme(saved);
        } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            setTheme('dark');
        } else {
            updateThemeIcons();
        }

        document.querySelectorAll('#theme-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                setTheme(getTheme() === 'dark' ? 'light' : 'dark');
            });
        });
    }

    function initSidebar() {
        const wrapper = document.getElementById('app-wrapper');
        const toggle = document.getElementById('sidebar-toggle');
        if (!wrapper || !toggle) return;

        const isMobile = () => window.innerWidth <= 768;
        const collapsed = localStorage.getItem('wafa-sidebar-collapsed') === 'true';

        if (collapsed) {
            wrapper.classList.add('sidebar-collapsed');
        }

        document.documentElement.classList.remove('sidebar-collapsed-init');

        toggle.addEventListener('click', () => {
            if (isMobile()) {
                wrapper.classList.toggle('sidebar-open');
                wrapper.classList.remove('sidebar-collapsed');
                return;
            }

            wrapper.classList.remove('sidebar-open');
            wrapper.classList.toggle('sidebar-collapsed');
            localStorage.setItem(
                'wafa-sidebar-collapsed',
                wrapper.classList.contains('sidebar-collapsed') ? 'true' : 'false'
            );
        });

        document.querySelectorAll('.sidebar .nav-item').forEach(link => {
            link.addEventListener('click', () => {
                if (isMobile()) {
                    wrapper.classList.remove('sidebar-open');
                }
            });
        });

        window.addEventListener('resize', () => {
            if (!isMobile()) {
                wrapper.classList.remove('sidebar-open');
            } else {
                wrapper.classList.remove('sidebar-collapsed');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initTheme();
        initSidebar();

        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const ripples = document.createElement('span');
                ripples.style.left = x + 'px';
                ripples.style.top = y + 'px';
                ripples.classList.add('ripple');
                this.appendChild(ripples);

                setTimeout(() => ripples.remove(), 600);
            });
        });
    });
})();

window.showToast = function (message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <div>${message}</div>
        <button style="background:none;border:none;cursor:pointer;font-size:1.2rem;color:var(--color-text-muted);" onclick="this.parentElement.remove()">&times;</button>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'fadeOut 0.3s forwards';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
};
