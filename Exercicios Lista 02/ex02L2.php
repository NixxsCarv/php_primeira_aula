<?php
$produtos = [
    "Arroz" => 25.50,
    "Feijão" => 9.80,
    "Macarrão" => 4.30,
    "Óleo" => 7.20,
    "Açúcar" => 5.00
];

$total = 0;

echo "<h3>Lista de Produtos:</h3>";
foreach ($produtos as $nome => $preco) {
    echo "Produto: $nome - Preço: R$ " . number_format($preco, 2, ',', '.') . "<br>";
    $total += $preco;
}

echo "<br><strong>Valor total: R$ " . number_format($total, 2, ',', '.') . "</strong>";
?>
