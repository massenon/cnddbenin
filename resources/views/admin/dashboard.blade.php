@extends('layouts.admin')

@section('title', 'Tableau de Bord')
@section('page-title', 'Vue d\'ensemble de l\'ONG')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
@php
    // Palette partagée entre la liste et le graphique des départements (couleurs générées dynamiquement).
    $palette = ['#316AFF', '#0acf97', '#ffbc00', '#fa5c7c', '#727cf5', '#39afd1', '#6c757d', '#fd7e14', '#20c997', '#6f42c1'];
    $deptColor = fn (int $i) => $palette[$i % count($palette)];
@endphp
<div class="row">
    <!-- SECTION STATISTIQUES (GAUCHE) -->
    <div class="col-xxl-9">
        <div class="row">
            <!-- Staff Total -->
            <div class="col-6 col-md-3">
                <div class="card bg-primary bg-opacity-05 border-0 shadow-none rounded-4">
                    <div class="card-body">
                        <div class="avatar bg-secondary shadow-secondary rounded-circle text-white mb-3">
                            <i class="fi fi-sr-users"></i>
                        </div>
                        <h3 class="fw-bold">{{ $stats['staff_count'] }}</h3>
                        <h6 class="mb-0 text-muted">Staff CNDD</h6>
                        <small class="fw-medium text-success">
                            <i class="fi fi-rr-arrow-small-up"></i> Actifs
                        </small>
                    </div>
                </div>
            </div>
            <!-- Projets Actifs -->
            <div class="col-6 col-md-3">
                <div class="card bg-success bg-opacity-05 border-0 shadow-none rounded-4">
                    <div class="card-body">
                        <div class="avatar bg-success shadow-success rounded-circle text-white mb-3">
                            <i class="fi fi-sr-leaf"></i>
                        </div>
                        <h3 class="fw-bold">{{ $stats['projects_count'] }}</h3>
                        <h6 class="mb-0 text-muted">Projets Actifs</h6>
                        <small class="fw-medium text-success">En cours</small>
                    </div>
                </div>
            </div>
            <!-- Volontaires -->
            <div class="col-6 col-md-3">
                <div class="card bg-warning bg-opacity-05 border-0 shadow-none rounded-4">
                    <div class="card-body">
                        <div class="avatar bg-warning shadow-warning rounded-circle text-white mb-3">
                            <i class="fi fi-sr-heart"></i>
                        </div>
                        <h3 class="fw-bold">{{ $stats['volunteers_count'] }}</h3>
                        <h6 class="mb-0 text-muted">Volontaires</h6>
                        <small class="fw-medium text-warning">Actifs</small>
                    </div>
                </div>
            </div>
            <!-- Ateliers -->
            <div class="col-6 col-md-3">
                <div class="card bg-info bg-opacity-05 border-0 shadow-none rounded-4">
                    <div class="card-body">
                        <div class="avatar bg-info shadow-info rounded-circle text-white mb-3">
                            <i class="fi fi-sr-calendar"></i>
                        </div>
                        <h3 class="fw-bold">{{ $stats['workshops_count'] }}</h3>
                        <h6 class="mb-0 text-muted">Ateliers</h6>
                        <small class="fw-medium text-info">Réalisés</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ANNONCE RAPIDE (DROITE) -->
    <div class="col-xxl-3">
        <div class="card overflow-hidden z-1 rounded-4 bg-dark text-white border-0">
            <div class="card-body">
                <div class="w-75">
                    <h6 class="card-title text-white">Annonces Staff</h6>
                    <p class="small opacity-75">Diffusez une note d'information à toute l'équipe.</p>
                </div>
                <img src="{{ asset('admin_assets/assets/images/media/svg/media1.svg') }}" class="position-absolute bottom-0 end-0 z-n1" width="100">
            </div>
            <div class="card-footer border-0 pt-0 bg-transparent">
                @if(auth()->user()->hasRole('admin', 'manager'))
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-sm btn-primary waves-effect shadow-sm">Créer maintenant</a>
                @endif
            </div>
        </div>
    </div>

    <!-- GRAPHIQUE TRAFIC / VISIBILITÉ -->
    <div class="col-xxl-7 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header d-flex align-items-center justify-content-between border-0 pb-0">
                <h6 class="card-title mb-0">Lectures d'articles (30 derniers jours)</h6>
            </div>
            <div class="card-body p-2">
                <div id="chartTraffic"></div>
                <p class="text-muted small px-3 mb-2">Visites enregistrées sur les pages d'articles du blog.</p>
            </div>
        </div>
    </div>

    <!-- PERFORMANCE PAR DÉPARTEMENT -->
    <div class="col-xxl-5 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 pb-0">
                <h6 class="card-title mb-0">Répartition par Département</h6>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div id="chartDepartment"></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-grid gap-2">
                            @forelse($departmentsData as $i => $dept)
                            <div class="d-flex justify-content-between align-items-center small">
                                <span><i class="fa fa-circle me-2" style="font-size: 8px; color: {{ $deptColor($i) }};"></i>{{ $dept['name'] }}</span>
                                <span class="fw-bold">{{ $dept['members_count'] }} pers.</span>
                            </div>
                            @empty
                            <span class="small text-muted">Aucun département enregistré.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CANDIDATURES RÉCENTES -->
    <div class="col-xxl-4 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header d-flex align-items-center justify-content-between border-0 pb-0">
                <h6 class="card-title mb-0">Candidats récents</h6>
                <a href="{{ route('admin.candidates.index') }}" class="btn btn-sm btn-subtle-primary rounded-pill">Voir tout</a>
            </div>
            <div class="card-body pb-3">
                <ul class="list-group list-group-smooth list-group-unlined">
                    @forelse($recentCandidates as $candidate)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm bg-soft-primary text-primary rounded-circle me-2 fw-bold">
                                {{ substr($candidate->full_name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="mb-0 small fw-bold">{{ $candidate->full_name }}</h6>
                                <small class="text-muted">{{ $candidate->jobPost->title ?? 'Poste libre' }}</small>
                            </div>
                        </div>
                        <span class="badge badge-sm bg-soft-info text-info rounded-pill">Nouveau</span>
                    </li>
                    @empty
                    <li class="text-center py-4 text-muted small">Aucun dossier récent.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- RÉUNIONS À VENIR -->
    <div class="col-xxl-4 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 pb-0 d-flex justify-content-between">
                <h6 class="card-title mb-0">Réunions programmées</h6>
                <i class="fi fi-rr-calendar text-primary"></i>
            </div>
            <div class="card-body gradient-layer" style="height: 310px;" data-simplebar>
                @forelse($upcomingMeetings as $meeting)
                <div class="p-3 bg-light bg-opacity-50 mb-2 rounded-3 border-start border-3 border-primary">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1 small fw-bold text-dark">{{ $meeting->title }}</h6>
                            <div class="text-2xs text-muted">
                                <i class="fi fi-rr-clock-three me-1"></i>{{ $meeting->scheduled_at->format('H:i') }}
                            </div>
                        </div>
                        <img src="{{ asset('admin_assets/assets/images/icons/google-meet.svg') }}" width="18">
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <p class="small text-muted mt-2">Aucun meeting plannifié</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- BLOG VIEWS OVERVIEW -->
    <div class="col-xxl-4 col-lg-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 pb-0">
                <h6 class="card-title mb-3">Derniers articles du Blog</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="bg-light bg-opacity-50">
                            <tr>
                                <th class="ps-3">Titre de l'Article</th>
                                <th class="text-end pe-3">Vues</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPosts as $post)
                            <tr>
                                <td class="ps-3 py-2">
                                    <div class="fw-bold text-dark" style="font-size: 11px;">{{ Str::limit($post->title, 45) }}</div>
                                    <small class="text-muted">{{ $post->category?->name ?? 'Sans catégorie' }}</small>
                                </td>
                                <td class="text-end pe-3">
                                    <span class="badge text-bg-primary rounded-pill">
                                        <i class="fi fi-rr-eye me-1"></i> {{ $postViews[$post->id] ?? 0 }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted small py-4">Aucun article publié.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('admin_assets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Graphique du Trafic (Visibilité)
        const trafficOptions = {
            chart: { height: 300, type: 'area', toolbar: { show: false }, zoom: { enabled: false } },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            series: [{
                name: 'Pages vues',
                data: @json($trafficChart['data'])
            }],
            xaxis: {
                categories: @json($trafficChart['labels']),
                labels: { style: { colors: '#8e94a9' }, rotate: -45, hideOverlappingLabels: true }
            },
            yaxis: { min: 0, forceNiceScale: true, labels: { formatter: (v) => Math.round(v) } },
            noData: { text: 'Aucune visite enregistrée' },
            colors: ['#316AFF'],
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1, stops: [0, 90, 100] }
            }
        };
        new ApexCharts(document.querySelector("#chartTraffic"), trafficOptions).render();

        // 2. Graphique des Départements (Données circulaires)
        const deptSeries = @json(collect($departmentsData)->pluck('members_count')->values());
        const deptLabels = @json(collect($departmentsData)->pluck('name')->values());
        const deptEl = document.querySelector("#chartDepartment");

        // Un donut sans aucune donnée (ou avec uniquement des 0) fait planter ApexCharts : message à la place.
        if (deptSeries.length && deptSeries.some((n) => n > 0)) {
            const deptOptions = {
                chart: { type: 'donut', height: 220 },
                series: deptSeries,
                labels: deptLabels,
                colors: @json(array_map($deptColor, array_keys($departmentsData))),
                legend: { show: false },
                dataLabels: { enabled: false },
                plotOptions: { pie: { donut: { size: '75%' } } }
            };
            new ApexCharts(deptEl, deptOptions).render();
        } else {
            deptEl.innerHTML = '<p class="text-muted small text-center py-5 mb-0">Aucun membre rattaché à un département.</p>';
        }
    });
</script>
@endpush