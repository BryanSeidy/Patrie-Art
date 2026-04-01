<?php

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary-color: #008751; /* Couleur du drapeau camerounais */
            --accent-color: #CE1126;
            --yellow-accent: #FCD116;
            --text-color: #333;
            --background-light: #f9f9f9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .content-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                        url('pattern-bg.png');
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 1rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--accent-color);
        }

        .dance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .dance-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .dance-card:hover {
            transform: translateY(-5px);
        }

        .dance-content {
            padding: 1.5rem;
        }

        .dance-title {
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .dance-description {
            color: var(--text-color);
            line-height: 1.6;
        }

        .cta-button {
            display: inline-block;
            padding: 1rem 2rem;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            margin-top: 1rem;
            transition: background 0.3s ease;
        }

        .cta-button:hover {
            background: var(--accent-color);
        }

        .section {
            padding: 4rem 2rem;
        }

        .section:nth-child(even) {
            background: var(--background-light);
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
            .dance-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

<style>
        /* Styles existants */
        :root {
            --menu-color: #f4f1de;
            --background-dark: rgba(0, 0, 0, 0.9);
        }

        /* Style du menu burger */
        .burger-menu {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            cursor: pointer;
        }

        .burger-icon {
            width: 35px;
            height: 25px;
            position: relative;
            cursor: pointer;
        }

        .burger-icon span {
            display: block;
            position: absolute;
            height: 3px;
            width: 100%;
            background: var(--menu-color);
            border-radius: 3px;
            transition: .25s ease-in-out;
        }

        .burger-icon span:nth-child(1) { top: 0px; }
        .burger-icon span:nth-child(2) { top: 10px; }
        .burger-icon span:nth-child(3) { top: 20px; }

        /* Animation du burger */
        .burger-icon.active span:nth-child(1) {
            top: 10px;
            transform: rotate(45deg);
        }

        .burger-icon.active span:nth-child(2) {
            opacity: 0;
        }

        .burger-icon.active span:nth-child(3) {
            top: 10px;
            transform: rotate(-45deg);
        }

        /* Menu overlay */
        .menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--background-dark);
            visibility: hidden;
            opacity: 0;
            transition: 0.3s ease-in-out;
            z-index: 999;
        }

        .menu-overlay.active {
            visibility: visible;
            opacity: 1;
        }

        .menu-items {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .menu-items a {
            display: block;
            font-size: 2rem;
            color: var(--menu-color);
            text-decoration: none;
            margin: 2rem 0;
            opacity: 0;
            transform: translateY(20px);
            transition: 0.3s ease-in-out;
        }

        .menu-overlay.active .menu-items a {
            opacity: 1;
            transform: translateY(0);
        }

        .menu-items a:hover {
            color: #CE1126;
        }
    </style>
</head>
<body>

        <!-- Menu Burger -->
    <div class="burger-menu">
        <div class="burger-icon">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <!-- Menu Overlay -->
    <div class="menu-overlay">
        <div class="menu-items">
            <a href="https://patrieart.com/">Acceuil</a>
            <a href="https://patrieart.com/about-patrie-art/">À propos Patrie Art</a>
            <a href="https://patrieart.com/evenements/">Ateliers & Événements</a>
            <a href="#">Contact</a>
        </div>
    </div>

    <script>
        const burgerIcon = document.querySelector('.burger-icon');
        const menuOverlay = document.querySelector('.menu-overlay');

        burgerIcon.addEventListener('click', () => {
            burgerIcon.classList.toggle('active');
            menuOverlay.classList.toggle('active');
        });

        // Fermer le menu en cliquant sur un lien
        document.querySelectorAll('.menu-items a').forEach(link => {
            link.addEventListener('click', () => {
                burgerIcon.classList.remove('active');
                menuOverlay.classList.remove('active');
            });
        });

        // Fermer le menu en cliquant en dehors
        menuOverlay.addEventListener('click', (e) => {
            if (e.target === menuOverlay) {
                burgerIcon.classList.remove('active');
                menuOverlay.classList.remove('active');
            }
        });
    </script>

    <div class="hero-section">
        <h1>Bienvenue sur Patrie Art</h1>
        <p>Découvrez la richesse des danses traditionnelles camerounaises</p>
    </div>

    <div class="content-container">
        <section class="section">
            <h2 class="section-title">Nos Danses Traditionnelles</h2>
            <div class="dance-grid">
                <div class="dance-card">
                    <div class="dance-content">
                        <h3 class="dance-title">Makossa</h3>
                        <p class="dance-description">
                            Originaire de la région côtière, le Makossa est un rythme festif qui célèbre la joie de vivre camerounaise.
                        </p>
                        <a href="evenements/" class="cta-button">En savoir plus</a>
                    </div>
                </div>

                <div class="dance-card">
                    <div class="dance-content">
                        <h3 class="dance-title">Bikutsi</h3>
                        <p class="dance-description">
                            Danse traditionnelle des Beti, le Bikutsi exprime la force et la résilience de la femme camerounaise.
                        </p>
                        <a href="evenements/" class="cta-button">En savoir plus</a>
                    </div>
                </div>

                <div class="dance-card">
                    <div class="dance-content">
                        <h3 class="dance-title">Assiko</h3>
                        <p class="dance-description">
                            Danse acrobatique de la côte littorale, l'Assiko démontre l'agilité et la créativité des danseurs.
                        </p>
                        <a href="evenements/" class="cta-button">En savoir plus</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Participez à nos Ateliers</h2>
            <div class="dance-grid">
                <div class="dance-card">
                    <div class="dance-content">
                        <img src="images\1659258766151.jpeg" alt="">
                        <h3 class="dance-title">Cours de Danse</h3>
                        <p class="dance-description">
                            Apprenez les mouvements traditionnels avec nos maîtres danseurs.
                        </p>
                        <a href="#" class="cta-button">S'inscrire</a>
                    </div>
                </div>

                <div class="dance-card">
                    <div class="dance-content">
                        <h3 class="dance-title">Spectacles</h3>
                        <p class="dance-description">
                            Participez à nos spectacles et performances culturelles.
                        </p>
                        <a href="#" class="cta-button">Programme</a>
                    </div>
                </div>

                <div class="dance-card">
                    <div class="dance-content">
                        <h3 class="dance-title">Festivals</h3>
                        <p class="dance-description">
                            Rejoignez-nous lors de nos festivals célébrant la culture camerounaise.
                        </p>
                        <a href="#" class="cta-button">Calendrier</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>