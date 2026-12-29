# PARCOURS UTILISATEURS — PATRIE ART

Statut : version 1 — 28 décembre 2026
Objet : personas (hypothèses), cinq parcours prioritaires, flux de tâches avec états d'erreur, et décisions d'interface issues de `UX_RESEARCH.md`.
Limite : aucun entretien utilisateur n'a encore été mené. Les personas sont des **hypothèses** à tester (`UX_RESEARCH.md`, S7).

---

## 1. Personas (hypothèses à valider)

| Persona | Qui | Besoin principal | Freins probables | Mesure de succès |
|---|---|---|---|---|
| **P1 — Parent** | Parent d'un enfant de 6 à 14 ans, Douala | Savoir si un atelier existe, quand, à quel prix | Connexion mobile lente, peu de temps, doute sur le sérieux | Inscription en ≤ 3 clics |
| **P2 — Jeune** | 15–25 ans, danse ou arts | Participer, se former, candidater | Informations dispersées, pas de réseau social officiel identifié | Trouver un atelier ou un formulaire en < 1 min |
| **P3 — Partenaire / institution** | Entreprise, école, collectivité, fondation | Comprendre la structure, la crédibilité, les modalités | Absence de dossier téléchargeable, chiffres non sourcés | Demander le dossier partenaire |
| **P4 — Artiste** | Danseur, chorégraphe, musicien | Candidater à une masterclass, une résidence, un spectacle | Critères flous, pas de délai | Envoyer une candidature complète |
| **P5 — Donateur** | Personne qui veut soutenir | Savoir où va l'argent, donner en confiance | Crainte de paiement non sécurisé | Aller sur HelloAsso avec confiance |
| **P6 — Journaliste / chercheur** | Presse, universitaire | Chronologie, chiffres sourcés, contact presse, archives | Données contradictoires | Trouver contact presse et dates sourcées |

Les personas du dépôt (`STRATÉGIE UX – SITE WEB PATRIE ART`) sont repris et enrichis ; leur validation passe par cinq entretiens (1 partenaire, 2 parents, 2 jeunes) — `UX_RESEARCH.md` S7.

## 2. Cinq parcours prioritaires

### Parcours A — Parent : trouver et inscrire un enfant
**Point d'entrée** : accueil → « Je participe » ou recherche Google d'un atelier.
**Étapes** :
1. Accueil : compréhension de l'offre en 10 s (héros + axes).
2. `/actions/education-et-transmission` ou `/evenements` : liste des ateliers à venir avec âge, lieu, date, tarif.
3. Fiche événement : bloc d'infos en tête, bouton « S'inscrire ».
4. Formulaire d'inscription : 4 à 6 champs (nom du parent, téléphone, âge de l'enfant, ville, atelier pré-rempli, accord de contact).
5. Confirmation : « Merci, votre demande est bien enregistrée » + délai (si tenu).
**Critère** : ≤ 3 clics depuis l'accueil jusqu'au formulaire ; ≤ 5 champs.
**États** : aucun atelier à venir → message « Aucun atelier annoncé pour le moment » + inscription à la lettre (si retenue) + contact ; formulaire en erreur → champs en erreur, saisie conservée ; réseau coupé → message et bouton « Réessayer », saisie conservée localement (si la technique le permet, à valider).

### Parcours B — Partenaire : demander le dossier et prendre contact
**Point d'entrée** : accueil → « Je collabore » ou « Nous soutenir ».
**Étapes** :
1. `/sengager/partenaire` : formes de partenariat, exemples **confirmés** (`FACT_CHECK_REGISTER.md`).
2. Téléchargement du dossier de présentation (en accès libre — réciprocité, `UX_RESEARCH.md` S2).
3. Formulaire partenariat : organisation, fonction, besoin, délai, contact.
4. Confirmation et accusé de réception par e-mail.
**Critère** : dossier accessible sans compte ; formulaire ≤ 6 champs.
**États** : dossier indisponible → message et adresse e-mail ; organisation non renseignée → erreur sur ce champ uniquement.

### Parcours C — École : proposer une intervention
**Point d'entrée** : accueil → axe Éducation et transmission.
**Étapes** : page d'axe → exemples de projets scolaires (Projet art, Back to school) → formulaire « Proposer une intervention » (établissement, ville, niveau, nombre d'élèves, période, message).
**Critère** : pas de photo d'élève en gros plan ; plan large uniquement (`IMAGE_RIGHTS_AND_CREDITS.md`).
**États** : établissement non renseigné → erreur ; période souhaitée hors calendrier → message neutre (« Nous étudierons votre demande ») sans promesse de date.

### Parcours D — Artiste : candidater
**Point d'entrée** : accueil → « S'engager » → « Artiste ».
**Étapes** : choix de la discipline (danse, musique, théâtre, arts plastiques, autre) → critères (affichés avant le formulaire) → formulaire (nom, discipline, lien vers un extrait, disponibilités, message) → confirmation.
**Critère** : critères visibles **avant** le formulaire ; progression « Étape 1 sur 2 » (`UX_RESEARCH.md` S2).
**États** : lien vidéo invalide → erreur explicite ; pièce jointe trop lourde → limite annoncée avant l'envoi (taille à définir).

### Parcours E — Donateur : soutenir sur HelloAsso
**Point d'entrée** : accueil → « Nous soutenir ».
**Étapes** : `/sengager/soutenir` : ce que permettent les dons (texte à valider avec le porteur, sans chiffre non sourcé) → bouton « Faire un don » (HelloAsso, nouvel onglet, **seulement si l'URL est confirmée**) → paiement sur HelloAsso.
**Critère** : aucun traitement de carte sur le site (`DONATIONS_PLAN.md`) ; mention claire que le don passe par HelloAsso.
**États** : lien non confirmé → le bouton n'apparaît pas et la page indique « Pour soutenir l'association, écrivez à contact@patrieart.com » ; HelloAsso indisponible → rien de cassé côté site (lien externe).

## 3. Flux de tâches (formulaires génériques)

```
Entrée (page + paramètre)
 └─> Formulaire affiché (champs pré-remplis si possible)
      ├─ saisie invalide ──> erreur sous le champ, focus sur le 1er champ en erreur
      ├─ CSRF expiré ──────> message « Votre session a expiré, rechargez la page », saisie conservée si possible
      ├─ envoi en cours ───> bouton désactivé + libellé « Envoi… » (état chargement)
      ├─ erreur serveur ───> message générique + contact e-mail, aucune donnée sensible affichée
      ├─ rate limit ───────> « Trop de tentatives, réessayez dans quelques minutes »
      └─ succès ───────────> /contact/merci (ou page de confirmation), accusé de réception e-mail si configuré
```

Règles :
- Un message d'erreur dit **quoi corriger**, jamais un code technique.
- La confirmation ne promet pas de délai non tenu.
- Les données saisies ne sont jamais renvoyées dans l'URL.

## 4. Parcours administrateur (éditeur de contenu)

1. Connexion `/admin/connexion` (rôle `editor` ou `admin`) ; échec → message générique.
2. Liste des demandes (`/admin/demandes`) : statut, type, date.
3. Traitement d'une demande : changement de statut, notes internes, audit.
4. Publication d'un contenu : champs obligatoires (source, date de vérification, droits pour les images) ; le site refuse la publication d'un chiffre sans source.
5. Médias : import via `MediaService` uniquement ; statut de droits et consentement obligatoires avant publication.

## 5. Décisions d'interface issues de la recherche (`UX_RESEARCH.md`)

| Décision | Principe source | Implémentation attendue |
|---|---|---|
| Accueil à trois entrées | S5 : contenu adapté au niveau | Trois cartes « Je participe / Je soutiens / Je collabore » |
| Un CTA principal par page | S1 : action principale unique | Un bouton primaire par page |
| Barre d'action mobile sur inscription | S1 : barre d'action collée | Barre fixe en bas, uniquement sur formulaires d'inscription |
| Champs préremplis | S2 : valeurs par défaut | Atelier et page d'origine pré-remplis |
| Étapes visibles | S2 : progression visible | « Étape 1 sur N » sur les parcours multi-étapes |
| Infos clés en tête | S1 : information au bon endroit | Bloc date/lieu/tarif avant le texte |
| Filtres plutôt que recherche seule | S5 : recherche utile | Filtres année, axe, type |
| Confirmation et accusé | S5 : suivi après action | Page merci + e-mail |
| Champs texte pour dates et téléphones | S5 : méthode de saisie | Pas de curseur |
| États documentés | S6 / S4 : tous les états | Défaut, survol, focus, actif, désactivé, chargement, erreur |
| Pas de cadrage par la perte | S2 : écarté | Aucun compte à rebours ni « dernière place » |

## 6. Plan de test utilisateur (avant lancement)

- **Participants** : 5 personnes — 1 partenaire, 2 parents, 2 jeunes (`UX_RESEARCH.md`).
- **Prototype** : version mobile 360 px de l'accueil et des parcours A et B.
- **Tâches** : « Trouver le prochain atelier », « Demander le dossier partenaire », « Faire un don » (sans paiement réel).
- **Mesures** : taux de réussite, nombre de clics, hésitations verbalisées, erreurs.
- **Éthique** : consentement oral, aucune donnée personnelle conservée au-delà de la session, pas d'enregistrement sans accord.
- **Seuil de décision** : une tâche réussie par moins de 3 participants sur 5 déclenche une révision.

## 7. Analytics (si retenues)

- Outil respectueux de la vie privée, sans cookie publicitaire ; configuration et choix **à valider** par le porteur.
- Événements suivis : clics sur les trois parcours, ouverture du formulaire, envoi réussi, clic HelloAsso.
- Pas de suivi nominatif. Politique de confidentialité mise à jour avant activation.

## 8. Décisions attendues du porteur
1. Valider les personas comme hypothèses de travail.
2. Désigner les 5 participants de test (ou accepter un recrutement via l'association).
3. Confirmer les pièces demandées aux artistes et la taille maximale d'un envoi.
4. Confirmer si les analytics sont souhaitées en V1.
