<?php
namespace App\Services;

class DnaEncryption
{
    private array $encodeMap = [0b00 => 'A', 0b01 => 'G', 0b10 => 'C', 0b11 => 'T'];
    private array $decodeMap = ['A' => 0b00, 'G' => 0b01, 'C' => 0b10, 'T' => 0b11];

    // Har channel ka alag key
    private int $keyR = 157;
    private int $keyG = 83;
    private int $keyB = 211;

    private array $xorTable = [
        'A' => ['A' => 'A', 'T' => 'T', 'G' => 'G', 'C' => 'C'],
        'T' => ['A' => 'T', 'T' => 'A', 'G' => 'C', 'C' => 'G'],
        'G' => ['A' => 'G', 'T' => 'C', 'G' => 'A', 'C' => 'T'],
        'C' => ['A' => 'C', 'T' => 'G', 'G' => 'T', 'C' => 'A'],
    ];

    // Chaos sequence DNA key rotate karne ke liye
    private float $r   = 3.9999;
    private float $x0  = 0.6174;

    private function generateChaosKeys(int $length): array
    {
        $keys = [];
        $x    = $this->x0;
        for ($i = 0; $i < $length; $i++) {
            $x      = $this->r * $x * (1 - $x);
            $keys[] = (int)($x * 255) & 0xFF;
        }
        return $keys;
    }

    private function byteToDna(int $byte): array
    {
        $result = [];
        for ($i = 3; $i >= 0; $i--) {
            $bits     = ($byte >> ($i * 2)) & 0b11;
            $result[] = $this->encodeMap[$bits];
        }
        return $result;
    }

    private function dnaToByte(array $dna): int
    {
        $result = 0;
        foreach ($dna as $base) {
            $result = ($result << 2) | $this->decodeMap[$base];
        }
        return $result;
    }

    private function encryptByte(int $byte, array $keyDna): int
    {
        $pixelDna = $this->byteToDna($byte);
        $encDna   = array_map(
            fn($p, $k) => $this->xorTable[$p][$k],
            $pixelDna,
            $keyDna
        );
        return $this->dnaToByte($encDna) & 0xFF;
    }

    public function encrypt(string $inputPath, string $outputPath): bool
    {
        $src = $this->loadImage($inputPath);
        if (!$src) return false;

        $width  = imagesx($src);
        $height = imagesy($src);
        $total  = $width * $height;
        $dst    = imagecreatetruecolor($width, $height);

        // Dynamic chaos-based keys generate karo
        $chaosKeys = $this->generateChaosKeys($total);

        $idx = 0;
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgb = imagecolorat($src, $x, $y);

                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8)  & 0xFF;
                $b =  $rgb        & 0xFF;

                // Har pixel ke liye chaos key se dynamic key banao
                $ck = $chaosKeys[$idx];
                $dynamicKeyR = ($this->keyR ^ $ck) & 0xFF;
                $dynamicKeyG = ($this->keyG ^ $ck) & 0xFF;
                $dynamicKeyB = ($this->keyB ^ $ck) & 0xFF;

                // Har channel alag DNA key se encrypt
                $nr = $this->encryptByte($r, $this->byteToDna($dynamicKeyR));
                $ng = $this->encryptByte($g, $this->byteToDna($dynamicKeyG));
                $nb = $this->encryptByte($b, $this->byteToDna($dynamicKeyB));

                imagesetpixel($dst, $x, $y, imagecolorallocate($dst, $nr, $ng, $nb));
                $idx++;
            }
        }

        imagepng($dst, $outputPath);
        imagedestroy($src);
        imagedestroy($dst);

        return true;
    }

    // XOR symmetric — same operation decrypt ke liye bhi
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