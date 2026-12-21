<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class CuponModel extends Model
{
    protected $table         = 'cupon';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'codigo', 'descripcion', 'tipo_descuento', 'valor', 'minimo_compra',
        'oferta_id', 'usos_maximos', 'usos_actuales', 'vigente_desde',
        'vigente_hasta', 'activo', 'creado_en',
    ];

    public function porCodigo(string $codigo): ?array
    {
        return $this->where('codigo', strtoupper(trim($codigo)))->first();
    }

    public function validar(string $codigo, int $montoTotal, ?int $ofertaId = null): array
    {
        $cupon = $this->porCodigo($codigo);
        $fail = static fn (string $m) => ['ok' => false, 'error' => $m, 'cupon' => null, 'descuento' => 0, 'total' => $montoTotal];

        if (! $cupon || (int) $cupon['activo'] !== 1) {
            return $fail('El cupón no existe o no está activo.');
        }
        $hoy = date('Y-m-d');
        if (! empty($cupon['vigente_desde']) && $hoy < $cupon['vigente_desde']) {
            return $fail('El cupón aún no está vigente.');
        }
        if (! empty($cupon['vigente_hasta']) && $hoy > $cupon['vigente_hasta']) {
            return $fail('El cupón está vencido.');
        }
        if ($cupon['usos_maximos'] !== null && (int) $cupon['usos_actuales'] >= (int) $cupon['usos_maximos']) {
            return $fail('El cupón ya alcanzó su límite de usos.');
        }
        if ($cupon['oferta_id'] !== null && $ofertaId !== null && (int) $cupon['oferta_id'] !== $ofertaId) {
            return $fail('El cupón no aplica a esta oferta.');
        }
        if ($montoTotal < (int) $cupon['minimo_compra']) {
            return $fail('El monto no alcanza el mínimo para este cupón.');
        }

        $descuento = $cupon['tipo_descuento'] === 'monto'
            ? (int) $cupon['valor']
            : (int) round($montoTotal * ((int) $cupon['valor'] / 100));
        $descuento = max(0, min($descuento, $montoTotal));

        return [
            'ok'        => true,
            'error'     => '',
            'cupon'     => $cupon,
            'descuento' => $descuento,
            'total'     => $montoTotal - $descuento,
        ];
    }

    public function etiquetaDescuento(array $cupon): string
    {
        return $cupon['tipo_descuento'] === 'monto'
            ? '$' . number_format((int) $cupon['valor'], 0, ',', '.')
            : ((int) $cupon['valor']) . '%';
    }
}
