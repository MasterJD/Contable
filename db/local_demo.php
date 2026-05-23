<?php

function contabilidad_demo_rows(string $table): array
{
    $demoData = [
        'cuentas' => [
            ['NumCuenta' => 1001, 'NombreCuenta' => 'Caja', 'Tipo' => 'A'],
            ['NumCuenta' => 2001, 'NombreCuenta' => 'Proveedores', 'Tipo' => 'P'],
            ['NumCuenta' => 4001, 'NombreCuenta' => 'Ventas', 'Tipo' => 'I'],
            ['NumCuenta' => 5001, 'NombreCuenta' => 'Gastos Generales', 'Tipo' => 'G'],
        ],
        'partidas' => [
            ['NumPartida' => 1, 'Fecha' => '2026-05-01', 'Descripcion' => 'Apertura'],
            ['NumPartida' => 2, 'Fecha' => '2026-05-02', 'Descripcion' => 'Compra de suministros'],
            ['NumPartida' => 3, 'Fecha' => '2026-05-03', 'Descripcion' => 'Venta del dia'],
        ],
    ];

    return $demoData[$table] ?? [];
}

function contabilidad_connect(): ?mysqli
{
    if (!function_exists('mysqli_connect')) {
        return null;
    }

    $link = @mysqli_connect('localhost:3308', 'root', '', 'contabilidad');

    return $link ?: null;
}

function contabilidad_h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function contabilidad_fetch_rows(string $table, string $sql, array $filters = []): array
{
    $link = contabilidad_connect();

    if ($link !== null) {
        $result = @mysqli_query($link, $sql);

        if (!$result) {
            mysqli_close($link);

            return [];
        }

        $rows = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        mysqli_free_result($result);
        mysqli_close($link);

        return $rows;
    }

    $rows = contabilidad_demo_rows($table);

    foreach ($filters as $field => $expectedValue) {
        $rows = array_values(array_filter(
            $rows,
            static function (array $row) use ($field, $expectedValue): bool {
                return isset($row[$field]) && (string) $row[$field] === (string) $expectedValue;
            }
        ));
    }

    return $rows;
}

function contabilidad_fetch_row(string $table, string $sql, array $filters = []): array
{
    $rows = contabilidad_fetch_rows($table, $sql, $filters);

    return $rows[0] ?? [];
}

function contabilidad_write_query(string $sql): bool
{
    $link = contabilidad_connect();

    if ($link === null) {
        return true;
    }

    $result = @mysqli_query($link, $sql);
    mysqli_close($link);

    return (bool) $result;
}
