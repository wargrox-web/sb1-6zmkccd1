<?php
if(!defined('access') or !access) die();

echo templateRankingTabs('grandresets');

$cacheData = LoadCacheData('rankings_gr.cache');

if(!is_array($cacheData) || count($cacheData) < 2) {
    echo '<div class="mu-alert mu-alert-info">Los rankings de Master Reset a&uacute;n no est&aacute;n disponibles. Se actualizan autom&aacute;ticamente cada minuto.</div>';
    return;
}

$data = array_slice($cacheData, 1);
?>

<div class="mu-section-header" style="margin-bottom:24px;">
    <h2>Ranking de <span class="mu-text-gold">Master Reset</span></h2>
    <p>Los guerreros con m&aacute;s Master Resets del servidor</p>
</div>

<table class="mu-ranking-table">
    <thead>
        <tr>
            <th style="width:50px;">#</th>
            <th>Jugador</th>
            <th class="hide-mobile">Clase</th>
            <th style="text-align:right;">MR</th>
            <th style="text-align:right;" class="hide-mobile">Resets</th>
        </tr>
    </thead>
    <tbody>
        <?php $rank = 1; foreach($data as $line):
            $parts = explode('¦', $line);
            if(count($parts) < 3) continue;

            $pName = $parts[1] ?? '';
            $pClass = isset($parts[2]) ? getPlayerClass($parts[2]) : '';
            $pGR = $parts[3] ?? 0;
            $pResets = $parts[4] ?? 0;
            $classColor = templateGetClassColor($pClass);
        ?>
        <tr>
            <td><?php echo templateRankBadge($rank); ?></td>
            <td><?php echo templatePlayerLink($pName); ?></td>
            <td class="hide-mobile"><span class="<?php echo $classColor; ?>"><?php echo htmlspecialchars($pClass); ?></span></td>
            <td><span style="font-weight:900;<?php echo $rank === 1 ? 'color:var(--mu-gold);' : 'color:#d1d5db;'; ?>"><?php echo number_format($pGR); ?></span></td>
            <td class="hide-mobile" style="text-align:right;"><span style="color:var(--mu-text-muted);font-size:13px;"><?php echo number_format($pResets); ?></span></td>
        </tr>
        <?php $rank++; endforeach; ?>
    </tbody>
</table>
