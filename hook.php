<?php
/**
 * Hooks d'installation / désinstallation et callbacks GLPI.
 */

/**
 * Création des tables au moment de l'installation.
 */
function plugin_smsiinfra_install() {
    global $DB;

    $tables = [
        'glpi_plugin_smsiinfra_sites',
        'glpi_plugin_smsiinfra_buildings',
        'glpi_plugin_smsiinfra_rooms',
        'glpi_plugin_smsiinfra_bays',
        'glpi_plugin_smsiinfra_physicalservers',
        'glpi_plugin_smsiinfra_physicalswitches',
        'glpi_plugin_smsiinfra_physicalrouters',
        'glpi_plugin_smsiinfra_wifiterminals',
        'glpi_plugin_smsiinfra_storagedevices',
        'glpi_plugin_smsiinfra_workstations',
        'glpi_plugin_smsiinfra_peripherals',
        'glpi_plugin_smsiinfra_phones',
        'glpi_plugin_smsiinfra_physicalsecdevices',
        'glpi_plugin_smsiinfra_physicallinks',
    ];

    foreach ($tables as $t) {
        if (!$DB->tableExists($t)) {
            $query = "CREATE TABLE `$t` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `name` VARCHAR(255) NOT NULL DEFAULT '',
              `description` TEXT NULL,
              `criticality` ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
              `parent_id` INT UNSIGNED NULL,
              `site_id` INT UNSIGNED NULL,
              `glpi_items_id` INT UNSIGNED NULL,
              `glpi_itemtype` VARCHAR(100) NULL,
              `mercator_ref` VARCHAR(64) NULL,
              `source` VARCHAR(32) NOT NULL DEFAULT 'manual',
              `date_mod` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              `date_creation` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `site_id` (`site_id`),
              KEY `parent_id` (`parent_id`),
              KEY `criticality` (`criticality`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
            $DB->query($query) or die("Erreur création table $t : " . $DB->error());
        }
    }

    // Table de configuration pour la synchro Mercator
    if (!$DB->tableExists('glpi_plugin_smsiinfra_syncconfig')) {
        $DB->query("CREATE TABLE `glpi_plugin_smsiinfra_syncconfig` (
          `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
          `base_url` VARCHAR(255) NOT NULL DEFAULT '',
          `api_token` VARCHAR(255) NOT NULL DEFAULT '',
          `direction` ENUM('pull','push','both') NOT NULL DEFAULT 'both',
          `enabled` TINYINT(1) NOT NULL DEFAULT 0,
          `last_run` TIMESTAMP NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    }

    return true;
}

/**
 * Désinstallation : suppression des tables.
 */
function plugin_smsiinfra_uninstall() {
    global $DB;
    $tables = [
        'glpi_plugin_smsiinfra_sites', 'glpi_plugin_smsiinfra_buildings',
        'glpi_plugin_smsiinfra_rooms', 'glpi_plugin_smsiinfra_bays',
        'glpi_plugin_smsiinfra_physicalservers', 'glpi_plugin_smsiinfra_physicalswitches',
        'glpi_plugin_smsiinfra_physicalrouters', 'glpi_plugin_smsiinfra_wifiterminals',
        'glpi_plugin_smsiinfra_storagedevices', 'glpi_plugin_smsiinfra_workstations',
        'glpi_plugin_smsiinfra_peripherals', 'glpi_plugin_smsiinfra_phones',
        'glpi_plugin_smsiinfra_physicalsecdevices', 'glpi_plugin_smsiinfra_physicallinks',
        'glpi_plugin_smsiinfra_syncconfig',
    ];
    foreach ($tables as $t) {
        if ($DB->tableExists($t)) {
            $DB->query("DROP TABLE `$t`");
        }
    }
    return true;
}
