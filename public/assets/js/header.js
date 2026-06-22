document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("rgsMenuToggle");
    const navMenu = document.getElementById("rgsNavMenu");
    const navLinks = document.querySelectorAll(".rgs-nav-link");

    if (menuToggle && navMenu) {
        menuToggle.addEventListener("click", function () {
            menuToggle.classList.toggle("active");
            navMenu.classList.toggle("active");
        });
    }

    navLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            menuToggle.classList.remove("active");
            navMenu.classList.remove("active");
        });
    });

    document.addEventListener("click", function (event) {
        const clickedInsideMenu = navMenu.contains(event.target);
        const clickedToggle = menuToggle.contains(event.target);

        if (!clickedInsideMenu && !clickedToggle) {
            menuToggle.classList.remove("active");
            navMenu.classList.remove("active");
        }
    });
});