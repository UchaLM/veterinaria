<?php
function obtenerFactorEspecie(string $especie): float {
    return match (strtolower($especie)) {
        "perro" => 1.0,
        "gato" => 1.1,
        "conejo", "hamster" => 1.2,
        "reptil", "ave" => 1.35,
        default => 1.15,
    };
}

function obtenerDescuentoEdad(int $edad): float {
    if ($edad < 1) {
        return 0.15;
    } elseif ($edad >= 1 && $edad <= 8) {
        return 0.0;
    } else {
        return 0.10;
    }
}

function calcularPrecio(int $precioBase, string $especie, int $edad): float {
    $factor = obtenerFactorEspecie($especie);
    $descuento = obtenerDescuentoEdad($edad);
    $precioFinal = $precioBase * $factor * (1 - $descuento);
    return round($precioFinal, 2);
}

function generarFicha(string $nombre, string $especie, int $edad, float $peso, bool $vacunado): string {
    $estado_vacuna = $vacunado ? "Sí" : "No";
    $html = "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
    $html .= "<tr><th colspan='2'>Ficha de $nombre</th></tr>";
    $html .= "<tr><td>Especie</td><td>$especie</td></tr>";
    $html .= "<tr><td>Edad</td><td>$edad años</td></tr>";
    $html .= "<tr><td>Peso</td><td>$peso kg</td></tr>";
    $html .= "<tr><td>Vacunado</td><td>$estado_vacuna</td></tr>";
    $html .= "</table><br>";
    return $html;
}

function generarPresupuesto(string $nombre, string $especie, int $edad, array $serviciosSeleccionados): float {
    $total = 0.0;
    foreach ($serviciosSeleccionados as $precioBase) {
        $total += calcularPrecio($precioBase, $especie, $edad);
    }
    return $total;
}
?>
