<?php
if(!defined('access') or !access) die();

loadModuleConfigs('rankings');

echo templateRankingTabs('resets');

// Default to resets if no subpage
if(!isset($_REQUEST['subpage']) || empty($_REQUEST['subpage'])) {
    $_REQUEST['subpage'] = 'resets';
}

$subpage = $_REQUEST['subpage'];

switch($subpage) {
    case 'resets':
    case 'grandresets':
    case 'killers':
    case 'guilds':
    case 'master':
    case 'level':
    case 'online':
    case 'votes':
    case 'gens':
        if(file_exists(__PATH_MODULES__ . 'rankings/' . $subpage . '.php')) {
            include(__PATH_MODULES__ . 'rankings/' . $subpage . '.php');
        }
        break;
    default:
        if(file_exists(__PATH_MODULES__ . 'rankings/resets.php')) {
            include(__PATH_MODULES__ . 'rankings/resets.php');
        }
        break;
}
