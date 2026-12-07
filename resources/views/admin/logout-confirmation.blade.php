@extends('layouts.admin')

@section('title', 'Konfirmasi Keluar — Dashboard Admin BPMSPH')

@section('content')
<style>
    .main-content:has(.pengaduan-logout-page) {
        background: #f3f8fd;
    }

    .pengaduan-logout-page {
        display: grid;
        min-height: 100vh;
        padding: 24px;
        place-items: center;
        background: #f3f8fd;
        color: #17243b;
        font-family: 'Inter', sans-serif;
    }

    .pengaduan-logout-card {
        width: min(100%, 324px);
        padding: 30px 28px 25px;
        border: 1px solid #dce8f8;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(37, 74, 120, .07);
        text-align: center;
    }

    .pengaduan-logout-icon {
        display: grid;
        width: 48px;
        height: 48px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #eaf3fc;
        color: #2e65ab;
        place-items: center;
    }

    .pengaduan-logout-icon svg {
        width: 24px;
        height: 24px;
    }

    .pengaduan-logout-card h1 {
        margin: 0 0 7px;
        color: #17243b;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .pengaduan-logout-card p {
        margin: 0 0 21px;
        color: #64748b;
        font-size: 11.5px;
        line-height: 1.55;
    }

    .pengaduan-logout-actions {
        display: flex;
        gap: 8px;
    }

    .pengaduan-logout-button {
        display: inline-flex;
        min-width: 0;
        min-height: 35px;
        flex: 1;
        align-items: center;
        justify-content: center;
        padding: 7px 10px;
        border: 1px solid #dce8f8;
        border-radius: 8px;
        background: #fff;
        color: #17243b;
        font: 700 11px 'Plus Jakarta Sans', sans-serif;
        text-decoration: none;
        cursor: pointer;
    }

    .pengaduan-logout-button:hover {
        background: #f5f9fe;
    }

    .pengaduan-logout-button--confirm {
        border-color: #2e65ab;
        background: #2e65ab;
        color: #fff;
    }

    .pengaduan-logout-button--confirm:hover {
        background: #214d87;
    }

    @media (max-width: 480px) {
        .pengaduan-logout-page {
            min-height: calc(100vh - 60px);
            padding: 20px;
        }

        .pengaduan-logout-card {
            width: min(100%, 360px);
        }
    }
</style>

<main class="pengaduan-logout-page">
    <section class="pengaduan-logout-card" aria-labelledby="logout-confirmation-title">
        <div class="pengaduan-logout-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
        </div>
        <h1 id="logout-confirmation-title">Yakin ingin keluar?</h1>
        <p>Anda akan keluar dari Dashboard Admin BPMSPH. Sesi Anda akan diakhiri dan perlu login kembali untuk mengakses dashboard.</p>
        <div class="pengaduan-logout-actions">
            <a class="pengaduan-logout-button" href="{{ route('admin.dashboard') }}">Batal</a>
            <form action="{{ route('logout') }}" method="POST" style="display: contents;">
                @csrf
                <button class="pengaduan-logout-button pengaduan-logout-button--confirm" type="submit">Ya, Keluar</button>
            </form>
        </div>
    </section>
</main>
@endsection
