const menuBtn = document.getElementById('menu-btn');
const navLinks = document.getElementById('nav-links');
const links = navLinks.querySelectorAll('a');

menuBtn.addEventListener('click', () => {
  navLinks.classList.toggle('active');
  if (navLinks.classList.contains('active')) {
    menuBtn.innerHTML = '&times;'; // Cambia a ícono de cerrar
    menuBtn.setAttribute("aria.expanded", "true");
  } else {
    menuBtn.innerHTML = "☰"; // Cambia a ícono de menú
    menuBtn.setAttribute("aria.expanded", "false");
  }
});

links.forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('active');
    menuBtn.innerHTML = "☰"; // Cambia a ícono de menú
    menuBtn.setAttribute("aria.expanded", "false");

  })
})
links.forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('active');
    menuBtn.innerHTML = "☰"; // Cambia a ícono de menú
    menuBtn.setAttribute("aria.expanded", "false");
    })
});