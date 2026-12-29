# JOURNAL DE DÉCISIONS

## 2026-12-22 — Site « vivant » : effets, vidéo différée, pages publiques sans base
**Contexte.** Retour du porteur : site perçu comme une page unique, plate et monotone, sans effets ; demande d'utiliser les photographies de l'association et, si possible, une vidéo élégante sans nuire au chargement.

**Décisions.**
1. **Pages publiques livrées avant l'administration complète** (lots 3 + 7 du prompt maître, en avance sur les lots 1-2) : le contenu provient de `SiteContent`, enrichi uniquement de faits présents dans les sources du dépôt (dossier de présentation, rapport NDP acte 9, fiche synthétique), chacun affiché avec sa source. Quand les lots 1-2 seront faits, ces pages basculeront sur la base sans changer d'URL ni de gabarits.
2. **Vidéo d'arrière-plan en chargement différé strict** : `preload="none"`, aucun `src` dans le HTML ; JavaScript n'assigne la source que si le héros est visible, que l'utilisateur n'a pas demandé `prefers-reduced-motion` ni l'économie de données, et met la lecture en pause hors écran. L'affiche (Spectacle.jpg, 94 Ko) fait office d'image de départ (LCP) ; la vidéo fond en douceur par-dessus (`opacity` 1,4 s). Aucun ré-encodage (ffmpeg absent du poste) : fichier existant `videos/background_dance1.mp4` (1,7 Mo).
3. **Effets sans JavaScript obligatoire ni style inline** (CSP) : révélations au scroll uniquement si `html.js` ; boutons à reflet balayant, flèches qui glissent, soulignements animés, zooms d'images au survol, parallaxe légère bornée, compteurs animés dont la valeur réelle reste dans le HTML, visionneuse accessible (focus piégé, flèches, Échap, balayage). Tout est neutralisé par `prefers-reduced-motion`.
4. **Correction du préfixe de base** (`Request::fromGlobals`) : la base est désormais calculée par `DOCUMENT_ROOT` vs racine du projet. L'ancien calcul depuis `SCRIPT_NAME` donnait `/evenements` comme préfixe sous le serveur PHP intégré dès la première page imbriquée.
5. **`/soutenir` sans lien inventé** : le bouton HelloAsso ne s'affiche que si `donate.helloasso_url` (nouvelle clé de `config.example.php`, vide par défaut) contient une URL https vérifiée par l'association.

**Conséquence.** Le site est publiable en l'état côté lecture ; la saisie autonome par l'équipe reste le chantier des lots 1-2 (services + administration), inchangé.

## 2026-12-29 — Parallaxe : aucune parallaxe continue ; immersion par scrollytelling
**Contexte.** Conflit entre la décision du 22 déc. 2026 (« parallaxe légère bornée » mise en place) et `DESIGN_DIRECTION.md` (« Pas de parallaxe »). Validation du porteur sur les livrables P0.

**Décision.**
1. **Aucune parallaxe continue en V1** (héros, images de contenu) : les effets de parallaxe existants sont retirés au lot 5.
2. L'immersion est assurée par le **storytelling visuel, le scrollytelling, les séquences narratives, les transitions et les interactions pertinentes** (`IMMERSIVE_EXPERIENCE.md` §2 bis). L'absence de parallaxe ne doit pas conduire à un site classique ou statique.
3. Les révélations au défilement (si `html.js`, désactivées en `prefers-reduced-motion`), la vidéo différée, le zoom léger et les micro-interactions sont conservés.
4. Les 14 contradictions de `FACT_CHECK_REGISTER.md` §5 sont classées par priorité (bloquantes / produit / non bloquantes) avec recommandation et statut ; les informations incertaines restent « non confirmées ».

**Conséquence.** `CREATIVE_DIRECTION.md` §4, `IMMERSIVE_EXPERIENCE.md` §1–2 bis, `OPEN_CODE_IMPLEMENTATION_PLAN.md` lot 5, `QUALITY_REVIEW.md` et `PHOTOGRAPHIC_DIRECTION.md` sont alignés. La parallaxe n'est plus un point bloqué pour OpenCode.

## 2026-12-29 — Coordonnées officielles confirmées par le porteur
**Contexte.** Le porteur a fourni les coordonnées officielles à publier sur le site.

**Décision.**
1. Adresse : « Douala Ange Raphael Fin Goudron après Hôtel Le Select » (Cameroun).
2. Téléphones : `+237 693 06 08 66` et `+33 6 95 57 50 56`. Le `+237 6 56 85 58 22` figure sur la page Facebook : à confirmer comme contact public avant affichage. L'e-mail `artpatrie@gmail.com` et le téléphone `+237 699 336 963` de l'affiche ateliers ne sont pas confirmés.
3. HelloAsso : `https://www.helloasso.com/associations/patrie-art` (lien officiel pour le bouton « Faire un don »).
4. Facebook : `https://www.facebook.com/patrieart/`. LinkedIn : `https://cm.linkedin.com/in/patrie-art-cameroun-69bb31215` (URL à vérifier avant mise en ligne).
5. `FACT_CHECK_REGISTER.md` §3 : ces lignes passent au statut PUBLIÉ (niveau B, source porteur, 29 déc. 2026). La parallaxe n'apparaît plus dans les validations en attente (§7) ; elle reste une consigne d'implémentation du lot 5.

**Conséquence.** Le pied de page, la page contact, les mentions légales (adresse) et le bouton HelloAsso du lot 9 peuvent être implémentés avec ces valeurs confirmées.
