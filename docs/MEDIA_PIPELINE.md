# MÉDIATHÈQUE ET LOGO (étapes 0 et 1 du plan validé le 14 déc. 2026)

## Décisions du porteur
Architecture multipage validée · photos de l'association utilisables (droits déclarés sur la quasi-totalité) · logo reconstitué depuis la charte, vecteur à demander à genesart · visuels tiers **pris en compte** (avec crédit), pas exclus.

## Logo (`images/brand/`)
Reconstitué depuis la page « Logotype » de la charte (300 dpi) : **1 215 px** de large, contre 140 px pour l'ancien `patrieart_logo.png` (flou dès l'agrandissement).
| Fichier | Usage |
|---|---|
| `patrieart-logo-complet.png` | logo avec signature manuscrite, grands formats |
| `patrieart-symbole.png` | empreinte + Afrique, **sans la signature** (déclinaison proposée, à valider avec l'auteur de la charte) |
| `…-clair.png` | silhouette ivoire pour fonds marron (version monochrome prévue par la charte, dérivée de la forme exacte) |
| `…-96/192.png` | tailles prêtes pour en-tête et pied de page (9 à 22 Ko au lieu de 465 Ko) |
| `favicon-32.png`, `apple-touch-icon.png`, `icon-512.png` | favicons |
Le dessin n'est ni déformé ni recoloré. **À faire :** demander à genesart les fichiers sources vectoriels (AI/SVG) pour remplacer ces dérivés.

## Pipeline d'images (`app/Domain/MediaService.php`)
Contrôles : JPEG/PNG/WebP uniquement, type vérifié par le contenu (pas par l'extension), 25 Mo et 60 millions de pixels maximum, détection des doublons par empreinte SHA-256.
Traitement : décodage puis ré-encodage complet (efface EXIF/GPS et tout code caché), redressement selon l'orientation, trois variantes WebP (480, 960, 1600 px, qualité 76), noms aléatoires, dossier `uploads/` sans exécution de PHP.
Résultat mesuré : une photo de 240 Ko donne 30 Ko (mobile), 71 Ko (960 px), 136 Ko (1600 px).
Données conservées par média : texte alternatif, légende, crédit, date, lieu, statut de droits (`unverified/owned/licensed/permission/third_party`), consentement des personnes (`unknown/not_applicable/obtained/missing`), variantes, source.

## Inventaire des photos (`data/media-manifest.csv`)
89 images candidates, **classées visuellement à titre de proposition (à valider)** : scènes (18), espace public (12), affiches (11), enfants (13), rencontres (7), ateliers (8), groupes (4), événements (4), portraits (4), visuels tiers (2) et 6 images exclues par défaut (banque d'images, générique, non pertinentes). Colonnes à compléter : légende, crédit, album, date réelle.
Les dates affichées dans le manifeste sont celles qui figurent **dans les noms de fichier** : ce ne sont pas des dates de prise de vue confirmées.
`php database/import-photos.php` importe les 83 images retenues (78 uniques : 5 fichiers sont des copies identiques) en environ 20 secondes ; 14 Mo de variantes pour 24 Mo de sources.

## Points d'attention
- Mineurs visibles sur de nombreuses photos : le champ de consentement est à `unknown` ; un registre est à constituer, même si l'association détient les droits sur les images.
- Textes alternatifs : génériques et factuels (« Spectacle de danse sur scène »…), à préciser image par image.
- La photo de la section « mission » avait un texte alternatif inexact sur l'ancien site (« costumes traditionnels ») : corrigé.
- Fichiers WhatsApp/Facebook : petite taille, utiliser les originaux dès qu'ils sont disponibles.
