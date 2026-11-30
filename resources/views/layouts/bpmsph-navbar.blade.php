@php
    $navigationItems = $navigationItems ?? [];
    $serviceName = $serviceName ?? null;
    $themeName = $themeName ?? 'home';
@endphp

<header class="bpmsph-site-header bpmsph-site-header--{{ $themeName }}">
    <div class="bpmsph-identity">
        <a class="bpmsph-brand" href="{{ route('home') }}">
            <img src="{{ asset('img/logo-bpmsph.jpeg') }}" alt="Logo BPMSPH">
            <span class="bpmsph-brand-copy">
                <span class="bpmsph-agency-name">Balai Pengujian Mutu dan Sertifikasi Produk Hewan</span>
            </span>
        </a>

        <button class="bpmsph-menu-toggle" type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="bpmsph-primary-navigation">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="bpmsph-navigation" id="bpmsph-primary-navigation" aria-label="Navigasi utama">
        <div class="bpmsph-nav-links">
            @foreach ($navigationItems as $item)
                <a href="{{ $item['url'] }}"
                   @class([
                       'is-active' => $item['active'] ?? false,
                       'bpmsph-nav-action' => $item['action'] ?? false,
                   ])>
                    <i class="{{ $item['icon'] ?? 'bi bi-circle' }}" aria-hidden="true"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.bpmsph-site-header');
    const toggle = header?.querySelector('.bpmsph-menu-toggle');
    const navigation = header?.querySelector('.bpmsph-navigation');

    if (!toggle || !navigation) {
        return;
    }

    function setMenuOpen(isOpen) {
        header.classList.toggle('is-menu-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        toggle.querySelector('i').className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
    }

    toggle.addEventListener('click', function () {
        setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    navigation.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
            setMenuOpen(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            toggle.focus();
        }
    });

    window.addEventListener('resize', function () {
        if (window.matchMedia('(min-width: 801px)').matches) {
            setMenuOpen(false);
        }
    });
});
</script>
