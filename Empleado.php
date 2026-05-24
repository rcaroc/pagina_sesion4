<?php
/**
 * VISTA: Empleado.php
 * Esta página solo recibe la variable $lista_empleados desde el Controlador.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo Empleados - UCV</title>
    <link rel="stylesheet" href="../public/Styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <section class="form-section">
            <h2>Registrar Nuevo Empleado</h2>
            <form action="../Controllers/EmpleadoController.php" method="POST" class="formulario">
                <div class="grupo">
                    <label>DNI:</label>
                    <input type="text" name="dni" required placeholder="Ej. 42356897">
                </div>
                <div class="grupo">
                    <label>Nombre Completo:</label>
                    <input type="text" name="nombre" required placeholder="Ej. Jorge Martinez">
                </div>
                <div class="grupo">
                    <label>Correo Electrónico:</label>
                    <input type="email" name="correo" required placeholder="correo@gmail.com">
                </div>
                <button type="submit" name="btn_guardar" class="btn-enviar">Guardar Empleado</button>
            </form>
        </section>

        <hr>

        <section class="tabla-section" style="margin-top: 40px;">
            <h2>Lista de Empleados Registrados</h2>
            <table border="1" style="width: 100%; border-collapse: collapse;">
                <thead style="background-color: #f2f2f2;">
                    <tr>
                        <th style="padding: 10px;">DNI</th>
                        <th style="padding: 10px;">Nombre</th>
                        <th style="padding: 10px;">Correo</th>
                        <th style="padding: 10px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lista_empleados)): ?>
                        <?php foreach ($lista_empleados as $emp): ?>
                            <tr>
                                <td style="padding: 10px;"><?php echo htmlspecialchars($emp['dni']); ?></td>
                                <td style="padding: 10px;"><?php echo htmlspecialchars($emp['nombre']); ?></td>
                                <td style="padding: 10px;"><?php echo htmlspecialchars($emp['correo']); ?></td>
                                <td style="padding: 10px;">
                                    <a href="editar.php?id=<?php echo $emp['dni']; ?>">Editar</a> | 
                                    <a href="eliminar.php?id=<?php echo $emp['dni']; ?>" 
                                       style="color:red;" 
                                       onclick="return confirm('¿Seguro que desea eliminar a este empleado?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px;">No hay empleados registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>