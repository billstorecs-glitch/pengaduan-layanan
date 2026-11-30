
@extends('layouts.app')

@section('title', 'Login Admin Pengaduan')

@section('content')

<div class="login-page">

    <div class="login-card">

        <div class="login-header">

            <img src="{{ asset('img/logo-bpmsph.jpeg') }}" class="login-logo">

            <h2>Login Admin Pengaduan</h2>

            <p>
                Masuk untuk mengelola Dashboard dan data Pengaduan Layanan BPMSPH
            </p>

        </div>

        <form method="POST" action="{{ route('login.post') }}">

            @csrf

            <div class="mb-3">
                <label>Username</label>
                <input
                    type="text"
                    class="form-control"
                    name="username"
                    value="{{ old('username') }}"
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

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <button class="btn-login" type="submit">
                Masuk
            </button>

        </form>

    </div>

</div>

@endsection
