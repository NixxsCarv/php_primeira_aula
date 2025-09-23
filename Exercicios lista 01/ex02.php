<?php

$nota = 8; 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Nota</title>
</head>
<body>
    <h1>Resultado do Aluno</h1>
    
    <?php
    // Estrutura condicional para verificar a nota
    if ($nota >= 7) {
        echo '<p>Aluno aprovado </p>';
    } else {
        echo '<p>Aluno reprovado </p>';
    }
    ?>
    
</body>
</html>
