# Travaux pratiques PHP et MySQL

Six ateliers dans une même application PHP avec MySQL et PDO.

| Atelier | Fonctionnalités |
| --- | --- |
| CRUD | Ajouter, rechercher, modifier et supprimer des produits. |
| CAPTCHA | Code alphanumérique en session, renouvelable et vérifié avec respect de la casse. |
| Chat | Choix d’un pseudonyme, envoi par POST et actualisation des 40 derniers messages. |
| Formulaire | Inscription, erreurs par champ et récapitulatif après validation. |
| Session | Connexion par e-mail, vérification du mot de passe haché, profil privé et déconnexion. |
| Upload | JPEG, PNG, GIF, WebP et PDF jusqu’à 5 Mio, avec téléchargement, aperçu des images et suppression. |

## Démarrage avec Docker Compose

```powershell
Copy-Item .env.example .env
```

Choisissez un mot de passe local dans `.env`, lancez `docker compose up --build`, puis ouvrez [l’application](http://localhost:8000). MySQL initialise les tables au premier démarrage. Les fichiers et les données MySQL restent dans des volumes Docker. Pour arrêter l’application, utilisez `docker compose down`.

## Démarrage sans Docker

Prérequis locaux · PHP 8.2+ avec `pdo_mysql`, `mbstring`, `fileinfo` et `gd`, et MySQL 8. Créez une base `tp_php` ainsi qu’un utilisateur MySQL dédié, puis importez `schema.sql` dans cette base. Assurez-vous que le processus PHP peut écrire dans `storage/`.

```powershell
$env:DB_HOST = '127.0.0.1'
$env:DB_NAME = 'tp_php'
$env:DB_USER = 'tp'
$env:DB_PASSWORD = 'votre-mot-de-passe-local'
php -d upload_max_filesize=5M -d post_max_size=6M -S 127.0.0.1:8000 -t public
```

## Vérification des ateliers

1. Créez deux produits. Recherchez-en un, modifiez-le, puis supprimez-le après confirmation.
2. Saisissez un CAPTCHA incorrect, vérifiez que le code change, puis validez le nouveau code.
3. Ouvrez deux sessions de navigateur, choisissez deux pseudos et vérifiez l’arrivée des messages dans les deux fenêtres.
4. Testez une adresse et un mot de passe invalides, puis créez le compte.
5. Connectez-vous au compte créé. Après déconnexion, l’accès à `/membre.php` doit renvoyer vers la connexion.
6. Importez une petite image et un PDF, testez l’aperçu, le téléchargement et la suppression. Essayez un fichier dont l’extension ne correspond pas au type réel.

Le CAPTCHA illustre un défi en session. Le chat est un salon partagé entre les sessions. Les fichiers sont accessibles depuis la session qui les a importés et stockés hors du dossier public. Cette application est prévue pour une démonstration locale.
