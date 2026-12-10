# LANCER LE SITE EN LOCAL AVEC WAMP (Windows)

Version minimale : **PHP 8.0** (recommandé : 8.2 ou 8.3). Le site fonctionne à la racine d'un domaine **ou** dans un sous-dossier comme `http://localhost/Patrie-Art/`.

## 1. Vérifier / changer la version de PHP
Icône WAMP (barre des tâches) → **PHP** → **Version** → choisir 8.1 ou plus récent → attendre que l'icône redevienne verte.
(Si vous voyez l'erreur « unexpected identifier "string", expecting variable », c'est que PHP est en 8.0 ou moins avec une ancienne version du code : mettez à jour le dépôt, ce correctif est inclus.)

## 2. Apache
- Icône WAMP → **Apache** → **Modules Apache** → cocher `rewrite_module` et `headers_module`.
- Le dossier `www` doit autoriser les fichiers `.htaccess` : dans `httpd.conf` (ou `httpd-vhosts.conf`) la section de votre dossier doit contenir `AllowOverride All`. Sans cela, l'adresse d'accueil fonctionne mais les pages comme `/contact` donnent une erreur 404.

## 3. Récupérer la dernière version
Dans `C:\wamp64\www\Patrie-Art` : `git pull` sur la branche `feature/refonte-audit-initial`.

## 4. Configuration locale
1. Copier `config.example.php` en `config.php` (même dossier ; ce fichier est ignoré par Git).
2. Dans `config.php` :
   - `'env' => 'local'`, `'debug' => true` (affiche le détail des erreurs, **jamais en production**) ;
   - `'db'` : `host` = `localhost`, `user` = `root`, `pass` = `''` (réglage WAMP par défaut), `name` = `patrieart_local` ;
   - `'mail'` : `'driver' => 'log'` (aucun email réel : les messages sont écrits dans `storage\mail\`).
3. Créer la base : ouvrir phpMyAdmin (icône WAMP → phpMyAdmin) → **Nouvelle base** → `patrieart_local`, interclassement `utf8mb4_unicode_ci`.

## 4 bis. Sans configuration
Si vous ne créez pas `config.php`, le site démarre quand même en mode local, sans base de données : l'accueil et le formulaire fonctionnent, mais les demandes ne sont pas enregistrées et l'administration est indisponible.

## 5. Créer les tables et le premier compte
Ouvrir un terminal **dans** `C:\wamp64\www\Patrie-Art` et utiliser le PHP de WAMP (adapter le numéro de version) :
```
C:\wamp64\bin\php\php8.2.0\php.exe database\migrate.php
C:\wamp64\bin\php\php8.2.0\php.exe database\create-admin.php "Votre Nom" vous@exemple.com admin
```
La seconde commande affiche un mot de passe provisoire (à changer à la première connexion). Si le terminal dit `could not find driver`, activer l'extension `pdo_mysql` dans le `php.ini` du PHP **en ligne de commande** (`C:\wamp64\bin\php\php8.2.0\php.ini`), puis relancer.

## 6. Ouvrir le site
- Accueil : `http://localhost/Patrie-Art/` (la casse du nom de dossier compte pour l'adresse).
- Santé : `http://localhost/Patrie-Art/sante` doit afficher `{"statut":"ok","base":"ok"}`.
- Administration : `http://localhost/Patrie-Art/admin`.

## 7. En cas de problème
| Symptôme | Cause probable | Solution |
|---|---|---|
| Erreur 500 immédiate | `.htaccess` refusé | `AllowOverride All` (étape 2) |
| Accueil OK, `/contact` en 404 | `rewrite_module` désactivé ou `AllowOverride` insuffisant | étape 2 |
| Page blanche / « Un incident est survenu » | erreur applicative | mettre `debug` à `true` en local et lire `storage\logs\app-AAAA-MM.log` |
| `/sante` → `"base":"indisponible"` | identifiants ou base inexistante | vérifier l'étape 4 |
| Styles absents | mauvaise adresse d'accès | utiliser l'adresse de l'étape 6 |
