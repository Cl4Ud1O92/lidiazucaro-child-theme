<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, shrink-to-fit=no">
    
    <!-- PWA Meta Complete -->
    <meta name="theme-color" content="#10b981">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="LZ WebApp">
    
    <!-- Manifest PWA -->
    <link rel="manifest" href="<?php echo get_stylesheet_directory_uri(); ?>/manifest.json">
    <link rel="apple-touch-icon" href="<?php echo get_stylesheet_directory_uri(); ?>/images/logo-192.png">
    
    <?php wp_head(); ?>
    
    <style>
        /* KILL PADRE HERO/NAVBAR - MA NON LOGIN OVERLAY */
        .hero-wrap, #ftco-navbar, .navbar, #home, [class*="hero"], 
        .ftco-section, .site-header, .main-navigation,
        #breadcrumbs, .page-title,
        /* ESCLUSI overlay login */
        *:not(#webapp-overlay):not(#webapp-overlay *):not(#webapp-login):not(#webapp-login *) { 
            display: none !important; 
            visibility: hidden !important; 
            height: 0 !important; 
            opacity: 0 !important; 
            overflow: hidden !important;
        }
        
        /* FORZA VISIBILE overlay + form login */
        #webapp-overlay, #webapp-overlay *, #webapp-login,
        #webapp-overlay input, #webapp-overlay button,
        #webapp-overlay label { 
            display: block !important; 
            visibility: visible !important; 
            opacity: 1 !important; 
            height: auto !important;
            position: relative !important;
        }
        
        /* BODY CLEAN WEBAPP */
        body.webapp-logo-img { 
            margin: 0 !important; 
            padding: 0 !important; 
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif !important; 
            background: linear-gradient(180deg, #f9fafb 0%, #f1f5f9 100%) !important;
            line-height: 1.6 !important;
        }
        
        /* HEADER FIXED 55px LOGO CENTER */
        .logo-header {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 55px !important;
            background: rgba(255,255,255,0.98) !important;
            backdrop-filter: saturate(180%) blur(20px) !important;
            border-bottom: 1px solid #e5e7eb !important;
            z-index: 99999 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
            transition: all 0.3s ease !important;
        }
        
        .logo-img {
            height: 38px !important;
            max-height: 38px !important;
            width: auto !important;
            object-fit: contain !important;
            filter: drop-shadow(0 2px 8px rgba(0,0,0,0.1)) !important;
        }
        
        .logo-lz-fallback {
            font-size: 1.6rem !important;
            font-weight: 900 !important;
            color: #d4a574 !important;
            letter-spacing: -0.5px !important;
            margin: 0 !important;
        }
        
        /* SCROLLBAR CUSTOM */
        ::-webkit-scrollbar {
            width: 6px !important;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9 !important;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1 !important;
            border-radius: 3px !important;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8 !important;
        }
    </style>
</head>
<body <?php body_class('webapp-logo-img dashboard-ready'); ?>>

<!-- HEADER LOGO FIXED -->
<header class="logo-header">
    <?php 
    // Priorità: Child logo → Padre logo → Fallback testo
    $logo_child = get_stylesheet_directory_uri() . '/images/logo-lz.png';
    $logo_parent = get_template_directory_uri() . '/images/logo.png';
    
    if (file_exists(get_stylesheet_directory() . '/images/logo-lz.png')) : ?>
        <img src="<?php echo $logo_child; ?>" alt="Lidia Zucaro Salone" class="logo-img" loading="eager">
    <?php elseif (file_exists(get_template_directory() . '/images/logo.png')) : ?>
        <img src="<?php echo $logo_parent; ?>" alt="LZ Salone" class="logo-img" loading="eager">
    <?php else : ?>
        <h1 class="logo-lz-fallback">L Z</h1>
    <?php endif; ?>
</header>

<!-- MAIN CONTENT -->
<main class="dashboard-container">
    <?php // Contenuto template (page-clienti.php, page-admin.php) ?>
</main>

<?php wp_footer(); ?>
</body>
</html>
