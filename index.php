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
        <section class="hero" aria-label="Section de présentation">
            <div class="container hero-grid">
                <article>
                    <span class="eyebrow">Depuis 2011 · Douala, Cameroun</span>
                    <h1>Faire vivre l’âme culturelle du Cameroun à travers la danse.</h1>
                    <p>Patrie Art forme, inspire et connecte les jeunes et les communautés à leur identité culturelle à travers des festivals, des ateliers et des projets sociaux à Douala et au Cameroun.</p>
                    <div class="hero-ctas">
                        <a class="btn" href="#actions">Découvrir nos actions</a>
                        <a class="btn-secondary" href="#participer">Participer ou soutenir</a>
                    </div>
                </article>
                <aside class="hero-card" aria-label="Résumé de conversion">
                    <h2>Pourquoi agir maintenant ?</h2>
                    <p>Chaque contribution finance des ateliers culturels, la transmission des langues locales et des programmes éducatifs qui renforcent l’estime de soi des jeunes.</p>
                    <div class="hero-ctas" style="margin-top:.9rem;">
                        <a class="btn" href="#contact">Parler à l’équipe</a>
                        <a class="btn-secondary" href="#impact">Voir les preuves d’impact</a>
                    </div>
                </aside>
            </div>
        </section>

        <section id="a-propos">
            <div class="container">
                <header class="section-intro">
                    <span class="eyebrow">À propos</span>
                    <h2>Une association culturelle camerounaise qui transforme la culture en levier éducatif.</h2>
                    <p>Patrie Art valorise le patrimoine artistique et linguistique camerounais, tout en construisant des ponts entre écoles, communautés, institutions et partenaires de coopération culturelle.</p>
                </header>
                <div class="grid-3">
                    <article class="card">
                        <h3>Mission</h3>
                        <p>Préserver et transmettre l’identité culturelle camerounaise via la danse, l’éducation et des expériences immersives.</p>
                    </article>
                    <article class="card">
                        <h3>Vision</h3>
                        <p>Former une jeunesse fière de ses racines et ouverte au monde grâce à des projets culturels structurés et durables.</p>
                    </article>
                    <article class="card">
                        <h3>Valeurs</h3>
                        <p>Intégrité, professionnalisme, inclusion, transmission intergénérationnelle et impact social concret.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="actions" class="soft">
            <div class="container">
                <header class="section-intro">
                    <span class="eyebrow">Nos actions</span>
                    <h2>Des parcours simples pour participants, parents et partenaires.</h2>
                    <p>Nos services sont pensés pour convertir rapidement l’intention en action : découvrir, participer, soutenir.</p>
                </header>
                <div class="grid-3">
                    <?php foreach ($services as $service): ?>
                        <article class="card">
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
                <header class="section-intro">
                    <span class="eyebrow">Projets phares</span>
                    <h2>Des initiatives qui conjuguent patrimoine, jeunesse et cohésion sociale.</h2>
                </header>
                <div class="action-grid">
                    <article class="action-panel">
                        <img src="images/NDP9.jpg" alt="Scène de la Nuit du Patrimoine à Douala">
                        <div class="content">
                            <h3>La Nuit du Patrimoine</h3>
                            <p>Un format culturel immersif qui réunit spectacles, conférences et dialogue citoyen pour reconnecter le public à son identité culturelle.</p>
                        </div>
                    </article>
                    <article class="action-panel">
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
            </div>
        </section>

        <section>
            <div class="container">
                <header class="section-intro">
                    <span class="eyebrow">Contenu enrichi</span>
                    <h2>Programmes structurants, résultats et trajectoire de Patrie Art.</h2>
                    <p>Cette section consolide la compréhension pour les partenaires, donateurs et participants qui souhaitent une vision complète avant décision.</p>
                </header>
                <div class="grid-3">
                    <?php foreach ($highlights as $highlight): ?>
                        <article class="card">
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
                <header class="section-intro">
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
                        <blockquote>
                            “<?= htmlspecialchars($testimonial['quote'], ENT_QUOTES, 'UTF-8'); ?>”
                            <cite><?= htmlspecialchars($testimonial['author'], ENT_QUOTES, 'UTF-8'); ?></cite>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <header class="section-intro">
                    <span class="eyebrow">Parcours & crédibilité</span>
                    <h2>Une évolution continue appuyée par des actions concrètes.</h2>
                    <p>Enrichir la page avec une chronologie lisible rassure les décideurs et aide à positionner Patrie Art comme acteur culturel durable.</p>
                </header>
                <div class="timeline-grid">
                    <?php foreach ($timeline as $item): ?>
                        <article class="timeline-item">
                            <strong><?= htmlspecialchars($item['year'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            <p><?= htmlspecialchars($item['event'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="participer">
            <div class="container">
                <header class="section-intro">
                    <span class="eyebrow">Participer</span>
                    <h2>Choisissez votre façon de contribuer à l’impact Patrie Art.</h2>
                </header>
                <div class="grid-3">
                    <article class="card">
                        <h3>Je participe</h3>
                        <p>Inscription à un atelier, un événement ou une formation culturelle.</p>
                        <p style="margin-top:.9rem;"><a class="btn" href="#contact">M’inscrire</a></p>
                    </article>
                    <article class="card">
                        <h3>Je soutiens</h3>
                        <p>Don financier ou matériel pour les programmes éducatifs et sociaux.</p>
                        <p style="margin-top:.9rem;"><a class="btn" href="mailto:associationpatrieart@gmail.com?subject=Je%20souhaite%20faire%20un%20don">Faire un don</a></p>
                    </article>
                    <article class="card">
                        <h3>Je deviens partenaire</h3>
                        <p>Collaboration institutionnelle, sponsoring, co-construction de projet.</p>
                        <p style="margin-top:.9rem;"><a class="btn" href="mailto:associationpatrieart@gmail.com?subject=Partenariat%20Patrie%20Art">Devenir partenaire</a></p>
                    </article>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <header class="section-intro">
                    <span class="eyebrow">Actualités</span>
                    <h2>Les dernières informations de Patrie Art.</h2>
                    <p>Ce bloc dynamique donne de la fraîcheur au site et renforce la preuve d’activité continue auprès des visiteurs.</p>
                </header>
                <div class="news-grid">
                    <?php foreach ($newsItems as $news): ?>
                        <article class="card news-card">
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
                <article class="card">
                    <span class="eyebrow">Contact direct</span>
                    <h2>Discutons de votre besoin.</h2>
                    <p>Notre équipe répond aux demandes liées aux inscriptions, interventions scolaires, partenariats et soutien financier.</p>
                    <ul class="contact-list">
                        <li><strong>Email :</strong> associationpatrieart@gmail.com</li>
                        <li><strong>Téléphone :</strong> +237 693 06 08 66 / +33 6 95 57 50 56</li>
                        <li><strong>Localisation :</strong> Douala, Cameroun</li>
                    </ul>
                </article>

                <article class="card">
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
                <header class="section-intro">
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
        });
    </script>
</body>

</html>
