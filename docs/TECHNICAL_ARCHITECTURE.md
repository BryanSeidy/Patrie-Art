# ARCHITECTURE TECHNIQUE (v1, Phase 4)

Contraintes connues : PHP sur Hostinger mutualisé (version, extensions, quotas **non confirmés**), pas de processus persistant, cron disponible (fréquence minimale à vérifier), Git Hostinger synchronise une branche vers `public_html`. Principe : **PHP modulaire sans framework lourd**, avec une couche de services réutilisable par le site, l'administration et l'API.

## 1. Décisions
| Sujet | Décision | Raison |
|---|---|---|
| Langage | PHP ≥ 8.1 (cible 8.2/8.3 si l'hébergement le permet) | Demande du cahier des charges ; typage, `readonly` |
| Framework | Aucun ; micro-noyau maison (routeur, conteneur de services, vues PHP) | Hébergement simple, dépendances minimales, code lisible |
| Dépendances | PHPMailer (versionné dans `vendor/`) ; aucune autre obligatoire | Composer non garanti sur l'hébergement |
| Base | MySQL/MariaDB via PDO, requêtes préparées, migrations SQL numérotées | |
| Front | HTML sémantique, CSS à variables, JS natif progressif | Performance, accessibilité |
| Config | Fichier `config.php` **hors du dépôt**, en dehors de la racine web si possible, sinon bloqué par `.htaccess` | Hostinger mutualisé ne propose pas de variables d'environnement fiables |
| Secrets | Jamais dans Git ; `config.example.php` versionné | Cf. audit C1/C2 |

## 2. Arborescence cible
```
/ (racine du dépôt = public_html)
├─ index.php              front controller unique
├─ .htaccess              réécriture vers index.php, headers, blocage des dossiers privés
├─ assets/                css/, js/, fonts/, img/ (publics)
├─ uploads/               médias publiés, générés (hors Git), exécution PHP interdite
├─ app/
│  ├─ Core/               Router, Request, Response, Container, View, Csrf, Session, Env, Logger
│  ├─ Domain/             modèles et services : Content, Media, Events, Projects, Team, Partners, Impact, Forms, Users
│  ├─ Http/               contrôleurs publics, admin, API
│  ├─ Integrations/       Telegram, WhatsApp (futur), Mailer
│  ├─ Jobs/               tâches planifiées (file, reprise)
│  └─ Views/              gabarits publics et admin
├─ database/              migrations, seeds
├─ storage/               logs, cache, files d'attente (hors web)
├─ vendor/                PHPMailer
├─ docs/                  documentation
└─ tests/                 tests PHP simples et scripts de recette
```
`app/`, `database/`, `storage/`, `vendor/`, `docs/`, `tests/` sont interdits d'accès web par `.htaccess` (`Require all denied`). Si l'hébergement permet de changer le dossier racine, `public/` sera extrait et le reste placé au-dessus.

## 3. Routage et URLs
Front controller + table de routes (méthode, motif, contrôleur, middleware). URLs propres de `SITEMAP.md`. Middlewares : session, CSRF, authentification admin, permissions, limitation de débit, négociation d'erreurs. Redirections 301 déclarées dans une table.

## 4. Modèle de données (extrait)
| Table | Colonnes principales |
|---|---|
| `users` | id, nom, email, mot_de_passe_hash, rôle (admin/editor/contributor), actif, 2FA (réservé) |
| `content_items` | id, **type** (page, project, event, article, announcement), slug, titre, résumé, corps, statut (`draft`, `pending_review`, `published`, `archived`), `published_at`, `author_id`, `created_via` (`admin`, `api`, `telegram`, `whatsapp`), `source_platform`, `source_external_id`, `content_hash`, métadonnées JSON (SEO, champs spécifiques) |
| `event_details` | content_id, début, fin, lieu, tarif, lien d'inscription, capacité |
| `project_details` | content_id, axe, statut, dates, budget affiché, partenaires |
| `content_revisions` | content_id, version, snapshot JSON, auteur, date |
| `media` | id, chemin, mime, taille, largeur/hauteur, alt, crédit, **droits** (statut, mention), variantes, hash, source |
| `content_media` | content_id, media_id, rôle (cover, galerie), ordre |
| `team_members`, `partners`, `documents` | fiches publiques ; consentement et date de validation |
| `impact_indicators` | clé, libellé, valeur, **source, date, statut de vérification**, visible |
| `submissions` | type de formulaire, données JSON, statut, assigné à, email envoyé, erreur |
| `settings` | clé/valeur (destinataires, textes d'interface) |
| `integrations` | id, nom, plateforme, actif, secrets chiffrés référencés (pas en base si possible) |
| `integration_tokens` | integration_id, hash du jeton, **scopes**, expiration, dernier usage, révoqué |
| `authorized_senders` | plateforme, identifiant externe, utilisateur lié, rôle d'intégration, mode de validation |
| `ingestion_jobs` | id, source, id_externe, clé d'idempotence, statut, tentatives, prochaine_reprise, erreur, content_id |
| `audit_log` | acteur (user/integration), action, objet, avant/après, IP, date |
| `rate_limits`, `login_attempts` | compteurs |
Index uniques : `(source_platform, source_external_id)`, `slug+type`, `idempotency_key`.

## 5. Sécurité
PDO préparé partout ; `password_hash` (Argon2id si dispo, sinon bcrypt) ; sessions `HttpOnly`, `Secure`, `SameSite=Lax`, régénérées à la connexion ; CSRF sur tout POST ; limitation des tentatives de connexion ; échappement systématique en sortie ; CSP stricte (polices et scripts locaux) ; en-têtes de sécurité ; téléversements : liste blanche de types, détection MIME par contenu, ré-encodage GD/Imagick (retire EXIF/GPS, bloque les polyglottes), noms aléatoires, dossier sans exécution PHP ; erreurs journalisées, jamais affichées ; sauvegardes de base avant migration.

## 6. Couche de services (point clé pour l'automatisation)
Toute opération éditoriale passe par des **services uniques** appelés indifféremment par l'admin, l'API et les tâches :
`ContentService::createDraft / update / submitForReview / publish / unpublish / archive`, `MediaService::ingest (valider, ré-encoder, variantes, hash)`, `DuplicateService::check`, `AuditLogger`, `NotificationService`.
Les contrôleurs ne contiennent aucune règle métier. Ainsi, brancher les bots ne demande qu'un contrôleur API et un connecteur.

## 7. Emails
PHPMailer, SMTP authentifié sur `site@patrieart.com` ; destinataires lus dans `settings` ; accusé de réception ; journal d'envoi dans `submissions` ; mode test (adresse de capture). Un échec est **affiché et journalisé** ; aucun message de succès sans envoi confirmé.

## 8. Tâches planifiées
Un script `app/Jobs/run.php` lancé par cron (toutes les minutes si Hostinger l'autorise, sinon toutes les 5) : file `ingestion_jobs`, reprises avec attente exponentielle, nettoyage, sitemap, sauvegarde. Verrou de fichier pour éviter les exécutions concurrentes.

## 9. SEO et performance
Sitemap XML généré, `robots.txt`, canonical, Open Graph, JSON-LD (Organization, Event, Article), 301, WebP responsive, cache navigateur long sur `assets/` versionnés, compression, pas de JS bloquant. Les chiffres sont rendus côté serveur.

## 10. Déploiement
Branches `feature/*` → `staging` → `main`. Déploiement vers la production **uniquement sur validation explicite**, après sauvegarde fichiers + base ; migrations réversibles ; guide dans `docs/DEPLOYMENT.md` (Phase 7).

## 11. Adaptations CMS pour l'automatisation future
Voir `FUTURE_CONTENT_AUTOMATION.md` §4. Résumé : champs `created_via`/`source_*`/`content_hash`, statuts de brouillon, services partagés, tables d'intégration, jetons à portée, journal d'audit, file de tâches, point d'entrée `/api/v1/` désactivé tant qu'aucune intégration n'est créée.
