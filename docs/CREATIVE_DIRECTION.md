# DIRECTION CRÉATIVE — PATRIE ART

Statut : version 1 — 28 décembre 2026
Objet : donner le cap créatif du site (idée, ton, univers visuel, mouvement, son) et arbitrer l'expression de la marque.
Cohérence : s'appuie sur `DESIGN_DIRECTION.md` (v1.1, concept « Le geste et la mémoire »), `DESIGN_SYSTEM.md` (tokens et composants), `PHOTOGRAPHIC_DIRECTION.md`, `IMAGE_RIGHTS_AND_CREDITS.md`, `VISUAL_ASSET_SELECTION.md`, `DECISIONS.md`.
Règle de rédaction : tout élément non confirmé est marqué **à valider** ; aucune date, aucun nom, aucun chiffre n'est inventé.

---

## 1. L'idée directrice

**« Le geste et la mémoire »** (concept validé dans `DESIGN_DIRECTION.md`).

- **Le geste** : le corps qui danse, la main qui transmet, l'atelier, le cercle, la répétition qui devient maîtrise.
- **La mémoire** : les neuf éditions de la Nuit du Patrimoine, les territoires (Douala, Yaoundé, Garoua, Ngaoundéré, Strasbourg, Dortmund, selon les dossiers de la bibliothèque et le dossier de présentation), les archives qui prouvent que l'association dure depuis **2011** (date validée par le porteur le 6 déc. 2026).

Le site n'est pas une brochure : c'est un **lieu de mémoire vivante** où chaque page montre une trace réelle (photo, affiche, compte rendu) et ouvre sur une action possible (venir, apprendre, soutenir, coopérer).

### 1.1 Promesse de marque (formulation de travail, à valider)
> *Depuis 2011, Patrie Art fait danser et apprendre ensemble pour construire une identité camerounaise, au Cameroun comme en Europe.*

- « Depuis 2011 » : validé (porteur, 6 déc. 2026).
- « faire danser et apprendre ensemble » : reformulation de la devise « Ensemble construisons une identité camerounaise » (dossier institutionnel).
- « au Cameroun comme en Europe » : trois territoires documentés dans le dossier et l'audit visuel (Douala, Yaoundé, Garoua, Ngaoundéré ; Strasbourg, Dortmund). **Formulation à valider** par le porteur.

### 1.2 Ce que le site doit faire ressentir
| À la place de… | Le site doit donner… |
|---|---|
| site vitrine plat, page unique, monotone | parcours éditorial qui respire, avec des temps forts |
| compteurs écrits `0` puis animés par JS | chiffres vrais dans le HTML, sourcés et datés |
| promesses génériques sans preuve | une preuve visuelle et documentaire par page |
| image stock « africaine » | des visages et des lieux réels de Patrie Art |

---

## 2. Personnalité de marque

| Trait | Manifestation | Contre-exemple à éviter |
|---|---|---|
| **Chaleureuse** | marron profond, ivoire, terre cuite ; mots simples | froideur corporate |
| **Sûre d'elle, pas orgueilleuse** | chiffres sourcés, crédits visibles, source citée | superlatifs non prouvés (« leader », « incontournable ») |
| **Pédagogue** | explique la Nuit du Patrimoine, le rôle des chefferies, un atelier | jargon managérial |
| **Territorialement enracinée** | noms de villes, de quartiers, de chefferies ; langues et danses nommées avec exactitude | africanité décorative, motifs plaqués |
| **Tournée vers l'avenir** | jeunesse, écoles, transmission, coopération | nostalgie sans projet |

**Ton de voix (règles)** : première personne du pluriel (« nous ») pour l'association ; deuxième personne du singulier (« vous ») dans les appels à l'action ; phrases courtes ; voix active ; un seul message par section. On ne dit jamais « des artistes talentueux » sans nommer une action réelle.

---

## 3. Univers visuel

### 3.1 Palette (rappel de `DESIGN_DIRECTION.md`, validée)
- **Ancrage** : marron profond `#432918` (texte, pied de page, sections sombres).
- **Respiration** : ivoire `#FAF6EE` (fond par défaut), sable `#F0E6D6` (sections douces).
- **Action** : vert `#2A7C05` (boutons, liens, succès).
- **Accent** : terre cuite `#C98A4B` (accents sur fond marron, filets, surtitres).
- **Secondaires** : `#683B11`, `#7C4D23`, `#935F37` — décoratifs et fonds.
- Ocre et or du site actuel : abandonnés (hors charte).

### 3.2 Typographie (validée)
- **Titres** : Fraunces (serif éditoriale, OFL) — 500 à 700.
- **Texte et interface** : Figtree (sans-serif, OFL) — 400 à 700.
- **Script de la charte** : réservée au logo et à l'identité.
- Auto-hébergées, `font-display: swap`, WOFF2, préchargement limité.

### 3.3 Motifs et signatures
- **L'empreinte du logo** (empreinte de pied × continent africain) : filigrane très léger, uniquement sur fonds colorés (règle de la charte).
- **Filet terre cuite** de 2 px sous les surtitres et au-dessus des légendes.
- **Numérotation éditoriale** des sections (`01 — L'association`), en Fraunces italique ou en Figtree capitales espacées.
- **Citation d'archive** : affiches et billets présentés dans un cadre fin, avec légende datée.
- Pas de motifs « wax » ou « bogolan » plaqués : le patrimoine est dans les photos et les mots, pas dans un habillage.

### 3.4 Photographie (voir `PHOTOGRAPHIC_DIRECTION.md`)
- Trois registres : **scène**, **atelier/transmission**, **archive**.
- Toujours réelle, jamais générique ; légende + crédit visibles ; pas de retouche de visage ; pas de recadrage trompeur.
- Visuel fourni uniquement via `MediaService` (variantes 480/960/1600 WebP, EXIF effacés).
- En l'absence de photo autorisée : emplacement neutre **« photo à fournir »**, jamais une image d'illustration.

### 3.5 Composition éditoriale (grille 12 colonnes, conteneur 1200 px)
- **Héros** : photo pleine largeur, dégradé marron en bas, titre Fraunces jusqu'à 72 px, surtitre Figtree 14 px en capitales.
- **Alternance** : texte en colonnes 4–5 / image en colonnes 7–12, puis inversion.
- **Ratios fixes** : 16:9 (héros, vidéo), 3:2 (cartes paysage), 4:5 (portraits, affiches).
- **Rythme vertical** : base 4 px, paliers 24/48/96 px entre sections.
- **Une idée par bloc** ; maximum 4 à 6 visuels secondaires par page.

---

## 4. Mouvement et intervention

**Décision du porteur (29 déc. 2026) : aucune parallaxe continue en V1.** L'immersion reste assurée par le **storytelling visuel**, le **scrollytelling**, les **séquences narratives**, les **transitions** et les **interactions pertinentes** — voir `IMMERSIVE_EXPERIENCE.md` §2 bis. Le site ne doit **pas** devenir classique ou statique.

- **Sobre** : transitions ≤ 250 ms ; révélations au défilement discrètes (opacité + 8 px), **uniquement si `html.js`** et **désactivées avec `prefers-reduced-motion`**.
- **Aucune parallaxe continue** (héros, images de contenu) : les effets de parallaxe du 22 déc. 2026 sont à retirer ou à remplacer par des séquences narratives (changement d'échelle léger au défilement, chapitres qui s'enchaînent, mots-clés mis en valeur) — jamais par un déplacement de fond lié au scroll.
- **Pas de WebGL, pas de particules, pas de curseur personnalisé** : rien qui pénalise les mobiles d'entrée de gamme ou la lisibilité.
- **Cible 60 FPS** ; toute animation qui coûte plus qu'elle n'apporte est retirée.
- **Vidéo de fond** : `preload="none"`, source assignée par JS seulement si le héros est visible et si `prefers-reduced-motion` et l'économie de données ne sont pas actifs ; affiche `images/Spectacle.jpg` comme LCP ; lecture en pause hors écran (`DECISIONS.md`, 22 déc. 2026).

---

## 5. Son

- **Aucune lecture automatique** : jamais de musique ni d'effet sonore au chargement.
- Toute vidéo démarre en muet ; le son ne s'active que par un geste explicite de l'utilisateur (bouton d'activation sonore visible et accessible).
- Pas de fond sonore sur le site en V1. Un lecteur audio éventuel (témoignages, percussions) serait **à valider** et toujours sur clic.

---

## 6. Direction créative par page (résumé opérationnel)

| Page | Intention créative | Visuel dominant (candidat, à valider) | Élément signature |
|---|---|---|---|
| Accueil | « Entrez dans la danse et dans l'histoire » | Scène NDP8 « Empire moove » ou « Fokamaise » ; alternative Team Prunélisé (`VISUAL_ASSET_SELECTION.md`) | Héros photo + 3 parcours + chiffres sourcés |
| Association | « Une histoire de quinze ans » (2011 → 2026) | Archive NDP1, billets NDP6, affiche Womendia 2022 | Frise chronologique des éditions |
| Histoire | « Mémoire » | Affiches et scènes des premières éditions | Chronologie sourcée, dates confirmées |
| Équipe | « Des visages, pas des fonctions » | Portraits studio (sous réserve de droits) + photo de groupe | Cartes personnes avec rôle confirmé |
| Partenaires | « Ils nous accompagnent » | Logos officiels existants | Grille sobre, pas de logo sans accord |
| Actions | « Cinq manières d'agir » | 1 visuel par axe | Icônes fines + numérotation `01`–`05` |
| Projets | « Ce que nous avons bâti » | Scènes par projet | Cartes avec statut obligatoire |
| Événements | « La Nuit du Patrimoine, acte après acte » | NDP8 / NDP7 ; affiche « 8e édition » comme document | Frise des éditions ; infos pratiques en tête |
| Galerie | « Preuves et archives » | Séries par album | Visionneuse accessible, légende + crédit |
| Actualités | « La vie de l'association » | Visuel propre à chaque article | Date, auteur, temps de lecture |
| S'engager / Soutenir | « À vous de jouer » | Atelier (NDP1 Restitution), plan large école | 5 parcours clairs, formulaire court |
| Contact | « Parlons-nous » | Photo siège / équipe (bureau mur logo) | Coordonnées officielles : `contact@patrieart.com` |

*Les téléphones, l'adresse postale et les réseaux sociaux ne sont pas affichés tant qu'ils ne sont pas confirmés (voir `FACT_CHECK_REGISTER.md`).*

---

## 7. Ce que nous refusons

- Images générées par IA ou banques d'images à la place des photos réelles.
- Témoignages inventés ou anonymisés sans preuve.
- Compteurs animés partant de zéro, chiffres sans source ni date.
- Fausses urgences (« plus que 3 places »), fausse rareté, pression commerciale.
- Logos de partenaires sans accord ; photos de mineurs identifiables sans autorisation.
- Effets décoratifs gratuits, dégradés arc-en-ciel, emojis dans le contenu institutionnel.
- Anglicismes de jargon (« empowering », « impact-driven ») dans le texte public.

---

## 8. Cohérence et points de vigilance

1. **Graphie du nom** : priorité à « PATRIE ART » ; « Patrie Art » et « Patrie'Art » restent des variantes déclarées (`DESIGN_DIRECTION.md`).
2. **Chronologie** : création 2011 validée ; « acte » vs « édition » pour la Nuit du Patrimoine reste **à trancher** (voir `FACT_CHECK_REGISTER.md`).
3. **Chiffres** : règle d'arbitrage du porteur (6 déc. 2026) — retenir la plus grande valeur **sourcée par écrit**, l'afficher avec source et date ; un chiffre non sourcé ne gagne pas.
4. **Partenaires** : n'afficher que les partenaires confirmés avec logo HD et accord d'usage.
5. **Photos** : aucune mise en ligne sans statut de droits et de consentement clair (`IMAGE_RIGHTS_AND_CREDITS.md`).

---

## 9. Décisions attendues du porteur
1. Valider la promesse de marque (§1.1).
2. Valider la direction par page (§6) et les visuels candidats.
3. Trancher « acte » / « édition » et fournir la chronologie NDP.
4. Confirmer si un lecteur audio est souhaité en V1 (§5).
5. Valider les séquences de scrollytelling (`IMMERSIVE_EXPERIENCE.md` §2 bis).

*Parallaxe : tranchée le 29 déc. 2026 — aucune parallaxe continue ; l'immersion passe par le storytelling visuel.*
