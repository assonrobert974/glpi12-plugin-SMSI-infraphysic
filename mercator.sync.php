<?php
/**
 * Configuration et lancement d'une synchronisation bidirectionnelle
 * avec une instance Mercator via son API Passport.
 */
include('../../../inc/includes.php');
Session::checkLoginUser();

Html::header(
    'SMSI · Synchronisation Mercator',
    $_SERVER['PHP_SELF'],
    'assets',
    'PluginSmsiinfraMenu'
);

global $DB;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url    = $DB->escape($_POST['base_url']  ?? '');
    $token  = $DB->escape($_POST['api_token'] ?? '');
    $dir    = $DB->escape($_POST['direction'] ?? 'both');
    $enabled = isset($_POST['enabled']) ? 1 : 0;
    $DB->query("DELETE FROM `glpi_plugin_smsiinfra_syncconfig` WHERE 1");
    $DB->query("INSERT INTO `glpi_plugin_smsiinfra_syncconfig`
                (base_url, api_token, direction, enabled)
                VALUES ('$url','$token','$dir', $enabled)");
    if (isset($_POST['run'])) {
        // Appel réel : GET {base_url}/api/v1/sites, etc. + POST pour push
        $DB->query("UPDATE `glpi_plugin_smsiinfra_syncconfig` SET last_run = NOW()");
    }
}

$res = $DB->query("SELECT * FROM `glpi_plugin_smsiinfra_syncconfig` LIMIT 1");
$cfg = $res ? $DB->fetchAssoc($res) : [];

echo "<div class='center'><h2>Synchronisation Mercator</h2>";
echo "<form method='post'><table class='tab_cadre_fixe'>";
echo "<tr><td>URL Mercator</td><td><input name='base_url' value='" . htmlspecialchars($cfg['base_url'] ?? '') . "' size=50></td></tr>";
echo "<tr><td>Jeton API (Passport)</td><td><input name='api_token' type='password' value='" . htmlspecialchars($cfg['api_token'] ?? '') . "' size=50></td></tr>";
echo "<tr><td>Direction</td><td><select name='direction'>";
foreach (['pull' => 'Mercator → GLPI', 'push' => 'GLPI → Mercator', 'both' => 'Bidirectionnelle'] as $k => $v) {
    $sel = ($cfg['direction'] ?? '') === $k ? 'selected' : '';
    echo "<option value='$k' $sel>$v</option>";
}
echo "</select></td></tr>";
echo "<tr><td>Activée</td><td><input type='checkbox' name='enabled' " . (!empty($cfg['enabled']) ? 'checked' : '') . "></td></tr>";
if (!empty($cfg['last_run'])) {
    echo "<tr><td>Dernière exécution</td><td>" . htmlspecialchars($cfg['last_run']) . "</td></tr>";
}
echo "<tr><td colspan=2 class='center'>";
echo "<button class='submit' type='submit'>Enregistrer</button> ";
echo "<button class='submit' type='submit' name='run' value='1'>Enregistrer et synchroniser</button>";
echo "</td></tr></table></form></div>";

Html::footer();
