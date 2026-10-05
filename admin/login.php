<?php
require_once 'config/database.php';
require_once 'includes/sessionManager.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = :username AND status = 'Active'";
    $stmt = $db->prepare($query);
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Update last login
        $update = "UPDATE users SET last_login = NOW() WHERE user_id = :user_id";
        $stmt = $db->prepare($update);
        $stmt->execute([':user_id' => $user['user_id']]);
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kisii University SDA Church</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        /* =========================================================
           ADVENTIST GIVING — Donation Page Styles
           Matches AdventistGiving.org / donate / ANPINV layout
           ========================================================= */

        /* ---------- Reset & Base ---------- */
        body.giving-page-body {
          margin: 0;
          padding: 0;
          font-family: 'Lato', 'Noto Sans', Arial, sans-serif;
          background: #f4f5f7;
          color: #333;
          min-height: 100vh;
          display: flex;
          flex-direction: column;
          overflow-x: hidden;
          position: relative;
        }
        *, *::before, *::after { box-sizing: border-box; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }

        /* ---------- LIVE ANIMATED BACKGROUND ---------- */
        body.giving-page-body::before {
          content: "";
          position: fixed;
          inset: 0;
          background:
            radial-gradient(circle at 20% 20%, rgba(0,107,117,.10), transparent 45%),
            radial-gradient(circle at 80% 30%, rgba(0,107,117,.07), transparent 50%),
            radial-gradient(circle at 30% 80%, rgba(26,37,56,.08), transparent 55%),
            radial-gradient(circle at 90% 90%, rgba(0,107,117,.06), transparent 50%);
          animation: bgFloat 22s ease-in-out infinite alternate;
          z-index: 0;
          pointer-events: none;
        }

        @keyframes bgFloat {
          0%   { transform: translate3d(0,0,0) scale(1); }
          50%  { transform: translate3d(-18px, 22px, 0) scale(1.04); }
          100% { transform: translate3d(16px, -14px, 0) scale(1.02); }
        }

        /* ---------- SOFT FLOATING ORBS ---------- */
        .giving-orb {
          position: fixed;
          border-radius: 50%;
          filter: blur(40px);
          opacity: .35;
          z-index: 0;
          pointer-events: none;
          animation: orbFloat 18s ease-in-out infinite alternate;
        }
        .giving-orb.orb-1 {
          width: 260px; height: 260px;
          top: -60px; left: -60px;
          background: radial-gradient(circle, rgba(0,107,117,.6), transparent 70%);
        }
        .giving-orb.orb-2 {
          width: 320px; height: 320px;
          bottom: -80px; right: -80px;
          background: radial-gradient(circle, rgba(44,62,80,.5), transparent 70%);
          animation-duration: 24s;
        }
        .giving-orb.orb-3 {
          width: 200px; height: 200px;
          top: 40%; right: 10%;
          background: radial-gradient(circle, rgba(0,107,117,.35), transparent 70%);
          animation-duration: 28s;
        }

        @keyframes orbFloat {
          0%   { transform: translate3d(0,0,0) scale(1); }
          100% { transform: translate3d(30px, -40px, 0) scale(1.12); }
        }

        /* ---------- HEADER ---------- */
        .ag-header {
          background: #1a2538;
          color: #fff;
          position: sticky;
          top: 0;
          z-index: 1000;
          box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        .ag-header-inner {
          max-width: 1200px;
          margin: 0 auto;
          display: flex;
          align-items: center;
          justify-content: space-between;
          padding: 0 24px;
          height: 60px;
        }
        .ag-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: #fff; }
        .ag-logo-icon {
          width: 34px;
          height: 34px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          border: 1px solid rgba(255,255,255,.3);
          border-radius: 10px;
          font-size: 0.8rem;
          font-weight: 700;
          transition: transform .3s ease, background .3s ease;
        }
        .ag-logo:hover .ag-logo-icon {
          transform: rotate(-6deg) scale(1.06);
          background: rgba(255,255,255,.08);
        }
        .ag-logo-text { display: flex; flex-direction: column; line-height: 1.15; }
        .ag-logo-title { font-size: 0.95rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; }
        .ag-logo-sub { font-size: 0.6rem; letter-spacing: 1.5px; opacity: 0.55; text-transform: uppercase; }
        .ag-header-nav { display: flex; gap: 20px; align-items: center; }
        .ag-nav-link {
          color: #fff;
          text-decoration: none;
          font-size: 0.78rem;
          font-weight: 600;
          letter-spacing: 1px;
          display: flex; align-items: center; gap: 6px;
          padding: 6px 12px;
          border-radius: 4px;
          transition: background .2s, transform .2s;
        }
        .ag-nav-link:hover, .ag-nav-link.active { background: rgba(255,255,255,.12); transform: translateY(-1px); }

        /* ---------- CHURCH NAME BANNER ---------- */
        .ag-church-banner {
          background: linear-gradient(135deg, #2c3e50 0%, #1f2d3d 100%);
          color: #fff;
          text-align: center;
          padding: 34px 20px 26px;
          position: relative;
          overflow: hidden;
          z-index: 1;
        }
        .ag-church-banner::after {
          content: "";
          position: absolute;
          inset: 0;
          background: radial-gradient(circle at 50% 120%, rgba(0,107,117,.35), transparent 60%);
          animation: bannerPulse 8s ease-in-out infinite alternate;
          pointer-events: none;
        }
        @keyframes bannerPulse {
          0%   { opacity: .45; transform: scale(1); }
          100% { opacity: .9;  transform: scale(1.08); }
        }
        .ag-church-name {
          text-decoration: none;
          margin: 0 0 6px;
          font-family: 'Cormorant Garamond', Georgia, serif;
          font-size: 2.1rem;
          font-weight: 600;
          letter-spacing: 0.5px;
          position: relative;
          z-index: 1;
          animation: fadeSlideDown .8s ease both;
        }
        .ag-church-address {
          margin: 0;
          font-size: 0.75rem;
          letter-spacing: 2.5px;
          text-transform: uppercase;
          opacity: 0.6;
          position: relative;
          z-index: 1;
          animation: fadeSlideDown 1s ease both;
        }

        @keyframes fadeSlideDown {
          from { opacity: 0; transform: translateY(-10px); }
          to   { opacity: 1; transform: translateY(0); }
        }

        /* ---------- LOGIN CARD ---------- */
        .ag-main {
          max-width: 520px;
          margin: 32px auto 40px;
          padding: 0 24px;
          width: 100%;
          position: relative;
          z-index: 1;
        }
        .ag-mpesa-section {
          background: rgba(255,255,255,.92);
          backdrop-filter: blur(6px);
          border-radius: 14px;
          box-shadow: 0 18px 50px rgba(0,0,0,.10);
          overflow: hidden;
          border: 1px solid #e5e7eb;
          animation: cardRise .9s cubic-bezier(.2,.7,.2,1) both;
          transition: box-shadow .4s ease, transform .4s ease;
        }
        .ag-mpesa-section:hover {
          box-shadow: 0 26px 60px rgba(0,0,0,.14);
          transform: translateY(-2px);
        }

        @keyframes cardRise {
          from { opacity: 0; transform: translateY(22px) scale(.98); }
          to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .ag-mpesa-header {
          background: linear-gradient(135deg, #006B75 0%, #00525a 100%);
          color: #fff;
          padding: 20px 24px;
          display: flex;
          align-items: center;
          gap: 12px;
          font-weight: 700;
          font-size: 1rem;
          letter-spacing: 0.5px;
          position: relative;
          overflow: hidden;
        }
        .ag-mpesa-header::after {
          content: "";
          position: absolute;
          top: 0; left: -60%;
          width: 60%; height: 100%;
          background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
          animation: shine 4.5s ease-in-out infinite;
        }
        @keyframes shine {
          0%   { left: -60%; }
          60%  { left: 120%; }
          100% { left: 120%; }
        }

        .ag-mpesa-body {
          padding: 32px 28px 28px;
        }
        .ag-mpesa-body label {
          display: block;
          font-weight: 600;
          font-size: 0.85rem;
          margin-bottom: 8px;
          color: #333;
        }
        .ag-form-group {
          margin-bottom: 18px;
          animation: fadeInUp .7s ease both;
        }
        .ag-form-group:nth-child(1) { animation-delay: .05s; }
        .ag-form-group:nth-child(2) { animation-delay: .12s; }
        .ag-form-group:nth-child(3) { animation-delay: .19s; }

        @keyframes fadeInUp {
          from { opacity: 0; transform: translateY(8px); }
          to   { opacity: 1; transform: translateY(0); }
        }

        .form-control {
          width: 100%;
          border: 2px solid #ddd;
          border-radius: 10px;
          padding: 14px 16px;
          font-size: 1rem;
          font-family: inherit;
          color: #222;
          background: #fafafa;
          transition: border-color .25s, box-shadow .25s, background .25s, transform .15s;
        }
        .form-control:hover {
          background: #fff;
          border-color: #cfd6dd;
        }
        .form-control:focus {
          outline: none;
          border-color: #006B75;
          box-shadow: 0 0 0 4px rgba(0,107,117,.12);
          background: #fff;
          transform: translateY(-1px);
        }
        .alert {
          margin: 0 0 18px;
          padding: 16px 18px;
          border-radius: 10px;
          background: #fee2e2;
          color: #991b1b;
          border: 1px solid #fecaca;
          font-size: 0.95rem;
          animation: shake .45s ease;
        }
        @keyframes shake {
          0%,100% { transform: translateX(0); }
          25%     { transform: translateX(-4px); }
          75%     { transform: translateX(4px); }
        }

        .ag-continue-btn {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 100%;
          padding: 16px 24px;
          background: linear-gradient(135deg, #006B75 0%, #00525a 100%);
          color: #fff;
          border: none;
          border-radius: 10px;
          font-size: 0.95rem;
          font-weight: 700;
          letter-spacing: 1px;
          cursor: pointer;
          position: relative;
          overflow: hidden;
          transition: background .25s, transform .12s, box-shadow .25s;
          box-shadow: 0 8px 20px rgba(0,107,117,.25);
        }
        .ag-continue-btn::after {
          content: "";
          position: absolute;
          top: 0; left: -70%;
          width: 50%; height: 100%;
          background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
          transform: skewX(-20deg);
          transition: left .6s ease;
        }
        .ag-continue-btn:hover {
          background: linear-gradient(135deg, #005a63 0%, #004850 100%);
          box-shadow: 0 12px 26px rgba(0,107,117,.35);
          transform: translateY(-2px);
        }
        .ag-continue-btn:hover::after { left: 130%; }
        .ag-continue-btn:active { transform: scale(0.98); }

        .ag-help-text {
          margin-top: 18px;
          font-size: 0.86rem;
          color: #556066;
          text-align: center;
          animation: fadeInUp .9s ease both;
        }
        .ag-footer-note {
          margin-top: 22px;
          text-align: center;
          font-size: 0.82rem;
          color: #64748b;
          animation: fadeInUp 1.1s ease both;
        }

        @media (max-width: 768px) {
          .ag-header-inner { padding: 0 16px; }
          .ag-church-banner { padding: 24px 16px 20px; }
          .ag-church-name { font-size: 1.6rem; }
          .ag-main { margin: 20px auto 32px; padding: 0 16px; }
          .ag-mpesa-body { padding: 28px 22px 22px; }
          .giving-orb.orb-3 { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
          *, *::before, *::after {
            animation-duration: 0.001ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.001ms !important;
          }
        }
    </style>
</head>
<body class="giving-page-body">

    <!-- Animated live background orbs -->
    <span class="giving-orb orb-1"></span>
    <span class="giving-orb orb-2"></span>
    <span class="giving-orb orb-3"></span>

    <header class="ag-header">
        <div class="ag-header-inner">
            <a href="../index.html" class="ag-logo">
                <span class="ag-logo-icon">SDA</span>
                <div class="ag-logo-text">
                    <span class="ag-logo-title">KUS SDA Church</span>
                    <span class="ag-logo-sub">Admin Login</span>
                </div>
            </a>
            <nav class="ag-header-nav">
                <a href="../index.html" class="ag-nav-link">Back to Site</a>
            </nav>
        </div>
    </header>

    <section class="ag-church-banner">
        <h1 class="ag-church-name">Kisii University SDA</h1>
        <p class="ag-church-address">Church Management System Login</p>
    </section>

    <main class="ag-main">
        <section class="ag-mpesa-section">
            <div class="ag-mpesa-header">Secure Admin Access</div>
            <div class="ag-mpesa-body">
                <?php if($error): ?>
                    <div class="alert"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="ag-form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
                    </div>
                       <div class="ag-form-group">
                        <label for="email">Email</label>
                        <input type="text" class="form-control" id="email" name="email" required autocomplete="email">
                    </div>
                    
                    
                    <div class="ag-form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="ag-continue-btn">Login</button>
                </form>

                <p class="ag-help-text">Need help? Contact the site administrator or use your official church credentials.</p>
                <p class="ag-footer-note">Please keep your login details confidential.</p>
            </div>
        </section>
    </main>
</body>
</html>