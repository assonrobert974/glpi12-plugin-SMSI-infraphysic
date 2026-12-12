<?php
/**
 * Import ponctuel d'un export Mercator (JSON) dans les tables du plugin.
 * Fichier simple pour le prototype — en production ajouter une
 * validation stricte du schéma JSON.
 */
include('../../../inc/includes.php');
Session::checkLoginUser();

Html::header(
    'SMSI · Import Mercator',
    $_SERVER['PHP_SELF'],
    'assets',
    'PluginSmsiinfraMenu'
);

global $DB;
$message = '';

if (isset($_FILES['mercator_json']) && $_FILES['mercator_json']['error'] === UPLOAD_ERR_OK) {
    $data = json_decode(file_get_contents($_FILES['mercator_json']['tmp_name']), true);
    $inserted = 0;
    $map = [
        'sites'               => 'glpi_plugin_smsiinfra_sites',
        'buildings'           => 'glpi_plugin_smsiinfra_buildings',
        'rooms'               => 'glpi_plugin_smsiinfra_rooms',
        'bays'                => 'glpi_plugin_smsiinfra_bays',
        'physical-servers'    => 'glpi_plugin_smsiinfra_physicalservers',
        'physical-switches'   => 'glpi_plugin_smsiinfra_physicalswitches',
        'physical-routers'    => 'glpi_plugin_smsiinfra_physicalrouters',
        'wifi-terminals'      => 'glpi_plugin_smsiinfra_wifiterminals',
        'storage-devices'     => 'glpi_plugin_smsiinfra_storagedevices',
        'workstations'        => 'glpi_plugin_smsiinfra_workstations',
        'peripherals'         => 'glpi_plugin_smsiinfra_peripherals',
        'phones'              => 'glpi_plugin_smsiinfra_phones',
        'physical-sec-devices' => 'glpi_plugin_smsiinfra_physicalsecdevices',
        'physical-links'      => 'glpi_plugin_smsiinfra_physicallinks',
    ];
    foreach ($map as $key => $table) {
        if (empty($data[$key]) || !is_array($data[$key])) continue;
        foreach ($data[$key] as $item) {
            $name = $DB->escape($item['name'] ?? 'sans nom');
            $desc = $DB->escape($item['description'] ?? '');
            $crit = $DB->escape($item['criticality'] ?? 'medium');
            $ref  = $DB->escape((string) ($item['id'] ?? ''));
            $DB->query("INSERT INTO `$table` (name, description, criticality, mercator_ref, source)
                        VALUES ('$name','$desc','$crit','$ref','mercator-import')");
            $inserted++;
        }
    }
    $message = "$inserted actifs importés depuis Mercator.";
}

echo "<div class='center'><h2>Import Mercator (JSON)</h2>";
if ($message) echo "<div class='tab_bg_1'><p>$message</p></div>";
echo "<form method='post' enctype='multipart/form-data'>";
echo "  <input type='file' name='mercator_json' accept='application/json' required>";
echo "  <button type='submit' class='submit'>Importer</button>";
echo "</form></div>";

Html::footer();
