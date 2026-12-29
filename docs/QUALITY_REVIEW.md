# REVUE QUALITÉ — PATRIE ART (grille de validation)

Statut : version 1 — 28 décembre 2026
Objet : grille que Claude utilise pour vérifier le travail d'OpenCode (livrables documentaires à ce stade, puis implémentation).
Règle : une case n'est cochée que si le contrôle a été **effectivement exécuté** ; sinon « non vérifié ».

---

## 1. État des livrables documentaires (28 déc. 2026)

| Document | Lot | Statut | Points ouverts |
|---|---|---|---|
| `CREATIVE_DIRECTION.md` | P0 | Rédigé | Promesse de marque, parallaxe, direction par page |
| `FACT_CHECK_REGISTER.md` | P0 | Rédigé | 14 contradictions, validations porteur |
| `EDITORIAL_CONTENT_PLAN.md` | P0 | Rédigé | Matrice des pages, Actualités sans article |
| `IMMERSIVE_EXPERIENCE.md` | P0 | Rédigé | Vidéo, son, parallaxe |
| `CONTENT_COPYWRITING_STRATEGY.md` | P0 | Rédigé | Témoignages, mentions légales |
| `SEO_STRATEGY.md` | P0 | Rédigé | Search Console, domaine |
| `SOCIAL_MEDIA_ECOSYSTEM.md` | P0 | Rédigé | Comptes officiels non confirmés |
| `UX_USER_JOURNEYS.md` | P0 | Rédigé | Tests utilisateurs non menés |
| `OPEN_CODE_IMPLEMENTATION_PLAN.md` | P0 | Rédigé | Lots à exécuter après validation |
| `QUALITY_REVIEW.md` | P0 | Rédigé (ce document) | — |
| `PHOTOGRAPHIC_ASSET_CATALOG.md` | Addendum | Rédigé | Originaux non examinés (miniatures seulement) |
| `VISUAL_ASSET_SELECTION.md` | Addendum | Rédigé | Sélection à valider |
| `PHOTOGRAPHIC_DIRECTION.md` | Addendum | Rédigé | — |
| `IMAGE_OPTIMIZATION_GUIDELINES.md` | Addendum | Rédigé | — |
| `IMAGE_RIGHTS_AND_CREDITS.md` | Addendum | Rédigé | Accords photographes et consentements |

Matrice de pages et média : intégrée à `EDITORIAL_CONTENT_PLAN.md` §4 (matrice objectif / audience / contenu / mots-clés / CTA / média) et `VISUAL_ASSET_SELECTION.md` §2.

## 2. Grille de revue documentaire

| # | Contrôle | Méthode | Résultat |
|---|---|---|---|
| D1 | Aucune date, chiffre, nom ou téléphone sans source dans les docs | Relecture ciblée des chiffres | Vérifié sur les documents P0 : chaque chiffre renvoie à un registre ou à une source nommée |
| D2 | Tout élément non confirmé est marqué « à valider » ou « bloqué » | Relecture | Vérifié ; à reconfirmer après arbitrage |
| D3 | Cohérence avec les décisions du porteur (2011, `contact@patrieart.com`, règle des chiffres, priorité « PATRIE ART ») | Comparaison avec `DECISIONS.md`, `CONTENT_INVENTORY.md` §9–10 | Vérifié |
| D4 | Contradictions signalées et non résolues silencieusement | `FACT_CHECK_REGISTER.md` §5 | 14 points listés |
| D5 | Pas d'image générée ni de banque d'images préconisée | Relecture | Vérifié |
| D6 | Pas de témoignage, partenaire ou URL inventé | Relecture | Vérifié ; URL HelloAsso et réseaux marquées à valider |
| D7 | Cohérence palette, typographie et grille entre docs | Comparaison avec `DESIGN_DIRECTION.md` | Vérifié |
| D8 | Parallaxe : position unique | Comparaison `DECISIONS.md` / `DESIGN_DIRECTION.md` | **Résolu : décision porteur du 29 déc. 2026 — aucune parallaxe continue, immersion par scrollytelling (`IMMERSIVE_EXPERIENCE.md` §2 bis)** |
| D9 | Photos d'enfants : plan large, consentement | Relecture `IMAGE_RIGHTS_AND_CREDITS.md` | Vérifié |
| D10 | Filigranes et coupure de presse exclus par défaut | `VISUAL_ASSET_SELECTION.md` §4 | Vérifié |

### Points de vigilance connus dans les documents
- `DECISIONS.md` (22 déc.) mentionnait une « parallaxe légère bornée » : **décision porteur du 29 déc. 2026 — aucune parallaxe continue** ; les effets existants sont à retirer au lot 5 (`IMMERSIVE_EXPERIENCE.md` §2 bis).
- `CONTENT_INVENTORY.md` §11 : le recueil web contient des éléments non vérifiés (LinkedIn, Wikipédia, Findglocal) ; ils restent en fiabilité D.
- Le lien Drive public est une source interne ; il ne doit pas être publié sans décision.
- Les 370 fichiers Drive n'ont été examinés que sur 226 miniatures ; aucune conclusion sur la qualité d'un original n'est tirée.

## 3. Grille de revue de l'implémentation (à utiliser lot par lot)

### 3.1 Contenu
- [ ] Chaque chiffre affiché a une source et une date.
- [ ] Aucun élément `BLOQUÉ` dans le HTML rendu.
- [ ] Aucun superlatif non prouvé.
- [ ] Les pages sans contenu sourcé sont masquées, pas publiées vides.

### 3.2 Design et charte
- [ ] Palette via variables CSS uniquement.
- [ ] Fraunces (titres) et Figtree (texte), auto-hébergées.
- [ ] Logo sans déformation, zone de protection respectée.
- [ ] Pas de dégradé décoratif ni d'effet gratuit.

### 3.3 Accessibilité
- [ ] Contraste texte ≥ 4,5:1 mesuré (y compris sur image via dégradé).
- [ ] Focus visible 3 px sur tous les éléments interactifs.
- [ ] Navigation complète au clavier ; menu et visionneuse avec Échap.
- [ ] Une `h1` par page ; hiérarchie des titres cohérente.
- [ ] Alt renseigné ou `alt=""` pour les décoratives.
- [ ] Cibles tactiles ≥ 44 px.

### 3.4 Mouvement et son
- [ ] `prefers-reduced-motion` : mouvements non essentiels supprimés, vidéo absente.
- [ ] Aucun son au chargement.
- [ ] Aucune parallaxe (ou conforme à la décision porteur).
- [ ] Aucun WebGL, aucune particule, aucun curseur personnalisé.
- [ ] Révélations au défilement uniquement si `html.js`.

### 3.5 Performance
- [ ] Accueil < 1,2 Mo (mesuré, valeur notée : ____ Ko).
- [ ] LCP mesuré (valeur : ____ s), cible < 2,5 s.
- [ ] CLS mesuré (valeur : ____), cible < 0,1.
- [ ] `width`/`height` sur toutes les images ; `loading="lazy"` sous la ligne de flottaison.
- [ ] Vidéo `preload="none"` ; aucun `src` dans le HTML.

### 3.6 Images
- [ ] Import uniquement via `MediaService`.
- [ ] EXIF et GPS effacés (vérifié sur un fichier de sortie).
- [ ] Statuts de droits et de consentement renseignés.
- [ ] Crédit visible sous la photo.
- [ ] Aucune photo de mineur identifiable sans autorisation.
- [ ] Originaux conservés hors `uploads/` ou intacts.

### 3.7 SEO
- [ ] `title`, description, canonical uniques par page.
- [ ] `sitemap.xml` valide ; `robots.txt` présent ; `/admin` en `noindex`.
- [ ] JSON-LD valide, sans champ non confirmé.
- [ ] 301 en place (`/about-patrie-art`, `/workshops-events`).

### 3.8 Sécurité et données
- [ ] CSP sans `style` ni `script` inline.
- [ ] CSRF sur chaque POST.
- [ ] Rate limiting sur formulaires publics.
- [ ] Aucun secret dans Git, docs, logs ou messages.
- [ ] Aucune donnée personnelle dans les logs.
- [ ] Aucune boîte mail réelle sollicitée pendant la recette.

### 3.9 Parcours
- [ ] Parcours A à E réalisables (≤ 3 clics pour l'inscription parent).
- [ ] États vides, erreurs, chargement et succès présents.
- [ ] Confirmation sans promesse de délai non tenu.

### 3.10 Tests (à exécuter, résultat à noter)
- [ ] `php tests/run.php` — résultat : ____
- [ ] `tests/media_integration.php` — résultat : ____
- [ ] `tests/crawl.php` — résultat : ____
- [ ] Captures 1440 / 390 / 360 px — remises ? ____
- [ ] Lighthouse accueil — score et valeurs : ____
- [ ] Test clavier complet — ____

## 4. Verdict type

| Verdict | Condition |
|---|---|
| **Accepté** | Toutes les cases 3.1 à 3.9 cochées ; tests exécutés et verts |
| **Accepté avec réserves** | Écarts mineurs documentés, aucun blocage de sécurité ou de droits |
| **Renvoyé à OpenCode** | Un contenu bloqué affiché, une photo sans droits, un secret, un inline CSP, un test non exécuté présenté comme réussi |
| **Bloqué pour validation porteur** | Contradiction de contenu non tranchée, URL externe non confirmée |

## 5. Rapport de revue (modèle)

```
Lot : ____        Date : ____        Commit : ____
Verdict : ____
Anomalies (sévérité : bloquante / majeure / mineure) :
  1. ____
Tests exécutés et résultats réels :
  - ____
Non vérifié :
  - ____
Décisions porteur requises :
  - ____
```

## 6. Ce que cette revue ne couvre pas
- Les originaux des photos (seules les miniatures ont été examinées).
- Le contenu juridique (statut, RCCM, mentions) : à valider par le porteur ou un conseil.
- L'accessibilité réelle avec lecteur d'écran : à tester avec un utilisateur.
- La qualité rédactionnelle finale : relecture humaine obligatoire.
