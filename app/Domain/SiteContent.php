<?php
declare(strict_types=1);

namespace App\Domain;

/**
 * Contenu institutionnel provisoire (en attendant l'administration complète, lot 10 du plan).
 * Lot 1 (29 déc. 2026) : chaque enregistrement porte source, date_source et
 * statut_verification (registre FACT_CHECK_REGISTER.md). Les enregistrements
 * « a_valider » sont conservés ici mais JAMAIS rendus publiquement.
 * @phpstan-type Indicator array{value:string,label:string,source:string,date:string,statut_verification:string,count?:int,suffix?:string}
 */
final class SiteContent
{
    /** @param array<int,array<string,mixed>> $items @return array<int,array<string,mixed>> */
    private static function publies(array $items): array
    {
        return array_values(array_filter($items, fn ($i) => ($i['statut_verification'] ?? 'publie') !== 'a_valider'));
    }

    /** @return array<int,array{value:string,label:string,source:string,date:string,statut_verification:string,count?:int,suffix?:string}> */
    public static function indicators(): array
    {
        return self::publies([
            ['value' => '4 000+', 'label' => 'participants à la Nuit du Patrimoine (édition de mai 2025)', 'source' => 'Rapport de la Nuit du Patrimoine', 'date' => 'mai 2025', 'statut_verification' => 'publiable', 'count' => 4000, 'suffix' => '+'],
            ['value' => '3 000+', 'label' => 'jeunes formés aux métiers des arts', 'source' => 'Dossier de présentation de l’association', 'date' => 'non daté', 'statut_verification' => 'publiable', 'count' => 3000, 'suffix' => '+'],
            ['value' => '36', 'label' => 'établissements scolaires accompagnés', 'source' => 'Dossier de présentation de l’association', 'date' => 'non daté', 'statut_verification' => 'publiable', 'count' => 36],
            ['value' => '53', 'label' => 'grands ateliers de danse', 'source' => 'Dossier de présentation de l’association', 'date' => 'non daté', 'statut_verification' => 'publiable', 'count' => 53],
        ]);
    }

    /**
     * Coordonnées officielles confirmées par le porteur le 29 déc. 2026
     * (FACT_CHECK_REGISTER §3, statut PUBLIÉ, niveau B).
     * Le +237 656 855 822 figure sur la page Facebook : non publié tant qu'il
     * n'est pas confirmé comme contact public (registre, §3).
     * @return array{tels:array<int,string>,address:string,helloasso:string,facebook:string,linkedin:string,status_note:string,attestation:string}
     */
    public static function contactInfo(): array
    {
        return [
            'tels' => ['+237 693 06 08 66', '+33 6 95 57 50 56'],
            'address' => 'Douala Ange Raphael Fin Goudron après Hôtel Le Select, Cameroun',
            'helloasso' => 'https://www.helloasso.com/associations/patrie-art',
            'facebook' => 'https://www.facebook.com/patrieart/',
            'linkedin' => 'https://cm.linkedin.com/in/patrie-art-cameroun-69bb31215',
            'status_note' => 'Association culturelle — attestation d’affiliation n° 001/AA/MINAC/DRAC/LT du 7 janvier 2020 (MINAC, DRAC Littoral).',
            'attestation' => '001/AA/MINAC/DRAC/LT (7 janvier 2020)',
        ];
    }

    /** @return array<int,array{name:string,logo:string,alt:string,note:string,statut_verification:string}> */
    public static function partners(): array
    {
        // 29 déc. 2026 : le porteur indique que tous les logos partenaires sont « en cours » de validation.
        // Aucun logo n'est donc rendu publiquement pour l'instant (enregistrements conservés, a_valider).
        // La Fondation SGMC reste nommée en texte — elle figure au rapport NDP de mai 2025 (source A).
        return self::publies([
            ['name' => 'Institut français du Cameroun', 'logo' => '/images/Logo_IF_Cameroun.webp', 'alt' => 'Logo de l’Institut français du Cameroun', 'note' => 'Partenaire confirmé par plusieurs sources de l’association.', 'statut_verification' => 'a_valider'],
            ['name' => 'Fondation SGMC', 'logo' => '/images/SGMC.png', 'alt' => 'Logo de la Fondation SGMC', 'note' => 'Partenaire confirmé par plusieurs sources de l’association.', 'statut_verification' => 'a_valider'],
        ]);
    }

    /** @return array<int,array<string,mixed>> */
    public static function axes(): array
    {
        return self::publies([
            [
                'slug' => 'education-transmission',
                'title' => 'Éducation et transmission',
                'text' => 'Ateliers de danse, de langues et d’histoire culturelle en milieu scolaire, pour que les jeunes connaissent et portent leur patrimoine.',
                'long' => 'PATRIE ART intervient dans les établissements scolaires pour transmettre la danse traditionnelle, les langues et l’histoire culturelle du Cameroun. Le dossier de présentation mentionne 36 établissements scolaires accompagnés, au Cameroun et en France.',
                'image' => '/images/conference.jpg', 'alt' => 'Événement de PATRIE ART en espace public',
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'publiable',
            ],
            [
                'slug' => 'formation-artistique',
                'title' => 'Formation artistique',
                'text' => 'Danse traditionnelle et patrimoniale, percussions, chant et théâtre : des formations qui transmettent des gestes et des savoir-faire.',
                'long' => 'La formation artistique est au cœur des ateliers de PATRIE ART : danse traditionnelle et patrimoniale, percussions, chant et théâtre. Le dossier de présentation mentionne 53 grands ateliers de danse et plus de 3 000 jeunes formés aux métiers des arts.',
                'image' => '/images/Ateliers.jpg', 'alt' => 'Atelier artistique de PATRIE ART',
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'publiable',
            ],
            [
                'slug' => 'creation-diffusion',
                'title' => 'Création et diffusion',
                'text' => 'Spectacles vivants et festivals, dont la Nuit du Patrimoine, qui donnent à voir la création camerounaise.',
                'long' => 'PATRIE ART crée et diffuse des spectacles vivants et organise des festivals. Son événement phare, la Nuit du Patrimoine, a rassemblé lors de l’édition de mai 2025 plus de 40 artistes et groupes sur sept sites autour du thème des chefferies traditionnelles (rapport de la Nuit du Patrimoine, mai 2025).',
                'image' => '/images/Spectacle.jpg', 'alt' => 'Spectacle de danse sur scène',
                'source' => 'Rapport de la Nuit du Patrimoine', 'date_source' => 'mai 2025', 'statut_verification' => 'publiable',
            ],
            [
                'slug' => 'engagement-social',
                'title' => 'Engagement social',
                'text' => 'Des actions de sensibilisation menées dans les quartiers, avec les artistes comme relais.',
                'long' => 'L’engagement social prend la forme d’actions de sensibilisation menées dans les quartiers, avec les artistes comme relais. Ces actions s’appuient sur les ateliers et les spectacles de l’association.',
                'image' => '/images/Patrimoine.jpg', 'alt' => 'Spectacle de danse ou de musique sur scène',
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'publiable',
            ],
            [
                'slug' => 'cooperation-internationale',
                'title' => 'Coopération internationale',
                'text' => 'Des projets partagés avec des artistes et des institutions d’Afrique et d’Europe.',
                'long' => 'Les projets de PATRIE ART relient le Cameroun à l’Europe. Le dossier de présentation mentionne 27 ateliers d’échanges avec des chorégraphes en Europe.',
                'image' => '/images/Debut.jpg', 'alt' => 'Événement de PATRIE ART en espace public',
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'publiable',
            ],
        ]);
    }

    /** @return array<int,array<string,mixed>> */
    public static function projects(): array
    {
        return self::publies(self::rawProjects());
    }

    /** Enregistrements complets (y compris non publiables) — réservé à l'administration future. @return array<int,array<string,mixed>> */
    public static function rawProjects(): array
    {
        return [
            [
                'slug' => 'nuit-du-patrimoine',
                'title' => 'Nuit du Patrimoine — édition de mai 2025',
                'status' => 'Dernière édition documentée',
                'axe' => 'creation-diffusion',
                'image' => '/images/Nuit_du_patrimoine_8.webp',
                'alt' => 'Public et artistes pendant la Nuit du Patrimoine',
                'excerpt' => 'Spectacles, conférences et masterclasses autour des chefferies traditionnelles, sur sept sites à Douala et Yaoundé.',
                'facts' => ['Dates' => '5 au 10 mai 2025', 'Sites' => '7 sites à Douala et Yaoundé', 'Thème' => 'Les chefferies traditionnelles', 'Artistes' => 'Plus de 40 artistes et groupes', 'Participants' => 'Plus de 4 000'],
                'text' => [
                    'La Nuit du Patrimoine est l’événement phare de PATRIE ART. Lors de l’édition de mai 2025, l’association a organisé du 5 au 10 mai 2025 une dizaine d’activités sur sept sites — Université de Douala, Espace Patrie Art, Institut français de Douala, Laboratoire OTHNI à Yaoundé, Espace Bolongi, Chefferie de Bonateki et École publique de Deido — autour du thème des chefferies traditionnelles.',
                    'Le programme a réuni spectacles, conférence et masterclasses : 20 danseurs sélectionnés ont travaillé avec le chorégraphe Stan Aynie ; un concert à l’Espace Bolongi a rassemblé plus de 220 spectateurs ; un atelier de percussions a accueilli 20 enfants de 6 à 14 ans. Une quinzaine de bénévoles a accompagné l’organisation.',
                ],
                'source' => 'Rapport de la Nuit du Patrimoine', 'date_source' => 'mai 2025', 'statut_verification' => 'publiable',
            ],
            [
                // FACT_CHECK_REGISTER : « Bâtir le Commun : 318 000 €, 15 mois… » = À VALIDER (périmètre à vérifier).
                // Enregistrement conservé, non publié.
                'slug' => 'batir-le-commun',
                'title' => 'Bâtir le Commun',
                'status' => 'Projet 2024-2025',
                'axe' => 'cooperation-internationale',
                'image' => '/images/B%C3%A2tir%20le%20Commun.jpg',
                'alt' => 'Visuel du festival Bâtir le Commun',
                'excerpt' => 'Un projet culturel mené entre le Cameroun, la France et l’Allemagne.',
                'facts' => ['Période' => '2024-2025', 'Territoires' => 'Cameroun, France, Allemagne'],
                'text' => ['Projet de coopération culturelle documenté au dossier de présentation. Détail à confirmer avant publication.'],
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'a_valider',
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
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'publiable',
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
                    'Les ateliers de danse et de percussions sont le cœur de l’activité de formation de PATRIE ART. Le dossier de présentation mentionne 53 grands ateliers de danse et plus de 3 000 jeunes formés aux métiers des arts. Lors de la Nuit du Patrimoine de mai 2025, un atelier de percussions a accueilli 20 enfants de 6 à 14 ans (rapport de la Nuit du Patrimoine, mai 2025).',
                ],
                'source' => 'Dossier de présentation ; rapport de la Nuit du Patrimoine', 'date_source' => 'non daté ; mai 2025', 'statut_verification' => 'publiable',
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
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'publiable',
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
                'source' => 'Annonce publique de l’association', 'date_source' => '2026', 'statut_verification' => 'publiable',
            ],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function events(): array
    {
        return self::publies([
            [
                'slug' => 'nuit-du-patrimoine-2025',
                'title' => 'Nuit du Patrimoine — mai 2025',
                'kind' => 'passe',
                'when' => 'Du 5 au 10 mai 2025',
                'where' => '7 sites à Douala et Yaoundé',
                'image' => '/images/Nuit_du_patrimoine_8.webp',
                'alt' => 'Public et artistes pendant la Nuit du Patrimoine',
                'excerpt' => 'Spectacles, conférence, masterclasses et concert autour des chefferies traditionnelles.',
                'programme' => ['Spectacles et concerts sur les sept sites', 'Conférence sur les chefferies traditionnelles', 'Masterclass de danse avec le chorégraphe Stan Aynie (20 danseurs sélectionnés)', 'Concert à l’Espace Bolongi — plus de 220 spectateurs', 'Atelier de percussions pour 20 enfants de 6 à 14 ans'],
                'source' => 'Rapport de la Nuit du Patrimoine', 'date_source' => 'mai 2025', 'statut_verification' => 'publiable',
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
                'source' => 'Annonce publique de l’association', 'date_source' => '2026', 'statut_verification' => 'publiable',
            ],
        ]);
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
                // « PA NPD X (1).jpg » (enfants identifiables, consentement unknown au manifeste)
                // retirée le 29 déc. 2026 : non publiée tant que le consentement n'est pas établi (lot 6).
                'photos' => [
                    ['src' => '/images/Ateliers.jpg', 'alt' => 'Atelier artistique de PATRIE ART', 'credit' => $credit],
                    ['src' => '/images/Bilan.jpg', 'alt' => 'Représentation ou événement en espace public', 'credit' => $credit],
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
        // Section ouverte : 2 articles sourcés et publiables (rapport NDP mai 2025 ; annonce Dansons l'Opacité).
        // L'article « Bâtir le Commun » reste a_valider (budget/périmètre non vérifiés) et n'est pas rendu.
        return self::publies([
            [
                'slug' => 'rapport-ndp-2025',
                'title' => 'Nuit du Patrimoine de mai 2025 : le rapport est disponible',
                'date' => 'Mai 2025',
                'image' => '/images/Nuit_du_patrimoine_8.webp',
                'alt' => 'Public et artistes pendant la Nuit du Patrimoine',
                'lead' => 'Du 5 au 10 mai 2025, la Nuit du Patrimoine a rassemblé plus de 4 000 participants sur sept sites, autour des chefferies traditionnelles.',
                'text' => ['Le rapport documente dix activités environ, plus de 40 artistes et groupes, une quinzaine de bénévoles, une masterclass de 20 danseurs avec le chorégraphe Stan Aynie, un concert de plus de 220 spectateurs à l’Espace Bolongi et un atelier de percussions pour 20 enfants. Les partenaires cités sont l’Institut français du Cameroun, la Mairie de Douala, la Chefferie supérieure du canton de Deido, les Brasseries du Cameroun, la SGMC et le Port autonome de Douala.'],
                'source' => 'Rapport de la Nuit du Patrimoine', 'date_source' => 'mai 2025', 'statut_verification' => 'publiable',
            ],
            [
                // Budget/périmètre À VALIDER au registre : article conservé, non publié.
                'slug' => 'batir-le-commun-2024-2025',
                'title' => 'Bâtir le Commun : quinze mois de coopération culturelle',
                'date' => '2024-2025',
                'image' => '/images/B%C3%A2tir%20le%20Commun.jpg',
                'alt' => 'Visuel du festival Bâtir le Commun',
                'lead' => 'Le projet Bâtir le Commun a relié le Cameroun, la France et l’Allemagne pendant quinze mois.',
                'text' => ['Projet documenté au dossier de présentation. Détail à confirmer avant publication.'],
                'source' => 'Dossier de présentation de l’association', 'date_source' => 'non daté', 'statut_verification' => 'a_valider',
            ],
            [
                'slug' => 'dansons-lopacite-annonce',
                'title' => 'Dansons l’Opacité : un projet annoncé pour 2026',
                'date' => '2026',
                'image' => '/images/Debut.jpg',
                'alt' => 'Événement de PATRIE ART en espace public',
                'lead' => 'L’association a annoncé son projet « Dansons l’Opacité », présenté comme lauréat AOCA 2026.',
                'text' => ['Le projet annoncé réunirait 7 artistes — 3 du Cameroun, 2 du Sénégal et 2 du Tchad — sur 5 territoires. Les dates et lieux seront publiés sur cette page dès leur confirmation.'],
                'source' => 'Annonce publique de l’association', 'date_source' => '2026', 'statut_verification' => 'publiable',
            ],
        ]);
    }

    /** @return array<int,array{year:string,title:string,text:string,source:string,date_source:string,statut_verification:string}> */
    public static function history(): array
    {
        return self::publies([
            ['year' => '2011', 'title' => 'Création de PATRIE ART', 'text' => 'L’association est créée à Douala, au Cameroun, pour préserver et transmettre le patrimoine culturel camerounais.', 'source' => 'Décision du porteur', 'date_source' => '6 décembre 2026', 'statut_verification' => 'publie'],
            // Distinctions 2017/2020 et Prix PISCA 2022 : À VALIDER (justificatifs à demander) — non publiés.
            ['year' => '2017 et 2020', 'title' => 'Distinctions reçues', 'text' => 'Distinctions mentionnées au dossier de présentation.', 'source' => 'Dossier de présentation', 'date_source' => 'non daté', 'statut_verification' => 'a_valider'],
            ['year' => '2022', 'title' => 'Prix PISCA', 'text' => 'Prix mentionné au dossier de présentation.', 'source' => 'Dossier de présentation', 'date_source' => 'non daté', 'statut_verification' => 'a_valider'],
            ['year' => 'Mai 2025', 'title' => 'Nuit du Patrimoine', 'text' => 'L’édition de mai 2025 (5-10 mai) a rassemblé plus de 4 000 participants sur sept sites autour des chefferies traditionnelles.', 'source' => 'Rapport de la Nuit du Patrimoine', 'date_source' => 'mai 2025', 'statut_verification' => 'publiable'],
            ['year' => '2026', 'title' => 'Dansons l’Opacité (annoncé)', 'text' => 'Projet annoncé comme lauréat AOCA 2026, réunissant 7 artistes du Cameroun, du Sénégal et du Tchad.', 'source' => 'Annonce publique de l’association', 'date_source' => '2026', 'statut_verification' => 'publiable'],
        ]);
    }

    /** Parcours « S’engager » (lot 8) : pages dédiées qui pré-remplissent le formulaire de contact existant. @return array<string,array{title:string,lead:string,body:string,type:string,cta:string,image:string,alt:string}> */
    public static function journeys(): array
    {
        return [
            'participer' => [
                'title' => 'Participer à un atelier',
                'lead' => 'Rejoindre un atelier de danse traditionnelle ou de percussions, ou un événement de l’association.',
                'body' => 'Dites-nous l’activité qui vous intéresse et l’âge du participant : l’équipe des inscriptions vous répond par email avec les modalités confirmées.',
                'type' => 'inscription', 'cta' => 'Demander une inscription',
                'image' => '/images/Ateliers.jpg', 'alt' => 'Atelier artistique de PATRIE ART',
            ],
            'benevole' => [
                'title' => 'Devenir bénévole',
                'lead' => 'Accompagner l’organisation des ateliers et des événements de PATRIE ART.',
                'body' => 'Racontez vos disponibilités et ce que vous aimez faire : accueil du public, logistique, communication ou animation. L’équipe vous répond par email.',
                'type' => 'benevolat', 'cta' => 'Proposer mon aide',
                'image' => '/images/Debut.jpg', 'alt' => 'Événement de PATRIE ART en espace public',
            ],
            'artiste' => [
                'title' => 'Artistes et compagnies',
                'lead' => 'Proposer une candidature, une prestation ou une collaboration artistique.',
                'body' => 'Présentez votre compagnie, votre discipline et vos documents (dossier, vidéos, affiches). Aucune pièce jointe n’est demandée via ce formulaire : l’équipe vous indiquera comment les transmettre.',
                'type' => 'artiste', 'cta' => 'Présenter ma candidature',
                'image' => '/images/Spectacle.jpg', 'alt' => 'Spectacle de danse sur scène',
            ],
            'partenaire' => [
                'title' => 'Devenir partenaire',
                'lead' => 'Entreprises, institutions et mécènes : construisons un partenariat culturel.',
                'body' => 'Indiquez la forme de soutien envisagée (mécénat, mise à disposition, communication) : l’équipe des partenariats vous répond et peut vous transmettre le dossier de présentation.',
                'type' => 'partenariat', 'cta' => 'Proposer un partenariat',
                'image' => '/images/conference.jpg', 'alt' => 'Événement de PATRIE ART en espace public',
            ],
            'ecole' => [
                'title' => 'Intervention en école',
                'lead' => 'Demander une intervention culturelle dans votre établissement scolaire.',
                'body' => 'Précisez l’établissement, le niveau concerné et le projet envisagé (danse, langues, histoire culturelle). L’équipe éducation vous répond par email.',
                'type' => 'ecole', 'cta' => 'Demander une intervention',
                'image' => '/images/conference.jpg', 'alt' => 'Événement de PATRIE ART en espace public',
            ],
            'soutenir' => [
                'title' => 'Soutenir l’association',
                'lead' => 'Aider PATRIE ART à transmettre le patrimoine vivant aux jeunes générations.',
                'body' => 'Les dons en ligne passent par HelloAsso, notre plateforme de don sécurisée. Pour tout autre mode de soutien, écrivez-nous via le formulaire Partenariat ci-dessous.',
                'type' => 'partenariat', 'cta' => 'Déclarer mon soutien',
                'image' => '/images/Patrimoine.jpg', 'alt' => 'Spectacle de danse ou de musique sur scène',
            ],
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
