# PROJECT_HANDOFF — MÉMOIRE OPÉRATIONNELLE DU PROJET PATRIE ART

Mis à jour : 29 décembre 2026 (session Claude — consolidation documentaire P0, décisions parallaxe et classement des contradictions)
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
| P0 — Documentation stratégique | 10 documents P0 + 5 documents photo (addendum) | **Rédigés, consolidés et commités** (`ed40015`, 29 déc. 2026) ; relecture porteur partielle : parallaxe et classement des contradictions validés |
| P1 — Audit du dépôt et du visuel | `AUDIT_INITIAL.md`, `CONTENT_INVENTORY.md`, `PHOTOGRAPHIC_ASSET_CATALOG.md` | Fait |
| P2 — Implémentation code | Lots 0 à 11 de `OPEN_CODE_IMPLEMENTATION_PLAN.md` | **Envisagée** — aucune modification de code dans cette session |
| P3 — Recette | Tests + captures | À faire (après implémentation) |

**Aucun code n'a été modifié dans cette session.** Les 16 nouveaux documents Markdown et les 2 fichiers modifiés (`AGENTS.md`, `docs/DECISIONS.md`) ont été commités le 29 déc. 2026 dans `ed40015` sur `feature/site-complet` ; `git status --short` est vide après le commit.

## 3. Branche et référence Git

- Branche courante : `feature/site-complet`
- Dernier commit de référence : `ed40015` (29 déc. 2026) — docs: consolidation P0 (10 livrables P0 + 5 documents photo + handoff + AGENTS.md + DECISIONS.md). Commit de base du code applicatif : `4b607b9` (22 déc. 2026).
- Branche `main` : **ne jamais pousser ni fusionner sans validation explicite du porteur**.
- Fichiers non suivis : aucun après `ed40015` (`git status --short` vide).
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
| `docs/SOCIAL_MEDIA_ECOSYSTEM.md` | Présences constatées (aucune URL confirmée), règles, gouvernance | Rédigé |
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

### 5.5 Consolidation du 29 déc. 2026
- Décision porteur : **aucune parallaxe continue en V1** ; immersion par storytelling visuel, scrollytelling, séquences narratives, transitions et interactions (`IMMERSIVE_EXPERIENCE.md` §2 bis, `CREATIVE_DIRECTION.md` §4, `DECISIONS.md`).
- 14 contradictions classées en 3 niveaux dans `FACT_CHECK_REGISTER.md` §5 : bloquantes (7), produit (3), non bloquantes (3) ; la graphie du nom (#14) est résolue.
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
| Contradictions | 14 contradictions classées : 7 bloquantes (5 résolues, 1 à arbitrer, 2 non confirmées), 3 produit, 3 non bloquantes, 1 résolue | `FACT_CHECK_REGISTER.md` §5 (29 déc. 2026) |

## 8. Problèmes et points bloquants

### 8.1 Bloquants pour la publication (contenu)
- Statut juridique, RCCM, adresse du siège : **non fournis** → mentions légales incomplètes.
- Téléphones : non confirmés → non affichés.
- Réseaux sociaux : aucune URL confirmée → aucun lien affiché.
- Chronologie acte/édition de la Nuit du Patrimoine : **non tranchée** ; résolution recommandée dans `FACT_CHECK_REGISTER.md` §5.1 (#3) : publier par année + thème + lieu sans numéro tant que le porteur n'a pas fourni la correspondance.
- Témoignages nominatifs absents → aucun témoignage publié.
- Articles d'actualité réels absents → section à masquer tant qu'il n'y en a pas deux.

### 8.2 Bloquants pour les images
- Originaux pleine résolution : non inspectés (226 miniatures sur 370 fichiers seulement).
- Accords photographes filigranés (PHOTOGRAPHE.MW, PHOTOSTORIE.MW, ADLIART, studio équipe) : à obtenir.
- Consentement des mineurs : `unknown` sur une grande partie des photos.
- Fichier vectoriel du logo : à demander (logo reconstitué depuis la charte).

### 8.3 Points techniques à traiter par OpenCode
- **Parallaxe** : décision tranchée (aucune parallaxe continue). Au lot 5 : retirer les effets de parallaxe existants et implémenter au moins trois séquences narratives de `IMMERSIVE_EXPERIENCE.md` §2 bis (chapitres numérotés, scène pleine largeur avec légende, frise des éditions, filet animé, mots-clés, zoom léger).
- `docs/GITHUB_Tok.txt` (hors dépôt) : jeton à révoquer ; **ne jamais lire, reproduire ni committer** ce fichier.
- Vérifier le site actuel (chiffres à `0` dans le HTML) avant d'affirmer ce constat en SEO.

## 9. Tests exécutés et résultats

| Test | Commande | Résultat | Date |
|---|---|---|---|
| État Git (avant commit) | `git branch --show-current`, `git status --short` | Branche `feature/site-complet` ; 16 fichiers non suivis (`??`) dans `docs/` + `AGENTS.md` modifié (` M`) ; aucun ignoré | 29 déc. 2026 |
| État Git (après commit) | `git status --short`, `git log -1 --oneline` | `git status --short` vide (arbre propre) ; `git log -1` → `ed40015 docs: consolidation P0…` | 29 déc. 2026 |
| Vérification handoff suivi | `git ls-files docs/PROJECT_HANDOFF.md` | `docs/PROJECT_HANDOFF.md` suivi ; `git check-ignore` → non ignoré | 29 déc. 2026 |
| Greps de cohérence docs | voir §5.3 | Conformes (aucun résidu) | 29 déc. 2026 |
| Greps parallaxe | `grep -n -i parallax` sur les docs | Toutes les mentions alignées sur la décision du 29 déc. 2026 | 29 déc. 2026 |
| Suite PHP | `php tests/run.php` | **Non relancé** (modification documentaire uniquement). Dernier résultat disponible : **45 vérifications OK** ; `tests/crawl.php` : 69 URL, 40 pages HTML, aucun lien cassé ; Lighthouse accueil : accessibilité 100, bonnes pratiques 100, SEO 100 ; charge initiale 227 Ko hors vidéo (`TEST_REPORT.md`, section du 22 déc. 2026, commit `4b607b9`) | 22 déc. 2026 |

## 10. Prochaines actions prioritaires (dans l'ordre)

1. **Porteur** : répondre aux validations restantes (`FACT_CHECK_REGISTER.md` §7) — en priorité l'arbitrage unique sur la numérotation NDP, le statut juridique/RCCM/adresse, les téléphones, HelloAsso, les réseaux.
2. **Porteur** : valider la promesse de marque, la direction par page et les séquences de scrollytelling.
3. **Claude** : mettre à jour les docs après ces réponses ; aucune nouvelle validation n'est demandée pour la parallaxe ni pour la graphie du nom (tranchées).
4. **OpenCode** : exécuter les lots 0 à 11 de `OPEN_CODE_IMPLEMENTATION_PLAN.md` — commencer par les lots 0 à 3 (état, contenus sourcés, tokens, composants), puis le lot 5 (immersion : retrait de la parallaxe + séquences narratives), puis le lot 6 (images). Rendre compte selon le format du §3 du plan ; mettre à jour `TEST_REPORT.md` et ce fichier après chaque lot.
5. **Claude** : revue lot par lot avec `QUALITY_REVIEW.md` §3.

## 11. Ce qui reste attendu du porteur (liste courte)

- Arbitrage unique : chronologie Nuit du Patrimoine (acte ↔ édition, années, lieux, chiffres par édition).
- Statut juridique, RCCM, adresse, hébergeur (et année du siège en France).
- Téléphones confirmés ; page HelloAsso confirmée ; réseaux sociaux officiels.
- Date de mise à jour du dossier institutionnel ; accord de publication de la devise et des valeurs.
- Graphie officielle du fondateur ; accords individuels équipe (nom + photo).
- Justificatifs des distinctions ; accord d'usage des logos de partenaires.
- Autorisations photo (mineurs, photographes filigranés) ; registre de consentement.
- Fichier vectoriel du logo ; accès aux originaux Drive retenus.
- Affiche ateliers : le Gmail et le téléphone affichés sont-ils encore valides ?
- Décision sur les analytics ; participants aux tests utilisateurs.

*La parallaxe et la graphie du nom ne sont plus dans cette liste : tranchées le 29 déc. 2026.*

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
