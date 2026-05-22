<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Réservation de Trajet — TransConnect</title>
<link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@400;500;600;700&family=Satoshi:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  :root {
    --primary: #0F4C81;
    --primary-light: #1565C0;
    --accent: #FF6B35;
    --accent-light: #FF8C5A;
    --gold: #F5A623;
    --success: #27AE60;
    --bg: #F7F9FC;
    --white: #FFFFFF;
    --text: #1A2332;
    --text-muted: #6B7A8D;
    --border: #E2E8F0;
    --card-shadow: 0 4px 24px rgba(15,76,129,0.10);
    --radius: 16px;
    --transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Satoshi', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* ========= HEADER ========= */
  .app-header {
    background: var(--primary);
    color: #fff;
    padding: 0 24px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 16px rgba(15,76,129,0.25);
  }
  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Clash Display', sans-serif;
    font-size: 1.35rem;
    font-weight: 700;
    letter-spacing: -0.5px;
  }
  .logo-icon {
    width: 36px; height: 36px;
    background: var(--accent);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
  }
  .header-user {
    display: flex; align-items: center; gap: 10px;
    font-size: 0.875rem; font-weight: 500;
  }
  .avatar {
    width: 36px; height: 36px;
    background: rgba(255,255,255,0.18);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; font-weight: 700;
    border: 2px solid rgba(255,255,255,0.35);
  }

  /* ========= PROGRESS BAR ========= */
  .progress-container {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    padding: 20px 24px 0;
    position: sticky;
    top: 64px;
    z-index: 90;
  }
  .steps-track {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 700px;
    margin: 0 auto;
    padding-bottom: 16px;
    gap: 0;
  }
  .step-item {
    display: flex; flex-direction: column; align-items: center; gap: 6px;
    position: relative; flex: 1;
  }
  .step-item:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 18px;
    left: 50%;
    width: 100%;
    height: 2px;
    background: var(--border);
    z-index: 0;
    transition: var(--transition);
  }
  .step-item.completed:not(:last-child)::after { background: var(--primary); }
  .step-circle {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: var(--bg);
    border: 2px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.8rem; font-weight: 700;
    color: var(--text-muted);
    z-index: 1;
    transition: var(--transition);
    position: relative;
  }
  .step-item.active .step-circle {
    background: var(--primary); border-color: var(--primary); color: #fff;
    box-shadow: 0 0 0 4px rgba(15,76,129,0.15);
  }
  .step-item.completed .step-circle {
    background: var(--success); border-color: var(--success); color: #fff;
  }
  .step-label {
    font-size: 0.72rem; font-weight: 600; color: var(--text-muted);
    text-align: center; white-space: nowrap;
    transition: var(--transition);
  }
  .step-item.active .step-label { color: var(--primary); }
  .step-item.completed .step-label { color: var(--success); }

  /* ========= MAIN CONTENT ========= */
  .main {
    max-width: 820px;
    margin: 0 auto;
    padding: 32px 16px 60px;
  }
  .section-title {
    font-family: 'Clash Display', sans-serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 6px;
  }
  .section-sub {
    font-size: 0.9rem; color: var(--text-muted); margin-bottom: 28px;
  }

  /* ========= STEP PANELS ========= */
  .step-panel { display: none; animation: fadeSlide 0.45s ease; }
  .step-panel.active { display: block; }

  @keyframes fadeSlide {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ========= STEP 1: ROUTES ========= */
  .routes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
    margin-bottom: 28px;
  }
  .route-card {
    background: var(--white);
    border: 2px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
  }
  .route-card::before {
    content: '';
    position: absolute; top: 0; left: 0;
    width: 4px; height: 100%;
    background: transparent;
    transition: var(--transition);
  }
  .route-card:hover { border-color: var(--primary-light); transform: translateY(-2px); box-shadow: var(--card-shadow); }
  .route-card:hover::before { background: var(--primary); }
  .route-card.selected { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,76,129,0.12); }
  .route-card.selected::before { background: var(--primary); }
  .route-card.full { opacity: 0.55; cursor: not-allowed; border-color: #e0e0e0; }
  .route-badge {
    position: absolute; top: 14px; right: 14px;
    font-size: 0.68rem; font-weight: 700; text-transform: uppercase;
    padding: 3px 9px; border-radius: 20px; letter-spacing: 0.5px;
  }
  .badge-available { background: #E8F5E9; color: #2E7D32; }
  .badge-full { background: #FFEBEE; color: #C62828; }
  .badge-almost { background: #FFF8E1; color: #F57F17; }
  .route-path { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
  .city-from, .city-to { font-size: 1.05rem; font-weight: 700; }
  .path-arrow {
    flex: 1; display: flex; align-items: center; gap: 4px; color: var(--accent);
    font-size: 0.75rem;
  }
  .path-arrow hr { flex: 1; border: none; border-top: 2px dashed currentColor; }
  .route-meta { display: flex; gap: 16px; font-size: 0.8rem; color: var(--text-muted); }
  .route-meta span { display: flex; align-items: center; gap: 5px; }
  .route-price {
    margin-top: 12px; font-family: 'Clash Display', sans-serif;
    font-size: 1.2rem; font-weight: 700; color: var(--primary);
  }
  .route-price span { font-size: 0.75rem; font-weight: 400; color: var(--text-muted); }
  .seats-bar { margin-top: 10px; }
  .seats-bar-track { height: 4px; background: var(--border); border-radius: 2px; overflow: hidden; }
  .seats-bar-fill { height: 100%; background: var(--success); border-radius: 2px; transition: var(--transition); }
  .seats-bar-fill.warn { background: var(--gold); }
  .seats-bar-fill.danger { background: #EF5350; }
  .seats-bar-label { font-size: 0.72rem; color: var(--text-muted); margin-top: 4px; }

  /* ========= STEP 2: PASSENGER INFO + SEAT ========= */
  .info-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: var(--card-shadow);
    margin-bottom: 20px;
  }
  .info-card-title {
    font-family: 'Clash Display', sans-serif;
    font-size: 1rem; font-weight: 600; margin-bottom: 18px;
    display: flex; align-items: center; gap: 8px;
    color: var(--primary);
  }
  .info-card-title i { font-size: 0.9rem; }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  @media(max-width: 520px){ .form-row { grid-template-columns: 1fr; } }
  .form-group { display: flex; flex-direction: column; gap: 6px; }
  .form-label { font-size: 0.8rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.4px; }
  .form-input {
    padding: 12px 14px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-family: 'Satoshi', sans-serif;
    font-size: 0.9rem;
    color: var(--text);
    background: var(--bg);
    transition: var(--transition);
    outline: none;
  }
  .form-input:focus { border-color: var(--primary); background: var(--white); box-shadow: 0 0 0 3px rgba(15,76,129,0.08); }
  .form-input[readonly] { opacity: 0.65; cursor: not-allowed; }

  /* Seat assigned box */
  .seat-assigned {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: #fff;
    border-radius: var(--radius);
    padding: 24px;
    display: flex; align-items: center; gap: 20px;
    box-shadow: 0 8px 24px rgba(15,76,129,0.25);
    margin-bottom: 20px;
  }
  .seat-number-box {
    width: 80px; height: 80px;
    background: rgba(255,255,255,0.18);
    border: 2px solid rgba(255,255,255,0.35);
    border-radius: 14px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .seat-number-box .num {
    font-family: 'Clash Display', sans-serif;
    font-size: 2rem; font-weight: 700; line-height: 1;
  }
  .seat-number-box .lbl { font-size: 0.65rem; font-weight: 600; opacity: 0.75; text-transform: uppercase; letter-spacing: 0.5px; }
  .seat-info h4 { font-family: 'Clash Display', sans-serif; font-size: 1.1rem; font-weight: 700; }
  .seat-info p { font-size: 0.85rem; opacity: 0.8; margin-top: 4px; }
  .seat-info .trip-line { margin-top: 10px; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 8px; }

  /* Full bus notification */
  .bus-full-notice {
    background: linear-gradient(135deg, #C62828, #EF5350);
    color: #fff; border-radius: var(--radius);
    padding: 24px; margin-bottom: 20px;
    display: flex; align-items: flex-start; gap: 16px;
    box-shadow: 0 8px 24px rgba(198,40,40,0.25);
  }
  .bus-full-notice i { font-size: 1.8rem; margin-top: 2px; }
  .bus-full-notice h4 { font-family: 'Clash Display', sans-serif; font-size: 1.1rem; font-weight: 700; margin-bottom: 4px; }
  .bus-full-notice p { font-size: 0.85rem; opacity: 0.9; }

  /* ========= STEP 3: PAYMENT ========= */
  .payment-methods { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
  @media(max-width: 480px){ .payment-methods { grid-template-columns: 1fr; } }
  .pay-method {
    background: var(--white);
    border: 2px solid var(--border);
    border-radius: var(--radius);
    padding: 22px 18px;
    cursor: pointer;
    transition: var(--transition);
    display: flex; flex-direction: column; align-items: center; gap: 12px;
    text-align: center;
  }
  .pay-method:hover { border-color: var(--primary-light); transform: translateY(-3px); box-shadow: var(--card-shadow); }
  .pay-method.selected { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(15,76,129,0.12); }
  .pay-icon {
    width: 58px; height: 58px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
  }
  .pay-icon.momo { background: linear-gradient(135deg, #F9A825, #FB8C00); color: #fff; }
  .pay-icon.card { background: linear-gradient(135deg, #1565C0, #0D47A1); color: #fff; }
  .pay-method h4 { font-family: 'Clash Display', sans-serif; font-size: 0.95rem; font-weight: 600; }
  .pay-method p { font-size: 0.78rem; color: var(--text-muted); }
  .pay-badge-recommended {
    background: #E8F5E9; color: #2E7D32;
    font-size: 0.65rem; font-weight: 700; text-transform: uppercase;
    padding: 2px 8px; border-radius: 10px; letter-spacing: 0.4px;
  }

  /* Mobile Money Form */
  .pay-form {
    background: var(--white);
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: var(--card-shadow);
    margin-bottom: 24px;
    display: none;
  }
  .pay-form.visible { display: block; animation: fadeSlide 0.35s ease; }
  .network-tabs { display: flex; gap: 8px; margin-bottom: 18px; flex-wrap: wrap; }
  .network-tab {
    padding: 8px 16px; border-radius: 8px;
    border: 1.5px solid var(--border);
    font-size: 0.82rem; font-weight: 600;
    cursor: pointer; transition: var(--transition);
    background: var(--bg); color: var(--text-muted);
  }
  .network-tab.active { background: var(--primary); color: #fff; border-color: var(--primary); }
  .stripe-logos { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
  .card-logo {
    height: 28px; width: 46px;
    background: var(--bg); border: 1px solid var(--border);
    border-radius: 5px; display: flex; align-items: center; justify-content: center;
    font-size: 0.65rem; font-weight: 700; color: var(--text-muted);
  }
  .card-logo.visa { color: #1A1F71; }
  .card-logo.mc { color: #EB001B; }
  .card-logo.amex { background: #007AC1; color: #fff; }
  .card-number-field { position: relative; }
  .card-number-field input { padding-right: 50px; }
  .card-type-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 1.2rem; }

  /* Summary box before pay */
  .pay-summary {
    background: linear-gradient(135deg, #F0F7FF 0%, #E8F4FF 100%);
    border: 1.5px solid rgba(15,76,129,0.15);
    border-radius: var(--radius);
    padding: 18px 20px;
    margin-bottom: 20px;
  }
  .pay-summary-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; font-size: 0.875rem; }
  .pay-summary-row:not(:last-child) { border-bottom: 1px solid rgba(15,76,129,0.08); }
  .pay-summary-row .label { color: var(--text-muted); }
  .pay-summary-row .value { font-weight: 600; color: var(--text); }
  .pay-summary-row.total .label { font-family: 'Clash Display', sans-serif; font-size: 1rem; font-weight: 700; color: var(--primary); }
  .pay-summary-row.total .value { font-family: 'Clash Display', sans-serif; font-size: 1.25rem; font-weight: 700; color: var(--accent); }

  /* ========= SUCCESS SCREEN ========= */
  #success-screen { display: none; }
  #success-screen.active { display: block; animation: fadeSlide 0.5s ease; }
  .success-hero {
    background: linear-gradient(135deg, var(--primary) 0%, #0A3463 100%);
    border-radius: 24px;
    padding: 48px 32px;
    text-align: center;
    color: #fff;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
  }
  .success-hero::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(circle at 70% 30%, rgba(255,107,53,0.2) 0%, transparent 60%);
  }
  .success-icon {
    width: 80px; height: 80px;
    background: var(--success);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 2.2rem;
    margin: 0 auto 20px;
    box-shadow: 0 0 0 12px rgba(39,174,96,0.2);
    position: relative; z-index: 1;
    animation: popIn 0.6s cubic-bezier(0.34,1.56,0.64,1) 0.2s both;
  }
  @keyframes popIn {
    from { transform: scale(0); opacity: 0; }
    to   { transform: scale(1); opacity: 1; }
  }
  .success-hero h2 { font-family: 'Clash Display', sans-serif; font-size: 1.8rem; font-weight: 700; position: relative; z-index: 1; margin-bottom: 8px; }
  .success-hero p { font-size: 0.9rem; opacity: 0.85; position: relative; z-index: 1; }

  /* ========= TICKET ========= */
  .ticket-wrapper {
    max-width: 480px;
    margin: 0 auto 32px;
    filter: drop-shadow(0 12px 40px rgba(15,76,129,0.20));
  }
  .ticket {
    background: var(--white);
    border-radius: 20px;
    overflow: hidden;
    position: relative;
  }
  .ticket-header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    padding: 24px 28px;
    color: #fff;
    position: relative;
    overflow: hidden;
  }
  .ticket-header::after {
    content: '';
    position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  }
  .ticket-brand { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; font-family: 'Clash Display', sans-serif; font-size: 0.85rem; font-weight: 600; opacity: 0.85; position: relative; z-index: 1; }
  .ticket-brand-dot { width: 8px; height: 8px; background: var(--accent); border-radius: 50%; }
  .ticket-route { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; }
  .t-city { font-family: 'Clash Display', sans-serif; }
  .t-city-name { font-size: 1.5rem; font-weight: 700; }
  .t-city-code { font-size: 0.7rem; opacity: 0.7; text-transform: uppercase; letter-spacing: 1px; }
  .t-divider { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; }
  .t-plane { font-size: 1.3rem; color: var(--accent); }
  .t-dashes { width: 100%; border: none; border-top: 2px dashed rgba(255,255,255,0.4); }
  .t-duration { font-size: 0.7rem; opacity: 0.7; }

  /* Perforation / tear line */
  .ticket-tear {
    display: flex; align-items: center;
    position: relative; height: 28px;
    background: var(--white);
  }
  .ticket-tear::before {
    content: '';
    position: absolute; left: 0; right: 0; top: 50%;
    border-top: 2px dashed var(--border);
    z-index: 0;
  }
  .tear-circle {
    width: 28px; height: 28px;
    background: var(--bg);
    border-radius: 50%;
    position: absolute;
    z-index: 1;
    border: 1px solid var(--border);
  }
  .tear-circle.left { left: -14px; }
  .tear-circle.right { right: -14px; }

  /* serrated edge using SVG mask */
  .ticket-body { padding: 20px 28px 24px; }
  .ticket-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px; }
  .t-field label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-muted); display: block; margin-bottom: 3px; }
  .t-field span { font-size: 0.9rem; font-weight: 600; color: var(--text); }

  /* Seat + barcode row */
  .ticket-footer {
    display: flex; align-items: center; gap: 0;
    border-top: 2px dashed var(--border);
    padding-top: 18px;
    position: relative;
  }
  .ticket-seat-box {
    flex: 1;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    border-right: 2px dashed var(--border);
    padding-right: 18px;
    margin-right: 18px;
  }
  .ticket-seat-num {
    font-family: 'Clash Display', sans-serif;
    font-size: 3.5rem; font-weight: 700;
    color: var(--primary); line-height: 1;
  }
  .ticket-seat-label { font-size: 0.68rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
  .ticket-barcode { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 6px; }
  .barcode-svg { width: 100%; max-width: 140px; height: 50px; }
  .barcode-num { font-family: 'Satoshi', monospace; font-size: 0.65rem; color: var(--text-muted); letter-spacing: 1.5px; }
  .ticket-status {
    position: absolute; top: -12px; right: 0;
    background: var(--success);
    color: #fff; font-size: 0.65rem; font-weight: 700;
    padding: 3px 10px; border-radius: 20px; text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  /* ========= BUTTONS ========= */
  .btn-row { display: flex; gap: 12px; justify-content: flex-end; margin-top: 28px; flex-wrap: wrap; }
  .btn {
    padding: 14px 28px;
    border-radius: 12px;
    border: none; cursor: pointer;
    font-family: 'Satoshi', sans-serif;
    font-size: 0.9rem; font-weight: 700;
    transition: var(--transition);
    display: flex; align-items: center; gap: 8px;
  }
  .btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: #fff; box-shadow: 0 4px 16px rgba(15,76,129,0.3);
  }
  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(15,76,129,0.35); }
  .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
  .btn-outline {
    background: transparent; color: var(--primary);
    border: 2px solid var(--border);
  }
  .btn-outline:hover { border-color: var(--primary); background: rgba(15,76,129,0.04); }
  .btn-accent {
    background: linear-gradient(135deg, var(--accent), var(--accent-light));
    color: #fff; box-shadow: 0 4px 16px rgba(255,107,53,0.3);
  }
  .btn-accent:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(255,107,53,0.4); }
  .btn-success {
    background: linear-gradient(135deg, var(--success), #2ECC71);
    color: #fff; box-shadow: 0 4px 16px rgba(39,174,96,0.3);
  }
  .btn-success:hover { transform: translateY(-2px); }
  .btn-lg { padding: 16px 36px; font-size: 1rem; }

  /* Print ticket download CTA */
  .ticket-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-bottom: 32px; }

  /* New booking */
  .new-booking-btn {
    display: block; text-align: center;
    max-width: 260px; margin: 0 auto;
    padding: 14px 24px;
    background: transparent;
    border: 2px solid var(--border);
    border-radius: 12px;
    color: var(--text-muted);
    font-family: 'Satoshi', sans-serif;
    font-size: 0.875rem; font-weight: 600;
    cursor: pointer; transition: var(--transition);
  }
  .new-booking-btn:hover { border-color: var(--primary); color: var(--primary); }

  /* Responsive tweaks */
  @media(max-width: 640px) {
    .main { padding: 20px 12px 60px; }
    .section-title { font-size: 1.3rem; }
    .progress-container { padding: 16px 12px 0; }
    .step-label { display: none; }
    .ticket-body { padding: 16px 18px 20px; }
    .ticket-header { padding: 20px 18px; }
  }

  /* Loading spinner for pay button */
  @keyframes spin { to { transform: rotate(360deg); } }
  .spinner {
    width: 16px; height: 16px;
    border: 2.5px solid rgba(255,255,255,0.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
    display: none;
  }
  .btn.loading .spinner { display: block; }
  .btn.loading .btn-text { display: none; }

  /* Confetti particles */
  .confetti-container { position: fixed; inset: 0; pointer-events: none; z-index: 9999; overflow: hidden; display: none; }
  .confetti-container.active { display: block; }
  .confetti-piece {
    position: absolute; top: -10px;
    width: 10px; height: 10px;
    border-radius: 2px;
    animation: fall linear forwards;
  }
  @keyframes fall {
    to { transform: translateY(110vh) rotate(720deg); opacity: 0; }
  }
</style>
</head>
<body>

<!-- CONFETTI -->
<div class="confetti-container" id="confetti"></div>

<!-- HEADER -->
<header class="app-header">
  <div class="logo">
    <div class="logo-icon"><i class="fas fa-bus"></i></div>
    TransConnect
  </div>
  <div class="header-user">
    <div class="avatar">KA</div>
    <span style="display:none;display:block">Kofi Amara</span>
  </div>
</header>

<!-- PROGRESS -->
<div class="progress-container" id="progress-bar">
  <div class="steps-track">
    <div class="step-item active" id="si-1">
      <div class="step-circle" id="sc-1">1</div>
      <div class="step-label">Trajet</div>
    </div>
    <div class="step-item" id="si-2">
      <div class="step-circle" id="sc-2">2</div>
      <div class="step-label">Passager</div>
    </div>
    <div class="step-item" id="si-3">
      <div class="step-circle" id="sc-3">3</div>
      <div class="step-label">Paiement</div>
    </div>
    <div class="step-item" id="si-4">
      <div class="step-circle" id="sc-4"><i class="fas fa-check" style="font-size:0.7rem"></i></div>
      <div class="step-label">Billet</div>
    </div>
  </div>
</div>

<!-- MAIN -->
<main class="main" id="main-content">

  <!-- ===================== STEP 1: CHOOSE ROUTE ===================== -->
  <div class="step-panel active" id="step-1">
    <h2 class="section-title">Choisissez votre trajet</h2>
    <p class="section-sub">Sélectionnez la destination qui vous convient parmi les trajets disponibles</p>

    <div class="routes-grid" id="routes-grid">
      <!-- Injected by JS -->
    </div>

    <div class="btn-row">
      <button class="btn btn-primary" id="btn-step1-next" onclick="goToStep2()" disabled>
        <span class="btn-text">Continuer <i class="fas fa-arrow-right"></i></span>
      </button>
    </div>
  </div>

  <!-- ===================== STEP 2: PASSENGER + SEAT ===================== -->
  <div class="step-panel" id="step-2">
    <h2 class="section-title">Informations passager</h2>
    <p class="section-sub">Vos informations personnelles et attribution de siège</p>

    <!-- User info (pre-filled from connected account) -->
    <div class="info-card">
      <div class="info-card-title"><i class="fas fa-user-circle"></i> Informations du compte</div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Prénom</label>
          <input class="form-input" type="text" id="passenger-firstname" value="Kofi" readonly>
        </div>
        <div class="form-group">
          <label class="form-label">Nom de famille</label>
          <input class="form-input" type="text" id="passenger-lastname" value="Amara" readonly>
        </div>
        <div class="form-group">
          <label class="form-label">Téléphone</label>
          <input class="form-input" type="tel" id="passenger-phone" value="+229 97 12 34 56" readonly>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input class="form-input" type="email" id="passenger-email" value="kofi.amara@email.com" readonly>
        </div>
      </div>
      <p style="font-size:0.75rem;color:var(--text-muted);margin-top:12px"><i class="fas fa-lock" style="font-size:0.65rem"></i> &nbsp;Ces informations sont récupérées depuis votre compte connecté.</p>
    </div>

    <!-- Seat assignment -->
    <div id="seat-section">
      <!-- injected by JS -->
    </div>

    <div class="btn-row">
      <button class="btn btn-outline" onclick="goToStep1()"><i class="fas fa-arrow-left"></i> Retour</button>
      <button class="btn btn-primary" id="btn-step2-next" onclick="goToStep3()">
        Continuer <i class="fas fa-arrow-right"></i>
      </button>
    </div>
  </div>

  <!-- ===================== STEP 3: PAYMENT ===================== -->
  <div class="step-panel" id="step-3">
    <h2 class="section-title">Mode de paiement</h2>
    <p class="section-sub">Choisissez votre méthode de paiement préférée</p>

    <!-- Order summary -->
    <div class="pay-summary" id="pay-summary">
      <!-- injected -->
    </div>

    <!-- Payment methods -->
    <div class="payment-methods">
      <div class="pay-method" id="pay-momo" onclick="selectPayMethod('momo')">
        <div class="pay-icon momo"><i class="fas fa-mobile-alt"></i></div>
        <h4>Mobile Money</h4>
        <p>MTN, Moov, Orange</p>
        <div class="pay-badge-recommended">Recommandé</div>
      </div>
      <div class="pay-method" id="pay-card" onclick="selectPayMethod('card')">
        <div class="pay-icon card"><i class="fab fa-stripe-s"></i></div>
        <h4>Carte bancaire</h4>
        <p>Visa, Mastercard, Amex</p>
      </div>
    </div>

    <!-- Mobile Money Form -->
    <div class="pay-form" id="form-momo">
      <div class="info-card-title"><i class="fas fa-mobile-alt"></i> Paiement Mobile Money</div>
      <div class="network-tabs">
        <div class="network-tab active" onclick="selectNetwork(this,'MTN')">MTN Money</div>
        <div class="network-tab" onclick="selectNetwork(this,'Moov')">Moov Money</div>
        <div class="network-tab" onclick="selectNetwork(this,'Orange')">Orange Money</div>
      </div>
      <div class="form-group">
        <label class="form-label">Numéro de téléphone</label>
        <input class="form-input" type="tel" id="momo-number" placeholder="+229 XX XX XX XX">
      </div>
      <p style="font-size:0.8rem;color:var(--text-muted);margin-top:12px"><i class="fas fa-info-circle"></i> &nbsp;Vous recevrez une demande de confirmation sur votre téléphone après validation.</p>
    </div>

    <!-- Card Form -->
    <div class="pay-form" id="form-card">
      <div class="info-card-title"><i class="fas fa-credit-card"></i> Paiement par carte — Stripe</div>
      <div class="stripe-logos">
        <div class="card-logo visa">VISA</div>
        <div class="card-logo mc" style="letter-spacing:0">MC</div>
        <div class="card-logo amex">AMEX</div>
        <div class="card-logo" style="font-size:0.55rem">UNION<br>PAY</div>
      </div>
      <br>
      <div class="form-group" style="margin-bottom:12px">
        <label class="form-label">Titulaire de la carte</label>
        <input class="form-input" type="text" placeholder="NOM Prénom" id="card-name">
      </div>
      <div class="form-group card-number-field" style="margin-bottom:12px">
        <label class="form-label">Numéro de carte</label>
        <input class="form-input" type="text" placeholder="1234  5678  9012  3456" id="card-number" maxlength="19" oninput="formatCard(this)">
        <span class="card-type-icon" id="card-type-icon">💳</span>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Expiration</label>
          <input class="form-input" type="text" placeholder="MM / AA" maxlength="7" oninput="formatExpiry(this)">
        </div>
        <div class="form-group">
          <label class="form-label">CVV</label>
          <input class="form-input" type="text" placeholder="•••" maxlength="4">
        </div>
      </div>
    </div>

    <div class="btn-row">
      <button class="btn btn-outline" onclick="goToStep2()"><i class="fas fa-arrow-left"></i> Retour</button>
      <button class="btn btn-accent btn-lg loading-btn" id="btn-pay" onclick="processPayment(this)" disabled>
        <span class="spinner"></span>
        <span class="btn-text"><i class="fas fa-lock"></i> &nbsp;Payer maintenant</span>
      </button>
    </div>
  </div>

</main>

<!-- ===================== SUCCESS + TICKET ===================== -->
<div id="success-screen" style="max-width:820px;margin:0 auto;padding:24px 16px 60px">
  <div class="success-hero">
    <div class="success-icon"><i class="fas fa-check"></i></div>
    <h2>Réservation confirmée !</h2>
    <p>Votre billet a été généré avec succès. Bon voyage !</p>
  </div>

  <!-- TICKET -->
  <div class="ticket-wrapper">
    <div class="ticket" id="the-ticket">
      <div class="ticket-header">
        <div class="ticket-brand">
          <div class="ticket-brand-dot"></div>
          TransConnect — Billet de voyage
        </div>
        <div class="ticket-route">
          <div class="t-city">
            <div class="t-city-name" id="t-from-name">—</div>
            <div class="t-city-code" id="t-from-code">DEP</div>
          </div>
          <div class="t-divider">
            <div class="t-plane"><i class="fas fa-bus"></i></div>
            <hr class="t-dashes">
            <div class="t-duration" id="t-duration">—</div>
          </div>
          <div class="t-city" style="text-align:right">
            <div class="t-city-name" id="t-to-name">—</div>
            <div class="t-city-code" id="t-to-code">ARR</div>
          </div>
        </div>
      </div>

      <!-- Tear line -->
      <div class="ticket-tear">
        <div class="tear-circle left"></div>
        <div class="tear-circle right"></div>
      </div>

      <div class="ticket-body">
        <div class="ticket-grid">
          <div class="t-field">
            <label>Passager</label>
            <span id="t-passenger">—</span>
          </div>
          <div class="t-field">
            <label>Date de départ</label>
            <span id="t-date">—</span>
          </div>
          <div class="t-field">
            <label>Heure</label>
            <span id="t-time">—</span>
          </div>
          <div class="t-field">
            <label>Prix payé</label>
            <span id="t-price" style="color:var(--accent);font-family:'Clash Display',sans-serif;font-size:1rem">—</span>
          </div>
          <div class="t-field">
            <label>Type de bus</label>
            <span id="t-bus">—</span>
          </div>
          <div class="t-field">
            <label>Mode paiement</label>
            <span id="t-payment">—</span>
          </div>
        </div>
        <div class="ticket-footer">
          <div class="ticket-status">CONFIRMÉ</div>
          <div class="ticket-seat-box">
            <div class="ticket-seat-num" id="t-seat">—</div>
            <div class="ticket-seat-label">Siège</div>
          </div>
          <div class="ticket-barcode">
            <svg class="barcode-svg" id="barcode-svg" viewBox="0 0 140 50" xmlns="http://www.w3.org/2000/svg">
              <!-- generated by JS -->
            </svg>
            <div class="barcode-num" id="barcode-num">TC-000000-0000</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="ticket-actions">
    <button class="btn btn-primary" onclick="window.print()">
      <i class="fas fa-download"></i> Télécharger
    </button>
    <button class="btn btn-outline" onclick="shareTicket()">
      <i class="fas fa-share-alt"></i> Partager
    </button>
  </div>

  <button class="new-booking-btn" onclick="resetAll()">
    <i class="fas fa-plus"></i> &nbsp;Nouvelle réservation
  </button>
</div>

<script>
/* ================================================
   DATA
================================================ */
const routes = [
  { id: 1, from: "Cotonou",    to: "Abomey",      code_from: "COT", code_to: "ABO", depart: "07:30", duration: "2h 15min", price: 3500, seats_total: 32, seats_taken: 28, bus_type: "Confort Plus", days: "Lun · Mer · Ven · Dim" },
  { id: 2, from: "Cotonou",    to: "Parakou",      code_from: "COT", code_to: "PKO", depart: "06:00", duration: "5h 00min", price: 6000, seats_total: 45, seats_taken: 45, bus_type: "Express VIP",   days: "Tous les jours" },
  { id: 3, from: "Cotonou",    to: "Natitingou",   code_from: "COT", code_to: "NAT", depart: "05:30", duration: "8h 30min", price: 8500, seats_total: 40, seats_taken: 12, bus_type: "VIP Couchette",  days: "Mar · Jeu · Sam" },
  { id: 4, from: "Porto-Novo", to: "Bohicon",      code_from: "PNO", code_to: "BOH", depart: "09:00", duration: "1h 45min", price: 2500, seats_total: 28, seats_taken: 25, bus_type: "Standard",      days: "Tous les jours" },
  { id: 5, from: "Cotonou",    to: "Ouidah",       code_from: "COT", code_to: "OUI", depart: "08:00", duration: "0h 45min", price: 1500, seats_total: 30, seats_taken: 8,  bus_type: "Mini-bus",      days: "Tous les jours" },
  { id: 6, from: "Parakou",    to: "Kandi",        code_from: "PKO", code_to: "KAN", depart: "10:00", duration: "3h 20min", price: 4500, seats_total: 35, seats_taken: 35, bus_type: "Standard",      days: "Lun · Mer · Sam" },
];

let selectedRoute = null;
let selectedSeat  = null;
let selectedPayMethod = null;
let selectedNetwork   = "MTN";

/* ================================================
   RENDER ROUTES
================================================ */
function renderRoutes() {
  const grid = document.getElementById('routes-grid');
  grid.innerHTML = '';
  routes.forEach(r => {
    const avail = r.seats_total - r.seats_taken;
    const pct   = (r.seats_taken / r.seats_total) * 100;
    const full  = avail === 0;
    const low   = avail <= 5;
    const badgeClass = full ? 'badge-full' : (low ? 'badge-almost' : 'badge-available');
    const badgeText  = full ? 'Complet' : (low ? `${avail} place${avail>1?'s':''} restante${avail>1?'s':''}` : `${avail} places dispo`);
    const fillClass  = pct >= 100 ? 'danger' : (pct >= 80 ? 'warn' : '');

    const card = document.createElement('div');
    card.className = 'route-card' + (full ? ' full' : '');
    card.dataset.id = r.id;
    card.innerHTML = `
      <span class="route-badge ${badgeClass}">${badgeText}</span>
      <div class="route-path">
        <div class="city-from">${r.from}</div>
        <div class="path-arrow"><hr><i class="fas fa-bus" style="font-size:0.8rem"></i><hr></div>
        <div class="city-to">${r.to}</div>
      </div>
      <div class="route-meta">
        <span><i class="fas fa-clock"></i> ${r.depart}</span>
        <span><i class="fas fa-hourglass-half"></i> ${r.duration}</span>
      </div>
      <div class="route-meta" style="margin-top:4px">
        <span><i class="fas fa-calendar-alt"></i> ${r.days}</span>
      </div>
      <div class="route-price">${r.price.toLocaleString('fr-FR')} <small>FCFA</small> <span>/ pers.</span></div>
      <div class="seats-bar">
        <div class="seats-bar-track"><div class="seats-bar-fill ${fillClass}" style="width:${pct}%"></div></div>
        <div class="seats-bar-label">${r.seats_taken}/${r.seats_total} sièges occupés</div>
      </div>
    `;
    if (!full) card.onclick = () => selectRoute(r.id);
    grid.appendChild(card);
  });
}

function selectRoute(id) {
  selectedRoute = routes.find(r => r.id === id);
  document.querySelectorAll('.route-card').forEach(c => c.classList.remove('selected'));
  document.querySelector(`.route-card[data-id="${id}"]`).classList.add('selected');
  document.getElementById('btn-step1-next').disabled = false;
}

/* ================================================
   STEP NAVIGATION
================================================ */
function setStep(n) {
  document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
  document.getElementById('step-' + n)?.classList.add('active');
  // update progress
  for (let i = 1; i <= 4; i++) {
    const si = document.getElementById('si-' + i);
    si?.classList.remove('active','completed');
    if (i < n) si?.classList.add('completed');
    else if (i === n) si?.classList.add('active');
  }
  window.scrollTo({top:0, behavior:'smooth'});
}

function goToStep1() { setStep(1); }

function goToStep2() {
  if (!selectedRoute) return;
  renderSeatSection();
  setStep(2);
}

function goToStep3() {
  renderPaySummary();
  setStep(3);
}

/* ================================================
   SEAT ASSIGNMENT
================================================ */
function renderSeatSection() {
  const r = selectedRoute;
  const avail = r.seats_total - r.seats_taken;
  const sec = document.getElementById('seat-section');

  if (avail === 0) {
    sec.innerHTML = `
      <div class="bus-full-notice">
        <i class="fas fa-ban"></i>
        <div>
          <h4>Bus complet — Aucune place disponible</h4>
          <p>Le bus pour le trajet <strong>${r.from} → ${r.to}</strong> est actuellement complet.<br>
          Veuillez patienter qu'un prochain trajet soit ajouté ou choisissez une autre destination.</p>
        </div>
      </div>`;
    document.getElementById('btn-step2-next').disabled = true;
    selectedSeat = null;
    return;
  }

  // assign next seat
  selectedSeat = r.seats_taken + 1;
  sec.innerHTML = `
    <div class="seat-assigned">
      <div class="seat-number-box">
        <div class="num">${selectedSeat < 10 ? '0'+selectedSeat : selectedSeat}</div>
        <div class="lbl">Siège</div>
      </div>
      <div class="seat-info">
        <h4>Siège attribué automatiquement</h4>
        <p>Numéro suivant disponible dans le bus</p>
        <div class="trip-line">
          <i class="fas fa-map-marker-alt" style="color:var(--accent);font-size:0.8rem"></i>
          ${r.from} &nbsp;→&nbsp; ${r.to} &nbsp;·&nbsp; ${r.depart} &nbsp;·&nbsp; ${r.bus_type}
        </div>
      </div>
    </div>`;
  document.getElementById('btn-step2-next').disabled = false;
}

/* ================================================
   PAYMENT
================================================ */
function renderPaySummary() {
  const r = selectedRoute;
  const fees = Math.round(r.price * 0.02);
  const total = r.price + fees;
  document.getElementById('pay-summary').innerHTML = `
    <div class="pay-summary-row"><span class="label">Trajet</span><span class="value">${r.from} → ${r.to}</span></div>
    <div class="pay-summary-row"><span class="label">Départ</span><span class="value">${r.depart}</span></div>
    <div class="pay-summary-row"><span class="label">Siège</span><span class="value">N° ${selectedSeat < 10 ? '0'+selectedSeat : selectedSeat}</span></div>
    <div class="pay-summary-row"><span class="label">Prix du billet</span><span class="value">${r.price.toLocaleString('fr-FR')} FCFA</span></div>
    <div class="pay-summary-row"><span class="label">Frais de service (2%)</span><span class="value">${fees.toLocaleString('fr-FR')} FCFA</span></div>
    <div class="pay-summary-row total"><span class="label">Total à payer</span><span class="value">${total.toLocaleString('fr-FR')} FCFA</span></div>
  `;
}

function selectPayMethod(method) {
  selectedPayMethod = method;
  document.getElementById('pay-momo').classList.toggle('selected', method === 'momo');
  document.getElementById('pay-card').classList.toggle('selected', method === 'card');
  document.getElementById('form-momo').classList.toggle('visible', method === 'momo');
  document.getElementById('form-card').classList.toggle('visible', method === 'card');
  document.getElementById('btn-pay').disabled = false;
}

function selectNetwork(el, name) {
  selectedNetwork = name;
  document.querySelectorAll('.network-tab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}

function formatCard(input) {
  let v = input.value.replace(/\D/g,'').substring(0,16);
  input.value = v.replace(/(.{4})/g,'$1  ').trim();
  const icon = document.getElementById('card-type-icon');
  if (v.startsWith('4')) icon.textContent = '💙';
  else if (/^5[1-5]/.test(v)) icon.textContent = '🔴';
  else if (v.startsWith('34')||v.startsWith('37')) icon.textContent = '💳';
  else icon.textContent = '💳';
}

function formatExpiry(input) {
  let v = input.value.replace(/\D/g,'');
  if (v.length >= 2) v = v.substring(0,2) + ' / ' + v.substring(2,4);
  input.value = v;
}

function processPayment(btn) {
  btn.classList.add('loading');
  btn.disabled = true;
  setTimeout(() => {
    btn.classList.remove('loading');
    showSuccess();
  }, 2200);
}

/* ================================================
   SUCCESS + TICKET
================================================ */
function showSuccess() {
  document.getElementById('main-content').style.display = 'none';
  document.getElementById('progress-bar').style.display = 'none';
  const s = document.getElementById('success-screen');
  s.classList.add('active');

  const r = selectedRoute;
  const fees = Math.round(r.price * 0.02);
  const total = r.price + fees;
  const today = new Date();
  const dateStr = today.toLocaleDateString('fr-FR', {day:'2-digit',month:'long',year:'numeric'});
  const code = 'TC-' + Math.random().toString(36).substring(2,8).toUpperCase() + '-' + Math.floor(Math.random()*9000+1000);

  document.getElementById('t-from-name').textContent = r.from;
  document.getElementById('t-from-code').textContent = r.code_from;
  document.getElementById('t-to-name').textContent   = r.to;
  document.getElementById('t-to-code').textContent   = r.code_to;
  document.getElementById('t-duration').textContent  = r.duration;
  document.getElementById('t-passenger').textContent = 'Kofi Amara';
  document.getElementById('t-date').textContent      = dateStr;
  document.getElementById('t-time').textContent      = r.depart;
  document.getElementById('t-price').textContent     = total.toLocaleString('fr-FR') + ' FCFA';
  document.getElementById('t-bus').textContent       = r.bus_type;
  document.getElementById('t-payment').textContent   = selectedPayMethod === 'momo' ? `Mobile Money (${selectedNetwork})` : 'Carte bancaire (Stripe)';
  const sn = selectedSeat < 10 ? '0'+selectedSeat : selectedSeat;
  document.getElementById('t-seat').textContent      = sn;
  document.getElementById('barcode-num').textContent = code;

  generateBarcode(code);
  launchConfetti();
  window.scrollTo({top:0, behavior:'smooth'});
}

function generateBarcode(code) {
  const svg = document.getElementById('barcode-svg');
  const seed = code.split('').reduce((a,c) => a + c.charCodeAt(0), 0);
  let bars = '';
  let x = 5; const total = 130; const h = 40; const y = 5;
  const rng = (s) => { let x = Math.sin(s)*10000; return x - Math.floor(x); };
  let i = 0;
  while (x < total) {
    const w = Math.max(1, Math.floor(rng(seed + i)*3) + 1);
    const color = rng(seed + i + 100) > 0.5 ? '#1A2332' : 'none';
    if (color !== 'none') bars += `<rect x="${x}" y="${y}" width="${w}" height="${h}" fill="${color}"/>`;
    x += w + Math.floor(rng(seed + i + 200)*2) + 1;
    i++;
  }
  svg.innerHTML = bars;
}

function launchConfetti() {
  const c = document.getElementById('confetti');
  c.classList.add('active');
  c.innerHTML = '';
  const colors = ['#0F4C81','#FF6B35','#27AE60','#F5A623','#1565C0','#E53935'];
  for (let i = 0; i < 80; i++) {
    const p = document.createElement('div');
    p.className = 'confetti-piece';
    p.style.cssText = `
      left:${Math.random()*100}vw;
      background:${colors[Math.floor(Math.random()*colors.length)]};
      width:${6+Math.random()*8}px;
      height:${6+Math.random()*8}px;
      border-radius:${Math.random()>0.5?'50%':'2px'};
      animation-duration:${1.5+Math.random()*2.5}s;
      animation-delay:${Math.random()*0.8}s;
    `;
    c.appendChild(p);
  }
  setTimeout(() => { c.classList.remove('active'); c.innerHTML = ''; }, 4000);
}

function shareTicket() {
  if (navigator.share) {
    navigator.share({ title: 'Mon billet TransConnect', text: 'J\'ai réservé mon trajet avec TransConnect !' });
  } else {
    alert('Lien copié dans le presse-papier !');
  }
}

function resetAll() {
  selectedRoute = null; selectedSeat = null; selectedPayMethod = null;
  document.getElementById('success-screen').classList.remove('active');
  document.getElementById('main-content').style.display = 'block';
  document.getElementById('progress-bar').style.display = 'block';
  document.querySelectorAll('.route-card').forEach(c => c.classList.remove('selected'));
  document.getElementById('btn-step1-next').disabled = true;
  document.getElementById('btn-pay').disabled = true;
  document.getElementById('pay-momo').classList.remove('selected');
  document.getElementById('pay-card').classList.remove('selected');
  document.getElementById('form-momo').classList.remove('visible');
  document.getElementById('form-card').classList.remove('visible');
  setStep(1);
}

/* ================================================
   INIT
================================================ */
renderRoutes();
</script>
</body>
</html>