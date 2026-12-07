@extends('layouts.admin')

@section('title', $title)

@push('styles')
<style>
    .form-option-edit-page {
        min-height: calc(100vh - 70px);
        padding: 28px;
        background: #f2f6fc;
        color: #293544;
    }

    .form-option-edit-page__header {
        margin-bottom: 22px;
    }

    .form-option-edit-page__header h1 {
        margin: 0 0 6px;
        color: #214d87;
        font-size: 24px;
        font-weight: 700;
    }

    .form-option-edit-card {
        width: 100%;
        padding: 22px;
        border: 1px solid #dce7f5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(11, 63, 120, .05);
    }

    .form-option-edit-card form {
        display: grid;
        gap: 9px;
    }

    .form-option-edit-card label {
        font-size: 13px;
        font-weight: 600;
    }

    .form-option-edit-card input {
        width: 100%;
        min-height: 42px;
        padding: 9px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }

    .form-option-edit-card input:focus-visible {
        border-color: #2e65ab;
        outline: 3px solid rgba(46, 101, 171, .18);
    }

    .form-option-edit-card__error {
        margin: 0;
        color: #b42318;
        font-size: 12px;
    }

    .form-option-edit-card__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 8px;
    }

    .form-option-edit-card__actions a,
    .form-option-edit-card__actions button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 9px 15px;
        border: 0;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .form-option-edit-card__actions button {
        background: #2e65ab;
        color: #fff;
    }

    .form-option-edit-card__actions a {
        background: #e2e8f0;
        color: #334155;
    }

    @media (max-width: 1100px) {
        .form-option-edit-page__header {
            padding-left: 56px;
        }
    }

    @media (max-width: 760px) {
        .form-option-edit-page {
            padding: 20px 14px;
        }

        .form-option-edit-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')
<main class="form-option-edit-page">
    <header class="form-option-edit-page__header">
        <h1>{{ $title }}</h1>
    </header>

    <section class="form-option-edit-card">
        <form method="POST" action="{{ route($updateRoute, $formOption) }}">
            @csrf
            @method('PUT')

            <label for="form-option-name">
                {{ $field === 'kategori' ? 'Nama kategori' : 'Nama kepentingan' }}
            </label>
            <input id="form-option-name"
                   name="{{ $field }}"
                   value="{{ old($field, $formOption->name) }}"
                   maxlength="255"
                   required
                   autofocus>

            @error($field)
                <p class="form-option-edit-card__error" role="alert">{{ $message }}</p>
            @enderror

            <div class="form-option-edit-card__actions">
                <button type="submit">Simpan perubahan</button>
                <a href="{{ route('admin.form-options.index') }}">Batal</a>
            </div>
        </form>
    </section>
</main>
@endsection
