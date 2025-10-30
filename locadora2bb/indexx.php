<?php include 'conexphp.php';

// Tabela usuarios
$conn->query("CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    data_nascimento DATE NOT NULL,
    endereco VARCHAR(255),
    telefone VARCHAR(20) UNIQUE
)");

// Tabela filmes
$conn->query("CREATE TABLE IF NOT EXISTS filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    genero VARCHAR(50),
    ano_lancamento YEAR
)");

// Tabela filmes_locados (relação)
$conn->query("CREATE TABLE IF NOT EXISTS filmes_locados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_filme INT NOT NULL,
    data_locacao DATE NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_filme) REFERENCES filmes(id) ON DELETE CASCADE
)");

?>






<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Locadora de Filmes - Xiao Theme</title>
<link rel="stylesheet" href="tema.css">
</head>
<body>

<!-- Header com ícone do Xiao -->
<header>
    <img src="https://i.pinimg.com/564x/eb/8d/6b/eb8d6bbd98ac6ebdc8875d3cd798cf76.jpg" alt="Xiao Icon">
    <h1>Locadora de Filmes</h1>
</header>

<p>Bem-vindo ao sistema de locadora. Navegue pelas opções abaixo:</p>

<nav>
    <a href="cadastrousuarip.php">Cadastrar Usuário</a>
    <a href="cadastrarfilmee.php">Cadastrar Filme</a>
    <a href="locarrfilme.php">Locar Filme</a>
    <a href="relatar.php">Relatório de Locados</a>
</nav>

<!-- Brilhos animados -->
<div class="sparks" style="top:50px; left:100px;"></div>
<div class="sparks" style="top:200px; left:400px;"></div>
<div class="sparks" style="top:150px; left:250px;"></div>
<div class="sparks" style="top:300px; left:600px;"></div>

</body>
</html>



<!-- 
 <!DOCTYPE html>
<html lang="pt-BR">
<head>
     <link rel="stylesheet" href="tema.css">
     <meta charset="UTF-8">
    <title>Locadora de Filmes</title>
       
    

</head>
<body>
    <h1>Locadora de Filmes</h1>
    <p>Bem-vindo ao sistema de locadora. Navegue pelas opções abaixo:</p>
    <ul>
        <li><a href="cadastrousuarip.php">Cadastrar Usuário</a></li>
        <li><a href="cadastrarfilmee.php">Cadastrar Filme</a></li>
        <li><a href="locarrfilme.php">Locar Filme</a></li>
        <li><a href="relatar.php">Relatório de Locados</a></li>
    </ul>
</body>
</html>   -->

















<!-- <!DOCTYPE html>
<html lang="pt-BR">
<head>
     <link rel="stylesheet" href="tema.css">
     <meta charset="UTF-8">
    <title>Locadora de Filmes</title>
       
     <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        ul { list-style-type: none; }
        li { margin: 10px 0; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
    </style>  
</head>
<body>
    <h1>Locadora de Filmes</h1>
    <p>Bem-vindo ao sistema de locadora. Navegue pelas opções abaixo:</p>
    <ul>
        <li><a href="cadastrousuarip.php">Cadastrar Usuário</a></li>
        <li><a href="cadastrarfilmee.php">Cadastrar Filme</a></li>
        <li><a href="locarrfilme.php">Locar Filme</a></li>
        <li><a href="relatar.php">Relatório de Locados</a></li>
    </ul>
</body>
</html> -->


