<?php
include('../../../inc/includes.php');
Session::checkLoginUser();

Html::header(
    'SMSI · Vue infrastructure physique',
    $_SERVER['PHP_SELF'],
    'assets',
    'PluginSmsiinfraMenu'
);

global $DB;

$counts = [];
$map = [
    'Sites'               => 'glpi_plugin_smsiinfra_sites',
    'Bâtiments'           => 'glpi_plugin_smsiinfra_buildings',
    'Salles'              => 'glpi_plugin_smsiinfra_rooms',
    'Baies'               => 'glpi_plugin_smsiinfra_bays',
    'Serveurs physiques'  => 'glpi_plugin_smsiinfra_physicalservers',
    'Commutateurs'        => 'glpi_plugin_smsiinfra_physicalswitches',
    'Routeurs'            => 'glpi_plugin_smsiinfra_physicalrouters',
    'Bornes Wi-Fi'        => 'glpi_plugin_smsiinfra_wifiterminals',
    'Stockage'            => 'glpi_plugin_smsiinfra_storagedevices',
    'Postes de travail'   => 'glpi_plugin_smsiinfra_workstations',
    'Périphériques'       => 'glpi_plugin_smsiinfra_peripherals',
    'Téléphones'          => 'glpi_plugin_smsiinfra_phones',
    'Sécurité physique'   => 'glpi_plugin_smsiinfra_physicalsecdevices',
    'Liens physiques'     => 'glpi_plugin_smsiinfra_physicallinks',
];
foreach ($map as $label => $table) {
    $res = $DB->query("SELECT COUNT(*) AS n FROM `$table`");
    $counts[$label] = $res ? (int) $DB->fetchAssoc($res)['n'] : 0;
}

echo "<div class='center'><h2>Vue infrastructure physique – SMSI</h2>";
echo "<p>Cartographie inspirée du modèle Mercator (ISO 27001 / ANSSI).</p>";
echo "<table class='tab_cadre_fixe'><tr><th>Catégorie</th><th>Nombre d'actifs</th></tr>";
foreach ($counts as $label => $n) {
    echo "<tr class='tab_bg_1'><td>$label</td><td class='right'>$n</td></tr>";
}
echo "</table></div>";

Html::footer();
