<?php
/**
 * Classe racine du menu "SMSI – Infrastructure physique" dans GLPI 12.
 * Elle est référencée dans setup.php via $PLUGIN_HOOKS['menu_toadd'].
 */
class PluginSmsiinfraMenu extends CommonGLPI {

    public static $rightname = 'config';

    public static function getTypeName($nb = 0) {
        return 'SMSI – Infrastructure physique';
    }

    public static function getMenuName() {
        return self::getTypeName();
    }

    public static function getIcon() {
        return 'ti ti-building-skyscraper';
    }

    /**
     * Construction du menu latéral.
     * GLPI 12 lit ce tableau pour afficher l'arborescence du plugin.
     */
    public static function getMenuContent() {
        $front = '/plugins/smsiinfra/front';

        $menu = [
            'title'   => self::getMenuName(),
            'page'    => "$front/dashboard.php",
            'icon'    => self::getIcon(),
            'options' => [],
            // Liste des sous-entrées = menu latéral demandé
            'links'   => [
                'search' => "$front/dashboard.php",
            ],
        ];

        // Localisations
        $menu['options']['sites']     = [
            'title' => 'Sites',          'icon' => 'ti ti-map-pin',
            'page'  => "$front/site.php",     'links' => ['add' => "$front/site.form.php"],
        ];
        $menu['options']['buildings'] = [
            'title' => 'Bâtiments',      'icon' => 'ti ti-building',
            'page'  => "$front/building.php", 'links' => ['add' => "$front/building.form.php"],
        ];
        $menu['options']['rooms']     = [
            'title' => 'Salles',         'icon' => 'ti ti-door',
            'page'  => "$front/room.php",     'links' => ['add' => "$front/room.form.php"],
        ];
        $menu['options']['bays']      = [
            'title' => 'Baies',          'icon' => 'ti ti-server',
            'page'  => "$front/bay.php",      'links' => ['add' => "$front/bay.form.php"],
        ];

        // Équipements
        $menu['options']['physicalservers']    = ['title' => 'Serveurs physiques', 'icon' => 'ti ti-device-desktop', 'page' => "$front/physicalserver.php"];
        $menu['options']['physicalswitches']   = ['title' => 'Commutateurs',       'icon' => 'ti ti-network',        'page' => "$front/physicalswitch.php"];
        $menu['options']['physicalrouters']    = ['title' => 'Routeurs',           'icon' => 'ti ti-router',         'page' => "$front/physicalrouter.php"];
        $menu['options']['wifiterminals']      = ['title' => 'Bornes Wi-Fi',       'icon' => 'ti ti-wifi',           'page' => "$front/wifiterminal.php"];
        $menu['options']['storagedevices']     = ['title' => 'Stockage',           'icon' => 'ti ti-database',       'page' => "$front/storagedevice.php"];
        $menu['options']['workstations']       = ['title' => 'Postes de travail',  'icon' => 'ti ti-device-laptop',  'page' => "$front/workstation.php"];
        $menu['options']['peripherals']        = ['title' => 'Périphériques',      'icon' => 'ti ti-printer',        'page' => "$front/peripheral.php"];
        $menu['options']['phones']             = ['title' => 'Téléphones',         'icon' => 'ti ti-phone',          'page' => "$front/phone.php"];
        $menu['options']['physicalsecdevices'] = ['title' => 'Sécurité physique',  'icon' => 'ti ti-shield-check',   'page' => "$front/physicalsecdevice.php"];

        // Interconnexions
        $menu['options']['physicallinks']      = ['title' => 'Liens physiques',    'icon' => 'ti ti-plug-connected', 'page' => "$front/physicallink.php"];

        // Outils Mercator
        $menu['options']['mercator_import']    = ['title' => 'Import Mercator',    'icon' => 'ti ti-file-import',   'page' => "$front/mercator.import.php"];
        $menu['options']['mercator_sync']      = ['title' => 'Synchro Mercator',   'icon' => 'ti ti-refresh',        'page' => "$front/mercator.sync.php"];

        return $menu;
    }
}
