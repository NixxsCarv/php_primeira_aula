<?php
echo "<h3>Números Pares de 1 a 20:</h3>";

$numero = 1;

while ($numero <= 20) {
    if ($numero % 2 == 0) {
        echo $numero . "<br>";
    }
    $numero++;
}
?>
