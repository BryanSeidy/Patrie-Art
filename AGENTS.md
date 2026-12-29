# Instructions pour les agents de développement (OpenCode, Codex, Claude Code…)

Ce dépôt est le site institutionnel de PATRIE ART. **Avant toute action, lis `docs/PROJECT_HANDOFF.md` (mémoire opérationnelle : état, prochaines actions, points bloquants) puis `docs/MASTER_PROMPT_OPENCODE.md`** : il décrit l'état du projet, les décisions du porteur, les contraintes techniques, les lots de travail et les critères d'acceptation. Après chaque intervention, mets à jour `docs/PROJECT_HANDOFF.md`. Rappels essentiels :

1. Travaille sur une branche `feature/*` ; **jamais** sur `main`, jamais de déploiement ni d'action sur la production, le DNS ou les boîtes email sans validation explicite du porteur.
2. **Aucun secret dans Git.** La configuration réelle est hors dépôt (`config.php`, modèle : `config.example.php`).
3. **N'invente aucun contenu** (réalisation, chiffre, date, partenaire, témoignage, coordonnée). Ce qui manque reste non publié et est signalé.
4. PHP compatible **8.0** (pas de `readonly`, d'enums, etc.). CSP stricte : pas de style ou de script inline. Liens avec le préfixe `<?= $b ?>`.
5. Images : uniquement via `MediaService`. Pages publiques : variantes de `uploads/`.
6. Chaque lot : tests exécutés, `docs/TEST_REPORT.md` mis à jour, rapport honnête (y compris ce qui n'est pas vérifié).
7. Le fichier `ANGENTS.md` (orthographe d'origine) contient les anciennes consignes pour Codex : la synchronisation (`git pull`) et le rapport forces/faiblesses restent valables.
