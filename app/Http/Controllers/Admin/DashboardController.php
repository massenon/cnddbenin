<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Department;
use App\Models\Meeting;
use App\Models\Post;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\TrafficLog;
use App\Models\Volunteer;
use App\Models\Workshop;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Durée de mise en cache des indicateurs (secondes). */
    private const CACHE_TTL = 300;

    /** Fenêtre du graphique de trafic (jours). */
    private const TRAFFIC_DAYS = 30;

    public function index(): View
    {
        // Indicateurs : chaque libellé de la vue correspond exactement à la requête ci-dessous.
        $stats = Cache::remember('admin.dashboard.stats', self::CACHE_TTL, fn () => [
            'staff_count'      => TeamMember::where('status', 'Active')->count(),
            'projects_count'   => Project::where('status', 'En cours')->count(),
            'volunteers_count' => Volunteer::where('status', 'actif')->count(),
            'workshops_count'  => Workshop::where('date_start', '<=', now())->count(),
        ]);

        // Listes courtes : non mises en cache (toujours à jour, requêtes bornées par take()).
        $recentCandidates = Candidate::with('jobPost')->latest()->take(5)->get();
        $upcomingMeetings = Meeting::where('scheduled_at', '>=', now())->orderBy('scheduled_at')->take(5)->get();
        $topPosts = Post::with('category')->where('is_published', true)->latest()->take(5)->get();

        $departmentsData = Cache::remember(
            'admin.dashboard.departments',
            self::CACHE_TTL,
            fn () => Department::withCount('members')->orderByDesc('members_count')->get(['id', 'name'])
                ->map(fn ($d) => ['name' => $d->name, 'members_count' => (int) $d->members_count])
                ->all()
        );

        $trafficChart = Cache::remember('admin.dashboard.traffic', self::CACHE_TTL, fn () => $this->trafficSeries());

        // Vues par article, calculées à partir du journal de trafic (aucun compteur sur la table posts).
        $postViews = Cache::remember(
            'admin.dashboard.post_views.' . $topPosts->pluck('id')->implode('-'),
            self::CACHE_TTL,
            fn () => $topPosts->mapWithKeys(fn (Post $post) => [
                $post->id => TrafficLog::where('url', 'like', '%/actualite/' . $post->slug . '%')->count(),
            ])->all()
        );

        return view('admin.dashboard', compact(
            'stats',
            'recentCandidates',
            'upcomingMeetings',
            'topPosts',
            'departmentsData',
            'trafficChart',
            'postViews'
        ));
    }

    /**
     * Visites des 30 derniers jours, agrégées en SQL (une ligne par jour),
     * avec les jours sans visite complétés à 0 pour un axe continu.
     *
     * @return array{labels: array<int, string>, data: array<int, int>}
     */
    private function trafficSeries(): array
    {
        $from = now()->subDays(self::TRAFFIC_DAYS - 1)->startOfDay();

        $perDay = TrafficLog::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as views')
            ->where('created_at', '>=', $from)
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('views', 'day');

        $labels = [];
        $data = [];

        for ($i = 0; $i < self::TRAFFIC_DAYS; $i++) {
            $day = $from->copy()->addDays($i);
            $labels[] = $day->format('d/m');
            $data[] = (int) ($perDay[$day->toDateString()] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
