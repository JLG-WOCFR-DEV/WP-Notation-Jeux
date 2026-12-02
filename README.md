<!-- readme-explicatif-fr -->

# Notation Jeux · Structurer une critique de jeu vidéo

Renseigner les métadonnées et notes d’un jeu et les publier avec les blocs, la mise en forme et les médias associés.

*Version documentée sur la branche `main`, révision `1333a0ae`.*

![Assistant de démarrage de Notation JLG sur une installation de démonstration.](docs/readme/01-apercu.webp)

*Assistant de démarrage de Notation JLG sur une installation de démonstration.* [Source](https://github.com/JLG-WOCFR-DEV/WP-Notation-Jeux/blob/1333a0ae0893d6c4323611102311ee560f55353c/plugin-notation-jeux_V4/plugin-notation-jeux.php)

## L’idée centrale

Le formulaire écrit des données structurées. La couche d’affichage peut les réutiliser dans plusieurs présentations, et les fournisseurs vidéo sont intégrés via une interface commune.

## Suivre le code

- [`plugin-notation-jeux_V4/plugin-notation-jeux.php`](https://github.com/JLG-WOCFR-DEV/WP-Notation-Jeux/blob/1333a0ae0893d6c4323611102311ee560f55353c/plugin-notation-jeux_V4/plugin-notation-jeux.php)
- [`plugin-notation-jeux_V4/includes/Utils/FormRenderer.php`](https://github.com/JLG-WOCFR-DEV/WP-Notation-Jeux/blob/1333a0ae0893d6c4323611102311ee560f55353c/plugin-notation-jeux_V4/includes/Utils/FormRenderer.php)
- [`plugin-notation-jeux_V4/includes/Blocks.php`](https://github.com/JLG-WOCFR-DEV/WP-Notation-Jeux/blob/1333a0ae0893d6c4323611102311ee560f55353c/plugin-notation-jeux_V4/includes/Blocks.php)
- [`plugin-notation-jeux_V4/includes/CLI/ExportRatingsCommand.php`](https://github.com/JLG-WOCFR-DEV/WP-Notation-Jeux/blob/1333a0ae0893d6c4323611102311ee560f55353c/plugin-notation-jeux_V4/includes/CLI/ExportRatingsCommand.php)

## Stack technique

WordPress, PHP, blocs, CSS et JavaScript, avec export WP-CLI.

## Essayer

L’extension nécessite WordPress 6.3 ou ultérieur et PHP 7.4 ou ultérieur. Elle a été testée jusqu’à WordPress 7.1.

Sur une fiche fictive, ajouter les notes et métadonnées puis comparer leur affichage et l’export. Vérifier la lisibilité lorsque certaines données manquent.

Installer ou copier le dossier du plugin sur un site WordPress de test, puis activer l’extension dans l’administration.

## Pour aller plus loin

- [Guide d’origine](README-GUIDE.md)
- [Tutoriel Nodevember de yapitw, modèle éditorial](https://github.com/yapitw/nodevember/blob/main/2026/day02-furniture-v3-corner/tutorial/README.md)
