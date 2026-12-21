<?php

declare(strict_types=1);

if (! function_exists('carrito_items')) {

    function carrito_items(): array
    {
        $c = session('carrito');

        return is_array($c) ? $c : [];
    }
}

if (! function_exists('carrito_agregar')) {

    function carrito_agregar(int $ofertaId, int $cantidad = 1, int $maximo = 99): void
    {
        if ($ofertaId <= 0) {
            return;
        }
        $maximo = max(1, min(99, $maximo));
        $c = carrito_items();
        $c[$ofertaId] = min($maximo, max(1, (int) ($c[$ofertaId] ?? 0) + max(1, $cantidad)));
        session()->set('carrito', $c);
    }
}

if (! function_exists('carrito_actualizar')) {

    function carrito_actualizar(int $ofertaId, int $cantidad, int $maximo = 99): void
    {
        $c = carrito_items();
        if (! isset($c[$ofertaId])) {
            return;
        }

        $maximo = max(1, min(99, $maximo));
        $c[$ofertaId] = min($maximo, max(1, $cantidad));
        session()->set('carrito', $c);
    }
}

if (! function_exists('carrito_quitar')) {
    function carrito_quitar(int $ofertaId): void
    {
        $c = carrito_items();
        unset($c[$ofertaId]);
        session()->set('carrito', $c);
    }
}

if (! function_exists('carrito_vaciar')) {
    function carrito_vaciar(): void
    {
        session()->remove('carrito');
    }
}

if (! function_exists('carrito_cantidad')) {

    function carrito_cantidad(): int
    {
        return count(carrito_items());
    }
}
