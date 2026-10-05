<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Kisii University Seventh-day Adventist Church — To Know Jesus Fully, To Reflect His Character Clearly, To Share His Message Joyfully.">
  <title>Kisii University Seventh-day Adventist Church</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="icon" type="image/png" href="../images/kisiilogo.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
  
  <style>
    body{
      overflow-x: hidden;
    }
    .header-nav{
  background-color: rgb(3, 3, 16);
}
.site-header{background-color: #0c0901;}
.hero-content{
  max-width:900px;
  animation:fadeUp 1.2s ease;
  z-index:2;
  min-height:90vh;
}

.hero-description{
  font-size:1rem;
  max-width:700px;
  margin:auto;
  line-height:1.8;
  opacity:.95;
  
}
.hero-buttons{
  margin-top:10px;
  display:flex;
  justify-content:center;
  gap:20px;
  flex-wrap:wrap;
}
.btn{
  padding:8px 35px;
  border-radius:12px;
  text-decoration:none;
  transition:35s;
  font-weight:800;
  font-size:16px;
}
.btn-primary{
  background:teal;
  transform:translateY(-4px);
  color:#fff;
}
.btn-outline{
  border:2px solid white;
  color:white;
  transform:translateY(-4px);
  outline:none;
}
.btn-primary:hover{background: rgb(1, 17, 17);}
.btn-outline:hover{border:2px solid teal;}
@keyframes fadeUp{
  from{
    opacity:0;
    transform:translateY(40px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}
.header-nav{
  background-color: rgb(3, 3, 16);
}
.site-header{background-color: #0c0901;}

@media(max-width:768px){

.hero-buttons{

flex-direction:column;

align-items:center;

}

.btn{

width:240px;

text-align:center;

}

}
   
    @media (max-width: 600px) {
      .hero {
        background-position: center;
        background-size: cover;
        min-height: 40vh;
        backface-visibility: visible;
      }
      .buttons {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
      }
      .buttons .button-card {
        flex: 1 1 auto;
        min-width: auto !important;
        max-width: none !important;
        width: 100% !important;
      }
      .buttons .section-sm {
        padding: 1rem 0;
      }
      .buttons .link-box {
        width: 100%;
        margin: 0.4rem 0;
      }
      .btn-outline{
        padding:4px;
      }
      .btn-primary{padding:4px;}
    }

    .homepage-hero {
      overflow: hidden;
      background: #1f252b !important;
    }
    .homepage-hero::before {
      content: '';
      position: absolute;
      inset: -3%;
      z-index: 0;
      background: linear-gradient(transparent, rgba(12, 12, 12, 0.85)),
        url('images/church/church\ choir.jpeg') center/cover no-repeat;
      animation: homepageHeroZoom 16s ease-in-out infinite alternate;
      transform-origin: center;
      
    }
    .homepage-hero > * {
      position: relative;
      z-index: 1;
    }
    @keyframes homepageHeroZoom {
      from { transform: scale(1); }
      to { transform: scale(1.08); }
    }
    @media (prefers-reduced-motion: reduce) {
      .homepage-hero::before { animation: none; }
    }
    
   /* ============================================================
       WEEKLY PROGRAMS SECTION
       ============================================================ */
    .weekly-programs-section {
      background: #f5f0e6;
      padding: 4rem 0 3rem;
      overflow: hidden;
      margin-top:2rem;
      margin-bottom:2rem;
    }

    .weekly-programs-section h2 {
      font-weight: 900;
      color: #000;
      text-align: center;
      margin-bottom: 0.5rem;
      font-size:1.8rem;
    }

    .weekly-programs-section .lead-text {
      color: #5c6668;
      max-width: 640px;
      margin: 0 auto 2rem;
      text-align: center;
      font-size:1.1rem;
    }

    /* ============================================================
       SWIPE CAROUSEL WRAPPER
       ============================================================ */
    .swipe-carousel {
      position: relative;
      overflow: hidden;
      padding: 1rem 0 3rem;
    }

    /* ---- The track (replaces grid) ---- */
    .weekly-programs {
      display: flex;
      gap: 1.5rem;
      will-change: transform;
      padding: 0 1rem;
    }

    /* ============================================================
       WEEKLY PROGRAM CARD — YOUR ORIGINAL STYLE
       ============================================================ */
    .weekly-program-card {
      flex: 0 0 calc(33.333% - 1rem);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      position: relative;
      min-height: 100%;
      background: #fff;
     
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      
    }

    /* Top colored bar */
    .weekly-program-card::before {
      content: '';
      display: block;
      height: 7px;
      background: #0b8585;
    }

    /* Circular number badge */
    .weekly-program-card::after {
      content: attr(data-number);
      position: absolute;
      top: 1.3rem;
      right: 1.2rem;
      display: grid;
      width: 2.2rem;
      height: 2.2rem;
      place-items: center;
      border-radius: 50%;
      background: #0b8585;
      color: #fff;
      font-size: 1.1rem;
      font-weight: 800;
      z-index: 3;
      
    }

    /* ---- Color variants per card position ---- */
    .weekly-program-card:nth-child(2)::before,
    .weekly-program-card:nth-child(2)::after {
      background: #d8892f;
    }
    .weekly-program-card:nth-child(3)::before,
    .weekly-program-card:nth-child(3)::after {
      background: #b94b63;
    }
    .weekly-program-card:nth-child(4)::before,
    .weekly-program-card:nth-child(4)::after {
      background: #4b75a8;
    }
    .weekly-program-card:nth-child(5)::before,
    .weekly-program-card:nth-child(5)::after {
      background: #718b3d;
    }
    .weekly-program-card:nth-child(6)::before,
    .weekly-program-card:nth-child(6)::after {
      background: #7a4b8a;
    }

    .weekly-program-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 30px rgba(18, 38, 38, 0.16);
    }

    /* ---- Image ---- */
    .weekly-program-card img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      display: block;
    }

    /* ---- Text ---- */
    .weekly-program-card h3,
    .weekly-program-card p {
      margin-left: 1.15rem;
      margin-right: 1.25rem;
    }

    .weekly-program-card h3 {
      margin-top: 1.2rem;
      margin-bottom: 0.35rem;
      color: #075858;
      font-size: 1.8rem;
      font-weight: 800;
    }

    .weekly-program-card p:first-of-type {
      margin-top: 0;
      margin-bottom: 0.65rem;
      color: #1f252b;
      font-weight: 700;
    }

    .weekly-program-card p:last-child {
      margin-top: auto;
      padding-top: 0.75rem;
      padding-bottom: 1.25rem;
      color: #5c6668;
      font-size: 1.1rem;
      line-height: 1.65;
    }

    /* ============================================================
       SWIPE CONTROLS
       ============================================================ */
    .swipe-controls {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1.5rem;
      margin-top: 0.5rem;
    }

    .swipe-btn {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      border: none;
      background: #ffffff;
      color: #075858;
      font-size: 1rem;
      box-shadow: 0 8px 20px -8px rgba(0, 0, 0, 0.25);
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .swipe-btn:hover {
      background: #0b8585;
      color: #fff;
      transform: translateY(-3px);
    }

    .swipe-dots {
      display: flex;
      gap: 8px;
      align-items: center;
    }

    .swipe-dots .dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #c9cfd6;
      border: none;
      padding: 0;
      cursor: pointer;
      transition: all 0.35s ease;
    }

    .swipe-dots .dot.active {
      background: #0b8585;
      width: 28px;
      border-radius: 6px;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 991px) {
      .weekly-program-card {
        flex: 0 0 calc(50% - 0.75rem);
      }
    }

    @media (max-width: 600px) {
      .weekly-program-card {
        flex: 0 0 88%;
      }
      .weekly-programs {
        gap: 1rem;
        padding: 0 0.75rem;
      }
      .weekly-program-card img {
        height: 180px;
      }
    }

    @media (max-width: 480px) {
      .weekly-program-card {
        flex: 0 0 92%;
      }
    }

  </style>
</head>
<body>

  <!-- ===== HEADER ===== -->
  <header class="site-header" role="banner">
    <!-- Top bar: Logo + Giving + Social -->
    <div class="header-top">
      <div class="header-logo">
        <a href="index.html" aria-label="Kisii University SDA Church Home">
          <img src="https://sthelenaca.adventistchurch.org/wp-content/themes/acc-themes/base/assets/images/logo-adventist-white.svg" alt="Seventh-day Adventist Logo" class="sda-logo-img">
          <span class="logo-text">Kisii University Seventh-day Adventist Church</span>
        </a>
      </div>
      <div class="header-right-top">
        <a href="giving.html" class="giving-pill giving-pill-desktop" aria-label="Give Online">
          ❤️ Giving
        </a>
        
        <div class="header-social-icons">
          <a href="https://www.facebook.com/KisiiUniversitySDAChurch" target="_blank" rel="noopener" aria-label="Facebook">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          <a href="https://www.youtube.com/@Ksusdachurch2025" target="_blank" rel="noopener" aria-label="YouTube">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          </a>
        </div>
      </div>
    </div>
    <!-- Navigation bar -->
    <nav class="header-nav" aria-label="Primary Navigation">
      <div class="desktop-nav">
        <div class="nav-item">
          <a href="about/index.html">About Us <span class="chevron-down">▾</span></a>
          <div class="desktop-dropdown">
            <a href="about/giving.html">Giving</a>
            <a href="about/history.html">History</a>
            <a href="about/in-the-news.html">In the News</a>
            <a href="about/our-pastor.html">Our Pastor</a>
            <a href="about/sabbath-services.html">Sabbath Services</a>
            <a href="about/what-sda-believe.html">What SDAs Believe</a>
            <a href="about/worship-with-us.html">Worship With Us</a>
            <a href="about/potluck.html">Potluck & Fellowship</a>
            <a href="about/special-events.html">Special Events</a>
            <a href="about/schools.html">Schools & Education</a>
            <a href="about/nearby-churches.html">Nearby SDA Churches</a>
          </div>
        </div>
        <div class="nav-item">
          <a href="resources/index.html">Resources <span class="chevron-down">▾</span></a>
          <div class="desktop-dropdown">
            <a href="resources/index.html">All Resources</a>
            <a href="resources/churchblog.html">Church Blog</a>
            <a href="resources/bible-study-guides.html">Bible Study Guides</a>
            <a href="resources/health-guides.html">Health &amp; Wellness</a>
            <a href="resources/devotional.html">Daily Devotional</a>
            <a href="resources/downloads.html">Downloads &amp; Forms</a>
          </div>
        </div>
        <div class="nav-item">
          <a href="events.html">Calendar</a>
        </div>
         <div class="nav-item">
          <a href="sermons.php">Sermons</a>
        </div>
        <div class="nav-item">
          <a href="events.html">Calendar</a>
        </div>
        <div class="nav-item">
          <a href="departments.html">Departments</a>
        </div>
        <div class="nav-item">
          <a href="ministries/index.html">Ministries <span class="chevron-down">▾</span></a>
          <div class="desktop-dropdown">
            <a href="ministries/health.html">Health Ministry</a>
              <a href="ministries/new-zion.html">New Zion</a>
            <a href="ministries/christ-messengers.html">Christ Messengers</a>
            <a href="ministries/first-fruits.html">First Fruits</a>
            <a href="ministries/youth-and-children.html">Children Ministry</a>
          </div>
        </div>
        
        <div class="nav-item">
          <a href="giving.html">Online Giving</a>
        </div>
        <div class="nav-item">
          <a href="contact.html">Contact Us</a>
        </div>
      </div>
      <div class="nav-actions">
        <button class="nav-icon-btn hamburger-btn" aria-label="Open Menu" title="Menu">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <button class="nav-icon-btn header-search-btn" aria-label="Search" title="Search">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
      </div>
      <!-- Inline Search -->
      <div class="header-search-inline" role="search">
        <form action="search.html" method="get">
          <input type="text" name="s" placeholder="Search..." aria-label="Search">
          <button type="submit" aria-label="Search">🔍</button>
        </form>
      </div>
    </nav>
  </header>

  <!-- ===== SLIDE-IN MENU ===== -->
  <div class="menu-overlay" aria-hidden="true"></div>
  <nav class="slide-menu" role="navigation" aria-label="Mobile Navigation">
    <div class="menu-header">
      <button class="menu-close-btn" aria-label="Close Menu">&times;</button>
    </div>
    <div class="menu-search">
      <form action="search.html" method="get">
        <input type="text" name="s" placeholder="Search..." aria-label="Search">
        <button type="submit" aria-label="Search">🔍</button>
      </form>
    </div>
    <div class="menu-giving">
      <a href="giving.html" class="giving-pill">❤️ Giving</a>
    </div>
    <div class="menu-nav">
      <div class="menu-nav-item">
        <div class="menu-nav-link">
          <a href="about/index.html" style="color:inherit;text-decoration:none;flex:1;">About Us</a>
          <button class="menu-chevron" aria-label="Expand About Us submenu">▼</button>
        </div>
        <div class="menu-submenu">
          <a href="about/giving.html">Giving</a>
          <a href="about/history.html">History</a>
          <a href="about/in-the-news.html">In the News</a>
          <a href="about/our-pastor.html">Our Pastor</a>
          <a href="about/sabbath-services.html">Sabbath Services</a>
          <a href="about/what-sda-believe.html">What SDAs Believe</a>
          <a href="about/worship-with-us.html">Worship With Us</a>
          <a href="about/potluck.html">Potluck & Fellowship</a>
          <a href="about/special-events.html">Special Events</a>
          <a href="about/schools.html">Schools & Education</a>
          <a href="about/nearby-churches.html">Nearby SDA Churches</a>
        </div>
      </div>
      <div class="menu-nav-item">
        <a href="events.html" class="menu-nav-link">Calendar</a>
      </div>
      
      <div class="menu-nav-item">
        <a href="departments.html" class="menu-nav-link">Departments</a>
      </div>
      <div class="menu-nav-item">
        <a href="resources/index.html" class="menu-nav-link">Resources</a>
      </div>
      
      <div class="menu-nav-item">
        <div class="menu-nav-link">
          <a href="ministries/index.html" style="color:inherit;text-decoration:none;flex:1;">Ministries</a>
          <button class="menu-chevron" aria-label="Expand Ministries submenu">▼</button>
        </div>
        <div class="menu-submenu">
         <a href="../ministries/health.html">Health Ministry</a>
              <a href="../ministries/new-zion.html">New Zion</a>
            <a href="../ministries/christ-messengers.html">Christ Messengers</a>
            <a href="../ministries/first-fruits.html">First Fruits</a>
            <a href="../ministries/youth-and-children.html">Children Ministry</a>
        </div>
      </div>
      <div class="menu-nav-item">
        <a href="giving.html" class="menu-nav-link">Online Giving</a>
      </div>
      <div class="menu-nav-item">
        <a href="contact.html" class="menu-nav-link">Contact Us</a>
      </div>
      <div class="menu-nav-item">
        <div class="menu-nav-link">
          <a href="events.html" style="color:inherit;text-decoration:none;flex:1;">Events</a>
          <button class="menu-chevron" aria-label="Expand Events submenu">▼</button>
        </div>
        <div class="menu-submenu">
          <a href="events.html">Upcoming Events</a>
          <a href="about/special-events.html">Special Events</a>
        </div>
      </div>
      <div class="menu-nav-item">
        <a href="announcements.html" class="menu-nav-link">Announcements</a>
      </div>
      <div class="menu-nav-item">
        <a href="livestream.html" class="menu-nav-link">Livestream</a>
      </div>
      <div class="menu-nav-item">
        <a href="bulletin.html" class="menu-nav-link">Bulletin</a>
      </div>
      <div class="menu-nav-item">
        <a href="food.html" class="menu-nav-link">Food Assistance</a>
      </div>
    </div>
    <div class="menu-footer">
      <a href="https://www.facebook.com/people/Kisii-University-Seventh-Day-Adventist/61584245261245/" target="_blank" rel="noopener" aria-label="Facebook">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
      </a>
      <a href="https://www.youtube.com/@Ksusdachurch2025h " target="_blank" rel="noopener" aria-label="YouTube">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
      </a>
      
      
    </div>
  </nav>

  <!-- ===== HERO ===== -->
  <section class="hero homepage-hero" style="background: #1f252b;
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: var(--white);
      text-shadow: 0 0 2px 4px #003366;
      min-height: 90vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 2rem;
      position: relative;">
    <div class="hero-content" style="margin-top:17rem;">
      <h1 class="hero-title">Welcome to the Kisii University Seventh-day Adventist Church</h1>
      <p class="hero-description">
        Growing in Faith &#x2022; Serving With Love &#x2022; Preparing for Christ's Return
      </p>
    
    </div>
    <div class="hero-buttons">
      <a href="about/worship-with-us.html" class="btn btn-primary">Plan Your Visit</a>
      <a href="livestream.html" class="btn btn-outline">Watch Live</a>
    </div>
    
    </div>
  </section>

  <!-- ===== FIND US BAR ===== -->
  <section class="findus-bar">
    <div class="findus-inner">
      <div class="findus-tab">Find Us</div>
      <div class="findus-content">
        <!-- Location -->
        <div class="findus-block">
          <div class="fi-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
          </div>
          <div>
            <h5>Located in Kisii, Kenya</h5>
            <p>Kisii University Campus<br>Kisii, Kenya</p>
            <a href="https://www.google.com/maps/search/Kisii+University+Kenya" target="_blank" class="findus-directions">Get Directions →</a>
          </div>
        </div>
        <!-- Phone -->
        <div class="findus-block">
          <div class="fi-icon">
            <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
          </div>
          <div>
            <h5>Call Us</h5>
            <a href="tel:+254794487419">+254 794 487 419</a>
          </div>
        </div>
        <!-- Email -->
        <div class="findus-block">
          <div class="fi-icon">
            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          </div>
          <div>
            <h5>Email Us</h5>
            <a href="mailto:info@kisiiuniversitysdachurch.org">info@kisiiuniversitysdachurch.org</a>
          </div>
        </div>
      </div>
      <!-- Map -->
      <div class="findus-map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1994.7624561332173!2d34.78065499271838!3d-0.6948639230876783!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182b3f1a00b4bc3d%3A0x40486692f48ef1bf!2sDr%20Sagini%20Hall%2C%20Kisii%20University%20main%20campus!5e0!3m2!1sen!2ske!4v1780387066045!5m2!1sen!2ske" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </section>

  <!-- ===== WELCOME TEXT ===== -->
  <section class="section">
    <div class="container">
      <div class="content-block">
        <p>
          We're so glad you're here. Located on the Kisii University campus, our church is more than just a place of worship — it's a warm and welcoming family of faith. Whether you're a student, staff member, or visitor, we'd love for you to join our community.
        </p>
        <p>
          To learn more about our beliefs and mission, please visit our <a href="about/index.html" style="font-weight:900;">About Us</a> page. Better yet, come experience it in person! We invite you to join us for Bible study, worship, and prayer as we grow together in faith and love.
        </p>
      </div>
    </div>
  </section>

<div class="buttons d-flex flex-wrap gap-20 justify-center mb-4" style="display:flex; flex-wrap:wrap; gap:1rem; justify-content:center; margin-bottom:1.5rem;">
  <div class="button-card" style="flex:1 1 10px;">
    <div class="section-sm" style="padding-top: 0;">
      <div class="container">
        <a href="prayer_wall.php" class="link-box" style="display:block; width:100%; text-align:center;">Prayer Wall</a>
      </div>
    </div>
  </div>
  <div class="button-card" style="flex:1 1 10px;">
    <div class="section-sm" style="padding-top: 0;">
      <div class="container">
        <a href="giving.html" class="link-box" style="display:block; width:100%; text-align:center;">Online Giving</a>
      </div>
    </div>
  </div>
  <div class="button-card" style="flex:1 1 10px;">
    <div class="section-sm" style="padding-top: 0;">
      <div class="container">
        <a href="leadership.html" class="link-box" style="display:block; width:100%; text-align:center;">Meet Leadership</a>
      </div>
    </div>
  </div>
  <div class="button-card" style="flex:1 1 10px;">
    <div class="section-sm" style="padding-top: 0;">
      <div class="container">
        <a href="request_membership.php" class="link-box" style="display:block; width:100%; text-align:center;">Request Membership</a>
      </div>
    </div>
  </div>
</div>
  <!-- ===== BULLETIN & SCHEDULE LINK ===== -->
  <section class="section-sm" style="padding-top: 0;">
    <div class="container">
      <div class="content-block">
        <h4 style="font-family: var(--font-heading); font-size: 1.2rem; margin-bottom: 0.5rem;"><a href="bulletin.html" style="color: var(--text-dark);">Bulletin</a></h4>
        <p>Weekly Schedule of Gatherings can be Found <a href="about/index.html" style="font-weight:900;">Here</a></p>
      </div>
    </div>
  </section>

  <!-- ===== WORSHIP WITH US ===== -->
  <section class="section" style="background: var(--off-white);">
    <div class="container">
      <div class="content-block" style="max-width: 900px;">
        <h2 style="font-size: 1.8rem; margin-bottom: 1rem;">Worship with Us at Kisii University Seventh-day Adventist Church</h2>
        <p>
          We're delighted to offer worship services both in person and online to stay connected with you! Join us via <strong>LIVESTREAM</strong> every Sabbath at <strong>10:00 a.m.</strong> — your presence, whether near or far, means so much to us.
        </p>
        <p>
          Our dedicated pastor and staff are here to support you, even remotely. If you need assistance or have any questions, please visit our <a href="contact.html" style="font-weight:900;">Contact Us</a> page or call us at <a href="tel:+254794487419" style="font-weight:900;">+254 794 487 419</a>.
        </p>
        <p>
          Let's come together to worship and grow in faith — we can't wait to share this special time with you!
        </p>
      </div>
    </div>
  </section>

  <!-- ===== MISSION STATEMENT ===== -->
  <section class="section">
    <div class="container">
      <div class="mission-block">
        <h3>It is the Mission of the Kisii University Seventh-day Adventist Church</h3>
        <ul>
          <li>To Know Jesus Fully</li>
          <li>To Reflect His Character Clearly</li>
          <li>To Share His Message Joyfully</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ===== WORLDWIDE CHURCH FAMILY ===== -->
  <section class="section worldwide-section">
    <div class="container">
      <h2 class="section-title">A WORLDWIDE CHURCH FAMILY</h2>
      <p>
        The Seventh-day Adventist Church is a mainstream Protestant church with approximately 22 million members worldwide. The Adventist Church operates 173 hospitals and sanitariums and more than 7,500 schools around the world. The Adventist Development and Relief Agency (ADRA) works within communities in more than 130 countries to provide community development and disaster relief.
      </p>
      <a href="https://www.adventist.org/en/service/" target="_blank" class="learn-more-link">LEARN MORE</a> About Seventh-day Adventists
    </div>
  </section>

    
      <!-- =========================================================
     WEEKLY PROGRAMS SECTION (AUTO-SWIPE CAROUSEL)
     ========================================================= -->
<section class="weekly-programs-section">
  <div class="container">

    <h2>Weekly Programs</h2>
    <p class="lead-text">
      A day-by-day rhythm of worship, study, and fellowship — from Sunday through Friday.
    </p>

    <!-- Swipe carousel wrapper -->
    <div class="swipe-carousel" id="weeklyCarousel">
      <div class="weekly-programs" id="weeklyTrack">

        <!-- ===== Sunday ===== -->
        <article class="weekly-program-card" data-number="01">
          <img src="images/church audotorium.jpg" alt="Sunday Service">
          <h3>Sunday</h3>
          <p>Ministry and Family Bible Study</p>
          
        </article>

        <!-- ===== Monday ===== -->
        <article class="weekly-program-card" data-number="02">
          <img src="images/church/church choir.jpeg" alt="Monday VOP">
          <h3>Monday</h3>
          <p>Voice of Prophecy (VOP) Teachings</p>
         
        </article>

        <!-- ===== Tuesday ===== -->
        <article class="weekly-program-card" data-number="03">
          <img src="images/first-fruits/first3.jpeg" alt="Tuesday Bible Study">
          <h3>Tuesday</h3>
          <p>Year's Group Bible Study</p>
         
        </article>

        <!-- ===== Wednesday ===== -->
        <article class="weekly-program-card" data-number="04">
          <img src="images/cm/cm.jpeg" alt="Wednesday Vespers">
          <h3>Wednesday</h3>
          <p>Midweek Vespers</p>
          
        </article>

        <!-- ===== Thursday ===== -->
        <article class="weekly-program-card" data-number="05">
          <img src="images/church audotorium.jpg" alt="Thursday Choir Practice">
          <h3>Thursday</h3>
          <p>Church and Ministry Choir Practice</p>
          
        </article>

        <!-- ===== Friday ===== -->
        <article class="weekly-program-card" data-number="06">
          <img src="images/church audotorium.jpg" alt="Friday Sabbath Prep">
          <h3>Friday</h3>
          <p>Sabbath Preparations</p>

        </article>

      </div>
    </div>

    <!-- Swipe controls -->
    <div class="swipe-controls">
      <button class="swipe-btn" id="prevBtn" aria-label="Previous">
        <i class="fas fa-chevron-left"></i>
      </button>
      <div class="swipe-dots" id="swipeDots"></div>
      <button class="swipe-btn" id="nextBtn" aria-label="Next">
        <i class="fas fa-chevron-right"></i>
      </button>
    </div>

  </div>
</section>
  </section>

  <!-- ===== BLESSINGS ===== -->
  <section class="blessings-section">
    <div class="container">
      <h2>May you find many blessings<br>and many friends here.</h2>
      <p>Also you can explore the church gallery <a href="gallery.html "style="font-weight:900;">here</a> and as well enjoying our <a href="music.html" style="font-weight:900;">music</a></p>
    </div>
  </section>
  
  <!-- ===== 4-CARD GRID ===== -->
  <section>
    <div class="card-grid">
      <a href="about/index.html" class="card-link">
        <div class="card-image">
          <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=600&q=80" alt="About Us" loading="lazy">
        </div>
        <div class="card-overlay">
          <h3>About Us</h3>
        </div>
      </a>
      <a href="events.php" class="card-link">
        <div class="card-image">
          <img src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=600&q=80" alt="Events" loading="lazy">
        </div>
        <div class="card-overlay">
          <h3>Events</h3>
        </div>
      </a>
      <a href="ministries/index.html" class="card-link">
        <div class="card-image">
          <img src="https://images.unsplash.com/photo-1504052434569-70ad5836ab65?w=600&q=80" alt="Ministries" loading="lazy">
        </div>
        <div class="card-overlay">
          <h3>Ministries</h3>
        </div>
      </a>
      <a href="contact.html" class="card-link">
        <div class="card-image">
          <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=600&q=80" alt="Contact Us" loading="lazy">
        </div>
        <div class="card-overlay">
          <h3>Contact Us</h3>
        </div>
      </a>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer class="site-footer" role="contentinfo">
    <div class="container">
      <div class="footer-main">
        <div class="footer-info">
          <h4>Kisii University Seventh-day Adventist Church</h4>
          <p>
            <a href="https://www.google.com/maps/search/Kisii+University+Kenya" target="_blank">Kisii University Campus, Kisii, Kenya</a><br>
            <a href="tel:+254794487419">+254 794 487 419</a>
          </p>
          <p style="margin-top: 0.25rem;">
            <a href="mailto:info@kisiiuniversitysdachurch.org">info@kisiiuniversitysdachurch.org</a>
          </p>
          <div class="footer-social">
            <a href="https://www.facebook.com/KisiiUniversitySDAChurch" target="_blank" rel="noopener" aria-label="Facebook">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg> Facebook
            </a>
            <a href="https://www.youtube.com/@Ksusdachurch2025" target="_blank" rel="noopener" aria-label="YouTube">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg> YouTube
            </a>
          </div>
        </div>
        <div class="footer-sda-logo">
          <img src="https://sthelenaca.adventistchurch.org/wp-content/themes/acc-themes/base/assets/images/logo-adventist-black.svg" alt="Seventh-day Adventist Church" style="height: 55px;">
        </div>
      </div>
      <div class="footer-bottom">
        <p>Copyright &copy; 2026 Kisii University Seventh-day Adventist Church.</p>
        <p><a href="#">Privacy Policy</a> &nbsp;|&nbsp; <a href="#">Copyright Policy</a></p>
      </div>
    </div>
  </footer>

<!--countdown box-->
<div class="countdown-box" id="countdownBox">
  Sabbath begins in:<br><span id="countdown"></span>
</div>


  <!-- ===== COOKIE BANNER ===== -->
  <div class="cookie-banner" role="alert">
    <div class="cookie-inner">
      <p>This site uses cookies to provide you with the best web experience.</p>
      <div class="cookie-buttons">
        <button class="cookie-accept">Accept</button>
        <button class="cookie-reject">Reject</button>
      </div>
    </div>
  </div>

  <script src="js/main.js"></script>
  <script>
    (function () {
  'use strict';

  const track    = document.getElementById('weeklyTrack');
  const prevBtn  = document.getElementById('prevBtn');
  const nextBtn  = document.getElementById('nextBtn');
  const dotsWrap = document.getElementById('swipeDots');
  const section  = document.querySelector('.weekly-programs-section');

  if (!track) return;

  const originalCards = Array.from(track.querySelectorAll('.weekly-program-card'));
  const TOTAL         = originalCards.length;

  const AUTO_INTERVAL = 3500;   // 3.5s per auto swipe
  const TRANSITION_MS = 900;    // must match CSS on .weekly-programs

  let currentIndex = 0;
  let autoTimer    = null;
  let isAnimating  = false;
  let isPaused     = false;

  /* ---------- How many cards are visible? ---------- */
  function getVisibleCount() {
    const w = window.innerWidth;
    if (w >= 992) return 3;
    if (w >= 601) return 2;
    return 1;
  }

  /* ---------- Build infinite clone track ---------- */
  function buildTrack() {
    track.querySelectorAll('.weekly-program-card.clone').forEach(c => c.remove());

    const visible = getVisibleCount();

    // Prepend clones of the last `visible` cards
    for (let i = 0; i < visible; i++) {
      const idx = (TOTAL - visible + i + TOTAL) % TOTAL;
      const clone = originalCards[idx].cloneNode(true);
      clone.classList.add('clone');
      clone.setAttribute('aria-hidden', 'true');
      track.insertBefore(clone, track.firstChild);
    }

    // Append clones of the first `visible` cards
    for (let i = 0; i < visible; i++) {
      const clone = originalCards[i % TOTAL].cloneNode(true);
      clone.classList.add('clone');
      clone.setAttribute('aria-hidden', 'true');
      track.appendChild(clone);
    }
  }

  /* ---------- Measure card width + gap ---------- */
  function getStep() {
    const firstCard = track.querySelector('.weekly-program-card');
    const cardW = firstCard.getBoundingClientRect().width;
    const gap   = parseFloat(getComputedStyle(track).gap) || 0;
    return cardW + gap;
  }

  /* ---------- Shift the track ---------- */
  function shiftTo(logicalIndex, animate) {
    const visible = getVisibleCount();
    const step    = getStep();
    const positionInTrack = visible + logicalIndex;

    track.style.transition = animate
      ? `transform ${TRANSITION_MS}ms cubic-bezier(0.4, 0, 0.2, 1)`
      : 'none';

    track.style.transform = `translateX(-${positionInTrack * step}px)`;
  }

  /* ---------- Update dots ---------- */
  function updateDots() {
    dotsWrap.querySelectorAll('.dot').forEach((dot, i) => {
      dot.classList.toggle('active', i === currentIndex);
    });
  }

  /* ---------- Next ---------- */
  function nextSlide() {
    if (isAnimating) return;
    isAnimating = true;

    currentIndex++;
    shiftTo(currentIndex, true);
    updateDots();

    if (currentIndex >= TOTAL) {
      setTimeout(() => {
        currentIndex = 0;
        shiftTo(currentIndex, false);
        void track.offsetWidth;
        isAnimating = false;
        updateDots();
      }, TRANSITION_MS);
    } else {
      setTimeout(() => { isAnimating = false; }, TRANSITION_MS);
    }
  }

  /* ---------- Previous ---------- */
  function prevSlide() {
    if (isAnimating) return;
    isAnimating = true;

    currentIndex--;
    shiftTo(currentIndex, true);
    updateDots();

    if (currentIndex < 0) {
      setTimeout(() => {
        currentIndex = TOTAL - 1;
        shiftTo(currentIndex, false);
        void track.offsetWidth;
        isAnimating = false;
        updateDots();
      }, TRANSITION_MS);
    } else {
      setTimeout(() => { isAnimating = false; }, TRANSITION_MS);
    }
  }

  /* ---------- Build dots ---------- */
  function buildDots() {
    dotsWrap.innerHTML = '';
    for (let i = 0; i < TOTAL; i++) {
      const dot = document.createElement('button');
      dot.className = 'dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
      dot.addEventListener('click', () => {
        if (isAnimating) return;
        currentIndex = i;
        shiftTo(currentIndex, true);
        updateDots();
        restartAuto();
      });
      dotsWrap.appendChild(dot);
    }
  }

  /* ---------- Auto-play ---------- */
  function startAuto() {
    stopAuto();
    autoTimer = setInterval(() => {
      if (!isPaused) nextSlide();
    }, AUTO_INTERVAL);
  }

  function stopAuto() {
    if (autoTimer) clearInterval(autoTimer);
    autoTimer = null;
  }

  function restartAuto() {
    startAuto();
  }

  /* ---------- Arrows ---------- */
  prevBtn.addEventListener('click', () => {
    prevSlide();
    restartAuto();
  });

  nextBtn.addEventListener('click', () => {
    nextSlide();
    restartAuto();
  });

  /* ---------- Pause on hover / touch ---------- */
  section.addEventListener('mouseenter', () => { isPaused = true;  });
  section.addEventListener('mouseleave', () => { isPaused = false; });
  section.addEventListener('touchstart', () => { isPaused = true;  }, { passive: true });
  section.addEventListener('touchend',   () => { isPaused = false; }, { passive: true });

  /* ---------- Init & resize ---------- */
  function init() {
    buildTrack();
    buildDots();
    currentIndex = 0;
    shiftTo(currentIndex, false);
    void track.offsetWidth;
    startAuto();
  }

  window.addEventListener('resize', () => {
    buildTrack();
    shiftTo(currentIndex, false);
  });

  window.addEventListener('load', init);
  init();
})();


    
// ---- Sabbath Countdown ----
  function getNextSabbath() {
  const now = new Date();
  let daysUntilFriday = (5- now.getDay() + 7) % 7;
  if (daysUntilFriday === 0 && now.getHours() >= 18) daysUntilFriday = 7;
  const sabbathStart = new Date(now);
  sabbathStart.setDate(now.getDate() + daysUntilFriday);
  sabbathStart.setHours(18, 0, 0, 0); // 6 PM Friday
  return sabbathStart;
  }
  
  function updateCountdown() {
  const now = new Date();
  const sabbath = getNextSabbath();
  const diff = sabbath - now;
  const days = Math.floor(diff / (1000 * 60 * 60 * 24));
  const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
  const minutes = Math.floor((diff / (1000 * 60)) % 60);
  const seconds = Math.floor((diff / 1000) % 60);
  document.getElementById("countdown").textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;
  }
  setInterval(updateCountdown, 1000);
  updateCountdown();
  
  </script>
</body>
</html>
