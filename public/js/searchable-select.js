document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.searchable-select').forEach(container => {
        const search = container.querySelector('.searchable-select__search');
        const hiddenInput = container.querySelector('input[type="hidden"]');
        const optionsBox = container.querySelector('.searchable-select__options');
        const emptyMessage = container.querySelector('.searchable-select__empty');

        if (!search || !hiddenInput || !optionsBox || !emptyMessage) {
            return;
        }

        const options = Array.from(
            optionsBox.querySelectorAll('.searchable-select__option')
        );

        options.sort((a, b) =>
            a.textContent.trim().localeCompare(b.textContent.trim(), 'id')
        );

        options.forEach(option => optionsBox.appendChild(option));

        function filterOptions() {
            const keyword = search.value.trim().toLocaleLowerCase('id');
            let found = 0;

            options.forEach(option => {
                const matches = option.textContent
                    .trim()
                    .toLocaleLowerCase('id')
                    .includes(keyword);

                option.hidden = !matches;

                if (matches) found++;
            });

            emptyMessage.hidden = found > 0;
            optionsBox.hidden = false;
        }

        options.forEach(option => {
            option.addEventListener('click', function () {
                const value = this.dataset.value;

                search.value = value;
                hiddenInput.value = value;
                search.setCustomValidity('');

                optionsBox.hidden = true;
                emptyMessage.hidden = true;
            });
        });

        search.addEventListener('focus', filterOptions);

        search.addEventListener('input', function () {
            hiddenInput.value = '';
            search.setCustomValidity(
                'Silakan pilih salah satu pilihan dari daftar.'
            );

            filterOptions();
        });

        document.addEventListener('click', function (event) {
            if (!container.contains(event.target)) {
                optionsBox.hidden = true;
                emptyMessage.hidden = true;
            }
        });

        if (hiddenInput.value) {
            search.value = hiddenInput.value;
            search.setCustomValidity('');
        } else {
            search.setCustomValidity(
                'Silakan pilih salah satu pilihan dari daftar.'
            );
        }
    });
});
