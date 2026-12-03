<?php

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}


function estadosFoca(): array
{
    return ['Crítico', 'Grave', 'En recuperación', 'Listo para liberar'];
}

function validarFoca(array $datos): array
{
    $errores = [];

    if (trim($datos['nombre'] ?? '') === '') {
        $errores[] = 'El nombre es obligatorio.';
    }
    if (trim($datos['especie'] ?? '') === '') {
        $errores[] = 'La especie es obligatoria.';
    }
    $fecha = $datos['fecha_ingreso'] ?? '';
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    if (!$d || $d->format('Y-m-d') !== $fecha) {
        $errores[] = 'La fecha de ingreso no es válida.';
    }
    if (!in_array($datos['estado'] ?? '', estadosFoca(), true)) {
        $errores[] = 'El estado no es válido.';
    }

    return $errores;
}
