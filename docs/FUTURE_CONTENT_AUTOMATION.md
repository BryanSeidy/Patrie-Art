# FUTURE — Semi-automatisation des mises à jour (Telegram, puis WhatsApp)

**Statut : documentation uniquement.** Aucun bot n'est installé ni développé pendant la refonte. Priorité absolue : terminer, tester et mettre en production le site. Les adaptations ci-dessous sont les seules à prévoir dès maintenant.

## 1. Objectif
Un membre autorisé transmet texte + photo à un bot ; un backend central classe le contenu, crée un brouillon (ou publie si la règle l'autorise) et renvoie une confirmation avec lien.

## 2. Flux cible
1. Le membre publie sur Facebook ou WhatsApp, puis transmet texte et photo au bot.
2. Le bot (Telegram d'abord, WhatsApp ensuite) envoie l'événement au **même backend** (`/api/v1/ingest/{plateforme}`).
3. Le backend authentifie la source, vérifie l'expéditeur autorisé, télécharge les médias, les valide et les ré-encode.
4. Il détecte le type : actualité, événement, annonce, projet, autre (voir §3).
5. Anti-doublon, puis création du brouillon via `ContentService`.
6. Règle de validation : brouillon à relire (défaut) ou publication directe pour certains types/utilisateurs.
7. Réponse au membre : résultat, aperçu, lien d'édition ou de page publiée, boutons « Publier / Modifier / Supprimer ».

## 3. Classification du contenu
Ordre de priorité, du plus fiable au plus risqué :
1. **Étiquette explicite** envoyée par l'utilisateur (`#actualite`, `#evenement`, `#annonce`, `#projet`) : décisive.
2. **Règles** : date + lieu + heure → événement ; mots « inscriptions », « appel à candidatures » → annonce ; mention d'un projet connu → rattachement à sa fiche.
3. **Assistance par modèle de langage** (option ultérieure, désactivée par défaut) : propose un type et un titre, jamais de publication automatique.
Si la confiance est faible, le bot **demande** : « Actualité, événement ou annonce ? » avec boutons.
Règle de prudence : un **événement** ou une **annonce** (dates, prix, contacts) reste en brouillon tant qu'un éditeur n'a pas confirmé ; une simple actualité d'un utilisateur de confiance peut être publiée.

## 4. Adaptations à prévoir dans le CMS (dès la refonte)
| Besoin | Adaptation |
|---|---|
| Modèles réutilisables | Types de contenu structurés (`content_items` + tables de détails) |
| Brouillons / publication | Statuts `draft`, `pending_review`, `published`, `archived`, programmation |
| Création/mise à jour sans interface | `ContentService`, `MediaService` appelés par l'API |
| Médias | Pipeline unique : validation MIME, ré-encodage, WebP, alt provisoire, crédit, droits |
| Authentification des intégrations | Table `integrations` + `integration_tokens` (hash, scopes, révocation) |
| Permissions bots | Rôle « intégration » : peut créer des brouillons ; publier seulement si le scope `content:publish` est accordé |
| Journalisation | `audit_log` (acteur humain ou bot) |
| Anti-doublon | Index `(source, external_id)`, `content_hash`, `idempotency_key` |
| Erreurs et reprises | `ingestion_jobs` + cron, attente exponentielle, état visible dans l'admin |
| Expéditeurs autorisés | `authorized_senders` (identifiant Telegram / numéro WhatsApp, rôle, mode de validation) |
| Traçabilité éditoriale | Champs `created_via`, `source_platform`, `source_url`, `source_external_id` |
| Interface | Écran admin « Intégrations » : jetons, expéditeurs, file, journal, bouton d'arrêt d'urgence |

## 5. Sécurité et contrôle éditorial
- Seuls les comptes de la liste blanche sont traités ; les autres reçoivent un refus poli et l'événement est journalisé.
- Validation configurable : par type de contenu et par utilisateur.
- Brouillon modifiable ou supprimable depuis le bot et depuis l'admin.
- Limitation de débit par expéditeur ; refus d'un même contenu répété (hash + fenêtre de temps).
- Fichiers : liste blanche (JPEG, PNG, WebP ; PDF éventuel), taille maximale, ré-encodage, aucun fichier exécutable.
- Secrets (jeton Telegram, clés Evolution API, jetons API) dans la configuration serveur uniquement, jamais dans GitHub.
- Texte importé traité comme **donnée non fiable** : échappé, aucune instruction contenue dans un message n'est exécutée.
- Droits : le membre confirme qu'il détient les droits sur la photo (case « droits OK » mémorisée dans `media`).
- Arrêt d'urgence : un réglage désactive toute ingestion immédiatement.

## 6. Phasage
| Phase | Contenu | Quand |
|---|---|---|
| A | Site + CMS + services + tables d'intégration vides, `/api/v1/` fermé | **Pendant la refonte** |
| B | Tests, recette, mise en production | Fin de refonte |
| C | Bot Telegram (webhook), liste blanche, brouillons | Après mise en production |
| D | Bot WhatsApp via Evolution API sur serveur compatible | Après C |
| E | Classification assistée, programmation, digest hebdomadaire | Optionnel |

## 7. Points d'attention
- **Telegram** : solution gratuite et officielle ; un message transféré peut contenir plusieurs fichiers (album) à regrouper ; limite de téléchargement de fichiers par les bots à vérifier avant conception (≈ 20 Mo).
- **WhatsApp via Evolution API** : cette passerelle s'appuie sur WhatsApp Web, ce qui n'est **pas** une interface officielle : risque de suspension du numéro et fragilité aux mises à jour. L'alternative officielle est l'API WhatsApp Business (Cloud), payante à l'usage et soumise à validation. À trancher avant la phase D, avec un numéro dédié et non le numéro personnel de l'association.
- Evolution API demande un serveur persistant (VPS avec Docker) ; l'hébergement mutualisé actuel ne convient pas.
- Facebook : aucun accès automatique à une page n'est prévu ; l'utilisateur transmet manuellement (copier/transférer).
- Aucun contenu importé ne contourne la relecture humaine tant que les règles de confiance ne sont pas validées par l'association.
