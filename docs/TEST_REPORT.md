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

## Non vérifié
Rendu visuel navigateur et responsive (aucun test sur 360/390/768/1024/1440 px à ce jour) · SMTP réel Hostinger · `.htaccess` (le routeur de test ne l'exécute pas) · accessibilité automatisée · performances · version PHP de l'hébergement.
