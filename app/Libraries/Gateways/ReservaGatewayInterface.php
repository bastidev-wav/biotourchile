<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

interface ReservaGatewayInterface
{

    public function ofertasDisponibles(string $fechaInicio, string $fechaFin, int $personas): array;

    public function resumenReservas(array $filtros = []): array;

    public function reservasPorEstado(): array;

    public function comisionPendiente(): int;

    public function urlReservar(int $ofertaId): string;

    public function contactoVisible(int $ofertaId, ?int $usuarioId): bool;
}
