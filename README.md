# SecureAuth SQLite

Application Laravel 12 de démonstration pour connexion, TOTP local (RFC 6238), codes de secours à usage unique et journal des événements. Fonctionne sur Windows, Linux et macOS : le code PHP est commun aux systèmes ; seuls les scripts de démarrage diffèrent.

## Prérequis

- PHP 8.2+ avec `pdo_sqlite`, `sqlite3`, `openssl`, `mbstring` et `fileinfo` activés.
- Composer 2+.
- Node.js LTS avec npm.

## Windows

1. Installer PHP (8.2+), Composer et Node.js, puis vérifier que `php`, `composer` et `npm` sont accessibles dans PowerShell (`php -v`, `composer -V`, `npm -v`). Activer les extensions SQLite requises dans `php.ini` si besoin.
2. Extraire le ZIP, ouvrir PowerShell dans le dossier du projet et exécuter :

```powershell
Double-cliquer sur `installer-windows.bat` (ou lancer `setup-windows.ps1` dans PowerShell). Une fois l’installation terminée, double-cliquer sur `lancer-windows.bat` pour démarrer l’application.
```

3. Ouvrir `http://127.0.0.1:8000`. Pour arrêter le serveur, faire `Ctrl+C` dans PowerShell.

L’installateur vérifie les prérequis, installe les dépendances Composer/npm, crée `.env` et la base SQLite, applique les migrations et compile les ressources. Il ne remplace pas une clé `APP_KEY` existante. `winget` n’est pas requis et les outils système doivent être installés séparément.

## Linux / macOS

Installer les prérequis ci-dessus, puis, depuis le dossier du projet :

```bash
chmod +x setup.sh
./setup.sh
php artisan serve
```

Puis ouvrir `http://127.0.0.1:8000`.

## Données et sécurité

La base locale est `database/database.sqlite`. Ne la supprimez pas si vous souhaitez conserver les comptes. Le secret TOTP est conservé côté serveur ; le QR de configuration est présenté lors de l’activation et les codes TOTP ne sont jamais stockés. Huit codes de secours sont enregistrés sous forme de hash et consommés un par un. Si le dernier est utilisé, l’utilisateur doit se réauthentifier, générer huit nouveaux codes, et les enregistrer avant que la session soit ouverte. La régénération manuelle exige également le mot de passe.

Les nouveaux codes ne sont affichés qu’une fois : les conserver dans un emplacement sûr. Le projet utilise le serveur PHP de développement : il est destiné au développement local, pas à une exposition directe sur Internet ni à la production.
