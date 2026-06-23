<?php
namespace App\Services;

class ChaosEncryption
{
    private float $r   = 3.9999;
    private float $x0  = 0.5678;
    private float $x0G = 0.3141; // Green channel alag seed
    private float $x0B = 0.7392; // Blue channel alag seed

    private function generateSequence(int $length, float $seed): array
    {
        $seq = [];
        $x   = $seed;
        for ($i = 0; $i < $length; $i++) {
            $x     = $this->r * $x * (1 - $x);
            $seq[] = (int)($x * 255) & 0xFF;
        }
        return $seq;
    }

    public function encrypt(string $inputPath, string $outputPath): bool
    {
        $src = $this->loadImage($inputPath);
        if (!$src) return false;

        $width  = imagesx($src);
        $height = imagesy($src);
        $total  = $width * $height;

        // Har channel ke liye alag chaos sequence
        $seqR = $this->generateSequence($total, $this->x0);
        $seqG = $this->generateSequence($total, $this->x0G);
        $seqB = $this->generateSequence($total, $this->x0B);

        $dst = imagecreatetruecolor($width, $height);
        $idx = 0;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgb = imagecolorat($src, $x, $y);

                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8)  & 0xFF;
                $b =  $rgb        & 0xFF;

                // Har channel alag key se XOR
                $nr = ($r ^ $seqR[$idx]) & 0xFF;
                $ng = ($g ^ $seqG[$idx]) & 0xFF;
                $nb = ($b ^ $seqB[$idx]) & 0xFF;

                imagesetpixel($dst, $x, $y, imagecolorallocate($dst, $nr, $ng, $nb));
                $idx++;
            }
        }

        imagepng($dst, $outputPath);
        imagedestroy($src);
        imagedestroy($dst);

        return true;
    }

    // XOR symmetric — same function decrypt ke liye
    public function decrypt(string $inputPath, string $outputPath): bool
    {
        return $this->encrypt($inputPath, $outputPath);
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