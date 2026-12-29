# DIRECTION PHOTOGRAPHIQUE — PATRIE ART

Statut : version 1 — 28 décembre 2026
Objet : règles de style, de sélection et de traitement des photographies pour le site.
Cohérence : s'appuie sur `DESIGN_DIRECTION.md` (concept « Le geste et la mémoire »), `DESIGN_SYSTEM.md` (tokens) et `MEDIA_PIPELINE.md`.

---

## 1. Intention

Le site raconte **le geste** (danse, percussion, atelier, transmission) et **la mémoire** (archives, éditions successives, territoires). La photographie est documentaire : elle montre de vraies personnes, de vrais lieux, de vrais moments de l'association. Aucune image de synthèse, aucune banque d'images générique, aucun visuel « stock » ne remplace une photo réelle.

Trois registres :
1. **Scène** — mouvement, lumière de spectacle, émotion du public.
2. **Atelier / transmission** — le travail, les mains, le cercle, l'école, la résidence.
3. **Archive** — affiches, billets, coupures de presse : documents historiques, présentés comme tels.

---

## 2. Style

- **Lumière réelle** : on accepte les ambiances sombres de salle et les lumières colorées de scène, mais on choisit les images où les visages restent lisibles.
- **Mouvement figé net** : préférer les photos où le geste est net ; éviter le flou de bougé non intentionnel.
- **Cadrage** : plans larges et plans moyens d'abord ; le gros plan est réservé aux portraits (équipe) et aux mains/instruments.
- **Couleur** : pas de filtre lourd ; éventuellement un léger réchauffement ou une désaturation partielle pour homogénéiser une série, jamais de modification des visages, des couleurs de peau ou du contexte.
- **Intégrité** : aucune retouche corporelle, aucun ajout/retrait d'élément, aucun recadrage trompeur. Recadrage et exposition uniquement.
- **Hors périmètre** : images générées par IA, banques d'images, montages, captures d'écran, photos d'autres organisations.

---

## 3. Règles par type de visuel

| Type | Règle |
|---|---|
| Héros / ouverture | Paysage, sujet lisible au centre ou à droite (texte à gauche), pas de texte incrusté, pas de filigrane visible |
| Cartes projet/événement | 3:2 paysage ou 4:5 portrait, sujet unique, contraste suffisant pour un titre superposé (dégradé sombre) |
| Portraits équipe | Fond neutre, cadrage buste, cohérence de série (même lumière, même cadrage) |
| Affiches / archives | Présentées en document (cadre, légende avec date/source), jamais utilisées comme photo d'ambiance |
| Enfants | Plans larges et de groupe uniquement, sauf autorisation écrite ; pas de gros plan identifiable |
| Photos filigranées | Crédit obligatoire visible en légende ; sinon exclues |

---

## 4. Légendes et crédits

Chaque photo publiée porte :
- une **légende factuelle** : quoi, où, quand (si confirmé), sans interprétation ;
- un **crédit** : « © Patrie Art » si droits internes, ou le nom du photographe/studio si tiers ;
- un **texte alternatif** descriptif et utile pour l'accessibilité.

Aucune légende ne doit inventer une date, un lieu ou un nom. En cas de doute : légende neutre (« Spectacle de la Nuit du Patrimoine ») sans date précise.

---

## 5. Cohérence avec la charte

- Palette de la charte : marron `#432918`, vert `#2A7C05`, ivoire `#FAF6EE`, sable `#F0E6D6`, accent terre `#C98A4B`.
- Les photos sont présentées sur fond ivoire ou sur fond sombre (marron/ink) avec dégradé ; jamais sur un aplat de couleur saturée.
- Ratio et grille : voir `DESIGN_DIRECTION.md` (3:2, 4:5, 16:9).
- Mouvement : révélations discrètes au défilement, désactivées par `prefers-reduced-motion` ; **aucune parallaxe continue** (décision porteur du 29 déc. 2026, voir `IMMERSIVE_EXPERIENCE.md` §2 bis).

---

## 6. Traitement technique

- Import uniquement via `MediaService` (ré-encodage complet, EXIF/GPS effacés, variantes WebP 480/960/1600, noms aléatoires).
- Pas de compression destructive sur l'original conservé.
- Poids cible : voir `IMAGE_OPTIMIZATION_GUIDELINES.md`.

---

## 7. Ce qui reste à faire
- Confirmer visuellement les originaux retenus (les miniatures ne suffisent pas).
- Obtenir les accords écrits pour les photos filigranées et les photos d'enfants.
- Valider la sélection page par page avec le porteur (`VISUAL_ASSET_SELECTION.md`).
