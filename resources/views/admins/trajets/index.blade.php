@extends('admins.app')

@section('content')
<style>
*, *::before, *::after { box-sizing: border-box; }

/* ── PAGE ── */
.trips-page { padding: 24px 20px; max-width: 1400px; margin: 0 auto; }
@media(min-width:640px)  { .trips-page { padding: 28px 28px; } }
@media(min-width:1024px) { .trips-page { padding: 32px 36px; } }

/* ── PAGE HEADER ── */
.page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 28px;
}
.page-title { font-size: 1.6rem; font-weight: 800; color: #0f172a; line-height: 1.1; }
.page-subtitle { font-size: .82rem; color: #94a3b8; margin-top: 3px; }
.btn-add {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #fff; font-size: .84rem; font-weight: 600;
    padding: 10px 18px; border-radius: 10px; text-decoration: none;
    box-shadow: 0 4px 14px rgba(59,130,246,.35);
    transition: all .2s; white-space: nowrap;
}
.btn-add:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(59,130,246,.45); }

/* ── STATS ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}
@media(min-width:640px)  { .stats-grid { grid-template-columns: repeat(4, 1fr); gap: 16px; } }

.stat-card {
    background: #fff;
    border: 1px solid #f1f5f9;
    border-radius: 14px;
    padding: 16px;
    display: flex; align-items: center; gap: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.stat-icon {
    width: 42px; height: 42px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; font-size: .95rem;
}
.stat-label { font-size: .72rem; color: #94a3b8; font-weight: 500; }
.stat-value { font-size: 1.5rem; font-weight: 800; color: #0f172a; line-height: 1.1; }

/* ── FILTERS ── */
.filters-bar {
    background: #fff;
    border: 1px solid #f1f5f9;
    border-radius: 14px;
    padding: 14px 16px;
    display: flex; gap: 10px; flex-wrap: wrap; align-items: center;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.filter-input, .filter-select {
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: .82rem; color: #374151;
    outline: none; background: #f8fafc;
    transition: border-color .2s, box-shadow .2s;
}
.filter-input:focus, .filter-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,.1);
    background: #fff;
}
.filter-input { flex: 1; min-width: 180px; }
.search-wrap { position: relative; flex: 1; min-width: 200px; }
.search-wrap i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: .8rem; pointer-events: none; }
.search-wrap .filter-input { padding-left: 32px; width: 100%; }

/* ── TABLE ── */
.table-wrap {
    background: #fff;
    border: 1px solid #f1f5f9;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
}
.table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
table { width: 100%; border-collapse: collapse; }
thead tr { background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
thead th {
    padding: 12px 16px;
    font-size: .72rem; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: .06em;
    white-space: nowrap; text-align: left;
}
tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background .15s;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #fafbff; }
tbody td { padding: 14px 16px; font-size: .84rem; color: #374151; vertical-align: middle; }

/* Route cell */
.route-cell { display: flex; align-items: center; gap: 8px; }
.route-from, .route-to { font-weight: 600; color: #0f172a; white-space: nowrap; }
.route-arrow {
    display: flex; align-items: center; gap: 3px; color: #94a3b8; font-size: .72rem;
}
.route-line { width: 28px; height: 1.5px; background: #e2e8f0; }

/* Date/time cell */
.datetime-cell .date { font-weight: 600; color: #0f172a; }
.datetime-cell .time { font-size: .75rem; color: #64748b; margin-top: 1px; }

/* Bus badge */
.bus-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: #eff6ff; color: #3b82f6;
    border: 1px solid #bfdbfe;
    border-radius: 7px; padding: 3px 9px; font-size: .75rem; font-weight: 600;
    white-space: nowrap;
}

/* Status badge */
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    border-radius: 999px; padding: 3px 10px; font-size: .72rem; font-weight: 700;
    white-space: nowrap;
}
.s-actif     { background: #dcfce7; color: #15803d; }
.s-complet   { background: #fef3c7; color: #b45309; }
.s-termine   { background: #e0e7ff; color: #4338ca; }
.s-annule    { background: #fee2e2; color: #b91c1c; }

/* Actions */
.action-btn {
    width: 32px; height: 32px; border-radius: 8px;
    display: inline-flex; align-items: center; justify-content: center;
    border: none; cursor: pointer; font-size: .78rem;
    transition: all .15s; text-decoration: none;
}
.btn-edit   { background: #fef3c7; color: #b45309; }
.btn-edit:hover { background: #fde68a; }
.btn-delete { background: #fee2e2; color: #b91c1c; }
.btn-delete:hover { background: #fecaca; }
.btn-view   { background: #eff6ff; color: #3b82f6; }
.btn-view:hover { background: #dbeafe; }

/* Empty state */
.empty-state {
    padding: 60px 20px; text-align: center; color: #94a3b8;
}
.empty-icon { font-size: 2.5rem; margin-bottom: 12px; opacity: .4; }
.empty-text { font-size: .9rem; font-weight: 600; color: #64748b; }
.empty-sub  { font-size: .78rem; margin-top: 4px; }

/* Pagination */
.pagination-wrap {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 20px; border-top: 1px solid #f1f5f9;
    flex-wrap: wrap; gap: 8px;
}
.pagination-info { font-size: .78rem; color: #64748b; }

/* Responsive hide */
@media(max-width:767px) { .hide-md { display: none !important; } }
@media(max-width:1023px) { .hide-lg { display: none !important; } }
</style>

<div class="trips-page">

    {{-- ── PAGE HEADER ── --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Gestion des Trajets</h1>
            <p class="page-subtitle"></p>
        </div>
        <a href="{{ route('admins.trajets.create') }}" class="btn-add">
            <i class="fas fa-plus"></i>
            Nouveau trajet
        </a>
    </div>

    {{-- ── STATS ── --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;">
                <i class="fas fa-route" style="color:#3b82f6;"></i>
            </div>
            <div>
                <div class="stat-label">Total trajets</div>
                <div class="stat-value">{{ $totalTrips }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;">
                <i class="fas fa-check-circle" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="stat-label">Actifs</div>
                <div class="stat-value" style="color:#16a34a;">{{ $trips->where('statut','actif')->count() ?? 0 }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;">
                <i class="fas fa-users" style="color:#d97706;"></i>
            </div>
            <div>
                <div class="stat-label">Complets</div>
                <div class="stat-value" style="color:#d97706;">{{ $trips->where('statut','complet')->count() ?? 0 }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#e0e7ff;">
                <i class="fas fa-flag-checkered" style="color:#4338ca;"></i>
            </div>
            <div>
                <div class="stat-label">Terminés</div>
                <div class="stat-value" style="color:#4338ca;">{{ $trips->where('statut','termine')->count() ?? 0 }}</div>
            </div>
        </div>
    </div>

    {{-- ── FILTERS ── --}}
    <div class="filters-bar">
        <div class="search-wrap">
            <i class="fas fa-search"></i>
            <input
                type="text"
                class="filter-input"
                placeholder="Rechercher une destination, un bus..."
                value="{{ request('search') }}"
                onchange="this.form && this.form.submit()"
            >
        </div>

    </div>

    {{-- ── TABLE ── --}}
    <div class="table-wrap">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Itinéraire</th>
                        <th>Date & Heure départ</th>
                        <th>Prix</th>
                        <th class="hide-md">Bus</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips as $trip)
                    <tr>
                        <td style="font-weight:700;color:#94a3b8;font-size:.75rem;">
                            #{{ str_pad($trip->id, 4, '0', STR_PAD_LEFT) }}
                        </td>

                        <td>
                            <div class="route-cell">
                                <span class="route-from">{{ $trip->destination->ville_depart ?? '—' }}</span>
                                <div class="route-arrow">
                                    <div class="route-line"></div>
                                    <i class="fas fa-chevron-right" style="font-size:.6rem;"></i>
                                </div>
                                <span class="route-to">{{ $trip->destination->ville_arrivee ?? '—' }}</span>
                            </div>
                        </td>

                        <td>
                            <div class="datetime-cell">
                                <div class="date">{{ \Carbon\Carbon::parse($trip->date_depart)->format('d/m/Y') }}</div>
                                <div class="time"><i class="fas fa-clock" style="margin-right:3px;"></i>{{ $trip->heure_depart }}</div>
                            </div>
                        </td>

                        <td class="hide-md">
                            <span>
                                {{ $trip->prix ?? 'N/A' }}
                            </span>
                        </td>

                        <td class="hide-md">
                            <span class="bus-badge">
                                <i class="fas fa-bus"></i>
                                {{ $trip->bus->matricule ?? 'N/A' }}
                            </span>
                        </td>

                        <td>
                            @php
                                $sc = ['actif'=>'s-actif','complet'=>'s-complet','termine'=>'s-termine','annule'=>'s-annule'];
                                $sl = ['actif'=>'Actif','complet'=>'Complet','termine'=>'Terminé','annule'=>'Annulé'];
                                $si = ['actif'=>'fa-circle-check','complet'=>'fa-users','termine'=>'fa-flag-checkered','annule'=>'fa-ban'];
                            @endphp
                            <span class="status-badge {{ $sc[$trip->statut] ?? 's-actif' }}">
                                <i class="fas {{ $si[$trip->statut] ?? 'fa-circle' }}" style="font-size:.65rem;"></i>
                                {{ $sl[$trip->statut] ?? $trip->statut }}
                            </span>
                        </td>

                        <td>
                            <div style="display:flex;gap:5px;align-items:center;">
                                <a href="" class="action-btn btn-view" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admins.trajets.edit', $trip->id) }}" class="action-btn btn-edit" title="Modifier">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admins.trajets.delete', $trip->id) }}" method="POST"
                                    onsubmit="return confirm('Supprimer ce trajet ?');" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="fas fa-route"></i></div>
                                <div class="empty-text">Aucun trajet trouvé</div>
                                <div class="empty-sub">Commencez par ajouter un nouveau trajet</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="pagination-wrap">
            <div class="pagination-info">
                Affichage de à  sur  trajets
            </div>
            <div></div>
        </div>
    </div>

</div>
@endsection