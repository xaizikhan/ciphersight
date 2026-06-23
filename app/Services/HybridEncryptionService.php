<?php
namespace App\Services;

use Illuminate\Support\Facades\Log;

class HybridEncryptionService
{
    private ChaosEncryption   $chaos;
    private DnaEncryption     $dna;
    private QuantumSimulation $quantum;

    public function __construct()
    {
        $this->chaos   = new ChaosEncryption();
        $this->dna     = new DnaEncryption();
        $this->quantum = new QuantumSimulation();
    }

    public function encrypt(string $imagePath, array $algorithms): array
    {
        $startTime = microtime(true);

        // Directories banao
        $tempDir = storage_path('app/public/temp');
        $encDir  = storage_path('app/public/encrypted');
        foreach ([$tempDir, $encDir] as $dir) {
            if (!is_dir($dir)) mkdir($dir, 0755, true);
        }

        // imagePath absolute hona chahiye
        $current = $imagePath;
        if (!file_exists($current)) {
            throw new \Exception("Original image not found: {$current}");
        }

        Log::info('Encryption start', [
            'path'       => $current,
            'algorithms' => $algorithms,
            'exists'     => file_exists($current),
        ]);

        $tempFiles = [];

        foreach ($algorithms as $algo) {
            $next = $tempDir . '/enc_' . $algo . '_' . uniqid() . '.png';

            Log::info("Applying: {$algo}", [
                'input'  => $current,
                'output' => $next,
            ]);

            $success = match ($algo) {
                'chaos'   => $this->chaos->encrypt($current, $next),
                'dna'     => $this->dna->encrypt($current, $next),
                'quantum' => $this->quantum->encrypt($current, $next),
                default   => false,
            };

            if (!$success || !file_exists($next)) {
                // Temp files clean karo
                foreach ($tempFiles as $f) {
                    if (file_exists($f)) unlink($f);
                }
                throw new \Exception("Algorithm failed: {$algo}");
            }

            $tempFiles[] = $next;
            $current     = $next;

            Log::info("Done: {$algo}", ['output_size' => filesize($next)]);
        }

        // Final file move karo
        $filename  = 'encrypted_' . time() . '_' . uniqid() . '.png';
        $finalPath = $encDir . '/' . $filename;
        copy($current, $finalPath);

        // Temp files delete karo
        foreach ($tempFiles as $f) {
            if (file_exists($f)) unlink($f);
        }

        $timeTaken = round(microtime(true) - $startTime, 4);
        $metrics   = $this->calculateMetrics($imagePath, $finalPath);
        $metrics['time'] = $timeTaken;

        Log::info('Encryption complete', $metrics);

        return [
            'encrypted_path' => 'storage/encrypted/' . $filename,
            'metrics'        => $metrics,
        ];
    }

    public function decrypt(string $encryptedPath, array $algorithms): string
    {
        $tempDir = storage_path('app/public/temp');
        $decDir  = storage_path('app/public/decrypted');
        foreach ([$tempDir, $decDir] as $dir) {
            if (!is_dir($dir)) mkdir($dir, 0755, true);
        }

        // Absolute path banao
        if (!str_starts_with($encryptedPath, '/')) {
            $encryptedPath = storage_path('app/public/' . str_replace('storage/', '', $encryptedPath));
        }

        if (!file_exists($encryptedPath)) {
            throw new \Exception("Encrypted image not found: {$encryptedPath}");
        }

        $current   = $encryptedPath;
        $tempFiles = [];

        // Reverse order mein decrypt
        foreach (array_reverse($algorithms) as $algo) {
            $next = $tempDir . '/dec_' . $algo . '_' . uniqid() . '.png';

            $success = match ($algo) {
                'chaos'   => $this->chaos->decrypt($current, $next),
                'dna'     => $this->dna->decrypt($current, $next),
                'quantum' => $this->quantum->decrypt($current, $next),
                default   => false,
            };

            if (!$success || !file_exists($next)) {
                foreach ($tempFiles as $f) {
                    if (file_exists($f)) unlink($f);
                }
                throw new \Exception("Decryption failed: {$algo}");
            }

            $tempFiles[] = $next;
            $current     = $next;
        }

        $filename  = 'decrypted_' . time() . '_' . uniqid() . '.png';
        $finalPath = $decDir . '/' . $filename;
        copy($current, $finalPath);

        foreach ($tempFiles as $f) {
            if (file_exists($f)) unlink($f);
        }

        return 'storage/decrypted/' . $filename;
    }

    private function calculateMetrics(string $originalPath, string $encryptedPath): array
    {
        $orig = $this->loadGd($originalPath);
        $enc  = $this->loadGd($encryptedPath);

        if (!$orig || !$enc) {
            return ['entropy' => 0, 'npcr' => 0, 'uaci' => 0];
        }

        $width  = imagesx($orig);
        $height = imagesy($orig);
        $total  = $width * $height * 3;

        $npcr = 0;
        $uaci = 0.0;
        $freq = array_fill(0, 256, 0);

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $o = imagecolorat($orig, $x, $y);
                $e = imagecolorat($enc,  $x, $y);

                $or = ($o >> 16) & 0xFF; $er = ($e >> 16) & 0xFF;
                $og = ($o >> 8)  & 0xFF; $eg = ($e >> 8)  & 0xFF;
                $ob =  $o        & 0xFF; $eb =  $e        & 0xFF;

                if ($or !== $er) $npcr++;
                if ($og !== $eg) $npcr++;
                if ($ob !== $eb) $npcr++;

                $uaci += abs($or - $er) + abs($og - $eg) + abs($ob - $eb);

                $freq[$er]++; $freq[$eg]++; $freq[$eb]++;
            }
        }

        $entropy = 0.0;
        foreach ($freq as $f) {
            if ($f > 0) {
                $p = $f / $total;
                $entropy -= $p * log($p, 2);
            }
        }

        imagedestroy($orig);
        imagedestroy($enc);

        return [
            'entropy' => round($entropy, 4),
            'npcr'    => round(($npcr / $total) * 100, 4),
            'uaci'    => round(($uaci / ($total * 255)) * 100, 4),
        ];
    }

    private function loadGd(string $path): \GdImage|false
    {
        if (!file_exists($path)) return false;
        $mime = mime_content_type($path);
        return match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($path),
            'image/png'  => imagecreatefrompng($path),
            'image/bmp'  => imagecreatefrombmp($path),
            default      => false,
        };
    }
}