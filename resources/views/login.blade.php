@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')

<div class="login-page">

    <div class="login-card">

        <div class="login-header">

            <img src="{{ asset('img/logo-bpmsph.jpeg') }}" class="login-logo">

            <h2>Login Admin</h2>

            <p>
                Sistem Pengaduan Layanan BPMSPH
            </p>

        </div>

        <form method="POST" action="{{ route('login') }}">

            @csrf

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    class="form-control"
                    name="email"
                    required>

            </div>

            <div class="mb-4">

                <label>Password</label>

                <input
                    type="password"
                    class="form-control"
                    name="password"
                    required>

            </div>

            <button class="btn-login">

                <i class="bi bi-box-arrow-in-right"></i>

                Masuk

            </button>

        </form>

    </div>

</div>

@endsection