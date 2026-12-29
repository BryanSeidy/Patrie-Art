# DROITS ET CRÉDITS DES IMAGES — PATRIE ART

Statut : version 1 — 28 décembre 2026
Objet : tracer le statut de droits, les crédits obligatoires et les risques pour chaque famille de visuels.
Rappel : ne jamais publier une image dont les droits ne sont pas clairs ; en cas de doute, statut `unverified` et pas de mise en ligne.

---

## 1. Statuts utilisés (alignés sur `MediaService`)

| Statut | Sens |
|---|---|
| `owned` | Droits détenus par l'association (photos prises pour elle / par son équipe) — utilisation libre avec mention « © Patrie Art » |
| `licensed` | Licence explicite obtenue |
| `permission` | Autorisation écrite d'un tiers (photographe, personne photographiée) |
| `third_party` | Visuel appartenant à un tiers, crédit obligatoire, usage à confirmer |
| `unverified` | Droits non vérifiés — **ne pas publier** |

Consentement des personnes : `unknown` / `not_applicable` / `obtained` / `missing`.

---

## 2. Constats de l'audit visuel (bibliothèque Drive)

| Visuel / famille | Constat | Statut proposé | Action requise |
|---|---|---|---|
| Photos de scène NDP1→NDP8 (hors filigranes) | Photos d'événements de l'association ; droits déclarés par le porteur sur la quasi-totalité du fonds | `owned` (à confirmer photo par photo) | Mention « © Patrie Art » ; identifier les photographes bénévoles |
| Photos filigranées `PHOTOGRAPHE.MW` / `PHOTOSTORIE.MW` (NDP7 Bbk/Masterclass, NDP8 Clé du souffle, Empire moove, Fokamaise, LekangSi) | Filigrane d'un photographe tiers | `third_party` | Crédit obligatoire + accord écrit, ou exclure |
| Photos conférence de presse Womendia filigrane `ADLIART` | Filigrane d'un média/agence | `third_party` | Crédit + accord, ou exclure |
| Portraits studio équipe (fond blanc, tenues floquées) | Filigrane de studio (nom non lisible sur miniature) | `third_party` ou `permission` | Identifier le studio, obtenir accord ; sinon portraits sans filigrane uniquement |
| Signature stylisée en haut des photos de scène NDP1/NDP5 | Signature d'auteur non lisible sur miniature | `unverified` | Identifier l'auteur |
| Coupure *Cameroon Tribune* (Womendia, 18 oct. 2022) | Reproduction d'un article de presse | `third_party` | Ne pas publier ; éventuellement citer l'article en texte avec lien |
| Affiches de tiers (compagnies, partenaires, IFC, Ambassade de France…) | Documents contenant logos et créations d'autres | `third_party` | Usage documentaire avec crédit, ou exclure ; ne pas recréer/modifier |
| Photos d'enfants (Back to school, Noël, Projet art, classes Garoua/Ngaoundéré, public, masterclass jeunes) | Mineurs identifiables | `owned` possible mais **consentement `unknown`** | Registre de consentement ; plans larges en attendant ; pas de gros plan identifiable |
| Photos prises par des partenaires (Bâtir le commun, Womendia résidence, IFC) | Lieu/événement partenaire | `unverified` | Demander l'origine et l'accord |
| Visuels de marque (logo) | Reconstitués depuis la charte genesart ; sources vectorielles à demander | `owned` sous réserve | Demander les fichiers vectoriels à genesart |

---

## 3. Crédits à afficher (format)

- Photo interne : `© Patrie Art`
- Photo tiers : `© <Nom du photographe / studio>`
- Archive/document : `Source : Patrie Art` ou `Source : <titre>, <date>` si confirmé.
- Ne jamais inventer un nom de photographe.

---

## 4. Données personnelles et droit à l'image

- Toute personne reconnaissable peut demander le retrait : prévoir un contact (`contact@patrieart.com`) et une procédure de retrait rapide.
- Mineurs : autorisation écrite du représentant légal obligatoire pour toute image identifiable ; à défaut, plan large/flou de foule.
- Les noms des personnes (équipe, artistes) ne sont publiés qu'avec leur accord et une fonction confirmée.

---

## 5. Registre à constituer

Tableur (ou table `media_consents`) : fichier/ID Drive, date, lieu, personnes concernées, statut droits, crédit, consentement, date d'accord, contact, notes. Aucun visuel `unverified` ou `consentement unknown` avec mineur identifiable n'est mis en ligne.

---

## 6. Points de décision porteur
1. Confirmer que les photos de scène sans filigrane sont bien `owned`.
2. Fournir les contacts des photographes filigranés pour obtenir accord/crédit.
3. Signer le principe du registre de consentement (surtout mineurs).
4. Confirmer le crédit exact à utiliser pour les archives.
