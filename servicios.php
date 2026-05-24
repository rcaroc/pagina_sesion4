<?php
/*    */ 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuestros Servicios - Sesión 7</title>
    <link rel="stylesheet" href="../public/Styles.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="container">
        <section class="form-section" style="width: 90%; max-width: 1000px;">
            <h1>Catálogo de Servicios (Sesión 7)</h1>
            
            <table class="tabla-dinamica" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr style="background-color: #121278; color: white;">
                        <th style="padding: 12px;">Servicio</th>
                        <th style="padding: 12px;">Descripción</th>
                        <th style="padding: 12px;">Precio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Validación de seguridad para evitar el error de count() si entras directo
                    if (isset($servicios) && count($servicios) > 0): 
                    ?>
                        <?php foreach ($servicios as $s): ?>
                            <tr style="border-bottom: 1px solid #ddd;">
                                <td style="padding: 12px;"><?php echo htmlspecialchars($s['nombre_servicio']); ?></td>
                                <td style="padding: 12px;"><?php echo htmlspecialchars($s['descripcion']); ?></td>
                                <td style="padding: 12px; font-weight: bold; color: #28a745;">
                                    $<?php echo number_format($s['precio'], 2); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 20px;">No hay servicios disponibles o debe acceder vía el Controlador.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>