<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | BusConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

        /* ═══════════════════════════════════════
           LAYOUT PRINCIPAL — sidebar fixe
        ═══════════════════════════════════════ */

        /* L'ensemble de la page : sidebar + zone droite côte à côte, hauteur plein écran */
        #app-shell {
            display: flex;
            height: 100vh;
            overflow: hidden; /* empêche le scroll global */
            background: #f3f4f6;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: 256px;
            flex-shrink: 0;
            background: #111827;
            color: #fff;
            display: flex;
            flex-direction: column;
            height: 100vh;          /* toujours plein écran */
            position: sticky;       /* reste en place */
            top: 0;
            overflow-y: auto;       /* scroll interne si contenu long */
            z-index: 30;
            transition: transform 0.28s cubic-bezier(.4,0,.2,1);
        }

        /* Sur mobile : sidebar cachée hors écran à gauche */
        @media (max-width: 767px) {
            #sidebar {
                position: fixed;
                left: 0; top: 0;
                transform: translateX(-100%);
            }
            #sidebar.open {
                transform: translateX(0);
                box-shadow: 4px 0 24px rgba(0,0,0,.35);
            }
        }

        /* ── OVERLAY mobile ── */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 29;
            backdrop-filter: blur(2px);
        }
        #sidebar-overlay.open { display: block; }

        /* ── ZONE DROITE (topbar + main) ── */
        #content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;           /* évite overflow sur flex */
            overflow: hidden;
        }

        /* ── TOPBAR ── */
        #topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 16px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            z-index: 20;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }

        /* ── MAIN ── */
        #main-scroll {
            flex: 1;
            overflow-y: auto;       /* seul élément qui scrolle */
            -webkit-overflow-scrolling: touch;
        }

        /* ── NAV ITEMS ── */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #9ca3af;
            text-decoration: none;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: #1f2937; color: #f9fafb; }
        .nav-item.active {
            background: #eff6ff;
            color: #1d4ed8;
            border-left: 3px solid #1d4ed8;
            padding-left: 11px;
        }
        .nav-item .icon { width: 18px; text-align: center; flex-shrink: 0; }
        .nav-section-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #4b5563;
            font-weight: 600;
            padding: 0 14px;
            margin: 18px 0 6px;
        }

        /* ── BADGES ── */
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 600; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }
        .badge-info    { background: #dbeafe; color: #1e40af; }
        .badge-active      { background: #d1fae5; color: #065f46; }
        .badge-maintenance { background: #fed7aa; color: #92400e; }
        .badge-inactive    { background: #fee2e2; color: #991b1b; }
        .status-confirmed  { background: #d1fae5; color: #065f46; }
        .status-pending    { background: #fef3c7; color: #92400e; }
        .status-cancelled  { background: #fee2e2; color: #991b1b; }
        .status-completed  { background: #dbeafe; color: #1e40af; }

        /* ── CARDS ── */
        .card-hover { transition: transform .2s, box-shadow .2s; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 25px -5px rgba(0,0,0,.1); }

        /* ── ANIMATIONS ── */
        @keyframes fadeIn  { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideIn { from{transform:translateX(20px);opacity:0} to{transform:translateX(0);opacity:1} }
        .fade-in  { animation: fadeIn  .3s ease-in-out; }
        .slide-in { animation: slideIn .3s ease-out; }

        /* ── SCROLLBAR sidebar ── */
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }

        /* ── TOGGLE SWITCH ── */
        .toggle-switch { position:relative;display:inline-block;width:52px;height:26px; }
        .toggle-switch input { opacity:0;width:0;height:0; }
        .toggle-slider { position:absolute;cursor:pointer;inset:0;background:#ccc;transition:.4s;border-radius:34px; }
        .toggle-slider:before { position:absolute;content:"";height:18px;width:18px;left:4px;bottom:4px;background:#fff;transition:.4s;border-radius:50%; }
        input:checked + .toggle-slider { background:#10b981; }
        input:checked + .toggle-slider:before { transform:translateX(26px); }

        /* ── TABS ── */
        .tab-button { padding:12px 20px;border-bottom:3px solid transparent;font-weight:500;font-size:.875rem;transition:all .2s;cursor:pointer;color:#6b7280;white-space:nowrap; }
        .tab-button:hover { color:#3b82f6;border-bottom-color:#93c5fd; }
        .tab-button.active { color:#3b82f6;border-bottom-color:#3b82f6; }

        /* ── FORM SECTION ── */
        .form-section { border-left:4px solid #3b82f6;padding-left:12px; }

        /* ── FEATURE TAG ── */
        .feature-tag { background:#f3f4f6;padding:4px 12px;border-radius:20px;font-size:.75rem;color:#374151;display:inline-flex;align-items:center; }

        /* ── DRIVER / BUS CARDS ── */
        .bus-card, .driver-card { transition:all .2s ease; }
        .bus-card:hover, .driver-card:hover { transform:translateY(-4px);box-shadow:0 20px 25px -5px rgba(0,0,0,.1); }
        .driver-avatar { background:linear-gradient(135deg,#3b82f6,#8b5cf6); }
        .rating-stars { color:#fbbf24; }

        /* ── TIMELINE ── */
        .timeline-item { position:relative;padding-left:28px; }
        .timeline-item:before { content:'';position:absolute;left:0;top:8px;width:12px;height:12px;border-radius:50%;background:#3b82f6; }
        .timeline-item:after  { content:'';position:absolute;left:5px;top:24px;width:2px;height:calc(100% - 24px);background:#e5e7eb; }
        .timeline-item:last-child:after { display:none; }

        /* ── RESPONSIVE TABLE ── */
        @media(max-width:640px){
            .table-responsive { display:block;overflow-x:auto;-webkit-overflow-scrolling:touch; }
            .hide-mobile { display:none !important; }
        }

        /* ── HAMBURGER BTN ── */
        #hamburger-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px; height: 36px;
            border-radius: 8px;
            background: transparent;
            border: none;
            cursor: pointer;
            color: #374151;
            transition: background .15s;
        }
        #hamburger-btn:hover { background: #f3f4f6; }
        @media(max-width:767px){ #hamburger-btn { display:flex; } }

        /* Scrollbar main */
        #main-scroll::-webkit-scrollbar { width: 5px; }
        #main-scroll::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- ══════════════════════════════════════════
     OVERLAY MOBILE (clique pour fermer)
══════════════════════════════════════════ -->
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- ══════════════════════════════════════════
     APP SHELL
══════════════════════════════════════════ -->
<div id="app-shell">

    <!-- ══ SIDEBAR FIXE ══ -->
    <aside id="sidebar">

        <!-- Logo -->
        <div class="p-5 border-b border-gray-800 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-green-500 flex items-center justify-center shadow-lg">
                    <i class="fas fa-bus text-white text-base"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white leading-none">Bus<span class="text-green-400">Connect</span></h2>
                    <p class="text-xs text-gray-500 mt-0.5">Administration</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-3 overflow-y-auto">

            <p class="nav-section-label">Tableau de bord</p>
            <a href="{{ route('admins.destinations.index') }}" class="nav-item active">
                <i class="fas fa-tachometer-alt icon text-blue-400"></i>
                <span>Vue d'ensemble</span>
            </a>

            <p class="nav-section-label">Gestion</p>
            <a href="{{ route('admins.destinations.index') }}" class="nav-item">
                <i class="fas fa-route icon text-gray-400"></i>
                <span>Destinations</span>
            </a>
            <a href="{{ route('admins.trajets.index') }}" class="nav-item">
                <i class="fa-brands fa-avianex icon text-gray-400"></i>
                <span>Trajets</span>
            </a>
            <a href="{{ route('admins.chauffeurs.index') }}" class="nav-item">
                <i class="fas fa-id-card icon text-gray-400"></i>
                <span>Chauffeurs</span>
            </a>
            <a href="{{ route('admins.bus.index') }}" class="nav-item">
                <i class="fas fa-bus icon text-gray-400"></i>
                <span>Bus</span>
            </a>
            <a href="{{ route('admins.reservations') }}" class="nav-item">
                <i class="fas fa-ticket-alt icon text-gray-400"></i>
                <span>Réservations</span>
            </a>
            <a href="{{ route('admins.users') }}" class="nav-item">
                <i class="fas fa-users icon text-gray-400"></i>
                <span>Utilisateurs</span>
            </a>

            <!-- Statut système -->
            <div class="mx-1 mt-6 p-3 bg-gray-800 rounded-xl border border-gray-700">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <p class="text-xs text-gray-300 font-medium">Système en ligne</p>
                </div>
                <p class="text-xs text-gray-500">24 bus actifs · 8 en maintenance</p>
            </div>

            <!-- Déconnexion -->
            <div class="mt-4 mb-2">
                <form action="{{ route('admins.logout') }}" method="post">
                    @csrf
                    <button type="submit" class="nav-item w-full text-left" style="color:#f87171;background:transparent;">
                        <i class="fas fa-sign-out-alt icon" style="color:#f87171;"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>

        </nav>
    </aside>

    <!-- ══ ZONE DROITE ══ -->
    <div id="content-area">

        <!-- ── TOPBAR ── -->
        <header id="topbar">
            <div class="flex items-center gap-3">
                <!-- Hamburger visible uniquement mobile -->
                <button id="hamburger-btn" onclick="openSidebar()" aria-label="Menu">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-800 leading-none">Dashboard Admin</h1>
                    <p class="text-xs text-gray-400 hidden sm:block" id="currentDate"></p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Notifs -->
                <div class="relative">
                    <button id="notif-btn" onclick="toggleNotif()" class="relative w-9 h-9 flex items-center justify-center rounded-full hover:bg-gray-100 transition">
                        <i class="fas fa-bell text-gray-500"></i>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                        <div class="px-4 py-2 border-b flex justify-between items-center">
                            <p class="font-semibold text-sm">Notifications</p>
                            <span class="badge badge-info">3</span>
                        </div>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b">
                            <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user-plus text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium">Nouvel utilisateur inscrit</p>
                                <p class="text-xs text-gray-400">Marie Dupont · il y a 5 min</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 border-b">
                            <div class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-ticket-alt text-green-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium">Nouvelle réservation VIP</p>
                                <p class="text-xs text-gray-400">Paris → Lyon · 450€</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50">
                            <div class="w-9 h-9 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-600 text-xs"></i>
                            </div>
                            <div>
                                <p class="text-xs font-medium">Problème de paiement</p>
                                <p class="text-xs text-gray-400">Réservation #TR-789456 en échec</p>
                            </div>
                        </a>
                        <div class="px-4 pt-2 border-t">
                            <a href="#" class="text-blue-600 text-xs font-medium">Voir toutes les notifications</a>
                        </div>
                    </div>
                </div>

                <!-- Profile -->
                <details class="relative">
                    <summary class="list-none cursor-pointer focus:outline-none">
                        <img src="{{ asset('images/avatar/avatar.webp') }}"
                            class="w-8 h-8 rounded-full ring-2 ring-gray-200 object-cover"
                            alt="Admin">
                    </summary>
                    <div class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                        <div class="px-4 py-3 border-b">
                            <p class="font-semibold text-sm">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                            <span class="badge badge-info mt-1">Accès complet</span>
                        </div>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-50 text-gray-700">
                            <i class="fas fa-user-cog w-4 text-gray-400"></i> Mon profil
                        </a>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-50 text-gray-700">
                            <i class="fas fa-cog w-4 text-gray-400"></i> Paramètres
                        </a>
                        <div class="border-t my-1"></div>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-50 text-red-600">
                            <i class="fas fa-sign-out-alt w-4"></i> Déconnexion
                        </a>
                    </div>
                </details>
            </div>
        </header>

        <!-- ── MAIN SCROLLABLE ── -->
        <div id="main-scroll">
            <main class="p-4 sm:p-6 fade-in">
                @yield('content')
            </main>
            
        </div>

    </div><!-- /content-area -->
</div><!-- /app-shell -->

<script>
/* ══════════════════════════════════════
   SIDEBAR MOBILE
══════════════════════════════════════ */
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebar-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebar-overlay').classList.remove('open');
    document.body.style.overflow = '';
}

/* ══════════════════════════════════════
   NOTIFICATIONS DROPDOWN
══════════════════════════════════════ */
function toggleNotif() {
    const dd = document.getElementById('notif-dropdown');
    dd.classList.toggle('hidden');
}
// Fermer notifs en cliquant ailleurs
document.addEventListener('click', function(e) {
    const btn = document.getElementById('notif-btn');
    const dd  = document.getElementById('notif-dropdown');
    if (btn && dd && !btn.contains(e.target) && !dd.contains(e.target)) {
        dd.classList.add('hidden');
    }
});

/* ══════════════════════════════════════
   DATE TOPBAR
══════════════════════════════════════ */
function updateDate() {
    const el = document.getElementById('currentDate');
    if (!el) return;
    el.textContent = new Date().toLocaleDateString('fr-FR', {
        weekday:'long', year:'numeric', month:'long', day:'numeric'
    });
}
updateDate();
setInterval(updateDate, 60000);

/* ══════════════════════════════════════
   NAV ITEM ACTIVE selon URL courante
══════════════════════════════════════ */
document.querySelectorAll('.nav-item').forEach(link => {
    if (link.href && link.href !== '#' && window.location.href.includes(link.getAttribute('href'))) {
        document.querySelectorAll('.nav-item').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
    }
});
</script>

</body>
</html>