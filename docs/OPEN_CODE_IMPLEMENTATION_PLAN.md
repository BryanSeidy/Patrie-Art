# PLAN D'IMPLÉMENTATION POUR OPENCODE — PATRIE ART

Statut : version 1 — 28 décembre 2026
Objet : découper le travail en lots livrables, avec critères d'acceptation vérifiables, pour que OpenCode implémente sans inventer de contenu.
Boucle : Claude définit → OpenCode implémente → Claude vérifie (`QUALITY_REVIEW.md`) → OpenCode corrige → Claude valide.
Lire d'abord : `MASTER_PROMPT_OPENCODE.md`, `AGENTS.md`, puis les documents de ce chantier.

---

## 0. Règles impératives (rappel)

- Ne jamais pousser ni fusionner `main`. Travail sur `feature/site-complet`.
- Aucun déploiement, aucune modification DNS, aucune action sur la base de production, aucune boîte mail réelle sans validation explicite du porteur.
- Aucun secret (mot de passe, jeton, clé SMTP, identifiants base) dans Git, les docs, les messages ou les logs. Ne jamais demander au porteur de coller un identifiant.
- Le fichier `docs/GITHUB_Tok.txt` (hors dépôt) ne doit être ni lu dans une réponse, ni reproduit, ni committé. Son jeton est à révoquer.
- Aucun contenu inventé : chiffre, date, nom, partenaire, téléphone, témoignage. Tout élément non confirmé est absent ou marqué comme tel (`FACT_CHECK_REGISTER.md`).
- Aucune photo publiée sans statut de droits et de consentement (`IMAGE_RIGHTS_AND_CREDITS.md`). Les photos originales ne sont jamais écrasées ni supprimées.
- Ne rien supprimer sans l'avoir compris : déplacer dans `legacy/`.
- Ne pas annoncer un test comme réussi sans l'avoir exécuté.
- Pas de son au chargement ; `prefers-reduced-motion` respecté ; pas de WebGL ni de particules.

## 1. Lots

### Lot 0 — Préparation et garde-fous
**Objectif** : vérifier l'état du dépôt avant toute modification.
**Tâches** :
- Lire `AGENTS.md`, `MASTER_PROMPT_OPENCODE.md`, les docs cités en §0 du master prompt.
- Confirmer la branche `feature/site-complet` et l'état propre du dépôt ; lister les fichiers non suivis (`docs/*.md` de ce chantier).
- Vérifier que `legacy/` existe et que `send-mail.php` y figure.
**Acceptation** : rapport court (branche, état Git, liste des fichiers lus) ; aucun changement de code.

### Lot 1 — Documentation et contenus (sans code)
**Objectif** : le contenu public est sourcé.
**Tâches** :
- Créer `content/` (ou `SiteContent`) avec un enregistrement par page, champs : `titre`, `description`, `source`, `date_source`, `statut_verification`.
- Renseigner uniquement les valeurs marquées **PUBLIÉ** ou **PUBLIABLE AVEC MENTION** dans `FACT_CHECK_REGISTER.md`.
- Les éléments **À VALIDER** sont présents en base ou en fichier, **non affichés** (`statut = a_valider`).
**Acceptation** : aucun chiffre `BLOQUÉ` dans le HTML rendu (recherche automatique) ; chaque chiffre affiché a une source et une date.

### Lot 2 — Design tokens et typographie
**Objectif** : appliquer la charte.
**Tâches** :
- Variables CSS : palette de `CREATIVE_DIRECTION.md` §3.1 et `DESIGN_DIRECTION.md` ; aucune couleur en dur hors variables.
- Fraunces (500–700) et Figtree (400–700), WOFF2 auto-hébergés, `font-display: swap`, précharge limitée.
- Échelle 14/16/18/22/32/48/72 px ; base d'espacement 4 px ; conteneur 1200 px ; grille 12/8/4 colonnes.
**Acceptation** : aucune police Google Fonts ; pas de `style=` ni `<script>` inline (CSP) ; contraste texte ≥ 4,5:1 mesuré.

### Lot 3 — Composants
**Objectif** : composants réutilisables avec tous les états.
**Tâches** : boutons (primaire vert, secondaire contour, tertiaire lien) ; champs (étiquette visible, aide, erreur) ; cartes (projet, événement, article, personne, partenaire) ; navigation desktop et mobile (menu plein écran, Échap, focus restauré) ; bandeau de statut ; visionneuse ; alertes ; fil d'Ariane ; pagination ; filtres.
**Acceptation** : chaque composant a défaut / survol / focus (3 px) / actif / désactivé / chargement / erreur documentés dans `DESIGN_SYSTEM.md`.

### Lot 4 — Pages publiques (structure)
**Objectif** : les 25 URL de `SITEMAP.md` existent, avec le gabarit adapté.
**Tâches** : accueil (séquence de `IMMERSIVE_EXPERIENCE.md` §2), association et sous-pages, actions (5 axes), projets, événements, galerie, actualités, S'engager (hub + 5 parcours), soutenir, contact, mentions, confidentialité, plan du site.
**Acceptation** : toutes les routes répondent 200 ou 404 réel ; pages vides masquées (`EDITORIAL_CONTENT_PLAN.md` §3) ; une seule `h1` par page.

### Lot 5 — Immersion et mouvement
**Objectif** : l'expérience de `IMMERSIVE_EXPERIENCE.md`, sans coût inutile.
**Tâches** :
- Affiche `Spectacle.jpg` en LCP ; vidéo `background_dance1.mp4` chargée par JS seulement si conditions réunies (`preload="none"`, pas de `src` dans le HTML).
- Révélation au défilement uniquement si `html.js` ; `prefers-reduced-motion` coupe tout mouvement non essentiel.
- **Retirer la parallaxe existante** et la remplacer par les séquences narratives de `IMMERSIVE_EXPERIENCE.md` §2 bis (chapitres numérotés, scène pleine largeur avec légende, frise des éditions, filet animé, mots-clés, zoom léger, interactions) — décision validée par le porteur le 29 déc. 2026 : aucune parallaxe continue, mais pas de site statique. Mettre `DECISIONS.md` à jour.
- Visionneuse accessible (focus piégé, flèches, Échap, balayage).
**Acceptation** : test `prefers-reduced-motion` ; vidéo absente en mode économie de données ; zéro erreur console ; au moins trois séquences narratives de §2 bis visibles sur l'accueil, désactivées en reduced motion.

### Lot 6 — Images
**Objectif** : chaque image passe par `MediaService` avec ses métadonnées.
**Tâches** :
- Import via `MediaService::ingest` ; variantes 480/960/1600 WebP q76 ; EXIF/GPS effacés ; noms aléatoires.
- Champs obligatoires avant publication : `alt`, `légende`, `crédit`, `droits`, `consentement`.
- Statuts `unverified` ou `consentement unknown` avec mineur identifiable : **non publiés**.
- `width`/`height`, `srcset`/`sizes` selon `IMAGE_OPTIMIZATION_GUIDELINES.md` §3.
**Acceptation** : poids de la page d'accueil < 1,2 Mo ; aucun visuel sans crédit ; `tests/media_integration.php` exécuté et résultat rapporté.

### Lot 7 — SEO et partage
**Objectif** : `SEO_STRATEGY.md` appliqué.
**Tâches** : `robots.txt`, `sitemap.xml` dynamique, canonical, Open Graph et Twitter cards, JSON-LD (`NGO`/`Organization`, `Event`, `Article`, `BreadcrumbList`, `ImageObject`), titres et descriptions uniques, 301.
**Acceptation** : `sitemap.xml` valide ; aucune page publique sans `title`, description, canonical ; JSON-LD sans champ non confirmé ; `/admin` en `noindex`.

### Lot 8 — Formulaires et parcours
**Objectif** : parcours A à E de `UX_USER_JOURNEYS.md`.
**Tâches** :
- Formulaires dédiés (participer, bénévole, artiste, partenaire, soutenir, école) avec routage vers les adresses de `SITEMAP.md` (adresses **à confirmer** ; en attendant, `contact@patrieart.com` seul).
- CSRF sur tout POST ; limitation de débit ; messages d'erreur dans `UX_USER_JOURNEYS.md` §3 ; page `/contact/merci`.
- Aucune e-mail réelle envoyée pendant la recette (transport de test ou journal).
**Acceptation** : tests de soumission valide / invalide / CSRF absent / débit dépassé ; aucune donnée personnelle dans les logs.

### Lot 9 — Don (HelloAsso)
**Objectif** : orienter vers HelloAsso sans traiter de paiement.
**Tâches** : bouton affiché seulement si `donate.helloasso_url` contient une URL https validée par le porteur (`config.example.php`, `DONATIONS_PLAN.md`) ; lien en nouvel onglet avec `rel="noopener"`.
**Acceptation** : sans URL confirmée, aucun bouton ni lien factice ; texte de repli avec contact.

### Lot 10 — Administration minimale
**Objectif** : l'équipe peut mettre à jour les contenus (lots 1–2 du prompt maître).
**Tâches** : connexion (`/admin/connexion`), mot de passe (`/admin/mot-de-passe`), demandes (`/admin/demandes`), rôles `editor`/`admin`, `AuditLog::write` sur chaque écriture, `Cache-Control: no-store`, `noindex`.
**Acceptation** : CSRF sur tous les POST ; aucune erreur technique visible ; journal d'audit sans mot de passe ni contenu de message.

### Lot 11 — Recette et mise en ligne (sans déploiement)
**Objectif** : préparer la recette, pas déployer.
**Tâches** : exécuter `php tests/run.php`, `tests/media_integration.php`, `tests/crawl.php` ; captures desktop (1440) et mobile (360, 390) ; Lighthouse ; test clavier ; test `prefers-reduced-motion`.
**Acceptation** : rapport `TEST_REPORT.md` mis à jour avec les résultats **réellement obtenus** ; écarts listés ; aucune mise en production.

## 2. Ordre et dépendances

```
Lot 0 → Lot 1 → Lot 2 → Lot 3 → Lot 4 ─┬─> Lot 5
                                       ├─> Lot 6 ─> Lot 7
                                       ├─> Lot 8 ─> Lot 9
                                       └─> Lot 10 (en parallèle des contenus)
                                                  ↓
                                               Lot 11
```

## 3. Format attendu du compte rendu OpenCode (par lot)

1. Fichiers créés / modifiés (chemins).
2. Commandes exécutées et résultats exacts (sortie résumée).
3. Éléments volontairement non faits, avec motif.
4. Écarts par rapport au document de référence.
5. Questions au porteur (une par ligne).

## 4. Critères de validation globaux

- Aucun contenu `BLOQUÉ` affiché ; aucune URL de réseau social non confirmée.
- Aucune photo sans droits ni consentement renseignés.
- Aucune erreur console en navigation ; CSP sans inline.
- Accueil < 1,2 Mo ; LCP mesuré et rapporté (cible < 2,5 s, non garantie tant que non mesurée).
- Les 5 parcours de `UX_USER_JOURNEYS.md` réalisables sans impasse.
- Sur `prefers-reduced-motion`, aucun mouvement non essentiel.

## 5. Ce que OpenCode ne doit pas faire

- Ajouter une image générée, une banque d'images ou un visuel « illustratif ».
- Créer un témoignage, une statistique ou un partenaire.
- Ajouter de la parallaxe, du WebGL, des particules, un curseur personnalisé, un son automatique.
- Recréer le logo ou modifier sa forme ; utiliser la version vectorielle fournie uniquement.
- Renommer, déplacer ou écraser une photo originale.
