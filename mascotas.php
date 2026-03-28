<?php
$nombre   = "Firulais"; 
$especie  = "perro";    
$edad     = 4;           
$peso     = 8.5;         
$vacunado = true;        
$duenio   = "Ana García";

echo "<h3>Debug de variables:</h3>";
var_dump($nombre, $especie, $edad, $peso, $vacunado, $duenio);
echo "<hr>";

$edad_meses = $edad * 12;
$peso_gramos = $peso * 1000;
$etapa = ($edad >= 7) ? "Senior" : "Adulto joven";

$ultima_visita = '2024-11-15';
$segundos_pasados = time() - strtotime($ultima_visita);
$dias_pasados = floor($segundos_pasados / (60 * 60 * 24));

$texto_vacunado = $vacunado ? "Sí" : "No";

echo "<pre>";
echo "=== FICHA DE MASCOTA ===\n";
echo "Paciente: $nombre ($especie)\n";
echo "Dueño: $duenio\n";
echo "Edad: $edad años ($edad_meses meses) — $etapa\n";
echo "Peso: $peso kg ($peso_gramos gramos)\n";
echo "Vacunado: $texto_vacunado\n";
echo "Días desde última visita ($ultima_visita): $dias_pasados días\n";
echo "</pre>";
?>
