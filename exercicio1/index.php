<?php
$localhost = "127.0.0.1";
$usuario = "root";
$senha = "";
$bd = "";

$conn = new mysqli($localhost, $usuario, $senha, $bd);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}


$sql = "CREATE DATABASE IF NOT EXISTS alunos";
$conn->query($sql);

$conn->select_db("alunos");


$sql = "CREATE TABLE IF NOT EXISTS alunos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    Nome VARCHAR(150),
    Nascimento DATE,
    Mae VARCHAR(100),
    CPF VARCHAR(14) UNIQUE
)";

$conn->query($sql);


// inserindo
$check = $conn->query("SELECT COUNT(*) as total FROM alunos");
$total = $check->fetch_assoc()['total'];

if ($total == 0) {
    $conn->query("INSERT INTO alunos (Nome, Nascimento, Mae, CPF) VALUES
        ('Ana Souza', '2005-03-14', 'Maria Souza', '111.222.333-44'),
        ('Bruno Lima', '2006-07-22', 'Patrícia Lima', '555.666.777-88'),
        ('Carla Mendes', '2004-11-30', 'Sandra Mendes', '999.888.777-66'),
        ('Diego Silva', '2005-05-05', 'Luciana Silva', '123.456.789-00'),
        ('Fabíola Mendes Lima', '2006-01-08', 'Patrícia Lima', '345.678.901-22')
    ");
}

?>



<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="alunos.css">
  <title>Lista de Alunos</title>
</head>
<body>
  <div class="container">
    <h1>Lista de Alunos</h1>

    <form action="" method="get" aria-label="Pesquisar alunos">
      <label for="nome">Nome</label>
      <input 
        type="text" 
        id="nome" 
        name="nome" 
        placeholder="Digite nome a pesquisar"
        value="<?php echo htmlspecialchars($_GET['nome'] ?? ''); ?>"
      />
      <input type="submit" value="Enviar" />
    </form>

    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Nascimento</th>
          <th>Mãe</th>
          <th>CPF</th>
        </tr>
      </thead>
      <tbody>
<?php


// ta buscando se for preenhidfo
if (isset($_GET['nome'])) {
    $nome = trim($_GET['nome']);
    if ($nome !== '') {
        $stmt = $conn->prepare("SELECT Nome, Nascimento, Mae, CPF FROM alunos WHERE Nome LIKE ?");
        if ($stmt) {
          $param = $nome . "%";
            // $param = "%" . $nome . "%";
            $stmt->bind_param("s", $param);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['Nome']) . "</td>
                            <td>" . htmlspecialchars($row['Nascimento']) . "</td>
                            <td>" . htmlspecialchars($row['Mae']) . "</td>
                            <td>" . htmlspecialchars($row['CPF']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>Nenhum aluno encontrado.</td></tr>";
            }
            $stmt->close();
        } else {
            echo "<tr><td colspan='4' style='text-align:center;'>Erro na consulta.</td></tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>Digite um nome para pesquisar.</td></tr>";
    }
} else {
    echo "<tr><td colspan='4' style='text-align:center;'>Digite um nome para pesquisar.</td></tr>";
}
$conn->close();
?>
      </tbody>
    </table>
  </div>
</body>
</html>