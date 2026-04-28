// Show and Hide accessibility menu//
function toggleAccessibilityMenu() {
    const menu = document.getElementById("accessibilityMenu");

    // If menu is hidden → show it. If shown → hide it.
    menu.style.display = (menu.style.display === "flex") ? "none" : "flex";
}



//ACCESSIBILITY FEATURES//

// Store current font size (100% = normal)
let fontSize = 100;

// Increases font size
function increaseFont() {
    fontSize += 10;
    document.body.style.fontSize = fontSize + "%";
}

// Decreases font size 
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


/* FAQ Accordion*/
(function FAQModule() {
  function initFAQ() {
    const items = document.querySelectorAll('.faq-item');
    if (!items.length) return; // nothing to do

    items.forEach(item => {
      const btn = item.querySelector('.faq-question');
      if (!btn) return;

      // Ensure initial ARIA state
      btn.setAttribute('aria-expanded', item.classList.contains('open') ? 'true' : 'false');

      const toggle = () => {
        const isOpen = item.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      };

      // Click handler
      btn.addEventListener('click', toggle);

      // Keyboard support: Enter and Space
      btn.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggle();
        }
      });
    });
  }

  // Initialises now or when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFAQ);
  } else {
    initFAQ();
  }
})();
