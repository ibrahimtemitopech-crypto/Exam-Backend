//SHOW / HIDE ACCESSIBILITY MENU//
function toggleAccessibilityMenu() {
    const menu = document.getElementById("accessibilityMenu");

    // If menu is hidden → show it. If shown → hide it.
    menu.style.display = (menu.style.display === "flex") ? "none" : "flex";
}



//ACCESSIBILITY FEATURES//

// Stores current font size (100% = normal)
let fontSize = 100;

// Increases font size
function increaseFont() {
    fontSize += 10;
    document.body.style.fontSize = fontSize + "%";
}

// Decreases font size (but not too small)
function decreaseFont() {
    if (fontSize > 60) {
        fontSize -= 10;
        document.body.style.fontSize = fontSize + "%";
    }
}

// Toggles high contrast mode
function toggleContrast() {
    document.body.classList.toggle("high-contrast");
}

// Toggles dyslexia-friendly font
function toggleDyslexia() {
    document.body.classList.toggle("dyslexia-font");
}

// Resets all accessibility settings
function resetAccessibility() {
    fontSize = 100;
    document.body.style.fontSize = "100%";
    document.body.classList.remove("high-contrast");
    document.body.classList.remove("dyslexia-font");
}
