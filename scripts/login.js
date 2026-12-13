const passwort = document.getElementById("register-passwort");
const wiederholen = document.getElementById("repeat-passwort");

wiederholen.addEventListener("input", () => {
    wiederholen.setCustomValidity(
        passwort.value === wiederholen.value
            ? ""
            : "Die Passwörter stimmen nicht überein."
    );
});