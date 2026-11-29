<?php
// Page /offres — vraie page server-rendered, servie par index.php quand $page === 'offres'.
// Elle a son propre <head> et ses propres balises Open Graph pour l'aperçu LinkedIn.
?>
<!DOCTYPE html>

<html lang="fr">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <!-- SEO -->
  <title>Offres sécurité web — audit &amp; Quick Check | Pascal Reynier</title>
  <meta content="Quick Check à 90 € et audits de sécurité web (Flash, Essentiel, Complet) pour TPE, PME, associations et startups. Un double regard développeur + sécurité : je lis le code, je ne me contente pas de lancer un scanner." name="description" />
  <meta content="Pascal Reynier" name="author" />
  <meta content="index, follow" name="robots" />
  <!-- Canonical -->
  <link href="https://pascalreynier.fr/offres" rel="canonical" />
  <!-- Hreflang -->
  <link href="https://pascalreynier.fr/offres" hreflang="fr" rel="alternate" />
  <link href="https://pascalreynier.fr/offres" hreflang="x-default" rel="alternate" />
  <!-- Open Graph -->
  <meta content="website" property="og:type" />
  <meta content="Offres sécurité web — audit &amp; Quick Check | Pascal Reynier" property="og:title" />
  <meta content="Quick Check à 90 € et audits de sécurité web (Flash, Essentiel, Complet) pour petites structures. Testez votre site en moins de 2 minutes." property="og:description" />
  <meta content="https://pascalreynier.fr/offres" property="og:url" />
  <meta content="https://pascalreynier.fr/asset/logoPr.png" property="og:image" />
  <!-- Twitter Card -->
  <meta content="summary_large_image" name="twitter:card" />
  <meta content="Offres sécurité web — audit &amp; Quick Check | Pascal Reynier" name="twitter:title" />
  <meta content="Quick Check à 90 € et audits de sécurité web pour TPE, PME et startups. Double regard développeur + sécurité." name="twitter:description" />
  <meta content="https://pascalreynier.fr/asset/logoPr.png" name="twitter:image" />
  <!-- Performance -->
  <link as="style" href="styles/css/main.css" rel="preload" />
  <link as="image" href="asset/ProfilePic.jpg" rel="preload" />
  <!-- Favicon -->
  <link href="asset/favicon.png" rel="icon" type="image/png" />
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
  <!-- Font Awesome -->
  <link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" referrerpolicy="no-referrer" rel="stylesheet">
  <!-- Main CSS -->
  <link href="styles/css/main.css" rel="stylesheet" />
  <!-- Script -->
  <script defer="" src="javascript/script.js"></script>
  <!-- Schema.org -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "serviceType": "Audit de sécurité web",
      "provider": {
        "@type": "Person",
        "name": "Pascal Reynier",
        "url": "https://pascalreynier.fr/"
      },
      "areaServed": "FR",
      "url": "https://pascalreynier.fr/offres",
      "offers": {
        "@type": "Offer",
        "name": "Quick Check",
        "price": "90",
        "priceCurrency": "EUR"
      }
    }
  </script>
</head>

<body>
  <header class="header-website">
    <nav aria-label="Navigation principale" class="navbar">
      <a class="brand" href="/">
        <img alt="Portrait de Pascal Reynier" loading="lazy" src="asset/ProfilePic.jpg" />
        <div class="brand-details">
          <span class="brand-name">Pascal Reynier</span>
        </div>
      </a>
      <div class="menu">
        <input class="menu-input" id="menu-toggle" type="checkbox" />
        <label class="menu-input-label" for="menu-toggle"><i class="fa-solid fa-bars"></i></label>
        <div class="dropdown-menu">
          <ul class="nav-links">
            <li class="nav-link"><a href="/accueil">Accueil <i class="fa-solid fa-arrow-right"></i></a></li>
            <li class="nav-link"><a href="/a-propos">Approche <i class="fa-solid fa-arrow-right"></i></a></li>
            <li class="nav-link"><a href="/competences">Compétences <i class="fa-solid fa-arrow-right"></i></a></li>
            <li class="nav-link"><a href="/experiences">Expériences <i class="fa-solid fa-arrow-right"></i></a></li>
            <li class="nav-link"><a href="/travaux">Travaux <i class="fa-solid fa-arrow-right"></i></a></li>
            <li class="nav-link"><a href="/offres">Offres <i class="fa-solid fa-arrow-right"></i></a></li>
            <li class="nav-link"><a href="/parcours">Parcours <i class="fa-solid fa-arrow-right"></i></a></li>
            <li class="nav-link"><a href="/contact">Contact <i class="fa-solid fa-arrow-right"></i></a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main>
    <section class="section-display section-offers" id="offres">
      <div class="section-heading">
        <span class="eyebrow">Offres &amp; prestations</span>
        <h1>Sécuriser votre application web</h1>
        <p>Un double regard développeur + sécurité : je lis le code, je ne me contente pas de lancer un scanner. Du premier diagnostic rapide à l'audit complet, à hauteur d'une structure à taille humaine.</p>
      </div>
      <div class="feature-grid">
        <article class="feature-card">
          <div class="experience-meta"><span class="badge">Offre de lancement</span><span class="badge">90 €</span></div>
          <h2>Quick Check</h2>
          <p>Premier diagnostic de sécurité, vu de l'extérieur, sans accès au code. Rapport clair d'une page avec vos 3 priorités, livré sous 48 h.</p>
          <ul>
            <li><i class="fa-solid fa-lock"></i> HTTPS, certificat et cookies</li>
            <li><i class="fa-solid fa-shield-halved"></i> En-têtes de sécurité</li>
            <li><i class="fa-solid fa-triangle-exclamation"></i> Fuites d'information et librairies obsolètes</li>
          </ul>
        </article>
        <article class="feature-card">
          <div class="experience-meta"><span class="badge">Flash</span><span class="badge">~1 jour</span></div>
          <h2>Audit Flash</h2>
          <p>Un premier regard outillé avant d'aller plus loin, idéal au lancement d'un projet ou d'un MVP.</p>
          <ul>
            <li><i class="fa-solid fa-bolt"></i> Scan outillé (Semgrep, Trivy) et OWASP Top 10 en surface</li>
            <li><i class="fa-solid fa-list-ol"></i> Rapport synthétique, failles classées par criticité</li>
            <li><i class="fa-solid fa-video"></i> Restitution de 20-30 min en visio</li>
          </ul>
        </article>
        <article class="feature-card">
          <div class="experience-meta"><span class="badge">Cœur de l'offre</span><span class="badge">~1 semaine</span></div>
          <h2>Audit Essentiel</h2>
          <p>Pour une application en production, avec de vrais utilisateurs et des données à protéger.</p>
          <ul>
            <li><i class="fa-solid fa-code"></i> Revue manuelle du code et des zones à risque</li>
            <li><i class="fa-solid fa-database"></i> Tests injections SQL, contrôle d'accès et authentification</li>
            <li><i class="fa-solid fa-file-lines"></i> Rapport détaillé : faille, reproduction, correctif</li>
            <li><i class="fa-solid fa-list-check"></i> Restitution en visio pour prioriser ensemble</li>
          </ul>
        </article>
        <article class="feature-card">
          <div class="experience-meta"><span class="badge">Complet</span><span class="badge">~2 semaines</span></div>
          <h2>Audit Complet</h2>
          <p>Pour des données sensibles (paiement, données personnelles) ou un audit avant un gros client.</p>
          <ul>
            <li><i class="fa-solid fa-layer-group"></i> Tout l'Audit Essentiel inclus</li>
            <li><i class="fa-solid fa-bug"></i> Tests d'intrusion ciblés sur les points sensibles</li>
            <li><i class="fa-solid fa-screwdriver-wrench"></i> Accompagnement aux correctifs</li>
            <li><i class="fa-solid fa-rotate-right"></i> Contre-vérification après vos corrections (sous 30 j)</li>
          </ul>
        </article>
      </div>
      <div class="skill-tags">
        <span class="tag">Tarifs des audits communiqués sur demande</span>
      </div>
      <div class="hero-actions">
        <a class="btn btn-primary" href="https://tally.so/r/0V8jx0" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-clipboard-check"></i> Faites votre propre test en moins de 2 minutes</a>
        <a class="btn" href="/contact"><i class="fa-solid fa-envelope"></i> Me contacter</a>
      </div>
    </section>
  </main>
  <footer>
    <div class="credits">
      <span>© 2026 Pascal Reynier · Tous droits réservés</span>
    </div>
  </footer>
  <div id="loader">
    <div class="loader"></div>
  </div>
  <a href="#" id="gototop">
    <picture>
      <source srcset="https://fonts.gstatic.com/s/e/notoemoji/latest/261d_fe0f/512.webp" type="image/webp" />
      <img alt="Remonter en haut de la page" height="32" loading="lazy" src="https://fonts.gstatic.com/s/e/notoemoji/latest/261d_fe0f/512.gif" width="32" />
    </picture>
  </a>
  <div aria-live="polite" class="theme-switcher">
    <button aria-label="Ouvrir le sélecteur de thème" class="theme-switcher__toggle" type="button">
      <i class="fa-solid fa-swatchbook"></i>
    </button>
    <div aria-label="Choisir un thème" class="theme-switcher__panel" role="dialog">
      <div class="theme-switcher__header">
        <span class="theme-switcher__title">Thème</span>
        <button aria-label="Fermer" class="theme-switcher__close" type="button">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="theme-switcher__options">
        <button class="theme-option" data-theme="dark" role="button" type="button">
          <span class="theme-dot theme-dot--dark"></span>
          <span>Principal</span>
        </button>
        <button class="theme-option" data-theme="light" role="button" type="button">
          <span class="theme-dot theme-dot--light"></span>
          <span>Clair</span>
        </button>
      </div>
    </div>
  </div>
</body>

</html>