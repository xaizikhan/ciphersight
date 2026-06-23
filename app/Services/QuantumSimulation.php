<?php
namespace App\Services;

class QuantumSimulation
{
    // Quantum constants
    private float $hbar  = 1.0545718e-34;  // Planck constant (scaled use hoga)
    private float $theta = 0.7853981;       // PI/4 — Hadamard angle
    private int   $seed  = 0xA3F1C2B7;     // Secret key

    /**
     * Quantum random key generate karo using
     * superposition probability amplitudes
     */
    private function generateQuantumKey(int $length): array
    {
        $key = [];
        $state0 = cos($this->theta); // |0> amplitude
        $state1 = sin($this->theta); // |1> amplitude

        $x = $this->seed;

        for ($i = 0; $i < $length; $i++) {
            // Quantum-inspired PRNG — xorshift + superposition
            $x ^= $x << 13;
            $x ^= $x >> 17;
            $x ^= $x << 5;
            $x &= 0xFFFFFFFF;

            // Probability collapse simulation
            $prob = ($x & 0xFFFF) / 65535.0;
            $collapsed = ($prob < ($state0 * $state0)) ? 0 : 1;

            // Interference pattern
            $phase = ($x >> 16) & 0xFF;
            $interference = (int)(
                abs($state0 * cos($phase * M_PI / 128) +
                    $state1 * sin($phase * M_PI / 128)) * 255
            );

            $key[] = ($interference ^ ($collapsed * 0xFF)) & 0xFF;
        }

        return $key;
    }

    public function encrypt(string $inputPath, string $outputPath): bool
    {
        $src = $this->loadImage($inputPath);
        if (!$src) return false;

        $width  = imagesx($src);
        $height = imagesy($src);
        $total  = $width * $height;

        // Ek baar key generate karo
        $key = $this->generateQuantumKey($total);

        $dst = imagecreatetruecolor($width, $height);
        $idx = 0;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgb = imagecolorat($src, $x, $y);

                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8)  & 0xFF;
                $b =  $rgb        & 0xFF;

                $k = $key[$idx++];

                // XOR with quantum key
                $nr = $r ^ $k;
                $ng = $g ^ ($k ^ 0x6C);  // channel-wise variation
                $nb = $b ^ ($k ^ 0xA5);  // channel-wise variation

                imagesetpixel(
                    $dst, $x, $y,
                    imagecolorallocate($dst, $nr & 0xFF, $ng & 0xFF, $nb & 0xFF)
                );
            }
        }

        imagepng($dst, $outputPath);
        imagedestroy($src);
        imagedestroy($dst);

        return true;
    }

    public function decrypt(string $inputPath, string $outputPath): bool
    {
        // XOR symmetric — same key se wapas original milega
        $src = $this->loadImage($inputPath);
        if (!$src) return false;

        $width  = imagesx($src);
        $height = imagesy($src);
        $total  = $width * $height;

        $key = $this->generateQuantumKey($total);

        $dst = imagecreatetruecolor($width, $height);
        $idx = 0;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgb = imagecolorat($src, $x, $y);

                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8)  & 0xFF;
                $b =  $rgb        & 0xFF;

                $k = $key[$idx++];

                // Same XOR — symmetric
                $nr = $r ^ $k;
                $ng = $g ^ ($k ^ 0x6C);
                $nb = $b ^ ($k ^ 0xA5);

                imagesetpixel(
                    $dst, $x, $y,
                    imagecolorallocate($dst, $nr & 0xFF, $ng & 0xFF, $nb & 0xFF)
                );
            }
        }

        imagepng($dst, $outputPath);
        imagedestroy($src);
        imagedestroy($dst);

        return true;
    }

    private function loadImage(string $path): \GdImage|false
    {
        if (!file_exists($path)) return false;
        $mime = mime_content_type($path);
        return match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($path),
            'image/png'  => imagecreatefrompng($path),
            'image/bmp'  => imagecreatefrombmp($path),
            'image/gif'  => imagecreatefromgif($path),
            default      => false,
        };
    }
}