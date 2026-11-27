

/*  Reagiert auf Klicks der Plus- und Minus-Buttons.
Passt die Menge im Zahlenfeld an und aktiviert oder deaktiviert die zugehörige Checkbox. 
*/

serviceMenu.addEventListener('click', (event) => {
    const b = event.target.closest('.stepper-btn');
    if (!b) {
        return;
    }
    let stepper = b.closest('.stepper');
    let wrapper = stepper.closest('.buffet-option');
    let input = wrapper.querySelector('.stepper-input');
    let checkbox = wrapper.querySelector('input[type="checkbox"]');
    if (b.classList.contains("plus")) {
        input.value = Math.min(Number(input.value) + 1, 1200);
        if (!checkbox.checked) {
            checkbox.checked = true;
        }
    } else if (b.classList.contains("minus")) {
        input.value = Math.max(Number(input.value) - 1, 0);
        if (input.value == 0) {
            checkbox.checked = false;
        }
    }
    updatePortionCount();
});

/* Reagiert auf das An- und Abwählen einer Speise über die Checkbox.
Setzt die Menge auf 1, wenn eine Speise ausgewählt wird und noch keine Menge eingetragen ist.
Beim Abwählen wird die Menge auf 0 zurückgesetzt. 
*/

serviceMenu.addEventListener('click', (event) => {
    const label = event.target.closest('.buffet-option-label');
    if (!label) {
        return;
    }
    let wrapper = label.closest('.buffet-option');
    let checkbox = wrapper.querySelector('input[type="checkbox"]');

    let input = wrapper.querySelector('.stepper-input');
    if (input.value > 0 && !checkbox.checked) {
        input.value = 0;
    } else if (input.value == 0 && checkbox.checked) {
        input.value = 1;
    }
    updatePortionCount();
});

/* Bei Änderungen im Zahlenfeld wird auch die Checkbox aktualisiert. 
*/

serviceMenu.addEventListener('change', (event) => {
    const input = event.target.closest('.stepper-input');
    if (!input) {
        return;
    }
    let wrapper = input.closest('.buffet-option');
    let checkbox = wrapper.querySelector('input[type="checkbox"]');
    if (input.value > 0) {
        checkbox.checked = true;
        input.value = Math.min(Number(input.value), 1200);
    } else if (input.value <= 0) {
        checkbox.checked = false;
        input.value = 0;
    }
    updatePortionCount();
});

/* Aktualisiert die Portionsübersicht des Buffets.
*/

function updatePortionCount() {
    let portionen = countBuffetPortions();
    updatePortionDisplay(portionen);
}

/* Zeigt die berechneten Portionszahlen im Buffet-Menü an.
*/

function updatePortionDisplay(portionen) {
    const vorspeisenFeld = document.getElementById('count-vorspeisen');
    const hauptkomponentenFeld = document.getElementById('count-hauptkomponenten');
    const beilagenFeld = document.getElementById('count-beilagen');
    const nachspeisenFeld = document.getElementById('count-nachspeisen');

    vorspeisenFeld.textContent = portionen.vorspeisenZahl;
    hauptkomponentenFeld.textContent = portionen.hauptkomponentenZahl;
    beilagenFeld.textContent = portionen.beilagenZahl;
    nachspeisenFeld.textContent = portionen.nachspeisenZahl;
}

/* Zählt die Portionen der einzelnen Buffet-Kategorien.
*/

function countBuffetPortions() {
    let vorspeisenZahl = 0;
    let hauptkomponentenZahl = 0;
    let beilagenZahl = 0;
    let nachspeisenZahl = 0;

    let menu = serviceMenu.querySelectorAll('.speisenauswahl');

    menu.forEach(dataKat => {
        let kategorie = dataKat.dataset.kategorie;
        switch (kategorie) {
            case 'vorspeise': dataKat.querySelectorAll('.buffet-option').forEach(dish => {
                vorspeisenZahl += Number(dish.querySelector('.stepper-input').value);
            });
                break;
            case 'hauptspeise': dataKat.querySelectorAll('.buffet-option').forEach(dish => {
                hauptkomponentenZahl += Number(dish.querySelector('.stepper-input').value);
                beilagenZahl += Number(dish.querySelector('.stepper-input').value);
            });
                break;
            case 'beilage': dataKat.querySelectorAll('.buffet-option').forEach(dish => {
                beilagenZahl += Number(dish.querySelector('.stepper-input').value);
            });
                break;
            case 'hauptkomponente': dataKat.querySelectorAll('.buffet-option').forEach(dish => {
                hauptkomponentenZahl += Number(dish.querySelector('.stepper-input').value);
            });
                break;
            case 'nachspeise': dataKat.querySelectorAll('.buffet-option').forEach(dish => {
                nachspeisenZahl += Number(dish.querySelector('.stepper-input').value);
            });
                break;
        }
    });

    return { vorspeisenZahl, hauptkomponentenZahl, beilagenZahl, nachspeisenZahl };
}
