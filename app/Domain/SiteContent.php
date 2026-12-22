<?php
declare(strict_types=1);

namespace App\Domain;

/**
 * Contenu institutionnel provisoire (en attendant l'administration complète, lot 2).
 * Chaque affirmation provient d'une source du dépôt ; la source est conservée
 * et affichée. Règle d'arbitrage : valeur la plus grande documentée par écrit (décision du porteur).
 * @phpstan-type Indicator array{value:string,label:string,source:string}
 */
final class SiteContent
{
    /** @return array<int,array{value:string,label:string,source:string,count?:int,suffix?:string}> */
    public static function indicators(): array
    {
        return [
            ['value' => '4 000+', 'label' => 'participants à la Nuit du Patrimoine, acte 9', 'source' => 'Rapport NDP, mai 2025', 'count' => 4000, 'suffix' => '+'],
            ['value' => '3 000+', 'label' => 'jeunes formés aux métiers des arts', 'source' => 'Dossier de présentation de l’association', 'count' => 3000, 'suffix' => '+'],
            ['value' => '36', 'label' => 'établissements scolaires accompagnés', 'source' => 'Dossier de présentation de l’association', 'count' => 36],
            ['value' => '9', 'label' => 'éditions de la Nuit du Patrimoine', 'source' => 'Dossier de présentation de l’association', 'count' => 9],
        ];
    }

    /** @return array<int,array{name:string,logo:string,alt:string,note:string}> */
    public static function partners(): array
    {
        return [
            ['name' => 'Institut français du Cameroun', 'logo' => '/images/Logo_IF_Cameroun.webp', 'alt' => 'Logo de l’Institut français du Cameroun', 'note' => 'Partenaire confirmé par plusieurs sources de l’association.'],
            ['name' => 'Fondation SGMC', 'logo' => '/images/SGMC.png', 'alt' => 'Logo de la Fondation SGMC', 'note' => 'Partenaire confirmé par plusieurs sources de l’association.'],
        ];
    }

    /** @return array<int,array{slug:string,title:string,text:string,long:string,image:string,alt:string}> */
    public static function axes(): array
    {
        return [
            [
                'slug' => 'education-transmission',
                'title' => 'Éducation et transmission',
                'text' => 'Ateliers de danse, de langues et d’histoire culturelle en milieu scolaire, pour que les jeunes connaissent et portent leur patrimoine.',
                'long' => 'PATRIE ART intervient dans les établissements scolaires pour transmettre la danse traditionnelle, les langues et l’histoire culturelle du Cameroun. Le dossier de présentation mentionne 36 établissements scolaires accompagnés, au Cameroun et en France.',
                'image' => '/images/conference.jpg', 'alt' => 'Événement de PATRIE ART en espace public',
            ],
            [
                'slug' => 'formation-artistique',
                'title' => 'Formation artistique',
                'text' => 'Danse traditionnelle et patrimoniale, percussions, chant et théâtre : des formations qui transmettent des gestes et des savoir-faire.',
                'long' => 'La formation artistique est au cœur des ateliers de PATRIE ART : danse traditionnelle et patrimoniale, percussions, chant et théâtre. Le dossier de présentation mentionne 53 grands ateliers de danse et plus de 3 000 jeunes formés aux métiers des arts.',
                'image' => '/images/Ateliers.jpg', 'alt' => 'Atelier artistique de PATRIE ART',
            ],
            [
                'slug' => 'creation-diffusion',
                'title' => 'Création et diffusion',
                'text' => 'Spectacles vivants et festivals, dont la Nuit du Patrimoine, qui donnent à voir la création camerounaise.',
                'long' => 'PATRIE ART crée et diffuse des spectacles vivants et organise des festivals. Son événement phare, la Nuit du Patrimoine, a rassemblé pour son acte 9, du 5 au 10 mai 2025, plus de 40 artistes et groupes sur sept sites autour du thème des chefferies traditionnelles (rapport NDP, mai 2025).',
                'image' => '/images/Spectacle.jpg', 'alt' => 'Spectacle de danse sur scène',
            ],
            [
                'slug' => 'engagement-social',
                'title' => 'Engagement social',
                'text' => 'Des actions de sensibilisation menées dans les quartiers, avec les artistes comme relais.',
                'long' => 'L’engagement social prend la forme d’actions de sensibilisation menées dans les quartiers, avec les artistes comme relais. Le dossier de présentation mentionne environ 14 000 personnes sensibilisées.',
                'image' => '/images/Patrimoine.jpg', 'alt' => 'Spectacle de danse ou de musique sur scène',
            ],
            [
                'slug' => 'cooperation-internationale',
                'title' => 'Coopération internationale',
                'text' => 'Des projets partagés avec des artistes et des institutions d’Afrique et d’Europe.',
                'long' => 'Les projets de PATRIE ART relient le Cameroun à la France et à l’Allemagne, notamment « Bâtir le Commun » (2024-2025, Cameroun, France et Allemagne). Le dossier de présentation mentionne aussi 27 ateliers d’échanges avec des chorégraphes en Europe.',
                'image' => '/images/B%C3%A2tir%20le%20Commun.jpg', 'alt' => 'Visuel du projet Bâtir le Commun',
            ],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function projects(): array
    {
        return [
            [
                'slug' => 'nuit-du-patrimoine',
                'title' => 'Nuit du Patrimoine — Acte 9',
                'status' => 'Dernière édition documentée',
                'axe' => 'creation-diffusion',
                'image' => '/images/Nuit_du_patrimoine_8.webp',
                'alt' => 'Public et artistes pendant la Nuit du Patrimoine',
                'excerpt' => 'Spectacles, conférences et masterclasses autour des chefferies traditionnelles, sur sept sites à Douala et Yaoundé.',
                'facts' => ['Dates' => '5 au 10 mai 2025', 'Sites' => '7 sites à Douala et Yaoundé', 'Thème' => 'Les chefferies traditionnelles', 'Artistes' => 'Plus de 40 artistes et groupes', 'Participants' => 'Plus de 4 000'],
                'text' => [
                    'La Nuit du Patrimoine est l’événement phare de PATRIE ART. Pour son acte 9, l’association a organisé du 5 au 10 mai 2025 une dizaine d’activités sur sept sites — Université de Douala, Espace Patrie Art, Institut français de Douala, Laboratoire OTHNI à Yaoundé, Espace Bolongi, Chefferie de Bonateki et École publique de Deido — autour du thème des chefferies traditionnelles.',
                    'Le programme a réuni spectacles, conférence et masterclasses : 20 danseurs sélectionnés ont travaillé avec le chorégraphe Stan Aynie ; un concert à l’Espace Bolongi a rassemblé plus de 220 spectateurs ; un atelier de percussions a accueilli 20 enfants de 6 à 14 ans. Une quinzaine de bénévoles a accompagné l’organisation.',
                ],
                'source' => 'Rapport de la Nuit du Patrimoine, acte 9 (mai 2025)',
            ],
            [
                'slug' => 'batir-le-commun',
                'title' => 'Bâtir le Commun',
                'status' => 'Projet 2024-2025',
                'axe' => 'cooperation-internationale',
                'image' => '/images/B%C3%A2tir%20le%20Commun.jpg',
                'alt' => 'Visuel du festival Bâtir le Commun',
                'excerpt' => 'Un projet culturel mené entre le Cameroun, la France et l’Allemagne, sur quinze mois.',
                'facts' => ['Période' => '2024-2025', 'Territoires' => 'Cameroun, France, Allemagne', 'Durée' => '15 mois', 'Budget' => '318 000 €'],
                'text' => [
                    '« Bâtir le Commun » est un projet de coopération culturelle mis en œuvre par PATRIE ART entre le Cameroun, la France et l’Allemagne. Selon la fiche synthétique de l’association, le projet s’est déroulé sur quinze mois avec un budget de 318 000 €.',
                ],
                'source' => 'Fiche synthétique de l’association',
            ],
            [
                'slug' => 'notre-culture-a-lecole',
                'title' => 'Notre Culture à l’École',
                'status' => 'Action en milieu scolaire',
                'axe' => 'education-transmission',
                'image' => '/images/conference.jpg',
                'alt' => 'Événement de PATRIE ART en espace public',
                'excerpt' => 'Transmettre danse, langues et histoire culturelle dans les établissements scolaires.',
                'facts' => ['Établissements' => '36 établissements scolaires', 'Territoires' => 'Cameroun et France'],
                'text' => [
                    '« Notre Culture à l’École » (Culture à l’école) est le programme d’intervention de PATRIE ART en milieu scolaire : ateliers de danse traditionnelle, de langues et d’histoire culturelle, pour que les jeunes connaissent et portent leur patrimoine. Le dossier de présentation mentionne 36 établissements scolaires accompagnés, au Cameroun et en France.',
                ],
                'source' => 'Dossier de présentation de l’association',
            ],
            [
                'slug' => 'ateliers-et-formation',
                'title' => 'Ateliers de danse et de percussions',
                'status' => 'Actions récurrentes',
                'axe' => 'formation-artistique',
                'image' => '/images/Ateliers.jpg',
                'alt' => 'Atelier artistique de PATRIE ART',
                'excerpt' => '53 grands ateliers de danse et des ateliers de percussions pour les jeunes.',
                'facts' => ['Ateliers de danse' => '53 grands ateliers', 'Jeunes formés' => 'Plus de 3 000'],
                'text' => [
                    'Les ateliers de danse et de percussions sont le cœur de l’activité de formation de PATRIE ART. Le dossier de présentation mentionne 53 grands ateliers de danse et plus de 3 000 jeunes formés aux métiers des arts. Lors de la Nuit du Patrimoine acte 9, un atelier de percussions a accueilli 20 enfants de 6 à 14 ans (rapport NDP, mai 2025).',
                ],
                'source' => 'Dossier de présentation ; rapport NDP acte 9 (mai 2025)',
            ],
            [
                'slug' => '10000-km-de-culture',
                'title' => '10 000 km de culture',
                'status' => 'Programme documenté au dossier',
                'axe' => 'engagement-social',
                'image' => '/images/Debut.jpg',
                'alt' => 'Événement de PATRIE ART en espace public',
                'excerpt' => 'Un parcours culturel couvrant 43 % du territoire, selon le dossier de présentation.',
                'facts' => ['Couverture' => '43 % du territoire'],
                'text' => [
                    '« 10 000 km de culture » est l’un des programmes itinérants de PATRIE ART. Le dossier de présentation indique qu’il couvre 43 % du territoire. Nous publierons ici le détail des étapes dès qu’il aura été validé par l’équipe.',
                ],
                'source' => 'Dossier de présentation de l’association',
            ],
            [
                'slug' => 'dansons-lopacite',
                'title' => 'Dansons l’Opacité',
                'status' => 'Annoncé — projet à venir',
                'axe' => 'creation-diffusion',
                'image' => '/images/Spectacle.jpg',
                'alt' => 'Spectacle de danse sur scène',
                'excerpt' => 'Projet annoncé comme lauréat AOCA 2026, réunissant 7 artistes de trois pays.',
                'facts' => ['Statut' => 'Annoncé (à venir)', 'Artistes' => '7 artistes : Cameroun, Sénégal, Tchad', 'Territoires' => '5 territoires'],
                'text' => [
                    '« Dansons l’Opacité » est présenté par l’association comme un projet à venir, lauréat annoncé de l’appel AOCA 2026. Il réunirait 7 artistes — 3 du Cameroun, 2 du Sénégal et 2 du Tchad — sur 5 territoires. Les dates et les lieux seront publiés ici dès leur confirmation.',
                ],
                'source' => 'Annonce publique de l’association (2026)',
            ],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function events(): array
    {
        return [
            [
                'slug' => 'nuit-du-patrimoine-acte-9',
                'title' => 'Nuit du Patrimoine — Acte 9',
                'kind' => 'passé',
                'when' => 'Du 5 au 10 mai 2025',
                'where' => '7 sites à Douala et Yaoundé',
                'image' => '/images/Nuit_du_patrimoine_8.webp',
                'alt' => 'Public et artistes pendant la Nuit du Patrimoine',
                'excerpt' => 'Spectacles, conférence, masterclasses et concert autour des chefferies traditionnelles.',
                'programme' => ['Spectacles et concerts sur les sept sites', 'Conférence sur les chefferies traditionnelles', 'Masterclass de danse avec le chorégraphe Stan Aynie (20 danseurs sélectionnés)', 'Concert à l’Espace Bolongi — plus de 220 spectateurs', 'Atelier de percussions pour 20 enfants de 6 à 14 ans'],
                'source' => 'Rapport de la Nuit du Patrimoine, acte 9 (mai 2025)',
            ],
            [
                'slug' => 'dansons-lopacite',
                'title' => 'Dansons l’Opacité',
                'kind' => 'annonce',
                'when' => 'Dates à confirmer',
                'where' => 'Cameroun, Sénégal, Tchad',
                'image' => '/images/Spectacle.jpg',
                'alt' => 'Spectacle de danse sur scène',
                'excerpt' => 'Projet annoncé comme lauréat AOCA 2026 : 7 artistes, 5 territoires.',
                'programme' => ['Programmation en cours de confirmation. Contactez-nous pour être informé des dates.'],
                'source' => 'Annonce publique de l’association (2026)',
            ],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function albums(): array
    {
        $credit = 'Photographie : PATRIE ART';
        return [
            [
                'slug' => 'nuit-du-patrimoine',
                'title' => 'Nuit du Patrimoine',
                'cover' => '/images/Debut.jpg',
                'alt' => 'Événement de PATRIE ART en espace public',
                'intro' => 'Spectacles et publics de la Nuit du Patrimoine, l’événement phare de l’association.',
                'photos' => [
                    ['src' => '/images/Debut.jpg', 'alt' => 'Événement de PATRIE ART en espace public', 'credit' => $credit],
                    ['src' => '/images/Patrimoine.jpg', 'alt' => 'Spectacle de danse ou de musique sur scène', 'credit' => $credit],
                    ['src' => '/images/conference.jpg', 'alt' => 'Événement de PATRIE ART en espace public', 'credit' => $credit],
                    ['src' => '/images/PA%20NPD%20X%20(2).jpg', 'alt' => 'Activité de PATRIE ART lors d’un événement', 'credit' => $credit],
                    ['src' => '/images/PA%20NPD%20X%20(5).jpg', 'alt' => 'Activité de PATRIE ART lors d’un événement', 'credit' => $credit],
                    ['src' => '/images/PA%20NPD%20X%20(9).jpg', 'alt' => 'Activité de PATRIE ART lors d’un événement', 'credit' => $credit],
                ],
            ],
            [
                'slug' => 'scenes-et-spectacles',
                'title' => 'Scènes et spectacles',
                'cover' => '/images/Spectacle.jpg',
                'alt' => 'Spectacle de danse sur scène',
                'intro' => 'La danse traditionnelle camerounaise sur scène.',
                'photos' => [
                    ['src' => '/images/Spectacle.jpg', 'alt' => 'Spectacle de danse sur scène', 'credit' => $credit],
                    ['src' => '/images/dance-festival-1.jpg', 'alt' => 'Festival de danse', 'credit' => $credit],
                    ['src' => '/images/Sessions%20de%20dance.jpg', 'alt' => 'Danseuse pendant une session de danse', 'credit' => $credit],
                    ['src' => '/images/Patrimoine.jpg', 'alt' => 'Spectacle de danse ou de musique sur scène', 'credit' => $credit],
                ],
            ],
            [
                'slug' => 'ateliers',
                'title' => 'Ateliers et formation',
                'cover' => '/images/Ateliers.jpg',
                'alt' => 'Atelier artistique de PATRIE ART',
                'intro' => 'Transmettre les gestes : danse, percussions et histoire.',
                'photos' => [
                    ['src' => '/images/Ateliers.jpg', 'alt' => 'Atelier artistique de PATRIE ART', 'credit' => $credit],
                    ['src' => '/images/Bilan.jpg', 'alt' => 'Représentation ou événement en espace public', 'credit' => $credit],
                    ['src' => '/images/PA%20NPD%20X%20(1).jpg', 'alt' => 'Enfants lors d’une activité de PATRIE ART', 'credit' => $credit],
                ],
            ],
            [
                'slug' => 'archives-affiches',
                'title' => 'Archives — affiches',
                'cover' => '/images/NDP9%20(5).jpg',
                'alt' => 'Affiche d’un événement de PATRIE ART',
                'intro' => 'Affiches des éditions de la Nuit du Patrimoine, conservées comme documents d’archive.',
                'photos' => [
                    ['src' => '/images/NDP9%20(1).jpg', 'alt' => 'Affiche de la Nuit du Patrimoine', 'credit' => $credit],
                    ['src' => '/images/NDP9%20(2).jpg', 'alt' => 'Affiche de la Nuit du Patrimoine', 'credit' => $credit],
                    ['src' => '/images/NDP9%20(5).jpg', 'alt' => 'Affiche de la Nuit du Patrimoine', 'credit' => $credit],
                ],
            ],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function news(): array
    {
        return [
            [
                'slug' => 'rapport-ndp-acte-9',
                'title' => 'Nuit du Patrimoine acte 9 : le rapport est disponible',
                'date' => 'Mai 2025',
                'image' => '/images/Nuit_du_patrimoine_8.webp',
                'alt' => 'Public et artistes pendant la Nuit du Patrimoine',
                'lead' => 'Du 5 au 10 mai 2025, la Nuit du Patrimoine a rassemblé plus de 4 000 participants sur sept sites, autour des chefferies traditionnelles.',
                'text' => ['Le rapport de l’acte 9 documente dix activités environ, plus de 40 artistes et groupes, une quinzaine de bénévoles, une masterclass de 20 danseurs avec le chorégraphe Stan Aynie, un concert de plus de 220 spectateurs à l’Espace Bolongi et un atelier de percussions pour 20 enfants. Les partenaires cités sont l’Institut français du Cameroun, la Mairie de Douala, la Chefferie supérieure du canton de Deido, les Brasseries du Cameroun, la SGMC et le Port autonome de Douala.'],
                'source' => 'Rapport de la Nuit du Patrimoine, acte 9 (mai 2025)',
            ],
            [
                'slug' => 'batir-le-commun-2024-2025',
                'title' => 'Bâtir le Commun : quinze mois de coopération culturelle',
                'date' => '2024-2025',
                'image' => '/images/B%C3%A2tir%20le%20Commun.jpg',
                'alt' => 'Visuel du festival Bâtir le Commun',
                'lead' => 'Le projet Bâtir le Commun a relié le Cameroun, la France et l’Allemagne pendant quinze mois.',
                'text' => ['Selon la fiche synthétique de l’association, le projet Bâtir le Commun (2024-2025) a été mené au Cameroun, en France et en Allemagne, avec un budget de 318 000 € sur quinze mois.'],
                'source' => 'Fiche synthétique de l’association',
            ],
            [
                'slug' => 'dansons-lopacite-annonce',
                'title' => 'Dansons l’Opacité : un projet annoncé pour 2026',
                'date' => '2026',
                'image' => '/images/Debut.jpg',
                'alt' => 'Événement de PATRIE ART en espace public',
                'lead' => 'L’association a annoncé son projet « Dansons l’Opacité », présenté comme lauréat AOCA 2026.',
                'text' => ['Le projet annoncé réunirait 7 artistes — 3 du Cameroun, 2 du Sénégal et 2 du Tchad — sur 5 territoires. Les dates et lieux seront publiés sur cette page dès leur confirmation.'],
                'source' => 'Annonce publique de l’association (2026)',
            ],
        ];
    }

    /** @return array<int,array{year:string,title:string,text:string,source:string}> */
    public static function history(): array
    {
        return [
            ['year' => '2011', 'title' => 'Création de PATRIE ART', 'text' => 'L’association est créée à Douala, au Cameroun, pour préserver et transmettre le patrimoine culturel camerounais.', 'source' => 'Décision du porteur, 6 décembre 2026'],
            ['year' => '2017 et 2020', 'title' => 'Distinctions « meilleur projet culturel d’entrepreneuriat jeune »', 'text' => 'Le dossier de présentation mentionne deux distinctions reçues en 2017 et 2020.', 'source' => 'Dossier de présentation de l’association'],
            ['year' => '2022', 'title' => 'Prix PISCA et présence en France', 'text' => 'Le dossier de présentation mentionne le Prix PISCA 2022 (Ambassade de France) et une présence de l’association en France depuis 2022.', 'source' => 'Dossier de présentation de l’association'],
            ['year' => '2024-2025', 'title' => 'Bâtir le Commun', 'text' => 'Projet de coopération culturelle entre le Cameroun, la France et l’Allemagne, sur quinze mois (318 000 € selon la fiche synthétique).', 'source' => 'Fiche synthétique de l’association'],
            ['year' => 'Mai 2025', 'title' => 'Nuit du Patrimoine, acte 9', 'text' => 'Neuf éditions de la Nuit du Patrimoine au total ; l’acte 9 (5-10 mai 2025) a rassemblé plus de 4 000 participants sur sept sites.', 'source' => 'Rapport NDP, mai 2025'],
            ['year' => '2026', 'title' => 'Dansons l’Opacité (annoncé)', 'text' => 'Projet annoncé comme lauréat AOCA 2026, réunissant 7 artistes du Cameroun, du Sénégal et du Tchad.', 'source' => 'Annonce publique de l’association'],
        ];
    }

    /** @return array<string,mixed>|null */
    public static function findBySlug(array $items, string $slug): ?array
    {
        foreach ($items as $item) {
            if (($item['slug'] ?? null) === $slug) {
                return $item;
            }
        }
        return null;
    }
}
