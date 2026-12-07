
@extends('layouts.admin')

@section('title', 'Konfirmasi Logout — Admin BPMSPH')

@section('content')
<style>
    .logout-page {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: #F5F9FE;
    }

    .logout-card {
        width: 100%;
        max-width: 400px;
        padding: 36px 32px 30px;
        text-align: center;
        background: #fff;
        border: 1px solid #DCE7F5;
        border-radius: 16px;
        box-shadow: 0 8px 24px -12px rgba(11,63,120,.18);
    }

    .logout-icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #EAF3FC;
        color: #2E65AB;
        font-size: 26px;
    }

    .logout-card h1 {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .logout-card p {
        font-size: 13.5px;
        color: #5B6B84;
        line-height: 1.5;
        margin-bottom: 26px;
    }

    .logout-actions {
        display: flex;
        gap: 10px;
    }

    .logout-actions .btn {
        flex: 1;
        padding: 11px 8px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .logout-confirm {
        background: #2E65AB;
        color: #fff;
        border-color: #2E65AB;
    }

    .logout-confirm:hover {
        background: #214D87;
        color: #fff;
    }
</style>

<div class="logout-page">
    <div class="logout-card">
        <div class="logout-icon">
            <i class="bi bi-box-arrow-right"></i>
        </div>

        <h1>Yakin ingin keluar?</h1>

        <p>
            Anda akan keluar dari Dashboard Admin BPMSPH.
            Sesi Anda akan diakhiri dan perlu login kembali
            untuk mengakses dashboard.
        </p>

        <div class="logout-actions">
            <a href="{{ route('pakta.admin.dashboard') }}"
               class="btn btn-outline-secondary">
                Batal
            </a>

            <form action="{{ route('pakta.admin.logout') }}"
                  method="POST"
                  style="flex: 1; margin: 0;">
                @csrf
                <button type="submit"
                        class="btn logout-confirm w-100">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
