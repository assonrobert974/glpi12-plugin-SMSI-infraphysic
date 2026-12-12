<?php
/**
 * Plugin GLPI 12 — SMSI Infrastructure Physique
 * Ajoute un menu latéral dédié à la vue "Infrastructure physique" d'un SMSI
 * en s'inspirant du modèle de données de Mercator (sourcentis/mercator).
 */

define('PLUGIN_SMSIINFRA_VERSION', '1.0.0');
define('PLUGIN_SMSIINFRA_MIN_GLPI', '12.0.0');
define('PLUGIN_SMSIINFRA_MAX_GLPI', '12.9.99');

/**
 * Initialisation du plugin (appelée par GLPI à chaque requête).
 */
function plugin_init_smsiinfra() {
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['smsiinfra'] = true;

    // Déclare les classes du plugin qui apparaîtront dans le menu principal
    $PLUGIN_HOOKS['menu_toadd']['smsiinfra'] = [
        'assets' => 'PluginSmsiinfraMenu',
    ];

    // Assets (CSS / JS) injectés pour l'esthétique du menu latéral
    if (Session::getLoginUserID()) {
        $PLUGIN_HOOKS['add_css']['smsiinfra']         = ['css/smsiinfra.css'];
        $PLUGIN_HOOKS['add_javascript']['smsiinfra']  = ['js/smsiinfra.js'];
    }

    // Enregistrement des classes gérant les objets de la vue physique
    Plugin::registerClass('PluginSmsiinfraSite');
    Plugin::registerClass('PluginSmsiinfraBuilding');
    Plugin::registerClass('PluginSmsiinfraRoom');
    Plugin::registerClass('PluginSmsiinfraBay');
    Plugin::registerClass('PluginSmsiinfraPhysicalServer');
    Plugin::registerClass('PluginSmsiinfraPhysicalSwitch');
    Plugin::registerClass('PluginSmsiinfraPhysicalRouter');
    Plugin::registerClass('PluginSmsiinfraWifiTerminal');
    Plugin::registerClass('PluginSmsiinfraStorageDevice');
    Plugin::registerClass('PluginSmsiinfraWorkstation');
    Plugin::registerClass('PluginSmsiinfraPeripheral');
    Plugin::registerClass('PluginSmsiinfraPhone');
    Plugin::registerClass('PluginSmsiinfraPhysicalSecDevice');
    Plugin::registerClass('PluginSmsiinfraPhysicalLink');
}

/**
 * Métadonnées requises par GLPI.
 */
function plugin_version_smsiinfra() {
    return [
        'name'           => 'SMSI – Infrastructure physique (Mercator)',
        'version'        => PLUGIN_SMSIINFRA_VERSION,
        'author'         => 'Prototype E1',
        'license'        => 'GPL-3.0',
        'homepage'       => 'https://github.com/sourcentis/mercator',
        'requirements'   => [
            'glpi' => [
                'min' => PLUGIN_SMSIINFRA_MIN_GLPI,
                'max' => PLUGIN_SMSIINFRA_MAX_GLPI,
            ],
        ],
    ];
}

function plugin_smsiinfra_check_prerequisites() {
    return true;
}

function plugin_smsiinfra_check_config($verbose = false) {
    return true;
}
