<?php
namespace App\Services;
use App\Models\{Order, Tenant};

/** Genera el comprobante en PDF 1.4 sin librerías externas (una página, fuente Helvetica). */
class FacturaPdf {
    private const AZUL = '.12 .16 .27', VINO = '.55 .18 .22', ORO = '.85 .64 .25', VERDE = '.18 .44 .42', CREMA = '.98 .96 .93', NEGRO = '.17 .17 .17', BLANCO = '1 1 1';

    public function generar(Order $o): string {
        $t = $this->caja(0, 0, 595, 842, self::CREMA).$this->caja(0, 702, 595, 140, self::AZUL).$this->caja(30, 672, 22, 170, self::VINO);
        $t .= $this->texto(75, 780, 28, Tenant::find($o->tenant_id)->nombre, self::BLANCO, 'F2').$this->texto(75, 755, 11, 'Historias que se quedan contigo', self::ORO);
        $t .= $this->estante(330, 702, 235).$this->estante(30, 52, 535).$this->caja(0, 0, 595, 48, self::AZUL);
        $t .= $this->texto(70, 652, 18, sprintf('Comprobante N.º %06d', $o->payment->numero_factura), self::VINO, 'F2');
        $t .= $this->texto(70, 632, 10, 'Fecha: '.$o->payment->created_at->copy()->setTimezone('America/Guayaquil')->format('d/m/Y H:i').' (Ecuador)');
        $t .= $this->texto(70, 616, 10, "Pedido #{$o->id} - Pago: {$o->payment->metodo} ({$o->payment->estado})");
        $t .= $this->texto(350, 652, 14, $o->user->name, self::AZUL, 'F2').$this->texto(350, 632, 10, $o->user->email);
        $t .= $this->caja(30, 570, 535, 26, self::AZUL);
        foreach ([[42, 'Cant.'], [90, 'Libro'], [400, 'Precio'], [495, 'Total']] as [$x, $titulo]) $t .= $this->texto($x, 579, 10, $titulo, self::ORO);
        $y = 570;
        $alto = min(24, 340 / max(1, count($o->items))); // una sola página
        $letra = min(10, $alto - 2);
        foreach ($o->items as $n => $i) {
            $y -= $alto;
            $t .= $this->caja(30, $y + 1, 535, $alto - 2, self::BLANCO).$this->caja(30, $y + 1, 4, $alto - 2, $n % 2 ? self::VERDE : self::VINO);
            $base = $y + ($alto - $letra) / 2 + 1;
            foreach ([[48, $i->cantidad], [90, $i->product->nombre], [400, sprintf('$%.2f', $i->precio)], [495, sprintf('$%.2f', $i->cantidad * $i->precio)]] as [$x, $v]) $t .= $this->texto($x, $base, $letra, (string) $v);
        }
        $t .= $this->caja(340, $y - 52, 225, 40, self::VINO).$this->texto(355, $y - 38, 18, sprintf('TOTAL: $%.2f', $o->total), self::BLANCO, 'F2');
        $t .= $this->texto(40, $y - 38, 16, '¡Gracias por tu compra!', self::VINO, 'F2');
        $t .= $this->texto(160, 20, 9, 'Documento de demostración académica, sin validez tributaria.', self::CREMA);
        return $this->documento($t);
    }
    private function caja(float $x, float $y, float $w, float $h, string $color): string {
        return sprintf("%s rg %.2F %.2F %.2F %.2F re f\n", $color, $x, $y, $w, $h);
    }
    private function estante(int $x, int $y, int $ancho): string {
        $t = $this->caja($x, $y, $ancho, 4, self::ORO); $colores = [self::VINO, self::ORO, self::VERDE, self::CREMA];
        for ($k = 0, $cx = $x; $cx + 14 <= $x + $ancho; $k++, $cx += 16) $t .= $this->caja($cx, $y + 4, 8 + $k % 3 * 3, 30 + $k * 7 % 22, $colores[$k % 4]);
        return $t;
    }
    private function texto(float $x, float $y, float $tam, string $linea, string $color = self::NEGRO, string $fuente = 'F1'): string {
        $seguro = strtr(mb_convert_encoding($linea, 'Windows-1252', 'UTF-8'), ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
        return sprintf("BT %s rg /%s %.2F Tf %.2F %.2F Td (%s) Tj ET\n", $color, $fuente, $tam, $x, $y, $seguro);
    }
    private function documento(string $texto): string {
        $obj = ['<< /Type /Catalog /Pages 2 0 R >>', '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 6 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Length '.strlen($texto)." >>\nstream\n$texto\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Times-Bold /Encoding /WinAnsiEncoding >>'];
        $pdf = "%PDF-1.4\n"; $pos = [];
        foreach ($obj as $n => $cuerpo) { $pos[] = strlen($pdf); $pdf .= ($n + 1)." 0 obj\n$cuerpo\nendobj\n"; }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 7\n0000000000 65535 f \n";
        foreach ($pos as $p) $pdf .= sprintf("%010d 00000 n \n", $p);
        return $pdf."trailer\n<< /Size 7 /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
    }
}
