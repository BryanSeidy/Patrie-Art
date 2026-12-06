# DONS — HelloAsso en premier choix, suivi propre en secours (décision du 6 déc. 2026)

## Principe
1. **HelloAsso** reste le canal principal (page existante de l'association) : le site y renvoie par un bouton « Faire un don ». Aucune donnée de carte bancaire n'est traitée par le site.
2. **Système propre de récupération** pour les cas où HelloAsso n'est pas adapté ou est indisponible : le visiteur *déclare* son soutien, l'association le confirme à la main.

## Parcours du système propre
`/soutenir` → choix du mode (Mobile Money, virement, espèces/remise en main propre, autre) → formulaire : nom, email, téléphone facultatif, montant indicatif, objet (projet à soutenir, facultatif), message, consentement → page de confirmation avec **les instructions de paiement du mode choisi** → email d'accusé de réception à la personne et notification à `partenariats@` (alias `dons@`) → un administrateur marque le don `confirmé` ou `rejeté` après vérification du paiement → envoi d'un reçu/remerciement.

## Données
Table `donations` (déjà dans `001_init.sql`) : statut `declared | confirmed | rejected`, méthode, référence de paiement, montant, devise (XAF par défaut), reçu envoyé, auteur de la confirmation, consentement. Journalisation dans `audit_log`.

## À fournir par l'association (rien n'est inventé)
- Numéros ou comptes réellement utilisés (Mobile Money MTN/Orange, coordonnées bancaires) et le nom du titulaire.
- Texte du reçu et mention fiscale éventuelle (valeur légale à vérifier avec l'association).
- Lien HelloAsso à jour et état de la campagne.
- Règle interne de confirmation (qui vérifie, sous quel délai).

## Garde-fous
Pas de collecte de numéro de carte, de code PIN ou de mot de passe ; limitation de débit et anti-robot comme le formulaire de contact ; montants affichés comme « indicatifs » jusqu'à confirmation ; un don `declared` n'est jamais compté dans les chiffres publics.
