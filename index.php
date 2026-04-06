<?php
// -----------------------------
// Configuration de contenu
// -----------------------------
$year = (int) date('Y');

$navigation = [
    ['href' => '#accueil', 'label' => 'Accueil'],
    ['href' => '#a-propos', 'label' => 'À propos'],
    ['href' => '#actions', 'label' => 'Nos actions'],
    ['href' => '#projets', 'label' => 'Projets phares'],
    ['href' => '#impact', 'label' => 'Impact'],
    ['href' => '#participer', 'label' => 'Participer'],
    ['href' => '#actualites', 'label' => 'Actualités'],
    ['href' => '#contact', 'label' => 'Contact'],
];

$services = [
    [
        'title' => 'Festivals & spectacles',
        'description' => 'Organisation de rendez-vous culturels comme la Nuit du Patrimoine pour faire dialoguer mémoire, création et transmission.',
        'cta' => ['label' => 'Voir les projets phares', 'href' => '#projets'],
    ],
    [
        'title' => 'Ateliers scolaires',
        'description' => 'Danse traditionnelle, langues locales et histoire culturelle pour renforcer l’estime de soi des jeunes en milieu scolaire.',
        'cta' => ['label' => 'Découvrir nos actions', 'href' => '#actions'],
    ],
    [
        'title' => 'Partenariats & soutien',
        'description' => 'Accompagnement des institutions, fondations et entreprises qui souhaitent financer des projets à impact culturel et social.',
        'cta' => ['label' => 'Soutenir Patrie Art', 'href' => '#participer'],
    ],
];

$impactStats = [
    ['value' => 500, 'suffix' => '+', 'label' => 'Jeunes formés', 'source' => 'Rapports ateliers scolaires', 'updated_at' => 'Mars 2026'],
    ['value' => 30, 'suffix' => '+', 'label' => 'Écoles partenaires', 'source' => 'Suivi partenariats éducatifs', 'updated_at' => 'Mars 2026'],
    ['value' => 10, 'suffix' => '+', 'label' => 'Années d’impact', 'source' => 'Historique Patrie Art (2011–2026)', 'updated_at' => 'Mars 2026'],
    ['value' => 11, 'suffix' => '', 'label' => 'Collaborateurs mobilisés', 'source' => 'Bilan organisationnel', 'updated_at' => 'Mars 2026'],
];

$partners = [
    ['name' => 'Institut Français du Cameroun', 'logo' => 'images/Logo_IF_Cameroun.webp'],
    ['name' => 'Fondation SGMC', 'logo' => 'images/SGMC.png'],
    ['name' => 'AUF / Start-Up 237', 'logo' => 'images/Boukarou-Cmr1.jpg'],
];

$testimonials = [
    [
        'quote' => 'Les ateliers Patrie Art ont redonné confiance à nos élèves et renforcé leur lien avec leur culture.',
        'author' => 'Direction d’école partenaire, Douala',
    ],
    [
        'quote' => 'Le projet a gagné en professionnalisme et en impact, avec une vraie vision de transformation sociale.',
        'author' => 'Partenaire institutionnel, programme d’accompagnement',
    ],
    [
        'quote' => 'Participer aux activités de Patrie Art m’a permis de comprendre mes racines et de m’exprimer avec fierté.',
        'author' => 'Jeune participant, atelier culturel',
    ],
];

$highlights = [
    [
        'title' => 'Nuit du Patrimoine (Actes 5 à 9)',
        'text' => 'Événement culturel emblématique à Douala : spectacles, conférences-débats, transmission intergénérationnelle et mise en valeur des traditions.',
    ],
    [
        'title' => 'Promotion culturelle en milieu scolaire',
        'text' => 'Programme d’ateliers hebdomadaires sur 6 mois : danse, langues locales, histoire et restitution scénique en fin de cycle.',
    ],
    [
        'title' => 'Bâtir le Commun (CMR-FR-DE)',
        'text' => 'Coopération artistique internationale pour créer des ponts durables entre Cameroun, France et Allemagne autour de l’éducation et de la création.',
    ],
];

$timeline = [
    ['year' => '2011', 'event' => 'Création de Patrie Art à Douala par Ludovic Ngahenou.'],
    ['year' => '2013', 'event' => 'Structuration de l’organisation et montée en puissance des programmes.'],
    ['year' => '2017', 'event' => 'Reconnaissance renforcée dans l’écosystème culturel jeune.'],
    ['year' => '2024', 'event' => 'Déploiement de projets à rayonnement national et international.'],
    ['year' => '2025', 'event' => 'Évaluation institutionnelle et accélération des partenariats structurants.'],
];

$faqItems = [
    [
        'question' => 'Comment participer à un atelier Patrie Art ?',
        'answer' => 'Rendez-vous dans la section Participer puis contactez l’équipe. Vous recevrez rapidement les calendriers, lieux et modalités d’inscription.',
    ],
    [
        'question' => 'Comment une école ou une institution peut-elle collaborer ?',
        'answer' => 'Patrie Art propose des programmes sur mesure : ateliers en milieu scolaire, interventions artistiques, dispositifs pédagogiques et projets co-financés.',
    ],
    [
        'question' => 'Comment soutenir financièrement les projets sociaux ?',
        'answer' => 'Vous pouvez faire un don ou devenir partenaire. L’équipe vous oriente sur les projets en cours, les budgets et les besoins prioritaires.',
    ],
    [
        'question' => 'Le site couvre-t-il uniquement Douala ?',
        'answer' => 'L’ancrage est fort à Douala, mais les actions peuvent être étendues à d’autres villes du Cameroun et à des programmes de coopération internationale.',
    ],
];

$newsItems = [
    [
        'date' => '2026-03-18',
        'title' => 'Lancement du cycle “Culture à l’école” 2026',
        'excerpt' => 'Nouveau cycle d’ateliers danse/langues/histoire dans plusieurs établissements de Douala.',
        'link' => '#contact',
        'label' => 'Demander le programme',
    ],
    [
        'date' => '2026-02-27',
        'title' => 'Renforcement du partenariat institutionnel local',
        'excerpt' => 'Patrie Art consolide ses collaborations pour élargir l’accès des jeunes aux activités culturelles.',
        'link' => '#participer',
        'label' => 'Voir comment soutenir',
    ],
    [
        'date' => '2026-01-12',
        'title' => 'Publication du bilan d’impact annuel',
        'excerpt' => 'Mise à jour des indicateurs clés de formation, partenariats et engagement communautaire.',
        'link' => '#impact',
        'label' => 'Consulter les chiffres',
    ],
];



$featuredStory = [
    'title' => 'Bâtir le commun : une cartographie vivante de la création contemporaine africaine',
    'summary' => 'Entre exploration urbaine, création transnationale et engagement artistique, Patrie Art affirme une vision ambitieuse de la culture comme espace de dialogue, de mémoire et d’innovation.',
    'paragraph' => 'Dans une démarche sensible et résolument contemporaine, Patrie Art déploie une vision artistique où les territoires du quotidien deviennent des espaces d’expérimentation. L’Archipel des quartiers incarne cette exploration vivante : une cartographie poétique où les voix, les récits et les pratiques circulent librement. Avec le projet Bâtir le commun : Dansons l’opacité, la structure réunit des artistes de plusieurs pays africains dans une dynamique collaborative entre l’Afrique et l’Europe, interrogeant les conditions du vivre-ensemble tout en valorisant la pluralité des expressions culturelles.',
];

$founderQuote = [
    'name' => 'Ludovic Ngahenou',
    'quote' => 'Chaque action est une transmission : transmettre un geste, une mémoire, une parole, une vision.',
    'image' => 'images/Ludovic Ngahenou.jpeg',
];

$aboutGallery = [
    ['src' => 'images/Patrimoine.jpg', 'alt' => 'Patrimoine culturel et costumes traditionnels', 'class' => 'tall'],
    ['src' => 'images/Spectacle.jpg', 'alt' => 'Performance artistique sur scène', 'class' => 'wide'],
    ['src' => 'images/Echange.jpg', 'alt' => 'Temps d’échange intergénérationnel', 'class' => 'square'],
];

$projectGallery = [
    ['src' => 'images/Nuit_du_patrimoine_8.webp', 'alt' => 'Public et artistes pendant la Nuit du Patrimoine'],
    ['src' => 'images/Bâtir le Commun.jpg', 'alt' => 'Visuel du projet Bâtir le Commun'],
    ['src' => 'images/Ateliers.jpg', 'alt' => 'Ateliers culturels avec les jeunes'],
    ['src' => 'images/conference.jpg', 'alt' => 'Conférence et dialogue autour de la culture'],
];

$contactSuccess = isset($_GET['contact']) && $_GET['contact'] === 'success';
$contactError = isset($_GET['contact']) && $_GET['contact'] === 'error';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrie Art | Faire vivre l’âme culturelle du Cameroun</title>
    <meta name="description" content="Depuis 2011, Patrie Art forme, inspire et connecte les jeunes et les communautés à leur identité culturelle à Douala et au Cameroun.">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --black: #0D0D0D;
            --ocre: #C47A2C;
            --sand: #F5E6D3;
            --gold: #D4AF37;
            --offwhite: #FAF8F3;
            --text: #1F1F1F;
            --muted: #5A564E;
            --line: #DECEB9;
            --success: #166534;
            --radius: 16px;
            --container: min(1160px, 92vw);
            --shadow: 0 12px 28px rgba(13, 13, 13, .12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            color: var(--text);
            background: var(--offwhite);
            line-height: 1.65;
            font-size: 16px;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 2px;
        }

        .container {
            width: var(--container);
            margin: 0 auto;
        }

        h1,
        h2,
        h3 {
            font-family: 'Playfair Display', Georgia, serif;
            line-height: 1.15;
            color: var(--black);
        }

        h1 {
            font-size: clamp(2.2rem, 5.2vw, 4.3rem);
            max-width: 16ch;
        }

        h2 {
            font-size: clamp(1.7rem, 3.7vw, 2.8rem);
            margin-bottom: .9rem;
        }

        .eyebrow {
            display: inline-block;
            font-size: .78rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--ocre);
            font-weight: 700;
            margin-bottom: .8rem;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(250, 248, 243, .97);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(5px);
        }

        .nav {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none;
            color: var(--black);
        }

        .brand img {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }

        .brand strong {
            font-size: 1.2rem;
        }

        .menu {
            display: flex;
            list-style: none;
            gap: .8rem;
            align-items: center;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .menu a {
            text-decoration: none;
            color: var(--text);
            font-weight: 600;
            font-size: .94rem;
        }

        .menu a:hover {
            color: var(--ocre);
        }

        .btn,
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            padding: .75rem 1.25rem;
            border: 1px solid transparent;
            transition: .2s ease;
        }

        .btn {
            background: var(--ocre);
            color: var(--offwhite);
            box-shadow: 0 8px 18px rgba(196, 122, 44, .3);
        }

        .btn:hover {
            transform: translateY(-2px);
            background: #ad6820;
        }

        .btn-secondary {
            background: transparent;
            border-color: var(--black);
            color: var(--black);
        }

        .btn-secondary:hover {
            border-color: var(--ocre);
            color: var(--ocre);
        }

        section {
            padding: 5rem 0;
        }

        .hero {
            background:
                linear-gradient(105deg, rgba(13, 13, 13, .82), rgba(13, 13, 13, .55)),
                url('images/Nuit_du_patrimoine_8.png') center/cover no-repeat;
            color: var(--offwhite);
            min-height: 90vh;
            display: grid;
            align-items: center;
            background-attachment: fixed;
            will-change: background-position;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(13, 13, 13, .5), transparent 38%);
            pointer-events: none;
        }

        .hero {
            position: relative;
            overflow: hidden;
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero h1,
        .hero p,
        .hero h2 {
            color: var(--offwhite);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 1rem;
            align-items: center;
        }

        .hero-card {
            background: rgba(245, 230, 211, .93);
            border: 1px solid rgba(255, 255, 255, .25);
            color: var(--black);
            border-radius: var(--radius);
            padding: 1.2rem;
            box-shadow: var(--shadow);
        }

        .hero-card h2 {
            font-size: 1.2rem;
            margin-bottom: .5rem;
        }

        .hero-ctas {
            display: flex;
            flex-wrap: wrap;
            gap: .7rem;
            margin-top: 1.3rem;
        }

        .section-intro {
            max-width: 760px;
            margin-bottom: 1.8rem;
        }

        .editorial-lead {
            max-width: 68ch;
            font-size: clamp(1.05rem, 1.4vw, 1.2rem);
            color: #ece2d4;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .card {
            border-radius: var(--radius);
            background: #fff;
            border: 1px solid var(--line);
            padding: 1.2rem;
            box-shadow: var(--shadow);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .card:hover,
        .action-panel:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 36px rgba(13, 13, 13, .16);
        }

        .card h3 {
            margin-bottom: .55rem;
            font-size: 1.45rem;
        }

        .card p {
            color: var(--muted);
        }

        .soft {
            background: var(--sand);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .action-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .action-panel {
            border-radius: var(--radius);
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }

        .action-panel img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        .action-panel .content {
            padding: 1rem 1.15rem 1.2rem;
        }

        .media-mosaic {
            display: grid;
            gap: .8rem;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-top: 1rem;
        }

        .media-mosaic figure {
            margin: 0;
            border-radius: 14px;
            overflow: hidden;
            position: relative;
            min-height: 140px;
            border: 1px solid rgba(255, 255, 255, .3);
            box-shadow: var(--shadow);
        }

        .media-mosaic img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.01);
            transition: transform .7s ease, filter .7s ease;
            filter: saturate(.98);
        }

        .media-mosaic figure:hover img {
            transform: scale(1.08);
            filter: saturate(1.15);
        }

        .media-mosaic .tall {
            grid-row: span 2;
            min-height: 290px;
        }

        .media-mosaic .wide {
            min-height: 220px;
        }

        .media-mosaic figcaption {
            position: absolute;
            inset: auto 0 0 0;
            padding: .55rem .7rem;
            color: #fff;
            font-size: .82rem;
            background: linear-gradient(to top, rgba(0, 0, 0, .75), transparent);
        }

        .stats,
        .logos,
        .testimonials {
            display: grid;
            gap: 1rem;
        }

        .stats {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 1rem;
        }

        .stat {
            text-align: center;
            border-radius: var(--radius);
            border: 1px solid var(--line);
            padding: 1rem;
            background: #fff;
        }

        .stat strong {
            display: block;
            font-size: clamp(1.6rem, 4vw, 2.3rem);
            color: var(--success);
            line-height: 1;
            margin-bottom: .25rem;
        }

        .logos {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .logo-card {
            min-height: 110px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: .75rem;
        }

        .logo-card img {
            max-height: 72px;
            width: auto;
        }

        .testimonials {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        blockquote {
            border-left: 4px solid var(--gold);
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--line);
            padding: 1rem;
            color: var(--muted);
        }

        blockquote cite {
            display: block;
            margin-top: .65rem;
            color: var(--black);
            font-style: normal;
            font-weight: 700;
        }

        .cta-band {
            border: 1px solid #a96f32;
            background: linear-gradient(120deg, #f7e2c9, #f3ddbf);
            border-radius: var(--radius);
            padding: 1.4rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: .9rem;
            margin-top: 1.2rem;
        }

        .contact-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: .95fr 1.05fr;
        }

        .timeline-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: .9rem;
            margin-top: 1rem;
        }

        .timeline-item {
            border-radius: 14px;
            border: 1px solid var(--line);
            background: #fff;
            padding: .9rem;
        }

        .timeline-item strong {
            color: var(--ocre);
            font-size: 1.15rem;
            display: block;
            margin-bottom: .25rem;
        }

        .list-rich {
            margin-top: .8rem;
            display: grid;
            gap: .4rem;
            color: var(--muted);
            padding-left: 1rem;
        }

        .faq-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: 1fr 1fr;
        }

        .news-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .news-card time {
            color: var(--ocre);
            font-weight: 700;
            font-size: .92rem;
        }

        .founder-quote {
            margin-top: 1.2rem;
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 1rem;
            align-items: center;
            background: linear-gradient(125deg, #111, #222);
            color: #f7f2e9;
            border-radius: var(--radius);
            padding: 1rem;
        }

        .founder-quote img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(212, 175, 55, .5);
        }

        .founder-quote blockquote {
            background: transparent;
            border-color: rgba(212, 175, 55, .4);
            color: #f5ece0;
            margin: 0;
        }

        .news-immersive {
            background: radial-gradient(circle at top right, rgba(196, 122, 44, .15), transparent 60%), #fff;
        }

        .featured-story {
            margin-bottom: 1rem;
            border-left: 4px solid var(--ocre);
        }

        .project-media-rail {
            margin-top: 1.2rem;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .8rem;
        }

        .project-media-rail figure {
            margin: 0;
            border-radius: 12px;
            overflow: hidden;
            min-height: 180px;
            position: relative;
        }

        .project-media-rail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .55s ease, opacity .55s ease;
        }

        .project-media-rail figure:hover img {
            transform: scale(1.06);
            opacity: .9;
        }

        .featured-story .summary {
            text-transform: uppercase;
            letter-spacing: .1em;
            font-size: .8rem;
            color: var(--ocre);
            font-weight: 700;
        }

        .line-reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .9s ease, transform .9s ease;
        }

        .line-reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .meta-note {
            margin-top: .45rem;
            font-size: .85rem;
            color: #6d6458;
        }

        .alert {
            border-radius: 12px;
            padding: .8rem 1rem;
            margin-bottom: .9rem;
            border: 1px solid transparent;
            font-weight: 600;
        }

        .alert-success {
            background: #e9f7ef;
            border-color: #90d2a9;
            color: #1d5d35;
        }

        .alert-error {
            background: #ffefef;
            border-color: #e5a9a9;
            color: #8f1f1f;
        }

        details {
            border: 1px solid var(--line);
            background: #fff;
            border-radius: 12px;
            padding: .85rem 1rem;
        }

        summary {
            cursor: pointer;
            font-weight: 700;
            color: var(--black);
        }

        details p {
            color: var(--muted);
            margin-top: .6rem;
        }

        .contact-list {
            list-style: none;
            display: grid;
            gap: .55rem;
            color: var(--muted);
            margin-top: .7rem;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #c9b59c;
            border-radius: 10px;
            padding: .8rem;
            font: inherit;
            background: #fff;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
        }

        form {
            display: grid;
            gap: .7rem;
        }

        footer {
            border-top: 1px solid var(--line);
            color: var(--muted);
            padding: 1.6rem 0 2.2rem;
            background: #fff;
            text-align: center;
        }

        @media (max-width: 980px) {
            .menu {
                display: none;
            }

            .hero-grid,
            .grid-3,
            .action-grid,
            .stats,
            .logos,
            .testimonials,
            .contact-grid,
            .faq-grid,
            .timeline-grid,
            .news-grid {
                grid-template-columns: 1fr 1fr;
            }

            .project-media-rail {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 740px) {

            .hero-grid,
            .grid-3,
            .action-grid,
            .stats,
            .logos,
            .testimonials,
            .contact-grid,
            .faq-grid,
            .timeline-grid,
            .news-grid {
                grid-template-columns: 1fr;
            }

            .founder-quote {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .media-mosaic {
                grid-template-columns: 1fr 1fr;
            }

            .media-mosaic .tall {
                grid-row: auto;
                min-height: 220px;
            }

            .project-media-rail {
                grid-template-columns: 1fr;
            }

            section {
                padding: 4rem 0;
            }
        }
    </style>
</head>

<body>
    <header class="site-header" aria-label="En-tête principal">
        <nav class="container nav" aria-label="Navigation principale">
            <a href="#accueil" class="brand">
                <img src="images/patrieart_logo.png" alt="Logo Patrie Art">
                <span>
                    <strong>Patrie Art</strong><br>
                    <small>Association culturelle</small>
                </span>
            </a>
            <ul class="menu">
                <?php foreach ($navigation as $item): ?>
                    <li><a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                <?php endforeach; ?>
                <li><a class="btn" href="#participer">Soutenir</a></li>
            </ul>
        </nav>
    </header>

    <main id="accueil">
        <section class="hero" aria-label="Section de présentation" data-parallax>
            <div class="container hero-grid">
                <article>
                    <span class="eyebrow">Depuis 2011 · Douala, Cameroun</span>
                    <h1 class="line-reveal">Là où la culture devient expérience vivante.</h1>
                    <p class="line-reveal" style="max-width:62ch;">Patrie Art imagine, crée et transmet des formes artistiques qui révèlent la mémoire, questionnent le présent et façonnent les imaginaires de demain.</p>
                    <p class="line-reveal editorial-lead" style="margin-top:1rem;">Au cœur des villes et des quartiers, l’art devient un espace de rencontre entre cultures, générations et territoires. Ici, il ne se contemple pas uniquement : il se vit et se construit collectivement.</p>
                    <div class="hero-ctas">
                        <a class="btn" href="#a-propos">Entrer dans l’univers</a>
                        <a class="btn-secondary" href="#projets">Explorer les projets</a>
                    </div>
                </article>
                <aside class="hero-card" aria-label="Résumé de conversion">
                    <h2>Pourquoi agir maintenant ?</h2>
                    <p>Chaque contribution finance des ateliers culturels, la transmission des langues locales et des programmes éducatifs qui renforcent l’estime de soi des jeunes.</p>
                    <!-- Image placement: secondary gallery cards that support the hero narrative without overwhelming the main title. -->
                    <div class="media-mosaic" style="margin-top:.9rem;">
                        <figure class="reveal">
                            <img src="images/IMG_20250219_191622.jpg" srcset="images/IMG_20250219_191622.jpg 900w" sizes="(max-width: 740px) 48vw, 260px" loading="lazy" decoding="async" alt="Danseuses en performance Patrie Art">
                            <figcaption>Scènes vivantes</figcaption>
                        </figure>
                        <figure class="reveal">
                            <img src="images/Flora Coula Houang.jpg" srcset="images/Flora Coula Houang.jpg 900w" sizes="(max-width: 740px) 48vw, 260px" loading="lazy" decoding="async" alt="Portrait artistique d’une intervenante culturelle">
                            <figcaption>Voix contemporaines</figcaption>
                        </figure>
                    </div>
                    <div class="hero-ctas" style="margin-top:.9rem;">
                        <a class="btn" href="#contact">Parler à l’équipe</a>
                        <a class="btn-secondary" href="#impact">Voir les preuves d’impact</a>
                    </div>
                </aside>
            </div>
        </section>

        <section id="a-propos">
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">À propos</span>
                    <h2>Une vision née du territoire, tournée vers le monde.</h2>
                    <p>Fondée sur la conviction que la culture est un socle et un levier de transformation, Patrie Art reconnecte les individus à leur héritage tout en ouvrant de nouveaux espaces d’expression artistique à l’échelle locale et internationale.</p>
                </header>
                <div class="grid-3">
                    <article class="card reveal">
                        <h3>Mission</h3>
                        <p>Préserver et transmettre l’identité culturelle camerounaise via la danse, l’éducation et des expériences immersives.</p>
                    </article>
                    <article class="card reveal">
                        <h3>Vision</h3>
                        <p>Former une jeunesse fière de ses racines et ouverte au monde grâce à des projets culturels structurés et durables.</p>
                    </article>
                    <article class="card reveal">
                        <h3>Transmission</h3>
                        <p>Chaque action est pensée comme une transmission : un geste, une mémoire, une parole, une vision partagée.</p>
                    </article>
                </div>
                <article class="founder-quote reveal" aria-label="Citation du fondateur">
                    <img src="<?= htmlspecialchars($founderQuote['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Portrait de <?= htmlspecialchars($founderQuote['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div>
                        <p class="eyebrow" style="margin-bottom:.3rem;">Vision fondatrice</p>
                        <blockquote class="reveal">
                            “<?= htmlspecialchars($founderQuote['quote'], ENT_QUOTES, 'UTF-8'); ?>”
                            <cite><?= htmlspecialchars($founderQuote['name'], ENT_QUOTES, 'UTF-8'); ?></cite>
                        </blockquote>
                    </div>
                </article>
                <!-- Image placement: editorial mosaic to anchor the “À propos” narrative with textured visual storytelling. -->
                <div class="media-mosaic">
                    <?php foreach ($aboutGallery as $media): ?>
                        <figure class="reveal <?= htmlspecialchars($media['class'], ENT_QUOTES, 'UTF-8'); ?>">
                            <img src="<?= htmlspecialchars($media['src'], ENT_QUOTES, 'UTF-8'); ?>" srcset="<?= htmlspecialchars($media['src'], ENT_QUOTES, 'UTF-8'); ?> 900w" sizes="(max-width: 740px) 48vw, (max-width: 980px) 34vw, 320px" loading="lazy" decoding="async" alt="<?= htmlspecialchars($media['alt'], ENT_QUOTES, 'UTF-8'); ?>">
                            <figcaption><?= htmlspecialchars($media['alt'], ENT_QUOTES, 'UTF-8'); ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="actions" class="soft">
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">Nos actions</span>
                    <h2>Créer. Transmettre. Transformer.</h2>
                    <p>Chez Patrie Art, chaque initiative répond à une intuition ou une urgence culturelle : faire circuler les idées, les pratiques et les émotions.</p>
                </header>
                <div class="grid-3">
                    <?php foreach ($services as $service): ?>
                        <article class="card reveal">
                            <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <ul class="list-rich">
                                <li>Accompagnement personnalisé selon votre profil (participant, parent, partenaire).</li>
                                <li>Informations pratiques claires : objectifs, format, bénéficiaires, modalités.</li>
                                <li>Parcours orienté action avec CTA visibles à chaque étape.</li>
                            </ul>
                            <p style="margin-top:.85rem;"><a class="btn-secondary" href="<?= htmlspecialchars($service['cta']['href'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($service['cta']['label'], ENT_QUOTES, 'UTF-8'); ?></a></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="projets">
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">Projets phares</span>
                    <h2>Des expériences artistiques qui traversent les frontières.</h2>
                </header>
                <div class="action-grid">
                    <article class="action-panel reveal">
                        <img src="images/NDP9.jpg" alt="Scène de la Nuit du Patrimoine à Douala">
                        <div class="content">
                            <h3>La Nuit du Patrimoine</h3>
                            <p>Un format culturel immersif qui réunit spectacles, conférences et dialogue citoyen pour reconnecter le public à son identité culturelle.</p>
                        </div>
                    </article>
                    <article class="action-panel reveal">
                        <img src="images/Ateliers.jpg" alt="Atelier culturel en milieu scolaire">
                        <div class="content">
                            <h3>Promotion culturelle en milieu scolaire</h3>
                            <p>Des ateliers hebdomadaires pour apprendre danses traditionnelles, langues locales et histoire culturelle dans les écoles de Douala.</p>
                        </div>
                    </article>
                </div>
                <div class="cta-band" aria-label="Appel à l’action projets">
                    <p><strong>Objectif conversion :</strong> en moins de 3 clics, un visiteur peut découvrir un projet, manifester son intérêt et entrer en contact avec l’équipe.</p>
                    <a class="btn" href="#contact">Je veux collaborer</a>
                </div>
                <!-- Image placement: project rail as a curated gallery strip to guide scroll depth and project discovery. -->
                <div class="project-media-rail">
                    <?php foreach ($projectGallery as $projectMedia): ?>
                        <figure class="reveal">
                            <img src="<?= htmlspecialchars($projectMedia['src'], ENT_QUOTES, 'UTF-8'); ?>" srcset="<?= htmlspecialchars($projectMedia['src'], ENT_QUOTES, 'UTF-8'); ?> 1200w" sizes="(max-width: 740px) 92vw, (max-width: 980px) 48vw, 23vw" loading="lazy" decoding="async" alt="<?= htmlspecialchars($projectMedia['alt'], ENT_QUOTES, 'UTF-8'); ?>">
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">Réassurance</span>
                    <h2>Programmes structurants, résultats et trajectoire de Patrie Art.</h2>
                    <p>Cette section consolide la compréhension pour les partenaires, donateurs et participants qui souhaitent une vision complète avant décision.</p>
                </header>
                <div class="grid-3">
                    <?php foreach ($highlights as $highlight): ?>
                        <article class="card reveal">
                            <h3><?= htmlspecialchars($highlight['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?= htmlspecialchars($highlight['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <ul class="list-rich">
                                <li>Objectifs pédagogiques et culturels explicites.</li>
                                <li>Bénéficiaires identifiés et résultats observables.</li>
                                <li>Possibilité de collaboration institutionnelle.</li>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="impact" class="soft" aria-label="Section réassurance">
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">Réassurance</span>
                    <h2>Des preuves sociales fortes pour rassurer partenaires, parents et participants.</h2>
                    <p>Logos, chiffres clés et témoignages permettent de valider rapidement la crédibilité de Patrie Art et de passer à l’action.</p>
                </header>

                <div class="stats" aria-label="Compteurs d’impact">
                    <?php foreach ($impactStats as $stat): ?>
                        <article class="stat">
                            <strong data-target="<?= (int) $stat['value']; ?>" data-suffix="<?= htmlspecialchars($stat['suffix'], ENT_QUOTES, 'UTF-8'); ?>">0</strong>
                            <span><?= htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <p class="meta-note">Source : <?= htmlspecialchars($stat['source'], ENT_QUOTES, 'UTF-8'); ?> · MàJ : <?= htmlspecialchars($stat['updated_at'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="logos" aria-label="Partenaires institutionnels">
                    <?php foreach ($partners as $partner): ?>
                        <article class="logo-card" title="<?= htmlspecialchars($partner['name'], ENT_QUOTES, 'UTF-8'); ?>">
                            <img src="<?= htmlspecialchars($partner['logo'], ENT_QUOTES, 'UTF-8'); ?>" alt="Logo <?= htmlspecialchars($partner['name'], ENT_QUOTES, 'UTF-8'); ?>">
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="testimonials" style="margin-top:1rem;">
                    <?php foreach ($testimonials as $testimonial): ?>
                        <blockquote class="reveal">
                            “<?= htmlspecialchars($testimonial['quote'], ENT_QUOTES, 'UTF-8'); ?>”
                            <cite><?= htmlspecialchars($testimonial['author'], ENT_QUOTES, 'UTF-8'); ?></cite>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="histoire">
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">Notre histoire</span>
                    <h2>Une timeline vivante : 2011 → aujourd’hui.</h2>
                    <p>Enrichir la page avec une chronologie lisible rassure les décideurs et aide à positionner Patrie Art comme acteur culturel durable.</p>
                </header>
                <div class="timeline-grid">
                    <?php foreach ($timeline as $item): ?>
                        <article class="timeline-item reveal">
                            <strong><?= htmlspecialchars($item['year'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            <p><?= htmlspecialchars($item['event'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="participer">
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">Participer</span>
                    <h2>Et si vous faisiez partie de l’histoire ?</h2>
                    <p>Que vous soyez artiste, partenaire, bénévole ou passionné, chaque présence contribue à faire vivre des projets porteurs de sens.</p>
                </header>
                <div class="grid-3">
                    <article class="card reveal">
                        <h3>Je participe</h3>
                        <p>Inscription à un atelier, un événement ou une formation culturelle.</p>
                        <p style="margin-top:.9rem;"><a class="btn" href="#contact">M’inscrire</a></p>
                    </article>
                    <article class="card reveal">
                        <h3>Je soutiens</h3>
                        <p>Don financier ou matériel pour les programmes éducatifs et sociaux.</p>
                        <p style="margin-top:.9rem;"><a class="btn" href="mailto:associationpatrieart@gmail.com?subject=Je%20souhaite%20faire%20un%20don">Faire un don</a></p>
                    </article>
                    <article class="card reveal">
                        <h3>Je deviens partenaire</h3>
                        <p>Collaboration institutionnelle, sponsoring, co-construction de projet.</p>
                        <p style="margin-top:.9rem;"><a class="btn" href="mailto:associationpatrieart@gmail.com?subject=Partenariat%20Patrie%20Art">Devenir partenaire</a></p>
                    </article>
                </div>
            </div>
        </section>

        <section id="actualites" class="news-immersive">
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">Actualités</span>
                    <h2>Au rythme des territoires et des imaginaires.</h2>
                    <p>Parce que la création est vivante, elle évolue et se réinvente constamment. Retrouvez ici les dernières explorations de Patrie Art.</p>
                </header>
                <article class="featured-story card reveal">
                    <p class="summary">Résumé</p>
                    <h3><?= htmlspecialchars($featuredStory['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><strong><?= htmlspecialchars($featuredStory['summary'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                    <p><?= htmlspecialchars($featuredStory['paragraph'], ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
                <div class="news-grid">
                    <?php foreach ($newsItems as $news): ?>
                        <article class="card news-card reveal">
                            <time datetime="<?= htmlspecialchars($news['date'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars(date('d/m/Y', strtotime($news['date'])), ENT_QUOTES, 'UTF-8'); ?></time>
                            <h3 style="margin-top:.5rem;"><?= htmlspecialchars($news['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?= htmlspecialchars($news['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <p style="margin-top:.85rem;">
                                <a class="btn-secondary" href="<?= htmlspecialchars($news['link'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?= htmlspecialchars($news['label'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="contact" class="soft">
            <div class="container contact-grid">
                <article class="card reveal">
                    <span class="eyebrow">Contact direct</span>
                    <h2>Discutons de votre besoin.</h2>
                    <p>Notre équipe répond aux demandes liées aux inscriptions, interventions scolaires, partenariats et soutien financier.</p>
                    <ul class="contact-list">
                        <li><strong>Email :</strong> associationpatrieart@gmail.com</li>
                        <li><strong>Téléphone :</strong> +237 693 06 08 66 / +33 6 95 57 50 56</li>
                        <li><strong>Localisation :</strong> Douala, Cameroun</li>
                    </ul>
                </article>

                <article class="card reveal">
                    <span class="eyebrow">Formulaire</span>
                    <h2>Laissez-nous un message.</h2>
                    <?php if ($contactSuccess): ?>
                        <p class="alert alert-success" role="status">Merci, votre message a été envoyé. Nous revenons vers vous rapidement.</p>
                    <?php endif; ?>
                    <?php if ($contactError): ?>
                        <p class="alert alert-error" role="alert">Une erreur est survenue pendant l’envoi. Merci de réessayer ou d’écrire directement à associationpatrieart@gmail.com.</p>
                    <?php endif; ?>
                    <form action="send-mail.php" method="post">
                        <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">
                        <label for="nom">Nom</label>
                        <input id="nom" name="nom" type="text" required>

                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required>

                        <label for="sujet">Sujet</label>
                        <input id="sujet" name="sujet" type="text" required>

                        <label for="message">Message</label>
                        <textarea id="message" name="message" required></textarea>

                        <button class="btn" type="submit">Envoyer la demande</button>
                    </form>
                </article>
            </div>
        </section>

        <section>
            <div class="container">
                <header class="section-intro reveal">
                    <span class="eyebrow">FAQ</span>
                    <h2>Réponses rapides avant de passer à l’action.</h2>
                    <p>Une FAQ réduit la friction cognitive, augmente la confiance et améliore le taux de conversion des profils hésitants.</p>
                </header>
                <div class="faq-grid">
                    <?php foreach ($faqItems as $faq): ?>
                        <details>
                            <summary><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8'); ?></summary>
                            <p><?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>© <?= $year; ?> Patrie Art · Faire vivre l’âme culturelle du Cameroun à travers la danse.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('[data-target]');
            const revealElements = document.querySelectorAll('.reveal, .line-reveal');
            const parallaxSections = document.querySelectorAll('[data-parallax]');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const animateCounter = (element) => {
                const target = Number(element.dataset.target || 0);
                const suffix = element.dataset.suffix || '';
                const duration = 1200;
                const start = performance.now();

                const step = (now) => {
                    const progress = Math.min((now - start) / duration, 1);
                    const value = Math.floor(target * progress).toLocaleString('fr-FR');
                    element.textContent = value + suffix;
                    if (progress < 1) requestAnimationFrame(step);
                };

                requestAnimationFrame(step);
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting && !entry.target.dataset.done) {
                        entry.target.dataset.done = '1';
                        animateCounter(entry.target);
                    }
                });
            }, {
                threshold: 0.45
            });

            counters.forEach((counter) => observer.observe(counter));

            // Animation trigger: each block reveals when entering viewport to maintain fluid progressive storytelling.
            if (reduceMotion) {
                revealElements.forEach((element) => element.classList.add('visible'));
            } else {
                const revealObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.18
                });

                revealElements.forEach((element) => revealObserver.observe(element));
            }

            // Parallax handling: lightweight background offset, skipped on reduced-motion devices.
            const updateParallax = () => {
                if (reduceMotion) return;
                parallaxSections.forEach((section) => {
                    const rect = section.getBoundingClientRect();
                    const offset = rect.top * -0.12;
                    section.style.backgroundPosition = `center calc(50% + ${offset}px)`;
                });
            };

            window.addEventListener('scroll', updateParallax, {
                passive: true
            });
            updateParallax();
        });
    </script>
</body>

</html>
