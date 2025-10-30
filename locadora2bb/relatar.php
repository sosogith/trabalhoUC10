<?php include 'conexphp.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório</title>
    <!-- <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style> -->

    <link rel="stylesheet" href="tema.css">
</head>
<body>
    <h2>Relatório de Filmes Locados</h2>
    <form method="get">
        Insira aqui o ID do usuário: <input type="number" name="id_usuario">
        <input type="submit" value="Ver Filmes">
        <input type="button" value="Voltar ao Menu Principal" onclick="window.location.href='indexx.php'">
    </form>

    <?php
    if (isset($_GET['id_usuario']) && !empty($_GET['id_usuario'])) {
        $id = $_GET['id_usuario'];
        $stmt = $conn->prepare("
            SELECT u.nome AS usuario, f.nome AS filme, f.genero, f.ano_lancamento, fl.data_locacao
            FROM filmes_locados fl
            JOIN usuarios u ON fl.id_usuario = u.id
            JOIN filmes f ON fl.id_filme = f.id
            WHERE u.id = ?
        ");
        $stmt->bind_param("i", $id);
    } else {
        // Relatório geral se ID não fornecido
        $stmt = $conn->prepare("
            SELECT u.nome AS usuario, f.nome AS filme, f.genero, f.ano_lancamento, fl.data_locacao
            FROM filmes_locados fl
            JOIN usuarios u ON fl.id_usuario = u.id
            JOIN filmes f ON fl.id_filme = f.id
            ORDER BY fl.data_locacao DESC
        ");
    }

    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        echo "<table><tr><th>Usuário</th><th>Filme</th><th>Gênero</th><th>Ano</th><th>Data Locação</th></tr>";
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>" . htmlspecialchars($row['usuario']) . "</td>
                <td>" . htmlspecialchars($row['filme']) . "</td>
                <td>" . htmlspecialchars($row['genero']) . "</td>
                <td>" . htmlspecialchars($row['ano_lancamento']) . "</td>
                <td>" . htmlspecialchars($row['data_locacao']) . "</td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhum filme locado encontrado.</p>";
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