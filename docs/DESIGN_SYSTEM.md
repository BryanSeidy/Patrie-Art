# DESIGN SYSTEM (v1)

Source de vérité du code : `assets/css/tokens.css` (jetons) et `assets/css/components.css` (à venir en Phase 5). Aucune couleur ni taille n'est codée en dur dans les composants : ils consomment uniquement les variables (S4 : design system partagé design/code).

## 1. Jetons
| Famille | Jetons | Notes |
|---|---|---|
| Couleurs de marque | `--c-brown-900/700/600/500`, `--c-green-600/700/050` | marron et vert issus de la charte |
| Neutres | `--c-ivory`, `--c-sand`, `--c-line`, `--c-ink`, `--c-ink-soft`, `--c-earth` | |
| Sémantiques | `--c-error`, `--c-warn`, `--c-info` (+ fonds) | jamais le vert de marque pour une erreur |
| Rôles | `--bg`, `--text`, `--action`, `--link`, `--focus`… | les composants utilisent les **rôles** |
| Typo | `--font-display` (Fraunces), `--font-body` (Figtree), `--fs-0` à `--fs-6` | 7 tailles, fluides pour les titres |
| Espacement | `--s-1` à `--s-7` (4 / 8 / 16 / 24 / 32 / 48 / 96) | base 4 px (S6) |
| Formes | `--r-s/m/l`, `--shadow-1/2` | ombres douces et peu opaques (S6) |
| Mouvement | `--t-fast/med`, `--ease` | désactivé si `prefers-reduced-motion` |

Couples de contraste validés : marron/ivoire 12,4:1 · vert/ivoire 4,9:1 · blanc/vert 5,3:1 · ivoire/marron 12,4:1 · terre/marron 4,6:1 · texte secondaire/ivoire 5,6:1. Toute nouvelle paire passe par un contrôle automatisé en recette.

## 2. Grille et mise en page
Conteneur 1200 px, marges fluides `--gutter` ; 4 colonnes mobile, 8 tablette, 12 desktop. Sections séparées par `--s-6`/`--s-7` ; les sections ne répètent pas la même composition (alternance texte/image, pleine largeur, colonne étroite).

## 3. Composants
### Bouton
Variantes : **primaire** (fond `--action`, texte blanc), **secondaire** (contour marron), **tertiaire** (lien souligné), **sur fond sombre** (ivoire). Hauteur ≥ 44 px, libellé verbe + objet (« S'inscrire à l'atelier », pas « Envoyer »). États : défaut, survol (`--action-hover`), focus (anneau 3 px), actif (enfoncé), désactivé (opacité + `aria-disabled`), chargement (indicateur + libellé conservé). Un seul primaire par écran.
### Champ de formulaire
Étiquette toujours visible au-dessus ; aide sous le champ ; erreur sous le champ avec icône et texte (pas seulement la couleur) ; `autocomplete` adapté ; hauteur ≥ 44 px ; états : défaut, focus, rempli, erreur, désactivé. Champ honeypot masqué par CSS et `aria-hidden`.
### Carte
Projet : photo ratio 3:2, **badge de statut** (à venir / en cours / terminé / annoncé), titre, une ligne de contexte, lien. Événement : date en tête (jour/mois), lieu, tarif, bouton d'inscription. Article : image, date, titre, chapô. Personne : portrait carré, nom, fonction (présente seulement si consentement). Partenaire : logo en niveaux de gris → couleur au survol, texte alternatif.
### Navigation
Desktop : barre fine collante, 6 entrées + CTA, page courante soulignée. Mobile : bouton « Menu » 44 px, panneau plein écran, ordre de focus géré, fermeture par Échap, CTA en bas. Lien d'évitement. Fil d'Ariane sous 2 niveaux.
### Pied de page
Mission en une phrase, contacts officiels, liens légaux, réseaux, newsletter (si validée), mention du statut et du siège.
### Bandeau de chiffres
Valeur écrite dans le HTML, libellé, **source + date** en petit ; animation facultative qui n'altère jamais la valeur lue par les technologies d'assistance.
### Galerie et modale
Grille à ratios fixes ; ouverture en visionneuse avec légende et crédit, navigation clavier et balayage tactile, fermeture évidente (bouton 44 px, Échap), focus piégé.
### Alertes
Succès (vert pâle), erreur, avertissement, information : icône + titre + texte ; `role="status"` ou `role="alert"`.
### Filtres, pagination, onglets
Filtres en puces cliquables, état conservé dans l'URL (retour sans perte, S7) ; pagination numérotée + « suivant » ; onglets conformes ARIA.
### Hero
Photo plein cadre, dégradé sombre mesuré, un titre, une phrase, 2 CTA maximum ; hauteur ≤ 85 vh sur mobile pour laisser voir la suite.

## 4. Principes d'interaction
1. Chaque action reçoit un retour immédiat (S6). 2. Les formulaires demandent le minimum, préremplissent, et montrent la progression (S2). 3. Les confirmations disent ce qui se passe ensuite. 4. Les erreurs expliquent comment corriger. 5. Les états vides proposent une action.

## 5. Images
Ratios 3:2, 4:5, 16:9 ; largeurs 480 / 960 / 1600 ; `srcset`+`sizes` réels ; `loading="lazy"` sauf image LCP ; dimensions explicites (zéro décalage de mise en page) ; légende et crédit ; traitement coloré léger commun pour homogénéiser (S1).

## 6. Accessibilité
Cibles ≥ 44 px, focus visible, contrastes AA, `lang="fr"`, titres hiérarchisés, repères ARIA, `aria-live` pour les formulaires, animations réduites si demandé.

## 7. Statut d'implémentation
Jetons : **fait** (`tokens.css`). Composants CSS, gabarits PHP, pages : Phase 5. Maquettes (`WIREFRAMES.md`, `COMPONENTS.md`) : à produire ensuite.
