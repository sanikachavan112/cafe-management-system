<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | SAMRAJ CAFE</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500;600&family=Satisfy&display=swap" rel="stylesheet">

    <style>
        :root {
            --saffron: #E8581A;
            --turmeric: #F5A623;
            --cream: #FDF6EC;
            --deep-brown: #2C1810;
            --warm-brown: #6B3A2A;
            --gold: #D4A017;
            --ivory: #FAF3E0;
            --spice-red: #C0392B;
            --sage: #7D9E7A;
            --charcoal: #1C1C1C;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--deep-brown);
            overflow-x: hidden;
        }

        /* ===== GRAIN TEXTURE OVERLAY ===== */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
            opacity: 0.4;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            width: 100%;
            padding: 16px 40px;
            background: rgba(253, 246, 236, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(232,88,26,0.15);
        }

        .navbar a {
            color: var(--warm-brown);
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 6px;
            font-family: 'DM Sans', sans-serif;
        }

        .navbar a:hover {
            background: var(--saffron);
            color: white;
        }

        .navbar a.active {
            background: var(--saffron);
            color: white;
        }

        .btn-login {
            padding: 9px 22px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            background: var(--deep-brown);
            color: var(--cream);
            transition: all 0.3s ease;
            margin-left: 8px;
            letter-spacing: 0.3px;
        }

        .btn-register {
            padding: 9px 22px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            background: var(--saffron);
            color: white;
            transition: all 0.3s ease;
            margin-left: 4px;
            letter-spacing: 0.3px;
        }

        .btn-login:hover, .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        .account {
            position: relative;
            margin-left: 8px;
        }

        .account-btn {
            padding: 9px 22px;
            border-radius: 30px;
            background: var(--deep-brown);
            color: var(--cream);
            border: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            font-family: 'DM Sans', sans-serif;
        }

        .account-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.2); }

        .arrow { font-size: 10px; transition: transform 0.3s; }
        .account-btn.active .arrow { transform: rotate(180deg); }

        .account-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
            z-index: 1001;
            overflow: hidden;
        }

        .account-menu.show { opacity: 1; visibility: visible; transform: translateY(0); }

        .account-menu a {
            display: block;
            padding: 12px 20px;
            color: var(--deep-brown);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: 0.2s;
        }

        .account-menu a:hover { background: var(--cream); padding-left: 28px; }
        .account-menu a.logout { color: #c0392b; border-top: 1px solid #f0ece6; }

        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: var(--deep-brown);
        }

        .hero-bg-pattern {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(232,88,26,0.25) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(245,166,35,0.2) 0%, transparent 55%),
                radial-gradient(ellipse at 60% 80%, rgba(212,160,23,0.15) 0%, transparent 50%);
        }

        .hero-mandala {
            position: absolute;
            right: -150px;
            top: 50%;
            transform: translateY(-50%);
            width: 700px;
            height: 700px;
            opacity: 0.07;
            animation: slowSpin 60s linear infinite;
        }

        @keyframes slowSpin {
            from { transform: translateY(-50%) rotate(0deg); }
            to { transform: translateY(-50%) rotate(360deg); }
        }

        .hero-mandala-left {
            position: absolute;
            left: -200px;
            top: -100px;
            width: 500px;
            height: 500px;
            opacity: 0.05;
            animation: slowSpinReverse 80s linear infinite;
        }

        @keyframes slowSpinReverse {
            from { transform: rotate(0deg); }
            to { transform: rotate(-360deg); }
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            max-width: 900px;
            padding: 40px 20px;
        }

        .hero-eyebrow {
            font-family: 'Satisfy', cursive;
            color: var(--turmeric);
            font-size: 28px;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeUp 0.8s ease 0.3s forwards;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(60px, 10vw, 110px);
            font-weight: 900;
            line-height: 0.95;
            color: var(--cream);
            margin-bottom: 30px;
            opacity: 0;
            animation: fadeUp 0.8s ease 0.5s forwards;
        }

        .hero-title span {
            color: var(--saffron);
            display: block;
            font-style: italic;
        }

        .hero-divider {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--saffron), var(--turmeric));
            margin: 0 auto 30px;
            opacity: 0;
            animation: fadeUp 0.8s ease 0.7s forwards;
        }

        .hero-subtitle {
            font-size: 18px;
            color: rgba(253,246,236,0.75);
            line-height: 1.8;
            max-width: 600px;
            margin: 0 auto 50px;
            font-weight: 300;
            opacity: 0;
            animation: fadeUp 0.8s ease 0.9s forwards;
        }

        .hero-scroll {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: rgba(253,246,236,0.5);
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0;
            animation: fadeUp 0.8s ease 1.2s forwards;
        }

        .scroll-line {
            width: 1px;
            height: 60px;
            background: linear-gradient(to bottom, transparent, var(--saffron));
            animation: scrollPulse 2s ease-in-out infinite;
        }

        @keyframes scrollPulse {
            0%, 100% { opacity: 0.3; transform: scaleY(1); }
            50% { opacity: 1; transform: scaleY(1.2); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== FLOATING SPICE PARTICLES ===== */
        .spice-particle {
            position: absolute;
            font-size: 24px;
            pointer-events: none;
            animation: particleFloat linear infinite;
            opacity: 0.6;
        }

        @keyframes particleFloat {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 0.6; }
            90% { opacity: 0.4; }
            100% { transform: translateY(-100px) rotate(720deg); opacity: 0; }
        }

        /* ===== SECTION STYLES ===== */
        .section {
            padding: 100px 40px;
            position: relative;
        }

        .section-label {
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--saffron);
            font-weight: 600;
            margin-bottom: 16px;
            display: block;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 700;
            line-height: 1.1;
            color: var(--deep-brown);
            margin-bottom: 30px;
        }

        .section-title em {
            font-style: italic;
            color: var(--saffron);
        }

        /* ===== STORY SECTION ===== */
        .story-section {
            background: var(--cream);
            padding: 120px 40px;
        }

        .story-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .story-image-wrap {
            position: relative;
        }

        .story-main-img {
            width: 100%;
            height: 580px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
        }

        /* Placeholder for story image */
        .img-placeholder {
            width: 100%;
            height: 580px;
            background: linear-gradient(135deg, var(--deep-brown) 0%, var(--warm-brown) 100%);
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: rgba(253,246,236,0.3);
            gap: 20px;
        }

        .img-placeholder span {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: rgba(253,246,236,0.5);
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .story-accent-box {
            position: absolute;
            bottom: -30px;
            right: -30px;
            width: 180px;
            height: 180px;
            background: var(--saffron);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            z-index: 5;
            box-shadow: 0 20px 50px rgba(232,88,26,0.3);
        }

        .story-accent-box .big-num {
            font-family: 'Playfair Display', serif;
            font-size: 52px;
            font-weight: 900;
            color: white;
            line-height: 1;
        }

        .story-accent-box .num-label {
            font-size: 13px;
            color: rgba(255,255,255,0.85);
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 500;
            text-align: center;
            margin-top: 4px;
        }

        .story-badge {
            position: absolute;
            top: -20px;
            left: -20px;
            width: 100px;
            height: 100px;
            background: var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            box-shadow: 0 10px 30px rgba(212,160,23,0.4);
            animation: rotateBadge 8s linear infinite;
        }

        @keyframes rotateBadge {
            0%, 100% { transform: rotate(-5deg); }
            50% { transform: rotate(5deg); }
        }

        .story-text p {
            font-size: 17px;
            line-height: 1.9;
            color: var(--warm-brown);
            margin-bottom: 24px;
            font-weight: 300;
        }

        .story-text p strong {
            color: var(--deep-brown);
            font-weight: 600;
        }

        .story-quote {
            border-left: 4px solid var(--saffron);
            padding: 20px 30px;
            margin: 40px 0;
            background: rgba(232,88,26,0.05);
            border-radius: 0 8px 8px 0;
        }

        .story-quote p {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-style: italic;
            color: var(--deep-brown);
            margin: 0;
            line-height: 1.5;
        }

        .story-quote cite {
            display: block;
            margin-top: 12px;
            font-size: 14px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--saffron);
            font-style: normal;
            font-weight: 600;
        }

        /* ===== STATS BAND ===== */
        .stats-band {
            background: var(--deep-brown);
            padding: 70px 40px;
            position: relative;
            overflow: hidden;
        }

        .stats-band::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--saffron), var(--turmeric), var(--gold), var(--saffron));
        }

        .stats-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }

        .stat-item {
            text-align: center;
            position: relative;
        }

        .stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -20px;
            top: 20%;
            height: 60%;
            width: 1px;
            background: rgba(253,246,236,0.1);
        }

        .stat-icon {
            font-size: 36px;
            margin-bottom: 16px;
            display: block;
        }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
            font-weight: 900;
            color: var(--saffron);
            line-height: 1;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 14px;
            color: rgba(253,246,236,0.6);
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 500;
        }

        /* ===== MISSION/VALUES SECTION ===== */
        .mission-section {
            background: var(--ivory);
            padding: 120px 40px;
            position: relative;
            overflow: hidden;
        }

        .mission-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Playfair Display', serif;
            font-size: 280px;
            font-weight: 900;
            color: rgba(44,24,16,0.03);
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
        }

        .mission-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 5;
        }

        .mission-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .value-card {
            background: white;
            padding: 50px 40px;
            border-radius: 4px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            border-bottom: 3px solid transparent;
            box-shadow: 0 4px 20px rgba(44,24,16,0.05);
        }

        .value-card:hover {
            transform: translateY(-8px);
            border-bottom-color: var(--saffron);
            box-shadow: 0 20px 50px rgba(44,24,16,0.12);
        }

        .value-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--saffron), var(--turmeric));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .value-card:hover::before { opacity: 1; }

        .value-icon-wrap {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(232,88,26,0.1), rgba(245,166,35,0.1));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 28px;
        }

        .value-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--deep-brown);
            margin-bottom: 16px;
        }

        .value-card p {
            font-size: 15px;
            line-height: 1.8;
            color: var(--warm-brown);
            font-weight: 300;
        }

        .value-number {
            position: absolute;
            top: 30px;
            right: 30px;
            font-family: 'Playfair Display', serif;
            font-size: 60px;
            font-weight: 900;
            color: rgba(44,24,16,0.04);
            line-height: 1;
        }

        /* ===== TEAM SECTION ===== */
        .team-section {
            background: var(--cream);
            padding: 120px 40px;
        }

        .team-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 60px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .team-card {
            position: relative;
            overflow: hidden;
            border-radius: 4px;
            background: var(--deep-brown);
            aspect-ratio: 3/4;
            cursor: pointer;
        }

        .team-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.5s ease;
            display: block;
        }

        .team-card:hover .team-photo { transform: scale(1.05); }

        .team-placeholder {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(160deg, var(--warm-brown), var(--deep-brown));
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.5s ease;
        }

        .team-card:hover .team-placeholder { transform: scale(1.05); }

        .team-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 30px 24px 24px;
            background: linear-gradient(to top, rgba(44,24,16,0.95) 0%, transparent 100%);
            transform: translateY(10px);
            transition: transform 0.3s ease;
        }

        .team-card:hover .team-info { transform: translateY(0); }

        .team-name {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin-bottom: 4px;
        }

        .team-role {
            font-size: 13px;
            color: var(--turmeric);
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 500;
        }

        /* ===== MENU HIGHLIGHT ===== */
        .menu-highlight {
            background: var(--deep-brown);
            padding: 120px 40px;
            position: relative;
            overflow: hidden;
        }

        .menu-highlight::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 10% 50%, rgba(232,88,26,0.2) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 50%, rgba(245,166,35,0.15) 0%, transparent 50%);
        }

        .menu-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 5;
        }

        .menu-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .menu-header .section-title {
            color: var(--cream);
        }

        .menu-header .section-label {
            color: var(--turmeric);
        }

        .menu-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .menu-card {
            background: rgba(253,246,236,0.05);
            border: 1px solid rgba(253,246,236,0.1);
            border-radius: 4px;
            padding: 40px 32px;
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
        }

        .menu-card:hover {
            background: rgba(232,88,26,0.15);
            border-color: rgba(232,88,26,0.4);
            transform: translateY(-6px);
        }

        .menu-card-emoji {
            font-size: 50px;
            margin-bottom: 20px;
            display: block;
        }

        .menu-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--cream);
            margin-bottom: 12px;
            font-weight: 700;
        }

        .menu-card p {
            font-size: 15px;
            color: rgba(253,246,236,0.6);
            line-height: 1.7;
            font-weight: 300;
        }

        .menu-tag {
            display: inline-block;
            margin-top: 16px;
            padding: 6px 16px;
            background: rgba(232,88,26,0.2);
            color: var(--turmeric);
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* ===== WHY CHOOSE US ===== */
        .why-section {
            background: var(--cream);
            padding: 120px 40px;
        }

        .why-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            align-items: center;
        }

        .why-list {
            list-style: none;
            margin-top: 40px;
        }

        .why-list li {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            padding: 24px 0;
            border-bottom: 1px solid rgba(44,24,16,0.08);
            transition: all 0.3s;
        }

        .why-list li:hover { padding-left: 10px; }

        .why-list li:last-child { border-bottom: none; }

        .why-check {
            width: 42px;
            height: 42px;
            min-width: 42px;
            background: linear-gradient(135deg, var(--saffron), var(--turmeric));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 6px 20px rgba(232,88,26,0.25);
        }

        .why-text h4 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--deep-brown);
            margin-bottom: 6px;
        }

        .why-text p {
            font-size: 14px;
            color: var(--warm-brown);
            line-height: 1.7;
            font-weight: 300;
        }

        .why-visual {
            position: relative;
        }

        .why-big-card {
            background: linear-gradient(135deg, var(--deep-brown), var(--warm-brown));
            border-radius: 4px;
            padding: 60px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .why-big-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(232,88,26,0.15) 0%, transparent 60%);
            animation: pulseBg 5s ease-in-out infinite;
        }

        @keyframes pulseBg {
            0%, 100% { transform: scale(0.8); opacity: 0.5; }
            50% { transform: scale(1.2); opacity: 1; }
        }

        .why-big-emoji {
            font-size: 80px;
            display: block;
            margin-bottom: 24px;
            position: relative;
            z-index: 2;
            animation: bounce 3s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .why-big-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: var(--cream);
            font-weight: 700;
            margin-bottom: 16px;
            position: relative;
            z-index: 2;
        }

        .why-big-desc {
            font-size: 16px;
            color: rgba(253,246,236,0.65);
            line-height: 1.8;
            position: relative;
            z-index: 2;
            font-weight: 300;
        }

        .why-small-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 16px;
        }

        .why-small-card {
            background: var(--ivory);
            padding: 28px 24px;
            border-radius: 4px;
            text-align: center;
            border-bottom: 3px solid var(--saffron);
            transition: transform 0.3s;
        }

        .why-small-card:hover { transform: translateY(-4px); }

        .why-small-card .icon { font-size: 28px; margin-bottom: 10px; display: block; }
        .why-small-card h5 { font-family: 'Playfair Display', serif; font-size: 15px; color: var(--deep-brown); font-weight: 700; margin-bottom: 6px; }
        .why-small-card p { font-size: 13px; color: var(--warm-brown); font-weight: 300; line-height: 1.5; }

        /* ===== TIMELINE ===== */
        .timeline-section {
            background: var(--ivory);
            padding: 120px 40px;
            position: relative;
            overflow: hidden;
        }

        .timeline-inner {
            max-width: 900px;
            margin: 0 auto;
        }

        .timeline-header { text-align: center; margin-bottom: 80px; }

        .timeline {
            position: relative;
            padding: 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--saffron), var(--gold), var(--saffron));
            transform: translateX(-50%);
        }

        .timeline-item {
            display: flex;
            justify-content: flex-end;
            padding-right: calc(50% + 50px);
            margin-bottom: 60px;
            position: relative;
        }

        .timeline-item:nth-child(even) {
            justify-content: flex-start;
            padding-right: 0;
            padding-left: calc(50% + 50px);
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 24px;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: var(--saffron);
            border-radius: 50%;
            border: 3px solid var(--cream);
            box-shadow: 0 0 0 3px var(--saffron);
            z-index: 5;
        }

        .timeline-content {
            background: white;
            padding: 30px 36px;
            border-radius: 4px;
            box-shadow: 0 4px 24px rgba(44,24,16,0.08);
            max-width: 340px;
            transition: transform 0.3s;
        }

        .timeline-content:hover { transform: scale(1.02); }

        .timeline-year {
            font-size: 12px;
            letter-spacing: 3px;
            color: var(--saffron);
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .timeline-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--deep-brown);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .timeline-content p {
            font-size: 14px;
            color: var(--warm-brown);
            line-height: 1.7;
            font-weight: 300;
        }

        /* ===== TESTIMONIALS ===== */
        .testimonial-section {
            background: var(--deep-brown);
            padding: 120px 40px;
            position: relative;
            overflow: hidden;
        }

        .testimonial-section::before {
            content: '"';
            position: absolute;
            top: -60px;
            left: 60px;
            font-family: 'Playfair Display', serif;
            font-size: 400px;
            color: rgba(232,88,26,0.08);
            line-height: 1;
            pointer-events: none;
        }

        .testimonial-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .testimonial-header { text-align: center; margin-bottom: 70px; }
        .testimonial-header .section-title { color: var(--cream); }
        .testimonial-header .section-label { color: var(--turmeric); }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .testimonial-card {
            background: rgba(253,246,236,0.05);
            border: 1px solid rgba(253,246,236,0.08);
            padding: 40px 32px;
            border-radius: 4px;
            position: relative;
            transition: all 0.4s;
        }

        .testimonial-card:hover {
            background: rgba(253,246,236,0.09);
            transform: translateY(-6px);
            border-color: rgba(232,88,26,0.3);
        }

        .stars {
            color: var(--turmeric);
            font-size: 18px;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .testimonial-card p {
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-style: italic;
            color: rgba(253,246,236,0.85);
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .reviewer {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .reviewer-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--saffron), var(--turmeric));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .reviewer-name {
            font-weight: 600;
            font-size: 15px;
            color: var(--cream);
        }

        .reviewer-loc {
            font-size: 13px;
            color: rgba(253,246,236,0.45);
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            background: var(--saffron);
            padding: 100px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(255,255,255,0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 50%, rgba(44,24,16,0.1) 0%, transparent 50%);
        }

        .cta-inner { position: relative; z-index: 5; max-width: 700px; margin: 0 auto; }

        .cta-eyebrow {
            font-family: 'Satisfy', cursive;
            font-size: 26px;
            color: rgba(255,255,255,0.8);
            margin-bottom: 16px;
        }

        .cta-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 900;
            color: white;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        .cta-desc {
            font-size: 18px;
            color: rgba(255,255,255,0.8);
            line-height: 1.7;
            margin-bottom: 50px;
            font-weight: 300;
        }

        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn-primary {
            padding: 16px 40px;
            background: var(--deep-brown);
            color: var(--cream);
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 8px 30px rgba(44,24,16,0.3);
        }

        .cta-btn-secondary {
            padding: 16px 40px;
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.6);
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .cta-btn-primary:hover, .cta-btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(44,24,16,0.25);
        }

        .cta-btn-secondary:hover { background: rgba(255,255,255,0.1); }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--charcoal);
            color: #fff;
            padding: 70px 40px 30px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 50px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 900;
            color: var(--saffron);
            margin-bottom: 16px;
        }

        .footer-section p {
            color: #888;
            font-size: 14px;
            line-height: 1.8;
            font-weight: 300;
        }

        .footer-section h4 {
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #aaa;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .footer-section a {
            display: block;
            color: #666;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 10px;
            transition: all 0.3s;
            font-weight: 300;
        }

        .footer-section a:hover { color: var(--saffron); padding-left: 6px; }

        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-icon:hover {
            background: var(--saffron);
            border-color: var(--saffron);
            transform: translateY(-3px);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-bottom p { font-size: 13px; color: #555; }
        .footer-bottom a { color: var(--saffron); text-decoration: none; }

        /* ===== SCROLL REVEAL ===== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .story-inner { grid-template-columns: 1fr; gap: 60px; }
            .values-grid { grid-template-columns: 1fr 1fr; }
            .team-grid { grid-template-columns: repeat(2, 1fr); }
            .why-inner { grid-template-columns: 1fr; gap: 60px; }
            .stats-inner { grid-template-columns: repeat(2, 1fr); }
            .menu-cards { grid-template-columns: 1fr 1fr; }
            .testimonial-grid { grid-template-columns: 1fr; max-width: 500px; margin: 0 auto; }
            .footer-container { grid-template-columns: 1fr 1fr; }
            .timeline::before { left: 20px; }
            .timeline-item, .timeline-item:nth-child(even) {
                padding-right: 0;
                padding-left: 60px;
                justify-content: flex-start;
            }
            .timeline-dot { left: 20px; }
        }

        @media (max-width: 768px) {
            .navbar { padding: 12px 16px; gap: 4px; flex-wrap: wrap; }
            .navbar a { font-size: 13px; padding: 6px 10px; }
            .btn-login, .btn-register, .account-btn { padding: 8px 14px; font-size: 13px; }
            .section, .story-section, .mission-section, .team-section,
            .menu-highlight, .why-section, .timeline-section,
            .testimonial-section, .cta-section { padding: 70px 20px; }
            .values-grid { grid-template-columns: 1fr; }
            .team-grid { grid-template-columns: 1fr 1fr; }
            .menu-cards { grid-template-columns: 1fr; }
            .stats-inner { grid-template-columns: 1fr 1fr; gap: 24px; }
            .stat-item::after { display: none; }
            .footer-container { grid-template-columns: 1fr; gap: 32px; }
            .img-placeholder { height: 350px; }
            .story-accent-box { width: 130px; height: 130px; bottom: -20px; right: -10px; }
            .story-accent-box .big-num { font-size: 40px; }
            .why-small-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <a href="index.php">🏠 Home</a>
    <a href="order.php">🍴 Menu</a>
    <a href="about.php" class="active">📘 About</a>
    <a href="contact.php">📞 Contact</a>
    <a href="feedback.php">⭐ Feedback</a>
    <a href="help.php">❓ Help</a>

    <?php if(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
        <div class="account">
            <button class="account-btn" id="accountBtn" onclick="toggleAccount()">
                👤 My Account <span class="arrow">▼</span>
            </button>
            <div class="account-menu" id="accountMenu">
                <a href="my_profile.php">🙋 My Profile</a>
                <a href="cart.php">🛒 Cart</a>
                <a href="my_orders.php">📦 My Orders</a>
                <a href="logout.php" class="logout">🚪 Logout</a>
            </div>
        </div>
    <?php else: ?>
        <a href="login.php" class="btn-login">🔒 Login</a>
        <a href="register.php" class="btn-register">📝 Register</a>
    <?php endif; ?>
</div>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-bg-pattern"></div>

    <!-- Mandala SVGs -->
    <svg class="hero-mandala" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="200" cy="200" r="190" stroke="#E8581A" stroke-width="1"/>
        <circle cx="200" cy="200" r="160" stroke="#E8581A" stroke-width="0.5"/>
        <circle cx="200" cy="200" r="130" stroke="#F5A623" stroke-width="1"/>
        <circle cx="200" cy="200" r="100" stroke="#E8581A" stroke-width="0.5"/>
        <circle cx="200" cy="200" r="70" stroke="#F5A623" stroke-width="1"/>
        <?php for($i = 0; $i < 12; $i++): $angle = $i * 30; ?>
        <line x1="200" y1="200" x2="<?= 200 + 190*cos(deg2rad($angle)) ?>" y2="<?= 200 + 190*sin(deg2rad($angle)) ?>" stroke="#E8581A" stroke-width="0.5"/>
        <?php endfor; ?>
        <?php for($i = 0; $i < 8; $i++): $a = $i * 45; ?>
        <ellipse cx="<?= 200 + 115*cos(deg2rad($a)) ?>" cy="<?= 200 + 115*sin(deg2rad($a)) ?>" rx="20" ry="8" fill="none" stroke="#F5A623" stroke-width="0.8" transform="rotate(<?= $a ?> <?= 200 + 115*cos(deg2rad($a)) ?> <?= 200 + 115*sin(deg2rad($a)) ?>)"/>
        <?php endfor; ?>
    </svg>

    <!-- Floating Particles -->
    <?php
    $emojis = ['🌶️','☕','🍛','🧆','🫓','🍵','🌿','⭐','✨'];
    for($i = 0; $i < 12; $i++):
        $em = $emojis[$i % count($emojis)];
        $left = rand(5, 95);
        $dur = rand(8, 18);
        $delay = rand(0, 10);
    ?>
    <span class="spice-particle" style="left:<?= $left ?>%; animation-duration:<?= $dur ?>s; animation-delay:-<?= $delay ?>s; font-size:<?= rand(16,28) ?>px;"><?= $em ?></span>
    <?php endfor; ?>

    <div class="hero-content">
        <div class="hero-eyebrow">Est. 2020 · Vita, Maharashtra</div>
        <h1 class="hero-title">
            SAMRAJ<br>
            <span>CAFE</span>
        </h1>
        <div class="hero-divider"></div>
        <p class="hero-subtitle">
            A place where every bite tells a story — crafted from fresh ingredients, 
            seasoned with tradition, and served with the warmth of home.
        </p>
        <div class="hero-scroll">
            <div class="scroll-line"></div>
            Discover Our Story
        </div>
    </div>
</section>

<!-- ===== STORY SECTION ===== -->
<section class="story-section">
    <div class="story-inner">
        <div class="story-image-wrap reveal">
            <div class="img-placeholder">
                🍽️
                <span>Samraj Cafe</span>
            </div>
            <div class="story-accent-box">
                <span class="big-num">5+</span>
                <span class="num-label">Years of<br>Excellence</span>
            </div>
            <div class="story-badge">🏆</div>
        </div>

        <div class="story-text reveal">
            <span class="section-label">Our Story</span>
            <h2 class="section-title">Born from a <em>Passion</em> for Authentic Flavors</h2>

            <p>
                <strong>SAMRAJ CAFE</strong> began as a dream in a small kitchen in Vita, Maharashtra. 
                Founded on the belief that great food is the greatest connector of people, 
                we set out to create a space where flavors of tradition meet modern comfort.
            </p>
            <p>
                From our humble beginnings serving neighborhood families, we've grown into 
                a beloved culinary destination — but our heart remains the same. Every dish 
                we serve carries the memory of those early days: the aroma of fresh spices, 
                the sound of a sizzling tawa, and the joy of feeding hungry souls.
            </p>
            <p>
                We source our ingredients locally, partner with trusted farmers, and prepare 
                everything fresh daily. No shortcuts. No compromises. Just honest, 
                soul-satisfying food cooked with intention and pride.
            </p>

            <div class="story-quote">
                <p>"Food is not just what we cook — it is who we are. Every plate is a promise."</p>
                <cite>— Samraj Family, Founders</cite>
            </div>
        </div>
    </div>
</section>

<!-- ===== STATS BAND ===== -->
<section class="stats-band">
    <div class="stats-inner">
        <div class="stat-item reveal">
            <span class="stat-icon">👨‍👩‍👧‍👦</span>
            <div class="stat-num">10K+</div>
            <div class="stat-label">Happy Customers</div>
        </div>
        <div class="stat-item reveal">
            <span class="stat-icon">🍽️</span>
            <div class="stat-num">85+</div>
            <div class="stat-label">Menu Items</div>
        </div>
        <div class="stat-item reveal">
            <span class="stat-icon">⭐</span>
            <div class="stat-num">4.9</div>
            <div class="stat-label">Average Rating</div>
        </div>
        <div class="stat-item reveal">
            <span class="stat-icon">📅</span>
            <div class="stat-num">5+</div>
            <div class="stat-label">Years Serving</div>
        </div>
    </div>
</section>

<!-- ===== MISSION / VALUES ===== -->
<section class="mission-section">
    <div class="mission-bg-text">SAMRAJ</div>
    <div class="mission-inner">
        <div class="mission-header reveal">
            <span class="section-label">What We Stand For</span>
            <h2 class="section-title">Our <em>Mission</em> & Core Values</h2>
        </div>

        <div class="values-grid">
            <div class="value-card reveal">
                <span class="value-number">01</span>
                <div class="value-icon-wrap">🌿</div>
                <h3>Fresh, Always</h3>
                <p>We procure fresh ingredients every morning. Our commitment to freshness means no frozen shortcuts — just vibrant, wholesome food prepared with care throughout the day.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-number">02</span>
                <div class="value-icon-wrap">🤝</div>
                <h3>Warm Hospitality</h3>
                <p>Every guest deserves to feel at home. Our staff is trained not just in service, but in warmth — ensuring every visit leaves you with a smile and a full heart.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-number">03</span>
                <div class="value-icon-wrap">💰</div>
                <h3>Honest Pricing</h3>
                <p>Great food shouldn't be a luxury. We price our menu fairly, believing that quality meals cooked with love should be accessible to every family in our community.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-number">04</span>
                <div class="value-icon-wrap">🧼</div>
                <h3>Impeccable Hygiene</h3>
                <p>Our kitchen and dining areas maintain the highest standards of cleanliness. We follow strict food safety protocols to ensure every dish is safe and healthy.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-number">05</span>
                <div class="value-icon-wrap">🌍</div>
                <h3>Community First</h3>
                <p>We are proudly local. We support local farmers, employ from the neighborhood, and invest in the community that has made us who we are today.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-number">06</span>
                <div class="value-icon-wrap">🔥</div>
                <h3>Authentic Recipes</h3>
                <p>Our recipes are rooted in tradition and passed through generations. We never compromise on authenticity — every dish is a tribute to Maharashtra's rich culinary heritage.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== MENU HIGHLIGHTS ===== -->
<section class="menu-highlight">
    <div class="menu-inner">
        <div class="menu-header reveal">
            <span class="section-label">A Taste of What Awaits</span>
            <h2 class="section-title">What's <em>On Our Menu</em></h2>
        </div>

        <div class="menu-cards">
            <div class="menu-card reveal">
                <span class="menu-card-emoji">☕</span>
                <h3>Beverages & Chai</h3>
                <p>From our signature cutting chai to cold brew coffees and fresh fruit shakes — the perfect companion for every mood and moment.</p>
                <span class="menu-tag">Bestseller</span>
            </div>
            <div class="menu-card reveal">
                <span class="menu-card-emoji">🍛</span>
                <h3>Rice & Curries</h3>
                <p>Authentic Maharashtrian thalis, fragrant biryanis, and slow-simmered curries that carry the soul of home cooking in every spoonful.</p>
                <span class="menu-tag">Chef's Pick</span>
            </div>
            <div class="menu-card reveal">
                <span class="menu-card-emoji">🍕</span>
                <h3>Snacks & Fast Food</h3>
                <p>Crispy vada pav, loaded sandwiches, freshly made pizzas, and more — our snacks menu will satisfy every craving without breaking the bank.</p>
                <span class="menu-tag">Quick Bites</span>
            </div>
            <div class="menu-card reveal">
                <span class="menu-card-emoji">🍰</span>
                <h3>Desserts</h3>
                <p>Sweet endings made with love — from traditional mithai to creamy ice creams and rich pastries. The perfect finale to your Samraj experience.</p>
                <span class="menu-tag">Must Try</span>
            </div>
            <div class="menu-card reveal">
                <span class="menu-card-emoji">🥗</span>
                <h3>Healthy Bowls</h3>
                <p>Nutritious salads, grain bowls, and fresh juices curated for the health-conscious guest. Flavourful eating that fuels your day the right way.</p>
                <span class="menu-tag">Healthy</span>
            </div>
            <div class="menu-card reveal">
                <span class="menu-card-emoji">🎉</span>
                <h3>Catering & Events</h3>
                <p>Planning a celebration? We offer full catering packages for birthdays, corporate events, and family functions — bringing the Samraj magic to your table.</p>
                <span class="menu-tag">Book Now</span>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHY CHOOSE US ===== -->
<section class="why-section">
    <div class="why-inner">
        <div class="reveal">
            <span class="section-label">Why Samraj</span>
            <h2 class="section-title">Reasons <em>You'll Love</em> Us</h2>
            <ul class="why-list">
                <li>
                    <span class="why-check">🌿</span>
                    <div class="why-text">
                        <h4>Farm-Fresh Ingredients</h4>
                        <p>We partner with local farmers in Sangli district to bring the freshest produce to your plate every single day.</p>
                    </div>
                </li>
                <li>
                    <span class="why-check">👨‍🍳</span>
                    <div class="why-text">
                        <h4>Expert Chefs with Heart</h4>
                        <p>Our culinary team blends traditional knowledge with modern technique, creating dishes that are both comforting and exciting.</p>
                    </div>
                </li>
                <li>
                    <span class="why-check">⚡</span>
                    <div class="why-text">
                        <h4>Fast & Reliable Service</h4>
                        <p>Whether dine-in or delivery, we respect your time. Efficient service without ever compromising on quality.</p>
                    </div>
                </li>
                <li>
                    <span class="why-check">🛡️</span>
                    <div class="why-text">
                        <h4>Safe & Hygienic Prep</h4>
                        <p>Food safety is non-negotiable. Our kitchen is FSSAI-compliant and undergoes regular cleanliness audits.</p>
                    </div>
                </li>
                <li>
                    <span class="why-check">💳</span>
                    <div class="why-text">
                        <h4>Easy Online Ordering</h4>
                        <p>Browse our full menu, place orders, and track deliveries from the comfort of your home — simple, fast, and secure.</p>
                    </div>
                </li>
            </ul>
        </div>

        <div class="why-visual reveal">
            <div class="why-big-card">
                <span class="why-big-emoji">👨‍🍳</span>
                <div class="why-big-title">Cooked with Love</div>
                <p class="why-big-desc">Every dish at Samraj Cafe is more than a meal — it's a moment of care, crafted to make you feel at home, wherever you are.</p>
            </div>
            <div class="why-small-cards">
                <div class="why-small-card">
                    <span class="icon">🚚</span>
                    <h5>Fast Delivery</h5>
                    <p>10 AM – 9 PM doorstep delivery</p>
                </div>
                <div class="why-small-card">
                    <span class="icon">📍</span>
                    <h5>Vita, Sangli</h5>
                    <p>Proudly serving our hometown</p>
                </div>
                <div class="why-small-card">
                    <span class="icon">📞</span>
                    <h5>Always Available</h5>
                    <p>Mon–Sun, 9 AM – 10 PM</p>
                </div>
                <div class="why-small-card">
                    <span class="icon">♻️</span>
                    <h5>Eco Packaging</h5>
                    <p>Sustainable, earth-friendly</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TIMELINE ===== -->
<section class="timeline-section">
    <div class="timeline-inner">
        <div class="timeline-header reveal">
            <span class="section-label">Our Journey</span>
            <h2 class="section-title">The <em>Samraj</em> Story</h2>
        </div>

        <div class="timeline">
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2020</div>
                    <h3>The First Flame 🔥</h3>
                    <p>Samraj Cafe opens its doors on a quiet street in Vita with a small team, a big dream, and a menu of 15 lovingly crafted dishes.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2021</div>
                    <h3>Community Recognition ⭐</h3>
                    <p>Word spreads fast. Samraj becomes Vita's most talked-about eatery, beloved by families and college students alike for its honest pricing and quality.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2022</div>
                    <h3>Menu Expansion 🍛</h3>
                    <p>We grow our menu to 85+ items, adding a dedicated desserts section, special thali combos, and seasonal specials inspired by Maharashtra's festivals.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2023</div>
                    <h3>Going Digital 📱</h3>
                    <p>Our online ordering system launches, bringing the Samraj experience to doorsteps across Vita and surrounding villages. 1000+ orders in the first month.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2024 – Today</div>
                    <h3>Growing Stronger 🚀</h3>
                    <p>10,000+ happy customers, catering services launched, and a brand-new dining hall. The journey continues — and the best is yet to come.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonial-section">
    <div class="testimonial-inner">
        <div class="testimonial-header reveal">
            <span class="section-label">What People Say</span>
            <h2 class="section-title">Voices of Our <em>Happy Guests</em></h2>
        </div>

        <div class="testimonial-grid">
            <div class="testimonial-card reveal">
                <div class="stars">★★★★★</div>
                <p>"The food at Samraj Cafe is outstanding. The misal pav is the best I've ever had — it reminds me of my grandmother's cooking. Truly a gem in Vita!"</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">👩</div>
                    <div>
                        <div class="reviewer-name">Priya Shinde</div>
                        <div class="reviewer-loc">📍 Vita, Sangli</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal">
                <div class="stars">★★★★★</div>
                <p>"Fast delivery, hot food, and always fresh. I order from Samraj at least 3 times a week. Their chai is absolutely addictive — I can't start my mornings without it."</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">👨</div>
                    <div>
                        <div class="reviewer-name">Rahul Patil</div>
                        <div class="reviewer-loc">📍 Sangli District</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal">
                <div class="stars">★★★★★</div>
                <p>"We hired Samraj for our family function and they were incredible. The food was delicious, presentation was beautiful, and the team was so professional."</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">👩‍💼</div>
                    <div>
                        <div class="reviewer-name">Sunita More</div>
                        <div class="reviewer-loc">📍 Islampur, Sangli</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TEAM ===== -->
<section class="team-section">
    <div class="team-inner">
        <div class="team-header">
            <div class="reveal">
                <span class="section-label">The People Behind Every Plate</span>
                <h2 class="section-title">Meet Our <em>Team</em></h2>
            </div>
        </div>

        <div class="team-grid">
            <!-- ✅ Replace src="images/samraj.jpg" with your actual image path -->
            <div class="team-card reveal">
                <img class="team-photo" src="images/samraj.jpg" alt="Samraj Chavan"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="team-placeholder" style="display:none; position:absolute; inset:0;">
                    <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                        <rect width="200" height="240" fill="#3D1F14"/>
                        <circle cx="100" cy="85" r="45" fill="#6B3A2A"/>
                        <ellipse cx="100" cy="195" rx="65" ry="50" fill="#6B3A2A"/>
                        <circle cx="100" cy="85" r="38" fill="#8B5A42"/>
                        <text x="100" y="220" text-anchor="middle" fill="#E8581A" font-size="11" font-family="sans-serif" letter-spacing="2">HEAD CHEF</text>
                    </svg>
                </div>
                <div class="team-info">
                    <div class="team-name">Samraj Chavan</div>
                    <div class="team-role">Founder & Head Chef</div>
                </div>
            </div>

            <!-- ✅ Replace src="images/sanika.jpg" with your actual image path -->
            <div class="team-card reveal">
                <img class="team-photo" src="images/sanika.jpg" alt="Sanika Chavan"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="team-placeholder" style="display:none; position:absolute; inset:0;">
                    <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                        <rect width="200" height="240" fill="#3D1F14"/>
                        <circle cx="100" cy="85" r="45" fill="#6B3A2A"/>
                        <ellipse cx="100" cy="195" rx="65" ry="50" fill="#6B3A2A"/>
                        <circle cx="100" cy="85" r="38" fill="#C49A7A"/>
                        <text x="100" y="220" text-anchor="middle" fill="#E8581A" font-size="11" font-family="sans-serif" letter-spacing="2">OPERATIONS</text>
                    </svg>
                </div>
                <div class="team-info">
                    <div class="team-name">Sanika Chavan</div>
                    <div class="team-role">Operations Manager</div>
                </div>
            </div>

            <!-- ✅ Replace src="images/ravi.jpg" with your actual image path -->
            <div class="team-card reveal">
                <img class="team-photo" src="images/ravi.jpg" alt="Ravi Jadhav"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="team-placeholder" style="display:none; position:absolute; inset:0;">
                    <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                        <rect width="200" height="240" fill="#3D1F14"/>
                        <circle cx="100" cy="85" r="45" fill="#6B3A2A"/>
                        <ellipse cx="100" cy="195" rx="65" ry="50" fill="#6B3A2A"/>
                        <circle cx="100" cy="85" r="38" fill="#8B5A42"/>
                        <text x="100" y="220" text-anchor="middle" fill="#E8581A" font-size="11" font-family="sans-serif" letter-spacing="2">SENIOR COOK</text>
                    </svg>
                </div>
                <div class="team-info">
                    <div class="team-name">Ravi Jadhav</div>
                    <div class="team-role">Senior Cook</div>
                </div>
            </div>

            <!-- ✅ Replace src="images/kavita.jpg" with your actual image path -->
            <div class="team-card reveal">
                <img class="team-photo" src="images/kavita.jpg" alt="Kavita Patil"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="team-placeholder" style="display:none; position:absolute; inset:0;">
                    <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                        <rect width="200" height="240" fill="#3D1F14"/>
                        <circle cx="100" cy="85" r="45" fill="#6B3A2A"/>
                        <ellipse cx="100" cy="195" rx="65" ry="50" fill="#6B3A2A"/>
                        <circle cx="100" cy="85" r="38" fill="#C49A7A"/>
                        <text x="100" y="220" text-anchor="middle" fill="#E8581A" font-size="11" font-family="sans-serif" letter-spacing="2">CUSTOMER CARE</text>
                    </svg>
                </div>
                <div class="team-info">
                    <div class="team-name">Kavita Patil</div>
                    <div class="team-role">Customer Service</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta-section">
    <div class="cta-inner">
        <div class="cta-eyebrow">Ready to Experience Samraj?</div>
        <h2 class="cta-title">Come, Eat, and Feel at Home</h2>
        <p class="cta-desc">Whether you dine in, order online, or call us for catering — we promise an experience that warms the soul and satisfies the appetite.</p>
        <div class="cta-buttons">
            <a href="order.php" class="cta-btn-primary">🍽️ View Our Menu</a>
            <a href="contact.php" class="cta-btn-secondary">📞 Get in Touch</a>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <div class="footer-logo">SAMRAJ CAFE</div>
            <p>Your trusted source for authentic Maharashtrian cuisine. Fresh food, warm service, and honest prices — every single day.</p>
            <p style="margin-top:12px;">📍 Vita, Sangli, Maharashtra, India</p>
            <div class="social-icons">
                <a href="#" class="social-icon">📘</a>
                <a href="#" class="social-icon">📷</a>
                <a href="#" class="social-icon">🐦</a>
                <a href="#" class="social-icon">🔗</a>
            </div>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <a href="index.php">🏠 Home</a>
            <a href="order.php">🍽️ Full Menu</a>
            <a href="cart.php">🛒 My Cart</a>
            <a href="my_orders.php">📦 Order History</a>
            <a href="contact.php">📞 Contact Us</a>
        </div>
        <div class="footer-section">
            <h4>Contact</h4>
            <p>📱 +91 7498151312</p>
            <p style="margin-top:8px;">📱 +91 9309926626</p>
            <p style="margin-top:8px;">📧 sanikachavan364@gmail.com</p>
            <p style="margin-top:8px;">⏰ Mon–Sun: 9 AM – 10 PM</p>
            <p style="margin-top:8px;">🚚 Delivery: 10 AM – 9 PM</p>
        </div>
        <div class="footer-section">
            <h4>Information</h4>
            <a href="about.php">About Us</a>
            <a href="#">Delivery Info</a>
            <a href="feedback.php">Leave Feedback</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">FAQ</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2026 Samraj Cafe. All Rights Reserved. Made with ❤️ in Vita, Maharashtra.</p>
        <p>Designed for <a href="#">Samraj Cafe</a></p>
    </div>
</footer>

<script>
    // Account dropdown
    function toggleAccount() {
        const menu = document.getElementById('accountMenu');
        const btn = document.getElementById('accountBtn');
        if (menu) menu.classList.toggle('show');
        if (btn) btn.classList.toggle('active');
    }

    window.addEventListener('click', function(e) {
        if (!e.target.closest('.account')) {
            const menu = document.getElementById('accountMenu');
            const btn = document.getElementById('accountBtn');
            if (menu) menu.classList.remove('show');
            if (btn) btn.classList.remove('active');
        }
    });

    // Scroll reveal
    const revealEls = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, i * 80);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

    revealEls.forEach(el => observer.observe(el));

    // Counter animation for stats
    function animateCounter(el, target, suffix = '') {
        let current = 0;
        const increment = target / 60;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                el.textContent = target + suffix;
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(current) + suffix;
            }
        }, 25);
    }

    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const nums = entry.target.querySelectorAll('.stat-num');
                nums.forEach(num => {
                    const text = num.textContent;
                    const match = text.match(/(\d+\.?\d*)(.*)/);
                    if (match) {
                        const val = parseFloat(match[1]);
                        const suffix = match[2];
                        num.textContent = '0' + suffix;
                        animateCounter(num, val, suffix);
                    }
                });
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    const statsBand = document.querySelector('.stats-band');
    if (statsBand) statsObserver.observe(statsBand);
</script>

</body>
</html>