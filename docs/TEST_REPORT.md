# RAPPORT DE TESTS (en cours)

Environnement : PHP 8.3.6 CLI, MariaDB 10.11, serveur PHP intégré. Pas Hostinger : le comportement sur l'hébergement réel reste à vérifier.

## Fait (6 déc. 2026)
| Test | Résultat |
|---|---|
| `php -l` sur tous les fichiers du socle | OK |
| `php tests/run.php` (config, routeur, validation, échappement, IP) | OK |
| Migration `001_init.sql` sur base vide, 21 tables, rejouable | OK |
| Routes `/`, `/contact`, `/contact/merci`, `/sante` | 200 |
| URL inconnue → 404 ; dossiers privés (`/app/...`) → 403 (routeur de test, pas `.htaccess`) | OK |
| Formulaire valide → 303 vers `/contact/merci`, enregistrement en base, email à `partenariats@` pour le type partenariat, accusé de réception | OK (envoi en mode journal, pas de vrai SMTP) |
| Jeton CSRF invalide | 419 |
| Champs invalides / type forgé / consentement manquant | 422 avec messages par champ |
| Injection d'en-tête dans l'email | refusée |
| Champ piège (honeypot) | ignoré sans traitement |
| Limite de débit (5 par heure) | 429 à partir du 6e essai |
| Échec SMTP (serveur injoignable) | 502, message « rien n'a été envoyé », saisie conservée, statut `mail_failed` en base |
| Base indisponible | site utilisable, erreurs journalisées, `/sante` indique `indisponible` |

## Administration (6 déc. 2026)
| Test | Résultat |
|---|---|
| `/admin` sans session | redirigé vers la connexion |
| Mauvais mot de passe / compte inconnu | même message (401), pas de fuite d'existence du compte |
| CSRF absent à la connexion | 419 |
| Première connexion : changement obligatoire, accès bloqué tant qu'il n'est pas fait | OK |
| Mot de passe < 12 caractères | refusé avec message |
| Liste et détail des demandes ; XSS dans nom/objet/message | échappé (aucune balise exécutable) |
| Mise à jour du statut avec CSRF / sans CSRF / statut forgé / responsable inexistant | OK / 419 / ignoré / ignoré |
| Déconnexion par GET | 405 ; par POST avec CSRF : OK |
| Rôles : contributeur sur `/admin/demandes` | 403 |
| Verrouillage après 5 échecs (15 min) | 429, y compris avec le bon mot de passe ; levé après la fenêtre |
| Journal d'audit | connexions, échecs, changements, mises à jour ; aucun mot de passe enregistré |
**Défaut trouvé et corrigé pendant les tests :** le verrouillage ne se déclenchait pas à cause d'un décalage de fuseau horaire PHP/MySQL (comparaison désormais faite par la base).

## Compatibilité PHP et sous-dossier (10 déc. 2026)
| Test | Résultat |
|---|---|
| Analyse syntaxique PHP-Parser ciblant PHP 8.0 sur les 40 fichiers du socle | OK après correction (l'erreur signalée sur WAMP, `readonly` en ligne 9 de `Request.php`, est reproduite à l'identique avant correction) |
| Même analyse ciblant PHP 8.1 | OK |
| Site servi à la racine et dans un sous-dossier `/Patrie-Art/` (accueil, contact, connexion admin) : 18 liens et ressources chacun | aucun lien cassé |
| Formulaire et redirections en sous-dossier | OK |
| `php tests/run.php` (17 vérifications dont préfixe de sous-dossier) | OK |
Limite : le code n'a pas été **exécuté** sur un vrai PHP 8.0 (seule l'analyse syntaxique cible 8.0 ; l'exécution a lieu sous PHP 8.3).

## Médiathèque (14 déc. 2026)
| Test | Résultat |
|---|---|
| `php tests/media_integration.php` (15 vérifications) | OK |
| Photo valide : variantes 480/960/1600 générées aux bonnes largeurs, plus légères que la source | OK |
| Doublon (même contenu) | reconnu, même identifiant |
| Texte ou script PHP renommé en .jpg | refusé |
| Image valide avec code PHP ajouté à la fin | acceptée mais ré-encodée : aucun code dans les fichiers produits |
| Métadonnées GPS ajoutées dans l'EXIF | supprimées |
| PNG transparent, image de 64 millions de pixels, fichier vide | accepté / refusé / refusé |
| Import des 83 photos du manifeste, puis rejeu | 78 importées (5 copies identiques), 0 erreur ; rejeu : 83 reconnues, 0 import |
| 20 ressources de l'accueil, du contact et de la connexion admin (logos, favicons, styles, polices) | toutes chargées |
Incident d'environnement : le poste de travail de l'assistant a été réinitialisé en cours de session ; le code non commité a été refait puis retesté (mêmes résultats).

## Non vérifié
Rendu visuel navigateur et responsive (aucun test sur 360/390/768/1024/1440 px à ce jour) · SMTP réel Hostinger · `.htaccess` (le routeur de test ne l'exécute pas) · accessibilité automatisée · performances · version PHP de l'hébergement.

## Refonte « site vivant » + pages publiques (22 déc. 2026, branche `feature/site-complet`)
| Test | Résultat |
|---|---|
| `php -l` sur tous les fichiers PHP modifiés/créés (socle + 19 gabarits + partiels) | OK |
| `php tests/run.php` | **45 vérifications OK** (17 historiques + routes publiques, slug inconnu → 404, 301, sitemap, CSP sans style inline, vidéo `preload="none"`, chiffres dans le HTML) |
| `php tests/crawl.php` (accueil + 9 pages de départ) | **69 URL explorées, 40 pages HTML, aucun lien cassé** |
| Bug trouvé et corrigé : `Request::fromGlobals()` déduisait la base de `SCRIPT_NAME` (faux sous php -S : `/evenements/index.php`) → base calculée depuis `DOCUMENT_ROOT` vs racine du projet, repli `SCRIPT_NAME` seulement si indéterminable (+ `DOCUMENT_ROOT=""` en CLI traité) | Corrigé, tests sous-dossier regagnés |
| Bug trouvé et corrigé : routeur de test sans `urldecode` (images à espaces « NDP9 (5).jpg » → 404 en dev) | Corrigé |
| Navigateur réel (onglet intégré) : vidéo hero `background_dance1.mp4` — **différée** (poster Spectacle.jpg 94 Ko d'abord ; lecture seulement si héros visible, jamais si `prefers-reduced-motion` ou `Save-Data`) | `playing: true` après chargement différé, vérifié en session |
| Visionneuse : ouverture, flèche droite (image suivante), Échap (fermeture), focus sur le bouton Fermer | OK |
| Débordement horizontal sur `/projets` | Aucun (985 px) ; erreurs console : aucune |
| Lighthouse (onglet intégré, page d'accueil) | **Accessibilité 100 · Bonnes pratiques 100 · SEO 100** (perf non notée par l'outil) |
| Charge initiale mesurée (poster hero + CSS + JS + 2 polices préchargées + logo, hors HTML, **hors vidéo différée**) | **227 Ko** |
| `send-mail.php` (ancien script exposé) déplacé dans `legacy/` (déjà bloqué par `.htaccess` + routeur de test) | 404 en public, 403 dans `legacy/` |

### Non vérifié / limites de cette passe
- **Capture d'écran impossible** dans l'environnement de l'assistant (fenêtre du navigateur intégré non visible) : le rendu visuel desktop/mobile 360-1440 px n'a pas été _vu_ ; contrôles faits par DOM (débordement, erreurs console, Lighthouse). À valider d'un œil humain sur `/` dans le navigateur WAMP.
- L'IntersectionObserver ne se déclenche pas dans l'onglet intégré non rendu : un filet de sécurité JS révèle les éléments déjà dans la fenêtre après 2,6 s et démarre la vidéo si le héros est visible.
- Vidéo non ré-encodée (pas de ffmpeg sur le poste) : version 1,7 Mo existante, en chargement différé uniquement.
- Pages publiques alimentées par `SiteContent` (données sourcées du dépôt) en attendant les lots 1-2 (services + administration complète + import `MediaService`) : les images servies sont les originaux de `images/` raisonnablement dimensionnés (< 300 Ko pour celles mises en avant), pas encore les variantes `uploads/`.
- SMTP réel, `.htaccess` Apache réel et PHP 8.0 du porteur : non exécutés ici (PHP 8.5 CLI local).

## Lots 0 à 3 du plan d'implémentation (29 déc. 2026, branche `feature/site-complet`)
| Test | Résultat |
|---|---|
| Lot 0 : branche, arbre propre, `legacy/send-mail.php` présent, baseline | `feature/site-complet` (2 commits docs en avance sur origin) ; arbre propre ; `php tests/run.php` = 45 OK avant modifications |
| Lot 1 : aucun élément À VALIDER/BLOQUÉ rendu — budget Bâtir le Commun (318 000 €), « 9 éditions », distinctions/PISCA, article associé | Vérifié par tests ajoutés (54 au total) : absents du HTML de `/`, `/projets`, `/association/histoire`, `/actualites` (2 articles publiés) ; `/projets/batir-le-commun` → 404 public ; numérotation NDP neutralisée (« édition de mai 2025 », année+thème) en attendant l'arbitrage du porteur |
| Lot 1 : photo « PA NPD X (1) » (enfants identifiables, consentement unknown) | Retirée de l'album Ateliers (vérifié par test) |
| Lot 2 : échelle 14/16/18/22/32/48/72 appliquée ; contrastes mesurés (script temporaire exécuté) | 8/8 paires ≥ 4,5:1 (min : terre/marron 4,60:1) ; aucune police externe, aucun `style=` inline (test existant) |
| Lot 3 : états documentés (`DESIGN_SYSTEM.md` §8) ; menu mobile plein écran ; pagination + carte personne + bouton `aria-busy` ajoutés en CSS | CSS en place ; menu plein écran non vérifié visuellement (voir limite ci-dessous) |
| Parallaxe retirée (avance du lot 5, décision porteur 29 déc.) | 0 occurrence `data-parallax` dans `app/`+`assets/` (test : accueil sans attribut) ; bloc JS et règle CSS morte supprimés |
| `php -l` sur fichiers modifiés | OK |

### Non vérifié dans cette passe
- Rendu visuel navigateur (la capture était impossible le 22 déc. dans l'onglet intégré ; menu plein écran et nouvelle échelle typo vérifiés par code/CSS, pas à l'œil) — à contrôler sous WAMP.
- `tests/crawl.php` et Lighthouse non relancés le 29 déc. (modifications de contenu sans changement de liens hors slug événement renommé, couvert par `run.php` ; le crawl reste à rejouer au lot 11).
- SQL/DB non touchés (lot 1 en fichier, administration = lot 10).

## Lots 4 à 11 du plan d'implémentation (29 déc. 2026, branche `feature/site-complet`)
| Test | Résultat |
|---|---|
| Lot 4 : 25 URL — routes publiques + 6 parcours `/sengager/*` — toutes 200 ; slug inconnu → 404 ; une seule `h1` par page (test automatisé sur 9 pages) | OK (67 vérifications au total dans `run.php`) |
| Lot 4 : coordonnées confirmées du registre (`+237 693 06 08 66`, `+33 6 95 57 50 56`, adresse « après Hôtel Le Select », attestation 001/AA/MINAC/DRAC/LT) rendues ; numéro `656 855 822` absent du rendu | Vérifié par tests ; note : le message du porteur à OpenCode mentionnait les numéros du dossier (`656…/696…/751…`) — le registre commité (`da7138b`) fait foi, arbitrage à confirmer par le porteur |
| Lot 4 : logos partenaires non rendus (« en cours ») ; noms cités en texte depuis le rapport NDP (mai 2025) | OK |
| Lot 5 : chapitres numérotés (7), scène pleine largeur à légende (visible au défilement, `opacity` de la légende = 1 après révélation), filet terre cuite, vidéo différée (`playing: true` en navigateur), zéro parallaxe | Vérifié en navigateur réel (captures desktop) ; `prefers-reduced-motion` : revues CSS en place, non testé en émulation navigateur ici |
| Lot 6 : helper `media-img.php` (srcset si variantes `uploads/` présentes, sinon original) ; `MediaService` inchangé (variantes 480/960/1600 WebP q76, ré-encodage, EXIF/GPS supprimés — démontré le 14 déc., 15 vérifications) | Helper en place et linté ; **import en base non rejoué ici** : MySQL local arrêté (connexion refusée) — `tests/media_integration.php` à relancer quand la base de test est démarrée |
| Lot 7 : `sitemap.xml` dynamique (source unique `PageController::publicPaths()`, inclut les 6 parcours), canonical/OG/Twitter existants, `BreadcrumbList` JSON-LD ajouté sur fiches projet/événement/article, `sameAs` (Facebook/LinkedIn confirmés) dans le JSON-LD NGO, `/admin` en `noindex` | OK par tests ; validation Rich Results : non exécutée (outil externe) |
| Lot 8 : pages `/sengager/{participer,benevole,artiste,partenaire,ecole,soutenir}` dédiées → formulaire unique existant pré-rempli (`/contact?type=…`, CSRF + limitation + enregistrement + accusé déjà testés le 6 déc.) | OK ; formulaires 100 % dédiés (pièces jointes) : non faits, hors périmètre V1 (déjà tracé) |
| Lot 9 : bouton HelloAsso rendu depuis la valeur confirmée du registre (https, nouvel onglet, `rel="noopener"`) ; repli sans lien factice si la clé config est vide et l’info absente | OK par test |
| Lot 10 : administration existante (connexion, rôles, demandes, audit, CSRF) — inchangée ce lot | Déjà testée le 6 déc. (voir ci-dessus) |
| Lot 11 : `php tests/run.php` | **67 vérifications OK** |
| Lot 11 : `php tests/crawl.php` (accueil + 9 départs) | **69 URL explorées, 44 pages HTML, aucun lien cassé** |
| Lot 11 : navigateur réel — accueil desktop (hero vidéo, chapitres, scène), menu (ouverture/Échap testés au clavier via DOM, console sans erreur) | OK ; **Lighthouse indisponible dans cet environnement** (non bundlé par l’app desktop, comme le 22 déc.) ; émulation mobile 360 px et captures mobile : non obtenues (l’onglet intégré suit la fenêtre du poste) |
| Charge initiale accueil (mesurée le 22 déc., inchangée en structure) | 227 Ko hors HTML, vidéo différée exclue |

### Point de contrôle intermédiaire (fin du lot 5)
- **Terminé** : lots 4 (structure/navigation/25 URL + parcours), 5 (séquences narratives §2 bis : chapitres, scène pleine largeur, filet, vidéo différée — sans parallaxe), 6 (helper d’image + pipeline), 7 (SEO structuré), 8 (parcours dédiés), 9 (HelloAsso).
- **URL concernées** : `/`, `/association{,/histoire,/partenaires}`, `/actions{,/{axe}}`, `/projets{,/{slug}}`, `/evenements{,/{slug}}`, `/galerie{,/{album}}`, `/actualites{,/{slug}}`, `/sengager{,/{6 parcours}}`, `/soutenir`, `/contact`, `/mentions-legales`, `/confidentialite`, `/plan-du-site`, `/sitemap.xml`.
- **Problèmes ouverts** : (1) navigateur mobile non émulé ici — menu plein écran vérifié par DOM/clavier, pas à l’œil en 360 px ; (2) MySQL local arrêté → `media_integration.php` et import photos en base non rejoués ; (3) divergence de numéros entre le message porteur (`656/696/751`) et le registre commité (`693/95 57`, ★ retenu) — à trancher ; (4) mentions légales encore incomplètes (directeur de publication, hébergeur).
- **GO/NO-GO** : **GO** pour la recette porteur (lot 11 restant : base de test + mobile à l’œil + Lighthouse externe). Aucun bloquant technique ; les points ci-dessus sont des vérifications, pas des blocages de code.

## Passe de finition UX/UI mobile-first (30 déc. 2026, branche `feature/site-complet`)
| Test | Résultat |
|---|---|
| Menu mobile : icône hamburger à 3 barres (plus de texte « Menu » visible), libellé accessible « Ouvrir/Fermer le menu », transformation en croix, ouverture en cascade des liens, fermeture plus rapide (`.is-closing` 190 ms vs ouverture .34 s), Échap + clic lien, verrouillage du défilement (`body.menu-open`, focus ramené) | Vérifié en navigateur réel par DOM : bouton bascule `aria-expanded`, état `is-closing` après Échap, focus sur le premier lien à l’ouverture ; console sans erreur. Le rendu visuel en émulation 360 px reste à confirmer à l’œil (l’onglet intégré suit la fenêtre du poste, pas d’émulation 360/390 px disponible ici) |
| View Transitions natives (progressive enhancement) : `@supports` + fondu .22/.32 s, JS `document.startViewTransition` avec repli navigation directe, désactivé en `prefers-reduced-motion` | Présent (`typeof document.startViewTransition === 'function'` dans Chromium intégré) ; aucun SPA/Barba ajouté ; Lenis non retenu (injustifié face au défilement natif) |
| Retour en haut : bouton discret apparu seulement sur pages longues (>600 px défilés) | Présent dans le DOM (`#retour-haut`) ; seuil testé visuellement au prochain contrôle mobile |
| Liens de retour contextuels (« Retour aux projets/événements/actualités/galerie », fil d’Ariane conservé, historique natif inchangé) | En place sur projet, événement, article, album, axe, parcours |
| Hover-only : légendes mosaïque et flèches cartes toujours visibles sur tactile (`@media (hover:none)`) ; effets hover réservés à `(hover:hover) and (pointer:fine)` | CSS en place |
| Favicon : symbole seul sans fond blanc — `favicon.svg` (transparent), `favicon-48/32.png`, `favicon.ico` multi-résolution 16/32/48 (4,2 Ko), `apple-touch-icon.png` 180 | Générés depuis `images/brand/patrieart-symbole.png` (pad carré + marge 12 %) ; liens déclarés dans le layout ; rendu onglet à confirmer à l’œil |
| `php tests/run.php` | **67 vérifications OK** (inchangé : aucune route modifiée) |
| `php tests/crawl.php` | **72 URL explorées, 44 pages HTML, aucun lien cassé** |
| Navigateur réel : hero vidéo en lecture, aucun débordement horizontal, aucune erreur console | OK |
| Lighthouse / émulation 360-390 px | **Non exécutés** (Lighthouse non bundlé dans l’app desktop ; pas d’émulation viewport ici) — à faire en externe/WAMP |

## Recette finale (30 déc. 2026, branche `feature/site-complet`) — contrôles réalisés vs restants
| # | Contrôle | Réalisé ? | Preuve / résultat |
|---|---|---|---|
| 1 | Responsive 360/390 px (inspection visuelle) | **Partiel** | Fenêtre intégrée = 783 px (pas d’émulation viewport disponible dans les outils navigateur : seuls `screenshot`/`lighthouse`/`tabs.open` existent). Vérifié par DOM : aucun débordement (`scrollWidth ≤ clientWidth`), corps 16 px, menu mobile présent avec `aria-expanded`, ouverture/Échap/verrouillage fonctionnels, légendes visibles sur tactile (`@media (hover:none)` en place). **Reste** : capture à l’œil en 360×800 / 375×812 / 390×844 (WAMP ou téléphone). |
| 2 | Favicon (transparence, proportions, lisibilité) | **Réalisé (mesuré)** | `favicon.ico` servi (HTTP 200) ; `favicon-48.png` lu en navigateur : 48×48, 1 670 px transparents / 397 opaques sur 2 304 — symbole seul, aucun fond blanc. Proportions : pad carré + marge 12 % dans le générateur. **Reste** : coup d’œil dans l’onglet réel (rendu navigateur). |
| 3 | Parcours de retour + filtres + accès direct fiche | **Réalisé** | Fiche ouverte directement (`/projets/nuit-du-patrimoine`) : lien « Retour aux projets » présent, fil d’Ariane « Accueil › Projets › … » ; retour liste avec `?axe=creation-diffusion` : option sélectionnée, 2 cartes. Historique natif inchangé. |
| 4 | Menu, transitions, formulaires avec `prefers-reduced-motion` | **Partiel** | Règles CSS présentes (feuille lue en navigateur), garde JS (`reduced`) en place, View Transitions coupées en reduced-motion par CSS. Menu testé au clavier (Échap → `is-closing`, déverrouillage). Formulaire `/contact` vérifié (POST, CSRF, honeypot, champs) — aucun envoi réel. **Reste** : émulation `prefers-reduced-motion` dans un vrai navigateur (DevTools/Windows) — l’environnement ne la force pas (`matchMedia` = false ici). |
| 5 | Tests de régression ciblés | **Réalisé** | 8 vérifications ajoutées dans `tests/run.php` (hamburger sans texte, View Transitions + repli, hover:none, favicon SVG/ICO, retour en haut, retour contextuel, filtre conservé, légendes mobiles). Suite : **75 OK**. |
| 6 | Lighthouse + MySQL/import photos | **Restant à effectuer** | Lighthouse indisponible dans l’app desktop (déjà signalé les 22/29 déc.) ; MySQL local arrêté (connexion refusée) → `tests/media_integration.php` et `database/import-photos.php` non rejoués. À lancer : base de test démarrée, puis recette Lighthouse mobile/desktop. |
| — | Suite PHP complète | Réalisé | `php tests/run.php` → **75 vérifications OK** |
| — | Crawl | Réalisé | `php tests/crawl.php` → **72 URL, 44 pages HTML, aucun lien cassé** |
| — | Console navigateur | Réalisé | Aucune erreur console pendant les contrôles |
| — | Hero vidéo | Réalisé | `playing: true` après chargement différé (poster d’abord) |

**Défauts constatés** : aucun défaut bloquant corrigé pendant cette recette (aucun changement de code applicatif, seuls les tests ont été ajoutés). Limites d’environnement documentées ci-dessus (pas d’émulation viewport/Lighthouse/MySQL ici).

## Correction ciblée mobile — composition et hiérarchie (30 déc. 2026)
| Point | Résultat (navigateur réel) |
|---|---|
| 1. Hamburger sans cercle | `.nav-toggle` : `border:0`, fond transparent, 48×48 px (zone tactile conservée), croix à l’ouverture inchangée. Vérifié : `borderTopWidth = 0px`, capture avant/après |
| 2. Hero mobile hiérarchisé | Surtitre compact (`.hero-eyebrow`) → titre dominant (`clamp(2.4rem,9vw,3.1rem)`, max 13ch) → description courte → **un seul CTA primaire pleine largeur** (52 px mesurés) + lien secondaire discret « Voir la galerie » (souligné, 48 px). Capture avant/après |
| 3. Indicateur « DÉCOUVRIR » | Supprimé du DOM accueil (`cue: false` en navigateur) et masqué sur mobile (`.hero-cue{display:none}`) — plus de superposition ni de redondance avec « Découvrir nos projets » |
| 4. Boutons uniformes | `.btn` : `min-height:52px`, rayon 14 px, typo 1 rem/600, padding .8rem 1.5rem, flèche alignée (`gap`), enfoncement au clic `scale(.985)` — appliqué partout (primary/secondary/light/ghost) |
| 5. Cadrage hero | `object-position: center 38%` (desktop), `center 32%` (mobile) sur poster + vidéo ; dégradé existant conservé |
| 6. Liens de retour | Libellés « Tous les projets / Toutes les actualités / Tous les événements / Retour à la galerie… », bloc `.detail-return` 48 px avec filet, au-dessus du titre (`aboveTitle: true` mesuré) ; fil d’Ariane et filtre `?axe=` inchangés |
| 7. Densité | Suppression du cercle hamburger et de la cue ; aucun badge ajouté ; espacements hero resserrés par la hiérarchie, pas par réduction arbitraire des tailles |
| 8. Validation | Captures navigateur réel (hero + fiche projet) ; `php tests/run.php` → **76 OK** (dont nouveau test cercle/cue) ; crawl **72 URL / 44 pages / aucun lien cassé** ; console sans erreur ; overflow : aucun |
| Défaut constaté et corrigé | Double flèche « ← ← » sur les liens de retour (texte + CSS) — corrigé le même jour (flèche uniquement en CSS) |
| Non vérifié | Émulation exacte 360×800 / 390×844 (l’onglet intégré suit la fenêtre du poste, ~783 px) : contrôles par DOM + règles media queries ; Lighthouse/MySQL/import photos toujours restants |

## Mission senior UX/UI — audit et validation (30 déc. 2026)
| Contrôle | Résultat |
|---|---|
| Audit réel navigateur (accueil, liste filtrée, fiche projet/article/événement/album/axe, contact) | Voir `docs/UX_UI_AUDIT.md` (UX-01→06) ; retours mesurés visibles 49 px au-dessus du titre sur les 5 familles ; filtre `?axe=creation-diffusion` restauré (2 cartes) ; ouverture directe fiche OK ; formulaire CSRF/honeypot présent (aucun envoi) |
| Captures avant/après | Hero mobile et fiche projet capturés dans le navigateur intégré (fenêtre ~443 px — pas d’émulation 320/360/375/390 px disponible ; limite documentée dans l’audit) |
| `php tests/run.php` | **76 vérifications OK** |
| `php tests/crawl.php` | **72 URL, 44 pages HTML, aucun lien cassé** |
| Console navigateur | Aucune erreur pendant les parcours |
| Reste à effectuer | Émulation exacte 360/390 px à l’œil (WAMP/appareil), Lighthouse, MySQL/import photos, arbitrage numéros 656/693 |

### Reste à faire (lots du prompt maître non traités dans cette passe)
Lot 1 (services de contenu), lot 2 (administration CRUD complète), lot 4 avancé (formulaires spécialisés dédiés — le formulaire de contact unique à 7 types couvre déjà les parcours), lot 5 (seeds + import photos en base), fin du lot 6 (déclaration de don en base + écran de confirmation ; la page `/soutenir` masque le bouton tant que `donate.helloasso_url` est vide), fin du lot 9 (guides ADMIN/DEPLOYMENT/CONTENT), lot 10 (déplacement du reste des restes WordPress vers `legacy/`).
