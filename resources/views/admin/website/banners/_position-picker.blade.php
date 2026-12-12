@php
    $positionX = max(0, min(100, (int) $positionX));
    $positionY = max(0, min(100, (int) $positionY));
@endphp

@push('styles')
<style>
    .banner-position-editor__preview {
        position: relative;
        width: 100%;
        max-width: 640px;
        aspect-ratio: 16 / 7;
        overflow: hidden;
        border-radius: 10px;
        background: linear-gradient(120deg, #214d87, #4777b8);
    }

    .banner-position-editor__preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .banner-position-editor__placeholder {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 20px;
        color: #fff;
        text-align: center;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-banner-position-editor]').forEach(function (editor) {
        const form = editor.closest('form');
        const imageInput = form.querySelector('input[name="' + editor.dataset.imageInput + '"]');
        const preview = editor.querySelector('[data-banner-preview]');
        const placeholder = editor.querySelector('[data-banner-placeholder]');
        const horizontal = editor.querySelector('[data-position-x]');
        const vertical = editor.querySelector('[data-position-y]');
        const horizontalValue = editor.querySelector('[data-position-x-value]');
        const verticalValue = editor.querySelector('[data-position-y-value]');
        const initialPreviewUrl = preview.getAttribute('src');
        let previewUrl = null;

        function updatePosition() {
            preview.style.objectPosition = horizontal.value + '% ' + vertical.value + '%';
            horizontalValue.value = horizontal.value + '%';
            verticalValue.value = vertical.value + '%';
        }

        horizontal.addEventListener('input', updatePosition);
        vertical.addEventListener('input', updatePosition);
        updatePosition();

        imageInput.addEventListener('change', function () {
            const file = imageInput.files[0];

            if (!file) {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                if (initialPreviewUrl) {
                    preview.src = initialPreviewUrl;
                    preview.hidden = false;
                    placeholder.hidden = true;
                } else {
                    preview.removeAttribute('src');
                    preview.hidden = true;
                    placeholder.hidden = false;
                }

                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            preview.hidden = false;
            placeholder.hidden = true;
        });
    });
});
</script>
@endpush

<section class="banner-position-editor mb-4"
         data-banner-position-editor
         data-image-input="{{ $imageInputName ?? 'image' }}">
    <h5 class="form-label fw-semibold mb-1">Atur Posisi Tampilan Banner</h5>
    <p class="form-text mt-0">Geser posisi horizontal dan vertikal. Ukuran gambar dan zoom tidak berubah.</p>

    <div class="banner-position-editor__preview mb-3">
        @if($previewImageUrl)
            <img src="{{ $previewImageUrl }}"
                 alt="Pratinjau posisi banner"
                 data-banner-preview
                 style="object-position: {{ $positionX }}% {{ $positionY }}%;">
            <div class="banner-position-editor__placeholder" data-banner-placeholder hidden>
                Pratinjau gambar banner
            </div>
        @else
            <img alt="Pratinjau posisi banner"
                 data-banner-preview
                 hidden
                 style="object-position: {{ $positionX }}% {{ $positionY }}%;">
            <div class="banner-position-editor__placeholder" data-banner-placeholder>
                Pilih gambar untuk melihat pratinjau banner
            </div>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="banner-position-x" class="form-label">Posisi horizontal</label>
            <div class="d-flex align-items-center gap-3">
                <input id="banner-position-x"
                       class="form-range"
                       type="range"
                       name="position_x"
                       min="0"
                       max="100"
                       value="{{ $positionX }}"
                       data-position-x>
                <output class="small text-muted" data-position-x-value>{{ $positionX }}%</output>
            </div>
        </div>
        <div class="col-md-6">
            <label for="banner-position-y" class="form-label">Posisi vertikal</label>
            <div class="d-flex align-items-center gap-3">
                <input id="banner-position-y"
                       class="form-range"
                       type="range"
                       name="position_y"
                       min="0"
                       max="100"
                       value="{{ $positionY }}"
                       data-position-y>
                <output class="small text-muted" data-position-y-value>{{ $positionY }}%</output>
            </div>
        </div>
    </div>
</section>
