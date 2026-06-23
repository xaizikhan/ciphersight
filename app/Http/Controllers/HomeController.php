<?php

namespace App\Http\Controllers;

use App\Helpers\ProjectHelper;
use App\Models\EncryptionLog;
use App\Models\Image;
use App\Models\ImageMetric;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index()
    {
        $data = [];
        $date = date('Y-m-d');
        $baseQuery = auth()->user()->images()->whereDate('created_at', $date)->latest();
        $totalBytes = (clone $baseQuery)->sum('file_size');
        $data['images'] = (clone $baseQuery)->get();
        $data['total_images'] = (clone $baseQuery)->count();
        $data['encrypted_images'] = (clone $baseQuery)->where('status', 'encrypted')->count();
        $data['pending_images'] = (clone $baseQuery)->where('status', 'uploaded')->count();
        $data['totalBytes'] = ProjectHelper::formatBytes($totalBytes);

        return view('dashboard', $data);
    }

    public function myImages(Request $request)
    {
        $data = [];
        $search = $request->input('search');
        $status = $request->input('status');
        $algorithm = $request->input('algorithm');
        $date = $request->input('date');
        $baseQuery = auth()->user()->images()->latest();

        if ($search) {
            $baseQuery->where('original_name', 'like', '%'.$search.'%');
        }
        if (isset($status) && $status != 'all') {
            if ($status == 'pending') {
                $status = 'uploaded';
            }

            $baseQuery->where('status', $status);
        }
        if (isset($algorithm) && $algorithm != 'all') {
            $baseQuery->where('algorithms_used', 'like', '%'.$algorithm.'%');
        }
        $totalBytes = (clone $baseQuery)->sum('file_size');
        $data['images'] = (clone $baseQuery)->get();
        $data['total_images'] = (clone $baseQuery)->count();
        $data['encrypted_images'] = (clone $baseQuery)->where('status', 'encrypted')->count();
        $data['pending_images'] = (clone $baseQuery)->where('status', 'uploaded')->count();
        $data['totalBytes'] = ProjectHelper::formatBytes($totalBytes);

        return view('my_images', $data);
    }

    public function analyticPage()
    {
        $data = [];
        $userId = auth()->id();

        // ── Overview Cards (load time pe) ───────────────
        $totalEncryptions = Image::where('user_id', $userId)
            ->where('status', 'encrypted')->count();

        $successCount = EncryptionLog::where('user_id', $userId)
            ->where('status', 'success')->count();
        $totalLogs = EncryptionLog::where('user_id', $userId)->count();
        $successRate = $totalLogs > 0
            ? round(($successCount / $totalLogs) * 100, 1)
            : 0;

        $avgTime = Image::where('user_id', $userId)
            ->whereNotNull('encryption_time')
            ->avg('encryption_time');

        // ── Algorithm Comparison (load time pe) ─────────
        $algoMetrics = [];
        foreach (['quantum', 'chaos', 'dna'] as $algo) {
            $metrics = ImageMetric::whereHas('image', function ($q) use ($userId, $algo) {
                $q->where('user_id', $userId)
                    ->whereJsonContains('algorithms_used', $algo);
            })->get();

            $algoMetrics[$algo] = [
                'entropy' => $metrics->avg('entropy') ? round($metrics->avg('entropy'), 4) : null,
                'npcr' => $metrics->avg('npcr') ? round($metrics->avg('npcr'), 4) : null,
                'uaci' => $metrics->avg('uaci') ? round($metrics->avg('uaci'), 4) : null,
                'count' => $metrics->count(),
            ];
        }

        // Best algorithm entropy ke hisaab se
        $best = collect($algoMetrics)
            ->filter(fn ($m) => $m['entropy'] !== null)
            ->sortByDesc('entropy')
            ->keys()
            ->first() ?? 'quantum';

        // ── Recent Activity (load time pe — last 10) ────
        $recentActivity = EncryptionLog::where('user_id', '=',$userId)
            ->with('image')
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('analytics_page', compact(
            'totalEncryptions', 'successRate', 'avgTime',
            'algoMetrics', 'best', 'recentActivity'
        ));
    }

    public function chartData(Request $request)
    {
        $userId = auth()->id();
        $tab    = $request->get('tab', 'encryption-trends');

        switch ($tab) {

            case 'encryption-trends':
                // Last 7 days ka daily count
                $data = [];
                $labels = [];
                for ($i = 6; $i >= 0; $i--) {
                    $date     = now()->subDays($i)->format('Y-m-d');
                    $labels[] = now()->subDays($i)->format('M d');
                    $data[]   = Image::where('user_id', $userId)
                        ->where('status', 'encrypted')
                        ->whereDate('created_at', $date)
                        ->count();
                }
                return response()->json([
                    'labels'   => $labels,
                    'datasets' => [[
                        'label'           => 'Encryptions',
                        'data'            => $data,
                        'borderColor'     => '#a78bda',
                        'backgroundColor' => 'rgba(167,139,218,0.15)',
                        'borderWidth'     => 2,
                        'fill'            => true,
                        'tension'         => 0.4,
                    ]],
                    'type'  => 'line',
                    'title' => 'Daily Encryption Trend (Last 7 Days)',
                ]);

            case 'algorithm-performance':
                $labels  = ['Quantum', 'Chaos', 'DNA'];
                $entropy = [];
                $npcr    = [];
                $uaci    = [];

                foreach (['quantum', 'chaos', 'dna'] as $algo) {
                    $metrics = ImageMetric::whereHas('image', function ($q) use ($userId, $algo) {
                        $q->where('user_id', $userId)
                          ->whereJsonContains('algorithms_used', $algo);
                    })->get();

                    $entropy[] = $metrics->avg('entropy') ? round($metrics->avg('entropy'), 4) : 0;
                    $npcr[]    = $metrics->avg('npcr')    ? round($metrics->avg('npcr'), 4)    : 0;
                    $uaci[]    = $metrics->avg('uaci')    ? round($metrics->avg('uaci'), 4)    : 0;
                }

                return response()->json([
                    'labels'   => $labels,
                    'datasets' => [
                        [
                            'label'           => 'Entropy',
                            'data'            => $entropy,
                            'backgroundColor' => 'rgba(167,139,218,0.8)',
                            'borderColor'     => '#a78bda',
                            'borderWidth'     => 1,
                        ],
                        [
                            'label'           => 'NPCR %',
                            'data'            => $npcr,
                            'backgroundColor' => 'rgba(62,207,142,0.8)',
                            'borderColor'     => '#3ecf8e',
                            'borderWidth'     => 1,
                        ],
                        [
                            'label'           => 'UACI %',
                            'data'            => $uaci,
                            'backgroundColor' => 'rgba(255,152,0,0.8)',
                            'borderColor'     => '#ff9800',
                            'borderWidth'     => 1,
                        ],
                    ],
                    'type'  => 'bar',
                    'title' => 'Algorithm Performance Comparison',
                ]);

            case 'security-metrics':
                // Last 7 days entropy trend
                $labels  = [];
                $entropy = [];
                $npcr    = [];

                for ($i = 6; $i >= 0; $i--) {
                    $date     = now()->subDays($i)->format('Y-m-d');
                    $labels[] = now()->subDays($i)->format('M d');

                    $dayMetrics = ImageMetric::whereHas('image', function ($q) use ($userId, $date) {
                        $q->where('user_id', $userId)->whereDate('created_at', $date);
                    })->get();

                    $entropy[] = $dayMetrics->avg('entropy') ? round($dayMetrics->avg('entropy'), 4) : 0;
                    $npcr[]    = $dayMetrics->avg('npcr')    ? round($dayMetrics->avg('npcr'), 4)    : 0;
                }

                return response()->json([
                    'labels'   => $labels,
                    'datasets' => [
                        [
                            'label'       => 'Entropy',
                            'data'        => $entropy,
                            'borderColor' => '#a78bda',
                            'backgroundColor' => 'rgba(167,139,218,0.1)',
                            'fill'        => true,
                            'tension'     => 0.4,
                            'borderWidth' => 2,
                        ],
                        [
                            'label'       => 'NPCR %',
                            'data'        => $npcr,
                            'borderColor' => '#3ecf8e',
                            'backgroundColor' => 'rgba(62,207,142,0.1)',
                            'fill'        => true,
                            'tension'     => 0.4,
                            'borderWidth' => 2,
                        ],
                    ],
                    'type'  => 'line',
                    'title' => 'Security Metrics Over Time',
                ]);

            case 'user-activity':
                // Hourly activity today
                $labels = [];
                $data   = [];

                for ($h = 0; $h < 24; $h++) {
                    $labels[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                    $data[]   = EncryptionLog::where('user_id', $userId)
                        ->whereDate('created_at', today())
                        ->whereRaw('HOUR(created_at) = ?', [$h])
                        ->count();
                }

                return response()->json([
                    'labels'   => $labels,
                    'datasets' => [[
                        'label'           => 'Activity',
                        'data'            => $data,
                        'backgroundColor' => 'rgba(167,139,218,0.7)',
                        'borderColor'     => '#a78bda',
                        'borderWidth'     => 1,
                    ]],
                    'type'  => 'bar',
                    'title' => "Today's Hourly Activity",
                ]);

            default:
                return response()->json(['error' => 'Invalid tab'], 400);
        }
    }

    // ── AJAX — Recent Activity (pagination) ─────────────
    public function recentActivity(Request $request)
    {
        $logs = EncryptionLog::where('user_id', auth()->id())
            ->with('image')
            ->latest('created_at')
            ->paginate(10);

        return response()->json([
            'data' => $logs->map(fn($log) => [
                'timestamp' => $log->created_at->format('Y-m-d H:i'),
                'action'    => ucfirst($log->action),
                'algorithm' => implode(', ', (array)($log->algorithms ?? [])),
                'status'    => $log->status,
                'duration'  => $log->duration_seconds ? $log->duration_seconds . 's' : '-',
                'filename'  => $log->image?->original_name ?? '-',
            ]),
            'has_more' => $logs->hasMorePages(),
        ]);
    }
}
