<?php

$dest = __DIR__ . '/../public/assets/pwa';
if (! is_dir($dest)) {
    mkdir($dest, 0775, true);
}

function hex(\GdImage $img, string $hex): int
{
    [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');

    return imagecolorallocate($img, $r, $g, $b);
}

function icono(int $size, bool $maskable, string $ruta): void
{
    $img = imagecreatetruecolor($size, $size);
    imagealphablending($img, true);
    $verde   = hex($img, '#243318');
    $oliva   = hex($img, '#4a5d23');
    $lima    = hex($img, '#d4e2a3');
    $blanco  = hex($img, '#ffffff');

    
    imagefilledrectangle($img, 0, 0, $size, $size, $verde);

    
    $pad = $maskable ? (int) ($size * 0.16) : (int) ($size * 0.06);
    $x0 = $pad;
    $x1 = $size - $pad;
    $base = $size - $pad - (int) ($size * 0.12);
    $mid = (int) ($size / 2);

    
    $top = $pad + (int) ($size * 0.20);
    imagefilledpolygon($img, [$x0, $base, $mid - (int) ($size * 0.02), $top, $x1, $base], $lima);
    
    $nx = $mid - (int) ($size * 0.02);
    imagefilledpolygon($img, [$nx - (int) ($size * 0.06), $top + (int) ($size * 0.09), $nx, $top, $nx + (int) ($size * 0.06), $top + (int) ($size * 0.09)], $blanco);
    
    imagefilledrectangle($img, $x0, $base, $x1, $base + (int) ($size * 0.05), $oliva);

    imagepng($img, $ruta);
    imagedestroy($img);
    echo "  ok " . basename($ruta) . " ({$size}x{$size})\n";
}

function captura(int $w, int $h, string $ruta): void
{
    $img = imagecreatetruecolor($w, $h);
    $crema = hex($img, '#f6f3ec');
    $verde = hex($img, '#243318');
    imagefilledrectangle($img, 0, 0, $w, $h, $crema);
    imagefilledrectangle($img, 0, 0, $w, (int) ($h * 0.12), $verde);
    $txt = hex($img, '#4a5d23');
    $s = (int) ($h * 0.04);
    imagestring($img, 5, (int) ($w * 0.04), (int) ($h * 0.05), 'BioTour Gestion', $crema);
    imagestring($img, 5, (int) ($w * 0.04), (int) ($h * 0.18), 'Panel de administracion', $txt);
    imagepng($img, $ruta);
    imagedestroy($img);
    echo "  ok " . basename($ruta) . " ({$w}x{$h})\n";
}

echo "Generando iconos PWA...\n";
icono(192, false, $dest . '/icono-192.png');
icono(512, false, $dest . '/icono-512.png');
icono(512, true, $dest . '/icono-maskable-512.png');
icono(180, false, $dest . '/icono-180.png');
captura(1280, 720, $dest . '/captura-wide.png');
captura(720, 1280, $dest . '/captura-narrow.png');
echo "Listo.\n";
