<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrie Art — Construire l'identité culturelle camerounaise</title>
    <meta name="description" content="Patrie Art valorise depuis 2011 le patrimoine culturel camerounais à travers la danse, la transmission et la médiation culturelle entre l'Afrique et l'Europe.">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    <style>
        :root {
            --bg: #080604;
            --panel: #15100d;
            --panel-soft: #201913;
            --gold: #c69a55;
            --gold-soft: #e0bc80;
            --earth: #784b2a;
            --sand: #d8bc8e;
            --text: #f5efe4;
            --muted: #b7a88f;
            --radius: 1.1rem;
            --container: min(1180px, 92vw);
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
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at 10% 0%, #241a11, var(--bg) 48%);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            opacity: 0.1;
            background-image: linear-gradient(45deg, rgba(198, 154, 85, 0.2) 25%, transparent 25%), linear-gradient(-45deg, rgba(198, 154, 85, 0.2) 25%, transparent 25%);
            background-size: 22px 22px;
            mask: linear-gradient(to bottom, transparent, #000 10% 90%, transparent);
            z-index: 0;
        }

        .container {
            width: var(--container);
            margin: auto;
            position: relative;
            z-index: 2;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            letter-spacing: 0.02em;
            line-height: 1.05;
        }

        .site-header {
            position: fixed;
            inset: 0 0 auto 0;
            z-index: 30;
            backdrop-filter: blur(10px);
            background: rgba(8, 6, 4, 0.68);
            border-bottom: 1px solid rgba(198, 154, 85, 0.18);
        }

        .nav-wrap {
            width: var(--container);
            margin: 0 auto;
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            text-decoration: none;
            color: var(--text);
        }

        .brand img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            filter: drop-shadow(0 0 12px rgba(198, 154, 85, 0.25));
        }

        .brand strong {
            font-size: 1.35rem;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.1rem;
            align-items: center;
            font-size: 0.95rem;
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            transition: color .2s ease;
        }

        .nav-links a:hover,
        .nav-links a:focus-visible {
            color: var(--gold-soft);
        }

        .btn,
        .btn-ghost {
            border-radius: 999px;
            text-decoration: none;
            padding: 0.76rem 1.4rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }

        .btn {
            background: linear-gradient(130deg, var(--gold), #8e5f30);
            color: #140d08;
            box-shadow: 0 8px 35px rgba(198, 154, 85, .3);
        }

        .btn-ghost {
            border: 1px solid rgba(224, 188, 128, .45);
            color: var(--text);
        }

        main section {
            padding: 6.2rem 0;
        }

        .hero {
            position: relative;
            min-height: 100vh;
            display: grid;
            align-items: end;
            padding: 8rem 0 4rem;
        }

        .hero video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -3;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, rgba(8, 6, 4, .95), rgba(8, 6, 4, .4) 40%, rgba(8, 6, 4, .9));
            z-index: -2;
        }

        .hero-content {
            display: grid;
            gap: 1.1rem;
            max-width: 730px;
        }

        .kicker {
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--gold-soft);
            font-size: .77rem;
            font-weight: 600;
        }

        h1 {
            font-size: clamp(2.5rem, 8vw, 5.4rem);
        }

        .hero p {
            color: #e5dac8;
            max-width: 66ch;
            font-size: 1.04rem;
        }

        .hero-ctas {
            display: flex;
            gap: .8rem;
            flex-wrap: wrap;
            margin-top: .8rem;
        }

        .section-head {
            display: grid;
            gap: .7rem;
            margin-bottom: 2.2rem;
            max-width: 780px;
        }

        .section-head h2 {
            font-size: clamp(2rem, 5.2vw, 3.2rem);
        }

        .section-head p {
            color: var(--muted);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .card {
            background: linear-gradient(155deg, rgba(32, 25, 19, .9), rgba(21, 16, 13, .9));
            border: 1px solid rgba(198, 154, 85, .2);
            border-radius: var(--radius);
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card::after {
            content: "";
            position: absolute;
            inset: auto -30% -65% auto;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(198, 154, 85, .2), transparent 70%);
        }

        .card h3 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .stat {
            background: #0f0b08;
            border: 1px solid rgba(216, 188, 142, .24);
            border-radius: var(--radius);
            padding: 1.4rem;
            text-align: center;
        }

        .stat strong {
            font-size: 2.1rem;
            color: var(--gold-soft);
            display: block;
        }

        .project-showcase {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 1.2rem;
        }

        .panel {
            border-radius: var(--radius);
            overflow: hidden;
            border: 1px solid rgba(198, 154, 85, .2);
            background: var(--panel);
        }

        .panel img {
            width: 100%;
            height: 100%;
            min-height: 260px;
            object-fit: cover;
            display: block;
        }

        .panel-content {
            padding: 1.4rem;
        }

        .timeline {
            list-style: none;
            display: grid;
            gap: .65rem;
            margin-top: 0.7rem;
        }

        .timeline li {
            border-left: 2px solid rgba(224, 188, 128, .55);
            padding-left: .8rem;
            color: var(--muted);
        }

        .map-track {
            margin-top: 1rem;
            display: flex;
            gap: .6rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .map-track span {
            background: rgba(198, 154, 85, .14);
            border: 1px solid rgba(198, 154, 85, .35);
            padding: .48rem .9rem;
            border-radius: 999px;
            font-size: .9rem;
        }

        .testimonials {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        blockquote {
            border-left: 3px solid rgba(224, 188, 128, .6);
            background: rgba(21, 16, 13, .75);
            border-radius: .8rem;
            padding: 1.3rem;
            color: var(--muted);
        }

        blockquote cite {
            display: block;
            margin-top: .9rem;
            color: var(--sand);
            font-style: normal;
        }

        .gallery {
            columns: 3 220px;
            column-gap: 1rem;
        }

        .gallery button {
            border: 0;
            margin: 0 0 1rem;
            width: 100%;
            background: transparent;
            border-radius: .9rem;
            overflow: hidden;
            cursor: zoom-in;
            break-inside: avoid;
        }

        .gallery img {
            width: 100%;
            display: block;
            border-radius: .9rem;
            transition: transform .45s ease;
        }

        .gallery button:hover img {
            transform: scale(1.04);
        }

        .cta-band {
            background: linear-gradient(120deg, #21160f, #342114);
            border: 1px solid rgba(198, 154, 85, .23);
            border-radius: var(--radius);
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .lightbox {
            position: fixed;
            inset: 0;
            background: rgba(5, 3, 2, .92);
            display: grid;
            place-items: center;
            opacity: 0;
            pointer-events: none;
            transition: .2s ease;
            z-index: 99;
        }

        .lightbox.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .lightbox img {
            width: min(900px, 90vw);
            max-height: 82vh;
            object-fit: contain;
            border-radius: .8rem;
            border: 1px solid rgba(224, 188, 128, .3);
        }

        .lightbox button {
            position: absolute;
            top: 1rem;
            right: 1rem;
            border: 0;
            font-size: 1.5rem;
            background: transparent;
            color: #fff;
            cursor: pointer;
        }

        footer {
            padding: 2rem 0 3rem;
            color: #a79779;
            text-align: center;
            font-size: .95rem;
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
        }

        @media (max-width: 960px) {
            .project-showcase,
            .cards,
            .stats,
            .testimonials {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 760px) {
            .nav-links {
                display: none;
            }

            .project-showcase,
            .cards,
            .stats,
            .testimonials {
                grid-template-columns: 1fr;
            }

            main section {
                padding: 4.5rem 0;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="nav-wrap">
            <a class="brand" href="#top">
                <img src="images/patrieart_logo.png" alt="Logo Patrie Art">
                <strong>Patrie Art</strong>
            </a>
            <ul class="nav-links" aria-label="Navigation principale">
                <li><a href="#mission">Mission</a></li>
                <li><a href="#projets">Projets phares</a></li>
                <li><a href="#impact">Impact</a></li>
                <li><a href="#galerie">Galerie</a></li>
                <li><a href="#agir" class="btn">Participer</a></li>
            </ul>
        </div>
    </header>

    <main id="top">
        <section class="hero">
            <video autoplay muted loop playsinline aria-label="Danse traditionnelle camerounaise">
                <source src="videos/background_dance1.mp4" type="video/mp4">
            </video>
            <div class="container hero-content reveal">
                <p class="kicker">Patrimoine vivant depuis 2011</p>
                <h1>Construire l'identité culturelle camerounaise.</h1>
                <p>Patrie Art crée des expériences artistiques où la danse, la mémoire collective et la transmission deviennent un langage commun entre le Cameroun et l'Europe.</p>
                <div class="hero-ctas">
                    <a class="btn" href="#projets">Découvrir nos projets</a>
                    <a class="btn-ghost" href="#agir">Faire un don / Rejoindre</a>
                </div>
            </div>
        </section>

        <section id="mission">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Notre vision</p>
                    <h2>Un pont culturel entre héritage, jeunesse et création contemporaine.</h2>
                    <p>Patrie Art valorise le patrimoine culturel camerounais, sensibilise les jeunes aux traditions et développe des coopérations culturelles Afrique–Europe à fort impact social et artistique.</p>
                </div>
                <div class="cards">
                    <article class="card reveal">
                        <h3>Valoriser</h3>
                        <p>Réactivation des danses, récits et expressions artistiques des territoires camerounais dans des formats accessibles et exigeants.</p>
                    </article>
                    <article class="card reveal">
                        <h3>Transmettre</h3>
                        <p>Ateliers intergénérationnels, médiation éducative et création d'espaces d'apprentissage vivants pour la jeunesse.</p>
                    </article>
                    <article class="card reveal">
                        <h3>Relier</h3>
                        <p>Programmes de coopération entre artistes, institutions et publics au Cameroun, en France et en Allemagne.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="impact">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Storytelling d'impact</p>
                    <h2>Une mémoire collective en mouvement.</h2>
                </div>
                <div class="stats">
                    <div class="stat reveal"><strong data-target="15">0</strong><span>Années d'engagement</span></div>
                    <div class="stat reveal"><strong data-target="120">0</strong><span>Actions culturelles & pédagogiques</span></div>
                    <div class="stat reveal"><strong data-target="3500">0</strong><span>Jeunes sensibilisés</span></div>
                    <div class="stat reveal"><strong data-target="3">0</strong><span>Pays connectés en réseau</span></div>
                </div>
            </div>
        </section>

        <section id="projets">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Projets phares</p>
                    <h2>Deux récits emblématiques de la diplomatie culturelle Patrie Art.</h2>
                </div>

                <div class="project-showcase">
                    <article class="panel reveal">
                        <img src="images/Nuit_du_patrimoine_8.webp" alt="Scène de La Nuit du Patrimoine">
                        <div class="panel-content">
                            <p class="kicker">La Nuit du Patrimoine</p>
                            <h3>Une scène immersive entre danse, débat et exposition.</h3>
                            <ul class="timeline">
                                <li>Ouverture performative : rythmes traditionnels & créations contemporaines.</li>
                                <li>Conférences vivantes : patrimoines, transmission, citoyenneté culturelle.</li>
                                <li>Parcours d'exposition : objets, costumes, archives et gestes de mémoire.</li>
                            </ul>
                        </div>
                    </article>

                    <article class="panel reveal">
                        <img src="images/Bâtir le Commun.jpg" alt="Projet Bâtir le Commun">
                        <div class="panel-content">
                            <p class="kicker">Bâtir le Commun</p>
                            <h3>Coopération artistique internationale.</h3>
                            <p>Un laboratoire de co-création qui met en réseau artistes, acteurs éducatifs et institutions culturelles autour d'une vision commune.</p>
                            <div class="map-track" aria-label="Trajectoire internationale">
                                <span>🇨🇲 Cameroun</span>
                                <span>→</span>
                                <span>🇫🇷 France</span>
                                <span>→</span>
                                <span>🇩🇪 Allemagne</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Communauté</p>
                    <h2>Des voix qui racontent la transformation.</h2>
                </div>
                <div class="testimonials">
                    <blockquote class="reveal">"Patrie Art a redonné à nos élèves la fierté de leurs racines tout en les ouvrant au monde."<cite>— Enseignante partenaire</cite></blockquote>
                    <blockquote class="reveal">"La Nuit du Patrimoine prouve que la tradition est un moteur de modernité."<cite>— Participant édition 2025</cite></blockquote>
                    <blockquote class="reveal">"Bâtir le Commun nous a permis de créer un langage artistique transnational."<cite>— Chorégraphe associé</cite></blockquote>
                </div>
            </div>
        </section>

        <section id="galerie">
            <div class="container">
                <div class="section-head reveal">
                    <p class="kicker">Galerie immersive</p>
                    <h2>Fragments visuels d'un patrimoine vivant.</h2>
                </div>
                <div class="gallery">
                    <button class="reveal"><img src="images/dance-festival-1.jpg" alt="Danse de groupe"></button>
                    <button class="reveal"><img src="images/Patrimoine.jpg" alt="Visuel patrimoine"></button>
                    <button class="reveal"><img src="images/Sessions de dance.jpg" alt="Session de danse"></button>
                    <button class="reveal"><img src="images/conference.jpg" alt="Conférence culturelle"></button>
                    <button class="reveal"><img src="images/Ateliers.jpg" alt="Ateliers de transmission"></button>
                    <button class="reveal"><img src="images/Echange.jpg" alt="Echanges interculturels"></button>
                </div>
            </div>
        </section>

        <section id="agir">
            <div class="container">
                <div class="cta-band reveal">
                    <div>
                        <p class="kicker">Passer à l'action</p>
                        <h3>Rejoignez le mouvement culturel Patrie Art.</h3>
                        <p>Soutenez les programmes, contribuez aux événements et recevez nos actualités sur les prochaines actions.</p>
                    </div>
                    <div class="hero-ctas">
                        <a class="btn" href="mailto:associationpatrieart@gmail.com?subject=Je%20souhaite%20faire%20un%20don">Faire un don</a>
                        <a class="btn-ghost" href="mailto:associationpatrieart@gmail.com?subject=Je%20souhaite%20participer">Participer</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="lightbox" id="lightbox" aria-hidden="true">
        <button type="button" id="close-lightbox" aria-label="Fermer">✕</button>
        <img src="" alt="Aperçu de la galerie" id="lightbox-image">
    </div>

    <footer>
        <p>© <?php echo date('Y'); ?> Patrie Art — Danse, transmission et médiation culturelle depuis 2011.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('[data-target]');
            const animateCounter = (el) => {
                const target = +el.dataset.target;
                const duration = 1300;
                const start = performance.now();
                const tick = (t) => {
                    const progress = Math.min((t - start) / duration, 1);
                    el.textContent = Math.floor(progress * target).toLocaleString('fr-FR');
                    if (progress < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && entry.target.dataset.target && !entry.target.dataset.done) {
                        entry.target.dataset.done = 'true';
                        animateCounter(entry.target);
                    }
                });
            }, {
                threshold: 0.5
            });

            counters.forEach(counter => observer.observe(counter));

            const lightbox = document.getElementById('lightbox');
            const lightboxImage = document.getElementById('lightbox-image');
            const closeBtn = document.getElementById('close-lightbox');
            document.querySelectorAll('.gallery button').forEach(btn => {
                btn.addEventListener('click', () => {
                    const img = btn.querySelector('img');
                    lightboxImage.src = img.src;
                    lightboxImage.alt = img.alt;
                    lightbox.classList.add('is-open');
                    lightbox.setAttribute('aria-hidden', 'false');
                });
            });

            const closeLightbox = () => {
                lightbox.classList.remove('is-open');
                lightbox.setAttribute('aria-hidden', 'true');
            };

            closeBtn.addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) closeLightbox();
            });

            if (window.gsap && window.ScrollTrigger) {
                gsap.registerPlugin(ScrollTrigger);
                gsap.utils.toArray('.reveal').forEach((el) => {
                    gsap.to(el, {
                        opacity: 1,
                        y: 0,
                        duration: 0.9,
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
