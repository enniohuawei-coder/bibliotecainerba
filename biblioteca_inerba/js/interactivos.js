document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    // Objeto para almacenar todas las referencias del DOM.
    const domElements = {
        videoModal: document.getElementById('videoModal'),
        videoEmbed: document.getElementById('video-embed'),
        audioPlayerContainer: document.getElementById('audio-player-container'),
        audioEmbed: document.getElementById('audio-embed'),
        quijoteModal: document.getElementById('quijoteModal'),
        quijoteContainer: document.getElementById('quijote-container'),
        quijoteBtn: document.getElementById('quijote-btn'),
        principitoModal: document.getElementById('principitoModal'),
        principitoContainer: document.getElementById('principito-container'),
        principitoBtn: document.getElementById('principito-btn'),
        historiaModal: document.getElementById('historiaModal'),
        historiaContainer: document.getElementById('historia-container'),
        historiaBtn: document.getElementById('historia-interactiva'),
        organosModal: document.getElementById('organosModal'),
        organosContainer: document.getElementById('organos-container'),
        organosBtn: document.getElementById('organos-btn'),
        poemasModal: document.getElementById('poemasModal'),
        poemasContainer: document.getElementById('poemas-container'),
        poemasBtn: document.getElementById('poemas-btn'),
        carouselContainer: document.getElementById('carousel-container'),
        carouselTrack: document.querySelector('.carousel-track'),
        prevBtn: document.querySelector('.carousel-btn.prev-btn'),
        nextBtn: document.querySelector('.carousel-btn.next-btn'),
        carouselDots: document.querySelector('.carousel-dots'),
    };

    // Variables de estado globales.
    let currentGalleryImages = [];
    let currentImageIndex = 0;
    let isDragging = false;
    let offsetX, offsetY;

    // Datos predefinidos de las galerías, juegos y simulaciones.
    const allGalleries = {
        "arte": [
            { "url": "../img/interactivos/sol-naciente.jpg", "title": "Impresión, sol naciente", "author": "Claude Monet", "description": "Esta obra es el lienzo que dio nombre al movimiento Impresionista. Monet capturó la neblina matinal del puerto de Le Havre con pinceladas sueltas y rápidas, donde la luz del sol es la protagonista, difuminando el contorno de las barcas y las fábricas en el fondo." },
            { "url": "../img/interactivos/noche-estrellada.webp", "title": "La noche estrellada", "author": "Vincent van Gogh", "description": "Pintado desde su habitación en un sanatorio, este cuadro representa la vista de Van Gogh hacia un cielo nocturno turbulento. Las pinceladas vigorosas y arremolinadas expresan una profunda emoción, creando un cielo en constante movimiento y un diálogo entre la tierra (el ciprés) y el cosmos." },
            { "url": "../img/interactivos/jarron-con-doce-girasoles.jpg", "title": "Doce girasoles en un jarrón", "author": "Vincent van Gogh", "description": "Parte de una serie de cuadros que Van Gogh creó para decorar su 'Casa Amarilla' en Arlés y dar la bienvenida a su amigo Paul Gauguin. Esta obra es una sinfonía de amarillos que el artista asociaba con la felicidad y la luz. La textura y las capas gruesas de pintura reflejan la vitalidad y la búsqueda de expresión del pintor." }
        ]
    };
    const quijoteQuestions = [
        { question: "¿Cuál es el verdadero nombre de Don Quijote de la Mancha?", options: ["Sancho Panza", "Alonso Quijano", "Rocinante", "Miguel de Cervantes"], answer: "Alonso Quijano" },
        { question: "¿Cómo se llama el fiel escudero de Don Quijote?", options: ["Dulcinea del Toboso", "Rocinante", "Sancho Panza", "El Ingenioso Hidalgo"], answer: "Sancho Panza" },
        { question: "¿Qué cree Don Quijote que son los molinos de viento?", options: ["Gigantes", "Dragones", "Castillos", "Molinos de viento"], answer: "Gigantes" }
    ];
    const principitoQuestions = [
        { question: "¿De qué planeta viene El Principito?", options: ["Marte", "La Tierra", "Asteroide B-612", "Júpiter"], answer: "Asteroide B-612" },
        { question: "¿Qué animal le pide al Principito que le dibuje?", options: ["Un elefante", "Una serpiente", "Una rosa", "Un cordero"], answer: "Un cordero" },
        { question: "¿Qué es lo que el zorro le enseña al Principito?", options: ["A dibujar", "El secreto de la felicidad", "A domesticar a la rosa", "El verdadero valor de la amistad"], answer: "El verdadero valor de la amistad" },
        { question: "¿Qué es 'lo esencial' según el zorro?", options: ["Visible a los ojos", "Invisible a los ojos", "Fácil de encontrar", "Difícil de entender"], answer: "Invisible a los ojos" }
    ];
    const historiaStory = {
        start: {
            text: "Te encuentras en la orilla, una densa niebla te rodea. A lo lejos, el faro de la Isla de la Calavera se alza, pero su luz no parpadea. Un viejo mapa en tu bolsillo te indica que un tesoro ancestral está escondido en sus profundidades. Tienes que decidir tu siguiente movimiento.",
            image: "../img/interactivos/misterio_faro/faro_luz.jpg",
            options: [
                { text: "Navegar hacia el faro en tu pequeño bote.", destination: "botes" },
                { text: "Seguir el sendero de piedras por la costa, esperando encontrar un camino alterno.", destination: "camino" }
            ]
        },
        botes: {
            text: "La niebla es espesa y el bote se balancea violentamente. Chocas contra una roca oculta. El bote se rompe y te ves forzado a nadar hasta la orilla. Has perdido tu mapa, tus suministros y tus llaves. Ahora estás en la orilla de la isla, sin nada. Fin de la historia.",
            image: "../img/interactivos/misterio_faro/bote.webp",
            options: [{ text: "Reiniciar Aventura", destination: "start" }]
        },
        camino: {
            text: "Sigues el sendero, que te lleva a un puente de madera colgante. Se ve viejo y podrido. A lo lejos, escuchas el sonido de gaviotas. Un letrero oxidado indica el camino hacia la isla, advirtiendo que cruzar el puente es peligroso. El camino alterno, que bordea el puente, se ve más seguro.",
            image: "../img/interactivos/misterio_faro/puente.png",
            options: [
                { text: "Cruzar el puente, parece ser un atajo.", destination: "cruzar_puente" },
                { text: "Tomar el camino que bordea el puente.", destination: "bordear_puente" }
            ]
        },
        cruzar_puente: {
            text: "El puente se sacude violentamente. A la mitad del camino, un tablón se rompe y caes al vacío, aterrizando en una cueva oscura y húmeda. Te levantas adolorido, pero el viejo mapa está intacto. Sigues las indicaciones que te llevan a una antorcha. Puedes encenderla o seguir a ciegas. Tienes dos opciones.",
            image: "../img/interactivos/misterio_faro/cueva.jpg",
            options: [
                { text: "Encender la antorcha", destination: "encender_antorcha" },
                { text: "Seguir a ciegas", destination: "seguir_ciegas" }
            ]
        },
        bordear_puente: {
            text: "El camino alterno es más seguro pero mucho más largo. Llegaste al pie del faro en la noche. El camino está bien, no hay peligros. Miras hacia arriba, la puerta del faro está cerrada con llave. Un pequeño letrero dice: \"La llave es para aquellos que tienen la valentía de arriesgarse.\" Parece que te has perdido la oportunidad. Fin de la historia.",
            image: "../img/interactivos/misterio_faro/puerta.jpg",
            options: [{ text: "Reiniciar Aventura", destination: "start" }]
        },
        seguir_ciegas: {
            text: "Sigues a ciegas, intentando sentir el camino, pero te resbalas y caes en un profundo hoyo. El mapa se arruina y no puedes salir. Fin de la historia.",
            image: "../img/interactivos/misterio_faro/hoyo.jpg",
            options: [{ text: "Reiniciar Aventura", destination: "start" }]
        },
        encender_antorcha: {
            text: "Con la antorcha encendida, iluminas el camino. Ves una figura esquelética en una esquina, sosteniendo un cofre brillante. Te acercas con cuidado y tomas el cofre. ¡Felicidades! Has encontrado el tesoro del faro. ¡Has ganado! Fin de la historia.",
            image: "../img/interactivos/misterio_faro/cofre_tesoro.png",
            options: [{ text: "Reiniciar Aventura", destination: "start" }]
        }
    };
    
    // Estructura de datos para el simulador de órganos.
    const organosData = {
        targets: [
            // Cerebro: Se bajó la coordenada 'top' para colocarlo más abajo
            { name: "cerebro", top: "25%", left: "50%", image: "../img/interactivos/organos/cerebro.jpg", description: "Centro de control del cuerpo." },
            
            // Pulmón derecho
            { name: "pulmones", top: "44%", left: "38%", image: "../img/interactivos/organos/pulmon_derecho.jpg", description: "Permiten la respiración." },
            
            // Pulmón izquierdo
            { name: "pulmones-d", top: "44%", left: "62%", image: "../img/interactivos/organos/pulmon_izquierdo.jpg", description: "Permiten la respiración." },
            
            // Corazón
            { name: "corazon", top: "45%", left: "50%", image: "../img/interactivos/organos/corazon.jpg", description: "Bombea la sangre a todo el cuerpo." },
            
            // Estómago
            { name: "estomago", top: "60%", left: "45%", image: "../img/interactivos/organos/estomago.jpg", description: "Digiere los alimentos." },
            
            // Hígado
            { name: "higado", top: "60%", left: "60%", image: "../img/interactivos/organos/higado.jpg", description: "Filtra la sangre y produce bilis." },
            
            // Intestino
            { name: "intestino", top: "70%", left: "50%", image: "../img/interactivos/organos/intestino.jpg", description: "Absorbe nutrientes y agua." },
        ],
        bodyImage: "../img/interactivos/organos/constructor_sistema.jpg",
    };
    
    // Estructura de datos para el generador de poemas.
    const poemasData = {
        adjetivos: ["celestial", "antiguo", "plateado", "sonoro", "místico", "susurrante"],
        sustantivos: ["luz", "silencio", "viento", "suspiro", "camino", "sombra"],
        verbos: ["florece", "sueña", "viaja", "canta", "despierta", "revela"],
        frases_finales: ["en el corazón del tiempo.", "hacia un horizonte sin fin.", "bajo la mirada de la luna.", "donde el eco de un sueño descansa."],
    };

    // Configuración de sonidos.
    const audio = {
        correct: new Audio('../audios/correcto.mp3'),
        incorrect: new Audio('../audios/incorrecto.mp3'),
        suspense: new Audio('../audios/suspenso.mp3')
    };

    // --- Funciones Auxiliares ---

    /**
     * Cierra un modal y opcionalmente limpia el contenido.
     * @param {HTMLElement} modal - El elemento del modal a cerrar.
     */
    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('show');
        document.body.style.overflow = '';
        if (modal === domElements.historiaModal) {
            audio.suspense.pause();
            audio.suspense.currentTime = 0;
        }
    }

    /**
     * Muestra un modal y desactiva el scroll.
     * @param {HTMLElement} modal - El elemento del modal a mostrar.
     */
    function showModal(modal) {
        if (!modal) return;
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    /**
     * Valida que los elementos del DOM existan.
     * @param {Object} elements - Objeto con los elementos del DOM a validar.
     * @param {string} name - Nombre del componente para mensajes de error.
     * @returns {boolean} - Retorna true si todos los elementos existen.
     */
    function validateDomElements(elements, name) {
        const missing = Object.keys(elements).filter(key => !elements[key]);
        if (missing.length > 0) {
            console.error(`Error de inicialización en ${name}. Faltan los siguientes elementos:`, missing.join(', '));
            return false;
        }
        return true;
    }

    // --- Inicialización de todas las secciones ---

    /**
     * Configura los listeners para cerrar todos los modales.
     */
    function setupModalListeners() {
        document.querySelectorAll('.close-modal-btn').forEach(button => {
            button.addEventListener('click', (event) => {
                const modal = event.target.closest('.modal-container');
                closeModal(modal);
            });
        });

        window.addEventListener('click', (event) => {
            if (event.target.classList.contains('modal-container')) {
                closeModal(event.target);
            }
        });
    }

    /**
     * Lógica del reproductor de audio flotante y su funcionalidad de arrastre.
     */
    function setupAudioPlayer() {
        const { audioPlayerContainer, audioEmbed } = domElements;
        if (!validateDomElements({ audioPlayerContainer, audioEmbed }, 'Audio Player')) return;

        document.querySelectorAll('.enlace-interactivo[data-audio-url]').forEach(btn => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                const audioUrl = btn.dataset.audioUrl;
                if (audioUrl) {
                    audioEmbed.innerHTML = `<audio controls autoplay><source src="${audioUrl}" type="audio/mpeg"></audio>`;
                    audioPlayerContainer.style.display = 'block';
                }
            });
        });
        
        const closeAudioPlayerBtn = document.querySelector('.close-audio-player');
        if (closeAudioPlayerBtn) {
            closeAudioPlayerBtn.addEventListener('click', () => {
                audioEmbed.innerHTML = '';
                audioPlayerContainer.style.display = 'none';
            });
        }
        
        audioPlayerContainer.addEventListener('mousedown', (e) => {
            isDragging = true;
            audioPlayerContainer.classList.add('grabbing');
            const rect = audioPlayerContainer.getBoundingClientRect();
            offsetX = e.clientX - rect.left;
            offsetY = e.clientY - rect.top;
        });

        document.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            let newLeft = e.clientX - offsetX;
            let newTop = e.clientY - offsetY;
            newLeft = Math.max(0, Math.min(newLeft, window.innerWidth - audioPlayerContainer.offsetWidth));
            newTop = Math.max(0, Math.min(newTop, window.innerHeight - audioPlayerContainer.offsetHeight));
            audioPlayerContainer.style.left = `${newLeft}px`;
            audioPlayerContainer.style.top = `${newTop}px`;
        });

        document.addEventListener('mouseup', () => {
            isDragging = false;
            audioPlayerContainer.classList.remove('grabbing');
        });
    }

    /**
     * Lógica para mostrar videos o galerías en el modal de medios.
     */
    function setupVideoAndGallery() {
        const { videoModal, videoEmbed, carouselContainer, carouselTrack, carouselDots, prevBtn, nextBtn } = domElements;
        if (!validateDomElements({ videoModal, videoEmbed, carouselContainer }, 'Video & Gallery')) return;

        document.querySelectorAll('.enlace-interactivo[data-video-url]').forEach(btn => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                const videoUrl = btn.dataset.videoUrl;
                if (videoUrl) {
                    videoEmbed.innerHTML = `<iframe width="100%" height="315" src="${videoUrl}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
                    videoEmbed.style.display = 'block';
                    carouselContainer.style.display = 'none';
                    showModal(videoModal);
                }
            });
        });

        document.querySelectorAll('.enlace-interactivo[data-gallery-id]').forEach(btn => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                const galleryId = btn.dataset.galleryId;
                const galleryData = allGalleries[galleryId];
                if (galleryData && galleryData.length > 0) {
                    currentGalleryImages = galleryData;
                    currentImageIndex = 0;
                    renderCarousel();
                    videoEmbed.style.display = 'none';
                    carouselContainer.style.display = 'block';
                    showModal(videoModal);
                } else {
                    console.error("No se encontraron datos para la galería con el ID:", galleryId);
                }
            });
        });

        function renderCarousel() {
            carouselTrack.innerHTML = '';
            carouselDots.innerHTML = '';
            currentGalleryImages.forEach((item, index) => {
                const carouselItem = document.createElement('div');
                carouselItem.classList.add('carousel-item');
                carouselItem.innerHTML = `<img src="${item.url}" alt="${item.title}"><div class="carousel-description-content"><h4>${item.title}</h4><p>Autor: ${item.author}</p><p>${item.description}</p></div>`;
                carouselTrack.appendChild(carouselItem);
                const dot = document.createElement('span');
                dot.classList.add('carousel-dot');
                dot.dataset.index = index;
                dot.addEventListener('click', () => { currentImageIndex = index; updateCarousel(); });
                carouselDots.appendChild(dot);
            });
            updateCarousel();
        }

        function updateCarousel() {
            requestAnimationFrame(() => {
                const itemWidth = carouselContainer.clientWidth;
                carouselTrack.style.transform = `translateX(${-currentImageIndex * itemWidth}px)`;
                document.querySelectorAll('.carousel-dot').forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentImageIndex);
                });
                if (prevBtn) prevBtn.style.display = currentImageIndex === 0 ? 'none' : 'block';
                if (nextBtn) nextBtn.style.display = currentImageIndex === currentGalleryImages.length - 1 ? 'none' : 'block';
            });
        }

        if (prevBtn) prevBtn.addEventListener('click', () => { if (currentImageIndex > 0) { currentImageIndex--; updateCarousel(); } });
        if (nextBtn) nextBtn.addEventListener('click', () => { if (currentImageIndex < currentGalleryImages.length - 1) { currentImageIndex++; updateCarousel(); } });
    }

    /**
     * Lógica de los juegos de preguntas (Quijote y Principito).
     * @param {string} gameName - Nombre del juego (quijote o principito).
     * @param {Array} questions - Array de objetos con las preguntas.
     */
    function setupQuizGame(gameName, questions) {
        const modal = domElements[`${gameName}Modal`];
        const container = domElements[`${gameName}Container`];
        const btn = domElements[`${gameName}Btn`];
        let index = 0;
        let score = 0;

        if (!btn || !modal || !container) return console.error(`No se encontraron elementos del DOM para el juego: ${gameName}`);

        btn.addEventListener('click', (event) => {
            event.preventDefault();
            index = 0;
            score = 0;
            showQuestion();
            showModal(modal);
        });

        function showQuestion() {
            if (index < questions.length) {
                const q = questions[index];
                const optionsHtml = q.options.map(option => `<button class="game-option-btn" data-answer="${option}">${option}</button>`).join('');
                container.innerHTML = `
                    <h4>${q.question}</h4>
                    <div class="game-options">${optionsHtml}</div>
                    <div class="game-feedback"></div>
                    <div class="game-footer"></div>
                `;
                container.querySelectorAll('.game-option-btn').forEach(button => button.addEventListener('click', checkAnswer));
            } else {
                container.innerHTML = `<h4>Juego Terminado</h4><p>Tu puntuación es de ${score} de ${questions.length}.</p><button class="game-option-btn" id="restart-btn">Volver a Jugar</button>`;
                document.getElementById('restart-btn').addEventListener('click', () => { index = 0; score = 0; showQuestion(); });
            }
        }

        function checkAnswer(event) {
            const selectedBtn = event.target;
            const answer = selectedBtn.dataset.answer;
            const feedbackDiv = container.querySelector('.game-feedback');
            const correctAnswer = questions[index].answer;
            const isCorrect = answer === correctAnswer;

            selectedBtn.classList.add(isCorrect ? 'correct' : 'wrong');
            feedbackDiv.textContent = isCorrect ? "¡Correcto!" : `Incorrecto. La respuesta correcta era: ${correctAnswer}`;
            if (isCorrect) {
                score++;
                audio.correct.play();
            } else {
                container.querySelector(`[data-answer="${correctAnswer}"]`).classList.add('correct');
                audio.incorrect.play();
            }

            container.querySelectorAll('.game-option-btn').forEach(button => button.disabled = true);
            const footerDiv = container.querySelector('.game-footer');
            const nextBtn = document.createElement('button');
            nextBtn.textContent = 'Siguiente Pregunta';
            nextBtn.classList.add('game-option-btn');
            footerDiv.appendChild(nextBtn);
            nextBtn.addEventListener('click', () => { index++; showQuestion(); });
        }
    }

    /**
     * Lógica de la aventura interactiva "El misterio del faro abandonado".
     */
    function setupInteractiveStory() {
        const { historiaBtn, historiaModal, historiaContainer } = domElements;
        if (!validateDomElements({ historiaBtn, historiaModal, historiaContainer }, 'Interactive Story')) return;

        historiaBtn.addEventListener('click', (event) => {
            event.preventDefault();
            showModal(historiaModal);
            audio.suspense.loop = true;
            audio.suspense.play();
            displayStoryNode('start');
        });

        function displayStoryNode(nodeId) {
            const node = historiaStory[nodeId];
            if (!node) return console.error(`Error: Nodo de historia no encontrado: ${nodeId}`);
            
            if (nodeId === 'botes' || nodeId === 'bordear_puente' || nodeId === 'seguir_ciegas' || nodeId === 'encender_antorcha') {
                audio.suspense.pause();
                audio.suspense.currentTime = 0;
            }

            historiaContainer.innerHTML = `
                <div class="historia-content">
                    <img src="${node.image}" alt="Imagen de la historia" class="historia-image">
                    <p class="historia-text">${node.text}</p>
                    <div class="historia-opciones"></div>
                </div>
            `;
            const optionsDiv = historiaContainer.querySelector('.historia-opciones');
            node.options.forEach(option => {
                const btn = document.createElement('button');
                btn.classList.add('historia-opcion-btn');
                btn.textContent = option.text;
                if (option.destination === 'start') {
                    btn.addEventListener('click', () => {
                        audio.suspense.loop = true;
                        audio.suspense.play();
                        displayStoryNode(option.destination);
                    });
                } else {
                    btn.addEventListener('click', () => displayStoryNode(option.destination));
                }
                optionsDiv.appendChild(btn);
            });
        }
    }

    /**
     * Lógica para el Constructor de Órganos del Cuerpo Humano.
     */
    function setupOrganosConstructor() {
        const { organosBtn, organosModal, organosContainer } = domElements;
        if (!validateDomElements({ organosBtn, organosModal, organosContainer }, 'Organos Constructor')) return;

        let correctDrops = 0;
        const totalTargets = organosData.targets.length;

        organosBtn.addEventListener('click', (event) => {
            event.preventDefault();
            resetGame();
            showModal(organosModal);
        });

        function resetGame() {
            organosContainer.innerHTML = '';
            correctDrops = 0;

            const constructorDiv = document.createElement('div');
            constructorDiv.classList.add('organos-constructor');
            organosContainer.appendChild(constructorDiv);

            const bodyDiv = document.createElement('div');
            bodyDiv.classList.add('organos-body');
            bodyDiv.style.backgroundImage = `url(${organosData.bodyImage})`;
            constructorDiv.appendChild(bodyDiv);

            const partsDiv = document.createElement('div');
            partsDiv.classList.add('organos-parts');
            constructorDiv.appendChild(partsDiv);
            
            organosData.targets.forEach(target => {
                const dropzone = document.createElement('div');
                dropzone.classList.add('organos-dropzone');
                dropzone.dataset.name = target.name;
                dropzone.style.top = target.top;
                dropzone.style.left = target.left;
                bodyDiv.appendChild(dropzone);
            });
            
            organosData.targets.sort(() => Math.random() - 0.5).forEach(organo => {
                const part = document.createElement('div');
                part.classList.add('organos-part');
                part.dataset.name = organo.name;
                
                const draggableImage = document.createElement('img');
                draggableImage.src = organo.image;
                draggableImage.alt = organo.name;
                draggableImage.classList.add('organo-imagen-draggable');
                draggableImage.draggable = true;
                draggableImage.dataset.name = organo.name;

                const nameSpan = document.createElement('span');
                nameSpan.textContent = organo.name.toUpperCase();
                
                const descriptionDiv = document.createElement('div');
                descriptionDiv.classList.add('organos-part-description');
                descriptionDiv.textContent = organo.description;

                part.appendChild(draggableImage);
                part.appendChild(nameSpan);
                part.appendChild(descriptionDiv);
                partsDiv.appendChild(part);
            });

            setupDragAndDrop();
        }

        function setupDragAndDrop() {
            const draggableImages = organosContainer.querySelectorAll('.organo-imagen-draggable');
            const dropzones = organosContainer.querySelectorAll('.organos-dropzone');

            draggableImages.forEach(image => {
                image.addEventListener('dragstart', (e) => {
                    e.dataTransfer.setData('text/plain', image.dataset.name);
                    setTimeout(() => {
                        image.style.visibility = 'hidden';
                    }, 0);
                });
                image.addEventListener('dragend', (e) => {
                    if (e.dataTransfer.dropEffect === 'none') {
                        image.style.visibility = 'visible';
                    }
                });
            });

            dropzones.forEach(zone => {
                zone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                });

                zone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    const draggedName = e.dataTransfer.getData('text/plain');
                    const dropzoneName = zone.dataset.name;
                    const originalImage = organosContainer.querySelector(`.organo-imagen-draggable[data-name="${draggedName}"]`);

                    if (draggedName === dropzoneName) {
                        const droppedImage = originalImage.cloneNode(true);
                        droppedImage.style.visibility = 'visible';
                        droppedImage.draggable = false;
                        droppedImage.classList.add('dropped-organo');
                        
                        zone.appendChild(droppedImage);
                        zone.classList.add('correct');
                        
                        originalImage.parentElement.style.display = 'none';

                        audio.correct.play();
                        correctDrops++;

                        if (correctDrops === totalTargets) {
                            setTimeout(() => {
                                alert('¡Felicidades! Has completado el cuerpo humano correctamente.');
                                closeModal(organosModal);
                            }, 500);
                        }
                    } else {
                        audio.incorrect.play();
                        zone.classList.add('wrong');
                        setTimeout(() => zone.classList.remove('wrong'), 500);
                        originalImage.style.visibility = 'visible';
                    }
                });
            });
        }
    }

    /**
     * Lógica para la Creación de Poemas con "Palabras Mágicas".
     */
    function setupPoemasCreator() {
        const { poemasBtn, poemasModal, poemasContainer } = domElements;
        if (!validateDomElements({ poemasBtn, poemasModal, poemasContainer }, 'Poemas Creator')) return;

        poemasBtn.addEventListener('click', (event) => {
            event.preventDefault();
            renderCreator();
            showModal(poemasModal);
        });

        function renderCreator() {
            poemasContainer.innerHTML = `
                <div class="poemas-creator">
                    <h4>Crea tu poema con palabras mágicas</h4>
                    <div class="poemas-input">
                        <label for="palabra-magica">Elige una palabra mágica:</label>
                        <input type="text" id="palabra-magica" placeholder="Ej. mar, estrella, río">
                    </div>
                    <button id="generar-poema-btn">Generar Poema</button>
                    <div class="poema-resultado">
                        <p id="poema-linea1"></p>
                        <p id="poema-linea2"></p>
                        <p id="poema-linea3"></p>
                        <p id="poema-linea4"></p>
                    </div>
                </div>
            `;

            document.getElementById('generar-poema-btn').addEventListener('click', generatePoem);
        }

        function generatePoem() {
            const palabraMagica = document.getElementById('palabra-magica').value.toLowerCase().trim();
            if (palabraMagica === "") {
                alert("Por favor, ingresa una palabra mágica.");
                return;
            }

            const adjetivo = poemasData.adjetivos[Math.floor(Math.random() * poemasData.adjetivos.length)];
            const sustantivo = poemasData.sustantivos[Math.floor(Math.random() * poemasData.sustantivos.length)];
            const verbo = poemasData.verbos[Math.floor(Math.random() * poemasData.verbos.length)];
            const fraseFinal = poemasData.frases_finales[Math.floor(Math.random() * poemasData.frases_finales.length)];
            
            document.getElementById('poema-linea1').textContent = `El ${adjetivo} ${sustantivo} de la ${palabraMagica},`;
            document.getElementById('poema-linea2').textContent = `en silencio ${verbo},`;
            document.getElementById('poema-linea3').textContent = `mientras el tiempo se detiene,`;
            document.getElementById('poema-linea4').textContent = `${fraseFinal}`;
        }
    }

    // --- Llamadas de inicialización ---
    setupModalListeners();
    setupAudioPlayer();
    setupVideoAndGallery();
    setupQuizGame('quijote', quijoteQuestions);
    setupQuizGame('principito', principitoQuestions);
    setupInteractiveStory();
    setupOrganosConstructor();
    setupPoemasCreator();
});