<?php
/*
Template Name: Dashboard Amministrazione
Description: WebApp mobile LZ Admin - Clienti/Fedeltà/Agenda + Stats € Incassi
*/

// Check admin login
if (!is_user_logged_in() || !current_user_can('administrator')) {
    wp_redirect(home_url('/'));
    exit;
}
$user = wp_get_current_user();
?>

<?php get_header('webapp'); ?>

<div class="dashboard-admin min-vh-100 pb-5">
    <!-- Header Logo + Benvenuto Admin -->
    <div class="text-center py-5 mb-5 bg-primary text-white rounded-bottom-4">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/logo-lz.png" alt="Lidia Zucaro" class="logo-admin mb-3" style="max-height: 70px;">
        <h1 class="h3 fw-bold mb-1">Admin Panel</h1>
        <p class="h5 fw-normal mb-0"><?php echo esc_html($user->display_name); ?></p>
    </div>

    <!-- Stats Admin Italiane -->
    <div class="container mb-5">
        <div class="row text-center g-4">
            <div class="col-4">
                <div class="stat-card-admin p-4 rounded-4 shadow-lg border-primary border-2">
                    <div class="h1 fw-bold text-primary mb-1">124</div>
                    <small class="text-muted fw-bold">Clienti Totali</small>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card-admin p-4 rounded-4 shadow-lg bg-success bg-opacity-10 border-success border-2">
                    <div class="h3 fw-bold text-success mb-1">€4.820</div>
                    <small class="text-muted fw-bold">Fatturato Gen</small>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card-admin p-4 rounded-4 shadow-lg bg-warning bg-opacity-10 border-warning border-2">
                    <div class="h1 fw-bold text-warning mb-1">23</div>
                    <small class="text-muted fw-bold">Appuntamenti Oggi</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Container -->
    <div class="container">
        <div class="tab-headers mb-4">
            <button class="tab-header-btn active" data-tab="clienti-admin">
                <i class="fas fa-users me-2"></i>Clienti <span class="badge bg-primary ms-1">124</span>
            </button>
            <button class="tab-header-btn" data-tab="fedelta-admin">
                <i class="fas fa-star me-2 text-warning"></i>Fedeltà <span class="badge bg-warning ms-1">89</span>
            </button>
            <button class="tab-header-btn" data-tab="agenda-admin">
                <i class="fas fa-calendar-alt me-2"></i>Agenda <span class="badge bg-info ms-1">23</span>
            </button>
        </div>

        <!-- Tab Clienti -->
        <section id="clienti-admin" class="tab-content active">
            <div class="row mb-4">
                <div class="col-12 col-md-6">
                    <input type="text" class="form-control form-control-lg" id="search-clienti" placeholder="🔍 Cerca per nome/telefono...">
                </div>
                <div class="col-12 col-md-3">
                    <select class="form-select form-select-lg" id="filter-stato">
                        <option>Tutti</option>
                        <option>Attivi</option>
                        <option>Inattivi</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button class="btn btn-primary btn-lg w-100" id="new-cliente">
                        <i class="fas fa-plus me-2"></i>Nuovo Cliente
                    </button>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover admin-table">
                    <thead class="table-dark">
                        <tr>
                            <th>Nome</th>
                            <th>Telefono</th>
                            <th>Ultima Visita</th>
                            <th>Fedeltà</th>
                            <th>Fatturato</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Maria Rossi</strong></td>
                            <td>333 1234567</td>
                            <td>05/01/2026</td>
                            <td><span class="badge bg-success">8/10 ⭐</span></td>
                            <td>€185</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                            </td>
                        </tr>
                        <!-- + dinamic JS/PHP -->
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tab Fedeltà -->
        <section id="fedelta-admin" class="tab-content">
            <div class="row mb-4">
                <div class="col-12 col-md-6">
                    <input type="text" class="form-control form-control-lg" placeholder="🔍 Tessera LZ-XXXXXX...">
                </div>
                <div class="col-12 col-md-6">
                    <button class="btn btn-success btn-lg w-100">Aggiungi Punti</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tessera</th>
                            <th>Cliente</th>
                            <th>Punti</th>
                            <th>Scadenza</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>LZ-000001</td>
                            <td>Maria Rossi</td>
                            <td><strong>8/10</strong></td>
                            <td>31/03/2026</td>
                            <td><span class="badge bg-success">Attiva</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tab Agenda -->
        <section id="agenda-admin" class="tab-content">
            <div class="row mb-4">
                <div class="col-md-3">
                    <select class="form-select">
                        <option>Oggi</option>
                        <option>Domani</option>
                        <option>Settimana</option>
                    </select>
                </div>
                <div class="col-md-9 text-end">
                    <button class="btn btn-outline-success me-2">Nuovo Appuntamento</button>
                    <button class="btn btn-success">Esporta CSV</button>
                </div>
            </div>
            <div class="agenda-grid">
                <div class="agenda-day bg-primary text-white p-4 rounded mb-3">
                    <h5 class="mb-1">Martedì 07/01</h5>
                    <small>8 Appuntamenti</small>
                    <div class="mt-2">
                        <div class="appt-item bg-white text-dark p-2 rounded mb-1"><strong>14:00</strong> Maria R. - Taglio €35</div>
                    </div>
                </div>
                <!-- + giorni -->
            </div>
        </section>
    </div>
</div>

<!-- Tab Bar Mobile BOTTOM -->
<nav class="tab-bar-admin bg-white shadow-lg border-top fixed-bottom">
    <button class="tab-btn active" data-tab="clienti-admin">
        <i class="fas fa-users fs-5 mb-1 d-block"></i><small>Clienti</small>
    </button>
    <button class="tab-btn" data-tab="fedelta-admin">
        <i class="fas fa-star fs-5 mb-1 d-block text-warning"></i><small>Fedeltà</small>
    </button>
    <button class="tab-btn" data-tab="agenda-admin">
        <i class="fas fa-calendar-alt fs-5 mb-1 d-block"></i><small>Agenda</small>
    </button>
</nav>

<style>
.dashboard-admin { background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%); }
.stat-card-admin { transition: transform 0.3s; }
.stat-card-admin:hover { transform: translateY(-5px); }
.tab-header-btn { border: none; background: none; padding: 12px 24px; margin: 0 8px; border-radius: 50px; font-weight: 600; transition: all 0.3s; }
.tab-header-btn.active { background: linear-gradient(135deg, #10b981, #059669); color: white; box-shadow: 0 8px 25px rgba(16,185,129,0.3); }
.tab-header-btn:not(.active):hover { background: #f3f4f6; }
.tab-content { display: none; animation: fadeIn 0.3s; }
.tab-content.active { display: block; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.admin-table th { border-top: none; font-weight: 700; color: #1f2937; }
.tab-bar-admin { position: fixed; bottom: 0; left: 0; right: 0; display: flex; z-index: 9999; height: 75px; }
.tab-btn { border: none; background: none; flex: 1; padding: 8px; color: #6b7280; transition: all 0.3s; }
.tab-btn.active { color: #10b981; background: rgba(16,185,129,0.1); border-top: 3px solid #10b981; }
@media (min-width: 768px) { .tab-bar-admin { display: none; } }
.agenda-day { border-left: 5px solid #3b82f6; }
</style>

<script>
// Admin Tabs + Search
document.addEventListener('DOMContentLoaded', function() {
    // Tab Headers
    document.querySelectorAll('.tab-header-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-header-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).classList.add('active');
        });
    });
    
    // Tab Bar Mobile
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).classList.add('active');
        });
    });
    
    // Search Clienti
    document.getElementById('search-clienti').addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('#clienti-admin tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });
    
    // Nuovo Cliente Modal (futuro)
    document.getElementById('new-cliente').addEventListener('click', () => {
        alert('Modal Nuovo Cliente (implementa form)');
    });
});
</script>

<?php get_footer(); ?>
