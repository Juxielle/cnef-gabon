# Traduction locale du CNEF

Le français reste la langue de saisie. Lors de l’affichage en anglais, Laravel consulte d’abord les traductions de `lang/en/content.php` et `lang/en/site.php`. Le modèle local traduit les textes inconnus en une seule requête par page. Le cache fichier conserve les résultats pendant 90 jours. Modifier le texte français donne une nouvelle clé de cache. Les données originales restent en base.

Pour corriger une traduction automatique, ajouter dans `lang/en/content.php` le texte français complet et son équivalent anglais. Les traductions du catalogue ont toujours priorité sur le cache. Pour conserver un nom propre, ajouter ce nom à `_unchanged` dans `lang/en/site.php` ou placer `translate="no"` sur le conteneur du texte dans Blade.

## Installer sur un autre serveur

Exécuter depuis la racine du projet avec Python 3.13 et pip, avant de mettre la configuration Laravel en cache.

```sh
python scripts/translate.py --install
php artisan config:clear
```

L’installation télécharge le modèle Argos français-anglais 1.9 et les bibliothèques dans `storage/app/private/translation`, hors Git. Le compte du serveur web doit pouvoir lire ce dossier, lancer Python avec `proc_open` et écrire dans le cache fichier Laravel. Au besoin, définir `TRANSLATION_PYTHON` dans `.env` avec le chemin absolu de Python. Pour désactiver le modèle, définir `TRANSLATION_ENABLED=false`.

Après installation, les traductions se font hors ligne. La première consultation d’un texte inédit peut prendre plus de temps. En cas de panne, la page conserve le texte français et les traductions disponibles. Les scripts, les fichiers joints, les champs de saisie et les éléments marqués `translate="no"` sont exclus. Les libellés de graphiques sont rendus en HTML avant d’être lus par JavaScript.

## Modèle

Modèle français-anglais [Argos Translate 1.9](https://argos-net.com/v1/translate-fr_en-1_9.argosmodel) dérivé d’OPUS-MT, de Jörg Tiedemann et Santhosh Thottingal, *OPUS-MT — Building open translation services for the World* (EAMT, 2020). Le modèle OPUS original est sous licence [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/).
