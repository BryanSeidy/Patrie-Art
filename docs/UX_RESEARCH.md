# UX RESEARCH — Synthèse des supports de formation (version initiale)

Source unique : `UIUX_Design_Course_Ressources.txt` (transcriptions). Les références sont données par **source (S1–S6) et horodatage** de la transcription, faute de pages. Les principes sont adaptés à Patrie Art, pas recopiés.

## Sources identifiées
| Id | Contenu | Langue |
|---|---|---|
| S1 | Redesign d'une page produit : 15 erreurs UX/UI (icônes, alignement, couleur, typo, hiérarchie, barre d'action) | EN |
| S2 | Six principes de psychologie UX : valeurs par défaut, effet de gradient de but, réciprocité, effet IKEA/dotation, aversion à la perte, effet de contraste | FR |
| S3 | Feuille de route designer 2026 (fondations, craft, projets, portfolio, visibilité) | EN |
| S4 | Conseils 2027 : livrer un produit réel, story-telling, design system tokenisé, études de cas | EN |
| S5 | Cinq conseils avancés : personnalisation, recherche, suivi post-action, écrans de catégorie, méthode de saisie | FR |
| S6 | Bases UI en 10 min : signifiants, hiérarchie, grille 4 pt, typo, couleur, mode sombre, états, micro-interactions, overlays | FR |
| S7 | Cours SimplyLearn : recherche utilisateur, personas, empathy/scenario/journey maps, task flows, storyboard, analyse concurrentielle, présentation | EN |

## Matrice

| PRINCIPE | SOURCE | APPLICATION SUR PATRIE ART | DÉCISION DE DESIGN |
|---|---|---|---|
| Contraste du texte sur image : fond/dégradé, jamais le texte seul sur photo | S1 (00:40–01:20), S5 (7:15), S6 (08:37–09:01) | Hero photo/vidéo de la Nuit du Patrimoine, cartes projet avec photos de scène | Dégradé linéaire sombre sous le texte ; contraste AA mesuré ; pas de superposition sur zones claires |
| Un seul système visuel pour les images (fond, lumière, cadrage cohérents) | S1 (02:01–03:21), S5 (06:28–08:01) | Photothèque hétérogène (WhatsApp, Facebook, banque d'images) | Chartes de recadrage (ratios fixes 3:2 / 4:5), traitement colorimétrique léger commun, **écarter** les photos stock génériques |
| Alignement sur une grille et espacements multiples de 4 | S1 (03:39), S6 (02:11–03:06) | Compositions éditoriales asymétriques mais ancrées | Échelle d'espacement 4/8/16/24/32/48/96 px ; 12 colonnes desktop, 8 tablette, 4 mobile |
| Palette réduite : une couleur primaire + nuances ; couleur à valeur sémantique | S1 (04:17), S6 (05:03–05:45) | Charte genesart : marron `#432918`, vert `#2A7C05` | Rampes tonales dérivées des deux couleurs ; vert réservé aux actions/succès ; rouge/jaune uniquement erreur/alerte |
| Une seule famille typographique, la hiérarchie vient de taille/graisse/couleur | S1 (04:36), S6 (03:15–04:12) | Charte : police script William Nanoar pour le logo uniquement | Serif éditoriale pour titres + sans-serif pour texte (2 polices max) ; lettrage de la charte limité au logo ; interlignage titres 110–120 %, ≤ 6 tailles |
| Titre et signal de confiance proches ; informations à l'endroit du besoin | S1 (06:51), S5 (03:42–05:22) | Preuves d'impact près des CTA ; infos pratiques d'événement (date, lieu, prix) avant le texte | Fiches événement : bloc d'informations clé en tête ; badge de statut (à venir / passé / annoncé) |
| Icônes cohérentes (même style, même épaisseur) et lisibles seules | S1 (08:30) | Domaines d'action, réseaux sociaux | Un jeu d'icônes unique en trait ; étiquettes textuelles systématiques |
| Séparateurs discrets | S1 (08:52) | Sections longues | Filets fins de la couleur « ligne », pas de blocs lourds |
| Action principale unique, visible, avec contexte (quantité/prix avant clic) ; barre d'action collée | S1 (10:46–12:41) | Inscription atelier / événement ; « Soutenir » | CTA principal unique par page ; sur mobile barre d'action fixe en bas pour inscription |
| Valeurs par défaut intelligentes ; réduire la fatigue décisionnelle | S2 (00:00–01:45) | Formulaire d'inscription : type de demande, ville | Champs préremplis (Douala, sujet selon page d'origine) ; `autocomplete` ; 4–6 champs maximum |
| Progression visible, jamais à 0 % | S2 (01:45–03:15) | Parcours « Devenir bénévole/artiste/partenaire » | Formulaires en étapes avec indicateur « Étape 1 sur 3 » |
| Donner de la valeur avant de demander (réciprocité) | S2 (03:51–05:30) | Contenus consultables sans compte ; documents téléchargeables avant contact partenaire | Médiathèque et dossiers publics en accès libre ; formulaire partenaire après aperçu du dossier |
| Construction personnelle → engagement | S2 (05:40–07:00) | Candidature artiste / atelier | Parcours de candidature commençant par le choix de discipline et du profil |
| Cadrage par la perte à manier avec éthique | S2 (08:19–09:36) | Collecte de dons | **Non retenu** pour des raisons éthiques (association culturelle, contexte social) : on privilégie le récit d'impact sourcé, sans urgence artificielle |
| Effet de contraste du prix | S2 (09:36–11:00) | Futur don/sponsoring | Présenter des paliers de soutien avec ce qu'ils permettent concrètement |
| Contenus et accueil adaptés au niveau de l'utilisateur | S5 (00:25–02:04) | Visiteur nouveau / partenaire / participant | Accueil à trois entrées de parcours ; pas de personnalisation par compte en V1 |
| Recherche utile dès le focus (récent, populaire) | S5 (02:14–03:42) | Agenda/médiathèque : filtres | Filtres visibles (année, projet, type de média) plutôt que recherche seule |
| Suivi après action : message de confiance, étapes, humain | S5 (03:42–05:22), S7 (5:17–5:19) | Accusé de réception des formulaires, statut d'inscription | Page de confirmation + email d'accusé de réception ; délai de réponse annoncé uniquement s'il est tenu |
| Méthode de saisie adaptée (curseur vs champ texte) | S5 (08:14–10:02) | Formulaires | Champs texte pour dates/téléphones ; menus déroulants courts ; pas de curseurs |
| Signifiants et états : tout élément interactif a défaut/survol/focus/actif/désactivé/chargement/erreur | S6 (00:08–00:47, 07:31–08:01) | Boutons, champs, navigation | États documentés dans `DESIGN_SYSTEM.md` ; focus visible 3 px |
| Hiérarchie par taille, position, couleur ; contraste entre éléments | S6 (00:47–02:02) | Cartes projet/événement | Titre > date > lieu > tag ; prix/statut aligné à droite |
| Micro-interactions de confirmation | S6 (08:08–08:37) | Copie d'email, envoi de formulaire | Retours discrets (toast), respect de `prefers-reduced-motion` |
| Recherche utilisateur : qualitative + quantitative, observation sans influencer | S7 (18:14–35:00) | Absence actuelle de données utilisateurs | Plan de test léger : 5 participants (1 partenaire, 2 parents, 2 jeunes) sur prototype mobile ; analytics respectueuses |
| Personas, empathy/scenario/journey maps ; parcours < 3 clics | S7 (2:22–4:15), `STRATÉGIE UX` du dépôt | Persona partenaire/donateur et participant/parent | Cartes de parcours dans `UX_RESEARCH` v2, à compléter par entretiens réels |
| Task flow avec décisions et états d'erreur | S7 (4:19–4:40) | Connexion admin, inscription | Un flux par formulaire, message d'erreur explicite et possibilité de réessayer |
| Analyse concurrentielle (SWOT) avant présentation | S7 (4:52–5:11) | Autres associations culturelles et festivals | À faire en Phase 2 (sources publiques) ; ne pas copier |
| Présenter la recherche : adapter au public ; story + exemple réel | S7 (5:31–5:39) | Dossier de refonte | Livrables adaptés (association vs technique) |
| Mobile-first | S1, `STRATÉGIE UX`, S3 | Majorité de l'audience camerounaise sur mobile | Conception d'abord à 360 px ; poids de page maîtrisé |
| Livrer un produit réel plutôt qu'un prototype | S4 (00:33–02:33) | Site fonctionnel avec CMS | Aucun lien/bouton factice |
| Portfolio/étude de cas : problème → contraintes → options → décision → résultat | S3 (23:33), S4 (13:41) | Pages projets | Modèle de page projet avec contexte, objectifs, résultats **sourcés**, partenaires |
| Design system tokenisé, partagé design/code | S4 (07:31–08:21) | CSS à variables | Tokens CSS uniques ; aucune couleur codée en dur |
| Concevoir tous les états d'une fonction (erreurs, attente) | S4 (06:13) | Formulaires, upload admin | États vides/erreurs/chargement spécifiés |

## Contradictions et choix
- S1 conseille de **réduire le contraste** du texte courant, S6 de **réduire les bordures** en mode sombre : retenu pour l'interface, avec plancher **WCAG AA** (le cahier des charges prime).
- S2 recommande le cadrage par la perte ; **écarté** (cohérence éthique et d'image de l'association).
- S4 pousse « AI native / front-end moderne » ; le cahier des charges impose PHP et peu de JS : **non applicable** à la pile.
- S6 : grille 4 pt « non obligatoire pour des pages personnalisées » : retenu pour les composants, souplesse pour les compositions éditoriales.

## Limites
Aucune donnée utilisateur propre à Patrie Art n'existe encore. Les personas de `STRATÉGIE UX – SITE WEB PATRIE ART.txt` sont des hypothèses, non des résultats d'entretien.
