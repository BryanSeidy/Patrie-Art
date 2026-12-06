# DIRECTION ARTISTIQUE (v1.1)

**Statut au 6 déc. 2026 :** palette **validée** par le porteur ; typographie **déléguée** et arrêtée ci-dessous.

Décision : partir de la **charte graphique officielle** (genesart) : marron et vert. Le logo (empreinte × Afrique) est utilisé sans déformation, avec zone de protection ≥ 1 cm / ¼ de sa hauteur, sans recoloration hors charte, sans transparence sur photo.

## Concept : « Le geste et la mémoire »
Un site éditorial chaleureux, grand format photo, où le marron profond sert d'ancrage, l'ivoire de respiration, et le vert d'action. Inspirations : programmes de festival imprimés, affiches de danse, textures de terre. Pas de dégradés décoratifs ni d'effets gratuits.

## Palette (contrastes WCAG 2.2 calculés)
| Rôle | Valeur | Origine | Contraste |
|---|---|---|---|
| Marron profond (texte, fonds sombres) | `#432918` | charte, principal | 12,4:1 sur ivoire |
| Vert (actions, succès) | `#2A7C05` | charte, principal | 4,9:1 sur ivoire ; 5,3:1 avec texte blanc |
| Marrons secondaires | `#683B11` · `#7C4D23` · `#935F37` | charte, échantillonnés sur le PDF | Décoratifs et fonds ; texte seulement si contrôlé |
| Ivoire (fond) | `#FAF6EE` | proposé | |
| Sable (sections douces) | `#F0E6D6` | proposé | |
| Accent terre (sur fond marron) | `#C98A4B` | proposé, dérivé des marrons | 4,6:1 sur `#432918` |
| Texte secondaire | `#6B6256` | proposé | 5,6:1 sur ivoire |
| Alerte / erreur | `#A32020` | sémantique | À contrôler |
L'ocre `#C47A2C` et l'or `#D4AF37` du site actuel ne sont **pas repris** (absents de la charte). Les valeurs « proposé » sont **validées** (6 déc. 2026).

## Typographie
**Décision :**
- **Titres : Fraunces** (serif variable à axe optique, licence OFL, 5.3.0) : chaleureuse, d'allure éditoriale et patrimoniale, sans le côté « template » de Playfair Display (présente sur le site actuel). Fichiers WOFF2 dans `assets/fonts/` (latin ≈ 67 Ko + italique 82 Ko, latin-ext chargé à la demande).
- **Texte et interface : Figtree** (sans-serif variable, OFL, 5.3.0) : ouverte, très lisible sur petits écrans, accents français complets, ≈ 20 Ko en latin.
- Auto-hébergées (aucun appel à Google Fonts), `font-display: swap`, précharge de la police du corps et du titre principal uniquement.
- Poids utilisés : Fraunces 500–700, Figtree 400–700.
- La police script de la charte (William Nanoar Modifié) est **réservée au logo** et aux éléments d'identité, pas au texte courant.
- Échelle (desktop) : 14 / 16 / 18 / 22 / 32 / 48 / 72 px ; titres à interlignage 110–120 %, lettrage serré de −2 à −3 % sur les grands titres.

## Grille et espacement
Base 4 px (4/8/16/24/32/48/96) ; conteneur 1200 px ; 12 colonnes desktop, 8 tablette, 4 mobile. Les compositions éditoriales peuvent déborder de la grille si elles s'y rattachent.

## Principes de mise en page
- Hero plein cadre photo réelle (NDP), texte sur dégradé sombre mesuré ; pas de `background-attachment: fixed`.
- Alternance : colonne texte étroite + image pleine hauteur ; images à ratios fixes ; rails horizontaux sur mobile.
- Une carte projet = photo, statut (à venir / terminé / annoncé), titre, un chiffre sourcé.
- Chiffres d'impact : valeur + source + date, sans animation de comptage obligatoire.
- Motifs graphiques dérivés de l'empreinte du logo en filigrane très léger, seulement sur fond coloré (exception permise par la charte).

## Composants
Boutons (primaire vert, secondaire contour marron, tertiaire lien) × états (défaut, survol, focus 3 px, actif, désactivé, chargement) · champs de formulaire (étiquette visible, aide, erreur) · cartes (projet, événement, article, personne, partenaire) · navigation desktop/mobile · pied de page institutionnel · bandeau de statut · modale (galerie) · alertes · fil d'Ariane · pagination · filtres. Spécifications complètes en `DESIGN_SYSTEM.md` (Phase 3).

## Images
Photos authentiques uniquement ; ratios 3:2, 4:5, 16:9 ; WebP + JPEG de repli, tailles 480/960/1600 px ; légende et crédit renseignés ; droits vérifiés avant publication. Là où il manque une photo : emplacement élégant marqué « photo à fournir », jamais d'image générique.

## Animations
Transitions discrètes (≤ 250 ms), révélations au scroll limitées, désactivées avec `prefers-reduced-motion`. Pas de parallaxe.

## Mobile-first
Conception d'abord à 360 px ; tests 360 / 390 / 768 / 1024 / 1440 ; zones tactiles ≥ 44 px ; poids cible d'accueil < 1,2 Mo.

## Points à valider avec l'association
1. Utilisation du logo en version quadrichromie sur fonds clairs et monochrome blanc sur fonds marron. 2. Droit d'usage des photos.

## Dénomination
Décision du 6 déc. 2026 : les variantes « Patrie Art », « Patrie'Art » et « PATRIE ART » sont toutes valables, avec **priorité à « PATRIE ART »** (logotype, titres institutionnels, pied de page, mentions légales, données structurées). Les autres graphies restent déclarées comme noms alternatifs (SEO).
