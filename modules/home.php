<?php
if(!defined('access') or !access) die();

loadModuleConfigs('home');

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

// Load news
$newsCache = loadCache('news.cache');
$newsData = is_array($newsCache) ? array_slice($newsCache, 0, 3) : array();

// Load top 5 resets for mini ranking
$resetsCache = LoadCacheData('rankings_resets.cache');
$resetsData = array();
if(is_array($resetsCache) && count($resetsCache) > 1) {
    $resetsData = array_slice($resetsCache, 1, 5);
}

// Load top 5 killers for mini ranking
$killersCache = LoadCacheData('rankings_pk.cache');
$killersData = array();
if(is_array($killersCache) && count($killersCache) > 1) {
    $killersData = array_slice($killersCache, 1, 5);
}
?>

<!-- Welcome / News Section -->
<div style="margin-bottom:32px;">
    <h2 style="font-size:1.75rem;font-weight:900;color:#fff;margin-bottom:16px;">
        &#127881; Bienvenido a <span class="mu-text-gold">MU Season 6</span>
    </h2>
    <p style="color:var(--mu-text-muted);font-size:15px;line-height:1.7;max-width:700px;">
        El servidor de MU Online m&aacute;s completo de Latinoam&eacute;rica. Experiencia 9999x, Drop 80%, eventos 24/7 y comunidad activa.
        &iquest;Qu&eacute; esperas para unirte?
    </p>
    <!-- Online Counter -->
    <div style="display:inline-flex;align-items:center;gap:10px;background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);border-radius:var(--mu-radius);padding:10px 18px;margin-top:12px;">
        <span style="position:relative;width:10px;height:10px;display:inline-block;">
            <span style="position:absolute;inset:0;background:rgba(34,197,94,0.4);border-radius:50%;animation:mu-online-pulse 2s ease-out infinite;"></span>
            <span style="position:absolute;inset:2px;background:#22c55e;border-radius:50%;"></span>
        </span>
        <span style="font-size:1.5rem;font-weight:900;color:var(--mu-gold);line-height:1;"><?php echo number_format($displayOnline); ?></span>
        <span style="font-size:13px;color:var(--mu-text-secondary);font-weight:600;">jugadores conectados</span>
    </div>
    <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;">
        <a href="<?php echo __BASE_URL__; ?>register/" class="mu-btn mu-btn-gold">&#9889; Registrarse Ahora</a>
        <a href="<?php echo __BASE_URL__; ?>downloads/" class="mu-btn mu-btn-outline">&#128229; Descargar Cliente</a>
    </div>
</div>

<!-- News Section -->
<?php if(!empty($newsData)): ?>
<div style="margin-bottom:32px;">
    <h3 style="font-size:1.25rem;font-weight:800;color:#fff;margin-bottom:16px;">&#128240; &Uacute;ltimas Noticias</h3>
    <div style="display:grid;grid-template-columns:1fr;gap:16px;">
        <?php foreach($newsData as $news):
            if(!is_array($news)) continue;
            $newsTitle = $news['title'] ?? 'Sin t&iacute;tulo';
            $newsDate = $news['date'] ?? '';
            $newsContent = $news['content'] ?? '';
            $newsId = $news['id'] ?? 0;
        ?>
        <div style="background:var(--mu-bg-card);border:1px solid var(--mu-border);border-radius:var(--mu-radius);padding:20px;transition:all 0.3s;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span style="color:var(--mu-gold);font-size:12px;font-weight:700;"><?php echo htmlspecialchars($newsDate); ?></span>
            </div>
            <h4 style="color:#fff;font-weight:700;font-size:16px;margin-bottom:6px;">
                <a href="<?php echo __BASE_URL__; ?>news/#<?php echo $newsId; ?>" style="color:#fff;transition:color 0.2s;" onmouseover="this.style.color='var(--mu-gold)'" onmouseout="this.style.color='#fff'">
                    <?php echo htmlspecialchars($newsTitle); ?>
                </a>
            </h4>
            <p style="color:var(--mu-text-muted);font-size:14px;line-height:1.6;">
                <?php echo htmlspecialchars(mb_substr(strip_tags($newsContent), 0, 150)); ?>...
            </p>
        </div>
        <?php endforeach; ?>
    </div>
    <a href="<?php echo __BASE_URL__; ?>news/" style="display:inline-block;margin-top:12px;color:var(--mu-gold);font-size:14px;font-weight:600;">Ver todas las noticias &rarr;</a>
</div>
<?php endif; ?>

<!-- Mini Rankings -->
<div style="display:grid;grid-template-columns:1fr;gap:24px;margin-bottom:32px;">
    <?php if(!empty($resetsData)): ?>
    <div style="background:var(--mu-bg-card);border:1px solid var(--mu-border);border-radius:var(--mu-radius-lg);overflow:hidden;">
        <div style="padding:16px 20px;font-weight:800;font-size:14px;color:#fff;border-bottom:1px solid var(--mu-border);background:rgba(255,255,255,0.03);display:flex;align-items:center;justify-content:space-between;">
            <span>&#128260; Top Resets</span>
            <a href="<?php echo __BASE_URL__; ?>rankings/resets/" style="color:var(--mu-gold);font-size:12px;font-weight:600;">Ver m&aacute;s &rarr;</a>
        </div>
        <div style="padding:0;">
            <table class="mu-ranking-table" style="border:none;border-radius:0;">
                <tbody>
                    <?php $rank = 1; foreach($resetsData as $line):
                        $parts = explode('¦', $line);
                        if(count($parts) < 3) continue;
                        $pName = $parts[1] ?? '';
                        $pResets = $parts[3] ?? 0;
                    ?>
                    <tr>
                        <td style="width:40px;"><?php echo templateRankBadge($rank); ?></td>
                        <td><?php echo templatePlayerLink($pName); ?></td>
                        <td style="text-align:right;"><span style="font-weight:900;<?php echo $rank === 1 ? 'color:var(--mu-gold);' : 'color:#d1d5db;'; ?>"><?php echo number_format($pResets); ?></span></td>
                    </tr>
                    <?php $rank++; endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <?php if(!empty($killersData)): ?>
    <div style="background:var(--mu-bg-card);border:1px solid var(--mu-border);border-radius:var(--mu-radius-lg);overflow:hidden;">
        <div style="padding:16px 20px;font-weight:800;font-size:14px;color:#fff;border-bottom:1px solid var(--mu-border);background:rgba(255,255,255,0.03);display:flex;align-items:center;justify-content:space-between;">
            <span>&#128128; Top Asesinos</span>
            <a href="<?php echo __BASE_URL__; ?>rankings/killers/" style="color:var(--mu-gold);font-size:12px;font-weight:600;">Ver m&aacute;s &rarr;</a>
        </div>
        <div style="padding:0;">
            <table class="mu-ranking-table" style="border:none;border-radius:0;">
                <tbody>
                    <?php $rank = 1; foreach($killersData as $line):
                        $parts = explode('¦', $line);
                        if(count($parts) < 3) continue;
                        $pName = $parts[1] ?? '';
                        $pKills = $parts[3] ?? 0;
                    ?>
                    <tr>
                        <td style="width:40px;"><?php echo templateRankBadge($rank); ?></td>
                        <td><?php echo templatePlayerLink($pName); ?></td>
                        <td style="text-align:right;"><span style="font-weight:900;<?php echo $rank === 1 ? 'color:var(--mu-red);' : 'color:#d1d5db;'; ?>"><?php echo number_format($pKills); ?></span></td>
                    </tr>
                    <?php $rank++; endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Pack de Inicio Mini Banner -->
<div style="background:linear-gradient(135deg,var(--mu-bg-card),var(--mu-bg-secondary));border:1px solid var(--mu-border-gold);border-radius:var(--mu-radius-lg);padding:24px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
    <div style="font-size:40px;">&#127873;</div>
    <div style="flex:1;min-width:200px;">
        <h3 style="color:#fff;font-weight:800;font-size:18px;margin-bottom:4px;">Pack de Inicio Gratuito</h3>
        <p style="color:var(--mu-text-muted);font-size:14px;">Set +11, Arma +16 Full, 5 Resets, Buff 250% EXP. Reclama en el Flag System.</p>
    </div>
    <a href="#pack-inicio" class="mu-btn mu-btn-gold">Ver Pack &rarr;</a>
</div>
