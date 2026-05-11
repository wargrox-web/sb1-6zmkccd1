/* ============================================
   MU Online Season 6 - WebEngine 1.2.6
   Main JavaScript
   ============================================ */

(function() {
    'use strict';

    // ---- HEADER SCROLL ----
    var header = document.getElementById('mu-header');
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 40) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // ---- MOBILE MENU ----
    var menuToggle = document.getElementById('menuToggle');
    var mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            menuToggle.classList.toggle('active');
            mainNav.classList.toggle('mobile-open');
        });
        // Close on link click
        var navLinks = mainNav.querySelectorAll('.mu-nav-link');
        navLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                menuToggle.classList.remove('active');
                mainNav.classList.remove('mobile-open');
            });
        });
    }

    // ---- HERO SLIDER ----
    var slides = document.querySelectorAll('.mu-hero-slide');
    var dotsContainer = document.getElementById('heroDots');
    var prevBtn = document.getElementById('heroPrev');
    var nextBtn = document.getElementById('heroNext');
    var currentSlide = 0;
    var slideInterval;

    function goToSlide(index) {
        slides.forEach(function(s) { s.classList.remove('active'); });
        var dots = document.querySelectorAll('.mu-hero-dot');
        dots.forEach(function(d) { d.classList.remove('active'); });

        currentSlide = index;
        if (currentSlide >= slides.length) currentSlide = 0;
        if (currentSlide < 0) currentSlide = slides.length - 1;

        slides[currentSlide].classList.add('active');
        if (dots[currentSlide]) dots[currentSlide].classList.add('active');
    }

    function nextSlide() { goToSlide(currentSlide + 1); }
    function prevSlide() { goToSlide(currentSlide - 1); }

    // Create dots
    if (dotsContainer && slides.length > 0) {
        for (var i = 0; i < slides.length; i++) {
            var dot = document.createElement('button');
            dot.className = 'mu-hero-dot' + (i === 0 ? ' active' : '');
            dot.setAttribute('data-index', i);
            dot.addEventListener('click', function() {
                goToSlide(parseInt(this.getAttribute('data-index')));
                resetInterval();
            });
            dotsContainer.appendChild(dot);
        }
    }

    if (prevBtn) { prevBtn.addEventListener('click', function() { prevSlide(); resetInterval(); }); }
    if (nextBtn) { nextBtn.addEventListener('click', function() { nextSlide(); resetInterval(); }); }

    function resetInterval() {
        clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, 6000);
    }

    if (slides.length > 1) {
        slideInterval = setInterval(nextSlide, 6000);
    }

    // ---- AI CHAT WIDGET ----
    var chatToggle = document.getElementById('chatToggle');
    var chatWindow = document.getElementById('chatWindow');
    var chatClose = document.getElementById('chatClose');
    var chatInput = document.getElementById('chatInput');
    var chatSend = document.getElementById('chatSend');
    var chatMessages = document.getElementById('chatMessages');
    var chatSuggestions = document.getElementById('chatSuggestions');

    if (chatToggle && chatWindow) {
        chatToggle.addEventListener('click', function() {
            chatWindow.classList.add('open');
            chatToggle.style.display = 'none';
            if (chatInput) chatInput.focus();
        });
    }
    if (chatClose && chatWindow && chatToggle) {
        chatClose.addEventListener('click', function() {
            chatWindow.classList.remove('open');
            chatToggle.style.display = '';
        });
    }

    // Chat responses (keyword-based fallback)
    var chatResponses = {
        'reset': 'En nuestro servidor puedes hacer resets ilimitados. Cada reset requiere nivel 400. Recibes 5 resets de regalo al crear tu personaje.',
        'pack': 'El Pack de Inicio incluye: Set completo +11, Arma +16 Full por 7 dias, 5 resets de regalo y Buff 250% EXP. Se reclama automaticamente desde el Flag System.',
        'clase': 'Clases disponibles: Dark Knight (Blade Knight), Dark Wizard (Soul Master), Elf (High Elf), Dark Lord, Summoner y Rage Fighter.',
        'exp': 'La tasa de experiencia del servidor es 9999x. Con el buff inicial obtienes 250% adicional durante los primeros 7 dias.',
        'flag': 'El Flag System es donde reclamar tus bonificaciones de inicio. Al crear un personaje nuevo, ve al NPC del Flag System para obtener tu pack gratuito.',
        'guild': 'Los guilds o clanes permiten unirte con otros jugadores. Puedes crear uno con nivel 6 de Guild Master. Hay guerras de clanes y Castle Siege.',
        'pvp': 'El PvP esta habilitado en zonas especiales: Lorencia, Devias, Noria y mapas de eventos. Blood Castle, Devil Square y Chaos Castle son los principales eventos.',
        'evento': 'Eventos disponibles: Blood Castle, Devil Square, Chaos Castle, Castle Siege, Imperial Guardian. Se activan automaticamente en horarios programados.',
        'descarga': 'Puedes descargar el cliente del servidor desde la seccion de Downloads en el menu principal.',
        'cuenta': 'Para crear una cuenta ve a la seccion de Registro. Necesitaras un usuario, contrasena y email valido.',
        'online': 'El servidor esta online 24/7. Puedes ver la cantidad de jugadores conectados en la barra de informacion del servidor.',
        'version': 'El servidor corre en Season 6 Episode 3 con WebEngine 1.2.6 como CMS.',
        'vip': 'Actualmente no hay sistema VIP. Todos los jugadores tienen acceso a las mismas funcionalidades.',
        'drop': 'El drop rate del servidor es 80%. Los items excellent tienen un drop rate menor pero son obtenibles en todos los mapas.',
    };

    function getChatResponse(message) {
        var lower = message.toLowerCase();
        for (var key in chatResponses) {
            if (lower.indexOf(key) !== -1) {
                return chatResponses[key];
            }
        }
        return 'Para mas informacion sobre nuestro servidor, unete a nuestro Discord donde tenemos soporte 24/7. Puedes preguntar sobre resets, clases, eventos, pack de inicio, y mas.';
    }

    function addChatMessage(text, isUser) {
        if (!chatMessages) return;
        var msgDiv = document.createElement('div');
        msgDiv.className = 'mu-chat-msg ' + (isUser ? 'mu-chat-user' : 'mu-chat-bot');

        if (!isUser) {
            var avatar = document.createElement('div');
            avatar.className = 'mu-chat-avatar';
            avatar.innerHTML = '&#10024;';
            msgDiv.appendChild(avatar);
        }

        var bubble = document.createElement('div');
        bubble.className = 'mu-chat-bubble';
        bubble.textContent = text;
        msgDiv.appendChild(bubble);

        chatMessages.appendChild(msgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function addLoadingDots() {
        if (!chatMessages) return null;
        var msgDiv = document.createElement('div');
        msgDiv.className = 'mu-chat-msg mu-chat-bot';
        var avatar = document.createElement('div');
        avatar.className = 'mu-chat-avatar';
        avatar.innerHTML = '&#10024;';
        msgDiv.appendChild(avatar);
        var loading = document.createElement('div');
        loading.className = 'mu-chat-bubble mu-chat-loading';
        loading.innerHTML = '<span></span><span></span><span></span>';
        msgDiv.appendChild(loading);
        chatMessages.appendChild(msgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        return msgDiv;
    }

    function sendChatMessage(text) {
        if (!text || !text.trim()) return;
        text = text.trim();

        addChatMessage(text, true);

        // Hide suggestions after first message
        if (chatSuggestions) chatSuggestions.style.display = 'none';

        // Show loading
        var loadingEl = addLoadingDots();

        // Simulate response delay
        setTimeout(function() {
            if (loadingEl && loadingEl.parentNode) {
                loadingEl.parentNode.removeChild(loadingEl);
            }
            addChatMessage(getChatResponse(text), false);
        }, 800 + Math.random() * 600);

        if (chatInput) chatInput.value = '';
    }

    // Make sendChatMessage global for onclick in suggestions
    window.sendChatMessage = sendChatMessage;

    if (chatSend && chatInput) {
        chatSend.addEventListener('click', function() {
            sendChatMessage(chatInput.value);
        });
        chatInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendChatMessage(chatInput.value);
            }
        });
    }

    // ---- SMOOTH SCROLL for anchor links ----
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

})();
