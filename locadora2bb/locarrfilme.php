<?php include 'conexphp.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link rel="stylesheet" href="tema.css">
    <meta charset="UTF-8">
    <title>Locar Filme</title>
    <!-- <style> body { font-family: Arial, sans-serif; margin: 20px; } form { margin-bottom: 20px; } input { margin: 5px 0; } </style> -->
</head>
<body>
    <h2>Locar Filme</h2>
    <form method="post">
        ID Usuário: <input type="number" name="id_usuario" required><br>
        ID Filme: <input type="number" name="id_filme" required><br>
        Data de Locação: <input type="date" name="data_locacao" required><br>
        <input type="submit" value="Registrar locação">
        <input type="button" value="Voltar ao Menu Principal" onclick="window.location.href='indexx.php'">
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = trim($_POST['id_usuario']);
    $id_filme = trim($_POST['id_filme']);
    $data_locacao = trim($_POST['data_locacao']);

    if (empty($id_usuario) || empty($id_filme) || empty($data_locacao)) {
        echo "<p style='color:red;'>Erro: Preencha todos os campos.</p>";
    } else {
        // Verificar se usuário existe
        $stmt_user = $conn->prepare("SELECT id FROM usuarios WHERE id = ?");
        $stmt_user->bind_param("i", $id_usuario);
        $stmt_user->execute();
        $stmt_user->store_result();

        // Verificar se filme existe
        $stmt_filme = $conn->prepare("SELECT id FROM filmes WHERE id = ?");
        $stmt_filme->bind_param("i", $id_filme);
        $stmt_filme->execute();
        $stmt_filme->store_result();

        if ($stmt_user->num_rows == 0) {
            echo "<p style='color:red;'>Erro: Usuário com ID $id_usuario não encontrado.</p>";
        } elseif ($stmt_filme->num_rows == 0) {
            echo "<p style='color:red;'>Erro: Filme com ID $id_filme não encontrado.</p>";
        } else {
            // Inserir somente se ambos existirem
            $stmt = $conn->prepare("INSERT INTO filmes_locados (id_usuario, id_filme, data_locacao) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $id_usuario, $id_filme, $data_locacao);
            if ($stmt->execute()) {
                echo "<p style='color:green;'>Locação registrada com sucesso!</p>";
            } else {
                echo "<p style='color:red;'>Erro ao registrar locação: " . $conn->error . "</p>";
            }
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