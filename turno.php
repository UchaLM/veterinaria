<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitar Turno - Veterinaria San Martín</title>
</head>
<body>
    <h2>Registro de Turno</h2>
    <?php if (isset($_GET['error'])): ?>
        <ul style="color: red;">
            <li><?= htmlspecialchars($_GET['error']) ?></li>
        </ul>
    <?php endif; ?>

    <form action="procesar_turno.php" method="POST">
        <label>Nombre de la mascota:</label><br>
        <input type="text" name="nombre_mascota" required value="<?= htmlspecialchars($_GET['n'] ?? '') ?>"><br><br>

        <label>Especie:</label><br>
        <select name="especie" required>
            <option value="perro" <?= (isset($_GET['e']) && $_GET['e'] == 'perro') ? 'selected' : '' ?>>Perro</option>
            <option value="gato" <?= (isset($_GET['e']) && $_GET['e'] == 'gato') ? 'selected' : '' ?>>Gato</option>
            <option value="conejo" <?= (isset($_GET['e']) && $_GET['e'] == 'conejo') ? 'selected' : '' ?>>Conejo</option>
            <option value="reptil" <?= (isset($_GET['e']) && $_GET['e'] == 'reptil') ? 'selected' : '' ?>>Reptil</option>
            <option value="ave" <?= (isset($_GET['e']) && $_GET['e'] == 'ave') ? 'selected' : '' ?>>Ave</option>
            <option value="otro" <?= (isset($_GET['e']) && $_GET['e'] == 'otro') ? 'selected' : '' ?>>Otro</option>
        </select><br><br>

        <label>Edad (años):</label><br>
        <input type="number" name="edad" required min="0" max="30" value="<?= htmlspecialchars($_GET['ed'] ?? '') ?>"><br><br>

        <label>Peso (kg):</label><br>
        <input type="number" step="0.1" name="peso" required min="0.1" value="<?= htmlspecialchars($_GET['p'] ?? '') ?>"><br><br>

        <label>Dueño:</label><br>
        <input type="text" name="duenio" required value="<?= htmlspecialchars($_GET['d'] ?? '') ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required value="<?= htmlspecialchars($_GET['em'] ?? '') ?>"><br><br>

        <label>Servicio:</label><br>
        <select name="servicio" required>
            <option value="consulta">Consulta</option>
            <option value="vacuna">Vacuna</option>
            <option value="cirugia">Cirugía</option>
            <option value="internacion">Internación</option>
            <option value="peluqueria">Peluquería</option>
        </select><br><br>

        <label>Mensaje (opcional):</label><br>
        <textarea name="mensaje"><?= htmlspecialchars($_GET['m'] ?? '') ?></textarea><br><br>

        <button type="submit">Solicitar Turno</button>
    </form>
</body>
</html>
