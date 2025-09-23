<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Cadastro</title>
</head>
<body>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = htmlspecialchars($_POST['nome'] ?? '');
        $email = htmlspecialchars($_POST['email'] ?? '');
        
        if (!empty($nome) && !empty($email)) {
            echo '<h2>Cadastro realizado!</h2>';
            echo '<p>Nome: ' . $nome . '</p>';
            echo '<p>E-mail: ' . $email . '</p>';
        } else {
            echo '<p>Erro: Preencha todos os campos.</p>';
        }
    } else {
        echo '<p>Erro: Acesse via formulário.</p>';
    }
    ?>
    <br>
    <a href="cadastro.html">Voltar ao formulário</a>
</body>
</html>
