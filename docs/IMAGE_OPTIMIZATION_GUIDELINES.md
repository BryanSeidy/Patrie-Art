# DIRECTIVES D'OPTIMISATION DES IMAGES — PATRIE ART

Statut : version 1 — 28 décembre 2026
Cohérence : complète `MEDIA_PIPELINE.md` et `DESIGN_DIRECTION.md`.

---

## 1. Objectifs

- Site rapide sur mobile (contexte camerounais : réseau variable, forfaits data limités).
- Poids de la page d'accueil cible : **< 1,2 Mo** (image de héros comprise).
- Qualité visuelle conservée sur écrans haute densité.
- Accessibilité : texte alternatif, pas de texte essentiel dans l'image.

---

## 2. Formats et variantes (déjà en place dans `MediaService`)

| Variante | Largeur | Usage | Qualité |
|---|---:|---|---:|
| `480` | 480 px | mobile, cartes | WebP q76 |
| `960` | 960 px | tablette, cartes desktop | WebP q76 |
| `1600` | 1600 px | héros, lightbox | WebP q76 |

- Source acceptée : JPEG, PNG, WebP (type vérifié par contenu), 25 Mo / 60 MP max.
- Ré-encodage complet → EXIF/GPS et code caché supprimés.
- Détection de doublons par empreinte SHA-256.
- Résultat mesuré : une source de 240 Ko → 30 Ko (480), 71 Ko (960), 136 Ko (1600).

---

## 3. Règles par emplacement

| Emplacement | Variante | Poids max visé | `sizes` / `srcset` |
|---|---|---:|---|
| Héros accueil | 1600 | 160 Ko | `srcset` 480/960/1600 + `sizes="100vw"` |
| Image de carte (grille 3 colonnes) | 960 (480 mobile) | 80 Ko | `sizes="(max-width: 640px) 100vw, 33vw"` |
| Portrait équipe | 480/960 | 60 Ko | `sizes="(max-width: 640px) 50vw, 200px"` |
| Vignette galerie | 480 | 30 Ko | `loading="lazy"` |
| Lightbox | 1600 | 160 Ko | chargé à l'ouverture uniquement |
| Logo / icônes | PNG/WebP dédié | < 25 Ko | dimensions explicites |

---

## 4. Chargement

- `loading="lazy"` et `decoding="async"` pour tout ce qui est sous la ligne de flottaison.
- Image de héros : `fetchpriority="high"`, pas de lazy ; préchargement éventuel de la variante adaptée.
- Dimensions `width`/`height` toujours renseignées (évite le décalage de mise en page).
- Vidéo de fond : `preload="none"`, source ajoutée par JS seulement si visible et si `prefers-reduced-motion` n'est pas actif (déjà décidé dans `DECISIONS.md`), poster `images/Spectacle.jpg` (~94 Ko).

---

## 5. Texte alternatif et légende

- Alt descriptif, factuel, sans « image de » ni mots-clés répétés.
- Si la photo est décorative : `alt=""`.
- Légende et crédit en HTML visible, pas dans l'image.

---

## 6. Contrôle qualité avant publication

1. Original ≥ 1600 px de large pour un visuel héros.
2. Vérifier netteté et lisibilité des visages sur l'original (pas seulement la miniature).
3. Vérifier absence de filigrane non crédité.
4. Vérifier absence de mineur identifiable sans autorisation.
5. Renseigner alt, légende, crédit, droits, consentement dans le média.
6. Vérifier le poids final de la page (objectif < 1,2 Mo accueil).

---

## 7. Interdits

- Pas de recadrage qui modifie le sens (personne retirée, contexte changé).
- Pas de retouche des visages.
- Pas d'image générée par IA ni de banque d'images.
- Pas de conversion destructive de l'original (conservé hors ligne).
- Pas de nom de fichier explicite laissé tel quel dans `uploads/` (noms aléatoires gérés par `MediaService`).
