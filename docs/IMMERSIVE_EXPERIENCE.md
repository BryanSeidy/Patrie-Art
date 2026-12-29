# EXPÉRIENCE IMMERSIVE — PATRIE ART

Statut : version 1 — 28 décembre 2026
Objet : décrire l'expérience de navigation et d'émotion du site (séquences, mouvements, son, vidéo, mobile), avec ses garde-fous techniques et d'accessibilité.
Cohérence : `CREATIVE_DIRECTION.md`, `DESIGN_DIRECTION.md`, `DECISIONS.md` (22 déc. 2026), `IMAGE_OPTIMIZATION_GUIDELINES.md`.

---

## 1. Principe : immersion sobre

L'immersion ne vient pas des effets, mais du **récit** (photo, texte, transition, preuve) et du **rythme** (séquence, chapitre, pause). Un effet n'est retenu que s'il sert la lecture ou l'émotion et qu'il coûte peu. Référence de départ : `DESIGN_DIRECTION.md` (« pas de dégradés décoratifs, pas d'effets gratuits »).

**Orientation validée par le porteur (29 déc. 2026)** : **pas de parallaxe continue en V1**, mais une expérience véritablement immersive grâce au storytelling visuel, au scrollytelling, aux séquences narratives, aux transitions et aux interactions pertinentes. L'absence de parallaxe ne doit **pas** conduire à un site classique ou statique. Voir §2 bis.

## 2. Séquence de l'accueil (desktop)

| # | Séquence | Contenu | Mouvement | Poids / garde-fou |
|---|---|---|---|---|
| 1 | **Ouverture** | Photo de héros (affiche `Spectacle.jpg` ≈ 94 Ko comme image de départ, LCP) ; surtitre « Depuis 2011 » ; titre de promesse | Fondu de 400 ms, pas de déplacement | Image `fetchpriority="high"` |
| 2 | **Vidéo de fond** | `videos/background_dance1.mp4` (≈ 1,7 Mo), en surimpression douce | Fondu de la vidéo sur l'affiche en 1,4 s | Chargée seulement si visible, sans `prefers-reduced-motion`, sans économie de données ; pause hors écran |
| 3 | **Mission** | Une phrase de mission + devise | Révélation au défilement (opacité + 8 px) | `html.js` requis |
| 4 | **Trois parcours** | « Je participe » · « Je soutiens » · « Je collabore » | Survol : flèche qui glisse de 4 px | Cibles ≥ 44 px |
| 5 | **Preuves** | Chiffres sourcés et datés (valeur **dans le HTML**) | Pas d'animation de comptage obligatoire ; si présente, une seule fois, désactivée en reduced motion | Source et date visibles sous le chiffre |
| 6 | **Dernière scène** | Photo de scène avec légende et crédit | Zoom de 1,02 au survol (desktop uniquement) | Image 1600 px, `loading="lazy"` |
| 7 | **Projet à la une / prochain événement** | Carte 3:2 | Aucun | Statut obligatoire |
| 8 | **Actualités** | Trois articles réels ou section masquée | — | Voir `EDITORIAL_CONTENT_PLAN.md` §3 P4 |
| 9 | **Partenaires et pied** | Logos autorisés | — | Aucun logo sans accord |

## 2 bis. Scrollytelling et séquences narratives (sans parallaxe continue)

Remplacent la parallaxe : le récit se déroule **avec** le défilement, jamais par un fond qui glisse.

| Séquence | Où | Ce qui se passe au défilement | Garde-fou |
|---|---|---|---|
| **Chapitres numérotés** | Accueil, page Histoire | Chaque chapitre (01 Qui nous sommes, 02 Ce que nous faisons, 03 Nos rendez-vous) entre avec une révélation sobre ; le numéro reste visible en marge | Uniquement si `html.js` ; contenu complet sans JS ; `prefers-reduced-motion` → tout visible d'emblée |
| **Scène pleine largeur avec légende qui monte** | Accueil, pages Projets | L'image reste fixe à l'écran ; la légende (quoi, où, quand, crédit) apparaît et se fige | Pas de `background-attachment: fixed` (coût mobile, iOS) ; image `loading="lazy"` sauf héros |
| **Frise des éditions** | Événements → Nuit du Patrimoine | Une édition par écran, année et thème qui s'affichent en entrant | Aucune animation de frise horizontale forcée ; numérotation soumise à l'arbitrage (non confirmée) |
| **Transition de section (filet terre cuite)** | Toutes pages | Le filet se déploie de gauche à droite (≤ 400 ms) quand la section entre | Une seule fois ; désactivé en reduced motion |
| **Mots-clés mis en valeur** | Accueil, pages d'axe | Le mot-clé du chapitre (ex. « transmission », « mémoire ») passe du gris au marron | Changement de couleur uniquement, pas de déplacement |
| **Zoom d'image léger** | Cartes, scènes | Échelle 1,02 à 1,03 au survol (desktop) ou à l'entrée sur mobile | Jamais sur le texte ; pas de zoom sur les visages d'enfants |
| **Interactions pertinentes** | Parcours, formulaires | Flèche qui glisse, reflet de bouton, soulignement animé, confirmation discrète | États définis dans `DESIGN_SYSTEM.md` ; `prefers-reduced-motion` |
| **Vidéo d'ouverture** | Accueil | Affiche puis fondu de la vidéo (voir §5) | Chargement différé ; pas de son |

Ce qui est **exclu** : parallaxe continue, déplacement de fond lié au scroll, `background-attachment: fixed`, scroll-jacking (défilement forcé ou verrouillé), animations de lecture qui imposent une durée.

## 3. Séquences des pages intérieures

- **Pages de fiche (projet, événement)** : entête photo 16:9 ; bloc d'informations clés (date, lieu, tarif, statut) **avant** le texte ; texte en colonne de 65 caractères ; galerie en rail horizontal sur mobile.
- **Frise des éditions** (Nuit du Patrimoine) : liste verticale datée, une photo par édition, défilement natif. Aucune animation de ligne de temps horizontale qui force le défilement. Contenu soumis à l'arbitrage des actes/éditions.
- **Galerie** : grille 3:2 et 4:5 ; ouverture en visionneuse (lightbox) accessible : focus piégé, flèches, Échap, balayage tactile ; l'image 1600 px est chargée à l'ouverture uniquement.
- **Formulaires** : aucun effet ; messages d'erreur sous le champ, en texte, avec icône et `aria-live` sur le message de confirmation.

## 4. Mouvement : catalogue autorisé

| Effet | Autorisé | Conditions |
|---|---|---|
| Fondu d'entrée (opacité) | Oui | ≤ 400 ms ; désactivé en reduced motion |
| Révélation au défilement | Oui | Uniquement si `html.js` ; une seule fois par élément ; contenu visible sans JS |
| Parallaxe | **Non en V1** | Décision validée par le porteur (29 déc. 2026) : aucune parallaxe continue. Les séquences narratives de §2 bis la remplacent ; les effets de parallaxe existants (`DECISIONS.md`, 22 déc.) sont retirés |
| Zoom d'image au survol | Oui, desktop | ≤ 1,03 ; jamais sur le texte |
| Reflet balayant sur bouton | Oui, sobre | Une passe ≤ 600 ms, pas en boucle |
| Soulignement animé | Oui | Transition `background-size` ≤ 250 ms |
| Compteurs animés | Facultatif | Valeur réelle dans le HTML ; une seule animation ; jamais de compteur qui part de zéro pour une valeur non confirmée |
| Curseur personnalisé | **Non** | — |
| Particules, WebGL, canvas décoratif | **Non** | Coût CPU et batterie, lisibilité mobile |
| Scroll-jacking, défilement forcé | **Non** | Accessibilité et contrôle utilisateur |
| Clignotement / boucle infinie | **Non** | Risque photosensible |
| Chargement avec écran de marque > 1 s | **Non** | Pénalise le LCP |

## 5. Vidéo

- **Une seule vidéo de fond** en V1 (`background_dance1.mp4`, 1,7 Mo, mise en avant seulement sur l'accueil).
- Démarrage en muet, `playsinline`, `loop` autorisé, **pas d'audio**.
- Charge : `preload="none"` ; aucun `src` dans le HTML ; JavaScript assigne la source si : héros visible, `prefers-reduced-motion` non actif, économie de données non demandée, et onglet actif.
- Hors écran ou onglet masqué : pause. Reprise au retour.
- Si la vidéo échoue : l'affiche reste, sans message d'erreur visible.
- Pas de vidéo sur mobile en « économie de données » : affiche seule.
- Vidéos supplémentaires (témoignages, spectacles) : **à valider** ; toujours avec sous-titres et bouton lecture explicite.

## 6. Son

- Aucun son au chargement, aucun son en boucle.
- Toute vidéo avec son : lecture uniquement sur clic ; bouton « Activer le son » visible.
- Pas de musique de fond en V1.

## 7. Mobile (360 px prioritaire)

- Héros : photo 4:5 ou 16:9 recadrée sur le sujet (pas de recadrage qui coupe un visage ou un geste clé) ; titre au-dessus de la photo avec dégradé sombre.
- Parcours : empilés, chacun en pleine largeur, cible ≥ 44 px.
- Barre d'action fixe en bas **uniquement** sur les pages d'inscription (`UX_RESEARCH.md`, S1) ; elle ne masque jamais le contenu (padding bas réservé).
- Menu plein écran, fermeture au bouton et à Échap, focus ramené au bouton d'ouverture.
- Rails horizontaux : indicateur de position, défilement natif, pas de capture de geste.

## 8. Accessibilité et mouvement réduit

- `@media (prefers-reduced-motion: reduce)` : suppression des transitions non essentielles, arrêt de la vidéo (affiche seule), pas de révélation (contenu visible d'emblée).
- Contrôle utilisateur : pas de mouvement qui démarre sans action si le temps de lecture dépasse 5 s (WCAG 2.2.2).
- Focus visible 3 px sur tous les éléments interactifs ; ordre de tabulation logique ; pas de piège hors visionneuse.
- Contraste texte sur image : dégradé mesuré, AA minimum (`UX_RESEARCH.md`).
- Textes alternatifs et légendes (`IMAGE_OPTIMIZATION_GUIDELINES.md` §5).

## 9. Performance et budgets

| Indicateur | Cible | Mesure |
|---|---|---|
| Poids de la page d'accueil (héros inclus) | < 1,2 Mo | Outils de développement, réseau 4G simulé |
| LCP (desktop / mobile) | < 2,5 s | Lighthouse, à mesurer sur l'environnement de recette |
| CLS | < 0,1 | Dimensions explicites sur toutes les images |
| INP | < 200 ms | Parcours de navigation |
| Images de scène | ≤ 160 Ko (héros), ≤ 80 Ko (cartes) | `IMAGE_OPTIMIZATION_GUIDELINES.md` §3 |
| Fréquence d'animation | 60 FPS sur les éléments animés | Contrôle visuel + profiler |
| Police | 2 familles, poids limités, WOFF2 | `font-display: swap` |

> Les cibles ci-dessus sont des objectifs : **aucun résultat n'est annoncé** tant que les mesures ne sont pas faites.

## 10. Recette immersive (avant mise en ligne)

1. Mesure Lighthouse et poids réseau sur accueil et deux pages intérieures.
2. Test `prefers-reduced-motion` activé : aucun mouvement non essentiel, vidéo absente.
3. Test clavier complet : navigation, menu, visionneuse, formulaires.
4. Test mobile 360 / 390 px : pas de débordement horizontal, cibles ≥ 44 px.
5. Test d'économie de données : vidéo absente, affiche seule.
6. Vérification console : zéro erreur JavaScript en navigation.
7. Vérification CSP : aucun style ou script inline.

## 11. Décisions attendues du porteur
1. Confirmer la vidéo d'accueil unique (`background_dance1.mp4`) et son usage.
2. Valider l'affiche d'ouverture (`Spectacle.jpg`) comme image de départ.
3. Accepter l'absence de son au chargement et l'activation sur clic uniquement.
4. Valider la sélection des séquences de scrollytelling (§2 bis) et leur ordre.

*La parallaxe est tranchée (29 déc. 2026) : aucune parallaxe continue ; les séquences narratives la remplacent.*
