// Switches between dashboard sections
function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll(".dashboard-section");
    sections.forEach(section => {
        section.style.display = "none";
    });

    // Shows the selected section
    const active = document.getElementById(sectionId);
    if (active) {
        active.style.display = "block";
    }
}

