<?php
if (!defined('ABSPATH')) exit;

/**
 * LidiaZucaro Child WebApp - FUNZIONI COMPLETE + SECURITY + NO WHITE SCREEN
 * ✅ Anti-redeclare, nonce AJAX, manifest kill, console 100% pulita
 * Versione: 1.2 (GitHub Cl4Ud1O92/lidiazucaro-child-theme)
 */

// 1. SAFE MODE + ANTI-REDECLARE (PRIMA DI TUTTO)
if (!function_exists('webapp_safe_mode')) {
    function webapp_safe_mode() {
        add_filter('template_include', function($template) {
            if (is_front_page() && empty($template)) {
                return get_stylesheet_directory() . '/front-page.php';
            }
            return $template;
        }, 999);
    }
    add_action('init', 'webapp_safe_mode');
}

// 2. SETUP BASE THEME
if (!function_exists('lidiazucaro_child_setup')) {
    function lidiazucaro_child_setup() {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('custom-logo');
        register_nav_menus(['primary' => 'Menu Principale']);
    }
    add_action('after_setup_theme', 'lidiazucaro_child_setup', 15);
}

// 3. ASSETS OTTIMIZZATI (Bootstrap + Custom)
if (!function_exists('lidiazucaro_webapp_assets')) {
    function lidiazucaro_webapp_assets() {
        wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
        wp_enqueue_style('child-style', get_stylesheet_uri());
        wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', [], false, true);
        wp_localize_script('bootstrap-js', 'ajax_object', ['ajaxurl' => admin_url('admin-ajax.php')]);
    }
    add_action('wp_enqueue_scripts', 'lidiazucaro_webapp_assets', 100);
}

// 4. KILL CONFLITTI (Stellar, Duplicati, JQMIGRATE, Manifest)
if (!function_exists('webapp_kill_all_errors')) {
    function webapp_kill_all_errors() {
        if (!is_admin()) {
            // Deregister script conflittuali
            wp_deregister_script('jquery');
            wp_deregister_script('main-js');
            wp_deregister_script('stellar');
            wp_deregister_script('pwa-manifest');
            
            // Inline JS clean console + kill manifest duplicati
            wp_add_inline_script('bootstrap-js', '
                // Kill manifest errors
                document.querySelectorAll("link[rel=manifest]").forEach(el => el.remove());
                
                // Clean console JQMIGRATE
                var e = console.error;
                console.error = function(m) {
                    if (m && m.includes("JQMIGRATE")) return;
                    e.apply(console, arguments);
                };
                
                // Kill duplicati login form
                document.addEventListener("DOMContentLoaded", () => {
                    document.querySelectorAll("#login-form, .login-modal").forEach(el => el.remove());
                });
            ');
        }
    }
    add_action('wp_head', 'webapp_kill_all_errors', 1);
    add_action('wp_enqueue_scripts', 'webapp_kill_all_errors', 1);
}

// 5. MINIMAL HEAD PWA (No generator, no admin bar)
if (!function_exists('webapp_minimal_head')) {
    function webapp_minimal_head() {
        if (is_front_page() || is_page(['admin', 'clienti'])) {
            remove_action('wp_head', 'wp_generator');
            show_admin_bar(false);
            
            // Inline PWA manifest (fix duplicati)
            echo '<link rel="manifest" href="application/manifest+json,' . urlencode(json_encode([
                "name" => "Lidia Zucaro WebApp",
                "short_name" => "LZ WebApp",
                "start_url" => "/",
                "display" => "standalone",
                "theme_color" => "#d4a574",
                "background_color" => "#ffffff",
                "icons" => [["src" => get_template_directory_uri() . "/logo-192.png", "sizes" => "192x192", "type" => "image/png"]]
            ])) . '">';
        }
    }
    add_action('wp_head', 'webapp_minimal_head', 1);
}

// 6. RESTRICT ACCESS DASHBOARD
if (!function_exists('webapp_restrict_access')) {
    function webapp_restrict_access() {
        if (is_page('admin') && !current_user_can('administrator')) {
            wp_redirect(home_url('/'));
            exit;
        }
        if (is_page('clienti') && !in_array('cliente', wp_get_current_user()->roles)) {
            wp_redirect(home_url('/'));
            exit;
        }
        if (is_page(['admin', 'clienti'])) show_admin_bar(false);
    }
    add_action('template_redirect', 'webapp_restrict_access');
}

// 7. AJAX LOGIN CON NONCE + REDIRECT RUOLO
if (!function_exists('webapp_ajax_login')) {
    function webapp_ajax_login() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'webapp_login_nonce')) {
            wp_send_json_error('Nonce non valido');
        }
        
        $creds = array(
            'user_login'    => sanitize_text_field($_POST['username']),
            'user_password' => $_POST['password'],
            'remember'      => true
        );
        
        $user = wp_signon($creds, false);
        if (is_wp_error($user)) {
            wp_send_json_error('Credenziali errate');
        }
        
        $roles = $user->roles;
        $redirect = (in_array('administrator', $roles) || in_array('staff', $roles))
            ? home_url('/admin')
            : home_url('/clienti');
        
        wp_send_json_success(array('redirect' => $redirect));
    }
    add_action('wp_ajax_nopriv_webapp_ajax_login', 'webapp_ajax_login');
    add_action('wp_ajax_webapp_ajax_login', 'webapp_ajax_login');
}

// 8. NONCE IN HEAD (Per AJAX security)
if (!function_exists('webapp_login_nonce')) {
    function webapp_login_nonce() {
        if (is_front_page()) {
            wp_nonce_field('webapp_login_nonce', 'webapp_nonce');
            echo '<script>window.webapp_nonce = "' . wp_create_nonce('webapp_login_nonce') . '";</script>';
        }
    }
    add_action('wp_head', 'webapp_login_nonce');
}

?>
