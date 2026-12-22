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
