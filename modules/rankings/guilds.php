<?php
if(!defined('access') or !access) die();

echo templateRankingTabs('guilds');

$cacheData = LoadCacheData('rankings_guilds.cache');

if(!is_array($cacheData) || count($cacheData) < 2) {
    echo '<div class="mu-alert mu-alert-info">Los rankings de clanes a&uacute;n no est&aacute;n disponibles. Se actualizan autom&aacute;ticamente cada minuto.</div>';
    return;
}

$data = array_slice($cacheData, 1);
?>

<div class="mu-section-header" style="margin-bottom:24px;">
    <h2>Ranking de <span class="mu-text-gold">Clanes</span></h2>
    <p>Los clanes m&aacute;s poderosos del servidor</p>
</div>

<table class="mu-ranking-table">
    <thead>
        <tr>
            <th style="width:50px;">#</th>
            <th>Clan</th>
            <th class="hide-mobile">Master</th>
            <th style="text-align:right;" class="hide-mobile">Miembros</th>
            <th style="text-align:right;">Puntaje</th>
        </tr>
    </thead>
    <tbody>
        <?php $rank = 1; foreach($data as $line):
            $parts = explode('¦', $line);
            if(count($parts) < 3) continue;

            $gName = $parts[1] ?? '';
            $gMaster = $parts[2] ?? '';
            $gScore = $parts[3] ?? 0;
            $gMembers = $parts[4] ?? 0;
            $gMark = $parts[5] ?? '';
        ?>
        <tr>
            <td><?php echo templateRankBadge($rank); ?></td>
            <td>
                <div style="display:flex;align-items:center;gap:8px;">
                    <?php echo templateGuildLogo($gMark, 28); ?>
                    <?php echo templateGuildLink($gName); ?>
                </div>
            </td>
            <td class="hide-mobile"><span style="color:var(--mu-text-muted);font-size:13px;"><?php echo htmlspecialchars($gMaster); ?></span></td>
            <td class="hide-mobile" style="text-align:right;"><span style="color:var(--mu-text-muted);font-size:13px;"><?php echo number_format($gMembers); ?></span></td>
            <td><span style="font-weight:900;<?php echo $rank === 1 ? 'color:var(--mu-gold);' : 'color:#d1d5db;'; ?>"><?php echo number_format($gScore); ?></span></td>
        </tr>
        <?php $rank++; endforeach; ?>
    </tbody>
</table>
