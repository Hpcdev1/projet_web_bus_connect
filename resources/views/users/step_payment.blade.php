<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TransBus — Réservation</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --green: #16a34a;
      --green-light: #dcfce7;
      --green-dark: #14532d;
      --amber: #d97706;
      --bg: #0f172a;
      --surface: #1e293b;
      --surface2: #334155;
      --border: #475569;
      --text: #f1f5f9;
      --muted: #94a3b8;
    }
    * { box-sizing: border-box; }
    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }
    h1, h2, h3, .brand { font-family: 'Syne', sans-serif; }

    /* Sidebar */
    .sidebar {
      width: 260px;
      min-height: 100vh;
      background: var(--surface);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: fixed;
      left: 0; top: 0; bottom: 0;
      z-index: 10;
    }
    .sidebar-brand {
      padding: 1.5rem 1.25rem 1rem;
      border-bottom: 1px solid var(--border);
    }
    .sidebar-brand .logo {
      display: flex; align-items: center; gap: .6rem;
    }
    .logo-icon {
      width: 36px; height: 36px;
      background: var(--green);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
    }
    .brand-name { font-size: 1.3rem; font-weight: 800; color: var(--text); }
    .brand-sub { font-size: .7rem; color: var(--muted); letter-spacing: .1em; text-transform: uppercase; }

    .sidebar-nav { padding: 1rem 0; flex: 1; }
    .nav-label { font-size: .65rem; font-weight: 700; color: var(--muted); letter-spacing: .12em; text-transform: uppercase; padding: .5rem 1.25rem .25rem; }
    .nav-item {
      display: flex; align-items: center; gap: .75rem;
      padding: .65rem 1.25rem;
      cursor: pointer;
      border-left: 3px solid transparent;
      transition: all .2s;
      font-size: .875rem;
      color: var(--muted);
    }
    .nav-item:hover { background: rgba(255,255,255,.04); color: var(--text); }
    .nav-item.active { background: rgba(22,163,74,.1); border-left-color: var(--green); color: #4ade80; }
    .nav-item .icon { font-size: 1rem; width: 20px; text-align: center; }

    .sidebar-footer {
      padding: 1rem 1.25rem;
      border-top: 1px solid var(--border);
    }
    .trip-card {
      background: rgba(22,163,74,.1);
      border: 1px solid rgba(22,163,74,.3);
      border-radius: 10px;
      padding: .75rem 1rem;
      font-size: .78rem;
    }
    .trip-card .route { font-weight: 700; font-size: .9rem; color: #4ade80; font-family: 'Syne', sans-serif; }
    .trip-card .meta { color: var(--muted); margin-top: .25rem; }

    /* Main */
    .main { margin-left: 260px; padding: 2rem; min-height: 100vh; }

    /* Stepper top bar */
    .stepper-bar {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 1.5rem 2rem;
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
    }
    .stepper-track {
      position: absolute;
      top: 50%; left: 2rem; right: 2rem;
      height: 2px;
      background: var(--border);
      transform: translateY(-50%);
      z-index: 0;
    }
    .stepper-progress {
      height: 100%;
      background: linear-gradient(90deg, #16a34a, #4ade80);
      transition: width .5s ease;
    }
    .step-node {
      position: relative;
      z-index: 1;
      display: flex; flex-direction: column; align-items: center; gap: .5rem;
      cursor: pointer;
    }
    .step-circle {
      width: 44px; height: 44px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: .9rem;
      border: 2px solid var(--border);
      background: var(--surface);
      color: var(--muted);
      transition: all .3s;
      font-family: 'Syne', sans-serif;
    }
    .step-node.done .step-circle {
      background: var(--green);
      border-color: var(--green);
      color: #fff;
    }
    .step-node.active .step-circle {
      background: var(--surface);
      border-color: #4ade80;
      color: #4ade80;
      box-shadow: 0 0 0 4px rgba(74,222,128,.15);
    }
    .step-node.disabled .step-circle {
      opacity: .4;
      cursor: not-allowed;
    }
    .step-label {
      font-size: .72rem;
      font-weight: 600;
      letter-spacing: .04em;
      color: var(--muted);
      text-align: center;
      white-space: nowrap;
      text-transform: uppercase;
    }
    .step-node.active .step-label { color: #4ade80; }
    .step-node.done .step-label { color: #86efac; }

    /* Step content panels */
    .step-panel { display: none; animation: fadeUp .3s ease; }
    .step-panel.active { display: block; }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Cards */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      margin-bottom: 1.25rem;
    }
    .card-title {
      font-family: 'Syne', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 1rem;
      display: flex; align-items: center; gap: .5rem;
    }
    .card-title span { font-size: 1.1rem; }

    /* Form inputs */
    .form-group { margin-bottom: 1rem; }
    .form-label { font-size: .78rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; margin-bottom: .35rem; display: block; }
    .form-input, .form-select {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: .6rem .85rem;
      color: var(--text);
      font-size: .9rem;
      font-family: 'Inter', sans-serif;
      transition: border .2s;
      outline: none;
    }
    .form-input:focus, .form-select:focus { border-color: #4ade80; }
    .form-select option { background: var(--surface); }
    .form-input.readonly { background: rgba(22,163,74,.06); border-color: rgba(22,163,74,.3); color: #4ade80; font-weight: 600; }
    .input-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .input-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }

    /* Info grid (step 1) */
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .info-box {
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: .85rem 1rem;
    }
    .info-box .label { font-size: .7rem; color: var(--muted); text-transform: uppercase; letter-spacing: .07em; margin-bottom: .25rem; }
    .info-box .value { font-size: 1rem; font-weight: 600; color: var(--text); }
    .info-box.highlight { border-color: rgba(22,163,74,.4); background: rgba(22,163,74,.06); }
    .info-box.highlight .value { color: #4ade80; }

    /* Seat display */
    .seat-badge {
      display: inline-flex; align-items: center; gap: .4rem;
      background: rgba(22,163,74,.15);
      border: 1px solid rgba(22,163,74,.4);
      border-radius: 8px;
      padding: .4rem .85rem;
      font-size: .9rem;
      font-weight: 700;
      color: #4ade80;
      font-family: 'Syne', sans-serif;
    }

    /* Recap rows */
    .recap-row {
      display: flex; justify-content: space-between; align-items: center;
      padding: .6rem 0;
      border-bottom: 1px solid rgba(255,255,255,.05);
      font-size: .875rem;
    }
    .recap-row:last-child { border-bottom: none; }
    .recap-row .key { color: var(--muted); }
    .recap-row .val { font-weight: 600; color: var(--text); }
    .price-total {
      display: flex; justify-content: space-between; align-items: center;
      background: rgba(22,163,74,.1);
      border: 1px solid rgba(22,163,74,.3);
      border-radius: 10px;
      padding: 1rem 1.25rem;
      margin-top: .75rem;
    }
    .price-total .label { font-size: .85rem; color: #86efac; font-weight: 600; }
    .price-total .amount { font-size: 1.5rem; font-weight: 800; color: #4ade80; font-family: 'Syne', sans-serif; }

    /* Payment methods */
    .pay-methods { display: grid; grid-template-columns: repeat(3, 1fr); gap: .75rem; margin-bottom: 1rem; }
    .pay-method {
      background: var(--bg);
      border: 2px solid var(--border);
      border-radius: 10px;
      padding: .85rem .5rem;
      text-align: center;
      cursor: pointer;
      transition: all .2s;
      font-size: .8rem;
      color: var(--muted);
    }
    .pay-method:hover { border-color: #4ade80; color: var(--text); }
    .pay-method.selected { border-color: #4ade80; background: rgba(22,163,74,.08); color: #4ade80; }
    .pay-method .pm-icon { font-size: 1.6rem; margin-bottom: .35rem; }

    /* Buttons */
    .btn-primary {
      background: linear-gradient(135deg, #16a34a, #22c55e);
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: .7rem 1.75rem;
      font-size: .9rem;
      font-weight: 700;
      font-family: 'Syne', sans-serif;
      cursor: pointer;
      transition: all .2s;
      letter-spacing: .04em;
    }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(22,163,74,.35); }
    .btn-secondary {
      background: transparent;
      color: var(--muted);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: .7rem 1.5rem;
      font-size: .875rem;
      cursor: pointer;
      transition: all .2s;
    }
    .btn-secondary:hover { background: var(--surface2); color: var(--text); }

    /* Success */
    .success-ring {
      width: 90px; height: 90px;
      border-radius: 50%;
      background: rgba(22,163,74,.15);
      border: 3px solid #16a34a;
      display: flex; align-items: center; justify-content: center;
      font-size: 2.5rem;
      margin: 0 auto 1.5rem;
      animation: pulse-ring 1.5s ease infinite;
    }
    @keyframes pulse-ring {
      0%, 100% { box-shadow: 0 0 0 0 rgba(22,163,74,.3); }
      50% { box-shadow: 0 0 0 12px rgba(22,163,74,0); }
    }

    /* Badge */
    .badge { display: inline-block; padding: .2rem .6rem; border-radius: 20px; font-size: .72rem; font-weight: 700; }
    .badge-green { background: rgba(22,163,74,.2); color: #4ade80; }
    .badge-amber { background: rgba(217,119,6,.2); color: #fbbf24; }

    /* Validation error */
    .field-error { color: #f87171; font-size: .75rem; margin-top: .25rem; display: none; }
    .field-error.show { display: block; }
    .form-input.error, .form-select.error { border-color: #f87171; }

    /* Page header */
    .page-header { margin-bottom: 1.5rem; }
    .page-header h2 { font-size: 1.6rem; font-weight: 800; color: var(--text); }
    .page-header p { font-size: .875rem; color: var(--muted); margin-top: .25rem; }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="logo">
      <div class="logo-icon">🚌</div>
      <div>
        <div class="brand-name">TransBus</div>
        <div class="brand-sub">Transport National</div>
      </div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-label">Navigation</div>
    <div class="nav-item active">
      <span class="icon">🎫</span>
      Réservation
    </div>
    <div class="nav-item">
      <span class="icon">📋</span>
      Mes billets
    </div>
    <div class="nav-item">
      <span class="icon">🗺️</span>
      Lignes & Horaires
    </div>
    <div class="nav-item">
      <span class="icon">📦</span>
      Bagages
    </div>

    <div class="nav-label" style="margin-top:.5rem">Compte</div>
    <div class="nav-item">
      <span class="icon">👤</span>
      Profil
    </div>
    <div class="nav-item">
      <span class="icon">💬</span>
      Support
    </div>
    <div class="nav-item">
      <span class="icon">⚙️</span>
      Paramètres
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="trip-card">
      <div class="label" style="font-size:.65rem;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:.3rem">Trajet sélectionné</div>
      <div class="route">Cotonou → Abomey</div>
      <div class="meta">Lun 24 Fév · 07h30 — 10h30</div>
      <div style="margin-top:.5rem; display:flex; gap:.5rem">
        <span class="badge badge-green">Disponible</span>
        <span class="badge badge-amber">5 500 FCFA</span>
      </div>
    </div>
  </div>
</aside>

<!-- MAIN CONTENT -->
<main class="main">

  <!-- Stepper bar -->
  <div class="stepper-bar">
    <div class="stepper-track">
      <div class="stepper-progress" id="stepperProgress" style="width:0%"></div>
    </div>

    <div class="step-node active" id="stepNode-1" onclick="goToStep(1)">
      <div class="step-circle" id="stepCircle-1">1</div>
      <div class="step-label">Détails</div>
    </div>
    <div class="step-node disabled" id="stepNode-2" onclick="goToStep(2)">
      <div class="step-circle" id="stepCircle-2">2</div>
      <div class="step-label">Passager</div>
    </div>
    <div class="step-node disabled" id="stepNode-3" onclick="goToStep(3)">
      <div class="step-circle" id="stepCircle-3">3</div>
      <div class="step-label">Récapitulatif</div>
    </div>
    <div class="step-node disabled" id="stepNode-4" onclick="goToStep(4)">
      <div class="step-circle" id="stepCircle-4">4</div>
      <div class="step-label">Paiement</div>
    </div>
  </div>

  <!-- ============ ÉTAPE 1 : DÉTAILS ============ -->
  <div class="step-panel active" id="panel-1">
    <div class="page-header">
      <h2>Détails du voyage</h2>
      <p>Vérifiez les informations de votre trajet et sélectionnez vos préférences</p>
    </div>

    <div class="card">
      <div class="card-title"><span>🛣️</span> Informations du trajet</div>
      <div class="info-grid">
        <div class="info-box highlight">
          <div class="label">Départ</div>
          <div class="value">Cotonou</div>
        </div>
        <div class="info-box highlight">
          <div class="label">Destination</div>
          <div class="value">Abomey</div>
        </div>
        <div class="info-box">
          <div class="label">Date de départ</div>
          <div class="value">Lun 24 Fév 2025</div>
        </div>
        <div class="info-box">
          <div class="label">Heure de départ</div>
          <div class="value">07h30</div>
        </div>
        <div class="info-box">
          <div class="label">Durée estimée</div>
          <div class="value">3h 00min</div>
        </div>
        <div class="info-box">
          <div class="label">Arrivée prévue</div>
          <div class="value">10h30</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title"><span>🚌</span> Détails du bus</div>
      <div class="info-grid">
        <div class="info-box">
          <div class="label">Numéro de bus</div>
          <div class="value">TB-2048</div>
        </div>
        <div class="info-box">
          <div class="label">Type de bus</div>
          <div class="value">Confort Express</div>
        </div>
        <div class="info-box">
          <div class="label">Capacité totale</div>
          <div class="value">50 places</div>
        </div>
        <div class="info-box highlight">
          <div class="label">Places restantes</div>
          <div class="value">12 disponibles</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title"><span>💺</span> Votre siège (généré automatiquement)</div>
      <div style="display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap">
        <div>
          <div style="font-size:.75rem;color:var(--muted);margin-bottom:.5rem">Numéro de siège attribué</div>
          <div class="seat-badge">💺 Siège 14A — Fenêtre</div>
        </div>
        <div>
          <div style="font-size:.75rem;color:var(--muted);margin-bottom:.5rem">Classe</div>
          <span class="badge badge-green" style="font-size:.85rem;padding:.4rem .85rem">Confort</span>
        </div>
        <div>
          <div style="font-size:.75rem;color:var(--muted);margin-bottom:.5rem">Bagages inclus</div>
          <div style="font-weight:600;color:var(--text)">20 kg</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title"><span>🎒</span> Options</div>
      <div class="input-row">
        <div class="form-group">
          <label class="form-label">Nombre de passagers</label>
          <select class="form-select" id="passengerCount" onchange="updatePassengerCount()">
            <option value="1">1 passager</option>
            <option value="2">2 passagers</option>
            <option value="3">3 passagers</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Bagage supplémentaire</label>
          <select class="form-select" id="extraBag">
            <option value="0">Aucun</option>
            <option value="1">+10 kg (1 500 FCFA)</option>
            <option value="2">+20 kg (2 500 FCFA)</option>
          </select>
        </div>
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:1rem">
      <button class="btn-primary" onclick="completeStep(1)">Confirmer les détails →</button>
    </div>
  </div>

  <!-- ============ ÉTAPE 2 : INFO PASSAGER ============ -->
  <div class="step-panel" id="panel-2">
    <div class="page-header">
      <h2>Informations passager</h2>
      <p>Renseignez vos coordonnées personnelles pour la réservation</p>
    </div>

    <div class="card">
      <div class="card-title"><span>👤</span> Identité</div>
      <div class="input-row">
        <div class="form-group">
          <label class="form-label">Prénom *</label>
          <input type="text" class="form-input" id="firstName" placeholder="Jean" oninput="clearError(this)"/>
          <div class="field-error" id="err-firstName">Ce champ est requis</div>
        </div>
        <div class="form-group">
          <label class="form-label">Nom *</label>
          <input type="text" class="form-input" id="lastName" placeholder="Dupont" oninput="clearError(this)"/>
          <div class="field-error" id="err-lastName">Ce champ est requis</div>
        </div>
      </div>
      <div class="input-row">
        <div class="form-group">
          <label class="form-label">Sexe *</label>
          <select class="form-select" id="gender" onchange="clearError(this)">
            <option value="">Sélectionner</option>
            <option>Masculin</option>
            <option>Féminin</option>
          </select>
          <div class="field-error" id="err-gender">Ce champ est requis</div>
        </div>
        <div class="form-group">
          <label class="form-label">Date de naissance</label>
          <input type="date" class="form-input" id="birthDate"/>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title"><span>📞</span> Coordonnées</div>
      <div class="input-row">
        <div class="form-group">
          <label class="form-label">Téléphone *</label>
          <input type="tel" class="form-input" id="phone" placeholder="+229 97 00 00 00" oninput="clearError(this)"/>
          <div class="field-error" id="err-phone">Ce champ est requis</div>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" class="form-input" id="email" placeholder="jean@exemple.com"/>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title"><span>🪪</span> Pièce d'identité</div>
      <div class="input-row">
        <div class="form-group">
          <label class="form-label">Type de document *</label>
          <select class="form-select" id="docType" onchange="clearError(this)">
            <option value="">Sélectionner</option>
            <option>Carte Nationale d'Identité</option>
            <option>Passeport</option>
            <option>Permis de conduire</option>
          </select>
          <div class="field-error" id="err-docType">Ce champ est requis</div>
        </div>
        <div class="form-group">
          <label class="form-label">Numéro du document *</label>
          <input type="text" class="form-input" id="docNumber" placeholder="BJ-XXXXXXX" oninput="clearError(this)"/>
          <div class="field-error" id="err-docNumber">Ce champ est requis</div>
        </div>
      </div>
    </div>

    <div style="display:flex;justify-content:space-between;gap:1rem">
      <button class="btn-secondary" onclick="goToStep(1)">← Retour</button>
      <button class="btn-primary" onclick="completeStep(2)">Continuer →</button>
    </div>
  </div>

  <!-- ============ ÉTAPE 3 : RÉCAPITULATIF ============ -->
  <div class="step-panel" id="panel-3">
    <div class="page-header">
      <h2>Récapitulatif de la réservation</h2>
      <p>Vérifiez tous les détails avant de procéder au paiement</p>
    </div>

    <div class="card">
      <div class="card-title"><span>🛣️</span> Détails du trajet</div>
      <div class="recap-row"><span class="key">Départ</span><span class="val">Cotonou</span></div>
      <div class="recap-row"><span class="key">Destination</span><span class="val">Abomey</span></div>
      <div class="recap-row"><span class="key">Date</span><span class="val">Lun 24 Fév 2025</span></div>
      <div class="recap-row"><span class="key">Heure de départ</span><span class="val">07h30</span></div>
      <div class="recap-row"><span class="key">Arrivée prévue</span><span class="val">10h30</span></div>
      <div class="recap-row"><span class="key">Bus</span><span class="val">TB-2048 · Confort Express</span></div>
      <div class="recap-row"><span class="key">Siège</span><span class="val" style="color:#4ade80">14A — Fenêtre (Confort)</span></div>
    </div>

    <div class="card">
      <div class="card-title"><span>👤</span> Passager</div>
      <div class="recap-row"><span class="key">Nom complet</span><span class="val" id="recap-name">—</span></div>
      <div class="recap-row"><span class="key">Téléphone</span><span class="val" id="recap-phone">—</span></div>
      <div class="recap-row"><span class="key">Pièce d'identité</span><span class="val" id="recap-doc">—</span></div>
    </div>

    <div class="card">
      <div class="card-title"><span>💰</span> Détail du prix</div>
      <div class="recap-row"><span class="key">Billet (1 passager)</span><span class="val">5 500 FCFA</span></div>
      <div class="recap-row"><span class="key">Siège Confort</span><span class="val">+ 500 FCFA</span></div>
      <div class="recap-row"><span class="key">Bagage standard (20 kg)</span><span class="val">Inclus</span></div>
      <div class="recap-row"><span class="key">Taxes & frais</span><span class="val">350 FCFA</span></div>
      <div class="price-total">
        <div class="label">💳 Total à payer</div>
        <div class="amount">6 350 FCFA</div>
      </div>
    </div>

    <div style="display:flex;justify-content:space-between;gap:1rem">
      <button class="btn-secondary" onclick="goToStep(2)">← Modifier</button>
      <button class="btn-primary" onclick="completeStep(3)">Procéder au paiement →</button>
    </div>
  </div>

  <!-- ============ ÉTAPE 4 : CHECKOUT ============ -->
  <div class="step-panel" id="panel-4">
    <div class="page-header">
      <h2>Paiement</h2>
      <p>Choisissez votre mode de paiement et finalisez votre réservation</p>
    </div>

    <div class="card">
      <div class="card-title"><span>💳</span> Mode de paiement</div>
      <div class="pay-methods">
        <div class="pay-method selected" id="pm-momo" onclick="selectPayMethod('momo')">
          <div class="pm-icon">📱</div>
          MTN Mobile Money
        </div>
        <div class="pay-method" id="pm-moov" onclick="selectPayMethod('moov')">
          <div class="pm-icon">📲</div>
          Moov Money
        </div>
        <div class="pay-method" id="pm-card" onclick="selectPayMethod('card')">
          <div class="pm-icon">💳</div>
          Carte Bancaire
        </div>
      </div>

      <!-- Mobile Money fields -->
      <div id="fields-momo" style="">
        <div class="form-group">
          <label class="form-label">Numéro MTN Mobile Money *</label>
          <input type="tel" class="form-input" id="momoNumber" placeholder="06 XX XX XX"/>
        </div>
        <div style="font-size:.8rem;color:var(--muted);background:rgba(255,255,255,.03);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;">
          📲 Vous recevrez une notification de confirmation sur ce numéro. Validez le paiement de <strong style="color:#4ade80">6 350 FCFA</strong> via votre application MTN MoMo.
        </div>
      </div>

      <!-- Moov Money fields -->
      <div id="fields-moov" style="display:none">
        <div class="form-group">
          <label class="form-label">Numéro Moov Money *</label>
          <input type="tel" class="form-input" placeholder="96 XX XX XX"/>
        </div>
        <div style="font-size:.8rem;color:var(--muted);background:rgba(255,255,255,.03);border:1px solid var(--border);border-radius:8px;padding:.75rem 1rem;">
          📲 Entrez votre numéro Moov et confirmez le paiement de <strong style="color:#4ade80">6 350 FCFA</strong>.
        </div>
      </div>

      <!-- Card fields -->
      <div id="fields-card" style="display:none">
        <div class="form-group">
          <label class="form-label">Numéro de carte *</label>
          <input type="text" class="form-input" placeholder="0000 0000 0000 0000" maxlength="19"/>
        </div>
        <div class="input-row">
          <div class="form-group">
            <label class="form-label">Expiration *</label>
            <input type="text" class="form-input" placeholder="MM/AA" maxlength="5"/>
          </div>
          <div class="form-group">
            <label class="form-label">CVV *</label>
            <input type="text" class="form-input" placeholder="XXX" maxlength="3"/>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Nom sur la carte *</label>
          <input type="text" class="form-input" placeholder="JEAN DUPONT"/>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title"><span>📋</span> Récapitulatif final</div>
      <div class="recap-row"><span class="key">Trajet</span><span class="val">Cotonou → Abomey</span></div>
      <div class="recap-row"><span class="key">Passager</span><span class="val" id="checkout-name">—</span></div>
      <div class="recap-row"><span class="key">Siège</span><span class="val" style="color:#4ade80">14A — Fenêtre</span></div>
      <div class="price-total">
        <div class="label">💳 Montant dû</div>
        <div class="amount">6 350 FCFA</div>
      </div>
    </div>

    <div style="display:flex;justify-content:space-between;gap:1rem">
      <button class="btn-secondary" onclick="goToStep(3)">← Retour</button>
      <button class="btn-primary" onclick="submitReservation()" style="padding:.7rem 2.5rem;font-size:1rem">
        ✅ Confirmer & Payer
      </button>
    </div>
  </div>

  <!-- ============ SUCCÈS ============ -->
  <div class="step-panel" id="panel-success">
    <div class="card" style="text-align:center;padding:3rem 2rem">
      <div class="success-ring">✅</div>
      <h2 style="font-size:1.8rem;font-weight:800;color:#4ade80;margin-bottom:.5rem">Réservation confirmée !</h2>
      <p style="color:var(--muted);margin-bottom:1.5rem">Votre billet a été réservé avec succès. Un SMS de confirmation vous sera envoyé.</p>

      <div style="background:var(--bg);border:1px solid var(--border);border-radius:12px;padding:1.25rem;max-width:400px;margin:0 auto 2rem;text-align:left;">
        <div class="recap-row"><span class="key">Numéro de réservation</span><span class="val" style="color:#4ade80;font-family:'Syne',sans-serif">#TB-2025-0412</span></div>
        <div class="recap-row"><span class="key">Trajet</span><span class="val">Cotonou → Abomey</span></div>
        <div class="recap-row"><span class="key">Date</span><span class="val">Lun 24 Fév · 07h30</span></div>
        <div class="recap-row"><span class="key">Siège</span><span class="val" style="color:#4ade80">14A — Fenêtre</span></div>
        <div class="recap-row"><span class="key">Montant payé</span><span class="val">6 350 FCFA</span></div>
      </div>

      <div style="display:flex;justify-content:center;gap:1rem;flex-wrap:wrap">
        <button class="btn-primary" onclick="downloadTicket()">📥 Télécharger le billet</button>
        <button class="btn-secondary" onclick="resetStepper()">➕ Nouvelle réservation</button>
      </div>
    </div>
  </div>

</main>

<script>
  // ======== STATE ========
  let currentStep = 1;
  let completedSteps = new Set();
  let reservationData = {};

  // ======== STEPPER LOGIC ========
  function goToStep(step) {
    // Cannot go to a step that isn't completed or is not the next one
    if (step === 1) {
      setActiveStep(1);
    } else if (completedSteps.has(step - 1) || completedSteps.has(step)) {
      setActiveStep(step);
    }
    // Disabled: do nothing
  }

  function setActiveStep(step) {
    // Hide all panels
    document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-' + step).classList.add('active');
    currentStep = step;

    // Update nodes
    for (let i = 1; i <= 4; i++) {
      const node = document.getElementById('stepNode-' + i);
      const circle = document.getElementById('stepCircle-' + i);
      node.classList.remove('active', 'done', 'disabled');

      if (completedSteps.has(i)) {
        node.classList.add('done');
        circle.innerHTML = '✓';
      } else if (i === step) {
        node.classList.add('active');
        circle.innerHTML = i;
      } else if (i < step || completedSteps.has(i - 1)) {
        node.classList.add('disabled');
        circle.innerHTML = i;
      } else {
        node.classList.add('disabled');
        circle.innerHTML = i;
      }
    }

    // Update progress bar
    const completedCount = Math.max(completedSteps.size, step - 1);
    const progress = (completedCount / 3) * 100;
    document.getElementById('stepperProgress').style.width = progress + '%';
  }

  function completeStep(step) {
    if (step === 1) {
      // No required validation for step 1
      collectStep1Data();
      completedSteps.add(1);
      setActiveStep(2);
      updateRecap();
    } else if (step === 2) {
      if (!validateStep2()) return;
      collectStep2Data();
      completedSteps.add(2);
      setActiveStep(3);
      updateRecap();
    } else if (step === 3) {
      completedSteps.add(3);
      setActiveStep(4);
      updateCheckout();
    }
  }

  // ======== DATA COLLECTION ========
  function collectStep1Data() {
    reservationData.trip = {
      from: 'Cotonou',
      to: 'Abomey',
      date: '2025-02-24',
      departureTime: '07:30',
      arrivalTime: '10:30',
      bus: 'TB-2048',
      busType: 'Confort Express',
      seat: '14A',
      seatType: 'Fenêtre',
      class: 'Confort',
      passengers: document.getElementById('passengerCount').value,
      extraBag: document.getElementById('extraBag').value
    };
  }

  function collectStep2Data() {
    reservationData.passenger = {
      firstName: document.getElementById('firstName').value.trim(),
      lastName: document.getElementById('lastName').value.trim(),
      gender: document.getElementById('gender').value,
      birthDate: document.getElementById('birthDate').value,
      phone: document.getElementById('phone').value.trim(),
      email: document.getElementById('email').value.trim(),
      docType: document.getElementById('docType').value,
      docNumber: document.getElementById('docNumber').value.trim()
    };
  }

  function updateRecap() {
    if (reservationData.passenger) {
      const p = reservationData.passenger;
      const fullName = p.firstName + ' ' + p.lastName;
      document.getElementById('recap-name').textContent = fullName || '—';
      document.getElementById('recap-phone').textContent = p.phone || '—';
      document.getElementById('recap-doc').textContent = (p.docType ? p.docType + ' · ' + p.docNumber : '—');
    }
  }

  function updateCheckout() {
    if (reservationData.passenger) {
      const p = reservationData.passenger;
      document.getElementById('checkout-name').textContent = p.firstName + ' ' + p.lastName;
    }
  }

  // ======== VALIDATION ========
  function validateStep2() {
    let valid = true;
    const required = ['firstName', 'lastName', 'gender', 'phone', 'docType', 'docNumber'];
    required.forEach(id => {
      const el = document.getElementById(id);
      const err = document.getElementById('err-' + id);
      if (!el.value.trim()) {
        el.classList.add('error');
        if (err) err.classList.add('show');
        valid = false;
      }
    });
    return valid;
  }

  function clearError(el) {
    el.classList.remove('error');
    const err = document.getElementById('err-' + el.id);
    if (err) err.classList.remove('show');
  }

  // ======== PAYMENT METHOD ========
  function selectPayMethod(method) {
    ['momo', 'moov', 'card'].forEach(m => {
      document.getElementById('pm-' + m).classList.remove('selected');
      document.getElementById('fields-' + m).style.display = 'none';
    });
    document.getElementById('pm-' + method).classList.add('selected');
    document.getElementById('fields-' + method).style.display = 'block';
    reservationData.paymentMethod = method;
  }

  // ======== SUBMIT TO BACKEND ========
  function submitReservation() {
    reservationData.payment = {
      method: reservationData.paymentMethod || 'momo',
      amount: 6350,
      currency: 'FCFA'
    };
    reservationData.totalPrice = 6350;
    reservationData.reservationId = '#TB-2025-0412';

    // ====================================================
    // TODO LARAVEL: Envoyer reservationData en POST vers
    // la route `/api/reservations` avec fetch() ou axios
    // Exemple:
    // fetch('/api/reservations', {
    //   method: 'POST',
    //   headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
    //   body: JSON.stringify(reservationData)
    // })
    // .then(res => res.json())
    // .then(data => { /* afficher le panel succès */ })
    // ====================================================

    console.log('Données envoyées au backend Laravel :', reservationData);

    // Show success
    completedSteps.add(4);
    document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-success').classList.add('active');

    // All steps done in stepper
    for (let i = 1; i <= 4; i++) {
      const node = document.getElementById('stepNode-' + i);
      const circle = document.getElementById('stepCircle-' + i);
      node.classList.remove('active', 'disabled');
      node.classList.add('done');
      circle.innerHTML = '✓';
    }
    document.getElementById('stepperProgress').style.width = '100%';
  }

  function updatePassengerCount() {
    // Could dynamically add passenger forms if needed
  }

  function downloadTicket() {
    // TODO LARAVEL: appeler la route /tickets/{id}/download pour le PDF
    alert('Téléchargement du billet (à connecter à Laravel)');
  }

  function resetStepper() {
    currentStep = 1;
    completedSteps.clear();
    reservationData = {};
    document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-1').classList.add('active');
    for (let i = 1; i <= 4; i++) {
      const node = document.getElementById('stepNode-' + i);
      const circle = document.getElementById('stepCircle-' + i);
      node.classList.remove('done', 'active', 'disabled');
      circle.innerHTML = i;
      if (i === 1) node.classList.add('active');
      else node.classList.add('disabled');
    }
    document.getElementById('stepperProgress').style.width = '0%';
  }

  // Init
  selectPayMethod('momo');
</script>
</body>
</html>