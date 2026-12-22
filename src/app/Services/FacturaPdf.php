<?php
namespace App\Services;
use App\Models\{Order, Tenant};

/** Genera el comprobante en PDF 1.4 sin librerías externas (una página, fuente Helvetica). */
class FacturaPdf {
    public function generar(Order $o): string {
        $lineas = [[18, Tenant::find($o->tenant_id)->nombre], [12, sprintf('Comprobante N.º %06d', $o->payment->numero_factura)],
            [10, 'Fecha: '.$o->payment->created_at->format('d/m/Y H:i').' UTC'], [10, "Cliente: {$o->user->name} ({$o->user->email})"],
            [10, "Pedido #{$o->id} - Pago: {$o->payment->metodo} ({$o->payment->estado})"], [10, ' ']];
        foreach ($o->items as $i) {
            $lineas[] = [10, sprintf('%d x %s  @ $%.2f = $%.2f', $i->cantidad, $i->product->nombre, $i->precio, $i->cantidad * $i->precio)];
        }
        array_push($lineas, [10, ' '], [14, sprintf('TOTAL: $%.2f', $o->total)], [8, 'Documento de demostración académica, sin validez tributaria.']);
        return $this->documento($lineas);
    }
    private function documento(array $lineas): string {
        $y = 790; $texto = '';
        foreach ($lineas as [$tam, $linea]) {
            $seguro = strtr(mb_convert_encoding($linea, 'Windows-1252', 'UTF-8'), ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
            $texto .= "BT /F1 $tam Tf 50 $y Td ($seguro) Tj ET\n";
            $y -= $tam + 9; // una página: unas 35 líneas de detalle
        }
        $obj = ['<< /Type /Catalog /Pages 2 0 R >>', '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Length '.strlen($texto)." >>\nstream\n$texto\nendstream"];
        $pdf = "%PDF-1.4\n"; $pos = [];
        foreach ($obj as $n => $cuerpo) { $pos[] = strlen($pdf); $pdf .= ($n + 1)." 0 obj\n$cuerpo\nendobj\n"; }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        foreach ($pos as $p) $pdf .= sprintf("%010d 00000 n \n", $p);
        return $pdf."trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
    }
}
