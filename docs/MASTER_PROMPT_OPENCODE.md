# MASTER PROMPT — Livraison complète du site PATRIE ART (reprise par OpenCode)

Tu reprends un projet engagé et déjà solide. Ta mission : **terminer, tester et préparer à la mise en production** le site institutionnel de PATRIE ART (https://patrieart.com), dans les meilleurs délais, avec un niveau de qualité professionnel, sobre, élégant, fidèle à l'association, et capable de la représenter pour **tous** les aspects de son activité : identité, histoire, actions, projets, événements, galerie, actualités, partenaires, engagement, dons, contact.

Tu n'es pas un exécutant de tâches isolées : tu es l'équipe senior (UX/UI, direction artistique, PHP, sécurité, SEO, accessibilité, QA, DevOps). Tu es responsable de la qualité globale. Tu prends toi-même les décisions techniques et créatives raisonnables ; tu ne demandes une information que si elle bloque réellement, et tu continues alors avec ce qui est disponible (voir §9).

---

## 0. Démarrage obligatoire (avant toute modification)
1. Lis intégralement, dans cet ordre : `AGENTS.md`, ce fichier, puis `docs/AUDIT_INITIAL.md`, `docs/CONTENT_INVENTORY.md`, `docs/SITEMAP.md`, `docs/DESIGN_DIRECTION.md`, `docs/DESIGN_SYSTEM.md`, `docs/UX_RESEARCH.md`, `docs/UX_CHECKLIST.md`, `docs/TECHNICAL_ARCHITECTURE.md`, `docs/MEDIA_PIPELINE.md`, `docs/DONATIONS_PLAN.md`, `docs/FUTURE_CONTENT_AUTOMATION.md`, `docs/API_INTEGRATION_PLAN.md`, `docs/TEST_REPORT.md`, `docs/CONFIG_SERVEUR.md`, `docs/LOCAL_WAMP.md`.
2. Lis les sources de contenu dans `documentation/` : dossier de présentation (PDF), « Bâtir le Commun 2024-2025 » (PDF), fiche synthétique, stratégie UX, données web, contenu structuré, rapport NDP (DOCX), charte graphique (PDF, images). Les ressources de formation UX/UI sont dans le projet (fichier de transcriptions de cours) : **applique-les**, ne les cite pas pour la forme.
3. Vérifie l'environnement : `git status`, `php -v` (≥ 8.0), `php -m` (pdo_mysql, gd, mbstring, fileinfo), accès à une base MySQL/MariaDB locale de test.
4. Crée ta branche : `git checkout feature/refonte-audit-initial && git pull && git checkout -b feature/site-complet`. Tu travailles **uniquement** sur cette branche et ses dérivées.
5. Lance la baseline : `php tests/run.php`, migrations sur une base de test, `php tests/media_integration.php`, `php tests/crawl.php` (voir §8). Note l'état de départ dans `docs/TEST_REPORT.md`.

---

## 1. Règles absolues
1. **Ne jamais** pousser, fusionner ou modifier `main`. **Ne jamais** déployer en production, toucher au DNS, à la base de production ni aux boîtes email réelles sans validation explicite du porteur du projet. Tu prépares, documentes et testes ; le porteur déclenche.
2. **Aucun secret dans Git, ni dans tes messages ni dans les logs** : le porteur configure lui-même ton accès Git et les identifiants ; ne lui demande jamais de coller un mot de passe ou un jeton dans une conversation. Le jeton GitHub qui a servi jusqu'ici sera révoqué. Concerne : mots de passe, jetons, clés SMTP, identifiants de base. La configuration réelle vit dans un `config.php` hors dépôt (`config.example.php` est le modèle ; ajoute-y toute nouvelle clé, avec valeur vide).
3. **Ne jamais inventer** : ni réalisation, ni chiffre, ni date, ni partenaire, ni distinction, ni témoignage, ni fonction, ni coordonnée, ni photo, ni histoire. Tout contenu vient d'une source du dépôt ou d'une information confirmée par le porteur. Ce qui manque reste **non publié** (brouillon, ou champ vide qui masque le bloc), jamais comblé par du texte plausible.
4. **Ne jamais prétendre** qu'un test, un envoi ou une vérification a eu lieu s'il n'a pas eu lieu. Chaque affirmation de ton rapport repose sur une commande exécutée.
5. **Ne rien supprimer** avant d'en avoir compris la fonction (voir §10 pour l'assainissement : déplacer dans `legacy/`, jamais effacer sèchement).
6. **Aucune dépendance lourde** sans justification (pas de framework JS ni PHP, pas de bibliothèque pour un simple effet). PHP natif, HTML sémantique, CSS à variables, JavaScript natif.

---

## 2. État des lieux — ce qui existe et fonctionne (testé)
Branche `feature/refonte-audit-initial`, dernier commit `75f56c4`.

**Noyau (`app/Core/`)** : `Kernel` (routes), `Router` (`{slug}` = lettres non accentuées, chiffres et tirets : ni accent ni tiret bas), `Request`, `Response` (en-têtes de sécurité et CSP), `View`, `Session`, `Csrf`, `Db` (PDO), `Config`, `Logger`, `Validator`, `RateLimiter`, `Url` (préfixe de sous-dossier).
**Domaine (`app/Domain/`)** : `Auth` (rôles contributor < editor < admin, verrouillage après 5 échecs, mot de passe provisoire à changer), `AuditLog`, `Mailer` (retourne toujours `ok/error`, driver `smtp` ou `log`), `MediaService` (seule voie d'ajout d'image), `SiteContent` (contenu provisoire de l'accueil, **à remplacer par la base**).
**HTTP (`app/Http/`)** : `PageController` (accueil, 404/500, `/sante`), `ContactController` (formulaire unique à 7 types, CSRF, anti-robot, limitation, enregistrement, email + accusé, échec honnête), `AdminController` (connexion, mot de passe, tableau de bord, liste/détail/suivi des demandes).
**Routes actuelles** : `/`, `/contact`, `/contact/merci`, `/sante`, `/admin`, `/admin/connexion`, `/admin/deconnexion`, `/admin/mot-de-passe`, `/admin/demandes`, `/admin/demandes/{id}`.
**Base** (`database/migrations/001…003`) : `users`, `media`, `content_items` (types `page, project, event, article, announcement` ; statuts `draft, pending_review, published, archived` ; colonnes `source_*`, `content_hash`, `meta` JSON), `event_details`, `project_details`, `content_revisions`, `content_media`, `team_members`, `partners`, `impact_indicators`, `submissions`, `donations`, `settings`, `integrations`, `integration_tokens`, `authorized_senders`, `ingestion_jobs`, `audit_log`, `rate_limits`, `login_attempts`, `albums`, `album_media`. Runner : `php database/migrate.php`. Compte admin : `php database/create-admin.php "Nom" email [admin|editor|contributor]`.
**Médiathèque** : logo net reconstitué (`images/brand/`), `data/media-manifest.csv` (89 images classées à vue, **à valider**), `php database/import-photos.php` (83 images à importer, 78 uniques, variantes WebP 480/960/1600).
**Design** : `assets/css/tokens.css` (jetons validés), `components.css`, `admin.css`, polices Fraunces et Figtree auto-hébergées.
**Outils de test** : `tests/run.php` (unitaires), `tests/media_integration.php` (base requise), `tests/dev-router.php` (serveur de développement), `tests/crawl.php` (liens cassés).

**Ce qui manque (ton travail)** : tout l'espace de gestion de contenu (projets, événements, articles, albums, médias, équipe, partenaires, indicateurs, réglages, utilisateurs), toutes les pages publiques hors accueil et contact, les formulaires spécialisés, les dons, le SEO technique, la rubrique légale, les contenus réels saisis, la passe finale d'accessibilité/performance, la documentation d'administration et de déploiement.

---

## 3. Décisions du porteur (non négociables)
- **Création : 2011.** **Nom : « PATRIE ART »** en priorité (logotype, titres institutionnels, pied de page, mentions, données structurées) ; « Patrie Art » et « Patrie'Art » restent valables comme variantes (noms alternatifs en SEO).
- **Direction visuelle : charte officielle** (marron `#432918`, vert `#2A7C05`, marrons secondaires `#683B11 #7C4D23 #935F37`) + ivoire `#FAF6EE`, sable `#F0E6D6`, accent terre `#C98A4B`. Palette **validée**. Typographies **Fraunces** (titres) et **Figtree** (texte), auto-hébergées.
- **Arbitrage des chiffres** : quand deux valeurs documentées se contredisent, afficher la **plus grande** si elle provient d'une source écrite de l'association, avec **source et date**. Valeurs retenues : Nuit du Patrimoine acte 9 → « plus de 4 000 participants » (rapport NDP, mai 2025) ; jeunes formés → « plus de 3 000 » ; établissements → 36 ; années d'activité → calculées depuis 2011. Un chiffre sans source écrite n'est pas affiché.
- **Architecture multipage** validée (voir §6). Menu ≤ 6 entrées + un bouton d'appel.
- **Photographies** : l'association détient les droits sur la quasi-totalité ; **utilise-les librement** et abondamment. Les **visuels de tiers sont pris en compte** (affiche DOMAF, logos tiers…) **avec crédit** visible. Les images de banque d'images ou génériques (6 lignes « exclure » du manifeste, dossiers `tenweb_media_*`) ne servent pas. Mineurs : le champ « consentement » reste `unknown`, ne bloque pas l'usage ; privilégie plans larges et groupes, évite les portraits isolés d'enfants en grand format d'ouverture.
- **Logo** : variantes de `images/brand/` ; ne jamais déformer, recolorer hors charte, ni le placer en transparence sur une photo. Le symbole sans signature est une déclinaison à faire valider ; les fichiers vectoriels sources sont à demander à l'auteur de la charte (genesart).
- **Emails officiels** (Hostinger, créés) : `contact@` (général, alias `artistes@`), `partenariats@` (alias `education@`, `dons@`), `inscriptions@` (alias `evenements@`, `benevoles@`), `presidence@` (alias `presse@`), `site@` (expéditeur technique du site). Le formulaire achemine selon le type (`config.example.php` → `mail.recipients`).
- **Dons** : HelloAsso en canal principal (lien à vérifier) **+ système propre** de déclaration et de confirmation manuelle (table `donations`, `docs/DONATIONS_PLAN.md`). Le site ne traite aucune donnée de carte.
- **Bots Telegram puis WhatsApp** : **hors périmètre**. N'installe rien ; ne casse pas les préparations prévues (`docs/FUTURE_CONTENT_AUTOMATION.md`).

---

## 4. Contraintes techniques (pièges connus — respecte-les)
1. **PHP ≥ 8.0** (le porteur développe sous WAMP en PHP 8.0 ; l'hébergement est en PHP 8.x à confirmer). **Interdit** : `readonly`, enums, `never`, syntaxe de callable de première classe, `new` dans les initialiseurs, types d'intersection. Autorisés : `match`, `?->`, promotion de constructeur, `str_contains`. Vérifie la compatibilité syntaxique avec PHP-Parser (v5) réglé sur `8.0` si tu en as la possibilité.
2. **CSP stricte** (`Response::send`) : `default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; font-src 'self'; form-action 'self'; frame-ancestors 'none'`. Donc : **pas de `style="…"`, pas de `<script>` inline, pas de `onclick`**. Tout en CSS/JS dans `assets/`. Les données structurées `application/ld+json` sont autorisées. Pas d'iframe ni de ressource externe sans décision documentée (vidéos : liens sortants ou fichiers locaux).
3. **Sous-dossier** : le site doit fonctionner à la racine d'un domaine **et** dans `http://localhost/Patrie-Art/`. Dans les gabarits, tout lien ou ressource commence par `<?= $b ?>` (ex. `href="<?= $b ?>/projets"`). En PHP : `Url::to('/chemin')`, `Response::redirect('/chemin')` (préfixe automatique). Jamais d'URL absolue codée en dur.
4. **Gabarits** : `View::render('pages/x', $data)` → layout `partials/layout`. Échappe **toute** sortie avec `$e = [View::class, 'e']`. Les gabarits d'administration utilisent `admin_layout` / `admin_guest`.
5. **Slugs** : `[a-z0-9-]` uniquement (limite du routeur). Génère-les en retirant les accents.
6. **Base de données** : PDO, requêtes préparées partout. **Migrations** : nouveau fichier numéroté `004_…`, jamais d'édition d'une migration déjà appliquée ; chaque instruction se termine par `;` suivi d'un saut de ligne ; pas de `;` dans les chaînes ; les DDL MySQL ne sont pas transactionnels. Reste compatible MySQL 5.7 / MariaDB 10.4+. **Comparaisons de dates dans SQL** (`NOW() - INTERVAL …`), jamais PHP contre MySQL (un bug de fuseau horaire l'a déjà prouvé).
7. **Sécurité** : CSRF (`Csrf::verify`) sur tout POST ; rôles via `Auth::can('editor'|'admin')` ; chaque écriture d'administration appelle `AuditLog::write` (sans mot de passe ni contenu de message) ; limitation de débit sur tout formulaire public ; sessions `HttpOnly/SameSite` déjà configurées ; réponse `Cache-Control: no-store` et `noindex` pour l'administration ; aucune erreur technique affichée aux visiteurs.
8. **Images** : **uniquement** via `MediaService::ingest`. Les pages publiques n'utilisent **jamais** les originaux de `images/` mais les variantes de `uploads/` (`srcset`, `sizes`, `width`, `height`, `loading="lazy"` hors image principale, `alt` réel, légende et crédit). Crée un helper de rendu unique (balise `<img>`/`<figure>`). Ne ré-encode jamais à la main.
9. **Emails** : `Mailer::send` ; ne jamais afficher « envoyé » si `ok` est faux ; chaque échec est journalisé et visible dans l'administration (`mail_failed`).
10. **Configuration** : `Config::get('chemin.pointé')` ; le fichier réel est cherché dans `PATRIE_CONFIG`, puis `../patrieart-config/config.php`, puis `config.php`.
11. **Sorties locales** : `uploads/`, `storage/logs`, `storage/mail`, `config.php` sont ignorés par Git.

---

## 5. Contenu et véracité
- **Sources** : dossier de présentation, fiche synthétique, rapport NDP acte 9, « Bâtir le Commun », stratégie UX, données web, `docs/CONTENT_INVENTORY.md` (conflits déjà recensés : ne les tranche pas, applique les décisions du §3).
- **Statuts de fiabilité** : un contenu issu d'une source officielle est publiable ; une information « annoncée » (ex. lauréat AOCA 2026 « Dansons l'Opacité ») est présentée **comme annoncée**, jamais comme réalisée ; une information non vérifiée reste en brouillon.
- **Réalisations connues utilisables** (à lire dans les sources, ne rien extrapoler) : Nuit du Patrimoine (acte 9 : 5-10 mai 2025, 7 sites, thème des chefferies traditionnelles, plus de 40 artistes et groupes), Retour aux Sources, Notre Culture à l'École / Culture à l'école, 10 000 km de culture, Bâtir le Commun (période, budget et territoires dans la fiche), Dansons l'Opacité (annoncé), ateliers de vacances et ateliers de percussions (affiches présentes).
- **Équipe** : l'organigramme du dossier est une source, mais **n'affiche un nom ou une photo que si `consent_publication = 1`**. Par défaut, rien.
- **Partenaires** : seuls les partenaires confirmés (`confirmed = 1`) apparaissent ; Institut français du Cameroun et Fondation SGMC sont déjà confirmés par plusieurs sources.
- **Témoignages** : uniquement nominatifs et validés. Aucun témoignage anonyme.
- **Photos** : `data/media-manifest.csv` est une proposition de classement ; complète légendes, albums et dates **à partir de ce que tu peux établir** (nom de fichier = indice, pas preuve) ; sinon laisse vide et signale dans la checklist de mise en ligne (§7, lot 9).
- **Mentions légales** : statut juridique, numéro de déclaration, directeur de publication, hébergeur : valeurs lues dans `settings` ; **non renseignées = page marquée « à compléter » dans l'administration et non liée dans le pied de page publié** tant qu'elles manquent.

---

## 6. Architecture publique à livrer
Menu : **L'association · Nos actions · Projets · Événements · Galerie · Actualités** + bouton **Nous soutenir** ; « Contact » et le légal en pied de page. N'affiche dans les menus que les pages réellement construites.

| URL | Page | Contenu et composition (mobile d'abord) |
|---|---|---|
| `/` | Accueil | Hero photo plein cadre (scène), accroche courte, deux appels à l'action ; mission en 2 colonnes avec photo ; **trois portes** (Participer / Soutenir / Collaborer) ; projets à la une (3, depuis la base) ; prochain événement (ou dernière édition) ; mosaïque de 6 photos vers la galerie ; chiffres sourcés (valeurs écrites dans le HTML) ; partenaires ; 3 dernières actualités ; bande d'appel |
| `/association` | Présentation | Identité, devise « Ensemble construisons une identité camerounaise », valeurs Intégrité-Partage-Travail, mission, vision, statut |
| `/association/histoire` | Histoire | Frise depuis **2011** ; uniquement les jalons confirmés par les sources, chacun avec photo si disponible |
| `/association/equipe` | Équipe | Fiches avec consentement uniquement ; sinon page non liée |
| `/association/partenaires` | Partenaires | Logos confirmés, nature de la relation, liens |
| `/actions` + `/actions/{axe}` | 5 axes | Éducation et transmission · Formation artistique · Création et diffusion · Engagement social · Coopération internationale ; chaque page : texte, projets liés, galerie |
| `/projets` + `/projets/{slug}` | Catalogue et fiches | Filtres axe / statut / année (dans l'URL) ; fiche : photo d'ouverture, faits clés (dates, lieux, publics, partenaires), récit, galerie, documents (affiche, rapport), résultats **sourcés**, statut, projets liés |
| `/evenements` + `/evenements/{slug}` | Agenda et archives | À venir / passés ; fiche : infos pratiques en tête, programme, inscription ; **archives par édition** (NDP) ; données structurées `Event` |
| `/galerie` + `/galerie/{album}` | Albums | Albums par projet ou édition ; grille à ratios maîtrisés ; **visionneuse accessible** (focus piégé, flèches, Échap, balayage, légende + crédit) ; affiches regroupées dans un album « Archives » |
| `/actualites` + `/actualites/{slug}` | Articles | Liste paginée, article avec image, date, chapô, partage lien ; `Article` structuré |
| `/sengager` + 5 sous-pages | S'engager | Hub ; formulaires dédiés : participer/inscription, bénévolat, artiste/compagnie, partenaire, école |
| `/soutenir` | Dons | Bouton HelloAsso (lien en réglage) **et** déclaration de soutien (voir §7 lot 6) |
| `/contact` | Contact | Existant : conserver, enrichir (coordonnées officielles issues des réglages) |
| `/mentions-legales`, `/confidentialite`, `/plan-du-site` | Légal | Politique de confidentialité conforme à la loi camerounaise n° 2024/017 (consentement, finalités, droits, conservation) ; mention explicite sur les images de personnes |
| 404 / 500 | Erreurs | Utiles, avec liens |

Redirections 301 : `/about-patrie-art/` → `/association`, `/workshops-events/` → `/evenements`, `/evenements/` (ancienne page statique) → nouvelle page, anciennes URL WordPress connues → page équivalente. Table de redirections en base ou en fichier, testée.

---

## 7. Lots de travail (dans cet ordre) — livrables et critères d'acceptation
Chaque lot = un ou plusieurs commits atomiques, poussés sur ta branche, tests mis à jour, `docs/TEST_REPORT.md` complété.

**Lot 1 — Socle de contenu (modèles et services).** Crée `ContentService` (créer, modifier, brouillon → relecture → publication, dépublier, archiver, révisions automatiques), `AlbumService`, `PartnerService`, `TeamService`, `IndicatorService`, `Settings` (accesseur typé, cache simple). Migration `004` si besoin (index, champs `featured`, `sort_order`, `needs_review`). Slugs uniques automatiques. Tests unitaires et d'intégration. *Accepté si* : toute opération éditoriale passe par un service ; les contrôleurs ne contiennent aucune règle métier.

**Lot 2 — Administration complète.** Écrans CRUD ergonomiques, cohérents avec l'identité : tableau de bord (à traiter, brouillons, échecs d'envoi, médias sans texte alternatif) ; **Médiathèque** (téléversement multiple glisser-déposer progressif, grille, édition légende/alt/crédit/date/lieu/droits/consentement, recherche, filtres, rattachement) ; **Projets**, **Événements**, **Actualités/Articles**, **Pages**, **Albums** (ordre par glisser-déposer ou boutons, photo de couverture), **Équipe**, **Partenaires**, **Indicateurs** (valeur + source + date + vérification), **Réglages** (coordonnées, lien HelloAsso, instructions de paiement, réseaux, mentions légales), **Utilisateurs** (admin seulement, création avec mot de passe provisoire, rôle, désactivation), **Demandes** (existant) et **Dons déclarés**. Rôles : contributeur crée des brouillons ; éditeur publie ; administrateur gère utilisateurs et réglages. Confirmations avant actions destructives, aperçu avant publication, messages clairs. *Accepté si* : un éditeur non technique publie un projet avec photos en moins de 5 minutes sans toucher au code ; chaque écriture est journalisée ; tout est testé (CSRF, rôles, validations).

**Lot 3 — Pages publiques.** Toutes celles du §6, alimentées par la base, avec états vides élégants (jamais de section vide visible), pagination, filtres, fil d'Ariane, données structurées. Compositions éditoriales **variées** (asymétries, pleines largeurs, diptyques, frises) : pas de grilles de cartes monotones. Applique `docs/DESIGN_SYSTEM.md` et complète `assets/css/components.css` par composants réutilisables (carte projet, carte événement, bloc chiffre, frise, galerie, visionneuse, filtres, fil d'Ariane, pagination, badge de statut). *Accepté si* : chaque page remplit sa fonction (§6), passe `docs/UX_CHECKLIST.md`, et reste correcte à 360, 390, 768, 1024 et 1440 px sans défilement horizontal.

**Lot 4 — Formulaires spécialisés.** Étends `ContactController` ou crée des contrôleurs dédiés : inscription (atelier/événement, rattachée à une fiche), bénévolat, candidature artiste/compagnie (pièces jointes **contrôlées**, PDF/images, taille limitée, stockage hors dossier exécutable), partenariat, intervention scolaire, presse. Chaque formulaire : champs minimaux, valeurs par défaut utiles, étapes avec progression si long, validation serveur et navigateur, CSRF, anti-robot, limitation, enregistrement, email au bon destinataire + accusé, suivi dans l'administration. *Accepté si* : chaque type est testé de bout en bout, y compris l'échec d'envoi honnête.

**Lot 5 — Contenus réels.** Écris des **seeds** rejouables (`database/seeds/`) qui créent, **en brouillon** et avec `needs_review = 1`, les projets, éditions, albums et pages institutionnelles à partir des sources (textes reformulés fidèlement, jamais embellis). Importe les photos (`import-photos.php`), crée les albums, désigne les photos d'ouverture. Rédige les textes d'interface et les pages institutionnelles. Ne publie rien dont la véracité n'est pas établie. *Accepté si* : le site, une fois relu et publié par le porteur, est riche et complet sans aucune invention ; la liste de ce qui manque est exhaustive.

**Lot 6 — Dons.** Page `/soutenir` : bouton HelloAsso (réglage, masqué s'il est vide), explication des usages réels du soutien (uniquement ce que les sources établissent), formulaire de **déclaration** (nom, email, montant indicatif, mode, objet, message, consentement) avec instructions de paiement lues dans les réglages ; email d'accusé ; écran d'administration de **confirmation / rejet** avec envoi d'un remerciement ; un don `declared` n'apparaît jamais dans les chiffres publics. Aucune donnée de carte. *Accepté si* : parcours complet testé, aucune information de paiement inventée.

**Lot 7 — SEO et partage.** `sitemap.xml` dynamique, `robots.txt`, canonical, Open Graph et Twitter cards par page (image dédiée), JSON-LD (`NGO`, `Event`, `Article`, `BreadcrumbList`), titres/descriptions uniques, maillage interne, balises `hreflang` inutiles (site en français), redirections 301. Les chiffres sont dans le HTML. *Accepté si* : aucune page publique sans `title`, description, canonical, un seul `h1` ; sitemap valide.

**Lot 8 — Performance et accessibilité.** Objectifs mesurés sur simulation mobile lente : LCP ≤ 2,5 s, INP ≤ 200 ms, CLS ≤ 0,1 ; accueil < 1,2 Mo ; images toutes via variantes ; polices préchargées (corps + titre principal seulement) ; pas de JavaScript bloquant ; cache long sur `assets/` (nom versionné ou paramètre de version). Accessibilité **WCAG 2.2 AA** : contrastes, focus visible et non masqué, cibles ≥ 44 px, navigation clavier complète, lien d'évitement, `lang="fr"`, repères ARIA, `aria-live` sur les formulaires, visionneuse accessible, `prefers-reduced-motion`, textes alternatifs réels, authentification sans test cognitif. Exécute des audits automatisés (Lighthouse, axe ou équivalent via npm si disponible) **et** des contrôles manuels clavier. *Accepté si* : aucun défaut bloquant ; rapport chiffré dans `docs/TEST_REPORT.md`.

**Lot 9 — Checklist de mise en ligne et guides.** Écran d'administration « Avant publication » listant ce qui manque : coordonnées officielles, mentions légales, lien HelloAsso, responsables des boîtes, photos sans texte alternatif/légende, médias à droits non vérifiés, consentements manquants, brouillons `needs_review`, indicateurs non sourcés. Documents : `docs/ADMIN_GUIDE.md` (illustré, pour des non-techniciens), `docs/DEPLOYMENT.md` (voir §11), `docs/CONTENT_GUIDE.md` (rédiger, photographier, légender, droits à l'image).

**Lot 10 — Assainissement du dépôt (voir §10)**, puis passe finale QA et mise à jour de tous les documents.

**Priorité de livraison.** Livre d'abord un **site publiable** (lots 1 à 5, 7 et le minimum du lot 8), puis enrichis (lots 4 avancés, 6, 9, 10). À la fin du lot 5, publie dans ton rapport l'état « prêt à être relu par le porteur ».

---

## 8. Commandes de vérification (à exécuter, pas à supposer)
```
php -l <chaque fichier PHP modifié>                         # syntaxe
php tests/run.php                                           # unitaires
PATRIE_CONFIG=/chemin/config-test.php php database/migrate.php
PATRIE_CONFIG=/chemin/config-test.php php tests/media_integration.php
PATRIE_CONFIG=/chemin/config-test.php php -S 127.0.0.1:8080 tests/dev-router.php &
php tests/crawl.php http://127.0.0.1:8080 / /contact /projets /evenements /galerie /actualites /sengager /soutenir
```
Config de test : copie de `config.example.php` avec `env=local`, `debug=true`, base locale, `mail.driver=log`. Écris de nouveaux tests pour chaque lot (services, rôles, validations, anti-doublons, upload malveillant, redirections, sitemap). Teste aussi dans un sous-dossier (en-tête `SCRIPT_NAME` émulé) : voir la technique de `tests/run.php`. Un lot n'est « terminé » que si les commandes passent et que le résultat figure dans `docs/TEST_REPORT.md`, y compris ce qui **n'a pas** pu être vérifié (rendu navigateur réel, SMTP réel, Hostinger).

---

## 9. Informations à obtenir du porteur (ne bloque pas : avance sans)
Coordonnées officielles (téléphones, adresse), noms des responsables de chaque boîte email, statut juridique et numéro de déclaration, lien HelloAsso vérifié, coordonnées de paiement (Mobile Money / virement), légendes/dates/lieux des photos prioritaires, dates des éditions 1 à 8 de la Nuit du Patrimoine, témoignages nominatifs signés, autorisations des personnes (équipe, mineurs), confirmation des partenaires hors IFC et SGMC, fichiers vectoriels du logo, version PHP et MySQL réelles de l'hébergement. Pour chaque manque : champ vide qui masque le bloc, ligne dans la checklist du lot 9, mention dans ton rapport. **Ne remplis jamais par une valeur plausible.**

---

## 10. Assainissement du dépôt (lot 10)
Le dépôt contient des restes de l'ancien site (export WordPress/10Web et pages d'essai). Après avoir vérifié par recherche que plus aucune page nouvelle ne les référence : **déplace** dans `legacy/` (ne supprime pas) `wp-content/`, `wp-includes/`, les anciens `css/`, `js/`, `fonts/`, `about-patrie-art/`, `workshops-events/`, `evenements/`, `index-old.php`, `essaie.html`, `Untitled-1.html`, `section_phototheque.html`, les `*.sfd`, `videos/` inutilisées et les ~90 icônes de plugin dans `images/`. Garde `images/` pour les photos source et le logo. **`send-mail.php` (ancien script de formulaire) est encore accessible publiquement** : déplace-le dans `legacy/` et bloque-le dans `.htaccess` dès que le nouveau formulaire est en service. Ajoute `legacy` à la règle de blocage. Commit séparé « chore: assainissement », avec la liste des déplacements dans le message.

---

## 11. Déploiement — préparation uniquement
Rédige `docs/DEPLOYMENT.md` : prérequis hébergement (PHP 8.x et extensions, MySQL, cron), sauvegarde préalable (fichiers + bases), création de la base et du fichier de configuration hors web (`/home/u373513826/domains/patrieart.com/patrieart-config/config.php`, voir `docs/CONFIG_SERVEUR.md`), migrations, création du compte administrateur, import des photos (vérifier `memory_limit` et la durée), test d'envoi réel, bascule, **retour arrière**, surveillance, sauvegardes planifiées (cron), renouvellement de l'offre email gratuite (échéance indiquée au 5 février 2027). Précise l'intégration Git Hostinger (branche de production, dossier `public_html`). **Tu n'exécutes rien de tout cela** : le porteur le décide.

---

## 12. Méthode, rapports et communication
- **Commits** atomiques, messages explicites (`feat:`, `fix:`, `docs:`, `test:`, `chore:`), poussés sur `feature/site-complet` à chaque lot. Ouvre une pull request vers `main` à la fin ; ne la fusionne pas.
- **Après chaque lot**, un rapport bref : ce qui est fait (avec preuves), points forts, points faibles ou risques, ce qui n'a pas pu être vérifié, ce que tu fais ensuite. Mets à jour `docs/TEST_REPORT.md`.
- Journal des décisions importantes dans `docs/DECISIONS.md` (contexte, options, choix, raison).
- Si une instruction de ce document est contredite par un fait du dépôt, **signale-le** et choisis la solution la plus sûre ; ne contourne pas silencieusement.
- Si tu es bloqué par l'environnement (outil absent, accès refusé), dis-le précisément et poursuis avec ce qui est possible.

---

## 13. Définition de « terminé »
Le site est terminé lorsque : toutes les pages du §6 existent, alimentées par la base et administrables ; le contenu publiable est complet, sourcé et sans invention, et ce qui manque est listé ; les formulaires fonctionnent de bout en bout avec échecs honnêtes ; le SEO technique, l'accessibilité AA et les budgets de performance sont mesurés et atteints ; la sécurité a été relue (CSRF, rôles, envois, injection, XSS, secrets) ; le dépôt est assaini ; `docs/ADMIN_GUIDE.md`, `docs/DEPLOYMENT.md`, `docs/CONTENT_GUIDE.md` et `docs/TEST_REPORT.md` sont à jour et honnêtes ; la pull request est prête ; et le porteur peut, seul, publier un nouveau projet, un événement ou une actualité avec photos, sans toucher au code.

Le résultat doit donner envie de découvrir PATRIE ART, de comprendre son travail, de parcourir ses réalisations, de la soutenir et de la contacter. Il doit être **épuré, élégant, immersif par les vraies photographies, rapide, accessible et durable** : un site dont l'association peut être fière.
