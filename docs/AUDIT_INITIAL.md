# AUDIT INITIAL — Refonte Patrie Art

Date de l'audit : 5 décembre 2026 · Branche : `feature/refonte-audit-initial` · Base : `main` @ `6f24af2`
Statut : **Phases 0 et 1 (réception + audit)**. Aucun fichier existant n'a été modifié ni supprimé.

> Précision (6 déc. 2026) : lors de l'audit initial, PHP n'était pas encore installé dans l'environnement de travail ; les constats PHP du §3 viennent de la lecture du code. PHP 8.3 et MariaDB 10.11 sont installés depuis : le nouveau socle est lint-é et testé (voir `docs/TEST_REPORT.md`).
> Le site en ligne (patrieart.com) n'a pas encore été consulté : la comparaison site public / dépôt reste à faire (Phase 2).

---

## 1. Ressources reçues et vérifiées

| Ressource | État | Détail |
|---|---|---|
| Dépôt GitHub `BryanSeidy/Patrie-Art` | OK | 36 commits, branche `main`, 127 Mo |
| Dossier de présentation (PDF, 18 p.) | OK | Texte extrait |
| « Bâtir le Commun 2024-2025 » (PDF, 20 p.) | OK | Fiche projet : 318 000 €, 15 mois |
| Charte graphique (PDF, 22 p., issue du studio *genesart*) | OK, **image seule** | Lue visuellement ; pas de texte extractible |
| `FICHE SYNTHÉTIQUE.txt`, `STRATÉGIE UX.txt`, `structured content.txt`, `patrie art donnees web.txt` | OK | `donnees web` = copie de la page Facebook (527 lignes) |
| `RAPPORT NDP 8.docx` | **Non lu à ce stade** | À analyser en Phase 2 |
| Supports UX/UI (`UIUX_Design_Course_Ressources.txt`) | OK | 6 sources, voir `UX_RESEARCH.md` |
| Base de données | **Absente** | Aucun schéma, aucun accès SQL dans le code |
| Archive / accès Hostinger | **Absent** | Version PHP réelle, quotas et options Git inconnus |

## 2. Inventaire technique

### 2.1 Points d'entrée PHP (hors PHPMailer : 7 895 lignes)
| Fichier | Lignes | Rôle | Verdict |
|---|---|---|---|
| `index.php` | 1 331 | Accueil actuel (refonte « UX/CRO » par Codex), contenu en tableaux PHP + CSS/JS inline | **À remplacer** (contenu à réutiliser) |
| `send-mail.php` | 86 | Traitement du formulaire de contact (PHPMailer 6.9.3, SMTP via variables d'environnement) | **À refondre** (voir §3) |
| `about-patrie-art/index.php` | 1 774 | Export Mobirise (Bootstrap, jQuery) — EN anglais | À remplacer, contenu à reprendre |
| `workshops-events/index.php` | 1 224 | **Export WordPress/10Web** (Elementor, WooCommerce, GTM) | **À supprimer** après migration du contenu |
| `evenements/index.php` | 352 | Page statique de danses (Makossa, Bikutsi, Assiko) | À remplacer |
| `index-old.php` | 3 128 | Ancienne version | À archiver hors `public_html` |

Aussi présents : `Untitled-1.html`, `essaie.html`, `section_phototheque.html` (maquettes/essais, 3 fichiers de brouillon à la racine).

### 2.2 Poids et déchets
- `wp-content/` (15 Mo) et `wp-includes/` (0,5 Mo) : **résidus d'un export WordPress/10Web** (Elementor, WooCommerce, thème 10Web). Aucun usage par `index.php`.
- `css/` : 1,8 Mo, dont `frontend.min.css` (788 Ko), `post-22123.css` (279 Ko), fichiers WooCommerce : **inutilisés** par le site actuel.
- Racine : 5 fichiers `EvergrowSans-*.sfd` (≈ 4,2 Mo de sources de police de 10Web) : sans rapport avec Patrie Art.
- `images/` (23 Mo, 210 fichiers) mélange visuels de l'association et ~90 icônes/SVG de plugins 10Web. 14 images dépassent 300 Ko.
- La page d'accueil charge **16 images pour ≈ 2 Mo**, sans variantes responsives réelles (`srcset` à une seule entrée).
- `videos/` : 2 vidéos MP4 (4,4 Mo) **non utilisées** dans `index.php`.
- Aucun `.gitignore`, `.htaccess`, `robots.txt`, `sitemap.xml`, `composer.json` à la racine.

### 2.3 Base de données, API, administration
Aucune connexion SQL, aucune API, **aucun espace d'administration** n'existent. Tout le contenu est écrit en dur dans les tableaux PHP d'`index.php`.

## 3. Constats critiques

### 🔴 C1 — Mot de passe Gmail dans l'historique Git
Le commit `a10017d` (« R-star ») contient dans `send-mail.php` un **mot de passe d'application Gmail en clair** pour `artpatrie@gmail.com` (valeur non reproduite ici). Le fichier actuel utilise des variables d'environnement, mais **l'historique conserve la valeur**.
**Action requise de votre part, indépendamment de la refonte :** révoquer ce mot de passe d'application dans le compte Google, en créer un nouveau, ne jamais le remettre dans Git. Si le dépôt est public, considérer le secret comme compromis. Réécrire l'historique est possible, mais ne remplace pas la révocation.

### 🔴 C2 — Le formulaire de contact ne peut probablement pas fonctionner sur Hostinger
`send-mail.php` lit `getenv('PATRIE_SMTP_*')`. Sur l'hébergement mutualisé Hostinger, on ne peut en général pas définir de variables d'environnement PHP. À défaut, le script redirige vers `?contact=error` : **le visiteur voit une erreur à chaque envoi** (à confirmer sur l'hébergement réel). La solution prévue : fichier de configuration hors `public_html` et hors Git.

### 🟠 C3 — Contenus non vérifiables présentés comme des faits
`index.php` affiche :
- **3 témoignages anonymes** (« Direction d'école partenaire », « Jeune participant »…) sans source ni consentement documenté ;
- des compteurs animés (« 500+ jeunes formés », « 30+ écoles », « 11 collaborateurs ») dont les chiffres **contredisent le dossier institutionnel** (voir `CONTENT_INVENTORY.md`) ;
- un bloc **« Objectif conversion : en moins de 3 clics… »** (ligne 1045) : texte de travail interne visible par les visiteurs ;
- des listes à puces génériques répétées à l'identique dans chaque carte (« Accompagnement personnalisé… »).
Ces éléments doivent être retirés ou sourcés avant publication.

### 🟠 C4 — Données de contact contradictoires
| Source | Email | Téléphones |
|---|---|---|
| `index.php` | associationpatrieart@gmail.com | +237 693 06 08 66 / +33 6 95 57 50 56 |
| Dossier de présentation | artpatrie@gmail.com | +237 656855822 / 696241714 / +33 751350007 |
| Facebook | artpatrie@gmail.com | 6 56 85 58 22 |
À faire confirmer par l'association avant toute mise en ligne.

### 🟠 C5 — Page WordPress exportée avec JavaScript cassé et suivi tiers
`workshops-events/index.php` contient `new URL(https://patrieart.com/...)` (syntaxe invalide, ligne 821), charge Google Tag Manager vers `metrics.10web-site.ai`, expose des liens vers `/assuring-mongoose/` et déclare `noindex`. Page non maintenable.

### 🟡 C6 — Autres défauts
- **Image manquante** : `images/NDP9.jpg` (utilisée dans « Nuit du Patrimoine ») n'existe pas ; fichiers présents : `NPD9.jpg`, `NDP9 (1..5).jpg`.
- **Logo partenaire erroné** : « AUF / Start-Up 237 » affiche `Boukarou-Cmr1.jpg`, qui n'est pas un logo.
- Hero : `background-attachment: fixed` + parallaxe JS sur scroll → saccades et rendu cassé sur iOS/mobiles bas de gamme.
- Hero en `.png` de 340 Ko alors qu'une version `.webp` de 32 Ko existe.
- Formulaire : pas de CSRF, pas de limitation de débit, pas d'enregistrement, pas d'accusé de réception ; seul un honeypot. Redirection silencieuse « succès » en cas de piège honeypot (acceptable).
- Aucune méta SEO avancée : pas d'Open Graph, canonical, JSON-LD, sitemap, robots.
- 1 331 lignes avec CSS (~700 lignes) et JS inline dans un fichier unique ; échappement `htmlspecialchars` répété partout (verbeux mais correct).
- Fond « Playfair Display + Inter » via Google Fonts : à auto-héberger (performance, vie privée).
- Pas de pages légales (mentions légales, confidentialité) alors que des données personnelles sont collectées.
- `about-patrie-art/` : page en anglais, Bootstrap + jQuery, 5 Mo ; incohérent avec le reste.

## 4. Forces à conserver
- Contenus bien structurés en tableaux PHP (facile à migrer vers une base).
- Charte couleur déjà proche de la direction souhaitée ; hiérarchie H1/H2/H3 correcte ; focus visible ; `prefers-reduced-motion` respecté.
- `htmlspecialchars` systématique ; honeypot ; limites de longueur ; erreurs techniques non exposées aux visiteurs.
- PHPMailer 6.9.3 présent (à vérifier contre la dernière version stable).
- Bon dossier documentaire (`documentation/`), charte graphique complète.
- Riche photothèque de terrain (NDP, ateliers, portraits) réutilisable après tri et vérification des droits.

## 5. Divergence importante : la charte graphique
La charte officielle (genesart) définit un **marron `#432918`** et un **vert `#2A7C05`** (+ marrons secondaires), avec le logo « empreinte × carte d'Afrique ».
Le site actuel utilise **noir / ocre `#C47A2C` / or `#D4AF37`** (issus de la « stratégie UX »), **sans aucune trace du vert**.
Décision proposée pour la Phase 3 : partir de la charte (marron + vert, logo respecté selon ses règles : zone de protection, pas de déformation, pas de recoloration), en l'étendant avec ivoire et un accent terre. L'ocre/or ne serait gardé que s'il passe l'accord de l'association. **À valider.**

## 6. Risques et informations manquantes
1. Version PHP, extensions, MySQL et option Git d'Hostinger : **inconnues**.
2. Aucune sauvegarde du site en production n'a été fournie.
3. Date de création : **2011** (site, fiche) vs **2013** (dossier). À arbitrer par l'association.
4. Droits d'utilisation des photos (WhatsApp, Facebook, banques d'images 260nw) non vérifiés.
5. Organigramme : le dossier cite 10 personnes, dont des fonctions à confirmer avant publication.
6. Statistiques d'impact : sources et dates à obtenir (rapports NDP, bilans).
7. Domaine/DNS et hébergeur : aucun accès ; **aucune opération de production ne sera faite sans accord explicite**.

## 7. Recommandation d'architecture (Phase 4, à confirmer)
PHP 8.x sans framework lourd : front controller + routeur léger, dossier `public/` séparé du code (`src/`, `config/`, `templates/`), PDO/MySQL, PHPMailer, CSS maison sur variables, JS natif. Détails en Phase 4.
Réserve : si Hostinger impose `public_html` comme seul dossier, `public/` y sera déployé et le reste placé au-dessus ou protégé par `.htaccess`.

## 8. Suite proposée
1. Vous : révoquer le mot de passe Gmail (C1) ; confirmer contacts, année de création, chiffres et droits photo.
2. Moi : `UX_RESEARCH.md` (fait en version initiale), `CONTENT_INVENTORY.md` (fait), lecture du `RAPPORT NDP 8.docx`, consultation du site public, puis `SITEMAP.md` et `DESIGN_DIRECTION.md`.
