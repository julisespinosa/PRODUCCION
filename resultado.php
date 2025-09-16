<?php

$PL = $_POST['PL'];
$PMA = $_POST['PMA'];
$PMI = $_POST['PMI'];
$PJ = $_POST['PJ'];
$PV = $_POST['PV'];
$PS = $_POST['PS'];


$PT = $PL + $PMA + $PMI + $PJ + $PV + $PS;
$PP = $PT / 6;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Producción</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Resultados</h1>

        <table class="tabla-resultados">
            <tr>
                <th>Variable</th>
                <th>Valor</th>
            </tr>
            <tr><td>PL (Lunes)</td><td><?php echo $PL; ?></td></tr>
            <tr><td>PMA (Martes)</td><td><?php echo $PMA; ?></td></tr>
            <tr><td>PMI (Miércoles)</td><td><?php echo $PMI; ?></td></tr>
            <tr><td>PJ (Jueves)</td><td><?php echo $PJ; ?></td></tr>
            <tr><td>PV (Viernes)</td><td><?php echo $PV; ?></td></tr>
            <tr><td>PS (Sábado)</td><td><?php echo $PS; ?></td></tr>
            <tr><td><b>PT (Producción Total)</b></td><td><b><?php echo $PT; ?></b></td></tr>
            <tr><td><b>PP (Promedio)</b></td><td><b><?php echo number_format($PP, 2); ?></b></td></tr>
        </table>

        <?php
        if ($PP >= 100) {
            echo "<p class='ok'>✅ El operario recibirá incentivos.</p>";
        } else {
            echo "<p class='bad'>❌ El operario NO recibirá incentivos.</p>";
        }
        ?>

        <a href="index.php" class="btn">Volver</a>
    </div>
</body>
</html>
