# PLAN D'INTÉGRATION API (v1, à implémenter après la mise en production)

Préfixe : `/api/v1/` (HTTPS obligatoire). **Fermé par défaut** : renvoie 404 tant qu'aucune intégration n'est activée dans l'administration.

## 1. Authentification
- Jeton porteur : `Authorization: Bearer <jeton>`. Seul son **hash** (SHA-256) est stocké ; affiché une seule fois à la création.
- Chaque jeton a des **scopes** : `content:create`, `content:update`, `content:publish`, `media:upload`, `content:read`. Aucun scope `admin`.
- Expiration, révocation, dernier usage, limitation de débit par jeton.
- Webhooks entrants : secret partagé distinct (Telegram : en-tête `X-Telegram-Bot-Api-Secret-Token` configuré via `setWebhook` ; Evolution API : clé d'API et contrôle de l'expéditeur du serveur).
- Liste d'IP autorisées pour la partie WhatsApp (serveur Evolution).

## 2. Points d'accès
| Méthode | Route | Rôle | Scope |
|---|---|---|---|
| POST | `/ingest/telegram` | Webhook Telegram | secret webhook |
| POST | `/ingest/whatsapp` | Webhook Evolution API | clé + IP |
| POST | `/content` | Créer un brouillon (type, titre, corps, métadonnées, médias) | `content:create` |
| PATCH | `/content/{id}` | Modifier un brouillon | `content:update` |
| POST | `/content/{id}/publish` | Publier (soumis aux règles) | `content:publish` |
| DELETE | `/content/{id}` | Supprimer un **brouillon** seulement | `content:update` |
| POST | `/media` | Envoyer un média | `media:upload` |
| GET | `/content/{id}` | Lire l'état | `content:read` |
| GET | `/health` | Contrôle de vie (sans donnée) | aucun |
Format JSON, erreurs normalisées `{code, message, details}`.

## 3. Idempotence et doublons
- En-tête `Idempotency-Key` obligatoire pour les créations (formé de `plateforme:identifiant_message`).
- Index unique `(source_platform, source_external_id)` : la même publication ne crée jamais deux brouillons.
- Empreinte `content_hash` (texte normalisé + hash des médias) comparée sur une fenêtre de 7 jours : suspicion de doublon → le bot demande confirmation.

## 4. Traitement asynchrone
1. Le webhook valide l'authentification et enregistre un `ingestion_job` (`received`), puis répond **200 immédiatement**.
2. Le cron traite : téléchargement des médias → validation → classification → création du brouillon → notification.
3. Échec : statut `retry`, attente 1 / 5 / 30 min, 5 tentatives, puis `failed` avec message visible dans l'admin et notification à l'utilisateur.

## 5. Validation des médias
Liste blanche de types ; MIME vérifié par le contenu ; taille maximale ; dimensions maximales ; ré-encodage (suppression EXIF/GPS) ; variantes WebP ; refus des SVG et PDF non contrôlés ; antivirus si disponible ; stockage hors dossier exécutable.

## 6. Réponses aux utilisateurs
Message de confirmation systématique : résultat (brouillon créé / publié / refusé / doublon / erreur), type détecté, titre, lien. Boutons : Publier, Modifier, Supprimer, Changer le type.

## 7. Journalisation et observabilité
Toute opération écrit dans `audit_log` (acteur, source, action, objet, résultat, durée). Écran « Intégrations » : file, erreurs, dernière activité, arrêt d'urgence. Pas de contenu sensible dans les logs.

## 8. Configuration (hors Git)
`TELEGRAM_BOT_TOKEN`, `TELEGRAM_WEBHOOK_SECRET`, `EVOLUTION_API_URL`, `EVOLUTION_API_KEY`, `WHATSAPP_INSTANCE`, `API_TOKEN_PEPPER`, clés de chiffrement : placés dans `config.php` hors dépôt, fournis par `config.example.php` (valeurs vides).

## 9. Tests prévus (Phase C)
Webhook sans secret → 401 ; expéditeur non autorisé → refus journalisé ; même message envoyé deux fois → un seul brouillon ; fichier exécutable renommé en .jpg → rejeté ; échec réseau → reprise ; publication sans scope → 403 ; arrêt d'urgence → ingestion refusée.

## 10. Hors périmètre actuel
Installation de bots, création de jetons, ouverture de `/api/v1/`, achat de serveur ou de numéro.
