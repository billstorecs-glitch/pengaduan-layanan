<aside class="admin-shell-sidebar" id="adminSidebar">
    <div class="admin-shell-brand">
        <img src="{{ asset('img/logo-bpmsph.jpeg') }}" alt="Logo BPMSPH">
        <span>
            <strong>BPMSPH</strong>
            <small>{{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin Pakta Integritas' }}</small>
        </span>
        <button class="admin-shell-close-toggle" id="adminSidebarClose" type="button" aria-label="Tutup menu">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>

    <div class="admin-shell-label">{{ auth()->user()->isSuperAdmin() ? 'Akses Super Admin' : 'Menu Utama' }}</div>
    <nav class="admin-shell-menu" aria-label="{{ auth()->user()->isSuperAdmin() ? 'Navigasi Super Admin' : 'Navigasi Admin Pakta Integritas' }}">
        @if(auth()->user()->isSuperAdmin())
        <a href="{{ route('admin.dashboard') }}"
           @class(['is-active' => request()->routeIs('admin.dashboard')])>
            <i class="bi bi-grid" aria-hidden="true"></i>
            <span>Dashboard Utama</span>
        </a>
        <a href="{{ route('admin.pengaduan.index') }}"
           @class(['is-active' => request()->routeIs('admin.pengaduan.*')])>
            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
            <span>Data Pengaduan</span>
        </a>
        <a href="{{ route('admin.users.index') }}"
           @class(['is-active' => request()->routeIs('admin.users.*')])>
            <i class="bi bi-people" aria-hidden="true"></i>
            <span>Kelola Akun</span>
        </a>
        @endif
        <a href="{{ route('pakta.admin.dashboard') }}"
           @class(['is-active' => request()->routeIs('pakta.admin.dashboard')])>
            <i class="bi bi-speedometer2" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('pakta.admin.pengisi-pakta') }}"
           @class(['is-active' => request()->routeIs('pakta.admin.pengisi-pakta', 'pakta.admin.pakta.penilaian', 'pakta.admin.pakta.penilaian.store')])>
            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
            <span>Pengisi Pakta</span>
        </a>
        <a href="{{ route('pakta.admin.logout.confirm') }}"
           @class(['is-active' => request()->routeIs('pakta.admin.logout.confirm')])>
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            <span>Keluar</span>
        </a>
    </nav>
</aside>

<button class="admin-shell-backdrop" id="adminSidebarBackdrop" type="button" aria-label="Tutup menu"></button>
<button class="admin-shell-toggle" id="adminSidebarToggle" type="button"
        aria-label="Buka menu" aria-controls="adminSidebar" aria-expanded="false">
    <i class="bi bi-list" aria-hidden="true"></i>
</button>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('adminSidebarToggle');
    const closeToggle = document.getElementById('adminSidebarClose');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    const main = document.querySelector('.admin-shell-main');
    const mobileBreakpoint = window.matchMedia('(max-width: 1100px)');

    if (!sidebar || !toggle || !backdrop || !main) {
        return;
    }

    function setExpanded(isExpanded) {
        toggle.setAttribute('aria-expanded', String(isExpanded));
        toggle.setAttribute('aria-label', isExpanded ? 'Tutup menu' : 'Buka menu');
        toggle.innerHTML = isExpanded
            ? '<i class="bi bi-x-lg" aria-hidden="true"></i>'
            : '<i class="bi bi-list" aria-hidden="true"></i>';
    }

    function closeMobileMenu() {
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
        setExpanded(false);
    }

    toggle.addEventListener('click', function () {
        if (mobileBreakpoint.matches) {
            const isOpen = sidebar.classList.toggle('show');
            backdrop.classList.toggle('show', isOpen);
            setExpanded(isOpen);
            return;
        }

        const isClosed = sidebar.classList.toggle('close');
        main.classList.toggle('full', isClosed);
        setExpanded(!isClosed);
    });

    closeToggle.addEventListener('click', closeMobileMenu);
    backdrop.addEventListener('click', closeMobileMenu);

    sidebar.addEventListener('click', function (event) {
        if (mobileBreakpoint.matches && event.target.closest('a')) {
            closeMobileMenu();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && mobileBreakpoint.matches && sidebar.classList.contains('show')) {
            closeMobileMenu();
            toggle.focus();
        }
    });

    mobileBreakpoint.addEventListener('change', function () {
        sidebar.classList.remove('show', 'close');
        backdrop.classList.remove('show');
        main.classList.remove('full');
        setExpanded(!mobileBreakpoint.matches);
    });

    setExpanded(!mobileBreakpoint.matches);
});
</script>
