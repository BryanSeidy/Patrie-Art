# CHECKLIST UX (critères de recette)

Chaque critère vient des supports de cours (`UX_RESEARCH.md`) et sert de grille de test en Phase 6 : une page n'est livrée que si elle passe. Statut initial : à vérifier.

## Hiérarchie et lisibilité
- [ ] Un seul H1 par page ; le sujet et l'action principale se comprennent en 5 secondes sans défiler (S6).
- [ ] Une seule action principale visible par écran (S1).
- [ ] Texte courant ≥ 16 px, interlignage 1,5–1,65, ≤ 75 caractères par ligne (S1, S6).
- [ ] Contraste AA sur tous les textes, y compris sur photo (dégradé mesuré) (S1, S6).
- [ ] Pas plus de 2 familles typographiques, pas plus de 6 tailles par page (S6).
- [ ] Espacements multiples de 4 px, alignements sur la grille (S1, S6).

## Confiance et contenu
- [ ] Aucun chiffre sans source et date ; aucun texte de travail visible ; aucun témoignage anonyme (cahier des charges).
- [ ] Les chiffres sont dans le HTML (pas seulement ajoutés par JavaScript).
- [ ] Statut explicite sur chaque projet/événement : à venir, en cours, terminé, annoncé.
- [ ] Informations pratiques d'un événement (date, lieu, tarif, inscription) avant le texte long (S5).

## Navigation
- [ ] Menu ≤ 6 entrées + 1 CTA ; page courante signalée ; fil d'Ariane sur les pages profondes.
- [ ] Tout contenu clé à ≤ 3 clics depuis l'accueil.
- [ ] Filtres visibles sur projets, événements, médiathèque (S5).
- [ ] Lien « Retour » conserve les filtres (S7, pain point recensé).

## Formulaires (S2, S5)
- [ ] 3 à 6 champs ; valeurs par défaut intelligentes (ville, sujet selon la page d'origine) ; `autocomplete` correct.
- [ ] Étiquette visible (pas de placeholder seul), aide courte, message d'erreur à côté du champ, dit comment corriger.
- [ ] Parcours long en étapes avec progression « Étape 1 sur 3 » ; aucune progression à 0 %.
- [ ] Confirmation à l'écran **et** par email, avec le délai de réponse réel ; jamais « envoyé » si l'envoi a échoué.
- [ ] Champs numériques/téléphone : champ texte adapté, clavier mobile adapté, pas de curseur.

## États et interactions (S6)
- [ ] Chaque contrôle a défaut / survol / focus (3 px visible) / actif / désactivé / chargement / erreur.
- [ ] Retour immédiat à chaque action ; micro-interactions discrètes ; `prefers-reduced-motion` respecté.
- [ ] États vides, erreurs 404/500 et hors-ligne conçus (page utile, avec liens).

## Mobile et performance
- [ ] Conçu à 360 px d'abord ; cibles tactiles ≥ 44 px ; aucun défilement horizontal parasite (360, 390, 768, 1024, 1440).
- [ ] Menu mobile utilisable d'une main ; CTA d'inscription accessible sans remonter.
- [ ] Accueil < 1,2 Mo ; images WebP responsives ; LCP < 2,5 s sur connexion 3G rapide simulée.
- [ ] Galeries tactiles (balayage, fermeture évidente).

## Accessibilité (WCAG 2.2 AA)
- [ ] Navigation clavier complète, lien d'évitement, ordre de focus logique.
- [ ] Textes alternatifs réels ; vidéos sous-titrées ou transcrites.
- [ ] Formulaires et erreurs annoncés aux lecteurs d'écran (`aria-live`).

## Validation avec de vrais utilisateurs (S7)
- [ ] Test à 5 personnes minimum (partenaire, parent, jeune, artiste, bénévole) sur mobile ; observation sans aider ; notes verbatim ; 3 problèmes majeurs corrigés avant mise en production.
