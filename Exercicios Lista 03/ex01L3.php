<?php
$numero = null;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numero"])) {
    $numero = (int) $_POST["numero"];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tabuada Personalizada</title>
</head>
<body>
    <h2>Tabuada Personalizada</h2>

    <form method="post" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" name="numero" id="numero" required>
        <input type="submit" value="Mostrar Tabuada">
    </form>

    <?php
    if ($numero !== null) {
        echo "<h3>Tabuada do número $numero:</h3>";
        echo "<ul>";
        for ($i = 1; $i <= 10; $i++) {
            $resultado = $numero * $i;
            echo "<li>$numero x $i = $resultado</li>";
        }
        echo "</ul>";
    }
    ?>
</body>
</html>
