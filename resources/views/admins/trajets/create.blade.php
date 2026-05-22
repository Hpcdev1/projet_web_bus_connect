@extends('admins.app')

@section('content')
<style>
*, *::before, *::after { box-sizing: border-box; }

.create-page { padding: 24px 20px; max-width: 860px; margin: 0 auto; }
@media(min-width:640px)  { .create-page { padding: 28px 28px; } }
@media(min-width:1024px) { .create-page { padding: 32px 36px; } }

/* ── BREADCRUMB ── */
.breadcrumb {
    display: flex; align-items: center; gap: 6px;
    font-size: .78rem; color: #94a3b8; margin-bottom: 24px; flex-wrap: wrap;
}
.breadcrumb a { color: #64748b; text-decoration: none; transition: color .15s; }
.breadcrumb a:hover { color: #3b82f6; }
.breadcrumb .sep { color: #cbd5e1; }
.breadcrumb .current { color: #0f172a; font-weight: 600; }

/* ── HEADER ── */
.form-header { margin-bottom: 28px; }
.form-title { font-size: 1.5rem; font-weight: 800; color: #0f172a; line-height: 1.1; }
.form-subtitle { font-size: .82rem; color: #94a3b8; margin-top: 4px; }

/* ── CARD ── */
.form-card {
    background: #fff;
    border: 1px solid #f1f5f9;
    border-radius: 18px;
    box-shadow: 0 4px 20px rgba(0,0,0,.06);
    overflow: hidden;
    margin-bottom: 20px;
}
.form-card-header {
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; gap: 10px;
    background: #fafbff;
}
.form-card-icon {
    width: 36px; height: 36px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; flex-shrink: 0;
}
.form-card-title { font-size: .9rem; font-weight: 700; color: #1e293b; }
.form-card-body { padding: 24px; }

/* ── FORM GRID ── */
.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
}
@media(min-width:560px) { .form-grid-2 { grid-template-columns: 1fr 1fr; } }

.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group.full { grid-column: 1 / -1; }

.form-label {
    font-size: .78rem; font-weight: 700; color: #374151;
    display: flex; align-items: center; gap: 5px;
}
.form-label .required { color: #ef4444; font-size: .85rem; }

.form-control {
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: .85rem; color: #1e293b;
    outline: none; background: #f8fafc;
    transition: all .2s;
    width: 100%;
}
.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,.1);
    background: #fff;
}
.form-control::placeholder { color: #9ca3af; }

/* Select arrow */
select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%239ca3af' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 34px;
}

.form-hint { font-size: .72rem; color: #94a3b8; }
.form-error { font-size: .72rem; color: #ef4444; display: flex; align-items: center; gap: 4px; }

/* ── STATUS SELECTOR ── */
.status-options { display: flex; gap: 10px; flex-wrap: wrap; }
.status-option { flex: 1; min-width: 100px; }
.status-option input[type="radio"] { display: none; }
.status-option label {
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    padding: 12px 8px; border-radius: 10px;
    border: 2px solid #e2e8f0; background: #f8fafc;
    cursor: pointer; transition: all .18s; font-size: .75rem; font-weight: 600;
    text-align: center;
}
.status-option label i { font-size: 1.1rem; }
.status-option input:checked + label {
    border-color: currentColor;
    box-shadow: 0 0 0 3px rgba(59,130,246,.1);
}
.status-option.opt-actif   input:checked + label { border-color: #16a34a; background: #f0fdf4; color: #15803d; }
.status-option.opt-complet input:checked + label { border-color: #d97706; background: #fffbeb; color: #b45309; }
.status-option.opt-termine input:checked + label { border-color: #4338ca; background: #eef2ff; color: #3730a3; }
.status-option.opt-annule  input:checked + label { border-color: #b91c1c; background: #fef2f2; color: #991b1b; }

/* ── ACTIONS ── */
.form-actions {
    display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap;
    padding-top: 4px;
}
.btn-cancel {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 20px; border-radius: 10px;
    background: #f1f5f9; color: #475569;
    font-size: .84rem; font-weight: 600; text-decoration: none;
    border: none; cursor: pointer; transition: all .18s;
}
.btn-cancel:hover { background: #e2e8f0; }
.btn-submit {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 24px; border-radius: 10px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #fff; font-size: .84rem; font-weight: 700;
    border: none; cursor: pointer;
    box-shadow: 0 4px 14px rgba(59,130,246,.35);
    transition: all .2s;
}
.btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(59,130,246,.45); }

/* Alert errors */
.alert-errors {
    background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px;
    padding: 14px 18px; margin-bottom: 20px;
}
.alert-errors ul { margin: 6px 0 0; padding-left: 18px; }
.alert-errors li { font-size: .8rem; color: #b91c1c; margin-bottom: 3px; }
</style>

<div class="create-page">

    {{-- ── BREADCRUMB ── --}}
    <div class="breadcrumb">
        <i class="fas fa-home" style="font-size:.72rem;"></i>
        <a href="{{ route('admins.destinations.index') }}">Dashboard</a>
        <span class="sep">/</span>
        <a href="{{ route('admins.trajets.index') }}">Trajets</a>
        <span class="sep">/</span>
        <span class="current">Nouveau trajet</span>
    </div>

    {{-- ── HEADER ── --}}
    <div class="form-header">
        <h1 class="form-title">Créer un trajet</h1>
        <p class="form-subtitle">Renseignez les informations du trajet pour l'ajouter au planning</p>
    </div>

    {{-- ── ERRORS ── --}}
    @if($errors->any())
    <div class="alert-errors">
        <div style="display:flex;align-items:center;gap:8px;font-weight:700;font-size:.84rem;color:#b91c1c;">
            <i class="fas fa-exclamation-circle"></i> Des erreurs sont survenues
        </div>
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admins.trajets.store') }}" method="POST">
        @csrf
        {{-- Message d'erreur et de succès --}}
        @if(session('success'))
            <div class="alert-success">
                <div style="display:flex;align-items:center;gap:8px;font-weight:700;font-size:.84rem;color:#15803d;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="alert-errors">
                <div style="display:flex;align-items:center;gap:8px;font-weight:700;font-size:.84rem;color:#b91c1c;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            </div>
        @endif
        {{-- ── ITINÉRAIRE ── --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background:#eff6ff;">
                    <i class="fas fa-map-signs" style="color:#3b82f6;"></i>
                </div>
                <div>
                    <div class="form-card-title">Itinéraire</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-grid-2">

                    <div class="form-group full">
                        <label class="form-label">
                            <i class="fas fa-route" style="color:#3b82f6;"></i>
                            Destination <span class="required">*</span>
                        </label>
                        <select name="destination_id" class="form-control" required>
                            <option value="">— Sélectionner une destination —</option>
                            @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ old('destination_id') == $dest->id ? 'selected' : '' }}>
                                {{ $dest->ville_depart }} → {{ $dest->ville_arrivee }}
                                @if($dest->prix) · {{ number_format($dest->prix, 0, ',', ' ') }} FCFA @endif
                            </option>
                            @endforeach
                        </select>
                        @error('destination_id')
                        <span class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ── HORAIRES ── --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background:#f0fdf4;">
                    <i class="fas fa-calendar-alt" style="color:#16a34a;"></i>
                </div>
                <div>
                    <div class="form-card-title">Horaires</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-grid-2">

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar" style="color:#16a34a;"></i>
                            Date de départ <span class="required">*</span>
                        </label>
                        <input
                            type="date"
                            name="date_depart"
                            class="form-control"
                            value="{{ old('date_depart') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                        @error('date_depart')
                        <span class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-clock" style="color:#16a34a;"></i>
                            Heure de départ <span class="required">*</span>
                        </label>
                        <input
                            type="time"
                            name="heure_depart"
                            class="form-control"
                            value="{{ old('heure_depart') }}"
                            required
                        >
                        @error('heure_depart')
                        <span class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ── BUS ── --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon" style="background:#fef3c7;">
                    <i class="fas fa-bus" style="color:#d97706;"></i>
                </div>
                <div>
                    <div class="form-card-title">Véhicule</div>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-grid-2">

                    <div class="form-group full">
                        <label class="form-label">
                            <i class="fas fa-bus" style="color:#d97706;"></i>
                            Bus assigné <span class="required">*</span>
                        </label>
                        <select name="bus_id" class="form-control" required>
                            <option value="">— Sélectionner un bus —</option>
                            @foreach($buses as $bus)
                            <option value="{{ $bus->id }}" {{ old('bus_id') == $bus->id ? 'selected' : '' }}>
                                {{ $bus->matricule }} — {{ $bus->marque ?? '' }}
                                @if($bus->places) ({{ $bus->places }} places) @endif
                            </option>
                            @endforeach
                        </select>
                        @error('bus_id')
                        <span class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
        </div>


        {{-- ── ACTIONS ── --}}
        <div class="form-actions">
            <a href="{{ route('admins.trajets.index') }}" class="btn-cancel">
                <i class="fas fa-arrow-left"></i> Annuler
            </a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Enregistrer le trajet
            </button>
        </div>

    </form>
</div>
@endsection