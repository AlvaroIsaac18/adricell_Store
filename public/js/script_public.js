// Código para script.js
const menuBtn = document.querySelector('.menu-btn');
const menuNavbar = document.querySelector('.menu-navbar');
const openIcon = document.querySelector('.open-icon');
const closeIcon = document.querySelector('.close-icon');

menuBtn.addEventListener('click', () => {
    menuNavbar.classList.toggle('is-active');
    openIcon.classList.toggle('none');
    closeIcon.classList.toggle('none');
});

// Cerrar menú al hacer click en un enlace
document.querySelectorAll('.menu-navbar a').forEach(link => {
    link.addEventListener('click', () => {
        menuNavbar.classList.remove('is-active');
        openIcon.classList.remove('none');
        closeIcon.classList.add('none');
    });
});

// --- SCROLL TO TOP LOGIC ---
window.addEventListener('scroll', () => {
    const scrollButton = document.getElementById('scrollToTopBtn');
    
    // Si el scroll vertical es mayor a 500px, muestra el botón
    if (window.scrollY > 500) {
        scrollButton.style.display = 'flex'; // Usamos flex como en el CSS
    } else {
        scrollButton.style.display = 'none';
    }
});

document.getElementById('scrollToTopBtn').addEventListener('click', (e) => {
    e.preventDefault();
    // Vuelve suavemente al inicio de la página
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});
// Nota: Asegúrate de que el código del menú móvil también esté en script.js

  document.addEventListener("DOMContentLoaded", () => {
        // 1. Selector de elementos a animar
        const revealElements = document.querySelectorAll(".reveal-element");

        // 2. Configuración del Observador
        const revealOptions = {
          threshold: 0.15, // Se activa cuando el 15% del elemento es visible
          rootMargin: "0px 0px -50px 0px", // Margen inferior para activar antes de llegar al fondo
        };

        // 3. Creación del Observador
        const revealOnScroll = new IntersectionObserver(function (
          entries,
          revealOnScroll
        ) {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) {
              return;
            } else {
              // Añadir clase active para iniciar la animación CSS
              entry.target.classList.add("active");
              // Dejar de observar una vez animado (para que no se repita)
              revealOnScroll.unobserve(entry.target);
            }
          });
        },
        revealOptions);

        // 4. Activar observación en cada elemento
        revealElements.forEach((el) => {
          revealOnScroll.observe(el);
        });
      });

