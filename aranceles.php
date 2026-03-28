<?php
$nombre = "Firulais";
$especie = "perro";
$edad = 4;

$servicios = [
    "consulta"    => 3500,
    "vacuna"      => 5000,
    "cirugia"     => 25000,
    "internacion" => 8000,
    "peluqueria"  => 4000,
];

$factor_especie = match ($especie) {
    "perro" => 1.0,
    "gato" => 1.1,
    "conejo", "hamster" => 1.2,
    "reptil", "ave" => 1.35,
    default => 1.15,
};

if ($edad < 1) {
    $descuento = 0.15;
} elseif ($edad >= 1 && $edad <= 8) {
    $descuento = 0.0;
} else {
    $descuento = 0.10;
}

echo "<pre>";
echo "=== TABLA DE PRECIOS PARA $nombre ===\n";

foreach ($servicios as $servicio => $precio_base) {
    $precio_final = $precio_base * $factor_especie * (1 - $descuento);
    $precio_formateado = "$" . number_format($precio_final, 2, ',', '.');
    
    if ($servicio === "internacion") {
        echo "$servicio: \t$precio_formateado (por día)\n";
    } else {
        echo "$servicio: \t$precio_formateado\n";
    }
}

$porcentaje_desc = $descuento * 100;
echo "Factor especie: x$factor_especie | Descuento por edad: $porcentaje_desc%\n";
echo "</pre>";

echo "<h4>Costo de internación (1 a 7 días):</h4>";
echo "<ul>";
$precio_dia_internacion = $servicios["internacion"] * $factor_especie * (1 - $descuento);
for ($i = 1; $i <= 7; $i++) {
    $costo_total = $precio_dia_internacion * $i;
    echo "<li>$i día(s): $" . number_format($costo_total, 2, ',', '.') . "</li>";
}
echo "</ul>";
?>
