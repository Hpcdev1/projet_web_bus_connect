<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord | BusConnect</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --secondary: #10b981;
            --accent: #f59e0b;
            --sidebar-w: 268px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            overflow-x: hidden;
        }

        h1,h2,h3,h4 { font-family: 'Montserrat', sans-serif; font-weight: 800; }

        /* ═══════════════════════════════
           LAYOUT SHELL
        ═══════════════════════════════ */
        #app-shell {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* ═══════════════════════════════
           SIDEBAR
        ═══════════════════════════════ */
        #sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 40;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
            scrollbar-width: thin;
            scrollbar-color: #1e293b transparent;
        }
        #sidebar::-webkit-scrollbar { width: 3px; }
        #sidebar::-webkit-scrollbar-thumb { background: #1e293b; }

        /* Mobile : sidebar hors-écran */
        @media(max-width: 1023px) {
            #sidebar {
                position: fixed;
                left: 0; top: 0;
                transform: translateX(-100%);
                box-shadow: 8px 0 32px rgba(0,0,0,.4);
            }
            #sidebar.open { transform: translateX(0); }
        }

        /* ── Logo ── */
        .sidebar-logo {
            padding: 22px 20px 18px;
            border-bottom: 1px solid #1e293b;
            flex-shrink: 0;
        }
        .logo-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 14px rgba(59,130,246,.4);
        }

        /* ── Nav ── */
        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .nav-section-label {
            font-size: .6rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #475569;
            font-weight: 700;
            padding: 0 8px;
            margin: 18px 0 6px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: .84rem;
            font-weight: 500;
            color: #94a3b8;
            text-decoration: none;
            transition: all .18s;
            margin-bottom: 2px;
            position: relative;
        }
        .nav-item:hover { background: #1e293b; color: #e2e8f0; }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(59,130,246,.18), rgba(6,182,212,.1));
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,.25);
        }
        .nav-item.active .nav-icon { color: #60a5fa; }
        .nav-icon { width: 18px; text-align: center; flex-shrink: 0; font-size: .9rem; color: #64748b; transition: color .18s; }
        .nav-badge {
            margin-left: auto;
            background: rgba(59,130,246,.2);
            color: #60a5fa;
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            border: 1px solid rgba(59,130,246,.3);
        }

        /* ── Promo banner ── */
        .promo-banner {
            margin: 0 12px 16px;
            background: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
            border-radius: 14px;
            padding: 14px;
            position: relative;
            overflow: hidden;
        }
        .promo-banner::before {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 80px; height: 80px;
            background: rgba(255,255,255,.08);
            border-radius: 50%;
        }

        /* ── Logout ── */
        .sidebar-logout { padding: 0 12px 20px; }
        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.25);
            color: #f87171;
            font-size: .84rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .18s;
        }
        .btn-logout:hover { background: rgba(239,68,68,.2); color: #fca5a5; }

        /* ═══════════════════════════════
           OVERLAY MOBILE
        ═══════════════════════════════ */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            z-index: 39;
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
        }
        #sidebar-overlay.open { display: block; }

        /* ═══════════════════════════════
           CONTENT AREA
        ═══════════════════════════════ */
        #content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
        }

        /* ═══════════════════════════════
           TOPBAR
        ═══════════════════════════════ */
        #topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 20px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            z-index: 30;
            box-shadow: 0 1px 8px rgba(0,0,0,.06);
        }

        /* Search bar */
        .topbar-search {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 7px 14px;
            gap: 8px;
            transition: all .2s;
        }
        .topbar-search:focus-within {
            border-color: #3b82f6;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(59,130,246,.1);
        }
        .topbar-search input {
            background: transparent;
            border: none;
            outline: none;
            font-size: .84rem;
            color: #374151;
            width: 180px;
        }
        .topbar-search input::placeholder { color: #9ca3af; }

        /* Hamburger */
        #hamburger-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            cursor: pointer;
            transition: all .18s;
            flex-shrink: 0;
        }
        #hamburger-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
        #hamburger-btn.open { background: #eff6ff; border-color: #93c5fd; color: #3b82f6; }
        @media(max-width:1023px) { #hamburger-btn { display: flex; } }

        /* Topbar right actions */
        .topbar-action {
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all .18s;
            position: relative;
        }
        .topbar-action:hover { background: #f1f5f9; color: #3b82f6; border-color: #bfdbfe; }

        .notif-dot {
            position: absolute;
            top: 7px; right: 7px;
            width: 8px; height: 8px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        /* Dropdowns */
        .dropdown {
            position: absolute;
            right: 0; top: calc(100% + 10px);
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 40px rgba(0,0,0,.12), 0 2px 8px rgba(0,0,0,.06);
            border: 1px solid #f1f5f9;
            z-index: 50;
            animation: dropIn .18s ease;
        }
        @keyframes dropIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }

        /* Profile avatar */
        .profile-avatar {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #10b981);
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            cursor: pointer;
            border: 2px solid #e2e8f0;
            transition: border-color .18s;
            flex-shrink: 0;
        }
        .profile-avatar:hover { border-color: #3b82f6; }

        /* ═══════════════════════════════
           MAIN SCROLL
        ═══════════════════════════════ */
        #main-scroll {
            flex: 1;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        #main-scroll::-webkit-scrollbar { width: 5px; }
        #main-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        /* ═══════════════════════════════
           PAGE CONTENT WRAPPERS
        ═══════════════════════════════ */
        .page-wrapper { padding: 20px 20px 32px; }
        @media(min-width:640px)  { .page-wrapper { padding: 24px 28px 40px; } }
        @media(min-width:1280px) { .page-wrapper { padding: 28px 36px 48px; } }

        /* ═══════════════════════════════
           CARDS
        ═══════════════════════════════ */
        .dashboard-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
            transition: transform .2s, box-shadow .2s;
        }
        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(0,0,0,.09);
        }

        /* ═══════════════════════════════
           TICKET STYLES
        ═══════════════════════════════ */
        .ticket-gradient { background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); }
        .ticket-border { border: 2px dashed #d1d5db; }
        .ticket-perforation { position: relative; }
        .ticket-perforation:before, .ticket-perforation:after {
            content: '';
            position: absolute;
            width: 22px; height: 22px;
            background: #f0f4f8;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            box-shadow: inset 0 0 0 2px #d1d5db;
        }
        .ticket-perforation:before { left: -11px; }
        .ticket-perforation:after  { right: -11px; }

        /* ═══════════════════════════════
           STATUTS
        ═══════════════════════════════ */
        .badge { display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:600; }
        .badge-active    { background:#dcfce7;color:#166534; }
        .badge-upcoming  { background:#fef3c7;color:#92400e; }
        .badge-completed { background:#e0e7ff;color:#3730a3; }
        .badge-cancelled { background:#fee2e2;color:#991b1b; }

        /* ═══════════════════════════════
           TRIP PROGRESS BAR
        ═══════════════════════════════ */
        .trip-status {
            height: 5px;
            border-radius: 3px;
            background: #e2e8f0;
            position: relative;
            overflow: hidden;
        }
        .trip-status::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 75%;
            background: linear-gradient(to right, #3b82f6, #10b981);
            border-radius: 3px;
        }

        /* ═══════════════════════════════
           ANIMATIONS
        ═══════════════════════════════ */
        @keyframes fadeIn { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideInLeft { from{transform:translateX(-10px);opacity:0} to{transform:translateX(0);opacity:1} }
        @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(59,130,246,.5)} 70%{box-shadow:0 0 0 10px rgba(59,130,246,0)} 100%{box-shadow:0 0 0 0 rgba(59,130,246,0)} }

        .fade-in  { animation: fadeIn .4s ease; }
        .slide-in { animation: slideInLeft .3s ease; }
        .pulse-animation { animation: pulse 2s infinite; }

        /* ═══════════════════════════════
           TOAST
        ═══════════════════════════════ */
        .toast {
            position: fixed;
            bottom: 20px; right: 20px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,.12);
            border: 1px solid #e2e8f0;
            padding: 14px 16px;
            z-index: 999;
            max-width: 340px;
            transform: translateX(120%);
            opacity: 0;
            transition: all .3s cubic-bezier(.4,0,.2,1);
        }
        .toast.show { transform: translateX(0); opacity: 1; }

        /* ═══════════════════════════════
           RESPONSIVE TABLE
        ═══════════════════════════════ */
        @media(max-width:640px) {
            .table-scroll { display:block;overflow-x:auto;-webkit-overflow-scrolling:touch; }
            .hide-sm { display:none!important; }
        }
    </style>
</head>
<body>

<!-- ══ OVERLAY MOBILE ══ -->
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- ══ APP SHELL ══ -->
<div id="app-shell">

    <!-- ════════════════════════════════
         SIDEBAR
    ════════════════════════════════ -->
    <aside id="sidebar">

        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="flex items-center gap-3">
                <div class="logo-icon">
                    <i class="fas fa-bus text-white" style="font-size:1.1rem;"></i>
                </div>
                <div>
                    <div style="font-family:'Montserrat',sans-serif;font-weight:800;font-size:1.15rem;color:#f1f5f9;line-height:1.1;">
                        Bus<span style="color:#34d399;">Connect</span>
                    </div>
                    <div style="font-size:.62rem;color:#64748b;margin-top:1px;">Votre espace voyageur</div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <p class="nav-section-label">Principal</p>

            <a href="{{ route('users.index') }}" class="nav-item active">
                <i class="fas fa-home nav-icon"></i>
                <span>Tableau de bord</span>
            </a>

            <a href="{{ route('users.destinations') }}" class="nav-item">
                <i class="fas fa-map-marked-alt nav-icon"></i>
                <span>Destinations</span>
            </a>

            <a href="{{ route('users.billet') }}" class="nav-item">
                <i class="fas fa-ticket-alt nav-icon"></i>
                <span>Mes billets</span>
                <span class="nav-badge">2</span>
            </a>

            <a href="{{ route('users.historiques') }}" class="nav-item">
                <i class="fas fa-history nav-icon"></i>
                <span>Historique</span>
            </a>

            <p class="nav-section-label">Compte</p>

            <a href="#" class="nav-item">
                <i class="fas fa-user nav-icon"></i>
                <span>Mon profil</span>
            </a>

            <a href="#" class="nav-item">
                <i class="fas fa-cog nav-icon"></i>
                <span>Paramètres</span>
            </a>

        </nav>


        <!-- Déconnexion -->
        <div class="sidebar-logout">
            <form action="{{ route('users.logout') }}" method="post">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- ════════════════════════════════
         CONTENT AREA
    ════════════════════════════════ -->
    <div id="content-area">

        <!-- ── TOPBAR ── -->
        <header id="topbar">

            <!-- Left -->
            <div class="flex items-center gap-3">
                <!-- Hamburger -->
                <button id="hamburger-btn" onclick="toggleSidebar()" aria-label="Menu" aria-expanded="false">
                    <i class="fas fa-bars" style="font-size:.95rem;pointer-events:none;"></i>
                </button>

                <!-- Page title -->
                <div class="hidden sm:block">
                    <div style="font-family:'Montserrat',sans-serif;font-weight:800;font-size:1rem;color:#1e293b;line-height:1.1;">
                        Tableau de bord
                    </div>
                    <div style="font-size:.68rem;color:#94a3b8;margin-top:1px;" id="currentDate"></div>
                </div>

                <!-- Search — masqué sur très petit écran -->
                <div class="topbar-search hidden md:flex">
                    <i class="fas fa-search" style="color:#9ca3af;font-size:.82rem;"></i>
                    <input type="text" placeholder="Rechercher un trajet...">
                </div>
            </div>

            <!-- Right -->
            <div class="flex items-center gap-2">

                <!-- Search icon mobile -->
                <button class="topbar-action md:hidden" aria-label="Rechercher">
                    <i class="fas fa-search" style="font-size:.82rem;"></i>
                </button>

                <!-- Notifications -->
                <div class="relative">
                    <button class="topbar-action" id="notif-btn" onclick="toggleDropdown('notif-dd')" aria-label="Notifications">
                        <i class="fas fa-bell" style="font-size:.88rem;"></i>
                        <span class="notif-dot"></span>
                    </button>
                    <div id="notif-dd" class="dropdown hidden" style="width:320px;right:0;">
                        <div style="padding:14px 16px 10px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-weight:700;font-size:.88rem;color:#1e293b;">Notifications</span>
                            <span style="background:#eff6ff;color:#3b82f6;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:999px;">3 nouvelles</span>
                        </div>
                        <div style="max-height:300px;overflow-y:auto;">
                            <a href="#" class="flex items-start gap-3" style="padding:12px 16px;border-bottom:1px solid #f8fafc;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                                <div style="width:36px;height:36px;background:#dcfce7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-check" style="color:#16a34a;font-size:.8rem;"></i>
                                </div>
                                <div>
                                    <p style="font-size:.82rem;font-weight:600;color:#1e293b;">Réservation confirmée</p>
                                    <p style="font-size:.75rem;color:#64748b;margin-top:1px;">Votre trajet pour Yamoussoukro est confirmé</p>
                                    <p style="font-size:.67rem;color:#94a3b8;margin-top:3px;">Il y a 2 heures</p>
                                </div>
                            </a>
                            <a href="#" class="flex items-start gap-3" style="padding:12px 16px;border-bottom:1px solid #f8fafc;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                                <div style="width:36px;height:36px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-gift" style="color:#3b82f6;font-size:.8rem;"></i>
                                </div>
                                <div>
                                    <p style="font-size:.82rem;font-weight:600;color:#1e293b;">Promotion spéciale</p>
                                    <p style="font-size:.75rem;color:#64748b;margin-top:1px;">-20% sur les trajets vers San-Pédro</p>
                                    <p style="font-size:.67rem;color:#94a3b8;margin-top:3px;">Il y a 1 jour</p>
                                </div>
                            </a>
                            <a href="#" class="flex items-start gap-3" style="padding:12px 16px;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                                <div style="width:36px;height:36px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-clock" style="color:#d97706;font-size:.8rem;"></i>
                                </div>
                                <div>
                                    <p style="font-size:.82rem;font-weight:600;color:#1e293b;">Rappel de voyage</p>
                                    <p style="font-size:.75rem;color:#64748b;margin-top:1px;">Votre bus pour Bouaké part dans 3 heures</p>
                                    <p style="font-size:.67rem;color:#94a3b8;margin-top:3px;">Il y a 2 jours</p>
                                </div>
                            </a>
                        </div>
                        <div style="padding:10px 16px;border-top:1px solid #f1f5f9;text-align:center;">
                            <a href="#" style="font-size:.78rem;font-weight:600;color:#3b82f6;text-decoration:none;">Voir toutes les notifications</a>
                        </div>
                    </div>
                </div>

                <!-- Profile -->
                <div class="relative">
                    <div class="profile-avatar" id="profile-btn" onclick="toggleDropdown('profile-dd')" role="button" aria-label="Profil">
                        {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name ?? '', 0, 1)) }}
                    </div>
                    <div id="profile-dd" class="dropdown hidden" style="width:240px;">
                        <div style="padding:14px 16px 12px;border-bottom:1px solid #f1f5f9;">
                            <div class="flex items-center gap-3">
                                <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#10b981);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;">
                                    {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name ?? '', 0, 1)) }}
                                </div>
                                <div style="min-width:0;">
                                    <p style="font-weight:700;font-size:.84rem;color:#1e293b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                                    <p style="font-size:.72rem;color:#64748b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </div>
                        <div style="padding:6px 8px;">
                            <a href="#" style="display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;font-size:.82rem;color:#374151;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                                <i class="fas fa-user" style="width:16px;color:#94a3b8;font-size:.8rem;"></i> Mon profil
                            </a>
                            <a href="#" style="display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;font-size:.82rem;color:#374151;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                                <i class="fas fa-cog" style="width:16px;color:#94a3b8;font-size:.8rem;"></i> Paramètres
                            </a>
                            <a href="#" style="display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:8px;font-size:.82rem;color:#374151;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                                <i class="fas fa-question-circle" style="width:16px;color:#94a3b8;font-size:.8rem;"></i> Aide & Support
                            </a>
                        </div>
                        <div style="padding:6px 8px;border-top:1px solid #f1f5f9;">
                            <button onclick="if(confirm('Se déconnecter ?')) window.location.href='{{ route('users.logout') }}'" style="display:flex;align-items:center;gap:10px;width:100%;padding:9px 10px;border-radius:8px;font-size:.82rem;color:#ef4444;background:transparent;border:none;cursor:pointer;transition:background .15s;text-align:left;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background=''">
                                <i class="fas fa-sign-out-alt" style="width:16px;font-size:.8rem;"></i> Déconnexion
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- ── MAIN SCROLLABLE ── -->
        <div id="main-scroll">
            <div class="page-wrapper fade-in">
                @yield('content')
            </div>

        </div>

    </div><!-- /content-area -->
</div><!-- /app-shell -->

<!-- ══ TOAST CONTAINER ══ -->
<div id="toast-container"></div>

<script>
/* ═══════════════════════════════════════
   SIDEBAR TOGGLE
═══════════════════════════════════════ */
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebar-overlay').classList.add('open');
    document.getElementById('hamburger-btn').classList.add('open');
    document.getElementById('hamburger-btn').setAttribute('aria-expanded','true');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebar-overlay').classList.remove('open');
    document.getElementById('hamburger-btn').classList.remove('open');
    document.getElementById('hamburger-btn').setAttribute('aria-expanded','false');
    document.body.style.overflow = '';
}
function toggleSidebar() {
    document.getElementById('sidebar').classList.contains('open') ? closeSidebar() : openSidebar();
}

// Fermer sidebar sur resize desktop
window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) closeSidebar();
});

// Fermer sidebar quand on clique un nav-item sur mobile
document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => {
        if (window.innerWidth < 1024) closeSidebar();
    });
});

/* ═══════════════════════════════════════
   DROPDOWNS
═══════════════════════════════════════ */
function toggleDropdown(id) {
    const dd = document.getElementById(id);
    const isHidden = dd.classList.contains('hidden');

    // Fermer tous les dropdowns ouverts
    document.querySelectorAll('.dropdown').forEach(d => d.classList.add('hidden'));

    if (isHidden) dd.classList.remove('hidden');
}

// Fermer en cliquant hors
document.addEventListener('click', function(e) {
    const notifBtn = document.getElementById('notif-btn');
    const profileBtn = document.getElementById('profile-btn');
    const notifDd = document.getElementById('notif-dd');
    const profileDd = document.getElementById('profile-dd');
    const hamBtn = document.getElementById('hamburger-btn');

    if (notifDd && !notifBtn.contains(e.target) && !notifDd.contains(e.target)) {
        notifDd.classList.add('hidden');
    }
    if (profileDd && !profileBtn.contains(e.target) && !profileDd.contains(e.target)) {
        profileDd.classList.add('hidden');
    }
    // Ne pas fermer la sidebar via ce listener (l'overlay s'en charge)
});

/* ═══════════════════════════════════════
   DATE
═══════════════════════════════════════ */
function updateDate() {
    const el = document.getElementById('currentDate');
    if (el) el.textContent = new Date().toLocaleDateString('fr-FR', {
        weekday:'long', day:'numeric', month:'long', year:'numeric'
    });
}
updateDate();
setInterval(updateDate, 60000);

/* ═══════════════════════════════════════
   NAV ACTIVE AUTO
═══════════════════════════════════════ */
document.querySelectorAll('.nav-item').forEach(link => {
    if (link.href && link.href !== '#' && window.location.href === link.href) {
        document.querySelectorAll('.nav-item').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
    }
});

/* ═══════════════════════════════════════
   TOAST
═══════════════════════════════════════ */
function showToast(message, type = 'info') {
    const colors = { info:'#3b82f6', success:'#10b981', warning:'#f59e0b', danger:'#ef4444' };
    const icons  = { info:'fa-bell', success:'fa-check-circle', warning:'fa-exclamation-triangle', danger:'fa-times-circle' };

    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `
        <div class="flex items-start gap-3">
            <div style="width:36px;height:36px;border-radius:10px;background:${colors[type]}1a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas ${icons[type]}" style="color:${colors[type]};font-size:.9rem;"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <p style="font-size:.82rem;font-weight:600;color:#1e293b;">Notification</p>
                <p style="font-size:.76rem;color:#64748b;margin-top:2px;">${message}</p>
            </div>
            <button onclick="this.closest('.toast').remove()" style="color:#94a3b8;background:none;border:none;cursor:pointer;padding:2px;flex-shrink:0;">
                <i class="fas fa-times" style="font-size:.8rem;"></i>
            </button>
        </div>`;

    document.getElementById('toast-container').appendChild(toast);
    requestAnimationFrame(() => { requestAnimationFrame(() => toast.classList.add('show')); });

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 350);
    }, 5000);
}

/* ═══════════════════════════════════════
   INIT
═══════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => showToast('Nouveau ! Suivez votre bus en temps réel.', 'info'), 2000);
});
</script>

</body>
</html>