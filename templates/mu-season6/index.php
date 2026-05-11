<?php if(!defined('access') or !access) die('This file cannot be accessed directly.');
include('inc/template.functions.php');

// Server info from cache
$serverInfoCache = LoadCacheData('server_info.cache');
$onlineCount = 0;
$serverTime = '';
$clientTime = '';
if(is_array($serverInfoCache)) {
    foreach($serverInfoCache as $line) {
        $parts = explode('¦', $line);
        if(strpos($line, 'ONLINE') !== false) {
            $onlineCount = isset($parts[1]) ? (int)$parts[1] : 0;
        }
        if(strpos($line, 'SERVER_TIME') !== false) {
            $serverTime = isset($parts[1]) ? $parts[1] : '';
        }
        if(strpos($line, 'CLIENT_TIME') !== false) {
            $clientTime = isset($parts[1]) ? $parts[1] : '';
        }
    }
}

// Online multiplier (change this value to adjust displayed online count)
$onlineMultiplier = 2;
$displayOnline = $onlineCount * $onlineMultiplier;

// Config values
$siteName = config('website_title', true) ?: 'MU Online Season 6';
$siteDesc = config('website_description', true) ?: 'MU Online Season 6 - Servidor Privado';
$expRate = config('server_exp_rate', true) ?: '9999x';
$dropRate = config('server_drop_rate', true) ?: '80%';
$resetLvl = config('server_reset_level', true) ?: '400';
$maxResets = config('server_max_resets', true) ?: 'Sin Limite';
$season = config('server_season', true) ?: 'S6';
?>
<!DOCTYPE html>
<html lang="<?php echo config('language_active') ?: 'es'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $handler->websiteTitle(); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($siteDesc); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo __PATH_TEMPLATE_ROOT__; ?>css/style.css">
    <link rel="icon" href="<?php echo __PATH_TEMPLATE_ROOT__; ?>img/favicon.svg" type="image/svg+xml">
</head>
<body>

    <!-- HEADER -->
    <header id="mu-header" class="mu-header">
        <div class="mu-container">
            <div class="mu-header-inner">
                <a href="<?php echo __BASE_URL__; ?>" class="mu-logo">
                    <span class="mu-logo-icon">&#9876;</span>
                    <div class="mu-logo-text">
                        <span class="mu-logo-title">MU</span>
                        <span class="mu-logo-sub"><?php echo htmlspecialchars($season); ?></span>
                    </div>
                </a>

                <nav class="mu-nav" id="mainNav">
                    <?php echo templateBuildNavbar(); ?>
                    <?php if(isLoggedIn()): ?>
                        <a href="<?php echo __BASE_URL__; ?>usercp/" class="mu-nav-link"><?php echo lang('navbar_usercp', true) ?: 'Mi Cuenta'; ?></a>
                        <a href="<?php echo __BASE_URL__; ?>logout/" class="mu-btn mu-btn-sm mu-btn-outline"><?php echo lang('navbar_logout', true) ?: 'Salir'; ?></a>
                    <?php else: ?>
                        <a href="<?php echo __BASE_URL__; ?>login/" class="mu-nav-link"><?php echo lang('navbar_login', true) ?: 'Ingresar'; ?></a>
                        <a href="<?php echo __BASE_URL__; ?>register/" class="mu-btn mu-btn-sm mu-btn-gold">&#9889; <?php echo lang('navbar_register', true) ?: 'Registrarse'; ?></a>
                    <?php endif; ?>
                    <?php echo templateLanguageSelector(); ?>
                </nav>

                <button class="mu-menu-toggle" id="menuToggle" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- HERO SLIDER -->
    <section id="home" class="mu-hero">
        <div class="mu-hero-slides" id="heroSlider">
            <div class="mu-hero-slide active" data-slide="0">
                <div class="mu-hero-bg" style="background-image:url('https://images.pexels.com/photos/3165335/pexels-photo-3165335.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop')"></div>
                <div class="mu-hero-overlay"></div>
                <div class="mu-hero-content">
                    <span class="mu-badge">&#9889; NUEVO SERVIDOR</span>
                    <h1><?php echo lang('hero_welcome', true) ?: 'Bienvenido a'; ?> <span class="mu-text-gold"><?php echo htmlspecialchars($siteName); ?></span></h1>
                    <p class="mu-hero-subtitle"><?php echo lang('hero_subtitle', true) ?: 'El servidor mas epico de Latinoamerica'; ?></p>
                    <p class="mu-hero-desc"><?php echo lang('hero_desc', true) ?: 'Experiencia maxima de juego con balanceo profesional, eventos diarios y comunidad activa.'; ?></p>
                    <div class="mu-hero-actions">
                        <a href="<?php echo __BASE_URL__; ?>register/" class="mu-btn mu-btn-gold mu-btn-lg">&#9876; <?php echo lang('hero_cta_start', true) ?: 'Comenzar Ahora'; ?></a>
                        <a href="<?php echo __BASE_URL__; ?>rankings/" class="mu-btn mu-btn-outline mu-btn-lg"><?php echo lang('hero_cta_rankings', true) ?: 'Ver Rankings'; ?></a>
                    </div>
                </div>
            </div>
            <div class="mu-hero-slide" data-slide="1">
                <div class="mu-hero-bg" style="background-image:url('https://images.pexels.com/photos/1552617/pexels-photo-1552617.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop')"></div>
                <div class="mu-hero-overlay"></div>
                <div class="mu-hero-content">
                    <span class="mu-badge">&#127873; PACK GRATIS</span>
                    <h1>Pack de Inicio <span class="mu-text-gold">+11 / +16</span></h1>
                    <p class="mu-hero-subtitle">Set y Arma Full por 7 dias</p>
                    <p class="mu-hero-desc">5 resets de regalo + Buff inicial 250% EXP. Reclama tu pack en el Flag System.</p>
                    <div class="mu-hero-actions">
                        <a href="#pack-inicio" class="mu-btn mu-btn-gold mu-btn-lg">&#9876; Ver Pack</a>
                        <a href="<?php echo __BASE_URL__; ?>register/" class="mu-btn mu-btn-outline mu-btn-lg">Registrarse</a>
                    </div>
                </div>
            </div>
            <div class="mu-hero-slide" data-slide="2">
                <div class="mu-hero-bg" style="background-image:url('https://images.pexels.com/photos/2007647/pexels-photo-2007647.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop')"></div>
                <div class="mu-hero-overlay"></div>
                <div class="mu-hero-content">
                    <span class="mu-badge">&#9876; EVENTOS 24/7</span>
                    <h1>Eventos PvP <span class="mu-text-gold">Diarios</span></h1>
                    <p class="mu-hero-subtitle">Blood Castle &middot; Devil Square &middot; Chaos Castle</p>
                    <p class="mu-hero-desc">Compite con los mejores jugadores, sube en el ranking y gana recompensas exclusivas.</p>
                    <div class="mu-hero-actions">
                        <a href="<?php echo __BASE_URL__; ?>rankings/" class="mu-btn mu-btn-gold mu-btn-lg">&#9876; Ver Rankings</a>
                        <a href="#streams" class="mu-btn mu-btn-outline mu-btn-lg">Ver Streams</a>
                    </div>
                </div>
            </div>
            <div class="mu-hero-slide" data-slide="3">
                <div class="mu-hero-bg" style="background-image:url('https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop')"></div>
                <div class="mu-hero-overlay"></div>
                <div class="mu-hero-content">
                    <span class="mu-badge">&#9876; CLAN WARS</span>
                    <h1>Sistema de <span class="mu-text-gold">Clanes</span></h1>
                    <p class="mu-hero-subtitle">Crea o unete a un clan poderoso</p>
                    <p class="mu-hero-desc">Guerra de clanes, castillo de caos y dominio de territorio. La batalla nunca termina.</p>
                    <div class="mu-hero-actions">
                        <a href="<?php echo __BASE_URL__; ?>rankings/guilds/" class="mu-btn mu-btn-gold mu-btn-lg">&#9876; Ver Clanes</a>
                        <a href="<?php echo __BASE_URL__; ?>register/" class="mu-btn mu-btn-outline mu-btn-lg">Unirse</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="mu-hero-dots" id="heroDots"></div>
        <button class="mu-hero-arrow mu-hero-arrow-left" id="heroPrev">&#9664;</button>
        <button class="mu-hero-arrow mu-hero-arrow-right" id="heroNext">&#9654;</button>
        <div class="mu-hero-bottom-fade"></div>
    </section>

    <!-- ONLINE PLAYERS BAR -->
    <section class="mu-online-bar">
        <div class="mu-container">
            <div class="mu-online-bar-inner">
                <div class="mu-online-indicator">
                    <span class="mu-online-pulse"></span>
                    <span class="mu-online-dot"></span>
                </div>
                <div class="mu-online-info">
                    <span class="mu-online-count"><?php echo number_format($displayOnline); ?></span>
                    <span class="mu-online-label"><?php echo lang('online_players', true) ?: 'Jugadores Online'; ?></span>
                </div>
                <div class="mu-online-divider"></div>
                <div class="mu-online-details">
                    <div class="mu-online-detail">
                        <span class="mu-online-detail-value">24/7</span>
                        <span class="mu-online-detail-label">Servidor</span>
                    </div>
                    <div class="mu-online-detail">
                        <span class="mu-online-detail-value"><?php echo htmlspecialchars($expRate); ?></span>
                        <span class="mu-online-detail-label">EXP</span>
                    </div>
                    <div class="mu-online-detail">
                        <span class="mu-online-detail-value"><?php echo htmlspecialchars($dropRate); ?></span>
                        <span class="mu-online-detail-label">Drop</span>
                    </div>
                    <div class="mu-online-detail">
                        <span class="mu-online-detail-value"><?php echo htmlspecialchars($season); ?></span>
                        <span class="mu-online-detail-label">Season</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <main class="mu-main">
        <div class="mu-container">
            <div class="mu-main-grid">
                <!-- Content Area -->
                <div class="mu-content">
                    <?php echo $handler->loadModule($_REQUEST['page'], $_REQUEST['subpage']); ?>
                </div>

                <!-- Sidebar -->
                <?php include('inc/modules/sidebar.php'); ?>
            </div>
        </div>
    </main>

    <!-- PACK DE INICIO -->
    <section id="pack-inicio" class="mu-section mu-section-dark">
        <div class="mu-container">
            <div class="mu-section-header">
                <span class="mu-badge">&#127873; Exclusivo para Nuevos Jugadores</span>
                <h2>Pack de Inicio <span class="mu-text-gold">Gratuito</span></h2>
                <p>Empieza con ventaja. Todo lo que necesitas para dominar desde el primer dia.</p>
            </div>

            <div class="mu-pack-card">
                <div class="mu-pack-image">
                    <img src="https://images.pexels.com/photos/1714208/pexels-photo-1714208.jpeg?auto=compress&cs=tinysrgb&w=600&h=600&fit=crop" alt="Pack de inicio">
                    <span class="mu-pack-badge">GRATIS</span>
                    <span class="mu-pack-duration">&#9200; Valido 7 dias</span>
                </div>
                <div class="mu-pack-content">
                    <div class="mu-pack-title">
                        <div class="mu-pack-icon">&#127873;</div>
                        <div>
                            <h3>Pack Starter <?php echo htmlspecialchars($season); ?></h3>
                            <p class="mu-pack-subtitle">Set +11 &middot; Arma +16 Full &middot; 5 Resets &middot; 250% EXP</p>
                        </div>
                    </div>

                    <div class="mu-pack-perks">
                        <div class="mu-pack-perk">
                            <div class="mu-pack-perk-icon mu-perk-blue">&#128737;</div>
                            <div>
                                <strong>Set Completo +11</strong>
                                <p>Armadura completa de tu clase con opciones +11 para los primeros 7 dias.</p>
                            </div>
                        </div>
                        <div class="mu-pack-perk">
                            <div class="mu-pack-perk-icon mu-perk-red">&#9876;</div>
                            <div>
                                <strong>Arma +16 Full</strong>
                                <p>Arma principal de tu clase con excellent opciones +16. Domina el servidor.</p>
                            </div>
                        </div>
                        <div class="mu-pack-perk">
                            <div class="mu-pack-perk-icon mu-perk-gold">&#9889;</div>
                            <div>
                                <strong>5 Resets de Regalo</strong>
                                <p>Comienza con 5 resets instantaneos para ponerte al nivel de los mejores.</p>
                            </div>
                        </div>
                        <div class="mu-pack-perk">
                            <div class="mu-pack-perk-icon mu-perk-green">&#11088;</div>
                            <div>
                                <strong>Buff Inicial 250% EXP</strong>
                                <p>Buff de experiencia aumentado al 250% para subir de nivel ultra rapido.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mu-pack-flag">
                        <span class="mu-pack-flag-icon">&#9873;</span>
                        <div>
                            <strong>Reclama en el Flag System</strong>
                            <p>El pack + EXP 250% se activa automaticamente desde el Flag System al crear tu personaje.</p>
                        </div>
                    </div>

                    <a href="<?php echo __BASE_URL__; ?>register/" class="mu-btn mu-btn-gold mu-btn-lg">Crear Cuenta y Reclamar Pack &rarr;</a>
                </div>
            </div>

            <div class="mu-pack-stats">
                <div class="mu-pack-stat">
                    <span class="mu-pack-stat-value">24/7</span>
                    <span class="mu-pack-stat-label">Servidor Online</span>
                </div>
                <div class="mu-pack-stat">
                    <span class="mu-pack-stat-value">5x</span>
                    <span class="mu-pack-stat-label">Resets de Regalo</span>
                </div>
                <div class="mu-pack-stat">
                    <span class="mu-pack-stat-value">+16</span>
                    <span class="mu-pack-stat-label">Arma Full</span>
                </div>
                <div class="mu-pack-stat">
                    <span class="mu-pack-stat-value">250%</span>
                    <span class="mu-pack-stat-label">EXP Inicial</span>
                </div>
            </div>
        </div>
    </section>

    <!-- LIVE STREAMS -->
    <section id="streams" class="mu-section">
        <div class="mu-container">
            <div class="mu-section-header">
                <span class="mu-badge mu-badge-red">&#9679; Streamers en Vivo</span>
                <h2>Live <span class="mu-text-gold">TikTok</span> Streams</h2>
                <p>Sigue a los TikTokers oficiales del servidor y aprende de los mejores</p>
            </div>

            <div class="mu-stream-featured">
                <img src="https://images.pexels.com/photos/3165335/pexels-photo-3165335.jpeg?auto=compress&cs=tinysrgb&w=1600&h=600&fit=crop" alt="Stream destacado">
                <div class="mu-stream-featured-overlay">
                    <span class="mu-live-badge">&#9679; EN VIVO</span>
                    <span class="mu-stream-viewers">&#128101; 12,400 espectadores</span>
                    <h3>@mukinglatam</h3>
                    <p>Evento Blood Castle <?php echo htmlspecialchars($season); ?> &mdash; Mira en vivo y gana premios!</p>
                </div>
            </div>

            <div class="mu-stream-grid">
                <a href="#" class="mu-stream-card">
                    <div class="mu-stream-avatar-wrap">
                        <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face" alt="Streamer" class="mu-stream-avatar">
                        <span class="mu-live-dot"></span>
                    </div>
                    <div class="mu-stream-info">
                        <strong>MuKingLatam</strong>
                        <span class="mu-stream-handle">@mukinglatam</span>
                    </div>
                    <p class="mu-stream-desc">Gameplay diario, eventos y guias para nuevos jugadores.</p>
                    <div class="mu-stream-meta">
                        <span class="mu-stream-live-tag">&#9679; EN VIVO</span>
                        <span class="mu-stream-views">&#128101; 12.4K</span>
                    </div>
                    <span class="mu-stream-link">Ver en TikTok &rarr;</span>
                </a>
                <a href="#" class="mu-stream-card">
                    <div class="mu-stream-avatar-wrap">
                        <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face" alt="Streamer" class="mu-stream-avatar">
                        <span class="mu-live-dot"></span>
                    </div>
                    <div class="mu-stream-info">
                        <strong>DarkWarriorMU</strong>
                        <span class="mu-stream-handle">@darkwarriormu</span>
                    </div>
                    <p class="mu-stream-desc">PvP avanzado, tips y estrategias para dominar el servidor.</p>
                    <div class="mu-stream-meta">
                        <span class="mu-stream-live-tag">&#9679; EN VIVO</span>
                        <span class="mu-stream-views">&#128101; 8.7K</span>
                    </div>
                    <span class="mu-stream-link">Ver en TikTok &rarr;</span>
                </a>
                <a href="#" class="mu-stream-card">
                    <div class="mu-stream-avatar-wrap">
                        <img src="https://images.pexels.com/photos/1681010/pexels-photo-1681010.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face" alt="Streamer" class="mu-stream-avatar">
                    </div>
                    <div class="mu-stream-info">
                        <strong>ElMaestroMU</strong>
                        <span class="mu-stream-handle">@elmaestromu</span>
                    </div>
                    <p class="mu-stream-desc">Guias de crafting, mejoras y reset ultra rapido.</p>
                    <div class="mu-stream-meta">
                        <span class="mu-stream-offline">Offline</span>
                        <span class="mu-stream-views">&#128101; 5.2K</span>
                    </div>
                    <span class="mu-stream-link">Ver en TikTok &rarr;</span>
                </a>
                <a href="#" class="mu-stream-card">
                    <div class="mu-stream-avatar-wrap">
                        <img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face" alt="Streamer" class="mu-stream-avatar">
                    </div>
                    <div class="mu-stream-info">
                        <strong>ProHunterMU</strong>
                        <span class="mu-stream-handle">@prohuntermu</span>
                    </div>
                    <p class="mu-stream-desc">Ranking de asesinos, duelos y Chaos Castle en vivo.</p>
                    <div class="mu-stream-meta">
                        <span class="mu-stream-offline">Offline</span>
                        <span class="mu-stream-views">&#128101; 3.8K</span>
                    </div>
                    <span class="mu-stream-link">Ver en TikTok &rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include('inc/modules/footer.php'); ?>

    <!-- AI CHAT WIDGET -->
    <div id="mu-chat-widget" class="mu-chat-widget">
        <button class="mu-chat-toggle" id="chatToggle">
            &#128172;
            <span class="mu-chat-badge">IA</span>
        </button>
        <div class="mu-chat-window" id="chatWindow">
            <div class="mu-chat-header">
                <div class="mu-chat-header-info">
                    <div class="mu-chat-bot-icon">&#10024;</div>
                    <div>
                        <strong>Asistente MU</strong>
                        <span class="mu-chat-status">&#9679; En linea</span>
                    </div>
                </div>
                <button class="mu-chat-close" id="chatClose">&times;</button>
            </div>
            <div class="mu-chat-messages" id="chatMessages">
                <div class="mu-chat-msg mu-chat-bot">
                    <div class="mu-chat-avatar">&#10024;</div>
                    <div class="mu-chat-bubble">Hola! Soy el asistente del servidor <?php echo htmlspecialchars($siteName); ?>. En que puedo ayudarte hoy?</div>
                </div>
            </div>
            <div class="mu-chat-suggestions" id="chatSuggestions">
                <button class="mu-chat-suggestion" onclick="sendChatMessage('Cuantos resets tiene el servidor?')">Cuantos resets tiene el servidor?</button>
                <button class="mu-chat-suggestion" onclick="sendChatMessage('Como funciona el sistema de guild?')">Como funciona el guild?</button>
                <button class="mu-chat-suggestion" onclick="sendChatMessage('Que clases estan disponibles?')">Que clases hay?</button>
                <button class="mu-chat-suggestion" onclick="sendChatMessage('Como reclamar el pack de inicio?')">Como reclamar el pack?</button>
            </div>
            <div class="mu-chat-input-wrap">
                <input type="text" id="chatInput" class="mu-chat-input" placeholder="Pregunta sobre el servidor...">
                <button class="mu-chat-send" id="chatSend">&#10148;</button>
            </div>
        </div>
    </div>

    <script src="<?php echo __PATH_TEMPLATE_ROOT__; ?>js/main.js"></script>
</body>
</html>
