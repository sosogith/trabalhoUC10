<?php include 'conexphp.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Filme</title>

    <link rel="stylesheet" href="tema.css">
    <!-- <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; }
        input { margin: 5px 0; padding: 5px; width: 250px; }
        p { font-weight: bold; }
    </style> -->
</head>
<body>
    <h2>Cadastrar Filme</h2>
    <form method="post">
        Nome: <input type="text" name="nome" required><br>
        Gênero: <input type="text" name="genero" required><br>
        Ano de Lançamento: <input type="number" name="ano_lancamento" min="1900" max="2026" required><br>
        <input type="submit" value="Cadastrar">
        <input type="button" value="Voltar ao Menu Principal" onclick="window.location.href='indexx.php'">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Pega os valores e remove espaços extras
        $nome = trim($_POST['nome']);
        $genero = trim($_POST['genero']);
        $ano = trim($_POST['ano_lancamento']);

        // Verifica se algum campo está vazio
        if (empty($nome) || empty($genero) || empty($ano)) {
            echo "<p style='color:red;'>Erro: todos os campos devem ser preenchidos.</p>";
        } else {
            // Faz o insert com segurança
            $stmt = $conn->prepare("INSERT INTO filmes (nome, genero, ano_lancamento) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $nome, $genero, $ano);

            if ($stmt->execute()) {
                echo "<p style='color:green;'>Filme cadastrado com sucesso!</p>";
            } else {
                echo "<p style='color:red;'>Erro ao cadastrar o filme: " . $conn->error . "</p>";
            }
        }
    }
    ?>

    <script>
const numParticles = 50;
for(let i=0; i<numParticles; i++){
    const p = document.createElement('div');
    p.classList.add('particle');
    p.style.left = Math.random() * 100 + 'vw';
    p.style.animationDuration = (5 + Math.random()*5) + 's';
    document.body.appendChild(p);
}
</script>

</body>
</html>
