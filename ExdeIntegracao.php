<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Filmes</title>
    <style>
        .resultado { margin-top: 20px; padding: 10px; border: 1px solid #ccc; }
        .terror { color: red; }
        .comedia { color: green; }
    </style>
</head>
<body>
    <?php include 'cabecalho.php'; ?>
    
    <?php
    $imagem = "https://m.media-amazon.com/images/I/812jgrk3q+L._UF1000,1000_QL80_.jpg";
    ?>
    
    <img src="<?php echo $imagem; ?>" alt="Pôster de Filme" style="width: 200px; height: auto; display: block; margin: 10px auto;">
    
    <h2>Cadastrar Filme</h2>
    <form method="post" action="">
        <label for="nome_filme">Nome do filme:</label><br>
        <input type="text" id="nome_filme" name="nome_filme" required><br><br>
        
        <label for="genero">Gênero (ex: ação, comédia, drama, terror):</label><br>
        <input type="text" id="genero" name="genero" required><br><br>
        
        <button type="submit">Cadastrar Filme</button>
    </form>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $filme = htmlspecialchars($_POST['nome_filme'] ?? '');
        $genero = htmlspecialchars($_POST['genero'] ?? '');
        
        if (!empty($filme) && !empty($genero)) {
            $classe = '';
            if (strtolower($genero) === 'terror') {
                $classe = 'terror';
            } elseif (strtolower($genero) === 'comédia') {
                $classe = 'comedia';
            }
            
            echo '<div class="resultado">';
            echo '<p class="' . $classe . '">Você cadastrou o filme: <strong>' . $filme . '</strong> do gênero <strong>' . $genero . '</strong>.</p>';
            echo '</div>';
        } else {
            echo '<p style="color: orange;">Erro: Preencha todos os campos.</p>';
        }
    }
    ?>
    
    <?php include 'rodape.php'; ?>
</body>
</html>
