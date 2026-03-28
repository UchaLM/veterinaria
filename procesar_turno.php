<?php
require_once 'funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: turno.php');
    exit;
}

$nombre_mascota = htmlspecialchars(trim($_POST['nombre_mascota'] ?? ''));
$especie = htmlspecialchars(trim($_POST['especie'] ?? ''));
$edad = isset($_POST['edad']) ? (int)$_POST['edad'] : -1;
$peso = isset($_POST['peso']) ? (float)$_POST['peso'] : -1;
$duenio = htmlspecialchars(trim($_POST['duenio'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$servicio = htmlspecialchars(trim($_POST['servicio'] ?? ''));
$mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

$errores = [];

if (empty($nombre_mascota) || empty($especie) || empty($duenio) || empty($email) || empty($servicio)) {
    $errores[] = "Todos los campos obligatorios deben estar completos.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del email no es válido.";
}
if ($edad < 0 || $edad > 30) {
    $errores[] = "La edad debe estar entre 0 y 30 años.";
}
if ($peso <= 0) {
    $errores[] = "El peso debe ser mayor a 0.";
}

$precios_base = [
    "consulta"    => 3500,
    "vacuna"      => 5000,
    "cirugia"     => 25000,
    "internacion" => 8000,
    "peluqueria"  => 4000,
];

if (!array_key_exists($servicio, $precios_base)) {
    $errores[] = "El servicio seleccionado no es válido.";
}

if (!empty($errores)) {
    $error_msg = implode(" | ", $errores);
    $query_string = http_build_query([
        'error' => $error_msg,
        'n' => $nombre_mascota, 'e' => $especie, 'ed' => $edad, 
        'p' => $peso, 'd' => $duenio, 'em' => $email, 'm' => $mensaje
    ]);
    header("Location: turno.php?$query_string");
    exit;
} else {
    $precio_base = $precios_base[$servicio];
    $precio_estimado = calcularPrecio($precio_base, $especie, $edad);
    $precio_formateado = "$" . number_format($precio_estimado, 2, ',', '.');

    echo "<pre>";
    echo "=== TURNO CONFIRMADO ===\n";
    echo "Mascota: $nombre_mascota ($especie, $edad años, $peso kg)\n";
    echo "Dueño: $duenio — $email\n";
    echo "Servicio: $servicio\n";
    echo "Precio estimado: $precio_formateado\n";
    echo "Nos contactaremos para confirmar el horario.\n";
    echo "</pre>";
}
?>
