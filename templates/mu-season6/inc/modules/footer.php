<?php if(!defined('access') or !access) die();

$displayOnline = templateGetOnlineCount(2);
$expRate = config('server_exp_rate', true) ?: '9999x';
$dropRate = config('server_drop_rate', true) ?: '80%';
$resetLvl = config('server_reset_level', true) ?: '400';
$maxResets = config('server_max_resets', true) ?: 'Sin Limite';
$season = config('server_season', true) ?: 'S6';
$siteName = config('website_title', true) ?: 'MU Online';
?>
<footer class="mu-footer">
    <div class="mu-container">
        <div class="mu-footer-grid">
            <div class="mu-footer-brand">
                <div class="mu-logo">
                    <span class="mu-logo-icon">&#9876;</span>
                    <div class="mu-logo-text">
                        <span class="mu-logo-title"><?php echo htmlspecialchars($siteName); ?></span>
                        <span class="mu-logo-sub"><?php echo htmlspecialchars($season); ?> &middot; WebEngine 1.2.6</span>
                    </div>
                </div>
                <p>El servidor de MU Online mas completo de Latinoamerica. Servidor <?php echo htmlspecialchars($season); ?> con experiencia premium.</p>
            </div>

            <div>
                <h4><?php echo lang('footer_navigation', true) ?: 'Navegacion'; ?></h4>
                <ul class="mu-footer-links">
                    <li><a href="<?php echo __BASE_URL__; ?>rankings/"><?php echo lang('footer_rankings', true) ?: 'Rankings'; ?></a></li>
                    <li><a href="<?php echo __BASE_URL__; ?>rankings/guilds/"><?php echo lang('footer_guilds', true) ?: 'Clanes'; ?></a></li>
                    <li><a href="<?php echo __BASE_URL__; ?>rankings/killers/"><?php echo lang('footer_killers', true) ?: 'Asesinos'; ?></a></li>
                    <li><a href="#pack-inicio"><?php echo lang('footer_pack', true) ?: 'Pack de Inicio'; ?></a></li>
                    <li><a href="#streams"><?php echo lang('footer_streams', true) ?: 'Streams'; ?></a></li>
                    <li><a href="<?php echo __BASE_URL__; ?>downloads/"><?php echo lang('footer_downloads', true) ?: 'Descargas'; ?></a></li>
                </ul>
            </div>

            <div>
                <h4><?php echo lang('footer_server', true) ?: 'Servidor'; ?></h4>
                <ul class="mu-footer-server-info">
                    <li><span>Online</span><span style="color:var(--mu-green);font-weight:800;"><?php echo number_format($displayOnline); ?></span></li>
                    <li><span>EXP Rate</span><span><?php echo htmlspecialchars($expRate); ?></span></li>
                    <li><span>Drop Rate</span><span><?php echo htmlspecialchars($dropRate); ?></span></li>
                    <li><span>Reset Level</span><span><?php echo htmlspecialchars($resetLvl); ?></span></li>
                    <li><span>Max Resets</span><span><?php echo htmlspecialchars($maxResets); ?></span></li>
                    <li><span>Master Reset</span><span>Si</span></li>
                    <li><span>WebEngine</span><span>1.2.6</span></li>
                </ul>
            </div>

            <div>
                <h4><?php echo lang('footer_community', true) ?: 'Comunidad'; ?></h4>
                <ul class="mu-footer-links">
                    <li><a href="#"><?php echo lang('footer_discord', true) ?: 'Discord - Soporte 24/7'; ?></a></li>
                    <li><a href="#"><?php echo lang('footer_tiktok', true) ?: 'TikTok - @muonlineserver'; ?></a></li>
                    <li><a href="#"><?php echo lang('footer_facebook', true) ?: 'Facebook - Grupo oficial'; ?></a></li>
                    <li><a href="<?php echo __BASE_URL__; ?>contact/"><?php echo lang('footer_contact', true) ?: 'Contacto'; ?></a></li>
                </ul>
            </div>
        </div>

        <div class="mu-footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. Todos los derechos reservados.</p>
            <p>MU Online es marca registrada de Webzen. Este es un servidor privado.</p>
        </div>
    </div>
</footer>
