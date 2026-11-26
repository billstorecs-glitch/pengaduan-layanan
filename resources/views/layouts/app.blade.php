<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title','BPMSPH')</title>

<link rel="stylesheet" href="{{ asset('css/layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
<link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
<link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">

        <img src="{{ asset('img/logo-bpmsph.jpeg') }}"
             class="logo-img">

        <div class="logo-text">

            <h5>BPMSPH</h5>

            <span>Pengaduan Layanan</span>

        </div>

        <button type="button"
                class="sidebar-close-toggle"
                id="sidebarCloseButton"
                aria-label="Tutup navigasi"
                aria-expanded="true"
                aria-controls="sidebar">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>

    </div>

    <ul class="sidebar-menu">

        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">

            <a href="{{ route('home') }}">

                <i class="bi bi-house-door-fill"></i>

                <span>Beranda</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('layanan') ? 'active' : '' }}">

            <a href="{{ route('layanan') }}">

                <i class="bi bi-grid-fill"></i>

                <span>Layanan</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('pengaduan.index') ? 'active' : '' }}">

            <a href="{{ route('pengaduan.index') }}">

                <i class="bi bi-chat-left-text-fill"></i>

                <span>Pengaduan</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">

            <a href="{{ route('kontak') }}">

                <i class="bi bi-telephone-fill"></i>

                <span>Kontak</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('login') ? 'active' : '' }}">

            <a href="{{ route('login') }}">

                <i class="bi bi-box-arrow-in-right"></i>

                <span>Login</span>

            </a>

        </li>

    </ul>

</div>

<button type="button"
        class="sidebar-backdrop"
        id="sidebarBackdrop"
        aria-label="Tutup menu"></button>

<div class="main-content" id="mainContent">

    <button type="button"
            id="hamburger"
            class="sidebar-toggle"
            aria-label="Buka navigasi"
            aria-expanded="false"
            aria-controls="sidebar">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>

    @yield('content')

</div>

<script>

const sidebar=document.getElementById("sidebar");

const main=document.getElementById("mainContent");

const hamburger=document.getElementById("hamburger");
const sidebarCloseButton=document.getElementById("sidebarCloseButton");
const backdrop=document.getElementById("sidebarBackdrop");
const overlayBreakpoint=window.matchMedia('(max-width:1100px)');

function setSidebarOpenState(isOpen){
    document.body.classList.toggle('sidebar-open',isOpen);
    hamburger.setAttribute('aria-expanded',String(isOpen));
    sidebarCloseButton.setAttribute('aria-expanded',String(isOpen));
}

function closeSidebar(){
    if(overlayBreakpoint.matches){
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
    }else{
        sidebar.classList.add('close');
        main.classList.add('full');
    }

    setSidebarOpenState(false);
}

function openSidebar(){
    if(overlayBreakpoint.matches){
        sidebar.classList.add('show');
        backdrop.classList.add('show');
    }else{
        sidebar.classList.remove('close');
        main.classList.remove('full');
    }

    setSidebarOpenState(true);
}

hamburger.addEventListener('click',openSidebar);
sidebarCloseButton.addEventListener('click',closeSidebar);

backdrop.addEventListener('click',closeSidebar);

document.addEventListener('keydown',(event)=>{
    if(event.key==='Escape' && overlayBreakpoint.matches){
        closeSidebar();
    }
});

overlayBreakpoint.addEventListener('change',()=>{
    if(overlayBreakpoint.matches){
        sidebar.classList.remove('close','show');
        main.classList.remove('full');
        backdrop.classList.remove('show');
        setSidebarOpenState(false);
    }else{
        sidebar.classList.remove('show','close');
        backdrop.classList.remove('show');
        main.classList.remove('full');
        setSidebarOpenState(true);
    }
});

if(overlayBreakpoint.matches){
    sidebar.classList.remove('show');
    backdrop.classList.remove('show');
    setSidebarOpenState(false);
}else{
    setSidebarOpenState(true);
}

</script>

</body>

</html>