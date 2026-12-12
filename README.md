# Plugin GLPI 12 – SMSI Infrastructure Physique

Ce plugin ajoute un **menu latéral** dédié à la **vue "Infrastructure physique"**
d'un **SMSI** dans **GLPI 12**, en reprenant la structure de données de
[Mercator](https://github.com/sourcentis/mercator) (OW2 / ANSSI).

## Entrées du menu
Localisations → Sites, Bâtiments, Salles, Baies.
Équipements → Serveurs physiques, Commutateurs, Routeurs, Bornes Wi-Fi,
Stockage, Postes de travail, Périphériques, Téléphones, Sécurité physique.
Interconnexions → Liens physiques.
Outils → Import Mercator (JSON), Synchronisation Mercator (API).

## Installation (GLPI 12)
1. Copier le dossier `smsiinfra/` dans `GLPI/plugins/`.
2. Se connecter en administrateur → **Configuration → Plugins**.
3. Cliquer **Installer** puis **Activer** sur « SMSI – Infrastructure
   physique (Mercator) ».
4. Le menu « SMSI – Infrastructure physique » apparaît dans l'en-tête
   « Parc » avec le sous-menu latéral complet.

## Intégration avec les actifs GLPI
Chaque fiche contient un champ `glpi_items_id` + `glpi_itemtype` afin de
relier un élément physique (serveur, baie, salle, …) à un actif GLPI
existant (Computer, NetworkEquipment, Rack, Location…).

## Intégration Mercator
* **Import ponctuel** : `front/mercator.import.php` — téléverser un JSON
  Mercator (`sites`, `buildings`, …).
* **Synchronisation bidirectionnelle** : `front/mercator.sync.php` —
  configuration `base_url` + `api_token` Passport + direction
  (`pull`/`push`/`both`).

## Pré-requis
* GLPI ≥ 12.0.0
* PHP ≥ 8.1, MySQL / MariaDB

## Licence
GPL-3.0 (identique à Mercator).
