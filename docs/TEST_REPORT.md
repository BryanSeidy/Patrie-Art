# RAPPORT DE TESTS (en cours)

Environnement : PHP 8.3.6 CLI, MariaDB 10.11, serveur PHP intégré. Pas Hostinger : le comportement sur l'hébergement réel reste à vérifier.

## Fait (6 déc. 2026)
| Test | Résultat |
|---|---|
| `php -l` sur tous les fichiers du socle | OK |
| `php tests/run.php` (config, routeur, validation, échappement, IP) | OK |
| Migration `001_init.sql` sur base vide, 21 tables, rejouable | OK |
| Routes `/`, `/contact`, `/contact/merci`, `/sante` | 200 |
| URL inconnue → 404 ; dossiers privés (`/app/...`) → 403 (routeur de test, pas `.htaccess`) | OK |
| Formulaire valide → 303 vers `/contact/merci`, enregistrement en base, email à `partenariats@` pour le type partenariat, accusé de réception | OK (envoi en mode journal, pas de vrai SMTP) |
| Jeton CSRF invalide | 419 |
| Champs invalides / type forgé / consentement manquant | 422 avec messages par champ |
| Injection d'en-tête dans l'email | refusée |
| Champ piège (honeypot) | ignoré sans traitement |
| Limite de débit (5 par heure) | 429 à partir du 6e essai |
| Échec SMTP (serveur injoignable) | 502, message « rien n'a été envoyé », saisie conservée, statut `mail_failed` en base |
| Base indisponible | site utilisable, erreurs journalisées, `/sante` indique `indisponible` |

## Administration (6 déc. 2026)
| Test | Résultat |
|---|---|
| `/admin` sans session | redirigé vers la connexion |
| Mauvais mot de passe / compte inconnu | même message (401), pas de fuite d'existence du compte |
| CSRF absent à la connexion | 419 |
| Première connexion : changement obligatoire, accès bloqué tant qu'il n'est pas fait | OK |
| Mot de passe < 12 caractères | refusé avec message |
| Liste et détail des demandes ; XSS dans nom/objet/message | échappé (aucune balise exécutable) |
| Mise à jour du statut avec CSRF / sans CSRF / statut forgé / responsable inexistant | OK / 419 / ignoré / ignoré |
| Déconnexion par GET | 405 ; par POST avec CSRF : OK |
| Rôles : contributeur sur `/admin/demandes` | 403 |
| Verrouillage après 5 échecs (15 min) | 429, y compris avec le bon mot de passe ; levé après la fenêtre |
| Journal d'audit | connexions, échecs, changements, mises à jour ; aucun mot de passe enregistré |
**Défaut trouvé et corrigé pendant les tests :** le verrouillage ne se déclenchait pas à cause d'un décalage de fuseau horaire PHP/MySQL (comparaison désormais faite par la base).

## Compatibilité PHP et sous-dossier (10 déc. 2026)
| Test | Résultat |
|---|---|
| Analyse syntaxique PHP-Parser ciblant PHP 8.0 sur les 40 fichiers du socle | OK après correction (l'erreur signalée sur WAMP, `readonly` en ligne 9 de `Request.php`, est reproduite à l'identique avant correction) |
| Même analyse ciblant PHP 8.1 | OK |
| Site servi à la racine et dans un sous-dossier `/Patrie-Art/` (accueil, contact, connexion admin) : 18 liens et ressources chacun | aucun lien cassé |
| Formulaire et redirections en sous-dossier | OK |
| `php tests/run.php` (17 vérifications dont préfixe de sous-dossier) | OK |
Limite : le code n'a pas été **exécuté** sur un vrai PHP 8.0 (seule l'analyse syntaxique cible 8.0 ; l'exécution a lieu sous PHP 8.3).

## Médiathèque (14 déc. 2026)
| Test | Résultat |
|---|---|
| `php tests/media_integration.php` (15 vérifications) | OK |
| Photo valide : variantes 480/960/1600 générées aux bonnes largeurs, plus légères que la source | OK |
| Doublon (même contenu) | reconnu, même identifiant |
| Texte ou script PHP renommé en .jpg | refusé |
| Image valide avec code PHP ajouté à la fin | acceptée mais ré-encodée : aucun code dans les fichiers produits |
| Métadonnées GPS ajoutées dans l'EXIF | supprimées |
| PNG transparent, image de 64 millions de pixels, fichier vide | accepté / refusé / refusé |
| Import des 83 photos du manifeste, puis rejeu | 78 importées (5 copies identiques), 0 erreur ; rejeu : 83 reconnues, 0 import |
| 20 ressources de l'accueil, du contact et de la connexion admin (logos, favicons, styles, polices) | toutes chargées |
Incident d'environnement : le poste de travail de l'assistant a été réinitialisé en cours de session ; le code non commité a été refait puis retesté (mêmes résultats).

## Non vérifié
Rendu visuel navigateur et responsive (aucun test sur 360/390/768/1024/1440 px à ce jour) · SMTP réel Hostinger · `.htaccess` (le routeur de test ne l'exécute pas) · accessibilité automatisée · performances · version PHP de l'hébergement.
