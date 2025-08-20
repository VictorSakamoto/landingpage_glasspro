<!doctype html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1" />
        <title>GlassPro Service</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
          --bg: #f7f7fb;
          --card: #ffffff;
          --ink: #1e1e2a;
          --muted: #5a5a6b;
          --brand1: #7c3aed;  
          --brand2: #ec4899;  
          --shadow: 0 10px 30px rgba(22, 22, 36, .08);
          --radius: 18px;
          --space: clamp(16px, 3vw, 32px);
          --maxw: 1120px;
        }
        
        * {
          box-sizing: border-box;
          margin: 0;
          padding: 0;
        }
        
        body {
          font-family: "Inter", sans-serif;
          background: var(--bg);
          color: var(--ink);
          line-height: 1.6;
        }
        
        .wrap {
          max-width: var(--maxw);
          margin: 0 auto;
          padding: calc(var(--space) * 1.25);
          padding-top: calc(var(--space) * 1.25 + 80px); /* ajusta conforme a altura do header */
          display: grid;
          gap: var(--space);
        }
        
        /* Menu Desktop */
        header {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          background: #454545;
          color: #fff;
          z-index: 1000;
          box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar {
          display: flex;
          justify-content: space-between;
          align-items: center;
          max-width: var(--maxw);
          margin: 0 auto;
          padding: 16px;
        }
        .navbar .logo {
          font-weight: 800;
          font-size: 24px;
          color: var(--brand1);
        }
        .navbar ul {
          display: flex;
          gap: 24px;
          list-style: none;
        }
        .navbar ul li a {
          text-decoration: none;
          color: var(--card);
          font-weight: 600;
          transition: color .3s;
        }
        .navbar ul li a:hover {
          color: var(--brand2);
        }
        
        /* Hamburger Mobile */
        .hamburger {
          display: none;
          flex-direction: column;
          gap: 5px;
          cursor: pointer;
        }
        .hamburger span {
          display: block;
          width: 25px;
          height: 3px;
          background: var(--card);
          border-radius: 2px;
          transition: .3s;
        }
        @media(max-width:880px) {
          .navbar ul { display: none; }
          .hamburger { display: flex; }
        }
        
        /* Menu Lateral Mobile */
        .mobile-menu {
          position: fixed;
          top: 0;
          left: -250px;
          width: 250px;
          height: 100%;
          background: #454545;
          box-shadow: 2px 0 12px rgba(0,0,0,.2);
          padding: 40px 20px;
          transition: left .3s;
          display: flex;
          flex-direction: column;
          gap: 16px;
        }
        .mobile-menu a {
          text-decoration: none;
          color: #fff;
          font-weight: 600;
          font-size: 18px;
        }
        .mobile-menu.show { left: 0; }
        
        .close-btn {
          position: absolute;
          top: 10px;
          right: 10px;
          background: none;
          border: none;
          color: #fff;
          font-size: 28px;
          cursor: pointer;
          padding: 4px;
        }
        .close-btn img {
          width: 24px;
          height: 24px;
        }
        
        #menu-toggle:checked ~ .mobile-menu { left: 0; }
        
        /* Fullbanner */
        .fullbanner {
          position: relative;
          width: 100%;
          overflow: hidden;
          margin-top: 80px;
        }
        .fullbanner img {
          width: 100%;
          height: auto;
          display: block;
        }
        .fullbanner .banner-text {
          position: absolute;
          top: 50%;
          left: 50%;
          transform: translate(-50%,-50%);
          color: #fff;
          text-align: center;
        }
        .fullbanner .banner-text h1 {
          font-size: clamp(24px,5vw,48px);
          font-weight: 800;
          background: linear-gradient(90deg,var(--brand1),var(--brand2));
          -webkit-background-clip: text;
          color: transparent;
        }
        .fullbanner .banner-text p {
          font-size: clamp(14px,2vw,20px);
          color: #fff;
          max-width: 500px;
          margin: 8px auto 0;
        }
        
        /* Sobre */
        .about-glasspro {
          text-align: center;
          padding: 40px 20px;
          background: #d3d3d3;
        }
        .about-glasspro h1 {
          font-size: clamp(28px, 4vw, 42px);
          font-weight: 600;
          line-height: 1.6;
          background: linear-gradient(90deg, var(--brand1), var(--brand2));
          margin-bottom: 16px;
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          background-clip: text;
        }
        
        /* Cards */
        .card {
          background: var(--card);
          border-radius: var(--radius);
          box-shadow: var(--shadow);
          overflow: hidden;
        }
        .hero {
          display: grid;
          grid-template-columns: 1fr 1fr;
        }
        .hero__media {
          display: flex;
          justify-content: center;
          align-items: center;
          padding: 10px;
          background: #f0f0f5;
        }
        .hero__media img {
          max-width: 100%;
          height: auto;
          max-height: 300px;
          border-radius: 10px;
          object-fit: cover;
        }
        .hero__content {
          padding: clamp(22px, 4vw, 42px);
          display: flex;
          align-items: center;
        }
        h1 {
          font-weight: 800;
          line-height: 1.18;
          font-size: clamp(26px, 3.2vw, 36px);
          margin-bottom: 12px;
        }
        .gradient {
          background: linear-gradient(90deg, var(--brand1), var(--brand2));
          -webkit-background-clip: text;
          background-clip: text;
          color: transparent;
        }
        .lead {
          color: var(--muted);
          font-size: clamp(15px, 1.5vw, 18px);
        }
        .content {
          padding: clamp(22px, 4vw, 42px);
          display: grid;
          gap: clamp(18px, 2.4vw, 28px);
        }
        .benefits {
          display: grid;
          gap: 16px;
        }
        .benefit {
          display: flex;
          align-items: flex-start;
          gap: 14px;
          padding: 14px;
          border: 1px solid #ececf3;
          border-radius: 10px;
          background: #fff;
          transition: 0.2s;
        }
        .benefit:hover {
          transform: translateY(-2px);
          box-shadow: 0 8px 22px rgba(22,22,36,.06);
          border-color: #e6e2ff;
        }
        .bullet {
          min-width: 28px;
          height: 28px;
          border-radius: 6px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-weight: bold;
          color: #fff;
          background: linear-gradient(135deg, var(--brand1), var(--brand2));
        }
        .benefit h3 { margin-bottom: 4px; font-size: 17px; }
        .benefit p { color: var(--muted); font-size: 15px; }
        .check { color: green; font-size: 20px; margin-top: 2px; }
        @media (max-width: 880px){ .hero { grid-template-columns: 1fr; } }
        
        /* Details */
        details { position: relative; }
        details summary {
          list-style: none;
          cursor: pointer;
          display: block;
          padding-right: 30px;
        }
        details summary::-webkit-details-marker { display: none; }
        details summary::after {
          content: "▼";
          position: absolute;
          bottom: 10px;
          right: 15px;
          font-size: 18px;
          color: var(--brand1);
          transition: transform 0.3s;
        }
        details[open] summary::after {
          content: "▲";
          transform: rotate(0deg);
        }
        details .content {
          max-height: 0;
          overflow: hidden;
          opacity: 0;
          transition: max-height 0.4s ease, opacity 0.4s ease;
        }
        details[open] .content {
          max-height: 2000px;
          opacity: 1;
        }
        
        /* Rodapé */
        .site-footer {
          background: var(--brand1);
          color: #fff;
          padding: clamp(24px, 4vw, 48px) 0;
          margin-top: 40px;
        }
        .footer-wrap {
          max-width: var(--maxw);
          margin: 0 auto;
          display: grid;
          gap: 24px;
          grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
          align-items: center;
        }
        .footer-info h3 { font-size: 20px; margin-bottom: 6px; }
        .footer-info p { color: rgba(255,255,255,0.85); font-size: 14px; }
        .footer-links a {
          display: block;
          color: #fff;
          text-decoration: none;
          margin-bottom: 6px;
          transition: color 0.3s;
        }
        .footer-links a:hover { color: var(--brand2); }
        .footer-contact {
          display: flex;
          flex-direction: column;
          align-items: flex-start;
          gap: 8px;
        }
        .whatsapp-footer {
          display: flex;
          align-items: center;
          gap: 6px;
          background: #25d366;
          color: #fff;
          padding: 6px 12px;
          border-radius: 8px;
          font-weight: 600;
          text-decoration: none;
          transition: background 0.3s;
        }
        .whatsapp-footer img {
          width: 20px;
          height: 20px;
        }
        .whatsapp-footer:hover { background: #1ebe57; }
        .footer-contact p {
          font-size: 12px;
          color: rgba(255,255,255,0.7);
          margin-top: 6px;
        }
        
        /* Extras */
        html { scroll-behavior: smooth; }
        .highlight {
          animation: blink 1s ease;
          border: 2px solid #ec4899;
          border-radius: 12px;
        }
        @keyframes blink {
          0%,100% { background: transparent; }
          50% { background: rgba(255,255,0,0.4); }
        }
        #localizacao {
          margin-top: 40px;
          text-align: center;
        }
        #localizacao h2 {
          font-size: 24px;
          color: var(--brand1);
          margin-bottom: 16px;
        }
        .map-container iframe {
          width: 100%;
          border-radius: 12px;
        }
    </style>
    </head>

    <body>
      <header>
        <div class="navbar">
          <div class="logo">
            <a href="#home">
              <img src="https://uploads.onecompiler.io/43tt47fcf/43u3vzu4z/Logo%20Glass%20Pro%20(1).png" alt="Logo" style="height:50px;">
            </a>
          </div>
          <ul class="menu-desktop">
            <li><a href="#home">Home</a></li>
            <li><a href="#vidro-arquitetonico">Vidro Arquitetônico</a></li>
            <li><a href="#vidro-automotivo">Vidro Automotivo</a></li>
            <li><a href="#produto-aplicacao">Produto & Aplicação</a></li>
          </ul>
          <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
          </div>
        </div>
    
        <nav class="mobile-menu" id="mobileMenu">
          <button id="closeMenu" class="close-btn">✕</button>
          <a style="color: #b23e7b;">GlassPro</a>
          <a href="#home">Home</a>
          <a href="#vidro-arquitetonico">Vidro Arquitetônico</a>
          <a href="#vidro-automotivo">Vidro Automotivo</a>
          <a href="#produto-aplicacao">Produto & Aplicação</a>
        </nav>
      </header>
    <script>
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenu = document.getElementById('closeMenu');
    
    // Abre/fecha o menu ao clicar no hamburger
    hamburger.addEventListener('click', () => {
      mobileMenu.classList.toggle('show');
    });
    
    // Fecha o menu ao clicar no "X"
    closeMenu.addEventListener('click', () => {
      mobileMenu.classList.remove('show');
    });
    
    // Fecha o menu e rola para a seção ao clicar em um link
    const links = document.querySelectorAll('.menu-mobile a');
    links.forEach(link => {
      link.addEventListener('click', e => {
        e.preventDefault();
        const target = document.querySelector(link.getAttribute('href'));
        if(target){
          // rola suavemente até a seção
          target.scrollIntoView({behavior: 'smooth', block: 'start'});
          // efeito de piscar
          target.classList.add('highlight');
          setTimeout(() => target.classList.remove('highlight'), 1000);
          // fecha o menu após pequena pausa
          setTimeout(() => mobileMenu.classList.remove('show'), 500);
        }
      });
    });
    </script>
    </body>
    
    
