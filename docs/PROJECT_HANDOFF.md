# PROJECT_HANDOFF — MÉMOIRE OPÉRATIONNELLE DU PROJET PATRIE ART

Mis à jour : 30 décembre 2026 (OpenCode — correction ciblée mobile appliquée : hamburger sans cercle, hero hiérarchisé (1 CTA + lien discret, cue supprimée), boutons uniformes 52 px, retours « Tous les … » au-dessus du titre ; 76 tests OK, crawl propre, captures navigateur réel. Restent : émulation exacte 360 px à l’œil, Lighthouse externe, base MySQL/import photos, arbitrage numéros 656/693)
Rôle de ce fichier : **point d'entrée unique** pour tout agent (Claude, OpenCode, autre) qui reprend le projet. Il ne remplace pas les documents de référence ; il dit où en est le projet, ce qui est fait, ce qui reste, et ce qui bloque.
Règle : toute affirmation marquée « fait » a une preuve ; « testé » signifie qu'une commande ou un contrôle a réellement été exécuté. Le reste est « envisagé » ou « à faire ».

---

## 1. Vision et objectifs

- **Client** : PATRIE ART, association culturelle fondée en **2011** (date arbitrée par le porteur le 6 déc. 2026), Douala (Cameroun) et présence en France. Domaine : `patrieart.com`.
- **Objectif** : site institutionnel immersif de niveau « award », multipage, en PHP 8.0 natif + MySQL, éditable par l'équipe, rapide sur mobile camerounais, avec des contenus **sourcés** et des photos **réelles**.
- **Concept créatif** : « Le geste et la mémoire » (`docs/DESIGN_DIRECTION.md`, `docs/CREATIVE_DIRECTION.md`).
- **Boucle de travail** : Claude définit (docs, specs, revue) → OpenCode implémente → Claude vérifie (`docs/QUALITY_REVIEW.md`) → OpenCode corrige → Claude valide.

## 2. État d'avancement (au 29 déc. 2026)

| Phase | Contenu | État |
|---|---|---|
| P0 — Documentation stratégique | 10 documents P0 + 5 documents photo (addendum) | **Rédigés, consolidés et commités** (`ed40015`, 29 déc. 2026) ; correction du 29 déc. 2026 : 14 contradictions = 4 résolues + 10 ouvertes ; coordonnées officielles du porteur enregistrées dans le registre |
| P1 — Audit du dépôt et du visuel | `AUDIT_INITIAL.md`, `CONTENT_INVENTORY.md`, `PHOTOGRAPHIC_ASSET_CATALOG.md` | Fait |
| P2 — Implémentation code | Lots 0 à 11 de `OPEN_CODE_IMPLEMENTATION_PLAN.md` | **Lots 0 à 11 implémentés + passe de finition UX/UI mobile-first** (30 déc. 2026, OpenCode) : hamburger animé, View Transitions natives, retour en haut/contextuel, favicons transparents multi-tailles. Tests : 67 OK, crawl 72 URL/44 pages sans lien cassé, navigateur réel OK. Reste : recette visuelle mobile porteur (360/390 px), Lighthouse externe, import photos en base (MySQL local à démarrer) |
| P3 — Recette | Tests + captures | À faire (après implémentation) |

**Session Claude (29 déc.) : aucun code modifié.** Les 16 nouveaux documents Markdown et les 2 fichiers modifiés (`AGENTS.md`, `docs/DECISIONS.md`) ont été commités le 29 déc. 2026 dans `ed40015` sur `feature/site-complet` ; `git status --short` est vide après le commit.

## 3. Branche et référence Git

- Branche courante : `feature/site-complet`
- Dernier commit de référence : `da7138b` (29 déc. 2026, correction Claude) — décompte des contradictions, parallaxe retirée des points en attente, coordonnées officielles. Commit code précédent : `c850ae3` (OpenCode) — lots 0 à 3. Commit doc précédent : `ed40015` (consolidation P0).
- Commit de base du code applicatif : `4b607b9` (22 déc. 2026).
- Branche `main` : **ne jamais pousser ni fusionner sans validation explicite du porteur**.
- Fichiers non suivis : aucun (`git status --short` ne montre que la correction documentaire en cours : `docs/FACT_CHECK_REGISTER.md` et ce fichier).
- Le handoff est suivi par Git (vérifié : `git ls-files docs/PROJECT_HANDOFF.md` → `docs/PROJECT_HANDOFF.md`) et n'est pas ignoré (`.gitignore` ne contient aucun motif `docs/` ni `*.md`).

## 4. Fichiers de référence (lire dans cet ordre)

1. `AGENTS.md` — règles de travail pour tous les agents.
2. `docs/PROJECT_HANDOFF.md` — ce fichier.
3. `docs/MASTER_PROMPT_OPENCODE.md` — état du projet, contraintes techniques, lots.
4. `docs/AUDIT_INITIAL.md`, `docs/CONTENT_INVENTORY.md` — faits et conflits.
5. `docs/DESIGN_DIRECTION.md`, `docs/DESIGN_SYSTEM.md`, `docs/CREATIVE_DIRECTION.md` — direction artistique.
6. `docs/SITEMAP.md`, `docs/EDITORIAL_CONTENT_PLAN.md`, `docs/CONTENT_COPYWRITING_STRATEGY.md` — contenu et pages.
7. `docs/FACT_CHECK_REGISTER.md` — **avant d'écrire tout chiffre, date, nom ou partenaire**.
8. `docs/PHOTOGRAPHIC_*`, `docs/VISUAL_ASSET_SELECTION.md`, `docs/IMAGE_*` — photos, droits, optimisation.
9. `docs/IMMERSIVE_EXPERIENCE.md`, `docs/UX_USER_JOURNEYS.md`, `docs/SEO_STRATEGY.md`, `docs/SOCIAL_MEDIA_ECOSYSTEM.md`.
10. `docs/OPEN_CODE_IMPLEMENTATION_PLAN.md`, `docs/QUALITY_REVIEW.md` — ce qu'OpenCode fait et comment Claude vérifie.

## 5. Travail réalisé dans cette session (preuves)

### 5.1 Livrables P0 rédigés (créés, non suivis Git)
| Fichier | Contenu clé | Vérifié ? |
|---|---|---|
| `docs/CREATIVE_DIRECTION.md` | Concept, personnalité, palette, typo, mouvement, son, direction par page | Relu (corrections d'orthographe et de lieux effectuées) |
| `docs/FACT_CHECK_REGISTER.md` | 14 contradictions listées (`grep -c` exécuté), colonnes CLAIM/SOURCE/DATE/NIVEAU/STATUT/VALIDATION | Table vérifiée par grep |
| `docs/EDITORIAL_CONTENT_PLAN.md` | Piliers, contenus à produire, matrice des pages (objectif/audience/contenu/mots-clés/CTA/média), calendrier | Rédigé |
| `docs/IMMERSIVE_EXPERIENCE.md` | Séquence d'accueil, catalogue de mouvements autorisés, vidéo, son, budgets | Rédigé |
| `docs/CONTENT_COPYWRITING_STRATEGY.md` | Ton, lexique, gabarits, microcopies, interdits | Rédigé |
| `docs/SEO_STRATEGY.md` | Thèmes de mots-clés, balises, JSON-LD, technique, mesure | Rédigé |
| `docs/SOCIAL_MEDIA_ECOSYSTEM.md` | Présences, règles, gouvernance ; Facebook et LinkedIn confirmés le 29 déc. 2026 | Rédigé |
| `docs/UX_USER_JOURNEYS.md` | 6 personas-hypothèses, 5 parcours, flux de tâches, décisions issues d'`UX_RESEARCH.md` | Rédigé |
| `docs/OPEN_CODE_IMPLEMENTATION_PLAN.md` | Lots 0 à 11, critères d'acceptation, interdits | Rédigé |
| `docs/QUALITY_REVIEW.md` | État des livrables, grille documentaire (D1–D10), grille d'implémentation (3.1–3.10), verdicts | Rédigé |

### 5.2 Livrables photo (addendum) rédigés dans la session précédente
`docs/PHOTOGRAPHIC_ASSET_CATALOG.md`, `docs/VISUAL_ASSET_SELECTION.md`, `docs/PHOTOGRAPHIC_DIRECTION.md`, `docs/IMAGE_OPTIMIZATION_GUIDELINES.md`, `docs/IMAGE_RIGHTS_AND_CREDITS.md`.

### 5.3 Contrôles réellement exécutés (sessions des 28 et 29 déc. 2026)
- `git branch --show-current` → `feature/site-complet` ; `git status --short` (28 déc.) → 15 fichiers `??` dans `docs/` ; le 29 déc. avant commit : 16 `??` dans `docs/` + `AGENTS.md` modifié.
- `git ls-files docs/PROJECT_HANDOFF.md` → suivi ; `git check-ignore` → non ignoré ; `.gitignore` sans motif `docs/` ni `*.md`.
- `git status --short` après le commit `ed40015` → vide.
- Grep des fautes/incohérences dans les 10 docs P0 → aucun résidu.
- Grep des chiffres non sourcés (`500+`, `30+`, `43 %`, `11 collaborateurs`) → seul cas : mention explicite dans `CONTENT_COPYWRITING_STRATEGY.md` interdisant l'usage non sourcé.
- Grep des URL dans les 15 docs → 2 seulement : HelloAsso (marquée « à valider ») et le lien Drive de l'audit (source interne).
- Grep des `style=`/`onclick=` → présents uniquement dans `MASTER_PROMPT_OPENCODE.md` comme interdiction CSP.

### 5.4 Non fait dans cette session
- Aucune modification de code applicatif, aucune migration, aucun test PHP relancé (modification documentaire uniquement ; derniers résultats disponibles : 22 déc. 2026, voir §9).
- Aucune relecture complète du porteur (validation partielle : parallaxe et classement des contradictions, 29 déc. 2026).
- Aucun entretien utilisateur réalisé (personas = hypothèses).

### 5.6 Session OpenCode du 29 déc. 2026 — lots 0 à 3 (preuves)
- Lot 0 : branche `feature/site-complet`, arbre propre, `legacy/send-mail.php` présent, baseline 45 tests OK avant modification. **GO** pour la suite (voir §10).
- Lot 1 : `app/Domain/SiteContent.php` — chaque enregistrement porte `source`, `date_source`, `statut_verification` ; filtrage `publies()` (les À VALIDER restent dans le fichier, jamais rendus). Concrètement retirés de la publication : projet + article « Bâtir le Commun » (budget/périmètre À VALIDER — fiche publique → 404, vérifié par test), distinctions 2017/2020 et Prix PISCA (À VALIDER), indicateur « 9 éditions » (remplacé par « 53 grands ateliers », PUBLIABLE), mentions « acte 9 » remplacées par « édition de mai 2025 » (année+thème, en attendant l'arbitrage acte↔édition du porteur), photo « PA NPD X (1) » (enfants, consentement unknown) retirée de l'album Ateliers. Chiffres affichés : source + date désormais rendues (« Source : … · mai 2025 / non daté »).
- Lot 2 : `tokens.css` — échelle 14/16/18/22/32/48/72 px ; contrastes mesurés par script exécuté : 8/8 paires ≥ 4,5:1 (détail dans `TEST_REPORT.md`).
- Lot 3 : `components.css` — menu mobile **plein écran**, état `aria-busy` des boutons, composants pagination et carte personne ajoutés ; états de tous les composants documentés dans `DESIGN_SYSTEM.md` §8. Parallaxe retirée partout (9 attributs démo supprimés des gabarits, bloc JS et règle CSS morte retirés — avance du lot 5, décision porteur du 29 déc.).
- Tests : `php tests/run.php` → **54 vérifications OK** ; `php -l` OK sur les fichiers modifiés. Crawl/Lighthouse non relancés (voir `TEST_REPORT.md`, section 29 déc.).
- **Écart signalé** : la Fondation SGMC est classée À VALIDER dans `FACT_CHECK_REGISTER.md` mais confirmée par le porteur dans le prompt maître (§3). Décision porteur conservée (SGMC reste affichée) en attendant sa réponse — question listée §11.
- **Lots 4 à 11 (29 déc. 2026)** : `/sengager/{participer,benevole,artiste,partenaire,ecole,soutenir}` (pages dédiées → formulaire unique pré-rempli) ; coordonnées du registre commité (`693…`/`95 57…`, adresse « après Hôtel Le Select », attestation MINAC) — le `656…` du message porteur n’est **pas** publié (registre : à confirmer) ; HelloAsso rendu depuis la valeur confirmée ; `BreadcrumbList` JSON-LD + `sameAs` ; sitemap/plan du site sur source unique ; helper `media-img.php` (srcset si variantes `uploads/`). Séquences narratives §2 bis en place (chapitres, scène pleine largeur, filet). Tests : **67 OK**, crawl **69 URL / 44 pages / 0 lien cassé**, navigateur réel OK (vidéo en lecture, scène visible). **Non vérifié** : mobile 360 px à l’œil, Lighthouse (indisponible ici), `media_integration.php` (MySQL local arrêté). Point de contrôle fin de lot 5 = **GO** (détail `TEST_REPORT.md`, section 29 déc.).
- Fichiers modifiés : `app/Domain/SiteContent.php`, `app/Http/PageController.php`, `app/Core/Request.php` (inchangé ce lot), gabarits `app/Views/pages/{home,association,axe,article,evenement,projet,soutenir,partenaires}.php`, `assets/css/{tokens,components}.css`, `assets/js/site.js`, `tests/run.php`, `docs/{DESIGN_SYSTEM,TEST_REPORT,PROJECT_HANDOFF}.md`.

### 5.5 Consolidation du 29 déc. 2026
- Décision porteur : **aucune parallaxe continue en V1** ; immersion par storytelling visuel, scrollytelling, séquences narratives, transitions et interactions (`IMMERSIVE_EXPERIENCE.md` §2 bis, `CREATIVE_DIRECTION.md` §4, `DECISIONS.md`).
- 14 contradictions classées dans `FACT_CHECK_REGISTER.md` §5 : **4 résolues** (§5.0 : #1 création, #2 participants, #13 parallaxe, #14 graphie) et **10 ouvertes** (§5.1 bloquantes ×4 : #3–#6 ; §5.2 produit ×3 : #10–#12 ; §5.3 non bloquantes ×3 : #7–#9). Aucune contradiction ajoutée ni retirée depuis l'audit initial.
- Commit `ed40015` : 18 fichiers (16 ajoutés, 2 modifiés), 1950 insertions, sur `feature/site-complet` ; `git status --short` vide après commit.

## 6. Fichiers récemment modifiés / ajoutés

Commit `ed40015` (29 déc. 2026) — tous suivis désormais :
```
docs/CREATIVE_DIRECTION.md
docs/FACT_CHECK_REGISTER.md
docs/EDITORIAL_CONTENT_PLAN.md
docs/IMMERSIVE_EXPERIENCE.md
docs/CONTENT_COPYWRITING_STRATEGY.md
docs/SEO_STRATEGY.md
docs/SOCIAL_MEDIA_ECOSYSTEM.md
docs/UX_USER_JOURNEYS.md
docs/OPEN_CODE_IMPLEMENTATION_PLAN.md
docs/QUALITY_REVIEW.md
docs/PHOTOGRAPHIC_ASSET_CATALOG.md
docs/VISUAL_ASSET_SELECTION.md
docs/PHOTOGRAPHIC_DIRECTION.md
docs/IMAGE_OPTIMIZATION_GUIDELINES.md
docs/IMAGE_RIGHTS_AND_CREDITS.md
```
Modifiés dans le même commit : `AGENTS.md` (pointe vers le handoff), `docs/DECISIONS.md` (décision parallaxe du 29 déc. 2026).
`docs/PHOTOGRAPHIC_ASSET_CATALOG.md` reste trop volumineux pour être recopié ici ; le lire directement.

## 7. Décisions à conserver (ne pas remettre en question sans raison documentée)

| Décision | Valeur | Source |
|---|---|---|
| Date de création | **2011** | Porteur, 6 déc. 2026 |
| Contact officiel | `contact@patrieart.com` | Porteur, 6 déc. 2026 |
| Règle des chiffres | Retenir la plus grande valeur **sourcée par écrit**, avec source et date | Porteur, 6 déc. 2026 |
| Graphie prioritaire | **PATRIE ART** (variantes « Patrie Art », « Patrie'Art » déclarées) | `DESIGN_DIRECTION.md` |
| Concept | « Le geste et la mémoire » | `DESIGN_DIRECTION.md` |
| Palette | `#432918`, `#2A7C05`, `#FAF6EE`, `#F0E6D6`, `#C98A4B`, `#6B6256`, `#A32020` | `DESIGN_DIRECTION.md` (validée) |
| Typo | Fraunces (titres) + Figtree (texte), auto-hébergées | `DESIGN_DIRECTION.md` |
| Son | Aucun au chargement ; activation sur clic | Directive, `IMMERSIVE_EXPERIENCE.md` |
| Mouvement | `prefers-reduced-motion` respecté ; pas de WebGL/particules | Directive, `CREATIVE_DIRECTION.md` |
| Vidéo | `background_dance1.mp4` différée, affiche `Spectacle.jpg` | `DECISIONS.md`, 22 déc. 2026 |
| HelloAsso | Bouton affiché seulement si URL confirmée | `DECISIONS.md`, 22 déc. 2026 |
| Photos | Uniquement via `MediaService` ; jamais d'IA/banque d'images ; originaux préservés | Directive + addendum |
| Photos filigranées / presse / mineurs | Crédit ou exclusion ; plan large ou autorisation | `IMAGE_RIGHTS_AND_CREDITS.md` |
| Parallaxe | **Aucune parallaxe continue en V1** (décision porteur, 29 déc. 2026) ; immersion par storytelling visuel, scrollytelling, séquences narratives, transitions et interactions (`IMMERSIVE_EXPERIENCE.md` §2 bis) | Porteur, 29 déc. 2026 ; `DECISIONS.md` |
| Contradictions | 14 lignes : **4 résolues** (#1, #2, #13, #14) et **10 ouvertes** (#3–#6 bloquantes, #10–#12 produit, #7–#9 non bloquantes) | `FACT_CHECK_REGISTER.md` §5 (29 déc. 2026) |
| Coordonnées officielles | Adresse : « Douala Ange Raphael Fin Goudron après Hôtel Le Select » ; tél. : `+237 693 06 08 66` / `+33 6 95 57 50 56` ; HelloAsso `https://www.helloasso.com/associations/patrie-art` ; Facebook `https://www.facebook.com/patrieart/` ; LinkedIn `https://cm.linkedin.com/in/patrie-art-cameroun-69bb31215` (URL à vérifier avant mise en ligne) | Porteur, 29 déc. 2026 |

## 8. Problèmes et points bloquants

### 8.1 Bloquants pour la publication (contenu)
- Statut juridique, RCCM : **non fournis** → mentions légales incomplètes. Adresse, téléphones, HelloAsso, Facebook et LinkedIn sont confirmés par le porteur le 29 déc. 2026 (registre §3).
- Téléphone `+237 6 56 85 58 22` (page Facebook) et `+237 699 336 963` (affiche ateliers) : à confirmer comme contacts publics.
- LinkedIn : URL fournie par le porteur, à tester avant mise en ligne.
- Chronologie acte/édition de la Nuit du Patrimoine : **non tranchée** ; résolution recommandée dans `FACT_CHECK_REGISTER.md` §5.1 (#3) : publier par année + thème + lieu sans numéro tant que le porteur n'a pas fourni la correspondance.
- Témoignages nominatifs absents → aucun témoignage publié.
- Articles d'actualité réels absents → section à masquer tant qu'il n'y en a pas deux.

### 8.2 Bloquants pour les images
- Originaux pleine résolution : non inspectés (226 miniatures sur 370 fichiers seulement).
- Accords photographes filigranés (PHOTOGRAPHE.MW, PHOTOSTORIE.MW, ADLIART, studio équipe) : à obtenir.
- Consentement des mineurs : `unknown` sur une grande partie des photos.
- Fichier vectoriel du logo : à demander (logo reconstitué depuis la charte).

### 8.3 Points techniques à traiter par OpenCode
- **Parallaxe** : décision tranchée (aucune parallaxe continue) et **effets retirés le 29 déc. 2026** (lots 0-3 OpenCode, avance du lot 5). Reste au lot 5 : implémenter au moins trois séquences narratives de `IMMERSIVE_EXPERIENCE.md` §2 bis (chapitres numérotés, scène pleine largeur avec légende, frise des éditions, filet animé, mots-clés, zoom léger).
- `docs/GITHUB_Tok.txt` (hors dépôt) : jeton à révoquer ; **ne jamais lire, reproduire ni committer** ce fichier.
- Vérifier le site actuel (chiffres à `0` dans le HTML) avant d'affirmer ce constat en SEO.

## 9. Tests exécutés et résultats

| Test | Commande | Résultat | Date |
|---|---|---|---|
| État Git (avant commit) | `git branch --show-current`, `git status --short` | Branche `feature/site-complet` ; 16 fichiers non suivis (`??`) dans `docs/` + `AGENTS.md` modifié (` M`) ; aucun ignoré | 29 déc. 2026 |
| État Git (après commit) | `git status --short`, `git log -1 --oneline` | `git status --short` vide (arbre propre) ; `git log -1` → `ed40015 docs: consolidation P0…` | 29 déc. 2026 |
| Vérification handoff suivi | `git ls-files docs/PROJECT_HANDOFF.md` | `docs/PROJECT_HANDOFF.md` suivi ; `git check-ignore` → non ignoré | 29 déc. 2026 |
| Greps de cohérence docs | voir §5.3 | Conformes (aucun résidu) | 29 déc. 2026 |
| Greps parallaxe | `grep -n -i parallax` sur les docs | Toutes les mentions alignées sur la décision du 29 déc. 2026 ; #13 rangée en §5.0 (résolues) du registre | 29 déc. 2026 |
| Décompte contradictions | contrôle automatisé sur `FACT_CHECK_REGISTER.md` §5 | 14 lignes (#1 à #14), 0 doublon, 4 résolues + 10 ouvertes (4 + 3 + 3) | 29 déc. 2026 |
| Registre après `c850ae3` | `git status --short` | Seule la correction documentaire (`docs/FACT_CHECK_REGISTER.md`, `docs/PROJECT_HANDOFF.md`) est modifiée | 29 déc. 2026 |
| Suite PHP | `php tests/run.php` | **54 vérifications OK** (lots 0-3 : routes, aucun contenu À VALIDER rendu, 404 sur fiche à valider, parallaxe absente, CSP) ; `php -l` OK sur fichiers modifiés ; contrastes 8/8 ≥ 4,5:1 (script temporaire mesurant les paires des jetons) | 29 déc. 2026 |
| Suite PHP (historique) | `php tests/run.php` | 45 vérifications OK ; `tests/crawl.php` : 69 URL, 40 pages HTML, aucun lien cassé ; Lighthouse accueil : accessibilité 100, bonnes pratiques 100, SEO 100 ; charge initiale 227 Ko hors vidéo (`TEST_REPORT.md`, section du 22 déc. 2026, commit `4b607b9`) | 22 déc. 2026 |

## 10. Prochaines actions prioritaires (dans l'ordre)

1. **Porteur** : répondre aux validations restantes (`FACT_CHECK_REGISTER.md` §7) — en priorité l'arbitrage unique sur la numérotation NDP, puis le statut juridique/RCCM.
2. **Porteur** : valider la promesse de marque, la direction par page et les séquences de scrollytelling.
3. **Claude** : mettre à jour les docs après ces réponses ; aucune nouvelle validation n'est demandée pour la parallaxe ni pour la graphie du nom (tranchées).
4. **OpenCode** : lots 0 à 11 **implémentés** + finition UX/UI mobile-first **faite** (30 déc. 2026). Reste côté recette : démarrer MySQL local et rejouer `tests/media_integration.php` + `database/import-photos.php`, contrôle visuel mobile (360/375/390 px) à l’œil et Lighthouse externe, arbitrage des numéros 656/696/751 vs 693/95 57. Revue Claude selon `QUALITY_REVIEW.md` §3.
   - **Passe de finition (30 déc.)** : menu hamburger 3 barres → croix, cascade des liens, fermeture plus rapide, verrouillage du scroll ; View Transitions natives (repli naturel, reduced-motion coupé) — ni Barba ni Lenis ; bouton « Retour en haut » + liens « Retour aux … » sur les détails (historique/filtres natifs conservés) ; hover-only neutralisé sur tactile ; favicons SVG/PNG/ICO transparents depuis le symbole officiel. Preuves : `TEST_REPORT.md` (section 30 déc.), crawl 72 URL propre, navigateur réel sans erreur console. Non vérifié : émulation 360 px à l’œil, Lighthouse.
   - **Recette finale (30 déc.)** : contrôles réalisés vs restants dans `TEST_REPORT.md` (section « Recette finale »). Réalisés : favicon mesuré (48×48, 1 670 px transparents, aucun fond blanc), retour contextuel + filtre `?axe=` conservé, menu Échap/verrouillage, formulaire (CSRF/honeypot, aucun envoi), reduced-motion présent en CSS/JS (émulation restant à faire), 8 tests de régression ajoutés (**75 OK**), crawl propre. Restants : inspection visuelle 360/390 px, Lighthouse, MySQL/import photos, arbitrage numéros. Aucun défaut bloquant ; aucun changement de code applicatif pendant la recette.
   - **GO/NO-GO du lot 0 (29 déc. 2026)** : GO — dépôt propre et testé (45→54 vérifications), architecture viable telle quelle, aucun bloquant technique ; seuls blocages = informations métier en attente du porteur (§11), traitées par non-publication.
5. **Claude** : revue lot par lot avec `QUALITY_REVIEW.md` §3.

## 11. Ce qui reste attendu du porteur (liste courte)

- Arbitrage unique : chronologie Nuit du Patrimoine (acte ↔ édition, années, lieux, chiffres par édition).
- Statut juridique, RCCM, hébergeur (et année du siège en France).
- Téléphone `+237 6 56 85 58 22` : contact public ou non ?
- Date de mise à jour du dossier institutionnel ; accord de publication de la devise et des valeurs.
- Graphie officielle du fondateur ; accords individuels équipe (nom + photo).
- Justificatifs des distinctions ; accord d'usage des logos de partenaires.
- Fondation SGMC : confirmer le statut actif du partenariat (registre P0 = À VALIDER ; prompt maître = confirmé — écart signalé le 29 déc. 2026, SGMC reste affichée en attendant).
- Autorisations photo (mineurs, photographes filigranés) ; registre de consentement.
- Fichier vectoriel du logo ; accès aux originaux Drive retenus.
- Affiche ateliers : le Gmail et le téléphone affichés sont-ils encore valides ?
- Décision sur les analytics ; participants aux tests utilisateurs.

*Ne sont plus dans cette liste car tranchés ou confirmés le 29 déc. 2026 : parallaxe, graphie du nom, adresse, téléphones `+237 693 06 08 66` / `+33 6 95 57 50 56`, HelloAsso, Facebook, LinkedIn. La parallaxe n'est pas un point en attente : c'est une consigne d'implémentation (lot 5) déjà partiellement appliquée (`c850ae3`).*

## 12. Protocole de reprise (obligatoire pour tout nouvel agent)

1. Lire ce fichier en entier.
2. Lire `AGENTS.md` puis `docs/MASTER_PROMPT_OPENCODE.md`.
3. Vérifier l'état réel : `git branch --show-current`, `git log --oneline -3`, `git status --short`.
4. Vérifier ce qui est annoncé « fait » ou « en cours » si nécessaire (lire les fichiers cités).
5. Identifier la prochaine action prioritaire (§10) et continuer dans la direction définie.
6. Après intervention : mettre à jour ce fichier (§2, §5, §6, §9, §10) avec des faits vérifiés.

### Format de mise à jour de ce fichier
- Changer la ligne « Mis à jour » avec la date et l'agent.
- Ajouter une ligne dans §2 pour tout changement d'état (fait / testé / envisagé).
- Ajouter dans §5 ce qui a été fait avec la preuve ; dans §9 les tests réellement exécutés et leur résultat exact.
- Ne jamais marquer « terminé » sans test ou vérification correspondante.
- Ne jamais supprimer une décision validée sans noter la raison et la conséquence.
