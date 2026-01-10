<?php
/* 
Template Name: Landing WebApp 
Description: Landing LZ + Login AJAX → Dashboard Admin/Clienti
*/

get_header('webapp'); ?>

<div class="dashboard-container fade-in">
    <!-- Hero Landing -->
    <div style="text-align: center; padding: 4rem 2rem;">
        <h1 style="font-size: clamp(2rem, 8vw, 4rem); margin-bottom: 1rem; color: var(--text-dark);">
            Benvenuto nel Dashboard
        </h1>
        <p style="font-size: 1.2rem; color: #666; margin-bottom: 3rem;">
            Lidia Zucaro Parrucchieri - Gestione Salone
        </p>
        
        <!-- Bottone Accedi Dashboard -->
        <button id="access-dashboard" class="btn-login-landing" style="
            background: linear-gradient(135deg, var(--primary-gold), var(--gold-dark));
            color: white; border: none; padding: 1.5rem 3rem; 
            border-radius: 50px; font-size: 1.3rem; font-weight: 600;
            box-shadow: var(--shadow-gold); cursor: pointer;
            transition: all 0.3s ease;">
            🔐 Accedi Dashboard
        </button>
    </div>
</div>

<!-- Overlay Login -->
<div id="webapp-overlay" style="display: none;">
    <form id="webapp-login">
        <h2 style="color: var(--primary-gold); margin-bottom: 1.5rem;">Login WebApp</h2>
        
        <input type="text" id="username" placeholder="Username" required autocomplete="username">
        <input type="password" id="password" placeholder="Password" required autocomplete="current-password">
        
        <input type="hidden" id="webapp_nonce" value="<?php echo wp_create_nonce('webapp_login_nonce'); ?>">
        
        <button type="submit" id="login-btn">Accedi</button>
        <button type="button" id="close-overlay" style="
            background: none; border: 2px solid #ddd; color: #666;
            padding: 0.8rem 2rem; border-radius: 50px; margin-top: 1rem;
            cursor: pointer;">Annulla</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('webapp-overlay');
    const accessBtn = document.getElementById('access-dashboard');
    const closeBtn = document.getElementById('close-overlay');
    const form = document.getElementById('webapp-login');
    const loginBtn = document.getElementById('login-btn');
    const loadingOverlay = document.getElementById('loading-overlay');
    
    // Apri overlay
    accessBtn.addEventListener('click', () => {
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });
    
    // Chiudi overlay
    closeBtn.addEventListener('click', () => {
        overlay.style.display = 'none';
        document.body.style.overflow = 'auto';
    });
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            overlay.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
    
    // AJAX Login Reale (no localStorage)
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        const nonce = document.getElementById('webapp_nonce').value;
        
        loginBtn.disabled = true;
        loginBtn.textContent = 'Accesso...';
        
        const formData = new FormData();
        formData.append('action', 'webapp_ajax_login');
        formData.append('username', username);
        formData.append('password', password);
        formData.append('nonce', nonce);
        
        fetch(ajax_object.ajaxurl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show loading → redirect
                loadingOverlay.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                setTimeout(() => {
                    window.location.href = data.data.redirect;
                }, 1500);
            } else {
                alert('Errore: ' + data.data);
                loginBtn.disabled = false;
                loginBtn.textContent = 'Accedi';
            }
        })
        .catch(error => {
            console.error('Login error:', error);
            alert('Errore connessione');
            loginBtn.disabled = false;
            loginBtn.textContent = 'Accedi';
        });
    });
    
    // Auto-login check (refresh page)
    if ('<?php echo is_user_logged_in() ? "true" : "false"; ?>') {
        const userRoles = <?php echo json_encode(wp_get_current_user()->roles); ?>;
        const redirect = userRoles.includes('administrator') || userRoles.includes('staff') 
            ? '/admin' : '/clienti';
        window.location.href = redirect;
    }
});
</script>

<?php get_footer(); ?>
