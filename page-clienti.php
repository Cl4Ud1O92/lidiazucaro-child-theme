<?php
/*
Template Name: Dashboard Clienti
Description: WebApp mobile LZ - Fidelity Card, Prenotazioni, Statistiche Italiane
*/

// Check login + ruolo
$user = wp_get_current_user();
if (!is_user_logged_in()) {
    wp_redirect(home_url('/'));
    exit;
}
$user_roles = $user->roles;
if (!in_array('cliente', $user_roles)) {
    wp_die('Non autorizzato. Contatta admin.');
}
?>

<?php get_header('webapp'); ?>

<div class="dashboard-container min-vh-100 pb-5">
    <!-- Header Logo + Benvenuto -->
    <div class="text-center py-5 mb-5">
        <h1 class="h3 text-primary mb-1">Benvenuto!</h1>
        <p class="h5 fw-normal text-muted"><?php echo esc_html($user->display_name); ?></p>
    </div>

    <!-- Tessera Fidelity Card (Placeholder - personalizza con DB/punti) -->
    <div class="container mb-5">
        <h3 class="text-center mb-4">La Tua Tessera Fidelity</h3>
        <div class="row justify-content-center">
            <div class="col-md-6 col-12">
                <div class="card fidelity-card shadow-lg border-0 mx-auto" style="max-width: 350px;">
                    <div class="card-body p-4 text-center position-relative">
                        <!-- Sfondo gradient stile salone -->
                        <div class="fidelity-bg position-absolute top-0 start-0 w-100 h-100 rounded-3" style="
                            background: linear-gradient(135deg, #d4a574 0%, #f4e4d9 50%, #ffffff 100%);
                            z-index: -1;
                        "></div>
                        
                        <!-- Numero Tessera -->
                        <h4 class="fw-bold mb-4 text-primary">LZ-<?php echo str_pad($user->ID, 6, '0', STR_PAD_LEFT); ?></h4>
                        
                        <!-- Punti/Stato (placeholder) -->
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="bg-success bg-opacity-10 p-3 rounded-2">
                                    <small class="text-success fw-bold">Punti</small>
                                    <div class="h3 fw-bold text-success">8/10</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-warning bg-opacity-10 p-3 rounded-2">
                                    <small class="text-warning fw-bold">Prossimo</small>
                                    <div class="h5 fw-bold text-warning">Gratis!</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Barcode/QR placeholder -->
                        <div class="barcode-placeholder bg-light p-3 rounded mb-3">
                            <svg viewBox="0 0 300 50" class="w-100">
                                <rect x="10" y="10" width="5" height="30" rx="2" fill="#333"/>
                                <rect x="20" y="5" width="3" height="40" rx="1" fill="#333"/>
                                <!-- + altri per realistico -->
                            </svg>
                        </div>
                        
                        <small class="text-muted">Scansiona per verificare</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prenota Appuntamento -->
    <div class="container">
        <h3 class="text-center mb-4 pb-3 border-bottom border-primary border-2">Prenota Appuntamento</h3>
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="card shadow-xl border-0">
                    <div class="card-body p-4 p-lg-5">
                        <!-- Servizio -->
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5 mb-2 d-block">Servizio</label>
                            <select class="form-select form-select-lg" id="servizio-select">
                                <option value="taglio-uomo">Taglio Uomo - €25</option>
                                <option value="taglio-donna">Taglio Donna - €35</option>
                                <option value="colore">Colore - €50</option>
                                <option value="shampoo">Shampoo - €15</option>
                            </select>
                        </div>
                        
                        <!-- Data + Ora -->
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-5 mb-2">Data</label>
                                <input type="date" class="form-control form-control-lg" id="data-app" min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold fs-5 mb-2">Ora</label>
                                <select class="form-select form-select-lg" id="ora-app">
                                    <option>09:00</option><option>10:00</option><option>11:00</option>
                                    <option>14:00</option><option>15:00</option><option>16:00</option>
                                    <option>17:00</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- CTA Prenota -->
                        <div class="text-center">
                            <button class="btn btn-lg btn-primary px-5 py-3 fw-bold shadow-lg fs-4" id="btn-prenota" style="min-width: 250px;">
                                <i class="fas fa-calendar-check me-2"></i>Prenota Ora
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prossimi Appuntamenti -->
        <div class="mt-5">
            <h4 class="text-center mb-4 pb-2 border-bottom">Prossimi Appuntamenti</h4>
            <div class="list-group list-group-flush shadow-sm">
                <div class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                    <div>
                        <div class="fw-bold">Taglio Donna</div>
                        <small class="text-muted">10 Gen 2026 • 14:00 • €35</small>
                    </div>
                    <span class="badge bg-success rounded-pill px-3 py-2">Confermato</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center px-4 py-3 border-top">
                    <div>
                        <div class="fw-bold">Shampoo</div>
                        <small class="text-muted">15 Gen 2026 • 10:00 • €15</small>
                    </div>
                    <span class="badge bg-warning rounded-pill px-3 py-2">Da Confermare</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card { background: linear-gradient(135deg, #f8f9ff 0%, #e8ecff 100%); border: 2px solid #e1e8ff; }
.fidelity-card { border: 3px solid #ffd4a5 !important; box-shadow: 0 20px 40px rgba(212,165,116,0.15) !important; }
.fidelity-gradient { opacity: 0.8; }
.tab-bar { position: fixed; bottom: 0; left: 0; right: 0; display: flex; z-index: 9999; height: 70px; }
.tab-btn.active { color: #10b981; background: rgba(16,185,129,0.1); border-top: 3px solid #10b981; }
@media (min-width: 768px) { .tab-bar { display: none; } .pb-5 { padding-bottom: 2rem !important; } }
.logo-dashboard { filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1)); }
</style>

<script>
// Prenotazione AJAX-like
document.getElementById('btn-prenota').addEventListener('click', function() {
    const servizio = document.getElementById('servizio-select').value;
    const data = document.getElementById('data-app').value;
    const ora = document.getElementById('ora-app').value;
    
    if (!data || !ora) {
        alert('⚠️ Seleziona data e ora!');
        return;
    }
    
    // Simula AJAX
    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Prenotando...';
    this.disabled = true;
    
    setTimeout(() => {
        alert(`✅ Prenotazione confermata!\n${servizio.replace('-', ' ').toUpperCase()} - ${data} ${ora}`);
        this.innerHTML = '<i class="fas fa-calendar-check me-2"></i>Prenotato!';
        this.classList.add('btn-success');
        this.classList.remove('btn-primary');
    }, 1500);
});

// Tab bar mobile
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

<?php get_footer(); ?>
