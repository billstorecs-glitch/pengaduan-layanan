@extends('layouts.admin')

@section('title', 'Pengelolaan Pilihan Form')

@push('styles')
<style>
    .form-options-page {
    min-height: calc(100vh - 70px);
    padding: 28px;
    background: #f2f6fc;
    color: #293544;
}

    .form-options-page__header {
    margin-bottom: 22px;
    }

    .form-options-page__header h1 {
        margin: 0 0 6px;
        color: #214d87;
        font-size: 24px;
        font-weight: 700;
    }

    .form-options-page__header p {
        margin: 0;
        color: #64748b;
    }

    .form-options-page__alert {
        margin-bottom: 18px;
        padding: 12px 16px;
        border: 1px solid #86efac;
        border-radius: 9px;
        background: #e9fbef;
        color: #15803d;
    }

    .form-options-page__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
}

.form-options-page__grid--single {
    grid-template-columns: minmax(0, 1fr);
    max-width: none;
}

    .form-options-card {
        min-width: 0;
        padding: 20px;
        border: 1px solid #dce7f5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(11, 63, 120, .05);
    }

    .form-options-card h2 {
        margin: 0 0 6px;
        color: #214d87;
        font-size: 18px;
    }

    .form-options-card__description {
        margin: 0 0 16px;
        color: #64748b;
        font-size: 13px;
    }

    .form-options-card form {
        display: grid;
        gap: 8px;
        margin-bottom: 18px;
    }

    .form-options-card label {
        font-size: 13px;
        font-weight: 600;
    }

    .form-options-card input {
        width: 100%;
        min-height: 42px;
        padding: 9px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }

    .form-options-card input:focus-visible {
        border-color: #2e65ab;
        outline: 3px solid rgba(46, 101, 171, .18);
    }

    .form-options-card button {
        justify-self: start;
        min-height: 40px;
        padding: 9px 15px;
        border: 0;
        border-radius: 8px;
        background: #2e65ab;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }

    .form-options-card button:hover {
        background: #214d87;
    }

    .form-options-card__error {
        margin: 0;
        color: #b42318;
        font-size: 12px;
    }

    .form-options-card__list {
        display: grid;
        gap: 7px;
        max-height: 360px;
        margin: 0;
        padding: 0;
        overflow-y: auto;
        list-style: none;
    }

    .form-options-card__list li {
        padding: 9px 11px;
        border-radius: 7px;
        background: #f2f6fc;
        overflow-wrap: anywhere;
        font-size: 13px;
    }

    .form-options-card__list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.form-option-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.form-option-actions .form-option-delete {
    display: flex;
    margin: 0;
}

.form-options-card .form-option-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    padding: 0;
    border: 0;
    border-radius: 7px;
    font-size: 16px;
    text-decoration: none;
    cursor: pointer;
}

.form-options-card .form-option-action--edit {
    background: #e8efff;
    color: #214d87;
}

.form-options-card .form-option-action--delete {
    background: #fee2e2;
    color: #b42318;
}

.form-options-card .form-option-action--delete:hover {
    background: #fecaca;
}

.form-options-card .form-option-action:focus-visible {
    outline: 3px solid rgba(46, 101, 171, .35);
    outline-offset: 2px;
}

.form-options-page__error {
    margin-bottom: 18px;
    padding: 12px 16px;
    border: 1px solid #fca5a5;
    border-radius: 9px;
    background: #fef2f2;
    color: #b42318;
}
    @media (max-width: 760px) {
        .form-options-page {
            padding: 20px 14px;
        }

        .form-options-page__grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .form-options-card {
            padding: 16px;
        }
    }

    @media (max-width: 1100px) {
        .form-options-page__header {
            padding-left: 56px;
        }
    }

    .form-delete-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 23, 42, .55);
}

.form-delete-modal.is-visible {
    display: flex;
}

.form-delete-modal__box {
    width: 100%;
    max-width: 420px;
    padding: 26px;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
    text-align: center;
}

.form-delete-modal__icon {
    width: 54px;
    height: 54px;
    margin: 0 auto 14px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #fee2e2;
    color: #b42318;
    font-size: 25px;
    font-weight: 700;
}

.form-delete-modal__box h3 {
    margin: 0 0 8px;
    color: #214d87;
    font-size: 19px;
}

.form-delete-modal__box p {
    margin: 0 0 22px;
    color: #64748b;
    font-size: 14px;
}

.form-delete-modal__actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.form-delete-modal__actions button {
    min-height: 40px;
    padding: 9px 17px;
    border: 0;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
}

.form-delete-modal__cancel {
    background: #e2e8f0;
    color: #334155;
}

.form-delete-modal__confirm {
    background: #b42318;
    color: #fff;
}
</style>
@endpush

@section('content')
<main class="form-options-page">
    <header class="form-options-page__header">
        <h1>Pengelolaan Pilihan Form</h1>
        @if(auth()->user()->role === 'admin_pengaduan')
            <p>Tambahkan kategori Pengaduan. Pilihan lama tetap tersimpan.</p>
        @elseif(auth()->user()->role === 'admin_pakta')
            <p>Tambahkan pilihan kepentingan Pakta Integritas. Pilihan lama tetap tersimpan.</p>
        @else
            <p>Tambahkan kategori Pengaduan dan pilihan kepentingan Pakta Integritas. Pilihan lama tetap tersimpan.</p>
        @endif
    </header>

    @if(session('success'))
    @if(session('error'))
    <div class="form-options-page__error" role="alert">
        {{ session('error') }}
    </div>
@endif
        <div class="form-options-page__alert" role="status">{{ session('success') }}</div>
    @endif

    
<div @class([
    'form-options-page__grid',
    'form-options-page__grid--single' => auth()->user()->role === 'admin_pakta'
        || auth()->user()->role === 'admin_pengaduan',
])>
    {{-- KATEGORI PENGADUAN --}}
    @if(auth()->user()->role !== 'admin_pakta')
        <section class="form-options-card" aria-labelledby="complaint-options-title">
            <h2 id="complaint-options-title">Kategori Pengaduan</h2>
            <p class="form-options-card__description">Kategori baru langsung tersedia pada form Pengaduan.</p>

            <form method="POST" action="{{ route('admin.form-options.categories.store') }}">
                @csrf
                <label for="new-category">Nama kategori</label>
                <input id="new-category" name="kategori" value="{{ old('kategori') }}" maxlength="255" required>

                @error('kategori')
                    <p class="form-options-card__error">{{ $message }}</p>
                @enderror

                <button type="submit">Tambah kategori</button>
            </form>

            <ul class="form-options-card__list">
                @foreach($categories as $category)
                    <li>
                        <span>{{ $category->name }}</span>

                        <div class="form-option-actions">
                            <a class="form-option-action form-option-action--edit"
                               href="{{ route('admin.form-options.categories.edit', $category) }}"
                               aria-label="Edit kategori {{ $category->name }}"
                               title="Edit kategori">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            </a>
                            <form class="form-option-delete"
                                  method="POST"
                                  action="{{ route('admin.form-options.categories.delete', $category) }}"
                                  data-option-name="{{ $category->name }}"
                                  data-option-type="kategori">
                                @csrf
                                @method('DELETE')
                                <button class="form-option-action form-option-action--delete"
                                        type="submit"
                                        aria-label="Hapus kategori {{ $category->name }}"
                                        title="Hapus kategori">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- KEPENTINGAN PAKTA --}}
    @if(auth()->user()->role !== 'admin_pengaduan')
        <section class="form-options-card" aria-labelledby="pakta-options-title">
            <h2 id="pakta-options-title">Kepentingan Pakta Integritas</h2>
            <p class="form-options-card__description">Pilihan baru langsung tersedia pada form Pakta Integritas.</p>

            <form method="POST" action="{{ route('admin.form-options.interests.store') }}">
                @csrf
                <label for="new-interest">Nama kepentingan</label>
                <input id="new-interest" name="kepentingan" value="{{ old('kepentingan') }}" maxlength="255" required>

                @error('kepentingan')
                    <p class="form-options-card__error">{{ $message }}</p>
                @enderror

                <button type="submit">Tambah kepentingan</button>
            </form>

            <ul class="form-options-card__list">
                @foreach($interests as $interest)
                    <li>
                        <span>{{ $interest->name }}</span>

                        <div class="form-option-actions">
                            <a class="form-option-action form-option-action--edit"
                               href="{{ route('admin.form-options.interests.edit', $interest) }}"
                               aria-label="Edit kepentingan {{ $interest->name }}"
                               title="Edit kepentingan">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            </a>
                            <form class="form-option-delete"
                                  method="POST"
                                  action="{{ route('admin.form-options.interests.delete', $interest) }}"
                                  data-option-name="{{ $interest->name }}"
                                  data-option-type="kepentingan">
                                @csrf
                                @method('DELETE')
                                <button class="form-option-action form-option-action--delete"
                                        type="submit"
                                        aria-label="Hapus kepentingan {{ $interest->name }}"
                                        title="Hapus kepentingan">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>

    <div class="form-delete-modal" id="formDeleteModal">
    <div class="form-delete-modal__box">
        <div class="form-delete-modal__icon">!</div>
        <h3>Konfirmasi Hapus</h3>
        <p id="formDeleteMessage">Yakin ingin menghapus pilihan ini?</p>

        <div class="form-delete-modal__actions">
            <button type="button" class="form-delete-modal__cancel" id="cancelDelete">
                Batal
            </button>

            <button type="button" class="form-delete-modal__confirm" id="confirmDelete">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>
</main>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('formDeleteModal');
    const message = document.getElementById('formDeleteMessage');
    const cancelButton = document.getElementById('cancelDelete');
    const confirmButton = document.getElementById('confirmDelete');

    let selectedForm = null;

    document.querySelectorAll('.form-option-delete').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            selectedForm = form;

            const name = form.dataset.optionName;
            const type = form.dataset.optionType;

            message.textContent = `Yakin ingin menghapus ${type} "${name}"?`;
            modal.classList.add('is-visible');
        });
    });

    cancelButton.addEventListener('click', function () {
        selectedForm = null;
        modal.classList.remove('is-visible');
    });

    confirmButton.addEventListener('click', function () {
        if (selectedForm) {
            selectedForm.submit();
        }
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            selectedForm = null;
            modal.classList.remove('is-visible');
        }
    });
});
</script>
@endpush