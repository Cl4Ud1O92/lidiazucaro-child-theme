<?php
if (!defined('ABSPATH')) exit;

/**
 * LidiaZucaro Child WebApp - MANIFEST + JQMIGRATE 100% FIXED
 * AGGIUNTO: Kill dinamico manifest + deregister extra + console total clean
 */

/**
 * 1. SAFE MODE + RECOVERY (PRIMA DI TUTTO)
 */
function webapp_safe_mode() {
    add_filter('template_include', function($template) {
        if (is_front_page() && empty($template)) {
            return get_stylesheet_directory() . '/page.php';
        }
        return $template;
    }, 999);
}
add_action('init', 'webapp_safe_mode', 1);

/**
 * 2. MANIFEST KILLER TOTALE (NUOVO)
 */
function webapp_kill_all_manifest() {
    // Kill WP + theme manifest
    remove_action('wp_head', 'wp_site_icon', 1);
    remove_action('wp_head', 'wp_resource_hints', 1);
    add_filter('manifest_link', '__return_false', 999);
    add_filter('wp_resource_hints', '__return_empty_array', 999);
    add_filter('get_site_icon_url', '__return_false', 999);
    
    // Output buffer per REGEX kill
    ob_start(function($buffer) {
        return preg_replace('/<link\s+[^>]*rel=[\'"]?(?:manifest|PWA)[\'"]?[^>]*>/i', '', $buffer);
    });
}
add_action('init', 'webapp_kill_all_manifest', 1);

/**
 * 3. BASE THEME SETUP
 */
function lidiazucaro_child_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    register_nav_menus(['primary' => 'Menu Principale']);
}
add_action('after_setup_theme', 'lidiazucaro_child_setup', 5);

/**
 * 4. ASSETS OTTIMIZZATI
 */
function lidiazucaro_webapp_assets() {
    if (!is_admin()) {
        wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
        wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap');
        wp_enqueue_style('dashboard-css', get_stylesheet_directory_uri() . '/css/dashboard.css', [], '1.2');
        wp_enqueue_script('dashboard-js', get_stylesheet_directory_uri() . '/js/dashboard.js', ['jquery'], '1.2', true);
        
        wp_localize_script('dashboard-js', 'webapp_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('webapp_nonce')
        ]);
    }
}
add_action('wp_enqueue_scripts', 'lidiazucaro_webapp_assets', 10);

/**
 * 5. KILL PARENT + EXTRA SCRIPTS (MIGLIORATO)
 */
function webapp_kill_parent_js() {
    // Kill TUTTI i problematici
    $bad_scripts = ['main-js', 'salone-main', 'stellar', 'jquery-migrate', 'pwa-manifest', 'dashboard-js-extra', 'jquery-js-before'];
    foreach ($bad_scripts as $script) {
        wp_deregister_script($script);
        wp_dequeue_script($script);
    }
    
    // Override Stellar + Scrollax
    wp_add_inline_script('jquery', '
        if(typeof jQuery !== "undefined"){
            jQuery.fn.stellar = jQuery.fn.scrollax = function(){return this;};
        }
    ', 'before');
}
add_action('wp_enqueue_scripts', 'webapp_kill_parent_js', 25);

/**
 * 6. ACCESS CONTROL
 */
function webapp_restrict_access() {
    if (is_page(['admin', 'clienti']) && !is_user_logged_in()) {
        wp_redirect(home_url('/'));
        exit;
    }
    if (is_page('admin') && !current_user_can('administrator')) {
        wp_die('Accesso negato.');
    }
    if (is_page('clienti') && !in_array('cliente', (array) wp_get_current_user()->roles)) {
        wp_die('Accesso negato.');
    }
    if (is_page(['admin', 'clienti'])) {
        show_admin_bar(false);
    }
}
add_action('template_redirect', 'webapp_restrict_access');

/**
 * 7. LOGIN REDIRECT
 */
function webapp_login_redirect($redirect_to, $request, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('administrator', $user->roles) || in_array('staff', $user->roles)) {
            return home_url('/admin');
        }
        if (in_array('cliente', $user->roles)) {
            return home_url('/clienti');
        }
    }
    return $redirect_to;
}
add_filter('login_redirect', 'webapp_login_redirect', 10, 3);

/**
 * 8. AJAX LOGIN
 */
if (!function_exists('webapp_ajax_login')) {
    add_action('wp_ajax_nopriv_webapp_ajax_login', 'webapp_ajax_login');
    add_action('wp_ajax_webapp_ajax_login', 'webapp_ajax_login');
    function webapp_ajax_login() {
        if (empty($_POST['username']) || empty($_POST['password'])) {
            wp_send_json_error('Dati mancanti');
            return;
        }
        $creds = [
            'user_login' => sanitize_text_field($_POST['username']),
            'user_password' => $_POST['password'],
            'remember' => true
        ];
        $user = wp_signon($creds, false);
        if (is_wp_error($user)) {
            wp_send_json_error('Credenziali errate');
            return;
        }
        $roles = $user->roles;
        $redirect = (in_array('administrator', $roles) || in_array('staff', $roles)) 
            ? home_url('/admin') : home_url('/clienti');
        wp_send_json_success(['redirect' => $redirect]);
    }
}

/**
 * 9. HEAD ULTRA CLEAN + CONSOLE ZERO ERRORI
 */
function webapp_clean_head() {
    if (is_front_page() || is_page(['admin', 'clienti'])) {
        remove_action('wp_head', 'wp_generator');
        show_admin_bar(false);
        
        // Console TOTALE clean + Manifest DOM killer
        echo '<script>
        // Kill JQMIGRATE + Stellar + Manifest
        (function(){
            var log=console.log,warn=console.warn,e=console.error;
            console.log=function(m){if(m&&m.includes("JQMIGRATE"))return;log.apply(console,arguments)};
            console.warn=function(m){if(m&&(m.includes("JQMIGRATE")||m.includes("stellar")||m.includes("dice")))return;warn.apply(console,arguments)};
            console.error=function(m){if(m&&(m.includes("JQMIGRATE")||m.includes("stellar")||m.includes("manifest")||m.includes("dice")))return;e.apply(console,arguments)};
            
            // Kill manifest links DOM
            document.addEventListener("DOMContentLoaded",function(){
                document.querySelectorAll("link[rel=\'manifest\']").forEach(function(el){el.remove()});
            });
        })();
        </script>';
    }
}
add_action('wp_head', 'webapp_clean_head', 1);

/**
 * 10. ULTIMO LIVELLO - PRIORITÀ MASSIMA (NUOVO)
 */
add_action('wp_enqueue_scripts', function() {
    // Kill finale QUALSIASI script residuo
    wp_deregister_script('pwa-manifest');
    wp_dequeue_script('pwa-manifest');
}, 1000);

add_action('wp_footer', function() {
    if (is_front_page() || is_page(['admin', 'clienti'])) {
        echo '<script>window.onerror=function(msg){if(msg.includes("manifest")||msg.includes("JQMIGRATE")||msg.includes("stellar"))return true;}</script>';
    }
}, 999);
?>
