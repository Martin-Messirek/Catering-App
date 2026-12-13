const serviceType = document.getElementById("service-type");
const serviceMenu = document.getElementById("service-menu");
const continueButton = document.getElementById("continue-btn");
const form = continueButton.closest("form");


const serviceForms = {
    "Flying Buffet": "../render-forms/flying.html",
    "Buffet": "../render-forms/buffet.html",
    "Tellerservice": "../render-forms/tellerservice.html"
};

const serviceDescriptions = {
    "Flying Buffet": "Klein angerichtete Speisen werden vom Servicepersonal auf Tabletts direkt an die Gäste gereicht.",
    "Buffet": "Die Gäste wählen ihre Speisen selbst am Buffet aus.",
    "Tellerservice": "Die Speisen werden individuell auf Tellern am Tisch serviert."
};

const dateInput = document.getElementById("date");

// Vergangene Daten ausschließen
const heute = new Date();
const jahr = heute.getFullYear();
const monat = String(heute.getMonth() + 1).padStart(2, "0");
const tag = String(heute.getDate()).padStart(2, "0");

dateInput.min = `${jahr}-${monat}-${tag}`;

serviceType.addEventListener("change", () => {
    document.getElementById("service-type-info").textContent =
        serviceDescriptions[serviceType.value];
});

form.addEventListener("input", () => {
    continueButton.disabled = !form.checkValidity();
});

form.addEventListener("change", () => {
    continueButton.disabled = !form.checkValidity();
});

continueButton.addEventListener("click", async () => {

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const file = serviceForms[serviceType.value];

    if (!file) {
        return;
    }

    try {
        const response = await fetch(file);

        if (!response.ok) {
            throw new Error("Menü konnte nicht geladen werden.");
        }

        serviceMenu.innerHTML = await response.text();
        console.log("servicemenu");


        serviceMenu.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

    } catch (error) {
        console.error(error);
    }
});


