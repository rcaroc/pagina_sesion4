<?php

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistema Cloud</title>
    <link rel="stylesheet" href="../public/Styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="main-container">
    <div class="bienvenida">
        <h1>Panel Principal</h1>
        <br>
        <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></p>
    </div>

        <section class="stats-container" style="display: flex; gap: 20px; margin-top: 20px;">
            <div class="card" style="padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
                <h2>Resumen de Operaciones</h2>
                <p>Seleccione un módulo en el menú superior para comenzar.</p>
            </div>
        </section>
    </main>
</body>
</html>