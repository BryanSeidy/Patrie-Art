# SITEMAP ET ARCHITECTURE DE L'INFORMATION (v1, à valider)

Principes (cf. `UX_RESEARCH.md`) : menu principal ≤ 6 entrées + un CTA, trois entrées de parcours depuis l'accueil (je participe / je soutiens / je collabore), aucune page sans fonction, contenu publié uniquement s'il est sourcé.

## Navigation principale
**L'association · Nos actions · Projets · Événements · Médiathèque · Actualités** + bouton **Nous soutenir**. « Contact » est dans le CTA secondaire et le pied de page. Mobile : menu plein écran, CTA fixe en bas pour les pages d'inscription.

## Arborescence et URLs
| URL | Page | Objectif | Contenu / source |
|---|---|---|---|
| `/` | Accueil | Comprendre qui est Patrie Art en 10 s et choisir un parcours | Hero photo NDP, mission, 3 parcours, projet à la une, prochain événement, chiffres **sourcés et datés**, partenaires, actualités |
| `/association/` | Présentation | Identité, devise, valeurs, statut | Dossier institutionnel ; devise « Ensemble construisons une identité camerounaise » ; valeurs Intégrité, Partage, Travail |
| `/association/histoire/` | Notre histoire | Chronologie depuis **2011** | Fiche synthétique ; jalons à valider (2013 = structuration ?) |
| `/association/equipe/` | Équipe et gouvernance | Humaniser, rassurer | Organigramme du dossier ; **accord individuel requis** |
| `/association/partenaires/` | Partenaires | Crédibilité | Uniquement partenaires confirmés ; logos HD |
| `/actions/` | Nos actions (5 axes) | Orienter | Éducation et transmission · Formation artistique · Création et diffusion · Engagement social · Coopération internationale |
| `/actions/{slug}/` | Page par axe | Détail + projets liés | À rédiger depuis dossier |
| `/projets/` | Catalogue des projets | Explorer, filtrer | Filtres : axe, statut (en cours / terminé / annoncé), année |
| `/projets/{slug}/` | Fiche projet | Contexte → objectifs → publics → activités → résultats sourcés → partenaires → galerie → documents | Modèle unique ; champ « statut » obligatoire |
| `/evenements/` | Agenda | À venir / passés | Date, lieu, tarif, inscription |
| `/evenements/{slug}/` | Fiche événement | Informations pratiques en tête, programme, inscription | Ex. NDP Acte 9 (rapport) |
| `/mediatheque/` | Photos, vidéos, affiches, presse, documents | Preuve et archives | Droits d'usage renseignés par média |
| `/actualites/` + `/actualites/{slug}/` | Actualités | Vie de l'association | Articles, communiqués, portraits |
| `/sengager/` | S'engager | Hub des 5 parcours | Participer · Bénévole · Artiste · Partenaire · Don |
| `/sengager/{participer,benevole,artiste,partenaire,soutenir}/` | Formulaires dédiés | Conversion | Un formulaire par type, destinataire dédié |
| `/contact/` | Contact | Coordonnées officielles + formulaire général | `contact@patrieart.com` ; téléphones **à confirmer** |
| `/mentions-legales/`, `/confidentialite/`, `/plan-du-site/` | Légal | Conformité | À rédiger ; statut juridique à fournir |
| `/admin/` | Administration | Gérer les contenus | Hors menu public, `noindex` |

Redirections 301 à prévoir : `/about-patrie-art/` → `/association/` ; `/evenements/` conservée ; `/workshops-events/` → `/evenements/`. Pages d'export WordPress supprimées après migration.

## Routage des formulaires
| Formulaire | Destinataire | Alias associé |
|---|---|---|
| Contact général | contact@ | |
| Candidature artiste / prestation | contact@ | artistes@ |
| Partenariat / don | partenariats@ | dons@ |
| Écoles et éducation | partenariats@ | education@ |
| Inscription atelier / formation / événement | inscriptions@ | evenements@ |
| Bénévolat | inscriptions@ | benevoles@ |
| Presse | presidence@ | presse@ |
Expéditeur technique : `site@patrieart.com`. Le responsable de chaque boîte sera désigné par l'équipe (en attente).

## Parcours prioritaires (à tester en Phase 6)
1. Parent / jeune : accueil → événement ou atelier → inscription (≤ 3 clics, ≤ 5 champs).
2. Partenaire : accueil → « Nous soutenir » → dossier de présentation → demande de partenariat.
3. École : accueil → axe Éducation → demande d'intervention.
4. Artiste : accueil → S'engager → candidature.
5. Journaliste / institution : accueil → médiathèque / presse.

## Modèle de contenus (pour la base de données)
`pages`, `projects`, `events`, `articles`, `media`, `documents`, `team_members`, `partners`, `impact_indicators` (valeur, **source, date, statut de vérification**), `submissions` (type, statut, assigné à), `users`/`roles`, `settings`. Détail en Phase 4.
