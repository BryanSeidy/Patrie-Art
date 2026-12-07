# CONFIGURATION SERVEUR HOSTINGER (guide pas à pas)

À faire **par le porteur du projet**, dans hPanel. Rien de ce qui suit ne se fait dans Git ni dans le chat : les mots de passe ne doivent jamais être envoyés par message.

Constats Hostinger (lus via l'API, 6 déc. 2026) : site `patrieart.com`, compte `u373513826`, dossier public `/home/u373513826/domains/patrieart.com/public_html`. Deux bases MySQL existent déjà (héritage de l'ancien site WordPress) : elles ne sont **pas** touchées.

## 1. Mot de passe de `site@patrieart.com`
1. Ouvrir la messagerie (webmail Hostinger) avec `site@patrieart.com` et le mot de passe temporaire reçu.
2. Changer le mot de passe pour un mot de passe long et unique (gestionnaire de mots de passe recommandé).
3. Le noter pour l'étape 4 ; ne le partager par aucun message.
Paramètres SMTP : serveur `smtp.hostinger.com`, port **465**, chiffrement **SSL** (alternative : 587 + TLS), identifiant = adresse complète.

## 2. PHP
hPanel → Sites web → patrieart.com → PHP → **choisir PHP 8.2 ou 8.3**. Vérifier que les extensions `pdo_mysql`, `mbstring`, `fileinfo`, `gd` (ou `imagick`) sont actives.

## 3. Base de données du nouveau site
hPanel → Bases de données → **créer une nouvelle base** (nom et utilisateur au choix) avec un mot de passe fort. Ne pas réutiliser les deux bases existantes sans avoir fait une sauvegarde et validé ensemble leur contenu.

## 4. Fichier de configuration **hors du site public**
Dans le Gestionnaire de fichiers, créer le dossier :
`/home/u373513826/domains/patrieart.com/patrieart-config/` (à côté de `public_html`, donc inaccessible depuis Internet), puis y créer `config.php` à partir de `config.example.php` du dépôt, en renseignant :
- `db` : hôte `127.0.0.1` (ou `localhost`), nom, utilisateur, mot de passe de l'étape 3 ;
- `mail.pass` : le mot de passe de `site@` de l'étape 1 ;
- `app.url` : `https://patrieart.com`, `app.env` : `production`, `app.debug` : `false` ;
- laisser les destinataires tels que proposés (voir `SITEMAP.md`).
Permissions du fichier : 640 ou 600.

## 5. Premier déploiement (plus tard, sur validation explicite)
Rien n'est mis en ligne tant que vous ne l'avez pas demandé. Procédure prévue : sauvegarde complète des fichiers et des bases → déploiement de la branche validée → `php database/migrate.php` → création du premier compte admin (`php database/create-admin.php "Nom" email`) → test d'envoi → bascule.

## 6. Test d'envoi après déploiement
Envoyer une demande de test depuis `/contact` : l'email doit arriver dans la boîte destinataire **et** l'accusé de réception à l'expéditeur. En cas d'échec, le site l'affiche et la demande apparaît en « Notification échouée » dans l'administration.

## 7. Après la mission
Révoquer le jeton GitHub fourni, supprimer le fichier `identifiants-email-temporaires.txt`, vérifier que chaque responsable a changé son mot de passe.
