(function () {
    const typeSelect = document.getElementById('question-type');
    const choiceConfig = document.getElementById('choice-config');
    const directConfig = document.getElementById('direct-config');
    const optionsContainer = document.getElementById('options-container');
    const addOptionButton = document.querySelector('[data-add-option]');

    const choiceTypes = ['binary', 'single_choice', 'multiple_choice'];

    function refreshVisibility() {
        const isChoice = choiceTypes.includes(typeSelect.value);
        choiceConfig.style.display = isChoice ? 'block' : 'none';
        directConfig.style.display = isChoice ? 'none' : 'block';

        if (typeSelect.value === 'binary' && optionsContainer.children.length < 2) {
            addOption('True');
            addOption('False');
        }
    }

    function updateIndexes() {
        [...optionsContainer.children].forEach((row, index) => {
            row.querySelector('input[type="text"]').name = `options[${index}][text]`;
            row.querySelector('input[type="file"]').name = `options[${index}][image]`;
            row.querySelector('input[type="checkbox"]').value = String(index);
        });
    }

    function addOption(value = '') {
        const row = document.createElement('div');
        row.className = 'option-editor';
        row.innerHTML = `
            <input class="form-control" name="options[][text]" value="${value}" placeholder="Option text">
            <input class="form-control" type="file" name="options[][image]" accept="image/*">
            <label>
                <input type="checkbox" name="correct_options[]" value="">
                Correct
            </label>
            <button type="button" class="btn btn-outline-danger btn-sm" data-remove-option>Remove</button>
        `;
        optionsContainer.appendChild(row);
        updateIndexes();
    }

    optionsContainer.addEventListener('click', function (event) {
        if (event.target.matches('[data-remove-option]')) {
            event.target.closest('.option-editor').remove();
            updateIndexes();
        }
    });

    addOptionButton?.addEventListener('click', () => addOption());
    typeSelect?.addEventListener('change', refreshVisibility);
    refreshVisibility();
})();
