<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrie Art | Patrimoine culturel camerounais, danse & transmission</title>
    <meta name="description" content="Depuis 2011, Patrie Art valorise le patrimoine culturel camerounais à travers la danse, la médiation culturelle, l'éducation artistique et la coopération Cameroun-France-Allemagne.">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

    <style>
        :root {
            --white: #ffffff;
            --cream: #f9f7f2;
            --ink: #1c1f24;
            --muted: #5f6775;
            --green: #0e8b56;
            --red: #c6283e;
            --gold: #d6af44;
            --line: #e8e6df;
            --shadow: 0 12px 40px rgba(24, 40, 30, .08);
            --radius: 18px;
            --container: min(1200px, 92vw);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--ink);
            background: var(--white);
            line-height: 1.65;
        }

        .container {
            width: var(--container);
            margin: 0 auto;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Playfair Display', Georgia, serif;
            line-height: 1.15;
            letter-spacing: .01em;
        }

        .kicker {
            text-transform: uppercase;
            letter-spacing: .18em;
            font-size: .78rem;
            font-weight: 700;
            color: var(--green);
        }

        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
        }

        .nav {
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .7rem;
            text-decoration: none;
            color: var(--ink);
        }

        .brand img {
            width: 54px;
            height: 54px;
            object-fit: contain;
        }

        .brand strong {
            font-size: 1.28rem;
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-size: .75rem;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .menu {
            display: flex;
            align-items: center;
            list-style: none;
            gap: 1rem;
            font-size: .95rem;
        }

        .menu a {
            text-decoration: none;
            color: #445063;
            font-weight: 500;
            transition: .2s ease;
        }

        .menu a:hover {
            color: var(--green);
        }

        .btn,
        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .8rem 1.35rem;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid transparent;
            transition: .2s ease;
        }

        .btn {
            background: linear-gradient(135deg, var(--green), #0b6c44);
            color: var(--white);
            box-shadow: 0 10px 26px rgba(14, 139, 86, .24);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-outline {
            border-color: var(--line);
            color: var(--ink);
            background: var(--white);
        }

        .btn-outline:hover {
            border-color: var(--green);
            color: var(--green);
        }

        section {
            padding: 5.7rem 0;
        }

        .hero {
            min-height: 100vh;
            padding-top: 6.8rem;
            position: relative;
            display: grid;
            align-items: center;
            background: linear-gradient(90deg, rgba(255, 255, 255, .93), rgba(255, 255, 255, .72)), url('images/patrie-art-3.jpg') center/cover no-repeat;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 1.2rem;
            align-items: center;
        }

        .hero h1 {
            font-size: clamp(2.2rem, 6vw, 4.6rem);
            margin: .8rem 0 1rem;
            max-width: 14ch;
        }

        .hero p {
            color: #384253;
            max-width: 57ch;
            font-size: 1.05rem;
        }

        .hero-ctas {
            display: flex;
            flex-wrap: wrap;
            gap: .7rem;
            margin-top: 1.3rem;
        }

        .hero-media {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .hero-media video {
            display: block;
            width: 100%;
            height: 430px;
            object-fit: cover;
        }

        .hero-note {
            padding: 1rem 1.1rem;
            font-size: .93rem;
            color: var(--muted);
            border-top: 1px solid var(--line);
            background: var(--cream);
        }

        .section-head {
            max-width: 780px;
            margin-bottom: 2.2rem;
            display: grid;
            gap: .7rem;
        }

        .section-head h2 {
            font-size: clamp(1.9rem, 4.7vw, 3rem);
        }

        .section-head p {
            color: var(--muted);
        }

        .soft {
            background: var(--cream);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .values {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .value-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 1.4rem;
            box-shadow: var(--shadow);
        }

        .value-card h3 {
            font-size: 1.5rem;
            margin-bottom: .45rem;
        }

        .value-card p {
            color: var(--muted);
        }

        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .panel {
            border-radius: var(--radius);
            border: 1px solid var(--line);
            background: #fff;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .panel img {
            width: 100%;
            height: 100%;
            min-height: 280px;
            object-fit: cover;
            display: block;
        }

        .panel-content {
            padding: 1.4rem;
        }

        .timeline {
            list-style: none;
            display: grid;
            gap: .6rem;
            margin-top: .8rem;
        }

        .timeline li {
            border-left: 3px solid rgba(14, 139, 86, .35);
            padding-left: .75rem;
            color: #485466;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .stat {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            text-align: center;
            padding: 1.3rem;
            box-shadow: var(--shadow);
        }

        .stat strong {
            display: block;
            font-size: 2rem;
            color: var(--green);
            line-height: 1;
            margin-bottom: .35rem;
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .project-card {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .project-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            display: block;
        }

        .project-card .body {
            padding: 1.3rem;
        }

        .project-card h3 {
            font-size: 1.55rem;
            margin: .4rem 0 .65rem;
        }

        .project-card p,
        .project-card li {
            color: #4d5767;
            font-size: .95rem;
        }

        .project-card ul {
            margin: .65rem 0 0 1rem;
            display: grid;
            gap: .35rem;
        }

        .projects-highlight {
            margin-top: 1rem;
            border: 1px solid rgba(214, 175, 68, .35);
            border-radius: var(--radius);
            background: linear-gradient(120deg, #fffdf6, #fff);
            padding: 1rem;
        }

        .route {
            margin-top: .8rem;
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .route span {
            background: #f2f5f7;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: .45rem .8rem;
            font-size: .88rem;
        }

        .editions {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: .65rem;
            margin-top: 1rem;
        }

        .edition {
            text-align: center;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: .8rem .4rem;
            background: #fff;
        }

        .edition strong {
            color: var(--red);
        }

        .gallery {
            columns: 3 220px;
            column-gap: 1rem;
        }

        .gallery button {
            width: 100%;
            margin: 0 0 1rem;
            border: 0;
            background: transparent;
            cursor: zoom-in;
            break-inside: avoid;
            border-radius: 12px;
            overflow: hidden;
        }

        .gallery img {
            width: 100%;
            display: block;
            transition: transform .35s ease;
        }

        .gallery button:hover img {
            transform: scale(1.04);
        }

        .testimonials {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        blockquote {
            border: 1px solid var(--line);
            background: #fff;
            border-radius: var(--radius);
            padding: 1.2rem;
            box-shadow: var(--shadow);
            color: #4a5668;
        }

        blockquote cite {
            display: block;
            margin-top: .8rem;
            font-style: normal;
            color: var(--green);
            font-weight: 600;
        }

        .timeline-years {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: .8rem;
        }

        .year {
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
            padding: .9rem;
            box-shadow: var(--shadow);
        }

        .year strong {
            color: var(--green);
            font-size: 1.2rem;
        }

        .cta {
            border-radius: var(--radius);
            padding: 2rem;
            background: linear-gradient(125deg, #f0f8f4, #fff);
            border: 1px solid #d9efe5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 1rem;
        }

        .contact-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 1.3rem;
            box-shadow: var(--shadow);
        }

        .contact-list {
            list-style: none;
            display: grid;
            gap: .7rem;
            margin-top: .7rem;
            color: #4f5867;
        }

        form {
            display: grid;
            gap: .75rem;
        }
    </style>
</head>

        input,
        textarea {
            width: 100%;
            border: 1px solid #dce2e8;
            border-radius: 10px;
            padding: .85rem .9rem;
            font: inherit;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .lightbox {
            position: fixed;
            inset: 0;
            display: grid;
            place-items: center;
            background: rgba(24, 31, 36, .9);
            opacity: 0;
            pointer-events: none;
            transition: .2s ease;
            z-index: 200;
        }

        .lightbox.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .lightbox img {
            max-width: 92vw;
            max-height: 84vh;
            border-radius: 14px;
        }

        .lightbox button {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: transparent;
            border: 0;
            color: #fff;
            font-size: 1.7rem;
            cursor: pointer;
        }

        footer {
            border-top: 1px solid var(--line);
            padding: 2rem 0 3rem;
            color: #6a7380;
            text-align: center;
            font-size: .93rem;
            background: #fff;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
        }

        @media (max-width: 1024px) {
            .menu {
                display: none;
            }

            .hero-grid,
            .story-grid,
            .stats,
            .project-grid,
            .contact-grid,
            .testimonials,
            .timeline-years {
                grid-template-columns: 1fr 1fr;
            }

            .editions {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 760px) {

            .hero-grid,
            .story-grid,
            .stats,
            .project-grid,
            .contact-grid,
            .testimonials,
            .timeline-years,
            .values {
                grid-template-columns: 1fr;
            }

            .hero-media video {
                height: 320px;
            }

            .editions {
                grid-template-columns: repeat(2, 1fr);
            }

            section {
                padding: 4.6rem 0;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <nav class="nav container">
            <a href="#top" class="brand">
                <img src="images/patrieart_logo.png" alt="Logo Patrie Art">
                <span><strong>Patrie Art</strong><small>Association culturelle</small></span>
            </a>
            <ul class="menu">
                <li><a href="#mission">Mission</a></li>
                <li><a href="#projets">Projets phares</a></li>
                <li><a href="#impact">Impact</a></li>
                <li><a href="#parcours">Parcours</a></li>
                <li><a href="#galerie">Galerie</a></li>
                <li><a href="#contact" class="btn">Participer</a></li>
            </ul>
        </nav>
    </header>

    <main id="top">
        <section class="hero">
            <div class="container hero-grid">
                <div class="reveal">
                    <p class="kicker">Depuis 2011 · Patrimoine vivant</p>
                    <h1>Construire l'identité culturelle camerounaise par la danse et la transmission.</h1>
                    <p>Patrie Art est une association culturelle engagée qui valorise les savoir-faire artistiques camerounais, sensibilise les jeunes à leurs racines et crée des passerelles concrètes entre l'Afrique et l'Europe à travers des projets éducatifs, citoyens et internationaux.</p>
                    <div class="hero-ctas">
                        <a class="btn" href="#projets">Découvrir les projets</a>
                        <a class="btn-outline" href="#contact">Faire un don / Rejoindre</a>
                    </div>
                </div>
                <aside class="hero-media reveal">
                    <video autoplay muted loop playsinline>
                        <source src="videos/background_dance1.mp4" type="video/mp4">
                    </video>
                    <p class="hero-note">Une médiation culturelle incarnée : spectacles patrimoniaux, conférences-débats, ateliers scolaires et création contemporaine.</p>
                </aside>
            </div>
        </section>

        <section id="mission" class="soft">
            <div class="container">
                <header class="section-head reveal">
                    <p class="kicker">Mission, vision, différence</p>
                    <h2>Un projet culturel structuré pour transmettre, relier et transformer.</h2>
                    <p>Nous portons une approche complète de la culture : création artistique, pédagogie, mémoire collective et coopération internationale. Notre objectif est de faire de la culture un levier de cohésion sociale, d'éducation et de rayonnement.</p>
                </header>

                <div class="values">
                    <article class="value-card reveal">
                        <h3>Valoriser le patrimoine</h3>
                        <p>Nous documentons, mettons en scène et diffusons les danses, récits et pratiques culturelles camerounaises avec exigence artistique et sens historique.</p>
                    </article>
                    <article class="value-card reveal">
                        <h3>Sensibiliser la jeunesse</h3>
                        <p>Nos ateliers de danse, de percussion, de langue et d'histoire des peuples camerounais reconnectent les jeunes à leur héritage culturel.</p>
                    </article>
                    <article class="value-card reveal">
                        <h3>Bâtir des ponts Afrique–Europe</h3>
                        <p>Nous créons des collaborations entre le Cameroun, la France et l'Allemagne pour inventer des imaginaires communs et des projets pérennes.</p>
                    </article>
                </div>
            </div>
        </section>

        <section>
            <div class="container story-grid">
                <article class="panel reveal">
                    <img src="images/patrieart0.jpg" alt="Association Patrie Art en action">
                    <div class="panel-content">
                        <p class="kicker">Qui sommes-nous ?</p>
                        <h3>Une association culturelle camerounaise engagée depuis 2011.</h3>
                        <p>Patrie Art agit comme un espace de mémoire et d'innovation culturelle. Nous réunissons artistes, enseignants, institutions et citoyens pour faire vivre les traditions, encourager la création contemporaine et promouvoir un dialogue culturel inclusif.</p>
                    </div>
                </article>
                <article class="panel reveal">
                    <img src="images/conference.jpg" alt="Conférence culturelle Patrie Art">
                    <div class="panel-content">
                        <p class="kicker">Notre méthode</p>
                        <h3>Créer des expériences culturelles qui laissent une empreinte.</h3>
                        <ul class="timeline">
                            <li>Programmation artistique immersive : spectacles, performances et expositions.</li>
                            <li>Médiation culturelle en milieu scolaire : transmission des savoirs et pratiques.</li>
                            <li>Concertation citoyenne : conférences, débats et rencontres intergénérationnelles.</li>
                            <li>Coopérations internationales : coproductions et mobilité des artistes.</li>
                        </ul>
                    </div>
                </article>
            </div>
        </section>

        <section id="impact" class="soft">
            <div class="container">
                <header class="section-head reveal">
                    <p class="kicker">Impact</p>
                    <h2>Des résultats concrets au service du patrimoine et de la jeunesse.</h2>
                    <p>Au fil des éditions et des projets, Patrie Art mobilise des milliers de participants et renforce la place de la culture dans l'éducation, le dialogue social et la coopération internationale.</p>
                </header>
                <div class="stats">
                    <article class="stat reveal"><strong data-target="15">0</strong><span>années d'engagement</span></article>
                    <article class="stat reveal"><strong data-target="20000">0</strong><span>participants mobilisés (NDP Acte 9)</span></article>
                    <article class="stat reveal"><strong data-target="120">0</strong><span>actions culturelles & éducatives</span></article>
                    <article class="stat reveal"><strong data-target="3">0</strong><span>pays reliés dans le projet Bâtir le Commun</span></article>
                </div>
            </div>
        </section>

        <section id="projets">
            <div class="container">
                <header class="section-head reveal">
                    <p class="kicker">Projets phares</p>
                    <h2>Des projets pensés comme des récits culturels à fort impact.</h2>
                    <p>Chaque projet associe excellence artistique, transmission des savoirs et engagement citoyen. Les deux piliers stratégiques de l'association sont mis en avant ci-dessous.</p>
                </header>

                <div class="project-grid">
                    <article class="project-card reveal">
                        <img src="images/Nuit_du_patrimoine_8.webp" alt="La Nuit du Patrimoine">
                        <div class="body">
                            <p class="kicker">Projet phare 1</p>
                            <h3>La Nuit du Patrimoine</h3>
                            <p>Événement emblématique de Patrie Art, ce programme réunit spectacles de danses patrimoniales, expositions, conférences-débats et rencontres citoyennes autour des enjeux contemporains de la culture.</p>
                            <ul>
                                <li><strong>Format :</strong> éditions régulières, en soirée immersive.</li>
                                <li><strong>Promesse :</strong> relier tradition et modernité sans folklorisation.</li>
                                <li><strong>Objectif :</strong> sensibiliser le grand public et structurer un réseau culturel local et international.</li>
                            </ul>
                            <div class="editions">
                                <div class="edition"><strong>NDP 5</strong><br>mémoire</div>
                                <div class="edition"><strong>NDP 6</strong><br>transmission</div>
                                <div class="edition"><strong>NDP 7</strong><br>création</div>
                                <div class="edition"><strong>NDP 8</strong><br>dialogue</div>
                                <div class="edition"><strong>NDP 9</strong><br>rayonnement</div>
                            </div>
                        </div>
                    </article>

                    <article class="project-card reveal">
                        <img src="images/Bâtir le Commun.jpg" alt="Bâtir le Commun">
                        <div class="body">
                            <p class="kicker">Projet phare 2</p>
                            <h3>Bâtir le Commun</h3>
                            <p>Un programme de coopération culturelle et artistique qui reconnecte le Cameroun, la France et l'Allemagne. Il vise à construire des imaginaires communs à travers l'art, l'éducation et le dialogue interculturel.</p>
                            <ul>
                                <li><strong>Pôle éducation :</strong> ateliers de médiation culturelle en milieu scolaire.</li>
                                <li><strong>Pôle artistique :</strong> création, résidences et circulation des œuvres.</li>
                                <li><strong>Pôle citoyen :</strong> conférences et initiatives pour la paix et le vivre-ensemble.</li>
                            </ul>
                            <div class="route" aria-label="Trajectoire internationale">
                                <span>🇨🇲 Cameroun</span><span>→</span><span>🇫🇷 France</span><span>→</span><span>🇩🇪 Allemagne</span>
                            </div>
                        </div>
                    </article>
                </div>

                <aside class="projects-highlight reveal">
                    <h3>Autres programmes structurants</h3>
                    <p><strong>Notre Culture à l'École</strong>, <strong>Sessions de Danse</strong>, <strong>Retour aux Sources</strong> et actions sociales (rentrée scolaire, accompagnement jeunesse) complètent l'écosystème d'impact de Patrie Art.</p>
                </aside>
            </div>
        </section>

        <section id="parcours" class="soft">
            <div class="container">
                <header class="section-head reveal">
                    <p class="kicker">Notre parcours</p>
                    <h2>Une trajectoire continue de 2011 à aujourd'hui.</h2>
                </header>
                <div class="timeline-years">
                    <article class="year reveal"><strong>2011</strong>
                        <p>Création de l'association avec la mission de valoriser le patrimoine culturel camerounais.</p>
                    </article>
                    <article class="year reveal"><strong>2017</strong>
                        <p>Reconnaissance comme meilleur projet culturel dans l'entrepreneuriat jeune.</p>
                    </article>
                    <article class="year reveal"><strong>2020</strong>
                        <p>Renforcement des programmes de transmission culturelle auprès des jeunes.</p>
                    </article>
                    <article class="year reveal"><strong>2021</strong>
                        <p>Montée en puissance des éditions de La Nuit du Patrimoine.</p>
                    </article>
                    <article class="year reveal"><strong>2024–2025</strong>
                        <p>Lancement de Bâtir le Commun : coopération Cameroun–France–Allemagne.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="galerie">
            <div class="container">
                <header class="section-head reveal">
                    <p class="kicker">Galerie immersive</p>
                    <h2>Danse, transmission, médiation : l'expérience en images.</h2>
                </header>
                <div class="gallery">
                    <button class="reveal"><img src="images/dance-festival-1.jpg" alt="Danse patrimoniale en groupe"></button>
                    <button class="reveal"><img src="images/Patrimoine.jpg" alt="Scène de patrimoine culturel"></button>
                    <button class="reveal"><img src="images/Sessions de dance.jpg" alt="Session de danse avec la jeunesse"></button>
                    <button class="reveal"><img src="images/Ateliers.jpg" alt="Ateliers culturels"></button>
                    <button class="reveal"><img src="images/Echange.jpg" alt="Échange artistique interculturel"></button>
                    <button class="reveal"><img src="images/Bilan.jpg" alt="Restitution et bilan culturel"></button>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <header class="section-head reveal">
                    <p class="kicker">Témoignages</p>
                    <h2>Ce que nos actions changent sur le terrain.</h2>
                </header>
                <div class="testimonials">
                    <blockquote class="reveal">"Patrie Art a ravivé la fierté culturelle de nos élèves. Les ateliers ont un impact éducatif réel et durable."<cite>Marie Ndjeng · Enseignante</cite></blockquote>
                    <blockquote class="reveal">"La Nuit du Patrimoine est devenue un rendez-vous culturel incontournable : exigeant, vivant et profondément utile."<cite>Paul Mbarga · Acteur culturel</cite></blockquote>
                    <blockquote class="reveal">"Bâtir le Commun montre qu'une coopération Afrique–Europe peut être équilibrée, créative et tournée vers l'avenir."<cite>Sophie Eteme · Partenaire de projet</cite></blockquote>
                </div>
            </div>
        </section>

        <section id="contact" class="soft">
            <div class="container">
                <div class="cta reveal" style="margin-bottom:1rem;">
                    <div>
                        <p class="kicker">Passer à l'action</p>
                        <h3 style="font-size:2rem; margin-top:.25rem;">Rejoignez la mission Patrie Art.</h3>
                        <p style="max-width:56ch; color:#516070;">Faites un don, devenez partenaire, participez à un atelier ou soutenez nos programmes de transmission culturelle.</p>
                    </div>
                    <div class="hero-ctas">
                        <a class="btn" href="mailto:associationpatrieart@gmail.com?subject=Je%20souhaite%20faire%20un%20don">Faire un don</a>
                        <a class="btn-outline" href="mailto:associationpatrieart@gmail.com?subject=Je%20souhaite%20devenir%20partenaire">Devenir partenaire</a>
                    </div>
                </div>

                <div class="contact-grid">
                    <article class="contact-card reveal">
                        <p class="kicker">Contact direct</p>
                        <h3 style="font-size:1.8rem; margin:.35rem 0 .3rem;">Restons en contact</h3>
                        <p>Nous répondons aux demandes liées aux projets artistiques, aux partenariats institutionnels et aux interventions en milieu scolaire.</p>
                        <ul class="contact-list">
                            <li><strong>Email :</strong> associationpatrieart@gmail.com</li>
                            <li><strong>Téléphone :</strong> +237 693 06 08 66 / +33 6 95 57 50 56</li>
                            <li><strong>Zones d'intervention :</strong> Cameroun · France · Allemagne</li>
                        </ul>
                    </article>
                    <article class="contact-card reveal">
                        <p class="kicker">Écrire à l'équipe</p>
                        <form action="mailto:associationpatrieart@gmail.com" method="post" enctype="text/plain">
                            <input type="text" name="nom" placeholder="Votre nom" required>
                            <input type="email" name="email" placeholder="Votre email" required>
                            <input type="text" name="sujet" placeholder="Sujet (don, partenariat, atelier...)" required>
                            <textarea name="message" placeholder="Décrivez votre besoin..."></textarea>
                            <button class="btn" type="submit">Envoyer la demande</button>
                        </form>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <div class="lightbox" id="lightbox" aria-hidden="true">
        <button type="button" id="close-lightbox" aria-label="Fermer">✕</button>
        <img src="" alt="Aperçu galerie" id="lightbox-image">
    </div>

    <footer>
        <p>© <?php echo date('Y'); ?> Patrie Art — Association engagée pour la valorisation du patrimoine culturel camerounais.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('[data-target]');
            const count = (el) => {
                const target = Number(el.dataset.target || 0);
                const start = performance.now();
                const duration = 1300;
                const step = (t) => {
                    const p = Math.min((t - start) / duration, 1);
                    el.textContent = Math.floor(target * p).toLocaleString('fr-FR');
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            };

            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && entry.target.dataset.target && !entry.target.dataset.done) {
                        entry.target.dataset.done = '1';
                        count(entry.target);
                    }
                });
            }, {
                threshold: .5
            });
            counters.forEach(c => io.observe(c));

            const box = document.getElementById('lightbox');
            const image = document.getElementById('lightbox-image');
            const close = document.getElementById('close-lightbox');
            document.querySelectorAll('.gallery button').forEach(btn => {
                btn.addEventListener('click', () => {
                    const img = btn.querySelector('img');
                    image.src = img.src;
                    image.alt = img.alt;
                    box.classList.add('is-open');
                    box.setAttribute('aria-hidden', 'false');
                });
            });
            const closeLightbox = () => {
                box.classList.remove('is-open');
                box.setAttribute('aria-hidden', 'true');
            };
            close.addEventListener('click', closeLightbox);
            box.addEventListener('click', (e) => {
                if (e.target === box) closeLightbox();
            });

            if (window.gsap && window.ScrollTrigger) {
                gsap.registerPlugin(ScrollTrigger);
                gsap.utils.toArray('.reveal').forEach((el) => {
                    gsap.to(el, {
                        opacity: 1,
                        y: 0,
                        duration: .85,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top 86%'
                        }
                    });
                });
            } else {
                document.querySelectorAll('.reveal').forEach(el => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                });
            }
        });
    </script>
</body>

</html>
