(() => {

    const select = document.querySelector('select[name="type_val"]');

    function updateFields() {

        const value = select.value;

        document.querySelectorAll('input').forEach(input => {

            if (!input.name) return;

            const inputName = input.name;
            const number = inputName.match(/\d+/)?.[0];
            const visible = number === value;

            const row =
                input.closest('p') ||
                input.closest('div') ||
                input.parentElement;

            if (!row) return;

            row.style.display = visible ? '' : 'none';
        });
    }

    select.addEventListener('change', updateFields);

    updateFields();

})();
