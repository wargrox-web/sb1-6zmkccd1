<?php
if(!defined('access') or !access) die('This file cannot be accessed directly.');

/**
 * Build navigation bar from navbar.json config
 */
function templateBuildNavbar() {
    $navbar = loadConfig('navbar');
    if(!is_array($navbar)) return '';

    $html = '<nav class="mu-nav" id="mainNav">';
    foreach($navbar as $item) {
        $active = (isset($_REQUEST['page']) && $_REQUEST['page'] == $item['module']) ? ' mu-nav-active' : '';
        $html .= '<a href="' . __BASE_URL__ . $item['link'] . '" class="mu-nav-link' . $active . '">' . htmlspecialchars($item['phrase']) . '</a>';
    }
    $html .= '</nav>';
    return $html;
}

/**
 * Render language selector dropdown
 */
function templateLanguageSelector() {
    $languages = glob(__PATH_LANGUAGES__ . '*/language.php');
    if(count($languages) < 2) return '';

    $html = '<div class="mu-lang-selector">';
    $html .= '<select onchange="window.location.href=\'' . __BASE_URL__ . 'language/switch/\'+this.value">';
    foreach($languages as $langFile) {
        $langCode = basename(dirname($langFile));
        $selected = ($langCode == config('language_active')) ? ' selected' : '';
        $html .= '<option value="' . $langCode . '"' . $selected . '>' . strtoupper($langCode) . '</option>';
    }
    $html .= '</select></div>';
    return $html;
}

/**
 * Get character class color CSS class
 */
function templateGetClassColor($className) {
    $colors = array(
        'Dark Knight' => 'mu-class-dk',
        'Blade Knight' => 'mu-class-dk',
        'Blade Master' => 'mu-class-dk',
        'Dark Wizard' => 'mu-class-dw',
        'Soul Master' => 'mu-class-dw',
        'Grand Master' => 'mu-class-dw',
        'Elf' => 'mu-class-elf',
        'High Elf' => 'mu-class-elf',
        'Muse Elf' => 'mu-class-elf',
        'Dark Lord' => 'mu-class-dl',
        'Lord Emperor' => 'mu-class-dl',
        'Summoner' => 'mu-class-sum',
        'Bloody Summoner' => 'mu-class-sum',
        'Dimension Master' => 'mu-class-sum',
        'Rage Fighter' => 'mu-class-rf',
        'Fist Master' => 'mu-class-rf',
        'Magic Gladiator' => 'mu-class-mg',
        'Duel Master' => 'mu-class-mg',
    );
    return isset($colors[$className]) ? $colors[$className] : 'mu-class-default';
}

/**
 * Render ranking position badge (crown for top 3)
 */
function templateRankBadge($position) {
    if($position == 1) return '<span class="mu-rank mu-rank-1">&#128081;</span>';
    if($position == 2) return '<span class="mu-rank mu-rank-2">&#128081;</span>';
    if($position == 3) return '<span class="mu-rank mu-rank-3">&#128081;</span>';
    return '<span class="mu-rank">#' . $position . '</span>';
}

/**
 * Render guild logo from binary data
 */
function templateGuildLogo($binaryData, $size = 40) {
    if(empty($binaryData)) return '<div class="mu-guild-logo-placeholder" style="width:' . $size . 'px;height:' . $size . 'px;"></div>';
    return returnGuildLogo($binaryData, $size);
}

/**
 * Format large numbers (e.g., 125000 -> 125K)
 */
function templateFormatNumber($num) {
    if($num >= 1000000) return round($num / 1000000, 1) . 'M';
    if($num >= 1000) return round($num / 1000, 1) . 'K';
    return number_format($num);
}

/**
 * Render player profile link
 */
function templatePlayerLink($name) {
    return '<a href="' . __BASE_URL__ . 'profile/player/req/' . urlencode($name) . '/" class="mu-player-link">' . htmlspecialchars($name) . '</a>';
}

/**
 * Render guild profile link
 */
function templateGuildLink($name) {
    return '<a href="' . __BASE_URL__ . 'profile/guild/req/' . urlencode($name) . '/" class="mu-guild-link">' . htmlspecialchars($name) . '</a>';
}

/**
 * Build ranking tabs navigation
 */
function templateRankingTabs($active = 'resets') {
    $tabs = array(
        'resets' => array('label' => 'Resets', 'icon' => '&#128260;'),
        'grandresets' => array('label' => 'Master Reset', 'icon' => '&#128081;'),
        'guilds' => array('label' => 'Clanes', 'icon' => '&#128101;'),
        'killers' => array('label' => 'Asesinos', 'icon' => '&#128128;'),
    );

    $html = '<div class="mu-ranking-tabs">';
    foreach($tabs as $key => $tab) {
        $activeClass = ($active == $key) ? ' mu-tab-active' : '';
        $html .= '<a href="' . __BASE_URL__ . 'rankings/' . $key . '/" class="mu-tab' . $activeClass . '">';
        $html .= $tab['icon'] . ' ' . $tab['label'];
        $html .= '</a>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Render Castle Siege sidebar widget
 */
function templateCastleSiegeWidget() {
    $csConfig = loadConfig('castlesiege');
    if(!is_array($csConfig)) return '';

    $csCache = LoadCacheData('castle_siege.cache');
    $ownerGuild = '';
    if(is_array($csCache)) {
        foreach($csCache as $line) {
            $parts = explode('¦', $line);
            if(isset($parts[0]) && $parts[0] == 'OWNER') {
                $ownerGuild = $parts[1] ?? '';
            }
        }
    }

    $html = '<div class="mu-sidebar-widget">';
    $html .= '<div class="mu-sidebar-widget-header">&#127983; Castle Siege</div>';
    $html .= '<div class="mu-sidebar-widget-body">';

    if(!empty($ownerGuild)) {
        $html .= '<div style="text-align:center;margin-bottom:12px;">';
        $html .= '<div style="font-size:28px;margin-bottom:4px;">&#128081;</div>';
        $html .= '<div style="color:var(--mu-gold);font-weight:800;font-size:16px;">' . htmlspecialchars($ownerGuild) . '</div>';
        $html .= '<div style="color:var(--mu-text-muted);font-size:12px;">Clan Due&ntilde;o del Castillo</div>';
        $html .= '</div>';
    }

    $html .= '<div style="display:flex;flex-direction:column;gap:8px;">';
    if(isset($csConfig['start_day'])) {
        $html .= '<div style="display:flex;justify-content:space-between;font-size:13px;">';
        $html .= '<span style="color:var(--mu-text-muted);">D&iacute;a</span>';
        $html .= '<span style="color:#fff;font-weight:600;">' . htmlspecialchars($csConfig['start_day']) . '</span>';
        $html .= '</div>';
    }
    if(isset($csConfig['start_hour'])) {
        $html .= '<div style="display:flex;justify-content:space-between;font-size:13px;">';
        $html .= '<span style="color:var(--mu-text-muted);">Hora</span>';
        $html .= '<span style="color:#fff;font-weight:600;">' . htmlspecialchars($csConfig['start_hour']) . '</span>';
        $html .= '</div>';
    }
    $html .= '</div>';

    $html .= '<a href="' . __BASE_URL__ . 'castlesiege/" style="display:block;margin-top:12px;text-align:center;color:var(--mu-gold);font-size:13px;font-weight:600;">Ver detalles &rarr;</a>';
    $html .= '</div></div>';

    return $html;
}

/**
 * Get online count with multiplier
 */
function templateGetOnlineCount($multiplier = 2) {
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
    return $onlineCount * $multiplier;
}
