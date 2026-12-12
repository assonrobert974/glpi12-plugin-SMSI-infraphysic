<?php
/**
 * Objet GLPI générique représentant un actif de la vue physique.
 * Les sous-classes (Site, Building, Room, Bay, PhysicalServer, ...)
 * en héritent et surchargent $table / $type_label.
 */
abstract class PluginSmsiinfraCommon extends CommonDBTM {

    public static $rightname = 'config';

    /** Champs indexables (vue "Rechercher"). */
    public function rawSearchOptions() {
        $tab = [];
        $tab[] = ['id' => 'common', 'name' => static::getTypeName()];
        $tab[] = ['id' => '1', 'table' => $this->getTable(), 'field' => 'name',
                  'name' => 'Nom', 'datatype' => 'itemlink', 'massiveaction' => false];
        $tab[] = ['id' => '2', 'table' => $this->getTable(), 'field' => 'description',
                  'name' => 'Description', 'datatype' => 'text'];
        $tab[] = ['id' => '3', 'table' => $this->getTable(), 'field' => 'criticality',
                  'name' => 'Criticité'];
        $tab[] = ['id' => '4', 'table' => $this->getTable(), 'field' => 'glpi_items_id',
                  'name' => 'Actif GLPI lié'];
        $tab[] = ['id' => '5', 'table' => $this->getTable(), 'field' => 'glpi_itemtype',
                  'name' => 'Type d\'actif GLPI'];
        $tab[] = ['id' => '6', 'table' => $this->getTable(), 'field' => 'source',
                  'name' => 'Source'];
        $tab[] = ['id' => '7', 'table' => $this->getTable(), 'field' => 'date_mod',
                  'name' => 'Dernière modification', 'datatype' => 'datetime'];
        return $tab;
    }

    /** Affichage du formulaire. */
    public function showForm($ID, array $options = []) {
        $this->initForm($ID, $options);
        $this->showFormHeader($options);

        echo "<tr><td>Nom</td><td>";
        echo Html::input('name', ['value' => $this->fields['name']]);
        echo "</td><td>Criticité</td><td>";
        Dropdown::showFromArray('criticality', [
            'low' => 'Faible', 'medium' => 'Moyenne',
            'high' => 'Élevée', 'critical' => 'Critique',
        ], ['value' => $this->fields['criticality'] ?? 'medium']);
        echo "</td></tr>";

        echo "<tr><td>Description</td><td colspan='3'>";
        echo "<textarea name='description' rows='3' cols='80'>" .
             htmlspecialchars($this->fields['description'] ?? '') . "</textarea>";
        echo "</td></tr>";

        echo "<tr><td>Actif GLPI lié (ID)</td><td>";
        echo Html::input('glpi_items_id', ['value' => $this->fields['glpi_items_id'] ?? '']);
        echo "</td><td>Type GLPI</td><td>";
        echo Html::input('glpi_itemtype', ['value' => $this->fields['glpi_itemtype'] ?? '',
                                            'placeholder' => 'Computer, NetworkEquipment…']);
        echo "</td></tr>";

        $this->showFormButtons($options);
        return true;
    }
}

// --- Sous-classes : une table GLPI par type Mercator physique ---

class PluginSmsiinfraSite             extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Sites'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_sites'; } }
class PluginSmsiinfraBuilding         extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Bâtiments'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_buildings'; } }
class PluginSmsiinfraRoom             extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Salles'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_rooms'; } }
class PluginSmsiinfraBay              extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Baies'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_bays'; } }
class PluginSmsiinfraPhysicalServer   extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Serveurs physiques'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_physicalservers'; } }
class PluginSmsiinfraPhysicalSwitch   extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Commutateurs'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_physicalswitches'; } }
class PluginSmsiinfraPhysicalRouter   extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Routeurs'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_physicalrouters'; } }
class PluginSmsiinfraWifiTerminal     extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Bornes Wi-Fi'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_wifiterminals'; } }
class PluginSmsiinfraStorageDevice    extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Stockage'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_storagedevices'; } }
class PluginSmsiinfraWorkstation      extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Postes de travail'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_workstations'; } }
class PluginSmsiinfraPeripheral       extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Périphériques'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_peripherals'; } }
class PluginSmsiinfraPhone            extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Téléphones'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_phones'; } }
class PluginSmsiinfraPhysicalSecDevice extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Sécurité physique'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_physicalsecdevices'; } }
class PluginSmsiinfraPhysicalLink     extends PluginSmsiinfraCommon { public static function getTypeName($nb = 0) { return 'Liens physiques'; } public static function getTable($classname = null) { return 'glpi_plugin_smsiinfra_physicallinks'; } }
