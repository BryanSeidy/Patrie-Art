# STRATÉGIE SEO — PATRIE ART

Statut : version 1 — 28 décembre 2026
Objet : rendre le site trouvable (Cameroun, diaspora, partenaires, presse) sans promettre de positionnement chiffré, et garantir un HTML qui porte les vraies informations.
Cohérence : `SITEMAP.md`, `EDITORIAL_CONTENT_PLAN.md` (matrice, mots-clés), `FACT_CHECK_REGISTER.md`, `MASTER_PROMPT_OPENCODE.md` (lot 7), `TECHNICAL_ARCHITECTURE.md`.
Règle : aucun volume de recherche ni position n'est affirmé ici. Toute donnée d'audience doit être mesurée (Google Search Console) avant décision.

---

## 1. Constat technique (audit)

| Constat | Source | Impact |
|---|---|---|
| Pas de `robots.txt`, `sitemap.xml`, canonical, Open Graph, JSON-LD dans la version actuelle | `AUDIT_INITIAL.md` | Indexation et partage faibles |
| Compteurs écrits `0` dans le HTML, remplis par JavaScript | Recueil web (`CONTENT_INVENTORY.md` §11) | Chiffres invisibles pour les moteurs et lecteurs d'écran → **à vérifier sur le site actuel** avant d'affirmer |
| Plusieurs titres et sections dupliqués | `CONTENT_INVENTORY.md` §6 | Structure confuse |
| Site perçu comme une page unique | Retour du porteur (22 déc. 2026) | Peu de pages indexables |
| Redirections à mettre en place | `SITEMAP.md` | Préserver l'existant (`/about-patrie-art` → `/association`, `/workshops-events` → `/evenements`) |

## 2. Mots-clés : thèmes (à valider par mesure)

Aucun volume n'est renseigné. Les thèmes sont des hypothèses à confirmer dans un outil d'analyse de mots-clés et dans Search Console après publication.

| Famille | Exemples de requêtes (hypothèses) | Pages cibles |
|---|---|---|
| Marque | « Patrie Art », « PATRIE ART Douala », « Patrie'Art Cameroun » | Accueil, Association |
| Événement | « Nuit du Patrimoine Cameroun », « Nuit du Patrimoine Douala » | Événements, pages d'édition |
| Pratique | « danse traditionnelle Cameroun », « ateliers danse Douala », « cours danse traditionnelle enfants Douala » | Actions, Ateliers |
| Éducation | « culture à l'école Cameroun », « activités culturelles écoles Douala » | Action éducation |
| Création | « résidence artistique Cameroun », « masterclass danse Afrique centrale » | Projets, S'engager artiste |
| Soutien | « association culturelle Douala don », « soutenir association culturelle Cameroun » | Soutenir |
| Partenariat | « partenariat culturel Cameroun France », « coopération culturelle Strasbourg Douala » | Partenaires, Partenaire |

Règle : pas de bourrage de mots-clés ; un mot-clé principal par page, dans le titre et le premier paragraphe, sans répétition forcée.

## 3. Architecture et maillage

- Une page = une intention ; l'arborescence de `SITEMAP.md` est reprise telle quelle.
- Maillage interne : chaque fiche projet renvoie à son axe ; chaque fiche événement renvoie à son édition et à sa galerie ; chaque article renvoie à l'événement ou au projet concerné.
- Profondeur : toute page publique accessible en **3 clics** depuis l'accueil.
- Pages d'archive (éditions) : une URL par édition, pas de contenu dupliqué entre éditions.
- Fil d'Ariane sur toutes les pages intérieures, avec données structurées `BreadcrumbList`.

## 4. Balises par page (modèle)

| Balise | Règle |
|---|---|
| `<title>` | ≤ 60 caractères : « Titre de la page — PATRIE ART » |
| `meta description` | 120 à 155 caractères, unique, factuelle, sans chiffre non sourcé |
| `link rel="canonical"` | Absolue, une par page |
| `h1` | Un seul par page, descriptif |
| `lang="fr"` | Sur `<html>` |
| Open Graph | `og:title`, `og:description`, `og:image` (visuel dédié 1200×630, droits vérifiés), `og:url`, `og:locale` = `fr_FR` |
| Twitter / X card | `summary_large_image` avec la même image |
| Favicon / icônes | Logo officiel |

Exemple de titre (à valider) : « Nos actions — PATRIE ART ». Exemple de description (à valider) : « Éducation, formation, création et engagement social : découvrez les cinq axes d'action de PATRIE ART, association culturelle fondée en 2011. »

## 5. Données structurées (JSON-LD)

| Type | Où | Contenu | Garde-fou |
|---|---|---|---|
| `NGO` ou `Organization` | Global (accueil, mentions) | nom « PATRIE ART », URL, logo, `foundingDate` 2011 (validé), adresse **si confirmée**, `email` contact officiel | Pas de téléphone ni d'adresse non confirmés ; `sameAs` seulement pour les réseaux confirmés |
| `Event` | Fiche événement | nom, dates, lieu, `offers` (tarif) | Une date absente = pas de balisage `Event` |
| `Article` | Actualités | titre, date, auteur, image | Date de publication réelle |
| `BreadcrumbList` | Pages intérieures | chemin de navigation | — |
| `ImageObject` | Photos publiées | URL, légende, crédit (`creditText`), licence si applicable | Crédit renseigné conformément à `IMAGE_RIGHTS_AND_CREDITS.md` |

Chaque JSON-LD est validé dans l'outil de test des résultats enrichis avant mise en ligne.

## 6. Contenus et E-E-A-T

- **Preuve** : chaque chiffre et chaque date a une source (`FACT_CHECK_REGISTER.md`), visible sur la page.
- **Auteurs** : chaque article et page projet indique son responsable de contenu (nom à confirmer).
- **Expérience** : photos réelles avec légendes factuelles, rapports publiés (NDP acte 9 en document téléchargeable, si accord).
- **Transparence** : page « À propos » avec statut juridique, gouvernance, contact ; mentions légales complètes.
- **Fraîcheur** : date de dernière mise à jour visible sur les pages de contenu.

## 7. Performance comme facteur SEO

Cibles de `IMMERSIVE_EXPERIENCE.md` §9 : LCP < 2,5 s, CLS < 0,1, poids d'accueil < 1,2 Mo, images `width`/`height`, `loading="lazy"` sous la ligne de flottaison, WebP 480/960/1600.

## 8. Technique

- `robots.txt` : autorise les pages publiques ; bloque `/admin/` ; référence `sitemap.xml`.
- `sitemap.xml` dynamique : toutes les pages publiées, dates `lastmod` réelles ; pages `noindex` exclues.
- `/admin` : `noindex`, `Cache-Control: no-store`.
- Pages de recherche interne et filtres : `noindex` ou canonical vers la liste.
- 301 : `/about-patrie-art` → `/association` ; `/workshops-events` → `/evenements`.
- Erreurs 404 : page utile avec liens vers les parcours, statut 404 réel.
- HTTPS obligatoire en production (à confirmer avec l'hébergeur).
- Pas de contenu dupliqué entre `/evenements` et `/galerie` : la galerie renvoie vers l'événement.

## 9. Référencement local et diaspora

- Mentionner **Douala** dans les pages d'accueil, contact et événements, **si confirmé** pour chaque lieu.
- Pour la diaspora : pages de projets européens (Strasbourg, Dortmund) avec contenu propre, sans duplication des pages camerounaises.
- Profils externes à créer ou revendiquer uniquement après validation (voir `SOCIAL_MEDIA_ECOSYSTEM.md`) : Google Business Profile **à valider** (adresse non confirmée).
- Annuaires et presse : liens entrants à obtenir par contact direct, jamais par achat de liens.

## 10. Mesure

| Indicateur | Outil | Fréquence |
|---|---|---|
| Pages indexées et erreurs | Google Search Console | Mensuelle |
| Requêtes et clics | Search Console | Mensuelle |
| Vitesse et Core Web Vitals | Lighthouse, rapport terrain | À chaque release |
| Trafic (si analytics retenu) | Outil respectueux de la vie privée (`UX_USER_JOURNEYS.md` §7) | Mensuelle |
| Liens entrants | Search Console | Trimestrielle |

Aucun objectif de position n'est fixé. Les objectifs à fixer après trois mois de mesure.

## 11. Interdits

- Texte caché, mots-clés en blanc, pages satellites, faux avis, schémas de données non conformes.
- Achat de liens, échanges de liens massifs.
- Contenus générés sans relecture ni source.
- Indexation d'un chiffre non confirmé via JSON-LD.

## 12. Décisions attendues du porteur
1. Accès au compte Search Console et à l'outil d'analyse (propriétaire à désigner).
2. Confirmer le domaine de production et la redirection https.
3. Valider les titres et descriptions de pages (§4).
4. Confirmer les `sameAs` (réseaux officiels, §5).
