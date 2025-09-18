document.addEventListener('DOMContentLoaded', function () {
    // === 1. Selectores y Variables ===
    const searchToggle = document.getElementById('search-toggle');
    const searchContainer = document.querySelector('.search-container');
    const searchInput = document.querySelector('.search-input');
    const dropdowns = document.querySelectorAll('.dropdown');
    const carouselSlide = document.querySelector('.carousel-slide');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    const welcomeAnimation = document.getElementById('welcome-animation');
    const header = document.querySelector('.top-header');
    const alertMessage = document.querySelector('.mensaje-alerta');
    const verMasButtons = document.querySelectorAll('.ver-mas-btn');
    const searchButton = document.querySelector('.search-button');
    const mainNav = document.querySelector('.main-nav');

    // === 2. Funcionalidad de la Barra de Búsqueda (Lupa) ===
    if (searchToggle && searchContainer) {
        searchToggle.addEventListener('click', function () {
            searchContainer.classList.toggle('active');
            if (searchContainer.classList.contains('active')) {
                searchInput.focus();
            }
        });
    }

    // === 3. Funcionalidad de los Menús Desplegables (Dropdowns) ===
    document.querySelectorAll('.dropdown-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            e.stopPropagation();
            const parent = button.parentElement;
            dropdowns.forEach(drop => {
                if (drop !== parent) drop.classList.remove('show');
            });
            parent.classList.toggle('show');
        });
    });

    document.addEventListener('click', () => {
        dropdowns.forEach(drop => drop.classList.remove('show'));
    });

    // === 4. Funcionalidad del Carrusel ===
    if (carouselSlide) {
        const carouselImages = document.querySelectorAll('.carousel-slide img');
        if (carouselImages.length > 0) {
            let counter = 1;
            const updateCarouselPosition = () => {
                const size = carouselImages[0].clientWidth;
                carouselSlide.style.transform = `translateX(${-size * counter}px)`;
            };
            updateCarouselPosition();
            nextBtn.addEventListener('click', () => {
                if (counter >= carouselImages.length - 1) return;
                carouselSlide.style.transition = "transform 0.4s ease-in-out";
                counter++;
                updateCarouselPosition();
            });
            prevBtn.addEventListener('click', () => {
                if (counter <= 0) return;
                carouselSlide.style.transition = "transform 0.4s ease-in-out";
                counter--;
                updateCarouselPosition();
            });
            carouselSlide.addEventListener('transitionend', () => {
                if (carouselImages[counter].alt.includes('(Copia)')) {
                    carouselSlide.style.transition = "none";
                    if (counter >= carouselImages.length - 1) {
                        counter = 1;
                    } else if (counter <= 0) {
                        counter = carouselImages.length - 2;
                    }
                    updateCarouselPosition();
                }
            });
            window.addEventListener('resize', updateCarouselPosition);
            setInterval(() => {
                if (nextBtn) nextBtn.click();
            }, 5000);
        }
    }

    // === 5. Animación de Bienvenida ===
    if (welcomeAnimation) {
        setTimeout(() => {
            welcomeAnimation.classList.add('hidden');
        }, 1500);
    }

    // === 6. Mensaje de Alerta ===
    if (alertMessage) {
        setTimeout(() => {
            alertMessage.style.display = 'none';
        }, 2000);
    }

    // === 7. Ocultar/Mostrar la Cabecera al Hacer Scroll ===
    let lastScrollY = window.scrollY;
    if (header) {
        window.addEventListener('scroll', () => {
            if (lastScrollY < window.scrollY) {
                header.classList.add('hidden');
            } else {
                header.classList.remove('hidden');
            }
            lastScrollY = window.scrollY;
        });
    }

    // === 8. Funcionalidad del Modal y "Ver más..." (Lógica Final) ===
    
    // Crear el contenedor del modal si no existe en el HTML
    let modalContainer = document.querySelector('.modal-container');
    if (!modalContainer) {
        modalContainer = document.createElement('div');
        modalContainer.classList.add('modal-container');
        document.body.appendChild(modalContainer);
    }

    verMasButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();

            const libroItem = this.closest('.libro-item');
            if (libroItem) {
                const clonedLibroItem = libroItem.cloneNode(true);
                
                const shortDesc = clonedLibroItem.querySelector('.descripcion-corta');
                const fullDesc = clonedLibroItem.querySelector('.descripcion-completa');
                if (shortDesc && fullDesc) {
                    shortDesc.style.display = 'none';
                    fullDesc.style.display = 'inline';
                }

                const clonedVerMasBtn = clonedLibroItem.querySelector('.ver-mas-btn');
                if (clonedVerMasBtn) {
                    clonedVerMasBtn.textContent = 'Ver menos...';
                }
                
                const modalContent = document.createElement('div');
                modalContent.classList.add('modal-content');
                modalContent.innerHTML = `<span class="close-modal">&times;</span>`;
                modalContent.appendChild(clonedLibroItem.querySelector('.libro-content'));
                
                modalContainer.innerHTML = '';
                modalContainer.appendChild(modalContent);
                modalContainer.classList.add('show');
                document.body.style.overflow = 'hidden';

                modalContainer.querySelector('.close-modal').addEventListener('click', () => {
                    modalContainer.classList.remove('show');
                    document.body.style.overflow = 'auto';
                });

                if (clonedVerMasBtn) {
                    clonedVerMasBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        modalContainer.classList.remove('show');
                        document.body.style.overflow = 'auto';
                    });
                }
            }
        });
    });

    modalContainer.addEventListener('click', (e) => {
        if (e.target === modalContainer) {
            modalContainer.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
    });

    // --- Funcionalidad para buscar botones de navegación ---
    if (searchButton && searchInput && mainNav) {
        searchButton.addEventListener('click', function(event) {
            const query = searchInput.value.toLowerCase().trim();
            const navLinks = mainNav.querySelectorAll('a');
            
            navLinks.forEach(link => {
                const linkText = link.textContent.toLowerCase().trim();
                if (linkText.includes(query) && query.length > 0) {
                    event.preventDefault(); // Evita que el formulario se envíe
                    window.location.href = link.href; // Redirige a la página correspondiente
                }
            });
        });
    }
});