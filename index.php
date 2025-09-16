<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Producción Semanal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Registro de Producción Semanal</h1>
        <form action="resultado.php" method="post">
            <label for="PL">Producción Lunes:</label>
            <input type="number" name="PL" required><br>

            <label for="PMA">Producción Martes:</label>
            <input type="number" name="PMA" required><br>

            <label for="PMI">Producción Miércoles:</label>
            <input type="number" name="PMI" required><br>

            <label for="PJ">Producción Jueves:</label>
            <input type="number" name="PJ" required><br>

            <label for="PV">Producción Viernes:</label>
            <input type="number" name="PV" required><br>

            <label for="PS">Producción Sábado:</label>
            <input type="number" name="PS" required><br>

            <button type="submit">Calcular</button>
        </form>
    </div>
</body>
</html>
