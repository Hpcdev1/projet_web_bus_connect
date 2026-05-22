@extends('users.app')

@section('title', 'Réserver un trajet - BusConnect')

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     ASSETS & CONFIG
═══════════════════════════════════════════════════════════ --}}
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: { 'display': ['Montserrat','sans-serif'], 'body': ['Poppins','sans-serif'] },
      colors: {
        primary: { DEFAULT:'#3b82f6', dark:'#1d4ed8', light:'#eff6ff' },
        secondary:'#10b981', accent:'#f59e0b',
      },
      keyframes: {
        fadeIn:  { from:{opacity:'0',transform:'translateY(10px)'}, to:{opacity:'1',transform:'translateY(0)'} },
        slideIn: { from:{opacity:'0',transform:'translateY(18px)'}, to:{opacity:'1',transform:'translateY(0)'} },
        popIn:   { from:{transform:'scale(0)',opacity:'0'}, to:{transform:'scale(1)',opacity:'1'} },
        fall:    { to:{transform:'translateY(110vh) rotate(720deg)',opacity:'0'} },
        dropIn:  { from:{opacity:'0',transform:'translateY(-6px)'}, to:{opacity:'1',transform:'translateY(0)'} },
      },
      animation: {
        'fade-in':'fadeIn .4s ease',
        'slide-in':'slideIn .35s ease',
        'pop-in':'popIn .6s cubic-bezier(0.34,1.56,0.64,1) .2s both',
      }
    }
  }
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<style>
  h1,h2,h3,h4,h5 { font-family:'Montserrat',sans-serif; font-weight:800; }

  /* ── Step connector ── */
  .step-connector { height:2px; background:#e2e8f0; flex:1; transition:background .4s; }
  .step-connector.done { background:#3b82f6; }

  /* ── Route card ── */
  .route-card { border:2px solid #e2e8f0; transition:all .25s cubic-bezier(.4,0,.2,1); }
  .route-card:hover:not(.is-full) { border-color:#93c5fd; transform:translateY(-2px); box-shadow:0 8px 28px rgba(0,0,0,.09); }
  .route-card.selected { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.15); }
  .route-card::before { content:''; position:absolute; top:0; left:0; width:3px; height:100%; background:transparent; border-radius:4px 0 0 4px; transition:background .25s; }
  .route-card:hover:not(.is-full)::before, .route-card.selected::before { background:#3b82f6; }

  /* ── Pay card ── */
  .pay-card { border:2px solid #e2e8f0; transition:all .25s; }
  .pay-card:hover { border-color:#93c5fd; transform:translateY(-2px); box-shadow:0 8px 28px rgba(0,0,0,.09); }
  .pay-card.selected { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }

  /* ── Panel ── */
  .step-panel { display:none; }
  .step-panel.active { display:block; animation:slideIn .4s ease; }

  /* ── Form input focus ── */
  .form-input { transition:border-color .2s, box-shadow .2s; }
  .form-input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }

  /* ── Network tabs ── */
  .net-tab { border:1.5px solid #e2e8f0; transition:all .2s; cursor:pointer; }
  .net-tab.active { background:#3b82f6; color:#fff; border-color:#3b82f6; }
  .net-tab:not(.active):hover { border-color:#93c5fd; }

  /* ── Btn loading ── */
  @keyframes spin { to { transform:rotate(360deg); } }
  .btn-spinner { animation:spin .7s linear infinite; }
  .btn-loading .spinner-hide { display:none !important; }
  .spinner-show { display:none; }
  .btn-loading .spinner-show { display:flex !important; }

  /* ── Success ── */
  #success-view { display:none; }
  #success-view.active { display:block; animation:fadeIn .5s ease; }

  /* ── Ticket ── */
  .ticket-wrapper { filter:drop-shadow(0 20px 60px rgba(15,76,129,.22)); }
  .tear-line { position:relative; height:0; border-top:2px dashed #e2e8f0; margin:0 -1px; }
  .tear-circle { width:28px; height:28px; background:#f0f4f8; border-radius:50%; position:absolute; top:50%; transform:translateY(-50%); border:1.5px solid #e2e8f0; }

  /* ── QR canvas ── */
  #qr-canvas canvas, #qr-canvas img { display:block !important; }

  /* ── Confetti ── */
  .confetti-piece { position:absolute; top:-10px; border-radius:2px; animation:fall linear forwards; }
  @keyframes fall { to { transform:translateY(110vh) rotate(720deg); opacity:0; } }

  /* ── Toast ── */
  .toast { transform:translateX(120%); opacity:0; transition:all .3s cubic-bezier(.4,0,.2,1); }
  .toast.show { transform:translateX(0); opacity:1; }

  /* ── Dash card hover ── */
  .dash-card { transition:transform .2s, box-shadow .2s; }
  .dash-card:hover { transform:translateY(-3px); box-shadow:0 8px 28px rgba(0,0,0,.09); }

  @keyframes fadeIn  { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
  @keyframes slideIn { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
</style>

{{-- Confetti --}}
<div id="confetti" class="fixed inset-0 pointer-events-none z-[9999] overflow-hidden hidden"></div>

{{-- ══════════════════════════════════
     STEP PROGRESS BAR
══════════════════════════════════ --}}
<div id="progress-bar" class="bg-white rounded-2xl border border-[#f1f5f9] shadow-[0_2px_12px_rgba(0,0,0,0.05)] p-5 mb-6">
  <div class="flex items-center max-w-2xl mx-auto">

    <div class="flex flex-col items-center gap-1.5" id="si-1">
      <div id="sc-1" class="w-9 h-9 rounded-full flex items-center justify-center text-[.8rem] font-bold border-2 z-10 transition-all"
           style="background:#3b82f6;border-color:#3b82f6;color:#fff;box-shadow:0 0 0 4px rgba(59,130,246,.15)">1</div>
      <span class="text-[.72rem] font-semibold text-blue-500 hidden sm:block">Trajet</span>
    </div>

    <div class="step-connector flex-1 mx-2" id="con-1"></div>

    <div class="flex flex-col items-center gap-1.5" id="si-2">
      <div id="sc-2" class="w-9 h-9 rounded-full flex items-center justify-center text-[.8rem] font-bold border-2 z-10 transition-all bg-[#f1f5f9] border-[#e2e8f0] text-[#94a3b8]">2</div>
      <span class="text-[.72rem] font-semibold text-[#94a3b8] hidden sm:block" id="sl-2">Passager</span>
    </div>

    <div class="step-connector flex-1 mx-2" id="con-2"></div>

    <div class="flex flex-col items-center gap-1.5" id="si-3">
      <div id="sc-3" class="w-9 h-9 rounded-full flex items-center justify-center text-[.8rem] font-bold border-2 z-10 transition-all bg-[#f1f5f9] border-[#e2e8f0] text-[#94a3b8]">3</div>
      <span class="text-[.72rem] font-semibold text-[#94a3b8] hidden sm:block" id="sl-3">Paiement</span>
    </div>

    <div class="step-connector flex-1 mx-2" id="con-3"></div>

    <div class="flex flex-col items-center gap-1.5" id="si-4">
      <div id="sc-4" class="w-9 h-9 rounded-full flex items-center justify-center text-[.75rem] font-bold border-2 z-10 transition-all bg-[#f1f5f9] border-[#e2e8f0] text-[#94a3b8]">
        <i class="fas fa-check"></i>
      </div>
      <span class="text-[.72rem] font-semibold text-[#94a3b8] hidden sm:block" id="sl-4">Billet</span>
    </div>

  </div>
</div>

{{-- ══════════════════════════════════
     STEP 1 — CHOISIR TRAJET
══════════════════════════════════ --}}
<div class="step-panel active" id="step-1">
  <h2 class="font-display text-[1.45rem] text-[#1e293b] mb-1">Choisissez votre trajet</h2>
  <p class="text-[.875rem] text-[#64748b] mb-6">Sélectionnez la destination parmi les trajets disponibles</p>

  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6" id="routes-grid">
    @forelse($trajets as $trajet)
      @php
        $avail     = $trajet['available_seats'];
        $pct       = $trajet['total_seats'] > 0 ? min(100, ($trajet['taken_seats'] / $trajet['total_seats']) * 100) : 0;
        $isFull    = $trajet['is_full'];
        $isLow     = !$isFull && $avail <= 5;
        $badgeCls  = $isFull ? 'bg-red-100 text-red-700' : ($isLow ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700');
        $badgeTxt  = $isFull ? 'Complet' : ($isLow ? $avail.' place'.($avail>1?'s':'').' restante'.($avail>1?'s':'') : $avail.' places dispo');
        $fillCls   = $pct >= 100 ? 'bg-red-400' : ($pct >= 80 ? 'bg-amber-400' : 'bg-emerald-500');
      @endphp

      <div class="route-card relative bg-white rounded-2xl p-5 {{ $isFull ? 'is-full opacity-60 cursor-not-allowed' : 'cursor-pointer' }}"
           data-id="{{ $trajet['id'] }}"
           data-from="{{ $trajet['from'] }}"
           data-to="{{ $trajet['to'] }}"
           data-cf="{{ $trajet['code_from'] }}"
           data-ct="{{ $trajet['code_to'] }}"
           data-dep="{{ $trajet['heure_depart'] }}"
           data-dur="{{ $trajet['duration'] }}"
           data-prix="{{ $trajet['prix'] }}"
           data-bus="{{ $trajet['bus_type'] }}"
           data-days="{{ $trajet['days'] }}"
           data-total="{{ $trajet['total_seats'] }}"
           data-taken="{{ $trajet['taken_seats'] }}"
           data-next="{{ $trajet['next_seat'] }}"
           data-full="{{ $isFull ? '1' : '0' }}"
           {{ !$isFull ? 'onclick=pickRoute(this)' : '' }}>

        <span class="absolute top-3 right-3 text-[.67rem] font-bold uppercase px-2.5 py-1 rounded-full {{ $badgeCls }}">
          {{ $badgeTxt }}
        </span>

        <div class="flex items-center gap-2 mb-3">
          <span class="font-display font-black text-[1.05rem] text-[#1e293b]">{{ $trajet['from'] }}</span>
          <div class="flex-1 flex items-center gap-1 text-blue-400 text-[.75rem]">
            <div class="flex-1 border-t-2 border-dashed border-current"></div>
            <i class="fas fa-bus"></i>
            <div class="flex-1 border-t-2 border-dashed border-current"></div>
          </div>
          <span class="font-display font-black text-[1.05rem] text-[#1e293b]">{{ $trajet['to'] }}</span>
        </div>

        <div class="flex gap-4 text-[.78rem] text-[#64748b] mb-1">
          <span><i class="fas fa-clock mr-1"></i>{{ $trajet['heure_depart'] }}</span>
          <span><i class="fas fa-hourglass-half mr-1"></i>{{ $trajet['duration'] }}</span>
        </div>

        <div class="text-[.72rem] text-[#94a3b8] mb-3">
          <i class="fas fa-calendar-alt mr-1"></i>{{ $trajet['days'] }}
        </div>

        <div class="font-display font-black text-[1.2rem] text-blue-600 mb-2">
          {{ number_format($trajet['prix'], 0, ',', ' ') }}
          <span class="text-[.75rem] font-body font-normal text-[#94a3b8]">FCFA / pers.</span>
        </div>

        <div>
          <div class="h-[4px] bg-[#f1f5f9] rounded-full overflow-hidden">
            <div class="{{ $fillCls }} h-full rounded-full" style="width:{{ $pct }}%"></div>
          </div>
          <div class="text-[.68rem] text-[#94a3b8] mt-1">
            {{ $trajet['taken_seats'] }}/{{ $trajet['total_seats'] }} sièges occupés
          </div>
        </div>

      </div>
    @empty
      <div class="col-span-3 text-center py-16 text-[#94a3b8]">
        <i class="fas fa-bus-slash text-4xl mb-3 block opacity-30"></i>
        <p class="font-semibold">Aucun trajet disponible pour le moment.</p>
      </div>
    @endforelse
  </div>

  <div class="flex justify-end">
    <button id="btn-s1" onclick="goToStep2()" disabled
            class="flex items-center gap-2 px-7 py-3.5 rounded-xl text-[.9rem] font-bold text-white transition-all disabled:opacity-50 disabled:cursor-not-allowed"
            style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);box-shadow:0 4px 16px rgba(59,130,246,.3)">
      Continuer <i class="fas fa-arrow-right"></i>
    </button>
  </div>
</div>

{{-- ══════════════════════════════════
     STEP 2 — PASSAGER + SIÈGE
══════════════════════════════════ --}}
<div class="step-panel" id="step-2">
  <h2 class="font-display text-[1.45rem] text-[#1e293b] mb-1">Informations passager</h2>
  <p class="text-[.875rem] text-[#64748b] mb-6">Vos coordonnées et attribution automatique de siège</p>

  {{-- User info (depuis auth) --}}
  <div class="bg-white rounded-2xl border border-[#f1f5f9] shadow-[0_2px_12px_rgba(0,0,0,0.05)] p-6 mb-4 dash-card">
    <div class="flex items-center gap-2 text-blue-500 font-bold text-[.9rem] mb-4">
      <i class="fas fa-user-circle"></i> Informations du compte
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="flex flex-col gap-1.5">
        <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Prénom</label>
        <input class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] opacity-60 cursor-not-allowed"
               value="{{ auth()->user()->first_name ?? 'N/A' }}" readonly>
      </div>
      <div class="flex flex-col gap-1.5">
        <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Nom</label>
        <input class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] opacity-60 cursor-not-allowed"
               value="{{ auth()->user()->last_name ?? '' }}" readonly>
      </div>
      <div class="flex flex-col gap-1.5">
        <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Téléphone</label>
        <input class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] opacity-60 cursor-not-allowed"
               value="{{ auth()->user()->phone ?? 'N/A' }}" readonly>
      </div>
      <div class="flex flex-col gap-1.5">
        <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Email</label>
        <input class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] opacity-60 cursor-not-allowed"
               value="{{ auth()->user()->email }}" readonly>
      </div>
    </div>
    <p class="text-[.75rem] text-[#94a3b8] mt-3">
      <i class="fas fa-lock" style="font-size:.65rem"></i>
      &nbsp;Informations récupérées depuis votre compte connecté.
    </p>
  </div>

  {{-- Seat section (injecté par JS) --}}
  <div id="seat-section" class="mb-4"></div>

  <div class="flex gap-3 justify-end flex-wrap">
    <button onclick="goToStep1()"
            class="flex items-center gap-2 px-6 py-3.5 rounded-xl text-[.9rem] font-bold border-[1.5px] border-[#e2e8f0] bg-transparent text-[#64748b] hover:border-blue-300 hover:text-blue-500 transition-all">
      <i class="fas fa-arrow-left"></i> Retour
    </button>
    <button id="btn-s2" onclick="goToStep3()"
            class="flex items-center gap-2 px-7 py-3.5 rounded-xl text-[.9rem] font-bold text-white transition-all"
            style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);box-shadow:0 4px 16px rgba(59,130,246,.3)">
      Continuer <i class="fas fa-arrow-right"></i>
    </button>
  </div>
</div>

{{-- ══════════════════════════════════
     STEP 3 — PAIEMENT
══════════════════════════════════ --}}
<div class="step-panel" id="step-3">
  <h2 class="font-display text-[1.45rem] text-[#1e293b] mb-1">Mode de paiement</h2>
  <p class="text-[.875rem] text-[#64748b] mb-6">Choisissez votre méthode de paiement préférée</p>

  {{-- Résumé commande --}}
  <div id="pay-summary" class="bg-gradient-to-r from-blue-50 to-sky-50 border border-blue-100 rounded-2xl p-5 mb-5"></div>

  {{-- Méthodes --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
    <div id="pm-momo" onclick="selectPay('momo')"
         class="pay-card bg-white rounded-2xl p-5 cursor-pointer flex flex-col items-center gap-3 text-center">
      <div class="w-14 h-14 rounded-[14px] flex items-center justify-center text-[1.6rem] text-white"
           style="background:linear-gradient(135deg,#f9a825,#fb8c00)">
        <i class="fas fa-mobile-alt"></i>
      </div>
      <div>
        <h4 class="font-display font-black text-[.95rem] text-[#1e293b]">Mobile Money</h4>
        <p class="text-[.78rem] text-[#64748b] mt-1">MTN · Moov · Orange</p>
      </div>
      <span class="text-[.65rem] font-bold uppercase tracking-wide px-3 py-1 rounded-full bg-green-100 text-green-700">Recommandé</span>
    </div>

    <div id="pm-card" onclick="selectPay('card')"
         class="pay-card bg-white rounded-2xl p-5 cursor-pointer flex flex-col items-center gap-3 text-center">
      <div class="w-14 h-14 rounded-[14px] flex items-center justify-center text-[1.6rem] text-white"
           style="background:linear-gradient(135deg,#1565c0,#0d47a1)">
        <i class="fab fa-stripe-s"></i>
      </div>
      <div>
        <h4 class="font-display font-black text-[.95rem] text-[#1e293b]">Carte bancaire</h4>
        <p class="text-[.78rem] text-[#64748b] mt-1">Visa · Mastercard · Amex</p>
      </div>
      <div class="flex gap-1.5">
        <span class="text-[.6rem] font-bold px-2 py-0.5 rounded bg-[#f1f5f9] text-[#1a1f71]">VISA</span>
        <span class="text-[.6rem] font-bold px-2 py-0.5 rounded bg-[#f1f5f9] text-[#eb001b]">MC</span>
        <span class="text-[.6rem] font-bold px-2 py-0.5 rounded bg-blue-600 text-white">AMEX</span>
      </div>
    </div>
  </div>

  {{-- Formulaire Mobile Money --}}
  <div id="form-momo" class="hidden bg-white rounded-2xl border border-[#f1f5f9] shadow-[0_2px_12px_rgba(0,0,0,0.05)] p-6 mb-5 dash-card">
    <div class="flex items-center gap-2 text-amber-500 font-bold text-[.9rem] mb-4">
      <i class="fas fa-mobile-alt"></i> Paiement Mobile Money
    </div>
    <div class="flex gap-2 flex-wrap mb-4">
      <div class="net-tab px-4 py-2 rounded-lg text-[.82rem] font-semibold active bg-blue-500 text-white" onclick="selNet(this,'MTN')">MTN Money</div>
      <div class="net-tab px-4 py-2 rounded-lg text-[.82rem] font-semibold bg-[#f8fafc] text-[#64748b]" onclick="selNet(this,'Moov')">Moov Money</div>
      <div class="net-tab px-4 py-2 rounded-lg text-[.82rem] font-semibold bg-[#f8fafc] text-[#64748b]" onclick="selNet(this,'Orange')">Orange Money</div>
    </div>
    <div class="flex flex-col gap-1.5">
      <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Numéro de téléphone</label>
      <input id="momo-num" class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] w-full"
             placeholder="+229 XX XX XX XX">
    </div>
    <p class="text-[.75rem] text-[#64748b] mt-3">
      <i class="fas fa-info-circle text-blue-400"></i>
      &nbsp;Une demande de confirmation sera envoyée sur votre téléphone.
    </p>
  </div>

  {{-- Formulaire Carte Stripe --}}
  <div id="form-card" class="hidden bg-white rounded-2xl border border-[#f1f5f9] shadow-[0_2px_12px_rgba(0,0,0,0.05)] p-6 mb-5 dash-card">
    <div class="flex items-center gap-2 text-blue-600 font-bold text-[.9rem] mb-4">
      <i class="fas fa-credit-card"></i> Paiement via Stripe
    </div>
    <div class="grid grid-cols-1 gap-4">
      <div class="flex flex-col gap-1.5">
        <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Titulaire</label>
        <input class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] w-full"
               placeholder="NOM Prénom">
      </div>
      <div class="flex flex-col gap-1.5 relative">
        <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Numéro de carte</label>
        <input id="card-num" class="form-input px-3.5 py-3 pr-12 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] w-full"
               placeholder="1234  5678  9012  3456" maxlength="19" oninput="fmtCard(this)">
        <span id="card-ico" class="absolute right-3.5 top-[38px] text-[1.2rem]">💳</span>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
          <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">Expiration</label>
          <input class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] w-full"
                 placeholder="MM / AA" maxlength="7" oninput="fmtExpiry(this)">
        </div>
        <div class="flex flex-col gap-1.5">
          <label class="text-[.75rem] font-bold uppercase tracking-wide text-[#94a3b8]">CVV</label>
          <input class="form-input px-3.5 py-3 border-[1.5px] border-[#e2e8f0] rounded-xl text-[.9rem] bg-[#f8fafc] text-[#374151] w-full"
                 placeholder="•••" maxlength="4" type="password">
        </div>
      </div>
    </div>
    <p class="text-[.75rem] text-[#64748b] mt-3">
      <i class="fas fa-lock text-blue-400"></i>
      &nbsp;Paiement sécurisé SSL 256-bit. Vos données ne sont jamais stockées.
    </p>
  </div>

  <div class="flex gap-3 justify-end flex-wrap">
    <button onclick="goToStep2()"
            class="flex items-center gap-2 px-6 py-3.5 rounded-xl text-[.9rem] font-bold border-[1.5px] border-[#e2e8f0] bg-transparent text-[#64748b] hover:border-blue-300 hover:text-blue-500 transition-all">
      <i class="fas fa-arrow-left"></i> Retour
    </button>
    <button id="btn-pay" onclick="processPay(this)" disabled
            class="flex items-center gap-2 px-7 py-3.5 rounded-xl text-[.95rem] font-bold text-white transition-all disabled:opacity-50 disabled:cursor-not-allowed"
            style="background:linear-gradient(135deg,#f59e0b,#d97706);box-shadow:0 4px 16px rgba(245,158,11,.35)">
      <span class="spinner-show items-center gap-2">
        <div class="w-4 h-4 border-2 border-white/40 border-t-white rounded-full btn-spinner"></div>
        <span class="text-[.9rem]">Traitement…</span>
      </span>
      <span class="spinner-hide flex items-center gap-2">
        <i class="fas fa-lock"></i> Payer maintenant
      </span>
    </button>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════
     SUCCESS + TICKET
══════════════════════════════════════════════════════ --}}
<div id="success-view" class="-mx-5 -mb-6 sm:-mx-7 lg:-mx-9 px-5 py-6 sm:px-7 lg:px-9">

  {{-- Hero --}}
  <div class="relative rounded-2xl overflow-hidden p-8 text-center text-white mb-7"
       style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%)">
    <div class="absolute inset-0"
         style="background:radial-gradient(circle at 70% 30%,rgba(59,130,246,.2) 0%,transparent 65%)"></div>
    <div class="relative z-10">
      <div class="w-20 h-20 bg-emerald-500 rounded-full flex items-center justify-center text-[2.2rem] mx-auto mb-5"
           style="box-shadow:0 0 0 12px rgba(16,185,129,.2);animation:popIn .6s cubic-bezier(0.34,1.56,0.64,1) .2s both">
        <i class="fas fa-check"></i>
      </div>
      <h2 class="font-display text-[1.8rem] font-black mb-2">Réservation confirmée !</h2>
      <p class="text-white/80 text-[.9rem]">Votre billet a été généré avec succès. Bon voyage ! 🚌</p>
    </div>
  </div>

  {{-- ═══ TICKET ═══ --}}
  <div class="ticket-wrapper max-w-[480px] mx-auto mb-8">
    <div class="bg-white rounded-[22px] overflow-hidden" id="the-ticket">

      {{-- Header gradient --}}
      <div class="relative overflow-hidden px-7 py-6"
           style="background:linear-gradient(135deg,#3b82f6 0%,#8b5cf6 100%)">
        <div class="absolute inset-0"
             style="background:url('data:image/svg+xml,%3Csvg width%3D%2260%22 height%3D%2260%22 viewBox%3D%220 0 60 60%22 xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg fill%3D%22none%22 fill-rule%3D%22evenodd%22%3E%3Cg fill%3D%22%23ffffff%22 fill-opacity%3D%220.06%22%3E%3Cpath d%3D%22M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')"></div>

        {{-- Brand --}}
        <div class="relative z-10 flex items-center gap-2 mb-4 opacity-80">
          <i class="fas fa-bus text-white text-[.8rem]"></i>
          <span class="text-white text-[.78rem] font-bold tracking-wide">BusConnect — Billet de voyage</span>
        </div>

        {{-- Route --}}
        <div class="relative z-10 flex items-center gap-3">
          <div>
            <div class="font-display text-white text-[1.55rem] font-black leading-tight" id="t-from">—</div>
            <div class="text-white/60 text-[.65rem] uppercase tracking-[1.5px] font-bold mt-0.5" id="t-from-code">DEP</div>
          </div>
          <div class="flex-1 flex flex-col items-center gap-1 px-2">
            <i class="fas fa-bus text-yellow-300 text-[1.1rem]"></i>
            <div class="w-full border-0 border-t-2 border-dashed border-white/35"></div>
            <div class="text-white/60 text-[.65rem]" id="t-duration">—</div>
          </div>
          <div class="text-right">
            <div class="font-display text-white text-[1.55rem] font-black leading-tight" id="t-to">—</div>
            <div class="text-white/60 text-[.65rem] uppercase tracking-[1.5px] font-bold mt-0.5" id="t-to-code">ARR</div>
          </div>
        </div>
      </div>

      {{-- Tear line --}}
      <div class="tear-line mx-0 relative">
        <div class="tear-circle" style="left:-14px"></div>
        <div class="tear-circle" style="right:-14px"></div>
      </div>

      {{-- Body --}}
      <div class="px-7 py-5">
        <div class="grid grid-cols-2 gap-x-5 gap-y-4 mb-5">
          <div>
            <label class="block text-[.6rem] font-bold uppercase tracking-[.6px] text-[#94a3b8] mb-[3px]">Passager</label>
            <span class="text-[.88rem] font-bold text-[#1e293b]" id="t-passenger">—</span>
          </div>
          <div>
            <label class="block text-[.6rem] font-bold uppercase tracking-[.6px] text-[#94a3b8] mb-[3px]">Date de départ</label>
            <span class="text-[.88rem] font-bold text-[#1e293b]" id="t-date">—</span>
          </div>
          <div>
            <label class="block text-[.6rem] font-bold uppercase tracking-[.6px] text-[#94a3b8] mb-[3px]">Heure</label>
            <span class="text-[.88rem] font-bold text-[#1e293b]" id="t-time">—</span>
          </div>
          <div>
            <label class="block text-[.6rem] font-bold uppercase tracking-[.6px] text-[#94a3b8] mb-[3px]">Prix total</label>
            <span class="font-display text-[1rem] font-black" style="color:#f59e0b" id="t-price">—</span>
          </div>
          <div>
            <label class="block text-[.6rem] font-bold uppercase tracking-[.6px] text-[#94a3b8] mb-[3px]">Type de bus</label>
            <span class="text-[.88rem] font-bold text-[#1e293b]" id="t-bus">—</span>
          </div>
          <div>
            <label class="block text-[.6rem] font-bold uppercase tracking-[.6px] text-[#94a3b8] mb-[3px]">Paiement</label>
            <span class="text-[.88rem] font-bold text-[#1e293b]" id="t-pay-method">—</span>
          </div>
        </div>

        {{-- Siège + QR Code --}}
        <div class="border-t-2 border-dashed border-[#e2e8f0] pt-5 relative">
          <div class="absolute -top-3.5 right-0 bg-emerald-500 text-white text-[.62rem] font-black uppercase tracking-wider px-3 py-1 rounded-full">
            CONFIRMÉ ✓
          </div>

          <div class="flex items-center gap-5">
            {{-- Seat number --}}
            <div class="flex flex-col items-center justify-center border-r-2 border-dashed border-[#e2e8f0] pr-5 min-w-[80px]">
              <div class="font-display text-[3.2rem] font-black leading-none text-blue-600" id="t-seat">—</div>
              <div class="text-[.62rem] font-bold uppercase tracking-wider text-[#94a3b8] mt-1">Siège</div>
            </div>

            {{-- QR Code --}}
            <div id="qr-canvas" class="w-[110px] h-[110px] ...">
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- Actions --}}
  <div class="flex justify-center gap-3 flex-wrap mb-6">
    <a id="btn-voir-billet" href="#"
       class="flex items-center gap-2 px-6 py-3 rounded-xl text-[.875rem] font-bold text-white"
       style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);box-shadow:0 4px 16px rgba(59,130,246,.3)">
      <i class="fas fa-ticket-alt"></i> Voir mon billet
    </a>
    <button onclick="window.print()"
            class="flex items-center gap-2 px-6 py-3 rounded-xl text-[.875rem] font-bold border-[1.5px] border-[#e2e8f0] text-[#64748b] hover:border-blue-300 hover:text-blue-500 transition-all bg-white">
      <i class="fas fa-print"></i> Imprimer
    </button>
  </div>

  <div class="text-center">
    <button onclick="resetAll()"
            class="text-[.875rem] font-semibold text-[#94a3b8] hover:text-blue-500 transition-colors">
      <i class="fas fa-plus"></i> &nbsp;Nouvelle réservation
    </button>
  </div>

</div>

{{-- TOAST container --}}
<div id="toast-container" class="fixed bottom-5 right-5 z-[999] flex flex-col gap-2"></div>

{{-- ══════════════════════════════════════════════════════════
     JAVASCRIPT
══════════════════════════════════════════════════════════ --}}
<script>
// ── Config Laravel ──────────────────────────────────────────
const CSRF_TOKEN  = '{{ csrf_token() }}';
const STORE_URL   = '{{ route("users.reservations.store") }}';
const BILLET_BASE = '{{ url("users/billet") }}';
const USER_NAME   = '{{ auth()->user()->first_name ?? "" }} {{ auth()->user()->last_name ?? "" }}'.trim();

// ── State ───────────────────────────────────────────────────
let selRoute = null, selSeat = null, selPay = null, selNetwork = 'MTN';
let savedReservationId = null;

// ── pickRoute (depuis les data-* Blade) ─────────────────────
function pickRoute(el) {
  if (el.dataset.full === '1') return;

  selRoute = {
    id    : parseInt(el.dataset.id),
    from  : el.dataset.from,
    to    : el.dataset.to,
    cf    : el.dataset.cf,
    ct    : el.dataset.ct,
    dep   : el.dataset.dep,
    dur   : el.dataset.dur,
    prix  : parseFloat(el.dataset.prix),
    bus   : el.dataset.bus,
    days  : el.dataset.days,
    total : parseInt(el.dataset.total),
    taken : parseInt(el.dataset.taken),
    next  : parseInt(el.dataset.next),
  };

  document.querySelectorAll('.route-card').forEach(c => c.classList.remove('selected'));
  el.classList.add('selected');
  document.getElementById('btn-s1').disabled = false;
}

// ── STEPS ───────────────────────────────────────────────────
function setStep(n) {
  document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
  if (n <= 3) document.getElementById('step-' + n).classList.add('active');

  for (let i = 1; i <= 4; i++) {
    const sc = document.getElementById('sc-' + i);
    const sl = document.getElementById('sl-' + i);
    const done = i < n, curr = i === n;

    sc.style.background  = done ? '#10b981' : curr ? '#3b82f6' : '#f1f5f9';
    sc.style.borderColor = done ? '#10b981' : curr ? '#3b82f6' : '#e2e8f0';
    sc.style.color       = (done || curr) ? '#fff' : '#94a3b8';
    sc.style.boxShadow   = curr ? '0 0 0 4px rgba(59,130,246,.15)' : 'none';
    sc.innerHTML         = done ? '<i class="fas fa-check" style="font-size:.7rem"></i>'
                          : (i === 4 ? '<i class="fas fa-check" style="font-size:.7rem"></i>' : i);

    if (sl) {
      sl.className = sl.className.replace(/text-\S+/g, '');
      sl.classList.add(done ? 'text-emerald-500' : curr ? 'text-blue-500' : 'text-[#94a3b8]');
    }

    const con = document.getElementById('con-' + i);
    if (con) con.classList.toggle('done', i < n);
  }

  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function goToStep1() { setStep(1); }

function goToStep2() {
  if (!selRoute) return;
  renderSeat();
  setStep(2);
}

function goToStep3() {
  renderSummary();
  setStep(3);
}

// ── SEAT RENDERING ──────────────────────────────────────────
function renderSeat() {
  const r = selRoute;
  const avail = r.total - r.taken;
  const sec   = document.getElementById('seat-section');

  if (avail <= 0) {
    sec.innerHTML = `
      <div class="flex items-start gap-4 p-5 rounded-2xl mb-4 text-white"
           style="background:linear-gradient(135deg,#c62828,#ef5350);box-shadow:0 8px 24px rgba(198,40,40,.25)">
        <i class="fas fa-ban text-[1.8rem] mt-0.5"></i>
        <div>
          <h4 class="font-display font-black text-[1.05rem] mb-1">Bus complet — Aucune place disponible</h4>
          <p class="text-[.85rem] opacity-90">
            Le bus <strong>${r.from} → ${r.to}</strong> est complet.
            Veuillez patienter ou choisir un autre trajet.
          </p>
        </div>
      </div>`;
    document.getElementById('btn-s2').disabled = true;
    selSeat = null;
    return;
  }

  selSeat = r.next;
  const sn = String(selSeat).padStart(2, '0');

  sec.innerHTML = `
    <div class="flex items-center gap-5 p-5 rounded-2xl mb-4 text-white"
         style="background:linear-gradient(135deg,#3b82f6,#1565c0);box-shadow:0 8px 24px rgba(59,130,246,.25)">
      <div class="w-[80px] h-[80px] rounded-[14px] flex flex-col items-center justify-center shrink-0 border-2"
           style="background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.3)">
        <div class="font-display text-[2rem] font-black leading-none">${sn}</div>
        <div class="text-[.6rem] font-bold uppercase tracking-wider opacity-70 mt-1">Siège</div>
      </div>
      <div>
        <h4 class="font-display font-black text-[1.1rem]">Siège attribué automatiquement</h4>
        <p class="text-[.85rem] opacity-80 mt-1">Prochain numéro disponible dans le bus</p>
        <div class="flex items-center gap-2 mt-2.5 text-[.88rem] font-semibold">
          <i class="fas fa-map-marker-alt text-yellow-300 text-[.8rem]"></i>
          ${r.from}&nbsp;→&nbsp;${r.to}&nbsp;·&nbsp;${r.dep}&nbsp;·&nbsp;${r.bus}
        </div>
      </div>
    </div>`;

  document.getElementById('btn-s2').disabled = false;
}

// ── PAYMENT SUMMARY ─────────────────────────────────────────
function renderSummary() {
  const r    = selRoute;
  const fees = Math.round(r.prix * 0.02);
  const tot  = r.prix + fees;

  document.getElementById('pay-summary').innerHTML = `
    <div class="divide-y divide-blue-100">
      ${row('Trajet',                `${r.from} → ${r.to}`)}
      ${row('Départ',                r.dep)}
      ${row('Siège',                 `N° ${String(selSeat).padStart(2,'0')}`)}
      ${row('Prix du billet',        fmt(r.prix) + ' FCFA')}
      ${row('Frais de service (2%)', fmt(fees)   + ' FCFA')}
      <div class="flex justify-between items-center py-2.5">
        <span class="font-display font-black text-[1rem] text-blue-700">Total à payer</span>
        <span class="font-display font-black text-[1.25rem]" style="color:#f59e0b">${fmt(tot)} FCFA</span>
      </div>
    </div>`;
}

function row(l, v) {
  return `<div class="flex justify-between items-center py-2 text-[.875rem]">
    <span class="text-[#64748b]">${l}</span>
    <span class="font-semibold text-[#1e293b]">${v}</span>
  </div>`;
}

function fmt(n) {
  return n.toLocaleString('fr-FR');
}

// ── PAY METHOD ──────────────────────────────────────────────
function selectPay(m) {
  selPay = m;
  document.getElementById('pm-momo').classList.toggle('selected', m === 'momo');
  document.getElementById('pm-card').classList.toggle('selected', m === 'card');
  document.getElementById('form-momo').classList.toggle('hidden', m !== 'momo');
  document.getElementById('form-card').classList.toggle('hidden', m !== 'card');
  document.getElementById('btn-pay').disabled = false;
}

function selNet(el, name) {
  selNetwork = name;
  document.querySelectorAll('.net-tab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}

function fmtCard(i) {
  let v = i.value.replace(/\D/g,'').substring(0,16);
  i.value = v.replace(/(.{4})/g,'$1  ').trim();
  document.getElementById('card-ico').textContent =
    v.startsWith('4') ? '💙' : /^5[1-5]/.test(v) ? '🔴' : '💳';
}

function fmtExpiry(i) {
  let v = i.value.replace(/\D/g,'');
  if (v.length >= 2) v = v.substring(0,2) + ' / ' + v.substring(2,4);
  i.value = v;
}

// ── PROCESS PAYMENT → AJAX → BACKEND ────────────────────────
async function processPay(btn) {
    if (!selRoute || !selPay) return;

    btn.classList.add('btn-loading');
    btn.disabled = true;

    try {
        let body = {
            trip_id          : selRoute.id,
            methode_paiement : selPay === 'momo' ? 'mobile_money' : 'stripe',
            _token           : CSRF_TOKEN,
        };

        // Ajout des informations Mobile Money
        if (selPay === 'momo') {
            const momoNumber = document.getElementById('momo-num').value.trim();
            
            if (!momoNumber) {
                showToast('Veuillez entrer votre numéro Mobile Money', 'danger');
                btn.classList.remove('btn-loading');
                btn.disabled = false;
                return;
            }

            body.reseau_mobile = selNetwork;
            body.momo_num      = momoNumber;
        }

        const res = await fetch(STORE_URL, {
            method  : 'POST',
            headers : { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json', 
                'X-CSRF-TOKEN': CSRF_TOKEN 
            },
            body    : JSON.stringify(body),
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
            throw new Error(data.message || 'Erreur lors de la réservation.');
        }

        // Si Fedapay retourne une URL de paiement
        if (data.payment_url) {
            window.location.href = data.payment_url;
            return;
        }

        // Sinon (simulation), on affiche directement le billet
        savedReservationId = data.reservation.id;
        document.getElementById('btn-voir-billet').href = BILLET_BASE + '/' + savedReservationId;

        showSuccess(data.reservation);

    } catch (err) {
        btn.classList.remove('btn-loading');
        btn.disabled = false;
        showToast(err.message, 'danger');
    }
}

// ── SHOW SUCCESS + BUILD TICKET ──────────────────────────────
function showSuccess(reservation) {
    // Masquer les steps
    document.querySelectorAll('.step-panel').forEach(p => p.style.display = 'none');
    document.getElementById('progress-bar').style.display = 'none';

    const sv = document.getElementById('success-view');
    sv.classList.add('active');

    const r  = selRoute;
    const sn = String(reservation.seat_number || reservation.seat).padStart(2, '0');

    // === MISE À JOUR SÉCURISÉE DES ÉLÉMENTS ===
    const elements = {
        't-from': r.from,
        't-from-code': r.cf || 'DEP',
        't-to': r.to,
        't-to-code': r.ct || 'ARR',
        't-duration': r.dur,
        't-passenger': USER_NAME,
        't-date': reservation.date,
        't-time': r.dep,
        't-price': reservation.prix_total,
        't-bus': r.bus,
        't-pay-method': reservation.methode_paiement === 'mobile_money' 
                        ? `Mobile Money (${reservation.reseau_mobile || 'MTN'})` 
                        : 'Carte Bancaire (Stripe)',
        't-seat': sn,
        't-code': reservation.numero_billet,
    };

    // Mise à jour sécurisée
    Object.keys(elements).forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.textContent = elements[id];
        } else {
            console.warn(`Élément non trouvé : #${id}`);
        }
    });

    // ── QR Code CHIFFRÉ ──
    const qrEl = document.getElementById('qr-canvas');
    if (qrEl) {
        qrEl.innerHTML = '';

        const qrData = reservation.encrypted_qr_data || 
                      `BUSCONNECT|${reservation.numero_billet}|${r.from}|${r.to}|${r.dep}|SEAT:${sn}|${USER_NAME}`;

        new QRCode(qrEl, {
            text         : qrData,
            width        : 110,
            height       : 110,
            colorDark    : '#0f172a',
            colorLight   : '#ffffff',
            correctLevel : QRCode.CorrectLevel.H,
        });
    } else {
        console.error("QR Canvas non trouvé !");
    }

    launchConfetti();
    showToast('Billet généré avec succès ! Bon voyage 🚌', 'success');
    window.scrollTo({ top: 0, behavior: 'smooth' });
    setStep(4);
}

// ── CONFETTI ────────────────────────────────────────────────
function launchConfetti() {
  const c = document.getElementById('confetti');
  c.classList.remove('hidden');
  c.innerHTML = '';
  const colors = ['#3b82f6','#f59e0b','#10b981','#8b5cf6','#ef4444','#06b6d4'];
  for (let i = 0; i < 90; i++) {
    const p = document.createElement('div');
    p.className = 'confetti-piece';
    const d = 1.5 + Math.random() * 2.5;
    p.style.cssText = `
      left:${Math.random()*100}vw;
      background:${colors[Math.floor(Math.random()*colors.length)]};
      width:${6+Math.random()*8}px;height:${6+Math.random()*8}px;
      border-radius:${Math.random()>.5?'50%':'2px'};
      animation-duration:${d}s;animation-delay:${Math.random()*.8}s`;
    c.appendChild(p);
  }
  setTimeout(() => { c.classList.add('hidden'); c.innerHTML = ''; }, 4500);
}

// ── RESET ───────────────────────────────────────────────────
function resetAll() {
  selRoute = null; selSeat = null; selPay = null; savedReservationId = null;

  document.getElementById('success-view').classList.remove('active');
  document.getElementById('progress-bar').style.display = '';
  document.querySelectorAll('.step-panel').forEach(p => { p.style.display = ''; });

  document.getElementById('btn-s1').disabled = true;
  document.getElementById('btn-pay').disabled = true;
  document.getElementById('btn-pay').classList.remove('btn-loading');
  document.getElementById('pm-momo').classList.remove('selected');
  document.getElementById('pm-card').classList.remove('selected');
  document.getElementById('form-momo').classList.add('hidden');
  document.getElementById('form-card').classList.add('hidden');
  document.querySelectorAll('.route-card').forEach(c => c.classList.remove('selected'));
  document.getElementById('qr-canvas').innerHTML = '';
  document.getElementById('btn-voir-billet').href = '#';

  setStep(1);
}

// ── TOAST ───────────────────────────────────────────────────
function showToast(msg, type = 'info') {
  const clrs = { info:'#3b82f6', success:'#10b981', warning:'#f59e0b', danger:'#ef4444' };
  const icns = { info:'fa-bell', success:'fa-check-circle', warning:'fa-exclamation-triangle', danger:'fa-times-circle' };

  const t = document.createElement('div');
  t.className = 'toast bg-white rounded-[14px] border border-[#e2e8f0] p-3.5 max-w-[340px]';
  t.style.boxShadow = '0 8px 32px rgba(0,0,0,.12)';
  t.innerHTML = `
    <div class="flex items-start gap-3">
      <div class="w-9 h-9 rounded-[10px] flex items-center justify-center shrink-0"
           style="background:${clrs[type]}1a">
        <i class="fas ${icns[type]}" style="color:${clrs[type]};font-size:.9rem"></i>
      </div>
      <div class="flex-1">
        <p class="text-[.82rem] font-bold text-[#1e293b]">Notification</p>
        <p class="text-[.76rem] text-[#64748b] mt-[2px]">${msg}</p>
      </div>
      <button onclick="this.closest('.toast').remove()"
              class="text-[#94a3b8] bg-transparent border-none cursor-pointer p-0.5">
        <i class="fas fa-times text-[.8rem]"></i>
      </button>
    </div>`;

  document.getElementById('toast-container').appendChild(t);
  requestAnimationFrame(() => requestAnimationFrame(() => t.classList.add('show')));
  setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 350); }, 5500);
}

// ── INIT ────────────────────────────────────────────────────
setTimeout(() => showToast('Réservez votre trajet en 3 étapes simples.', 'info'), 1200);
</script>

@endsection