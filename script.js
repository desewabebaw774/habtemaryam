
const menu = document.getElementById("menu");
const navlinks = document.getElementById("navlinks");

if (menu && navlinks) {
  menu.addEventListener("click", () => {
    const isOpen = navlinks.classList.toggle("open");

    menu.setAttribute("aria-expanded", String(isOpen));
    menu.setAttribute(
      "aria-label",
      isOpen ? "Close navigation menu" : "Open navigation menu"
    );

    menu.textContent = isOpen ? "✕" : "☰";
  });

  navlinks.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      navlinks.classList.remove("open");
      menu.setAttribute("aria-expanded", "false");
      menu.setAttribute("aria-label", "Open navigation menu");
      menu.textContent = "☰";
    });
  });
}

const year = document.getElementById("year");

if (year) {
  year.textContent = new Date().getFullYear();
}
