<div class="wrapper">

<aside class="sidebar" id="sidebar">

        <div>

            <div class="brand">
                <div class="logo-box">
                    <img src="{{ asset('img/logo-bpmsph.jpeg') }}" alt="Logo BPMSPH">
                </div>
                <div class="brand-text">
                    <h3>BPMSPH</h3>
                    <small>Pakta Integritas</small>
                </div>
                <button id="hamburger" class="hamburger" type="button"
                        aria-label="Buka menu" aria-controls="pakta-navigation" aria-expanded="false">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
            </div>

            <div class="nav-label">Menu Utama</div>
            <nav class="nav" id="pakta-navigation">

                <a href="{{ route('pakta.dashboard') }}"
                   class="menu {{ request()->routeIs('pakta.dashboard') ? 'active' : '' }}">

                    <i class="bi bi-speedometer2"></i>

                    <span>Dashboard</span>

                </a>

                <a href="{{ route('pakta.form') }}"
                   class="menu {{ request()->routeIs('pakta.form') ? 'active' : '' }}">

                    <i class="bi bi-file-earmark-text"></i>

                    <span>Pakta Integritas</span>

                </a>

            </nav>

        </div>

        <div class="bottom">

            <a href="{{ route('pakta.admin.login') }}" class="menu">

                <i class="bi bi-box-arrow-in-right"></i>

                <span>Login Admin</span>

            </a>

        </div>

    </aside>
        <main class="content">

<script>
document.addEventListener("DOMContentLoaded", function () {
    const hamburger = document.getElementById("hamburger");
    const sidebar = document.getElementById("sidebar");
    const content = document.querySelector(".content");

    if (!hamburger || !sidebar) {
        return;
    }

    hamburger.addEventListener("click", function () {
        const isOpen = sidebar.classList.toggle("close");
        hamburger.setAttribute("aria-expanded", String(isOpen));
        hamburger.setAttribute("aria-label", isOpen ? "Tutup menu" : "Buka menu");
        if (content) {
            content.classList.toggle("full", isOpen);
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && sidebar.classList.contains("close")) {
            sidebar.classList.remove("close");
            hamburger.setAttribute("aria-expanded", "false");
            hamburger.setAttribute("aria-label", "Buka menu");
            if (content) {
                content.classList.remove("full");
            }
        }
    });
});
</script>