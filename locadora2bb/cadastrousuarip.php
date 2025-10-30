<?php include 'conexphp.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <!-- <style> body { font-family: Arial, sans-serif; margin: 20px; } form { margin-bottom: 20px; } input { margin: 5px 0; } </style> -->

    <link rel="stylesheet" href="tema.css">
</head>

<body>
    <h2>Cadastrar Usuário</h2>
    <form method="post">
        Nome: <input type="text" name="nome" required><br>
        Data de Nascimento: <input type="date" name="data_nascimento" required><br>
        Endereço: <input type="text" name="endereco" required><br>
        Telefone:
        <input type="tel"
            name="telefone"
            maxlength="15"
            placeholder="(99) 99999-9999"
            pattern="\([0-9]{2}\)\s?[0-9]{4,5}-[0-9]{4}"
            title="Digite no formato (99) 99999-9999" required><br>
        <input type="submit" value="Cadastrar">
        <input type="button" value="Voltar ao Menu Principal" onclick="window.location.href='indexx.php'">
    </form>

    <?php
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pega os valores e remove espaços extras
    $nome = trim($_POST['nome']);
    $data_nascimento = trim($_POST['data_nascimento']);
    $endereco = trim($_POST['endereco']);
    $telefone = trim($_POST['telefone']);

    // Verifica campos obrigatórios
    if ($nome === "" || $data_nascimento === "") {
        echo "<p style='color:red;'>Erro: Nome e data de nascimento são obrigatórios.</p>";
    } else {
        // Só executa o insert se passou na verificação
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, data_nascimento, endereco, telefone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $data_nascimento, $endereco, $telefone);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Usuário cadastrado com sucesso!</p>";
        } else {
            echo "<p style='color:red;'>Erro ao cadastrar o usuário: " . $conn->error . "</p>";
        }
    }
}
    ?>



    <script>
        const numParticles = 50;
        for (let i = 0; i < numParticles; i++) {
            const p = document.createElement('div');
            p.classList.add('particle');
            p.style.left = Math.random() * 100 + 'vw';
            p.style.animationDuration = (5 + Math.random() * 5) + 's';
            document.body.appendChild(p);
        }
    </script>

</body>

</html>