<?php

namespace App\Http\Controllers;

use App\Models\EncryptionLog;
use App\Models\Image;
use App\Models\ImageMetric;
use App\Services\HybridEncryptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EncryptionController extends Controller
{
    private HybridEncryptionService $service;

    public function __construct()
    {
        $this->service = new HybridEncryptionService;
        $this->middleware('auth');
    }

    public function index()
    {
        $data = [];
        $images = auth()->user()->images()->latest();
        $data['images'] = $images->get();
        $data['total_images'] = $images->count();
        $data['encrypted_images'] = $images->where('status', 'encrypted')->count();

        return view('dashboard', $data);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,bmp|max:5120',
            'algorithms' => 'required|array|min:1',
            'algorithms.*' => 'in:chaos,dna,quantum',
        ]);

        $file = $request->file('image');
        $originalPath = $file->store('original', 'public');

        $image = Image::create([
            'user_id' => auth()->id(),
            'original_name' => $file->getClientOriginalName(),
            'original_path' => $originalPath,
            'file_size' => $file->getSize(),
            'algorithms_used' => $request->algorithms,
            'status' => 'uploaded',
        ]);

        // AJAX ke liye JSON return karo
        return response()->json([
            'image_id' => $image->id,
            'status' => 'uploaded',
        ]);
    }

    public function process(Image $image)
    {
        if ($image->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Absolute path pass karo — yahi asli fix hai
        $absolutePath = storage_path('app/public/'.$image->original_path);

        if (! file_exists($absolutePath)) {
            return response()->json(['error' => 'Image file not found'], 404);
        }

        $startTime = microtime(true);
        try {
            $result = $this->service->encrypt(
                $absolutePath,               // ← absolute path
                $image->algorithms_used
            );

            $image->update([
                'encrypted_path' => $result['encrypted_path'],
                'status' => 'encrypted',
                'encryption_time' => $result['metrics']['time'],
            ]);

            $image->metrics()->updateOrCreate(
                ['image_id' => $image->id],
                [
                    'entropy' => $result['metrics']['entropy'],
                    'npcr' => $result['metrics']['npcr'],
                    'uaci' => $result['metrics']['uaci'],
                ]
            );

            // ← Success log
            EncryptionLog::create([
                'user_id' => auth()->id(),
                'image_id' => $image->id,
                'action' => 'encrypt',
                'algorithms' => $image->algorithms_used,
                'duration_seconds' => round(microtime(true) - $startTime, 4),
                'ip_address' => request()->ip(),
                'status' => 'success',
            ]);

            return response()->json([
                'status' => 'encrypted',
                'download_url' => asset($result['encrypted_path']),
                'metrics' => $result['metrics'],
            ]);

        } catch (\Exception $e) {

            // ← Fail log
            EncryptionLog::create([
                'user_id' => auth()->id(),
                'image_id' => $image->id,
                'action' => 'encrypt',
                'algorithms' => $image->algorithms_used,
                'duration_seconds' => round(microtime(true) - $startTime, 4),
                'ip_address' => request()->ip(),
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function decrypt(Image $image)
    {
        $decryptedPath = $this->service->decrypt(
            storage_path('app/public/'.str_replace('storage/', '', $image->encrypted_path)),
            $image->algorithms_used
        );

        $image->update([
            'decrypted_path' => $decryptedPath,
            'status' => 'decrypted',
        ]);

        return redirect()->route('dashboard')->with('success', 'Image decrypted!');
    }

    public function download(Image $image, string $type)
    {
        $path = match ($type) {
            'original' => $image->original_path,
            'encrypted' => str_replace('storage/', '', $image->encrypted_path),
            'decrypted' => str_replace('storage/', '', $image->decrypted_path),
        };

        return response()->download(storage_path("app/public/{$path}"));
    }

    public function chartData(Request $request)
    {
        $userId = auth()->id();
        $tab = $request->get('tab', 'entropy');

        // User ki encrypted images ke metrics
        $metrics = ImageMetric::whereHas('image', function ($q) use ($userId) {
            $q->where('user_id', $userId)->where('status', 'encrypted');
        })
            ->with('image')
            ->latest()
            ->get();

        // Algorithm ke hisaab se group karo
        $grouped = [
            'chaos' => ['entropy' => [], 'npcr' => [], 'uaci' => []],
            'dna' => ['entropy' => [], 'npcr' => [], 'uaci' => []],
            'quantum' => ['entropy' => [], 'npcr' => [], 'uaci' => []],
        ];

        foreach ($metrics as $metric) {
            $algorithms = $metric->image->algorithms_used ?? [];
            foreach ($algorithms as $algo) {
                if (! isset($grouped[$algo])) {
                    continue;
                }
                if ($metric->entropy) {
                    $grouped[$algo]['entropy'][] = $metric->entropy;
                }
                if ($metric->npcr) {
                    $grouped[$algo]['npcr'][] = $metric->npcr;
                }
                if ($metric->uaci) {
                    $grouped[$algo]['uaci'][] = $metric->uaci;
                }
            }
        }

        // Average nikalo
        $avg = fn ($arr) => count($arr) ? round(array_sum($arr) / count($arr), 4) : null;

        $labels = ['Quantum', 'Chaos', 'DNA'];
        $keys = ['quantum', 'chaos', 'dna'];

        switch ($tab) {
            case 'entropy':
                return response()->json([
                    'labels' => $labels,
                    'datasets' => [[
                        'label' => 'Entropy Score',
                        'data' => array_map(fn ($k) => $avg($grouped[$k]['entropy']) ?? 0, $keys),
                        'backgroundColor' => ['rgba(79,195,247,0.7)', 'rgba(76,175,80,0.7)', 'rgba(255,152,0,0.7)'],
                        'borderColor' => ['rgba(79,195,247,1)', 'rgba(76,175,80,1)', 'rgba(255,152,0,1)'],
                        'borderWidth' => 2,
                    ]],
                    'yMin' => 7.8, 'yMax' => 8.0,
                    'title' => 'Entropy Analysis - Higher is Better',
                ]);

            case 'npcr':
                return response()->json([
                    'labels' => $labels,
                    'datasets' => [[
                        'label' => 'NPCR (%)',
                        'data' => array_map(fn ($k) => $avg($grouped[$k]['npcr']) ?? 0, $keys),
                        'backgroundColor' => 'rgba(76,175,80,0.7)',
                        'borderColor' => 'rgba(76,175,80,1)',
                        'borderWidth' => 2,
                    ]],
                    'yMin' => 99.4, 'yMax' => 99.8,
                    'title' => 'NPCR Test - Closer to 99.61% is Better',
                ]);

            case 'uaci':
                return response()->json([
                    'labels' => $labels,
                    'datasets' => [[
                        'label' => 'UACI (%)',
                        'data' => array_map(fn ($k) => $avg($grouped[$k]['uaci']) ?? 0, $keys),
                        'backgroundColor' => 'rgba(255,152,0,0.7)',
                        'borderColor' => 'rgba(255,152,0,1)',
                        'borderWidth' => 2,
                    ]],
                    'yMin' => 33.3, 'yMax' => 33.6,
                    'title' => 'UACI Test - Closer to 33.46% is Better',
                ]);

            case 'comparison':
                return response()->json([
                    'labels' => $labels,
                    'datasets' => [
                        [
                            'label' => 'Entropy',
                            'data' => array_map(fn ($k) => $avg($grouped[$k]['entropy']) ?? 0, $keys),
                            'backgroundColor' => 'rgba(79,195,247,0.7)',
                            'borderColor' => 'rgba(79,195,247,1)',
                            'borderWidth' => 2,
                        ],
                        [
                            'label' => 'NPCR',
                            'data' => array_map(fn ($k) => $avg($grouped[$k]['npcr']) ?? 0, $keys),
                            'backgroundColor' => 'rgba(76,175,80,0.7)',
                            'borderColor' => 'rgba(76,175,80,1)',
                            'borderWidth' => 2,
                        ],
                        [
                            'label' => 'UACI',
                            'data' => array_map(fn ($k) => $avg($grouped[$k]['uaci']) ?? 0, $keys),
                            'backgroundColor' => 'rgba(255,152,0,0.7)',
                            'borderColor' => 'rgba(255,152,0,1)',
                            'borderWidth' => 2,
                        ],
                    ],
                    'yMin' => null, 'yMax' => null,
                    'title' => 'Algorithm Comparison',
                ]);

            case 'correlation':
                // Latest image ki correlation values
                $latest = $metrics->first();
                $algoMetrics = $latest?->algorithm_metrics ?? [];

                return response()->json([
                    'labels' => ['Horizontal', 'Vertical', 'Diagonal'],
                    'datasets' => [
                        [
                            'label' => 'Original',
                            'data' => [
                                $algoMetrics['corr_orig_h'] ?? 0.95,
                                $algoMetrics['corr_orig_v'] ?? 0.92,
                                $algoMetrics['corr_orig_d'] ?? 0.89,
                            ],
                            'backgroundColor' => 'rgba(255,255,255,0.7)',
                            'borderColor' => 'rgba(255,255,255,1)',
                            'borderWidth' => 2,
                        ],
                        [
                            'label' => 'Encrypted',
                            'data' => [
                                $algoMetrics['corr_enc_h'] ?? 0.02,
                                $algoMetrics['corr_enc_v'] ?? 0.01,
                                $algoMetrics['corr_enc_d'] ?? 0.03,
                            ],
                            'backgroundColor' => 'rgba(79,195,247,0.7)',
                            'borderColor' => 'rgba(79,195,247,1)',
                            'borderWidth' => 2,
                        ],
                    ],
                    'yMin' => 0, 'yMax' => 1.0,
                    'title' => 'Correlation Analysis - Lower is Better for Encrypted',
                ]);

            default:
                return response()->json(['error' => 'Invalid tab'], 400);
        }
    }

    public function destroy(int $id)
    {
        $image = auth()->user()->images()->findOrFail($id);

        // Storage se files delete karo
        $filesToDelete = [
            $image->original_path,
            $image->encrypted_path ? str_replace('storage/', '', $image->encrypted_path) : null,
            $image->decrypted_path ? str_replace('storage/', '', $image->decrypted_path) : null,
        ];

        foreach ($filesToDelete as $filePath) {
            if ($filePath && \Storage::disk('public')->exists($filePath)) {
                \Storage::disk('public')->delete($filePath);
            }
        }

        // DB se image delete karo (metrics + logs bhi cascade se delete honge)
        $image->delete();

        return response()->json([
            'status' => true,
            'message' => 'Image aur sari files delete ho gayi',
        ]);
    }
}
