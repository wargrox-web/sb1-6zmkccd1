<?php if(!defined('access') or !access) die();

// Online count with multiplier
$serverInfoCache = LoadCacheData('server_info.cache');
$onlineCount = 0;
if(is_array($serverInfoCache)) {
    foreach($serverInfoCache as $line) {
        if(strpos($line, 'ONLINE') !== false) {
            $parts = explode('¦', $line);
            $onlineCount = isset($parts[1]) ? (int)$parts[1] : 0;
        }
    }
}
$onlineMultiplier = 2;
$displayOnline = $onlineCount * $onlineMultiplier;
?>

<aside class="mu-sidebar">

    <!-- Online Players Widget -->
    <div class="mu-sidebar-widget">
        <div class="mu-sidebar-widget-header" style="display:flex;align-items:center;gap:8px;">
            <span class="mu-sidebar-online-indicator">
                <span class="mu-sidebar-online-pulse"></span>
                <span class="mu-sidebar-online-dot"></span>
            </span>
            Jugadores Online
        </div>
        <div class="mu-sidebar-widget-body" style="text-align:center;padding:20px;">
            <span class="mu-sidebar-online-count"><?php echo number_format($displayOnline); ?></span>
            <span class="mu-sidebar-online-sub">conectados ahora</span>
        </div>
    </div>

    <!-- Login Widget -->
    <?php if(!isLoggedIn()): ?>
    <div class="mu-sidebar-widget">
        <div class="mu-sidebar-widget-header">&#128274; Iniciar Sesi&oacute;n</div>
        <div class="mu-sidebar-widget-body">
            <form action="<?php echo __BASE_URL__; ?>login/" method="post" class="mu-sidebar-login-form">
                <input type="text" name="userid" class="mu-sidebar-input" placeholder="Usuario" required>
                <input type="password" name="password" class="mu-sidebar-input" placeholder="Contrase&ntilde;a" required>
                <button type="submit" class="mu-btn mu-btn-gold" style="width:100%;justify-content:center;">Ingresar</button>
                <a href="<?php echo __BASE_URL__; ?>register/" style="text-align:center;font-size:13px;color:var(--mu-gold);">Crear cuenta</a>
                <a href="<?php echo __BASE_URL__; ?>forgotpassword/" style="text-align:center;font-size:12px;color:var(--mu-text-muted);">&iquest;Olvidaste tu contrase&ntilde;a?</a>
            </form>
        </div>
    </div>
    <?php else: ?>
    <div class="mu-sidebar-widget">
        <div class="mu-sidebar-widget-header">&#128100; Mi Cuenta</div>
        <div class="mu-sidebar-widget-body">
            <p style="margin-bottom:12px;color:#fff;font-weight:600;">Bienvenido, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Jugador'); ?></p>
            <a href="<?php echo __BASE_URL__; ?>usercp/" class="mu-btn mu-btn-gold" style="width:100%;justify-content:center;margin-bottom:8px;">Panel de Control</a>
            <a href="<?php echo __BASE_URL__; ?>logout/" class="mu-btn mu-btn-outline" style="width:100%;justify-content:center;">Cerrar Sesi&oacute;n</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Top Resets Widget -->
    <?php
    $resetsCache = LoadCacheData('rankings_resets.cache');
    if(is_array($resetsCache) && count($resetsCache) > 1):
        $resetsData = array_slice($resetsCache, 1, 5);
    ?>
    <div class="mu-sidebar-widget">
        <div class="mu-sidebar-widget-header">&#128260; Top Resets</div>
        <div class="mu-sidebar-widget-body">
            <ul class="mu-sidebar-top-list">
                <?php $rank = 1; foreach($resetsData as $line):
                    $parts = explode('¦', $line);
                    if(count($parts) < 3) continue;
                    $pName = $parts[1] ?? '';
                    $pResets = $parts[2] ?? 0;
                ?>
                <li>
                    <span class="mu-sidebar-top-rank"><?php echo templateRankBadge($rank); ?></span>
                    <span class="mu-sidebar-top-name"><?php echo templatePlayerLink($pName); ?></span>
                    <span class="mu-sidebar-top-value"><?php echo number_format($pResets); ?></span>
                </li>
                <?php $rank++; endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Top Killers Widget -->
    <?php
    $killersCache = LoadCacheData('rankings_pk.cache');
    if(is_array($killersCache) && count($killersCache) > 1):
        $killersData = array_slice($killersCache, 1, 5);
    ?>
    <div class="mu-sidebar-widget">
        <div class="mu-sidebar-widget-header">&#128128; Top Asesinos</div>
        <div class="mu-sidebar-widget-body">
            <ul class="mu-sidebar-top-list">
                <?php $rank = 1; foreach($killersData as $line):
                    $parts = explode('¦', $line);
                    if(count($parts) < 3) continue;
                    $pName = $parts[1] ?? '';
                    $pKills = $parts[2] ?? 0;
                ?>
                <li>
                    <span class="mu-sidebar-top-rank"><?php echo templateRankBadge($rank); ?></span>
                    <span class="mu-sidebar-top-name"><?php echo templatePlayerLink($pName); ?></span>
                    <span class="mu-sidebar-top-value" style="color:var(--mu-red);"><?php echo number_format($pKills); ?></span>
                </li>
                <?php $rank++; endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Top Guilds Widget -->
    <?php
    $guildsCache = LoadCacheData('rankings_guilds.cache');
    if(is_array($guildsCache) && count($guildsCache) > 1):
        $guildsData = array_slice($guildsCache, 1, 5);
    ?>
    <div class="mu-sidebar-widget">
        <div class="mu-sidebar-widget-header">&#128101; Top Clanes</div>
        <div class="mu-sidebar-widget-body">
            <ul class="mu-sidebar-top-list">
                <?php $rank = 1; foreach($guildsData as $line):
                    $parts = explode('¦', $line);
                    if(count($parts) < 3) continue;
                    $gName = $parts[1] ?? '';
                    $gScore = $parts[3] ?? 0;
                ?>
                <li>
                    <span class="mu-sidebar-top-rank"><?php echo templateRankBadge($rank); ?></span>
                    <span class="mu-sidebar-top-name"><?php echo templateGuildLink($gName); ?></span>
                    <span class="mu-sidebar-top-value"><?php echo templateFormatNumber($gScore); ?></span>
                </li>
                <?php $rank++; endforeach; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Links -->
    <div class="mu-sidebar-widget">
        <div class="mu-sidebar-widget-header">&#9889; Enlaces R&aacute;pidos</div>
        <div class="mu-sidebar-widget-body">
            <ul class="mu-footer-links" style="list-style:none;">
                <li style="margin-bottom:8px;"><a href="<?php echo __BASE_URL__; ?>register/">&#9889; Registrarse</a></li>
                <li style="margin-bottom:8px;"><a href="<?php echo __BASE_URL__; ?>downloads/">&#128229; Descargar Cliente</a></li>
                <li style="margin-bottom:8px;"><a href="#pack-inicio">&#127873; Pack de Inicio</a></li>
                <li style="margin-bottom:8px;"><a href="<?php echo __BASE_URL__; ?>info/">&#9432; Info del Servidor</a></li>
            </ul>
        </div>
    </div>

    <!-- Castle Siege Widget -->
    <?php echo templateCastleSiegeWidget(); ?>

</aside>
