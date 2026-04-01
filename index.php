<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrie Art - Ensemble, construisons une identité camerounaise</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="favicon.ico" type="image/ico">
    <style>
        /* Variables de couleurs */
        :root {
            --primary-color: #007749;
            /* Vert du drapeau camerounais */
            --secondary-color: #ce1126;
            /* Rouge du drapeau camerounais */
            --accent-color: #fcd116;
            /* Jaune du drapeau camerounais */
            --dark-color: #333333;
            --light-color: #f9f9f9;
            --white: #ffffff;
            --gray: #f0f0f0;
            --dark-gray: #666666;
        }

        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif, Tahoma, Verdana, sans-serif;
            color: var(--dark-color);
            line-height: 1.6;
        }

        /* Barre de navigation */
        .navbar {
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 60px;
        }

        .logo-text {
            margin-left: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 2rem;
        }

        .nav-links a {
            color: var(--dark-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary-color);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .burger {
            display: none;
            cursor: pointer;
        }

        .burger div {
            width: 25px;
            height: 3px;
            background-color: var(--dark-color);
            margin: 5px;
            transition: all 0.3s ease;
        }

        /* Hero section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('/api/placeholder/1400/800') center/cover no-repeat;
            display: flex;
            align-items: center;
            color: var(--white);
            text-align: center;
            padding: 0 1rem;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .video-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .btn {
            display: inline-block;
            background-color: var(--primary-color);
            color: var(--white);
            padding: 0.8rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid var(--primary-color);
            margin: 0 0.5rem;
        }

        .btn:hover {
            background-color: transparent;
            color: var(--white);
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--white);
        }

        .btn-outline:hover {
            background-color: var(--white);
            color: var(--primary-color);
        }

        /* section */

        .hero-section {
            /* background: linear-gradient(135deg, #228B22 0%, #32CD32 50%, #8B4513 100%); */
            color: #111827;
            text-align: center;
            padding: 80px 40px;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="2.5" fill="rgba(255,255,255,0.1)"/><circle cx="70" cy="70" r="1" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .hero-location {
            font-size: 1.2rem;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.2);
            padding: 15px 30px;
            border-radius: 50px;
            display: inline-block;
            backdrop-filter: blur(10px);
        }

        .content-section {
            background: white;
            padding: 50px;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: #FFD700;
            border-radius: 2px;
        }

        .description-text {
            font-size: 1.2rem;
            text-align: center;
            color: #555;
            max-width: 800px;
            margin: 0 auto 40px;
            line-height: 1.8;
        }

        .highlight-box {
            background: linear-gradient(135deg, #228B22, var(--primary-color));
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin: 30px 0;
            text-align: center;
        }

        .event-timeline {
            position: relative;
            padding-left: 30px;
        }

        .event-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: #228B22;
        }

        .event-item {
            background: white;
            border: 3px solid #228B22;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            position: relative;
            margin-left: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .event-item::before {
            content: '';
            position: absolute;
            left: -45px;
            top: 30px;
            width: 15px;
            height: 15px;
            background: #FFD700;
            border: 3px solid #228B22;
            border-radius: 50%;
        }

        .event-date {
            font-size: 1.3rem;
            font-weight: 700;
            color: #228B22;
            margin-bottom: 10px;
        }

        .event-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #8B4513;
        }

        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .activity-item {
            /* background: linear-gradient(135deg, #228B22, #32CD32); */
            color: #111827;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .activity-item:hover {
            transform: translateY(-5px);
        }

        .activity-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            display: block;
        }

        .partners-section {
            background: #f8f9fa;
            border: 2px solid #228B22;
            border-radius: 15px;
            padding: 50px;
            text-align: center;
        }

        /* À propos section */
        .section {
            padding: 5rem 1rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary-color);
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background-color: var(--accent-color);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }

        .about-content {
            display: flex;
            align-items: center;
            gap: 3rem;
        }

        .about-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .about-text {
            flex: 1;
        }

        .about-text h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }

        .about-text p {
            margin-bottom: 1.5rem;
            color: var(--dark-gray);
        }

        .values {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .value-item {
            flex: 1;
            background-color: var(--gray);
            text-align: center;
            padding: 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .value-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .value-item h4 {
            font-size: 1.2rem;
            margin: 1rem 0;
            color: var(--primary-color);
        }

        .value-icon {
            font-size: 2rem;
            color: var(--accent-color);
        }

        /* Projets section */
        .projects {
            background-color: var(--gray);
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .project-card {
            background-color: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .project-img {
            height: 200px;
            overflow: hidden;
        }

        .project-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-card:hover .project-img img {
            transform: scale(1.1);
        }

        .project-content {
            padding: 1.5rem;
        }

        .project-content h3 {
            font-size: 1.4rem;
            margin-bottom: 0.8rem;
            color: var(--primary-color);
        }

        .project-content p {
            color: var(--dark-gray);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .read-more {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .read-more:hover {
            color: var(--secondary-color);
        }

        .read-more svg {
            margin-left: 0.5rem;
            transition: transform 0.3s ease;
        }

        .read-more:hover svg {
            transform: translateX(5px);
        }

        /* Festival section */
        .festival {
            position: relative;
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('/api/placeholder/1400/800') center/cover fixed;
            color: var(--white);
            text-align: center;
            padding: 6rem 1rem;
        }

        .festival h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--accent-color);
        }

        .festival p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
        }

        .festival .btn {
            margin-top: 1rem;
        }

        /* Témoignages section */
        .testimonials {
            background-color: var(--white);
        }

        .testimonials-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
        }

        .testimonial-card {
            background-color: var(--light-color);
            border-radius: 10px;
            padding: 2rem;
            width: calc(33.333% - 2rem);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .testimonial-card::before {
            content: '"';
            font-size: 5rem;
            color: var(--accent-color);
            opacity: 0.2;
            position: absolute;
            top: 10px;
            left: 20px;
            font-family: serif;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 1rem;
        }

        .author-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            font-size: 1.1rem;
            margin-bottom: 0.2rem;
            color: var(--primary-color);
        }

        .author-info p {
            font-size: 0.9rem;
            color: var(--dark-gray);
        }

        /* Compteur section */
        .counter-section {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 4rem 1rem;
        }

        .counter-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        .counter-item {
            text-align: center;
            padding: 1.5rem;
            width: 220px;
        }

        .counter-item .number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--accent-color);
        }

        .counter-item .title {
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        /* Contact section */
        .contact {
            background-color: var(--light-color);
        }

        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }

        .contact-info {
            margin-bottom: 2rem;
        }

        .contact-info h3 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
        }

        .contact-details {
            margin-bottom: 2rem;
        }

        .contact-details .detail {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .contact-details .icon {
            width: 40px;
            height: 40px;
            background-color: var(--accent-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }

        .contact-details .icon svg {
            width: 20px;
            height: 20px;
            color: var(--white);
        }

        .contact-form .form-group {
            margin-bottom: 1.5rem;
        }

        .contact-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .contact-form .btn {
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        /* Newsletter */
        .newsletter {
            background-color: var(--dark-color);
            color: var(--white);
            padding: 4rem 1rem;
            text-align: center;
        }

        .newsletter h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .newsletter p {
            max-width: 600px;
            margin: 0 auto 2rem;
        }

        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
        }

        .newsletter-form input {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 30px 0 0 30px;
        }

        .newsletter-form button {
            background-color: var(--accent-color);
            color: var(--dark-color);
            padding: 0 1.5rem;
            border: none;
            border-radius: 0 30px 30px 0;
            cursor: pointer;
            font-weight: 600;
        }

        .team-member {
            transition: all 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .team-member img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin: 0 auto;
        }

        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background-color: var(--primary-color);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
        }

        .timeline-container {
            padding: 10px 40px;
            position: relative;
            width: 50%;
        }

        .timeline-container::after {
            content: '';
            position: absolute;
            width: 25px;
            height: 25px;
            right: -12px;
            background-color: white;
            border: 4px solid var(--primary-color);
            top: 20px;
            border-radius: 50%;
            z-index: 1;
        }

        .timeline-content {
            padding: 20px 30px;
            background-color: var(--light-bg);
            position: relative;
            border-radius: 6px;
        }

        @media screen and (max-width: 600px) {
            .timeline::after {
                left: 31px;
            }

            .timeline-container {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }

            .timeline-container::before {
                left: 60px;
                border: medium solid var(--light-bg);
                border-width: 10px 10px 10px 0;
                border-color: transparent var(--light-bg) transparent transparent;
            }
        }

        /* Animation de dévoilement */
        .content-full {
            position: relative;
        }

        .content-full {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .content-full.open {
            max-height: 2000px;
            opacity: 1;
            margin-top: 1rem;
        }

        .content-full::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, #009639, #E97027, #FCD202);
            /* Couleurs du Cameroun */
            transform: scaleX(0);
            transform-origin: 0% 50%;
            transition: transform 0.4s cubic-bezier(0.55, 0.055, 0.675, 0.19);
            z-index: -1;
            opacity: 0.08;
        }

        .content-full.open::before {
            transform: scaleX(1);
            transition: transform 0.6s cubic-bezier(0.215, 0.61, 0.355, 1);
        }

        /* Footer */
        .footer {
            background-color: var(--dark-color);
            color: var(--white);
            padding: 4rem 1rem 1rem;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-logo {
            margin-bottom: 1rem;
        }

        .footer-logo img {
            height: 60px;
        }

        .footer-about p {
            margin-bottom: 1.5rem;
            color: #ccc;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background-color: var(--primary-color);
        }

        .social-link svg {
            width: 20px;
            height: 20px;
            color: var(--white);
        }

        .footer-heading {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: var(--accent-color);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent-color);
        }

        .footer-contact .detail {
            display: flex;
            margin-bottom: 1rem;
            color: #ccc;
        }

        .footer-contact .icon {
            margin-right: 1rem;
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 3rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #999;
        }

        /* Responsive design */
        @media screen and (max-width: 1024px) {
            .about-content {
                flex-direction: column;
            }

            .testimonial-card {
                width: calc(50% - 2rem);
            }
        }

        @media screen and (max-width: 768px) {
            .nav-links {
                position: absolute;
                right: 0;
                top: 8vh;
                height: 92vh;
                background-color: var(--white);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: space-around;
                width: 50%;
                transform: translateX(100%);
                transition: transform 0.5s ease-in;
                box-shadow: -5px 0 10px rgba(0, 0, 0, 0.1);
                z-index: 1;
            }

            .nav-links li {
                opacity: 0;
                margin: 0;
            }

            .burger {
                display: block;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .values {
                flex-direction: column;
            }

            .testimonial-card {
                width: 100%;
            }

            .newsletter-form {
                flex-direction: column;
            }

            .newsletter-form input {
                border-radius: 30px;
                margin-bottom: 1rem;
            }

            .newsletter-form button {
                border-radius: 30px;
                padding: 0.8rem;
            }
        }

        @media screen and (max-width: 480px) {
            .hero h1 {
                font-size: 2rem;
            }

            .btn {
                display: block;
                width: 100%;
                margin: 0.5rem 0;
            }

            .counter-item {
                width: 100%;
                margin-bottom: 1.5rem;
            }
        }

        .nav-active {
            transform: translateX(0%);
        }

        @keyframes navLinkFade {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .toggle .line1 {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .toggle .line2 {
            opacity: 0;
        }

        .toggle .line3 {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        /* Section principale */
        .solidarity-section {
            margin-top: 80px;
            padding: 60px 0 0;
            background: #f8f9fa;
        }

        /* Hero de la section */
        .section-hero {
            text-align: center;
            padding: 60px 0 80px;
            background: linear-gradient(135deg, rgba(45, 106, 79, 0.05) 0%, rgba(255, 255, 255, 0.8) 100%);
            margin-bottom: 60px;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(45, 106, 79, 0.1);
            color: #2d6a4f;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 20px;
            border: 1px solid rgba(45, 106, 79, 0.2);
        }

        .hero-title1 {
            font-size: 3rem;
            font-weight: 300;
            color: #333;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-subtitle1 {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto 30px;
            font-weight: 400;
        }

        .hero-description {
            font-size: 1rem;
            color: #888;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* Carrousel d'images */
        .carousel-container {
            position: relative;
            margin-bottom: 80px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .carousel {
            position: relative;
            height: 500px;
            overflow: hidden;
        }

        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
            display: flex;
        }

        .carousel-slide.active {
            opacity: 1;
        }

        .slide-image {
            flex: 1;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .slide-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(45, 106, 79, 0.7) 0%, rgba(0, 0, 0, 0.3) 100%);
        }

        .slide-content {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .slide-category {
            font-size: 0.85rem;
            color: #2d6a4f;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .slide-title {
            font-size: 2.2rem;
            font-weight: 300;
            color: #333;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .slide-description {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .slide-stats {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        .stat-item {
            text-align: left;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 600;
            color: #2d6a4f;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #888;
        }

        .stat-item1 {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #2c5530, #3e7b3e);
            border-radius: 15px;
            color: white;
        }

        .stat-number1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .slide-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #2d6a4f;
            color: white;
            padding: 15px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            align-self: flex-start;
        }

        .slide-cta:hover {
            background: #1e4a36;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(45, 106, 79, 0.3);
        }

        /* Navigation du carrousel */
        .carousel-nav {
            position: absolute;
            bottom: 30px;
            left: 50px;
            display: flex;
            gap: 15px;
            z-index: 10;
        }

        .nav-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-dot.active {
            background: white;
            transform: scale(1.2);
        }

        .carousel-arrows {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.5rem;
            color: #2d6a4f;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .carousel-arrows:hover {
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .prev-btn {
            left: 20px;
        }

        .next-btn {
            right: 20px;
        }

        /* Section impact global */
        .impact-section {
            background: white;
            border-radius: 20px;
            padding: 60px;
            margin-bottom: 60px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .impact-title {
            font-size: 2.5rem;
            font-weight: 300;
            color: #333;
            margin-bottom: 20px;
        }

        .impact-subtitle {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 50px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .impact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }

        .impact-item {
            padding: 20px;
        }

        .impact-number {
            font-size: 3.5rem;
            font-weight: 600;
            color: #2d6a4f;
            display: block;
            margin-bottom: 10px;
        }

        .impact-label {
            font-size: 1rem;
            color: #666;
            font-weight: 500;
        }

        /* Section d'appel à l'action */
        .cta-section {
            background: linear-gradient(135deg, #2d6a4f 0%, #1e4a36 100%);
            border-radius: 20px;
            padding: 60px;
            text-align: center;
            color: white;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: 50px 50px;
            opacity: 0.3;
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-title {
            font-size: 2.2rem;
            font-weight: 300;
            margin-bottom: 20px;
        }

        .cta-subtitle {
            font-size: 1.1rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .cta-description {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* new */

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .cta-btn {
            padding: 15px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .cta-btn.primary {
            background: white;
            color: #2d6a4f;
        }

        .cta-btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        .cta-btn.secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.5);
        }

        .cta-btn.secondary:hover {
            border-color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Images pleine largeur */
        .fullwidth-gallery {
            margin: 60px 0;
        }

        .gallery-item {
            margin-bottom: 40px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .gallery-image {
            height: 300px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: white;
            padding: 40px 30px 30px;
        }

        .gallery-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .gallery-caption {
            font-size: 1rem;
            opacity: 0.9;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .hero-title1 {
                font-size: 2rem;
            }

            .section1 {
                padding: 60px 15px;
            }

            .carousel-slide {
                flex-direction: column;
                height: auto;
            }

            .slide-image {
                height: 250px;
            }

            .slide-content {
                padding: 30px 20px;
            }

            .slide-title {
                font-size: 1.8rem;
            }

            .carousel-nav {
                position: relative;
                bottom: auto;
                left: auto;
                justify-content: center;
                padding: 20px 0;
            }

            .carousel-arrows {
                display: none;
            }

            .impact-section,
            .cta-section {
                padding: 40px 20px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .nav-menu {
                display: none;
            }

            .overview-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .project-overview {
                padding: 30px 20px;
            }

            .poles-grid {
                grid-template-columns: 1fr;
            }
        }

        .section1 {
            padding: 80px 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: #666;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .project-overview {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 60px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
        }

        .overview-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .overview-text h3 {
            font-size: 1.8rem;
            color: #2c5530;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .overview-text p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .project-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .poles-section {
            margin-bottom: 60px;
        }

        .poles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .pole-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .pole-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #f1c40f, #f39c12);
        }

        .pole-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
        }

        .pole-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #2c5530, #3e7b3e);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: white;
        }

        .pole-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c5530;
            margin-bottom: 15px;
        }

        .pole-description {
            color: #666;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .pole-highlights {
            list-style: none;
        }

        .pole-highlights li {
            padding: 5px 0;
            position: relative;
            padding-left: 20px;
            color: #555;
        }

        .pole-highlights li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #2c5530;
            font-weight: bold;
        }

        .moments-gallery {
            margin-top: 60px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .moment-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .moment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
        }

        .moment-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #2c5530, #3e7b3e);
            position: relative;
            overflow: hidden;
        }

        .moment-image::before {
            content: '📸';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            opacity: 0.3;
        }

        .moment-content {
            padding: 25px;
        }

        .moment-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c5530;
            margin-bottom: 10px;
        }

        .moment-description {
            color: #666;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .moment-date {
            color: #f39c12;
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <img src="./images/patrieart-logo.png" alt="Patrie Art Logo">
                <div class="logo-text">Patrie Art</div>
            </div>
            <ul class="nav-links">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="https://patrieart.com/about-patrie-art/">À Propos</a></li>
                <li><a href="#projets">Nos Projets</a></li>
                <li><a href="#festival">Festival</a></li>
                <li><a href="#temoignages">Témoignages</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="burger">
                <div class="line1"></div>
                <div class="line2"></div>
                <div class="line3"></div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="accueil">
        <video class="video-bg" autoplay loop muted playsinline>
            <source src="./videos/background_dance1.mp4" type="video/mp4">
            Votre navigateur ne supporte pas la vidéo HTML5.
        </video>
        <div class="overlay"></div>
        <div class="hero-content">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Patrie Art</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">"Ensemble construisons une identité camerounaise"</p>
            <div class="hero-buttons">
                <a href="#projects" class="btn">Découvrir nos projets</a>
                <a href="#contact" class="btn btn-outline">Nous contacter</a>
            </div>
        </div>
    </section>


    <!-- <section class="hero" id="accueil">
        <div class="hero-content">
            <h1>Ensemble, construisons une identité camerounaise</h1>
            <p>Patrie Art valorise et promeut le patrimoine culturel africain à travers la danse, la musique et les arts traditionnels pour un développement économique et social durable.</p>
            <div class="hero-buttons">
                <a href="#projets" class="btn">Découvrir nos projets</a>
                <a href="#contact" class="btn btn-outline">Nous contacter</a>
            </div>
        </div>
    </section> -->

    <!-- <section class="section">
        <div class="container">
            <div class="hero-section">
                <div class="hero-content">
                    <h1 class="hero-title">BÂTIR LE COMMUN</h1>
                    <p class="hero-subtitle">Une Nouvelle Ère de Coopération Euro-Africaine par l'Art</p>
                    <div class="hero-location">📍 Strasbourg, France • 24-29 Juin 2025</div>
                </div>
            </div>

            <div class="content-section">
                <h2 class="section-title">Un Festival Historique</h2>
                <p class="description-text">
                    Strasbourg s'apprête à accueillir un événement sans précédent : la toute première édition du Festival "BÂTIR LE COMMUN". Fruit de plusieurs années de collaboration passionnée entre l'Afrique et l'Europe, ce festival inaugural se positionne comme un catalyseur pour la réécriture d'un nouveau narratif entre les deux continents, avec l'art comme langage universel.
                </p>

                <div class="highlight-box">
                    <h3 style="font-size: 1.5rem; margin-bottom: 15px;">🤝 Partenariats Solides</h3>
                    <p>Nous sommes immensément fiers d'annoncer l'ouverture d'une nouvelle ère dans la coopération internationale, mettant en lumière des partenariats solides entre le Cameroun, la France et l'Allemagne.</p>
                </div>

                <p class="description-text">
                    "BÂTIR LE COMMUN" n'est pas seulement un festival, c'est une déclaration, un pont jeté pour célébrer l'unité, la créativité et le dialogue interculturel.
                </p>
            </div>
        </div>

        <div class="content-section">
            <h2 class="section-title">📅 Programme du Festival</h2>

            <div class="event-timeline">
                <div class="event-item">
                    <div class="event-date">6 Juin 2025</div>
                    <div class="event-title">🎓 Conférence-Débat à l'ISEGCOM</div>
                    <p>Une journée dédiée à l'exploration des enjeux et des opportunités de cette nouvelle coopération. Experts, artistes et penseurs se réuniront pour débattre des fondations de ce "commun" que nous nous engageons à bâtir.</p>
                </div>

                <div class="event-item">
                    <div class="event-date">24-29 Juin 2025</div>
                    <div class="event-title">🎭 Festival des Créations Artistiques - NOOTOOS, PLACE KLÉBER</div>
                    <p>Strasbourg vibrera au rythme des talents camerounais et français. Attendez-vous à une immersion totale dans la diversité artistique :</p>

                    <div class="activities-grid">
                        <div class="activity-item">
                            <span class="activity-icon"><img src="images\female-hiphop-street-dancer-art-260nw-2371560787.jpg" alt=""></span>
                            <strong>Danse</strong><br>
                            Performances captivantes fusionnant traditions et modernité
                        </div>
                        <div class="activity-item">
                            <span class="activity-icon"><img src="./images/illustrations-musique.jpg" alt=""></span>
                            <strong>Musique</strong><br>
                            Mélodies envoûtantes et rythmes traversant les frontières
                        </div>
                        <div class="activity-item">
                            <span class="activity-icon"><img src="./images/fashion-logo.jpg" alt=""></span>
                            <strong>Mode</strong><br>
                            Créations audacieuses des deux continents
                        </div>
                        <div class="activity-item">
                            <span class="activity-icon"><img src="./images/illuminated-festive-stage-podium-scene-260nw.jpg" alt=""></span>
                            <strong>Expositions</strong><br>
                            Œuvres visuelles inspirantes et provocatrices
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <blockquote class="border-l-4 border-[var(--accent-color)] pl-4 italic text-[var(--dark-gray)] mt-6">
            "BÂTIR LE COMMUN" est une invitation à découvrir, à partager et à construire ensemble un avenir où l’art est vecteur de dialogue et de solidarité.
        </blockquote>

        <div class="text-center mt-10">
            <a href="#contact" class="inline-block bg-[var(--primary-color)] px-6 py-3 rounded-full shadow-md hover:bg-[var(--secondary-color)] transition">
                Rejoignez-nous à Strasbourg
            </a>
        </div>
        </div>

        <div class="mt-12 text-center text-sm text-[var(--dark-gray)]">
            Avec le soutien de : Institut français du Cameroun, UNESCO, TV5MONDE, Brut, Ambassade de France, et bien d’autres.
        </div>
    </section> -->



    <!-- À Propos Section -->
    <section class="section" id="a-propos">
        <div class="container">
            <div class="section-title">
                <h2>Qui sommes-nous ?</h2>
            </div>
            <div class="about-content">
                <div class="about-image">
                    <img src="images/patrieart0.jpg" alt="À propos de Patrie Art">
                </div>
                <div class="about-text">
                    <h3>Une association culturelle engagée depuis 2011</h3>
                    <p>Patrie Art est une association culturelle camerounaise, fondée en 2011, dédiée à la valorisation et à la sensibilisation des cultures nationales via les arts, notamment la danse. Nous sommes le lieu de construction de la mémoire camerounaise.</p>
                    <p>À l'ère de l'hyper communication et de l'information, l'acculturation et la perte progressive de nos traditions sont grandissante, nous nous engageons à sensibiliser les jeunes générations sur l'importance de nos racines culturelles et à leur offrir un espace d'expression et de formation aux métiers des arts.</p>
                    <div class="grid grid-cols-2 gap-6 mt-8">
                        <div>
                            <h3 class="text-xl font-bold mb-2">Notre Vision</h3>
                            <p>Réinventer un rapport d'une nouveauté inouïe entre les continents africain et européen en construisant des imaginaires communs par le biais de la culture.</p>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Notre Différence</h3>
                            <p>Nous rapprochons les Arts et la Culture des populations malgré leurs diversités, avec des formations de qualité animées par des professionnels et experts nationaux et internationaux.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques Section -->
    <section class="counter-section">
        <div class="counter-container">
            <div class="counter-item">
                <div class="number">+300000</div>
                <div class="title">Personnes sensibilisées</div>
            </div>
            <div class="counter-item">
                <div class="number">500</div>
                <div class="title">Compagnies de danse</div>
            </div>
            <div class="counter-item">
                <div class="number">27</div>
                <div class="title">Ateliers organisés</div>
            </div>
            <div class="counter-item">
                <div class="number">9</div>
                <div class="title">Éditions de la Nuit du Patrimoine</div>
            </div>
        </div>
    </section>

    <!-- Projets Section -->
    <section class="section projects" id="projets">
        <div class="container">
            <div class="section-title">
                <h2>Nos Projets</h2>
            </div>

            <!-- Projet en vedette: Bâtir le Commun -->
            <div class="bg-white rounded-lg shadow-xl overflow-hidden mb-16">
                <div class="flex flex-col lg:flex-row">
                    <div class="lg:w-1/2">
                        <img src="./images/Bâtir le Commun.jpg" alt="Bâtir le Commun" class="w-full h-full object-cover">
                    </div>
                    <div class="lg:w-1/2 p-8">
                        <span class="inline-block bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-medium mb-4">Projet Phare 2024-2025</span>
                        <h3 class="text-2xl font-bold mb-4">Bâtir le Commun</h3>
                        <p class="mb-6">Un projet qui vise à réinventer un rapport d'une nouveauté inouïe entre les continents africain (Cameroun) et européen (Allemagne, France) en construisant des imaginaires communs par le biais de la culture.</p>
                        <div class="mb-6">
                            <h4 class="font-bold mb-2">Objectifs:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li>Organiser des ateliers de médiation culturelle en milieux scolaires</li>
                                <li>Scénariser et populariser "Pour un monde en commun" d'Achille Mbembe</li>
                                <li>Sensibiliser le large public sur l'intérêt d'un "habiter commun"</li>
                                <li>Valoriser conjointement les identités culturelles camerounaises, françaises et allemandes</li>
                            </ul>
                        </div>
                        <a href="#" class="btn-primary inline-block text-white px-6 py-2 rounded-full">En savoir plus</a>
                    </div>
                </div>
            </div>

            <main class="solidarity-section">
                <div class="container">
                    <!-- Hero Section -->
                    <section class="section-hero">
                        <div class="hero-badge">Solidarité & Culture</div>
                        <h3 class="text-2xl font-bold mb-4">Back To School</h3>
                        <h1 class="hero-title1">Ensemble, construisons l'avenir</h1>
                        <p class="hero-subtitle1">Nos actions sociales au cœur des communautés camerounaises</p>
                        <p class="hero-description">
                            Chaque geste compte, chaque sourire d'enfant nous rappelle pourquoi nous nous engageons.
                            Découvrez nos projets solidaires qui allient culture et éducation.
                        </p>
                    </section>

                    <!-- Carrousel principal -->
                    <section class="carousel-container">
                        <div class="carousel">
                            <div class="carousel-slide active">
                                <div class="slide-image" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect width=%22400%22 height=%22300%22 fill=%22%23f0f8ff%22/><circle cx=%22200%22 cy=%22150%22 r=%2280%22 fill=%22%23e6f3ff%22/><text x=%22200%22 y=%22160%22 text-anchor=%22middle%22 font-size=%2240%22 fill=%22%232d6a4f%22>📚</text></svg>')"></div>
                                <div class="slide-content">
                                    <div class="slide-category">Back To School 2023</div>
                                    <h2 class="slide-title">Rentrée scolaire pour tous</h2>
                                    <p class="slide-description">
                                        Désente dans les quartiers défavorisés de Douala, Kribi, et Ngaoundéré nous distribuons cartables, cahiers et espoir.
                                        Parce que chaque enfant mérite sa chance de réussir, nous préparons ensemble leur avenir.
                                    </p>
                                    <div class="slide-stats">
                                        <div class="stat-item">
                                            <span class="stat-number">1320</span>
                                            <span class="stat-label">enfants soutenus</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-number">11</span>
                                            <span class="stat-label">écoles partenaires</span>
                                        </div>
                                    </div>
                                    <a href="#" class="slide-cta">
                                        Découvrir le projet
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>

                            <div class="carousel-slide">
                                <div class="slide-image" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect width=%22400%22 height=%22300%22 fill=%22%23fff0f0%22/><circle cx=%22200%22 cy=%22150%22 r=%2280%22 fill=%22%23ffe0e0%22/><text x=%22200%22 y=%22160%22 text-anchor=%22middle%22 font-size=%2240%22 fill=%22%232d6a4f%22>🎄</text></svg>')"></div>
                                <div class="slide-content">
                                    <div class="slide-category">Noël avec Patrie Art 2024</div>
                                    <h2 class="slide-title">Magie de Noël pour tous</h2>
                                    <p class="slide-description">
                                        Chaque année, nous apportons la joie de Noël aux enfants des quartiers défavorisés.
                                        Cadeaux, spectacles culturels et repas partagés créent des souvenirs inoubliables.
                                    </p>
                                    <div class="slide-stats">
                                        <div class="stat-item">
                                            <span class="stat-number">200</span>
                                            <span class="stat-label">enfants gâtés</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-number">12</span>
                                            <span class="stat-label">quartiers visités</span>
                                        </div>
                                    </div>
                                    <a href="#" class="slide-cta">
                                        Revivre la magie
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>

                            <div class="carousel-slide">
                                <div class="slide-image" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect width=%22400%22 height=%22300%22 fill=%22%23f0fff4%22/><circle cx=%22200%22 cy=%22150%22 r=%2280%22 fill=%22%23d9f7be%22/><text x=%22200%22 y=%22160%22 text-anchor=%22middle%22 font-size=%2240%22 fill=%22%232d6a4f%22>🤝</text></svg>')"></div>
                                <div class="slide-content">
                                    <div class="slide-category">Back To School 2024</div>
                                    <h2 class="slide-title">Ensemble, construisons l'avenir</h2>
                                    <p class="hero-subtitle">Nos actions sociales au cœur des communautés camerounaises</p>
                                    <p class="hero-description">
                                        Chaque geste compte, chaque sourire d'enfant nous rappelle pourquoi nous nous engageons.
                                        Découvrez nos projets solidaires qui allient culture et éducation.
                                    </p>

                                    <div class="slide-stats">
                                        <div class="stat-item">
                                            <span class="stat-number">85</span>
                                            <span class="stat-label">femmes formées</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-number">12</span>
                                            <span class="stat-label">coopératives créées</span>
                                        </div>
                                    </div>
                                    <a href="#" class="slide-cta">
                                        Soutenir le programme
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <button class="carousel-arrows prev-btn" onclick="changeSlide(-1)">‹</button>
                        <button class="carousel-arrows next-btn" onclick="changeSlide(1)">›</button>

                        <div class="carousel-nav">
                            <span class="nav-dot active" onclick="currentSlide(1)"></span>
                            <span class="nav-dot" onclick="currentSlide(2)"></span>
                            <span class="nav-dot" onclick="currentSlide(3)"></span>
                        </div>
                    </section>

                    <!-- Galerie pleine largeur -->
                    <section class="fullwidth-gallery">
                        <!-- <div class="gallery-item">
                    <div class="gallery-image" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 300%22><rect width=%221200%22 height=%22300%22 fill=%22%23f8f9fa%22/><g transform=%22translate(600,150)%22><circle r=%2260%22 fill=%22%23e9ecef%22/><text text-anchor=%22middle%22 font-size=%2230%22 fill=%22%236c757d%22 dy=%2210%22>📖 Lecture partagée</text></g></svg>')">
                        <div class="gallery-overlay">
                            <h3 class="gallery-title">Bibliothèque mobile dans les villages</h3>
                            <p class="gallery-caption">
                                Chaque mois, nous parcourons les villages reculés avec notre bibliothèque mobile,
                                offrant aux enfants l'accès aux livres et à la magie de la lecture.
                            </p>
                        </div>
                    </div>
                </div> -->

                        <div class="gallery-item">
                            <div class="gallery-image" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 300%22><rect width=%221200%22 height=%22300%22 fill=%22%23f0f8ff%22/><g transform=%22translate(600,150)%22><circle r=%2260%22 fill=%22%23cce7ff%22/><text text-anchor=%22middle%22 font-size=%2230%22 fill=%22%236c757d%22 dy=%2210%22>🎨 Art thérapie</text></g></svg>')">
                                <div class="gallery-overlay">
                                    <h3 class="gallery-title">Art-thérapie pour les jeunes</h3>
                                    <p class="gallery-caption">
                                        L'art comme moyen d'expression et de guérison. Nos sessions d'art-thérapie
                                        aident les jeunes en difficulté à retrouver confiance et sérénité.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Section Impact -->
                    <section class="impact-section">
                        <h2 class="impact-title">Notre impact en 2024</h2>
                        <p class="impact-subtitle">
                            Des chiffres qui racontent des histoires humaines, des sourires et des espoirs partagés.
                        </p>
                        <div class="impact-grid">
                            <div class="impact-item">
                                <span class="impact-number">+ de 5000</span>
                                <div class="impact-label">Bénéficiaires directs</div>
                            </div>
                            <div class="impact-item">
                                <span class="impact-number">32</span>
                                <div class="impact-label">Actions menées</div>
                            </div>
                            <div class="impact-item">
                                <span class="impact-number">180</span>
                                <div class="impact-label">Bénévoles mobilisés</div>
                            </div>
                            <div class="impact-item">
                                <span class="impact-number">15</span>
                                <div class="impact-label">Partenariats actifs</div>
                            </div>
                        </div>
                    </section>

                    <!-- Appel à l'action final -->
                    <section class="cta-section">
                        <div class="cta-content">
                            <h2 class="cta-title">Rejoignez notre mission</h2>
                            <p class="cta-subtitle">
                                Votre soutien transforme des vies. Ensemble, construisons un avenir meilleur
                                pour les enfants et les familles du Cameroun.
                            </p>
                            <div class="cta-buttons">
                                <a href="https://www.leetchi.com/fr/c/back-to-school-cameroun-2071768?utm_source=native&utm_medium=social_sharing" class="cta-btn primary">
                                    💝 Faire un don
                                </a>
                                <a href="#" class="cta-btn secondary">
                                    🤝 Devenir bénévole
                                </a>
                            </div>
                        </div>
                    </section>
                </div>
            </main>

            <!-- Autres projets -->
            <div class="project-grid">
                <div class="project-card">
                    <div class="project-img">
                        <img src="./images/NPD9.jpg" alt="La Nuit du Patrimoine">
                    </div>
                    <div class="project-content">
                        <h3>La Nuit du Patrimoine</h3>
                        <p>Un événement d'exposition, de conférences/débats et de spectacles de danses patrimoniales pour sensibiliser le public à la richesse de notre patrimoine culturel.</p>
                        <a href="#" class="read-more">
                            En savoir plus
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <div class="content-full">
                            <p>Événement phare de Patrie Art, LA NUIT DU PATRIMOINE est un programme d'exposition, de conférences/débats et de spectacles de danses patrimoniales. Organisé deux fois par semestre, il répond aux problématiques qui touchent notre société tout en célébrant nos traditions.</p>
                            <p>Ses objectifs s'échelonnent sur plusieurs temporalités:</p>
                            <ul>
                                <li>- <strong>À court terme:</strong> Sensibiliser les acteurs culturels, créer une économie rotative, produire des spectacles de qualité</li>
                                <li>- <strong>À moyen terme:</strong> Préparer un festival d'envergure, sensibiliser le grand public, créer un réseau entre danseurs et institutions</li>
                                <li>- <strong>À long terme:</strong> Générer de la richesse, établir un marché international de la danse patrimoniale, obtenir des soutiens institutionnels durables</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="project-card">
                    <div class="project-img">
                        <img src="./images/projet sociaux.jpg" alt="Notre Culture à l'École">
                    </div>
                    <div class="project-content">
                        <h3>Notre Culture à l'École</h3>
                        <p>Programme éducatif visant à permettre aux élèves des établissements primaires et secondaires de découvrir et valoriser leur patrimoine culturel.</p>
                        <a href="#" class="read-more">
                            En savoir plus
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <div class="content-full">
                            <p>Ce projet ambitieux introduit les arts traditionnels dans les établissements primaires et secondaires du Cameroun. Il permet aux élèves:</p>
                            <ul>
                                <li>- De découvrir leur patrimoine culturel</li>
                                <li>- D'entrer dans une pratique régulière de la danse traditionnelle</li>
                                <li>- De s'ouvrir plus largement au monde artistique</li>
                                <!-- <li>- De développer leur estime de soi</li> -->
                            </ul>
                            <p>Les objectifs du projet s'articulent autour de trois champs:</p>
                            <ul>
                                <li>- <strong>Champ social:</strong> Valoriser les potentialités artistiques et la richesse de notre diversité culturelle</li>
                                <li>- <strong>Champ pédagogique:</strong> Intégrer la culture traditionnelle chorégraphique comme complément à la formation éducative des jeunes</li>
                                <li>- <strong>Champ artistique:</strong> Éveiller la créativité, le sens esthétique et l'esprit critique des élèves</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="project-card">
                    <div class="project-img">
                        <img src="./images/Spectacle.jpg" alt="Retour aux Sources">
                    </div>
                    <div class="project-content">
                        <h3>Retour aux Sources</h3>
                        <p>Spectacle de danse traditionnelle qui plonge les spectateurs au cœur des coutumes et traditions camerounaises, précédé d'ateliers de formation.</p>
                        <a href="#" class="read-more">
                            En savoir plus
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <div class="content-full">
                            <p>Ce projet trimestriel consiste en la production de spectacles de danse traditionnelle de haute qualité. Pour chaque édition, nous sélectionnons d'excellents danseurs ou une compagnie reconnue pour créer une pièce immersive qui plonge les spectateurs au cœur des coutumes et traditions camerounaises.</p>
                            <p>Chaque spectacle est précédé d'un atelier de danse de trois jours, animé par un chorégraphe ou un danseur camerounais. Les participants apprennent les techniques de base d'une danse spécifique et présentent une restitution le jour du spectacle.</p>
                        </div>
                    </div>
                </div>
                <div class="project-card">
                    <div class="project-img">
                        <img src="./images/Sessions de dance.jpg" alt="Sessions de Danse">
                    </div>
                    <div class="project-content">
                        <h3>Sessions de Danse</h3>
                        <p>Programme de formation en danse traditionnelle, percussions et dialectes pour tous les âges, dispensé dans des institutions culturelles partenaires.</p>
                        <a href="#" class="read-more">
                            En savoir plus
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        <div class="content-full">
                            <p>Nous organisons régulièrement des ateliers de danse, de percussions, de langues et d'histoire des peuples camerounais. D'une durée de cinq jours, ces formations intensives sont animées par des moniteurs et chorégraphes camerounais ou africains.</p>
                            <p>Ces ateliers permettent aux participants d'approfondir leurs connaissances et leurs compétences dans un domaine spécifique de notre patrimoine culturel.</p>
                        </div>
                    </div>
                </div>
                <!-- <div class="project-card">
                    <div class="project-img">
                        <img src="./images/Bâtir le Commun.jpg" alt="Bâtir le Commun">
                    </div>
                    <div class="project-content">
                        <h3>Bâtir le Commun</h3>
                        <p>Un projet collaboratif entre le Cameroun, l'Allemagne et la France pour construire des imaginaires communs à travers la culture.</p>
                        <a href="#" class="read-more">
                            En savoir plus
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div> -->
                <div class="project-card">
                    <div class="project-img">
                        <img src="" alt="Compagnies de Danse">
                    </div>
                    <div class="project-content">
                        <h3>Compagnies de Danse</h3>
                        <p>Un réseau de plus de 30 compagnies de danse traditionnelle camerounaise qui collaborent pour préserver et promouvoir notre patrimoine chorégraphique.</p>
                        <a href="#" class="read-more">
                            En savoir plus
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script>
        let currentSlideIndex = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.nav-dot');
        const totalSlides = slides.length;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            slides[index].classList.add('active');
            dots[index].classList.add('active');
        }

        function changeSlide(direction) {
            currentSlideIndex += direction;

            if (currentSlideIndex >= totalSlides) {
                currentSlideIndex = 0;
            } else if (currentSlideIndex < 0) {
                currentSlideIndex = totalSlides - 1;
            }

            showSlide(currentSlideIndex);
        }

        function currentSlide(index) {
            currentSlideIndex = index - 1;
            showSlide(currentSlideIndex);
        }

        // Auto-play du carrousel
        setInterval(() => {
            changeSlide(1);
        }, 6000);

        // Animation au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.gallery-item, .impact-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    </script>

    <section class="section1">
        <div class="container">
            <!-- En-tête de section -->
            <div class="section-header">
                <h2 class="section-title">Retour sur Bâtir le Commun</h2>
                <p class="section-subtitle">
                    Un projet culturel trinational ambitieux qui réinvente les rapports entre l'Afrique et l'Europe,
                    construisant des imaginaires communs à travers la culture, l'éducation et l'art.
                </p>
            </div>

            <!-- Vue d'ensemble du projet -->
            <div class="project-overview">
                <div class="overview-content">
                    <div class="overview-text">
                        <h3>Une Vision Révolutionnaire</h3>
                        <p>
                            "Bâtir le Commun" transcende les frontières pour créer un pont culturel authentique
                            entre le Cameroun, la France et l'Allemagne. Ce projet de 15 mois, d'une envergure
                            de 318 000€, réunit les peuples autour de leur patrimoine culturel commun.
                        </p>
                        <p>
                            Inspiré par l'œuvre visionnaire d'Achille Mbembe "Pour un monde en commun",
                            notre initiative dépasse les clivés historiques pour construire un avenir partagé
                            basé sur la créativité, la solidarité et le respect mutuel.
                        </p>
                    </div>
                    <div class="project-stats">
                        <div class="stat-item1">
                            <div class="stat-number1">3</div>
                            <div class="stat-label">PAYS PARTENAIRES</div>
                        </div>
                        <div class="stat-item1">
                            <div class="stat-number1">15</div>
                            <div class="stat-label">MOIS DE PROJET</div>
                        </div>
                        <div class="stat-item1">
                            <div class="stat-number1">12</div>
                            <div class="stat-label">ÉTABLISSEMENTS</div>
                        </div>
                        <div class="stat-item1">
                            <div class="stat-number1">1000+</div>
                            <div class="stat-label">PARTICIPANTS</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Les trois pôles -->
            <div class="poles-section">
                <h3 class="section-title" style="font-size: 2rem;">Les Trois Pôles Stratégiques</h3>
                <div class="poles-grid">
                    <div class="pole-card">
                        <div class="pole-icon">📚</div>
                        <h4 class="pole-title">Pôle Éducation</h4>
                        <p class="pole-description">
                            Transmission culturelle et médiation dans les établissements scolaires,
                            scénarisation de l'œuvre d'Achille Mbembe pour sensibiliser les jeunes générations.
                        </p>
                        <ul class="pole-highlights">
                            <li>Ateliers de médiation culturelle</li>
                            <li>Rencontres avec Joseph-Francis Sumégné</li>
                            <li>Diffusion dans 6 établissements</li>
                            <li>Travail collectif autour des textes</li>
                        </ul>
                    </div>

                    <div class="pole-card">
                        <div class="pole-icon">🕊️</div>
                        <h4 class="pole-title">Pôle Politique de Paix</h4>
                        <p class="pole-description">
                            Sensibilisation du grand public à "l'habiter commun" à travers conférences,
                            rencontres diplomatiques et création d'une plateforme digitale collaborative.
                        </p>
                        <ul class="pole-highlights">
                            <li>Conférences internationales</li>
                            <li>Rencontres diplomatiques</li>
                            <li>Plateforme digitale participative</li>
                            <li>Programmes d'échanges interculturels</li>
                        </ul>
                    </div>

                    <div class="pole-card">
                        <div class="pole-icon">🎭</div>
                        <h4 class="pole-title">Pôle Artistique et Culturel</h4>
                        <p class="pole-description">
                            Valorisation des identités culturelles à travers l'organisation du Festival
                            "Patrimoine Commun" célébrant la richesse des trois cultures partenaires.
                        </p>
                        <ul class="pole-highlights">
                            <li>Festival "Patrimoine Commun"</li>
                            <li>Mobilité d'artistes Nord-Sud</li>
                            <li>Expositions, concerts, défilés</li>
                            <li>Création d'œuvres collaboratives</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Galerie des moments marquants -->
            <div class="moments-gallery">
                <h3 class="section-title" style="font-size: 2rem;">Moments Marquants</h3>
                <div class="gallery-grid">
                    <div class="moment-card">
                        <div class="project-img">
                            <img src="../public_html/images/Debut.jpg" alt="Debut">
                        </div>
                        <div class="moment-content">
                            <h4 class="moment-title">Lancement du Projet</h4>
                            <p class="moment-description">
                                Cérémonie officielle de lancement avec les représentants des trois pays,
                                marquant le début d'une aventure culturelle exceptionnelle.
                            </p>
                            <div class="moment-date">Septembre 2024</div>
                        </div>
                    </div>

                    <div class="moment-card">
                        <div class="project-img">
                            <img src="../public_html/images/Ateliers.jpg" alt="Atelier">
                        </div>
                        <div class="moment-content">
                            <h4 class="moment-title">Ateliers Scolaires</h4>
                            <p class="moment-description">
                                Rencontres enrichissantes avec les élèves camerounais, français et allemands
                                autour de la découverte du patrimoine culturel commun.
                            </p>
                            <div class="moment-date">Octobre - Novembre 2024</div>
                        </div>
                    </div>

                    <div class="moment-card">
                        <div class="project-img">
                            <img src="../public_html/images/conference.jpg" alt="conference">
                        </div>
                        <div class="moment-content">
                            <h4 class="moment-title">Conférences Internationales</h4>
                            <p class="moment-description">
                                Débats passionnants sur la construction d'un monde commun, réunissant
                                intellectuels, artistes et diplomates des trois continents.
                            </p>
                            <div class="moment-date">Mars - Avril 2025</div>
                        </div>
                    </div>

                    <div class="moment-card">
                        <div class="project-img"> <img src="../public_html/images/Echange.jpg" alt="Echange">
                        </div>
                        <div class="moment-content">
                            <h4 class="moment-title">Échanges Artistiques</h4>
                            <p class="moment-description">
                                Résidences d'artistes et créations collaboratives illustrant la richesse
                                des échanges culturels entre les trois nations partenaires.
                            </p>
                            <div class="moment-date">Avril - Mai 2025</div>
                        </div>
                    </div>

                    <div class="moment-card">
                        <div class="project-img">
                            <div class="project-img"> <img src="../public_html/images/Patrimoine.jpg" alt="Patrimoine">
                            </div>
                            <div class="moment-content">
                                <h4 class="moment-title">Festival "Patrimoine Commun"</h4>
                                <p class="moment-description">
                                    Apothéose du projet avec un festival grandiose célébrant la diversité
                                    et l'unité culturelle des peuples camerounais, français et allemands.
                                </p>
                                <div class="moment-date">Juin 2025</div>
                            </div>
                        </div>

                        <div class="moment-card">
                            <div class="project-img"><img src="../public_html/images/Bilan.jpg" alt="Bilan"></div>
                            <div class="moment-content">
                                <h4 class="moment-title">Bilan et Perspectives</h4>
                                <p class="moment-description">
                                    Évaluation des impacts du projet et définition des perspectives d'avenir
                                    pour poursuivre cette dynamique de rapprochement interculturel.
                                </p>
                                <div class="moment-date">Septembre 2025</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appel à l'action -->
                <div class="cta-section">
                    <h3 class="cta-title">Rejoignez l'Aventure</h3>
                    <p class="cta-description">
                        "Bâtir le Commun" continue de créer des ponts entre nos cultures.
                        Découvrez comment participer à cette révolution culturelle qui redéfinit
                        les relations Africa-Europe par l'art et la créativité.
                    </p>
                    <a href="#contact" class="cta-button">En Savoir Plus</a>
                </div>
            </div>
    </section>

    <section class="bg-gray-100 py-16 px-4" id="nuit-du-patrimoine">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-center text-gray-800 mb-8">Retour sur La Nuit du Patrimoine Acte 9</h2>
            <p class="text-lg text-center text-gray-700 max-w-3xl mx-auto mb-12">
                Du 05 au 10 mai 2025, l’espace culturel de Patrie Art a vibré au rythme de la <strong>Nuit du Patrimoine</strong>, des soirées uniques dédiées à la valorisation des savoir-faire, traditions et créations artistiques africaines. Plus de <strong>20 000 participants</strong> étaient présents pour célébrer notre richesse culturelle.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Au programme</h3>
                    <ul class="list-disc list-inside text-gray-700">
                        <li>Performances live : danse, chant, poésie, théâtre</li>
                        <li>Exposition éphémère : arts visuels, artisanat</li>
                        <li>Tables rondes : discussions sur le patrimoine</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Témoignages</h3>
                    <blockquote class="italic text-gray-600 border-l-4 border-yellow-400 pl-4 mb-4">
                        "C'était magnifique ❤❤" — Vane Tchou
                    </blockquote>
                    <blockquote class="italic text-gray-600 border-l-4 border-yellow-400 pl-4 mb-4">
                        "Les images en disent long... Bravo à l'association Patrie ART, des petites mains qui font de grandes choses. No ever stop 🙏" — Empire MOOV
                    </blockquote>
                    <blockquote class="italic text-gray-600 border-l-4 border-yellow-400 pl-4">
                        "La tradition est représentée ✨🍗🎊✨🔥🔥❤🎊🍗✨" — Lionel Essengue
                    </blockquote>
                    <p class="text-sm text-gray-500 mt-4">
                        Lire plus de réactions sur notre page Facebook :
                        <a href="https://m.facebook.com/patrieart/" target="_blank" class="underline hover:text-blue-600">facebook.com/patrieart</a>
                    </p>
                </div>
            </div>
        </div>
        </div>

        <div class="text-center">
            <p class="text-gray-700 mb-4">📷 <strong>Galerie photo à venir</strong></p>
            <p class="text-gray-700">🎥 <strong>Aftermovie en cours de montage</strong> (sortie prévue le 15 juin)</p>
        </div>

        <div class="mt-12 text-center">
            <p class="text-gray-600">🙏 Merci à nos partenaires, artistes, bénévoles et visiteurs pour cette 9ème édition mémorable.</p>
        </div>

        </div>
    </section>

    <!-- Festival Section -->
    <!-- <section class="festival" id="festival">
        <div class="container">
            <h2>La Nuit du Patrimoine</h2>
            <p>Notre festival annuel célébrant la richesse du patrimoine culturel camerounais à travers des spectacles, des expositions et des conférences.</p>
            <p>Rejoignez-nous pour la 7ème édition qui aura lieu à Douala en septembre 2025</p>
            <a href="#" class="btn">Programme du festival</a>
        </div>
    </section> -->


    <!-- Timeline Section -->
    <!-- <section class="py-20 bg-white">
        <div class="container mx-auto px-4">

            <div class="section-title">
                <h2>Notre Parcours</h2>
            </div>
            <div class="timeline">
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h3 class="font-bold text-xl mb-2">2011</h3>
                        <p>Fondation de l'association Patrie Art avec la mission de valoriser le patrimoine culturel camerounais</p>
                    </div>
                </div>
                <div class="timeline-container right">
                    <div class="timeline-content">
                        <h3 class="font-bold text-xl mb-2">2017</h3>
                        <p>Reconnaissance comme meilleur projet culturel au Cameroun dans l'entrepreneuriat jeune</p>
                    </div>
                </div>
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h3 class="font-bold text-xl mb-2">2020</h3>
                        <p>Participation au SPRING FESTIVAL en Chine, représentant l'Afrique en danse traditionnelle</p>
                    </div>
                </div>
                <div class="timeline-container right">
                    <div class="timeline-content">
                        <h3 class="font-bold text-xl mb-2">2021</h3>
                        <p>Lancement de l'entreprise PATRIE ART SARL pour étendre notre impact culturel</p>
                    </div>
                </div>
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h3 class="font-bold text-xl mb-2">2024-2025</h3>
                        <p>Lancement du projet "Bâtir le Commun" pour créer des ponts culturels entre le Cameroun, la France et l'Allemagne</p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Team Section -->
    <section id="team" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="section-title text-3xl font-bold text-center mb-16">Notre Équipe</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <div class="team-member text-center">
                    <img src="./images/Ludovic Ngahenou.jpeg" alt="Ludovic Ngahenou" class="mb-4">
                    <h3 class="font-bold text-xl mb-1">Ludovic Ngahenou</h3>
                    <p class="text-red-600 mb-3">Président</p>
                    <p class="text-sm text-gray-600">Promoteur et entrepreneur culturel, artiste danseur-chorégraphe, juriste</p>
                </div>

                <div class="team-member text-center">
                    <img src="./images/Martial Heinrich EFOULOU PETU.jpeg" alt="Efoulou Petu Martial" class="mb-4">
                    <h3 class="font-bold text-xl mb-1">Efoulou Petu Martial</h3>
                    <p class="text-red-600 mb-3">Directeur de projet</p>
                    <p class="text-sm text-gray-600">Artiste danseur chorégraphe, président de la compagnie de danse la FOKAMAISE</p>
                </div>

                <div class="team-member text-center">
                    <img src="./images/Tankoua Rodriguez.jpg" alt="Tankoua Rodriguez" class="mb-4">
                    <h3 class="font-bold text-xl mb-1">Tankoua Rodriguez</h3>
                    <p class="text-red-600 mb-3">Directeur technique et artistique</p>
                    <p class="text-sm text-gray-600">Artiste danseur chorégraphe, metteur en scène et homme de théâtre</p>
                </div>

                <div class="team-member text-center">
                    <img src="./images/Flora Coula Houang.jpg" alt="Flora Coula Houang" class="mb-4">
                    <h3 class="font-bold text-xl mb-1">Flora Coula Houang</h3>
                    <p class="text-red-600 mb-3">Secrétaire générale</p>
                    <p class="text-sm text-gray-600">Artiste chanteuse et manager</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Témoignages Section -->
    <section class="section testimonials" id="temoignages">
        <div class="container">
            <div class="section-title">
                <h2>Témoignages</h2>
            </div>
            <div class="testimonials-container">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        <p>Patrie Art a réveillé en moi la fierté de mes origines. Grâce à leurs sessions de danse, j'ai pu renouer avec mes racines et partager cette passion avec mes enfants.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="/api/placeholder/100/100" alt="Marie Ndjeng">
                        </div>
                        <div class="author-info">
                            <h4>Marie Ndjeng</h4>
                            <p>Participante aux sessions de danse</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        <p>En tant que directeur d'école, j'ai été impressionné par la qualité du programme "Notre Culture à l'École". Les enfants ont découvert avec enthousiasme leur patrimoine culturel.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="/api/placeholder/100/100" alt="Paul Mbarga">
                        </div>
                        <div class="author-info">
                            <h4>Paul Mbarga</h4>
                            <p>Directeur d'école à Yaoundé</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        <p>La Nuit du Patrimoine est devenue un rendez-vous incontournable dans le calendrier culturel camerounais. Un événement d'une richesse exceptionnelle qui valorise nos traditions.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="/api/placeholder/100/100" alt="Sophie Eteme">
                        </div>
                        <div class="author-info">
                            <h4>Sophie Eteme</h4>
                            <p>Journaliste culturelle</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partenaires Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Nos Partenaires</h2>
            </div>
            <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 2rem;">
                <img src="./images/Logo_IF_Cameroun.webp" alt="Partenaire 1">
                <img src="./images/Boukarou-Cmr.png" alt="Partenaire 2">
                <img src="./images/DOMAF.png" alt="Partenaire 3">
                <img src="./images/logo_tallartistik.png" alt="Partenaire 4">
                <img src="./images/SGMC.png" alt="Partenaire 5">
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contactez-nous</h2>
            </div>
            <div class="contact-container">
                <div>
                    <div class="contact-info">
                        <h3>Restons en contact</h3>
                        <p>N'hésitez pas à nous contacter pour plus d'informations sur nos projets, pour devenir partenaire ou pour participer à nos activités.</p>
                    </div>
                    <div class="contact-details">
                        <div class="detail">
                            <div class="icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <div>+237 674 915 959</div>
                        </div>
                        <div class="detail">
                            <div class="icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div>artpatrie@gmail.com</div>
                        </div>
                        <div class="detail">
                            <div class="icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div>Douala, Cameroun</div>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form method="POST" action="send-mail.php">
                        <div class="form-group">
                            <label for="name">Nom complet</label>
                            <input type="text" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">Sujet</label>
                            <input type="text" id="subject">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" required></textarea>
                        </div>
                        <button type="submit" class="btn">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <h3>Abonnez-vous à notre newsletter</h3>
            <p>Recevez régulièrement des informations sur nos activités, événements et initiatives culturelles.</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Votre adresse e-mail" required>
                <button type="submit">S'abonner</button>
            </form>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-about">
                <div class="footer-logo">
                    <img src="./images/patrieart-logo.png" alt="Patrie Art Logo">
                </div>
                <p>Patrie Art œuvre depuis 2011 pour la valorisation et la promotion du patrimoine culturel camerounais à travers la danse, la musique et les arts traditionnels.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/patrieart/" class="social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/patrieart237/" class="social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="#" class="social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                        </svg>
                    </a>
                    <a href="https://cm.linkedin.com/posts/patrie-art-cameroun-69bb31215_womendia-loxeacameroun-activity-6979541185346338816-dhOx" class="social-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect x="2" y="9" width="4" height="12"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg>
                    </a>
                </div>
            </div>
            <div>
                <h4 class="footer-heading">Liens Rapides</h4>
                <ul class="footer-links">
                    <li><a href="#accueil">Accueil</a></li>
                    <li><a href="https://patrieart.com/about-patrie-art/">À Propos</a></li>
                    <li><a href="#projets">Nos Projets</a></li>
                    <li><a href="#festival">Festival</a></li>
                    <li><a href="#temoignages">Témoignages</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-heading">Nos Projets</h4>
                <ul class="footer-links">
                    <li><a href="#">La Nuit du Patrimoine</a></li>
                    <li><a href="#">Notre Culture à l'École</a></li>
                    <li><a href="#">Retour aux Sources</a></li>
                    <li><a href="#">Sessions de Danse</a></li>
                    <li><a href="#">Bâtir le Commun</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4 class="footer-heading">Contact</h4>
                <div class="detail">
                    <div class="icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <div>Douala, Cameroun</div>
                </div>
                <div class="detail">
                    <div class="icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div>+237 674 915 959</div>
                </div>
                <div class="detail">
                    <div class="icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <div>artpatrie@gmail.com</div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2025 Patrie Art. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        // Navigation toggle
        const burger = document.querySelector('.burger');
        const nav = document.querySelector('.nav-links');
        const navLinks = document.querySelectorAll('.nav-links li');

        burger.addEventListener('click', () => {
            // Toggle Nav
            nav.classList.toggle('nav-active');

            // Animate Links
            navLinks.forEach((link, index) => {
                if (link.style.animation) {
                    link.style.animation = '';
                } else {
                    link.style.animation = `navLinkFade 0.5s ease forwards ${index / 7 + 0.3}s`;
                }
            });

            // Burger Animation
            burger.classList.toggle('toggle');
        });

        // Sticky Navigation
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.padding = '0.5rem 0';
                navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            } else {
                navbar.style.padding = '1rem 0';
                navbar.style.boxShadow = 'none';
            }
        });

        // Smooth Scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });

                    // Close mobile menu if open
                    if (nav.classList.contains('nav-active')) {
                        nav.classList.remove('nav-active');
                        burger.classList.remove('toggle');
                        navLinks.forEach(link => {
                            link.style.animation = '';
                        });
                    }
                }
            });
        });

        // Animation des compteurs
        function animateCounter(element, target, duration) {
            let start = 0;
            const increment = target / (duration / 16);

            const timer = setInterval(() => {
                start += increment;
                if (start >= target) {
                    clearInterval(timer);
                    element.textContent = target;
                } else {
                    element.textContent = Math.floor(start);
                }
            }, 16);
        }

        // Observer pour déclencher l'animation des compteurs
        const counterSection = document.querySelector('.counter-section');
        const counterElements = document.querySelectorAll('.counter-item .number');

        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                counterElements.forEach(counter => {
                    const target = parseInt(counter.textContent);
                    counter.textContent = '0';
                    animateCounter(counter, target, 1500);
                });
                observer.unobserve(counterSection);
            }
        }, {
            threshold: 0.5
        });

        observer.observe(counterSection);
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sélectionner tous les boutons "En savoir plus"
            const readMoreButtons = document.querySelectorAll('.read-more');

            // Ajouter un écouteur d'événements à chaque bouton
            readMoreButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Trouver le contenu complet associé au bouton cliqué
                    const contentFull = this.nextElementSibling;

                    // Ajouter/supprimer la classe 'open' pour dévoiler/masquer le contenu
                    contentFull.classList.toggle('open');
                    this.classList.toggle('open');

                    // Changer le texte du bouton selon l'état
                    if (this.classList.contains('open')) {
                        this.innerHTML = 'Voir moins <span class="icon">&#9650;</span>';
                    } else {
                        this.innerHTML = 'En savoir plus <span class="icon">&#9660;</span>';
                    }

                    // Animation supplémentaire pour le dévoilement
                    if (contentFull.classList.contains('open')) {
                        // Animer les paragraphes un par un
                        const paragraphs = contentFull.querySelectorAll('p, h3, ul, ol');
                        paragraphs.forEach((paragraph, index) => {
                            paragraph.style.opacity = '0';
                            paragraph.style.transform = 'translateY(20px)';

                            setTimeout(() => {
                                paragraph.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                                paragraph.style.opacity = '1';
                                paragraph.style.transform = 'translateY(0)';
                            }, 100 * (index + 1));
                        });
                    }
                });
            });
        });
    </script>

</body>

</html>