<?php
get_header('webapp');
?>

<div class="landing-container text-center py-5 min-vh-100 d-flex flex-column justify-content-center" style="z-index: 100;">
    <div class="logo-landing mb-5">
        <?php 
        $logo_child = get_stylesheet_directory_uri() . '/images/logo-lz.png';
        $logo_parent = get_template_directory_uri() . '/images/logo.png';
        if (file_exists(get_stylesheet_directory() . '/images/logo-lz.png')) : ?>
            <img src="<?php echo $logo_child; ?>" alt="Lidia Zucaro" style="max-height: 200px;">
        <?php elseif (file_exists(get_template_directory() . '/images/logo.png')) : ?>
            <img src="<?php echo $logo_parent; ?>" alt="LZ Salone" style="max-height: 200px;">
        <?php else : ?>
            <h1 style="font-size: 8rem; color: #d4a574;">LZ</h1>
        <?php endif; ?>
        <p class="h5 text-muted mt-3">WebApp Salone Lidia Zucaro</p>
    </div>
    
    <?php if (is_user_logged_in()) : 
        $user = wp_get_current_user();
        $roles = $user->roles;
        if (in_array('administrator', $roles) || in_array('staff', $roles)) wp_redirect('/admin');
        elseif (in_array('cliente', $roles)) wp_redirect('/clienti');
        exit;
    endif; ?>
    
    <!-- BOTTONCINO INVINCIBILE -->
    <button id="btn-login-webapp" class="btn btn-primary btn-lg px-5 py-3 shadow-lg mb-4" 
            style="font-size: 1.25rem; border-radius: 50px; z-index: 9999 !important; position: relative !important; min-height: 60px; font-weight: bold;">
        🔐 Accedi Dashboard
    </button>
    <a href="<?php echo wp_lostpassword_url(); ?>" class="btn btn-link text-muted small" target="_blank">Dimenticato?</a>
</div>

<!-- OVERLAY UNICO -->
<div id="webapp-overlay" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.9); z-index:99999; display:flex; align-items:center; justify-content:center;">
    <div style="background:white; padding:2.5rem; border-radius:20px; max-width:420px; width:90%; box-shadow:0 25px 50px rgba(0,0,0,0.5); position:relative;">
        <button id="webapp-close" style="position:absolute; top:1rem; right:1.5rem; background:none; border:none; font-size:2.5rem; cursor:pointer; color:#999; width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center;">×</button>
        <h3 style="text-align:center; color:#333; margin-bottom:1.5rem;">Login WebApp</h3>
        <form id="webapp-login">
            <input id="webapp-user" type="text" placeholder="Username" style="width:100%; padding:12px; margin-bottom:1rem; border:2px solid #ddd; border-radius:8px; font-size:16px;" required>
            <input id="webapp-pass" type="password" placeholder="Password" style="width:100%; padding:12px; margin-bottom:1rem; border:2px solid #ddd; border-radius:8px; font-size:16px;" required>
            <div id="webapp-msg" style="min-height:1.5rem; margin-bottom:1rem; font-weight:500;"></div>
            <button type="submit" style="width:100%; padding:12px; background:#10b981; color:white; border:none; border-radius:8px; font-size:16px; font-weight:bold; cursor:pointer;">Entra</button>
        </form>
    </div>
</div>

<script>
// JS INLINE - NO CONFLITTI
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btn-login-webapp');
    const overlay = document.getElementById('webapp-overlay');
    const close = document.getElementById('webapp-close');
    const form = document.getElementById('webapp-login');
    const msg = document.getElementById('webapp-msg');
    
    if (!btn || !overlay) return console.error('Elementi mancanti');
    
    // Apri
    btn.onclick = (e) => {
        e.preventDefault();
        overlay.style.display = 'flex';
        document.getElementById('webapp-user').focus();
    };
    
    // Chiudi
    close.onclick = () => overlay.style.display = 'none';
    overlay.onclick = (e) => { if (e.target === overlay) overlay.style.display = 'none'; };
    
    // Auto-fill
    const user = localStorage.getItem('lz_user');
    const pass = localStorage.getItem('lz_pass');
    if (user && pass) {
        document.getElementById('webapp-user').value = user;
        document.getElementById('webapp-pass').value = atob(pass);
        btn.innerHTML = '🚀 Auto-Login';
        btn.style.background = '#10b981';
    }
    
    // AJAX
    form.onsubmit = (e) => {
        e.preventDefault();
        const username = document.getElementById('webapp-user').value;
        const password = document.getElementById('webapp-pass').value;
        
        localStorage.setItem('lz_user', username);
        localStorage.setItem('lz_pass', btoa(password));
        
        msg.innerHTML = '⏳ Accesso...';
        msg.style.color = '#10b981';
        
        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=webapp_ajax_login&username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                msg.innerHTML = '✅ Redirect...';
                setTimeout(() => location.href = data.data.redirect, 800);
            } else {
                msg.innerHTML = '❌ ' + (data.data || 'Errore');
                msg.style.color = '#ef4444';
            }
        })
        .catch(() => {
            msg.innerHTML = '❌ Errore rete';
            msg.style.color = '#ef4444';
        });
    };
});
</script>

<?php get_footer(); ?>
