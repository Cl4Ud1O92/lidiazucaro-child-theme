<!DOCTYPE html>
<html <?php language_attributes(); ?> class="webapp-logo-img">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    
    <!-- PWA Meta Completi -->
    <meta name="theme-color" content="#d4a574">
    <meta name="background-color" content="#ffffff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="LZ WebApp">
    
    <!-- Open Graph Salone -->
    <meta property="og:title" content="Lidia Zucaro WebApp">
    <meta property="og:description" content="Dashboard Salone Parrucchiere">
    <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/logo-512.png">
    
    <?php wp_head(); ?>
    
    <style>
        /* CRITICO: Kill vetrina + PWA minimal */
        .hero-wrap, #ftco-navbar, .navbar, #home, [class*="hero"],
        .ftco-section, .site-header, .main-navigation,
        #breadcrumbs, .page-title { 
            display: none !important; 
        }
        
        /* FIX OVERLAY LOGIN - WHITELIST COMPLETA */
        #webapp-overlay, 
        #webapp-overlay *,
        #webapp-overlay form#webapp-login,
        #webapp-overlay input,
        #webapp-overlay button,
        #webapp-overlay label {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            height: auto !important;
            position: relative !important;
            z-index: 9999 !important;
        }
        
        /* Logo Sticky Top */
        .webapp-logo-img .logo-container {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(135deg, #d4a574 0%, #f4e4d9 100%);
            padding: 1rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(212,165,116,0.3);
        }
        
        .webapp-logo {
            max-height: 80px;
            width: auto;
        }
        
        /* Loading Overlay */
        #loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(244,228,217,0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            backdrop-filter: blur(5px);
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #d4a574;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive Safe Area PWA */
        @media (display-mode: standalone) {
            body { padding-bottom: env(safe-area-inset-bottom); }
        }
    </style>
</head>
<body>
    <!-- Logo LZ Sticky -->
    <div class="logo-container">
        <img src="<?php echo get_template_directory_uri(); ?>/logo-lz.png" alt="Lidia Zucaro Parrucchieri" class="webapp-logo">
    </div>
    
    <main>
        <?php while (have_posts()) : the_post(); ?>
            <?php the_content(); ?>
        <?php endwhile; ?>
    </main>
    
    <!-- Loading Overlay (post-login) -->
    <div id="loading-overlay" style="display: none;">
        <div>
            <div class="spinner"></div>
            <p style="margin-top: 1rem; color: #d4a574; font-weight: bold;">Caricamento Dashboard...</p>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>
</html>
