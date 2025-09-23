<?php

$notas = [
    "Ana" => 8.5,
    "Bruno" => 6.0,
    "Carla" => 9.0,
    "Daniel" => 5.5,
    "Eduarda" => 7.2
];

echo "<h3>Notas dos Alunos:</h3>";

$soma = 0;
$totalAlunos = count($notas);

foreach ($notas as $aluno => $nota) {
    $soma += $nota;

    if ($nota >= 7) {
        $status = "<span style='color: blue;'>APROVADO</span>";
    } else {
        $status = "<span style='color: red;'>REPROVADO</span>";
    }

    echo "Aluno: $aluno - Nota: $nota - $status<br>";
}

$media = $soma / $totalAlunos;

echo "<br><strong>Média da turma: " . number_format($media, 2, ',', '.') . "</strong>";
?>
